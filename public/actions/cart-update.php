<?php
require_once __DIR__ . '/../../app/core/Cart.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_verify()) {
    http_response_code(403);
    echo json_encode(['success' => false]);
    exit;
}

$key = $_POST['key'] ?? '';
$qty = max(0, (int)($_POST['qty'] ?? 0));
Cart::updateQty($key, $qty);

echo json_encode(['success' => true, 'total' => Cart::total(), 'count' => Cart::count()]);
