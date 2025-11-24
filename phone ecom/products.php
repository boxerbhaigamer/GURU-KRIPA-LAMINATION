<?php
require_once __DIR__ . '/config/config.php';

// Get filter parameters
$category_slug = $_GET['category'] ?? '';
$phone_model = $_GET['model'] ?? '';
$min_price = isset($_GET['min_price']) ? floatval($_GET['min_price']) : 0;
$max_price = isset($_GET['max_price']) ? floatval($_GET['max_price']) : 999999;
$sort = $_GET['sort'] ?? 'newest';
$filter = $_GET['filter'] ?? '';

// Build query
$where_conditions = ["1=1"];
$params = [];

if ($category_slug) {
    $where_conditions[] = "c.slug = ?";
    $params[] = $category_slug;
}

if ($phone_model) {
    $where_conditions[] = "pm.slug = ?";
    $params[] = $phone_model;
}

if ($min_price > 0) {
    $where_conditions[] = "p.price >= ?";
    $params[] = $min_price;
}

if ($max_price < 999999) {
    $where_conditions[] = "p.price <= ?";
    $params[] = $max_price;
}

if ($filter == 'new') {
    $where_conditions[] = "p.is_new_arrival = 1";
} elseif ($filter == 'bestseller') {
    $where_conditions[] = "p.is_best_seller = 1";
} elseif ($filter == 'featured') {
    $where_conditions[] = "p.is_featured = 1";
}

$where_clause = implode(' AND ', $where_conditions);

// Sorting
$order_by = match($sort) {
    'price_low' => 'p.price ASC',
    'price_high' => 'p.price DESC',
    'name' => 'p.name ASC',
    default => 'p.created_at DESC'
};

$sql = "
    SELECT p.*, pi.image_path, c.name as category_name, pm.model_name
    FROM products p
    LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
    LEFT JOIN categories c ON p.category_id = c.id
    LEFT JOIN phone_models pm ON p.phone_model_id = pm.id
    WHERE $where_clause
    ORDER BY $order_by
";

$products = fetchAll($sql, $params);

// Get all categories for filter
$categories = fetchAll("SELECT * FROM categories ORDER BY name ASC");

// Get all phone models for filter
$phone_models = fetchAll("SELECT * FROM phone_models ORDER BY brand, model_name ASC");

$page_title = "Products - PhoneStore";
include __DIR__ . '/includes/header.php';
?>

<div class="container my-5">
    <div class="row">
        <!-- Filters Sidebar -->
        <div class="col-md-3">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-filter"></i> Filters</h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="">
                        <!-- Category Filter -->
                        <div class="mb-4">
                            <h6 class="fw-bold">Category</h6>
                            <select name="category" class="form-select" onchange="this.form.submit()">
                                <option value="">All Categories</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['slug']; ?>" 
                                            <?php echo $category_slug == $cat['slug'] ? 'selected' : ''; ?>>
                                        <?php echo $cat['name']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <!-- Phone Model Filter -->
                        <div class="mb-4">
                            <h6 class="fw-bold">Phone Model</h6>
                            <input type="text" id="modelSearchBox" class="form-control mb-2" placeholder="Search models..." autocomplete="off">
                            <select name="model" id="modelSelect" class="form-select" onchange="this.form.submit()" size="8" style="height: auto;">
                                <option value="">All Models</option>
                                <?php foreach ($phone_models as $model): ?>
                                    <option value="<?php echo $model['slug']; ?>" 
                                            <?php echo $phone_model == $model['slug'] ? 'selected' : ''; ?>
                                            data-search="<?php echo strtolower($model['brand'] . ' ' . $model['model_name']); ?>">
                                        <?php echo htmlspecialchars($model['brand'] . ' - ' . $model['model_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <!-- Price Range -->
                        <div class="mb-4">
                            <h6 class="fw-bold">Price Range</h6>
                            <div class="row g-2">
                                <div class="col-6">
                                    <input type="number" name="min_price" class="form-control form-control-sm" 
                                           placeholder="Min" value="<?php echo $min_price > 0 ? $min_price : ''; ?>">
                                </div>
                                <div class="col-6">
                                    <input type="number" name="max_price" class="form-control form-control-sm" 
                                           placeholder="Max" value="<?php echo $max_price < 999999 ? $max_price : ''; ?>">
                                </div>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100 mb-2">
                            <i class="fas fa-search"></i> Apply Filters
                        </button>
                        <a href="products.php" class="btn btn-outline-secondary w-100">
                            <i class="fas fa-redo"></i> Clear Filters
                        </a>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Products Grid -->
        <div class="col-md-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Products</h2>
                <div class="d-flex align-items-center">
                    <label class="me-2">Sort by:</label>
                    <select class="form-select form-select-sm" style="width: auto;" onchange="window.location.href='?<?php echo http_build_query(array_merge($_GET, ['sort' => ''])); ?>&sort=' + this.value">
                        <option value="newest" <?php echo $sort == 'newest' ? 'selected' : ''; ?>>Newest</option>
                        <option value="price_low" <?php echo $sort == 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option>
                        <option value="price_high" <?php echo $sort == 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option>
                        <option value="name" <?php echo $sort == 'name' ? 'selected' : ''; ?>>Name</option>
                    </select>
                </div>
            </div>
            
            <?php if (empty($products)): ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> No products found matching your criteria.
                </div>
            <?php else: ?>
                <div class="row">
                    <?php foreach ($products as $product): ?>
                        <div class="col-md-6 col-lg-4 mb-4">
                            <?php include __DIR__ . '/includes/product-card.php'; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
// Phone Model Search Functionality
document.addEventListener('DOMContentLoaded', function() {
    const searchBox = document.getElementById('modelSearchBox');
    const selectBox = document.getElementById('modelSelect');
    
    if (searchBox && selectBox) {
        const allOptions = Array.from(selectBox.options);
        
        searchBox.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase().trim();
            
            // Show all options if search is empty
            if (searchTerm === '') {
                allOptions.forEach(option => {
                    option.style.display = '';
                });
                return;
            }
            
            // Filter options based on search term
            allOptions.forEach(option => {
                const searchData = option.getAttribute('data-search') || '';
                if (searchData.includes(searchTerm) || option.value === '') {
                    option.style.display = '';
                } else {
                    option.style.display = 'none';
                }
            });
        });
        
        // Clear search when an option is selected
        selectBox.addEventListener('change', function() {
            searchBox.value = '';
            allOptions.forEach(option => {
                option.style.display = '';
            });
        });
    }
});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
