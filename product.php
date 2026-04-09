<?php
require_once 'config/config.php';

// Get product ID
$productId = intval($_GET['id'] ?? 0);

if ($productId <= 0) {
    flashMessage('danger', 'Invalid product ID.');
    redirect('products.php');
}

// Get product details
$product = getProductById($productId);

if (!$product) {
    flashMessage('danger', 'Product not found.');
    redirect('products.php');
}

// Get related products
$relatedProducts = getRelatedProducts($productId, $product['category_id'], 4);

// Increment popularity count
executeQuery("UPDATE products SET popularity_count = popularity_count + 1 WHERE id = ?", [$productId]);

$pageTitle = htmlspecialchars($product['title']) . ' - ' . SITE_NAME;
$metaDescription = htmlspecialchars(substr($product['description'], 0, 160));
$metaKeywords = htmlspecialchars($product['tags'] ?? 'digital product, ' . $product['title']);

include 'includes/header.php';
?>

<!-- Breadcrumb -->
<section class="py-3" style="background-color: var(--surface);">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo siteUrl(); ?>">Home</a></li>
                <li class="breadcrumb-item"><a href="<?php echo siteUrl('products.php'); ?>">Products</a></li>
                <?php if ($product['category_name']): ?>
                    <li class="breadcrumb-item">
                        <a href="<?php echo siteUrl('products.php?category=' . $product['category_id']); ?>">
                            <?php echo htmlspecialchars($product['category_name']); ?>
                        </a>
                    </li>
                <?php endif; ?>
                <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($product['title']); ?></li>
            </ol>
        </nav>
    </div>
</section>

<!-- Product Detail -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <!-- Product Images -->
            <div class="col-12 col-md-6 mb-4">
                <div class="card">
                    <div class="card-body p-0">
                        <?php if ($product['screenshot_images']): ?>
                            <?php 
                            $images = json_decode($product['screenshot_images'], true);
                            if (is_array($images) && !empty($images)):
                            ?>
                                <!-- Main Image -->
                                <div id="main-image" class="mb-3">
                                    <img src="<?php echo htmlspecialchars($images[0]); ?>" 
                                         alt="<?php echo htmlspecialchars($product['title']); ?>" 
                                         class="w-100" 
                                         style="max-height: 400px; object-fit: cover;">
                                </div>
                                
                                <!-- Thumbnail Gallery -->
                                <?php if (count($images) > 1): ?>
                                    <div class="d-flex gap-2 overflow-auto">
                                        <?php foreach ($images as $index => $image): ?>
                                            <img src="<?php echo htmlspecialchars($image); ?>" 
                                                 alt="Thumbnail <?php echo $index + 1; ?>" 
                                                 class="img-thumbnail cursor-pointer" 
                                                 style="width: 80px; height: 80px; object-fit: cover;"
                                                 onclick="changeMainImage('<?php echo htmlspecialchars($image); ?>')">
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            <?php endif; ?>
                        <?php else: ?>
                            <img src="<?php echo assetUrl('images/product-placeholder.jpg'); ?>" 
                                 alt="<?php echo htmlspecialchars($product['title']); ?>" 
                                 class="w-100" 
                                 style="max-height: 400px; object-fit: cover;">
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Demo Link -->
                <?php if ($product['demo_url']): ?>
                    <div class="mt-3">
                        <a href="<?php echo htmlspecialchars($product['demo_url']); ?>" 
                           target="_blank" 
                           class="btn btn-outline-primary btn-block">
                            🔗 View Live Demo
                        </a>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Product Info -->
            <div class="col-12 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <!-- Product Title and Badge -->
                        <div class="d-flex justify-between align-start mb-3">
                            <h1 class="h2 mb-0"><?php echo htmlspecialchars($product['title']); ?></h1>
                            <?php if ($product['featured']): ?>
                                <span class="badge bg-warning text-dark">Featured</span>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Category -->
                        <div class="mb-3">
                            <span class="badge bg-primary"><?php echo htmlspecialchars($product['category_name'] ?? 'Uncategorized'); ?></span>
                        </div>
                        
                        <!-- Price -->
                        <div class="mb-4">
                            <h2 class="text-primary mb-0"><?php echo formatPrice($product['price']); ?></h2>
                        </div>
                        
                        <!-- Short Description -->
                        <?php if ($product['short_description']): ?>
                            <div class="mb-4">
                                <p class="text-muted"><?php echo htmlspecialchars($product['short_description']); ?></p>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Product Features -->
                        <div class="mb-4">
                            <h5>Product Information</h5>
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <strong>File Type:</strong> 
                                    <span><?php echo htmlspecialchars($product['file_type'] ?? 'Digital Download'); ?></span>
                                </li>
                                <li class="mb-2">
                                    <strong>File Size:</strong> 
                                    <span><?php echo htmlspecialchars($product['file_size'] ?? 'Varies'); ?></span>
                                </li>
                                <li class="mb-2">
                                    <strong>Download Limit:</strong> 
                                    <span><?php echo $product['download_limit']; ?> times per purchase</span>
                                </li>
                                <li class="mb-2">
                                    <strong>Downloads:</strong> 
                                    <span><?php echo number_format($product['popularity_count']); ?></span>
                                </li>
                            </ul>
                        </div>
                        
                        <!-- Purchase Buttons -->
                        <div class="d-grid gap-2">
                            <button onclick="addToCart(<?php echo $product['id']; ?>)" class="btn btn-primary btn-lg">
                                🛒 Add to Cart
                            </button>
                            <a href="<?php echo siteUrl('checkout.php'); ?>" class="btn btn-outline-primary">
                                Buy Now - Instant Download
                            </a>
                        </div>
                        
                        <!-- Security Badge -->
                        <div class="mt-3 text-center">
                            <small class="text-muted">
                                🔒 Secure checkout • Instant download • 7-day support
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Product Description -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="mb-0">Product Description</h3>
                    </div>
                    <div class="card-body">
                        <div class="product-description">
                            <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Related Products -->
        <?php if (!empty($relatedProducts)): ?>
            <div class="row mt-5">
                <div class="col-12">
                    <h3 class="mb-4">Related Products</h3>
                    <div class="row">
                        <?php foreach ($relatedProducts as $related): ?>
                            <div class="col-12 col-md-6 col-lg-3 mb-4">
                                <div class="card h-100">
                                    <?php if ($related['screenshot_images']): ?>
                                        <?php 
                                        $images = json_decode($related['screenshot_images'], true);
                                        $firstImage = is_array($images) && !empty($images) ? $images[0] : assetUrl('images/product-placeholder.jpg');
                                        ?>
                                        <img src="<?php echo htmlspecialchars($firstImage); ?>" 
                                             alt="<?php echo htmlspecialchars($related['title']); ?>" 
                                             class="card-img-top" 
                                             style="height: 150px; object-fit: cover;">
                                    <?php else: ?>
                                        <img src="<?php echo assetUrl('images/product-placeholder.jpg'); ?>" 
                                             alt="<?php echo htmlspecialchars($related['title']); ?>" 
                                             class="card-img-top" 
                                             style="height: 150px; object-fit: cover;">
                                    <?php endif; ?>
                                    
                                    <div class="card-body">
                                        <h5 class="card-title"><?php echo htmlspecialchars($related['title']); ?></h5>
                                        <p class="card-text text-muted small"><?php echo htmlspecialchars(substr($related['description'], 0, 80)); ?>...</p>
                                        <div class="d-flex justify-between align-center mb-2">
                                            <span class="text-primary fw-bold"><?php echo formatPrice($related['price']); ?></span>
                                            <span class="badge bg-secondary small"><?php echo htmlspecialchars($related['category_name']); ?></span>
                                        </div>
                                        <a href="<?php echo siteUrl('product.php?id=' . $related['id']); ?>" class="btn btn-primary btn-sm btn-block">
                                            View Details
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<script>
function changeMainImage(imageSrc) {
    const mainImage = document.querySelector('#main-image img');
    if (mainImage) {
        mainImage.src = imageSrc;
    }
}

