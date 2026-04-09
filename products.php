<?php
require_once 'config/config.php';

// Get pagination and filter parameters
$page = max(1, intval($_GET['page'] ?? 1));
$category = intval($_GET['category'] ?? 0);
$search = sanitizeInput($_GET['search'] ?? '');
$sort = sanitizeInput($_GET['sort'] ?? 'newest');
$limit = 12;
$offset = ($page - 1) * $limit;

// Build query
$whereConditions = ["p.status = 'active'"];
$params = [];

if ($category > 0) {
    $whereConditions[] = "p.category_id = ?";
    $params[] = $category;
}

if ($search) {
    $whereConditions[] = "(p.title LIKE ? OR p.description LIKE ?)";
    $searchTerm = '%' . $search . '%';
    $params[] = $searchTerm;
    $params[] = $searchTerm;
}

$whereClause = implode(' AND ', $whereConditions);

// Add sorting
$orderBy = "ORDER BY ";
switch ($sort) {
    case 'price_low':
        $orderBy .= "p.price ASC";
        break;
    case 'price_high':
        $orderBy .= "p.price DESC";
        break;
    case 'popular':
        $orderBy .= "p.popularity_count DESC";
        break;
    case 'name':
        $orderBy .= "p.title ASC";
        break;
    default:
        $orderBy .= "p.created_at DESC";
}

// Get total count
$countSql = "SELECT COUNT(*) as total FROM products p WHERE $whereClause";
$totalResult = fetchOne($countSql, $params);
$totalProducts = $totalResult['total'];

// Get pagination info
$pagination = paginate($totalProducts, $limit, $page);

// Get products
$sql = "SELECT p.*, c.name as category_name 
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id 
        WHERE $whereClause 
        $orderBy 
        LIMIT ? OFFSET ?";
$productsParams = array_merge($params, [$limit, $offset]);
$products = fetchAll($sql, $productsParams);

// Get categories for filter
$categories = getAllCategories();

$pageTitle = 'Products - ' . SITE_NAME;
$metaDescription = 'Browse our collection of premium food products including honey, recipes, and more.';
$metaKeywords = 'food products, honey, recipes, buy food products';

include 'includes/header.php';
?>

