<div class="toolbar">
  <span class="muted"><?= e(__('Карточки, фото, описания и SEO каждого товара. Общие подписи страницы товара — в «Тексты сайта».')) ?></span>
  <div class="actions"><a class="btn btn-gold" href="<?= e(admin_url('product_edit')) ?>">+ <?= e(__('Добавить товар')) ?></a></div>
</div>
<div class="card">
  <p class="muted"><?= e(__('Порядок вывода на сайте задаётся полем «Порядок» в карточке товара. Скрытые товары не показываются на сайте и в sitemap.')) ?></p>
  <div class="table-wrap"><table class="responsive">
    <thead><tr><th><?= e(__('Фото')) ?></th><th><?= e(__('Название')) ?></th><th><?= e(__('Категория')) ?></th><th><?= e(__('Порядок')) ?></th><th><?= e(__('Статус')) ?></th><th></th></tr></thead>
    <tbody>
    <?php foreach ($products as $p): ?>
      <tr>
        <td data-label="<?= e(__('Фото')) ?>"><img class="thumb" src="<?= e($p['img_card'] ?: $p['img_front']) ?>" alt=""></td>
        <td data-label="<?= e(__('Название')) ?>"><strong><?= e($p['full_title']) ?></strong><br><span class="muted">/<?= e($p['slug']) ?></span></td>
        <td data-label="<?= e(__('Категория')) ?>"><?= e(product_categories()[$p['category']] ?? $p['category']) ?></td>
        <td data-label="<?= e(__('Порядок')) ?>"><?= (int) $p['sort_order'] ?></td>
        <td data-label="<?= e(__('Статус')) ?>"><span class="pill <?= $p['is_active'] ? 'pill-ok' : 'pill-muted' ?>"><?= e($p['is_active'] ? __('На сайте') : __('Скрыт')) ?></span></td>
        <td class="row-actions-cell"><div class="row-actions">
          <a class="btn btn-light btn-sm" href="<?= e(admin_url('product_edit', ['id' => $p['id']])) ?>"><?= e(__('Изменить')) ?></a>
          <?php if ($p['is_active']): ?><a class="btn btn-light btn-sm" href="/<?= e($p['slug']) ?>" target="_blank" rel="noopener"><?= e(__('Открыть')) ?></a><?php endif; ?>
          <form method="post" action="<?= e(admin_url('product_toggle')) ?>"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $p['id'] ?>"><button class="btn btn-light btn-sm" type="submit"><?= e($p['is_active'] ? __('Скрыть') : __('Показать')) ?></button></form>
          <form method="post" action="<?= e(admin_url('product_delete')) ?>" data-confirm="<?= e(__('Удалить товар «{name}»? Это действие нельзя отменить.', ['{name}' => $p['full_title']])) ?>"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $p['id'] ?>"><button class="btn btn-danger btn-sm" type="submit"><?= e(__('Удалить')) ?></button></form>
        </div></td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$products): ?><tr><td colspan="6" class="muted"><?= e(__('Товаров нет.')) ?></td></tr><?php endif; ?>
    </tbody>
  </table></div>
</div>
