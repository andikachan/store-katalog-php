<?php
require_once __DIR__ . '/includes/auth.php';
require_admin();
require_once ROOT_PATH . '/app/models/Product.php';
require_once ROOT_PATH . '/app/models/Category.php';
require_once ROOT_PATH . '/app/models/Order.php';

$productModel = new Product($db);
$categoryModel = new Category($db);
$orderModel = new Order($db);

$totalProducts = $productModel->count();
$totalCategories = $categoryModel->count();
$totalOrders = $orderModel->count();
$totalSales = $orderModel->totalSales();
$recentOrders = $orderModel->all(null, 6, 0);

$pageTitle = 'Dashboard';
include __DIR__ . '/includes/layout-header.php';
?>

<div class="page-head"><h1>Dashboard</h1></div>

<div class="stat-grid">
  <div class="stat-card"><div class="label">Total Produk</div><div class="value"><?= $totalProducts ?></div></div>
  <div class="stat-card"><div class="label">Total Kategori</div><div class="value"><?= $totalCategories ?></div></div>
  <div class="stat-card"><div class="label">Total Order</div><div class="value"><?= $totalOrders ?></div></div>
  <div class="stat-card"><div class="label">Total Penjualan</div><div class="value"><?= rupiah($totalSales) ?></div></div>
</div>

<div class="card">
  <h3 style="margin-top:0;">Pesanan Terbaru</h3>
  <table class="admin-table">
    <thead><tr><th>Kode</th><th>Pelanggan</th><th>Total</th><th>Status</th><th>Tanggal</th></tr></thead>
    <tbody>
      <?php foreach ($recentOrders as $o): ?>
      <tr>
        <td><a href="/admin/order-detail.php?id=<?= $o['id'] ?>"><?= e($o['order_code']) ?></a></td>
        <td><?= e($o['customer_name']) ?></td>
        <td><?= rupiah($o['total']) ?></td>
        <td><span class="badge badge-<?= strtolower($o['status']) === 'baru' ? 'new' : (strtolower($o['status']) === 'diproses' ? 'process' : (strtolower($o['status']) === 'dikirim' ? 'shipped' : (strtolower($o['status']) === 'selesai' ? 'done' : 'cancel'))) ?>"><?= e($o['status']) ?></span></td>
        <td><?= date('d M Y', strtotime($o['created_at'])) ?></td>
      </tr>
      <?php endforeach; ?>
      <?php if (!$recentOrders): ?><tr><td colspan="5">Belum ada pesanan.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>

<?php include __DIR__ . '/includes/layout-footer.php'; ?>
