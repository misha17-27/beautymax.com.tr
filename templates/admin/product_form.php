<?php
$f = $form;
$img = function (string $field, string $label, string $hint, bool $removable) use ($f) {
    $src = $f[$field] ?? '';
    ob_start(); ?>
    <div class="img-field">
      <label for="<?= $field ?>"><?= e($label) ?> <span class="hint"><?= e($hint) ?></span></label>
      <div class="preview<?= $src ? '' : ' empty' ?>" id="pv-<?= $field ?>"><?php if ($src): ?><img src="<?= e($src) ?>" alt=""><?php endif; ?></div>
      <input id="<?= $field ?>" type="file" name="<?= $field ?>" accept="image/jpeg,image/png,image/webp" data-preview="pv-<?= $field ?>">
      <?php if ($removable && $src): ?><label class="check"><input type="checkbox" name="remove_<?= $field ?>" value="1"> <?= e(__('Удалить изображение')) ?></label><?php endif; ?>
    </div>
    <?php return ob_get_clean();
};
?>
<div class="toolbar">
  <span></span>
  <div class="actions">
    <a class="btn btn-light" href="<?= e(admin_url('products')) ?>">← <?= e(__('Все товары')) ?></a>
    <?php if ($id && $f['is_active']): ?><a class="btn btn-light" href="/<?= e($f['slug']) ?>" target="_blank" rel="noopener"><?= e(__('Открыть на сайте')) ?></a><?php endif; ?>
  </div>
</div>
<?php if ($id): ?><?= admin_lang_tabs('product_edit', ['id' => $id], default_lang(), __('Фото, адрес, категория и порядок — общие для всех языков.')) ?><?php endif; ?>
<?php if ($errors): ?><div class="alert alert-error" role="alert"><ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div><?php endif; ?>

