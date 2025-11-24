<?php
require_once __DIR__ . '/config/config.php';

$slug = $_GET['slug'] ?? '';

if (empty($slug)) {
    redirect(SITE_URL . '/products.php');
}

// Fetch product details
$product = fetchOne("
    SELECT p.*, c.name as category_name, pm.brand, pm.model_name
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    LEFT JOIN phone_models pm ON p.phone_model_id = pm.id
    WHERE p.slug = ?
", [$slug]);

if (!$product) {
    redirect(SITE_URL . '/products.php');
}

// Fetch all product images
$images = fetchAll("SELECT * FROM product_images WHERE product_id = ? ORDER BY is_primary DESC, display_order ASC", [$product['id']]);

// Fetch reviews
$reviews = fetchAll("
    SELECT pr.*, u.name as user_name
    FROM product_reviews pr
    JOIN users u ON pr.user_id = u.id
    WHERE pr.product_id = ?
    ORDER BY pr.created_at DESC
", [$product['id']]);

// Calculate average rating
$avg_rating = 0;
if (!empty($reviews)) {
    $total_rating = array_sum(array_column($reviews, 'rating'));
    $avg_rating = $total_rating / count($reviews);
}

// Fetch related products
$related_products = fetchAll("
    SELECT p.*, pi.image_path, c.name as category_name
    FROM products p
    LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
    LEFT JOIN categories c ON p.category_id = c.id
    WHERE p.category_id = ? AND p.id != ?
    ORDER BY RAND()
    LIMIT 4
", [$product['category_id'], $product['id']]);

// SEO Variables
$page_title = $product['name'] . " - Buy Online at GURU KRIPA LAMINATION";
$page_description = substr(strip_tags($product['description']), 0, 155) . " | Price: " . formatPrice($product['price']) . " | " . ($product['stock_quantity'] > 0 ? 'In Stock' : 'Out of Stock') . " | Fast Shipping | Quality Guarantee";
$page_keywords = $product['name'] . ", " . $product['category_name'] . ", phone accessories, mobile accessories, buy online";
$canonical_url = SITE_URL . '/product-detail.php?slug=' . $product['slug'];
$og_type = "product";
$og_title = $product['name'] . " - GURU KRIPA LAMINATION";
$og_description = substr(strip_tags($product['description']), 0, 200);
$og_image = !empty($images) ? PRODUCT_IMAGE_URL . '/' . $images[0]['image_path'] : SITE_URL . '/assets/images/no-image.png';
include __DIR__ . '/includes/header.php';
?>

<div class="container my-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/products.php">Products</a></li>
            <li class="breadcrumb-item active"><?php echo htmlspecialchars($product['name']); ?></li>
        </ol>
    </nav>
    
    <div class="row">
        <!-- Product Images -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <?php if (!empty($images)): ?>
                        <div id="productCarousel" class="carousel slide">
                            <!-- Indicators/Dots -->
                            <?php if (count($images) > 1): ?>
                                <div class="carousel-indicators">
                                    <?php foreach ($images as $index => $image): ?>
                                        <button type="button" 
                                                data-mdb-target="#productCarousel" 
                                                data-mdb-slide-to="<?php echo $index; ?>" 
                                                <?php echo $index === 0 ? 'class="active" aria-current="true"' : ''; ?>
                                                aria-label="Slide <?php echo $index + 1; ?>">
                                        </button>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                            
                            <div class="carousel-inner">
                                <?php foreach ($images as $index => $image): ?>
                                    <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                                        <img src="<?php echo PRODUCT_IMAGE_URL . '/' . $image['image_path']; ?>" 
                                             class="d-block w-100" alt="<?php echo htmlspecialchars($product['name']); ?>"
                                             style="max-height: 500px; object-fit: contain;">
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            
                            <?php if (count($images) > 1): ?>
                                <button class="carousel-control-prev" type="button" data-mdb-target="#productCarousel" data-mdb-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Previous</span>
                                </button>
                                <button class="carousel-control-next" type="button" data-mdb-target="#productCarousel" data-mdb-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Next</span>
                                </button>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Thumbnail Navigation -->
                        <?php if (count($images) > 1): ?>
                            <div class="row mt-3">
                                <?php foreach ($images as $index => $image): ?>
                                    <div class="col-3">
                                        <img src="<?php echo PRODUCT_IMAGE_URL . '/' . $image['image_path']; ?>" 
                                             class="img-thumbnail cursor-pointer thumbnail-nav" 
                                             data-slide-index="<?php echo $index; ?>"
                                             style="height: 80px; object-fit: cover; transition: all 0.3s;">
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <img src="<?php echo SITE_URL; ?>/assets/images/no-image.png" class="img-fluid" alt="No image">
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Product Details -->
        <div class="col-md-6">
            <h1 class="h2 mb-3"><?php echo htmlspecialchars($product['name']); ?></h1>
            
            <!-- Rating -->
            <div class="mb-3">
                <?php for ($i = 1; $i <= 5; $i++): ?>
                    <i class="fas fa-star <?php echo $i <= round($avg_rating) ? 'text-warning' : 'text-muted'; ?>"></i>
                <?php endfor; ?>
                <span class="ms-2">(<?php echo count($reviews); ?> reviews)</span>
            </div>
            
            <!-- Price -->
            <h3 class="text-primary mb-4"><?php echo formatPrice($product['price']); ?></h3>
            
            <!-- Stock Status -->
            <div class="mb-4">
                <?php if ($product['stock_quantity'] > 0): ?>
                    <span class="badge bg-success">
                        <i class="fas fa-check-circle"></i> In Stock (<?php echo $product['stock_quantity']; ?> available)
                    </span>
                <?php else: ?>
                    <span class="badge bg-danger">
                        <i class="fas fa-times-circle"></i> Out of Stock
                    </span>
                <?php endif; ?>
            </div>
            
            <!-- Category & Model -->
            <div class="mb-4">
                <p class="mb-2">
                    <strong>Category:</strong> 
                    <a href="<?php echo SITE_URL; ?>/products.php?category=<?php echo $product['category_id']; ?>">
                        <?php echo $product['category_name']; ?>
                    </a>
                </p>
                <?php if ($product['model_name']): ?>
                    <p class="mb-0">
                        <strong>Compatible with:</strong> <?php echo $product['brand'] . ' ' . $product['model_name']; ?>
                    </p>
                <?php endif; ?>
            </div>
            
            <!-- Description -->
            <div class="mb-4">
                <h5>Description</h5>
                <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
            </div>
            
            <!-- Add to Cart -->
            <?php if ($product['stock_quantity'] > 0): ?>
                <div class="mb-4">
                    <div class="row g-3">
                        <div class="col-auto">
                            <label class="col-form-label">Quantity:</label>
                        </div>
                        <div class="col-auto">
                            <input type="number" id="quantity" class="form-control" value="1" min="1" 
                                   max="<?php echo $product['stock_quantity']; ?>" style="width: 100px;">
                        </div>
                        <div class="col-auto">
                            <button class="btn btn-primary btn-lg" id="addToCartBtn" data-product-id="<?php echo $product['id']; ?>">
                                <i class="fas fa-shopping-cart"></i> Add to Cart
                            </button>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Reviews Section -->
    <div class="row mt-5">
        <div class="col-12">
            <h3 class="mb-4">Customer Reviews</h3>
            
            <?php if (isLoggedIn()): ?>
                <div class="card mb-4">
                    <div class="card-body">
                        <h5>Write a Review</h5>
                        <form method="POST" action="<?php echo SITE_URL; ?>/ajax/submit-review.php" id="reviewForm">
                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                            
                            <div class="mb-3">
                                <label class="form-label">Rating</label>
                                <div class="rating-input">
                                    <?php for ($i = 5; $i >= 1; $i--): ?>
                                        <input type="radio" name="rating" value="<?php echo $i; ?>" id="star<?php echo $i; ?>" required>
                                        <label for="star<?php echo $i; ?>"><i class="fas fa-star"></i></label>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Your Review</label>
                                <textarea name="review_text" class="form-control" rows="4" required></textarea>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">Submit Review</button>
                        </form>
                    </div>
                </div>
            <?php endif; ?>
            
            <?php if (empty($reviews)): ?>
                <p class="text-muted">No reviews yet. Be the first to review this product!</p>
            <?php else: ?>
                <?php foreach ($reviews as $review): ?>
                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <h6><?php echo htmlspecialchars($review['user_name']); ?></h6>
                                <small class="text-muted"><?php echo date('M d, Y', strtotime($review['created_at'])); ?></small>
                            </div>
                            <div class="mb-2">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <i class="fas fa-star <?php echo $i <= $review['rating'] ? 'text-warning' : 'text-muted'; ?>"></i>
                                <?php endfor; ?>
                            </div>
                            <p class="mb-0"><?php echo nl2br(htmlspecialchars($review['review_text'])); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Related Products -->
    <?php if (!empty($related_products)): ?>
        <div class="row mt-5">
            <div class="col-12">
                <h3 class="mb-4">Related Products</h3>
                <div class="row">
                    <?php foreach ($related_products as $product): ?>
                        <div class="col-md-3 mb-4">
                            <?php include __DIR__ . '/includes/product-card.php'; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Product Structured Data -->
<script type="application/ld+json">
{
    "@context": "https://schema.org/",
    "@type": "Product",
    "name": "<?php echo addslashes($product['name']); ?>",
    "image": [
        <?php 
        if (!empty($images)) {
            $image_urls = array_map(function($img) {
                return '"' . PRODUCT_IMAGE_URL . '/' . $img['image_path'] . '"';
            }, $images);
            echo implode(',', $image_urls);
        }
        ?>
    ],
    "description": "<?php echo addslashes(strip_tags($product['description'])); ?>",
    "sku": "<?php echo $product['id']; ?>",
    "brand": {
        "@type": "Brand",
        "name": "<?php echo $product['brand'] ?? 'GURU KRIPA LAMINATION'; ?>"
    },
    "offers": {
        "@type": "Offer",
        "url": "<?php echo SITE_URL . '/product-detail.php?slug=' . $product['slug']; ?>",
        "priceCurrency": "INR",
        "price": "<?php echo $product['price']; ?>",
        "availability": "<?php echo $product['stock_quantity'] > 0 ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock'; ?>",
        "seller": {
            "@type": "Organization",
            "name": "GURU KRIPA LAMINATION"
        }
    }
    <?php if (!empty($reviews)): ?>,
    "aggregateRating": {
        "@type": "AggregateRating",
        "ratingValue": "<?php echo number_format($avg_rating, 1); ?>",
        "reviewCount": "<?php echo count($reviews); ?>"
    },
    "review": [
        <?php 
        $review_data = [];
        foreach ($reviews as $review) {
            $review_data[] = '{
                "@type": "Review",
                "reviewRating": {
                    "@type": "Rating",
                    "ratingValue": "' . $review['rating'] . '"
                },
                "author": {
                    "@type": "Person",
                    "name": "' . addslashes($review['user_name']) . '"
                },
                "reviewBody": "' . addslashes(substr($review['review_text'], 0, 200)) . '"
            }';
        }
        echo implode(',', $review_data);
        ?>
    ]
    <?php endif; ?>
}
</script>

<style>
.rating-input {
    display: flex;
    flex-direction: row-reverse;
    justify-content: flex-end;
}

.rating-input input {
    display: none;
}

.rating-input label {
    cursor: pointer;
    font-size: 1.5rem;
    color: #ddd;
    margin-right: 5px;
}

.rating-input label:hover,
.rating-input label:hover ~ label,
.rating-input input:checked ~ label {
    color: #ffc107;
}

.cursor-pointer {
    cursor: pointer;
}

/* Carousel Navigation Fixes */
#productCarousel .carousel-control-prev,
#productCarousel .carousel-control-next {
    width: 50px;
    height: 50px;
    top: 50%;
    transform: translateY(-50%);
    margin-top: 0px; /* Centered on image area */
    background-color: rgba(0, 0, 0, 0.5);
    border-radius: 50%;
    opacity: 0.7;
    transition: all 0.3s;
}

#productCarousel .carousel-control-prev {
    left: 15px;
}

