<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/razorpay-helper.php';
requireLogin();

header('Content-Type: application/json');

try {
    // Get cart items
    $cart_items = fetchAll("
        SELECT c.*, p.name, p.price
        FROM cart c
        JOIN products p ON c.product_id = p.id
        WHERE c.user_id = ?
    ", [$_SESSION['user_id']]);
    
    if (empty($cart_items)) {
        echo json_encode(['success' => false, 'error' => 'Cart is empty']);
        exit;
    }
    
    // Calculate total
    $subtotal = 0;
    foreach ($cart_items as $item) {
        $subtotal += $item['price'] * $item['quantity'];
    }
    
    $shipping = 50;
    $total = $subtotal + $shipping;
    
    // Generate order number
    $order_number = generateOrderNumber();
    
    // Get shipping details from POST
    $full_name = sanitizeInput($_POST['full_name']);
    $phone = sanitizeInput($_POST['phone']);
    $email = sanitizeInput($_POST['email']);
    $address = sanitizeInput($_POST['address']);
    $city = sanitizeInput($_POST['city']);
    $pincode = sanitizeInput($_POST['pincode']);
    $state = sanitizeInput($_POST['state']);
    
    $shipping_address = "$address, $city, $state - $pincode";
    
    // Create order in database
    executeQuery("
        INSERT INTO orders (
            user_id, order_number, total_amount, 
            shipping_address, payment_status, order_status
        ) VALUES (?, ?, ?, ?, 'pending', 'pending')
    ", [
        $_SESSION['user_id'],
        $order_number,
        $total,
        $shipping_address
    ]);
    
    $order_id = getDBConnection()->insert_id;
    
    // Insert order items
    foreach ($cart_items as $item) {
        executeQuery("
            INSERT INTO order_items (order_id, product_id, quantity, price)
            VALUES (?, ?, ?, ?)
        ", [
            $order_id,
            $item['product_id'],
            $item['quantity'],
            $item['price']
        ]);
    }
    
    // Create Razorpay order
    $razorpay_order = createRazorpayOrder($total, $order_number, [
        'order_id' => $order_id,
        'customer_name' => $full_name,
        'customer_email' => $email
    ]);
    
    if ($razorpay_order['success']) {
        // Update order with Razorpay order ID
        executeQuery("
            UPDATE orders 
            SET razorpay_order_id = ?
            WHERE id = ?
        ", [$razorpay_order['order_id'], $order_id]);
        
        echo json_encode([
            'success' => true,
            'order_id' => $order_id,
            'razorpay_order_id' => $razorpay_order['order_id'],
            'amount' => $razorpay_order['amount'],
            'currency' => $razorpay_order['currency']
        ]);
    } else {
        // Delete order if Razorpay order creation failed
        executeQuery("DELETE FROM orders WHERE id = ?", [$order_id]);
        
        echo json_encode([
            'success' => false,
            'error' => $razorpay_order['error']
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
