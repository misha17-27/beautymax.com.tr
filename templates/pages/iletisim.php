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
<link rel="canonical" href="{{site_url}}/iletisim.html"><meta property="og:locale" content="az_AZ"><meta property="og:site_name" content="BeautyMax Azərbaycan"><meta property="og:type" content="website"><meta property="og:title" content="<?= e($page['title']) ?>"><meta property="og:description" content="<?= e($page['meta_description']) ?>"><meta property="og:url" content="{{site_url}}/iletisim.html"><meta property="og:image" content="{{site_url}}/assets/beautymax-serisi.webp"><meta name="twitter:card" content="summary_large_image"><script type="application/ld+json">{"@context":"https://schema.org","@graph":[{"@type":"WebSite","@id":"{{site_url}}/#website","name":"BeautyMax Azərbaycan","url":"{{site_url}}/"},{"@type":"Organization","@id":"{{site_url}}/#organization","name":"BeautyMax Azərbaycan","url":"{{site_url}}/","telephone":"{{phone}}","email":"{{email}}","brand":{"@type":"Brand","name":"BeautyMax","url":"{{site_url}}/"}}]}</script><link rel="stylesheet" href="/assets/catalog.css">  <link rel="stylesheet" href="/assets/brand-finish.css">
  <script src="/assets/motion.js" defer></script>
<link rel="stylesheet" href="/assets/legal.css"><link rel="stylesheet" href="/assets/bm-tracking.css"><script defer src="/assets/bm-tracking.js"></script><link rel="stylesheet" href="/assets/professional.css"><script defer src="/assets/professional.js"></script></head>
<body>
  <a class="skip-link" href="#main">Məzmuna keçin</a>
  <?php partial('header'); ?>
  <main id="main"><section class="contact-page section">
  <div class="container">
    <nav class="breadcrumbs" aria-label="Səhifə yolu"><ol><li><a href="index.html">Ana səhifə</a></li><li aria-current="page">Əlaqə</li></ol></nav>
    <div class="form-grid">
      <div class="form-intro">
        <p class="kicker"><span></span> BeautyMax Azərbaycan</p>
        <h1>BeautyMax Əlaqə</h1>
        <p>BeautyMax məhsulları haqqında daha çox məlumat əldə etmək, qiymətlər və mövcudluq barədə məlumat almaq və ya potensial əməkdaşlıqları müzakirə etmək üçün zəhmət olmasa, birbaşa komandamızla əlaqə saxlayın.</p>
        <div class="bm-contact-fast"><a class="button button-gold" href="https://wa.me/{{wa_number}}?text={{wa_text}}" target="_blank" rel="noopener noreferrer">WhatsApp vasitəsilə yazın <span class="bm-premium-arrow" aria-hidden="true"></span></a><a class="button bm-contact-call" href="tel:{{phone_tel}}">İndi zəng edin: {{phone}}</a></div><p class="bm-contact-secondary">Dilerlik və korporativ tərəfdaşlıqlar üçün <a href="bayilik.html">müraciət səhifəmiz</a> Bunu da yoxlaya bilərsiniz.</p>
      </div>
      <div class="contact-panel">
        <h2>Rabitə Kanalları</h2>
        <ul><li class="bm-contact-priority"><a href="https://wa.me/{{wa_number}}?text={{wa_text}}" target="_blank" rel="noopener noreferrer"><span class="bm-contact-symbol" aria-hidden="true">↗</span><span><small>Sürətli WhatsApp rabitəsi</small>{{phone}}</span><span aria-hidden="true">↗</span></a></li><li class="bm-contact-priority"><a href="tel:{{phone_tel}}"><span class="bm-contact-symbol" aria-hidden="true">☎</span><span><small>Birbaşa zəng edin / Mobil telefon</small>{{phone}}</span><span aria-hidden="true">↗</span></a></li>
          <li><a href="mailto:{{email}}"><svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg> <span><small>E-poçt</small>{{email}}</span> <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 18 18 6M8 6h10v10"/></svg></a></li>
          <li><a href="{{maps_url}}" target="_blank" rel="noopener noreferrer"><svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.5C19 14.8 12 21 12 21Z"/><circle cx="12" cy="9.5" r="2.5"/></svg> <span><small>Ünvan</small>{{address}}</span></a></li>
          
        </ul>
      </div>
    </div>
  </div>
</section></main>
  <?php partial('footer'); ?></body>
</html>