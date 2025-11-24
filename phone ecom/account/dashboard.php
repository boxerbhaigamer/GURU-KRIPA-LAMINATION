<?php
require_once __DIR__ . '/../config/config.php';
requireLogin();

// Fetch user statistics
$total_orders = fetchOne("SELECT COUNT(*) as count FROM orders WHERE user_id = ?", [$_SESSION['user_id']])['count'];
$pending_orders = fetchOne("SELECT COUNT(*) as count FROM orders WHERE user_id = ? AND order_status = 'pending'", [$_SESSION['user_id']])['count'];
$total_repairs = fetchOne("SELECT COUNT(*) as count FROM repair_requests WHERE user_id = ?", [$_SESSION['user_id']])['count'];
$total_spent = fetchOne("SELECT SUM(total_amount) as total FROM orders WHERE user_id = ? AND order_status != 'cancelled'", [$_SESSION['user_id']])['total'] ?? 0;

// Recent orders
$recent_orders = fetchAll("
    SELECT * FROM orders 
    WHERE user_id = ? 
    ORDER BY created_at DESC 
    LIMIT 5
", [$_SESSION['user_id']]);

// Recent repairs
$recent_repairs = fetchAll("
    SELECT * FROM repair_requests 
    WHERE user_id = ? 
    ORDER BY created_at DESC 
    LIMIT 5
", [$_SESSION['user_id']]);

$page_title = "My Dashboard - PhoneStore";
include __DIR__ . '/../includes/header.php';
?>

<div class="container my-5">
    <h2 class="mb-4"><i class="fas fa-tachometer-alt"></i> My Dashboard</h2>
    
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <i class="fas fa-shopping-bag fa-3x mb-3"></i>
                    <h3><?php echo $total_orders; ?></h3>
                    <p class="mb-0">Total Orders</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card bg-warning text-white">
                <div class="card-body text-center">
                    <i class="fas fa-clock fa-3x mb-3"></i>
                    <h3><?php echo $pending_orders; ?></h3>
                    <p class="mb-0">Pending Orders</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card bg-info text-white">
                <div class="card-body text-center">
                    <i class="fas fa-tools fa-3x mb-3"></i>
                    <h3><?php echo $total_repairs; ?></h3>
                    <p class="mb-0">Repair Requests</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <i class="fas fa-rupee-sign fa-3x mb-3"></i>
                    <h3><?php echo formatPrice($total_spent); ?></h3>
                    <p class="mb-0">Total Spent</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <!-- Recent Orders -->
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Recent Orders</h5>
                    <a href="orders.php" class="btn btn-sm btn-light">View All</a>
                </div>
                <div class="card-body">
                    <?php if (empty($recent_orders)): ?>
                        <p class="text-muted">No orders yet. <a href="<?php echo SITE_URL; ?>/products.php">Start shopping!</a></p>
                    <?php else: ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($recent_orders as $order): ?>
                                <div class="list-group-item">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong><?php echo $order['order_number']; ?></strong><br>
                                            <small class="text-muted"><?php echo date('M d, Y', strtotime($order['created_at'])); ?></small>
                                        </div>
                                        <div class="text-end">
                                            <strong><?php echo formatPrice($order['total_amount']); ?></strong><br>
                                            <span class="badge bg-<?php echo $order['order_status'] == 'delivered' ? 'success' : 'warning'; ?>">
                                                <?php echo ucfirst($order['order_status']); ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Recent Repairs -->
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Recent Repairs</h5>
                    <a href="repairs.php" class="btn btn-sm btn-light">View All</a>
                </div>
                <div class="card-body">
                    <?php if (empty($recent_repairs)): ?>
                        <p class="text-muted">No repair requests. <a href="<?php echo SITE_URL; ?>/book-repair.php">Book a repair</a></p>
                    <?php else: ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($recent_repairs as $repair): ?>
                                <div class="list-group-item">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong><?php echo $repair['request_number']; ?></strong><br>
                                            <small class="text-muted"><?php echo $repair['phone_brand'] . ' ' . $repair['phone_model']; ?></small>
                                        </div>
                                        <span class="badge bg-info">
                                            <?php echo ucwords(str_replace('_', ' ', $repair['repair_status'])); ?>
                                        </span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Quick Actions</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <a href="<?php echo SITE_URL; ?>/products.php" class="btn btn-outline-primary w-100">
                        <i class="fas fa-shopping-bag"></i><br>Shop Products
                    </a>
                </div>
                <div class="col-md-3 mb-3">
                    <a href="orders.php" class="btn btn-outline-primary w-100">
                        <i class="fas fa-list"></i><br>My Orders
                    </a>
                </div>
                <div class="col-md-3 mb-3">
                    <a href="<?php echo SITE_URL; ?>/book-repair.php" class="btn btn-outline-primary w-100">
                        <i class="fas fa-tools"></i><br>Book Repair
                    </a>
                </div>
                <div class="col-md-3 mb-3">
                    <a href="profile.php" class="btn btn-outline-primary w-100">
                        <i class="fas fa-user-edit"></i><br>Edit Profile
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
