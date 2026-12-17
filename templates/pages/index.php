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
  <a class="skip-link" href="#main">Məzmuna keçin</a>
  <?php partial('header'); ?>
  <main id="main"><section class="hero bm-hero-v3" aria-labelledby="hero-title">
  <div class="container bm-hero-v3-layout">
    <div class="bm-hero-v3-copy">
      <p class="kicker"><span></span> AZƏRBAYCAN / BEAUTYMAX</p>
      <h1 class="bm-hero-v3-heading" id="hero-title"><strong>BeautyMax</strong><em>Peşəkar Məhsul Kolleksiyası</em></h1>
      <p class="bm-hero-v3-desc">Dermal doldurucu xətlərindən NAD+-a və məhsul kataloquna qədər: BeautyMax kolleksiyası ilə yaxından tanış olun.</p>
      <div class="bm-hero-v3-actions">
        <a class="button button-gold" href="#urunler">Kolleksiyanı araşdırın <span class="bm-premium-arrow" aria-hidden="true"></span></a>
        <a class="button bm-hero-v3-secondary" href="katalog.html">Texniki Kataloq <span class="bm-premium-arrow" aria-hidden="true"></span></a>
      </div>
      <div class="bm-hero-v3-proof" aria-label="BeautyMax məhsul xətləri"><span>FINE</span><i aria-hidden="true"></i><span>DEEP</span><i aria-hidden="true"></i><span>SUB-Q</span><i aria-hidden="true"></i><span>BEAUTYMAX AZƏRBAYCAN</span></div>
    </div>
    <div class="bm-hero-v3-stage" aria-label="BeautyMax Fine, Deep və Sub-Q qablaşdırma şəkilləri.">
      <div class="bm-hero-v3-orbit" aria-hidden="true"></div>
      <div class="bm-hero-v3-shine" aria-hidden="true"></div>
      <a class="bm-hero-v3-pack bm-hero-v3-pack--fine" href="beautymax-fine.html" aria-label="BeautyMax Fine məhsuluna baxın"><img src="/assets/fine-transparent-20261116.webp" alt="BeautyMax Fine qutusu" width="750" height="350" decoding="async"></a>
      <a class="bm-hero-v3-pack bm-hero-v3-pack--deep" href="beautymax-deep.html" aria-label="BeautyMax Deep məhsuluna baxın"><img src="/assets/deep-transparent-20261116.webp" alt="BeautyMax Deep qutu" width="750" height="350" decoding="async" fetchpriority="high"></a>
      <a class="bm-hero-v3-pack bm-hero-v3-pack--sub" href="beautymax-sub-q.html" aria-label="BeautyMax Sub-Q məhsuluna baxın"><img src="/assets/sub-q-transparent-20261116.webp" alt="BeautyMax Sub-Q qutusu" width="750" height="350" decoding="async"></a>
      <div class="bm-hero-v3-stage-bottom"><span>BEAUTYMAX KOLLEKSİYASI</span><span>01 / 03</span></div>
    </div>
  </div>
  <div class="bm-hero-v3-trim" aria-hidden="true"></div>
</section>
<section class="bm-intro" aria-label="BeautyMax məhsul ailələri">
  <div class="container">
    <div class="bm-intro-grid">
      <div>
        <p class="bm-eyebrow">AZƏRBAYCAN / BEAUTYMAX</p>
        <h2>Peşəkar estetika üçün <em>məhsul kolleksiyası</em></h2>
      </div>
      <p class="bm-intro-copy">BeautyMax məhsul çeşidini bir yerdə araşdırın. Dermal Doldurucu seriyası, NAD+ məhsulları üçün qablaşdırma şəkillərinə, təqdimatlarına və məhsul səhifələrinə daxil olun.</p>
    </div>
    <nav class="bm-range" aria-label="Məhsul ailəsinə sürətli giriş">
<?php foreach (products() as $p): ?>      <a href="<?= e($p['slug']) ?>.html"><?= e($p['name']) ?></a>
<?php endforeach; ?>    </nav>
  </div>
