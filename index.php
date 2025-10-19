<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/products.php';
require_once __DIR__ . '/includes/upload_functions.php';

$pageTitle = 'Home';
$featuredProducts = getFeaturedProducts(6);
$categories = getAllCategories();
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
    
    <main>
        <!-- Hero Section -->
        <section class="hero">
            <div class="container">
                <div class="hero-content">
                    <h1>Welcome to Meme Merchandise!</h1>
                    <p>Get your favorite memes on t-shirts, mugs, posters, and more!</p>
                    <a href="products.php" class="btn btn-primary btn-lg">Shop Now</a>
                </div>
            </div>
        </section>
        
        <!-- Categories Section -->
        <section class="categories-section">
            <div class="container">
                <h2 class="section-title">Shop by Category</h2>
                <div class="categories-grid">
                    <?php foreach ($categories as $category): ?>
                        <a href="products.php?category=<?php echo urlencode($category); ?>" class="category-card">
                            <i class="fas fa-tag"></i>
                            <h3><?php echo htmlspecialchars($category); ?></h3>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        
        <!-- Featured Products Section -->
        <section class="featured-section">
            <div class="container">
                <h2 class="section-title">Featured Products</h2>
                <div class="products-grid">
                    <?php foreach ($featuredProducts as $product): ?>
                        <div class="product-card">
                            <div class="product-image">
                                <img src="<?php echo getFileUrl($product['image_url']); ?>" 
                                     alt="<?php echo htmlspecialchars($product['meme_name']); ?>"
                                     onerror="this.src='<?php echo SITE_URL; ?>assets/images/placeholder.jpg'">
                                <div class="product-overlay">
                                    <a href="product-details.php?id=<?php echo $product['meme_id']; ?>" 
                                       class="btn btn-primary">View Details</a>
                                </div>
                            </div>
                            <div class="product-info">
                                <h3><?php echo htmlspecialchars($product['meme_name']); ?></h3>
                                <p class="product-category"><?php echo htmlspecialchars($product['category']); ?></p>
                                <div class="product-footer">
                                    <span class="product-price"><?php echo formatCurrency($product['price']); ?></span>
                                    <?php if (isLoggedIn()): ?>
                                        <button class="btn btn-secondary add-to-cart" 
                                                data-id="<?php echo $product['meme_id']; ?>">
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
                    <?php endforeach; ?>
                </div>
                <div class="text-center">
                    <a href="products.php" class="btn btn-outline">View All Products</a>
                </div>
            </div>
        </section>
        
        <!-- Why Choose Us Section -->
        <section class="features-section">
            <div class="container">
                <h2 class="section-title">Why Choose Us?</h2>
                <div class="features-grid">
                    <div class="feature-card">
                        <i class="fas fa-shipping-fast"></i>
                        <h3>Fast Shipping</h3>
                        <p>Get your orders delivered quickly and safely</p>
                    </div>
                    <div class="feature-card">
                        <i class="fas fa-shield-alt"></i>
                        <h3>Secure Payment</h3>
                        <p>Your payment information is always protected</p>
                    </div>
                    <div class="feature-card">
                        <i class="fas fa-undo"></i>
                        <h3>Easy Returns</h3>
                        <p>Hassle-free returns within 30 days</p>
                    </div>
                    <div class="feature-card">
                        <i class="fas fa-headset"></i>
                        <h3>24/7 Support</h3>
                        <p>Our team is always here to help you</p>
                    </div>
                </div>
            </div>
        </section>
    </main>
    
    <?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>

