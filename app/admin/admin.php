<?php
declare(strict_types=1);

/* Admin panel controllers. URLs: /admin/index.php?section=... */

function admin_url(string $section = 'dashboard', array $params = []): string
{
    return '/admin/index.php?' . http_build_query(['section' => $section] + $params);
}

function admin_redirect(string $section = 'dashboard', array $params = []): void
{
    header('Location: ' . admin_url($section, $params), true, 303);
    exit;
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = [$type, $message];
}

function flashes(): array
{
    $f = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $f;
}

function admin_view(string $view, array $vars = [], bool $layout = true): void
{
    extract($vars, EXTR_SKIP);
    header('Content-Type: text/html; charset=utf-8');
    ob_start();
    require TEMPLATE_PATH . "/admin/$view.php";
    if ($layout) {
        $content = ob_get_clean();
        ob_start();
        require TEMPLATE_PATH . '/admin/layout.php';
    }
    echo asset_versions((string) ob_get_clean());
}

/** Language being edited (?lang=az|ru|en). */
function admin_lang(): string
{
    $l = $_GET['lang'] ?? default_lang();
    return is_lang($l) ? $l : default_lang();
}

/** AZ / RU / EN tabs that keep the other query parameters of the page. */
function admin_lang_tabs(string $section, array $params, string $current, string $note = ''): string
{
    $out = '<div class="lang-tabs" role="group" aria-label="' . e(__('Язык')) . '"><span class="muted small">' . e(__('Язык:')) . '</span>';
    foreach (languages() as $code => $l) {
        $out .= '<a href="' . e(admin_url($section, ['lang' => $code] + $params)) . '"' . ($code === $current ? ' class="on" aria-current="true"' : '')
            . ' title="' . e(__($l['admin'])) . '">' . e($l['code']) . '</a>';
    }
    if ($note !== '') {
        $out .= '<span class="muted small">' . e($note) . '</span>';
    }
    return $out . '</div>';
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function admin_dispatch(string $section): void
{
    if (!admin_has_users()) {
        admin_setup();
        return;
    }
    if ($section === 'login') {
        admin_login();
        return;
    }
    if (!admin_user()) {
        if (is_post()) {
            // The session ended while a form was open: say so on the sign-in page.
            if (session_status() !== PHP_SESSION_ACTIVE) {
                session_start();
            }
            $_SESSION['login_notice'] = 'expired';
        }
        admin_redirect('login');
    }
    if (is_post()) {
        csrf_check();
    }
    // section => [handler, minimal role]. Editors manage content; administrators everything.
    $routes = [
        'dashboard'         => ['admin_dashboard', 'editor'],
        'texts'             => ['admin_texts', 'editor'],
        'products'          => ['admin_products', 'editor'],
        'product_edit'      => ['admin_product_edit', 'editor'],
        'product_delete'    => ['admin_product_delete', 'editor'],
        'product_toggle'    => ['admin_product_toggle', 'editor'],
        'pages'             => ['admin_pages', 'editor'],
        'page_edit'         => ['admin_page_edit', 'editor'],
        'media'             => ['admin_media', 'editor'],
        'media_upload'      => ['admin_media_upload', 'editor'],
        'media_delete'      => ['admin_media_delete', 'editor'],
        'media_hide'        => ['admin_media_hide', 'editor'],
        'media_restore'     => ['admin_media_restore', 'editor'],
        'contacts'          => ['admin_contacts', 'editor'],
        'requests'          => ['admin_requests', 'editor'],
        'request_view'      => ['admin_request_view', 'editor'],
        'request_status'    => ['admin_request_status', 'editor'],
        'request_delete'    => ['admin_request_delete', 'editor'],
        'requests_read_all' => ['admin_requests_read_all', 'editor'],
        'requests_csv'      => ['admin_requests_csv', 'editor'],
        'settings'          => ['admin_settings', 'admin'],
        'mail'              => ['admin_mail', 'admin'],
        'mail_test'         => ['admin_mail_test', 'admin'],
        'security'          => ['admin_security', 'admin'],
        'security_test'     => ['admin_security_test', 'admin'],
        'users'             => ['admin_users', 'admin'],
        'user_create'       => ['admin_user_create', 'admin'],
        'users_save'        => ['admin_users_save', 'admin'],
        'user_delete'       => ['admin_user_delete', 'admin'],
        'account'           => ['admin_account', 'editor'],
        'logout'            => ['admin_do_logout', 'editor'],
    ];
    [$handler, $role] = $routes[$section] ?? [null, null];
    if ($handler === null) {
        http_response_code(404);
        admin_view('notfound', ['title' => __('Раздел не найден'), 'message' => __('Такого раздела нет.')]);
        return;
    }
    if ($role === 'admin' && !admin_is_admin()) {
        http_response_code(403);
        admin_view('notfound', ['title' => __('Нет доступа'), 'message' => __('Этот раздел доступен только администраторам.')]);
        return;
    }
    $handler();
}

function settings_save(array $values): void
{
    $st = db()->prepare('INSERT INTO settings(key, value) VALUES(?, ?) ON CONFLICT(key) DO UPDATE SET value = excluded.value');
    foreach ($values as $k => $v) {
        $st->execute([$k, (string) $v]);
    }
}

/* ------------------------------------------------------------ auth pages */

function admin_setup(): void
{
    $error = null;
    $email = '';
    if (is_post()) {
        csrf_check();
        $email = mb_strtolower(clean_str($_POST['email'] ?? '', 190));
        $name = clean_str($_POST['name'] ?? '', 100);
        $pass = (string) ($_POST['password'] ?? '');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = __('Введите корректный e-mail.');
        } elseif ($pass !== (string) ($_POST['password2'] ?? '')) {
            $error = __('Пароли не совпадают.');
        } else {
            $error = password_problem($pass);
        }
        if ($error === null && !admin_has_users()) {
            db()->prepare("INSERT INTO users(email, name, password_hash, role) VALUES(?,?,?,'admin')")
                ->execute([$email, $name, password_hash($pass, PASSWORD_DEFAULT)]);
            admin_attempt_login($email, $pass, true);
            flash('ok', __('Администратор создан. Добро пожаловать!'));
            admin_redirect('dashboard');
        }
    }
    admin_view('setup', ['error' => $error, 'email' => $email, 'title' => __('Первичная настройка')], false);
}

