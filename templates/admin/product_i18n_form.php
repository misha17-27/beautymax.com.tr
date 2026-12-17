<?php
$f = $form;
$b = $base;
$code = languages()[$lang]['code'];
$field = function (string $name, string $label, bool $long = false, int $max = 200, string $hint = '') use ($f, $b, $lang) {
    $az = is_array($b[$name]) ? pairs_to_text($b[$name]) : (string) $b[$name];
    $val = is_array($f[$name]) ? pairs_to_text($f[$name]) : (string) $f[$name];
    ob_start(); ?>
    <div class="field"><label for="<?= $name ?>"><?= e($label) ?><?php if ($hint): ?><span class="hint"><?= e($hint) ?></span><?php endif; ?></label>
      <?php if ($long): ?><textarea id="<?= $name ?>" name="<?= $name ?>" maxlength="<?= $max ?>" lang="<?= e($lang) ?>"><?= e($val) ?></textarea>
      <?php else: ?><input id="<?= $name ?>" type="text" name="<?= $name ?>" value="<?= e($val) ?>" maxlength="<?= $max ?>" lang="<?= e($lang) ?>"><?php endif; ?>
      <?php if ($az !== ''): ?><span class="hint" lang="az">AZ: <?= nl2br(e(mb_strimwidth($az, 0, 400, '…'))) ?></span><?php endif; ?>
    </div>
    <?php return ob_get_clean();
};
?>
<div class="toolbar">
  <span class="chip"><?= e(lang_url('/' . $b['slug'] . '.html', $lang)) ?></span>
  <div class="actions">
    <a class="btn btn-light" href="<?= e(admin_url('products')) ?>">← Все товары</a>
    <?php if ($b['is_active']): ?><a class="btn btn-light" href="<?= e(lang_url('/' . $b['slug'] . '.html', $lang)) ?>" target="_blank" rel="noopener">Открыть на сайте</a><?php endif; ?>
  </div>
</div>
<?= admin_lang_tabs('product_edit', ['id' => $id], $lang, 'Пустое поле — на сайте будет азербайджанский вариант.') ?>

<form method="post" action="<?= e(admin_url('product_edit', ['id' => $id, 'lang' => $lang])) ?>" data-track-changes>
  <?= csrf_field() ?>
  <div class="form-grid">
    <div>
      <div class="card">
        <h2>Основное <span class="chip"><?= e($code) ?></span></h2>
        <div class="grid-2">
          <?= $field('product_name', 'Название на упаковке', false, 160) ?>
          <?= $field('card_subtitle', 'Подпись на карточке', false, 120) ?>
          <?= $field('kicker', 'Надзаголовок', false, 160) ?>
          <?= $field('subtitle', 'Подзаголовок', false, 160) ?>
        </div>
        <?= $field('description', 'Краткое описание', true, 2000) ?>
        <?= $field('specs', 'Характеристики', true, 4000, 'Каждая строка: «Название | Значение»') ?>
      </div>
      <div class="card">
        <h2>Назначение</h2>
        <div class="grid-2">
          <?= $field('use_title', 'Назначение — заголовок') ?>
          <?= $field('why_title', '«Почему этот продукт» — заголовок') ?>
          <?= $field('use_text', 'Назначение — текст', true, 3000) ?>
          <?= $field('why_text', '«Почему этот продукт» — текст', true, 3000) ?>
        </div>
      </div>
      <div class="card">
        <h2>Технический профиль</h2>
        <?= $field('brief_text', 'Текст', true, 3000) ?>
        <?= $field('brief_facts', 'Факты', true, 4000, 'Каждая строка: «Название | Значение»') ?>
        <?= $field('related_tag', 'Подпись в блоке «Похожие товары»', false, 80) ?>
      </div>
      <div class="card">
        <h2>SEO</h2>
        <?= $field('meta_title', 'Title страницы', false, 160) ?>
        <?= $field('meta_description', 'Meta description', true, 320) ?>
      </div>
    </div>
    <div class="sticky">
      <div class="card">
        <h2><?= e($b['full_title']) ?></h2>
        <?php if ($b['img_front']): ?><div class="preview"><img src="<?= e($b['img_front']) ?>" alt=""></div><?php endif; ?>
        <?= $field('img_alt', 'Alt-текст главного фото') ?>
        <div class="form-actions"><button class="btn btn-gold" type="submit">Сохранить перевод</button></div>
      </div>
    </div>
  </div>
</form>
