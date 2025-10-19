<?php
// Shopping Cart Functions

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/config.php';

/**
 * Add item to cart
 */
function addToCart($userId, $memeId, $quantity = 1) {
    $conn = getDBConnection();
    
    // Check if item already exists in cart
    $stmt = $conn->prepare("SELECT cart_id, quantity FROM cart WHERE user_id = ? AND meme_id = ?");
    $stmt->bind_param("ii", $userId, $memeId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        // Update quantity by adding the new quantity to existing
        $cartItem = $result->fetch_assoc();
        $newQuantity = $cartItem['quantity'] + $quantity;
        
        $stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE cart_id = ?");
        $stmt->bind_param("ii", $newQuantity, $cartItem['cart_id']);
        $stmt->execute();
        $stmt->close();
    } else {
        // Insert new item
        $stmt = $conn->prepare("INSERT INTO cart (user_id, meme_id, quantity) VALUES (?, ?, ?)");
        $stmt->bind_param("iii", $userId, $memeId, $quantity);
        $stmt->execute();
        $stmt->close();
    }
    
    closeDBConnection($conn);
    return ['success' => true, 'message' => 'Item added to cart'];
}

/**
 * Get cart items for a user
 */
function getCartItems($userId) {
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("
        SELECT c.cart_id, c.quantity, c.added_at, 
               m.meme_id, m.meme_name, m.price, m.image_url, m.category
        FROM cart c
        INNER JOIN memes m ON c.meme_id = m.meme_id
        WHERE c.user_id = ?
        ORDER BY c.added_at DESC
    ");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $items = [];
    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
    }
    
    $stmt->close();
    closeDBConnection($conn);
    
    return $items;
}

/**
 * Update cart item quantity
 */
function updateCartItem($cartId, $quantity) {
    $conn = getDBConnection();
    
    if ($quantity <= 0) {
        // Remove item if quantity is 0 or less
        removeCartItem($cartId);
        return ['success' => true, 'message' => 'Item removed from cart'];
    }
    
    $stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE cart_id = ?");
    $stmt->bind_param("ii", $quantity, $cartId);
    $stmt->execute();
    $stmt->close();
    
    closeDBConnection($conn);
    return ['success' => true, 'message' => 'Cart updated'];
}

/**
 * Remove item from cart
 */
function removeCartItem($cartId) {
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("DELETE FROM cart WHERE cart_id = ?");
    $stmt->bind_param("i", $cartId);
    $stmt->execute();
    $stmt->close();
    
    closeDBConnection($conn);
    return ['success' => true, 'message' => 'Item removed from cart'];
}

/**
 * Clear cart for a user
 */
function clearCart($userId) {
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $stmt->close();
    
    closeDBConnection($conn);
    return ['success' => true, 'message' => 'Cart cleared'];
}

/**
 * Get cart count for a user
 */
function getCartCount($userId) {
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("SELECT SUM(quantity) as total FROM cart WHERE user_id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    
    $stmt->close();
    closeDBConnection($conn);
    
    return $row['total'] ?? 0;
}

/**
 * Get cart total for a user
 */
function getCartTotal($userId) {
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("
        SELECT SUM(c.quantity * m.price) as total
        FROM cart c
        INNER JOIN memes m ON c.meme_id = m.meme_id
        WHERE c.user_id = ?
    ");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    
    $stmt->close();
    closeDBConnection($conn);
    
    return $row['total'] ?? 0;
}
?>

