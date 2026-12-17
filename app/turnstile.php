<?php
declare(strict_types=1);

/* Cloudflare Turnstile captcha: protects the public forms and the admin login. */

const TURNSTILE_SCRIPT = 'https://challenges.cloudflare.com/turnstile/v0/api.js';
const TURNSTILE_VERIFY = 'https://challenges.cloudflare.com/turnstile/v0/siteverify';

function turnstile_enabled(): bool
{
    return empty($GLOBALS['config']['turnstile_off'])
        && setting('turnstile_site_key') !== ''
        && setting('turnstile_secret') !== '';
}

/** Widget markup for a form (empty string when the captcha is off). */
function turnstile_widget(string $lang = 'az'): string
{
    if (!turnstile_enabled()) {
        return '';
    }
    return '<div class="cf-turnstile" data-sitekey="' . e(setting('turnstile_site_key')) . '" data-language="' . e($lang) . '"></div>'
        . '<script src="' . TURNSTILE_SCRIPT . '" async defer></script>';
}

/**
 * Asks Cloudflare whether the token is valid. Returns the decoded answer
 * (['success' => bool, 'error-codes' => [...]]) or null on network failure.
 */
function turnstile_siteverify(string $secret, string $token): ?array
{
    $fields = http_build_query(['secret' => $secret, 'response' => $token, 'remoteip' => client_ip()]);
    if (function_exists('curl_init')) {
        $ch = curl_init(TURNSTILE_VERIFY);
        curl_setopt_array($ch, [
            CURLOPT_POST => true, CURLOPT_POSTFIELDS => $fields, CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 8, CURLOPT_CONNECTTIMEOUT => 5,
        ]);
        $body = curl_exec($ch);
        curl_close($ch);
    } else {
        $body = @file_get_contents(TURNSTILE_VERIFY, false, stream_context_create(['http' => [
            'method' => 'POST', 'timeout' => 8,
            'header' => "Content-Type: application/x-www-form-urlencoded\r\n", 'content' => $fields,
        ]]));
    }
    $data = is_string($body) ? json_decode($body, true) : null;
    return is_array($data) ? $data : null;
}

/** True when the visitor passed the captcha (or the captcha is off). Fails closed. */
function turnstile_verify(string $token): bool
{
    if (!turnstile_enabled()) {
        return true;
    }
    if ($token === '' || strlen($token) > 2048) {
        return false;
    }
    $res = turnstile_siteverify(setting('turnstile_secret'), $token);
    if ($res === null) {
        error_log('Turnstile: siteverify request failed');
        return false;
    }
    return !empty($res['success']);
}
