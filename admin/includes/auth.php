<?php
require_once dirname(__DIR__, 2) . '/config/config.php';

$db = getDB();

function admin_logged_in(): bool
{
    return !empty($_SESSION['admin_id']);
}

function require_admin(): void
{
    if (!admin_logged_in()) {
        redirect('/admin/login.php');
    }
    // Idle session timeout
    if (!empty($_SESSION['admin_last_activity']) && (time() - $_SESSION['admin_last_activity']) > SESSION_TIMEOUT) {
        session_unset();
        session_destroy();
        redirect('/admin/login.php?timeout=1');
    }
    $_SESSION['admin_last_activity'] = time();
}
