<?php
require_once 'config/config.php';

// Require login to access cart
requireLogin();

// Get cart items
$cartItems = getCartItems($_SESSION['user_id']);
$cartTotal = getCartTotal($_SESSION['user_id']);

// Handle cart updates
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = sanitizeInput($_POST['action'] ?? '');
    $productId = intval($_POST['product_id'] ?? 0);
    $quantity = intval($_POST['quantity'] ?? 1);
    
    if ($action === 'update' && $productId > 0) {
        updateCartItem($_SESSION['user_id'], $productId, $quantity);
        flashMessage('success', 'Cart updated successfully.');
        redirect('cart.php');
    } elseif ($action === 'remove' && $productId > 0) {
        removeFromCart($_SESSION['user_id'], $productId);
        flashMessage('success', 'Item removed from cart.');
        redirect('cart.php');
    } elseif ($action === 'clear') {
        clearCart($_SESSION['user_id']);
        flashMessage('success', 'Cart cleared.');
        redirect('cart.php');
    }
}

$pageTitle = 'Shopping Cart - ' . SITE_NAME;
$metaDescription = 'Review your shopping cart and proceed to checkout for instant digital downloads.';
$metaKeywords = 'shopping cart, checkout, digital products';

include 'includes/header.php';
?>

<!-- Page Header -->
<section class="py-5" style="background-color: var(--surface);">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1 class="mb-3">Shopping Cart</h1>
                <p class="text-muted">Review your items and proceed to checkout</p>
            </div>
        </div>
    </div>
</section>

