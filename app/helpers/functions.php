<?php
/**
 * Shared helper functions used across the whole application.
 */

// ---------------- CSRF ----------------
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}

function csrf_verify(): bool
{
    $token = $_POST['csrf_token'] ?? '';
    return !empty($token) && !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// ---------------- Sanitization / escaping ----------------
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function clean(?string $value): string
{
    return trim(strip_tags($value ?? ''));
}

// ---------------- Slugs ----------------
function slugify(string $text): string
{
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = trim($text, '-');
    $text = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text) ?: $text;
    $text = strtolower($text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    return $text ?: 'item-' . time();
}

function unique_slug(PDO $db, string $table, string $slug, ?int $ignoreId = null): string
{
    $original = $slug;
    $i = 1;
    while (true) {
        $sql = "SELECT id FROM {$table} WHERE slug = ?" . ($ignoreId ? " AND id != ?" : "");
        $stmt = $db->prepare($sql);
        $params = [$slug];
        if ($ignoreId) $params[] = $ignoreId;
        $stmt->execute($params);
        if (!$stmt->fetch()) {
            return $slug;
        }
        $slug = $original . '-' . (++$i);
    }
}

// ---------------- Currency ----------------
function rupiah($amount): string
{
    return 'Rp ' . number_format((float)$amount, 0, ',', '.');
}

function final_price($price, $discount): float
{
    $discount = (float)$discount;
    if ($discount > 0) {
        return round($price - ($price * $discount / 100));
    }
    return (float)$price;
}

// ---------------- Redirect / flash ----------------
function redirect(string $path): void
{
    header('Location: ' . $path);
    exit;
}

function flash_set(string $key, string $message): void
{
    $_SESSION['flash'][$key] = $message;
}

function flash_get(string $key): ?string
{
    if (!empty($_SESSION['flash'][$key])) {
        $msg = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $msg;
    }
    return null;
}

// ---------------- Settings cache ----------------
function get_settings(): array
{
    static $settings = null;
    if ($settings === null) {
        $db = getDB();
        $stmt = $db->query("SELECT setting_key, setting_value FROM settings");
        $settings = [];
        foreach ($stmt->fetchAll() as $row) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
    }
    return $settings;
}

function setting(string $key, string $default = ''): string
{
    $settings = get_settings();
    return $settings[$key] ?? $default;
}

// ---------------- Image upload (secure) ----------------
/**
 * Validates and moves an uploaded image. Returns new filename on success, or throws Exception.
 */
function handle_image_upload(array $file, string $destDir): string
{
    $allowedExt  = ['jpg', 'jpeg', 'png', 'webp'];
    $allowedMime = ['image/jpeg', 'image/png', 'image/webp'];
    $maxSize     = 3 * 1024 * 1024; // 3MB

    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload gagal (kode error: ' . ($file['error'] ?? 'unknown') . ')');
    }
    if ($file['size'] > $maxSize) {
        throw new RuntimeException('Ukuran file terlalu besar (maks 3MB).');
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExt, true)) {
        throw new RuntimeException('Ekstensi file tidak diizinkan.');
    }

    // Verify actual MIME type (not just extension) to block disguised PHP files
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime  = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    if (!in_array($mime, $allowedMime, true)) {
        throw new RuntimeException('Jenis file tidak valid.');
    }

    // Reject anything that isn't a real image (extra safety against polyglot files)
    if (@getimagesize($file['tmp_name']) === false) {
        throw new RuntimeException('File bukan gambar yang valid.');
    }

    if (!is_dir($destDir)) {
        mkdir($destDir, 0755, true);
    }

    // Always rename — never trust the original filename
    $newName = bin2hex(random_bytes(16)) . '.' . $ext;
    $destPath = rtrim($destDir, '/') . '/' . $newName;

    if (!move_uploaded_file($file['tmp_name'], $destPath)) {
        throw new RuntimeException('Gagal menyimpan file.');
    }

    return $newName;
}

// ---------------- Simple login-attempt limiter ----------------
function login_attempts_exceeded(PDO $db, string $username): bool
{
    $stmt = $db->prepare("SELECT login_attempts, locked_until FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    if (!$user) return false;
    if ($user['locked_until'] && strtotime($user['locked_until']) > time()) {
        return true;
    }
    return false;
}

function register_failed_login(PDO $db, string $username): void
{
    $stmt = $db->prepare("SELECT id, login_attempts FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    if (!$user) return;
    $attempts = (int)$user['login_attempts'] + 1;
    $lockedUntil = null;
    if ($attempts >= 5) {
        $lockedUntil = date('Y-m-d H:i:s', time() + 900); // lock 15 minutes
    }
    $upd = $db->prepare("UPDATE users SET login_attempts = ?, locked_until = ? WHERE id = ?");
    $upd->execute([$attempts, $lockedUntil, $user['id']]);
}

function reset_login_attempts(PDO $db, int $userId): void
{
    $stmt = $db->prepare("UPDATE users SET login_attempts = 0, locked_until = NULL WHERE id = ?");
    $stmt->execute([$userId]);
}
