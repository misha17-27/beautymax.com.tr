<?php
declare(strict_types=1);

/* ---------------------------------------------------------------- output */

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function json_out($data, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

/* -------------------------------------------------------------- settings */

function settings(): array
{
    static $cache = null;
    if ($cache === null) {
        $cache = default_settings();
        foreach (db()->query('SELECT key, value FROM settings') as $row) {
            $cache[$row['key']] = $row['value'];
        }
    }
    return $cache;
}

function setting(string $key): string
{
    return (string) (settings()[$key] ?? '');
}

function site_url(string $path = ''): string
{
    return rtrim(setting('site_url'), '/') . $path;
}

/* -------------------------------------------------------------- products */

function product_categories(): array
{
    // Labels are editable in Admin → Тексты сайта → «Карточки и фильтры товаров».
    $out = [];
    foreach (['dolgular', 'nad-pn', 'baxim', 'dudak', 'diger'] as $key) {
        $out[$key] = text_value('products.cat-' . $key);
    }
    return $out;
}

/** Product fields that are translated per language (Admin → Товары → RU / EN). */
function product_i18n_fields(): array
{
    return ['product_name', 'card_subtitle', 'related_tag', 'kicker', 'subtitle', 'description', 'specs', 'img_alt',
        'use_title', 'use_text', 'why_title', 'why_text', 'brief_text', 'brief_facts', 'meta_title', 'meta_description'];
}

/** Saved translation of a product: field => value (specs / brief_facts as arrays). */
function product_translation(int $id, string $lang): array
{
    static $cache = [];
    if (!isset($cache[$lang])) {
        $cache[$lang] = [];
        $st = db()->prepare('SELECT product_id, data FROM product_translations WHERE lang = ?');
        $st->execute([$lang]);
        foreach ($st as $row) {
            $cache[$lang][(int) $row['product_id']] = json_decode($row['data'], true) ?: [];
        }
    }
    return $cache[$lang][$id] ?? [];
}

function product_decode(array $p, ?string $lang = null): array
{
    $p['specs'] = json_decode($p['specs'] ?: '[]', true) ?: [];
    $p['brief_facts'] = json_decode($p['brief_facts'] ?: '[]', true) ?: [];
    if ($p['full_title'] === '') {
        $p['full_title'] = 'BeautyMax ' . $p['name'];
    }
    $lang ??= lang();
    if ($lang !== default_lang()) {
        // Empty translated fields keep the Azerbaijani value.
        foreach (product_translation((int) $p['id'], $lang) as $field => $value) {
            if (in_array($field, product_i18n_fields(), true) && $value !== '' && $value !== []) {
                $p[$field] = $value;
            }
        }
    }
    return $p;
}

/** Active products in display order (cached per request). */
function products(bool $includeHidden = false): array
{
    static $cache = [];
    $key = ($includeHidden ? 'all' : 'active') . '-' . lang();
    if (!isset($cache[$key])) {
        $sql = 'SELECT * FROM products' . ($includeHidden ? '' : ' WHERE is_active = 1') . ' ORDER BY sort_order, id';
        $cache[$key] = array_map(fn($row) => product_decode($row), db()->query($sql)->fetchAll());
    }
    return $cache[$key];
}

function product_by_slug(string $slug, bool $includeHidden = false): ?array
{
    $st = db()->prepare('SELECT * FROM products WHERE slug = ?' . ($includeHidden ? '' : ' AND is_active = 1'));
    $st->execute([$slug]);
    $row = $st->fetch();
    return $row ? product_decode($row) : null;
}

function product_columns(): array
{
    return ['slug', 'name', 'full_title', 'product_name', 'category', 'card_subtitle', 'related_tag', 'kicker',
        'subtitle', 'description', 'specs', 'img_front', 'img_back', 'img_card', 'img_alt', 'use_title', 'use_text',
        'why_title', 'why_text', 'brief_text', 'brief_facts', 'meta_title', 'meta_description', 'sort_order', 'is_active'];
}

/** Insert (no id) or update a product. Values must already be validated. */
function product_save(array $data, ?int $id = null): int
{
    $cols = product_columns();
    $values = [];
    foreach ($cols as $c) {
        $values[] = $data[$c] ?? (in_array($c, ['sort_order', 'is_active'], true) ? 0 : '');
    }
    if ($id === null) {
        $sql = 'INSERT INTO products(' . implode(',', $cols) . ') VALUES(' . rtrim(str_repeat('?,', count($cols)), ',') . ')';
        db()->prepare($sql)->execute($values);
        return (int) db()->lastInsertId();
    }
    $sql = 'UPDATE products SET ' . implode(',', array_map(fn($c) => "$c = ?", $cols)) . ', updated_at = CURRENT_TIMESTAMP WHERE id = ?';
    $values[] = $id;
    db()->prepare($sql)->execute($values);
    return $id;
}

/* ----------------------------------------------------------------- pages */

function page_get(string $slug, ?string $lang = null): ?array
{
    $st = db()->prepare('SELECT * FROM pages WHERE slug = ?');
    $st->execute([$slug]);
    $page = $st->fetch() ?: null;
    $lang ??= lang();
    if ($page && $lang !== default_lang() && ($tr = page_translation($slug, $lang))) {
        // Empty translated fields keep the Azerbaijani value.
        foreach (['title', 'meta_description', 'content'] as $f) {
            if (trim((string) ($tr[$f] ?? '')) !== '') {
                $page[$f] = $tr[$f];
            }
        }
    }
    return $page;
}

function page_translation(string $slug, string $lang): ?array
{
    $st = db()->prepare('SELECT * FROM page_translations WHERE slug = ? AND lang = ?');
    $st->execute([$slug, $lang]);
    return $st->fetch() ?: null;
}

/** Admin-managed HTML body of an editable page (trusted: only admins can change it). */
function page_content(array $page): string
{
    return (string) ($page['content'] ?? '');
}

/* ------------------------------------------------------------- rendering */

function partial(string $name, array $vars = []): void
{
    extract($vars, EXTR_SKIP);
    require TEMPLATE_PATH . '/partials/' . basename($name) . '.php';
}

function nav_current(string $slug): string
{
    return ($GLOBALS['current_slug'] ?? '') === $slug ? ' aria-current="page"' : '';
}

/** Contact tokens used in templates and in admin-edited page HTML. */
function token_map(): array
{
    $s = settings();
    $digits = preg_replace('/\D+/', '', $s['phone']);
    return [
        '{{phone}}'         => e($s['phone']),
        '{{phone_tel}}'     => '+' . $digits,
        '{{wa_number}}'     => preg_replace('/\D+/', '', $s['wa_number']),
        '{{wa_text}}'       => rawurlencode(setting_l('wa_text')),
        '{{email}}'         => e($s['email']),
        '{{address}}'       => e(setting_l('address')),
        '{{address_upper}}' => e(mb_strtoupper(setting_l('address'))),
        '{{maps_url}}'      => e($s['maps_url']),
        '{{site_url}}'      => e(rtrim($s['site_url'], '/')),
        '{{site_name}}'     => e(setting_l('site_name')),
    ];
}

function render(string $template, array $vars = [], int $status = 200): void
{
    $GLOBALS['current_slug'] = $vars['current_slug'] ?? '';
    extract($vars, EXTR_SKIP);
    ob_start();
    require TEMPLATE_PATH . '/' . $template;
    $html = (string) ob_get_clean();
    http_response_code($status);
    header('Content-Type: text/html; charset=utf-8');
    echo asset_versions(strtr(localize_html($html), token_map()));
}

/**
 * Adds ?v=<time the file was last changed> to the site's own CSS and JS links.
 * Browsers keep these files for 30 days (public/.htaccess); with the version in
 * the address an edited file is fetched again at once, an unchanged one stays cached.
 */
function asset_versions(string $html): string
{
    return preg_replace_callback('#\b(href|src)="(/(?:assets|admin)/(?:[A-Za-z0-9_-]+/)*[A-Za-z0-9_.-]+\.(?:css|js))"#', static function (array $m): string {
        $file = PUBLIC_PATH . $m[2];
        return is_file($file) ? $m[1] . '="' . $m[2] . '?v=' . filemtime($file) . '"' : $m[0];
    }, $html) ?? $html;
}

/* -------------------------------------------------------------- security */

function client_ip(): string
{
    return substr((string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'), 0, 45);
}

function is_https(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['SERVER_PORT'] ?? '') === '443')
        || (strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https');
}

function send_security_headers(bool $admin = false): void
{
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=()');
    header('X-Frame-Options: ' . ($admin ? 'DENY' : 'SAMEORIGIN'));
    header_remove('X-Powered-By');
    if (is_https()) {
        header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
    }
    if ($admin) {
        // Cloudflare Turnstile (captcha) is the only third party allowed in the admin panel.
        header("Content-Security-Policy: default-src 'self'; img-src 'self' data: blob:; media-src 'self'; style-src 'self'; script-src 'self' https://challenges.cloudflare.com; frame-src https://challenges.cloudflare.com; connect-src 'self' https://challenges.cloudflare.com; font-src 'self'; form-action 'self'; frame-ancestors 'none'; base-uri 'none'; object-src 'none'");
        header('X-Robots-Tag: noindex, nofollow');
        header('Cache-Control: no-store');
    }
}

/** Trim and cap a user-supplied string. */
function clean_str($value, int $max = 255): string
{
    $value = is_string($value) ? $value : '';
    $value = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $value) ?? '';
    return mb_substr(trim($value), 0, $max);
}