// Add to cart functionality
function addToCart(productId) {
    const button = event.target;
    const originalText = button.textContent;
    
    button.disabled = true;
    button.textContent = 'Adding...';
    
    fetch('<?php echo siteUrl("api/cart.php"); ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({
            product_id: productId,
            quantity: 1
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Show success message
            const alert = document.createElement('div');
            alert.className = 'alert alert-success alert-dismissible position-fixed top-0 start-50 translate-middle-x mt-3';
            alert.style.zIndex = '9999';
            alert.innerHTML = `
                ${data.message}
                <button type="button" class="btn-close" onclick="this.parentElement.remove()"></button>
            `;
            document.body.appendChild(alert);
            
            // Update cart count if exists
            const cartCount = document.querySelector('.cart-count');
            if (cartCount) {
                cartCount.textContent = data.cart_count || '0';
            }
            
            // Change button to show success
            button.textContent = '✓ Added to Cart';
            button.classList.remove('btn-primary');
            button.classList.add('btn-success');
            
            // Reset button after 2 seconds
            setTimeout(() => {
                button.textContent = originalText;
                button.classList.remove('btn-success');
                button.classList.add('btn-primary');
                button.disabled = false;
            }, 2000);
        } else {
            // Show error message
            const alert = document.createElement('div');
            alert.className = 'alert alert-danger alert-dismissible position-fixed top-0 start-50 translate-middle-x mt-3';
            alert.style.zIndex = '9999';
            alert.innerHTML = `
                ${data.message}
                <button type="button" class="btn-close" onclick="this.parentElement.remove()"></button>
            `;
            document.body.appendChild(alert);
            
            button.disabled = false;
            button.textContent = originalText;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        button.disabled = false;
        button.textContent = originalText;
        
        // Show error message
        const alert = document.createElement('div');
        alert.className = 'alert alert-danger alert-dismissible position-fixed top-0 start-50 translate-middle-x mt-3';
        alert.style.zIndex = '9999';
        alert.innerHTML = `
            An error occurred. Please try again.
            <button type="button" class="btn-close" onclick="this.parentElement.remove()"></button>
        `;
        document.body.appendChild(alert);
    });
    
    // Auto-remove alerts
    setTimeout(() => {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            if (alert.querySelector('.btn-close')) {
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 300);
            }
        });
    }, 5000);
}
</script>

<?php include 'includes/footer.php'; ?>
