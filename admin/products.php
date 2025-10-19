<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/products.php';
require_once __DIR__ . '/../includes/upload_functions.php';

// Simple admin check
if (!isLoggedIn() || $_SESSION['username'] !== ADMIN_USERNAME) {
    redirect(SITE_URL . 'index.php');
}

$pageTitle = 'Manage Products';
$products = getAllProducts(1)['products'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="admin-body">
    <?php include __DIR__ . '/includes/admin-header.php'; ?>
    
    <main class="admin-main">
        <div class="admin-container">
            <div class="page-header">
                <h1>Manage Products</h1>
                <a href="product-add.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add New Product
                </a>
            </div>
            
            <div class="admin-table-container">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td><?php echo $product['meme_id']; ?></td>
                                <td>
                                    <img src="<?php echo getFileUrl($product['image_url']); ?>" 
                                         alt="<?php echo htmlspecialchars($product['meme_name']); ?>"
                                         class="admin-thumbnail">
                                </td>
                                <td><?php echo htmlspecialchars($product['meme_name']); ?></td>
                                <td><?php echo htmlspecialchars($product['category']); ?></td>
                                <td><?php echo formatCurrency($product['price']); ?></td>
                                <td><?php echo $product['stock']; ?></td>
                                <td class="actions">
                                    <a href="product-edit.php?id=<?php echo $product['meme_id']; ?>" 
                                       class="btn btn-sm btn-secondary">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button class="btn btn-sm btn-danger delete-product" 
                                            data-id="<?php echo $product['meme_id']; ?>">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
    
    <script>
        document.querySelectorAll('.delete-product').forEach(button => {
            button.addEventListener('click', function() {
                if (confirm('Are you sure you want to delete this product?')) {
                    const productId = this.dataset.id;
                    fetch('api/product-delete.php', {
                        method: 'POST',
                        headers: {'Content-Type': 'application/json'},
                        body: JSON.stringify({meme_id: productId})
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            location.reload();
                        } else {
                            alert('Failed to delete product');
                        }
                    });
                }
            });
        });
    </script>
</body>
</html>

