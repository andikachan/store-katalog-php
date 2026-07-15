<?php
require_once __DIR__ . '/../../app/models/Product.php';

$productModel = new Product($db);
$slug = $_GET['slug'] ?? '';
$product = $productModel->findBySlug($slug);

if (!$product) {
    http_response_code(404);
    include __DIR__ . '/404.php';
    exit;
}

$finalPrice = final_price($product['price'], $product['discount']);
$hasDiscount = (float)$product['discount'] > 0;
$mainImage = $product['images'][0]['image'] ?? null;
$mainImageUrl = $mainImage ? UPLOAD_URL . '/products/' . $mainImage : '/assets/images/placeholder.jpg';

$pageTitle = $product['meta_title'] ?: ($product['name'] . ' — ' . setting('site_name'));
$pageDescription = $product['meta_description'] ?: mb_substr(strip_tags($product['description']), 0, 155);
$canonicalPath = '/produk/' . $product['slug'];

$schema = [
    '@context' => 'https://schema.org/',
    '@type' => 'Product',
    'name' => $product['name'],
    'image' => array_map(fn($img) => UPLOAD_URL . '/products/' . $img['image'], $product['images']),
    'description' => strip_tags($product['description']),
    'sku' => (string)$product['id'],
    'brand' => ['@type' => 'Brand', 'name' => setting('site_name')],
    'offers' => [
        '@type' => 'Offer',
        'url' => BASE_URL . '/produk/' . $product['slug'],
        'priceCurrency' => 'IDR',
        'price' => (string)$finalPrice,
        'availability' => $product['stock'] > 0 ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
    ],
];
$schemaJsonLd = json_encode($schema, JSON_UNESCAPED_SLASHES);

include __DIR__ . '/partials/header.php';
?>

<div class="container">
  <div class="breadcrumb">
    <a href="/">Beranda</a> / <a href="/kategori/<?= e($product['category_slug']) ?>"><?= e($product['category_name']) ?></a> / <?= e($product['name']) ?>
  </div>
</div>

<section class="section" style="padding-top:0;">
  <div class="container pd-layout">
    <div class="pd-gallery">
      <div class="pd-gallery-main"><img src="<?= e($mainImageUrl) ?>" alt="<?= e($product['name']) ?>"></div>
      <?php if (count($product['images']) > 1): ?>
      <div class="pd-thumbs">
        <?php foreach ($product['images'] as $i => $img): ?>
          <img src="<?= e(UPLOAD_URL . '/products/' . $img['image']) ?>" class="<?= $i === 0 ? 'active' : '' ?>" alt="<?= e($product['name']) ?> <?= $i+1 ?>">
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>

    <div class="pd-info">
      <div class="p-cat"><?= e($product['category_name']) ?></div>
      <h1><?= e($product['name']) ?></h1>
      <div class="pd-price">
        <span class="price-now"><?= rupiah($finalPrice) ?></span>
        <?php if ($hasDiscount): ?><span class="price-old"><?= rupiah($product['price']) ?></span><?php endif; ?>
        <?php if (!empty($product['size_chart'])): ?><span class="size-chart-link" onclick="document.getElementById('size-chart-modal').style.display='flex'">Panduan Ukuran</span><?php endif; ?>
      </div>
      <p class="pd-desc"><?= nl2br(e($product['description'])) ?></p>

      <form id="add-to-cart-form">
        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
        <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
        <input type="hidden" id="selected_size" name="size" value="<?= $product['sizes'][0]['size'] ?? '' ?>">
        <input type="hidden" id="selected_color" name="color" value="<?= $product['colors'][0]['color_name'] ?? '' ?>">

        <?php if ($product['sizes']): ?>
        <div class="pd-select-group">
          <label>Ukuran</label>
          <div class="swatches">
            <?php foreach ($product['sizes'] as $i => $s): ?>
              <div class="swatch-size <?= $i === 0 ? 'active' : '' ?>" data-size="<?= e($s['size']) ?>"><?= e($s['size']) ?></div>
            <?php endforeach; ?>
          </div>
        </div>
        <?php endif; ?>

        <?php if ($product['colors']): ?>
        <div class="pd-select-group">
          <label>Warna</label>
          <div class="swatches">
            <?php foreach ($product['colors'] as $i => $c): ?>
              <div class="swatch-color <?= $i === 0 ? 'active' : '' ?>" data-color="<?= e($c['color_name']) ?>" title="<?= e($c['color_name']) ?>" style="background:<?= e($c['color_hex'] ?: '#ccc') ?>"></div>
            <?php endforeach; ?>
          </div>
        </div>
        <?php endif; ?>

        <div class="qty-selector">
          <button type="button" class="qty-minus">&minus;</button>
          <input type="text" name="qty" value="1" readonly>
          <button type="button" class="qty-plus">&plus;</button>
        </div>

        <div class="pd-actions">
          <button type="submit" class="btn btn-dark" <?= $product['stock'] <= 0 ? 'disabled' : '' ?>>
            <?= $product['stock'] > 0 ? 'Tambah ke Keranjang' : 'Stok Habis' ?>
          </button>
        </div>
      </form>

      <div class="pd-meta">
        Stok tersedia: <?= (int)$product['stock'] ?> &middot; Kategori: <?= e($product['category_name']) ?>
      </div>
    </div>
  </div>

  <?php if (!empty($product['related'])): ?>
  <div class="container" style="margin-top:90px;">
    <div class="section-head"><h2>Produk Terkait</h2></div>
    <div class="product-grid">
      <?php foreach ($product['related'] as $p): include __DIR__ . '/partials/product-card.php'; endforeach; ?>
    </div>
  </div>
  <?php endif; ?>
</section>

<?php if (!empty($product['size_chart'])): ?>
<div id="size-chart-modal" style="display:none; position:fixed; inset:0; background:rgba(10,10,10,.6); z-index:200; align-items:center; justify-content:center;" onclick="if(event.target===this) this.style.display='none'">
  <div style="background:var(--paper); padding:40px; max-width:520px; width:90%;">
    <h3 style="margin-bottom:20px;">Panduan Ukuran</h3>
    <div><?= $product['size_chart'] /* trusted admin-entered HTML */ ?></div>
    <button class="btn btn-outline" style="margin-top:20px;" onclick="document.getElementById('size-chart-modal').style.display='none'">Tutup</button>
  </div>
</div>
<?php endif; ?>

<?php include __DIR__ . '/partials/footer.php'; ?>
