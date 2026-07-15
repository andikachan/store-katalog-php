<?php
require_once __DIR__ . '/../../app/core/Cart.php';

$items = Cart::items();
$total = Cart::total();

if (empty($items)) {
    redirect('/keranjang');
}

$pageTitle = 'Checkout — ' . setting('site_name');
$canonicalPath = '/checkout';
include __DIR__ . '/partials/header.php';
?>

<div class="container">
  <div class="breadcrumb"><a href="/">Beranda</a> / <a href="/keranjang">Keranjang</a> / Checkout</div>
</div>

<section class="section" style="padding-top:0;">
  <div class="container checkout-layout">
    <div>
      <h2 style="margin-bottom:30px;">Data Pemesan</h2>

      <?php if ($err = flash_get('checkout_error')): ?><div class="alert alert-error"><?= e($err) ?></div><?php endif; ?>

      <form method="POST" action="/checkout/proses" id="checkout-form">
        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
        <div class="form-group">
          <label>Nama Lengkap</label>
          <input type="text" name="customer_name" required value="<?= e($_SESSION['checkout_data']['customer_name'] ?? '') ?>">
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Nomor WhatsApp</label>
            <input type="text" name="whatsapp" placeholder="628xxxxxxxxxx" required value="<?= e($_SESSION['checkout_data']['whatsapp'] ?? '') ?>">
          </div>
          <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required value="<?= e($_SESSION['checkout_data']['email'] ?? '') ?>">
          </div>
        </div>
        <div class="form-group">
          <label>Alamat Pengiriman</label>
          <textarea name="address" rows="3" required><?= e($_SESSION['checkout_data']['address'] ?? '') ?></textarea>
        </div>
        <div class="form-group">
          <label>Catatan (opsional)</label>
          <textarea name="notes" rows="2"><?= e($_SESSION['checkout_data']['notes'] ?? '') ?></textarea>
        </div>
        <button type="submit" class="btn btn-dark btn-block">Buat Pesanan &rarr;</button>
      </form>
    </div>

    <div class="order-summary-box">
      <h3 style="margin-bottom:20px;">Ringkasan Pesanan</h3>
      <?php foreach ($items as $item): ?>
        <div class="order-line">
          <span><?= e($item['name']) ?> <?= $item['size'] ? '('.e($item['size']).')' : '' ?> &times; <?= (int)$item['qty'] ?></span>
          <span><?= rupiah($item['price'] * $item['qty']) ?></span>
        </div>
      <?php endforeach; ?>
      <div class="order-line" style="font-family:'JetBrains Mono',monospace; font-size:1.05rem; border-bottom:none; margin-top:10px;">
        <span>Total</span><span><?= rupiah($total) ?></span>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>
