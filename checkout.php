<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/razorpay.php';
require_once __DIR__ . '/includes/cart.php';
require_once __DIR__ . '/includes/orders.php';
require_once __DIR__ . '/includes/upload_functions.php';
require_once __DIR__ . '/includes/razorpay_api.php';

// Redirect to login if not logged in
if (!isLoggedIn()) {
    redirect(SITE_URL . 'auth/login.php?redirect=checkout.php');
}

$pageTitle = 'Checkout';
$userId = getCurrentUserId();
$cartItems = getCartItems($userId);

if (empty($cartItems)) {
    redirect(SITE_URL . 'cart.php');
}

$subtotal = getCartTotal($userId);
$shipping = 5.00;
$total = $subtotal + $shipping;

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $shippingAddress = sanitize($_POST['shipping_address'] ?? '');
    $paymentMethod = sanitize($_POST['payment_method'] ?? '');
    
    if (empty($shippingAddress)) {
        $error = 'Shipping address is required';
    } elseif ($paymentMethod === 'razorpay') {
        // Create Razorpay order
        $razorpayOrder = createRazorpayOrder($total, RAZORPAY_CURRENCY, 'order_' . time());
        
        if (isset($razorpayOrder['error'])) {
            $error = 'Failed to create payment order: ' . $razorpayOrder['error'];
        } else {
            // Store order data in session for verification
            $_SESSION['pending_order'] = [
                'shipping_address' => $shippingAddress,
                'payment_method' => $paymentMethod,
                'razorpay_order_id' => $razorpayOrder['id'],
                'total' => $total,
                'cart_items' => $cartItems
            ];
            
            // Redirect to Razorpay payment page
            $razorpayData = [
                'key' => RAZORPAY_KEY_ID,
                'amount' => $razorpayOrder['amount'],
                'currency' => $razorpayOrder['currency'],
                'order_id' => $razorpayOrder['id'],
                'name' => SITE_NAME,
                'description' => 'Meme Merchandise Order',
                'prefill' => [
                    'name' => $_SESSION['username'] ?? '',
                    'email' => $_SESSION['email'] ?? ''
                ],
                'theme' => [
                    'color' => '#007bff'
                ]
            ];
            
            // Store Razorpay data in session
            $_SESSION['razorpay_data'] = $razorpayData;
            redirect(SITE_URL . 'payment.php');
        }
    } else {
        // Handle other payment methods (PayPal, COD)
        $result = createOrder($userId, $shippingAddress, $cartItems, $paymentMethod);
        
        if ($result['success']) {
            redirect(SITE_URL . 'order-success.php?order_id=' . $result['order_id']);
        } else {
            $error = $result['message'];
        }
    }
}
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
    
    <main class="checkout-page">
        <div class="container">
            <h1 class="page-title">Checkout</h1>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <div class="checkout-layout">
                <div class="checkout-form-section">
                    <form method="POST" action="" class="checkout-form">
                        <div class="form-section">
                            <h2>Shipping Information</h2>
                            
                            <div class="form-group">
                                <label for="shipping_address">Shipping Address *</label>
                                <textarea id="shipping_address" name="shipping_address" rows="4" required 
                                          placeholder="Enter your complete shipping address"><?php echo htmlspecialchars($_POST['shipping_address'] ?? ''); ?></textarea>
                            </div>
                        </div>
                        
                        <div class="form-section">
                            <h2>Payment Method</h2>
                            <div class="payment-methods">
                                <label class="payment-option">
                                    <input type="radio" name="payment_method" value="razorpay" checked>
                                    <div class="payment-option-content">
                                        <i class="fab fa-cc-visa"></i>
                                        <span>Credit/Debit Card (Razorpay)</span>
                                    </div>
                                </label>
                                
                                <label class="payment-option">
                                    <input type="radio" name="payment_method" value="paypal">
                                    <div class="payment-option-content">
                                        <i class="fab fa-paypal"></i>
                                        <span>PayPal</span>
                                    </div>
                                </label>
                                
                                <label class="payment-option">
                                    <input type="radio" name="payment_method" value="cod">
                                    <div class="payment-option-content">
                                        <i class="fas fa-money-bill-wave"></i>
                                        <span>Cash on Delivery</span>
                                    </div>
                                </label>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-lg btn-block">
                            Place Order <i class="fas fa-arrow-right"></i>
                        </button>
                    </form>
                </div>
                
                <div class="order-summary-section">
                    <div class="summary-card">
                        <h2>Order Summary</h2>
                        
                        <div class="order-items">
                            <?php foreach ($cartItems as $item): ?>
                                <div class="order-item">
                                    <img src="<?php echo getFileUrl($item['image_url']); ?>" 
                                         alt="<?php echo htmlspecialchars($item['meme_name']); ?>"
                                         onerror="this.src='<?php echo SITE_URL; ?>assets/images/placeholder.jpg'">
                                    <div class="item-info">
                                        <h4><?php echo htmlspecialchars($item['meme_name']); ?></h4>
                                        <p>Qty: <?php echo $item['quantity']; ?> × <?php echo formatCurrency($item['price']); ?></p>
                                    </div>
                                    <span class="item-total"><?php echo formatCurrency($item['price'] * $item['quantity']); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <div class="summary-totals">
                            <div class="summary-row">
                                <span>Subtotal</span>
                                <span><?php echo formatCurrency($subtotal); ?></span>
                            </div>
                            <div class="summary-row">
                                <span>Shipping</span>
                                <span><?php echo formatCurrency($shipping); ?></span>
                            </div>
                            <div class="summary-row total">
                                <span>Total</span>
                                <span><?php echo formatCurrency($total); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>

