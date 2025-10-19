<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/products.php';
require_once __DIR__ . '/includes/upload_functions.php';

if (!isset($_GET['id'])) {
    redirect(SITE_URL . 'products.php');
}

$productId = (int)$_GET['id'];
$product = getProductById($productId);

if (!$product) {
    redirect(SITE_URL . 'products.php');
}

$pageTitle = $product['meme_name'];
$relatedProducts = getFeaturedProducts(4);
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
    
    <main class="product-details-page">
        <div class="container">
            <nav class="breadcrumb">
                <a href="index.php">Home</a>
                <span>/</span>
                <a href="products.php">Products</a>
                <span>/</span>
                <span><?php echo htmlspecialchars($product['meme_name']); ?></span>
            </nav>
            
            <div class="product-details-layout">
                <div class="product-images">
                    <div class="main-image">
                        <img src="<?php echo getFileUrl($product['image_url']); ?>" 
                             alt="<?php echo htmlspecialchars($product['meme_name']); ?>"
                             onerror="this.src='<?php echo SITE_URL; ?>assets/images/placeholder.jpg'">
                    </div>
                </div>
                
                <div class="product-info">
                    <span class="product-category"><?php echo htmlspecialchars($product['category']); ?></span>
                    <h1><?php echo htmlspecialchars($product['meme_name']); ?></h1>
                    
                    <div class="product-price">
                        <span class="current-price"><?php echo formatCurrency($product['price']); ?></span>
                    </div>
                    
                    <div class="product-description">
                        <h3>Description</h3>
                        <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                    </div>
                    
                    <div class="product-meta">
                        <div class="meta-item">
                            <i class="fas fa-box"></i>
                            <span>In Stock: <?php echo $product['stock']; ?> units</span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-shipping-fast"></i>
                            <span>Free shipping on orders over $50</span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-undo"></i>
                            <span>30-day return policy</span>
                        </div>
                    </div>
                    
                    <div class="product-actions">
                        <?php if (isLoggedIn()): ?>
                            <div class="quantity-selector">
                                <label>Quantity:</label>
                                <div class="quantity-controls">
                                    <button class="qty-btn decrease">-</button>
                                    <input type="number" id="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>">
                                    <button class="qty-btn increase">+</button>
                                </div>
                            </div>
                            
                            <button class="btn btn-primary btn-lg add-to-cart-btn" data-id="<?php echo $product['meme_id']; ?>">
                                <i class="fas fa-shopping-cart"></i> Add to Cart
                            </button>
                        <?php else: ?>
                            <a href="auth/login.php" class="btn btn-primary btn-lg">
                                <i class="fas fa-sign-in-alt"></i> Login to Purchase
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Related Products -->
            <section class="related-products">
                <h2 class="section-title">You May Also Like</h2>
                <div class="products-grid">
                    <?php foreach ($relatedProducts as $related): ?>
                        <?php if ($related['meme_id'] != $product['meme_id']): ?>
                            <div class="product-card">
                                <div class="product-image">
                                    <img src="<?php echo getFileUrl($related['image_url']); ?>" 
                                         alt="<?php echo htmlspecialchars($related['meme_name']); ?>"
                                         onerror="this.src='<?php echo SITE_URL; ?>assets/images/placeholder.jpg'">
                                    <div class="product-overlay">
                                        <a href="product-details.php?id=<?php echo $related['meme_id']; ?>" 
                                           class="btn btn-primary">View Details</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <h3><?php echo htmlspecialchars($related['meme_name']); ?></h3>
                                    <p class="product-category"><?php echo htmlspecialchars($related['category']); ?></p>
                                    <div class="product-footer">
                                        <span class="product-price"><?php echo formatCurrency($related['price']); ?></span>
                                        <?php if (isLoggedIn()): ?>
                                            <button class="btn btn-secondary add-to-cart" 
                                                    data-id="<?php echo $related['meme_id']; ?>">
                                                <i class="fas fa-shopping-cart"></i>
                                            </button>
                                        <?php else: ?>
                                            <a href="auth/login.php" class="btn btn-secondary">
                                                <i class="fas fa-shopping-cart"></i>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </section>
        </div>
    </main>
    
    <?php include __DIR__ . '/includes/footer.php'; ?>
    
    <script>
        // Quantity controls
        const qtyInput = document.getElementById('quantity');
        const decreaseBtn = document.querySelector('.quantity-controls .decrease');
        const increaseBtn = document.querySelector('.quantity-controls .increase');
        const maxStock = <?php echo $product['stock']; ?>;
        
        decreaseBtn?.addEventListener('click', () => {
            let currentQty = parseInt(qtyInput.value) || 1;
            if (currentQty > 1) {
                qtyInput.value = currentQty - 1;
            }
        });
        
        increaseBtn?.addEventListener('click', () => {
            let currentQty = parseInt(qtyInput.value) || 1;
            if (currentQty < maxStock) {
                qtyInput.value = currentQty + 1;
            }
        });
        
        // Ensure quantity stays within bounds
        qtyInput?.addEventListener('input', () => {
            let value = parseInt(qtyInput.value) || 1;
            if (value < 1) {
                qtyInput.value = 1;
            } else if (value > maxStock) {
                qtyInput.value = maxStock;
            }
        });
        
        // Add to cart
        document.querySelector('.add-to-cart-btn')?.addEventListener('click', function() {
            const memeId = this.dataset.id;
            const quantity = parseInt(qtyInput.value);
            
            fetch('api/cart-add.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({meme_id: memeId, quantity: quantity})
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification('Item added to cart!', 'success');
                    setTimeout(() => {
                        window.location.href = 'cart.php';
                    }, 1500);
                } else {
                    showNotification(data.message || 'Failed to add item', 'error');
                }
            });
        });
        
        function showNotification(message, type) {
            const notification = document.createElement('div');
            notification.className = `notification notification-${type}`;
            notification.textContent = message;
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.remove();
            }, 3000);
        }
    </script>
</body>
</html>

