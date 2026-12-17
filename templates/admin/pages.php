<div class="topbar"><h1>Страницы</h1></div>
<div class="card">
  <p class="muted">У всех страниц можно изменить SEO-заголовок и описание. У страниц с пометкой «Текст» редактируется и основное содержимое — сюда вставляются тексты «Haqqımızda» и юридических страниц.</p>
  <div class="table-wrap"><table class="responsive">
    <thead><tr><th>Страница</th><th>Title</th><th>Редактируется</th><th>Изменена</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($pages as $p): ?>
      <tr>
        <td data-label="Страница"><strong>/<?= e($p['slug'] === 'index' ? '' : $p['slug'] . '.html') ?></strong></td>
        <td data-label="Title"><?= e(mb_strimwidth($p['title'], 0, 70, '…')) ?></td>
        <td data-label="Редактируется"><span class="pill <?= $p['editable'] ? 'pill-ok' : 'pill-muted' ?>"><?= $p['editable'] ? 'Текст + SEO' : 'Только SEO' ?></span></td>
        <td data-label="Изменена"><?= e(substr($p['updated_at'], 0, 16)) ?></td>
        <td class="row-actions-cell"><div class="row-actions">
          <a class="btn btn-light btn-sm" href="<?= e(admin_url('page_edit', ['slug' => $p['slug']])) ?>">Изменить</a>
          <a class="btn btn-light btn-sm" href="/<?= e($p['slug'] === 'index' ? '' : $p['slug'] . '.html') ?>" target="_blank" rel="noopener">Открыть</a>
        </div></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
</div>
