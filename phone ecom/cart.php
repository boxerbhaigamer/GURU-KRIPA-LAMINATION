<?php
require_once __DIR__ . '/config/config.php';
requireLogin();

// Handle cart updates
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update_cart'])) {
        foreach ($_POST['quantity'] as $cart_id => $quantity) {
            if ($quantity > 0) {
                executeQuery("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?", 
                    [$quantity, $cart_id, $_SESSION['user_id']]);
            }
        }
        setFlashMessage("Cart updated successfully", "success");
        redirect(SITE_URL . '/cart.php');
    } elseif (isset($_POST['remove_item'])) {
        $cart_id = $_POST['cart_id'];
        executeQuery("DELETE FROM cart WHERE id = ? AND user_id = ?", [$cart_id, $_SESSION['user_id']]);
        setFlashMessage("Item removed from cart", "success");
        redirect(SITE_URL . '/cart.php');
    }
}

// Fetch cart items
$cart_items = fetchAll("
    SELECT c.*, p.name, p.price, p.stock_quantity, p.slug, pi.image_path
    FROM cart c
    JOIN products p ON c.product_id = p.id
    LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
    WHERE c.user_id = ?
", [$_SESSION['user_id']]);

$subtotal = 0;
foreach ($cart_items as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}

$shipping = $subtotal >= 500 ? 0 : 50;
$total = $subtotal + $shipping;

$page_title = "Shopping Cart - PhoneStore";
include __DIR__ . '/includes/header.php';
?>

<div class="container my-5">
    <h2 class="mb-4"><i class="fas fa-shopping-cart"></i> Shopping Cart</h2>
    
    <?php if (empty($cart_items)): ?>
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> Your cart is empty.
            <a href="<?php echo SITE_URL; ?>/products.php" class="alert-link">Continue shopping</a>
        </div>
    <?php else: ?>
        <form method="POST" action="">
            <div class="row">
                <div class="col-lg-8">
                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table align-middle">
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th>Price</th>
                                            <th>Quantity</th>
                                            <th>Total</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($cart_items as $item): ?>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <img src="<?php echo !empty($item['image_path']) ? PRODUCT_IMAGE_URL . '/' . $item['image_path'] : SITE_URL . '/assets/images/no-image.png'; ?>" 
                                                             alt="<?php echo htmlspecialchars($item['name']); ?>"
                                                             style="width: 80px; height: 80px; object-fit: cover;" class="me-3">
                                                        <div>
                                                            <a href="<?php echo SITE_URL; ?>/product-detail.php?slug=<?php echo $item['slug']; ?>" 
                                                               class="text-decoration-none text-dark">
                                                                <strong><?php echo htmlspecialchars($item['name']); ?></strong>
                                                            </a>
                                                            <?php if ($item['stock_quantity'] < $item['quantity']): ?>
                                                                <br><small class="text-danger">Only <?php echo $item['stock_quantity']; ?> in stock</small>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td><?php echo formatPrice($item['price']); ?></td>
                                                <td>
                                                    <input type="number" name="quantity[<?php echo $item['id']; ?>]" 
                                                           value="<?php echo $item['quantity']; ?>" 
                                                           min="1" max="<?php echo $item['stock_quantity']; ?>"
                                                           class="form-control" style="width: 80px;">
                                                </td>
                                                <td><strong><?php echo formatPrice($item['price'] * $item['quantity']); ?></strong></td>
                                                <td>
                                                    <button type="submit" name="remove_item" value="1" 
                                                            onclick="document.getElementById('cart_id_input').value='<?php echo $item['id']; ?>'"
                                                            class="btn btn-sm btn-danger">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            
                            <input type="hidden" name="cart_id" id="cart_id_input">
                            
                            <div class="d-flex justify-content-between">
                                <a href="<?php echo SITE_URL; ?>/products.php" class="btn btn-outline-primary">
                                    <i class="fas fa-arrow-left"></i> Continue Shopping
                                </a>
                                <button type="submit" name="update_cart" class="btn btn-primary">
                                    <i class="fas fa-sync"></i> Update Cart
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Order Summary</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal:</span>
                                <strong><?php echo formatPrice($subtotal); ?></strong>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Shipping:</span>
                                <strong><?php echo $shipping > 0 ? formatPrice($shipping) : 'FREE'; ?></strong>
                            </div>
                            <?php if ($subtotal < 500 && $subtotal > 0): ?>
                                <small class="text-muted">Add <?php echo formatPrice(500 - $subtotal); ?> more for free shipping!</small>
                            <?php endif; ?>
                            <hr>
                            <div class="d-flex justify-content-between mb-3">
                                <strong>Total:</strong>
                                <strong class="text-primary h5"><?php echo formatPrice($total); ?></strong>
                            </div>
                            
                            <a href="<?php echo SITE_URL; ?>/checkout.php" class="btn btn-success btn-lg w-100">
                                <i class="fas fa-lock"></i> Proceed to Checkout
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
