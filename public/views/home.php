<?php
require_once __DIR__ . '/../../app/models/Product.php';
require_once __DIR__ . '/../../app/models/Category.php';
require_once __DIR__ . '/../../app/models/Banner.php';

$productModel = new Product($db);
$categoryModel = new Category($db);
$bannerModel = new Banner($db);

$heroBanners = $bannerModel->active('hero');
$promoBanners = $bannerModel->active('promo');
$featured = $productModel->featured(8);
$newest = $productModel->newest(8);
$popular = $productModel->popular(8);
$categories = $categoryModel->withCounts();

$pageTitle = setting('meta_title');
$pageDescription = setting('meta_description');
$canonicalPath = '/';
include __DIR__ . '/partials/header.php';
?>

<section class="hero">
  <div class="hero-media" style="background-image:url('<?= $heroBanners ? e(UPLOAD_URL.'/banners/'.$heroBanners[0]['image']) : '/assets/images/hero-default.jpg' ?>')"></div>
  <div class="container hero-content">
    <span class="eyebrow">Koleksi Musim Ini</span>
    <h1><?= $heroBanners ? e($heroBanners[0]['title']) : 'Fashion Berkelas, Desain Tanpa Waktu' ?></h1>
    <p><?= $heroBanners ? e($heroBanners[0]['subtitle']) : 'Jelajahi koleksi baju, sepatu, tas, dan aksesoris pilihan dengan kualitas premium.' ?></p>
    <div class="hero-cta"><a href="/produk" class="btn btn-light">Belanja Sekarang &rarr;</a></div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <h2>Kategori</h2>
      <a href="/produk" class="view-all">Lihat Semua &rarr;</a>
    </div>
    <div class="category-strip">
      <?php foreach ($categories as $c): ?>
        <a href="/kategori/<?= e($c['slug']) ?>" class="category-card" style="background-image:url('<?= $c['image'] ? e(UPLOAD_URL.'/categories/'.$c['image']) : '/assets/images/category-default.jpg' ?>')">
          <span><?= e($c['name']) ?> (<?= (int)$c['product_count'] ?>)</span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php if ($featured): ?>
<section class="section" style="padding-top:0;">
  <div class="container">
    <div class="section-head">
      <h2>Produk Unggulan</h2>
      <a href="/produk" class="view-all">Lihat Semua &rarr;</a>
    </div>
    <div class="product-grid">
      <?php foreach ($featured as $p): include __DIR__ . '/partials/product-card.php'; endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ($promoBanners): ?>
<section class="promo-banner" style="background-image:url('<?= e(UPLOAD_URL.'/banners/'.$promoBanners[0]['image']) ?>')">
  <div class="container promo-content">
    <span class="eyebrow" style="color:rgba(250,250,248,.75)">Promo</span>
    <h2><?= e($promoBanners[0]['title']) ?></h2>
    <?php if ($promoBanners[0]['link']): ?><a href="<?= e($promoBanners[0]['link']) ?>" class="btn btn-light" style="margin-top:24px;">Lihat Promo &rarr;</a><?php endif; ?>
  </div>
</section>
<?php endif; ?>

<?php if ($newest): ?>
<section class="section">
  <div class="container">
    <div class="section-head">
      <h2>Produk Terbaru</h2>
      <a href="/produk?sort=newest" class="view-all">Lihat Semua &rarr;</a>
    </div>
    <div class="product-grid">
      <?php foreach ($newest as $p): include __DIR__ . '/partials/product-card.php'; endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ($popular): ?>
<section class="section" style="padding-top:0;">
  <div class="container">
    <div class="section-head">
      <h2>Paling Diminati</h2>
      <a href="/produk" class="view-all">Lihat Semua &rarr;</a>
    </div>
    <div class="product-grid">
      <?php foreach ($popular as $p): include __DIR__ . '/partials/product-card.php'; endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="newsletter">
  <div class="container">
    <span class="eyebrow" style="color:rgba(250,250,248,.6)">Berlangganan</span>
    <h2>Jangan Lewatkan Koleksi Terbaru</h2>
    <p>Dapatkan info produk baru dan promo eksklusif langsung ke email Anda.</p>
    <form onsubmit="event.preventDefault(); this.querySelector('button').textContent='Terima kasih!';">
      <input type="email" placeholder="Alamat email Anda" required>
      <button type="submit">Daftar &rarr;</button>
    </form>
  </div>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>
