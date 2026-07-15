<?php
require_once __DIR__ . '/includes/auth.php';
require_admin();
require_once ROOT_PATH . '/app/models/Product.php';
require_once ROOT_PATH . '/app/models/Category.php';

$productModel = new Product($db);
$categoryModel = new Category($db);
$categories = $categoryModel->all();

$productId = isset($_GET['id']) ? (int)$_GET['id'] : null;
$product = $productId ? $productModel->find($productId) : null;
$isEdit = (bool)$product;

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) {
        $errors[] = 'Sesi kedaluwarsa, silakan coba lagi.';
    } else {
        $name = clean($_POST['name'] ?? '');
        $categoryId = (int)($_POST['category_id'] ?? 0);
        $price = (float)($_POST['price'] ?? 0);
        $discount = (float)($_POST['discount'] ?? 0);
        $stock = (int)($_POST['stock'] ?? 0);
        $description = clean($_POST['description'] ?? '');
        $sizeChart = $_POST['size_chart'] ?? '';
        $status = ($_POST['status'] ?? 'active') === 'draft' ? 'draft' : 'active';
        $isFeatured = !empty($_POST['is_featured']) ? 1 : 0;
        $isPopular = !empty($_POST['is_popular']) ? 1 : 0;
        $metaTitle = clean($_POST['meta_title'] ?? '');
        $metaDescription = clean($_POST['meta_description'] ?? '');

        if ($name === '' || $categoryId <= 0 || $price <= 0) {
            $errors[] = 'Nama, kategori, dan harga wajib diisi dengan benar.';
        }

        if (!$errors) {
            $slugBase = slugify($name);
            $slug = unique_slug($db, 'products', $slugBase, $productId);

            $data = [
                'category_id' => $categoryId,
                'brand_id' => null,
                'name' => $name,
                'slug' => $slug,
                'price' => $price,
                'discount' => $discount,
                'stock' => $stock,
                'description' => $description,
                'size_chart' => $sizeChart,
                'is_featured' => $isFeatured,
                'is_popular' => $isPopular,
                'status' => $status,
                'meta_title' => $metaTitle ?: null,
                'meta_description' => $metaDescription ?: null,
            ];

            if ($isEdit) {
                $productModel->update($productId, $data);
            } else {
                $productId = $productModel->create($data);
            }

            // Sizes
            $sizes = [];
            if (!empty($_POST['size_name'])) {
                foreach ($_POST['size_name'] as $i => $sizeName) {
                    $sizes[] = ['size' => clean($sizeName), 'stock' => (int)($_POST['size_stock'][$i] ?? 0)];
                }
            }
            $productModel->replaceSizes($productId, $sizes);

            // Colors
            $colors = [];
            if (!empty($_POST['color_name'])) {
                foreach ($_POST['color_name'] as $i => $colorName) {
                    $colors[] = ['name' => clean($colorName), 'hex' => clean($_POST['color_hex'][$i] ?? '')];
                }
            }
            $productModel->replaceColors($productId, $colors);

            // Image uploads (multiple)
            if (!empty($_FILES['images']['name'][0])) {
                $destDir = UPLOAD_PATH . '/products';
                $count = count($_FILES['images']['name']);
                for ($i = 0; $i < $count; $i++) {
                    if ($_FILES['images']['error'][$i] !== UPLOAD_ERR_OK) continue;
                    $file = [
                        'name' => $_FILES['images']['name'][$i],
                        'type' => $_FILES['images']['type'][$i],
                        'tmp_name' => $_FILES['images']['tmp_name'][$i],
                        'error' => $_FILES['images']['error'][$i],
                        'size' => $_FILES['images']['size'][$i],
                    ];
                    try {
                        $filename = handle_image_upload($file, $destDir);
                        $productModel->addImage($productId, $filename, $i);
                    } catch (Throwable $e) {
                        $errors[] = $e->getMessage();
                    }
                }
            }

            if (!$errors) {
                flash_set('success', $isEdit ? 'Produk berhasil diperbarui.' : 'Produk berhasil ditambahkan.');
                redirect('/admin/products.php');
            }
        }
    }
    // Re-fetch for form redisplay on error
    $product = $productModel->find($productId) ?? $product;
}

$pageTitle = $isEdit ? 'Edit Produk' : 'Tambah Produk';
include __DIR__ . '/includes/layout-header.php';
?>

<div class="page-head"><h1><?= e($pageTitle) ?></h1></div>

<?php foreach ($errors as $err): ?><div class="admin-alert admin-alert-error"><?= e($err) ?></div><?php endforeach; ?>

