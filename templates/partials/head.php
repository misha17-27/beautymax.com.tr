<?php
/** Shared <head> for generated pages (product pages, 404). Expects $meta: title, description, path, image, jsonld[], robots. */
$metaTitle = $meta['title'] ?? setting_l('site_name');
$metaDesc = $meta['description'] ?? '';
$metaUrl = site_url(lang_url($meta['path'] ?? '/'));
?>
<!doctype html>
<html lang="<?= e(lang()) ?>">
<head><script id="bm-consent-default">window.dataLayer=window.dataLayer||[];window.gtag=function(){window.dataLayer.push(arguments)};window.gtag("consent","default",{ad_storage:"denied",analytics_storage:"denied",ad_user_data:"denied",ad_personalization:"denied",personalization_storage:"denied",functionality_storage:"granted",security_storage:"granted",wait_for_update:500});</script>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="<?= e($metaDesc) ?>">
  <meta name="robots" content="<?= e($meta['robots'] ?? 'index, follow') ?>">
  <meta name="theme-color" content="#0b1528">
  <title><?= e($metaTitle) ?></title>
  <link rel="icon" href="/assets/favicon.png" type="image/png">
  <link rel="stylesheet" href="/assets/fonts.css">
  <link rel="stylesheet" href="/assets/styles.css">
  <link rel="preload" href="/assets/instrument-normal-latin.woff2" as="font" type="font/woff2" crossorigin>
  <script src="/assets/i18n/az/site.js" defer></script>
  <link rel="stylesheet" href="/assets/premium.css">
  <link rel="stylesheet" href="/assets/revamp.css">
<?php if (($meta['robots'] ?? '') !== 'noindex, follow'): ?>
  <link rel="canonical" href="<?= e($metaUrl) ?>">
<?php endif; ?>
  <meta property="og:locale" content="<?= e(languages()[lang()]['locale']) ?>">
  <meta property="og:site_name" content="<?= e(setting_l('site_name')) ?>">
  <meta property="og:type" content="<?= e($meta['og_type'] ?? 'website') ?>">
  <meta property="og:title" content="<?= e($metaTitle) ?>">
  <meta property="og:description" content="<?= e($metaDesc) ?>">
  <meta property="og:url" content="<?= e($metaUrl) ?>">
<?php if (!empty($meta['image'])): ?>
  <meta property="og:image" content="<?= e(site_url($meta['image'])) ?>">
<?php endif; ?>
  <meta name="twitter:card" content="summary_large_image">
<?php foreach ($meta['jsonld'] ?? [] as $ld): ?>
  <script type="application/ld+json"><?= json_encode($ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
<?php endforeach; ?>
  <link rel="stylesheet" href="/assets/catalog.css">
  <link rel="stylesheet" href="/assets/brand-finish.css">
  <script src="/assets/motion.js" defer></script>
  <link rel="stylesheet" href="/assets/legal.css">
  <link rel="stylesheet" href="/assets/bm-tracking.css">
  <script defer src="/assets/bm-tracking.js"></script>
  <link rel="stylesheet" href="/assets/professional.css">
  <script defer src="/assets/professional.js"></script>
</head>
