<?php
/**
 * =====================================================
 * SETUP: GANTI PASSWORD ADMIN (tanpa perlu password lama)
 * =====================================================
 * Cara pakai:
 *  1. Ubah nilai SETUP_TOKEN di bawah ini menjadi kode rahasia
 *     bebas yang kamu buat sendiri (jangan tinggalkan nilai default).
 *  2. Upload file ini ke folder /admin/.
 *  3. Buka https://namadomainanda.com/admin/setup-password.php
 *  4. Masukkan username admin, kode rahasia (SETUP_TOKEN), dan password baru.
 *  5. Setelah berhasil, HAPUS FILE INI dari server (wajib — kalau
 *     dibiarkan, siapa pun yang tahu/menebak kode rahasia ini bisa
 *     mengganti password admin kapan saja).
 *
 * Karena form ini TIDAK meminta password lama, keamanan sepenuhnya
 * bergantung pada dua hal: (a) SETUP_TOKEN di bawah sudah kamu ganti
 * dari nilai default, dan (b) file ini dihapus segera setelah dipakai.
 * =====================================================
 */

define('SETUP_TOKEN', '1212'); // <-- ganti dulu sebelum upload!

require_once __DIR__ . '/includes/auth.php'; // loads config, db, session, helpers
require_once ROOT_PATH . '/app/models/User.php';

$userModel = new User($db);
$error = null;
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) {
        $error = 'Sesi kedaluwarsa, silakan muat ulang halaman dan coba lagi.';
    } else {
        $username = clean($_POST['username'] ?? '');
        $token = $_POST['setup_token'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if ($username === '' || $token === '' || $newPassword === '') {
            $error = 'Semua field wajib diisi.';
        } elseif (SETUP_TOKEN === 'GANTI_KODE_INI_SEKARANG') {
            $error = 'SETUP_TOKEN masih nilai default — buka file ini dan ganti dulu sebelum dipakai.';
        } elseif (!hash_equals(SETUP_TOKEN, $token)) {
            $error = 'Kode rahasia salah.';
        } elseif (strlen($newPassword) < 8) {
            $error = 'Password baru minimal 8 karakter.';
        } elseif ($newPassword !== $confirmPassword) {
            $error = 'Konfirmasi password baru tidak cocok.';
        } else {
            $user = $userModel->findByUsername($username);
            if (!$user) {
                $error = 'Username tidak ditemukan.';
            } else {
                $userModel->updatePassword((int)$user['id'], $newPassword);
                reset_login_attempts($db, (int)$user['id']);
                $success = 'Password berhasil diubah. Silakan hapus file setup-password.php dari server sekarang, lalu login di /admin/login.php dengan password baru.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Setup Password Admin</title>
<link rel="stylesheet" href="/admin/assets/admin.css">
</head>
<body>
<div class="login-page">
  <div class="login-box" style="width:420px;">
    <h1>Ganti Password Admin</h1>
    <p>Gunakan form ini sekali saja saat instalasi (perlu kode rahasia SETUP_TOKEN yang kamu set di dalam file), lalu hapus file ini dari server.</p>

    <?php if ($success): ?>
      <div class="admin-alert admin-alert-success"><?= e($success) ?></div>
      <a href="/admin/login.php" class="btn btn-primary" style="width:100%; justify-content:center; margin-top:10px;">Ke Halaman Login &rarr;</a>
    <?php else: ?>
      <?php if ($error): ?><div class="admin-alert admin-alert-error"><?= e($error) ?></div><?php endif; ?>
      <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
        <div class="form-field">
          <label>Username Admin</label>
          <input type="text" name="username" required value="<?= e($_POST['username'] ?? 'admin') ?>">
        </div>
        <div class="form-field">
          <label>Kode Rahasia (SETUP_TOKEN)</label>
          <input type="text" name="setup_token" required placeholder="kode yang kamu set di dalam file ini">
        </div>
        <div class="form-field">
          <label>Password Baru (min. 8 karakter)</label>
          <input type="password" name="new_password" required minlength="8">
        </div>
        <div class="form-field">
          <label>Konfirmasi Password Baru</label>
          <input type="password" name="confirm_password" required minlength="8">
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center;">Ubah Password</button>
      </form>
    <?php endif; ?>
  </div>
</div>
</body>
</html>
