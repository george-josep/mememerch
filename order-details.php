<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/orders.php';

// Redirect to login if not logged in
if (!isLoggedIn()) {
    redirect(SITE_URL . 'auth/login.php?redirect=order-details.php');
}

if (!isset($_GET['id'])) {
    redirect(SITE_URL . 'orders.php');
}

$orderId = (int)$_GET['id'];
$userId = getCurrentUserId();
$order = getOrderDetails($orderId);

if (!$order || $order['user_id'] != $userId) {
    redirect(SITE_URL . 'orders.php');
}

$pageTitle = 'Order #' . $order['order_id'];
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
    
    <main class="order-details-page">
        <div class="container">
            <nav class="breadcrumb">
                <a href="index.php">Home</a>
                <span>/</span>
                <a href="orders.php">My Orders</a>
                <span>/</span>
                <span>Order #<?php echo $order['order_id']; ?></span>
            </nav>
            
            <div class="order-details-header">
                <div>
                    <h1>Order #<?php echo $order['order_id']; ?></h1>
                    <p class="order-date">
                        <i class="fas fa-calendar"></i>
                        Placed on <?php echo date('F j, Y g:i A', strtotime($order['created_at'])); ?>
                    </p>
                </div>
                <div>
                    <span class="status-badge status-<?php echo strtolower($order['order_status']); ?>">
                        <?php echo ucfirst($order['order_status']); ?>
                    </span>
                </div>
            </div>
            
            <div class="order-details-layout">
                <div class="order-items-section">
                    <h2>Order Items</h2>
                    <div class="order-items-list">
                        <?php foreach ($order['items'] as $item): ?>
                            <div class="order-item-card">
                                <img src="<?php echo htmlspecialchars($item['image_url']); ?>" 
                                     alt="<?php echo htmlspecialchars($item['meme_name']); ?>"
                                     onerror="this.src='assets/images/placeholder.jpg'">
                                <div class="item-details">
                                    <h3><?php echo htmlspecialchars($item['meme_name']); ?></h3>
                                    <p class="category"><?php echo htmlspecialchars($item['category']); ?></p>
                                    <p class="quantity">Quantity: <?php echo $item['quantity']; ?></p>
                                </div>
                                <div class="item-price">
                                    <?php echo formatCurrency($item['price'] * $item['quantity']); ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div class="order-summary-section">
                    <div class="summary-card">
                        <h2>Order Summary</h2>
                        
                        <div class="summary-row">
                            <span>Subtotal</span>
                            <span><?php echo formatCurrency($order['total_amount']); ?></span>
                        </div>
                        <div class="summary-row">
                            <span>Shipping</span>
                            <span>Free</span>
                        </div>
                        <div class="summary-row total">
                            <span>Total</span>
                            <span><?php echo formatCurrency($order['total_amount']); ?></span>
                        </div>
                    </div>
                    
                    <div class="shipping-card">
                        <h2>Shipping Address</h2>
                        <p><?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?></p>
                    </div>
                    
                    <div class="order-actions">
                        <a href="orders.php" class="btn btn-outline btn-block">
                            <i class="fas fa-arrow-left"></i> Back to Orders
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>

