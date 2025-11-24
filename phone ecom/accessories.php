<?php
require_once __DIR__ . '/config/config.php';

// Fetch accessories categories
$accessories_categories = fetchAll("
    SELECT * FROM categories 
    WHERE slug IN ('phone-cases', 'chargers', 'tempered-glass', 'earphones', 'power-banks')
    ORDER BY name ASC
");

// Fetch accessories products
$products = fetchAll("
    SELECT p.*, pi.image_path, c.name as category_name
    FROM products p
    LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
    LEFT JOIN categories c ON p.category_id = c.id
    WHERE c.slug IN ('phone-cases', 'chargers', 'tempered-glass', 'earphones', 'power-banks')
    ORDER BY p.created_at DESC
");

$page_title = "Accessories - PhoneStore";
include __DIR__ . '/includes/header.php';
?>

<div class="container my-5">
    <h2 class="mb-4"><i class="fas fa-headphones"></i> Phone Accessories</h2>
    
    <!-- Category Filter -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="btn-group flex-wrap" role="group">
                <a href="accessories.php" class="btn btn-outline-primary">All Accessories</a>
                <?php foreach ($accessories_categories as $cat): ?>
                    <a href="products.php?category=<?php echo $cat['slug']; ?>" class="btn btn-outline-primary">
                        <?php echo $cat['name']; ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    
    <!-- Products Grid -->
    <?php if (empty($products)): ?>
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> No accessories available at the moment.
        </div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($products as $product): ?>
                <div class="col-md-6 col-lg-3 mb-4">
                    <?php include __DIR__ . '/includes/product-card.php'; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
