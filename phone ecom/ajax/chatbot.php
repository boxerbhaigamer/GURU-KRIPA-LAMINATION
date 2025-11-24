<?php
require_once __DIR__ . '/../config/config.php';

header('Content-Type: application/json');

// Get the request data
$input = json_decode(file_get_contents('php://input'), true);
$userMessage = $input['message'] ?? '';

if (empty($userMessage)) {
    echo json_encode(['success' => false, 'error' => 'No message provided']);
    exit;
}

// Get chatbot response using rule-based system
$response = getChatbotResponse($userMessage);

echo json_encode([
    'success' => true,
    'response' => $response
]);

/**
 * Rule-based chatbot response system
 */
function getChatbotResponse($message) {
    $message = strtolower(trim($message));
    
    $contactEmail = defined('CONTACT_EMAIL') ? CONTACT_EMAIL : 'luckyparwani4455@gmail.com';
    $contactPhone = defined('CONTACT_PHONE') ? CONTACT_PHONE : '+91 86194 05320';
    $siteUrl = defined('SITE_URL') ? SITE_URL : '';
    
    // Greetings
    if (preg_match('/(^hi|^hello|^hey|^good morning|^good afternoon|^good evening)/i', $message)) {
        return "Hello! 👋 Welcome to GURU KRIPA LAMINATION. I'm here to help you with:\n\n• Product information\n• Order tracking\n• Repair services\n• General inquiries\n\nHow can I assist you today?";
    }
    
    // Products & Shopping
    if (preg_match('/(product|item|buy|purchase|shop|latest|new|show me)/i', $message)) {
        $response = "We offer a wide range of phone accessories and spare parts! 📱\n\n";
        
        // Try to get featured products
        if (function_exists('fetchAll')) {
            try {
                $products = fetchAll("SELECT name, price FROM products WHERE is_featured = 1 LIMIT 5");
                if ($products) {
                    $response .= "**Featured Products:**\n";
                    foreach ($products as $product) {
                        $response .= "• " . $product['name'] . " - ₹" . number_format($product['price'], 2) . "\n";
                    }
                    $response .= "\n";
                }
            } catch (Exception $e) {
                // Silently fail
            }
        }
        
        $response .= "Browse our full collection:\n";
        $response .= "• Phone cases & covers\n";
        $response .= "• Screen protectors\n";
        $response .= "• Chargers & cables\n";
        $response .= "• Headphones & earphones\n";
        $response .= "• Spare parts\n\n";
        $response .= "Visit our Products page to see everything!";
        
        return $response;
    }
    
    // Repair Services
    if (preg_match('/(repair|fix|broken|damage|screen|battery|replace)/i', $message)) {
        return "We offer professional phone repair services! 🔧\n\n**Our Services:**\n• Screen replacement\n• Battery replacement\n• Charging port repair\n• Software issues\n• Water damage repair\n• General diagnostics\n\n**How to Book:**\n1. Visit our 'Book a Repair' page\n2. Select your device and issue\n3. Choose a convenient time\n4. Get instant pricing\n\nOr contact us directly:\n📞 " . $contactPhone . "\n📧 " . $contactEmail . "\n\nWe're located at: Opp. Agarwal Dharamshala, Bus Stand Road, Alwar, Rajasthan 301001";
    }
    
    // Order Tracking
    if (preg_match('/(track|order|delivery|shipping|status|where is my)/i', $message)) {
        return "To track your order: 📦\n\n**If you have an account:**\n1. Log in to your account\n2. Go to 'My Orders'\n3. Click on your order to see tracking details\n\n**Need help?**\nContact us with your order number:\n📞 " . $contactPhone . "\n📧 " . $contactEmail . "\n\nOrder numbers look like: ORD-20241025-ABC123\n\nWe'll be happy to help you track your order!";
    }
    
    // Pricing
    if (preg_match('/(price|cost|how much|expensive|cheap)/i', $message)) {
        return "Our prices are competitive and affordable! 💰\n\n**Product Pricing:**\n• Phone cases: Starting from ₹99\n• Screen protectors: Starting from ₹149\n• Chargers: Starting from ₹199\n• Headphones: Starting from ₹299\n\n**Repair Services:**\nPricing varies by device model and issue. Visit our 'Book a Repair' page for instant quotes!\n\nFor specific pricing:\n📞 " . $contactPhone . "\n📧 " . $contactEmail;
    }
    
    // Contact & Location
    if (preg_match('/(contact|call|email|phone|address|location|where|visit)/i', $message)) {
        return "📍 **GURU KRIPA LAMINATION**\n\n**Address:**\nOpp. Agarwal Dharamshala\nBus Stand Road\nAlwar, Rajasthan 301001\n\n**Contact Us:**\n📞 Phone: " . $contactPhone . "\n📧 Email: " . $contactEmail . "\n\n**Business Hours:**\nMonday - Saturday: 10:00 AM - 8:00 PM\nSunday: 11:00 AM - 6:00 PM\n\nFeel free to visit us or give us a call!";
    }
    
    // Payment
    if (preg_match('/(payment|pay|cod|cash|card|upi|online)/i', $message)) {
        return "We accept multiple payment methods! 💳\n\n**Available Options:**\n• Cash on Delivery (COD)\n• Credit/Debit Cards\n• UPI (Google Pay, PhonePe, Paytm)\n• Net Banking\n• Digital Wallets\n\n**Secure Payments:**\nAll online transactions are 100% secure and encrypted.\n\nFor any payment issues:\n📞 " . $contactPhone . "\n📧 " . $contactEmail;
    }
    
    // Shipping & Delivery
    if (preg_match('/(ship|deliver|courier|dispatch|receive)/i', $message)) {
        return "**Shipping Information:** 🚚\n\n**Delivery Time:**\n• Local (Alwar): 1-2 days\n• Rajasthan: 2-4 days\n• All India: 4-7 days\n\n**Shipping Charges:**\n• Orders above ₹500: FREE shipping\n• Orders below ₹500: ₹50\n\n**Tracking:**\nYou'll receive tracking details via SMS and email once your order is dispatched.\n\nQuestions? Contact us:\n📞 " . $contactPhone . "\n📧 " . $contactEmail;
    }
    
    // Returns & Refunds
    if (preg_match('/(return|refund|exchange|warranty|guarantee)/i', $message)) {
        return "**Returns & Warranty:** ↩️\n\n**Return Policy:**\n• 7-day return on most products\n• Product must be unused and in original packaging\n• Defective items replaced immediately\n\n**Warranty:**\n• Manufacturer warranty on all products\n• Extended warranty available\n• Repair services: 30-day warranty\n\n**How to Return:**\n1. Contact us within 7 days\n2. Provide order number and reason\n3. We'll arrange pickup\n\nContact us:\n📞 " . $contactPhone . "\n📧 " . $contactEmail;
    }
    
    // Thanks
    if (preg_match('/(thank|thanks|appreciate)/i', $message)) {
        return "You're very welcome! 😊\n\nIs there anything else I can help you with today?\n\nFeel free to ask about:\n• Products\n• Repairs\n• Orders\n• Anything else!";
    }
    
    // Bye
    if (preg_match('/(bye|goodbye|see you|talk later)/i', $message)) {
        return "Thank you for chatting with us! 👋\n\nHave a great day! Feel free to return anytime you need assistance.\n\n📞 " . $contactPhone . "\n📧 " . $contactEmail . "\n\nHappy shopping! 🛍️";
    }
    
    // Default response
    return "I'm here to help! 🤖\n\nI can assist you with:\n\n• **Products** - Browse our phone accessories\n• **Repairs** - Book repair services\n• **Orders** - Track your orders\n• **Contact** - Get our location and contact info\n• **Pricing** - Learn about our prices\n• **Shipping** - Delivery information\n• **Returns** - Return and warranty policy\n\nWhat would you like to know more about?\n\nOr contact us directly:\n📞 " . $contactPhone . "\n📧 " . $contactEmail;
}
