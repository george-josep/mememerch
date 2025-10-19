<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';

header('Content-Type: application/json');

// Simple admin check
if (!isLoggedIn() || $_SESSION['username'] !== ADMIN_USERNAME) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$conn = getDBConnection();

// Get total products
$result = $conn->query("SELECT COUNT(*) as count FROM memes");
$totalProducts = $result->fetch_assoc()['count'];

// Get total orders
$result = $conn->query("SELECT COUNT(*) as count FROM orders");
$totalOrders = $result->fetch_assoc()['count'];

// Get total users
$result = $conn->query("SELECT COUNT(*) as count FROM users");
$totalUsers = $result->fetch_assoc()['count'];

// Get total revenue
$result = $conn->query("SELECT SUM(total_amount) as revenue FROM orders WHERE order_status != 'cancelled'");
$totalRevenue = $result->fetch_assoc()['revenue'] ?? 0;

closeDBConnection($conn);

echo json_encode([
    'success' => true,
    'stats' => [
        'products' => $totalProducts,
        'orders' => $totalOrders,
        'users' => $totalUsers,
        'revenue' => '₹' . number_format($totalRevenue, 2)
    ]
]);
?>

