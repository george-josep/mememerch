<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/upload_functions.php';

// Simple admin check
if (!isLoggedIn() || $_SESSION['username'] !== 'admin') {
    redirect(SITE_URL . 'index.php');
}

if (!isset($_GET['id'])) {
    redirect(SITE_URL . 'admin/products.php');
}

$productId = (int)$_GET['id'];
$pageTitle = 'Edit Product';

// Get product details
$conn = getDBConnection();
$stmt = $conn->prepare("SELECT * FROM memes WHERE meme_id = ?");
$stmt->bind_param("i", $productId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $stmt->close();
    closeDBConnection($conn);
    redirect(SITE_URL . 'admin/products.php');
}

$product = $result->fetch_assoc();
$stmt->close();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $memeName = sanitize($_POST['meme_name'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $category = sanitize($_POST['category'] ?? '');
    $stock = intval($_POST['stock'] ?? 0);
    
    // Handle file upload if new image is uploaded
    $imageUrl = $product['image_url']; // Keep existing image by default
    
    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
        $uploadResult = uploadFile($_FILES['product_image'], 'products/');
        if ($uploadResult['success']) {
            // Delete old image if it's in uploads folder
            if (strpos($product['image_url'], 'uploads/') === 0) {
                deleteFile($product['image_url']);
            }
            $imageUrl = $uploadResult['filename'];
        } else {
            $error = $uploadResult['message'];
        }
    }
    
    // Validation
    if (empty($memeName) || empty($description) || empty($category)) {
        $error = 'Please fill in all required fields';
    } elseif ($price <= 0) {
        $error = 'Price must be greater than 0';
    } elseif ($stock < 0) {
        $error = 'Stock cannot be negative';
    } else {
        $stmt = $conn->prepare("UPDATE memes SET meme_name = ?, description = ?, price = ?, image_url = ?, category = ?, stock = ? WHERE meme_id = ?");
        $stmt->bind_param("ssdssii", $memeName, $description, $price, $imageUrl, $category, $stock, $productId);
        
        if ($stmt->execute()) {
            $success = 'Product updated successfully!';
            // Refresh product data
            $product['meme_name'] = $memeName;
            $product['description'] = $description;
            $product['price'] = $price;
            $product['image_url'] = $imageUrl;
            $product['category'] = $category;
            $product['stock'] = $stock;
        } else {
            $error = 'Failed to update product: ' . $conn->error;
        }
        
        $stmt->close();
    }
}

// Get categories for dropdown
$result = $conn->query("SELECT DISTINCT category FROM memes ORDER BY category");
$categories = [];
while ($row = $result->fetch_assoc()) {
    $categories[] = $row['category'];
}
closeDBConnection($conn);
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
                <h1>Edit Product #<?php echo $product['meme_id']; ?></h1>
                <a href="products.php" class="btn btn-outline">
                    <i class="fas fa-arrow-left"></i> Back to Products
                </a>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <div class="admin-form-container">
                <form method="POST" action="" class="admin-form" enctype="multipart/form-data">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="meme_name">Product Name *</label>
                            <input type="text" id="meme_name" name="meme_name" required 
                                   value="<?php echo htmlspecialchars($product['meme_name']); ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="description">Description *</label>
                            <textarea id="description" name="description" rows="5" required><?php echo htmlspecialchars($product['description']); ?></textarea>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="category">Category *</label>
                            <select id="category" name="category" required>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo htmlspecialchars($cat); ?>" 
                                            <?php echo $product['category'] === $cat ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($cat); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row form-row-2">
                        <div class="form-group">
                            <label for="price">Price (₹) *</label>
                            <input type="number" id="price" name="price" step="0.01" min="0.01" required 
                                   value="<?php echo $product['price']; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="stock">Stock Quantity *</label>
                            <input type="number" id="stock" name="stock" min="0" required 
                                   value="<?php echo $product['stock']; ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Current Image</label>
                            <div style="margin-bottom: 1rem;">
                                <img src="<?php echo getFileUrl($product['image_url']); ?>" alt="Current" style="max-width: 200px; max-height: 200px; border-radius: 8px; border: 2px solid #e5e7eb;">
                            </div>
                            <label for="product_image">Update Product Image</label>
                            <input type="file" id="product_image" name="product_image" accept="image/*">
                            <small>Leave empty to keep current image. Upload new image to replace (Max 5MB, JPG/PNG/GIF)</small>
                            <div class="image-preview" id="imagePreview" style="display: none; margin-top: 1rem;">
                                <img id="previewImg" src="" alt="Preview" style="max-width: 300px; max-height: 300px; border-radius: 8px;">
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-save"></i> Update Product
                        </button>
                        <a href="products.php" class="btn btn-outline btn-lg">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </main>
    
    <script>
        // Image preview functionality
        document.getElementById('product_image').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('previewImg').src = e.target.result;
                    document.getElementById('imagePreview').style.display = 'block';
                }
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>
</html>

