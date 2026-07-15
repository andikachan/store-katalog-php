<?php
require_once __DIR__ . '/includes/auth.php';
require_admin();
require_once ROOT_PATH . '/app/models/Order.php';

$orderModel = new Order($db);
$statusFilter = $_GET['status'] ?? '';
$orders = $orderModel->all($statusFilter ?: null, 100, 0);

$pageTitle = 'Pesanan';
include __DIR__ . '/includes/layout-header.php';
?>
<div class="page-head"><h1>Pesanan</h1></div>

<div style="margin-bottom:20px;">
  <a href="/admin/orders.php" class="btn btn-sm <?= $statusFilter === '' ? 'btn-primary' : '' ?>">Semua</a>
  <?php foreach (['Baru','Diproses','Dikirim','Selesai','Cancel'] as $s): ?>
    <a href="/admin/orders.php?status=<?= urlencode($s) ?>" class="btn btn-sm <?= $statusFilter === $s ? 'btn-primary' : '' ?>"><?= $s ?></a>
  <?php endforeach; ?>
</div>

<table class="admin-table">
  <thead><tr><th>Kode</th><th>Pelanggan</th><th>WhatsApp</th><th>Total</th><th>Status</th><th>Tanggal</th><th></th></tr></thead>
  <tbody>
    <?php foreach ($orders as $o): ?>
    <tr>
      <td><?= e($o['order_code']) ?></td>
      <td><?= e($o['customer_name']) ?></td>
      <td><?= e($o['whatsapp']) ?></td>
      <td><?= rupiah($o['total']) ?></td>
      <td><?= e($o['status']) ?></td>
      <td><?= date('d M Y H:i', strtotime($o['created_at'])) ?></td>
      <td><a href="/admin/order-detail.php?id=<?= $o['id'] ?>" class="btn btn-sm">Detail</a></td>
    </tr>
    <?php endforeach; ?>
    <?php if (!$orders): ?><tr><td colspan="7">Tidak ada pesanan.</td></tr><?php endif; ?>
  </tbody>
</table>
<?php include __DIR__ . '/includes/layout-footer.php'; ?>
