# Razorpay Payment Gateway Integration Guide

## Step 1: Get Your API Keys

1. **Login to Razorpay Dashboard**
   - Go to: https://dashboard.razorpay.com/
   - Login with your account

2. **Get API Keys**
   - Go to Settings → API Keys
   - You'll see two keys:
     - **Key ID** (starts with `rzp_test_` for test mode)
     - **Key Secret** (keep this secret!)
   
3. **Test vs Live Mode**
   - **Test Mode**: Use for development (rzp_test_...)
   - **Live Mode**: Use for production (rzp_live_...)
   - Start with Test Mode first!

## Step 2: Add API Keys to Config

Open `config/config.php` and add these lines:

```php
// Razorpay Configuration
define('RAZORPAY_KEY_ID', 'rzp_test_YOUR_KEY_ID_HERE');
define('RAZORPAY_KEY_SECRET', 'YOUR_KEY_SECRET_HERE');
define('RAZORPAY_MODE', 'test'); // 'test' or 'live'
```

**Important:** Replace with your actual keys from Razorpay dashboard!

## Step 3: Install Razorpay PHP SDK

### Option A: Using Composer (Recommended)
```bash
cd c:\xampp\htdocs\phone ecom
composer require razorpay/razorpay
```

### Option B: Manual Installation
1. Download from: https://github.com/razorpay/razorpay-php/releases
2. Extract to: `c:\xampp\htdocs\phone ecom\vendor\razorpay`

## Step 4: Database Setup

Your database already has an `orders` table. We need to add payment columns:

```sql
ALTER TABLE orders 
ADD COLUMN razorpay_order_id VARCHAR(100) AFTER id,
ADD COLUMN razorpay_payment_id VARCHAR(100) AFTER razorpay_order_id,
ADD COLUMN razorpay_signature VARCHAR(255) AFTER razorpay_payment_id,
ADD COLUMN payment_method VARCHAR(50) DEFAULT 'razorpay' AFTER payment_status;
```

## Step 5: Test Payment Flow

### Test Cards (Razorpay Test Mode)

**Success:**
- Card: 4111 1111 1111 1111
- CVV: Any 3 digits
- Expiry: Any future date

**Failure:**
- Card: 4000 0000 0000 0002

**UPI Test:**
- UPI ID: success@razorpay

## Step 6: Enable Payment Methods

In Razorpay Dashboard:
1. Go to Settings → Payment Methods
2. Enable:
   - ✅ Cards (Visa, Mastercard, RuPay)
   - ✅ UPI
   - ✅ Net Banking
   - ✅ Wallets (Paytm, PhonePe, etc.)

## Step 7: Webhook Setup (Important!)

1. Go to Settings → Webhooks
2. Add Webhook URL: `https://yourdomain.com/webhook-razorpay.php`
3. Select Events:
   - ✅ payment.authorized
   - ✅ payment.captured
   - ✅ payment.failed
   - ✅ order.paid
4. Copy the **Webhook Secret** and add to config

## Step 8: Go Live Checklist

Before switching to Live mode:

1. ✅ Test all payment methods
2. ✅ Test success and failure scenarios
3. ✅ Verify order creation
4. ✅ Test webhook notifications
5. ✅ Complete KYC on Razorpay
6. ✅ Add business details
7. ✅ Get Live API keys
8. ✅ Update config with Live keys
9. ✅ Change `RAZORPAY_MODE` to 'live'

## Security Best Practices

1. **Never expose Key Secret**
   - Keep it in config file only
   - Don't commit to Git
   - Add to .gitignore

2. **Verify Payment Signature**
   - Always verify on server-side
   - Don't trust client-side data

3. **Use HTTPS**
   - Required for live payments
   - Get SSL certificate

4. **Validate Amounts**
   - Verify amount matches order
   - Check on server before payment

## Pricing

Razorpay charges:
- **Domestic Cards**: 2% per transaction
- **International Cards**: 3% per transaction
- **UPI**: 2% per transaction
- **Net Banking**: 2% per transaction
- **Wallets**: 2% per transaction

**No setup fee, no annual fee!**

## Support

- **Documentation**: https://razorpay.com/docs/
- **Support**: support@razorpay.com
- **Phone**: 1800-102-0480 (India)

## Next Steps

1. I'll create the integration files for you
2. Add your API keys to config
3. Test with test cards
4. Go live when ready!

---

**Ready to integrate? Let me know and I'll create all the necessary files!**
