<?php
declare(strict_types=1);

/* Admin → Настройки: users and roles, security (captcha), outgoing mail. Administrators only. */

/* ----------------------------------------------------------------- users */

function user_email_taken(string $email, int $exceptId = 0): bool
{
    $st = db()->prepare('SELECT 1 FROM users WHERE email = ? AND id != ?');
    $st->execute([$email, $exceptId]);
    return (bool) $st->fetchColumn();
}

function active_admins_count(): int
{
    return (int) db()->query("SELECT COUNT(*) FROM users WHERE role = 'admin' AND is_active = 1")->fetchColumn();
}

function admin_users(array $errors = [], array $form = []): void
{
    $users = db()->query('SELECT id, email, name, role, is_active, created_at, last_login_at FROM users ORDER BY id')->fetchAll();
    admin_view('users', [
        'title' => __('Пользователи'), 'users' => $users, 'errors' => $errors,
        'form' => $form + ['name' => '', 'email' => '', 'role' => 'editor'],
    ]);
}

function admin_user_create(): void
{
    if (!is_post()) {
        admin_redirect('users');
    }
    $form = [
        'name'  => clean_str($_POST['name'] ?? '', 100),
        'email' => mb_strtolower(clean_str($_POST['email'] ?? '', 190)),
        'role'  => array_key_exists($_POST['role'] ?? '', admin_roles()) ? $_POST['role'] : 'editor',
    ];
    $pass = (string) ($_POST['password'] ?? '');
    $errors = [];
    if (!filter_var($form['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = __('Введите корректный e-mail.');
    } elseif (user_email_taken($form['email'])) {
        $errors[] = __('Пользователь с таким e-mail уже есть.');
    }
    if ($p = password_problem($pass)) {
        $errors[] = $p;
    }
    if ($errors) {
        admin_users($errors, $form);
        return;
    }
    db()->prepare('INSERT INTO users(email, name, password_hash, role) VALUES(?,?,?,?)')
        ->execute([$form['email'], $form['name'], password_hash($pass, PASSWORD_DEFAULT), $form['role']]);
    flash('ok', __('Пользователь {email} добавлен.', ['{email}' => $form['email']]));
    admin_redirect('users');
}

function admin_users_save(): void
{
    if (!is_post()) {
        admin_redirect('users');
    }
    $me = (int) admin_user()['id'];
    $names = (array) ($_POST['name'] ?? []);
    $roles = (array) ($_POST['role'] ?? []);
    $passwords = (array) ($_POST['password'] ?? []);
    $active = (array) ($_POST['active'] ?? []);
    $present = (array) ($_POST['present'] ?? []);
    $users = db()->query('SELECT id, email, name, role, is_active FROM users')->fetchAll();

    // Validate everything first, then apply in one transaction.
    $errors = [];
    $plan = [];
    foreach ($users as $u) {
        $id = (int) $u['id'];
        if (!isset($present[$id])) {
            // Added after the form was opened: leave untouched.
            $plan[$id] = ['name' => $u['name'], 'role' => $u['role'], 'active' => (int) $u['is_active'], 'pass' => '', 'old' => $u];
            continue;
        }
        $self = $id === $me;
        $role = $self ? $u['role'] : (array_key_exists($roles[$id] ?? '', admin_roles()) ? $roles[$id] : $u['role']);
        $isActive = $self ? 1 : (isset($active[$id]) ? 1 : 0);
        $pass = is_string($passwords[$id] ?? null) ? $passwords[$id] : '';
        if ($pass !== '' && ($p = password_problem($pass))) {
            $errors[] = $u['email'] . ': ' . $p;
        }
        $plan[$id] = ['name' => clean_str($names[$id] ?? '', 100), 'role' => $role, 'active' => $isActive, 'pass' => $pass, 'old' => $u];
    }
    $admins = count(array_filter($plan, fn($p) => $p['role'] === 'admin' && $p['active']));
    if ($admins === 0) {
        $errors[] = __('Должен остаться хотя бы один активный администратор.');
    }
    if ($errors) {
        admin_users($errors);
        return;
    }
    db()->beginTransaction();
    $upd = db()->prepare('UPDATE users SET name = ?, role = ?, is_active = ? WHERE id = ?');
    foreach ($plan as $id => $p) {
        $upd->execute([$p['name'], $p['role'], $p['active'], $id]);
        if ($p['pass'] !== '') {
            db()->prepare('UPDATE users SET password_hash = ? WHERE id = ?')->execute([password_hash($p['pass'], PASSWORD_DEFAULT), $id]);
        }
        // New password or a disabled account: sign the user out everywhere.
        if ($p['pass'] !== '' || ((int) $p['old']['is_active'] === 1 && !$p['active'])) {
            user_bump_epoch($id);
        }
    }
    db()->commit();
    flash('ok', __('Изменения сохранены.'));
    admin_redirect('users');
}

function admin_user_delete(): void
{
    if (is_post()) {
        $id = (int) ($_POST['id'] ?? 0);
        $st = db()->prepare('SELECT role, is_active FROM users WHERE id = ?');
        $st->execute([$id]);
        $u = $st->fetch();
        if (!$u) {
            flash('error', __('Пользователь не найден.'));
        } elseif ($id === (int) admin_user()['id']) {
            flash('error', __('Нельзя удалить самого себя.'));
        } elseif ($u['role'] === 'admin' && (int) $u['is_active'] && active_admins_count() <= 1) {
            flash('error', __('Нельзя удалить последнего администратора.'));
        } else {
            db()->prepare('DELETE FROM users WHERE id = ?')->execute([$id]);
            flash('ok', __('Пользователь удалён.'));
        }
    }
    admin_redirect('users');
}

/* -------------------------------------------------------------- security */

function admin_security(): void
{
    $errors = [];
    $siteKey = setting('turnstile_site_key');
    if (is_post()) {
        $siteKey = clean_str($_POST['turnstile_site_key'] ?? '', 120);
        $secret = clean_str($_POST['turnstile_secret'] ?? '', 120);
        $keyRe = '/^[0-9A-Za-z_-]{10,100}$/';
        if ($siteKey === '' && $secret === '') {
            settings_save(['turnstile_site_key' => '', 'turnstile_secret' => '']);
            flash('ok', __('Капча выключена.'));
            admin_redirect('security');
        }
        if (!preg_match($keyRe, $siteKey)) {
            $errors[] = __('Site Key указан неверно.');
        }
        if ($secret === '' && setting('turnstile_secret') === '') {
            $errors[] = __('Введите Secret Key.');
        } elseif ($secret !== '' && !preg_match($keyRe, $secret)) {
            $errors[] = __('Secret Key указан неверно.');
        } elseif ($secret !== '') {
            // Ask Cloudflare whether the secret is valid before saving it.
            $res = turnstile_siteverify($secret, 'key-check');
            if ($res === null) {
                $errors[] = __('Не удалось связаться с Cloudflare для проверки ключа. Попробуйте позже.');
            } elseif (in_array('invalid-input-secret', (array) ($res['error-codes'] ?? []), true)) {
                $errors[] = __('Cloudflare не принял Secret Key — проверьте, что он скопирован полностью.');
            }
        }
        if (!$errors) {
            settings_save(['turnstile_site_key' => $siteKey] + ($secret !== '' ? ['turnstile_secret' => $secret] : []));
            flash('ok', __('Ключи сохранены. Проверьте капчу ниже, прежде чем выходить из панели.'));
            admin_redirect('security');
        }
    }
    $attempts = db()->query('SELECT ip, email, success, created_at FROM login_attempts ORDER BY id DESC LIMIT 15')->fetchAll();
    admin_view('security', [
        'title' => __('Безопасность'), 'errors' => $errors, 'siteKey' => $siteKey,
        'hasSecret' => setting('turnstile_secret') !== '', 'enabled' => turnstile_enabled(),
        'forcedOff' => !empty($GLOBALS['config']['turnstile_off']), 'attempts' => $attempts,
        'domain' => (string) parse_url(setting('site_url'), PHP_URL_HOST),
        'captcha' => turnstile_enabled(),
    ]);
}

function admin_security_test(): void
{
    if (is_post()) {
        if (turnstile_verify((string) ($_POST['cf-turnstile-response'] ?? ''))) {
            flash('ok', __('Капча работает: Cloudflare подтвердил проверку.'));
        } else {
            flash('error', __('Проверка не прошла. Убедитесь, что Site Key и Secret Key из одного виджета и домен сайта добавлен в Cloudflare.'));
        }
    }
    admin_redirect('security');
}

/* ------------------------------------------------------------------ mail */

function admin_mail(): void
{
    $keys = ['notify_email', 'smtp_host', 'smtp_port', 'smtp_secure', 'smtp_user', 'mail_from', 'mail_from_name'];
    $values = array_intersect_key(settings(), array_flip($keys));
    $errors = [];
    if (is_post()) {
        $in = [
            'notify_email'   => clean_str($_POST['notify_email'] ?? '', 190),
            'smtp_host'      => strtolower(clean_str($_POST['smtp_host'] ?? '', 190)),
            'smtp_port'      => (string) (int) ($_POST['smtp_port'] ?? 0),
            'smtp_secure'    => in_array($_POST['smtp_secure'] ?? '', ['ssl', 'tls', 'none'], true) ? $_POST['smtp_secure'] : 'ssl',
            'smtp_user'      => clean_str($_POST['smtp_user'] ?? '', 190),
            'mail_from'      => clean_str($_POST['mail_from'] ?? '', 190),
            'mail_from_name' => clean_str($_POST['mail_from_name'] ?? '', 100),
        ];
        $pass = (string) ($_POST['smtp_pass'] ?? '');
        if ($in['notify_email'] !== '' && !filter_var($in['notify_email'], FILTER_VALIDATE_EMAIL)) $errors[] = __('Адрес для заявок указан неверно.');
        if ($in['smtp_host'] !== '' && !preg_match('/^[a-z0-9]([a-z0-9-]*[a-z0-9])?(\.[a-z0-9]([a-z0-9-]*[a-z0-9])?)+$/', $in['smtp_host'])) $errors[] = __('SMTP-сервер указан неверно (например smtp.gmail.com).');
        if ($in['smtp_host'] !== '' && ((int) $in['smtp_port'] < 1 || (int) $in['smtp_port'] > 65535)) $errors[] = __('Порт должен быть числом от 1 до 65535 (обычно 465 или 587).');
        if ($in['mail_from'] !== '' && !filter_var($in['mail_from'], FILTER_VALIDATE_EMAIL)) $errors[] = __('Адрес отправителя указан неверно.');
        if (strlen($pass) > 300) $errors[] = __('Пароль слишком длинный.');
        $values = array_replace($values, $in);
        if (!$errors) {
            if ($in['smtp_host'] === '') {
                $in['smtp_pass'] = ''; // SMTP switched off: forget the stored password
            } elseif ($pass !== '') {
                $in['smtp_pass'] = $pass;
            }
            settings_save($in);
            flash('ok', __('Настройки почты сохранены.'));
            admin_redirect('mail');
        }
    }
    admin_view('mail', [
        'title' => __('Почта (SMTP)'), 'values' => $values, 'errors' => $errors,
        'hasPass' => setting('smtp_pass') !== '', 'smtp' => mail_uses_smtp(),
        'testTo' => (string) (admin_user()['email'] ?? ''),
    ]);
}

function admin_mail_test(): void
{
    if (is_post()) {
        $to = clean_str($_POST['to'] ?? '', 190);
        $text = __('Это тестовое письмо из панели управления сайта {site}.', ['{site}' => setting('site_name')]) . "\n\n"
            . __('Если вы его получили, отправка почты настроена правильно и уведомления о заявках будут приходить.') . "\n\n"
            . __('Отправлено: {date} ({via})', ['{date}' => date('Y-m-d H:i'), '{via}' => mail_uses_smtp() ? 'SMTP ' . setting('smtp_host') : 'PHP mail()']);
        $err = send_mail($to, __('{site}: тестовое письмо', ['{site}' => setting('site_name')]), $text);
        $err === null
            ? flash('ok', __('Письмо отправлено на {email}. Проверьте входящие и папку «Спам».', ['{email}' => $to]))
            : flash('error', __('Не удалось отправить: {error}', ['{error}' => $err]));
    }
    admin_redirect('mail');
}
