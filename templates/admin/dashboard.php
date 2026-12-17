<?php foreach ($warnings as $w): ?><div class="alert alert-warn"><?= e($w) ?></div><?php endforeach; ?>
<div class="stats">
  <a class="stat accent" href="<?= e(admin_url('requests', ['status' => 'new'])) ?>"><b><?= $stats['new'] ?></b><span><?= e(__('Новых заявок')) ?></span></a>
  <a class="stat" href="<?= e(admin_url('requests')) ?>"><b><?= $stats['total'] ?></b><span><?= e(__('Всего заявок')) ?></span></a>
  <a class="stat" href="<?= e(admin_url('products')) ?>"><b><?= $stats['products'] ?></b><span><?= e(__('Товаров на сайте')) ?></span></a>
  <a class="stat" href="<?= e(admin_url('products')) ?>"><b><?= $stats['hidden'] ?></b><span><?= e(__('Скрытых товаров')) ?></span></a>
</div>
<div class="card">
  <h2><?= e(__('Последние заявки')) ?></h2>
  <?php if (!$latest): ?>
    <p class="muted"><?= e(__('Заявок пока нет. Они появятся здесь, когда посетители отправят форму «Təchizat sorğusu» или заявку на дилерство.')) ?></p>
  <?php else: ?>
  <div class="table-wrap"><table class="responsive">
    <thead><tr><th><?= e(__('№')) ?></th><th><?= e(__('Дата')) ?></th><th><?= e(__('Тип')) ?></th><th><?= e(__('Имя')) ?></th><th><?= e(__('Телефон')) ?></th><th><?= e(__('Статус')) ?></th><th></th></tr></thead>
    <tbody>
    <?php foreach ($latest as $r): ?>
      <tr>
        <td data-label="<?= e(__('№')) ?>"><?= (int) $r['id'] ?></td>
        <td data-label="<?= e(__('Дата')) ?>"><?= e(substr($r['created_at'], 0, 16)) ?></td>
        <td data-label="<?= e(__('Тип')) ?>"><?= e($r['type'] === 'dealer' ? __('Дилерство') : __('Поставка')) ?></td>
        <td data-label="<?= e(__('Имя')) ?>"><?= e($r['name'] ?: '—') ?></td>
        <td data-label="<?= e(__('Телефон')) ?>"><?= e($r['phone'] ?: '—') ?></td>
        <td data-label="<?= e(__('Статус')) ?>"><span class="pill <?= $r['status'] === 'new' ? 'pill-new' : 'pill-ok' ?>"><?= e($r['status'] === 'new' ? __('Новая') : __('Прочитана')) ?></span></td>
        <td class="row-actions-cell"><a class="btn btn-light btn-sm" href="<?= e(admin_url('request_view', ['id' => $r['id']])) ?>"><?= e(__('Открыть')) ?></a></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <?php endif; ?>
</div>
<div class="card">
  <h2><?= e(__('Быстрые действия')) ?></h2>
  <div class="form-actions">
    <a class="btn btn-gold" href="<?= e(admin_url('product_edit')) ?>">+ <?= e(__('Добавить товар')) ?></a>
    <a class="btn btn-light" href="<?= e(admin_url('texts')) ?>"><?= e(__('Тексты сайта')) ?></a>
    <a class="btn btn-light" href="<?= e(admin_url('media')) ?>"><?= e(__('Изображения')) ?></a>
    <a class="btn btn-light" href="<?= e(admin_url('contacts')) ?>"><?= e(__('Контакты и соцсети')) ?></a>
    <a class="btn btn-light" href="/sitemap.xml" target="_blank" rel="noopener">sitemap.xml</a>
  </div>
</div>
