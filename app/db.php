<?php
declare(strict_types=1);

/** Single PDO (SQLite) connection; schema and seed data are created on first use. */
function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }
    $path = $GLOBALS['config']['db_path'];
    $fresh = !is_file($path);
    if (!is_dir(dirname($path))) {
        mkdir(dirname($path), 0750, true);
    }
    $pdo = new PDO('sqlite:' . $path, null, null, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
    $pdo->exec('PRAGMA foreign_keys = ON');
    $pdo->exec('PRAGMA journal_mode = WAL');
    db_migrate($pdo);
    if ($fresh) {
        @chmod($path, 0640);
    }
    return $pdo;
}

function db_migrate(PDO $pdo): void
{
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            email TEXT NOT NULL UNIQUE,
            name TEXT NOT NULL DEFAULT '',
            password_hash TEXT NOT NULL,
            role TEXT NOT NULL DEFAULT 'admin',
            is_active INTEGER NOT NULL DEFAULT 1,
            session_epoch INTEGER NOT NULL DEFAULT 0,
            created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
            last_login_at TEXT
        );
        CREATE TABLE IF NOT EXISTS settings (
            key TEXT PRIMARY KEY,
            value TEXT NOT NULL DEFAULT ''
        );
        CREATE TABLE IF NOT EXISTS products (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            slug TEXT NOT NULL UNIQUE,
            name TEXT NOT NULL,
            full_title TEXT NOT NULL DEFAULT '',
            product_name TEXT NOT NULL DEFAULT '',
            category TEXT NOT NULL DEFAULT 'dolgular',
            card_subtitle TEXT NOT NULL DEFAULT '',
            related_tag TEXT NOT NULL DEFAULT '',
            kicker TEXT NOT NULL DEFAULT '',
            subtitle TEXT NOT NULL DEFAULT '',
            description TEXT NOT NULL DEFAULT '',
            specs TEXT NOT NULL DEFAULT '[]',
            img_front TEXT NOT NULL DEFAULT '',
            img_back TEXT NOT NULL DEFAULT '',
            img_card TEXT NOT NULL DEFAULT '',
            img_alt TEXT NOT NULL DEFAULT '',
            use_title TEXT NOT NULL DEFAULT '',
            use_text TEXT NOT NULL DEFAULT '',
            why_title TEXT NOT NULL DEFAULT '',
            why_text TEXT NOT NULL DEFAULT '',
            brief_text TEXT NOT NULL DEFAULT '',
            brief_facts TEXT NOT NULL DEFAULT '[]',
            meta_title TEXT NOT NULL DEFAULT '',
            meta_description TEXT NOT NULL DEFAULT '',
            sort_order INTEGER NOT NULL DEFAULT 0,
            is_active INTEGER NOT NULL DEFAULT 1,
            updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
        );
        CREATE TABLE IF NOT EXISTS pages (
            slug TEXT PRIMARY KEY,
            title TEXT NOT NULL DEFAULT '',
            meta_description TEXT NOT NULL DEFAULT '',
            content TEXT,
            editable INTEGER NOT NULL DEFAULT 0,
            updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
        );
        CREATE TABLE IF NOT EXISTS requests (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            type TEXT NOT NULL,
            name TEXT NOT NULL DEFAULT '',
            company TEXT NOT NULL DEFAULT '',
            phone TEXT NOT NULL DEFAULT '',
            email TEXT NOT NULL DEFAULT '',
            product TEXT NOT NULL DEFAULT '',
            data TEXT NOT NULL DEFAULT '{}',
            ip TEXT NOT NULL DEFAULT '',
            status TEXT NOT NULL DEFAULT 'new',
            created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
        );
        CREATE INDEX IF NOT EXISTS idx_requests_ip ON requests(ip, created_at);
        CREATE TABLE IF NOT EXISTS login_attempts (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            ip TEXT NOT NULL,
            email TEXT NOT NULL DEFAULT '',
            success INTEGER NOT NULL DEFAULT 0,
            created_at INTEGER NOT NULL
        );
        CREATE INDEX IF NOT EXISTS idx_login_ip ON login_attempts(ip, created_at);
        CREATE TABLE IF NOT EXISTS texts (
            lang TEXT NOT NULL DEFAULT 'az',
            key TEXT NOT NULL,
            value TEXT NOT NULL DEFAULT '',
            updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (lang, key)
        );
        CREATE TABLE IF NOT EXISTS page_translations (
            slug TEXT NOT NULL,
            lang TEXT NOT NULL,
            title TEXT NOT NULL DEFAULT '',
            meta_description TEXT NOT NULL DEFAULT '',
            content TEXT,
            updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (slug, lang)
        );
        CREATE TABLE IF NOT EXISTS product_translations (
            product_id INTEGER NOT NULL REFERENCES products(id) ON DELETE CASCADE,
            lang TEXT NOT NULL,
            data TEXT NOT NULL DEFAULT '{}',
            updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (product_id, lang)
        );
    ");

    // The first version of `texts` had no language column: move its rows to Azerbaijani.
    $textCols = array_column($pdo->query('PRAGMA table_info(texts)')->fetchAll(), 'name');
    if (!in_array('lang', $textCols, true)) {
        $pdo->exec("
            ALTER TABLE texts RENAME TO texts_v1;
            CREATE TABLE texts (
                lang TEXT NOT NULL DEFAULT 'az',
                key TEXT NOT NULL,
                value TEXT NOT NULL DEFAULT '',
                updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (lang, key)
            );
            INSERT INTO texts(lang, key, value, updated_at) SELECT 'az', key, value, updated_at FROM texts_v1;
            DROP TABLE texts_v1;
        ");
    }

    // Columns added after the first release: add them to existing databases.
    $cols = array_column($pdo->query('PRAGMA table_info(users)')->fetchAll(), 'name');
    $add = [
        'role'          => "ALTER TABLE users ADD COLUMN role TEXT NOT NULL DEFAULT 'admin'",
        'is_active'     => 'ALTER TABLE users ADD COLUMN is_active INTEGER NOT NULL DEFAULT 1',
        'session_epoch' => 'ALTER TABLE users ADD COLUMN session_epoch INTEGER NOT NULL DEFAULT 0',
    ];
    foreach ($add as $col => $sql) {
        if (!in_array($col, $cols, true)) {
            $pdo->exec($sql);
        }
    }

    if ((int) $pdo->query('SELECT COUNT(*) FROM settings')->fetchColumn() === 0) {
        db_seed($pdo);
    }
    // Russian / English pages and products (once; later edits are made in the admin panel).
    if ($pdo->query("SELECT value FROM settings WHERE key = 'i18n_seeded'")->fetchColumn() === false) {
        db_seed_translations($pdo);
    }
    // Pages moved from /slug.html to /slug: rewrite links saved in the database (once).
    if ($pdo->query("SELECT value FROM settings WHERE key = 'clean_urls'")->fetchColumn() === false) {
        db_migrate_clean_urls($pdo);
    }
    // Legal pages rewritten for Azerbaijan (once).
    if ($pdo->query("SELECT value FROM settings WHERE key = 'legal_az_2026'")->fetchColumn() === false) {
        db_migrate_legal_pages($pdo);
    }
    // BeautyMax Facial PN added; About page and product lists corrected (once).
    if ($pdo->query("SELECT value FROM settings WHERE key = 'content_2026_12'")->fetchColumn() === false) {
        db_migrate_content_2026_12($pdo);
    }
}

