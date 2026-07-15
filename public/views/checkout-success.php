<?php
require_once __DIR__ . '/../../app/models/Order.php';

$orderModel = new Order($db);
$orderId = (int)($_GET['order'] ?? 0);
$order = $orderModel->find($orderId);

if (!$order) {
    http_response_code(404);
    include __DIR__ . '/404.php';
    exit;
}

// Build the pre-filled WhatsApp message
$lines = [];
$lines[] = "*Pesanan Baru — " . $order['order_code'] . "*";
$lines[] = "";
foreach ($order['items'] as $item) {
    $lines[] = "- " . $item['product_name']
        . ($item['size'] ? " | Ukuran: " . $item['size'] : '')
        . ($item['color'] ? " | Warna: " . $item['color'] : '')
        . " x" . $item['quantity']
        . " (" . rupiah($item['price']) . ")";
}
$lines[] = "";
$lines[] = "Total: " . rupiah($order['total']);
$lines[] = "";
$lines[] = "Nama: " . $order['customer_name'];
$lines[] = "WhatsApp: " . $order['whatsapp'];
$lines[] = "Email: " . $order['email'];
$lines[] = "Alamat: " . $order['address'];
if (!empty($order['notes'])) $lines[] = "Catatan: " . $order['notes'];

$waMessage = implode("\n", $lines);
$waNumber = setting('whatsapp');
$waLink = 'https://wa.me/' . $waNumber . '?text=' . rawurlencode($waMessage);

$pageTitle = 'Pesanan Berhasil — ' . setting('site_name');
$canonicalPath = '/checkout/selesai';
include __DIR__ . '/partials/header.php';
?>

<section class="section">
  <div class="container" style="max-width:640px; text-align:center;">
    <span class="eyebrow">Pesanan Diterima</span>
    <h1 style="margin-top:14px;">Terima kasih, <?= e($order['customer_name']) ?>!</h1>
    <p style="color:var(--mid); margin-top:14px;">
      Nomor pesanan Anda adalah <strong><?= e($order['order_code']) ?></strong>. Kami telah mengirimkan detail pesanan ke email Anda.
      Untuk mempercepat proses, silakan konfirmasi pesanan melalui WhatsApp.
    </p>
    <div style="margin-top:34px; display:flex; gap:14px; justify-content:center; flex-wrap:wrap;">
      <a href="<?= e($waLink) ?>" target="_blank" rel="noopener" class="btn btn-dark">Pesan melalui WhatsApp &rarr;</a>
      <a href="/produk" class="btn btn-outline">Lanjut Belanja</a>
    </div>

    <div class="order-summary-box" style="margin-top:50px; text-align:left;">
      <?php foreach ($order['items'] as $item): ?>
        <div class="order-line">
          <span><?= e($item['product_name']) ?> <?= $item['size'] ? '('.e($item['size']).')' : '' ?> &times; <?= (int)$item['quantity'] ?></span>
          <span><?= rupiah($item['price'] * $item['quantity']) ?></span>
        </div>
      <?php endforeach; ?>
      <div class="order-line" style="border-bottom:none; font-family:'JetBrains Mono',monospace; font-size:1.05rem;">
        <span>Total</span><span><?= rupiah($order['total']) ?></span>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>
