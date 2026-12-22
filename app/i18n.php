<?php
declare(strict_types=1);

/*
 * Site languages. Azerbaijani is the main language and has no prefix (/, /mehsullar …);
 * the others live under /ru/ and /en/ with page addresses in their own language
 * (/ru/produkciya, /en/products). Templates and page HTML link to a page by its
 * template name (href="urunler"); lang_url() and localize_html() turn that into the
 * address of the language being shown.
 */

function languages(): array
{
    return [
        'az' => ['code' => 'AZ', 'name' => 'Azərbaycanca', 'admin' => 'Азербайджанский', 'locale' => 'az_AZ', 'prefix' => ''],
        'ru' => ['code' => 'RU', 'name' => 'Русский', 'admin' => 'Русский', 'locale' => 'ru_RU', 'prefix' => '/ru'],
        'en' => ['code' => 'EN', 'name' => 'English', 'admin' => 'Английский', 'locale' => 'en_US', 'prefix' => '/en'],
    ];
}

function default_lang(): string
{
    return 'az';
}

function is_lang($value): bool
{
    return is_string($value) && isset(languages()[$value]);
}

/** Language of the current request. */
function lang(): string
{
    return $GLOBALS['lang'] ?? default_lang();
}

function set_lang(string $lang): void
{
    $GLOBALS['lang'] = is_lang($lang) ? $lang : default_lang();
}

/**
 * Address of each page in each language, by template name (templates/pages/<name>.php).
 * The template names are the addresses of the original Turkish site: they keep working
 * and answer with a 301 redirect to the address of the language.
 */
function page_slugs(): array
{
    return [
        'urunler'             => ['az' => 'mehsullar', 'ru' => 'produkciya', 'en' => 'products'],
        'katalog'             => ['az' => 'kataloq', 'ru' => 'katalog', 'en' => 'catalogue'],
        'hakkimizda'          => ['az' => 'haqqimizda', 'ru' => 'o-nas', 'en' => 'about-us'],
        'uzman-notlari'       => ['az' => 'ekspert-qeydleri', 'ru' => 'zametki-ekspertov', 'en' => 'expert-notes'],
        'siparis-talebi'      => ['az' => 'techizat-sorgusu', 'ru' => 'zayavka-na-postavku', 'en' => 'supply-request'],
        'bayilerimiz'         => ['az' => 'dunyada-beautymax', 'ru' => 'beautymax-v-mire', 'en' => 'beautymax-worldwide'],
        'bayilik'             => ['az' => 'biznes-terefdasligi', 'ru' => 'partnerstvo', 'en' => 'partnership'],
        'iletisim'            => ['az' => 'elaqe', 'ru' => 'kontakty', 'en' => 'contact'],
        'kvkk'                => ['az' => 'ferdi-melumatlarin-qorunmasi', 'ru' => 'zashchita-personalnyh-dannyh', 'en' => 'personal-data-protection'],
        'gizlilik-politikasi' => ['az' => 'mexfilik-siyaseti', 'ru' => 'politika-konfidencialnosti', 'en' => 'privacy-policy'],
        'cerez-politikasi'    => ['az' => 'kuki-siyaseti', 'ru' => 'politika-cookie', 'en' => 'cookie-policy'],
    ];
}

/** Template name of a page from any of its addresses (any language or the old one), else null. */
function page_key(string $slug): ?string
{
    static $map = null;
    if ($map === null) {
        $map = [];
        foreach (page_slugs() as $key => $slugs) {
            $map[$key] = $key;
            foreach ($slugs as $s) {
                $map[$s] = $key;
            }
        }
    }
    return $map[$slug] ?? null;
}

/** Address (without the language prefix) of a page in a language: 'urunler' → 'mehsullar'. */
function page_slug(string $key, ?string $lang = null): string
{
    return page_slugs()[$key][$lang ?? lang()] ?? $key;
}

/**
 * Address of a site page in the given language: '/' , '/urunler#x' (any known page
 * address) or '/beautymax-fine'. '/urunler' becomes '/mehsullar', '/ru/produkciya' …
 */