<form method="POST" enctype="multipart/form-data">
  <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
  <div class="card">
    <div class="form-grid">
      <div class="form-field">
        <label>Nama Produk</label>
        <input type="text" name="name" required value="<?= e($product['name'] ?? '') ?>">
      </div>
      <div class="form-field">
        <label>Kategori</label>
        <select name="category_id" required>
          <option value="">-- Pilih Kategori --</option>
          <?php foreach ($categories as $c): ?>
            <option value="<?= $c['id'] ?>" <?= (($product['category_id'] ?? null) == $c['id']) ? 'selected' : '' ?>><?= e($c['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-field">
        <label>Harga (Rp)</label>
        <input type="number" name="price" required min="0" value="<?= e($product['price'] ?? '') ?>">
      </div>
      <div class="form-field">
        <label>Diskon (%)</label>
        <input type="number" name="discount" min="0" max="100" value="<?= e($product['discount'] ?? 0) ?>">
      </div>
      <div class="form-field">
        <label>Stok</label>
        <input type="number" name="stock" min="0" value="<?= e($product['stock'] ?? 0) ?>">
      </div>
      <div class="form-field">
        <label>Status</label>
        <select name="status">
          <option value="active" <?= (($product['status'] ?? 'active') === 'active') ? 'selected' : '' ?>>Aktif</option>
          <option value="draft" <?= (($product['status'] ?? '') === 'draft') ? 'selected' : '' ?>>Draft</option>
        </select>
      </div>
    </div>
    <div class="form-field">
      <label>Deskripsi</label>
      <textarea name="description" rows="4"><?= e($product['description'] ?? '') ?></textarea>
    </div>
    <div class="form-field">
      <label>Size Chart (HTML tabel, opsional)</label>
      <textarea name="size_chart" rows="3"><?= e($product['size_chart'] ?? '') ?></textarea>
    </div>
    <div class="form-field">
      <label><input type="checkbox" name="is_featured" <?= !empty($product['is_featured']) ? 'checked' : '' ?>> Tampilkan sebagai Produk Unggulan</label>
    </div>
    <div class="form-field">
      <label><input type="checkbox" name="is_popular" <?= !empty($product['is_popular']) ? 'checked' : '' ?>> Tampilkan sebagai Produk Populer</label>
    </div>
  </div>

  <div class="card">
    <h3 style="margin-top:0;">Gambar Produk</h3>
    <?php if ($isEdit && !empty($product['images'])): ?>
    <div class="image-thumb-row">
      <?php foreach ($product['images'] as $img): ?>
        <div class="thumb">
          <img src="<?= e(UPLOAD_URL.'/products/'.$img['image']) ?>" alt="">
        </div>
      <?php endforeach; ?>
    </div>
    <p style="font-size:.8rem;color:#888;margin-top:10px;">Gambar baru akan ditambahkan ke galeri di bawah ini.</p>
    <?php endif; ?>
    <div class="form-field" style="margin-top:16px;">
      <label>Upload Gambar (bisa lebih dari satu)</label>
      <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp">
    </div>
  </div>

  <div class="card">
    <h3 style="margin-top:0;">Ukuran Tersedia</h3>
    <div id="size-rows">
      <?php $sizes = $product['sizes'] ?? [['size' => '', 'stock' => '']]; ?>
      <?php foreach ($sizes as $s): ?>
      <div class="repeat-row">
        <input type="text" name="size_name[]" placeholder="Contoh: M" value="<?= e($s['size'] ?? '') ?>">
        <input type="number" name="size_stock[]" placeholder="Stok" value="<?= e($s['stock'] ?? '') ?>">
      </div>
      <?php endforeach; ?>
    </div>
    <button type="button" class="btn btn-sm" onclick="addRow('size-rows','<input type=\'text\' name=\'size_name[]\' placeholder=\'Contoh: M\'> <input type=\'number\' name=\'size_stock[]\' placeholder=\'Stok\'>')">+ Tambah Ukuran</button>
  </div>

  <div class="card">
    <h3 style="margin-top:0;">Warna Tersedia</h3>
    <div id="color-rows">
      <?php $colors = $product['colors'] ?? [['color_name' => '', 'color_hex' => '']]; ?>
      <?php foreach ($colors as $c): ?>
      <div class="repeat-row">
        <input type="text" name="color_name[]" placeholder="Contoh: Hitam" value="<?= e($c['color_name'] ?? '') ?>">
        <input type="color" name="color_hex[]" value="<?= e($c['color_hex'] ?? '#000000') ?>" style="flex:0 0 60px;">
      </div>
      <?php endforeach; ?>
    </div>
    <button type="button" class="btn btn-sm" onclick="addRow('color-rows','<input type=\'text\' name=\'color_name[]\' placeholder=\'Contoh: Hitam\'> <input type=\'color\' name=\'color_hex[]\' style=\'flex:0 0 60px;\'>')">+ Tambah Warna</button>
  </div>

  <div class="card">
    <h3 style="margin-top:0;">SEO Produk</h3>
    <div class="form-field">
      <label>Meta Title</label>
      <input type="text" name="meta_title" value="<?= e($product['meta_title'] ?? '') ?>">
    </div>
    <div class="form-field">
      <label>Meta Description</label>
      <textarea name="meta_description" rows="2"><?= e($product['meta_description'] ?? '') ?></textarea>
    </div>
  </div>

  <div class="form-actions">
    <button type="submit" class="btn btn-primary">Simpan Produk</button>
    <a href="/admin/products.php" class="btn">Batal</a>
  </div>
</form>

<script>
function addRow(containerId, html) {
  var div = document.createElement('div');
  div.className = 'repeat-row';
  div.innerHTML = html;
  document.getElementById(containerId).appendChild(div);
}
</script>

<?php include __DIR__ . '/includes/layout-footer.php'; ?>
