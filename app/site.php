<?php
declare(strict_types=1);

/** Public routing: pages, product pages, sitemap, robots, form API, legacy redirects. */
function site_dispatch(string $path): void
{
    $path = '/' . ltrim(rawurldecode($path), '/');

    // Other languages: /ru/…, /en/… (Azerbaijani has no prefix).
    if (preg_match('#^/([a-z]{2})(/.*)?$#', $path, $m) && $m[1] !== default_lang() && is_lang($m[1])) {
        if (($m[2] ?? '') === '') {
            redirect_permanent('/' . $m[1] . '/');
        }
        set_lang($m[1]);
        $path = $m[2];
    } elseif (preg_match('#^/az(?:/(.*))?$#', $path, $m)) {
        // Old URLs of the original site lived under /az/ — keep their SEO value.
        redirect_permanent(lang_url(clean_path('/' . ($m[1] ?? ''))));
    }
    // Pages have clean addresses (/mehsullar). Old ones — /urunler.html, /index.html,
    // /mehsullar/ — answer with a permanent redirect so links and rankings carry over.
    if ($path !== '/' && clean_path($path) !== $path) {
        redirect_permanent(lang_url(clean_path($path)));
    }

    if ($path === '/') {
        show_page('index');
        return;
    }
    if (lang() === default_lang()) {
        switch ($path) {
            case '/sitemap.xml':
                sitemap();
                return;
            case '/robots.txt':
                robots();
                return;
            case '/api/request':
                api_request();
                return;
        }
    }

    if (preg_match('#^/([a-z0-9-]+)$#', $path, $m)) {
        $slug = $m[1];
        if ($product = product_by_slug($slug)) {
            $GLOBALS['page_path'] = $path;
            render('product.php', ['product' => $product, 'current_slug' => 'urunler']);
            return;
        }
        $key = page_key($slug);
        if ($key !== null && is_file(TEMPLATE_PATH . "/pages/$key.php")) {
            if (page_slug($key) !== $slug) {
                // The old Turkish address (/urunler) or another language's (/products on
                // the Azerbaijani site): send to this language's address.
                redirect_permanent(lang_url('/' . $key));
            }
            show_page($key);
            return;
        }
    }
    not_found();
}

/**
 * Clean form of a page address: '/urunler.html' and '/urunler/' become '/urunler',
 * '/index.html' and '/index.php' become '/'. Other paths are returned unchanged.
 */
function clean_path(string $path): string
{
    if (preg_match('#^/(?:index\.(?:html|php))?$#', $path)) {
        return '/';
    }
    if (preg_match('#^/([a-z0-9-]+)(?:\.html|/)$#', $path, $m)) {
        return '/' . $m[1];
    }
    return $path;
}

function redirect_permanent(string $to): void
{
    $qs = (string) ($_SERVER['QUERY_STRING'] ?? '');
    header('Location: ' . $to . ($qs !== '' ? '?' . $qs : ''), true, 301);
    exit;
}

function show_page(string $slug): void
{
    $page = page_get($slug) ?? ['slug' => $slug, 'title' => setting('site_name'), 'meta_description' => '', 'content' => ''];
    $GLOBALS['page_path'] = $slug === 'index' ? '/' : '/' . $slug;
    render("pages/$slug.php", ['page' => $page, 'current_slug' => $slug]);
}

function not_found(): void
{
    $GLOBALS['page_path'] = null;
    render('404.php', ['page' => ['title' => text_value('404.003') . ' | ' . setting_l('site_name'), 'meta_description' => text_value('404.004')]], 404);
}

function sitemap(): void
{
    header('Content-Type: application/xml; charset=utf-8');
    $urls = [];
    foreach (db()->query('SELECT slug, updated_at FROM pages ORDER BY slug') as $p) {
        $urls[] = [$p['slug'] === 'index' ? '/' : '/' . $p['slug'], $p['updated_at'], $p['slug'] === 'index' ? '1.0' : '0.6'];
    }
    foreach (products() as $p) {
        $urls[] = ['/' . $p['slug'], $p['updated_at'], '0.8'];
    }
    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">' . "\n";
    foreach ($urls as [$path, $mod, $prio]) {
        $alternates = '';
        foreach (array_keys(languages()) as $code) {
            $alternates .= '<xhtml:link rel="alternate" hreflang="' . $code . '" href="' . e(site_url(lang_url($path, $code))) . '"/>';
        }
        $alternates .= '<xhtml:link rel="alternate" hreflang="x-default" href="' . e(site_url(lang_url($path, default_lang()))) . '"/>';
        foreach (array_keys(languages()) as $code) {
            echo '  <url><loc>' . e(site_url(lang_url($path, $code))) . '</loc><lastmod>' . e(substr((string) $mod, 0, 10))
                . '</lastmod><priority>' . $prio . '</priority>' . $alternates . "</url>\n";
        }
    }
    echo "</urlset>\n";
}

