<?php
require_once __DIR__ . '/includes/auth.php';
require_admin();
require_once ROOT_PATH . '/app/models/Banner.php';

$bannerModel = new Banner($db);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    if (csrf_verify()) {
        $bannerModel->delete((int)$_POST['id']);
        flash_set('success', 'Banner berhasil dihapus.');
    }
    redirect('/admin/banners.php');
}

$banners = $bannerModel->all();
$pageTitle = 'Banner';
include __DIR__ . '/includes/layout-header.php';
?>
<div class="page-head">
  <h1>Banner</h1>
  <a href="/admin/banner-form.php" class="btn btn-primary">+ Tambah Banner</a>
</div>

<table class="admin-table">
  <thead><tr><th>Gambar</th><th>Tipe</th><th>Judul</th><th>Urutan</th><th>Status</th><th></th></tr></thead>
  <tbody>
    <?php foreach ($banners as $b): ?>
    <tr>
      <td><img src="<?= e(UPLOAD_URL.'/banners/'.$b['image']) ?>" alt=""></td>
      <td><?= e(ucfirst($b['type'])) ?></td>
      <td><?= e($b['title']) ?></td>
      <td><?= (int)$b['sort_order'] ?></td>
      <td><?= $b['is_active'] ? 'Aktif' : 'Nonaktif' ?></td>
      <td>
        <a href="/admin/banner-form.php?id=<?= $b['id'] ?>" class="btn btn-sm">Edit</a>
        <form method="POST" style="display:inline;" onsubmit="return confirm('Hapus banner ini?');">
          <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
          <input type="hidden" name="action" value="delete">
          <input type="hidden" name="id" value="<?= $b['id'] ?>">
          <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
    <?php if (!$banners): ?><tr><td colspan="6">Belum ada banner.</td></tr><?php endif; ?>
  </tbody>
</table>
<?php include __DIR__ . '/includes/layout-footer.php'; ?>
