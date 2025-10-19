-- Sample SQL Queries for Testing and Development
-- These queries can be useful for testing and understanding the database

-- ============================================
-- USER QUERIES
-- ============================================

-- Get all users
SELECT user_id, username, email, created_at FROM users;

-- Get user by email
SELECT * FROM users WHERE email = 'john@example.com';

-- Count total users
SELECT COUNT(*) as total_users FROM users;

-- Get users registered in last 30 days
SELECT * FROM users WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY);

-- ============================================
-- PRODUCT QUERIES
-- ============================================

-- Get all products
SELECT * FROM memes ORDER BY created_at DESC;

-- Get products by category
SELECT * FROM memes WHERE category = 'T-shirt';

-- Get products under a certain price
SELECT * FROM memes WHERE price < 20.00;

-- Get out of stock products
SELECT * FROM memes WHERE stock = 0;

-- Get product with highest price
SELECT * FROM memes ORDER BY price DESC LIMIT 1;

-- Get products with low stock (less than 10)
SELECT * FROM memes WHERE stock < 10;

-- Count products by category
SELECT category, COUNT(*) as count FROM memes GROUP BY category;

-- Get average product price
SELECT AVG(price) as average_price FROM memes;

-- ============================================
-- CART QUERIES
-- ============================================

-- Get cart items for a specific user
SELECT c.*, m.meme_name, m.price, m.image_url 
FROM cart c 
JOIN memes m ON c.meme_id = m.meme_id 
WHERE c.user_id = 1;

-- Get cart total for a user
SELECT SUM(c.quantity * m.price) as total 
FROM cart c 
JOIN memes m ON c.meme_id = m.meme_id 
WHERE c.user_id = 1;

-- Get users with items in cart
SELECT DISTINCT u.user_id, u.username, u.email 
FROM users u 
JOIN cart c ON u.user_id = c.user_id;

-- Count items in cart per user
SELECT user_id, SUM(quantity) as total_items 
FROM cart 
GROUP BY user_id;

-- ============================================
-- ORDER QUERIES
-- ============================================

-- Get all orders
SELECT * FROM orders ORDER BY created_at DESC;

-- Get orders by status
SELECT * FROM orders WHERE order_status = 'pending';

-- Get orders for a specific user
SELECT * FROM orders WHERE user_id = 1 ORDER BY created_at DESC;

-- Get order details with items
SELECT o.order_id, o.total_amount, o.order_status, o.created_at,
       oi.meme_id, oi.quantity, oi.price,
       m.meme_name, m.image_url
FROM orders o
JOIN order_items oi ON o.order_id = oi.order_id
JOIN memes m ON oi.meme_id = m.meme_id
WHERE o.order_id = 1;

-- Get total revenue
SELECT SUM(total_amount) as total_revenue 
FROM orders 
WHERE order_status != 'cancelled';

-- Get revenue by month
SELECT DATE_FORMAT(created_at, '%Y-%m') as month, 
       SUM(total_amount) as revenue 
FROM orders 
WHERE order_status != 'cancelled'
GROUP BY DATE_FORMAT(created_at, '%Y-%m')
ORDER BY month DESC;

-- Get most ordered products
SELECT m.meme_id, m.meme_name, SUM(oi.quantity) as total_ordered
FROM order_items oi
JOIN memes m ON oi.meme_id = m.meme_id
GROUP BY m.meme_id, m.meme_name
ORDER BY total_ordered DESC
LIMIT 10;

-- Get average order value
SELECT AVG(total_amount) as average_order_value 
FROM orders;

-- ============================================
-- PAYMENT QUERIES
-- ============================================

-- Get all payments
SELECT * FROM payments ORDER BY payment_date DESC;

-- Get payments by status
SELECT * FROM payments WHERE payment_status = 'success';

-- Get total payments received
SELECT SUM(amount) as total_payments 
FROM payments 
WHERE payment_status = 'success';

