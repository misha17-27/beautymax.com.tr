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
<link rel="canonical" href="{{site_url}}/bayilik.html"><meta property="og:locale" content="az_AZ"><meta property="og:site_name" content="BeautyMax Azərbaycan"><meta property="og:type" content="website"><meta property="og:title" content="<?= e($page['title']) ?>"><meta property="og:description" content="<?= e($page['meta_description']) ?>"><meta property="og:url" content="{{site_url}}/bayilik.html"><meta property="og:image" content="{{site_url}}/assets/beautymax-serisi.webp"><meta name="twitter:card" content="summary_large_image"><link rel="stylesheet" href="/assets/catalog.css">  <link rel="stylesheet" href="/assets/brand-finish.css">
  <script src="/assets/motion.js" defer></script>
<link rel="stylesheet" href="/assets/legal.css"><link rel="stylesheet" href="/assets/bm-tracking.css"><script defer src="/assets/bm-tracking.js"></script><link rel="stylesheet" href="/assets/professional.css"><script defer src="/assets/professional.js"></script></head>
<body>
  <a class="skip-link" href="#main">Məzmuna keçin</a>
  <?php partial('header'); ?>
  <main id="main"><section class="form-page section">
  <div class="container">
    <nav class="breadcrumbs" aria-label="Səhifə yolu"><ol><li><a href="index.html">Ana səhifə</a></li><li aria-current="page">Distribütorluq müraciəti</li></ol></nav>
    <div class="form-grid">
      <div class="form-intro">
        <p class="kicker"><span></span> BeautyMax Azərbaycan</p>
        <h1>Distribütorluq müraciəti</h1>
        <p>Şirkətiniz və ya klinikanız üçün BeautyMax franşizası müraciətinizi təqdim edin.</p>
        <div class="form-contact">
          <p>Tətbiqlə bağlı suallarınız üçün,</p>
          <a class="text-link" href="mailto:{{email}}">{{email}} <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 18 18 6M8 6h10v10"/></svg></a>
        </div>
      </div>
      <div class="form-panel">
        <form data-application data-recipient="{{email}}" hidden><input type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px;width:1px;height:1px;opacity:0">
          <h2>Tətbiq Məlumatı</h2>
          <div class="form-fields">
            <label class="span-two">Şirkət və ya klinikanın adı <span aria-hidden="true">*</span><input required name="company" pattern=".*\S.*" autocomplete="organization" maxlength="120"></label>
            <label>Səlahiyyətli şəxsin tam adı <span aria-hidden="true">*</span><input required name="person" pattern=".*\S.*" autocomplete="name" maxlength="100"></label>
            <label>İl <span aria-hidden="true">*</span><input required name="city" pattern=".*\S.*" autocomplete="address-level1" maxlength="60"></label>
            <label>E-poçt <span aria-hidden="true">*</span><input required type="email" name="email" autocomplete="email" maxlength="140"></label>
            <label>Telefon<input type="tel" name="phone" autocomplete="tel" maxlength="35"></label>
            <label class="span-two">Ərizə qeydi<textarea name="message" rows="4" maxlength="700"></textarea></label>
          </div>
          <p class="form-note">Məlumat elektron poçt qaralamasına köçürülür. Ərizəni elektron poçt ərizənizdən təqdim edirsiniz.</p><p class="bm-legal-inline">Şəxsi məlumatlarınızın emalı ilə bağlı məlumat <a href="kvkk.html">Şəxsi Məlumatların Qorunması Qanunu (KVKK) Məlumat Mətni</a> ve <a href="gizlilik-politikasi.html">Məxfilik Siyasəti</a> Bu məlumatı onların səhifələrində tapa bilərsiniz. Bu məlumat marketinq açıqlaması və ya açıq razılıq tələbi deyil.</p>
          <button type="submit" class="button button-dark">E-poçt qaralamanızı hazırlayın. <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3.5 12h16m-6.5-6.5L19.5 12 13 18.5"/></svg></button>
          <div class="application-result" data-application-result hidden>
            <p role="status" tabindex="-1" data-application-status>Qaralamanız hazırdır.</p>
            <div class="application-actions">
              <a class="text-link" data-application-mail>E-poçt tətbiqini açın. <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 18 18 6M8 6h10v10"/></svg></a>
              <button type="button" class="text-link" data-application-copy>Mətni kopyalayın</button>
            </div>
            <label class="sr-only" for="application-draft">Ərizə mətni</label>
            <textarea id="application-draft" data-application-draft readonly rows="8"></textarea>
            <p class="sr-only" role="status" data-copy-status></p>
          </div>
        </form>
        <div class="form-fallback" data-application-fallback><p class="bm-legal-inline">Şəxsi məlumatlarınızın emalı ilə bağlı məlumat <a href="kvkk.html">Şəxsi Məlumatların Qorunması Qanunu (KVKK) Məlumat Mətni</a> ve <a href="gizlilik-politikasi.html">Məxfilik Siyasəti</a> Bu məlumatı onların səhifələrində tapa bilərsiniz. Bu məlumat marketinq açıqlaması və ya açıq razılıq tələbi deyil.</p><h2>E-poçt vasitəsilə müraciət edin.</h2><p>Şirkətinizin və ya klinikanızın adını və əlaqə məlumatlarınızı daxil edərək dilerlik ərizənizi BeautyMax Azərbaycana təqdim edin.</p><a class="button button-dark" href="mailto:{{email}}?subject=BeautyMax%20Bayilik%20Ba%C5%9Fvurusu">E-poçt yazın <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 18 18 6M8 6h10v10"/></svg></a></div>
      </div>
    </div>
  </div>
</section></main>
  <?php partial('footer'); ?></body>
</html>