<!-- Cart Content -->
<section class="py-4">
    <div class="container">
        <div class="row">
            <!-- Cart Items -->
            <div class="col-12 col-lg-8 mb-4">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-between align-center">
                            <h5 class="mb-0">Cart Items (<?php echo count($cartItems); ?>)</h5>
                            <?php if (!empty($cartItems)): ?>
                                <form method="POST" onsubmit="return confirm('Are you sure you want to clear your cart?');">
                                    <input type="hidden" name="action" value="clear">
                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                        Clear Cart
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($cartItems)): ?>
                            <?php foreach ($cartItems as $item): ?>
                                <div class="cart-item d-flex justify-between align-center py-3 border-bottom">
                                    <!-- Product Info -->
                                    <div class="d-flex align-center flex-1">
                                        <?php if ($item['image']): ?>
                                            <img src="<?php echo htmlspecialchars($item['image']); ?>" 
                                                 alt="<?php echo htmlspecialchars($item['title']); ?>" 
                                                 class="me-3" 
                                                 style="width: 80px; height: 80px; object-fit: cover; border-radius: var(--radius);">
                                        <?php else: ?>
                                            <div class="me-3" style="width: 80px; height: 80px; background-color: var(--border-color); border-radius: var(--radius); display: flex; align-items: center; justify-content: center;">
                                                <span style="font-size: 2rem;">📦</span>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <div class="flex-1">
                                            <h6 class="mb-1">
                                                <a href="<?php echo siteUrl('product.php?id=' . $item['product_id']); ?>" class="text-decoration-none">
                                                    <?php echo htmlspecialchars($item['title']); ?>
                                                </a>
                                            </h6>
                                            <p class="text-muted mb-0 small">Digital Download</p>
                                            <p class="text-primary mb-0 fw-bold"><?php echo formatPrice($item['price']); ?></p>
                                        </div>
                                    </div>
                                    
                                    <!-- Quantity Controls -->
                                    <div class="d-flex align-center mx-3">
                                        <form method="POST" class="d-flex align-center">
                                            <input type="hidden" name="action" value="update">
                                            <input type="hidden" name="product_id" value="<?php echo $item['product_id']; ?>">
                                            
                                            <div class="input-group" style="width: 120px;">
                                                <button type="button" class="btn btn-outline-secondary" onclick="decrementQuantity(this)">-</button>
                                                <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" 
                                                       min="1" max="10" class="form-control text-center" onchange="this.form.submit()">
                                                <button type="button" class="btn btn-outline-secondary" onclick="incrementQuantity(this)">+</button>
                                            </div>
                                        </form>
                                    </div>
                                    
                                    <!-- Item Total and Remove -->
                                    <div class="text-end">
                                        <p class="mb-1 fw-bold"><?php echo formatPrice($item['price'] * $item['quantity']); ?></p>
                                        <form method="POST">
                                            <input type="hidden" name="action" value="remove">
                                            <input type="hidden" name="product_id" value="<?php echo $item['product_id']; ?>">
                                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                                Remove
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-center py-5">
                                <div style="font-size: 4rem; margin-bottom: 1rem;">🛒</div>
                                <h4 class="mb-3">Your cart is empty</h4>
                                <p class="text-muted mb-4">Looks like you haven't added any products to your cart yet.</p>
                                <a href="<?php echo siteUrl('products.php'); ?>" class="btn btn-primary">
                                    Browse Products
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Order Summary -->
            <div class="col-12 col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Order Summary</h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($cartItems)): ?>
                            <!-- Subtotal -->
                            <div class="d-flex justify-between mb-2">
                                <span>Subtotal</span>
                                <span><?php echo formatPrice($cartTotal); ?></span>
                            </div>
                            
                            <!-- Tax -->
                            <div class="d-flex justify-between mb-2">
                                <span>Tax</span>
                                <span><?php echo formatPrice(0); ?></span>
                            </div>
                            
                            <!-- Divider -->
                            <hr class="my-3">
                            
                            <!-- Total -->
                            <div class="d-flex justify-between mb-3">
                                <strong>Total</strong>
                                <strong class="text-primary"><?php echo formatPrice($cartTotal); ?></strong>
                            </div>
                            
                            <!-- Checkout Button -->
                            <a href="<?php echo siteUrl('checkout.php'); ?>" class="btn btn-primary btn-block btn-lg mb-3">
                                Proceed to Checkout
                            </a>
                            
                            <!-- Continue Shopping -->
                            <a href="<?php echo siteUrl('products.php'); ?>" class="btn btn-outline-primary btn-block">
                                Continue Shopping
                            </a>
                            
                            <!-- Security Info -->
                            <div class="mt-4 text-center">
                                <small class="text-muted">
                                    <div class="mb-2">🔒 Secure checkout</div>
                                    <div class="mb-2">⚡ Instant download</div>
                                    <div>📧 Email delivery</div>
                                </small>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-3">
                                <p class="text-muted mb-3">Add items to your cart to see order summary.</p>
                                <a href="<?php echo siteUrl('products.php'); ?>" class="btn btn-primary btn-block">
                                    Start Shopping
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Features Card -->
                <div class="card mt-3">
                    <div class="card-body">
                        <h6 class="mb-3">Why Buy From Us?</h6>
                        <ul class="list-unstyled small">
                            <li class="mb-2">✓ Instant digital downloads</li>
                            <li class="mb-2">✓ Secure payment processing</li>
                            <li class="mb-2">✓ 7-day customer support</li>
                            <li class="mb-2">✓ Quality guaranteed products</li>
                            <li class="mb-2">✓ Lifetime access to purchases</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function incrementQuantity(button) {
    const input = button.parentElement.querySelector('input[type="number"]');
    const currentValue = parseInt(input.value);
    const maxValue = parseInt(input.getAttribute('max'));
    
    if (currentValue < maxValue) {
        input.value = currentValue + 1;
        input.form.submit();
    }
}

function decrementQuantity(button) {
    const input = button.parentElement.querySelector('input[type="number"]');
    const currentValue = parseInt(input.value);
    
    if (currentValue > 1) {
        input.value = currentValue - 1;
        input.form.submit();
    }
}

// Prevent form submission on quantity change if using the increment/decrement buttons
document.addEventListener('DOMContentLoaded', function() {
    const quantityInputs = document.querySelectorAll('input[name="quantity"]');
    quantityInputs.forEach(input => {
        // Only submit on manual change, not on increment/decrement
        let lastValue = input.value;
        
        input.addEventListener('change', function() {
            if (this.value !== lastValue) {
                this.form.submit();
            }
        });
        
        input.addEventListener('input', function() {
            lastValue = this.value;
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>
