<?php
require_once __DIR__ . '/includes/auth.php';
require_admin();
require_once ROOT_PATH . '/app/models/Order.php';

$orderModel = new Order($db);
$orderId = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (csrf_verify()) {
        $orderModel->updateStatus($orderId, $_POST['status'] ?? 'Baru');
        flash_set('success', 'Status pesanan berhasil diperbarui.');
    }
    redirect('/admin/order-detail.php?id=' . $orderId);
}

$order = $orderModel->find($orderId);
if (!$order) {
    flash_set('error', 'Pesanan tidak ditemukan.');
    redirect('/admin/orders.php');
}

$pageTitle = 'Detail Pesanan ' . $order['order_code'];
include __DIR__ . '/includes/layout-header.php';
?>
<div class="page-head"><h1><?= e($pageTitle) ?></h1></div>

<div class="card">
  <div class="form-grid">
    <div><strong>Nama:</strong> <?= e($order['customer_name']) ?></div>
    <div><strong>WhatsApp:</strong> <?= e($order['whatsapp']) ?></div>
    <div><strong>Email:</strong> <?= e($order['email']) ?></div>
    <div><strong>Tanggal:</strong> <?= date('d M Y H:i', strtotime($order['created_at'])) ?></div>
  </div>
  <div style="margin-top:12px;"><strong>Alamat:</strong> <?= e($order['address']) ?></div>
  <?php if ($order['notes']): ?><div style="margin-top:12px;"><strong>Catatan:</strong> <?= e($order['notes']) ?></div><?php endif; ?>
</div>

<div class="card">
  <h3 style="margin-top:0;">Item Pesanan</h3>
  <table class="admin-table">
    <thead><tr><th>Produk</th><th>Ukuran</th><th>Warna</th><th>Qty</th><th>Harga</th><th>Subtotal</th></tr></thead>
    <tbody>
      <?php foreach ($order['items'] as $item): ?>
      <tr>
        <td><?= e($item['product_name']) ?></td>
        <td><?= e($item['size'] ?? '-') ?></td>
        <td><?= e($item['color'] ?? '-') ?></td>
        <td><?= (int)$item['quantity'] ?></td>
        <td><?= rupiah($item['price']) ?></td>
        <td><?= rupiah($item['price'] * $item['quantity']) ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <div style="text-align:right; margin-top:16px; font-size:1.1rem; font-weight:600;">Total: <?= rupiah($order['total']) ?></div>
</div>

<div class="card">
  <h3 style="margin-top:0;">Update Status</h3>
  <form method="POST" style="display:flex; gap:12px; align-items:center;">
    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
    <select name="status">
      <?php foreach (['Baru','Diproses','Dikirim','Selesai','Cancel'] as $s): ?>
        <option value="<?= $s ?>" <?= $order['status'] === $s ? 'selected' : '' ?>><?= $s ?></option>
      <?php endforeach; ?>
    </select>
    <button type="submit" class="btn btn-primary">Simpan Status</button>
  </form>
</div>

<?php include __DIR__ . '/includes/layout-footer.php'; ?>
