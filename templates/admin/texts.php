<?php [$groupLabel, $groupUrl] = $groups[$group]; $isBase = $lang === default_lang(); ?>
<div class="texts-layout">
  <nav class="card texts-groups" aria-label="<?= e(__('Страницы сайта')) ?>">
    <?php foreach ($groups as $slug => [$label]): if (empty($counts[$slug])) continue; ?>
      <a href="<?= e(admin_url('texts', ['group' => $slug, 'lang' => $lang])) ?>"<?= $slug === $group ? ' class="on" aria-current="page"' : '' ?>>
        <span><?= e($label) ?></span>
        <small><?= (int) $counts[$slug] ?><?php if (!empty($changedCounts[$slug])): ?> · <b><?= e(__('{n} изм.', ['{n}' => (int) $changedCounts[$slug]])) ?></b><?php endif; ?></small>
      </a>
    <?php endforeach; ?>
  </nav>

  <form class="texts-form" method="post" action="<?= e(admin_url('texts', ['group' => $group, 'lang' => $lang])) ?>" enctype="multipart/form-data" data-track-changes>
    <?= csrf_field() ?>
    <div class="card texts-head">
      <div>
        <h2><?= e($groupLabel) ?> <span class="chip"><?= e(languages()[$lang]['code']) ?></span></h2>
        <?= admin_lang_tabs('texts', ['group' => $group], $lang) ?>
        <p class="muted small"><?= e(__('Тексты идут в том же порядке, что и на странице.')) ?> <code>{{phone}}</code>, <code>{{email}}</code>, <code>{{address}}</code> <?= e(__('подставляются из раздела «Контакты и соцсети».')) ?><?php if (!$isBase): ?> <?= e(__('Под каждым полем — азербайджанский оригинал. Картинки общие для всех языков.')) ?><?php endif; ?></p>
      </div>
      <div class="actions">
        <input type="search" class="texts-search" placeholder="<?= e(__('Найти текст…')) ?>" data-texts-search aria-label="<?= e(__('Поиск по текстам')) ?>">
        <a class="btn btn-light" href="<?= e(lang_url($groupUrl, $lang)) ?>" target="_blank" rel="noopener"><?= e(__('Открыть страницу')) ?></a>
      </div>
    </div>

    <div class="card">
      <?php foreach ($rows as $key => $item):
          $value = $item['current'];
          $changed = $item['changed'];
          $id = 'f-' . str_replace('.', '-', $key);
      ?>
        <div class="text-row<?= $changed ? ' changed' : '' ?>" data-text-row>
          <div class="text-meta">
            <label for="<?= e($id) ?>"><?= e(text_tag_label($item['tag'])) ?></label>
            <?php if ($item['type'] === 'img' && !$isBase): ?><span class="pill"><?= e(__('общая для всех языков')) ?></span><?php endif; ?>
            <?php if ($changed): ?>
              <span class="pill pill-new"><?= e(__('изменено')) ?></span>
              <label class="check small"><input type="checkbox" name="reset[<?= e($key) ?>]" value="1"> <?= e(__('вернуть исходное')) ?></label>
            <?php endif; ?>
          </div>
          <?php if ($item['type'] === 'img'): ?>
            <div class="text-img">
              <img src="<?= e(is_safe_image_path($value) ? $value : $item['default']) ?>" alt="" loading="lazy">
              <div class="text-img-fields">
                <input id="<?= e($id) ?>" type="text" name="t[<?= e($key) ?>]" value="<?= e($value) ?>" spellcheck="false">
                <span class="hint"><?= e(__('Путь к картинке из раздела «Изображения» или загрузите новую:')) ?></span>
                <input type="file" name="img[<?= e($key) ?>]" accept="image/jpeg,image/png,image/webp,image/gif">
              </div>
            </div>
          <?php elseif (mb_strlen($value) > 70 || str_contains($value, "\n")): ?>
            <textarea id="<?= e($id) ?>" name="t[<?= e($key) ?>]" rows="<?= min(8, max(2, (int) ceil(mb_strlen($value) / 95))) ?>" lang="<?= e($lang) ?>"><?= e($value) ?></textarea>
          <?php else: ?>
            <input id="<?= e($id) ?>" type="text" name="t[<?= e($key) ?>]" value="<?= e($value) ?>" lang="<?= e($lang) ?>">
          <?php endif; ?>
          <?php if ($item['az'] !== null): ?><span class="hint" lang="az">AZ: <?= e(mb_strimwidth($item['az'], 0, 220, '…')) ?></span><?php endif; ?>
          <?php if ($changed && $item['type'] !== 'img'): ?><span class="hint"><?= e(__('Исходный текст:')) ?> <?= e(mb_strimwidth($item['default'], 0, 200, '…')) ?></span><?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="form-actions sticky-actions"><button class="btn btn-gold" type="submit"><?= e(__('Сохранить изменения')) ?></button></div>
  </form>
</div>
