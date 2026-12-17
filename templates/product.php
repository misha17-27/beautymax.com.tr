<?php
/** @var array $product */
$p = $product;
$path = '/' . $p['slug'] . '.html';
$key = preg_replace('/^beautymax-/', '', $p['slug']);
$fullName = $p['product_name'] ?: $p['full_title'];
$related = array_slice(array_values(array_filter(products(), fn($o) => $o['slug'] !== $p['slug'])), 0, 3);
$images = array_values(array_filter([$p['img_front'], $p['img_back']]));

$ld = [
    '@context' => 'https://schema.org',
    '@type' => 'Product',
    'name' => $fullName,
    'brand' => ['@type' => 'Brand', 'name' => 'BeautyMax'],
    'description' => $p['meta_description'] ?: $p['description'],
    'image' => array_map(fn($i) => site_url($i), $images),
    'url' => site_url($path),
    'category' => product_categories()[$p['category']] ?? '',
];
$crumbs = [
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Ana səhifə', 'item' => site_url('/')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Məhsullar', 'item' => site_url('/urunler.html')],
        ['@type' => 'ListItem', 'position' => 3, 'name' => $p['full_title'], 'item' => site_url($path)],
    ],
];
partial('head', ['meta' => [
    'title' => $p['meta_title'] ?: $p['full_title'] . ' | ' . setting('site_name'),
    'description' => $p['meta_description'] ?: $p['description'],
    'path' => $path,
    'image' => $p['img_front'],
    'og_type' => 'product',
    'jsonld' => [$ld, $crumbs],
]]);
?>
<body>
  <a class="skip-link" href="#main">Məzmuna keçin</a>
  <?php partial('header'); ?>
  <main id="main"><section class="product-detail section">
  <div class="container">
    <nav class="breadcrumbs" aria-label="Səhifə yolu"><ol><li><a href="/">Ana səhifə</a></li><li><a href="/urunler.html">Məhsullar</a></li><li aria-current="page"><?= e($p['name']) ?></li></ol></nav>
    <div class="detail-grid">
      <div class="gallery" data-gallery data-product-name="<?= e($fullName) ?>">
        <a class="gallery-stage gallery-stage--<?= e($key) ?>" href="<?= e($p['img_front']) ?>" data-gallery-main aria-label="Ön görünüş şəklini böyüdün">
          <img src="<?= e($p['img_front']) ?>" alt="<?= e($p['img_alt'] ?: $p['full_title'] . ' qutusu') ?>" decoding="async">
          <span class="gallery-zoom"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="10.5" cy="10.5" r="5.5"/><path d="m15 15 5 5M8 10.5h5m-2.5-2.5v5"/></svg></span>
        </a>
<?php if (count($images) > 1): ?>
        <div class="gallery-controls" role="group" aria-label="Qutu şəkilləri" hidden>
          <button type="button" class="filter" data-gallery-image="<?= e($p['img_front']) ?>" data-view="Ön üz" aria-pressed="true">Ön üz</button>
          <button type="button" class="filter" data-gallery-image="<?= e($p['img_back']) ?>" data-view="Arxa tərəf" aria-pressed="false">Arxa tərəf</button>
        </div>
        <noscript><p><a class="text-link" href="<?= e($p['img_back']) ?>">Arxa tərəfin şəkli</a></p></noscript>
<?php endif; ?>
        <dialog class="lightbox" aria-label="Böyük məhsul şəkli">
          <form method="dialog"><button class="lightbox-close" type="submit" aria-label="Şəkli bağlayın."><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg></button></form>
          <img alt="">
        </dialog>
      </div>
      <div class="detail-copy">
<?php if ($p['kicker'] !== ''): ?>
        <p class="kicker"><span></span> <?= e($p['kicker']) ?></p>
<?php endif; ?>
        <h1><?= e($p['name']) ?></h1>
<?php if ($p['subtitle'] !== ''): ?>
        <p class="detail-subtitle"><?= e($p['subtitle']) ?></p>
<?php endif; ?>
        <p class="detail-description"><?= nl2br(e($p['description'])) ?></p>
<?php if ($p['specs']): ?>
        <h2 class="spec-title">Məhsul Məlumatı</h2>
        <dl class="spec-list"><?php foreach ($p['specs'] as [$dt, $dd]): ?><div><dt><?= e($dt) ?></dt><dd><?= e($dd) ?></dd></div><?php endforeach; ?></dl>
<?php endif; ?>
        <a class="text-link" href="/urunler.html"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.5 12h-16m6.5-6.5L4.5 12l6.5 6.5"/></svg> Bütün məhsullar</a>
      </div>
    </div>
  </div>
