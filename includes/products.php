<?php
// Product Functions

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/config.php';

/**
 * Get all products with optional pagination and filters
 */
function getAllProducts($page = 1, $category = null, $search = null) {
    $conn = getDBConnection();
    
    $offset = ($page - 1) * ITEMS_PER_PAGE;
    $limit = ITEMS_PER_PAGE;
    
    $whereClause = "WHERE 1=1";
    $params = [];
    $types = "";
    
    if ($category) {
        $whereClause .= " AND category = ?";
        $params[] = $category;
        $types .= "s";
    }
    
    if ($search) {
        $whereClause .= " AND (meme_name LIKE ? OR description LIKE ?)";
        $searchTerm = "%$search%";
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $types .= "ss";
    }
    
    // Get total count
    $countStmt = $conn->prepare("SELECT COUNT(*) as total FROM memes $whereClause");
    if (!empty($params)) {
        $countStmt->bind_param($types, ...$params);
    }
    $countStmt->execute();
    $countResult = $countStmt->get_result();
    $totalItems = $countResult->fetch_assoc()['total'];
    $countStmt->close();
    
    // Get products
    $stmt = $conn->prepare("
        SELECT meme_id, meme_name, description, price, image_url, category, stock, created_at
        FROM memes
        $whereClause
        ORDER BY created_at DESC
        LIMIT ? OFFSET ?
    ");
    
    $params[] = $limit;
    $params[] = $offset;
    $types .= "ii";
    
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $products = [];
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
    
    $stmt->close();
    closeDBConnection($conn);
    
    return [
        'products' => $products,
        'total' => $totalItems,
        'pages' => ceil($totalItems / ITEMS_PER_PAGE)
    ];
}

/**
 * Get product by ID
 */
function getProductById($memeId) {
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("SELECT * FROM memes WHERE meme_id = ?");
    $stmt->bind_param("i", $memeId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        $stmt->close();
        closeDBConnection($conn);
        return null;
    }
    
    $product = $result->fetch_assoc();
    $stmt->close();
    closeDBConnection($conn);
    
    return $product;
}

/**
 * Get all categories
 */
function getAllCategories() {
    $conn = getDBConnection();
    
    $result = $conn->query("SELECT DISTINCT category FROM memes ORDER BY category");
    
    $categories = [];
    while ($row = $result->fetch_assoc()) {
        $categories[] = $row['category'];
    }
    
    closeDBConnection($conn);
    return $categories;
}

/**
 * Get featured products (newest products)
 */
function getFeaturedProducts($limit = 6) {
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("
        SELECT meme_id, meme_name, description, price, image_url, category, stock
        FROM memes
        ORDER BY created_at DESC
        LIMIT ?
    ");
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $products = [];
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
    
    $stmt->close();
    closeDBConnection($conn);
    
    return $products;
}

/**
 * Check if product is in stock
 */
function isProductInStock($memeId, $quantity = 1) {
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("SELECT stock FROM memes WHERE meme_id = ?");
    $stmt->bind_param("i", $memeId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        $stmt->close();
        closeDBConnection($conn);
        return false;
    }
    
    $product = $result->fetch_assoc();
    $stmt->close();
    closeDBConnection($conn);
    
    return $product['stock'] >= $quantity;
}
?>

