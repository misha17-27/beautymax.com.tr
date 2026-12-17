<?php
declare(strict_types=1);

/* Admin authentication: hardened session, CSRF, brute-force throttling. */

function admin_session_start(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_name('bm_admin');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/admin',
        'secure'   => is_https(),
        'httponly' => true,
        'samesite' => 'Strict',
    ]);
    session_start();

    $timeout = (int) $GLOBALS['config']['admin_idle_timeout'];
    if (isset($_SESSION['last_seen']) && time() - (int) $_SESSION['last_seen'] > $timeout) {
        admin_logout();
        session_start();
    }
    $_SESSION['last_seen'] = time();
}

function admin_user(): ?array
{
    static $user = false;
    if ($user !== false) {
        return $user;
    }
    $user = null;
    if (!empty($_SESSION['uid'])) {
        // Bind the session to the browser to make stolen cookies less useful.
        if (($_SESSION['ua'] ?? '') !== hash('sha256', (string) ($_SERVER['HTTP_USER_AGENT'] ?? ''))) {
            admin_logout();
            return null;
        }
        $st = db()->prepare('SELECT id, email, name, last_login_at FROM users WHERE id = ?');
        $st->execute([(int) $_SESSION['uid']]);
        $user = $st->fetch() ?: null;
    }
    return $user;
}

function admin_has_users(): bool
{
    return (int) db()->query('SELECT COUNT(*) FROM users')->fetchColumn() > 0;
}

function login_blocked(): bool
{
    $cfg = $GLOBALS['config'];
    $st = db()->prepare('SELECT COUNT(*) FROM login_attempts WHERE ip = ? AND success = 0 AND created_at > ?');
    $st->execute([client_ip(), time() - (int) $cfg['login_window_sec']]);
    return (int) $st->fetchColumn() >= (int) $cfg['login_max_attempts'];
}

function login_record(string $email, bool $success): void
{
    db()->prepare('INSERT INTO login_attempts(ip, email, success, created_at) VALUES(?,?,?,?)')
        ->execute([client_ip(), mb_substr($email, 0, 190), $success ? 1 : 0, time()]);
    if ($success) {
        db()->prepare('DELETE FROM login_attempts WHERE ip = ? AND success = 0')->execute([client_ip()]);
    }
    db()->prepare('DELETE FROM login_attempts WHERE created_at < ?')->execute([time() - 30 * 86400]);
}

/** Returns null on success or an error message. */
function admin_attempt_login(string $email, string $password): ?string
{
    if (login_blocked()) {
        return 'Слишком много неудачных попыток. Попробуйте через 15 минут.';
    }
    $st = db()->prepare('SELECT id, password_hash FROM users WHERE email = ?');
    $st->execute([mb_strtolower(trim($email))]);
    $row = $st->fetch();
    // Always run password_verify to keep response time similar for unknown e-mails.
    $hash = $row['password_hash'] ?? password_hash(random_bytes(12), PASSWORD_DEFAULT);
    $ok = password_verify($password, $hash) && $row;
    login_record($email, (bool) $ok);
    if (!$ok) {
        usleep(random_int(200000, 500000));
        return 'Неверный e-mail или пароль.';
    }
    if (password_needs_rehash($row['password_hash'], PASSWORD_DEFAULT)) {
        db()->prepare('UPDATE users SET password_hash = ? WHERE id = ?')->execute([password_hash($password, PASSWORD_DEFAULT), $row['id']]);
    }
    session_regenerate_id(true);
    $_SESSION['uid'] = (int) $row['id'];
    $_SESSION['ua'] = hash('sha256', (string) ($_SERVER['HTTP_USER_AGENT'] ?? ''));
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
    db()->prepare('UPDATE users SET last_login_at = CURRENT_TIMESTAMP WHERE id = ?')->execute([$row['id']]);
    return null;
}

function admin_logout(): void
{
    $_SESSION = [];
    if (session_status() === PHP_SESSION_ACTIVE) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', ['expires' => time() - 3600, 'path' => $p['path'], 'secure' => $p['secure'], 'httponly' => true, 'samesite' => 'Strict']);
        session_destroy();
    }
}

function password_problem(string $password): ?string
{
    if (mb_strlen($password) < 10) {
        return 'Пароль должен быть не короче 10 символов.';
    }
    if (!preg_match('/[a-zа-я]/iu', $password) || !preg_match('/\d/', $password)) {
        return 'Пароль должен содержать буквы и цифры.';
    }
    return null;
}

/* ------------------------------------------------------------------ CSRF */

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check(): void
{
    $sent = (string) ($_POST['_csrf'] ?? '');
    if ($sent === '' || !hash_equals(csrf_token(), $sent)) {
        http_response_code(419);
        exit('Сессия устарела. Обновите страницу и попробуйте снова.');
    }
}
