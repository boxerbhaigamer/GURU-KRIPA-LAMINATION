<?php
require_once __DIR__ . '/../config/config.php';
requireAdmin();

$order_id = intval($_GET['id'] ?? 0);

if (!$order_id) {
    redirect(SITE_URL . '/admin/orders.php');
}

// Handle status update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $new_status = $_POST['order_status'];
    executeQuery("UPDATE orders SET order_status = ? WHERE id = ?", [$new_status, $order_id]);
    setFlashMessage("Order status updated successfully", "success");
    redirect(SITE_URL . '/admin/order-detail.php?id=' . $order_id);
}

$order = fetchOne("
    SELECT o.*, u.name as user_name, u.email as user_email, u.phone as user_phone,
           a.full_name, a.phone as shipping_phone, a.address_line1, a.address_line2, 
           a.city, a.state, a.pincode
    FROM orders o
    JOIN users u ON o.user_id = u.id
    LEFT JOIN addresses a ON o.shipping_address_id = a.id
    WHERE o.id = ?
", [$order_id]);

if (!$order) {
    redirect(SITE_URL . '/admin/orders.php');
}

$order_items = fetchAll("
    SELECT oi.*, p.name as product_name, p.slug
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id = ?
", [$order_id]);

$page_title = "Order Details - Admin";
include __DIR__ . '/includes/admin-header.php';
?>

<div class="container-fluid my-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-file-invoice"></i> Order #<?php echo $order['order_number']; ?></h2>
        <a href="orders.php" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Back to Orders
        </a>
    </div>
    
    <div class="row">
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Order Items</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($order_items as $item): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                                        <td><?php echo formatPrice($item['price']); ?></td>
                                        <td><?php echo $item['quantity']; ?></td>
                                        <td><?php echo formatPrice($item['price'] * $item['quantity']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Subtotal:</strong></td>
                                    <td><strong><?php echo formatPrice($order['total_amount'] - $order['shipping_amount']); ?></strong></td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Shipping:</strong></td>
                                    <td><strong><?php echo formatPrice($order['shipping_amount']); ?></strong></td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                    <td><strong class="text-primary"><?php echo formatPrice($order['total_amount']); ?></strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Shipping Address</h5>
                </div>
                <div class="card-body">
                    <p class="mb-1"><strong><?php echo htmlspecialchars($order['full_name']); ?></strong></p>
                    <p class="mb-1"><?php echo htmlspecialchars($order['address_line1']); ?></p>
                    <?php if ($order['address_line2']): ?>
                        <p class="mb-1"><?php echo htmlspecialchars($order['address_line2']); ?></p>
                    <?php endif; ?>
                    <p class="mb-1"><?php echo htmlspecialchars($order['city'] . ', ' . $order['state'] . ' - ' . $order['pincode']); ?></p>
                    <p class="mb-0">Phone: <?php echo htmlspecialchars($order['shipping_phone']); ?></p>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Order Information</h5>
                </div>
                <div class="card-body">
                    <p><strong>Order Date:</strong><br><?php echo date('M d, Y H:i', strtotime($order['created_at'])); ?></p>
                    <p><strong>Payment Method:</strong><br><span class="badge bg-info"><?php echo strtoupper($order['payment_method']); ?></span></p>
                    <p><strong>Payment Status:</strong><br><span class="badge bg-warning"><?php echo ucfirst($order['payment_status']); ?></span></p>
                </div>
            </div>
            
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Customer Information</h5>
                </div>
                <div class="card-body">
                    <p><strong>Name:</strong><br><?php echo htmlspecialchars($order['user_name']); ?></p>
                    <p><strong>Email:</strong><br><?php echo htmlspecialchars($order['user_email']); ?></p>
                    <?php if ($order['user_phone']): ?>
                        <p><strong>Phone:</strong><br><?php echo htmlspecialchars($order['user_phone']); ?></p>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Update Status</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Order Status</label>
                            <select name="order_status" class="form-select" required>
                                <option value="pending" <?php echo $order['order_status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="processing" <?php echo $order['order_status'] == 'processing' ? 'selected' : ''; ?>>Processing</option>
                                <option value="shipped" <?php echo $order['order_status'] == 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                                <option value="delivered" <?php echo $order['order_status'] == 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                                <option value="cancelled" <?php echo $order['order_status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                            </select>
                        </div>
                        <button type="submit" name="update_status" class="btn btn-primary w-100">
                            <i class="fas fa-save"></i> Update Status
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/admin-footer.php'; ?>
