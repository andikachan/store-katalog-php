<?php
require_once __DIR__ . '/../../app/core/Cart.php';

$items = Cart::items();
$total = Cart::total();

$pageTitle = 'Keranjang Belanja — ' . setting('site_name');
$canonicalPath = '/keranjang';
include __DIR__ . '/partials/header.php';
?>
<script>window.CSRF_TOKEN = "<?= csrf_token() ?>";</script>

<div class="container">
  <div class="breadcrumb"><a href="/">Beranda</a> / Keranjang</div>
</div>

<section class="section" style="padding-top:0;">
  <div class="container">
    <?php if (empty($items)): ?>
      <div class="empty-state">
        <span class="eyebrow">Keranjang kosong</span>
        <h3>Belum ada produk di keranjang Anda.</h3>
        <div style="margin-top:26px;"><a href="/produk" class="btn btn-dark">Mulai Belanja &rarr;</a></div>
      </div>
    <?php else: ?>
      <div class="checkout-layout">
        <div>
          <table class="cart-table">
            <thead><tr><th></th><th>Produk</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th><th></th></tr></thead>
            <tbody>
              <?php foreach ($items as $key => $item): ?>
              <tr>
                <td><img class="cart-item-media" src="<?= $item['image'] ? e(UPLOAD_URL.'/products/'.$item['image']) : '/assets/images/placeholder.jpg' ?>" alt="<?= e($item['name']) ?>"></td>
                <td>
                  <div class="cart-item-name"><?= e($item['name']) ?></div>
                  <div class="cart-item-opts"><?= $item['size'] ? 'Ukuran: '.e($item['size']) : '' ?> <?= $item['color'] ? '&middot; Warna: '.e($item['color']) : '' ?></div>
                </td>
                <td><?= rupiah($item['price']) ?></td>
                <td>
                  <div class="qty-selector">
                    <button type="button" class="qty-minus">&minus;</button>
                    <input type="text" class="cart-qty-input" data-key="<?= e($key) ?>" value="<?= (int)$item['qty'] ?>">
                    <button type="button" class="qty-plus">&plus;</button>
                  </div>
                </td>
                <td><?= rupiah($item['price'] * $item['qty']) ?></td>
                <td><button type="button" class="cart-remove-btn btn btn-outline" data-key="<?= e($key) ?>" style="padding:8px 14px;">Hapus</button></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <div class="cart-summary">
          <div class="summary-row"><span>Subtotal</span><span><?= rupiah($total) ?></span></div>
          <div class="summary-row" style="color:var(--mid); font-size:.82rem;">Ongkos kirim dihitung saat konfirmasi via WhatsApp</div>
          <div class="summary-row summary-total"><span>Total</span><span><?= rupiah($total) ?></span></div>
          <a href="/checkout" class="btn btn-dark btn-block" style="margin-top:22px;">Lanjut ke Checkout &rarr;</a>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>
