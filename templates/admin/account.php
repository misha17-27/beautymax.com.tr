<div class="topbar"><h1>Профиль</h1></div>
<?php if ($errors): ?><div class="alert alert-error" role="alert"><ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" action="<?= e(admin_url('account')) ?>" autocomplete="off">
  <?= csrf_field() ?>
  <div class="card">
    <h2>Данные для входа</h2>
    <div class="grid-2">
      <div class="field"><label for="name">Имя</label><input id="name" type="text" name="name" value="<?= e($user['name']) ?>" maxlength="100"></div>
      <div class="field"><label for="email">E-mail (логин)</label><input id="email" type="email" name="email" value="<?= e($user['email']) ?>" required autocomplete="username"></div>
      <div class="field"><label for="new_password">Новый пароль<span class="hint">Оставьте пустым, чтобы не менять. Не короче 10 символов, буквы и цифры</span></label><input id="new_password" type="password" name="new_password" minlength="10" autocomplete="new-password"></div>
      <div class="field"><label for="new_password2">Повторите новый пароль</label><input id="new_password2" type="password" name="new_password2" minlength="10" autocomplete="new-password"></div>
    </div>
    <div class="field"><label for="current_password">Текущий пароль *<span class="hint">Нужен для подтверждения любых изменений</span></label><input id="current_password" type="password" name="current_password" required autocomplete="current-password"></div>
    <p class="muted">Последний вход: <?= e($user['last_login_at'] ?? '—') ?></p>
    <div class="form-actions"><button class="btn btn-gold" type="submit">Сохранить</button></div>
  </div>
</form>
