<!doctype html>
<html lang="az">
<head><script id="bm-consent-default">window.dataLayer=window.dataLayer||[];window.gtag=function(){window.dataLayer.push(arguments)};window.gtag("consent","default",{ad_storage:"denied",analytics_storage:"denied",ad_user_data:"denied",ad_personalization:"denied",personalization_storage:"denied",functionality_storage:"granted",security_storage:"granted",wait_for_update:500});</script>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="<?= e($page['meta_description']) ?>">
  <meta name="robots" content="index, follow">
  <meta name="theme-color" content="#0b1528">
  <title><?= e($page['title']) ?></title>
  <link rel="icon" href="/assets/favicon.png" type="image/png">
  <link rel="stylesheet" href="/assets/fonts.css">
  <link rel="stylesheet" href="/assets/styles.css">
  <link rel="preload" href="/assets/instrument-normal-latin.woff2" as="font" type="font/woff2" crossorigin>
  <script src="/assets/i18n/az/site.js" defer></script>
  <link rel="stylesheet" href="/assets/premium.css">
<link rel="stylesheet" href="/assets/revamp.css">
<link rel="canonical" href="{{site_url}}/"><meta property="og:locale" content="az_AZ"><meta property="og:site_name" content="BeautyMax Azərbaycan"><meta property="og:type" content="website"><meta property="og:title" content="<?= e($page['title']) ?>"><meta property="og:description" content="<?= e($page['meta_description']) ?>"><meta property="og:url" content="{{site_url}}/"><meta property="og:image" content="{{site_url}}/assets/beautymax-serisi.webp"><meta name="twitter:card" content="summary_large_image"><script type="application/ld+json">{"@context":"https://schema.org","@graph":[{"@type":"WebSite","@id":"{{site_url}}/#website","name":"BeautyMax Azərbaycan","url":"{{site_url}}/"},{"@type":"Organization","@id":"{{site_url}}/#organization","name":"BeautyMax Azərbaycan","url":"{{site_url}}/","telephone":"{{phone}}","email":"{{email}}","brand":{"@type":"Brand","name":"BeautyMax","url":"{{site_url}}/"}}]}</script><link rel="stylesheet" href="/assets/catalog.css">  <link rel="stylesheet" href="/assets/brand-finish.css">
  <script src="/assets/motion.js" defer></script>
  <link rel="stylesheet" href="/assets/collection-cover.css">
<link rel="stylesheet" href="/assets/legal.css"><link rel="stylesheet" href="/assets/bm-tracking.css"><script defer src="/assets/bm-tracking.js"></script><link rel="stylesheet" href="/assets/professional.css"><script defer src="/assets/professional.js"></script></head>
<body>
  <a class="skip-link" href="#main"><?= t('index.001') ?></a>
  <?php partial('header'); ?>
  <main id="main"><section class="hero bm-hero-v3" aria-labelledby="hero-title">
  <div class="container bm-hero-v3-layout">
    <div class="bm-hero-v3-copy">
      <p class="kicker"><span></span> <?= t('index.002') ?></p>
      <h1 class="bm-hero-v3-heading" id="hero-title"><strong><?= t('index.003') ?></strong><em><?= t('index.004') ?></em></h1>
      <p class="bm-hero-v3-desc"><?= t('index.005') ?></p>
      <div class="bm-hero-v3-actions">
        <a class="button button-gold" href="#urunler"><?= t('index.006') ?> <span class="bm-premium-arrow" aria-hidden="true"></span></a>
        <a class="button bm-hero-v3-secondary" href="katalog.html"><?= t('index.007') ?> <span class="bm-premium-arrow" aria-hidden="true"></span></a>
      </div>
      <div class="bm-hero-v3-proof" aria-label="BeautyMax məhsul xətləri"><span><?= t('index.008') ?></span><i aria-hidden="true"></i><span><?= t('index.009') ?></span><i aria-hidden="true"></i><span><?= t('index.010') ?></span><i aria-hidden="true"></i><span><?= t('index.011') ?></span></div>
    </div>
    <div class="bm-hero-v3-stage" aria-label="BeautyMax Fine, Deep və Sub-Q qablaşdırma şəkilləri.">
      <div class="bm-hero-v3-orbit" aria-hidden="true"></div>
      <div class="bm-hero-v3-shine" aria-hidden="true"></div>
      <a class="bm-hero-v3-pack bm-hero-v3-pack--fine" href="beautymax-fine.html" aria-label="BeautyMax Fine məhsuluna baxın"><img src="<?= img_src('index.012', '/assets/fine-transparent-20261116.webp') ?>" alt="<?= t('index.013') ?>" width="750" height="350" decoding="async"></a>
      <a class="bm-hero-v3-pack bm-hero-v3-pack--deep" href="beautymax-deep.html" aria-label="BeautyMax Deep məhsuluna baxın"><img src="<?= img_src('index.014', '/assets/deep-transparent-20261116.webp') ?>" alt="<?= t('index.015') ?>" width="750" height="350" decoding="async" fetchpriority="high"></a>
      <a class="bm-hero-v3-pack bm-hero-v3-pack--sub" href="beautymax-sub-q.html" aria-label="BeautyMax Sub-Q məhsuluna baxın"><img src="<?= img_src('index.016', '/assets/sub-q-transparent-20261116.webp') ?>" alt="<?= t('index.017') ?>" width="750" height="350" decoding="async"></a>
      <div class="bm-hero-v3-stage-bottom"><span><?= t('index.018') ?></span><span><?= t('index.019') ?></span></div>
    </div>
  </div>
  <div class="bm-hero-v3-trim" aria-hidden="true"></div>
