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
    if (!$layout) {
        require TEMPLATE_PATH . "/admin/$view.php";
        return;
    }
    ob_start();
    require TEMPLATE_PATH . "/admin/$view.php";
    $content = ob_get_clean();
    require TEMPLATE_PATH . '/admin/layout.php';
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
        admin_redirect('login');
    }
    if (is_post()) {
        csrf_check();
    }
    $routes = [
        'dashboard'      => 'admin_dashboard',
        'products'       => 'admin_products',
        'product_edit'   => 'admin_product_edit',
        'product_delete' => 'admin_product_delete',
        'product_toggle' => 'admin_product_toggle',
        'pages'          => 'admin_pages',
        'page_edit'      => 'admin_page_edit',
        'requests'       => 'admin_requests',
        'request_view'   => 'admin_request_view',
        'request_status' => 'admin_request_status',
        'request_delete' => 'admin_request_delete',
        'requests_csv'   => 'admin_requests_csv',
        'settings'       => 'admin_settings',
        'account'        => 'admin_account',
        'logout'         => 'admin_do_logout',
    ];
    $handler = $routes[$section] ?? null;
    if ($handler === null) {
        http_response_code(404);
        admin_view('notfound', ['title' => 'Не найдено']);
        return;
    }
    $handler();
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
            $error = 'Введите корректный e-mail.';
        } elseif ($pass !== (string) ($_POST['password2'] ?? '')) {
            $error = 'Пароли не совпадают.';
        } else {
            $error = password_problem($pass);
        }
        if ($error === null && !admin_has_users()) {
            db()->prepare('INSERT INTO users(email, name, password_hash) VALUES(?,?,?)')
                ->execute([$email, $name, password_hash($pass, PASSWORD_DEFAULT)]);
            admin_attempt_login($email, $pass);
            flash('ok', 'Администратор создан. Добро пожаловать!');
            admin_redirect('dashboard');
        }
    }
    admin_view('setup', ['error' => $error, 'email' => $email, 'title' => 'Первичная настройка'], false);
}

function admin_login(): void
{
    if (admin_user()) {
        admin_redirect('dashboard');
    }
    $error = null;
    $email = '';
    if (is_post()) {
        csrf_check();
        $email = clean_str($_POST['email'] ?? '', 190);
        $error = admin_attempt_login($email, (string) ($_POST['password'] ?? ''));
        if ($error === null) {
            admin_redirect('dashboard');
        }
    }
    admin_view('login', ['error' => $error, 'email' => $email, 'title' => 'Вход'], false);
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
        $warnings[] = 'Сайт открыт без HTTPS. После установки SSL включите перенаправление на HTTPS в public/.htaccess.';
    }
    if (!is_writable($GLOBALS['config']['upload_dir'])) {
        $warnings[] = 'Папка public/uploads/products недоступна для записи — загрузка изображений не будет работать.';
    }
    admin_view('dashboard', ['title' => 'Панель', 'stats' => $stats, 'latest' => $latest, 'warnings' => $warnings]);
}

/* -------------------------------------------------------------- products */

function admin_products(): void
{
    admin_view('products', ['title' => 'Товары', 'products' => products(true)]);
}

function reserved_slugs(): array
{
    $pages = array_map(fn($f) => basename($f, '.php'), glob(TEMPLATE_PATH . '/pages/*.php') ?: []);
    return array_merge($pages, ['index', 'admin', 'api', 'assets', 'uploads', 'sitemap', 'robots', '404']);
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
    $product = null;
    if ($id) {
        $st = db()->prepare('SELECT * FROM products WHERE id = ?');
        $st->execute([$id]);
        $row = $st->fetch();
        if (!$row) {
            flash('error', 'Товар не найден.');
            admin_redirect('products');
        }
        $product = product_decode($row);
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
            $errors[] = 'Укажите название товара.';
        }
        $slug = slugify(clean_str($_POST['slug'] ?? '', 80));
        if ($slug === '') {
            $slug = 'beautymax-' . slugify($form['name']);
        }
        $form['slug'] = $slug;
        if (!preg_match('/^[a-z0-9]+(-[a-z0-9]+)*$/', $slug) || strlen($slug) > 80) {
            $errors[] = 'Адрес страницы (slug) может содержать только латинские буквы, цифры и дефисы.';
        } elseif (in_array($slug, reserved_slugs(), true)) {
            $errors[] = 'Этот адрес занят страницей сайта. Выберите другой.';
        } else {
            $st = db()->prepare('SELECT id FROM products WHERE slug = ? AND id != ?');
            $st->execute([$slug, $id ?? 0]);
            if ($st->fetch()) {
                $errors[] = 'Товар с таким адресом уже существует.';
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
            $errors[] = 'Загрузите основное фото товара (лицевая сторона).';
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
            flash('ok', 'Товар сохранён.');
            admin_redirect('product_edit', ['id' => $id]);
        }
    }
    admin_view('product_form', [
        'title' => $product ? 'Товар: ' . $product['name'] : 'Новый товар',
        'form' => $form, 'id' => $id, 'errors' => $errors,
    ]);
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
        flash('ok', 'Товар удалён.');
    }
    admin_redirect('products');
}

