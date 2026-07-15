<?php
$pageTitle = 'Tentang Kami — ' . setting('site_name');
$pageDescription = 'Kenali lebih dekat ' . setting('site_name') . ', brand fashion premium dengan desain minimalis.';
$canonicalPath = '/tentang-kami';
include __DIR__ . '/partials/header.php';
?>
<div class="container"><div class="breadcrumb"><a href="/">Beranda</a> / Tentang Kami</div></div>
<section class="section" style="padding-top:0;">
  <div class="container" style="max-width:760px;">
    <span class="eyebrow">Cerita Kami</span>
    <h1 style="margin-top:14px; font-size:2.4rem;">Fashion yang Dibuat untuk Bertahan</h1>
    <p style="margin-top:24px; color:var(--mid); line-height:1.8;">
      <?= e(setting('site_name')) ?> lahir dari kepercayaan bahwa gaya yang baik tidak butuh keramaian —
      cukup dengan potongan yang tepat, material berkualitas, dan desain yang tak lekang oleh waktu.
      Setiap produk dalam katalog kami dipilih dengan standar yang sama: rapi, fungsional, dan elegan.
    </p>
    <p style="margin-top:18px; color:var(--mid); line-height:1.8;">
      Kami percaya lemari pakaian terbaik bukan yang paling penuh, tapi yang paling dipikirkan.
    </p>
  </div>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>
