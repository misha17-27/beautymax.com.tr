<?php $meId = (int) admin_user()['id']; ?>
<?php if ($errors): ?><div class="alert alert-error" role="alert"><ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<div class="card">
  <h2><?= e(__('Добавить пользователя')) ?></h2>
  <p class="muted small"><?= e(__('«Администратор» — полный доступ. «Редактор» — только контент: тексты, товары, страницы, изображения, контакты и заявки.')) ?></p>
  <form method="post" action="<?= e(admin_url('user_create')) ?>" autocomplete="off">
    <?= csrf_field() ?>
    <div class="grid-2">
      <div class="field"><label for="u-name"><?= e(__('Имя')) ?></label><input id="u-name" type="text" name="name" value="<?= e($form['name']) ?>" maxlength="100"></div>
      <div class="field"><label for="u-email">E-mail</label><input id="u-email" type="email" name="email" value="<?= e($form['email']) ?>" required autocomplete="off"></div>
      <div class="field"><label for="u-pass"><?= e(__('Пароль')) ?><span class="hint"><?= e(__('Не короче 10 символов, буквы и цифры')) ?></span></label><input id="u-pass" type="password" name="password" minlength="10" required autocomplete="new-password"></div>
      <div class="field"><label for="u-role"><?= e(__('Роль')) ?></label>
        <select id="u-role" name="role"><?php foreach (admin_roles() as $k => $label): ?><option value="<?= e($k) ?>"<?= $form['role'] === $k ? ' selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?></select></div>
    </div>
    <button class="btn btn-gold" type="submit"><?= e(__('Добавить')) ?></button>
  </form>
</div>

<div class="card">
  <h2><?= e(__('Все пользователи')) ?></h2>
  <p class="muted small"><?= e(__('Поле пароля оставьте пустым, если менять не нужно. После смены пароля или отключения пользователь сразу выходит из панели на всех устройствах.')) ?></p>
  <form method="post" action="<?= e(admin_url('users_save')) ?>" id="users-form" autocomplete="off">
    <?= csrf_field() ?>
    <div class="table-wrap"><table class="responsive users-table">
      <thead><tr><th><?= e(__('Имя')) ?></th><th>E-mail</th><th><?= e(__('Роль')) ?></th><th><?= e(__('Новый пароль')) ?></th><th><?= e(__('Активен')) ?></th><th><?= e(__('Вход')) ?></th><th></th></tr></thead>
      <tbody>
      <?php foreach ($users as $u): $id = (int) $u['id']; $self = $id === $meId; ?>
        <tr>
          <td data-label="<?= e(__('Имя')) ?>"><input type="hidden" name="present[<?= $id ?>]" value="1"><input type="text" name="name[<?= $id ?>]" value="<?= e($u['name']) ?>" maxlength="100" aria-label="<?= e(__('Имя')) ?>"></td>
          <td data-label="E-mail"><?= e($u['email']) ?><?php if ($self): ?> <span class="pill pill-ok"><?= e(__('это вы')) ?></span><?php endif; ?></td>
          <td data-label="<?= e(__('Роль')) ?>">
            <select name="role[<?= $id ?>]" aria-label="<?= e(__('Роль')) ?>"<?= $self ? ' disabled' : '' ?>><?php foreach (admin_roles() as $k => $label): ?><option value="<?= e($k) ?>"<?= $u['role'] === $k ? ' selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?></select>
          </td>
          <td data-label="<?= e(__('Новый пароль')) ?>"><input type="password" name="password[<?= $id ?>]" placeholder="—" minlength="10" autocomplete="new-password" aria-label="<?= e(__('Новый пароль')) ?>"></td>
          <td data-label="<?= e(__('Активен')) ?>"><input class="big-check" type="checkbox" name="active[<?= $id ?>]" value="1" aria-label="<?= e(__('Активен')) ?>"<?= (int) $u['is_active'] ? ' checked' : '' ?><?= $self ? ' disabled' : '' ?>></td>
          <td data-label="<?= e(__('Вход')) ?>" class="nowrap muted small"><?= e($u['last_login_at'] ? substr($u['last_login_at'], 0, 16) : __('не входил')) ?></td>
          <td class="row-actions-cell"><?php if (!$self): ?><button class="btn btn-icon-danger btn-sm" type="submit" form="del-<?= $id ?>" aria-label="<?= e(__('Удалить пользователя')) ?>" title="<?= e(__('Удалить')) ?>">✕</button><?php endif; ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
    <div class="form-actions"><button class="btn btn-gold" type="submit"><?= e(__('Сохранить изменения')) ?></button></div>
  </form>
  <?php foreach ($users as $u): if ((int) $u['id'] === $meId) continue; ?>
    <form id="del-<?= (int) $u['id'] ?>" method="post" action="<?= e(admin_url('user_delete')) ?>" data-confirm="<?= e(__('Удалить пользователя {email}?', ['{email}' => $u['email']])) ?>" hidden><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $u['id'] ?>"></form>
  <?php endforeach; ?>
</div>
