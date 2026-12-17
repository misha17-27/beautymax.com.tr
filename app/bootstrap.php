<?php
declare(strict_types=1);

/*
 * Shared bootstrap for the public site and the admin panel.
 * Everything outside /public is not reachable from the web.
 */

define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . '/app');
define('TEMPLATE_PATH', BASE_PATH . '/templates');
define('STORAGE_PATH', BASE_PATH . '/storage');
define('PUBLIC_PATH', BASE_PATH . '/public');

$config = require APP_PATH . '/config.php';
if (is_file(APP_PATH . '/config.local.php')) {
    $config = array_replace($config, require APP_PATH . '/config.local.php');
}
define('APP_DEBUG', (bool) $config['debug']);

date_default_timezone_set($config['timezone']);
mb_internal_encoding('UTF-8');

error_reporting(E_ALL);
ini_set('display_errors', APP_DEBUG ? '1' : '0');
ini_set('log_errors', '1');
ini_set('error_log', STORAGE_PATH . '/logs/php-error.log');

require APP_PATH . '/helpers.php';
require APP_PATH . '/i18n.php';
require APP_PATH . '/db.php';
require APP_PATH . '/texts.php';
require APP_PATH . '/turnstile.php';
require APP_PATH . '/mailer.php';

$GLOBALS['config'] = $config;
