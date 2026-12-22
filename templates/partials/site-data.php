<?php
$bmData = [
    'wa'       => preg_replace('/\D+/', '', setting('wa_number')),
    'waText'   => setting_l('wa_text'),
    'email'    => setting('email'),
    'gtm'      => preg_match('/^GTM-[A-Z0-9]+$/', setting('gtm_id')) ? setting('gtm_id') : '',
    'products' => array_column(products(), 'full_title'),
    // Page addresses in the language being shown, for links built by scripts.
    'page'     => $GLOBALS['current_slug'] ?? '',
    'links'    => [
        'products' => lang_url('/urunler'),
        'request'  => lang_url('/siparis-talebi'),
        'dealers'  => lang_url('/bayilerimiz'),
        'cookies'  => lang_url('/cerez-politikasi'),
    ],
];
?>
<script>window.BM=<?= json_encode($bmData, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;</script>
