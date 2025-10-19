<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/auth.php';

// Redirect to login if not logged in
if (!isLoggedIn()) {
    redirect(SITE_URL . 'auth/login.php?redirect=profile.php');
}

$pageTitle = 'My Profile';
$userId = getCurrentUserId();
$user = getUserInfo($userId);

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    
    if (empty($username)) {
        $error = 'Username is required';
    } else {
        $conn = getDBConnection();
        $stmt = $conn->prepare("UPDATE users SET username = ?, phone = ? WHERE user_id = ?");
        $stmt->bind_param("ssi", $username, $phone, $userId);
        
        if ($stmt->execute()) {
            $_SESSION['username'] = $username;
            $success = 'Profile updated successfully!';
            $user = getUserInfo($userId); // Refresh user data
        } else {
            $error = 'Failed to update profile';
        }
        
        $stmt->close();
        closeDBConnection($conn);
    }
}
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
    
    <main class="profile-page">
        <div class="container">
            <h1 class="page-title">My Profile</h1>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <div class="profile-layout">
                <div class="profile-card">
                    <h2>Personal Information</h2>
                    
                    <form method="POST" action="" class="profile-form">
                        <div class="form-group">
                            <label for="username">Username</label>
                            <input type="text" id="username" name="username" required 
                                   value="<?php echo htmlspecialchars($user['username']); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
                            <small>Email cannot be changed</small>
                        </div>
                        
                        <div class="form-group">
                            <label for="phone">Phone</label>
                            <input type="tel" id="phone" name="phone" 
                                   value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label>Member Since</label>
                            <input type="text" value="<?php echo date('F j, Y', strtotime($user['created_at'])); ?>" disabled>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Update Profile</button>
                    </form>
                </div>
                
                <div class="profile-sidebar">
                    <div class="sidebar-card">
                        <h3>Quick Actions</h3>
                        <ul class="quick-actions">
                            <li><a href="orders.php"><i class="fas fa-shopping-bag"></i> My Orders</a></li>
                            <li><a href="cart.php"><i class="fas fa-shopping-cart"></i> Shopping Cart</a></li>
                            <li><a href="products.php"><i class="fas fa-box"></i> Browse Products</a></li>
                            <li><a href="auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>

