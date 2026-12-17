<?php
/**
 * One picture of the library. $action: 'delete' (uploaded file), 'hide' (theme picture: removed
 * from the library, the file stays), 'restore' (bring a removed theme picture back) or null.
 */
$tile = function (array $f, ?string $action): string {
    $isVideo = (bool) preg_match('/\.(mp4|webm)$/', $f['path']);
    $name = basename($f['path']);
    ob_start(); ?>
  <figure class="media-tile">
    <div class="media-thumb"><?php if ($isVideo): ?><video src="<?= e($f['path']) ?>" muted preload="metadata"></video><?php else: ?><img src="<?= e($f['path']) ?>" alt="" loading="lazy"><?php endif; ?></div>
    <figcaption>
      <button type="button" class="media-path" data-copy="<?= e($f['path']) ?>" title="<?= e(__('Нажмите, чтобы скопировать путь')) ?>"><?= e(ltrim($f['path'], '/')) ?></button>
      <?php if ($action === 'delete' || $action === 'hide'): ?>
      <form method="post" action="<?= e(admin_url($action === 'delete' ? 'media_delete' : 'media_hide')) ?>" data-confirm="<?= e($action === 'delete' ? __('Удалить файл {name}?', ['{name}' => $name]) : __('Удалить картинку {name} из медиатеки?', ['{name}' => $name])) ?>"><?= csrf_field() ?>
        <input type="hidden" name="file" value="<?= e($name) ?>">
        <button class="btn btn-icon-danger btn-sm" type="submit" aria-label="<?= e(__('Удалить')) ?>" title="<?= e(__('Удалить')) ?>">✕</button>
      </form>
      <?php elseif ($action === 'restore'): ?>
      <form method="post" action="<?= e(admin_url('media_restore')) ?>"><?= csrf_field() ?>
        <input type="hidden" name="file" value="<?= e($name) ?>">
        <button class="btn btn-sm" type="submit"><?= e(__('Вернуть')) ?></button>
      </form>
      <?php endif; ?>
    </figcaption>
    <?php if (!empty($f['used'])): ?><p class="media-used"><?= e(__('Используется: {where}', ['{where}' => implode(', ', $f['used'])])) ?></p><?php endif; ?>
  </figure>
<?php return (string) ob_get_clean();
};
?>
<div class="card">
  <h2><?= e(__('Загрузить файлы')) ?></h2>
  <form class="upload-row" method="post" action="<?= e(admin_url('media_upload')) ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <label class="sr-only" for="files"><?= e(__('Изображение или видео')) ?></label>
    <input id="files" type="file" name="files[]" multiple required accept="image/jpeg,image/png,image/webp,image/gif,video/mp4,video/webm">
    <button class="btn btn-gold" type="submit"><?= e(__('Загрузить')) ?></button>
  </form>
  <p class="muted small"><?= e(__('JPG / PNG / WEBP (автоматически сжимаются в WebP), GIF, MP4 / WEBM до {mb} МБ.', ['{mb}' => (int) $maxMb])) ?> <?= e(__('Файлы попадают в')) ?> <code>uploads/media/</code>.
    <?= e(__('Нажмите на путь под картинкой, чтобы скопировать его, и вставьте в «Тексты сайта» или в HTML страницы.')) ?></p>
</div>

<div class="card">
  <h2><?= e(__('Загруженные')) ?> (<?= count($uploaded) ?>)</h2>
  <?php if (!$uploaded): ?><p class="muted"><?= e(__('Пока ничего не загружено.')) ?></p><?php endif; ?>
  <div class="media-grid"><?php foreach ($uploaded as $f) echo $tile($f, 'delete'); ?></div>
</div>

<?php if ($productImgs): ?>
<div class="card">
  <h2><?= e(__('Фото товаров')) ?> (<?= count($productImgs) ?>)</h2>
  <p class="muted small"><?= e(__('Меняются и удаляются в карточке товара.')) ?></p>
  <div class="media-grid"><?php foreach ($productImgs as $f) echo $tile($f, null); ?></div>
</div>
<?php endif; ?>

<div class="card">
  <h2><?= e(__('Медиа сайта')) ?> (<?= count($theme) ?>)</h2>
  <p class="muted small"><?= e(__('Картинки оформления сайта. Их можно использовать повторно. Удалить можно картинку, которая нигде не показывается: сначала поставьте на её место другую в «Текстах сайта» или в карточке товара.')) ?></p>
  <div class="media-grid"><?php foreach ($theme as $f) echo $tile($f, 'hide'); ?></div>
</div>

<?php if ($hiddenTheme): ?>
<details class="card media-removed">
  <summary><?= e(__('Удалённые картинки оформления')) ?> (<?= count($hiddenTheme) ?>)</summary>
  <p class="muted small"><?= e(__('Файлы остаются на сервере, потому что входят в код сайта. Картинку можно вернуть в медиатеку.')) ?></p>
  <div class="media-grid"><?php foreach ($hiddenTheme as $f) echo $tile($f, 'restore'); ?></div>
</details>
<?php endif; ?>
