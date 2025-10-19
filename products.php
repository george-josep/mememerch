<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/products.php';
require_once __DIR__ . '/includes/upload_functions.php';

$pageTitle = 'Products';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$category = isset($_GET['category']) ? sanitize($_GET['category']) : null;
$search = isset($_GET['search']) ? sanitize($_GET['search']) : null;

$result = getAllProducts($page, $category, $search);
$products = $result['products'];
$totalPages = $result['pages'];
$totalItems = $result['total'];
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
    
    <main class="products-page">
        <div class="container">
            <div class="page-header">
                <h1>All Products</h1>
                <p>Showing <?php echo count($products); ?> of <?php echo $totalItems; ?> products</p>
            </div>
            
            <div class="products-layout">
                <!-- Sidebar -->
                <aside class="products-sidebar">
                    <div class="sidebar-section">
                        <h3>Search</h3>
                        <form method="GET" action="" class="search-form">
                            <input type="text" name="search" placeholder="Search products..." 
                                   value="<?php echo htmlspecialchars($search ?? ''); ?>">
                            <button type="submit"><i class="fas fa-search"></i></button>
                        </form>
                    </div>
                    
                    <div class="sidebar-section">
                        <h3>Categories</h3>
                        <ul class="category-list">
                            <li><a href="products.php" class="<?php echo !$category ? 'active' : ''; ?>">All Categories</a></li>
                            <?php foreach ($categories as $cat): ?>
                                <li>
                                    <a href="products.php?category=<?php echo urlencode($cat); ?>" 
                                       class="<?php echo $category === $cat ? 'active' : ''; ?>">
                                        <?php echo htmlspecialchars($cat); ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </aside>
                
                <!-- Products Grid -->
                <div class="products-content">
                    <?php if (empty($products)): ?>
                        <div class="no-products">
                            <i class="fas fa-box-open"></i>
                            <h3>No products found</h3>
                            <p>Try adjusting your search or filters</p>
                        </div>
                    <?php else: ?>
                        <div class="products-grid">
                            <?php foreach ($products as $product): ?>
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
                                        <p class="product-description"><?php echo htmlspecialchars(substr($product['description'], 0, 80)) . '...'; ?></p>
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
                        
                        <!-- Pagination -->
                        <?php if ($totalPages > 1): ?>
                            <div class="pagination">
                                <?php if ($page > 1): ?>
                                    <a href="?page=<?php echo $page - 1; ?><?php echo $category ? '&category=' . urlencode($category) : ''; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>" 
                                       class="pagination-btn">
                                        <i class="fas fa-chevron-left"></i> Previous
                                    </a>
                                <?php endif; ?>
                                
                                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                    <?php if ($i == $page): ?>
                                        <span class="pagination-btn active"><?php echo $i; ?></span>
                                    <?php else: ?>
                                        <a href="?page=<?php echo $i; ?><?php echo $category ? '&category=' . urlencode($category) : ''; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>" 
                                           class="pagination-btn"><?php echo $i; ?></a>
                                    <?php endif; ?>
                                <?php endfor; ?>
                                
                                <?php if ($page < $totalPages): ?>
                                    <a href="?page=<?php echo $page + 1; ?><?php echo $category ? '&category=' . urlencode($category) : ''; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>" 
                                       class="pagination-btn">
                                        Next <i class="fas fa-chevron-right"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>
    
    <?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>

