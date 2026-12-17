<?php
/*
 * Language picker: a button with the current language that opens a list.
 * Built on <details> so it opens even without JavaScript; site.js adds
 * closing on outside click / Escape and arrow-key navigation.
 * hreflang comes right before href on purpose: localize_html() leaves these links alone.
 */
$switchPath = $GLOBALS['page_path'] ?? '/';
$langs = languages();
$current = lang();
?>
<nav class="bm-lang" aria-label="<?= t('layout.a07') ?>">
  <details class="bm-lang-picker">
    <summary class="bm-lang-trigger" aria-label="<?= t('layout.a08') ?>: <?= e($langs[$current]['name']) ?>">
      <svg class="bm-lang-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c-3 3.5-3 14.5 0 18M12 3c3 3.5 3 14.5 0 18"/></svg>
      <span class="bm-lang-code"><?= e($langs[$current]['code']) ?></span>
      <svg class="bm-lang-chevron" viewBox="0 0 10 10" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="m2 4 3 3 3-3"/></svg>
    </summary>
    <div class="bm-lang-menu">
      <p class="bm-lang-heading" aria-hidden="true"><?= t('layout.a07') ?></p>
<?php foreach ($langs as $code => $l): ?>
      <a hreflang="<?= $code ?>" href="<?= e(lang_url($switchPath, $code)) ?>" class="bm-lang-option" lang="<?= $code ?>"<?= $code === $current ? ' aria-current="true"' : '' ?>><span class="bm-lang-label"><?= e($l['name']) ?></span><?php if ($code === $current): ?><span class="bm-lang-check" aria-hidden="true">✓</span><?php endif; ?></a>
<?php endforeach; ?>
    </div>
  </details>
</nav>
