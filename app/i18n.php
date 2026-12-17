<?php
declare(strict_types=1);

/*
 * Site languages. Azerbaijani is the main language and keeps the original
 * addresses (/, /urunler …); the others live under /ru/ and /en/.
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

/** Address of a site page ('/' or '/slug') in the given language. */
function lang_url(string $path, ?string $lang = null): string
{
    $prefix = languages()[$lang ?? lang()]['prefix'] ?? '';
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
    return $out . '<link rel="alternate" hreflang="x-default" href="' . e(site_url($path)) . '">';
}

/**
 * Adapts a rendered page to the current language: <html lang>, og:locale,
 * hreflang alternates and the language prefix on absolute site links.
 * Relative links (urunler) already resolve inside /ru/ and /en/.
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
