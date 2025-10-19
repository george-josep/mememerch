-- Meme Merchandise E-commerce Database Schema
-- Created for PHP XAMPP MySQL Application

-- Create Database
CREATE DATABASE IF NOT EXISTS meme_merchandise;
USE meme_merchandise;

-- Table: users
-- Stores user registration and login information
CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: memes
-- Stores all meme merchandise products (like meme t-shirts, mugs, posters)
CREATE TABLE IF NOT EXISTS memes (
    meme_id INT AUTO_INCREMENT PRIMARY KEY,
    meme_name VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    image_url VARCHAR(255) NOT NULL,
    category VARCHAR(100) NOT NULL,
    stock INT DEFAULT 100,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_category (category),
    INDEX idx_price (price)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: cart
-- Stores items users add to their cart before checkout
CREATE TABLE IF NOT EXISTS cart (
    cart_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    meme_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    added_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (meme_id) REFERENCES memes(meme_id) ON DELETE CASCADE,
    UNIQUE KEY unique_cart_item (user_id, meme_id),
    INDEX idx_user_id (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: orders
-- Stores order information
CREATE TABLE IF NOT EXISTS orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    order_status VARCHAR(50) DEFAULT 'pending',
    shipping_address TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_order_status (order_status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: order_items
-- Stores individual items in each order
CREATE TABLE IF NOT EXISTS order_items (
    item_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    meme_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
    FOREIGN KEY (meme_id) REFERENCES memes(meme_id) ON DELETE CASCADE,
    INDEX idx_order_id (order_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: payments
-- Tracks payment transactions (via Razorpay, PayPal, etc.)
CREATE TABLE IF NOT EXISTS payments (
    payment_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_status VARCHAR(50) DEFAULT 'pending',
    transaction_id VARCHAR(100) DEFAULT NULL,
    payment_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
    INDEX idx_order_id (order_id),
    INDEX idx_payment_status (payment_status),
    INDEX idx_transaction_id (transaction_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample data for testing
-- Sample Users
-- Admin password is 'admin' hashed
-- User password is 'password123' hashed
INSERT INTO users (username, email, password, phone) VALUES
('admin', 'admin@meme.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '1234567890'),
('John Doe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9876543210');

-- Sample Memes
INSERT INTO memes (meme_name, description, price, image_url, category, stock) VALUES
('Distracted Boyfriend T-Shirt', 'Classic meme t-shirt featuring the iconic distracted boyfriend scene. 100% cotton, comfortable fit.', 19.99, 'images/placeholder.jpg', 'T-shirt', 50),
('Drake Hotline Bling Mug', 'Premium ceramic mug with Drake meme design. Perfect for your morning coffee!', 12.99, 'images/placeholder.jpg', 'Mug', 75),
('Woman Yelling at Cat Poster', 'High-quality poster print of the famous woman yelling at cat meme. 18x24 inches.', 9.99, 'images/placeholder.jpg', 'Poster', 100),
('This is Fine Dog Hoodie', 'Cozy hoodie featuring the "This is Fine" dog meme. Available in multiple sizes.', 34.99, 'images/placeholder.jpg', 'Hoodie', 40),
('Surprised Pikachu T-Shirt', 'Soft cotton t-shirt with the surprised Pikachu meme design.', 18.99, 'images/placeholder.jpg', 'T-shirt', 60),
('Success Kid Mousepad', 'Ergonomic mousepad featuring the Success Kid meme. Non-slip base.', 8.99, 'images/placeholder.jpg', 'Accessories', 80),
('Woman Yelling at Cat T-Shirt', 'Comfortable t-shirt with the classic woman yelling at cat meme.', 19.99, 'images/placeholder.jpg', 'T-shirt', 55),
('Doge Coin Mug', 'Ceramic mug featuring the famous Doge meme. Holds 12oz.', 11.99, 'images/placeholder.jpg', 'Mug', 70),
('Expanding Brain Poster', 'Funny expanding brain meme poster. Great for your room or office!', 10.99, 'images/placeholder.jpg', 'Poster', 90),
('Roll Safe T-Shirt', 'Premium t-shirt with the Roll Safe meme design. 100% cotton.', 17.99, 'images/placeholder.jpg', 'T-shirt', 45);

