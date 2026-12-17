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

function product_decode(array $p): array
{
    $p['specs'] = json_decode($p['specs'] ?: '[]', true) ?: [];
    $p['brief_facts'] = json_decode($p['brief_facts'] ?: '[]', true) ?: [];
    if ($p['full_title'] === '') {
        $p['full_title'] = 'BeautyMax ' . $p['name'];
    }
    return $p;
}

/** Active products in display order (cached per request). */
function products(bool $includeHidden = false): array
{
    static $cache = [];
    $key = $includeHidden ? 'all' : 'active';
    if (!isset($cache[$key])) {
        $sql = 'SELECT * FROM products' . ($includeHidden ? '' : ' WHERE is_active = 1') . ' ORDER BY sort_order, id';
        $cache[$key] = array_map('product_decode', db()->query($sql)->fetchAll());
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

function page_get(string $slug): ?array
{
    $st = db()->prepare('SELECT * FROM pages WHERE slug = ?');
    $st->execute([$slug]);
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
        '{{wa_text}}'       => rawurlencode($s['wa_text']),
        '{{email}}'         => e($s['email']),
        '{{address}}'       => e($s['address']),
        '{{address_upper}}' => e(mb_strtoupper($s['address'])),
        '{{maps_url}}'      => e($s['maps_url']),
        '{{site_url}}'      => e(rtrim($s['site_url'], '/')),
        '{{site_name}}'     => e($s['site_name']),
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
    echo strtr($html, token_map());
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
