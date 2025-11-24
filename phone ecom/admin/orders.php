<?php
require_once __DIR__ . '/../config/config.php';
requireAdmin();

$status_filter = $_GET['status'] ?? 'all';

$where = "1=1";
$params = [];

if ($status_filter != 'all') {
    $where .= " AND o.order_status = ?";
    $params[] = $status_filter;
}

$orders = fetchAll("
    SELECT o.*, u.name as user_name, u.email as user_email
    FROM orders o
    JOIN users u ON o.user_id = u.id
    WHERE $where
    ORDER BY o.created_at DESC
", $params);

$page_title = "Manage Orders - Admin";
include __DIR__ . '/includes/admin-header.php';
?>

<div class="container-fluid my-4">
    <h2 class="mb-4"><i class="fas fa-shopping-cart"></i> Orders</h2>
    
    <div class="card">
        <div class="card-body">
            <div class="mb-3">
                <div class="btn-group" role="group">
                    <a href="?status=all" class="btn btn-<?php echo $status_filter == 'all' ? 'primary' : 'outline-primary'; ?>">
                        All
                    </a>
                    <a href="?status=pending" class="btn btn-<?php echo $status_filter == 'pending' ? 'warning' : 'outline-warning'; ?>">
                        Pending
                    </a>
                    <a href="?status=processing" class="btn btn-<?php echo $status_filter == 'processing' ? 'info' : 'outline-info'; ?>">
                        Processing
                    </a>
                    <a href="?status=shipped" class="btn btn-<?php echo $status_filter == 'shipped' ? 'primary' : 'outline-primary'; ?>">
                        Shipped
                    </a>
                    <a href="?status=delivered" class="btn btn-<?php echo $status_filter == 'delivered' ? 'success' : 'outline-success'; ?>">
                        Delivered
                    </a>
                    <a href="?status=cancelled" class="btn btn-<?php echo $status_filter == 'cancelled' ? 'danger' : 'outline-danger'; ?>">
                        Cancelled
                    </a>
                </div>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Customer</th>
                            <th>Date</th>
                            <th>Items</th>
                            <th>Total</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <?php
                            $items_count = fetchOne("SELECT COUNT(*) as count FROM order_items WHERE order_id = ?", [$order['id']])['count'];
                            ?>
                            <tr>
                                <td><strong><?php echo $order['order_number']; ?></strong></td>
                                <td>
                                    <?php echo htmlspecialchars($order['user_name']); ?><br>
                                    <small class="text-muted"><?php echo $order['user_email']; ?></small>
                                </td>
                                <td><?php echo date('M d, Y H:i', strtotime($order['created_at'])); ?></td>
                                <td><?php echo $items_count; ?> item(s)</td>
                                <td><strong><?php echo formatPrice($order['total_amount']); ?></strong></td>
                                <td><span class="badge bg-info"><?php echo strtoupper($order['payment_method']); ?></span></td>
                                <td>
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
                                </td>
                                <td>
                                    <a href="order-detail.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-primary">
                                        <i class="fas fa-eye"></i> View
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

<?php include __DIR__ . '/includes/admin-footer.php'; ?>
