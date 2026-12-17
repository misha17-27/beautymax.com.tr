<?php
$bySlug = array_column($pages, null, 'slug');
$texts = array_count_values(array_column(text_defaults(), 'g'));
$lang = admin_lang();
?>
<div class="card">
  <?= admin_lang_tabs('pages', [], $lang, 'Ссылки ниже открывают выбранный язык.') ?>
  <p class="muted">Тексты и картинки каждой страницы меняются в разделе «Тексты сайта». Здесь — адреса страниц и SEO (title и description для Google). У страниц «О нас», «Заметки экспертов» и юридических страниц основной текст редактируется целиком.</p>
  <div class="table-wrap"><table class="responsive">
    <thead><tr><th>Страница</th><th>Адрес</th><th>Текст</th><th>SEO</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($groups as $slug => [$label, $url]): if (!isset($bySlug[$slug])) continue; $p = $bySlug[$slug]; ?>
      <tr>
        <td data-label="Страница"><strong><?= e($label) ?></strong></td>
        <td data-label="Адрес"><span class="chip"><?= e(lang_url($url, $lang)) ?></span></td>
        <td data-label="Текст"><span class="dot dot-ok" title="Редактируется"></span><span class="muted small"><?= $p['editable'] ? 'HTML + ' : '' ?><?= (int) ($texts[$slug] ?? 0) ?> фрагм.</span></td>
        <td data-label="SEO"><span class="dot <?= $p['title'] !== '' && $p['meta_description'] !== '' ? 'dot-ok' : 'dot-warn' ?>" title="<?= e($p['title']) ?>"></span></td>
        <td class="row-actions-cell"><div class="row-actions">
          <a class="btn btn-light btn-sm" href="<?= e(admin_url('texts', ['group' => $slug, 'lang' => $lang])) ?>">Тексты</a>
          <a class="btn btn-light btn-sm" href="<?= e(admin_url('page_edit', ['slug' => $slug, 'lang' => $lang])) ?>"><?= $p['editable'] ? 'Редактировать' : 'SEO' ?></a>
          <a class="btn btn-light btn-sm" href="<?= e(lang_url($url, $lang)) ?>" target="_blank" rel="noopener">Открыть</a>
        </div></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
</div>
<div class="card">
  <h2>Общие элементы</h2>
  <div class="table-wrap"><table class="responsive">
    <tbody>
    <?php foreach (['layout', 'products', 'product', '404'] as $slug): [$label, $url] = $groups[$slug]; ?>
      <tr>
        <td data-label="Элемент"><strong><?= e($label) ?></strong></td>
        <td data-label="Текст"><span class="muted small"><?= (int) ($texts[$slug] ?? 0) ?> фрагм.</span></td>
        <td class="row-actions-cell"><div class="row-actions">
          <a class="btn btn-light btn-sm" href="<?= e(admin_url('texts', ['group' => $slug, 'lang' => $lang])) ?>">Тексты</a>
          <?php if ($slug === 'product'): ?><a class="btn btn-light btn-sm" href="<?= e(admin_url('products')) ?>">Товары</a><?php endif; ?>
        </div></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
</div>
