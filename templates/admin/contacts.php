<?php $v = $values; ?>
<?php if ($errors): ?><div class="alert alert-error" role="alert"><ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" action="<?= e(admin_url('contacts')) ?>" data-track-changes>
  <?= csrf_field() ?>
  <div class="card">
    <h2>Контактные данные</h2>
    <p class="muted small">Меняются сразу на всех страницах: шапка, подвал, страница «Əlaqə», кнопки WhatsApp и формы заявок.</p>
    <div class="grid-2">
      <div class="field"><label for="phone">Телефон (как показывать)<span class="hint">Например: +994 55 544 80 80</span></label><input id="phone" type="text" name="phone" value="<?= e($v['phone']) ?>" required></div>
      <div class="field"><label for="wa_number">Номер WhatsApp<span class="hint">Только цифры с кодом страны: 994555448080</span></label><input id="wa_number" type="text" name="wa_number" value="<?= e($v['wa_number']) ?>" inputmode="numeric" required></div>
      <div class="field"><label for="email">E-mail</label><input id="email" type="email" name="email" value="<?= e($v['email']) ?>" required></div>
      <div class="field"><label for="address">Адрес</label><input id="address" type="text" name="address" value="<?= e($v['address']) ?>" required></div>
      <div class="field"><label for="hours_weekdays">График: будни<span class="hint">Например: B.e.–Cümə: 09:00–18:00. Пусто — не показывать</span></label><input id="hours_weekdays" type="text" name="hours_weekdays" value="<?= e($v['hours_weekdays']) ?>"></div>
      <div class="field"><label for="hours_saturday">График: суббота<span class="hint">Например: Şənbə: 10:00–15:00</span></label><input id="hours_saturday" type="text" name="hours_saturday" value="<?= e($v['hours_saturday']) ?>"></div>
    </div>
    <div class="field"><label for="maps_url">Google Maps — ссылка<span class="hint">Начинается с https://. Используется в кнопке карты на странице «Əlaqə»</span></label><input id="maps_url" type="url" name="maps_url" value="<?= e($v['maps_url']) ?>"></div>
    <div class="field"><label for="wa_text">Текст сообщения WhatsApp по умолчанию</label><textarea id="wa_text" name="wa_text" maxlength="500"><?= e($v['wa_text']) ?></textarea></div>
  </div>
  <div class="card">
    <h2>Русская и английская версии</h2>
    <p class="muted small">Адрес, график и текст WhatsApp для страниц /ru/ и /en/. Пустое поле — будет показан азербайджанский вариант.</p>
    <?php foreach (languages() as $code => $l): if ($code === default_lang()) continue; ?>
      <h3 class="small-head"><span class="chip"><?= e($l['code']) ?></span> <?= e($l['admin']) ?></h3>
      <div class="grid-2">
        <div class="field"><label for="address_<?= $code ?>">Адрес</label><input id="address_<?= $code ?>" type="text" name="address_<?= $code ?>" value="<?= e($v['address_' . $code]) ?>" placeholder="<?= e($v['address']) ?>" lang="<?= $code ?>"></div>
        <div class="field"><label for="wa_text_<?= $code ?>">Текст сообщения WhatsApp</label><input id="wa_text_<?= $code ?>" type="text" name="wa_text_<?= $code ?>" value="<?= e($v['wa_text_' . $code]) ?>" maxlength="500" lang="<?= $code ?>"></div>
        <div class="field"><label for="hours_weekdays_<?= $code ?>">График: будни</label><input id="hours_weekdays_<?= $code ?>" type="text" name="hours_weekdays_<?= $code ?>" value="<?= e($v['hours_weekdays_' . $code]) ?>" placeholder="<?= e($v['hours_weekdays']) ?>" lang="<?= $code ?>"></div>
        <div class="field"><label for="hours_saturday_<?= $code ?>">График: суббота</label><input id="hours_saturday_<?= $code ?>" type="text" name="hours_saturday_<?= $code ?>" value="<?= e($v['hours_saturday_' . $code]) ?>" placeholder="<?= e($v['hours_saturday']) ?>" lang="<?= $code ?>"></div>
      </div>
    <?php endforeach; ?>
  </div>
  <div class="card">
    <h2>Социальные сети</h2>
    <p class="muted small">Заполненные ссылки появятся в подвале сайта. Пустые не показываются.</p>
    <div class="grid-2">
      <div class="field"><label for="instagram">Instagram</label><input id="instagram" type="url" name="instagram" value="<?= e($v['instagram']) ?>" placeholder="https://www.instagram.com/…"></div>
      <div class="field"><label for="facebook">Facebook</label><input id="facebook" type="url" name="facebook" value="<?= e($v['facebook']) ?>" placeholder="https://www.facebook.com/…"></div>
      <div class="field"><label for="tiktok">TikTok</label><input id="tiktok" type="url" name="tiktok" value="<?= e($v['tiktok']) ?>" placeholder="https://www.tiktok.com/@…"></div>
      <div class="field"><label for="youtube">YouTube</label><input id="youtube" type="url" name="youtube" value="<?= e($v['youtube']) ?>" placeholder="https://www.youtube.com/@…"></div>
    </div>
  </div>
  <div class="form-actions"><button class="btn btn-gold" type="submit">Сохранить</button></div>
</form>