function robots(): void
{
    header('Content-Type: text/plain; charset=utf-8');
    echo "User-agent: *\nDisallow: /admin/\nDisallow: /api/\nAllow: /\n\nSitemap: " . site_url('/sitemap.xml') . "\n";
}

/**
 * Stores supply / dealer requests sent by the site forms (the forms still
 * open e-mail or WhatsApp for the visitor afterwards).
 */
function api_request(): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        header('Allow: POST');
        json_out(['ok' => false, 'error' => 'method'], 405);
    }
    // Only accept same-origin browser submissions.
    $origin = (string) ($_SERVER['HTTP_ORIGIN'] ?? '');
    $host = (string) ($_SERVER['HTTP_HOST'] ?? '');
    if ($origin !== '' && parse_url($origin, PHP_URL_HOST) . (parse_url($origin, PHP_URL_PORT) ? ':' . parse_url($origin, PHP_URL_PORT) : '') !== $host) {
        json_out(['ok' => false, 'error' => 'origin'], 403);
    }
    $raw = file_get_contents('php://input', false, null, 0, 20000) ?: '';
    $in = json_decode($raw, true);
    if (!is_array($in)) {
        json_out(['ok' => false, 'error' => 'invalid'], 400);
    }
    if (clean_str($in['website'] ?? '') !== '') { // honeypot
        json_out(['ok' => true]);
    }
    $type = in_array($in['type'] ?? '', ['supply', 'dealer'], true) ? $in['type'] : 'supply';
    if (!turnstile_verify(is_string($in['cf-turnstile-response'] ?? null) ? $in['cf-turnstile-response'] : '')) {
        json_out(['ok' => false, 'error' => 'captcha'], 403);
    }

    $cfg = $GLOBALS['config'];
    $st = db()->prepare("SELECT COUNT(*) FROM requests WHERE ip = ? AND created_at >= datetime('now', ?)");
    $st->execute([client_ip(), '-' . (int) $cfg['request_window_sec'] . ' seconds']);
    if ((int) $st->fetchColumn() >= (int) $cfg['request_max_per_ip']) {
        json_out(['ok' => false, 'error' => 'rate_limited'], 429);
    }

    $fields = [];
    if (is_lang($in['lang'] ?? null)) {
        $fields['lang'] = $in['lang'];
    }
    foreach (['product', 'quantity', 'type_label', 'company', 'name', 'person', 'phone', 'email', 'city', 'note', 'message'] as $k) {
        $v = clean_str($in[$k] ?? '', in_array($k, ['note', 'message'], true) ? 2000 : 200);
        if ($v !== '') {
            $fields[$k] = $v;
        }
    }
    $name = $fields['name'] ?? ($fields['person'] ?? '');
    $phone = $fields['phone'] ?? '';
    $email = $fields['email'] ?? '';
    if ($name === '' && $phone === '' && $email === '') {
        json_out(['ok' => false, 'error' => 'empty'], 422);
    }
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $email = '';
    }

    db()->prepare('INSERT INTO requests(type, name, company, phone, email, product, data, ip) VALUES(?,?,?,?,?,?,?,?)')
        ->execute([$type, $name, $fields['company'] ?? '', $phone, $email, $fields['product'] ?? '',
            json_encode($fields, JSON_UNESCAPED_UNICODE), client_ip()]);

    // Answer the visitor first, then send the e-mail (SMTP can take a few seconds).
    http_response_code(200);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok' => true]);
    if (function_exists('fastcgi_finish_request')) {
        fastcgi_finish_request();
    }
    notify_new_request($type, $fields);
    exit;
}

function notify_new_request(string $type, array $fields): void
{
    $to = setting('notify_email');
    if ($to === '' || !filter_var($to, FILTER_VALIDATE_EMAIL)) {
        return;
    }
    $labels = ['product' => 'Məhsul', 'quantity' => 'Miqdar', 'type_label' => 'Sorğu növü', 'company' => 'Şirkət / klinika',
        'name' => 'Əlaqədar şəxs', 'person' => 'Əlaqədar şəxs', 'phone' => 'Telefon', 'email' => 'E-poçt', 'city' => 'Şəhər',
        'note' => 'Qeyd', 'message' => 'Mesaj', 'lang' => 'Saytın dili'];
    $title = $type === 'dealer' ? 'Yeni dilerlik müraciəti' : 'Yeni təchizat sorğusu';
    $body = $title . "\n\n";
    foreach ($fields as $k => $v) {
        $body .= ($labels[$k] ?? $k) . ': ' . ($k === 'lang' ? languages()[$v]['code'] : $v) . "\n";
    }
    $body .= "\nBütün müraciətlər: " . site_url('/admin/index.php?section=requests') . "\n";
    $err = send_mail($to, setting('site_name') . ': ' . $title, $body, $fields['email'] ?? '');
    if ($err !== null) {
        error_log('Request notification failed: ' . $err);
    }
}
