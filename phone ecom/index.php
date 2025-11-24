<?php
require_once __DIR__ . '/config/config.php';

// Fetch active banners
$banners = fetchAll("SELECT * FROM banners WHERE is_active = 1 ORDER BY display_order ASC LIMIT 5");

// Fetch featured products
$featured_products = fetchAll("
    SELECT p.*, pi.image_path, c.name as category_name
    FROM products p
    LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
    LEFT JOIN categories c ON p.category_id = c.id
    WHERE p.is_featured = 1
    ORDER BY p.created_at DESC
    LIMIT 8
");

// Fetch new arrivals
$new_arrivals = fetchAll("
    SELECT p.*, pi.image_path, c.name as category_name
    FROM products p
    LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
    LEFT JOIN categories c ON p.category_id = c.id
    WHERE p.is_new_arrival = 1
    ORDER BY p.created_at DESC
    LIMIT 8
");

// Fetch best sellers
$best_sellers = fetchAll("
    SELECT p.*, pi.image_path, c.name as category_name
    FROM products p
    LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
    LEFT JOIN categories c ON p.category_id = c.id
    WHERE p.is_best_seller = 1
    ORDER BY p.created_at DESC
    LIMIT 8
");

// Fetch categories
$categories = fetchAll("SELECT * FROM categories ORDER BY name ASC");

$page_title = "GURU KRIPA LAMINATION - Phone Accessories, Spare Parts & Repair Services in Alwar";
$page_description = "Shop premium phone accessories, genuine spare parts, and book professional repair services at GURU KRIPA LAMINATION in Alwar, Rajasthan. Fast shipping, quality guarantee, and expert technicians.";
$page_keywords = "phone accessories Alwar, mobile spare parts, phone repair Alwar, screen replacement, mobile cases, chargers, earphones, phone lamination";
$canonical_url = SITE_URL . '/';
$og_type = "website";
$og_title = "GURU KRIPA LAMINATION - Your Trusted Mobile Shop in Alwar";
$og_description = "Premium phone accessories, spare parts, and professional repair services with warranty. Visit us in Alwar, Rajasthan.";
include __DIR__ . '/includes/header.php';
?>

<!-- Hero Carousel -->
<?php if (!empty($banners)): ?>
<div id="heroCarousel" class="carousel slide carousel-fade" data-mdb-ride="carousel">
    <div class="carousel-indicators">
        <?php foreach ($banners as $index => $banner): ?>
            <button type="button" data-mdb-target="#heroCarousel" data-mdb-slide-to="<?php echo $index; ?>" 
                    <?php echo $index === 0 ? 'class="active"' : ''; ?>></button>
        <?php endforeach; ?>
    </div>
    
    <div class="carousel-inner">
        <?php foreach ($banners as $index => $banner): ?>
            <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                <img src="<?php echo BANNER_IMAGE_URL . '/' . $banner['image_path']; ?>" 
                     class="d-block w-100" alt="<?php echo htmlspecialchars($banner['title'] ?? 'Banner'); ?>"
                     style="max-height: 500px; object-fit: cover;">
                <?php if (!empty($banner['title']) || !empty($banner['link_url'])): ?>
                <div class="carousel-caption d-none d-md-block">
                    <?php if (!empty($banner['title'])): ?>
                        <h2 class="banner-title-enhanced"><?php echo htmlspecialchars($banner['title']); ?></h2>
                    <?php endif; ?>
                    <?php if ($banner['link_url']): ?>
                        <a href="<?php echo $banner['link_url']; ?>" class="btn btn-primary btn-lg banner-btn-enhanced">Shop Now</a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
    
    <button class="carousel-control-prev" type="button" data-mdb-target="#heroCarousel" data-mdb-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-mdb-target="#heroCarousel" data-mdb-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>
<?php endif; ?>

<style>
/* Enhanced banner title styling */
.banner-title-enhanced {
    font-size: 3.5rem !important;
    font-weight: 900 !important;
    text-transform: uppercase;
    letter-spacing: 3px;
    color: #ffffff !important;
    text-shadow: 
        0 0 20px rgba(255, 215, 0, 0.8),
        0 0 40px rgba(255, 140, 0, 0.6),
        3px 3px 8px rgba(0, 0, 0, 0.9),
        -1px -1px 2px rgba(255, 255, 255, 0.3);
    animation: titlePulse 2s ease-in-out infinite;
    margin-bottom: 25px !important;
    line-height: 1.2;
}

/* Button enhancement */
.banner-btn-enhanced {
    font-size: 1.3rem !important;
    font-weight: 700 !important;
    padding: 15px 40px !important;
    border-radius: 50px !important;
    text-transform: uppercase;
    letter-spacing: 2px;
    background: linear-gradient(135deg, #ff6b35 0%, #f7931e 100%) !important;
    border: 3px solid #ffffff !important;
    box-shadow: 
        0 8px 20px rgba(0, 0, 0, 0.4),
        0 0 30px rgba(255, 107, 53, 0.6),
        inset 0 1px 0 rgba(255, 255, 255, 0.3);
    transition: all 0.3s ease !important;
}

.banner-btn-enhanced:hover {
    transform: translateY(-3px) scale(1.05);
    box-shadow: 
        0 12px 30px rgba(0, 0, 0, 0.5),
        0 0 50px rgba(255, 107, 53, 0.8);
}

@keyframes titlePulse {
    0%, 100% {
        text-shadow: 
            0 0 20px rgba(255, 215, 0, 0.8),
            0 0 40px rgba(255, 140, 0, 0.6),
            3px 3px 8px rgba(0, 0, 0, 0.9),
            -1px -1px 2px rgba(255, 255, 255, 0.3);
    }
    50% {
        text-shadow: 
            0 0 30px rgba(255, 215, 0, 1),
            0 0 60px rgba(255, 140, 0, 0.8),
            3px 3px 8px rgba(0, 0, 0, 0.9),
            -1px -1px 2px rgba(255, 255, 255, 0.5);
    }
}

/* Mobile responsive */
@media (max-width: 768px) {
    .banner-title-enhanced {
        font-size: 2rem !important;
        letter-spacing: 1px;
    }
    
    .banner-btn-enhanced {
        font-size: 1rem !important;
        padding: 12px 30px !important;
    }
}
</style>

<!-- Categories Section -->
<section class="my-5">
    <div class="container">
        <h2 class="text-center mb-4">Shop by Category</h2>
    </div>
    <div class="category-scroll-container">
        <div class="category-scroll-wrapper" id="categoryScrollWrapper">
            <div class="category-scroll-track" id="categoryTrack">
                <?php 
                // Duplicate categories for seamless loop
                $duplicated_categories = array_merge($categories, $categories, $categories);
                foreach ($duplicated_categories as $category): 
                ?>
                    <div class="category-item">
                        <a href="<?php echo SITE_URL; ?>/products.php?category=<?php echo $category['slug']; ?>" 
                           class="text-decoration-none category-link">
                            <div class="card text-center hover-shadow">
                                <div class="card-body">
                                    <i class="fas <?php echo $category['icon'] ?? 'fa-mobile-alt'; ?> fa-3x text-primary mb-3"></i>
                                    <h6 class="card-title"><?php echo htmlspecialchars($category['name']); ?></h6>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<style>
.category-scroll-container {
    overflow: hidden;
    width: 100%;
    position: relative;
    padding: 20px 0;
}

.category-scroll-wrapper {
    overflow: hidden;
    cursor: grab;
}

.category-scroll-wrapper.grabbing {
    cursor: grabbing;
}

.category-scroll-wrapper.grabbing .category-link {
    pointer-events: none;
}

.category-scroll-track {
    display: flex;
    gap: 20px;
    animation: scroll-left 40s linear infinite;
    width: fit-content;
}

.category-scroll-track:hover {
    animation-play-state: paused;
}

.category-scroll-track.paused {
    animation-play-state: paused;
}

.category-item {
    flex: 0 0 200px;
    min-width: 200px;
}

.category-item .card {
    height: 180px;
    transition: all 0.3s;
    border: 1px solid #e0e0e0;
}

.category-item .card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 16px rgba(0,0,0,0.2);
}

@keyframes scroll-left {
    0% {
        transform: translateX(0);
    }
    100% {
        transform: translateX(-33.333%);
    }
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .category-item {
        flex: 0 0 150px;
        min-width: 150px;
    }
    
    .category-item .card {
        height: 150px;
    }
    
    .category-item .card-body i {
        font-size: 2rem !important;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const wrapper = document.getElementById('categoryScrollWrapper');
    const track = document.getElementById('categoryTrack');
    
    let isDown = false;
    let startX;
    let scrollLeft;
    let currentTranslate = 0;
    let animationPaused = false;
    
    // Calculate the width of one set of categories (33.333% of total)
    const getLoopWidth = () => track.scrollWidth / 3;
    
    // Get current transform value
    function getCurrentTranslate() {
        const style = window.getComputedStyle(track);
        const matrix = new DOMMatrix(style.transform);
        return matrix.m41; // translateX value
    }
    
    // Loop the position to create infinite scroll effect
    function loopPosition(translate) {
        const loopWidth = getLoopWidth();
        
        // If scrolled too far left (negative), wrap to the right
        if (translate < -loopWidth * 2) {
            translate += loopWidth;
        }
        // If scrolled too far right (positive), wrap to the left
        else if (translate > 0) {
            translate -= loopWidth;
        }
        
        return translate;
    }
    
    // Mouse drag functionality on cards
    track.addEventListener('mousedown', (e) => {
        isDown = true;
        wrapper.classList.add('grabbing');
        track.classList.add('paused');
        animationPaused = true;
        
        startX = e.pageX;
        currentTranslate = getCurrentTranslate();
    });
    
    function resumeAnimation() {
        const currentPos = getCurrentTranslate();
        const loopWidth = getLoopWidth();
        
        // Calculate how far we are in the animation cycle (0 to 1)
        const progress = Math.abs(currentPos / loopWidth);
        
        // Create new animation starting from current position
        track.style.animation = 'none';
        track.offsetHeight; // Trigger reflow
        track.style.animation = `scroll-left 40s linear infinite`;
        track.style.animationDelay = `-${progress * 40}s`;
    }
    
    document.addEventListener('mouseleave', () => {
        if (isDown) {
            isDown = false;
            wrapper.classList.remove('grabbing');
            track.classList.remove('paused');
            resumeAnimation();
            animationPaused = false;
        }
    });
    
    document.addEventListener('mouseup', () => {
        if (isDown) {
            isDown = false;
            wrapper.classList.remove('grabbing');
            track.classList.remove('paused');
            resumeAnimation();
            animationPaused = false;
        }
    });
    
    document.addEventListener('mousemove', (e) => {
        if (!isDown) return;
        e.preventDefault();
        
        const x = e.pageX;
        const walk = (x - startX) * 1.5; // Scroll speed multiplier
        let newTranslate = currentTranslate + walk;
        
        // Apply infinite loop logic
        newTranslate = loopPosition(newTranslate);
        
        track.style.transform = `translateX(${newTranslate}px)`;
        track.style.animation = 'none';
    });
    
    // Touch drag functionality for mobile
    let touchStartX = 0;
    let touchCurrentTranslate = 0;
    
    track.addEventListener('touchstart', (e) => {
        touchStartX = e.touches[0].pageX;
        touchCurrentTranslate = getCurrentTranslate();
        track.classList.add('paused');
    });
    
    track.addEventListener('touchmove', (e) => {
        const touchX = e.touches[0].pageX;
        const walk = (touchX - touchStartX) * 1.5;
        let newTranslate = touchCurrentTranslate + walk;
        
        // Apply infinite loop logic
        newTranslate = loopPosition(newTranslate);
        
        track.style.transform = `translateX(${newTranslate}px)`;
        track.style.animation = 'none';
    });
    
    track.addEventListener('touchend', () => {
        track.classList.remove('paused');
        // Resume animation from current position
        setTimeout(() => {
            track.style.animation = '';
        }, 100);
    });
});
</script>

<!-- Featured Products -->
<?php if (!empty($featured_products)): ?>
<section class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Featured Products</h2>
        <a href="<?php echo SITE_URL; ?>/products.php" class="btn btn-outline-primary">View All</a>
    </div>
    <div class="row">
        <?php foreach ($featured_products as $product): ?>
            <div class="col-md-6 col-lg-3 mb-4">
                <?php include __DIR__ . '/includes/product-card.php'; ?>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- New Arrivals -->
<?php if (!empty($new_arrivals)): ?>
<section class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>New Arrivals</h2>
        <a href="<?php echo SITE_URL; ?>/products.php?filter=new" class="btn btn-outline-primary">View All</a>
    </div>
    <div class="row">
        <?php foreach ($new_arrivals as $product): ?>
            <div class="col-md-6 col-lg-3 mb-4">
                <?php include __DIR__ . '/includes/product-card.php'; ?>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- Best Sellers -->
<?php if (!empty($best_sellers)): ?>
<section class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Best Sellers</h2>
        <a href="<?php echo SITE_URL; ?>/products.php?filter=bestseller" class="btn btn-outline-primary">View All</a>
    </div>
    <div class="row">
        <?php foreach ($best_sellers as $product): ?>
            <div class="col-md-6 col-lg-3 mb-4">
                <?php include __DIR__ . '/includes/product-card.php'; ?>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- Services Section -->
<section class="bg-light py-5 my-5">
    <div class="container">
        <h2 class="text-center mb-5">Our Services</h2>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card h-100 text-center border-0 bg-transparent">
                    <div class="card-body">
                        <i class="fas fa-shipping-fast fa-4x text-primary mb-3"></i>
                        <h5 class="card-title">Fast Shipping</h5>
                        <p class="card-text">Free shipping on orders above ₹500. Delivery within 2-3 business days.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100 text-center border-0 bg-transparent">
                    <div class="card-body">
                        <i class="fas fa-tools fa-4x text-primary mb-3"></i>
                        <h5 class="card-title">Professional Repairs</h5>
                        <p class="card-text">Expert repair services with warranty. Mail-in service available.</p>
                        <a href="<?php echo SITE_URL; ?>/book-repair.php" class="btn btn-primary mt-2">Book a Repair</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100 text-center border-0 bg-transparent">
                    <div class="card-body">
                        <i class="fas fa-shield-alt fa-4x text-primary mb-3"></i>
                        <h5 class="card-title">Quality Guarantee</h5>
                        <p class="card-text">100% authentic products with manufacturer warranty.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.hover-shadow {
    transition: all 0.3s;
}
.hover-shadow:hover {
    box-shadow: 0 8px 16px rgba(0,0,0,0.2);
    transform: translateY(-5px);
}
</style>

<?php include __DIR__ . '/includes/footer.php'; ?>
