<?php
// Include config file and initialize the session
require_once 'config/database.php';
session_start();

// Initialize variables
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category = isset($_GET['category']) ? $_GET['category'] : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'newest';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 12; // Number of products per page
$offset = ($page - 1) * $per_page;

// Build the SQL query
$sql = "SELECT * FROM products WHERE 1=1";
$params = [];

// Add search condition
if (!empty($search)) {
    $sql .= " AND (name LIKE :search OR description LIKE :search)";
    $params[':search'] = "%$search%";
}

// Add category filter if selected
if (!empty($category)) {
    $sql .= " AND category = :category";
    $params[':category'] = $category;
}

// Add sorting
switch ($sort) {
    case 'price_low':
        $sql .= " ORDER BY (CASE WHEN discount_price IS NOT NULL THEN discount_price ELSE selling_price END) ASC";
        break;
    case 'price_high':
        $sql .= " ORDER BY (CASE WHEN discount_price IS NOT NULL THEN discount_price ELSE selling_price END) DESC";
        break;
    case 'name_asc':
        $sql .= " ORDER BY name ASC";
        break;
    case 'name_desc':
        $sql .= " ORDER BY name DESC";
        break;
    default: // 'newest' and default
        $sql .= " ORDER BY created_at DESC";
        break;
}

// Add pagination
$sql_count = str_replace('SELECT *', 'SELECT COUNT(*) as total', $sql);

// Prepare and execute the count query
$stmt_count = $pdo->prepare($sql_count);
foreach ($params as $key => $value) {
    $stmt_count->bindValue($key, $value);
}
$stmt_count->execute();
$total_products = $stmt_count->fetch(PDO::FETCH_ASSOC)['total'];
$total_pages = ceil($total_products / $per_page);

// Add limit and offset to the main query
$sql .= " LIMIT :offset, :per_page";

// Prepare and execute the main query
$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue($key, $value);
}
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->bindValue(':per_page', $per_page, PDO::PARAM_INT);
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get distinct categories for filter
$categories = $pdo->query("SELECT DISTINCT category FROM products WHERE category IS NOT NULL AND category != ''")->fetchAll(PDO::FETCH_COLUMN);

// Set page title
$page_title = "Our Premium Coffee Selection";
$meta_description = "Browse our premium selection of imported coffee beans from around the world. Find your perfect cup of coffee at CAFFORY.";
?>

<?php include 'includes/header.php'; ?>

<style>
.product-image-container {
    width: 100%;
    height: 350px;
    overflow: hidden;
    position: relative;
    background: #f8f9fa;
    display: flex;
    align-items: center;
    justify-content: center;
}

.product-image {
    max-width: 100%;
    max-height: 100%;
    width: auto;
    height: auto;
    object-fit: contain;
    object-position: center;
    transition: transform 0.3s ease;
}

.product-card:hover .product-image {
    transform: scale(1.05);
}

.product-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}
</style>

<!-- Page Header -->
<div class="page-header py-5 fade-in">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h1 class="display-4 fw-bold text-dark animated-text">Our Premium Coffee Selection</h1>
                <p class="lead">Discover the finest imported coffee beans from around the world</p>
            </div>
        </div>
    </div>
</div>

