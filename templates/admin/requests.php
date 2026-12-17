<?php
$link = fn(array $over) => e(admin_url('requests', array_filter(array_replace(['status' => $status, 'type' => $type], $over))));
?>
<div class="topbar">
  <h1>Заявки <span class="muted">(<?= (int) $total ?>)</span></h1>
  <div class="actions"><a class="btn btn-light" href="<?= e(admin_url('requests_csv')) ?>">Экспорт в CSV</a></div>
</div>
<div class="filters">
  <a href="<?= $link(['status' => '']) ?>"<?= $status === '' ? ' class="on"' : '' ?>>Все</a>
  <a href="<?= $link(['status' => 'new']) ?>"<?= $status === 'new' ? ' class="on"' : '' ?>>Новые</a>
  <a href="<?= $link(['status' => 'done']) ?>"<?= $status === 'done' ? ' class="on"' : '' ?>>Обработанные</a>
  <span class="muted">·</span>
  <a href="<?= $link(['type' => '']) ?>"<?= $type === '' ? ' class="on"' : '' ?>>Любой тип</a>
  <a href="<?= $link(['type' => 'supply']) ?>"<?= $type === 'supply' ? ' class="on"' : '' ?>>Поставка</a>
  <a href="<?= $link(['type' => 'dealer']) ?>"<?= $type === 'dealer' ? ' class="on"' : '' ?>>Дилерство</a>
</div>
<div class="card">
  <div class="table-wrap"><table class="responsive">
    <thead><tr><th>№</th><th>Дата</th><th>Тип</th><th>Имя / компания</th><th>Контакты</th><th>Товар</th><th>Статус</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td data-label="№"><?= (int) $r['id'] ?></td>
        <td data-label="Дата"><?= e(substr($r['created_at'], 0, 16)) ?></td>
        <td data-label="Тип"><?= $r['type'] === 'dealer' ? 'Дилерство' : 'Поставка' ?></td>
        <td data-label="Имя"><?= e($r['name'] ?: '—') ?><?php if ($r['company']): ?><br><span class="muted"><?= e($r['company']) ?></span><?php endif; ?></td>
        <td data-label="Контакты"><?= e($r['phone'] ?: '') ?><?php if ($r['email']): ?><br><span class="muted"><?= e($r['email']) ?></span><?php endif; ?></td>
        <td data-label="Товар"><?= e($r['product'] ?: '—') ?></td>
        <td data-label="Статус"><span class="pill <?= $r['status'] === 'new' ? 'pill-new' : 'pill-ok' ?>"><?= $r['status'] === 'new' ? 'Новая' : 'Обработана' ?></span></td>
        <td class="row-actions-cell"><a class="btn btn-light btn-sm" href="<?= e(admin_url('request_view', ['id' => $r['id']])) ?>">Открыть</a></td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="8" class="muted">Заявок нет.</td></tr><?php endif; ?>
    </tbody>
  </table></div>
  <?php if ($pages > 1): ?>
  <nav class="pager" aria-label="Страницы">
    <?php for ($i = 1; $i <= $pages; $i++): ?>
      <?php if ($i === $page): ?><span><?= $i ?></span><?php else: ?><a href="<?= $link(['p' => $i]) ?>"><?= $i ?></a><?php endif; ?>
    <?php endfor; ?>
  </nav>
  <?php endif; ?>
</div>
