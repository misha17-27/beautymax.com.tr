<?php if ($errors): ?><div class="alert alert-error" role="alert"><ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<?php if ($forcedOff): ?><div class="alert alert-warn">Капча принудительно выключена в app/config.local.php (turnstile_off). Уберите эту строку, когда ключи будут исправлены.</div><?php endif; ?>
<div class="card">
  <h2>Cloudflare Turnstile (капча) <span class="pill <?= $enabled ? 'pill-ok' : 'pill-muted' ?>"><?= $enabled ? 'включена' : 'выключена' ?></span></h2>
  <p class="muted small">Защищает формы на сайте (заявка на поставку и на дилерство) и вход в эту панель от ботов. Для посетителей обычно незаметна.</p>
  <form method="post" action="<?= e(admin_url('security')) ?>" autocomplete="off">
    <?= csrf_field() ?>
    <div class="field"><label for="ts-site">Site Key (публичный)</label><input id="ts-site" type="text" name="turnstile_site_key" value="<?= e($siteKey) ?>" spellcheck="false"></div>
    <div class="field"><label for="ts-secret">Secret Key (секретный)</label><input id="ts-secret" type="password" name="turnstile_secret" value="" placeholder="<?= $hasSecret ? 'сохранён — оставьте пустым, чтобы не менять' : '' ?>" autocomplete="new-password" spellcheck="false"></div>
    <p class="muted small">Чтобы выключить капчу — очистите оба поля и сохраните.</p>
    <button class="btn btn-gold" type="submit">Сохранить</button>
  </form>
</div>

<?php if ($enabled): ?>
<div class="card">
  <h2>Проверка капчи</h2>
  <p class="muted small">Пройдите проверку и нажмите кнопку. Если всё в порядке — можно спокойно выходить из панели: вход с капчей будет работать.</p>
  <form method="post" action="<?= e(admin_url('security_test')) ?>"><?= csrf_field() ?>
    <div class="cf-turnstile" data-sitekey="<?= e(setting('turnstile_site_key')) ?>" data-language="ru"></div>
    <button class="btn btn-light" type="submit">Проверить</button>
  </form>
</div>
<?php endif; ?>

<div class="card">
  <h2>Где взять ключи</h2>
  <ol class="steps">
    <li>Зайдите на <strong>dash.cloudflare.com</strong> → раздел <strong>Turnstile</strong> (бесплатно, аккаунт можно создать за минуту).</li>
    <li>Нажмите <strong>Add widget</strong>.</li>
    <li>Domain — укажите <strong><?= e($domain ?: 'ваш домен') ?></strong><?= str_starts_with($domain, 'www.') ? ' и <strong>' . e(substr($domain, 4)) . '</strong>' : '' ?>.</li>
    <li>Widget Mode — <strong>Managed</strong>.</li>
    <li>Скопируйте Site Key и Secret Key в поля выше и нажмите «Сохранить», затем «Проверить».</li>
  </ol>
  <p class="muted small">Если ошибка в ключах закрыла вход в панель: добавьте в файл <code>app/config.local.php</code> строку <code>'turnstile_off' =&gt; true</code> (файл возвращает массив настроек), войдите и исправьте ключи.</p>
</div>

<div class="card">
  <h2>Что уже защищено</h2>
  <ul class="checklist">
    <li>Пароли хранятся только в виде хеша (bcrypt), минимум 10 символов с буквами и цифрами.</li>
    <li>После 5 неверных попыток вход с этого IP блокируется на 15 минут.</li>
    <li>Сессия: защищённая cookie (HttpOnly, SameSite=Strict, Secure на HTTPS), привязка к браузеру, выход после 2 часов бездействия. Смена пароля или отключение пользователя завершает все его сессии.</li>
    <li>Защита от подделки запросов (CSRF) на всех формах панели.</li>
    <li>Заголовки безопасности: Content-Security-Policy, запрет встраивания панели в чужие сайты, noindex для поисковиков.</li>
    <li>Загружаемые картинки проверяются и пересохраняются; запуск скриптов в папке загрузок запрещён; SVG не принимается.</li>
    <li>Формы на сайте: скрытая ловушка для ботов, не больше 5 заявок с одного IP за 10 минут<?= $enabled ? ', капча Turnstile' : '' ?>.</li>
    <li>Код, база данных и логи лежат вне публичной папки и закрыты от доступа из браузера.</li>
  </ul>
</div>

<div class="card">
  <h2>Последние попытки входа</h2>
  <div class="table-wrap"><table class="responsive">
    <thead><tr><th>Время</th><th>E-mail</th><th>IP</th><th>Результат</th></tr></thead>
    <tbody>
    <?php foreach ($attempts as $a): ?>
      <tr>
        <td data-label="Время" class="nowrap"><?= e(date('Y-m-d H:i', (int) $a['created_at'])) ?></td>
        <td data-label="E-mail"><?= e($a['email']) ?></td>
        <td data-label="IP"><?= e($a['ip']) ?></td>
        <td data-label="Результат"><span class="pill <?= (int) $a['success'] ? 'pill-ok' : 'pill-err' ?>"><?= (int) $a['success'] ? 'успешно' : 'ошибка' ?></span></td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$attempts): ?><tr><td colspan="4" class="muted">Нет данных.</td></tr><?php endif; ?>
    </tbody>
  </table></div>
</div>
