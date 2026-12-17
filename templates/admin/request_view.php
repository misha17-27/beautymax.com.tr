<?php
$labels = ['product' => __('Товар'), 'quantity' => __('Количество'), 'type_label' => __('Тип запроса'), 'company' => __('Компания / клиника'),
    'name' => __('Контактное лицо'), 'person' => __('Контактное лицо'), 'phone' => __('Телефон'), 'email' => 'E-mail', 'city' => __('Город'),
    'note' => __('Примечание'), 'message' => __('Сообщение'), 'lang' => __('Язык сайта')];
$waPhone = preg_replace('/\D+/', '', $row['phone']);
?>
<div class="toolbar">
  <span></span>
  <div class="actions"><a class="btn btn-light" href="<?= e(admin_url('requests')) ?>">← <?= e(__('Все заявки')) ?></a></div>
</div>
<div class="card">
  <dl class="kv">
    <dt><?= e(__('Дата')) ?></dt><dd><?= e($row['created_at']) ?></dd>
    <dt><?= e(__('Тип')) ?></dt><dd><?= e($row['type'] === 'dealer' ? __('Заявка на дилерство') : __('Запрос на поставку')) ?></dd>
    <dt><?= e(__('Статус')) ?></dt><dd><span class="pill <?= $row['status'] === 'new' ? 'pill-new' : 'pill-ok' ?>"><?= e($row['status'] === 'new' ? __('Новая') : __('Прочитана')) ?></span></dd>
    <?php foreach ($data as $k => $v): ?>
      <dt><?= e($labels[$k] ?? $k) ?></dt><dd><?= e($k === 'lang' && is_lang($v) ? __(languages()[$v]['admin']) : (string) $v) ?></dd>
    <?php endforeach; ?>
    <dt>IP</dt><dd class="muted"><?= e($row['ip']) ?></dd>
  </dl>
</div>
<div class="form-actions">
  <?php if ($row['phone']): ?><a class="btn btn-light" href="tel:<?= e('+' . $waPhone) ?>"><?= e(__('Позвонить')) ?></a>
  <a class="btn btn-light" href="https://wa.me/<?= e($waPhone) ?>" target="_blank" rel="noopener noreferrer">WhatsApp</a><?php endif; ?>
  <?php if ($row['email']): ?><a class="btn btn-light" href="mailto:<?= e($row['email']) ?>"><?= e(__('Написать e-mail')) ?></a><?php endif; ?>
  <form method="post" action="<?= e(admin_url('request_status')) ?>"><?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
    <input type="hidden" name="status" value="<?= $row['status'] === 'new' ? 'done' : 'new' ?>">
    <button class="btn btn-gold" type="submit"><?= e($row['status'] === 'new' ? __('Отметить прочитанной') : __('Вернуть в новые')) ?></button>
  </form>
  <form method="post" action="<?= e(admin_url('request_delete')) ?>" data-confirm="<?= e(__('Удалить заявку №{id}?', ['{id}' => (int) $row['id']])) ?>"><?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int) $row['id'] ?>"><button class="btn btn-danger" type="submit"><?= e(__('Удалить')) ?></button>
  </form>
</div>