function admin_product_toggle(): void
{
    if (is_post()) {
        db()->prepare('UPDATE products SET is_active = 1 - is_active, updated_at = CURRENT_TIMESTAMP WHERE id = ?')->execute([(int) ($_POST['id'] ?? 0)]);
        flash('ok', 'Видимость товара изменена.');
    }
    admin_redirect('products');
}

/**
 * Validates an uploaded image and re-encodes it with GD (which also strips any
 * embedded payload). Returns ['path' => '/uploads/...'] or ['error' => '...'].
 */
function admin_upload_image(array $file): array
{
    $cfg = $GLOBALS['config'];
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
        return ['error' => 'Не удалось загрузить файл ' . e($file['name'] ?? '') . '.'];
    }
    if ($file['size'] > $cfg['upload_max_bytes']) {
        return ['error' => 'Файл слишком большой (максимум ' . round($cfg['upload_max_bytes'] / 1048576) . ' МБ).'];
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $info = @getimagesize($file['tmp_name']);
    if (!isset($allowed[$mime]) || !$info || $info[0] < 50 || $info[1] < 50 || $info[0] > 8000 || $info[1] > 8000) {
        return ['error' => 'Допустимы только изображения JPG, PNG или WEBP.'];
    }
    $dir = $cfg['upload_dir'];
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    $name = date('Ymd') . '-' . bin2hex(random_bytes(8));

    if (function_exists('imagecreatefromstring') && function_exists('imagewebp')) {
        $img = @imagecreatefromstring((string) file_get_contents($file['tmp_name']));
        if ($img === false) {
            return ['error' => 'Изображение повреждено.'];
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
            return ['error' => 'Не удалось сохранить файл.'];
        }
    }
    @chmod($target, 0644);
    return ['path' => rtrim($cfg['upload_url'], '/') . "/$name.$ext"];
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
    $pages = db()->query('SELECT slug, title, editable, updated_at FROM pages ORDER BY editable DESC, slug')->fetchAll();
    admin_view('pages', ['title' => 'Страницы', 'pages' => $pages]);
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
    $page = page_get($slug);
    if (!$page) {
        flash('error', 'Страница не найдена.');
        admin_redirect('pages');
    }
    $errors = [];
    if (is_post()) {
        $page['title'] = clean_str($_POST['title'] ?? '', 160);
        $page['meta_description'] = clean_str($_POST['meta_description'] ?? '', 320);
        if ($page['title'] === '') {
            $errors[] = 'Заголовок (title) не может быть пустым.';
        }
        if ($page['editable']) {
            $raw = is_string($_POST['content'] ?? null) ? $_POST['content'] : '';
            $page['content'] = sanitize_page_html(mb_substr($raw, 0, 200000));
        }
        if (!$errors) {
            db()->prepare('UPDATE pages SET title = ?, meta_description = ?, content = ?, updated_at = CURRENT_TIMESTAMP WHERE slug = ?')
                ->execute([$page['title'], $page['meta_description'], $page['content'], $slug]);
            flash('ok', 'Страница сохранена.');
            admin_redirect('page_edit', ['slug' => $slug]);
        }
    }
    admin_view('page_form', ['title' => 'Страница: ' . $slug, 'page' => $page, 'errors' => $errors]);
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
    admin_view('requests', ['title' => 'Заявки', 'rows' => $st->fetchAll(), 'status' => $status, 'type' => $type,
        'page' => $page, 'pages' => max(1, (int) ceil($total / $per)), 'total' => $total]);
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
        flash('error', 'Заявка не найдена.');
        admin_redirect('requests');
    }
    admin_view('request_view', ['title' => 'Заявка №' . $row['id'], 'row' => $row, 'data' => json_decode($row['data'], true) ?: []]);
}

