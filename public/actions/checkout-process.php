<?php
require_once __DIR__ . '/../../app/core/Cart.php';
require_once __DIR__ . '/../../app/models/Order.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/checkout');
}

if (!csrf_verify()) {
    flash_set('checkout_error', 'Sesi tidak valid, silakan coba lagi.');
    redirect('/checkout');
}

$items = Cart::items();
if (empty($items)) {
    redirect('/keranjang');
}

$customerName = clean($_POST['customer_name'] ?? '');
$whatsapp     = preg_replace('/[^0-9]/', '', $_POST['whatsapp'] ?? '');
$email        = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
$address      = clean($_POST['address'] ?? '');
$notes        = clean($_POST['notes'] ?? '');

// Keep form values so the user doesn't have to retype on error
$_SESSION['checkout_data'] = [
    'customer_name' => $customerName, 'whatsapp' => $whatsapp, 'email' => $_POST['email'] ?? '',
    'address' => $address, 'notes' => $notes,
];

if ($customerName === '' || $whatsapp === '' || !$email || $address === '') {
    flash_set('checkout_error', 'Mohon lengkapi semua data dengan benar.');
    redirect('/checkout');
}

$total = Cart::total();
$orderItems = [];
foreach ($items as $item) {
    $orderItems[] = [
        'product_id' => $item['product_id'],
        'name' => $item['name'],
        'size' => $item['size'],
        'color' => $item['color'],
        'qty' => $item['qty'],
        'price' => $item['price'],
    ];
}

$orderModel = new Order($db);
$orderId = $orderModel->create([
    'customer_name' => $customerName,
    'whatsapp' => $whatsapp,
    'email' => $email,
    'address' => $address,
    'notes' => $notes,
    'total' => $total,
], $orderItems);

// ---- Send email notification (best-effort; never block the order on failure) ----
try {
    require_once __DIR__ . '/../../app/helpers/mailer.php';
    send_order_email($email, $customerName, $orderModel->find($orderId));
} catch (Throwable $e) {
    error_log('Order email failed: ' . $e->getMessage());
}

unset($_SESSION['checkout_data']);
Cart::clear();

redirect('/checkout/selesai?order=' . $orderId);
