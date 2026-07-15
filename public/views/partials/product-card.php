<?php
/** Expects $p (product row with thumbnail, category_name, price, discount, slug) */
$thumb = $p['thumbnail'] ? UPLOAD_URL . '/products/' . $p['thumbnail'] : '/assets/images/placeholder.jpg';
$hasDiscount = (float)($p['discount'] ?? 0) > 0;
$finalPrice = final_price($p['price'], $p['discount'] ?? 0);
?>
<div class="product-card">
  <a href="/produk/<?= e($p['slug']) ?>">
    <div class="product-media">
      <span class="swing-tag"><?= e($p['category_name'] ?? '') ?></span>
      <?php if ($hasDiscount): ?><span class="badge-sale">-<?= (int)$p['discount'] ?>%</span><?php endif; ?>
      <img src="<?= e($thumb) ?>" alt="<?= e($p['name']) ?>" loading="lazy">
    </div>
    <div class="product-info">
      <div class="p-cat"><?= e($p['category_name'] ?? '') ?></div>
      <h3><?= e($p['name']) ?></h3>
      <div class="price-row">
        <span class="price-now"><?= rupiah($finalPrice) ?></span>
        <?php if ($hasDiscount): ?><span class="price-old"><?= rupiah($p['price']) ?></span><?php endif; ?>
      </div>
    </div>
  </a>
</div>
