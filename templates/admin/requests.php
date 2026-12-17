<?php
$link = fn(array $over) => e(admin_url('requests', array_filter(array_replace(['status' => $status, 'type' => $type], $over))));
$back = function () use ($status, $type, $page): string {
    return '<input type="hidden" name="back" value="list"><input type="hidden" name="f_status" value="' . e($status)
        . '"><input type="hidden" name="f_type" value="' . e($type) . '"><input type="hidden" name="f_p" value="' . (int) $page . '">';
};
?>
<div class="toolbar">
  <span class="muted"><?= e(__('Всего: {all}, новых:', ['{all}' => (int) $all])) ?> <strong><?= (int) $unread ?></strong></span>
  <div class="actions">
    <?php if ($unread): ?>
    <form method="post" action="<?= e(admin_url('requests_read_all')) ?>"><?= csrf_field() ?><button class="btn btn-light" type="submit"><?= e(__('Отметить все прочитанными')) ?></button></form>
    <?php endif; ?>
    <a class="btn btn-light" href="<?= e(admin_url('requests_csv')) ?>"><?= e(__('Экспорт в CSV')) ?></a>
  </div>
</div>
<div class="filters">
  <a href="<?= $link(['status' => '', 'p' => '']) ?>"<?= $status === '' ? ' class="on"' : '' ?>><?= e(__('Все')) ?></a>
  <a href="<?= $link(['status' => 'new', 'p' => '']) ?>"<?= $status === 'new' ? ' class="on"' : '' ?>><?= e(__('Новые')) ?></a>
  <a href="<?= $link(['status' => 'done', 'p' => '']) ?>"<?= $status === 'done' ? ' class="on"' : '' ?>><?= e(__('Прочитанные')) ?></a>
  <span class="muted">·</span>
  <a href="<?= $link(['type' => '', 'p' => '']) ?>"<?= $type === '' ? ' class="on"' : '' ?>><?= e(__('Любой тип')) ?></a>
  <a href="<?= $link(['type' => 'supply', 'p' => '']) ?>"<?= $type === 'supply' ? ' class="on"' : '' ?>><?= e(__('Поставка')) ?></a>
  <a href="<?= $link(['type' => 'dealer', 'p' => '']) ?>"<?= $type === 'dealer' ? ' class="on"' : '' ?>><?= e(__('Дилерство')) ?></a>
</div>
<div class="card">
  <div class="table-wrap"><table class="responsive">
    <thead><tr><th><?= e(__('Дата')) ?></th><th><?= e(__('Имя')) ?></th><th><?= e(__('Телефон')) ?></th><th>E-mail</th><th><?= e(__('Тема')) ?></th><th><?= e(__('Сообщение')) ?></th><th></th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r):
        $d = json_decode($r['data'], true) ?: [];
        $msg = (string) ($d['note'] ?? $d['message'] ?? '');
        $phone = preg_replace('/[^\d+]/', '', $r['phone']);
    ?>
      <tr class="<?= $r['status'] === 'new' ? 'row-new' : '' ?>">
        <td data-label="<?= e(__('Дата')) ?>" class="nowrap muted"><?= e(substr($r['created_at'], 0, 16)) ?></td>
        <td data-label="<?= e(__('Имя')) ?>"><?= e($r['name'] ?: '—') ?><?php if ($r['company']): ?><br><span class="muted small"><?= e($r['company']) ?></span><?php endif; ?></td>
        <td data-label="<?= e(__('Телефон')) ?>" class="nowrap"><?php if ($phone): ?><a href="tel:<?= e($phone) ?>"><?= e($r['phone']) ?></a><?php else: ?>—<?php endif; ?></td>
        <td data-label="E-mail"><?php if ($r['email']): ?><a href="mailto:<?= e($r['email']) ?>"><?= e($r['email']) ?></a><?php else: ?>—<?php endif; ?></td>
        <td data-label="<?= e(__('Тема')) ?>"><?= e($r['type'] === 'dealer' ? __('Дилерство') : __('Поставка')) ?><?php if ($r['product']): ?><br><span class="muted small"><?= e($r['product']) ?></span><?php endif; ?></td>
        <td data-label="<?= e(__('Сообщение')) ?>" class="msg"><?= e($msg !== '' ? mb_strimwidth($msg, 0, 160, '…') : '—') ?></td>
        <td class="row-actions-cell"><div class="row-actions">
          <a class="btn btn-light btn-sm" href="<?= e(admin_url('request_view', ['id' => $r['id']])) ?>"><?= e(__('Открыть')) ?></a>
          <?php if ($r['status'] === 'new'): ?>
          <form method="post" action="<?= e(admin_url('request_status')) ?>"><?= csrf_field() ?><?= $back() ?>
            <input type="hidden" name="id" value="<?= (int) $r['id'] ?>"><input type="hidden" name="status" value="done">
            <button class="btn btn-light btn-sm" type="submit"><?= e(__('Прочитано')) ?></button></form>
          <?php endif; ?>
          <form method="post" action="<?= e(admin_url('request_delete')) ?>" data-confirm="<?= e(__('Удалить заявку от {name}?', ['{name}' => $r['name'] ?: __('посетителя')])) ?>"><?= csrf_field() ?><?= $back() ?>
            <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
            <button class="btn btn-icon-danger btn-sm" type="submit" aria-label="<?= e(__('Удалить заявку')) ?>" title="<?= e(__('Удалить')) ?>">✕</button></form>
        </div></td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="7" class="muted"><?= e(__('Заявок нет.')) ?></td></tr><?php endif; ?>
    </tbody>
  </table></div>
  <?php if ($pages > 1): ?>
  <nav class="pager" aria-label="<?= e(__('Страницы')) ?>">
    <?php for ($i = 1; $i <= $pages; $i++): ?>
      <?php if ($i === $page): ?><span><?= $i ?></span><?php else: ?><a href="<?= $link(['p' => $i]) ?>"><?= $i ?></a><?php endif; ?>
    <?php endfor; ?>
  </nav>
  <?php endif; ?>
</div>
