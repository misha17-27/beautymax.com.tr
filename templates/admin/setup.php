<!doctype html>
<html lang="<?= e(admin_ui_lang()) ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title><?= e(__('Первичная настройка')) ?> — BeautyMax admin</title>
  <link rel="icon" href="/assets/favicon.png" type="image/png">
  <link rel="stylesheet" href="/admin/admin.css">
</head>
<body>
<main class="auth">
  <?= admin_ui_switcher() ?>
  <form class="auth-card" method="post" action="<?= e(admin_url('setup')) ?>">
    <img class="logo" src="/assets/beautymax-logo.webp" alt="BeautyMax" width="214" height="44">
    <h1><?= e(__('Создание администратора')) ?></h1>
    <p class="sub"><?= e(__('Первый запуск: задайте e-mail и пароль для входа в панель.')) ?></p>
    <?php if ($error): ?><div class="alert alert-error" role="alert"><?= e($error) ?></div><?php endif; ?>
    <?= csrf_field() ?>
    <div class="field">
      <label for="name"><?= e(__('Имя')) ?></label>
      <input id="name" type="text" name="name" maxlength="100" autocomplete="name">
    </div>
    <div class="field">
      <label for="email">E-mail</label>
      <input id="email" type="email" name="email" value="<?= e($email) ?>" required autocomplete="username">
    </div>
    <div class="field">
      <label for="password"><?= e(__('Пароль')) ?> <span class="hint"><?= e(__('Не короче 10 символов, буквы и цифры')) ?></span></label>
      <input id="password" type="password" name="password" required minlength="10" autocomplete="new-password">
    </div>
    <div class="field">
      <label for="password2"><?= e(__('Повторите пароль')) ?></label>
      <input id="password2" type="password" name="password2" required minlength="10" autocomplete="new-password">
    </div>
    <button class="btn btn-gold" type="submit"><?= e(__('Создать и войти')) ?></button>
  </form>
</main>
</body>
</html>
