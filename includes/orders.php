<?php
// Order Functions

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/config.php';

/**
 * Create a new order
 */
function createOrder($userId, $shippingAddress, $cartItems, $paymentMethod = 'cod', $paymentId = null, $razorpayOrderId = null) {
    $conn = getDBConnection();
    
    // Calculate total amount
    $totalAmount = 0;
    foreach ($cartItems as $item) {
        $totalAmount += $item['price'] * $item['quantity'];
    }
    
    // Add shipping cost
    $totalAmount += 5.00; // ₹5 shipping
    
    // Determine order status based on payment method
    $orderStatus = ($paymentMethod === 'cod') ? 'pending' : 'confirmed';
    
    // Start transaction
    $conn->begin_transaction();
    
    try {
        // Create order
        $stmt = $conn->prepare("
            INSERT INTO orders (user_id, total_amount, shipping_address, order_status)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->bind_param("idss", $userId, $totalAmount, $shippingAddress, $orderStatus);
        $stmt->execute();
        $orderId = $conn->insert_id;
        $stmt->close();
        
        // Create order items
        $stmt = $conn->prepare("
            INSERT INTO order_items (order_id, meme_id, quantity, price)
            VALUES (?, ?, ?, ?)
        ");
        
        foreach ($cartItems as $item) {
            $stmt->bind_param("iiid", $orderId, $item['meme_id'], $item['quantity'], $item['price']);
            $stmt->execute();
        }
        $stmt->close();
        
        // Create payment record
        if ($paymentMethod === 'razorpay' && $paymentId) {
            $stmt = $conn->prepare("
                INSERT INTO payments (order_id, payment_method, amount, payment_status, transaction_id)
                VALUES (?, ?, ?, 'success', ?)
            ");
            $stmt->bind_param("iids", $orderId, $paymentMethod, $totalAmount, $paymentId);
            $stmt->execute();
            $stmt->close();
        } else {
            // For COD or other methods, create pending payment
            $stmt = $conn->prepare("
                INSERT INTO payments (order_id, payment_method, amount, payment_status)
                VALUES (?, ?, ?, 'pending')
            ");
            $stmt->bind_param("iid", $orderId, $paymentMethod, $totalAmount);
            $stmt->execute();
            $stmt->close();
        }
        
        // Clear cart
        $stmt = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $stmt->close();
        
        // Commit transaction
        $conn->commit();
        closeDBConnection($conn);
        
        return ['success' => true, 'order_id' => $orderId, 'message' => 'Order created successfully'];
        
    } catch (Exception $e) {
        // Rollback transaction
        $conn->rollback();
        closeDBConnection($conn);
        return ['success' => false, 'message' => 'Order creation failed: ' . $e->getMessage()];
    }
}

/**
 * Get user orders
 */
function getUserOrders($userId) {
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("
        SELECT order_id, total_amount, order_status, shipping_address, created_at
        FROM orders
        WHERE user_id = ?
        ORDER BY created_at DESC
    ");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $orders = [];
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
    
    $stmt->close();
    closeDBConnection($conn);
    
    return $orders;
}

/**
 * Get order details with items
 */
function getOrderDetails($orderId) {
    $conn = getDBConnection();
    
    // Get order info
    $stmt = $conn->prepare("SELECT * FROM orders WHERE order_id = ?");
    $stmt->bind_param("i", $orderId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        $stmt->close();
        closeDBConnection($conn);
        return null;
    }
    
    $order = $result->fetch_assoc();
    $stmt->close();
    
    // Get order items
    $stmt = $conn->prepare("
        SELECT oi.*, m.meme_name, m.image_url, m.category
        FROM order_items oi
        INNER JOIN memes m ON oi.meme_id = m.meme_id
        WHERE oi.order_id = ?
    ");
    $stmt->bind_param("i", $orderId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $items = [];
    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
    }
    
    $order['items'] = $items;
    
    $stmt->close();
    closeDBConnection($conn);
    
    return $order;
}

/**
 * Update order status
 */
function updateOrderStatus($orderId, $status) {
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("UPDATE orders SET order_status = ? WHERE order_id = ?");
    $stmt->bind_param("si", $status, $orderId);
    $stmt->execute();
    $stmt->close();
    
    closeDBConnection($conn);
    return ['success' => true, 'message' => 'Order status updated'];
}

/**
 * Get all orders (admin function)
 */
function getAllOrders($status = null) {
    $conn = getDBConnection();
    
    $query = "
        SELECT o.*, u.username, u.email
        FROM orders o
        INNER JOIN users u ON o.user_id = u.user_id
    ";
    
    if ($status) {
        $query .= " WHERE o.order_status = ?";
        $stmt = $conn->prepare($query . " ORDER BY o.created_at DESC");
        $stmt->bind_param("s", $status);
    } else {
        $stmt = $conn->prepare($query . " ORDER BY o.created_at DESC");
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    $orders = [];
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
    
    $stmt->close();
    closeDBConnection($conn);
    
    return $orders;
}
?>

