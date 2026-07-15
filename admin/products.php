<?php
require_once __DIR__ . '/includes/auth.php';
require_admin();
require_once ROOT_PATH . '/app/models/Product.php';

$productModel = new Product($db);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    if (csrf_verify()) {
        $productModel->delete((int)$_POST['id']);
        flash_set('success', 'Produk berhasil dihapus.');
    }
    redirect('/admin/products.php');
}

$products = $productModel->all(200, 0);

$pageTitle = 'Produk';
include __DIR__ . '/includes/layout-header.php';
?>

<div class="page-head">
  <h1>Produk</h1>
  <a href="/admin/product-form.php" class="btn btn-primary">+ Tambah Produk</a>
</div>

<table class="admin-table">
  <thead><tr><th>Gambar</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Diskon</th><th>Stok</th><th>Status</th><th></th></tr></thead>
  <tbody>
    <?php foreach ($products as $p):
        $images = $productModel->getImages($p['id']);
        $thumb = $images[0]['image'] ?? null;
    ?>
    <tr>
      <td><?php if ($thumb): ?><img src="<?= e(UPLOAD_URL.'/products/'.$thumb) ?>" alt=""><?php endif; ?></td>
      <td><?= e($p['name']) ?></td>
      <td><?= e($p['category_name'] ?? '-') ?></td>
      <td><?= rupiah($p['price']) ?></td>
      <td><?= (float)$p['discount'] ?>%</td>
      <td><?= (int)$p['stock'] ?></td>
      <td><?= e($p['status']) ?></td>
      <td>
        <a href="/admin/product-form.php?id=<?= $p['id'] ?>" class="btn btn-sm">Edit</a>
        <form method="POST" style="display:inline;" onsubmit="return confirm('Hapus produk ini?');">
          <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
          <input type="hidden" name="action" value="delete">
          <input type="hidden" name="id" value="<?= $p['id'] ?>">
          <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
    <?php if (!$products): ?><tr><td colspan="8">Belum ada produk.</td></tr><?php endif; ?>
  </tbody>
</table>

<?php include __DIR__ . '/includes/layout-footer.php'; ?>