/**
 * Adds BeautyMax Facial PN from app/seed (unless a product with that address already
 * exists) and corrects texts saved in the database: the misplaced brand sentence on
 * the About page and the product lists that now include Facial PN. Each fix replaces
 * one exact phrase, so a text rewritten in the admin panel stays as it is.
 */
function db_migrate_content_2026_12(PDO $pdo): void
{
    $slug = 'beautymax-facial-pn';
    $pdo->beginTransaction();
    $st = $pdo->prepare('SELECT 1 FROM products WHERE slug = ?');
    $st->execute([$slug]);
    if (!$st->fetchColumn()) {
        foreach (json_decode((string) @file_get_contents(APP_PATH . '/seed/products.json'), true) ?: [] as $p) {
            if (($p['slug'] ?? '') !== $slug) {
                continue;
            }
            $p['specs'] = json_encode($p['specs'], JSON_UNESCAPED_UNICODE);
            $p['brief_facts'] = json_encode($p['brief_facts'], JSON_UNESCAPED_UNICODE);
            $p['sort_order'] = (int) $pdo->query('SELECT COALESCE(MAX(sort_order), 0) + 1 FROM products')->fetchColumn();
            $id = product_save($p);
            $tr = $pdo->prepare('INSERT OR IGNORE INTO product_translations(product_id, lang, data) VALUES(?,?,?)');
            foreach (array_keys(languages()) as $lang) {
                $fields = (json_decode((string) @file_get_contents(APP_PATH . "/seed/products.$lang.json"), true) ?: [])[$slug] ?? null;
                if ($lang !== default_lang() && $fields) {
                    $tr->execute([$id, $lang, json_encode($fields, JSON_UNESCAPED_UNICODE)]);
                }
            }
        }
    }
    // [language, page, field, old phrase, new phrase] — the seed files already have the new text.
    $fixes = [
        ['az', 'hakkimizda', 'content', 'KORPORATİV / GÖZƏLLİK MAX', 'KORPORATİV / BEAUTYMAX'],
        ['az', 'hakkimizda', 'content', '<p class="bm-eyebrow">BNC GLOBAL Türkiyə</p>', '<p class="bm-eyebrow">BNC GLOBAL TÜRKİYE</p>'],
        ['az', 'hakkimizda', 'content', '<h2>GözəllikMaks, <em>BNC Qlobal Türkiyə</em> Bu, bir brenddir.</h2>', '<h2>BeautyMax — <em>BNC Global Türkiye</em> brendidir.</h2>'],
        ['az', 'hakkimizda', 'content', 'BeautyMax dermal doldurucular və NAD+ da daxil olmaqla bir sıra məhsullar təklif edir.', 'BeautyMax dermal doldurucular, NAD+ və Facial PN daxil olmaqla bir sıra məhsullar təklif edir.'],
        ['az', 'hakkimizda', 'title', 'BNC Global Türkiyə Brendi', 'BNC Global Türkiye brendi'],
        ['az', 'hakkimizda', 'meta_description', 'BeautyMax, BNC Global Türkiyənin bir brendidir.', 'BeautyMax BNC Global Türkiye şirkətinin brendidir.'],
        ['az', 'hakkimizda', 'meta_description', 'BNC Global Türkiyənin korporativ', 'BNC Global Türkiye-nin korporativ'],
        ['az', 'katalog', 'title', 'İncə, Dərin və Alt-Q müqayisəsi', 'Fine, Deep və Sub-Q müqayisəsi'],
        ['az', 'katalog', 'meta_description', 'spesifikasiyalarını türk dilində müqayisə edin.', 'spesifikasiyalarını müqayisə edin.'],
        ['az', 'urunler', 'title', 'Dermal Doldurucular və NAD+', 'Dermal Doldurucular, NAD+ və Facial PN'],
        ['az', 'urunler', 'meta_description', 'Fine, Deep, Sub-Q və NAD+ məhsullarını', 'Fine, Deep, Sub-Q, NAD+ və Facial PN məhsullarını'],
        ['az', 'index', 'meta_description', 'dermal doldurucu seriyası, NAD+.', 'dermal doldurucu seriyası, NAD+ və Facial PN.'],
        ['ru', 'hakkimizda', 'content', 'дермальные филлеры и NAD+', 'дермальные филлеры, NAD+ и Facial PN'],
        ['ru', 'urunler', 'title', 'Дермальные филлеры и NAD+', 'Дермальные филлеры, NAD+ и Facial PN'],
        ['ru', 'urunler', 'meta_description', 'Fine, Deep, Sub-Q и NAD+', 'Fine, Deep, Sub-Q, NAD+ и Facial PN'],
        ['ru', 'index', 'meta_description', 'линейка дермальных филлеров, NAD+.', 'линейка дермальных филлеров, NAD+ и Facial PN.'],
        ['en', 'hakkimizda', 'content', 'including dermal fillers and NAD+', 'including dermal fillers, NAD+ and Facial PN'],
        ['en', 'urunler', 'title', 'Dermal Fillers and NAD+', 'Dermal Fillers, NAD+ and Facial PN'],
        ['en', 'urunler', 'meta_description', 'Fine, Deep, Sub-Q and NAD+', 'Fine, Deep, Sub-Q, NAD+ and Facial PN'],
        ['en', 'index', 'meta_description', 'dermal filler series, NAD+.', 'dermal filler series, NAD+ and Facial PN.'],
    ];
    foreach ($fixes as [$lang, $page, $field, $old, $new]) {
        if ($lang === default_lang()) {
            $pdo->prepare("UPDATE pages SET $field = REPLACE($field, ?, ?), updated_at = CURRENT_TIMESTAMP WHERE slug = ? AND instr($field, ?) > 0")
                ->execute([$old, $new, $page, $old]);
        } else {
            $pdo->prepare("UPDATE page_translations SET $field = REPLACE($field, ?, ?), updated_at = CURRENT_TIMESTAMP WHERE slug = ? AND lang = ? AND instr($field, ?) > 0")
                ->execute([$old, $new, $page, $lang, $old]);
        }
    }
    $pdo->prepare("INSERT OR REPLACE INTO settings(key, value) VALUES('content_2026_12', '1')")->execute();
    $pdo->commit();
}