function admin_request_status(): void
{
    if (is_post()) {
        $status = ($_POST['status'] ?? '') === 'done' ? 'done' : 'new';
        db()->prepare('UPDATE requests SET status = ? WHERE id = ?')->execute([$status, (int) ($_POST['id'] ?? 0)]);
        flash('ok', $status === 'done' ? 'Заявка отмечена как обработанная.' : 'Заявка снова отмечена как новая.');
        admin_redirect('request_view', ['id' => (int) ($_POST['id'] ?? 0)]);
    }
    admin_redirect('requests');
}

function admin_request_delete(): void
{
    if (is_post()) {
        db()->prepare('DELETE FROM requests WHERE id = ?')->execute([(int) ($_POST['id'] ?? 0)]);
        flash('ok', 'Заявка удалена.');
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
    fputcsv($out, ['ID', 'Дата', 'Тип', 'Статус', 'Имя', 'Компания', 'Телефон', 'E-mail', 'Товар', 'Подробности'], ';');
    foreach (db()->query('SELECT * FROM requests ORDER BY id DESC') as $r) {
        $details = [];
        foreach (json_decode($r['data'], true) ?: [] as $k => $v) {
            $details[] = "$k: $v";
        }
        fputcsv($out, array_map($safe, [$r['id'], $r['created_at'], $r['type'] === 'dealer' ? 'Дилерство' : 'Поставка',
            $r['status'] === 'done' ? 'Обработана' : 'Новая', $r['name'], $r['company'], $r['phone'], $r['email'], $r['product'],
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
        $in = [];
        foreach (array_keys(default_settings()) as $k) {
            $in[$k] = clean_str($_POST[$k] ?? '', $k === 'wa_text' ? 500 : 255);
        }
        $in['wa_number'] = preg_replace('/\D+/', '', $in['wa_number']);
        $in['gtm_id'] = strtoupper($in['gtm_id']);
        if ($in['site_name'] === '') $errors[] = 'Укажите название сайта.';
        if (!filter_var($in['site_url'], FILTER_VALIDATE_URL) || !preg_match('#^https?://#', $in['site_url'])) $errors[] = 'Адрес сайта должен начинаться с https://';
        if (!preg_match('/^\+?[\d\s()-]{7,20}$/', $in['phone'])) $errors[] = 'Телефон указан неверно.';
        if (strlen($in['wa_number']) < 8) $errors[] = 'Номер WhatsApp — только цифры с кодом страны (например 994555448080).';
        if (!filter_var($in['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'E-mail указан неверно.';
        if ($in['notify_email'] !== '' && !filter_var($in['notify_email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'E-mail для уведомлений указан неверно.';
        if ($in['maps_url'] !== '' && !preg_match('#^https://#', $in['maps_url'])) $errors[] = 'Ссылка на карту должна начинаться с https://';
        if ($in['gtm_id'] !== '' && !preg_match('/^GTM-[A-Z0-9]{4,12}$/', $in['gtm_id'])) $errors[] = 'ID Google Tag Manager должен иметь вид GTM-XXXXXXX.';
        $in['site_url'] = rtrim($in['site_url'], '/');
        $values = array_replace($values, $in);
        if (!$errors) {
            $st = db()->prepare('INSERT INTO settings(key, value) VALUES(?, ?) ON CONFLICT(key) DO UPDATE SET value = excluded.value');
            foreach ($in as $k => $v) {
                $st->execute([$k, $v]);
            }
            flash('ok', 'Настройки сохранены.');
            admin_redirect('settings');
        }
    }
    admin_view('settings', ['title' => 'Настройки', 'values' => $values, 'errors' => $errors]);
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
            $errors[] = 'Текущий пароль введён неверно.';
        }
        $email = mb_strtolower(clean_str($_POST['email'] ?? '', 190));
        $name = clean_str($_POST['name'] ?? '', 100);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Введите корректный e-mail.';
        }
        $new = (string) ($_POST['new_password'] ?? '');
        if ($new !== '') {
            if ($new !== (string) ($_POST['new_password2'] ?? '')) {
                $errors[] = 'Новые пароли не совпадают.';
            } elseif ($p = password_problem($new)) {
                $errors[] = $p;
            }
        }
        if (!$errors) {
            db()->prepare('UPDATE users SET email = ?, name = ? WHERE id = ?')->execute([$email, $name, $user['id']]);
            if ($new !== '') {
                db()->prepare('UPDATE users SET password_hash = ? WHERE id = ?')->execute([password_hash($new, PASSWORD_DEFAULT), $user['id']]);
                session_regenerate_id(true);
            }
            flash('ok', 'Профиль обновлён.');
            admin_redirect('account');
        }
        $user['email'] = $email;
        $user['name'] = $name;
    }
    admin_view('account', ['title' => 'Профиль', 'user' => $user, 'errors' => $errors]);
}
