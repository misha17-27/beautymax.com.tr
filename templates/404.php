<?php partial('head', ['meta' => [
    'title' => $page['title'],
    'description' => 'Axtardığınız səhifə tapılmadı.',
    'robots' => 'noindex, follow',
]]); ?>
<body>
  <a class="skip-link" href="#main"><?= t('404.001') ?></a>
  <?php partial('header'); ?>
  <main id="main"><section class="section">
    <div class="container" style="padding:12vh 0;text-align:center">
      <p class="bm-eyebrow"><?= t('404.002') ?></p>
      <h1><?= t('404.003') ?></h1>
      <p><?= t('404.004') ?></p>
      <p style="margin-top:28px"><a class="button button-gold" href="/"><?= t('404.005') ?></a> <a class="button button-outline" href="/urunler.html"><?= t('404.006') ?></a></p>
    </div>
  </section></main>
  <?php partial('footer'); ?>
</body>
</html>
