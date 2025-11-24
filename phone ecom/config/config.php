<?php
// General Configuration
define('SITE_NAME', 'GURU KRIPA LAMINATION');
define('SITE_URL', 'http://localhost/phone%20ecom');
define('ADMIN_EMAIL', 'admin@gurukripalamination.com');

// Contact Information
define('CONTACT_EMAIL', 'luckyparwani4455@gmail.com');
define('CONTACT_PHONE', '+91 86194 05320');

// Gemini AI Configuration
// Get your API key from: https://makersuite.google.com/app/apikey
define('GEMINI_API_KEY', 'AIzaSyBZDnbduvOvOTfgjLzBsjnZ8zx9wz6_uzk');

// Razorpay Payment Gateway Configuration
// Get your keys from: https://dashboard.razorpay.com/app/keys
define('RAZORPAY_KEY_ID', 'rzp_test_YOUR_KEY_ID_HERE');  // Replace with your Key ID
define('RAZORPAY_KEY_SECRET', 'YOUR_KEY_SECRET_HERE');   // Replace with your Key Secret
define('RAZORPAY_MODE', 'test');  // 'test' for testing, 'live' for production
define('RAZORPAY_WEBHOOK_SECRET', ''); // Add webhook secret when you set up webhooks

// Path Configuration
define('BASE_PATH', dirname(__DIR__));
define('UPLOAD_PATH', BASE_PATH . '/uploads');
define('PRODUCT_IMAGE_PATH', UPLOAD_PATH . '/products');
define('BANNER_IMAGE_PATH', UPLOAD_PATH . '/banners');

// URL Configuration
define('UPLOAD_URL', SITE_URL . '/uploads');
define('PRODUCT_IMAGE_URL', UPLOAD_URL . '/products');
define('BANNER_IMAGE_URL', UPLOAD_URL . '/banners');

// Session Configuration
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Timezone
date_default_timezone_set('Asia/Kolkata');

// Error Reporting (Set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include database configuration
require_once __DIR__ . '/database.php';

// Helper Functions
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1;
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . SITE_URL . '/auth/login.php');
        exit;
    }
}

function requireAdmin() {
    if (!isLoggedIn()) {
        header('Location: ' . SITE_URL . '/auth/login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
        exit;
    }
    if (!isAdmin()) {
        header('Location: ' . SITE_URL . '/index.php');
        exit;
    }
}

function redirect($url) {
    header('Location: ' . $url);
    exit;
}

function setFlashMessage($message, $type = 'success') {
    $_SESSION['flash_message'] = $message;
    $_SESSION['flash_type'] = $type;
}

function getFlashMessage() {
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        $type = $_SESSION['flash_type'] ?? 'success';
        unset($_SESSION['flash_message']);
        unset($_SESSION['flash_type']);
        return ['message' => $message, 'type' => $type];
    }
    return null;
}

function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function generateSlug($string) {
    $string = strtolower($string);
    $string = preg_replace('/[^a-z0-9-]/', '-', $string);
    $string = preg_replace('/-+/', '-', $string);
    return trim($string, '-');
}

function formatPrice($price) {
    return '₹' . number_format($price, 2);
}

function getCartCount() {
    if (!isLoggedIn()) {
        return 0;
    }
    
    $sql = "SELECT SUM(quantity) as total FROM cart WHERE user_id = ?";
    $result = fetchOne($sql, [$_SESSION['user_id']]);
    return $result['total'] ?? 0;
}

function generateOrderNumber() {
    return 'ORD-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
}

function generateRepairNumber() {
    return 'REP-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
}

// Create upload directories if they don't exist
if (!file_exists(PRODUCT_IMAGE_PATH)) {
    mkdir(PRODUCT_IMAGE_PATH, 0777, true);
}
if (!file_exists(BANNER_IMAGE_PATH)) {
    mkdir(BANNER_IMAGE_PATH, 0777, true);
}
