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
    return [
        'index'               => ['Главная', '/'],
        'urunler'             => ['Продукция', '/urunler.html'],
        'katalog'             => ['Каталог', '/katalog.html'],
        'hakkimizda'          => ['О нас', '/hakkimizda.html'],
        'uzman-notlari'       => ['Заметки экспертов', '/uzman-notlari.html'],
        'siparis-talebi'      => ['Заявка на поставку', '/siparis-talebi.html'],
        'bayilerimiz'         => ['Dünyada BeautyMax', '/bayilerimiz.html'],
        'bayilik'             => ['Партнёрство / франчайзинг', '/bayilik.html'],
        'iletisim'            => ['Контакты', '/iletisim.html'],
        'kvkk'                => ['KVKK (защита данных)', '/kvkk.html'],
        'gizlilik-politikasi' => ['Политика конфиденциальности', '/gizlilik-politikasi.html'],
        'cerez-politikasi'    => ['Политика cookies', '/cerez-politikasi.html'],
        'layout'              => ['Шапка и подвал (все страницы)', '/'],
        'products'            => ['Карточки и фильтры товаров', '/urunler.html'],
        'product'             => ['Страница товара (общие тексты)', '/beautymax-fine.html'],
        '404'                 => ['Страница 404', '/404-test.html'],
    ];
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

function text_overrides(): array
{
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        foreach (db()->query('SELECT key, value FROM texts') as $row) {
            $cache[$row['key']] = $row['value'];
        }
    }
    return $cache;
}

function text_value(string $key): string
{
    return text_overrides()[$key] ?? (string) (text_defaults()[$key]['value'] ?? '');
}

/** Escaped text for a template. */
function t(string $key): string
{
    return e(text_value($key));
}

/** Image path for a template: the replacement from the admin panel or the original. */
function img_src(string $key, string $default): string
{
    $v = text_overrides()[$key] ?? '';
    return e(is_safe_image_path($v) ? $v : $default);
}

/** Only local images from the theme or the uploads folder may be used. */
function is_safe_image_path(string $path): bool
{
    return (bool) preg_match('#^/(assets|uploads)/[A-Za-z0-9._/-]+\.(webp|png|jpe?g|gif|svg|avif)$#', $path)
        && !str_contains($path, '..');
}
