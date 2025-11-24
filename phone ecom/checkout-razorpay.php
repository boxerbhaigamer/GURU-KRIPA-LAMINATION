<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/razorpay-helper.php';
requireLogin();

// Get cart items
$cart_items = fetchAll("
    SELECT c.*, p.name, p.price, pi.image_path
    FROM cart c
    JOIN products p ON c.product_id = p.id
    LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
    WHERE c.user_id = ?
", [$_SESSION['user_id']]);

if (empty($cart_items)) {
    redirect(SITE_URL . '/cart.php');
}

// Calculate total
$subtotal = 0;
foreach ($cart_items as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}

$shipping = 50; // Flat shipping rate
$total = $subtotal + $shipping;

// Get user details
$user = fetchOne("SELECT * FROM users WHERE id = ?", [$_SESSION['user_id']]);

$page_title = "Checkout - " . SITE_NAME;
include __DIR__ . '/includes/header.php';
?>

<div class="container my-5">
    <h2 class="mb-4"><i class="fas fa-shopping-cart"></i> Checkout</h2>
    
    <div class="row">
        <!-- Order Summary -->
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Order Summary</h5>
                </div>
                <div class="card-body">
                    <?php foreach ($cart_items as $item): ?>
                        <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                            <img src="<?php echo $item['image_path'] ? PRODUCT_IMAGE_URL . '/' . $item['image_path'] : 'https://via.placeholder.com/80'; ?>" 
                                 alt="<?php echo htmlspecialchars($item['name']); ?>" 
                                 style="width: 80px; height: 80px; object-fit: cover;" class="me-3">
                            <div class="flex-grow-1">
                                <h6 class="mb-1"><?php echo htmlspecialchars($item['name']); ?></h6>
                                <p class="mb-0 text-muted">Quantity: <?php echo $item['quantity']; ?></p>
                            </div>
                            <div class="text-end">
                                <strong><?php echo formatPrice($item['price'] * $item['quantity']); ?></strong>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <!-- Shipping Address -->
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Shipping Address</h5>
                </div>
                <div class="card-body">
                    <form id="checkoutForm">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Full Name *</label>
                                <input type="text" name="full_name" class="form-control" 
                                       value="<?php echo htmlspecialchars($user['name']); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone *</label>
                                <input type="tel" name="phone" class="form-control" 
                                       value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email *</label>
                            <input type="email" name="email" class="form-control" 
                                   value="<?php echo htmlspecialchars($user['email']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Address *</label>
                            <textarea name="address" class="form-control" rows="3" required><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">City *</label>
                                <input type="text" name="city" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Pincode *</label>
                                <input type="text" name="pincode" class="form-control" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">State *</label>
                            <input type="text" name="state" class="form-control" value="Rajasthan" required>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Price Summary -->
        <div class="col-lg-4">
            <div class="card sticky-top" style="top: 20px;">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Price Details</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal:</span>
                        <strong><?php echo formatPrice($subtotal); ?></strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Shipping:</span>
                        <strong><?php echo formatPrice($shipping); ?></strong>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-3">
                        <h5>Total:</h5>
                        <h5 class="text-success"><?php echo formatPrice($total); ?></h5>
                    </div>
                    
                    <button type="button" id="rzp-button" class="btn btn-primary w-100 btn-lg">
                        <i class="fas fa-lock"></i> Pay ₹<?php echo number_format($total, 2); ?>
                    </button>
                    
                    <div class="text-center mt-3">
                        <img src="https://razorpay.com/assets/razorpay-glyph.svg" alt="Razorpay" style="height: 30px;">
                        <p class="text-muted small mb-0 mt-2">Secure Payment by Razorpay</p>
                        <p class="text-muted small">Cards, UPI, Net Banking, Wallets</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
document.getElementById('rzp-button').onclick = function(e) {
    e.preventDefault();
    
    // Validate form
    const form = document.getElementById('checkoutForm');
    if (!form.checkValidity()) {
        form.reportValidity();
        return;
    }
    
    // Get form data
    const formData = new FormData(form);
    
    // Create order on server
    fetch('<?php echo SITE_URL; ?>/api/create-razorpay-order.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Open Razorpay checkout
            var options = {
                "key": "<?php echo RAZORPAY_KEY_ID; ?>",
                "amount": data.amount,
                "currency": "INR",
                "name": "<?php echo SITE_NAME; ?>",
                "description": "Order Payment",
                "image": "<?php echo SITE_URL; ?>/assets/logo.png",
                "order_id": data.razorpay_order_id,
                "handler": function (response) {
                    // Payment successful - verify on server
                    verifyPayment(response, data.order_id);
                },
                "prefill": {
                    "name": formData.get('full_name'),
                    "email": formData.get('email'),
                    "contact": formData.get('phone')
                },
                "notes": {
                    "address": formData.get('address')
                },
                "theme": {
                    "color": "#1266f1"
                },
                "modal": {
                    "ondismiss": function() {
                        alert('Payment cancelled. Please try again.');
                    }
                }
            };
            
            var rzp = new Razorpay(options);
            rzp.open();
        } else {
            alert('Error creating order: ' + data.error);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred. Please try again.');
    });
};

function verifyPayment(response, order_id) {
    fetch('<?php echo SITE_URL; ?>/api/verify-razorpay-payment.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            razorpay_order_id: response.razorpay_order_id,
            razorpay_payment_id: response.razorpay_payment_id,
            razorpay_signature: response.razorpay_signature,
            order_id: order_id
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            window.location.href = '<?php echo SITE_URL; ?>/order-success.php?order=' + order_id;
        } else {
            alert('Payment verification failed. Please contact support.');
        }
    });
}
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
