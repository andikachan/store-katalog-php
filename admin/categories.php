<?php
require_once __DIR__ . '/includes/auth.php';
require_admin();
require_once ROOT_PATH . '/app/models/Category.php';

$categoryModel = new Category($db);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    if (csrf_verify()) {
        $categoryModel->delete((int)$_POST['id']);
        flash_set('success', 'Kategori berhasil dihapus.');
    }
    redirect('/admin/categories.php');
}

$categories = $categoryModel->withCounts();
$pageTitle = 'Kategori';
include __DIR__ . '/includes/layout-header.php';
?>

<div class="page-head">
  <h1>Kategori</h1>
  <a href="/admin/category-form.php" class="btn btn-primary">+ Tambah Kategori</a>
</div>

<table class="admin-table">
  <thead><tr><th>Gambar</th><th>Nama</th><th>Slug</th><th>Jumlah Produk</th><th></th></tr></thead>
  <tbody>
    <?php foreach ($categories as $c): ?>
    <tr>
      <td><?php if ($c['image']): ?><img src="<?= e(UPLOAD_URL.'/categories/'.$c['image']) ?>" alt=""><?php endif; ?></td>
      <td><?= e($c['name']) ?></td>
      <td><?= e($c['slug']) ?></td>
      <td><?= (int)$c['product_count'] ?></td>
      <td>
        <a href="/admin/category-form.php?id=<?= $c['id'] ?>" class="btn btn-sm">Edit</a>
        <form method="POST" style="display:inline;" onsubmit="return confirm('Hapus kategori ini?');">
          <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
          <input type="hidden" name="action" value="delete">
          <input type="hidden" name="id" value="<?= $c['id'] ?>">
          <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?php include __DIR__ . '/includes/layout-footer.php'; ?>
