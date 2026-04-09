<?php
require_once 'config/config.php';

// Get featured products
$featuredProducts = getFeaturedProducts(6);
$categories = getAllCategories();

$pageTitle = 'Home - ' . SITE_NAME;
$metaDescription = 'Discover premium food products at MALNADHONEY. Honey, recipes, and more for professionals.';
$metaKeywords = 'food products, honey, recipes, professional tools';

include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1 class="hero-title">Premium Food Products</h1>
                <p class="hero-subtitle">Discover high-quality honey, recipes, and food resources for professionals</p>
                <div class="mt-4">
                    <a href="<?php echo siteUrl('products.php'); ?>" class="btn btn-light btn-lg me-3">
                        Explore Products
                    </a>
                    <a href="<?php echo siteUrl('about.php'); ?>" class="btn btn-outline-light btn-lg">
                        Learn More
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h2>Why Choose MALNADHONEY?</h2>
                <p class="text-muted">We provide the best food products with exceptional quality and support</p>
            </div>
        </div>
        
        <div class="row">
            <div class="col-12 col-md-4 mb-4">
                <div class="card h-100 text-center">
                    <div class="card-body">
                        <div class="mb-3">
                            <span style="font-size: 3rem;">🔒</span>
                        </div>
                        <h4>Secure Downloads</h4>
                        <p class="text-muted">All downloads are secure and encrypted. Your purchases are protected with our advanced security system.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-12 col-md-4 mb-4">
                <div class="card h-100 text-center">
                    <div class="card-body">
                        <div class="mb-3">
                            <span style="font-size: 3rem;">⚡</span>
                        </div>
                        <h4>Instant Access</h4>
                        <p class="text-muted">Get instant access to your purchased products. No waiting time, download immediately after payment.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-12 col-md-4 mb-4">
                <div class="card h-100 text-center">
                    <div class="card-body">
                        <div class="mb-3">
                            <span style="font-size: 3rem;">🎯</span>
                        </div>
                        <h4>Quality Guaranteed</h4>
                        <p class="text-muted">All products are carefully curated and tested to ensure the highest quality standards for our customers.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="py-5" style="background-color: var(--surface);">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h2>Browse Categories</h2>
                <p class="text-muted">Find exactly what you're looking for in our organized categories</p>
            </div>
        </div>
        
        <div class="row">
            <?php if (!empty($categories)): ?>
                <?php foreach ($categories as $category): ?>
                    <div class="col-12 col-md-6 col-lg-4 mb-4">
                        <a href="<?php echo siteUrl('products.php?category=' . $category['id']); ?>" class="card text-decoration-none h-100">
                            <div class="card-body text-center">
                                <div class="mb-3">
                                    <span style="font-size: 2.5rem;">
                                        <?php
                                        $icons = [
                                            'honey' => '🍯',
                                            'recipes' => '�',
                                            'images' => '🖼️',
                                            'tools' => '�'
                                        ];
                                        echo $icons[$category['slug']] ?? '📦';
                                        ?>
                                    </span>
                                </div>
                                <h4 class="text-primary"><?php echo htmlspecialchars($category['name']); ?></h4>
                                <p class="text-muted"><?php echo htmlspecialchars($category['description']); ?></p>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <p class="text-muted">No categories available at the moment.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Featured Products Section -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h2>Featured Products</h2>
                <p class="text-muted">Check out our most popular food products</p>
            </div>
        </div>
        
        <div class="product-grid">
            <?php if (!empty($featuredProducts)): ?>
                <?php foreach ($featuredProducts as $product): ?>
                    <div class="product-card">
                        <?php if ($product['screenshot_images']): ?>
                            <?php 
                            $images = json_decode($product['screenshot_images'], true);
                            $firstImage = is_array($images) && !empty($images) ? $images[0] : assetUrl('images/product-placeholder.jpg');
                            ?>
                            <img src="<?php echo htmlspecialchars($firstImage); ?>" 
                                 alt="<?php echo htmlspecialchars($product['title']); ?>" 
                                 class="product-image">
                        <?php else: ?>
                            <img src="<?php echo assetUrl('images/product-placeholder.jpg'); ?>" 
                                 alt="<?php echo htmlspecialchars($product['title']); ?>" 
                                 class="product-image">
                        <?php endif; ?>
                        
                        <div class="product-content">
                            <h3 class="product-title"><?php echo htmlspecialchars($product['title']); ?></h3>
                            <p class="text-muted small"><?php echo htmlspecialchars(substr($product['description'], 0, 100)); ?>...</p>
                            
                            <div class="d-flex justify-between align-center mb-3">
                                <span class="product-price"><?php echo formatPrice($product['price']); ?></span>
                                <span class="badge bg-primary"><?php echo htmlspecialchars($product['category_name']); ?></span>
                            </div>
                            
                            <div class="d-flex gap-2">
                                <a href="<?php echo siteUrl('product.php?id=' . $product['id']); ?>" class="btn btn-primary btn-sm flex-1">
                                    View Details
                                </a>
                                <button onclick="addToCart(<?php echo $product['id']; ?>)" class="btn btn-outline-primary btn-sm">
                                    🛒
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <p class="text-muted">No featured products available at the moment.</p>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="text-center mt-5">
            <a href="<?php echo siteUrl('products.php'); ?>" class="btn btn-primary btn-lg">
                View All Products
            </a>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="py-5" style="background-color: var(--surface);">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h2>What Our Customers Say</h2>
                <p class="text-muted">Real feedback from our valued customers</p>
            </div>
        </div>
        
        <div class="row">
            <div class="col-12 col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="mb-3">
                            <span class="text-warning">★★★★★</span>
                        </div>
                        <p class="text-muted">"Excellent quality products and amazing customer support. The templates I purchased saved me hours of work!"</p>
                        <div class="d-flex align-center">
                            <div class="me-3">
                                <div style="width: 40px; height: 40px; border-radius: 50%; background-color: var(--primary-color); display: flex; align-items: center; justify-content: center; color: white;">
                                    JD
                                </div>
                            </div>
                            <div>
                                <strong>John Doe</strong>
                                <p class="text-muted mb-0 small">Web Developer</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-12 col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="mb-3">
                            <span class="text-warning">★★★★★</span>
                        </div>
                        <p class="text-muted">"Great marketplace for food products. Instant downloads and secure transactions. Highly recommended!"</p>
                        <div class="d-flex align-center">
                            <div class="me-3">
                                <div style="width: 40px; height: 40px; border-radius: 50%; background-color: var(--secondary-color); display: flex; align-items: center; justify-content: center; color: white;">
                                    SM
                                </div>
                            </div>
                            <div>
                                <strong>Sarah Miller</strong>
                                <p class="text-muted mb-0 small">UI Designer</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-12 col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="mb-3">
                            <span class="text-warning">★★★★★</span>
                        </div>
                        <p class="text-muted">"The quality of the e-books and courses is outstanding. Worth every penny! Will definitely buy again."</p>
                        <div class="d-flex align-center">
                            <div class="me-3">
                                <div style="width: 40px; height: 40px; border-radius: 50%; background-color: var(--success-color); display: flex; align-items: center; justify-content: center; color: white;">
                                    RJ
                                </div>
                            </div>
                            <div>
                                <strong>Robert Johnson</strong>
                                <p class="text-muted mb-0 small">Marketing Manager</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-5 text-center" style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); color: white;">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="mb-3">Ready to Get Started?</h2>
                <p class="mb-4">Join thousands of satisfied customers and discover amazing food products today!</p>
                <div class="d-flex justify-center gap-3 flex-wrap">
                    <a href="<?php echo siteUrl('products.php'); ?>" class="btn btn-light btn-lg">
                        Browse Products
                    </a>
                    <a href="<?php echo siteUrl('register.php'); ?>" class="btn btn-outline-light btn-lg">
                        Create Account
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