/**
 * The KVKK, privacy and cookie pages were copied from the Turkish site (Turkish law,
 * Wix, "nothing is stored"). Replaces them with the texts from app/seed, but only
 * where the old text is still in place: a page already rewritten in the admin panel
 * no longer mentions "KVKK" and is left alone.
 */
function db_migrate_legal_pages(PDO $pdo): void
{
    $slugs = ['kvkk', 'gizlilik-politikasi', 'cerez-politikasi'];
    $pdo->beginTransaction();
    foreach (['' => 'pages', 'ru' => 'page_translations', 'en' => 'page_translations'] as $lang => $table) {
        $file = APP_PATH . '/seed/pages' . ($lang === '' ? '' : ".$lang") . '.json';
        foreach (json_decode((string) @file_get_contents($file), true) ?: [] as $p) {
            if (!in_array($p['slug'] ?? '', $slugs, true)) {
                continue;
            }
            $sql = "UPDATE $table SET title = ?, meta_description = ?, content = ?, updated_at = CURRENT_TIMESTAMP
                    WHERE slug = ? AND content LIKE '%KVKK%'" . ($lang === '' ? '' : ' AND lang = ?');
            $args = [$p['title'], $p['meta_description'], $p['content'], $p['slug']];
            $pdo->prepare($sql)->execute($lang === '' ? $args : [...$args, $lang]);
        }
    }
    $pdo->prepare("INSERT OR REPLACE INTO settings(key, value) VALUES('legal_az_2026', '1')")->execute();
    $pdo->commit();
}