function admin_login(): void
{
    if (admin_user()) {
        admin_redirect('dashboard');
    }
    $error = null;
    $email = '';
    if (!is_post() && ($_SESSION['login_notice'] ?? '') === 'expired') {
        $error = __('Сессия истекла, поэтому изменения не сохранились. Войдите снова и повторите действие.');
    }
    unset($_SESSION['login_notice']);
    if (is_post()) {
        csrf_check();
        $email = clean_str($_POST['email'] ?? '', 190);
        $error = admin_attempt_login($email, (string) ($_POST['password'] ?? ''));
        if ($error === null) {
            admin_redirect('dashboard');
        }
    }
    admin_view('login', ['error' => $error, 'email' => $email, 'title' => __('Вход')], false);
}

function admin_do_logout(): void
{
    if (is_post()) {
        admin_logout();
    }
    header('Location: ' . admin_url('login'), true, 303);
    exit;
}

/* ------------------------------------------------------------- dashboard */

function admin_dashboard(): void
{
    $stats = [
        'products' => (int) db()->query('SELECT COUNT(*) FROM products WHERE is_active = 1')->fetchColumn(),
        'hidden'   => (int) db()->query('SELECT COUNT(*) FROM products WHERE is_active = 0')->fetchColumn(),
        'new'      => (int) db()->query("SELECT COUNT(*) FROM requests WHERE status = 'new'")->fetchColumn(),
        'total'    => (int) db()->query('SELECT COUNT(*) FROM requests')->fetchColumn(),
    ];
    $latest = db()->query('SELECT * FROM requests ORDER BY id DESC LIMIT 6')->fetchAll();
    $warnings = [];
    if (!is_https()) {
        $warnings[] = __('Сайт открыт без HTTPS. После установки SSL включите перенаправление на HTTPS в public/.htaccess.');
    }
    if (!is_writable($GLOBALS['config']['upload_dir'])) {
        $warnings[] = __('Папка public/uploads/products недоступна для записи — загрузка изображений не будет работать.');
    }
    admin_view('dashboard', ['title' => __('Обзор'),'stats' => $stats, 'latest' => $latest, 'warnings' => $warnings]);
}

