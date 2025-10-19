<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/cart.php';
require_once __DIR__ . '/includes/upload_functions.php';

// Redirect to login if not logged in
if (!isLoggedIn()) {
    redirect(SITE_URL . 'auth/login.php?redirect=cart.php');
}

$pageTitle = 'Shopping Cart';
$userId = getCurrentUserId();
$cartItems = getCartItems($userId);
$cartTotal = getCartCount($userId);
$subtotal = getCartTotal($userId);
$shipping = 5.00; // Fixed shipping cost
$total = $subtotal + $shipping;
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
    
    <main class="cart-page">
        <div class="container">
            <h1 class="page-title">Shopping Cart</h1>
            
            <?php if (empty($cartItems)): ?>
                <div class="empty-cart">
                    <i class="fas fa-shopping-cart"></i>
                    <h2>Your cart is empty</h2>
                    <p>Add some awesome meme merchandise to your cart!</p>
                    <a href="products.php" class="btn btn-primary">Continue Shopping</a>
                </div>
            <?php else: ?>
                <div class="cart-layout">
                    <div class="cart-items">
                        <table class="cart-table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cartItems as $item): ?>
                                    <tr data-cart-id="<?php echo $item['cart_id']; ?>">
                                        <td class="product-cell">
                                            <img src="<?php echo getFileUrl($item['image_url']); ?>" 
                                                 alt="<?php echo htmlspecialchars($item['meme_name']); ?>"
                                                 onerror="this.src='<?php echo SITE_URL; ?>assets/images/placeholder.jpg'">
                                            <div class="product-info">
                                                <h3><?php echo htmlspecialchars($item['meme_name']); ?></h3>
                                                <p class="category"><?php echo htmlspecialchars($item['category']); ?></p>
                                            </div>
                                        </td>
                                        <td class="price-cell"><?php echo formatCurrency($item['price']); ?></td>
                                        <td class="quantity-cell">
                                            <div class="quantity-controls">
                                                <button class="qty-btn decrease" data-cart-id="<?php echo $item['cart_id']; ?>">-</button>
                                                <input type="number" class="qty-input" value="<?php echo $item['quantity']; ?>" 
                                                       data-cart-id="<?php echo $item['cart_id']; ?>" 
                                                       data-original-value="<?php echo $item['quantity']; ?>" min="1">
                                                <button class="qty-btn increase" data-cart-id="<?php echo $item['cart_id']; ?>">+</button>
                                            </div>
                                        </td>
                                        <td class="total-cell"><?php echo formatCurrency($item['price'] * $item['quantity']); ?></td>
                                        <td class="action-cell">
                                            <button class="btn btn-danger remove-item" data-cart-id="<?php echo $item['cart_id']; ?>">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        
                        <div class="cart-actions">
                            <a href="products.php" class="btn btn-outline">
                                <i class="fas fa-arrow-left"></i> Continue Shopping
                            </a>
                            <button class="btn btn-danger" id="clearCart">
                                <i class="fas fa-trash-alt"></i> Clear Cart
                            </button>
                        </div>
                    </div>
                    
                    <div class="cart-summary">
                        <div class="summary-card">
                            <h2>Order Summary</h2>
                            <div class="summary-row">
                                <span>Subtotal (<?php echo $cartTotal; ?> items)</span>
                                <span id="subtotal"><?php echo formatCurrency($subtotal); ?></span>
                            </div>
                            <div class="summary-row">
                                <span>Shipping</span>
                                <span id="shipping"><?php echo formatCurrency($shipping); ?></span>
                            </div>
                            <div class="summary-row total">
                                <span>Total</span>
                                <span id="total"><?php echo formatCurrency($total); ?></span>
                            </div>
                            
                            <a href="checkout.php" class="btn btn-primary btn-block btn-lg">
                                Proceed to Checkout <i class="fas fa-arrow-right"></i>
                            </a>
                            
                            <div class="payment-methods">
                                <p>We accept:</p>
                                <div class="payment-icons">
                                    <i class="fab fa-cc-visa"></i>
                                    <i class="fab fa-cc-mastercard"></i>
                                    <i class="fab fa-cc-paypal"></i>
                                    <i class="fas fa-university"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </main>
    
    <?php include __DIR__ . '/includes/footer.php'; ?>
    
    <script>
        // Add to cart functionality
        document.querySelectorAll('.add-to-cart').forEach(button => {
            button.addEventListener('click', function() {
                const memeId = this.dataset.id;
                addToCart(memeId);
            });
        });
        
        // Quantity controls
        document.querySelectorAll('.qty-btn').forEach(button => {
            button.addEventListener('click', function() {
                const cartId = this.dataset.cartId;
                const isIncrease = this.classList.contains('increase');
                updateQuantity(cartId, isIncrease);
            });
        });
        
        // Direct input change handler
        document.querySelectorAll('.qty-input').forEach(input => {
            input.addEventListener('change', function() {
                const cartId = this.dataset.cartId;
                const newQty = parseInt(this.value) || 1;
                
                if (newQty < 1) {
                    removeFromCart(cartId);
                    return;
                }
                
                fetch('api/cart-update.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({cart_id: cartId, quantity: newQty})
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        // Revert the input value if the update failed
                        this.value = this.getAttribute('data-original-value') || 1;
                    }
                })
                .catch(error => {
                    // Revert the input value if there was an error
                    this.value = this.getAttribute('data-original-value') || 1;
                    console.error('Error updating quantity:', error);
                });
            });
        });
        
        // Remove item
        document.querySelectorAll('.remove-item').forEach(button => {
            button.addEventListener('click', function() {
                const cartId = this.dataset.cartId;
                removeFromCart(cartId);
            });
        });
        
        // Clear cart
        document.getElementById('clearCart')?.addEventListener('click', function() {
            if (confirm('Are you sure you want to clear your cart?')) {
                clearCart();
            }
        });
        
        function addToCart(memeId) {
            fetch('api/cart-add.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({meme_id: memeId, quantity: 1})
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification('Item added to cart!', 'success');
                    location.reload();
                } else {
                    showNotification(data.message || 'Failed to add item', 'error');
                }
            });
        }
        
        function updateQuantity(cartId, isIncrease) {
            const input = document.querySelector(`.qty-input[data-cart-id="${cartId}"]`);
            let currentQty = parseInt(input.value) || 1;
            let newQty = isIncrease ? currentQty + 1 : currentQty - 1;
            
            if (newQty < 1) {
                removeFromCart(cartId);
                return;
            }
            
            // Update the input value immediately for better UX
            input.value = newQty;
            
            fetch('api/cart-update.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({cart_id: cartId, quantity: newQty})
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    // Revert the input value if the update failed
                    input.value = currentQty;
                }
            })
            .catch(error => {
                // Revert the input value if there was an error
                input.value = currentQty;
                console.error('Error updating quantity:', error);
            });
        }
        
        function removeFromCart(cartId) {
            fetch('api/cart-remove.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({cart_id: cartId})
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            });
        }
        
        function clearCart() {
            fetch('api/cart-clear.php', {
                method: 'POST'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            });
        }
        
        function showNotification(message, type) {
            const notification = document.createElement('div');
            notification.className = `notification notification-${type}`;
            notification.textContent = message;
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.remove();
            }, 3000);
        }
    </script>
</body>
</html>

