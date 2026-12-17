<?php
/* Language switcher. hreflang comes before href on purpose: localize_html() leaves these links alone. */
$switchPath = $GLOBALS['page_path'] ?? '/';
?>
<nav class="bm-lang" aria-label="<?= t('layout.a07') ?>">
<?php foreach (languages() as $code => $l): ?>
  <a hreflang="<?= $code ?>" href="<?= e(lang_url($switchPath, $code)) ?>" lang="<?= $code ?>" title="<?= e($l['name']) ?>"<?= $code === lang() ? ' aria-current="true"' : '' ?>><?= e($l['code']) ?></a>
<?php endforeach; ?>
</nav>