/* -------------------------------------------------------------- products */

function admin_products(): void
{
    admin_view('products', ['title' => __('Товары'),'products' => products(true)]);
}

function reserved_slugs(): array
{
    $pages = array_map(fn($f) => basename($f, '.php'), glob(TEMPLATE_PATH . '/pages/*.php') ?: []);
    foreach (page_slugs() as $slugs) {
        array_push($pages, ...array_values($slugs));
    }
    $langs = array_keys(languages());
    return array_merge($pages, $langs, ['index', 'admin', 'api', 'assets', 'uploads', 'sitemap', 'robots', '404']);
}

function slugify(string $text): string
{
    $map = ['ə' => 'e', 'Ə' => 'e', 'ı' => 'i', 'İ' => 'i', 'ş' => 's', 'Ş' => 's', 'ç' => 'c', 'Ç' => 'c', 'ğ' => 'g', 'Ğ' => 'g',
        'ö' => 'o', 'Ö' => 'o', 'ü' => 'u', 'Ü' => 'u', '+' => '-plus'];
    $text = mb_strtolower(strtr($text, $map));
    if (function_exists('transliterator_transliterate')) {
        $text = (string) transliterator_transliterate('Any-Latin; Latin-ASCII', $text);
    }
    $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? '';
    return trim($text, '-');
}

/** "label | value" lines <-> [[label, value], ...] */
function pairs_from_text(string $text): array
{
    $out = [];
    foreach (preg_split('/\R/u', $text) ?: [] as $line) {
        if (trim($line) === '') {
            continue;
        }
        [$a, $b] = array_pad(array_map('trim', explode('|', $line, 2)), 2, '');
        $out[] = [mb_substr($a, 0, 150), mb_substr($b, 0, 150)];
        if (count($out) >= 20) {
            break;
        }
    }
    return $out;
}

function pairs_to_text(array $pairs): string
{
    return implode("\n", array_map(fn($p) => $p[0] . ' | ' . $p[1], $pairs));
}

