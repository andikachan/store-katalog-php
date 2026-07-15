<?php
require_once dirname(__DIR__) . '/config/config.php';

$db = getDB();

$url = trim($_GET['url'] ?? '', '/');
$segments = $url === '' ? [] : explode('/', $url);
$route = $segments[0] ?? '';

// Views live in public/views for the customer-facing site
$viewsPath = __DIR__ . '/views';

switch ($route) {
    case '':
        require $viewsPath . '/home.php';
        break;

    case 'produk':
        if (isset($segments[1]) && $segments[1] !== '') {
            $_GET['slug'] = $segments[1];
            require $viewsPath . '/product-detail.php';
        } else {
            require $viewsPath . '/catalog.php';
        }
        break;

    case 'kategori':
        $_GET['category'] = $segments[1] ?? '';
        require $viewsPath . '/catalog.php';
        break;

    case 'keranjang':
        $action = $segments[1] ?? '';
        if ($action === 'tambah') {
            require $viewsPath . '/../actions/cart-add.php';
        } elseif ($action === 'update') {
            require $viewsPath . '/../actions/cart-update.php';
        } elseif ($action === 'hapus') {
            require $viewsPath . '/../actions/cart-remove.php';
        } else {
            require $viewsPath . '/cart.php';
        }
        break;

    case 'checkout':
        $action = $segments[1] ?? '';
        if ($action === 'proses') {
            require $viewsPath . '/../actions/checkout-process.php';
        } elseif ($action === 'selesai') {
            require $viewsPath . '/checkout-success.php';
        } else {
            require $viewsPath . '/checkout.php';
        }
        break;

    case 'tentang-kami':
        require $viewsPath . '/about.php';
        break;

    case 'kontak':
        require $viewsPath . '/contact.php';
        break;

    case 'sitemap.xml':
        require $viewsPath . '/sitemap.php';
        break;

    default:
        http_response_code(404);
        require $viewsPath . '/404.php';
        break;
}
