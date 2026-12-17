<?php foreach ($warnings as $w): ?><div class="alert alert-warn"><?= e($w) ?></div><?php endforeach; ?>
<div class="stats">
  <a class="stat accent" href="<?= e(admin_url('requests', ['status' => 'new'])) ?>"><b><?= $stats['new'] ?></b><span>Новых заявок</span></a>
  <a class="stat" href="<?= e(admin_url('requests')) ?>"><b><?= $stats['total'] ?></b><span>Всего заявок</span></a>
  <a class="stat" href="<?= e(admin_url('products')) ?>"><b><?= $stats['products'] ?></b><span>Товаров на сайте</span></a>
  <a class="stat" href="<?= e(admin_url('products')) ?>"><b><?= $stats['hidden'] ?></b><span>Скрытых товаров</span></a>
</div>
<div class="card">
  <h2>Последние заявки</h2>
  <?php if (!$latest): ?>
    <p class="muted">Заявок пока нет. Они появятся здесь, когда посетители отправят форму «Təchizat sorğusu» или заявку на дилерство.</p>
  <?php else: ?>
  <div class="table-wrap"><table class="responsive">
    <thead><tr><th>№</th><th>Дата</th><th>Тип</th><th>Имя</th><th>Телефон</th><th>Статус</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($latest as $r): ?>
      <tr>
        <td data-label="№"><?= (int) $r['id'] ?></td>
        <td data-label="Дата"><?= e(substr($r['created_at'], 0, 16)) ?></td>
        <td data-label="Тип"><?= $r['type'] === 'dealer' ? 'Дилерство' : 'Поставка' ?></td>
        <td data-label="Имя"><?= e($r['name'] ?: '—') ?></td>
        <td data-label="Телефон"><?= e($r['phone'] ?: '—') ?></td>
        <td data-label="Статус"><span class="pill <?= $r['status'] === 'new' ? 'pill-new' : 'pill-ok' ?>"><?= $r['status'] === 'new' ? 'Новая' : 'Прочитана' ?></span></td>
        <td class="row-actions-cell"><a class="btn btn-light btn-sm" href="<?= e(admin_url('request_view', ['id' => $r['id']])) ?>">Открыть</a></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <?php endif; ?>
</div>
<div class="card">
  <h2>Быстрые действия</h2>
  <div class="form-actions">
    <a class="btn btn-gold" href="<?= e(admin_url('product_edit')) ?>">+ Добавить товар</a>
    <a class="btn btn-light" href="<?= e(admin_url('texts')) ?>">Тексты сайта</a>
    <a class="btn btn-light" href="<?= e(admin_url('media')) ?>">Изображения</a>
    <a class="btn btn-light" href="<?= e(admin_url('contacts')) ?>">Контакты и соцсети</a>
    <a class="btn btn-light" href="/sitemap.xml" target="_blank" rel="noopener">sitemap.xml</a>
  </div>
</div>