</section>
<section class="bm-section bm-showcase" id="one-cikanlar" aria-labelledby="bm-feature-title"><div class="container"><div class="bm-section-head"><div><p class="bm-eyebrow">SEÇİLMİŞ MƏHSULLAR</p><h2 id="bm-feature-title">Seçilmiş <em>kolleksiya</em></h2></div><a class="bm-outline-link" href="urunler.html">Bütün məhsullara baxın <span class="bm-premium-arrow" aria-hidden="true"></span></a></div><div class="bm-feature-grid"><a class="bm-feature" href="beautymax-deep.html"><span class="bm-tag">Dermal doldurucu seriyası</span><div class="bm-picture"><img src="/assets/deep-transparent-20261116.webp" loading="lazy" alt="BeautyMax Deep qutu şəkli"></div><div class="bm-feature-foot"><div><h3>BeautyMax Deep</h3><p>Dodaqlara və nazolabial qıvrımlara yönəlmiş məhsul məlumatı.</p></div><span class="bm-arrow" aria-hidden="true">↗</span></div></a><a class="bm-feature" href="beautymax-nad-plus.html"><span class="bm-tag">BeautyMax kolleksiyası</span><div class="bm-picture"><img src="/assets/nad-plus-transparent-20261116.webp" loading="lazy" alt="BeautyMax NAD+ qutu şəkli"></div><div class="bm-feature-foot"><div><h3>BeautyMax NAD+</h3><p>Məzmunu və qablaşdırmanı araşdırın.</p></div><span class="bm-arrow" aria-hidden="true">↗</span></div></a></div></div></section>
<section class="catalog section" id="urunler" aria-labelledby="catalog-title" data-catalog>
  <div class="container">
    
    <div class="catalog-head">
      <div>
        <h2 id="catalog-title">Məhsullar</h2>
        <p class="catalog-count" data-product-count role="status"><?= count(products()) ?> məhsul</p>
      </div>
      <div class="filters" aria-label="Məhsul kateqoriyaları" role="group" data-filters hidden><?php partial('product-filters'); ?></div>
    </div>
    <div class="bm-collection-cover" aria-label="BeautyMax dörd məhsuldan ibarət tam kolleksiya.">
      <div class="bm-collection-cover-copy">
        <span class="bm-collection-cover-kicker">AZƏRBAYCAN / BEAUTYMAX</span>
        <h3>Kolleksiya <em>Hamısı bir baxışda.</em></h3>
        <p>Fine, Deep, Sub-Q və NAD+. BeautyMax məhsul ailəsini bir yerdə kəşf edin; məhsulların detallarını və texniki xüsusiyyətlərini araşdırın.</p>
        <div class="bm-collection-cover-stats"><span><?= sprintf('%02d', count(products())) ?> / MƏHSUL</span><span>01 / KOLLEKSİYA</span></div>
        <a class="bm-collection-cover-cta" href="#urun-kartlari">Bütün məhsullara baxın <span aria-hidden="true">↗</span></a>
      </div>
      <div class="bm-collection-cover-media">
        <img src="/assets/collection-cover-az.webp" width="1152" height="2048" loading="lazy" decoding="async" alt="BeautyMax kolleksiyası: Fine, Deep, Sub-Q və NAD+ məhsulları.">
      </div>
    </div>
    <div class="product-grid" id="urun-kartlari"><?php partial('product-grid'); ?></div>
  </div>