</section>
<section class="bm-intro" aria-label="BeautyMax məhsul ailələri">
  <div class="container">
    <div class="bm-intro-grid">
      <div>
        <p class="bm-eyebrow"><?= t('index.020') ?></p>
        <h2><?= t('index.021') ?> <em><?= t('index.022') ?></em></h2>
      </div>
      <p class="bm-intro-copy"><?= t('index.023') ?></p>
    </div>
    <nav class="bm-range" aria-label="Məhsul ailəsinə sürətli giriş">
<?php foreach (products() as $p): ?>      <a href="<?= e($p['slug']) ?>.html"><?= e($p['name']) ?></a>
<?php endforeach; ?>    </nav>
  </div>
</section>
<section class="bm-section bm-showcase" id="one-cikanlar" aria-labelledby="bm-feature-title"><div class="container"><div class="bm-section-head"><div><p class="bm-eyebrow"><?= t('index.024') ?></p><h2 id="bm-feature-title"><?= t('index.025') ?> <em><?= t('index.026') ?></em></h2></div><a class="bm-outline-link" href="urunler.html"><?= t('index.027') ?> <span class="bm-premium-arrow" aria-hidden="true"></span></a></div><div class="bm-feature-grid"><a class="bm-feature" href="beautymax-deep.html"><span class="bm-tag"><?= t('index.028') ?></span><div class="bm-picture"><img src="<?= img_src('index.029', '/assets/deep-transparent-20261116.webp') ?>" loading="lazy" alt="<?= t('index.030') ?>"></div><div class="bm-feature-foot"><div><h3><?= t('index.031') ?></h3><p><?= t('index.032') ?></p></div><span class="bm-arrow" aria-hidden="true">↗</span></div></a><a class="bm-feature" href="beautymax-nad-plus.html"><span class="bm-tag"><?= t('index.033') ?></span><div class="bm-picture"><img src="<?= img_src('index.034', '/assets/nad-plus-transparent-20261116.webp') ?>" loading="lazy" alt="<?= t('index.035') ?>"></div><div class="bm-feature-foot"><div><h3><?= t('index.036') ?></h3><p><?= t('index.037') ?></p></div><span class="bm-arrow" aria-hidden="true">↗</span></div></a></div></div></section>
<section class="catalog section" id="urunler" aria-labelledby="catalog-title" data-catalog>
  <div class="container">
    
    <div class="catalog-head">
      <div>
        <h2 id="catalog-title"><?= t('index.038') ?></h2>
        <p class="catalog-count" data-product-count role="status"><?= count(products()) ?> <?= t('index.039') ?></p>
      </div>
      <div class="filters" aria-label="Məhsul kateqoriyaları" role="group" data-filters hidden><?php partial('product-filters'); ?></div>
    </div>
    <div class="bm-collection-cover" aria-label="BeautyMax dörd məhsuldan ibarət tam kolleksiya.">
      <div class="bm-collection-cover-copy">
        <span class="bm-collection-cover-kicker"><?= t('index.040') ?></span>
        <h3><?= t('index.041') ?> <em><?= t('index.042') ?></em></h3>
        <p><?= t('index.043') ?></p>
        <div class="bm-collection-cover-stats"><span><?= sprintf('%02d', count(products())) ?> <?= t('index.044') ?></span><span><?= t('index.045') ?></span></div>
        <a class="bm-collection-cover-cta" href="#urun-kartlari"><?= t('index.046') ?> <span aria-hidden="true">↗</span></a>
      </div>
      <div class="bm-collection-cover-media">
        <img src="<?= img_src('index.047', '/assets/collection-cover-az.webp') ?>" width="1152" height="2048" loading="lazy" decoding="async" alt="<?= t('index.048') ?>">
      </div>
    </div>
    <div class="product-grid" id="urun-kartlari"><?php partial('product-grid'); ?></div>
  </div>
