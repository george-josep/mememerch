<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/orders.php';

// Redirect to login if not logged in
if (!isLoggedIn()) {
    redirect(SITE_URL . 'auth/login.php');
}

if (!isset($_GET['order_id'])) {
    redirect(SITE_URL . 'orders.php');
}

$orderId = (int)$_GET['order_id'];
$userId = getCurrentUserId();
$order = getOrderDetails($orderId);

if (!$order || $order['user_id'] != $userId) {
    redirect(SITE_URL . 'orders.php');
}

$pageTitle = 'Order Successful';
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
    
    <main class="success-page">
        <div class="container">
            <div class="success-content">
                <div class="success-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                
                <h1>Order Placed Successfully!</h1>
                <p class="success-message">Thank you for your purchase. Your order has been received and is being processed.</p>
                
                <div class="order-info-card">
                    <h2>Order Details</h2>
                    <div class="info-row">
                        <span class="label">Order Number:</span>
                        <span class="value">#<?php echo $order['order_id']; ?></span>
                    </div>
                    <div class="info-row">
                        <span class="label">Total Amount:</span>
                        <span class="value"><?php echo formatCurrency($order['total_amount']); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="label">Status:</span>
                        <span class="value status-badge status-<?php echo strtolower($order['order_status']); ?>">
                            <?php echo ucfirst($order['order_status']); ?>
                        </span>
                    </div>
                    <?php if (isset($_GET['payment_id'])): ?>
                    <div class="info-row">
                        <span class="label">Payment ID:</span>
                        <span class="value"><?php echo htmlspecialchars($_GET['payment_id']); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="label">Payment Status:</span>
                        <span class="value status-badge status-success">Paid</span>
                    </div>
                    <?php endif; ?>
                </div>
                
                <div class="success-actions">
                    <a href="order-details.php?id=<?php echo $order['order_id']; ?>" class="btn btn-primary">
                        <i class="fas fa-eye"></i> View Order Details
                    </a>
                    <a href="products.php" class="btn btn-outline">
                        <i class="fas fa-shopping-bag"></i> Continue Shopping
                    </a>
                </div>
                
                <div class="what-next">
                    <h3>What's Next?</h3>
                    <ul>
                        <li><i class="fas fa-check"></i> You will receive an order confirmation email shortly</li>
                        <li><i class="fas fa-check"></i> We'll notify you when your order ships</li>
                        <li><i class="fas fa-check"></i> Track your order in the "My Orders" section</li>
                    </ul>
                </div>
            </div>
        </div>
    </main>
    
    <?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>

