<?php
require_once 'config/config.php';

// Require login to access checkout
requireLogin();

// Get cart items
$cartItems = getCartItems($_SESSION['user_id']);
$cartTotal = getCartTotal($_SESSION['user_id']);

// Redirect if cart is empty
if (empty($cartItems)) {
    flashMessage('warning', 'Your cart is empty. Add some products before checkout.');
    redirect('cart.php');
}

// Get current user info
$currentUser = getCurrentUser();

// Handle coupon application
$couponDiscount = 0;
$couponCode = '';
$couponMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['apply_coupon'])) {
    $couponCode = strtoupper(sanitizeInput($_POST['coupon_code'] ?? ''));
    
    if (!empty($couponCode)) {
        $couponResult = validateCoupon($couponCode, $cartTotal);
        
        if ($couponResult['valid']) {
            $couponDiscount = $couponResult['discount'];
            $couponMessage = 'Coupon applied successfully!';
            flashMessage('success', $couponMessage);
        } else {
            $couponMessage = $couponResult['message'];
            flashMessage('danger', $couponMessage);
        }
    }
}

// Initialize checkout data
$checkoutData = [
    'subtotal' => $cartTotal,
    'tax_amount' => 0,
    'discount_amount' => $couponDiscount,
    'total_amount' => $cartTotal - $couponDiscount,
    'coupon_code' => $couponCode ?: null,
    'payment_method' => 'razorpay', // Default payment method
    'billing_name' => $currentUser['name'],
    'billing_email' => $currentUser['email'],
    'billing_phone' => $currentUser['phone'] ?? '',
    'billing_address' => '',
    'items' => $cartItems
];

$errors = [];
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $checkoutData['billing_name'] = sanitizeInput($_POST['billing_name'] ?? '');
    $checkoutData['billing_email'] = sanitizeInput($_POST['billing_email'] ?? '');
    $checkoutData['billing_phone'] = sanitizeInput($_POST['billing_phone'] ?? '');
    $checkoutData['billing_address'] = sanitizeInput($_POST['billing_address'] ?? '');
    $checkoutData['payment_method'] = sanitizeInput($_POST['payment_method'] ?? 'razorpay');
    
    // Validation
    if (empty($checkoutData['billing_name'])) {
        $errors[] = 'Name is required';
    }
    
    if (empty($checkoutData['billing_email'])) {
        $errors[] = 'Email is required';
    } elseif (!validateEmail($checkoutData['billing_email'])) {
        $errors[] = 'Invalid email format';
    }
    
    if (empty($checkoutData['billing_phone'])) {
        $errors[] = 'Phone number is required';
    }
    
    if (empty($errors)) {
        // Use coupon if applied
        if ($checkoutData['coupon_code'] && $checkoutData['discount_amount'] > 0) {
            $coupon = fetchOne("SELECT id FROM coupons WHERE code = ?", [$checkoutData['coupon_code']]);
            if ($coupon) {
                useCoupon($coupon['id']);
            }
        }
        
        // Create order
        $orderId = createOrder($_SESSION['user_id'], $checkoutData);
        
        if ($orderId) {
            // Clear cart
            clearCart($_SESSION['user_id']);
            
            // Redirect to payment page
            redirect('payment.php?order_id=' . $orderId);
        } else {
            $errors[] = 'Failed to create order. Please try again.';
        }
    }
}

$pageTitle = 'Checkout - ' . SITE_NAME;
$metaDescription = 'Complete your purchase securely and get instant access to your digital products.';
$metaKeywords = 'checkout, payment, buy digital products, secure payment';

include 'includes/header.php';
?>

<!-- Page Header -->
<section class="py-5" style="background-color: var(--surface);">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1 class="mb-3">Checkout</h1>
                <p class="text-muted">Complete your purchase securely</p>
            </div>
        </div>
    </div>
</section>

