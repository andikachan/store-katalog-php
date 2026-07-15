<?php
require_once __DIR__ . '/includes/auth.php';
require_admin();
require_once ROOT_PATH . '/app/models/Banner.php';

$bannerModel = new Banner($db);
$bannerId = isset($_GET['id']) ? (int)$_GET['id'] : null;
$banner = $bannerId ? $bannerModel->find($bannerId) : null;
$isEdit = (bool)$banner;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) {
        $errors[] = 'Sesi kedaluwarsa, silakan coba lagi.';
    } else {
        $type = in_array($_POST['type'] ?? '', ['hero', 'promo', 'brand'], true) ? $_POST['type'] : 'hero';
        $title = clean($_POST['title'] ?? '');
        $subtitle = clean($_POST['subtitle'] ?? '');
        $link = clean($_POST['link'] ?? '');
        $sortOrder = (int)($_POST['sort_order'] ?? 0);
        $isActive = !empty($_POST['is_active']) ? 1 : 0;
        $image = $banner['image'] ?? null;

        if (!empty($_FILES['image']['name'])) {
            try {
                $image = handle_image_upload($_FILES['image'], UPLOAD_PATH . '/banners');
            } catch (Throwable $e) {
                $errors[] = $e->getMessage();
            }
        } elseif (!$isEdit) {
            $errors[] = 'Gambar banner wajib diunggah.';
        }

        if (!$errors) {
            $data = [
                'type' => $type,
                'title' => $title,
                'subtitle' => $subtitle,
                'image' => $image,
                'link' => $link,
                'sort_order' => $sortOrder,
                'is_active' => $isActive,
            ];
            if ($isEdit) {
                $bannerModel->update($bannerId, $data);
            } else {
                $bannerModel->create($data);
            }
            flash_set('success', $isEdit ? 'Banner berhasil diperbarui.' : 'Banner berhasil ditambahkan.');
            redirect('/admin/banners.php');
        }
    }
}

$pageTitle = $isEdit ? 'Edit Banner' : 'Tambah Banner';
include __DIR__ . '/includes/layout-header.php';
?>
<div class="page-head"><h1><?= e($pageTitle) ?></h1></div>
<?php foreach ($errors as $err): ?><div class="admin-alert admin-alert-error"><?= e($err) ?></div><?php endforeach; ?>

<form method="POST" enctype="multipart/form-data">
  <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
  <div class="card">
    <div class="form-grid">
      <div class="form-field">
        <label>Tipe Banner</label>
        <select name="type">
          <option value="hero" <?= (($banner['type'] ?? 'hero') === 'hero') ? 'selected' : '' ?>>Hero (Beranda)</option>
          <option value="promo" <?= (($banner['type'] ?? '') === 'promo') ? 'selected' : '' ?>>Promo</option>
          <option value="brand" <?= (($banner['type'] ?? '') === 'brand') ? 'selected' : '' ?>>Brand</option>
        </select>
      </div>
      <div class="form-field">
        <label>Urutan Tampil</label>
        <input type="number" name="sort_order" value="<?= e($banner['sort_order'] ?? 0) ?>">
      </div>
    </div>
    <div class="form-field">
      <label>Judul</label>
      <input type="text" name="title" value="<?= e($banner['title'] ?? '') ?>">
    </div>
    <div class="form-field">
      <label>Sub Judul</label>
      <input type="text" name="subtitle" value="<?= e($banner['subtitle'] ?? '') ?>">
    </div>
    <div class="form-field">
      <label>Link (opsional)</label>
      <input type="text" name="link" value="<?= e($banner['link'] ?? '') ?>" placeholder="/produk atau /kategori/sepatu">
    </div>
    <?php if ($isEdit && !empty($banner['image'])): ?>
      <img src="<?= e(UPLOAD_URL.'/banners/'.$banner['image']) ?>" style="width:220px;border-radius:6px;margin-bottom:12px;">
    <?php endif; ?>
    <div class="form-field">
      <label>Gambar Banner</label>
      <input type="file" name="image" accept="image/jpeg,image/png,image/webp">
    </div>
    <div class="form-field">
      <label><input type="checkbox" name="is_active" <?= !isset($banner) || !empty($banner['is_active']) ? 'checked' : '' ?>> Aktifkan Banner</label>
    </div>
  </div>
  <div class="form-actions">
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="/admin/banners.php" class="btn">Batal</a>
  </div>
</form>
<?php include __DIR__ . '/includes/layout-footer.php'; ?>