</section>
<section class="bc-home-teaser" aria-labelledby="bc-home-title"><div class="container bc-home-teaser-grid"><div><p class="bc-eyebrow">YENİ / TEXNİKİ MƏHSUL TƏLİMATI</p><h2 id="bc-home-title">BeautyMax <em>Texniki Kataloq</em></h2><p>Kataloqdakı Fine, Deep və Sub-Q məhsullarının tətbiq sahələrini və texniki xüsusiyyətlərini müqayisə edin. Məhsullara daha yaxından baxmaq üçün Türkiyə təlimatına baxın.</p></div><div class="bc-home-teaser-actions"><a href="katalog.html" class="button button-gold">Texniki kataloqu nəzərdən keçirin. <span class="bm-premium-arrow" aria-hidden="true"></span></a><a href="katalog.html#karsilastirma" class="bc-outline-cta">Müqayisə cədvəli <span class="bm-premium-arrow" aria-hidden="true"></span></a></div></div></section>
<section class="bm-section bm-problem" id="ne-ise-yarar" aria-labelledby="bm-problem-title"><div class="container"><div class="bm-section-head"><div><p class="bm-eyebrow">MƏHSULLARLA YAXINDAN TANIŞ OLUN</p><h2 id="bm-problem-title">Hansı məhsul? <em>Hansı məqsədlə?</em></h2></div><p>Texniki spesifikasiyalardan kənara çıxın və məhsul ailələrinin nəzərdə tutulan istifadəsini başa düşün. Məhsulun istifadə təlimatları və peşəkar qiymətləndirmə vacibdir.</p></div><div class="bm-problem-grid"><a href="beautymax-deep.html#kullanim-amaci" class="bm-problem-card"><div><span class="bm-tag">BEAUTYMAX DƏRİNLİK</span><h3>Dodaqlar və nazolabial qıvrımlar</h3><p>BNC Global tərəfindən Beauty Max Deep üçün təyin edilmiş istifadə və formulasiya xüsusiyyətlərini kəşf edin.</p></div><span class="bm-outline-link">Deep məhsulu ilə tanış olun →</span></a><a href="beautymax-fine.html#kullanim-amaci" class="bm-problem-card"><div><span class="bm-tag">BEAUTYMAX İNANILMIŞ</span><h3>İncə xətlər üçün düstur.</h3><p>BNC Global tərəfindən izah edildiyi kimi Beauty Max Fine-nin istifadəsini və digər doldurucu variantlarından necə fərqləndiyini araşdırın.</p></div><span class="bm-outline-link">Gözəl məhsulla tanış olun →</span></a></div></div></section>
<section class="bm-section bm-notes" id="uzman-notlari" aria-labelledby="bm-notes-title"><div class="container"><div class="bm-section-head"><div><p class="bm-eyebrow">PEŞƏKARLAR ÜÇÜN</p><h2 id="bm-notes-title">Ekspert <em>Qeydlər</em></h2></div><a href="uzman-notlari.html" class="bm-outline-link">Bütün qeydləri nəzərdən keçirin. <span class="bm-premium-arrow" aria-hidden="true"></span></a></div><div class="bm-notes-grid"><a class="bm-note" href="uzman-notlari.html#ha"><span class="bm-index">01 / MÜNDƏRİCAT</span><div><h3>Hialuron turşusu nədir?</h3><p>HA tərkibli dermal doldurucu formulalarının əsas komponentlərini müəyyən edin.</p></div><strong>Daha çox oxu →</strong></a><a class="bm-note" href="uzman-notlari.html#lidokain"><span class="bm-index">02 / FORMULYASİYA</span><div><h3>Lidokainin rolu</h3><p>Lidokainin preparatda niyə istifadə olunduğunu kəşf edin.</p></div><strong>Daha çox oxu →</strong></a><a class="bm-note" href="uzman-notlari.html#etiket"><span class="bm-index">03 / QABLAŞDIRMA</span><div><h3>Məhsul etiketini oxumaq</h3><p>Qablaşdırma məlumatlarına, partiya nömrəsinə, son istifadə tarixinə və istehsalçı məlumatlarına ümumi baxış.</p></div><strong>Daha çox oxu →</strong></a></div></div></section>
<section class="about section" id="hakkimizda" aria-labelledby="about-title">
  <div class="container about-grid">
    <div class="about-copy">
      <p class="kicker"><span></span> BeautyMax Azərbaycan</p>
      <h2 id="about-title">BeautyMax haqqında</h2>
      <p>BeautyMax, BeautyMax Azərbaycan şirkətinin brendidir. Kolleksiyaya beş lidokain əsaslı dermal doldurucu variantı, eləcə də NAD+ daxildir.</p>
      <a class="text-link" href="iletisim.html">BeautyMax Azərbaycan ilə əlaqə saxlayın <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3.5 12h16m-6.5-6.5L19.5 12 13 18.5"/></svg></a>
    </div>
    <div class="about-visual" aria-hidden="true">
      <img class="about-facial" src="/assets/deep-transparent-20261116.webp" alt="" loading="lazy" decoding="async">
      <img class="about-nad" src="/assets/nad-plus-transparent-20261116.webp" alt="" loading="lazy" decoding="async">
    </div>
  </div>
</section>
<section class="bm-section bm-bnc" id="kurumsal" aria-labelledby="bm-bnc-title"><div class="container bm-bnc-grid"><div><p class="bm-eyebrow">BEAUTYMAX AZƏRBAYCAN</p><h2 id="bm-bnc-title">Güclü bir brend, <em>institusional təməl</em></h2><p>BeautyMax, 2020-ci ildə İstanbulda qurulan BeautyMax Azərbaycan brendidir. BNC Global-ın estetika və gözəllik sənayesinə korporativ yanaşması haqqında daha çox məlumat əldə edin.</p><a href="hakkimizda.html" class="button button-gold" style="margin-top:26px">BeautyMax ilə tanış olun. <span class="bm-premium-arrow" aria-hidden="true"></span></a></div><div class="bm-bnc-identity"><img src="/assets/beautymax-logo.webp" alt="BeautyMax"><small>BeautyMax Azərbaycan brendidir.</small></div></div></section>
<section class="bm-section bm-request" id="tedarik" aria-labelledby="bm-request-title"><div class="container bm-request-grid"><div><p class="bm-eyebrow">MƏHSUL / TƏCHİZAT / BİZNES TƏRƏFDAŞLIĞI</p><h2 id="bm-request-title">Ehtiyaclarınız üçün <em>Əlaqə saxlayın.</em></h2><p>Məhsul haqqında məlumat, az miqdarda sifarişlər, toplu alış-verişlər və ya biznes tərəfdaşlıqları üçün sorğunuzu yaradın. Satış şərtləri və uyğunluğu məhsulun hüquqi təsnifatına uyğun olaraq əlavə olaraq qiymətləndiriləcək.</p></div><div class="bm-request-actions"><a class="button button-gold" href="siparis-talebi.html">Məhsul və təklif tələbi <span class="bm-premium-arrow" aria-hidden="true"></span></a><a class="button bm-whatsapp-home" href="https://wa.me/{{wa_number}}?text={{wa_text}}" target="_blank" rel="noopener noreferrer">WhatsApp vasitəsilə ünsiyyət <span class="bm-premium-arrow" aria-hidden="true"></span></a><a class="button bm-ghost" href="bayilik.html">Biznes tərəfdaşlığı</a></div></div></section></main>
  <?php partial('footer'); ?></body>
</html>