<?php
// Razorpay Configuration
// Test credentials - Replace with live credentials for production

if (!defined('RAZORPAY_KEY_ID')) {
    define('RAZORPAY_KEY_ID', 'rzp_test_RVF3WtuTTANHtS');
}
if (!defined('RAZORPAY_KEY_SECRET')) {
    define('RAZORPAY_KEY_SECRET', 'xDaVXPoQy8qN7A9Zs2rljIIU');
}
if (!defined('RAZORPAY_WEBHOOK_SECRET')) {
    define('RAZORPAY_WEBHOOK_SECRET', 'YOUR_WEBHOOK_SECRET'); // Optional: for webhook verification
}

// Razorpay API endpoints
if (!defined('RAZORPAY_API_URL')) {
    define('RAZORPAY_API_URL', 'https://api.razorpay.com/v1/');
}

// Currency settings
if (!defined('RAZORPAY_CURRENCY')) {
    define('RAZORPAY_CURRENCY', 'INR');
}

// Payment methods
if (!defined('RAZORPAY_PAYMENT_METHODS')) {
    define('RAZORPAY_PAYMENT_METHODS', [
        'card',
        'netbanking',
        'wallet',
        'upi',
        'emi'
    ]);
}

?>
