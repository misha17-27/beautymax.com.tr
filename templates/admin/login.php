<!doctype html>
<html lang="<?= e(admin_ui_lang()) ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title><?= e(__('Вход')) ?> — BeautyMax admin</title>
  <link rel="icon" href="/assets/favicon.png" type="image/png">
  <link rel="stylesheet" href="/admin/admin.css">
  <?php if (turnstile_enabled()): ?><script src="<?= e(TURNSTILE_SCRIPT) ?>" async defer></script><?php endif; ?>
</head>
<body>
<main class="auth">
  <?= admin_ui_switcher() ?>
  <form class="auth-card" method="post" action="<?= e(admin_url('login')) ?>" autocomplete="on">
    <img class="logo" src="/assets/beautymax-logo.webp" alt="BeautyMax" width="214" height="44">
    <h1><?= e(__('Вход в панель')) ?></h1>
    <p class="sub"><?= e(__('Управление контентом сайта')) ?></p>
    <?php if ($error): ?><div class="alert alert-error" role="alert"><?= e($error) ?></div><?php endif; ?>
    <?= csrf_field() ?>
    <div class="field">
      <label for="email">E-mail</label>
      <input id="email" type="email" name="email" value="<?= e($email) ?>" required autocomplete="username" autofocus>
    </div>
    <div class="field">
      <label for="password"><?= e(__('Пароль')) ?></label>
      <input id="password" type="password" name="password" required autocomplete="current-password">
    </div>
    <?php if (turnstile_enabled()): ?>
    <div class="field"><div class="cf-turnstile" data-sitekey="<?= e(setting('turnstile_site_key')) ?>" data-language="<?= e(admin_ui_lang()) ?>"></div></div>
    <?php endif; ?>
    <button class="btn btn-gold" type="submit"><?= e(__('Войти')) ?></button>
  </form>
</main>
</body>
</html>