<!-- Checkout Content -->
<section class="py-4">
    <div class="container">
        <form method="POST" id="checkout-form">
            <div class="row">
                <!-- Billing Information -->
                <div class="col-12 col-lg-8 mb-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Billing Information</h5>
                        </div>
                        <div class="card-body">
                            <?php if (!empty($errors)): ?>
                                <div class="alert alert-danger">
                                    <?php foreach ($errors as $error): ?>
                                        <p class="mb-1"><?php echo htmlspecialchars($error); ?></p>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                            
                            <div class="row">
                                <div class="col-12 col-md-6 mb-3">
                                    <label for="billing_name" class="form-label">Full Name *</label>
                                    <input type="text" id="billing_name" name="billing_name" class="form-control" 
                                           value="<?php echo htmlspecialchars($checkoutData['billing_name']); ?>" required>
                                </div>
                                
                                <div class="col-12 col-md-6 mb-3">
                                    <label for="billing_email" class="form-label">Email Address *</label>
                                    <input type="email" id="billing_email" name="billing_email" class="form-control" 
                                           value="<?php echo htmlspecialchars($checkoutData['billing_email']); ?>" required>
                                </div>
                                
                                <div class="col-12 col-md-6 mb-3">
                                    <label for="billing_phone" class="form-label">Phone Number *</label>
                                    <input type="tel" id="billing_phone" name="billing_phone" class="form-control" 
                                           value="<?php echo htmlspecialchars($checkoutData['billing_phone']); ?>" required>
                                </div>
                                
                                <div class="col-12 mb-3">
                                    <label for="billing_address" class="form-label">Billing Address</label>
                                    <textarea id="billing_address" name="billing_address" class="form-control" rows="3" 
                                              placeholder="Optional - Enter your billing address"><?php echo htmlspecialchars($checkoutData['billing_address']); ?></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Payment Method -->
                    <div class="card mt-4">
                        <div class="card-header">
                            <h5 class="mb-0">Payment Method</h5>
                        </div>
                        <div class="card-body">
                            <div class="payment-methods">
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="radio" name="payment_method" id="razorpay" 
                                           value="razorpay" <?php echo $checkoutData['payment_method'] === 'razorpay' ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="razorpay">
                                        <strong>Razorpay</strong> - Credit/Debit Cards, UPI, Net Banking
                                    </label>
                                </div>
                                
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="radio" name="payment_method" id="stripe" 
                                           value="stripe" <?php echo $checkoutData['payment_method'] === 'stripe' ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="stripe">
                                        <strong>Stripe</strong> - International Cards
                                    </label>
                                </div>
                                
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="radio" name="payment_method" id="paypal" 
                                           value="paypal" <?php echo $checkoutData['payment_method'] === 'paypal' ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="paypal">
                                        <strong>PayPal</strong> - PayPal Account
                                    </label>
                                </div>
                            </div>
                            
                            <!-- Payment Security Info -->
                            <div class="alert alert-info mt-3">
                                <h6>🔒 Secure Payment</h6>
                                <p class="mb-0 small">Your payment information is encrypted and secure. We never store your card details.</p>
                            </div>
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
                            <!-- Order Items -->
                            <div class="order-items mb-3">
                                <?php foreach ($cartItems as $item): ?>
                                    <div class="d-flex justify-between align-center mb-2">
                                        <div>
                                            <p class="mb-0 small fw-bold"><?php echo htmlspecialchars($item['title']); ?></p>
                                            <p class="mb-0 text-muted small">Qty: <?php echo $item['quantity']; ?></p>
                                        </div>
                                        <span class="fw-bold"><?php echo formatPrice($item['price'] * $item['quantity']); ?></span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            
                            <!-- Price Breakdown -->
                            <hr class="my-3">
                            
                            <div class="d-flex justify-between mb-2">
                                <span>Subtotal</span>
                                <span><?php echo formatPrice($checkoutData['subtotal']); ?></span>
                            </div>
                            
                            <div class="d-flex justify-between mb-2">
                                <span>Tax</span>
                                <span><?php echo formatPrice($checkoutData['tax_amount']); ?></span>
                            </div>
                            
                            <?php if ($checkoutData['discount_amount'] > 0): ?>
                                <div class="d-flex justify-between mb-2 text-success">
                                    <span>Discount</span>
                                    <span>-<?php echo formatPrice($checkoutData['discount_amount']); ?></span>
                                </div>
                            <?php endif; ?>
                            
                            <hr class="my-3">
                            
                            <div class="d-flex justify-between mb-3">
                                <strong>Total</strong>
                                <strong class="text-primary fs-5"><?php echo formatPrice($checkoutData['total_amount']); ?></strong>
                            </div>
                            
                            <!-- Place Order Button -->
                            <button type="submit" class="btn btn-primary btn-block btn-lg">
                                Place Order
                            </button>
                            
                            <!-- Terms -->
                            <div class="mt-3">
                                <small class="text-muted">
                                    By placing this order, you agree to our 
                                    <a href="<?php echo siteUrl('terms.php'); ?>" target="_blank">Terms of Service</a> 
                                    and understand that digital products are non-refundable once downloaded.
                                </small>
                            </div>
                            
                            <!-- Features -->
                            <div class="mt-4">
                                <h6 class="mb-2">What you'll get:</h6>
                                <ul class="list-unstyled small">
                                    <li class="mb-1">✓ Instant download access</li>
                                    <li class="mb-1">✓ Lifetime license</li>
                                    <li class="mb-1">✓ Email delivery confirmation</li>
                                    <li class="mb-1">✓ 7-day customer support</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Coupon Section -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="mb-0">Discount Code</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" class="d-flex gap-2">
                            <input type="text" name="coupon_code" class="form-control" 
                                   placeholder="Enter coupon code" 
                                   value="<?php echo htmlspecialchars($checkoutData['coupon_code'] ?? ''); ?>">
                            <button type="submit" name="apply_coupon" class="btn btn-outline-primary">
                                Apply
                            </button>
                        </form>
                        
                        <?php if ($checkoutData['discount_amount'] > 0): ?>
                            <div class="alert alert-success mt-3">
                                <strong>Coupon Applied!</strong> You saved <?php echo formatPrice($checkoutData['discount_amount']); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>