<!-- Products Section -->
<section class="py-5">
    <div class="container">
        <!-- Search and Filter -->
        <div class="row mb-4">
            <div class="col-md-6 mb-3 mb-md-0">
                <form action="products.php" method="get" class="d-flex">
                    <input type="text" name="search" class="form-control me-2" placeholder="Search products..." value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i>
                    </button>
                    <?php if (!empty($search) || !empty($category) || $sort !== 'newest'): ?>
                        <a href="products.php" class="btn btn-outline-secondary ms-2">
                            <i class="fas fa-times"></i>
                        </a>
                    <?php endif; ?>
                </form>
            </div>
            <div class="col-md-6 d-flex justify-content-md-end">
                <div class="d-flex">
                    <div class="me-3">
                        <select class="form-select" id="categoryFilter" onchange="this.options[this.selectedIndex].value && (window.location = 'products.php?category='+this.value+'&sort=<?php echo $sort; ?>')">
                            <option value="">All Categories</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo htmlspecialchars($cat); ?>" <?php echo $category === $cat ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars(ucfirst($cat)); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <select class="form-select" id="sortBy" onchange="window.location = 'products.php?category=<?php echo $category; ?>&sort='+this.value">
                            <option value="newest" <?php echo $sort === 'newest' ? 'selected' : ''; ?>>Newest</option>
                            <option value="price_low" <?php echo $sort === 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option>
                            <option value="price_high" <?php echo $sort === 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option>
                            <option value="name_asc" <?php echo $sort === 'name_asc' ? 'selected' : ''; ?>>Name: A to Z</option>
                            <option value="name_desc" <?php echo $sort === 'name_desc' ? 'selected' : ''; ?>>Name: Z to A</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="row">
            <?php if (count($products) > 0): ?>
                <?php foreach ($products as $product): ?>
                    <div class="col-lg-3 col-md-4 col-6 mb-4">
                        <div class="card product-card h-100">
                            <?php if ($product['discount_price']): ?>
                                <div class="badge bg-danger position-absolute" style="top: 10px; right: 10px; z-index: 10;">
                                    <?php echo round((($product['selling_price'] - $product['discount_price']) / $product['selling_price']) * 100); ?>% OFF
                                </div>
                            <?php endif; ?>
                            <div class="product-image-container">
                                <img src="assets/images/products/<?php echo !empty($product['image']) ? $product['image'] : 'default.jpg'; ?>" 
                                     class="product-image" 
                                     alt="<?php echo htmlspecialchars($product['name']); ?>"
                                     onerror="this.src='assets/images/products/default.jpg'">
                            </div>
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">
                                    <a href="product-details.php?id=<?php echo $product['id']; ?>" class="text-dark text-decoration-none">
                                        <?php echo htmlspecialchars($product['name']); ?>
                                    </a>
                                </h5>
                                <p class="card-text text-muted small mb-3">
                                    <?php echo mb_strimwidth(strip_tags($product['description']), 0, 80, '...'); ?>
                                </p>
                                <div class="mt-auto">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <div>
                                            <?php if ($product['discount_price']): ?>
                                                <span class="h5 mb-0 text-primary">৳<?php echo number_format($product['discount_price'], 2); ?></span>
                                                <small class="text-muted text-decoration-line-through ms-2">৳<?php echo number_format($product['selling_price'], 2); ?></small>
                                            <?php else: ?>
                                                <span class="h5 mb-0 text-primary">৳<?php echo number_format($product['selling_price'], 2); ?></span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="text-muted small">
                                            <i class="fas fa-box-open me-1"></i> <?php echo $product['stock'] > 0 ? 'In Stock' : 'Out of Stock'; ?>
                                        </div>
                                    </div>
                                    <div class="d-grid gap-2">
                                        <?php if ($product['stock'] > 0): ?>
                                            <div class="btn-group" role="group">
                                                <button class="btn btn-outline-primary btn-sm add-to-cart" 
                                                        data-id="<?php echo $product['id']; ?>"
                                                        data-name="<?php echo htmlspecialchars($product['name']); ?>"
                                                        data-price="<?php echo $product['discount_price'] ?: $product['selling_price']; ?>"
                                                        data-image="<?php echo $product['image']; ?>">
                                                    <i class="fas fa-shopping-cart me-1"></i> Add to Cart
                                                </button>
                                                <button class="btn btn-primary btn-sm buy-now" 
                                                        data-id="<?php echo $product['id']; ?>"
                                                        data-name="<?php echo htmlspecialchars($product['name']); ?>"
                                                        data-price="<?php echo $product['discount_price'] ?: $product['selling_price']; ?>"
                                                        data-image="<?php echo $product['image']; ?>">
                                                    Buy Now
                                                </button>
                                            </div>
                                        <?php else: ?>
                                            <button class="btn btn-outline-secondary btn-sm" disabled>
                                                Out of Stock
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <div class="py-5">
                        <i class="fas fa-coffee fa-4x text-muted mb-4"></i>
                        <h3>No products found</h3>
                        <p class="text-muted">We couldn't find any products matching your search criteria.</p>
                        <a href="products.php" class="btn btn-primary mt-3">Browse All Products</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
            <nav aria-label="Page navigation" class="mt-5">
                <ul class="pagination justify-content-center">
                    <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                        <a class="page-link" href="?page=<?php echo $page - 1; ?>&category=<?php echo $category; ?>&sort=<?php echo $sort; ?>&search=<?php echo urlencode($search); ?>" aria-label="Previous">
                            <span aria-hidden="true">&laquo;</span>
                        </a>
                    </li>
                    
                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $i; ?>&category=<?php echo $category; ?>&sort=<?php echo $sort; ?>&search=<?php echo urlencode($search); ?>">
                                <?php echo $i; ?>
                            </a>
                        </li>
                    <?php endfor; ?>
                    
                    <li class="page-item <?php echo $page >= $total_pages ? 'disabled' : ''; ?>">
                        <a class="page-link" href="?page=<?php echo $page + 1; ?>&category=<?php echo $category; ?>&sort=<?php echo $sort; ?>&search=<?php echo urlencode($search); ?>" aria-label="Next">
                            <span aria-hidden="true">&raquo;</span>
                        </a>
                    </li>
                </ul>
            </nav>
        <?php endif; ?>
    </div>
</section>

<!-- Newsletter Section -->
<section class="bg-light py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h3 class="mb-3">Subscribe to Our Newsletter</h3>
                <p class="text-muted mb-4">Get the latest updates on new products and upcoming sales</p>
                <form class="row g-2 justify-content-center">
                    <div class="col-md-8">
                        <div class="input-group">
                            <input type="email" class="form-control" placeholder="Your email address" required>
                            <button class="btn btn-primary" type="submit">Subscribe</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

<!-- Add to Cart Modal -->
<div class="modal fade" id="addToCartModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Item Added to Cart</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="d-flex align-items-center">
                    <img id="cartModalImage" src="" alt="Product" class="me-3" style="width: 80px; height: 80px; object-fit: cover;">
                    <div>
                        <h6 id="cartModalTitle" class="mb-1"></h6>
                        <p class="text-success mb-0" id="cartModalPrice"></p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Continue Shopping</button>
                <a href="cart.php" class="btn btn-primary">View Cart & Checkout</a>
            </div>
        </div>
    </div>
</div>

<script src="assets/js/cart.js"></script>
