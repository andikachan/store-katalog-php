<?php
$pageTitle = 'Kontak — ' . setting('site_name');
$canonicalPath = '/kontak';
include __DIR__ . '/partials/header.php';
?>
<div class="container"><div class="breadcrumb"><a href="/">Beranda</a> / Kontak</div></div>
<section class="section" style="padding-top:0;">
  <div class="container" style="max-width:640px;">
    <span class="eyebrow">Hubungi Kami</span>
    <h1 style="margin-top:14px; font-size:2.2rem;">Kami Siap Membantu</h1>
    <div style="margin-top:30px; display:grid; gap:16px;">
      <div><strong>Alamat</strong><br><span style="color:var(--mid);"><?= e(setting('address')) ?></span></div>
      <div><strong>WhatsApp</strong><br><a href="https://wa.me/<?= e(setting('whatsapp')) ?>" style="color:var(--mid);"><?= e(setting('whatsapp')) ?></a></div>
      <div><strong>Email</strong><br><a href="mailto:<?= e(setting('email')) ?>" style="color:var(--mid);"><?= e(setting('email')) ?></a></div>
    </div>
  </div>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>
