<?php
declare(strict_types=1);

require dirname(__DIR__, 2) . '/app/bootstrap.php';
require APP_PATH . '/admin/i18n.php';
require APP_PATH . '/admin/auth.php';
require APP_PATH . '/admin/admin.php';
require APP_PATH . '/admin/content.php';
require APP_PATH . '/admin/system.php';

send_security_headers(true);
admin_session_start();
admin_ui_switch();
admin_dispatch((string) ($_GET['section'] ?? 'dashboard'));
