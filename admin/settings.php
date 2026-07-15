<?php
require_once __DIR__ . '/includes/auth.php';
require_admin();
require_once ROOT_PATH . '/app/models/Setting.php';

$settingModel = new Setting($db);
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) {
        $errors[] = 'Sesi kedaluwarsa, silakan coba lagi.';
    } else {
        $fields = ['site_name', 'site_tagline', 'address', 'whatsapp', 'email', 'instagram', 'facebook', 'tiktok', 'footer_text', 'meta_title', 'meta_description', 'meta_keywords'];
        $pairs = [];
        foreach ($fields as $f) {
            $pairs[$f] = clean($_POST[$f] ?? '');
        }

        foreach (['logo' => 'logo', 'favicon' => 'favicon', 'og_image' => 'og_image'] as $field => $key) {
            if (!empty($_FILES[$field]['name'])) {
                try {
                    $pairs[$key] = handle_image_upload($_FILES[$field], UPLOAD_PATH . '/site');
                } catch (Throwable $e) {
                    $errors[] = $e->getMessage();
                }
            }
        }

        if (!$errors) {
            $settingModel->setMany($pairs);
            flash_set('success', 'Pengaturan berhasil disimpan.');
            redirect('/admin/settings.php');
        }
    }
}

$settings = get_settings();
$pageTitle = 'Pengaturan & SEO';
include __DIR__ . '/includes/layout-header.php';
?>
<div class="page-head"><h1>Pengaturan &amp; SEO</h1></div>
<?php foreach ($errors as $err): ?><div class="admin-alert admin-alert-error"><?= e($err) ?></div><?php endforeach; ?>

<form method="POST" enctype="multipart/form-data">
  <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

  <div class="card">
    <h3 style="margin-top:0;">Informasi Toko</h3>
    <div class="form-grid">
      <div class="form-field"><label>Nama Toko</label><input type="text" name="site_name" value="<?= e($settings['site_name'] ?? '') ?>"></div>
      <div class="form-field"><label>Tagline</label><input type="text" name="site_tagline" value="<?= e($settings['site_tagline'] ?? '') ?>"></div>
      <div class="form-field"><label>Nomor WhatsApp (628xxx)</label><input type="text" name="whatsapp" value="<?= e($settings['whatsapp'] ?? '') ?>"></div>
      <div class="form-field"><label>Email</label><input type="email" name="email" value="<?= e($settings['email'] ?? '') ?>"></div>
    </div>
    <div class="form-field"><label>Alamat</label><textarea name="address" rows="2"><?= e($settings['address'] ?? '') ?></textarea></div>
    <div class="form-field"><label>Footer Text</label><input type="text" name="footer_text" value="<?= e($settings['footer_text'] ?? '') ?>"></div>
  </div>

  <div class="card">
    <h3 style="margin-top:0;">Logo &amp; Favicon</h3>
    <div class="form-grid">
      <div class="form-field">
        <label>Logo</label>
        <?php if (!empty($settings['logo'])): ?><img src="<?= e(UPLOAD_URL.'/site/'.$settings['logo']) ?>" style="width:100px;margin-bottom:8px;"><?php endif; ?>
        <input type="file" name="logo" accept="image/*">
      </div>
      <div class="form-field">
        <label>Favicon</label>
        <?php if (!empty($settings['favicon'])): ?><img src="<?= e(UPLOAD_URL.'/site/'.$settings['favicon']) ?>" style="width:40px;margin-bottom:8px;"><?php endif; ?>
        <input type="file" name="favicon" accept="image/*">
      </div>
    </div>
  </div>

  <div class="card">
    <h3 style="margin-top:0;">Sosial Media</h3>
    <div class="form-grid">
      <div class="form-field"><label>Instagram URL</label><input type="text" name="instagram" value="<?= e($settings['instagram'] ?? '') ?>"></div>
      <div class="form-field"><label>Facebook URL</label><input type="text" name="facebook" value="<?= e($settings['facebook'] ?? '') ?>"></div>
      <div class="form-field"><label>TikTok URL</label><input type="text" name="tiktok" value="<?= e($settings['tiktok'] ?? '') ?>"></div>
    </div>
  </div>

  <div class="card">
    <h3 style="margin-top:0;">SEO Default</h3>
    <div class="form-field"><label>Meta Title</label><input type="text" name="meta_title" value="<?= e($settings['meta_title'] ?? '') ?>"></div>
    <div class="form-field"><label>Meta Description</label><textarea name="meta_description" rows="2"><?= e($settings['meta_description'] ?? '') ?></textarea></div>
    <div class="form-field"><label>Meta Keywords</label><input type="text" name="meta_keywords" value="<?= e($settings['meta_keywords'] ?? '') ?>"></div>
    <div class="form-field">
      <label>OG Image (Open Graph default)</label>
      <?php if (!empty($settings['og_image'])): ?><img src="<?= e(UPLOAD_URL.'/site/'.$settings['og_image']) ?>" style="width:160px;margin-bottom:8px;"><?php endif; ?>
      <input type="file" name="og_image" accept="image/*">
    </div>
    <p style="font-size:.82rem; color:#888;">
      Sitemap XML otomatis tersedia di <code>/sitemap.xml</code>. File <code>robots.txt</code> berada di <code>/public/robots.txt</code>
      — edit langsung file tersebut jika perlu menambahkan aturan crawler khusus.
    </p>
  </div>

  <div class="form-actions">
    <button type="submit" class="btn btn-primary">Simpan Pengaturan</button>
  </div>
</form>
<?php include __DIR__ . '/includes/layout-footer.php'; ?>