#productCarousel .carousel-control-next {
    right: 15px;
}

#productCarousel .carousel-control-prev:hover,
#productCarousel .carousel-control-next:hover {
    opacity: 1;
    background-color: rgba(0, 0, 0, 0.8);
}

#productCarousel .carousel-control-prev-icon,
#productCarousel .carousel-control-next-icon {
    width: 20px;
    height: 20px;
}

/* Carousel Indicators (Dots) */
#productCarousel .carousel-indicators {
    bottom: -40px;
    margin-bottom: 0;
}

#productCarousel .carousel-indicators button {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background-color: #ccc;
    border: none;
    margin: 0 5px;
    opacity: 0.5;
    transition: all 0.3s;
}

#productCarousel .carousel-indicators button.active {
    background-color: #1266f1;
    opacity: 1;
    transform: scale(1.2);
}

#productCarousel .carousel-indicators button:hover {
    opacity: 0.8;
}

/* Add padding to carousel for indicators */
#productCarousel {
    padding-bottom: 50px;
}

/* Thumbnail Navigation Styling */
.thumbnail-nav {
    border: 2px solid #dee2e6;
    opacity: 0.7;
    cursor: pointer;
}

.thumbnail-nav:hover {
    opacity: 1;
    border-color: #1266f1;
}
</style>

