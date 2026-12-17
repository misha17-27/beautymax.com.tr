<div class="toolbar">
  <span class="muted">Карточки, фото, описания и SEO каждого товара. Общие подписи страницы товара — в «Тексты сайта».</span>
  <div class="actions"><a class="btn btn-gold" href="<?= e(admin_url('product_edit')) ?>">+ Добавить товар</a></div>
</div>
<div class="card">
  <p class="muted">Порядок вывода на сайте задаётся полем «Порядок» в карточке товара. Скрытые товары не показываются на сайте и в sitemap.</p>
  <div class="table-wrap"><table class="responsive">
    <thead><tr><th>Фото</th><th>Название</th><th>Категория</th><th>Порядок</th><th>Статус</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($products as $p): ?>
      <tr>
        <td data-label="Фото"><img class="thumb" src="<?= e($p['img_card'] ?: $p['img_front']) ?>" alt=""></td>
        <td data-label="Название"><strong><?= e($p['full_title']) ?></strong><br><span class="muted">/<?= e($p['slug']) ?>.html</span></td>
        <td data-label="Категория"><?= e(product_categories()[$p['category']] ?? $p['category']) ?></td>
        <td data-label="Порядок"><?= (int) $p['sort_order'] ?></td>
        <td data-label="Статус"><span class="pill <?= $p['is_active'] ? 'pill-ok' : 'pill-muted' ?>"><?= $p['is_active'] ? 'На сайте' : 'Скрыт' ?></span></td>
        <td class="row-actions-cell"><div class="row-actions">
          <a class="btn btn-light btn-sm" href="<?= e(admin_url('product_edit', ['id' => $p['id']])) ?>">Изменить</a>
          <?php if ($p['is_active']): ?><a class="btn btn-light btn-sm" href="/<?= e($p['slug']) ?>.html" target="_blank" rel="noopener">Открыть</a><?php endif; ?>
          <form method="post" action="<?= e(admin_url('product_toggle')) ?>"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $p['id'] ?>"><button class="btn btn-light btn-sm" type="submit"><?= $p['is_active'] ? 'Скрыть' : 'Показать' ?></button></form>
          <form method="post" action="<?= e(admin_url('product_delete')) ?>" data-confirm="Удалить товар «<?= e($p['full_title']) ?>»? Это действие нельзя отменить."><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $p['id'] ?>"><button class="btn btn-danger btn-sm" type="submit">Удалить</button></form>
        </div></td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$products): ?><tr><td colspan="6" class="muted">Товаров нет.</td></tr><?php endif; ?>
    </tbody>
  </table></div>
</div>
