<?php
$bySlug = array_column($pages, null, 'slug');
$texts = array_count_values(array_column(text_defaults(), 'g'));
$lang = admin_lang();
?>
<div class="card">
  <?= admin_lang_tabs('pages', [], $lang, __('Ссылки ниже открывают выбранный язык.')) ?>
  <p class="muted"><?= e(__('Тексты и картинки каждой страницы меняются в разделе «Тексты сайта». Здесь — адреса страниц и SEO (title и description для Google). У страниц «О нас», «Заметки экспертов» и юридических страниц основной текст редактируется целиком.')) ?></p>
  <div class="table-wrap"><table class="responsive">
    <thead><tr><th><?= e(__('Страница')) ?></th><th><?= e(__('Адрес')) ?></th><th><?= e(__('Текст')) ?></th><th>SEO</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($groups as $slug => [$label, $url]): if (!isset($bySlug[$slug])) continue; $p = $bySlug[$slug]; ?>
      <tr>
        <td data-label="<?= e(__('Страница')) ?>"><strong><?= e($label) ?></strong></td>
        <td data-label="<?= e(__('Адрес')) ?>"><span class="chip"><?= e(lang_url($url, $lang)) ?></span></td>
        <td data-label="<?= e(__('Текст')) ?>"><span class="dot dot-ok" title="<?= e(__('Редактируется')) ?>"></span><span class="muted small"><?= $p['editable'] ? 'HTML + ' : '' ?><?= e(__('{n} фрагм.', ['{n}' => (int) ($texts[$slug] ?? 0)])) ?></span></td>
        <td data-label="SEO"><span class="dot <?= $p['title'] !== '' && $p['meta_description'] !== '' ? 'dot-ok' : 'dot-warn' ?>" title="<?= e($p['title']) ?>"></span></td>
        <td class="row-actions-cell"><div class="row-actions">
          <a class="btn btn-light btn-sm" href="<?= e(admin_url('texts', ['group' => $slug, 'lang' => $lang])) ?>"><?= e(__('Тексты')) ?></a>
          <a class="btn btn-light btn-sm" href="<?= e(admin_url('page_edit', ['slug' => $slug, 'lang' => $lang])) ?>"><?= $p['editable'] ? e(__('Редактировать')) : 'SEO' ?></a>
          <a class="btn btn-light btn-sm" href="<?= e(lang_url($url, $lang)) ?>" target="_blank" rel="noopener"><?= e(__('Открыть')) ?></a>
        </div></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
</div>
<div class="card">
  <h2><?= e(__('Общие элементы')) ?></h2>
  <div class="table-wrap"><table class="responsive">
    <tbody>
    <?php foreach (['layout', 'products', 'product', '404'] as $slug): [$label, $url] = $groups[$slug]; ?>
      <tr>
        <td data-label="<?= e(__('Элемент')) ?>"><strong><?= e($label) ?></strong></td>
        <td data-label="<?= e(__('Текст')) ?>"><span class="muted small"><?= e(__('{n} фрагм.', ['{n}' => (int) ($texts[$slug] ?? 0)])) ?></span></td>
        <td class="row-actions-cell"><div class="row-actions">
          <a class="btn btn-light btn-sm" href="<?= e(admin_url('texts', ['group' => $slug, 'lang' => $lang])) ?>"><?= e(__('Тексты')) ?></a>
          <?php if ($slug === 'product'): ?><a class="btn btn-light btn-sm" href="<?= e(admin_url('products')) ?>"><?= e(__('Товары')) ?></a><?php endif; ?>
        </div></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
</div>