</section><section class="bm-benefits" id="kullanim-amaci" aria-labelledby="benefit-heading"><div class="container"><p class="bm-eyebrow">MƏHSULLA YAXINDAN TANIŞ OLUN</p><h2 id="benefit-heading"><?= e($p['full_title']) ?> <em>Nə üçün istifadə olunur?</em></h2><div class="bm-text-grid">
<?php if ($p['use_title'] !== '' || $p['use_text'] !== ''): ?><article class="bm-white-panel"><p class="bm-eyebrow">NƏZƏRDƏ TUTULMUŞ İSTİFADƏ</p><h3><?= e($p['use_title']) ?></h3><p><?= nl2br(e($p['use_text'])) ?></p></article><?php endif; ?>
<?php if ($p['why_title'] !== '' || $p['why_text'] !== ''): ?><article class="bm-white-panel"><p class="bm-eyebrow">NƏ ÜÇÜN BU MƏHSUL?</p><h3><?= e($p['why_title']) ?></h3><p><?= nl2br(e($p['why_text'])) ?></p></article><?php endif; ?>
</div><div class="bm-warning">Bu səhifə yalnız məhsul haqqında məlumat və peşəkar məsləhət məqsədləri üçündür. Bu, fərdi müalicə üçün tövsiyə, tətbiq üçün təlimat və ya nəticələrin zəmanəti deyil. Rəsmi istifadə təlimatları və mütəxəssis məsləhətləri məhsulun istifadəsi üçün vacibdir.</div><div class="bm-quick-cta"><div><strong>Bu məhsul üçün məlumat və ya təchizat şərtləri axtarırsınız?</strong><p>Zəhmət olmasa, miqdarı və əlaqə məlumatlarınızı təqdim edin; səlahiyyətli qrup onu nəzərdən keçirəcək.</p></div><a class="button button-gold" href="/siparis-talebi.html?urun=<?= e(rawurlencode($p['full_title'])) ?>">Təchizat tələbi <span class="bm-premium-arrow" aria-hidden="true"></span></a><a class="button bm-whatsapp-product" href="https://wa.me/{{wa_number}}?text={{wa_text}}%20<?= e(rawurlencode($p['full_title'])) ?>" target="_blank" rel="noopener noreferrer">WhatsApp vasitəsilə məlumat əldə edin. <span class="bm-premium-arrow" aria-hidden="true"></span></a></div><p class="bm-content-note">Məhsulun spesifikasiyaları, mövcud sənədlər və təchizat şərtləri haqqında ətraflı məlumat üçün <a href="/iletisim.html">bizimlə əlaqə saxlaya bilərsiniz</a>.</p></div></section>
<?php if ($p['brief_text'] !== '' || $p['brief_facts']): ?>
<section class="bc-detail-brief" aria-labelledby="bc-brief-heading"><div class="container bc-brief-wrap"><div class="bc-brief-copy"><p class="bc-eyebrow">BEAUTYMAX TEXNİKİ XÜSUSİYYƏTLƏRİ</p><h2 id="bc-brief-heading">Texniki <em>Məhsul Profili</em></h2><p><?= nl2br(e($p['brief_text'])) ?></p><a class="bc-card-link" href="/katalog.html#<?= e($key) ?>"><?= e($p['full_title']) ?> kataloq məlumatlarına nəzər salın. <span class="bm-premium-arrow" aria-hidden="true"></span></a></div><dl class="bc-brief-facts"><?php foreach ($p['brief_facts'] as [$dt, $dd]): ?><div><dt><?= e($dt) ?></dt><dd><?= e($dd) ?></dd></div><?php endforeach; ?><p class="bc-brief-foot">Texniki məlumat yalnız məhsul təsviri məqsədləri üçün təqdim olunur. İstifadə şərtləri və məhsulun xüsusiyyətləri üçün mövcud məhsul etiketinə və rəsmi istifadə təlimatlarına baxın.</p></dl></div></section>
<?php endif; ?>
<?php if ($related): ?>
<section class="bm-related-products" id="ilgili-urunler" aria-labelledby="related-products-title"><div class="container"><div class="bm-related-title-row"><div><p class="bc-eyebrow">KOLLEKSİYANI KƏŞF EDİN</p><h2 id="related-products-title">Əlaqəli <em>Məhsullar</em></h2></div><p>BeautyMax kolleksiyasındakı digər məhsulları kəşf edin. Hər bir məhsulun məqsədi və texniki xüsusiyyətləri haqqında məlumat üçün onların fərdi səhifələrinə baxın.</p></div><div class="bm-related-grid">
<?php foreach ($related as $r): ?><a class="bm-related-card" href="/<?= e($r['slug']) ?>.html" aria-label="<?= e($r['full_title']) ?> məhsuluna baxın"><div class="bm-related-visual"><img loading="lazy" decoding="async" src="<?= e($r['img_card'] ?: $r['img_front']) ?>" alt="<?= e($r['full_title']) ?> qablaşdırması"></div><div class="bm-related-copy"><small>BEAUTYMAX KOLLEKSİYASI</small><h3><?= e($r['name']) ?></h3><span><?= e($r['related_tag']) ?></span><span class="bm-related-arrow">Məhsula baxın ↗</span></div></a><?php endforeach; ?>
</div><div class="bm-related-bottom"><a href="/katalog.html#<?= e($key) ?>"><?= e($p['full_title']) ?> texniki kataloq məlumatı <span class="bm-premium-arrow" aria-hidden="true"></span></a><a href="/urunler.html">Bütün BeautyMax məhsullarına baxın <span class="bm-premium-arrow" aria-hidden="true"></span></a></div></div></section>
<?php endif; ?>
</main>
  <?php partial('footer'); ?>
</body>
</html>