<script>
// Form validation
document.getElementById('checkout-form').addEventListener('submit', function(e) {
    const form = e.target;
    const submitButton = form.querySelector('button[type="submit"]');
    
    // Disable submit button to prevent double submission
    submitButton.disabled = true;
    submitButton.innerHTML = '<span class="spinner"></span> Processing...';
    
    // Basic validation
    const requiredFields = form.querySelectorAll('[required]');
    let isValid = true;
    
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            isValid = false;
            field.classList.add('is-invalid');
        } else {
            field.classList.remove('is-invalid');
        }
    });
    
    if (!isValid) {
        e.preventDefault();
        submitButton.disabled = false;
        submitButton.textContent = 'Place Order';
        
        // Show error message
        const alert = document.createElement('div');
        alert.className = 'alert alert-danger';
        alert.textContent = 'Please fill in all required fields.';
        form.insertBefore(alert, form.firstChild);
        
        // Scroll to top
        window.scrollTo({ top: 0, behavior: 'smooth' });
        
        // Remove alert after 5 seconds
        setTimeout(() => {
            if (alert.parentElement) {
                alert.remove();
            }
        }, 5000);
    }
});

// Payment method selection
document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
    radio.addEventListener('change', function() {
        // Update payment method display if needed
        console.log('Payment method changed to:', this.value);
    });
});

// Auto-save form data (optional)
const formFields = ['billing_name', 'billing_email', 'billing_phone', 'billing_address'];
formFields.forEach(fieldName => {
    const field = document.getElementById(fieldName);
    if (field) {
        // Load saved data
        const savedValue = localStorage.getItem('checkout_' + fieldName);
        if (savedValue && !field.value) {
            field.value = savedValue;
        }
        
        // Save on change
        field.addEventListener('input', function() {
            localStorage.setItem('checkout_' + fieldName, this.value);
        });
    }
});

// Clear saved data on successful checkout
window.addEventListener('beforeunload', function() {
    if (document.querySelector('.alert-success')) {
        formFields.forEach(fieldName => {
            localStorage.removeItem('checkout_' + fieldName);
        });
    }
});
</script>

<?php include 'includes/footer.php'; ?>