/** Internal links without ".html": href="urunler.html#x" → href="urunler#x", "index.html" → "/". */
function clean_html_links(string $html): string
{
    return preg_replace_callback('#\b(href|action|content)=(["\'])([^"\']*)\2#', static function (array $m): string {
        $v = $m[3];
        if (str_contains($v, '//') || preg_match('#^[a-z][a-z0-9+.-]*:#i', $v)) {
            return $m[0]; // external address, mailto:, tel: …
        }
        $v = preg_replace_callback('#^((?:\{\{site_url\}\})?/?)index\.html(?=$|[?\#])#', static fn (array $x): string => $x[1] === '' ? '/' : rtrim($x[1], '/') . '/', $v) ?? $v;
        $v = preg_replace('#^((?:\{\{site_url\}\})?/?[a-z0-9-]+)\.html(?=$|[?\#])#', '$1', $v) ?? $v;
        return $m[1] . '=' . $m[2] . $v . $m[2];
    }, $html) ?? $html;
}

function db_migrate_clean_urls(PDO $pdo): void
{
    $pdo->beginTransaction();
    $jobs = [
        ['pages', 'slug', 'content'],
        ['page_translations', 'rowid', 'content'],
        ['texts', 'rowid', 'value'],
    ];
    foreach ($jobs as [$table, $key, $col]) {
        $upd = $pdo->prepare("UPDATE $table SET $col = ? WHERE $key = ?");
        foreach ($pdo->query("SELECT $key AS k, $col AS v FROM $table WHERE $col LIKE '%.html%'")->fetchAll() as $row) {
            $clean = clean_html_links((string) $row['v']);
            if ($clean !== $row['v']) {
                $upd->execute([$clean, $row['k']]);
            }
        }
    }
    $pdo->prepare("INSERT OR REPLACE INTO settings(key, value) VALUES('clean_urls', '1')")->execute();
    $pdo->commit();
}

