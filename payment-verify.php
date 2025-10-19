<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/razorpay.php';
require_once __DIR__ . '/includes/cart.php';
require_once __DIR__ . '/includes/orders.php';
require_once __DIR__ . '/includes/razorpay_api.php';

// Redirect to login if not logged in
if (!isLoggedIn()) {
    redirect(SITE_URL . 'auth/login.php');
}

// Check if we have pending order data
if (!isset($_SESSION['pending_order'])) {
    redirect(SITE_URL . 'checkout.php');
}

$userId = getCurrentUserId();
$pendingOrder = $_SESSION['pending_order'];

// Get payment parameters
$razorpay_payment_id = $_GET['razorpay_payment_id'] ?? '';
$razorpay_order_id = $_GET['razorpay_order_id'] ?? '';
$razorpay_signature = $_GET['razorpay_signature'] ?? '';

if (empty($razorpay_payment_id) || empty($razorpay_order_id) || empty($razorpay_signature)) {
    redirect(SITE_URL . 'checkout.php?error=missing_payment_data');
}

// Verify the payment signature
$isValid = verifyRazorpayPayment($razorpay_signature, $razorpay_payment_id, $razorpay_order_id);

if ($isValid) {
    // Payment is valid, create the order
    $result = createOrder(
        $userId, 
        $pendingOrder['shipping_address'], 
        $pendingOrder['cart_items'], 
        'razorpay',
        $razorpay_payment_id,
        $razorpay_order_id
    );
    
    if ($result['success']) {
        // Clear pending order data
        unset($_SESSION['pending_order']);
        unset($_SESSION['razorpay_data']);
        
        // Redirect to success page
        redirect(SITE_URL . 'order-success.php?order_id=' . $result['order_id'] . '&payment_id=' . $razorpay_payment_id);
    } else {
        // Order creation failed
        redirect(SITE_URL . 'checkout.php?error=order_creation_failed');
    }
} else {
    // Payment verification failed
    redirect(SITE_URL . 'checkout.php?error=payment_verification_failed');
}
?>
