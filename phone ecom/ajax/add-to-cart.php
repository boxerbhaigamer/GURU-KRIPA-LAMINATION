<?php
require_once __DIR__ . '/../config/config.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'not_logged_in']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$product_id = intval($_POST['product_id'] ?? 0);
$quantity = intval($_POST['quantity'] ?? 1);

if ($product_id <= 0 || $quantity <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid parameters']);
    exit;
}

// Check if product exists and has stock
$product = fetchOne("SELECT * FROM products WHERE id = ?", [$product_id]);

if (!$product) {
    echo json_encode(['success' => false, 'message' => 'Product not found']);
    exit;
}

if ($product['stock_quantity'] < $quantity) {
    echo json_encode(['success' => false, 'message' => 'Insufficient stock']);
    exit;
}

// Check if product already in cart
$existing = fetchOne(
    "SELECT * FROM cart WHERE user_id = ? AND product_id = ?",
    [$_SESSION['user_id'], $product_id]
);

if ($existing) {
    // Update quantity
    $new_quantity = $existing['quantity'] + $quantity;
    
    if ($new_quantity > $product['stock_quantity']) {
        echo json_encode(['success' => false, 'message' => 'Cannot add more than available stock']);
        exit;
    }
    
    executeQuery(
        "UPDATE cart SET quantity = ? WHERE id = ?",
        [$new_quantity, $existing['id']]
    );
} else {
    // Add new item
    executeQuery(
        "INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)",
        [$_SESSION['user_id'], $product_id, $quantity]
    );
}

$cart_count = getCartCount();

echo json_encode([
    'success' => true,
    'message' => 'Product added to cart',
    'cart_count' => $cart_count
]);
