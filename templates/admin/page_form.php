<?php
$isBase = $lang === default_lang();
$url = lang_url('/' . ($page['slug'] === 'index' ? '' : $page['slug']), $lang);
?>
<div class="toolbar">
  <span class="chip"><?= e($url) ?></span>
  <div class="actions">
    <a class="btn btn-light" href="<?= e(admin_url('pages')) ?>">← <?= e(__('Все страницы')) ?></a>
    <?php if (isset(text_groups()[$page['slug']])): ?><a class="btn btn-light" href="<?= e(admin_url('texts', ['group' => $page['slug'], 'lang' => $lang])) ?>"><?= e(__('Тексты страницы')) ?></a><?php endif; ?>
    <a class="btn btn-light" href="<?= e($url) ?>" target="_blank" rel="noopener"><?= e(__('Открыть на сайте')) ?></a>
  </div>
</div>
<?= admin_lang_tabs('page_edit', ['slug' => $page['slug']], $lang, $isBase ? '' : __('Пустое поле — на сайте будет азербайджанский вариант.')) ?>
<?php if (!$page['editable']): ?><div class="alert alert-info"><?= strtr(e(__('Здесь меняются title и description для Google. Все тексты и картинки этой страницы редактируются в разделе {link}.')), ['{link}' => '<a href="' . e(admin_url('texts', ['group' => $page['slug'], 'lang' => $lang])) . '">«' . e(__('Тексты сайта')) . '»</a>']) ?></div><?php endif; ?>
<?php if ($errors): ?><div class="alert alert-error" role="alert"><ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" action="<?= e(admin_url('page_edit', ['slug' => $page['slug'], 'lang' => $lang])) ?>" data-track-changes>
  <?= csrf_field() ?>
  <div class="card">
    <h2>SEO <span class="chip"><?= e(languages()[$lang]['code']) ?></span></h2>
    <div class="field"><label for="title">Title<span class="hint"><?= e(__('Заголовок во вкладке браузера и в Google, до 60–70 символов')) ?></span></label>
      <input id="title" type="text" name="title" value="<?= e($page['title']) ?>" maxlength="160"<?= $isBase ? ' required' : ' placeholder="' . e($base['title']) . '"' ?>>
      <?php if (!$isBase): ?><span class="hint" lang="az">AZ: <?= e($base['title']) ?></span><?php endif; ?></div>
    <div class="field"><label for="meta_description">Meta description<span class="hint"><?= e(__('140–160 символов')) ?></span></label>
      <textarea id="meta_description" name="meta_description" maxlength="320"<?= $isBase ? '' : ' placeholder="' . e($base['meta_description']) . '"' ?>><?= e($page['meta_description']) ?></textarea>
      <?php if (!$isBase): ?><span class="hint" lang="az">AZ: <?= e($base['meta_description']) ?></span><?php endif; ?></div>
  </div>
  <?php if ($page['editable']): ?>
  <div class="card">
    <h2><?= e(__('Содержимое страницы (HTML)')) ?> <span class="chip"><?= e(languages()[$lang]['code']) ?></span></h2>
    <p class="muted tokens"><?= e(__('Можно менять тексты внутри тегов, сохраняя разметку. Подставляемые значения из настроек:')) ?>
      <code>{{phone}}</code> <code>{{email}}</code> <code>{{address}}</code> <code>{{site_name}}</code>.
      <?= e(__('Скрипты и обработчики событий удаляются автоматически.')) ?></p>
    <div class="field"><label for="content" class="sr-only">HTML</label>
      <textarea id="content" class="code" name="content" spellcheck="false"><?= e((string) $page['content']) ?></textarea></div>
  </div>
  <?php endif; ?>
  <div class="form-actions"><button class="btn btn-gold" type="submit"><?= e(__('Сохранить')) ?></button></div>
</form>
