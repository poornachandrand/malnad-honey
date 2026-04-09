<?php
require_once 'config/config.php';

// Require login
requireLogin();

// Get order ID
$orderId = intval($_GET['order_id'] ?? 0);

if ($orderId <= 0) {
    flashMessage('danger', 'Invalid order ID.');
    redirect('dashboard.php');
}

// Get order details
$order = getOrderById($orderId, $_SESSION['user_id']);

if (!$order) {
    flashMessage('danger', 'Order not found.');
    redirect('dashboard.php');
}

// Get order items
$orderItems = getOrderItems($orderId);

$pageTitle = 'Order Successful - ' . SITE_NAME;
$metaDescription = 'Thank you for your order! Download your food products instantly.';
$metaKeywords = 'order success, download, food products';

include 'includes/header.php';
?>

<!-- Success Header -->
<section class="py-5" style="background: linear-gradient(135deg, #10b981, #059669); color: white;">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <div style="font-size: 4rem; margin-bottom: 1rem;">✅</div>
                <h1 class="mb-3">Order Successful!</h1>
                <p class="mb-4">Thank you for your purchase. Your order has been completed successfully.</p>
                <div class="d-flex justify-center gap-3 flex-wrap">
                    <a href="<?php echo siteUrl('dashboard.php#downloads'); ?>" class="btn btn-light btn-lg">
                        ⬇️ Download Products
                    </a>
                    <a href="<?php echo siteUrl('dashboard.php'); ?>" class="btn btn-outline-light btn-lg">
                        📋 View Order Details
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Order Details -->
<section class="py-4">
    <div class="container">
        <div class="row">
            <!-- Order Information -->
            <div class="col-12 col-lg-8 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Order Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-12 col-md-6">
                                <p class="mb-2"><strong>Order Number:</strong> <?php echo htmlspecialchars($order['order_number']); ?></p>
                                <p class="mb-2"><strong>Order Date:</strong> <?php echo formatDate($order['created_at'], 'M d, Y H:i'); ?></p>
                                <p class="mb-2"><strong>Payment Method:</strong> <?php echo ucfirst($order['payment_method']); ?></p>
                            </div>
                            <div class="col-12 col-md-6">
                                <p class="mb-2"><strong>Transaction ID:</strong> <?php echo htmlspecialchars($order['transaction_id'] ?? 'N/A'); ?></p>
                                <p class="mb-2"><strong>Total Amount:</strong> <?php echo formatPrice($order['total_amount']); ?></p>
                                <p class="mb-2">
                                    <strong>Status:</strong> 
                                    <span class="badge bg-success">Completed</span>
                                </p>
                            </div>
                        </div>
                        
                        <!-- Order Items -->
                        <h6 class="mb-3">Purchased Products</h6>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Quantity</th>
                                        <th>Price</th>
                                        <th>Total</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($orderItems as $item): ?>
                                        <tr>
                                            <td>
                                                <strong><?php echo htmlspecialchars($item['product_title']); ?></strong>
                                            </td>
                                            <td><?php echo $item['quantity']; ?></td>
                                            <td><?php echo formatPrice($item['price']); ?></td>
                                            <td><?php echo formatPrice($item['price'] * $item['quantity']); ?></td>
                                            <td>
                                                <?php 
                                                $canDownload = canDownloadProduct($item['id'], $_SESSION['user_id']);
                                                if ($canDownload):
                                                ?>
                                                    <button onclick="downloadProduct(<?php echo $item['id']; ?>)" class="btn btn-sm btn-primary">
                                                        ⬇️ Download
                                                    </button>
                                                <?php else: ?>
                                                    <span class="text-muted small">Not available</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Download Information -->
            <div class="col-12 col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Download Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info">
                            <h6>📥 Important Download Info</h6>
                            <ul class="list-unstyled small mb-0">
                                <li class="mb-2">• Each product can be downloaded up to 5 times</li>
                                <li class="mb-2">• Download links expire after 7 days</li>
                                <li class="mb-2">• Save your files in a safe location</li>
                                <li class="mb-2">• Contact support if you need help</li>
                            </ul>
                        </div>
                        
                        <h6 class="mb-3">Quick Downloads</h6>
                        <?php foreach ($orderItems as $item): ?>
                            <?php 
                            $canDownload = canDownloadProduct($item['id'], $_SESSION['user_id']);
                            if ($canDownload):
                            ?>
                                <div class="d-flex justify-between align-center mb-2 p-2 border rounded">
                                    <div class="flex-1">
                                        <small class="fw-bold"><?php echo htmlspecialchars($item['product_title']); ?></small>
                                        <br>
                                        <small class="text-muted">
                                            <?php echo $item['download_count']; ?>/<?php echo $item['download_limit']; ?> downloads
                                        </small>
                                    </div>
                                    <button onclick="downloadProduct(<?php echo $item['id']; ?>)" class="btn btn-sm btn-outline-primary">
                                        ⬇️
                                    </button>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                        
                        <div class="mt-4">
                            <a href="<?php echo siteUrl('dashboard.php#downloads'); ?>" class="btn btn-primary btn-block">
                                View All Downloads
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Next Steps -->
                <div class="card mt-3">
                    <div class="card-header">
                        <h5 class="mb-0">Next Steps</h5>
                    </div>
                    <div class="card-body">
                        <h6 class="mb-3">What's Next?</h6>
                        <ul class="list-unstyled small">
                            <li class="mb-2">
                                ✅ <strong>Download your products</strong> - Access your files instantly
                            </li>
                            <li class="mb-2">
                                📧 <strong>Check your email</strong> - Order confirmation sent to <?php echo htmlspecialchars($order['billing_email']); ?>
                            </li>
                            <li class="mb-2">
                                👤 <strong>Update your profile</strong> - Keep your information current
                            </li>
                            <li class="mb-2">
                                🛍️ <strong>Browse more products</strong> - Discover more amazing food products
                            </li>
                            <li class="mb-2">
                                💬 <strong>Need help?</strong> - Contact our support team anytime
                            </li>
                        </ul>
                        
                        <div class="d-grid gap-2 mt-3">
                            <a href="<?php echo siteUrl('products.php'); ?>" class="btn btn-outline-primary btn-sm">
                                🛍️ Browse More Products
                            </a>
                            <a href="<?php echo siteUrl('support-ticket.php'); ?>" class="btn btn-outline-secondary btn-sm">
                                💬 Contact Support
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Email Confirmation Notice -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-center">
                            <div class="me-3" style="font-size: 2rem;">📧</div>
                            <div>
                                <h6 class="mb-1">Order Confirmation Email</h6>
                                <p class="mb-0 text-muted">
                                    We've sent a detailed order confirmation to <strong><?php echo htmlspecialchars($order['billing_email']); ?></strong>. 
                                    Please check your inbox (and spam folder) for your order details and download links.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function downloadProduct(orderItemId) {
    const button = event.target;
    const originalText = button.textContent;
    
    button.disabled = true;
    button.textContent = 'Downloading...';
    
    fetch('<?php echo siteUrl("api/download.php"); ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({
            order_item_id: orderItemId
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Create download link
            const link = document.createElement('a');
            link.href = data.download_url;
            link.download = data.filename;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            
            // Show success message
            showNotification('Download started successfully!', 'success');
            
            // Update download count display after a delay
            setTimeout(() => {
                location.reload();
            }, 2000);
        } else {
            showNotification(data.message || 'Download failed. Please try again.', 'danger');
        }
    })
    .catch(error => {
        console.error('Download error:', error);
        showNotification('An error occurred. Please try again.', 'danger');
    })
    .finally(() => {
        button.disabled = false;
        button.textContent = originalText;
    });
}

function showNotification(message, type) {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type} alert-dismissible position-fixed top-0 start-50 translate-middle-x mt-3`;
    notification.style.zIndex = '9999';
    notification.innerHTML = `
        ${message}
        <button type="button" class="btn-close" onclick="this.parentElement.remove()"></button>
    `;
    document.body.appendChild(notification);
    
    // Auto-remove after 5 seconds
    setTimeout(() => {
        notification.style.opacity = '0';
        setTimeout(() => notification.remove(), 300);
    }, 5000);
}

// Auto-refresh download status every 30 seconds
setInterval(() => {
    // In a real implementation, you might want to check download status
    console.log('Checking download status...');
}, 30000);
</script>

<?php include 'includes/footer.php'; ?>
