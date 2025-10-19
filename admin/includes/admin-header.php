<header class="admin-header">
    <div class="admin-header-content">
        <div class="admin-logo">
            <a href="<?php echo SITE_URL; ?>admin/index.php">
                <i class="fas fa-laugh"></i>
                <span>Admin Panel</span>
            </a>
        </div>
        
        <nav class="admin-nav">
            <ul>
                <li><a href="<?php echo SITE_URL; ?>admin/index.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                    <i class="fas fa-home"></i> Dashboard
                </a></li>
                <li><a href="<?php echo SITE_URL; ?>admin/products.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'products.php' ? 'active' : ''; ?>">
                    <i class="fas fa-box"></i> Products
                </a></li>
                <li><a href="<?php echo SITE_URL; ?>admin/orders.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'orders.php' ? 'active' : ''; ?>">
                    <i class="fas fa-shopping-bag"></i> Orders
                </a></li>
                <li><a href="<?php echo SITE_URL; ?>admin/users.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : ''; ?>">
                    <i class="fas fa-users"></i> Users
                </a></li>
                <li><a href="<?php echo SITE_URL; ?>index.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Back to Site
                </a></li>
            </ul>
        </nav>
    </div>
</header>

