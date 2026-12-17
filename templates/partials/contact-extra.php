<?php
/* Working hours and social links from Admin → Контакты и соцсети (only the filled ones). */
$hours = array_filter([setting_l('hours_weekdays'), setting_l('hours_saturday')], fn($h) => $h !== '');
$icons = [
    'instagram' => ['Instagram', '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/>'],
    'facebook'  => ['Facebook', '<path d="M14 8h3V4h-3a4 4 0 0 0-4 4v3H7v4h3v6h4v-6h3l1-4h-4V8z"/>'],
    'tiktok'    => ['TikTok', '<path d="M14 3v11.5a3.5 3.5 0 1 1-3.5-3.5"/><path d="M14 3c.4 2.8 2.2 4.6 5 5"/>'],
    'youtube'   => ['YouTube', '<rect x="2.5" y="5.5" width="19" height="13" rx="4"/><path d="M10 9.5v5l4.5-2.5z" fill="currentColor"/>'],
];
$social = array_filter($icons, fn($k) => preg_match('#^https://#', setting($k)), ARRAY_FILTER_USE_KEY);
?>
<?php foreach ($hours as $h): ?><span class="bm-hours"><?= e($h) ?></span><?php endforeach; ?>
<?php if ($social): ?><div class="bm-social"><?php foreach ($social as $k => [$label, $svg]): ?><a href="<?= e(setting($k)) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= e($label) ?>" title="<?= e($label) ?>"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?= $svg ?></svg></a><?php endforeach; ?></div><?php endif; ?>
