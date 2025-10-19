<?php
require_once __DIR__ . '/../config/config.php';

// Simple admin check (in production, implement proper admin authentication)
if (!isLoggedIn() || $_SESSION['username'] !== ADMIN_USERNAME) {
    redirect(SITE_URL . 'index.php');
}

$pageTitle = 'Admin Dashboard';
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
            <h1>Admin Dashboard</h1>
            
            <div class="dashboard-stats">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-box"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Total Products</h3>
                        <p class="stat-number" id="totalProducts">-</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Total Orders</h3>
                        <p class="stat-number" id="totalOrders">-</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Total Users</h3>
                        <p class="stat-number" id="totalUsers">-</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Total Revenue</h3>
                        <p class="stat-number" id="totalRevenue">-</p>
                    </div>
                </div>
            </div>
            
            <div class="dashboard-actions">
                <a href="products.php" class="action-card">
                    <i class="fas fa-box"></i>
                    <h3>Manage Products</h3>
                    <p>Add, edit, or remove products</p>
                </a>
                
                <a href="orders.php" class="action-card">
                    <i class="fas fa-shopping-bag"></i>
                    <h3>Manage Orders</h3>
                    <p>View and update order status</p>
                </a>
                
                <a href="users.php" class="action-card">
                    <i class="fas fa-users"></i>
                    <h3>Manage Users</h3>
                    <p>View and manage user accounts</p>
                </a>
            </div>
        </div>
    </main>
    
    <script>
        // Load dashboard stats
        fetch('api/dashboard-stats.php')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('totalProducts').textContent = data.stats.products;
                    document.getElementById('totalOrders').textContent = data.stats.orders;
                    document.getElementById('totalUsers').textContent = data.stats.users;
                    document.getElementById('totalRevenue').textContent = '$' + data.stats.revenue;
                }
            });
    </script>
</body>
</html>

