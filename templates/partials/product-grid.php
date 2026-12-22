<?php foreach (products() as $p): ?>
<article class="product-card" data-product-category="<?= e($p['category']) ?>">
  <a href="/<?= e($p['slug']) ?>" aria-label="<?= tf('products.a-view', ['{name}' => $p['full_title']]) ?>">
    <div class="card-visual card-visual--<?= e(preg_replace('/^beautymax-/', '', $p['slug'])) ?>">
      <img src="<?= e($p['img_card'] ?: $p['img_front']) ?>" alt="<?= tf('products.a-pack', ['{name}' => $p['full_title']]) ?>" loading="lazy" decoding="async">
    </div>
    <div class="card-content">
      <div>
        <h3><?= e($p['name']) ?></h3>
        <p><?= e($p['card_subtitle']) ?></p>
      </div>
      <span class="card-arrow"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3.5 12h16m-6.5-6.5L19.5 12 13 18.5"/></svg></span>
    </div>
  </a>
</article>
<?php endforeach; ?>
