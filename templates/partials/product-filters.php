<?php
$used = array_unique(array_column(products(), 'category'));
?>
        <button type="button" class="filter" data-filter="all" aria-pressed="true"><?= t('products.001') ?></button>
<?php foreach (product_categories() as $key => $label): if (!in_array($key, $used, true)) continue; ?>
        <button type="button" class="filter" data-filter="<?= e($key) ?>" aria-pressed="false"><?= e($label) ?></button>
<?php endforeach; ?>
