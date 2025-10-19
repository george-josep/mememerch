<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/razorpay.php';
require_once __DIR__ . '/includes/cart.php';
require_once __DIR__ . '/includes/orders.php';

// Redirect to login if not logged in
if (!isLoggedIn()) {
    redirect(SITE_URL . 'auth/login.php?redirect=payment.php');
}

// Check if we have pending order data
if (!isset($_SESSION['pending_order']) || !isset($_SESSION['razorpay_data'])) {
    redirect(SITE_URL . 'checkout.php');
}

$pageTitle = 'Payment';
$razorpayData = $_SESSION['razorpay_data'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
</head>
<body>
    <?php include __DIR__ . '/includes/header.php'; ?>
    
    <main class="payment-page">
        <div class="container">
            <div class="payment-container">
                <div class="payment-header">
                    <h1>Complete Your Payment</h1>
                    <p>Secure payment powered by Razorpay</p>
                </div>
                
                <div class="payment-summary">
                    <h3>Order Summary</h3>
                    <div class="summary-details">
                        <p><strong>Amount:</strong> ₹<?php echo number_format($razorpayData['amount'] / 100, 2); ?></p>
                        <p><strong>Order ID:</strong> <?php echo $razorpayData['order_id']; ?></p>
                    </div>
                </div>
                
                <div class="payment-actions">
                    <button id="pay-button" class="btn btn-primary btn-lg">
                        <i class="fas fa-credit-card"></i> Pay Now
                    </button>
                    <a href="checkout.php" class="btn btn-outline">
                        <i class="fas fa-arrow-left"></i> Back to Checkout
                    </a>
                </div>
                
                <div class="payment-security">
                    <p><i class="fas fa-shield-alt"></i> Your payment is secured by Razorpay</p>
                </div>
            </div>
        </div>
    </main>
    
    <script>
        var options = <?php echo json_encode($razorpayData); ?>;
        
        options.handler = function (response) {
            // Redirect to payment verification
            window.location.href = '<?php echo SITE_URL; ?>payment-verify.php?razorpay_payment_id=' + response.razorpay_payment_id + '&razorpay_order_id=' + response.razorpay_order_id + '&razorpay_signature=' + response.razorpay_signature;
        };
        
        options.modal = {
            ondismiss: function() {
                // Redirect back to checkout if user closes payment modal
                window.location.href = '<?php echo SITE_URL; ?>checkout.php';
            }
        };
        
        var rzp = new Razorpay(options);
        
        document.getElementById('pay-button').onclick = function(e) {
            rzp.open();
            e.preventDefault();
        };
        
        // Auto-open payment modal
        rzp.open();
    </script>
    
    <?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
