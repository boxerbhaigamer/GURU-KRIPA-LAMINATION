<?php
require_once __DIR__ . '/../config/config.php';
requireAdmin();

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    executeQuery("DELETE FROM products WHERE id = ?", [$id]);
    setFlashMessage("Product deleted successfully", "success");
    redirect(SITE_URL . '/admin/products.php');
}

// Fetch all products
$products = fetchAll("
    SELECT p.*, c.name as category_name, pi.image_path,
           (SELECT COUNT(*) FROM order_items WHERE product_id = p.id) as total_sales
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
    ORDER BY p.created_at DESC
");

$page_title = "Manage Products - Admin";
include __DIR__ . '/includes/admin-header.php';
?>

<div class="container-fluid my-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-box"></i> Products</h2>
        <a href="add-product.php" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add Product
        </a>
    </div>
    
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Sales</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td>
                                    <img src="<?php echo !empty($product['image_path']) ? PRODUCT_IMAGE_URL . '/' . $product['image_path'] : SITE_URL . '/assets/images/no-image.png'; ?>" 
                                         alt="<?php echo htmlspecialchars($product['name']); ?>"
                                         style="width: 50px; height: 50px; object-fit: cover;">
                                </td>
                                <td>
                                    <strong><?php echo htmlspecialchars($product['name']); ?></strong>
                                    <?php if ($product['is_featured']): ?>
                                        <span class="badge bg-warning">Featured</span>
                                    <?php endif; ?>
                                    <?php if ($product['is_new_arrival']): ?>
                                        <span class="badge bg-info">New</span>
                                    <?php endif; ?>
                                    <?php if ($product['is_best_seller']): ?>
                                        <span class="badge bg-success">Best Seller</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo $product['category_name'] ?? 'N/A'; ?></td>
                                <td><?php echo formatPrice($product['price']); ?></td>
                                <td>
                                    <?php if ($product['stock_quantity'] < 10): ?>
                                        <span class="badge bg-danger"><?php echo $product['stock_quantity']; ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-success"><?php echo $product['stock_quantity']; ?></span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo $product['total_sales']; ?></td>
                                <td>
                                    <?php if ($product['stock_quantity'] > 0): ?>
                                        <span class="badge bg-success">In Stock</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Out of Stock</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="edit-product.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-primary">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="?delete=<?php echo $product['id']; ?>" class="btn btn-sm btn-danger" 
                                       onclick="return confirm('Are you sure you want to delete this product?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Floating Add Button -->
<a href="add-product.php" class="btn btn-primary floating-add-btn">
    <i class="fas fa-plus fa-lg"></i>
</a>

<?php include __DIR__ . '/includes/admin-footer.php'; ?>
