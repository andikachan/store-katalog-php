<?php
require_once __DIR__ . '/includes/auth.php';
require_admin();
require_once ROOT_PATH . '/app/models/Category.php';

$categoryModel = new Category($db);
$categoryId = isset($_GET['id']) ? (int)$_GET['id'] : null;
$category = $categoryId ? $categoryModel->find($categoryId) : null;
$isEdit = (bool)$category;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) {
        $errors[] = 'Sesi kedaluwarsa, silakan coba lagi.';
    } else {
        $name = clean($_POST['name'] ?? '');
        $description = clean($_POST['description'] ?? '');
        if ($name === '') {
            $errors[] = 'Nama kategori wajib diisi.';
        }
        if (!$errors) {
            $slug = unique_slug($db, 'categories', slugify($name), $categoryId);
            $image = $category['image'] ?? null;
            if (!empty($_FILES['image']['name'])) {
                try {
                    $image = handle_image_upload($_FILES['image'], UPLOAD_PATH . '/categories');
                } catch (Throwable $e) {
                    $errors[] = $e->getMessage();
                }
            }
            if (!$errors) {
                $data = ['name' => $name, 'slug' => $slug, 'image' => $image, 'description' => $description];
                if ($isEdit) {
                    $categoryModel->update($categoryId, $data);
                } else {
                    $categoryModel->create($data);
                }
                flash_set('success', $isEdit ? 'Kategori berhasil diperbarui.' : 'Kategori berhasil ditambahkan.');
                redirect('/admin/categories.php');
            }
        }
    }
}

$pageTitle = $isEdit ? 'Edit Kategori' : 'Tambah Kategori';
include __DIR__ . '/includes/layout-header.php';
?>
<div class="page-head"><h1><?= e($pageTitle) ?></h1></div>
<?php foreach ($errors as $err): ?><div class="admin-alert admin-alert-error"><?= e($err) ?></div><?php endforeach; ?>

<form method="POST" enctype="multipart/form-data">
  <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
  <div class="card">
    <div class="form-field">
      <label>Nama Kategori</label>
      <input type="text" name="name" required value="<?= e($category['name'] ?? '') ?>">
    </div>
    <div class="form-field">
      <label>Deskripsi</label>
      <textarea name="description" rows="3"><?= e($category['description'] ?? '') ?></textarea>
    </div>
    <?php if ($isEdit && !empty($category['image'])): ?>
      <img src="<?= e(UPLOAD_URL.'/categories/'.$category['image']) ?>" style="width:120px;border-radius:6px;margin-bottom:12px;">
    <?php endif; ?>
    <div class="form-field">
      <label>Gambar Kategori</label>
      <input type="file" name="image" accept="image/jpeg,image/png,image/webp">
    </div>
  </div>
  <div class="form-actions">
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="/admin/categories.php" class="btn">Batal</a>
  </div>
</form>
<?php include __DIR__ . '/includes/layout-footer.php'; ?>