<!-- Page Header -->
<section class="py-5" style="background-color: var(--surface);">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1 class="mb-3">Food Products</h1>
                <p class="text-muted mb-4">Discover our collection of premium food products</p>
                
                <!-- Search Bar -->
                <form method="GET" class="mb-4">
                    <div class="row">
                        <div class="col-12 col-md-8">
                            <input type="text" name="search" class="form-control" placeholder="Search products..." 
                                   value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                        <div class="col-12 col-md-4">
                            <button type="submit" class="btn btn-primary btn-block">
                                🔍 Search
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Filters and Products -->
<section class="py-4">
    <div class="container">
        <div class="row">
            <!-- Filters Sidebar -->
            <div class="col-12 col-md-3 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Filters</h5>
                    </div>
                    <div class="card-body">
                        <!-- Category Filter -->
                        <div class="mb-4">
                            <h6 class="mb-3">Categories</h6>
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <a href="<?php echo siteUrl('products.php?search=' . urlencode($search) . '&sort=' . $sort); ?>" 
                                       class="text-decoration-none <?php echo $category == 0 ? 'text-primary fw-bold' : 'text-muted'; ?>">
                                        All Categories
                                    </a>
                                </li>
                                <?php foreach ($categories as $cat): ?>
                                    <li class="mb-2">
                                        <a href="<?php echo siteUrl('products.php?category=' . $cat['id'] . '&search=' . urlencode($search) . '&sort=' . $sort); ?>" 
                                           class="text-decoration-none <?php echo $category == $cat['id'] ? 'text-primary fw-bold' : 'text-muted'; ?>">
                                            <?php echo htmlspecialchars($cat['name']); ?>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        
                        <!-- Sort Options -->
                        <div class="mb-4">
                            <h6 class="mb-3">Sort By</h6>
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <a href="<?php echo siteUrl('products.php?category=' . $category . '&search=' . urlencode($search) . '&sort=newest'); ?>" 
                                       class="text-decoration-none <?php echo $sort == 'newest' ? 'text-primary fw-bold' : 'text-muted'; ?>">
                                        Newest First
                                    </a>
                                </li>
                                <li class="mb-2">
                                    <a href="<?php echo siteUrl('products.php?category=' . $category . '&search=' . urlencode($search) . '&sort=popular'); ?>" 
                                       class="text-decoration-none <?php echo $sort == 'popular' ? 'text-primary fw-bold' : 'text-muted'; ?>">
                                        Most Popular
                                    </a>
                                </li>
                                <li class="mb-2">
                                    <a href="<?php echo siteUrl('products.php?category=' . $category . '&search=' . urlencode($search) . '&sort=price_low'); ?>" 
                                       class="text-decoration-none <?php echo $sort == 'price_low' ? 'text-primary fw-bold' : 'text-muted'; ?>">
                                        Price: Low to High
                                    </a>
                                </li>
                                <li class="mb-2">
                                    <a href="<?php echo siteUrl('products.php?category=' . $category . '&search=' . urlencode($search) . '&sort=price_high'); ?>" 
                                       class="text-decoration-none <?php echo $sort == 'price_high' ? 'text-primary fw-bold' : 'text-muted'; ?>">
                                        Price: High to Low
                                    </a>
                                </li>
                                <li class="mb-2">
                                    <a href="<?php echo siteUrl('products.php?category=' . $category . '&search=' . urlencode($search) . '&sort=name'); ?>" 
                                       class="text-decoration-none <?php echo $sort == 'name' ? 'text-primary fw-bold' : 'text-muted'; ?>">
                                        Name: A to Z
                                    </a>
                                </li>
                            </ul>
                        </div>
                        
                        <!-- Clear Filters -->
                        <div>
                            <a href="<?php echo siteUrl('products.php'); ?>" class="btn btn-outline-primary btn-sm btn-block">
                                Clear Filters
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Products Grid -->
            <div class="col-12 col-md-9">
                <!-- Results Header -->
                <div class="d-flex justify-between align-center mb-4">
                    <div>
                        <p class="mb-0 text-muted">
                            Showing <?php echo ($offset + 1) . '-' . min($offset + $limit, $totalProducts); ?> of <?php echo $totalProducts; ?> products
                        </p>
                    </div>
                    <div>
                        <?php if ($search): ?>
                            <p class="mb-0 text-muted">
                                Search results for: "<strong><?php echo htmlspecialchars($search); ?></strong>"
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Products -->
                <div class="product-grid">
                    <?php if (!empty($products)): ?>
                        <?php foreach ($products as $product): ?>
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
                                    <?php if ($product['featured']): ?>
                                        <span class="badge bg-warning text-dark mb-2">Featured</span>
                                    <?php endif; ?>
                                    
                                    <h3 class="product-title"><?php echo htmlspecialchars($product['title']); ?></h3>
                                    <p class="text-muted small mb-3"><?php echo htmlspecialchars(substr($product['description'], 0, 100)); ?>...</p>
                                    
                                    <div class="d-flex justify-between align-center mb-3">
                                        <span class="product-price"><?php echo formatPrice($product['price']); ?></span>
                                        <span class="badge bg-primary"><?php echo htmlspecialchars($product['category_name'] ?? 'Uncategorized'); ?></span>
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
                        <div class="col-12 text-center py-5">
                            <div style="font-size: 4rem; margin-bottom: 1rem;">📦</div>
                            <h4 class="mb-3">No products found</h4>
                            <p class="text-muted mb-4">
                                <?php if ($search): ?>
                                    No products match your search criteria. Try different keywords or browse our categories.
                                <?php else: ?>
                                    No products available in this category at the moment.
                                <?php endif; ?>
                            </p>
                            <a href="<?php echo siteUrl('products.php'); ?>" class="btn btn-primary">
                                Browse All Products
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Pagination -->
                <?php if ($pagination['total_pages'] > 1): ?>
                    <nav class="mt-5">
                        <ul class="pagination justify-center">
                            <li class="page-item <?php echo !$pagination['has_prev'] ? 'disabled' : ''; ?>">
                                <a class="page-link" href="<?php echo siteUrl('products.php?category=' . $category . '&search=' . urlencode($search) . '&sort=' . $sort . '&page=' . ($page - 1)); ?>">
                                    Previous
                                </a>
                            </li>
                            
                            <?php for ($i = max(1, $page - 2); $i <= min($pagination['total_pages'], $page + 2); $i++): ?>
                                <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                    <a class="page-link" href="<?php echo siteUrl('products.php?category=' . $category . '&search=' . urlencode($search) . '&sort=' . $sort . '&page=' . $i); ?>">
                                        <?php echo $i; ?>
                                    </a>
                                </li>
                            <?php endfor; ?>
                            
                            <li class="page-item <?php echo !$pagination['has_next'] ? 'disabled' : ''; ?>">
                                <a class="page-link" href="<?php echo siteUrl('products.php?category=' . $category . '&search=' . urlencode($search) . '&sort=' . $sort . '&page=' . ($page + 1)); ?>">
                                    Next
                                </a>
                            </li>
                        </ul>
                    </nav>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
