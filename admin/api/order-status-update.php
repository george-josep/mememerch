<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../includes/orders.php';

header('Content-Type: application/json');

// Simple admin check
if (!isLoggedIn() || $_SESSION['username'] !== ADMIN_USERNAME) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$orderId = (int)($data['order_id'] ?? 0);
$status = sanitize($data['status'] ?? '');

if ($orderId <= 0 || empty($status)) {
    echo json_encode(['success' => false, 'message' => 'Invalid data']);
    exit;
}

$result = updateOrderStatus($orderId, $status);
echo json_encode($result);
?>

