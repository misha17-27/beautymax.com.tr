<?php $url = '/' . ($page['slug'] === 'index' ? '' : $page['slug'] . '.html'); ?>
<div class="topbar">
  <h1>Страница <?= e($url) ?></h1>
  <div class="actions">
    <a class="btn btn-light" href="<?= e(admin_url('pages')) ?>">← Все страницы</a>
    <a class="btn btn-light" href="<?= e($url) ?>" target="_blank" rel="noopener">Открыть на сайте</a>
  </div>
</div>
<?php if ($errors): ?><div class="alert alert-error" role="alert"><ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" action="<?= e(admin_url('page_edit', ['slug' => $page['slug']])) ?>" data-track-changes>
  <?= csrf_field() ?>
  <div class="card">
    <h2>SEO</h2>
    <div class="field"><label for="title">Title<span class="hint">Заголовок во вкладке браузера и в Google, до 60–70 символов</span></label>
      <input id="title" type="text" name="title" value="<?= e($page['title']) ?>" maxlength="160" required></div>
    <div class="field"><label for="meta_description">Meta description<span class="hint">140–160 символов</span></label>
      <textarea id="meta_description" name="meta_description" maxlength="320"><?= e($page['meta_description']) ?></textarea></div>
  </div>
  <?php if ($page['editable']): ?>
  <div class="card">
    <h2>Содержимое страницы (HTML)</h2>
    <p class="muted tokens">Можно менять тексты внутри тегов, сохраняя разметку. Подставляемые значения из настроек:
      <code>{{phone}}</code> <code>{{email}}</code> <code>{{address}}</code> <code>{{site_name}}</code>.
      Скрипты и обработчики событий удаляются автоматически.</p>
    <div class="field"><label for="content" class="sr-only">HTML</label>
      <textarea id="content" class="code" name="content" spellcheck="false"><?= e((string) $page['content']) ?></textarea></div>
  </div>
  <?php endif; ?>
  <div class="form-actions"><button class="btn btn-gold" type="submit">Сохранить</button></div>
</form>
