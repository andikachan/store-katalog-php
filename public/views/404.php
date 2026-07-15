<?php
$pageTitle = 'Halaman Tidak Ditemukan — ' . setting('site_name');
$canonicalPath = $_SERVER['REQUEST_URI'] ?? '/404';
include __DIR__ . '/partials/header.php';
?>
<section class="section">
  <div class="container empty-state">
    <span class="eyebrow">404</span>
    <h1 style="margin-top:14px;">Halaman yang Anda cari tidak ditemukan.</h1>
    <div style="margin-top:30px;"><a href="/" class="btn btn-dark">Kembali ke Beranda &rarr;</a></div>
  </div>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>
