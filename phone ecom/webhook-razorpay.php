<?php
/**
 * Razorpay Webhook Handler
 * This file receives webhook notifications from Razorpay
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/razorpay-helper.php';

// Get webhook payload
$payload = file_get_contents('php://input');
$webhook_signature = $_SERVER['HTTP_X_RAZORPAY_SIGNATURE'] ?? '';

// Verify webhook signature
if (!empty(RAZORPAY_WEBHOOK_SECRET)) {
    $expected_signature = hash_hmac('sha256', $payload, RAZORPAY_WEBHOOK_SECRET);
    
    if ($webhook_signature !== $expected_signature) {
        http_response_code(400);
        exit('Invalid signature');
    }
}

// Parse webhook data
$data = json_decode($payload, true);
$event = $data['event'] ?? '';
$payment = $data['payload']['payment']['entity'] ?? [];
$order = $data['payload']['order']['entity'] ?? [];

// Log webhook for debugging
error_log('Razorpay Webhook: ' . $event . ' - ' . json_encode($data));

try {
    switch ($event) {
        case 'payment.authorized':
        case 'payment.captured':
            // Payment successful
            $payment_id = $payment['id'];
            $order_id_razorpay = $payment['order_id'];
            
            // Find order in database
            $db_order = fetchOne("
                SELECT * FROM orders 
                WHERE razorpay_order_id = ?
            ", [$order_id_razorpay]);
            
            if ($db_order) {
                executeQuery("
                    UPDATE orders 
                    SET payment_status = 'paid',
                        order_status = 'confirmed',
                        razorpay_payment_id = ?,
                        payment_method = ?,
                        updated_at = NOW()
                    WHERE id = ?
                ", [
                    $payment_id,
                    $payment['method'] ?? 'razorpay',
                    $db_order['id']
                ]);
                
                // Clear user's cart
                executeQuery("DELETE FROM cart WHERE user_id = ?", [$db_order['user_id']]);
            }
            break;
            
        case 'payment.failed':
            // Payment failed
            $payment_id = $payment['id'];
            $order_id_razorpay = $payment['order_id'];
            
            $db_order = fetchOne("
                SELECT * FROM orders 
                WHERE razorpay_order_id = ?
            ", [$order_id_razorpay]);
            
            if ($db_order) {
                executeQuery("
                    UPDATE orders 
                    SET payment_status = 'failed',
                        order_status = 'cancelled',
                        updated_at = NOW()
                    WHERE id = ?
                ", [$db_order['id']]);
            }
            break;
            
        case 'order.paid':
            // Order paid (backup event)
            $order_id_razorpay = $order['id'];
            
            $db_order = fetchOne("
                SELECT * FROM orders 
                WHERE razorpay_order_id = ?
            ", [$order_id_razorpay]);
            
            if ($db_order && $db_order['payment_status'] !== 'paid') {
                executeQuery("
                    UPDATE orders 
                    SET payment_status = 'paid',
                        order_status = 'confirmed',
                        updated_at = NOW()
                    WHERE id = ?
                ", [$db_order['id']]);
            }
            break;
    }
    
    http_response_code(200);
    echo json_encode(['status' => 'success']);
    
} catch (Exception $e) {
    error_log('Webhook Error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
