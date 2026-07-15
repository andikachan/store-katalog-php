<?php
require_once __DIR__ . '/includes/auth.php';

$_SESSION = [];
session_unset();
session_destroy();
redirect('/admin/login.php');
