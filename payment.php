<?php
require_once 'config/config.php';

// Require login
requireLogin();

// Get order ID
$orderId = intval($_GET['order_id'] ?? 0);

if ($orderId <= 0) {
    flashMessage('danger', 'Invalid order ID.');
    redirect('cart.php');
}

// Get order details
$order = getOrderById($orderId, $_SESSION['user_id']);

if (!$order) {
    flashMessage('danger', 'Order not found.');
    redirect('cart.php');
}

// Get order items
$orderItems = getOrderItems($orderId);

$pageTitle = 'Payment - ' . SITE_NAME;
$metaDescription = 'Complete your payment securely and get instant access to your food products.';
$metaKeywords = 'payment, checkout, secure payment';

include 'includes/header.php';
?>

<!-- Page Header -->
<section class="py-5" style="background-color: var(--surface);">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1 class="mb-3">Complete Payment</h1>
                <p class="text-muted">Secure payment processing for order <?php echo htmlspecialchars($order['order_number']); ?></p>
            </div>
        </div>
    </div>
</section>

<!-- Payment Content -->
<section class="py-4">
    <div class="container">
        <div class="row">
            <!-- Order Summary -->
            <div class="col-12 col-lg-8 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Order Summary</h5>
                    </div>
                    <div class="card-body">
                        <!-- Order Items -->
                        <div class="mb-4">
                            <?php foreach ($orderItems as $item): ?>
                                <div class="d-flex justify-between align-center mb-3 pb-3 border-bottom">
                                    <div>
                                        <h6 class="mb-1"><?php echo htmlspecialchars($item['product_title']); ?></h6>
                                        <p class="mb-0 text-muted small">Qty: <?php echo $item['quantity']; ?></p>
                                    </div>
                                    <span class="fw-bold"><?php echo formatPrice($item['price'] * $item['quantity']); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <!-- Price Breakdown -->
                        <div class="border-top pt-3">
                            <div class="d-flex justify-between mb-2">
                                <span>Subtotal</span>
                                <span><?php echo formatPrice($order['subtotal']); ?></span>
                            </div>
                            
                            <?php if ($order['tax_amount'] > 0): ?>
                                <div class="d-flex justify-between mb-2">
                                    <span>Tax</span>
                                    <span><?php echo formatPrice($order['tax_amount']); ?></span>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($order['discount_amount'] > 0): ?>
                                <div class="d-flex justify-between mb-2 text-success">
                                    <span>Discount</span>
                                    <span>-<?php echo formatPrice($order['discount_amount']); ?></span>
                                </div>
                            <?php endif; ?>
                            
                            <div class="d-flex justify-between mb-3">
                                <strong>Total</strong>
                                <strong class="text-primary fs-5"><?php echo formatPrice($order['total_amount']); ?></strong>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Billing Information -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Billing Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12 col-md-6 mb-2">
                                <strong>Name:</strong> <?php echo htmlspecialchars($order['billing_name']); ?>
                            </div>
                            <div class="col-12 col-md-6 mb-2">
                                <strong>Email:</strong> <?php echo htmlspecialchars($order['billing_email']); ?>
                            </div>
                            <div class="col-12 col-md-6 mb-2">
                                <strong>Phone:</strong> <?php echo htmlspecialchars($order['billing_phone']); ?>
                            </div>
                            <div class="col-12 col-md-6 mb-2">
                                <strong>Payment Method:</strong> <?php echo ucfirst($order['payment_method']); ?>
                            </div>
                            <?php if ($order['billing_address']): ?>
                                <div class="col-12">
                                    <strong>Address:</strong><br>
                                    <?php echo nl2br(htmlspecialchars($order['billing_address'])); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Payment Methods -->
            <div class="col-12 col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Select Payment Method</h5>
                    </div>
                    <div class="card-body">
                        <!-- Payment Method Selection -->
                        <div class="payment-methods mb-4">
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="payment_method" id="pay-razorpay" 
                                       value="razorpay" <?php echo $order['payment_method'] === 'razorpay' ? 'checked' : ''; ?>>
                                <label class="form-check-label w-100" for="pay-razorpay">
                                    <div class="d-flex justify-between align-center">
                                        <div>
                                            <strong>Razorpay</strong>
                                            <div class="small text-muted">Cards, UPI, Net Banking</div>
                                        </div>
                                        <img src="<?php echo assetUrl('images/razorpay-icon.png'); ?>" alt="Razorpay" style="height: 24px;">
                                    </div>
                                </label>
                            </div>
                            
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="payment_method" id="pay-stripe" 
                                       value="stripe" <?php echo $order['payment_method'] === 'stripe' ? 'checked' : ''; ?>>
                                <label class="form-check-label w-100" for="pay-stripe">
                                    <div class="d-flex justify-between align-center">
                                        <div>
                                            <strong>Stripe</strong>
                                            <div class="small text-muted">International Cards</div>
                                        </div>
                                        <img src="<?php echo assetUrl('images/stripe-icon.png'); ?>" alt="Stripe" style="height: 24px;">
                                    </div>
                                </label>
                            </div>
                            
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="payment_method" id="pay-paypal" 
                                       value="paypal" <?php echo $order['payment_method'] === 'paypal' ? 'checked' : ''; ?>>
                                <label class="form-check-label w-100" for="pay-paypal">
                                    <div class="d-flex justify-between align-center">
                                        <div>
                                            <strong>PayPal</strong>
                                            <div class="small text-muted">PayPal Account</div>
                                        </div>
                                        <img src="<?php echo assetUrl('images/paypal-icon.png'); ?>" alt="PayPal" style="height: 24px;">
                                    </div>
                                </label>
                            </div>
                        </div>
                        
                        <!-- Payment Button -->
                        <button onclick="processPayment()" class="btn btn-primary btn-block btn-lg">
                            🔒 Pay <?php echo formatPrice($order['total_amount']); ?>
                        </button>
                        
                        <!-- Security Info -->
                        <div class="alert alert-info mt-3">
                            <h6>🔒 Secure Payment</h6>
                            <p class="mb-0 small">
                                Your payment information is encrypted and secure. We never store your card details.
                                After payment, you'll receive instant access to your food products.
                            </p>
                        </div>
                        
                        <!-- What You Get -->
                        <div class="mt-4">
                            <h6>What You'll Get:</h6>
                            <ul class="list-unstyled small">
                                <li class="mb-1">✓ Instant download access</li>
                                <li class="mb-1">✓ Lifetime license</li>
                                <li class="mb-1">✓ Email delivery confirmation</li>
                                <li class="mb-1">✓ 7-day customer support</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <!-- Cancel Order -->
                <div class="text-center mt-3">
                    <a href="cancel-order.php?order_id=<?php echo $orderId; ?>" class="btn btn-outline-danger btn-sm">
                        Cancel Order
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function processPayment() {
    const selectedMethod = document.querySelector('input[name="payment_method"]:checked');
    
    if (!selectedMethod) {
        alert('Please select a payment method');
        return;
    }
    
    const paymentMethod = selectedMethod.value;
    const button = event.target;
    const originalText = button.textContent;
    
    // Disable button and show loading
    button.disabled = true;
    button.innerHTML = '<span class="spinner"></span> Processing...';
    
    // Simulate payment processing
    setTimeout(() => {
        // In a real implementation, this would integrate with actual payment gateways
        completeOrder(paymentMethod);
    }, 2000);
}

function completeOrder(paymentMethod) {
    const orderId = <?php echo $orderId; ?>;
    
    fetch('api/complete-payment.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({
            order_id: orderId,
            payment_method: paymentMethod,
            transaction_id: 'TXN' + Date.now() // Generate mock transaction ID
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Redirect to success page
            window.location.href = 'order-success.php?order_id=' + orderId;
        } else {
            alert('Payment failed: ' + data.message);
            // Reset button
            const button = document.querySelector('button[onclick="processPayment()"]');
            button.disabled = false;
            button.textContent = '🔒 Pay <?php echo formatPrice($order["total_amount"]); ?>';
        }
    })
    .catch(error => {
        console.error('Payment error:', error);
        alert('An error occurred during payment. Please try again.');
        
        // Reset button
        const button = document.querySelector('button[onclick="processPayment()"]');
        button.disabled = false;
        button.textContent = '🔒 Pay <?php echo formatPrice($order["total_amount"]); ?>';
    });
}

// Auto-select first payment method
document.addEventListener('DOMContentLoaded', function() {
    const firstMethod = document.querySelector('input[name="payment_method"]');
    if (firstMethod) {
        firstMethod.checked = true;
    }
});
</script>

<?php include 'includes/footer.php'; ?>
