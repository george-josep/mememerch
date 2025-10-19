<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/orders.php';

// Simple admin check
if (!isLoggedIn() || $_SESSION['username'] !== ADMIN_USERNAME) {
    redirect(SITE_URL . 'index.php');
}

if (!isset($_GET['id'])) {
    redirect(SITE_URL . 'admin/orders.php');
}

$orderId = (int)$_GET['id'];
$order = getOrderDetails($orderId);

if (!$order) {
    redirect(SITE_URL . 'admin/orders.php');
}

$pageTitle = 'Order #' . $order['order_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="admin-body">
    <?php include __DIR__ . '/includes/admin-header.php'; ?>
    
    <main class="admin-main">
        <div class="admin-container">
            <div class="page-header">
                <h1>Order #<?php echo $order['order_id']; ?></h1>
                <a href="orders.php" class="btn btn-outline">
                    <i class="fas fa-arrow-left"></i> Back to Orders
                </a>
            </div>
            
            <div class="order-details-layout">
                <div class="order-items-section">
                    <h2>Order Items</h2>
                    <div class="order-items-list">
                        <?php foreach ($order['items'] as $item): ?>
                            <div class="order-item-card">
                                <img src="../<?php echo htmlspecialchars($item['image_url']); ?>" 
                                     alt="<?php echo htmlspecialchars($item['meme_name']); ?>"
                                     onerror="this.src='../assets/images/placeholder.jpg'">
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
                            <span>Order Status</span>
                            <select class="status-select" id="orderStatus" data-order-id="<?php echo $order['order_id']; ?>">
                                <option value="pending" <?php echo $order['order_status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="processing" <?php echo $order['order_status'] == 'processing' ? 'selected' : ''; ?>>Processing</option>
                                <option value="shipped" <?php echo $order['order_status'] == 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                                <option value="delivered" <?php echo $order['order_status'] == 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                                <option value="cancelled" <?php echo $order['order_status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                            </select>
                        </div>
                        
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
                </div>
            </div>
        </div>
    </main>
    
    <script>
        document.getElementById('orderStatus').addEventListener('change', function() {
            const orderId = this.dataset.orderId;
            const newStatus = this.value;
            
            fetch('api/order-status-update.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({order_id: orderId, status: newStatus})
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Order status updated successfully');
                } else {
                    alert('Failed to update order status');
                }
            });
        });
    </script>
</body>
</html>

