<?php
declare(strict_types=1);

/*
 * "Тексты сайта": every visible text and picture of the page templates has a key.
 * Default values live in app/seed/texts.json (generated from the templates);
 * changes made in the admin panel are stored in the `texts` table.
 */

/** Human names of the page groups, in the order shown in the admin panel. */
function text_groups(): array
{
    // Labels are shown only in the admin panel, in its interface language.
    $groups = [
        'index'               => ['Главная', '/'],
        'urunler'             => ['Продукция', '/urunler'],
        'katalog'             => ['Каталог', '/katalog'],
        'hakkimizda'          => ['О нас', '/hakkimizda'],
        'uzman-notlari'       => ['Заметки экспертов', '/uzman-notlari'],
        'siparis-talebi'      => ['Заявка на поставку', '/siparis-talebi'],
        'bayilerimiz'         => ['Dünyada BeautyMax', '/bayilerimiz'],
        'bayilik'             => ['Партнёрство / франчайзинг', '/bayilik'],
        'iletisim'            => ['Контакты', '/iletisim'],
        'kvkk'                => ['KVKK (защита данных)', '/kvkk'],
        'gizlilik-politikasi' => ['Политика конфиденциальности', '/gizlilik-politikasi'],
        'cerez-politikasi'    => ['Политика cookies', '/cerez-politikasi'],
        'layout'              => ['Шапка и подвал (все страницы)', '/'],
        'products'            => ['Карточки и фильтры товаров', '/urunler'],
        'product'             => ['Страница товара (общие тексты)', '/beautymax-fine'],
        '404'                 => ['Страница 404', '/404-test'],
    ];
    if (function_exists('__')) {
        foreach ($groups as &$g) {
            $g[0] = __($g[0]);
        }
        unset($g);
    }
    return $groups;
}

/** Default texts: ['key' => ['g' => group, 'type' => text|attr|img, 'tag' => ..., 'value' => ...]]. */
function text_defaults(): array
{
    static $items = null;
    if ($items === null) {
        $items = json_decode((string) @file_get_contents(APP_PATH . '/seed/texts.json'), true) ?: [];
    }
    return $items;
}

/**
 * Default value of a text in a language: the translation from
 * app/seed/texts.<lang>.json, otherwise the Azerbaijani original.
 */
function text_lang_defaults(string $lang): array
{
    static $cache = [];
    if (!isset($cache[$lang])) {
        if ($lang === default_lang()) {
            $cache[$lang] = array_map(fn($i) => (string) ($i['value'] ?? ''), text_defaults());
        } else {
            $file = APP_PATH . '/seed/texts.' . $lang . '.json';
            $cache[$lang] = is_lang($lang) && is_file($file)
                ? (json_decode((string) file_get_contents($file), true) ?: []) : [];
        }
    }
    return $cache[$lang];
}

function text_default_value(string $key, string $lang): string
{
    $v = (string) (text_lang_defaults($lang)[$key] ?? '');
    return $v !== '' ? $v : (string) (text_defaults()[$key]['value'] ?? '');
}

/** Texts changed in the admin panel, per language. */
function text_overrides(?string $lang = null): array
{
    static $cache = [];
    $lang ??= lang();
    if (!isset($cache[$lang])) {
        $cache[$lang] = [];
        $st = db()->prepare('SELECT key, value FROM texts WHERE lang = ?');
        $st->execute([$lang]);
        foreach ($st as $row) {
            $cache[$lang][$row['key']] = $row['value'];
        }
    }
    return $cache[$lang];
}

function text_value(string $key, ?string $lang = null): string
{
    $lang ??= lang();
    $override = text_overrides($lang)[$key] ?? null;
    if ($override !== null) {
        return $override;
    }
    if ($lang !== default_lang()) {
        $v = (string) (text_lang_defaults($lang)[$key] ?? '');
        // No translation yet: show the Azerbaijani text (with its admin changes).
        return $v !== '' ? $v : text_value($key, default_lang());
    }
    return (string) (text_defaults()[$key]['value'] ?? '');
}

/** Escaped text for a template. */
function t(string $key): string
{
    return e(text_value($key));
}

/** Escaped text with placeholders, e.g. tf('products.a-view', ['{name}' => 'BeautyMax Fine']). */
function tf(string $key, array $vars): string
{
    return e(strtr(text_value($key), $vars));
}

/** Image path for a template: the replacement from the admin panel or the original. */
function img_src(string $key, string $default): string
{
    // Pictures are shared by all languages.
    $v = text_overrides(default_lang())[$key] ?? '';
    return e(is_safe_image_path($v) ? $v : $default);
}

/** Only local images from the theme or the uploads folder may be used. */
function is_safe_image_path(string $path): bool
{
    return (bool) preg_match('#^/(assets|uploads)/[A-Za-z0-9._/-]+\.(webp|png|jpe?g|gif|svg|avif)$#', $path)
        && !str_contains($path, '..');
}
