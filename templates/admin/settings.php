<?php $v = $values; ?>
<?php if ($errors): ?><div class="alert alert-error" role="alert"><ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" action="<?= e(admin_url('settings')) ?>" data-track-changes>
  <?= csrf_field() ?>
  <div class="card">
    <h2>Сайт и SEO</h2>
    <div class="grid-2">
      <div class="field"><label for="site_name">Название сайта</label><input id="site_name" type="text" name="site_name" value="<?= e($v['site_name']) ?>" maxlength="120" required></div>
      <div class="field"><label for="site_url">Основной адрес сайта<span class="hint">Используется в canonical, sitemap.xml и Open Graph</span></label><input id="site_url" type="url" name="site_url" value="<?= e($v['site_url']) ?>" required></div>
      <div class="field"><label for="gtm_id">Google Tag Manager ID<span class="hint">GTM-XXXXXXX. Загружается только после согласия посетителя на cookies</span></label><input id="gtm_id" type="text" name="gtm_id" value="<?= e($v['gtm_id']) ?>" maxlength="20"></div>
    </div>
    <p class="muted small">Title и description каждой страницы задаются в разделе «Страницы», у товаров — в карточке товара.</p>
  </div>
  <div class="form-actions"><button class="btn btn-gold" type="submit">Сохранить</button></div>
</form>
