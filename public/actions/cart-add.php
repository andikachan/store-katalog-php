<?php
require_once __DIR__ . '/../../app/core/Cart.php';
require_once __DIR__ . '/../../app/models/Product.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_verify()) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Permintaan tidak valid.']);
    exit;
}

$productId = (int)($_POST['product_id'] ?? 0);
$qty = max(1, (int)($_POST['qty'] ?? 1));
$size = clean($_POST['size'] ?? '') ?: null;
$color = clean($_POST['color'] ?? '') ?: null;

$productModel = new Product($db);
$product = $productModel->find($productId);

if (!$product || $product['status'] !== 'active') {
    echo json_encode(['success' => false, 'message' => 'Produk tidak ditemukan.']);
    exit;
}
if ($product['stock'] <= 0) {
    echo json_encode(['success' => false, 'message' => 'Stok produk habis.']);
    exit;
}

$image = $product['images'][0]['image'] ?? null;
$finalPrice = final_price($product['price'], $product['discount']);

Cart::add($productId, $product['name'], $finalPrice, $qty, $size, $color, $image);

echo json_encode(['success' => true, 'cart_count' => Cart::count()]);
