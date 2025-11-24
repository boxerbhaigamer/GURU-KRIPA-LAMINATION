<?php
// This file expects $product variable to be set
$image_url = !empty($product['image_path']) 
    ? PRODUCT_IMAGE_URL . '/' . $product['image_path']
    : SITE_URL . '/assets/images/no-image.png';

$in_stock = $product['stock_quantity'] > 0;
?>

<div class="card h-100 product-card">
    <a href="<?php echo SITE_URL; ?>/product-detail.php?slug=<?php echo $product['slug']; ?>" class="product-image-container">
        <img src="<?php echo $image_url; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($product['name']); ?>">
    </a>
    
    <?php if (!$in_stock): ?>
        <div class="position-absolute top-0 end-0 m-2">
            <span class="badge bg-danger">Out of Stock</span>
        </div>
    <?php endif; ?>
    
    <div class="card-body d-flex flex-column">
        <p class="text-muted mb-1 small">
            <?php echo $product['category_name'] ?? 'Uncategorized'; ?>
        </p>
        <h6 class="card-title">
            <a href="<?php echo SITE_URL; ?>/product-detail.php?slug=<?php echo $product['slug']; ?>" 
               class="text-decoration-none text-dark">
                <?php echo htmlspecialchars($product['name']); ?>
            </a>
        </h6>
        <p class="card-text text-primary fw-bold mb-3">
            <?php echo formatPrice($product['price']); ?>
        </p>
        
        <div class="mt-auto">
            <?php if ($in_stock): ?>
                <button class="btn btn-primary btn-sm w-100 add-to-cart" 
                        data-product-id="<?php echo $product['id']; ?>">
                    <i class="fas fa-shopping-cart"></i> Add to Cart
                </button>
            <?php else: ?>
                <button class="btn btn-secondary btn-sm w-100" disabled>
                    <i class="fas fa-times"></i> Out of Stock
                </button>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.product-card {
    transition: all 0.3s;
    border: 1px solid #e0e0e0;
}

.product-card:hover {
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    transform: translateY(-3px);
}

.product-image-container {
    display: block;
    position: relative;
    width: 100%;
    height: 250px;
    background-color: #f8f9fa;
    overflow: hidden;
}

.product-image-container img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    object-position: center;
    transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.product-card:hover .product-image-container img {
    transform: scale(1.15);
}

/* Amazon-style smooth zoom effect */
.product-card {
    overflow: hidden;
}

.product-card:hover {
    box-shadow: 0 8px 24px rgba(0,0,0,0.12);
    transform: translateY(-5px);
}

/* Add a subtle overlay on hover */
.product-image-container::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0);
    transition: background 0.3s;
    pointer-events: none;
}

.product-card:hover .product-image-container::after {
    background: rgba(0,0,0,0.03);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const addToCartButtons = document.querySelectorAll('.add-to-cart');
    
    addToCartButtons.forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.getAttribute('data-product-id');
            
            fetch('<?php echo SITE_URL; ?>/ajax/add-to-cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'product_id=' + productId + '&quantity=1'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update cart count
                    const cartBadge = document.querySelector('.cart-badge');
                    if (cartBadge) {
                        cartBadge.textContent = data.cart_count;
                    } else {
                        // Create badge if it doesn't exist
                        const cartLink = document.querySelector('a[href*="cart.php"]');
                        if (cartLink) {
                            const badge = document.createElement('span');
                            badge.className = 'cart-badge';
                            badge.textContent = data.cart_count;
                            cartLink.appendChild(badge);
                        }
                    }
                    
                    // Show success message
                    alert('Product added to cart!');
                } else {
                    if (data.message === 'not_logged_in') {
                        window.location.href = '<?php echo SITE_URL; ?>/auth/login.php';
                    } else {
                        alert(data.message || 'Failed to add product to cart');
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred. Please try again.');
            });
        });
    });
});
</script>
