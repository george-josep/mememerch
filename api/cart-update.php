<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/cart.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$cartId = (int)($data['cart_id'] ?? 0);
$quantity = (int)($data['quantity'] ?? 1);

if ($cartId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid cart item']);
    exit;
}

$result = updateCartItem($cartId, $quantity);
echo json_encode($result);
?>