function admin_product_edit(): void
{
    $id = isset($_GET['id']) ? (int) $_GET['id'] : null;
    if ($id && admin_lang() !== default_lang()) {
        admin_product_translate($id, admin_lang());
        return;
    }
    $product = null;
    if ($id) {
        $st = db()->prepare('SELECT * FROM products WHERE id = ?');
        $st->execute([$id]);
        $row = $st->fetch();
        if (!$row) {
            flash('error', __('Товар не найден.'));
            admin_redirect('products');
        }
        $product = product_decode($row, default_lang());
    }
    $errors = [];
    $form = $product ?? [
        'slug' => '', 'name' => '', 'full_title' => '', 'product_name' => '', 'category' => 'dolgular', 'card_subtitle' => '',
        'related_tag' => '', 'kicker' => '', 'subtitle' => '', 'description' => '', 'specs' => [], 'img_front' => '', 'img_back' => '',
        'img_card' => '', 'img_alt' => '', 'use_title' => '', 'use_text' => '', 'why_title' => '', 'why_text' => '', 'brief_text' => '',
        'brief_facts' => [], 'meta_title' => '', 'meta_description' => '',
        'sort_order' => (int) db()->query('SELECT COALESCE(MAX(sort_order), 0) + 1 FROM products')->fetchColumn(), 'is_active' => 1,
    ];

    if (is_post()) {
        $limits = ['name' => 80, 'full_title' => 120, 'product_name' => 160, 'card_subtitle' => 120, 'related_tag' => 80,
            'kicker' => 160, 'subtitle' => 160, 'description' => 2000, 'img_alt' => 200, 'use_title' => 200, 'use_text' => 3000,
            'why_title' => 200, 'why_text' => 3000, 'brief_text' => 3000, 'meta_title' => 160, 'meta_description' => 320];
        foreach ($limits as $k => $max) {
            $form[$k] = clean_str($_POST[$k] ?? '', $max);
        }
        $form['category'] = array_key_exists($_POST['category'] ?? '', product_categories()) ? $_POST['category'] : 'diger';
        $form['specs'] = pairs_from_text((string) ($_POST['specs'] ?? ''));
        $form['brief_facts'] = pairs_from_text((string) ($_POST['brief_facts'] ?? ''));
        $form['sort_order'] = max(0, min(9999, (int) ($_POST['sort_order'] ?? 0)));
        $form['is_active'] = isset($_POST['is_active']) ? 1 : 0;

        if ($form['name'] === '') {
            $errors[] = __('Укажите название товара.');
        }
        $slug = slugify(clean_str($_POST['slug'] ?? '', 80));
        if ($slug === '') {
            $slug = 'beautymax-' . slugify($form['name']);
        }
        $form['slug'] = $slug;
        if (!preg_match('/^[a-z0-9]+(-[a-z0-9]+)*$/', $slug) || strlen($slug) > 80) {
            $errors[] = __('Адрес страницы (slug) может содержать только латинские буквы, цифры и дефисы.');
        } elseif (in_array($slug, reserved_slugs(), true)) {
            $errors[] = __('Этот адрес занят страницей сайта. Выберите другой.');
        } else {
            $st = db()->prepare('SELECT id FROM products WHERE slug = ? AND id != ?');
            $st->execute([$slug, $id ?? 0]);
            if ($st->fetch()) {
                $errors[] = __('Товар с таким адресом уже существует.');
            }
        }

        $newFiles = [];
        foreach (['img_front', 'img_back', 'img_card'] as $field) {
            if (!empty($_FILES[$field]) && ($_FILES[$field]['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                $res = admin_upload_image($_FILES[$field]);
                if (isset($res['error'])) {
                    $errors[] = $res['error'];
                } else {
                    $newFiles[$field] = $res['path'];
                }
            }
        }
        if (isset($_POST['remove_img_back']) && !isset($newFiles['img_back'])) {
            $newFiles['img_back'] = '';
        }
        if (isset($_POST['remove_img_card']) && !isset($newFiles['img_card'])) {
            $newFiles['img_card'] = '';
        }
        if ($form['img_front'] === '' && empty($newFiles['img_front'])) {
            $errors[] = __('Загрузите основное фото товара (лицевая сторона).');
        }

        if ($errors) {
            foreach ($newFiles as $path) {
                delete_uploaded($path);
            }
        } else {
            foreach ($newFiles as $field => $path) {
                if ($form[$field] !== $path) {
                    delete_uploaded($form[$field]);
                }
                $form[$field] = $path;
            }
            $save = $form;
            $save['specs'] = json_encode($form['specs'], JSON_UNESCAPED_UNICODE);
            $save['brief_facts'] = json_encode($form['brief_facts'], JSON_UNESCAPED_UNICODE);
            $id = product_save($save, $id);
            flash('ok', __('Товар сохранён.'));
            admin_redirect('product_edit', ['id' => $id]);
        }
    }
    admin_view('product_form', [
        'title' => $product ? __('Товар: {name}', ['{name}' => $product['name']]) : __('Новый товар'),
        'form' => $form, 'id' => $id, 'errors' => $errors,
    ]);
}

/** RU / EN texts of a product. Photos, address, category and order are shared by all languages. */
function admin_product_translate(int $id, string $lang): void
{
    $st = db()->prepare('SELECT * FROM products WHERE id = ?');
    $st->execute([$id]);
    $row = $st->fetch();
    if (!$row) {
        flash('error', __('Товар не найден.'));
        admin_redirect('products');
    }
    $base = product_decode($row, default_lang());
    $form = array_fill_keys(product_i18n_fields(), '');
    $form['specs'] = $form['brief_facts'] = [];
    $form = array_replace($form, product_translation($id, $lang));
    if (is_post()) {
        $limits = ['product_name' => 160, 'card_subtitle' => 120, 'related_tag' => 80, 'kicker' => 160, 'subtitle' => 160,
            'description' => 2000, 'img_alt' => 200, 'use_title' => 200, 'use_text' => 3000, 'why_title' => 200, 'why_text' => 3000,
            'brief_text' => 3000, 'meta_title' => 160, 'meta_description' => 320];
        foreach ($limits as $k => $max) {
            $form[$k] = clean_str($_POST[$k] ?? '', $max);
        }
        $form['specs'] = pairs_from_text((string) ($_POST['specs'] ?? ''));
        $form['brief_facts'] = pairs_from_text((string) ($_POST['brief_facts'] ?? ''));
        db()->prepare('INSERT INTO product_translations(product_id, lang, data, updated_at) VALUES(?,?,?,CURRENT_TIMESTAMP)
            ON CONFLICT(product_id, lang) DO UPDATE SET data = excluded.data, updated_at = CURRENT_TIMESTAMP')
            ->execute([$id, $lang, json_encode($form, JSON_UNESCAPED_UNICODE)]);
        flash('ok', __('Перевод сохранён ({lang}).', ['{lang}' => languages()[$lang]['code']]));
        admin_redirect('product_edit', ['id' => $id, 'lang' => $lang]);
    }
    admin_view('product_i18n_form', ['title' => __('Товар: {name}', ['{name}' => $base['name']]) . ' — ' . languages()[$lang]['code'],
        'form' => $form, 'base' => $base, 'id' => $id, 'lang' => $lang]);
}

function admin_product_delete(): void
{
    if (!is_post()) {
        admin_redirect('products');
    }
    $id = (int) ($_POST['id'] ?? 0);
    $st = db()->prepare('SELECT img_front, img_back, img_card FROM products WHERE id = ?');
    $st->execute([$id]);
    if ($row = $st->fetch()) {
        db()->prepare('DELETE FROM products WHERE id = ?')->execute([$id]);
        foreach ($row as $path) {
            delete_uploaded((string) $path);
        }
        flash('ok', __('Товар удалён.'));
    }
    admin_redirect('products');
}

function admin_product_toggle(): void
{
    if (is_post()) {
        db()->prepare('UPDATE products SET is_active = 1 - is_active, updated_at = CURRENT_TIMESTAMP WHERE id = ?')->execute([(int) ($_POST['id'] ?? 0)]);
        flash('ok', __('Видимость товара изменена.'));
    }
    admin_redirect('products');
}

/**
 * Validates an uploaded image and re-encodes it with GD (which also strips any
 * embedded payload). Returns ['path' => '/uploads/...'] or ['error' => '...'].
 */
function admin_upload_image(array $file, ?string $dir = null, ?string $url = null, string $prefix = ''): array
{
    $cfg = $GLOBALS['config'];
    $dir ??= $cfg['upload_dir'];
    $url ??= $cfg['upload_url'];
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
        return ['error' => __('Не удалось загрузить файл {name}.', ['{name}' => e($file['name'] ?? '')])];
    }
    if ($file['size'] > $cfg['upload_max_bytes']) {
        return ['error' => __('Файл слишком большой (максимум {mb} МБ).', ['{mb}' => round($cfg['upload_max_bytes'] / 1048576)])];
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $info = @getimagesize($file['tmp_name']);
    if (!isset($allowed[$mime]) || !$info || $info[0] < 50 || $info[1] < 50 || $info[0] > 8000 || $info[1] > 8000) {
        return ['error' => __('Допустимы только изображения JPG, PNG или WEBP.')];
    }
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    $name = ($prefix !== '' ? $prefix . '-' : date('Ymd') . '-') . bin2hex(random_bytes($prefix !== '' ? 3 : 8));

    if (function_exists('imagecreatefromstring') && function_exists('imagewebp')) {
        $img = @imagecreatefromstring((string) file_get_contents($file['tmp_name']));
        if ($img === false) {
            return ['error' => __('Изображение повреждено.')];
        }
        $w = imagesx($img);
        $h = imagesy($img);
        $max = 2000;
        if (max($w, $h) > $max) {
            $ratio = $max / max($w, $h);
            $resized = imagecreatetruecolor((int) round($w * $ratio), (int) round($h * $ratio));
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
            imagecopyresampled($resized, $img, 0, 0, 0, 0, imagesx($resized), imagesy($resized), $w, $h);
            imagedestroy($img);
            $img = $resized;
        } else {
            imagepalettetotruecolor($img);
            imagealphablending($img, false);
            imagesavealpha($img, true);
        }
        $target = "$dir/$name.webp";
        imagewebp($img, $target, 86);
        imagedestroy($img);
        $ext = 'webp';
    } else {
        $ext = $allowed[$mime];
        $target = "$dir/$name.$ext";
        if (!move_uploaded_file($file['tmp_name'], $target)) {
            return ['error' => __('Не удалось сохранить файл.')];
        }
    }
    @chmod($target, 0644);
    return ['path' => rtrim($url, '/') . "/$name.$ext"];
}

/** Deletes a file only if it lives in the uploads folder (never theme assets). */
function delete_uploaded(string $path): void
{
    $base = rtrim($GLOBALS['config']['upload_url'], '/') . '/';
    if ($path === '' || !str_starts_with($path, $base)) {
        return;
    }
    $file = $GLOBALS['config']['upload_dir'] . '/' . basename($path);
    if (is_file($file)) {
        @unlink($file);
    }
}

/* ----------------------------------------------------------------- pages */

function admin_pages(): void
{
    $pages = db()->query('SELECT slug, title, meta_description, editable, updated_at FROM pages ORDER BY editable DESC, slug')->fetchAll();
    admin_view('pages', ['title' => __('Страницы'),'pages' => $pages, 'groups' => text_groups()]);
}

/** Removes scripts, event handlers and javascript: URLs from admin HTML. */
function sanitize_page_html(string $html): string
{
    $html = preg_replace('#<(script|iframe|object|embed|style)\b[^>]*>.*?</\1\s*>#is', '', $html) ?? '';
    $html = preg_replace('#<(script|iframe|object|embed|base|meta|link)\b[^>]*/?>#is', '', $html) ?? '';
    $html = preg_replace('#\s+on[a-z]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)#i', '', $html) ?? '';
    $html = preg_replace('#(href|src|action)\s*=\s*(["\']?)\s*(javascript|vbscript|data):#i', '$1=$2#', $html) ?? '';
    return $html;
}

function admin_page_edit(): void
{
    $slug = (string) ($_GET['slug'] ?? '');
    $lang = admin_lang();
    $base = page_get($slug, default_lang());
    if (!$base) {
        flash('error', __('Страница не найдена.'));
        admin_redirect('pages');
    }
    $isBase = $lang === default_lang();
    // For RU / EN the form shows the translation; empty fields fall back to Azerbaijani on the site.
    $page = $isBase ? $base : ['slug' => $slug, 'editable' => $base['editable']] + (page_translation($slug, $lang) ?? ['title' => '', 'meta_description' => '', 'content' => null]);
    $errors = [];
    if (is_post()) {
        $page['title'] = clean_str($_POST['title'] ?? '', 160);
        $page['meta_description'] = clean_str($_POST['meta_description'] ?? '', 320);
        if ($isBase && $page['title'] === '') {
            $errors[] = __('Заголовок (title) не может быть пустым.');
        }
        if ($page['editable']) {
            $raw = is_string($_POST['content'] ?? null) ? $_POST['content'] : '';
            $page['content'] = sanitize_page_html(mb_substr($raw, 0, 200000));
        }
        if (!$errors) {
            if ($isBase) {
                db()->prepare('UPDATE pages SET title = ?, meta_description = ?, content = ?, updated_at = CURRENT_TIMESTAMP WHERE slug = ?')
                    ->execute([$page['title'], $page['meta_description'], $page['content'], $slug]);
            } else {
                db()->prepare('INSERT INTO page_translations(slug, lang, title, meta_description, content, updated_at) VALUES(?,?,?,?,?,CURRENT_TIMESTAMP)
                    ON CONFLICT(slug, lang) DO UPDATE SET title = excluded.title, meta_description = excluded.meta_description,
                    content = excluded.content, updated_at = CURRENT_TIMESTAMP')
                    ->execute([$slug, $lang, $page['title'], $page['meta_description'], $page['editable'] ? $page['content'] : null]);
            }
            flash('ok', __('Страница сохранена ({lang}).', ['{lang}' => languages()[$lang]['code']]));
            admin_redirect('page_edit', ['slug' => $slug, 'lang' => $lang]);
        }
    }
    admin_view('page_form', ['title' => __('Страница: {name}', ['{name}' => text_groups()[$slug][0] ?? $slug]),'page' => $page, 'base' => $base,
        'lang' => $lang, 'errors' => $errors]);
}

/* -------------------------------------------------------------- requests */

function admin_requests(): void
{
    $status = in_array($_GET['status'] ?? '', ['new', 'done'], true) ? $_GET['status'] : '';
    $type = in_array($_GET['type'] ?? '', ['supply', 'dealer'], true) ? $_GET['type'] : '';
    $where = [];
    $args = [];
    if ($status) { $where[] = 'status = ?'; $args[] = $status; }
    if ($type) { $where[] = 'type = ?'; $args[] = $type; }
    $page = max(1, (int) ($_GET['p'] ?? 1));
    $per = 30;
    $sqlWhere = $where ? ' WHERE ' . implode(' AND ', $where) : '';
    $st = db()->prepare('SELECT COUNT(*) FROM requests' . $sqlWhere);
    $st->execute($args);
    $total = (int) $st->fetchColumn();
    $st = db()->prepare('SELECT * FROM requests' . $sqlWhere . ' ORDER BY id DESC LIMIT ' . $per . ' OFFSET ' . (($page - 1) * $per));
    $st->execute($args);
    admin_view('requests', ['title' => __('Заявки с сайта'),'rows' => $st->fetchAll(), 'status' => $status, 'type' => $type,
        'page' => $page, 'pages' => max(1, (int) ceil($total / $per)), 'total' => $total,
        'all' => (int) db()->query('SELECT COUNT(*) FROM requests')->fetchColumn(),
        'unread' => (int) db()->query("SELECT COUNT(*) FROM requests WHERE status = 'new'")->fetchColumn()]);
}

/** Where to go back after a quick action: the list (with its filters) or the request page. */
function requests_back(int $id): void
{
    $back = (string) ($_POST['back'] ?? '');
    if ($back === 'list') {
        $q = [];
        foreach (['status', 'type', 'p'] as $k) {
            $v = (string) ($_POST['f_' . $k] ?? '');
            if ($v !== '' && preg_match('/^[a-z0-9]{1,10}$/', $v)) {
                $q[$k] = $v;
            }
        }
        admin_redirect('requests', $q);
    }
    $id ? admin_redirect('request_view', ['id' => $id]) : admin_redirect('requests');
}

function admin_requests_read_all(): void
{
    if (is_post()) {
        $n = db()->exec("UPDATE requests SET status = 'done' WHERE status = 'new'");
        flash('ok', $n ? __('Отмечено прочитанными: {n}.', ['{n}' => $n]) : __('Новых заявок нет.'));
    }
    admin_redirect('requests');
}

function request_find(int $id): ?array
{
    $st = db()->prepare('SELECT * FROM requests WHERE id = ?');
    $st->execute([$id]);
    return $st->fetch() ?: null;
}

function admin_request_view(): void
{
    $row = request_find((int) ($_GET['id'] ?? 0));
    if (!$row) {
        flash('error', __('Заявка не найдена.'));
        admin_redirect('requests');
    }
    admin_view('request_view', ['title' => __('Заявка №{id}', ['{id}' => $row['id']]),'row' => $row, 'data' => json_decode($row['data'], true) ?: []]);
}

function admin_request_status(): void
{
    if (is_post()) {
        $id = (int) ($_POST['id'] ?? 0);
        $status = ($_POST['status'] ?? '') === 'done' ? 'done' : 'new';
        db()->prepare('UPDATE requests SET status = ? WHERE id = ?')->execute([$status, $id]);
        flash('ok', $status === 'done' ? __('Заявка отмечена прочитанной.') : __('Заявка снова отмечена как новая.'));
        requests_back($id);
    }
    admin_redirect('requests');
}

function admin_request_delete(): void
{
    if (is_post()) {
        db()->prepare('DELETE FROM requests WHERE id = ?')->execute([(int) ($_POST['id'] ?? 0)]);
        flash('ok', __('Заявка удалена.'));
        $_POST['back'] = 'list';
        requests_back(0);
    }
    admin_redirect('requests');
}

function admin_requests_csv(): void
{
    $safe = function ($v): string {
        $v = (string) $v;
        return preg_match('/^[=+\-@\t\r]/', $v) ? "'" . $v : $v; // spreadsheet formula injection guard
    };
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="beautymax-requests-' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF");
    fputcsv($out, ['ID', __('Дата'), __('Тип'), __('Статус'), __('Имя'), __('Компания'), __('Телефон'), 'E-mail', __('Товар'), __('Подробности')], ';');
    foreach (db()->query('SELECT * FROM requests ORDER BY id DESC') as $r) {
        $details = [];
        foreach (json_decode($r['data'], true) ?: [] as $k => $v) {
            $details[] = "$k: $v";
        }
        fputcsv($out, array_map($safe, [$r['id'], $r['created_at'], $r['type'] === 'dealer' ? __('Дилерство') : __('Поставка'),
            $r['status'] === 'done' ? __('Прочитана') : __('Новая'),$r['name'], $r['company'], $r['phone'], $r['email'], $r['product'],
            implode('; ', $details)]), ';');
    }
    fclose($out);
    exit;
}

/* -------------------------------------------------------------- settings */

function admin_settings(): void
{
    $values = settings();
    $errors = [];
    if (is_post()) {
        $in = [
            'site_name' => clean_str($_POST['site_name'] ?? '', 120),
            'site_url'  => rtrim(clean_str($_POST['site_url'] ?? '', 255), '/'),
            'gtm_id'    => strtoupper(clean_str($_POST['gtm_id'] ?? '', 20)),
        ];
        foreach (array_keys(languages()) as $l) {
            if ($l !== default_lang()) {
                $in['site_name_' . $l] = clean_str($_POST['site_name_' . $l] ?? '', 120);
            }
        }
        if ($in['site_name'] === '') $errors[] = __('Укажите название сайта.');
        if (!filter_var($in['site_url'], FILTER_VALIDATE_URL) || !preg_match('#^https?://#', $in['site_url'])) $errors[] = __('Адрес сайта должен начинаться с https://');
        if ($in['gtm_id'] !== '' && !preg_match('/^GTM-[A-Z0-9]{4,12}$/', $in['gtm_id'])) $errors[] = __('ID Google Tag Manager должен иметь вид GTM-XXXXXXX.');
        $values = array_replace($values, $in);
        if (!$errors) {
            settings_save($in);
            flash('ok', __('Настройки сохранены.'));
            admin_redirect('settings');
        }
    }
    admin_view('settings', ['title' => __('Сайт и SEO'),'values' => $values, 'errors' => $errors]);
}

/* --------------------------------------------------------------- account */

function admin_account(): void
{
    $user = admin_user();
    $errors = [];
    if (is_post()) {
        $st = db()->prepare('SELECT password_hash FROM users WHERE id = ?');
        $st->execute([$user['id']]);
        $hash = (string) $st->fetchColumn();
        if (!password_verify((string) ($_POST['current_password'] ?? ''), $hash)) {
            $errors[] = __('Текущий пароль введён неверно.');
        }
        $email = mb_strtolower(clean_str($_POST['email'] ?? '', 190));
        $name = clean_str($_POST['name'] ?? '', 100);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = __('Введите корректный e-mail.');
        } elseif (user_email_taken($email, (int) $user['id'])) {
            $errors[] = __('Этот e-mail уже используется другим пользователем.');
        }
        $new = (string) ($_POST['new_password'] ?? '');
        if ($new !== '') {
            if ($new !== (string) ($_POST['new_password2'] ?? '')) {
                $errors[] = __('Новые пароли не совпадают.');
            } elseif ($p = password_problem($new)) {
                $errors[] = $p;
            }
        }
        if (!$errors) {
            db()->prepare('UPDATE users SET email = ?, name = ? WHERE id = ?')->execute([$email, $name, $user['id']]);
            if ($new !== '') {
                db()->prepare('UPDATE users SET password_hash = ? WHERE id = ?')->execute([password_hash($new, PASSWORD_DEFAULT), $user['id']]);
                user_bump_epoch((int) $user['id']); // other open sessions of this user end
                session_regenerate_id(true);
            }
            flash('ok', __('Профиль обновлён.'));
            admin_redirect('account');
        }
        $user['email'] = $email;
        $user['name'] = $name;
    }
    admin_view('account', ['title' => __('Профиль'),'user' => $user, 'errors' => $errors]);
}