-- Get payments by method
SELECT payment_method, COUNT(*) as count, SUM(amount) as total
FROM payments 
WHERE payment_status = 'success'
GROUP BY payment_method;

-- Get failed payments
SELECT * FROM payments WHERE payment_status = 'failed';

-- ============================================
-- COMPLEX QUERIES
-- ============================================

-- Get user order history with item details
SELECT u.username, u.email,
       o.order_id, o.total_amount, o.order_status, o.created_at,
       m.meme_name, oi.quantity, oi.price
FROM users u
JOIN orders o ON u.user_id = o.user_id
JOIN order_items oi ON o.order_id = oi.order_id
JOIN memes m ON oi.meme_id = m.meme_id
WHERE u.user_id = 1
ORDER BY o.created_at DESC;

-- Get dashboard statistics
SELECT 
    (SELECT COUNT(*) FROM users) as total_users,
    (SELECT COUNT(*) FROM memes) as total_products,
    (SELECT COUNT(*) FROM orders) as total_orders,
    (SELECT SUM(total_amount) FROM orders WHERE order_status != 'cancelled') as total_revenue,
    (SELECT COUNT(*) FROM cart) as items_in_cart;

-- Get top customers
SELECT u.user_id, u.username, u.email,
       COUNT(o.order_id) as order_count,
       SUM(o.total_amount) as total_spent
FROM users u
JOIN orders o ON u.user_id = o.user_id
WHERE o.order_status != 'cancelled'
GROUP BY u.user_id, u.username, u.email
ORDER BY total_spent DESC
LIMIT 10;

-- Get products never ordered
SELECT m.* 
FROM memes m
LEFT JOIN order_items oi ON m.meme_id = oi.meme_id
WHERE oi.meme_id IS NULL;

-- Get recent activity
SELECT 'user_registered' as activity, username as description, created_at as date
FROM users
UNION ALL
SELECT 'order_placed' as activity, CONCAT('Order #', order_id) as description, created_at as date
FROM orders
ORDER BY date DESC
LIMIT 20;

-- ============================================
-- UPDATE QUERIES
-- ============================================

-- Update product price
UPDATE memes SET price = 24.99 WHERE meme_id = 1;

-- Update product stock
UPDATE memes SET stock = stock - 1 WHERE meme_id = 1;

-- Update order status
UPDATE orders SET order_status = 'shipped' WHERE order_id = 1;

-- Update user phone
UPDATE users SET phone = '1234567890' WHERE user_id = 1;

-- ============================================
-- DELETE QUERIES (Use with caution!)
-- ============================================

-- Clear old cart items (older than 30 days)
DELETE FROM cart WHERE added_at < DATE_SUB(NOW(), INTERVAL 30 DAY);

-- Delete cancelled orders
DELETE FROM orders WHERE order_status = 'cancelled';

-- ============================================
-- ANALYTICS QUERIES
-- ============================================

-- Sales by category
SELECT m.category, 
       COUNT(oi.item_id) as items_sold,
       SUM(oi.quantity) as total_quantity,
       SUM(oi.quantity * oi.price) as revenue
FROM order_items oi
JOIN memes m ON oi.meme_id = m.meme_id
JOIN orders o ON oi.order_id = o.order_id
WHERE o.order_status != 'cancelled'
GROUP BY m.category
ORDER BY revenue DESC;

-- Daily sales report
SELECT DATE(created_at) as date,
       COUNT(*) as orders,
       SUM(total_amount) as revenue
FROM orders
WHERE order_status != 'cancelled'
GROUP BY DATE(created_at)
ORDER BY date DESC
LIMIT 30;

-- Customer lifetime value
SELECT u.user_id, u.username, u.email,
       COUNT(DISTINCT o.order_id) as total_orders,
       SUM(o.total_amount) as lifetime_value,
       AVG(o.total_amount) as average_order_value
FROM users u
LEFT JOIN orders o ON u.user_id = o.user_id AND o.order_status != 'cancelled'
GROUP BY u.user_id, u.username, u.email
ORDER BY lifetime_value DESC;

