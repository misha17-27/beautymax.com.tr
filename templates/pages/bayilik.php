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
<link rel="canonical" href="{{site_url}}/bayilik"><meta property="og:locale" content="az_AZ"><meta property="og:site_name" content="{{site_name}}"><meta property="og:type" content="website"><meta property="og:title" content="<?= e($page['title']) ?>"><meta property="og:description" content="<?= e($page['meta_description']) ?>"><meta property="og:url" content="{{site_url}}/bayilik"><meta property="og:image" content="{{site_url}}/assets/beautymax-share.jpg"><meta property="og:image:width" content="1200"><meta property="og:image:height" content="630"><meta name="twitter:card" content="summary_large_image"><link rel="stylesheet" href="/assets/catalog.css">  <link rel="stylesheet" href="/assets/brand-finish.css">
  <script src="/assets/motion.js" defer></script>
<link rel="stylesheet" href="/assets/legal.css"><link rel="stylesheet" href="/assets/bm-tracking.css"><script defer src="/assets/bm-tracking.js"></script><link rel="stylesheet" href="/assets/professional.css"><script defer src="/assets/professional.js"></script></head>
<body>
  <a class="skip-link" href="#main"><?= t('bayilik.001') ?></a>
  <?php partial('header'); ?>
  <main id="main"><section class="form-page section">
  <div class="container">
    <nav class="breadcrumbs" aria-label="<?= t('bayilik.a01') ?>"><ol><li><a href="/"><?= t('bayilik.002') ?></a></li><li aria-current="page"><?= t('bayilik.003') ?></li></ol></nav>
    <div class="form-grid">
      <div class="form-intro">
        <p class="kicker"><span></span> <?= t('bayilik.004') ?></p>
        <h1><?= t('bayilik.005') ?></h1>
        <p><?= t('bayilik.006') ?></p>
        <div class="form-contact">
          <p><?= t('bayilik.007') ?></p>
          <a class="text-link" href="mailto:{{email}}">{{email}} <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 18 18 6M8 6h10v10"/></svg></a>
        </div>
      </div>
      <div class="form-panel">
        <form data-application data-recipient="{{email}}" hidden><input type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px;width:1px;height:1px;opacity:0">
          <h2><?= t('bayilik.008') ?></h2>
          <div class="form-fields">
            <label class="span-two"><?= t('bayilik.009') ?> <span aria-hidden="true">*</span><input required name="company" pattern=".*\S.*" autocomplete="organization" maxlength="120"></label>
            <label><?= t('bayilik.010') ?> <span aria-hidden="true">*</span><input required name="person" pattern=".*\S.*" autocomplete="name" maxlength="100"></label>
            <label><?= t('bayilik.011') ?> <span aria-hidden="true">*</span><input required name="city" pattern=".*\S.*" autocomplete="address-level1" maxlength="60"></label>
            <label><?= t('bayilik.012') ?> <span aria-hidden="true">*</span><input required type="email" name="email" autocomplete="email" maxlength="140"></label>
            <label><?= t('bayilik.013') ?><input type="tel" name="phone" autocomplete="tel" maxlength="35"></label>
            <label class="span-two"><?= t('bayilik.014') ?><textarea name="message" rows="4" maxlength="700"></textarea></label>
          </div>
          <p class="form-note"><?= t('bayilik.015') ?></p><p class="bm-legal-inline"><?= t('bayilik.016') ?> <a href="kvkk"><?= t('bayilik.017') ?></a> <?= t('bayilik.018') ?> <a href="gizlilik-politikasi"><?= t('bayilik.019') ?></a> <?= t('bayilik.020') ?></p>
          <?= turnstile_widget() ?>
          <button type="submit" class="button button-dark"><?= t('bayilik.021') ?> <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3.5 12h16m-6.5-6.5L19.5 12 13 18.5"/></svg></button>
          <div class="application-result" data-application-result hidden>
            <p role="status" tabindex="-1" data-application-status><?= t('bayilik.022') ?></p>
            <div class="application-actions">
              <a class="text-link" data-application-mail><?= t('bayilik.023') ?> <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 18 18 6M8 6h10v10"/></svg></a>
              <button type="button" class="text-link" data-application-copy><?= t('bayilik.024') ?></button>
            </div>
            <label class="sr-only" for="application-draft"><?= t('bayilik.025') ?></label>
            <textarea id="application-draft" data-application-draft readonly rows="8"></textarea>
            <p class="sr-only" role="status" data-copy-status></p>
          </div>
        </form>
        <div class="form-fallback" data-application-fallback><p class="bm-legal-inline"><?= t('bayilik.026') ?> <a href="kvkk"><?= t('bayilik.027') ?></a> <?= t('bayilik.028') ?> <a href="gizlilik-politikasi"><?= t('bayilik.029') ?></a> <?= t('bayilik.030') ?></p><h2><?= t('bayilik.031') ?></h2><p><?= t('bayilik.032') ?></p><a class="button button-dark" href="mailto:{{email}}?subject=BeautyMax%20Bayilik%20Ba%C5%9Fvurusu"><?= t('bayilik.033') ?> <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 18 18 6M8 6h10v10"/></svg></a></div>
      </div>
    </div>
  </div>
</section></main>
  <?php partial('footer'); ?></body>
</html>