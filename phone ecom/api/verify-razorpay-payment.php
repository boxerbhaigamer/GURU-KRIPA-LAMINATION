<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/razorpay-helper.php';
requireLogin();

header('Content-Type: application/json');

try {
    // Get JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    
    $razorpay_order_id = $input['razorpay_order_id'] ?? '';
    $razorpay_payment_id = $input['razorpay_payment_id'] ?? '';
    $razorpay_signature = $input['razorpay_signature'] ?? '';
    $order_id = intval($input['order_id'] ?? 0);
    
    // Verify signature
    $is_valid = verifyRazorpaySignature(
        $razorpay_order_id,
        $razorpay_payment_id,
        $razorpay_signature
    );
    
    if ($is_valid) {
        // Get payment details
        $payment_details = getRazorpayPaymentDetails($razorpay_payment_id);
        
        // Update order
        executeQuery("
            UPDATE orders 
            SET razorpay_payment_id = ?,
                razorpay_signature = ?,
                payment_status = 'paid',
                payment_method = ?,
                order_status = 'confirmed',
                updated_at = NOW()
            WHERE id = ? AND user_id = ?
        ", [
            $razorpay_payment_id,
            $razorpay_signature,
            $payment_details['method'] ?? 'razorpay',
            $order_id,
            $_SESSION['user_id']
        ]);
        
        // Clear cart
        executeQuery("DELETE FROM cart WHERE user_id = ?", [$_SESSION['user_id']]);
        
        // Send confirmation email (optional)
        // sendOrderConfirmationEmail($order_id);
        
        echo json_encode([
            'success' => true,
            'message' => 'Payment verified successfully'
        ]);
    } else {
        // Payment verification failed
        executeQuery("
            UPDATE orders 
            SET payment_status = 'failed',
                order_status = 'cancelled'
            WHERE id = ? AND user_id = ?
        ", [$order_id, $_SESSION['user_id']]);
        
        echo json_encode([
            'success' => false,
            'error' => 'Payment verification failed'
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
