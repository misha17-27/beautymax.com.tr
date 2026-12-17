<?php
$labels = ['product' => 'Товар', 'quantity' => 'Количество', 'type_label' => 'Тип запроса', 'company' => 'Компания / клиника',
    'name' => 'Контактное лицо', 'person' => 'Контактное лицо', 'phone' => 'Телефон', 'email' => 'E-mail', 'city' => 'Город',
    'note' => 'Примечание', 'message' => 'Сообщение', 'lang' => 'Язык сайта'];
$waPhone = preg_replace('/\D+/', '', $row['phone']);
?>
<div class="toolbar">
  <span></span>
  <div class="actions"><a class="btn btn-light" href="<?= e(admin_url('requests')) ?>">← Все заявки</a></div>
</div>
<div class="card">
  <dl class="kv">
    <dt>Дата</dt><dd><?= e($row['created_at']) ?></dd>
    <dt>Тип</dt><dd><?= $row['type'] === 'dealer' ? 'Заявка на дилерство' : 'Запрос на поставку' ?></dd>
    <dt>Статус</dt><dd><span class="pill <?= $row['status'] === 'new' ? 'pill-new' : 'pill-ok' ?>"><?= $row['status'] === 'new' ? 'Новая' : 'Прочитана' ?></span></dd>
    <?php foreach ($data as $k => $v): ?>
      <dt><?= e($labels[$k] ?? $k) ?></dt><dd><?= e($k === 'lang' && is_lang($v) ? languages()[$v]['admin'] : (string) $v) ?></dd>
    <?php endforeach; ?>
    <dt>IP</dt><dd class="muted"><?= e($row['ip']) ?></dd>
  </dl>
</div>
<div class="form-actions">
  <?php if ($row['phone']): ?><a class="btn btn-light" href="tel:<?= e('+' . $waPhone) ?>">Позвонить</a>
  <a class="btn btn-light" href="https://wa.me/<?= e($waPhone) ?>" target="_blank" rel="noopener noreferrer">WhatsApp</a><?php endif; ?>
  <?php if ($row['email']): ?><a class="btn btn-light" href="mailto:<?= e($row['email']) ?>">Написать e-mail</a><?php endif; ?>
  <form method="post" action="<?= e(admin_url('request_status')) ?>"><?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
    <input type="hidden" name="status" value="<?= $row['status'] === 'new' ? 'done' : 'new' ?>">
    <button class="btn btn-gold" type="submit"><?= $row['status'] === 'new' ? 'Отметить прочитанной' : 'Вернуть в новые' ?></button>
  </form>
  <form method="post" action="<?= e(admin_url('request_delete')) ?>" data-confirm="Удалить заявку №<?= (int) $row['id'] ?>?"><?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int) $row['id'] ?>"><button class="btn btn-danger" type="submit">Удалить</button>
  </form>
</div>
