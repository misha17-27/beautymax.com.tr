<?php partial('head', ['meta' => [
    'title' => $page['title'],
    'description' => 'Axtardığınız səhifə tapılmadı.',
    'robots' => 'noindex, follow',
]]); ?>
<body>
  <a class="skip-link" href="#main">Məzmuna keçin</a>
  <?php partial('header'); ?>
  <main id="main"><section class="section">
    <div class="container" style="padding:12vh 0;text-align:center">
      <p class="bm-eyebrow">404</p>
      <h1>Səhifə tapılmadı</h1>
      <p>Axtardığınız səhifə silinib və ya ünvanı dəyişib.</p>
      <p style="margin-top:28px"><a class="button button-gold" href="/">Ana səhifəyə qayıdın</a> <a class="button button-outline" href="/urunler.html">Məhsullar</a></p>
    </div>
  </section></main>
  <?php partial('footer'); ?>
</body>
</html>
