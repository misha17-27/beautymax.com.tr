<?php
$section = (string) ($_GET['section'] ?? 'dashboard');
$newRequests = (int) db()->query("SELECT COUNT(*) FROM requests WHERE status = 'new'")->fetchColumn();
$me = admin_user();
$isAdmin = admin_is_admin();
$icon = fn(string $d) => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $d . '</svg>';
// [section, active sections, label, icon path, admins only]
$nav = [
    __('Основное') => [
        ['dashboard', ['dashboard'], __('Обзор'), '<path d="M3 13h8V3H3zM13 21h8V11h-8zM3 21h8v-6H3zM13 3v6h8V3z"/>', false],
    ],
    __('Контент') => [
        ['texts', ['texts'], __('Тексты сайта'), '<path d="M4 6h16M4 12h10M4 18h7"/><path d="M17 14l4 4-4 4"/>', false],
        ['products', ['products', 'product_edit'], __('Товары'), '<path d="M21 8l-9-5-9 5 9 5 9-5z"/><path d="M3 8v8l9 5 9-5V8"/><path d="M12 13v8"/>', false],
        ['pages', ['pages', 'page_edit'], __('Страницы'), '<path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/><path d="M14 3v6h6M8 13h8M8 17h6"/>', false],
        ['media', ['media'], __('Изображения'), '<rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="2"/><path d="M21 16l-5-5-9 9"/>', false],
        ['contacts', ['contacts'], __('Контакты и соцсети'), '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/>', false],
        ['requests', ['requests', 'request_view'], __('Заявки с сайта'), '<path d="M4 4h16v12H5.2L4 17.2z"/><path d="M8 9h8M8 12h5"/>', false],
    ],
    __('Настройки') => [
        ['settings', ['settings'], __('Сайт и SEO'), '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/>', true],
        ['mail', ['mail'], __('Почта (SMTP)'), '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>', true],
        ['security', ['security'], __('Безопасность'), '<path d="M12 3l8 3v6c0 5-3.4 8.4-8 9-4.6-.6-8-4-8-9V6z"/><path d="M9 12l2 2 4-4"/>', true],
        ['users', ['users'], __('Пользователи'), '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c0-3.6 2.9-6 6.5-6s6.5 2.4 6.5 6"/><path d="M16 4.5a3.5 3.5 0 0 1 0 7M18 14c2.2.6 3.5 2.8 3.5 6"/>', true],
        ['account', ['account'], __('Мой профиль'), '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/>', false],
    ],
];
?>
<!doctype html>
<html lang="<?= e(admin_ui_lang()) ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title><?= e($title ?? __('Панель')) ?> — BeautyMax admin</title>
  <link rel="icon" href="/assets/favicon.png" type="image/png">
  <link rel="stylesheet" href="/admin/admin.css">
  <script src="/admin/admin.js" defer></script>
  <?php if (!empty($captcha)): ?><script src="<?= e(TURNSTILE_SCRIPT) ?>" async defer></script><?php endif; ?>
</head>
<body data-copied="<?= e(__('Скопировано')) ?>" data-copy-prompt="<?= e(__('Скопируйте путь:')) ?>">
<div class="shell">
  <aside class="sidebar" id="sidebar">
    <a class="brand" href="<?= e(admin_url()) ?>"><img src="/assets/beautymax-logo.webp" alt="BeautyMax" width="146" height="30"><span lang="en">admin</span></a>
    <nav class="nav" aria-label="<?= e(__('Разделы панели')) ?>">
      <?php foreach ($nav as $group => $links): ?>
        <div class="nav-label"><?= e($group) ?></div>
        <?php foreach ($links as [$to, $activeFor, $label, $path, $adminOnly]): if ($adminOnly && !$isAdmin) continue; ?>
          <a href="<?= e(admin_url($to)) ?>"<?= in_array($section, $activeFor, true) ? ' class="active" aria-current="page"' : '' ?>><?= $icon($path) ?><?= e($label) ?><?php if ($to === 'requests' && $newRequests): ?><span class="badge"><?= $newRequests ?></span><?php endif; ?></a>
        <?php endforeach; ?>
      <?php endforeach; ?>
    </nav>
    <div class="bottom">
      <span class="who"><?= e(__('Вы вошли как')) ?></span>
      <strong class="user"><?= e($me['name'] ?: $me['email']) ?></strong>
      <span class="role-badge"><?= e(admin_roles()[$me['role']] ?? $me['role']) ?></span>
    </div>
  </aside>
  <main class="main">
    <header class="pagehead">
      <button class="btn btn-light btn-sm menu-btn" type="button" data-menu-toggle aria-controls="sidebar" aria-label="<?= e(__('Открыть меню')) ?>">☰</button>
      <h1><?= e($title ?? __('Панель')) ?></h1>
      <div class="head-actions">
        <?= admin_ui_switcher() ?>
        <a class="btn btn-pill btn-light" href="/" target="_blank" rel="noopener"><?= e(__('Открыть сайт')) ?></a>
        <form method="post" action="<?= e(admin_url('logout')) ?>"><?= csrf_field() ?><button class="btn btn-pill btn-gold" type="submit"><?= e(__('Выйти')) ?></button></form>
      </div>
    </header>
    <div class="content">
      <?php foreach (flashes() as [$type, $msg]): ?>
        <div class="alert alert-<?= $type === 'ok' ? 'ok' : 'error' ?>" role="status"><?= e($msg) ?></div>
      <?php endforeach; ?>
      <?= $content ?>
    </div>
  </main>
</div>
</body>
</html>
