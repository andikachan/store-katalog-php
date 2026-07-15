<?php
/**
 * Expects (optionally set before include):
 * $pageTitle, $pageDescription, $canonicalPath, $ogImage, $schemaJsonLd
 */
$pageTitle       = $pageTitle ?? setting('meta_title');
$pageDescription = $pageDescription ?? setting('meta_description');
$canonicalPath   = $canonicalPath ?? ($_SERVER['REQUEST_URI'] ?? '/');
$ogImage         = $ogImage ?? setting('og_image');
$cartCount       = class_exists('Cart') ? Cart::count() : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?></title>
<meta name="description" content="<?= e($pageDescription) ?>">
<meta name="keywords" content="<?= e(setting('meta_keywords')) ?>">
<link rel="canonical" href="<?= e(BASE_URL . $canonicalPath) ?>">

<!-- Open Graph -->
<meta property="og:type" content="website">
<meta property="og:title" content="<?= e($pageTitle) ?>">
<meta property="og:description" content="<?= e($pageDescription) ?>">
<meta property="og:url" content="<?= e(BASE_URL . $canonicalPath) ?>">
<?php if ($ogImage): ?><meta property="og:image" content="<?= e(UPLOAD_URL . '/' . $ogImage) ?>"><?php endif; ?>

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($pageTitle) ?>">
<meta name="twitter:description" content="<?= e($pageDescription) ?>">

<?php if (!empty($schemaJsonLd)): ?>
<script type="application/ld+json"><?= $schemaJsonLd ?></script>
<?php endif; ?>

<link rel="icon" href="<?= setting('favicon') ? e(UPLOAD_URL . '/' . setting('favicon')) : '/assets/images/favicon.ico' ?>">
<link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>

<header class="site-header">
  <div class="container header-inner">
    <a href="/" class="logo"><?= e(setting('site_name', 'MONOCHROME')) ?></a>
    <nav class="main-nav">
      <a href="/">Beranda</a>
      <a href="/produk">Katalog</a>
      <a href="/kategori/baju">Baju</a>
      <a href="/kategori/sepatu">Sepatu</a>
      <a href="/kategori/tas">Tas</a>
      <a href="/tentang-kami">Tentang</a>
      <a href="/kontak">Kontak</a>
    </nav>
    <div class="header-icons">
      <a href="/keranjang" class="cart-icon">KERANJANG <span class="cart-count"><?= (int)$cartCount ?></span></a>
      <button class="burger" aria-label="Menu">&#9776;</button>
    </div>
  </div>
</header>
