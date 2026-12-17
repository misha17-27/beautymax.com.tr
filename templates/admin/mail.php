<?php $v = $values; ?>
<?php if ($errors): ?><div class="alert alert-error" role="alert"><ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" action="<?= e(admin_url('mail')) ?>" autocomplete="off" data-track-changes>
  <?= csrf_field() ?>
  <div class="card">
    <h2><?= e(__('Отправка почты')) ?> <span class="muted small">— <?= e(__('сейчас:')) ?> <strong><?= $smtp ? 'SMTP' : 'PHP mail()' ?></strong></span></h2>
    <div class="field"><label for="notify_email"><?= e(__('Куда приходят заявки с сайта')) ?><span class="hint"><?= e(__('Пусто — письма о заявках не отправляются (заявки всё равно сохраняются в панели)')) ?></span></label>
      <input id="notify_email" type="email" name="notify_email" value="<?= e($v['notify_email']) ?>"></div>
    <div class="grid-3">
      <div class="field"><label for="smtp_host"><?= e(__('SMTP-сервер')) ?><span class="hint"><?= e(__('Пусто — отправка через PHP mail()')) ?></span></label><input id="smtp_host" type="text" name="smtp_host" value="<?= e($v['smtp_host']) ?>" placeholder="smtp.gmail.com" spellcheck="false"></div>
      <div class="field"><label for="smtp_port"><?= e(__('Порт')) ?></label><input id="smtp_port" type="number" name="smtp_port" value="<?= e($v['smtp_port']) ?>" min="1" max="65535"></div>
      <div class="field"><label for="smtp_secure"><?= e(__('Шифрование')) ?></label>
        <select id="smtp_secure" name="smtp_secure">
          <option value="ssl"<?= $v['smtp_secure'] === 'ssl' ? ' selected' : '' ?>>SSL/TLS (465)</option>
          <option value="tls"<?= $v['smtp_secure'] === 'tls' ? ' selected' : '' ?>>STARTTLS (587)</option>
          <option value="none"<?= $v['smtp_secure'] === 'none' ? ' selected' : '' ?>><?= e(__('Без шифрования (25)')) ?></option>
        </select></div>
    </div>
    <div class="grid-2">
      <div class="field"><label for="smtp_user"><?= e(__('Пользователь (полный адрес почты)')) ?></label><input id="smtp_user" type="text" name="smtp_user" value="<?= e($v['smtp_user']) ?>" autocomplete="off" spellcheck="false"></div>
      <div class="field"><label for="smtp_pass"><?= e(__('Пароль')) ?><span class="hint"><?= e(__('Для Gmail нужен «пароль приложения» (Google-аккаунт → Безопасность)')) ?></span></label><input id="smtp_pass" type="password" name="smtp_pass" value="" placeholder="<?= $hasPass ? e(__('сохранён — оставьте пустым')) : '' ?>" autocomplete="new-password"></div>
      <div class="field"><label for="mail_from"><?= e(__('Адрес отправителя')) ?><span class="hint"><?= e(__('Обычно совпадает с пользователем SMTP')) ?></span></label><input id="mail_from" type="email" name="mail_from" value="<?= e($v['mail_from']) ?>"></div>
      <div class="field"><label for="mail_from_name"><?= e(__('Имя отправителя')) ?></label><input id="mail_from_name" type="text" name="mail_from_name" value="<?= e($v['mail_from_name']) ?>" maxlength="100"></div>
    </div>
    <button class="btn btn-gold" type="submit"><?= e(__('Сохранить')) ?></button>
  </div>
</form>

<div class="card">
  <h2><?= e(__('Проверка отправки')) ?></h2>
  <p class="muted small"><?= e(__('Отправим тестовое письмо, чтобы убедиться, что настройки верные. Сначала сохраните настройки.')) ?></p>
  <form class="upload-row" method="post" action="<?= e(admin_url('mail_test')) ?>"><?= csrf_field() ?>
    <label class="sr-only" for="to"><?= e(__('Адрес получателя')) ?></label>
    <input id="to" type="email" name="to" value="<?= e($testTo) ?>" required placeholder="<?= e(__('Адрес получателя')) ?>">
    <button class="btn btn-light" type="submit"><?= e(__('Отправить тест')) ?></button>
  </form>
</div>
