<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../config/config.php';
requireAdmin();

$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Admin Panel - GURU KRIPA LAMINATION'; ?></title>
    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap" rel="stylesheet"/>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.2/mdb.min.css" rel="stylesheet"/>
    
    <style>
        :root {
            --sidebar-width: 250px;
        }
        
        body {
            background-color: #f5f5f5;
        }
        
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            overflow-y: auto;
            z-index: 1000;
            transition: transform 0.3s ease-in-out;
        }
        
        .sidebar-header {
            padding: 20px;
            background: rgba(0,0,0,0.2);
        }
        
        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .sidebar-menu li a {
            display: block;
            padding: 15px 20px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .sidebar-menu li a:hover,
        .sidebar-menu li a.active {
            background: rgba(255,255,255,0.1);
            color: white;
            padding-left: 30px;
        }
        
        .sidebar-menu li a i {
            width: 25px;
            margin-right: 10px;
        }
        
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: margin-left 0.3s ease-in-out;
        }
        
        .top-navbar {
            background: white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            padding: 15px 30px;
            margin-bottom: 0;
        }
        
        .mobile-menu-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 24px;
            color: #333;
            cursor: pointer;
            padding: 5px 10px;
        }
        
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 999;
            opacity: 0;
            transition: opacity 0.3s ease-in-out;
        }
        
        .floating-add-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
            z-index: 999;
        }
        
        .flash-message {
            position: fixed;
            top: 20px;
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
        
        /* Mobile Responsive Styles */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .sidebar.active {
                transform: translateX(0);
            }
            
            .sidebar-overlay.active {
                display: block;
                opacity: 1;
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .mobile-menu-toggle {
                display: block;
            }
            
            .top-navbar {
                padding: 15px;
            }
            
            .top-navbar h5 {
                font-size: 14px;
            }
            
            .top-navbar .btn {
                font-size: 12px;
                padding: 8px 12px;
                min-height: 36px;
            }
            
            .sidebar-header h4 {
                font-size: 16px;
            }
            
            .sidebar-header small {
                font-size: 12px;
            }
            
            .container-fluid {
                padding-left: 15px;
                padding-right: 15px;
            }
            
            .card {
                margin-bottom: 15px;
            }
            
            .table-responsive {
                font-size: 14px;
            }
            
            .table-responsive table {
                min-width: 600px;
            }
            
            /* Better touch targets for table action buttons */
            .table .btn-sm {
                padding: 8px 12px;
                min-width: 40px;
                min-height: 40px;
            }
            
            .floating-add-btn {
                bottom: 20px;
                right: 20px;
                width: 50px;
                height: 50px;
            }
            
            .floating-add-btn i {
                font-size: 18px;
            }
            
            .flash-message {
                min-width: auto;
                width: calc(100% - 40px);
                left: 20px;
                right: 20px;
            }
            
            /* Hide text in top navbar buttons on very small screens */
            .top-navbar .btn span {
                display: none;
            }
            
            .top-navbar .btn i {
                margin: 0;
            }
            
            /* Dashboard cards responsive */
            .card.bg-primary,
            .card.bg-warning,
            .card.bg-success,
            .card.bg-info {
                margin-bottom: 15px;
            }
            
            .card-body .fa-3x {
                font-size: 2rem !important;
            }
            
            /* Page header adjustments */
            .d-flex.justify-content-between.align-items-center.mb-4 {
                flex-direction: column;
                align-items: flex-start !important;
            }
            
            .d-flex.justify-content-between.align-items-center.mb-4 h2 {
                margin-bottom: 15px;
            }
            
            .d-flex.justify-content-between.align-items-center.mb-4 .btn {
                width: 100%;
            }
        }
        
        @media (max-width: 576px) {
            .col-md-3 {
                margin-bottom: 15px;
            }
            
            h2 {
                font-size: 20px;
            }
            
            h3 {
                font-size: 18px;
            }
            
            .card-body {
                padding: 15px;
            }
            
            .btn {
                font-size: 14px;
            }
            
            .badge {
                font-size: 11px;
            }
            
            /* Form adjustments */
            .form-control {
                font-size: 14px;
            }
            
            .form-label {
                font-size: 13px;
            }
            
            /* Card header adjustments */
            .card-header h5 {
                font-size: 16px;
            }
            
            /* Responsive columns - stack on mobile */
            .col-lg-8,
            .col-lg-4,
            .col-md-6 {
                width: 100%;
            }
            
            /* Adjust button groups */
            .d-flex.justify-content-between {
                flex-direction: column;
                gap: 10px;
            }
            
            .d-flex.justify-content-between > * {
                width: 100%;
            }
            
            /* Make action buttons full width on mobile */
            .btn-group {
                display: flex;
                flex-wrap: wrap;
                gap: 5px;
            }
            
            .btn-group .btn {
                flex: 1 1 auto;
                min-width: 100px;
                margin-bottom: 5px;
            }
            
            /* Image thumbnails in tables */
            .table img {
                max-width: 40px !important;
                max-height: 40px !important;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h4 class="mb-0"><i class="fas fa-mobile-alt"></i> GURU KRIPA LAMINATION</h4>
            <small>Admin Panel</small>
        </div>
        
        <ul class="sidebar-menu">
            <li>
                <a href="<?php echo SITE_URL; ?>/admin/index.php" class="<?php echo $current_page == 'index' ? 'active' : ''; ?>">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="<?php echo SITE_URL; ?>/admin/products.php" class="<?php echo $current_page == 'products' || $current_page == 'add-product' || $current_page == 'edit-product' ? 'active' : ''; ?>">
                    <i class="fas fa-box"></i> Products
                </a>
            </li>
            <li>
                <a href="<?php echo SITE_URL; ?>/admin/orders.php" class="<?php echo $current_page == 'orders' || $current_page == 'order-detail' ? 'active' : ''; ?>">
                    <i class="fas fa-shopping-cart"></i> Orders
                </a>
            </li>
            <li>
                <a href="<?php echo SITE_URL; ?>/admin/repairs.php" class="<?php echo $current_page == 'repairs' ? 'active' : ''; ?>">
                    <i class="fas fa-tools"></i> Repairs
                </a>
            </li>
            <li>
                <a href="<?php echo SITE_URL; ?>/admin/users.php" class="<?php echo $current_page == 'users' ? 'active' : ''; ?>">
                    <i class="fas fa-users"></i> Users
                </a>
            </li>
            <li>
                <a href="<?php echo SITE_URL; ?>/admin/categories.php" class="<?php echo $current_page == 'categories' ? 'active' : ''; ?>">
                    <i class="fas fa-tags"></i> Categories
                </a>
            </li>
            <li>
                <a href="<?php echo SITE_URL; ?>/admin/banners.php" class="<?php echo $current_page == 'banners' ? 'active' : ''; ?>">
                    <i class="fas fa-images"></i> Banners
                </a>
            </li>
            <li>
                <a href="<?php echo SITE_URL; ?>/admin/pages.php" class="<?php echo $current_page == 'pages' ? 'active' : ''; ?>">
                    <i class="fas fa-file-alt"></i> Pages
                </a>
            </li>
            <li>
                <a href="<?php echo SITE_URL; ?>/admin/chatbot-settings.php" class="<?php echo $current_page == 'chatbot-settings' ? 'active' : ''; ?>">
                    <i class="fas fa-robot"></i> Chatbot Settings
                </a>
            </li>
            <li>
                <hr class="bg-white opacity-25">
            </li>
            <li>
                <a href="<?php echo SITE_URL; ?>">
                    <i class="fas fa-globe"></i> View Website
                </a>
            </li>
            <li>
                <a href="<?php echo SITE_URL; ?>/auth/logout.php">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </li>
        </ul>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navbar -->
        <nav class="top-navbar">
            <div class="d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <button class="mobile-menu-toggle" id="mobileMenuToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h5 class="mb-0 ms-2">Welcome, <?php echo $_SESSION['user_name']; ?></h5>
                </div>
                <div>
                    <a href="<?php echo SITE_URL; ?>/account/profile.php" class="btn btn-sm btn-outline-primary me-2">
                        <i class="fas fa-user"></i> <span>Profile</span>
                    </a>
                    <a href="<?php echo SITE_URL; ?>/auth/logout.php" class="btn btn-sm btn-outline-danger">
                        <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
                    </a>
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
