<?php
declare(strict_types=1);

/*
 * Front controller for the public site.
 * Apache sends every request that is not a real file here (see .htaccess).
 * For local development: php -S localhost:8000 -t public public/index.php
 */

if (PHP_SAPI === 'cli-server') {
    $file = __DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if ($file !== __FILE__ && is_file($file) && !preg_match('/\.php$/i', $file)) {
        return false; // let the built-in server serve static assets
    }
    if (preg_match('#^/admin(/|$)#', (string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH))) {
        require __DIR__ . '/admin/index.php';
        return true;
    }
}

require dirname(__DIR__) . '/app/bootstrap.php';
require APP_PATH . '/site.php';

send_security_headers();
site_dispatch((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH));
