<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/config.php';

$cart_count = getCartCount();
$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'GURU KRIPA LAMINATION - Accessories, Spare Parts & Repairs'; ?></title>
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="<?php echo $page_description ?? 'GURU KRIPA LAMINATION - Your trusted source for phone accessories, spare parts, and professional repair services in Alwar, Rajasthan. Quality products with warranty.'; ?>">
    <meta name="keywords" content="<?php echo $page_keywords ?? 'phone accessories, spare parts, mobile repair, phone repair Alwar, mobile accessories, screen replacement, phone cases, chargers'; ?>">
    <meta name="author" content="GURU KRIPA LAMINATION">
    <meta name="robots" content="<?php echo $robots ?? 'index, follow'; ?>">
    <link rel="canonical" href="<?php echo $canonical_url ?? SITE_URL . $_SERVER['REQUEST_URI']; ?>">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="<?php echo $og_type ?? 'website'; ?>">
    <meta property="og:url" content="<?php echo $canonical_url ?? SITE_URL . $_SERVER['REQUEST_URI']; ?>">
    <meta property="og:title" content="<?php echo $og_title ?? $page_title ?? 'GURU KRIPA LAMINATION'; ?>">
    <meta property="og:description" content="<?php echo $og_description ?? $page_description ?? 'Your trusted source for phone accessories, spare parts, and professional repair services.'; ?>">
    <meta property="og:image" content="<?php echo $og_image ?? SITE_URL . '/assets/images/og-default.jpg'; ?>">
    <meta property="og:site_name" content="GURU KRIPA LAMINATION">
    <meta property="og:locale" content="en_US">
    
    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="<?php echo $canonical_url ?? SITE_URL . $_SERVER['REQUEST_URI']; ?>">
    <meta name="twitter:title" content="<?php echo $og_title ?? $page_title ?? 'GURU KRIPA LAMINATION'; ?>">
    <meta name="twitter:description" content="<?php echo $og_description ?? $page_description ?? 'Your trusted source for phone accessories, spare parts, and professional repair services.'; ?>">
    <meta name="twitter:image" content="<?php echo $og_image ?? SITE_URL . '/assets/images/og-default.jpg'; ?>">
    
    <!-- Additional SEO -->
    <meta name="geo.region" content="IN-RJ">
    <meta name="geo.placename" content="Alwar">
    <meta name="geo.position" content="27.5530;76.6346">
    <meta name="ICBM" content="27.5530, 76.6346">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet"/>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap" rel="stylesheet"/>
    <!-- MDB -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.2/mdb.min.css" rel="stylesheet"/>
    
    <style>
        :root {
            --primary-color: #1266f1;
            --secondary-color: #00b74a;
        }
        
        /* Smooth Scroll */
        html {
            scroll-behavior: smooth;
        }
        
        body {
            padding-top: 76px;
        }
        
        .navbar {
            box-shadow: 0 2px 5px rgba(0,0,0,.1);
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--primary-color) !important;
        }
        
        .nav-link {
            font-weight: 500;
            transition: color 0.3s;
            padding-left: 1rem !important;
            padding-right: 1rem !important;
        }
        
        .nav-link:hover {
            color: var(--primary-color) !important;
        }
        
        .nav-link.active {
            color: var(--primary-color) !important;
        }
        
        .navbar-nav.mx-auto .nav-item {
            margin: 0 0.5rem;
        }
        
        .cart-badge {
            position: absolute;
            top: -5px;
            right: -10px;
            background: #dc4c64;
            color: white;
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 0.7rem;
            font-weight: bold;
        }
        
        .search-form {
            max-width: 500px;
            position: relative;
        }
        
        .search-suggestions {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            border: 1px solid #ddd;
            border-top: none;
            border-radius: 0 0 4px 4px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            max-height: 500px;
            overflow-y: auto;
            z-index: 1050;
            display: none;
        }
        
        .search-suggestions.show {
            display: block;
        }
        
        .suggestion-item {
            padding: 12px 15px;
            cursor: pointer;
            border-bottom: 1px solid #f0f0f0;
            transition: background-color 0.2s;
            display: flex;
            align-items: center;
            text-decoration: none;
            color: #333;
        }
        
        .suggestion-item:hover,
        .suggestion-item.active {
            background-color: #f8f9fa;
        }
        
        .suggestion-item:last-child {
            border-bottom: none;
        }
        
        .suggestion-image {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 4px;
            margin-right: 12px;
            flex-shrink: 0;
        }
        
        .suggestion-content {
            flex: 1;
            min-width: 0;
        }
        
        .suggestion-name {
            font-weight: 500;
            margin-bottom: 2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .suggestion-category {
            font-size: 0.85rem;
            color: #666;
        }
        
        .suggestion-price {
            font-weight: 600;
            color: var(--primary-color);
            margin-left: 10px;
            flex-shrink: 0;
        }
        
        .suggestion-category-item {
            padding: 10px 15px;
            cursor: pointer;
            border-bottom: 1px solid #f0f0f0;
            transition: background-color 0.2s;
            display: flex;
            align-items: center;
            text-decoration: none;
            color: #666;
        }
        
        .suggestion-category-item:hover {
            background-color: #f8f9fa;
        }
        
        .suggestion-category-item i {
            margin-right: 10px;
            color: var(--primary-color);
        }
        
        .search-loading {
            padding: 15px;
            text-align: center;
            color: #666;
        }
        
        .btn-primary {
            background-color: var(--primary-color) !important;
        }
        
        .btn-success {
            background-color: var(--secondary-color) !important;
        }
        
        .flash-message {
            position: fixed;
            top: 80px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
            animation: slideIn 0.3s ease-out;
        }
        
        @keyframes slideIn {
            from {
                transform: translateX(400px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        /* Mobile responsive for search */
        @media (max-width: 991px) {
            .search-form {
                max-width: 100%;
                margin: 15px 0;
            }
            
            .suggestion-image {
                width: 40px;
                height: 40px;
            }
            
            .suggestion-item {
                padding: 10px;
            }
            
            .suggestion-name {
                font-size: 0.9rem;
            }
            
            .suggestion-price {
                font-size: 0.85rem;
            }
        }
        
        @media (max-width: 576px) {
            .d-flex.justify-content-between.align-items-center {
                flex-direction: column;
                align-items: flex-start !important;
            }
            
            .d-flex.justify-content-between.align-items-center > * {
                width: 100%;
                margin-bottom: 10px;
            }
            
            .form-select {
                width: 100% !important;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?php echo SITE_URL; ?>">
                <i class="fas fa-mobile-alt"></i> GURU KRIPA LAMINATION
            </a>
            
            <button class="navbar-toggler" type="button" data-mdb-toggle="collapse" data-mdb-target="#navbarNav">
                <i class="fas fa-bars"></i>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page == 'index' ? 'active' : ''; ?>" href="<?php echo SITE_URL; ?>">
                            <i class="fas fa-home"></i> Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page == 'products' ? 'active' : ''; ?>" href="<?php echo SITE_URL; ?>/products.php">
                            <i class="fas fa-th"></i> Products
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page == 'accessories' ? 'active' : ''; ?>" href="<?php echo SITE_URL; ?>/accessories.php">
                            <i class="fas fa-headphones"></i> Accessories
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page == 'spare-parts' ? 'active' : ''; ?>" href="<?php echo SITE_URL; ?>/spare-parts.php">
                            <i class="fas fa-cog"></i> Spare Parts
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page == 'book-repair' ? 'active' : ''; ?>" href="<?php echo SITE_URL; ?>/book-repair.php">
                            <i class="fas fa-tools"></i> Book a Repair
                        </a>
                    </li>
                </ul>
                
                <!-- Search Form -->
                <form class="d-flex search-form me-3" action="<?php echo SITE_URL; ?>/search.php" method="GET" id="searchForm">
                    <div class="input-group">
                        <input type="search" class="form-control" name="q" id="searchInput" placeholder="Search products..." value="<?php echo $_GET['q'] ?? ''; ?>" autocomplete="off">
                        <button class="btn btn-primary" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                    <div class="search-suggestions" id="searchSuggestions"></div>
                </form>
                
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link position-relative <?php echo $current_page == 'cart' ? 'active' : ''; ?>" href="<?php echo SITE_URL; ?>/cart.php">
                            <i class="fas fa-shopping-cart fa-lg"></i>
                            <?php if ($cart_count > 0): ?>
                                <span class="cart-badge"><?php echo $cart_count; ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    
                    <?php if (isLoggedIn()): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-mdb-toggle="dropdown">
                                <i class="fas fa-user"></i> <?php echo $_SESSION['user_name']; ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/account/dashboard.php">
                                    <i class="fas fa-tachometer-alt"></i> Dashboard
                                </a></li>
                                <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/account/orders.php">
                                    <i class="fas fa-box"></i> My Orders
                                </a></li>
                                <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/account/repairs.php">
                                    <i class="fas fa-wrench"></i> My Repairs
                                </a></li>
                                <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/account/addresses.php">
                                    <i class="fas fa-map-marker-alt"></i> Addresses
                                </a></li>
                                <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/account/profile.php">
                                    <i class="fas fa-user-edit"></i> Profile
                                </a></li>
                                <?php if (isAdmin()): ?>
                                    <li><hr class="dropdown-divider" /></li>
                                    <li><a class="dropdown-item text-primary" href="<?php echo SITE_URL; ?>/admin/">
                                        <i class="fas fa-cog"></i> Admin Panel
                                    </a></li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider" /></li>
                                <li><a class="dropdown-item text-danger" href="<?php echo SITE_URL; ?>/auth/logout.php">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo SITE_URL; ?>/auth/login.php">
                                <i class="fas fa-sign-in-alt"></i> Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-primary btn-sm" href="<?php echo SITE_URL; ?>/auth/register.php">
                                Register
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    
    <!-- Flash Messages -->
    <?php
    $flash = getFlashMessage();
    if ($flash):
        $alert_class = $flash['type'] == 'error' ? 'danger' : $flash['type'];
    ?>
        <div class="alert alert-<?php echo $alert_class; ?> alert-dismissible fade show flash-message" role="alert">
            <?php echo $flash['message']; ?>
            <button type="button" class="btn-close" data-mdb-dismiss="alert"></button>
        </div>
        <script>
            setTimeout(function() {
                var alert = document.querySelector('.flash-message');
                if (alert) {
                    alert.remove();
                }
            }, 5000);
        </script>
    <?php endif; ?>
