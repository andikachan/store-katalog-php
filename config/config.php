<?php
/**
 * Global application configuration.
 */

// Change this to your real domain when deploying (no trailing slash)
define('BASE_URL', 'https://store2.tjkthree.xyz');

// Absolute filesystem paths
define('ROOT_PATH', dirname(__DIR__));
define('UPLOAD_PATH', ROOT_PATH . '/uploads');
define('UPLOAD_URL', BASE_URL . '/uploads');

// Environment: set to false in production
define('APP_DEBUG', false);

if (APP_DEBUG) {
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    error_reporting(0);
}

// ---- Secure session bootstrap ----
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    ini_set('session.cookie_samesite', 'Lax');
    if (!empty($_SERVER['HTTPS'])) {
        ini_set('session.cookie_secure', 1);
    }
    session_start();
}

// Session idle timeout (30 minutes) - applies to admin area
define('SESSION_TIMEOUT', 1800);

require_once ROOT_PATH . '/config/database.php';
require_once ROOT_PATH . '/app/helpers/functions.php';
require_once ROOT_PATH . '/app/core/Cart.php';
