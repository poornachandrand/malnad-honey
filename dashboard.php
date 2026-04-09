<?php
require_once 'config/config.php';

// Require login
requireLogin();

// Get current user
$currentUser = getCurrentUser();

// Get user's orders
$page = max(1, intval($_GET['page'] ?? 1));
$limit = 10;
$offset = ($page - 1) * $limit;

$orders = getUserOrders($_SESSION['user_id'], $limit, $offset);

// Get order count for pagination
$countSql = "SELECT COUNT(*) as total FROM orders WHERE user_id = ?";
$countResult = fetchOne($countSql, [$_SESSION['user_id']]);
$totalOrders = $countResult['total'];
$pagination = paginate($totalOrders, $limit, $page);

// Get order statistics
$statsSql = "SELECT 
    COUNT(*) as total_orders,
    SUM(total_amount) as total_spent,
    COUNT(CASE WHEN order_status = 'completed' THEN 1 END) as completed_orders
    FROM orders WHERE user_id = ?";
$stats = fetchOne($statsSql, [$_SESSION['user_id']]);

$pageTitle = 'Dashboard - ' . SITE_NAME;
$metaDescription = 'Manage your account, view orders, and download your purchased digital products.';
$metaKeywords = 'user dashboard, orders, downloads, account';

include 'includes/header.php';
?>

<!-- Page Header -->
<section class="py-5" style="background-color: var(--surface);">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1 class="mb-3">Welcome, <?php echo htmlspecialchars($currentUser['name']); ?>!</h1>
                <p class="text-muted">Manage your account and view your orders</p>
            </div>
        </div>
    </div>
</section>

