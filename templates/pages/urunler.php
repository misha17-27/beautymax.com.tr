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
<link rel="canonical" href="{{site_url}}/urunler"><meta property="og:locale" content="az_AZ"><meta property="og:site_name" content="{{site_name}}"><meta property="og:type" content="website"><meta property="og:title" content="<?= e($page['title']) ?>"><meta property="og:description" content="<?= e($page['meta_description']) ?>"><meta property="og:url" content="{{site_url}}/urunler"><meta property="og:image" content="{{site_url}}/assets/beautymax-share.jpg"><meta property="og:image:width" content="1200"><meta property="og:image:height" content="630"><meta name="twitter:card" content="summary_large_image"><link rel="stylesheet" href="/assets/catalog.css">  <link rel="stylesheet" href="/assets/brand-finish.css">
  <script src="/assets/motion.js" defer></script>
<link rel="stylesheet" href="/assets/legal.css"><link rel="stylesheet" href="/assets/bm-tracking.css"><script defer src="/assets/bm-tracking.js"></script><link rel="stylesheet" href="/assets/professional.css"><script defer src="/assets/professional.js"></script></head>
<body>
  <a class="skip-link" href="#main"><?= t('urunler.001') ?></a>
  <?php partial('header'); ?>
  <main id="main"><section class="catalog section" id="urunler" aria-labelledby="catalog-title" data-catalog>
  <div class="container">
    <nav class="breadcrumbs" aria-label="<?= t('urunler.a01') ?>"><ol><li><a href="/"><?= t('urunler.002') ?></a></li><li aria-current="page"><?= t('urunler.003') ?></li></ol></nav>
    <div class="catalog-head">
      <div>
        <h1 id="catalog-title"><?= t('urunler.004') ?></h1>
        <p class="catalog-count" data-product-count role="status"><?= count(products()) ?> <?= t('urunler.005') ?></p>
      </div>
      <div class="filters" aria-label="<?= t('urunler.a02') ?>" role="group" data-filters hidden><?php partial('product-filters'); ?></div>
    </div>
    <div class="product-grid"><?php partial('product-grid'); ?></div>
  </div>
</section></main>
  <?php partial('footer'); ?></body>
</html>