<?php
$tile = function (array $f, bool $deletable): string {
    $isVideo = (bool) preg_match('/\.(mp4|webm)$/', $f['path']);
    ob_start(); ?>
  <figure class="media-tile">
    <div class="media-thumb"><?php if ($isVideo): ?><video src="<?= e($f['path']) ?>" muted preload="metadata"></video><?php else: ?><img src="<?= e($f['path']) ?>" alt="" loading="lazy"><?php endif; ?></div>
    <figcaption>
      <button type="button" class="media-path" data-copy="<?= e($f['path']) ?>" title="Нажмите, чтобы скопировать путь"><?= e(ltrim($f['path'], '/')) ?></button>
      <?php if ($deletable): ?>
      <form method="post" action="<?= e(admin_url('media_delete')) ?>" data-confirm="Удалить файл <?= e(basename($f['path'])) ?>?"><?= csrf_field() ?>
        <input type="hidden" name="file" value="<?= e(basename($f['path'])) ?>">
        <button class="btn btn-icon-danger btn-sm" type="submit" aria-label="Удалить" title="Удалить">✕</button>
      </form>
      <?php endif; ?>
    </figcaption>
  </figure>
<?php return (string) ob_get_clean();
};
?>
<div class="card">
  <h2>Загрузить файлы</h2>
  <form class="upload-row" method="post" action="<?= e(admin_url('media_upload')) ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <label class="sr-only" for="files">Изображение или видео</label>
    <input id="files" type="file" name="files[]" multiple required accept="image/jpeg,image/png,image/webp,image/gif,video/mp4,video/webm">
    <button class="btn btn-gold" type="submit">Загрузить</button>
  </form>
  <p class="muted small">JPG / PNG / WEBP (автоматически сжимаются в WebP), GIF, MP4 / WEBM до <?= (int) $maxMb ?> МБ. Файлы попадают в <code>uploads/media/</code>.
    Нажмите на путь под картинкой, чтобы скопировать его, и вставьте в «Тексты сайта» или в HTML страницы.</p>
</div>

<div class="card">
  <h2>Загруженные (<?= count($uploaded) ?>)</h2>
  <?php if (!$uploaded): ?><p class="muted">Пока ничего не загружено.</p><?php endif; ?>
  <div class="media-grid"><?php foreach ($uploaded as $f) echo $tile($f, true); ?></div>
</div>

<?php if ($productImgs): ?>
<div class="card">
  <h2>Фото товаров (<?= count($productImgs) ?>)</h2>
  <p class="muted small">Меняются и удаляются в карточке товара.</p>
  <div class="media-grid"><?php foreach ($productImgs as $f) echo $tile($f, false); ?></div>
</div>
<?php endif; ?>

<div class="card">
  <h2>Медиа сайта (<?= count($theme) ?>)</h2>
  <p class="muted small">Картинки оформления сайта. Их можно использовать повторно, но удалить нельзя.</p>
  <div class="media-grid"><?php foreach ($theme as $f) echo $tile($f, false); ?></div>
</div>
