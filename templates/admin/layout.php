<?php
$section = (string) ($_GET['section'] ?? 'dashboard');
$active = function (array $sections) use ($section): string {
    return in_array($section, $sections, true) ? ' class="active" aria-current="page"' : '';
};
$newRequests = (int) db()->query("SELECT COUNT(*) FROM requests WHERE status = 'new'")->fetchColumn();
$me = admin_user();
$icon = fn(string $d) => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $d . '</svg>';
?>
<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title><?= e($title ?? 'Панель') ?> — BeautyMax admin</title>
  <link rel="icon" href="/assets/favicon.png" type="image/png">
  <link rel="stylesheet" href="/admin/admin.css">
  <script src="/admin/admin.js" defer></script>
</head>
<body>
<div class="shell">
  <aside class="sidebar" id="sidebar">
    <a class="brand" href="<?= e(admin_url()) ?>"><img src="/assets/beautymax-logo.webp" alt="BeautyMax" width="146" height="30"><span>admin</span></a>
    <nav class="nav" aria-label="Разделы панели">
      <a href="<?= e(admin_url('dashboard')) ?>"<?= $active(['dashboard']) ?>><?= $icon('<path d="M3 13h8V3H3zM13 21h8V11h-8zM3 21h8v-6H3zM13 3v6h8V3z"/>') ?>Панель</a>
      <a href="<?= e(admin_url('products')) ?>"<?= $active(['products', 'product_edit']) ?>><?= $icon('<path d="M21 8l-9-5-9 5 9 5 9-5z"/><path d="M3 8v8l9 5 9-5V8"/><path d="M12 13v8"/>') ?>Товары</a>
      <a href="<?= e(admin_url('pages')) ?>"<?= $active(['pages', 'page_edit']) ?>><?= $icon('<path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/><path d="M14 3v6h6M8 13h8M8 17h6"/>') ?>Страницы</a>
      <a href="<?= e(admin_url('requests')) ?>"<?= $active(['requests', 'request_view']) ?>><?= $icon('<path d="M4 4h16v12H5.2L4 17.2z"/><path d="M8 9h8M8 12h5"/>') ?>Заявки<?php if ($newRequests): ?><span class="badge"><?= $newRequests ?></span><?php endif; ?></a>
      <a href="<?= e(admin_url('settings')) ?>"<?= $active(['settings']) ?>><?= $icon('<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.8-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1.1-1.5 1.7 1.7 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.8 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1.1 1.7 1.7 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.8.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.8V9a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1z"/>') ?>Настройки</a>
      <a href="<?= e(admin_url('account')) ?>"<?= $active(['account']) ?>><?= $icon('<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/>') ?>Профиль</a>
      <a href="/" target="_blank" rel="noopener"><?= $icon('<path d="M14 3h7v7M21 3l-9 9M19 14v5a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h5"/>') ?>Открыть сайт</a>
    </nav>
    <div class="bottom">
      <div class="user"><?= e($me['name'] ?: $me['email']) ?></div>
      <form method="post" action="<?= e(admin_url('logout')) ?>"><?= csrf_field() ?><button class="btn btn-sm" type="submit">Выйти</button></form>
    </div>
  </aside>
  <main class="main">
    <div class="mobilebar">
      <button class="btn btn-light btn-sm" type="button" data-menu-toggle aria-controls="sidebar">☰ Меню</button>
      <img src="/assets/beautymax-logo.webp" alt="BeautyMax" width="117" height="24">
    </div>
    <?php foreach (flashes() as [$type, $msg]): ?>
      <div class="alert alert-<?= $type === 'ok' ? 'ok' : 'error' ?>" role="status"><?= e($msg) ?></div>
    <?php endforeach; ?>
    <?= $content ?>
  </main>
</div>
</body>
</html>
