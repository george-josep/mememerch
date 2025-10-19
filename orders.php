<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/orders.php';

// Redirect to login if not logged in
if (!isLoggedIn()) {
    redirect(SITE_URL . 'auth/login.php?redirect=orders.php');
}

$pageTitle = 'My Orders';
$userId = getCurrentUserId();
$orders = getUserOrders($userId);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include __DIR__ . '/includes/header.php'; ?>
    
    <main class="orders-page">
        <div class="container">
            <h1 class="page-title">My Orders</h1>
            
            <?php if (empty($orders)): ?>
                <div class="empty-orders">
                    <i class="fas fa-box-open"></i>
                    <h2>No orders yet</h2>
                    <p>Start shopping to see your orders here!</p>
                    <a href="products.php" class="btn btn-primary">Shop Now</a>
                </div>
            <?php else: ?>
                <div class="orders-list">
                    <?php foreach ($orders as $order): ?>
                        <div class="order-card">
                            <div class="order-header">
                                <div class="order-info">
                                    <h3>Order #<?php echo $order['order_id']; ?></h3>
                                    <p class="order-date">
                                        <i class="fas fa-calendar"></i>
                                        <?php echo date('F j, Y g:i A', strtotime($order['created_at'])); ?>
                                    </p>
                                </div>
                                <div class="order-status">
                                    <span class="status-badge status-<?php echo strtolower($order['order_status']); ?>">
                                        <?php echo ucfirst($order['order_status']); ?>
                                    </span>
                                </div>
                            </div>
                            
                            <div class="order-details">
                                <div class="detail-row">
                                    <span class="label">Total Amount:</span>
                                    <span class="value"><?php echo formatCurrency($order['total_amount']); ?></span>
                                </div>
                                <div class="detail-row">
                                    <span class="label">Shipping Address:</span>
                                    <span class="value"><?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?></span>
                                </div>
                            </div>
                            
                            <div class="order-actions">
                                <a href="order-details.php?id=<?php echo $order['order_id']; ?>" class="btn btn-outline">
                                    <i class="fas fa-eye"></i> View Details
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>
    
    <?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>