<!-- Dashboard Content -->
<section class="py-4">
    <div class="container">
        <div class="row">
            <!-- Sidebar Navigation -->
            <div class="col-12 col-md-3 mb-4">
                <div class="card">
                    <div class="card-body p-0">
                        <nav class="nav flex-column">
                            <a href="#overview" class="nav-link active" data-bs-toggle="pill">
                                👤 Overview
                            </a>
                            <a href="#orders" class="nav-link" data-bs-toggle="pill">
                                📦 My Orders
                            </a>
                            <a href="#profile" class="nav-link" data-bs-toggle="pill">
                                ⚙️ Profile Settings
                            </a>
                            <a href="#downloads" class="nav-link" data-bs-toggle="pill">
                                ⬇️ Downloads
                            </a>
                            <a href="#support" class="nav-link" data-bs-toggle="pill">
                                💬 Support
                            </a>
                        </nav>
                    </div>
                </div>
                
                <!-- Quick Stats -->
                <div class="card mt-3">
                    <div class="card-header">
                        <h6 class="mb-0">Quick Stats</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <small class="text-muted">Total Orders</small>
                            <p class="mb-0 h4"><?php echo $stats['total_orders']; ?></p>
                        </div>
                        <div class="mb-3">
                            <small class="text-muted">Total Spent</small>
                            <p class="mb-0 h4"><?php echo formatPrice($stats['total_spent'] ?? 0); ?></p>
                        </div>
                        <div>
                            <small class="text-muted">Completed Orders</small>
                            <p class="mb-0 h4"><?php echo $stats['completed_orders']; ?></p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="col-12 col-md-9">
                <div class="tab-content">
                    <!-- Overview Tab -->
                    <div class="tab-pane fade show active" id="overview">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">Account Overview</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-12 col-md-6 mb-4">
                                        <h6>Account Information</h6>
                                        <ul class="list-unstyled">
                                            <li class="mb-2">
                                                <strong>Name:</strong> <?php echo htmlspecialchars($currentUser['name']); ?>
                                            </li>
                                            <li class="mb-2">
                                                <strong>Email:</strong> <?php echo htmlspecialchars($currentUser['email']); ?>
                                            </li>
                                            <li class="mb-2">
                                                <strong>Phone:</strong> <?php echo htmlspecialchars($currentUser['phone'] ?? 'Not provided'); ?>
                                            </li>
                                            <li class="mb-2">
                                                <strong>Member Since:</strong> <?php echo formatDate($currentUser['created_at'], 'M d, Y'); ?>
                                            </li>
                                            <li class="mb-2">
                                                <strong>Account Status:</strong> 
                                                <span class="badge bg-success"><?php echo ucfirst($currentUser['status']); ?></span>
                                            </li>
                                        </ul>
                                    </div>
                                    
                                    <div class="col-12 col-md-6 mb-4">
                                        <h6>Recent Orders</h6>
                                        <?php if (!empty($orders)): ?>
                                            <?php foreach (array_slice($orders, 0, 3) as $order): ?>
                                                <div class="d-flex justify-between align-center mb-2 pb-2 border-bottom">
                                                    <div>
                                                        <p class="mb-0 small fw-bold"><?php echo $order['order_number']; ?></p>
                                                        <p class="mb-0 text-muted small"><?php echo formatDate($order['created_at']); ?></p>
                                                    </div>
                                                    <div class="text-end">
                                                        <p class="mb-0 small fw-bold"><?php echo formatPrice($order['total_amount']); ?></p>
                                                        <span class="badge bg-<?php echo $order['order_status'] === 'completed' ? 'success' : 'warning'; ?> small">
                                                            <?php echo ucfirst($order['order_status']); ?>
                                                        </span>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                            <div class="mt-3">
                                                <a href="#orders" class="btn btn-outline-primary btn-sm" data-bs-toggle="pill">
                                                    View All Orders
                                                </a>
                                            </div>
                                        <?php else: ?>
                                            <p class="text-muted">You haven't placed any orders yet.</p>
                                            <a href="<?php echo siteUrl('products.php'); ?>" class="btn btn-primary btn-sm">
                                                Browse Products
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                
                                <!-- Quick Actions -->
                                <div class="row mt-4">
                                    <div class="col-12">
                                        <h6>Quick Actions</h6>
                                        <div class="d-flex gap-2 flex-wrap">
                                            <a href="<?php echo siteUrl('products.php'); ?>" class="btn btn-primary">
                                                🛍️ Shop Now
                                            </a>
                                            <a href="#profile" class="btn btn-outline-primary" data-bs-toggle="pill">
                                                ⚙️ Update Profile
                                            </a>
                                            <a href="<?php echo siteUrl('logout.php'); ?>" class="btn btn-outline-danger">
                                                🚪 Logout
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Orders Tab -->
                    <div class="tab-pane fade" id="orders">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">My Orders</h5>
                            </div>
                            <div class="card-body">
                                <?php if (!empty($orders)): ?>
                                    <div class="table-responsive">
                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <th>Order #</th>
                                                    <th>Date</th>
                                                    <th>Total</th>
                                                    <th>Status</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($orders as $order): ?>
                                                    <tr>
                                                        <td>
                                                            <strong><?php echo $order['order_number']; ?></strong>
                                                        </td>
                                                        <td><?php echo formatDate($order['created_at'], 'M d, Y'); ?></td>
                                                        <td><?php echo formatPrice($order['total_amount']); ?></td>
                                                        <td>
                                                            <span class="badge bg-<?php echo $order['order_status'] === 'completed' ? 'success' : ($order['order_status'] === 'pending' ? 'warning' : 'danger'); ?>">
                                                                <?php echo ucfirst($order['order_status']); ?>
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <button onclick="viewOrderDetails(<?php echo $order['id']; ?>)" class="btn btn-sm btn-outline-primary">
                                                                View Details
                                                            </button>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                    
                                    <!-- Pagination -->
                                    <?php if ($pagination['total_pages'] > 1): ?>
                                        <nav class="mt-3">
                                            <ul class="pagination justify-center">
                                                <li class="page-item <?php echo !$pagination['has_prev'] ? 'disabled' : ''; ?>">
                                                    <a class="page-link" href="?page=<?php echo $page - 1; ?>">Previous</a>
                                                </li>
                                                <?php for ($i = max(1, $page - 2); $i <= min($pagination['total_pages'], $page + 2); $i++): ?>
                                                    <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                                        <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                                                    </li>
                                                <?php endfor; ?>
                                                <li class="page-item <?php echo !$pagination['has_next'] ? 'disabled' : ''; ?>">
                                                    <a class="page-link" href="?page=<?php echo $page + 1; ?>">Next</a>
                                                </li>
                                            </ul>
                                        </nav>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <div class="text-center py-5">
                                        <div style="font-size: 4rem; margin-bottom: 1rem;">📦</div>
                                        <h4 class="mb-3">No Orders Yet</h4>
                                        <p class="text-muted mb-4">You haven't placed any orders. Start shopping to see your orders here.</p>
                                        <a href="<?php echo siteUrl('products.php'); ?>" class="btn btn-primary">
                                            Browse Products
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Profile Tab -->
                    <div class="tab-pane fade" id="profile">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">Profile Settings</h5>
                            </div>
                            <div class="card-body">
                                <form method="POST" action="update-profile.php">
                                    <div class="row">
                                        <div class="col-12 col-md-6 mb-3">
                                            <label for="name" class="form-label">Full Name</label>
                                            <input type="text" id="name" name="name" class="form-control" 
                                                   value="<?php echo htmlspecialchars($currentUser['name']); ?>" required>
                                        </div>
                                        
                                        <div class="col-12 col-md-6 mb-3">
                                            <label for="email" class="form-label">Email Address</label>
                                            <input type="email" id="email" name="email" class="form-control" 
                                                   value="<?php echo htmlspecialchars($currentUser['email']); ?>" required>
                                        </div>
                                        
                                        <div class="col-12 col-md-6 mb-3">
                                            <label for="phone" class="form-label">Phone Number</label>
                                            <input type="tel" id="phone" name="phone" class="form-control" 
                                                   value="<?php echo htmlspecialchars($currentUser['phone'] ?? ''); ?>">
                                        </div>
                                        
                                        <div class="col-12 col-md-6 mb-3">
                                            <label for="current_password" class="form-label">Current Password</label>
                                            <input type="password" id="current_password" name="current_password" class="form-control">
                                            <small class="text-muted">Enter only if you want to change password</small>
                                        </div>
                                        
                                        <div class="col-12 col-md-6 mb-3">
                                            <label for="new_password" class="form-label">New Password</label>
                                            <input type="password" id="new_password" name="new_password" class="form-control">
                                            <small class="text-muted">Leave blank to keep current password</small>
                                        </div>
                                        
                                        <div class="col-12 col-md-6 mb-3">
                                            <label for="confirm_password" class="form-label">Confirm New Password</label>
                                            <input type="password" id="confirm_password" name="confirm_password" class="form-control">
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex gap-2">
                                        <button type="submit" class="btn btn-primary">
                                            Update Profile
                                        </button>
                                        <button type="reset" class="btn btn-outline-secondary">
                                            Reset
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Downloads Tab -->
                    <div class="tab-pane fade" id="downloads">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">My Downloads</h5>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-info">
                                    <h6>📥 Download Information</h6>
                                    <p class="mb-0 small">You can download each product up to 5 times. Download links expire after 7 days for security reasons.</p>
                                </div>
                                
                                <?php
                                // Get downloadable items
                                $downloadsSql = "SELECT oi.*, o.order_number, o.created_at as order_date
                                                FROM order_items oi
                                                JOIN orders o ON oi.order_id = o.id
                                                WHERE o.user_id = ? AND o.order_status = 'completed'
                                                ORDER BY o.created_at DESC";
                                $downloadableItems = fetchAll($downloadsSql, [$_SESSION['user_id']]);
                                ?>
                                
                                <?php if (!empty($downloadableItems)): ?>
                                    <div class="table-responsive">
                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <th>Product</th>
                                                    <th>Order</th>
                                                    <th>Purchased</th>
                                                    <th>Downloads</th>
                                                    <th>Expires</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($downloadableItems as $item): ?>
                                                    <tr>
                                                        <td>
                                                            <strong><?php echo htmlspecialchars($item['product_title']); ?></strong>
                                                        </td>
                                                        <td><?php echo $item['order_number']; ?></td>
                                                        <td><?php echo formatDate($item['order_date'], 'M d, Y'); ?></td>
                                                        <td>
                                                            <?php echo $item['download_count']; ?>/<?php echo $item['download_limit']; ?>
                                                        </td>
                                                        <td>
                                                            <?php 
                                                            if ($item['download_expiry']) {
                                                                $expiry = new DateTime($item['download_expiry']);
                                                                $now = new DateTime();
                                                                if ($expiry > $now) {
                                                                    echo formatDate($item['download_expiry'], 'M d, Y');
                                                                } else {
                                                                    echo '<span class="text-danger">Expired</span>';
                                                                }
                                                            } else {
                                                                echo 'Never';
                                                            }
                                                            ?>
                                                        </td>
                                                        <td>
                                                            <?php 
                                                            $canDownload = canDownloadProduct($item['id'], $_SESSION['user_id']);
                                                            if ($canDownload) {
                                                                ?>
                                                                <button onclick="downloadProduct(<?php echo $item['id']; ?>)" class="btn btn-sm btn-primary">
                                                                    ⬇️ Download
                                                                </button>
                                                                <?php
                                                            } else {
                                                                echo '<span class="text-muted small">Not available</span>';
                                                            }
                                                            ?>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php else: ?>
                                    <div class="text-center py-5">
                                        <div style="font-size: 4rem; margin-bottom: 1rem;">⬇️</div>
                                        <h4 class="mb-3">No Downloads Available</h4>
                                        <p class="text-muted mb-4">You don't have any completed orders with downloadable products yet.</p>
                                        <a href="<?php echo siteUrl('products.php'); ?>" class="btn btn-primary">
                                            Browse Products
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Support Tab -->
                    <div class="tab-pane fade" id="support">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">Support Center</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-12 col-md-6 mb-4">
                                        <h6>Contact Support</h6>
                                        <p class="text-muted mb-3">Need help? Create a support ticket and we'll get back to you soon.</p>
                                        <a href="<?php echo siteUrl('support-ticket.php'); ?>" class="btn btn-primary">
                                            Create Support Ticket
                                        </a>
                                    </div>
                                    
                                    <div class="col-12 col-md-6 mb-4">
                                        <h6>Quick Links</h6>
                                        <ul class="list-unstyled">
                                            <li class="mb-2">
                                                <a href="<?php echo siteUrl('faq.php'); ?>" class="text-decoration-none">
                                                    ❓ Frequently Asked Questions
                                                </a>
                                            </li>
                                            <li class="mb-2">
                                                <a href="<?php echo siteUrl('terms.php'); ?>" class="text-decoration-none">
                                                    📄 Terms of Service
                                                </a>
                                            </li>
                                            <li class="mb-2">
                                                <a href="<?php echo siteUrl('privacy.php'); ?>" class="text-decoration-none">
                                                    🔒 Privacy Policy
                                                </a>
                                            </li>
                                            <li class="mb-2">
                                                <a href="mailto:<?php echo SITE_EMAIL; ?>" class="text-decoration-none">
                                                    ✉️ <?php echo SITE_EMAIL; ?>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                
                                <!-- Existing Tickets -->
                                <?php
                                $tickets = getUserTickets($_SESSION['user_id']);
                                if (!empty($tickets)):
                                ?>
                                    <div class="mt-4">
                                        <h6>Your Support Tickets</h6>
                                        <div class="table-responsive">
                                            <table class="table">
                                                <thead>
                                                    <tr>
                                                        <th>Subject</th>
                                                        <th>Status</th>
                                                        <th>Created</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($tickets as $ticket): ?>
                                                        <tr>
                                                            <td><?php echo htmlspecialchars($ticket['subject']); ?></td>
                                                            <td>
                                                                <span class="badge bg-<?php echo $ticket['status'] === 'open' ? 'danger' : ($ticket['status'] === 'in_progress' ? 'warning' : 'success'); ?>">
                                                                    <?php echo ucfirst($ticket['status']); ?>
                                                                </span>
                                                            </td>
                                                            <td><?php echo formatDate($ticket['created_at'], 'M d, Y'); ?></td>
                                                            <td>
                                                                <button onclick="viewTicket(<?php echo $ticket['id']; ?>)" class="btn btn-sm btn-outline-primary">
                                                                    View
                                                                </button>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Tab navigation
document.querySelectorAll('.nav-link[data-bs-toggle="pill"]').forEach(link => {
    link.addEventListener('click', function(e) {
        // Remove active class from all links
        document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));
        // Add active class to clicked link
        this.classList.add('active');
    });
});

// View order details
function viewOrderDetails(orderId) {
    // In a real implementation, this would open a modal or redirect to order details page
    alert('Order details functionality would be implemented here. Order ID: ' + orderId);
}

// Download product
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
            flashMessage('success', 'Download started successfully!');
            
            // Update download count display
            location.reload();
        } else {
            flashMessage('danger', data.message || 'Download failed. Please try again.');
        }
    })
    .catch(error => {
        console.error('Download error:', error);
        flashMessage('danger', 'An error occurred. Please try again.');
    })
    .finally(() => {
        button.disabled = false;
        button.textContent = originalText;
    });
}

// View support ticket
function viewTicket(ticketId) {
    // In a real implementation, this would open a modal with ticket details
    alert('Support ticket details would be shown here. Ticket ID: ' + ticketId);
}
</script>

<?php include 'includes/footer.php'; ?>
