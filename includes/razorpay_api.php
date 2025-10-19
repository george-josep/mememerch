<?php
// Razorpay API Helper Functions

require_once __DIR__ . '/../config/razorpay.php';

/**
 * Create a Razorpay order
 */
function createRazorpayOrder($amount, $currency = 'INR', $receipt = null) {
    $orderData = [
        'amount' => $amount * 100, // Convert to paise
        'currency' => $currency,
        'receipt' => $receipt ?: 'receipt_' . time(),
        'payment_capture' => 1
    ];
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, RAZORPAY_API_URL . 'orders');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($orderData));
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // For local development
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false); // For local development
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Basic ' . base64_encode(RAZORPAY_KEY_ID . ':' . RAZORPAY_KEY_SECRET)
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);
    
    if ($curlError) {
        return ['error' => 'cURL Error: ' . $curlError, 'response' => $response];
    }
    
    if ($httpCode === 200) {
        return json_decode($response, true);
    } else {
        return ['error' => 'HTTP Error ' . $httpCode, 'response' => $response, 'http_code' => $httpCode];
    }
}

/**
 * Verify Razorpay payment
 */
function verifyRazorpayPayment($razorpay_signature, $razorpay_payment_id, $razorpay_order_id) {
    $generated_signature = hash_hmac('sha256', $razorpay_order_id . "|" . $razorpay_payment_id, RAZORPAY_KEY_SECRET);
    return hash_equals($generated_signature, $razorpay_signature);
}

/**
 * Get Razorpay payment details
 */
function getRazorpayPaymentDetails($payment_id) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, RAZORPAY_API_URL . 'payments/' . $payment_id);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // For local development
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false); // For local development
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: Basic ' . base64_encode(RAZORPAY_KEY_ID . ':' . RAZORPAY_KEY_SECRET)
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode === 200) {
        return json_decode($response, true);
    } else {
        return ['error' => 'Failed to get payment details', 'response' => $response];
    }
}
?>
