<?php
$bmData = [
    'wa'       => preg_replace('/\D+/', '', setting('wa_number')),
    'waText'   => setting_l('wa_text'),
    'email'    => setting('email'),
    'gtm'      => preg_match('/^GTM-[A-Z0-9]+$/', setting('gtm_id')) ? setting('gtm_id') : '',
    'products' => array_column(products(), 'full_title'),
];
?>
<script>window.BM=<?= json_encode($bmData, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;</script>
