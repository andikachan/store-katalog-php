<?php
require_once __DIR__ . '/includes/auth.php';
require_once ROOT_PATH . '/app/models/User.php';

if (admin_logged_in()) {
    redirect('/admin/dashboard.php');
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) {
        $error = 'Sesi kedaluwarsa, silakan coba lagi.';
    } else {
        $username = clean($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        $userModel = new User($db);

        if (login_attempts_exceeded($db, $username)) {
            $error = 'Terlalu banyak percobaan gagal. Coba lagi dalam 15 menit.';
        } else {
            $user = $userModel->verify($username, $password);
            if ($user) {
                reset_login_attempts($db, (int)$user['id']);
                session_regenerate_id(true);
                $_SESSION['admin_id'] = $user['id'];
                $_SESSION['admin_username'] = $user['username'];
                $_SESSION['admin_last_activity'] = time();
                redirect('/admin/dashboard.php');
            } else {
                register_failed_login($db, $username);
                $error = 'Username atau password salah.';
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
<title>Login Admin</title>
<link rel="stylesheet" href="/admin/assets/admin.css">
</head>
<body>
<div class="login-page">
  <div class="login-box">
    <h1>Admin Panel</h1>
    <p><?= e(setting('site_name', 'MONOCHROME')) ?> Store Management</p>
    <?php if (!empty($_GET['timeout'])): ?><div class="admin-alert admin-alert-error">Sesi Anda telah berakhir, silakan login kembali.</div><?php endif; ?>
    <?php if ($error): ?><div class="admin-alert admin-alert-error"><?= e($error) ?></div><?php endif; ?>
    <form method="POST">
      <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
      <div class="form-field">
        <label>Username</label>
        <input type="text" name="username" required autofocus>
      </div>
      <div class="form-field">
        <label>Password</label>
        <input type="password" name="password" required>
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center;">Masuk</button>
    </form>
  </div>
</div>
</body>
</html>
