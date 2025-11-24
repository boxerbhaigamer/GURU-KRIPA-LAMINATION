<?php
require_once __DIR__ . '/config/config.php';

$query = $_GET['q'] ?? '';
$sort = $_GET['sort'] ?? 'relevance';
$products = [];
$related_products = [];
$searched_category = null;

if (!empty($query)) {
    // Convert query to uppercase for case-insensitive search
    $query_upper = strtoupper($query);
    $search_term = '%' . $query_upper . '%';
    
    // Enhanced search with relevance scoring
    $order_by = "relevance ASC, p.name ASC";
    
    switch ($sort) {
        case 'price_low':
            $order_by = "p.price ASC";
            break;
        case 'price_high':
            $order_by = "p.price DESC";
            break;
        case 'name':
            $order_by = "p.name ASC";
            break;
        case 'newest':
            $order_by = "p.created_at DESC";
            break;
        case 'popular':
            $order_by = "total_sales DESC";
            break;
        default:
            $order_by = "relevance ASC, p.name ASC";
    }
    
    $products = fetchAll("
        SELECT p.*, pi.image_path, c.name as category_name,
               (SELECT COUNT(*) FROM order_items WHERE product_id = p.id) as total_sales,
               CASE 
                   WHEN p.name LIKE ? THEN 1
                   WHEN p.name LIKE ? THEN 2
                   WHEN c.name LIKE ? THEN 3
                   WHEN p.description LIKE ? THEN 4
                   ELSE 5
               END as relevance
        FROM products p
        LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE p.name LIKE ? 
           OR p.description LIKE ?
           OR c.name LIKE ?
        ORDER BY {$order_by}
    ", [
        $query_upper . '%',           // Exact start match
        '%' . $query_upper . '%',     // Contains
        '%' . $query_upper . '%',     // Category match
        '%' . $query_upper . '%',     // Description match
        '%' . $query_upper . '%',     // Main search - name
        '%' . $query_upper . '%',     // Main search - description
        '%' . $query_upper . '%'      // Main search - category
    ]);
    
    // Get category if search matches a category
    $category_match = fetchOne("
        SELECT id, name FROM categories 
        WHERE name LIKE ? 
        LIMIT 1
    ", ['%' . $query_upper . '%']);
    
    if ($category_match) {
        $searched_category = $category_match;
    }
    
    // Get related products if we have results
    if (!empty($products)) {
        $first_product = $products[0];
        $category_id = $first_product['category_id'];
        $product_ids = array_column($products, 'id');
        $product_ids_str = implode(',', $product_ids);
        
        if ($category_id && !empty($product_ids_str)) {
            $related_products = fetchAll("
                SELECT p.*, pi.image_path, c.name as category_name
                FROM products p
                LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE p.category_id = ? 
                  AND p.id NOT IN ({$product_ids_str})
                  AND p.stock_quantity > 0
                ORDER BY RAND()
                LIMIT 8
            ", [$category_id]);
        }
    } elseif ($searched_category) {
        // If no direct matches but category found, show category products
        $related_products = fetchAll("
            SELECT p.*, pi.image_path, c.name as category_name
            FROM products p
            LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE p.category_id = ?
              AND p.stock_quantity > 0
            ORDER BY p.created_at DESC
            LIMIT 12
        ", [$searched_category['id']]);
    }
}

$page_title = "Search Results - PhoneStore";
include __DIR__ . '/includes/header.php';
?>

<div class="container my-5">
    <div class="row">
        <div class="col-12">
            <h2 class="mb-3">
                <i class="fas fa-search"></i> Search Results
                <?php if (!empty($query)): ?>
                    for "<span class="text-primary"><?php echo htmlspecialchars($query); ?></span>"
                <?php endif; ?>
            </h2>
            
            <?php if (empty($query)): ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> Please enter a search term to find products.
                </div>
            <?php elseif (empty($products) && empty($related_products)): ?>
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i> No products found for "<?php echo htmlspecialchars($query); ?>".
                </div>
                <div class="mt-4">
                    <h5>Search Suggestions:</h5>
                    <ul>
                        <li>Check your spelling</li>
                        <li>Try more general keywords</li>
                        <li>Try different keywords</li>
                    </ul>
                    <a href="<?php echo SITE_URL; ?>/products.php" class="btn btn-primary mt-3">
                        <i class="fas fa-th"></i> Browse All Products
                    </a>
                </div>
            <?php else: ?>
                <!-- Results Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <p class="text-muted mb-0">
                        <?php if (!empty($products)): ?>
                            Found <strong><?php echo count($products); ?></strong> result(s)
                        <?php elseif ($searched_category): ?>
                            Showing products in category: <strong><?php echo htmlspecialchars($searched_category['name']); ?></strong>
                        <?php endif; ?>
                    </p>
                    
                    <?php if (!empty($products)): ?>
                    <div class="d-flex align-items-center">
                        <label class="me-2 mb-0">Sort by:</label>
                        <select class="form-select form-select-sm" style="width: auto;" onchange="window.location.href='?q=<?php echo urlencode($query); ?>&sort=' + this.value">
                            <option value="relevance" <?php echo $sort == 'relevance' ? 'selected' : ''; ?>>Relevance</option>
                            <option value="price_low" <?php echo $sort == 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option>
                            <option value="price_high" <?php echo $sort == 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option>
                            <option value="name" <?php echo $sort == 'name' ? 'selected' : ''; ?>>Name: A to Z</option>
                            <option value="newest" <?php echo $sort == 'newest' ? 'selected' : ''; ?>>Newest First</option>
                            <option value="popular" <?php echo $sort == 'popular' ? 'selected' : ''; ?>>Most Popular</option>
                        </select>
                    </div>
                    <?php endif; ?>
                </div>
                
                <!-- Search Results -->
                <?php if (!empty($products)): ?>
                <div class="row">
                    <?php foreach ($products as $product): ?>
                        <div class="col-md-6 col-lg-3 mb-4">
                            <?php include __DIR__ . '/includes/product-card.php'; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
                
                <!-- Related Products -->
                <?php if (!empty($related_products)): ?>
                <div class="mt-5">
                    <hr>
                    <h4 class="mb-4">
                        <i class="fas fa-lightbulb"></i> 
                        <?php if (empty($products) && $searched_category): ?>
                            Products in "<?php echo htmlspecialchars($searched_category['name']); ?>"
                        <?php else: ?>
                            Related Products You May Like
                        <?php endif; ?>
                    </h4>
                    <div class="row">
                        <?php foreach ($related_products as $product): ?>
                            <div class="col-md-6 col-lg-3 mb-4">
                                <?php include __DIR__ . '/includes/product-card.php'; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
