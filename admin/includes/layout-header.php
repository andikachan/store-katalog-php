<?php
/** Expects $pageTitle to be set before include */
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle ?? 'Admin') ?> — Admin Panel</title>
<link rel="stylesheet" href="/admin/assets/admin.css">
</head>
<body>
<div class="admin-shell">
  <aside class="admin-sidebar">
    <div class="admin-logo">MONOCHROME<span>Admin</span></div>
    <nav>
      <a href="/admin/dashboard.php" class="<?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">Dashboard</a>
      <a href="/admin/products.php" class="<?= in_array($currentPage, ['products.php','product-form.php']) ? 'active' : '' ?>">Produk</a>
      <a href="/admin/categories.php" class="<?= in_array($currentPage, ['categories.php','category-form.php']) ? 'active' : '' ?>">Kategori</a>
      <a href="/admin/banners.php" class="<?= in_array($currentPage, ['banners.php','banner-form.php']) ? 'active' : '' ?>">Banner</a>
      <a href="/admin/orders.php" class="<?= in_array($currentPage, ['orders.php','order-detail.php']) ? 'active' : '' ?>">Pesanan</a>
      <a href="/admin/settings.php" class="<?= $currentPage === 'settings.php' ? 'active' : '' ?>">Pengaturan &amp; SEO</a>
    </nav>
    <a href="/admin/logout.php" class="admin-logout">Keluar</a>
  </aside>
  <main class="admin-main">
    <?php if ($msg = flash_get('success')): ?><div class="admin-alert admin-alert-success"><?= e($msg) ?></div><?php endif; ?>
    <?php if ($msg = flash_get('error')): ?><div class="admin-alert admin-alert-error"><?= e($msg) ?></div><?php endif; ?>
