<?php
require_once __DIR__ . '/../config/config.php';
requireLogin();

$orders = fetchAll("
    SELECT o.*, 
           (SELECT COUNT(*) FROM order_items WHERE order_id = o.id) as items_count
    FROM orders o
    WHERE o.user_id = ?
    ORDER BY o.created_at DESC
", [$_SESSION['user_id']]);

$page_title = "My Orders - PhoneStore";
include __DIR__ . '/../includes/header.php';
?>

<div class="container my-5">
    <h2 class="mb-4"><i class="fas fa-box"></i> My Orders</h2>
    
    <?php if (empty($orders)): ?>
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> You haven't placed any orders yet.
            <a href="<?php echo SITE_URL; ?>/products.php" class="alert-link">Start shopping!</a>
        </div>
    <?php else: ?>
        <?php foreach ($orders as $order): ?>
            <?php
            $order_items = fetchAll("
                SELECT oi.*, p.name, p.slug, pi.image_path
                FROM order_items oi
                JOIN products p ON oi.product_id = p.id
                LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
                WHERE oi.order_id = ?
            ", [$order['id']]);
            ?>
            
            <div class="card mb-4">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col-md-3">
                            <strong>Order #<?php echo $order['order_number']; ?></strong>
                        </div>
                        <div class="col-md-3">
                            <small class="text-muted">Placed on <?php echo date('M d, Y', strtotime($order['created_at'])); ?></small>
                        </div>
                        <div class="col-md-3">
                            <strong>Total: <?php echo formatPrice($order['total_amount']); ?></strong>
                        </div>
                        <div class="col-md-3 text-end">
                            <?php
                            $badge_class = match($order['order_status']) {
                                'pending' => 'warning',
                                'processing' => 'info',
                                'shipped' => 'primary',
                                'delivered' => 'success',
                                'cancelled' => 'danger',
                                default => 'secondary'
                            };
                            ?>
                            <span class="badge bg-<?php echo $badge_class; ?>">
                                <?php echo ucfirst($order['order_status']); ?>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <?php foreach ($order_items as $item): ?>
                        <div class="row mb-3 align-items-center">
                            <div class="col-md-2">
                                <img src="<?php echo !empty($item['image_path']) ? PRODUCT_IMAGE_URL . '/' . $item['image_path'] : SITE_URL . '/assets/images/no-image.png'; ?>" 
                                     alt="<?php echo htmlspecialchars($item['name']); ?>"
                                     class="img-fluid" style="max-height: 80px; object-fit: cover;">
                            </div>
                            <div class="col-md-6">
                                <a href="<?php echo SITE_URL; ?>/product-detail.php?slug=<?php echo $item['slug']; ?>" 
                                   class="text-decoration-none text-dark">
                                    <strong><?php echo htmlspecialchars($item['name']); ?></strong>
                                </a>
                            </div>
                            <div class="col-md-2">
                                <span class="text-muted">Qty: <?php echo $item['quantity']; ?></span>
                            </div>
                            <div class="col-md-2 text-end">
                                <strong><?php echo formatPrice($item['price'] * $item['quantity']); ?></strong>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
