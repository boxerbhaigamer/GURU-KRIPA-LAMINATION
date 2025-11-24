<?php
require_once __DIR__ . '/config/config.php';
requireLogin();

// Check if cart is empty
$cart_items = fetchAll("SELECT c.*, p.name, p.price FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = ?", [$_SESSION['user_id']]);

if (empty($cart_items)) {
    redirect(SITE_URL . '/cart.php');
}

// Calculate totals
$subtotal = array_sum(array_map(fn($item) => $item['price'] * $item['quantity'], $cart_items));
$shipping = $subtotal >= 500 ? 0 : 50;
$total = $subtotal + $shipping;

// Fetch user addresses
$addresses = fetchAll("SELECT * FROM addresses WHERE user_id = ? ORDER BY is_default DESC", [$_SESSION['user_id']]);

// Handle order placement
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['place_order'])) {
    $address_id = $_POST['address_id'] ?? 0;
    $payment_method = $_POST['payment_method'] ?? '';
    
    if ($address_id && $payment_method) {
        $order_number = generateOrderNumber();
        
        // Create order
        $stmt = executeQuery(
            "INSERT INTO orders (user_id, order_number, total_amount, shipping_amount, payment_method, shipping_address_id, order_status) VALUES (?, ?, ?, ?, ?, ?, 'pending')",
            [$_SESSION['user_id'], $order_number, $total, $shipping, $payment_method, $address_id]
        );
        
        $order_id = getDBConnection()->insert_id;
        
        // Add order items
        foreach ($cart_items as $item) {
            executeQuery(
                "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)",
                [$order_id, $item['product_id'], $item['quantity'], $item['price']]
            );
            
            // Update stock
            executeQuery("UPDATE products SET stock_quantity = stock_quantity - ? WHERE id = ?", [$item['quantity'], $item['product_id']]);
        }
        
        // Clear cart
        executeQuery("DELETE FROM cart WHERE user_id = ?", [$_SESSION['user_id']]);
        
        setFlashMessage("Order placed successfully! Order #" . $order_number, "success");
        redirect(SITE_URL . '/account/orders.php');
    }
}

$page_title = "Checkout - PhoneStore";
include __DIR__ . '/includes/header.php';
?>

<div class="container my-5">
    <h2 class="mb-4"><i class="fas fa-shopping-bag"></i> Checkout</h2>
    
    <form method="POST" action="">
        <div class="row">
            <div class="col-lg-8">
                <!-- Shipping Address -->
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">1. Shipping Address</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($addresses)): ?>
                            <p>No saved addresses. <a href="<?php echo SITE_URL; ?>/account/addresses.php">Add an address</a></p>
                        <?php else: ?>
                            <?php foreach ($addresses as $address): ?>
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="radio" name="address_id" 
                                           id="address<?php echo $address['id']; ?>" value="<?php echo $address['id']; ?>"
                                           <?php echo $address['is_default'] ? 'checked' : ''; ?> required>
                                    <label class="form-check-label" for="address<?php echo $address['id']; ?>">
                                        <strong><?php echo htmlspecialchars($address['full_name']); ?></strong><br>
                                        <?php echo htmlspecialchars($address['address_line1']); ?><br>
                                        <?php if ($address['address_line2']): ?>
                                            <?php echo htmlspecialchars($address['address_line2']); ?><br>
                                        <?php endif; ?>
                                        <?php echo htmlspecialchars($address['city'] . ', ' . $address['state'] . ' - ' . $address['pincode']); ?><br>
                                        Phone: <?php echo htmlspecialchars($address['phone']); ?>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                            <a href="<?php echo SITE_URL; ?>/account/addresses.php" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-plus"></i> Add New Address
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Payment Method -->
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">2. Payment Method</h5>
                    </div>
                    <div class="card-body">
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="radio" name="payment_method" id="cod" value="cod" checked required>
                            <label class="form-check-label" for="cod">
                                <i class="fas fa-money-bill-wave"></i> Cash on Delivery
                            </label>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="radio" name="payment_method" id="card" value="card" required>
                            <label class="form-check-label" for="card">
                                <i class="fas fa-credit-card"></i> Credit/Debit Card
                            </label>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="radio" name="payment_method" id="upi" value="upi" required>
                            <label class="form-check-label" for="upi">
                                <i class="fas fa-mobile-alt"></i> UPI
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <!-- Order Summary -->
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Order Summary</h5>
                    </div>
                    <div class="card-body">
                        <?php foreach ($cart_items as $item): ?>
                            <div class="d-flex justify-content-between mb-2">
                                <span><?php echo htmlspecialchars($item['name']); ?> x<?php echo $item['quantity']; ?></span>
                                <span><?php echo formatPrice($item['price'] * $item['quantity']); ?></span>
                            </div>
                        <?php endforeach; ?>
                        <hr>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <strong><?php echo formatPrice($subtotal); ?></strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Shipping:</span>
                            <strong><?php echo $shipping > 0 ? formatPrice($shipping) : 'FREE'; ?></strong>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-3">
                            <strong>Total:</strong>
                            <strong class="text-primary h5"><?php echo formatPrice($total); ?></strong>
                        </div>
                        
                        <button type="submit" name="place_order" class="btn btn-success btn-lg w-100">
                            <i class="fas fa-check-circle"></i> Place Order
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
