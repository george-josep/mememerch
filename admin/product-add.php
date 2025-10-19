<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/upload_functions.php';

// Simple admin check
if (!isLoggedIn() || $_SESSION['username'] !== 'admin') {
    redirect(SITE_URL . 'index.php');
}

$pageTitle = 'Add New Product';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $memeName = sanitize($_POST['meme_name'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $category = sanitize($_POST['category'] ?? '');
    $stock = intval($_POST['stock'] ?? 0);
    
    // Handle file upload
    $imageUrl = '';
    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
        $uploadResult = uploadFile($_FILES['product_image'], 'products/');
        if ($uploadResult['success']) {
            $imageUrl = $uploadResult['filename'];
        } else {
            $error = $uploadResult['message'];
        }
    } else {
        // Use placeholder if no image uploaded
        $imageUrl = 'assets/images/placeholder.jpg';
    }
    
    // Validation
    if (empty($memeName) || empty($description) || empty($category)) {
        $error = 'Please fill in all required fields';
    } elseif ($price <= 0) {
        $error = 'Price must be greater than 0';
    } elseif ($stock < 0) {
        $error = 'Stock cannot be negative';
    } elseif (empty($imageUrl)) {
        $error = 'Please upload a product image';
    } else {
        $conn = getDBConnection();
        $stmt = $conn->prepare("INSERT INTO memes (meme_name, description, price, image_url, category, stock) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdssi", $memeName, $description, $price, $imageUrl, $category, $stock);
        
        if ($stmt->execute()) {
            $success = 'Product added successfully!';
            // Clear form
            $_POST = [];
        } else {
            $error = 'Failed to add product: ' . $conn->error;
        }
        
        $stmt->close();
        closeDBConnection($conn);
    }
}

// Get categories for dropdown
$conn = getDBConnection();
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
                <h1>Add New Product</h1>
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
                                   value="<?php echo htmlspecialchars($_POST['meme_name'] ?? ''); ?>"
                                   placeholder="e.g., Distracted Boyfriend T-Shirt">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="description">Description *</label>
                            <textarea id="description" name="description" rows="5" required 
                                      placeholder="Enter product description"><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="category">Category *</label>
                            <select id="category" name="category" required>
                                <option value="">Select a category</option>
                                <?php 
                                // Get existing categories from database
                                $dbCategories = $categories;
                                // Add default categories if not already present
                                $defaultCategories = ['T-shirt', 'Mug', 'Poster', 'Hoodie', 'Accessories'];
                                $allCategories = array_unique(array_merge($dbCategories, $defaultCategories));
                                sort($allCategories);
                                
                                foreach ($allCategories as $cat): 
                                ?>
                                    <option value="<?php echo htmlspecialchars($cat); ?>" 
                                            <?php echo (isset($_POST['category']) && $_POST['category'] === $cat) ? 'selected' : ''; ?>>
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
                                   value="<?php echo htmlspecialchars($_POST['price'] ?? ''); ?>"
                                   placeholder="0.00">
                        </div>
                        
                        <div class="form-group">
                            <label for="stock">Stock Quantity *</label>
                            <input type="number" id="stock" name="stock" min="0" required 
                                   value="<?php echo htmlspecialchars($_POST['stock'] ?? 0); ?>"
                                   placeholder="0">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="product_image">Product Image *</label>
                            <input type="file" id="product_image" name="product_image" accept="image/*" required>
                            <small>Upload a product image (Max 5MB, JPG/PNG/GIF)</small>
                            <div class="image-preview" id="imagePreview" style="display: none; margin-top: 1rem;">
                                <img id="previewImg" src="" alt="Preview" style="max-width: 300px; max-height: 300px; border-radius: 8px;">
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-plus"></i> Add Product
                        </button>
                        <a href="products.php" class="btn btn-outline btn-lg">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
            
            <div class="help-section">
                <h3>Tips for Adding Products:</h3>
                <ul>
                    <li>Use descriptive product names that include the meme reference</li>
                    <li>Write detailed descriptions highlighting key features</li>
                    <li>Choose appropriate categories (T-shirt, Mug, Poster, Hoodie, Accessories)</li>
                    <li>Set realistic prices in Indian Rupees</li>
                    <li>Enter stock quantity (0 if out of stock)</li>
                    <li>Upload product images (JPG, PNG, or GIF format)</li>
                    <li>Images will be saved in <code>uploads/products/</code> folder</li>
                </ul>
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

