<?php
declare(strict_types=1);

/*
 * Language of the admin panel interface (RU / EN / AZ).
 *
 * The interface is written in Russian; every visible phrase goes through __().
 * The Russian text is the key: app/admin/lang/en.php and az.php map it to the
 * translation. A phrase missing from a dictionary is shown in Russian.
 *
 * Not to be confused with admin_lang(): that is the language of the SITE
 * content being edited (the AZ / RU / EN tabs in Texts, Pages, Products).
 */

const ADMIN_UI_COOKIE = 'bm_admin_ui';

/** Interface languages: code => label on the switcher. */
function admin_ui_langs(): array
{
    return ['ru' => 'RU', 'en' => 'EN', 'az' => 'AZ'];
}

function admin_ui_lang(): string
{
    static $lang = null;
    if ($lang === null) {
        $c = (string) ($_COOKIE[ADMIN_UI_COOKIE] ?? '');
        $lang = isset(admin_ui_langs()[$c]) ? $c : 'ru';
    }
    return $lang;
}

/**
 * Translate an interface phrase. Placeholders use braces:
 * __('Товар: {name}', ['{name}' => $title]).
 */
function __(string $text, array $vars = []): string
{
    static $dict = [];
    $lang = admin_ui_lang();
    if ($lang !== 'ru') {
        if (!isset($dict[$lang])) {
            $file = APP_PATH . "/admin/lang/$lang.php";
            $dict[$lang] = is_file($file) ? (array) require $file : [];
        }
        $t = $dict[$lang][$text] ?? '';
        if ($t !== '') {
            $text = $t;
        }
    }
    return $vars ? strtr($text, $vars) : $text;
}

/**
 * ?ui=en on any admin address switches the interface language: the choice is
 * kept in a cookie for a year and the page reloads without the parameter.
 */
function admin_ui_switch(): void
{
    $ui = $_GET['ui'] ?? null;
    if (!is_string($ui) || !isset(admin_ui_langs()[$ui]) || ($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
        return;
    }
    setcookie(ADMIN_UI_COOKIE, $ui, [
        'expires'  => time() + 365 * 86400,
        'path'     => '/admin',
        'secure'   => is_https(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    $params = $_GET;
    unset($params['ui']);
    header('Location: /admin/index.php' . ($params ? '?' . http_build_query($params) : ''), true, 303);
    exit;
}

/** Address of the current admin page in another interface language. */
function admin_ui_url(string $lang): string
{
    return '/admin/index.php?' . http_build_query(['ui' => $lang] + array_diff_key($_GET, ['ui' => 1]));
}

/** RU / EN / AZ switcher for the admin header and the login page. */
function admin_ui_switcher(): string
{
    $out = '<nav class="ui-lang" aria-label="' . e(__('Язык интерфейса')) . '">';
    foreach (admin_ui_langs() as $code => $label) {
        $out .= '<a href="' . e(admin_ui_url($code)) . '" lang="' . $code . '"'
            . ($code === admin_ui_lang() ? ' class="on" aria-current="true"' : '') . '>' . $label . '</a>';
    }
    return $out . '</nav>';
}
