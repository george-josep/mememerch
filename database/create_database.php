<?php
/**
 * Database Creation Script
 * Run this file once to create the database and all tables
 * Access: http://localhost/com/database/create_database.php
 */

// Database configuration
$host = 'localhost';
$user = 'root';
$pass = '';
$database_name = 'meme_merchandise';

echo "<h1>Database Creation Script</h1>";
echo "<p>Creating database and tables...</p>";

try {
    // Connect to MySQL server (without selecting database)
    $conn = new mysqli($host, $user, $pass);
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    echo "<p>✓ Connected to MySQL server</p>";
    
    // Create database
    $sql = "CREATE DATABASE IF NOT EXISTS `$database_name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
    if ($conn->query($sql) === TRUE) {
        echo "<p>✓ Database '$database_name' created successfully</p>";
    } else {
        echo "<p>✗ Error creating database: " . $conn->error . "</p>";
    }
    
    // Select the database
    $conn->select_db($database_name);
    echo "<p>✓ Selected database '$database_name'</p>";
    
    // Create users table
    $sql = "CREATE TABLE IF NOT EXISTS `users` (
        `user_id` INT AUTO_INCREMENT PRIMARY KEY,
        `username` VARCHAR(100) NOT NULL,
        `email` VARCHAR(150) NOT NULL UNIQUE,
        `password` VARCHAR(255) NOT NULL,
        `phone` VARCHAR(20) DEFAULT NULL,
        `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
        INDEX `idx_email` (`email`),
        INDEX `idx_username` (`username`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    if ($conn->query($sql) === TRUE) {
        echo "<p>✓ Table 'users' created successfully</p>";
    } else {
        echo "<p>✗ Error creating users table: " . $conn->error . "</p>";
    }
    
    // Create memes table
    $sql = "CREATE TABLE IF NOT EXISTS `memes` (
        `meme_id` INT AUTO_INCREMENT PRIMARY KEY,
        `meme_name` VARCHAR(150) NOT NULL,
        `description` TEXT NOT NULL,
        `price` DECIMAL(10,2) NOT NULL,
        `image_url` VARCHAR(255) NOT NULL,
        `category` VARCHAR(100) NOT NULL,
        `stock` INT DEFAULT 100,
        `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
        INDEX `idx_category` (`category`),
        INDEX `idx_price` (`price`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    if ($conn->query($sql) === TRUE) {
        echo "<p>✓ Table 'memes' created successfully</p>";
    } else {
        echo "<p>✗ Error creating memes table: " . $conn->error . "</p>";
    }
    
    // Create cart table
    $sql = "CREATE TABLE IF NOT EXISTS `cart` (
        `cart_id` INT AUTO_INCREMENT PRIMARY KEY,
        `user_id` INT NOT NULL,
        `meme_id` INT NOT NULL,
        `quantity` INT NOT NULL DEFAULT 1,
        `added_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (`user_id`) REFERENCES `users`(`user_id`) ON DELETE CASCADE,
        FOREIGN KEY (`meme_id`) REFERENCES `memes`(`meme_id`) ON DELETE CASCADE,
        UNIQUE KEY `unique_cart_item` (`user_id`, `meme_id`),
        INDEX `idx_user_id` (`user_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    if ($conn->query($sql) === TRUE) {
        echo "<p>✓ Table 'cart' created successfully</p>";
    } else {
        echo "<p>✗ Error creating cart table: " . $conn->error . "</p>";
    }
    
    // Create orders table
    $sql = "CREATE TABLE IF NOT EXISTS `orders` (
        `order_id` INT AUTO_INCREMENT PRIMARY KEY,
        `user_id` INT NOT NULL,
        `total_amount` DECIMAL(10,2) NOT NULL,
        `order_status` VARCHAR(50) DEFAULT 'pending',
        `shipping_address` TEXT NOT NULL,
        `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (`user_id`) REFERENCES `users`(`user_id`) ON DELETE CASCADE,
        INDEX `idx_user_id` (`user_id`),
        INDEX `idx_order_status` (`order_status`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    if ($conn->query($sql) === TRUE) {
        echo "<p>✓ Table 'orders' created successfully</p>";
    } else {
        echo "<p>✗ Error creating orders table: " . $conn->error . "</p>";
    }
    
    // Create order_items table
    $sql = "CREATE TABLE IF NOT EXISTS `order_items` (
        `item_id` INT AUTO_INCREMENT PRIMARY KEY,
        `order_id` INT NOT NULL,
        `meme_id` INT NOT NULL,
        `quantity` INT NOT NULL,
        `price` DECIMAL(10,2) NOT NULL,
        FOREIGN KEY (`order_id`) REFERENCES `orders`(`order_id`) ON DELETE CASCADE,
        FOREIGN KEY (`meme_id`) REFERENCES `memes`(`meme_id`) ON DELETE CASCADE,
        INDEX `idx_order_id` (`order_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    if ($conn->query($sql) === TRUE) {
        echo "<p>✓ Table 'order_items' created successfully</p>";
    } else {
        echo "<p>✗ Error creating order_items table: " . $conn->error . "</p>";
    }
    
    // Create payments table
    $sql = "CREATE TABLE IF NOT EXISTS `payments` (
        `payment_id` INT AUTO_INCREMENT PRIMARY KEY,
        `order_id` INT NOT NULL,
        `payment_method` VARCHAR(50) NOT NULL,
        `amount` DECIMAL(10,2) NOT NULL,
        `payment_status` VARCHAR(50) DEFAULT 'pending',
        `transaction_id` VARCHAR(100) DEFAULT NULL,
        `payment_date` DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (`order_id`) REFERENCES `orders`(`order_id`) ON DELETE CASCADE,
        INDEX `idx_order_id` (`order_id`),
        INDEX `idx_payment_status` (`payment_status`),
        INDEX `idx_transaction_id` (`transaction_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    if ($conn->query($sql) === TRUE) {
        echo "<p>✓ Table 'payments' created successfully</p>";
    } else {
        echo "<p>✗ Error creating payments table: " . $conn->error . "</p>";
    }
    
    // Insert sample users
    $checkUsers = $conn->query("SELECT COUNT(*) as count FROM users");
    $userCount = $checkUsers->fetch_assoc()['count'];
    
    if ($userCount == 0) {
        $adminPassword = password_hash('admin', PASSWORD_DEFAULT);
        $userPassword = password_hash('password123', PASSWORD_DEFAULT);
        
        $sql = "INSERT INTO `users` (`username`, `email`, `password`, `phone`) VALUES
            ('admin', 'admin@meme.com', '$adminPassword', '1234567890'),
            ('John Doe', 'john@example.com', '$userPassword', '9876543210')";
        
        if ($conn->query($sql) === TRUE) {
            echo "<p>✓ Sample users inserted successfully</p>";
        } else {
            echo "<p>✗ Error inserting users: " . $conn->error . "</p>";
        }
    } else {
        echo "<p>⚠ Users already exist, skipping user insertion</p>";
    }
    
    // Insert sample products
    $checkProducts = $conn->query("SELECT COUNT(*) as count FROM memes");
    $productCount = $checkProducts->fetch_assoc()['count'];
    
    if ($productCount == 0) {
        $sql = "INSERT INTO `memes` (`meme_name`, `description`, `price`, `image_url`, `category`, `stock`) VALUES
            ('Distracted Boyfriend T-Shirt', 'Classic meme t-shirt featuring the iconic distracted boyfriend scene. 100% cotton, comfortable fit.', 19.99, 'assets/images/placeholder.jpg', 'T-shirt', 50),
            ('Drake Hotline Bling Mug', 'Premium ceramic mug with Drake meme design. Perfect for your morning coffee!', 12.99, 'assets/images/placeholder.jpg', 'Mug', 75),
            ('Woman Yelling at Cat Poster', 'High-quality poster print of the famous woman yelling at cat meme. 18x24 inches.', 9.99, 'assets/images/placeholder.jpg', 'Poster', 100),
            ('This is Fine Dog Hoodie', 'Cozy hoodie featuring the \"This is Fine\" dog meme. Available in multiple sizes.', 34.99, 'assets/images/placeholder.jpg', 'Hoodie', 40),
            ('Surprised Pikachu T-Shirt', 'Soft cotton t-shirt with the surprised Pikachu meme design.', 18.99, 'assets/images/placeholder.jpg', 'T-shirt', 60),
            ('Success Kid Mousepad', 'Ergonomic mousepad featuring the Success Kid meme. Non-slip base.', 8.99, 'assets/images/placeholder.jpg', 'Accessories', 80),
            ('Woman Yelling at Cat T-Shirt', 'Comfortable t-shirt with the classic woman yelling at cat meme.', 19.99, 'assets/images/placeholder.jpg', 'T-shirt', 55),
            ('Doge Coin Mug', 'Ceramic mug featuring the famous Doge meme. Holds 12oz.', 11.99, 'assets/images/placeholder.jpg', 'Mug', 70),
            ('Expanding Brain Poster', 'Funny expanding brain meme poster. Great for your room or office!', 10.99, 'assets/images/placeholder.jpg', 'Poster', 90),
            ('Roll Safe T-Shirt', 'Premium t-shirt with the Roll Safe meme design. 100% cotton.', 17.99, 'assets/images/placeholder.jpg', 'T-shirt', 45)";
        
        if ($conn->query($sql) === TRUE) {
            echo "<p>✓ Sample products inserted successfully</p>";
        } else {
            echo "<p>✗ Error inserting products: " . $conn->error . "</p>";
        }
    } else {
        echo "<p>⚠ Products already exist, skipping product insertion</p>";
    }
    
    echo "<hr>";
    echo "<h2>✓ Database Setup Complete!</h2>";
    echo "<p><strong>Database Name:</strong> $database_name</p>";
    echo "<p><strong>Tables Created:</strong></p>";
    echo "<ul>";
    echo "<li>users</li>";
    echo "<li>memes</li>";
    echo "<li>cart</li>";
    echo "<li>orders</li>";
    echo "<li>order_items</li>";
    echo "<li>payments</li>";
    echo "</ul>";
    
    echo "<h3>Default Login Credentials:</h3>";
    echo "<p><strong>Admin Account:</strong></p>";
    echo "<ul>";
    echo "<li>Username: <strong>admin</strong></li>";
    echo "<li>Password: <strong>admin</strong></li>";
    echo "</ul>";
    
    echo "<p><strong>Test User Account:</strong></p>";
    echo "<ul>";
    echo "<li>Email: john@example.com</li>";
    echo "<li>Password: password123</li>";
    echo "</ul>";
    
    echo "<hr>";
    echo "<p><a href='../index.php'>Go to Homepage</a> | <a href='../admin/'>Go to Admin Panel</a></p>";
    
    $conn->close();
    
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Error: " . $e->getMessage() . "</p>";
}
?>

