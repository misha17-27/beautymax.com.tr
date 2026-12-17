<?php $v = $values; ?>
<div class="topbar"><h1>Настройки сайта</h1></div>
<?php if ($errors): ?><div class="alert alert-error" role="alert"><ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" action="<?= e(admin_url('settings')) ?>" data-track-changes>
  <?= csrf_field() ?>
  <div class="card">
    <h2>Контакты</h2>
    <p class="muted">Меняются сразу на всех страницах: шапка, подвал, страница «Əlaqə», кнопки WhatsApp и формы.</p>
    <div class="grid-2">
      <div class="field"><label for="phone">Телефон<span class="hint">Как показывать на сайте: +994 55 544 80 80</span></label><input id="phone" type="text" name="phone" value="<?= e($v['phone']) ?>" required></div>
      <div class="field"><label for="wa_number">WhatsApp<span class="hint">Только цифры с кодом страны: 994555448080</span></label><input id="wa_number" type="text" name="wa_number" value="<?= e($v['wa_number']) ?>" inputmode="numeric" required></div>
      <div class="field"><label for="email">E-mail</label><input id="email" type="email" name="email" value="<?= e($v['email']) ?>" required></div>
      <div class="field"><label for="address">Адрес</label><input id="address" type="text" name="address" value="<?= e($v['address']) ?>" required></div>
    </div>
    <div class="field"><label for="maps_url">Ссылка на карту<span class="hint">Google Maps, начинается с https://</span></label><input id="maps_url" type="url" name="maps_url" value="<?= e($v['maps_url']) ?>"></div>
    <div class="field"><label for="wa_text">Текст сообщения WhatsApp по умолчанию</label><textarea id="wa_text" name="wa_text" maxlength="500"><?= e($v['wa_text']) ?></textarea></div>
  </div>
  <div class="card">
    <h2>Сайт и SEO</h2>
    <div class="grid-2">
      <div class="field"><label for="site_name">Название сайта</label><input id="site_name" type="text" name="site_name" value="<?= e($v['site_name']) ?>" required></div>
      <div class="field"><label for="site_url">Основной адрес сайта<span class="hint">Используется в canonical, sitemap.xml и Open Graph</span></label><input id="site_url" type="url" name="site_url" value="<?= e($v['site_url']) ?>" required></div>
      <div class="field"><label for="gtm_id">Google Tag Manager ID<span class="hint">GTM-XXXXXXX. Загружается только после согласия посетителя на cookies</span></label><input id="gtm_id" type="text" name="gtm_id" value="<?= e($v['gtm_id']) ?>"></div>
      <div class="field"><label for="notify_email">E-mail для уведомлений о заявках<span class="hint">Необязательно. Нужна рабочая функция mail() на хостинге</span></label><input id="notify_email" type="email" name="notify_email" value="<?= e($v['notify_email']) ?>"></div>
    </div>
  </div>
  <div class="form-actions"><button class="btn btn-gold" type="submit">Сохранить настройки</button></div>
</form>