function db_seed_translations(PDO $pdo): void
{
    $pdo->beginTransaction();
    $ids = $pdo->query('SELECT slug, id FROM products')->fetchAll(PDO::FETCH_KEY_PAIR);
    $pageSt = $pdo->prepare('INSERT OR IGNORE INTO page_translations(slug, lang, title, meta_description, content) VALUES(?,?,?,?,?)');
    $prodSt = $pdo->prepare('INSERT OR IGNORE INTO product_translations(product_id, lang, data) VALUES(?,?,?)');
    foreach (array_keys(languages()) as $lang) {
        if ($lang === default_lang()) {
            continue;
        }
        $pages = json_decode((string) @file_get_contents(APP_PATH . "/seed/pages.$lang.json"), true) ?: [];
        foreach ($pages as $p) {
            $pageSt->execute([$p['slug'], $lang, $p['title'] ?? '', $p['meta_description'] ?? '', $p['content'] ?? null]);
        }
        $products = json_decode((string) @file_get_contents(APP_PATH . "/seed/products.$lang.json"), true) ?: [];
        foreach ($products as $slug => $fields) {
            if (isset($ids[$slug])) {
                $prodSt->execute([$ids[$slug], $lang, json_encode($fields, JSON_UNESCAPED_UNICODE)]);
            }
        }
    }
    $pdo->prepare("INSERT OR REPLACE INTO settings(key, value) VALUES('i18n_seeded', '1')")->execute();
    $pdo->commit();
}

function default_settings(): array
{
    return [
        'site_name'   => 'BeautyMax Azərbaycan',
        'site_url'    => 'https://beautymax.az',
        'phone'       => '+994 55 544 80 80',
        'wa_number'   => '994555448080',
        'wa_text'     => 'Salam, BeautyMax məhsulları haqqında məlumat almaq istəyirəm.',
        'email'       => 'info@beautymax.az',
        'address'     => 'Azərbaycan, Bakı',
        'site_name_ru' => 'BeautyMax Азербайджан',
        'site_name_en' => 'BeautyMax Azerbaijan',
        'address_ru'  => 'Азербайджан, Баку',
        'address_en'  => 'Azerbaijan, Baku',
        'wa_text_ru'  => 'Здравствуйте, хочу получить информацию о продукции BeautyMax.',
        'wa_text_en'  => 'Hello, I would like to get information about BeautyMax products.',
        'maps_url'    => 'https://maps.google.com/?q=Bak%C4%B1%2C%20Az%C9%99rbaycan',
        'gtm_id'      => '',
        'notify_email' => '',
        // Contacts page extras (shown on the site only when filled in)
        'hours_weekdays' => '',
        'hours_saturday' => '',
        'instagram'   => '',
        'facebook'    => '',
        'tiktok'      => '',
        'youtube'     => '',
        // Mail (SMTP). Empty host = PHP mail().
        'smtp_host'   => '',
        'smtp_port'   => '465',
        'smtp_secure' => 'ssl',
        'smtp_user'   => '',
        'smtp_pass'   => '',
        'mail_from'   => '',
        'mail_from_name' => 'BeautyMax',
        // Cloudflare Turnstile. Both keys empty = captcha off.
        'turnstile_site_key' => '',
        'turnstile_secret'   => '',
    ];
}

function db_seed(PDO $pdo): void
{
    $pdo->beginTransaction();
    $st = $pdo->prepare('INSERT OR IGNORE INTO settings(key, value) VALUES(?, ?)');
    foreach (default_settings() as $k => $v) {
        $st->execute([$k, $v]);
    }

    $pages = json_decode((string) file_get_contents(APP_PATH . '/seed/pages.json'), true) ?: [];
    $st = $pdo->prepare('INSERT OR IGNORE INTO pages(slug, title, meta_description, content, editable) VALUES(?,?,?,?,?)');
    foreach ($pages as $p) {
        $st->execute([$p['slug'], $p['title'], $p['meta_description'], $p['content'], $p['editable'] ? 1 : 0]);
    }

    $products = json_decode((string) file_get_contents(APP_PATH . '/seed/products.json'), true) ?: [];
    foreach ($products as $p) {
        $p['specs'] = json_encode($p['specs'], JSON_UNESCAPED_UNICODE);
        $p['brief_facts'] = json_encode($p['brief_facts'], JSON_UNESCAPED_UNICODE);
        product_save($p);
    }
    $pdo->commit();
}