<form method="post" enctype="multipart/form-data" action="<?= e(admin_url('product_edit', $id ? ['id' => $id] : [])) ?>" data-track-changes>
  <?= csrf_field() ?>
  <div class="form-grid">
    <div>
      <div class="card">
        <h2><?= e(__('Основное')) ?></h2>
        <div class="grid-2">
          <div class="field"><label for="name"><?= e(__('Название *')) ?><span class="hint"><?= e(__('Коротко, как на карточке: «Fine», «Sub-Q», «BIO»')) ?></span></label>
            <input id="name" type="text" name="name" value="<?= e($f['name']) ?>" maxlength="80" required data-slug-source></div>
          <div class="field"><label for="full_title"><?= e(__('Полное название')) ?><span class="hint"><?= e(__('По умолчанию «BeautyMax + название»')) ?></span></label>
            <input id="full_title" type="text" name="full_title" value="<?= e($f['full_title']) ?>" maxlength="120"></div>
          <div class="field"><label for="slug"><?= e(__('Адрес страницы (slug)')) ?><span class="hint"><?= e(__('Латиница и дефисы. Страница: /slug')) ?></span></label>
            <input id="slug" type="text" name="slug" value="<?= e($f['slug']) ?>" maxlength="80" pattern="[a-z0-9-]+" data-slug-target></div>
          <div class="field"><label for="product_name"><?= e(__('Название на упаковке')) ?><span class="hint"><?= e(__('Напр. «BeautyMax Fine With Lidocaine»')) ?></span></label>
            <input id="product_name" type="text" name="product_name" value="<?= e($f['product_name']) ?>" maxlength="160"></div>
          <div class="field"><label for="category"><?= e(__('Категория (фильтр каталога)')) ?></label>
            <select id="category" name="category"><?php foreach (product_categories() as $k => $label): ?><option value="<?= e($k) ?>"<?= $f['category'] === $k ? ' selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?></select></div>
          <div class="field"><label for="card_subtitle"><?= e(__('Подпись на карточке')) ?><span class="hint"><?= e(__('Напр. «Lidokain ilə · 1 ml»')) ?></span></label>
            <input id="card_subtitle" type="text" name="card_subtitle" value="<?= e($f['card_subtitle']) ?>" maxlength="120"></div>
          <div class="field"><label for="kicker"><?= e(__('Надзаголовок')) ?></label>
            <input id="kicker" type="text" name="kicker" value="<?= e($f['kicker']) ?>" maxlength="160"></div>
          <div class="field"><label for="subtitle"><?= e(__('Подзаголовок')) ?></label>
            <input id="subtitle" type="text" name="subtitle" value="<?= e($f['subtitle']) ?>" maxlength="160"></div>
        </div>
        <div class="field"><label for="description"><?= e(__('Краткое описание')) ?></label>
          <textarea id="description" name="description" maxlength="2000"><?= e($f['description']) ?></textarea></div>
        <div class="field"><label for="specs"><?= e(__('Характеристики')) ?><span class="hint"><?= e(__('Каждая строка: «Название | Значение»')) ?></span></label>
          <textarea id="specs" name="specs" placeholder="Hialuron turşusu | 20 mq/ml"><?= e(pairs_to_text($f['specs'])) ?></textarea></div>
      </div>

      <div class="card">
        <h2><?= e(__('Блок «Nə üçün istifadə olunur?»')) ?></h2>
        <div class="grid-2">
          <div class="field"><label for="use_title"><?= e(__('Назначение — заголовок')) ?></label><input id="use_title" type="text" name="use_title" value="<?= e($f['use_title']) ?>" maxlength="200"></div>
          <div class="field"><label for="why_title"><?= e(__('«Почему этот продукт» — заголовок')) ?></label><input id="why_title" type="text" name="why_title" value="<?= e($f['why_title']) ?>" maxlength="200"></div>
          <div class="field"><label for="use_text"><?= e(__('Назначение — текст')) ?></label><textarea id="use_text" name="use_text" maxlength="3000"><?= e($f['use_text']) ?></textarea></div>
          <div class="field"><label for="why_text"><?= e(__('«Почему этот продукт» — текст')) ?></label><textarea id="why_text" name="why_text" maxlength="3000"><?= e($f['why_text']) ?></textarea></div>
        </div>
      </div>

      <div class="card">
        <h2><?= e(__('Технический профиль')) ?></h2>
        <p class="muted"><?= e(__('Блок показывается, если заполнен текст или факты.')) ?></p>
        <div class="field"><label for="brief_text"><?= e(__('Текст')) ?></label><textarea id="brief_text" name="brief_text" maxlength="3000"><?= e($f['brief_text']) ?></textarea></div>
        <div class="field"><label for="brief_facts"><?= e(__('Факты')) ?><span class="hint"><?= e(__('Каждая строка: «Название | Значение»')) ?></span></label>
          <textarea id="brief_facts" name="brief_facts"><?= e(pairs_to_text($f['brief_facts'])) ?></textarea></div>
        <div class="field"><label for="related_tag"><?= e(__('Подпись в блоке «Əlaqəli məhsullar»')) ?></label>
          <input id="related_tag" type="text" name="related_tag" value="<?= e($f['related_tag']) ?>" maxlength="80"></div>
      </div>

      <div class="card">
        <h2>SEO</h2>
        <div class="field"><label for="meta_title"><?= e(__('Title страницы')) ?><span class="hint"><?= e(__('До 60–70 символов. Пусто — «Полное название | название сайта»')) ?></span></label>
          <input id="meta_title" type="text" name="meta_title" value="<?= e($f['meta_title']) ?>" maxlength="160"></div>
        <div class="field"><label for="meta_description">Meta description<span class="hint"><?= e(__('140–160 символов, для Google')) ?></span></label>
          <textarea id="meta_description" name="meta_description" maxlength="320"><?= e($f['meta_description']) ?></textarea></div>
      </div>
    </div>

    <div class="sticky">
      <div class="card">
        <h2><?= e(__('Публикация')) ?></h2>
        <div class="field"><label class="check"><input type="checkbox" name="is_active" value="1"<?= $f['is_active'] ? ' checked' : '' ?>> <?= e(__('Показывать на сайте')) ?></label></div>
        <div class="field"><label for="sort_order"><?= e(__('Порядок')) ?><span class="hint"><?= e(__('Меньше — выше в списке')) ?></span></label>
          <input id="sort_order" type="number" name="sort_order" value="<?= (int) $f['sort_order'] ?>" min="0" max="9999"></div>
        <div class="form-actions"><button class="btn btn-gold" type="submit"><?= e(__('Сохранить')) ?></button></div>
      </div>
      <div class="card">
        <h2><?= e(__('Изображения')) ?></h2>
        <p class="muted"><?= e(__('JPG, PNG или WEBP до 5 МБ. Загруженные фото автоматически сжимаются в WEBP.')) ?></p>
        <?= $img('img_front', __('Лицевая сторона *'), __('Главное фото на странице товара'), false) ?>
        <?= $img('img_back', __('Обратная сторона'), __('Второе фото в галерее'), true) ?>
        <?= $img('img_card', __('Фото для карточки'), __('Лучше PNG/WEBP с прозрачным фоном'), true) ?>
        <div class="field"><label for="img_alt"><?= e(__('Alt-текст главного фото')) ?><span class="hint"><?= e(__('Описание для SEO и незрячих')) ?></span></label>
          <input id="img_alt" type="text" name="img_alt" value="<?= e($f['img_alt']) ?>" maxlength="200"></div>
      </div>
    </div>
  </div>
</form>