function lang_url(string $path, ?string $lang = null): string
{
    $lang ??= lang();
    if (preg_match('#^/([a-z0-9-]+)((?:[?\#].*)?)$#', $path, $m) && ($key = page_key($m[1])) !== null) {
        $path = '/' . page_slug($key, $lang) . $m[2];
    }
    $prefix = languages()[$lang]['prefix'] ?? '';
    return $prefix === '' ? $path : $prefix . ($path === '' ? '/' : $path);
}

/**
 * Setting with a per-language variant (address_ru, wa_text_en …).
 * Falls back to the main (Azerbaijani) value when the translation is empty.
 */
function setting_l(string $key, ?string $lang = null): string
{
    $lang ??= lang();
    if ($lang !== default_lang()) {
        $v = setting($key . '_' . $lang);
        if ($v !== '') {
            return $v;
        }
    }
    return setting($key);
}

/** Settings that have a separate value per language (Admin → Контакты). */
function localized_settings(): array
{
    return ['address', 'wa_text', 'hours_weekdays', 'hours_saturday'];
}

/** <link rel="alternate" hreflang> tags for the page being rendered. */
function hreflang_links(string $path): string
{
    $out = '';
    foreach (languages() as $code => $l) {
        $out .= '<link rel="alternate" hreflang="' . $code . '" href="' . e(site_url(lang_url($path, $code))) . '">';
    }
    return $out . '<link rel="alternate" hreflang="x-default" href="' . e(site_url(lang_url($path, default_lang()))) . '">';
}

/**
 * Adapts a rendered page to the current language: <html lang>, og:locale,
 * hreflang alternates, page links and the language prefix on absolute site links.
 */
function localize_html(string $html): string
{
    $lang = lang();
    $path = $GLOBALS['page_path'] ?? null;
    if ($path !== null && !str_contains($html, 'hreflang="x-default"')) {
        $pos = stripos($html, '</head>');
        if ($pos !== false) {
            $html = substr_replace($html, hreflang_links($path), $pos, 0);
        }
    }
    // Page links by template name or by any language's address — href="urunler",
    // "/kvkk#x", "/siparis-talebi?urun=…", {{site_url}}/katalog — get this language's
    // address. The language picker (hreflang before href) already has its own.
    $html = preg_replace_callback('#(?<!hreflang="[a-z]{2}" )\b(href|action)="/?([a-z0-9-]+)((?:[?\#][^"]*)?)"#', static function (array $m): string {
        return page_key($m[2]) === null ? $m[0] : $m[1] . '="' . lang_url('/' . $m[2]) . $m[3] . '"';
    }, $html) ?? $html;
    $html = preg_replace_callback('#\{\{site_url\}\}/([a-z0-9-]+)(?=["<\#])#', static function (array $m): string {
        return page_key($m[1]) === null ? $m[0] : '{{site_url}}' . lang_url('/' . $m[1]);
    }, $html) ?? $html;
    if ($lang === default_lang()) {
        return $html;
    }
    $prefix = languages()[$lang]['prefix'];
    $html = preg_replace('/<html lang="az"/', '<html lang="' . $lang . '"', $html, 1) ?? $html;
    $html = str_replace('content="az_AZ"', 'content="' . languages()[$lang]['locale'] . '"', $html);
    // href="/", href="/urunler#x", href="/siparis-talebi?urun=…" (old *.html links too)
    $html = preg_replace('#(?<!hreflang="[a-z]{2}" )\b(href|action)="/((?:[a-z0-9-]+(?:\.html)?)?(?:[?\#][^"]*)?)"#', '$1="' . $prefix . '/$2"', $html) ?? $html;
    // Canonical / og:url / JSON-LD addresses written as {{site_url}}/page
    $html = preg_replace('#\{\{site_url\}\}/((?:[a-z0-9-]+(?:\.html)?)?)(?=["<\#])#', '{{site_url}}' . $prefix . '/$1', $html) ?? $html;
    return $html;
}