<script>
document.getElementById('addToCartBtn')?.addEventListener('click', function() {
    const productId = this.getAttribute('data-product-id');
    const quantity = document.getElementById('quantity').value;
    
    fetch('<?php echo SITE_URL; ?>/ajax/add-to-cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'product_id=' + productId + '&quantity=' + quantity
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Product added to cart!');
            location.reload();
        } else {
            if (data.message === 'not_logged_in') {
                window.location.href = '<?php echo SITE_URL; ?>/auth/login.php';
            } else {
                alert(data.message || 'Failed to add product to cart');
            }
        }
    });
});

// Initialize carousel properly
document.addEventListener('DOMContentLoaded', function() {
    const carousel = document.querySelector('#productCarousel');
    if (carousel) {
        // Initialize MDB carousel
        const carouselInstance = new mdb.Carousel(carousel, {
            interval: false, // Disable auto-slide (set to number like 5000 for 5 seconds if you want auto-slide)
            wrap: true,
            ride: false // Don't auto-start
        });
        
        // Add thumbnail click handlers
        document.querySelectorAll('.thumbnail-nav').forEach((thumb) => {
            thumb.addEventListener('click', function() {
                const slideIndex = parseInt(this.getAttribute('data-slide-index'));
                carouselInstance.to(slideIndex);
                
                // Add active border to clicked thumbnail
                document.querySelectorAll('.thumbnail-nav').forEach(t => {
                    t.style.border = '2px solid #dee2e6';
                    t.style.opacity = '0.7';
                });
                this.style.border = '3px solid #1266f1';
                this.style.opacity = '1';
            });
        });
        
        // Set first thumbnail as active
        const firstThumb = document.querySelector('.thumbnail-nav');
        if (firstThumb) {
            firstThumb.style.border = '3px solid #1266f1';
            firstThumb.style.opacity = '1';
        }
        
        // Update thumbnail border on carousel slide
        carousel.addEventListener('slide.mdb.carousel', function(e) {
            document.querySelectorAll('.thumbnail-nav').forEach((thumb, index) => {
                if (index === e.to) {
                    thumb.style.border = '3px solid #1266f1';
                    thumb.style.opacity = '1';
                } else {
                    thumb.style.border = '2px solid #dee2e6';
                    thumb.style.opacity = '0.7';
                }
            });
        });
    }
});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