</section>
<section class="bc-home-teaser" aria-labelledby="bc-home-title"><div class="container bc-home-teaser-grid"><div><p class="bc-eyebrow"><?= t('index.049') ?></p><h2 id="bc-home-title"><?= t('index.050') ?> <em><?= t('index.051') ?></em></h2><p><?= t('index.052') ?></p></div><div class="bc-home-teaser-actions"><a href="katalog.html" class="button button-gold"><?= t('index.053') ?> <span class="bm-premium-arrow" aria-hidden="true"></span></a><a href="katalog.html#karsilastirma" class="bc-outline-cta"><?= t('index.054') ?> <span class="bm-premium-arrow" aria-hidden="true"></span></a></div></div></section>
<section class="bm-section bm-problem" id="ne-ise-yarar" aria-labelledby="bm-problem-title"><div class="container"><div class="bm-section-head"><div><p class="bm-eyebrow"><?= t('index.055') ?></p><h2 id="bm-problem-title"><?= t('index.056') ?> <em><?= t('index.057') ?></em></h2></div><p><?= t('index.058') ?></p></div><div class="bm-problem-grid"><a href="beautymax-deep.html#kullanim-amaci" class="bm-problem-card"><div><span class="bm-tag"><?= t('index.059') ?></span><h3><?= t('index.060') ?></h3><p><?= t('index.061') ?></p></div><span class="bm-outline-link"><?= t('index.062') ?></span></a><a href="beautymax-fine.html#kullanim-amaci" class="bm-problem-card"><div><span class="bm-tag"><?= t('index.063') ?></span><h3><?= t('index.064') ?></h3><p><?= t('index.065') ?></p></div><span class="bm-outline-link"><?= t('index.066') ?></span></a></div></div></section>
<section class="bm-section bm-notes" id="uzman-notlari" aria-labelledby="bm-notes-title"><div class="container"><div class="bm-section-head"><div><p class="bm-eyebrow"><?= t('index.067') ?></p><h2 id="bm-notes-title"><?= t('index.068') ?> <em><?= t('index.069') ?></em></h2></div><a href="uzman-notlari.html" class="bm-outline-link"><?= t('index.070') ?> <span class="bm-premium-arrow" aria-hidden="true"></span></a></div><div class="bm-notes-grid"><a class="bm-note" href="uzman-notlari.html#ha"><span class="bm-index"><?= t('index.071') ?></span><div><h3><?= t('index.072') ?></h3><p><?= t('index.073') ?></p></div><strong><?= t('index.074') ?></strong></a><a class="bm-note" href="uzman-notlari.html#lidokain"><span class="bm-index"><?= t('index.075') ?></span><div><h3><?= t('index.076') ?></h3><p><?= t('index.077') ?></p></div><strong><?= t('index.078') ?></strong></a><a class="bm-note" href="uzman-notlari.html#etiket"><span class="bm-index"><?= t('index.079') ?></span><div><h3><?= t('index.080') ?></h3><p><?= t('index.081') ?></p></div><strong><?= t('index.082') ?></strong></a></div></div></section>
<section class="about section" id="hakkimizda" aria-labelledby="about-title">
  <div class="container about-grid">
    <div class="about-copy">
      <p class="kicker"><span></span> <?= t('index.083') ?></p>
      <h2 id="about-title"><?= t('index.084') ?></h2>
      <p><?= t('index.085') ?></p>
      <a class="text-link" href="iletisim.html"><?= t('index.086') ?> <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3.5 12h16m-6.5-6.5L19.5 12 13 18.5"/></svg></a>
    </div>
    <div class="about-visual" aria-hidden="true">
      <img class="about-facial" src="<?= img_src('index.087', '/assets/deep-transparent-20261116.webp') ?>" alt="" loading="lazy" decoding="async">
      <img class="about-nad" src="<?= img_src('index.088', '/assets/nad-plus-transparent-20261116.webp') ?>" alt="" loading="lazy" decoding="async">
    </div>
  </div>
</section>
<section class="bm-section bm-bnc" id="kurumsal" aria-labelledby="bm-bnc-title"><div class="container bm-bnc-grid"><div><p class="bm-eyebrow"><?= t('index.089') ?></p><h2 id="bm-bnc-title"><?= t('index.090') ?> <em><?= t('index.091') ?></em></h2><p><?= t('index.092') ?></p><a href="hakkimizda.html" class="button button-gold" style="margin-top:26px"><?= t('index.093') ?> <span class="bm-premium-arrow" aria-hidden="true"></span></a></div><div class="bm-bnc-identity"><img src="<?= img_src('index.094', '/assets/beautymax-logo.webp') ?>" alt="<?= t('index.095') ?>"><small><?= t('index.096') ?></small></div></div></section>
<section class="bm-section bm-request" id="tedarik" aria-labelledby="bm-request-title"><div class="container bm-request-grid"><div><p class="bm-eyebrow"><?= t('index.097') ?></p><h2 id="bm-request-title"><?= t('index.098') ?> <em><?= t('index.099') ?></em></h2><p><?= t('index.100') ?></p></div><div class="bm-request-actions"><a class="button button-gold" href="siparis-talebi.html"><?= t('index.101') ?> <span class="bm-premium-arrow" aria-hidden="true"></span></a><a class="button bm-whatsapp-home" href="https://wa.me/{{wa_number}}?text={{wa_text}}" target="_blank" rel="noopener noreferrer"><?= t('index.102') ?> <span class="bm-premium-arrow" aria-hidden="true"></span></a><a class="button bm-ghost" href="bayilik.html"><?= t('index.103') ?></a></div></div></section></main>
  <?php partial('footer'); ?></body>
</html>