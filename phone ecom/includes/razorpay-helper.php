<?php
/**
 * Razorpay Helper Functions
 * Handles payment gateway integration
 */

// Load Razorpay SDK
require_once BASE_PATH . '/vendor/autoload.php';

use Razorpay\Api\Api;

/**
 * Get Razorpay API instance
 */
function getRazorpayApi() {
    return new Api(RAZORPAY_KEY_ID, RAZORPAY_KEY_SECRET);
}

/**
 * Create Razorpay Order
 * @param float $amount Amount in INR
 * @param string $order_number Your order number
 * @param array $notes Additional notes
 * @return array Order details
 */
function createRazorpayOrder($amount, $order_number, $notes = []) {
    try {
        $api = getRazorpayApi();
        
        // Amount should be in paise (multiply by 100)
        $amount_in_paise = $amount * 100;
        
        $orderData = [
            'receipt'         => $order_number,
            'amount'          => $amount_in_paise,
            'currency'        => 'INR',
            'payment_capture' => 1, // Auto capture
            'notes'           => $notes
        ];
        
        $razorpayOrder = $api->order->create($orderData);
        
        return [
            'success' => true,
            'order_id' => $razorpayOrder['id'],
            'amount' => $razorpayOrder['amount'],
            'currency' => $razorpayOrder['currency'],
            'status' => $razorpayOrder['status']
        ];
        
    } catch (Exception $e) {
        return [
            'success' => false,
            'error' => $e->getMessage()
        ];
    }
}

/**
 * Verify Razorpay Payment Signature
 * @param string $razorpay_order_id
 * @param string $razorpay_payment_id
 * @param string $razorpay_signature
 * @return bool
 */
function verifyRazorpaySignature($razorpay_order_id, $razorpay_payment_id, $razorpay_signature) {
    try {
        $api = getRazorpayApi();
        
        $attributes = [
            'razorpay_order_id' => $razorpay_order_id,
            'razorpay_payment_id' => $razorpay_payment_id,
            'razorpay_signature' => $razorpay_signature
        ];
        
        $api->utility->verifyPaymentSignature($attributes);
        return true;
        
    } catch (Exception $e) {
        error_log('Razorpay Signature Verification Failed: ' . $e->getMessage());
        return false;
    }
}

/**
 * Get Payment Details
 * @param string $payment_id
 * @return array|null
 */
function getRazorpayPaymentDetails($payment_id) {
    try {
        $api = getRazorpayApi();
        $payment = $api->payment->fetch($payment_id);
        
        return [
            'id' => $payment->id,
            'amount' => $payment->amount / 100, // Convert paise to INR
            'currency' => $payment->currency,
            'status' => $payment->status,
            'method' => $payment->method,
            'email' => $payment->email ?? '',
            'contact' => $payment->contact ?? '',
            'created_at' => date('Y-m-d H:i:s', $payment->created_at)
        ];
        
    } catch (Exception $e) {
        error_log('Error fetching payment details: ' . $e->getMessage());
        return null;
    }
}

/**
 * Refund Payment
 * @param string $payment_id
 * @param float $amount Amount to refund (optional, full refund if not specified)
 * @return array
 */
function refundRazorpayPayment($payment_id, $amount = null) {
    try {
        $api = getRazorpayApi();
        
        $refundData = [];
        if ($amount !== null) {
            $refundData['amount'] = $amount * 100; // Convert to paise
        }
        
        $refund = $api->payment->fetch($payment_id)->refund($refundData);
        
        return [
            'success' => true,
            'refund_id' => $refund->id,
            'amount' => $refund->amount / 100,
            'status' => $refund->status
        ];
        
    } catch (Exception $e) {
        return [
            'success' => false,
            'error' => $e->getMessage()
        ];
    }
}

/**
 * Format amount for Razorpay (convert to paise)
 * @param float $amount
 * @return int
 */
function formatAmountForRazorpay($amount) {
    return (int)($amount * 100);
}

/**
 * Format amount from Razorpay (convert from paise to INR)
 * @param int $amount_in_paise
 * @return float
 */
function formatAmountFromRazorpay($amount_in_paise) {
    return $amount_in_paise / 100;
}
