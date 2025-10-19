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

$userId = getCurrentUserId();
$result = clearCart($userId);
echo json_encode($result);
?>

