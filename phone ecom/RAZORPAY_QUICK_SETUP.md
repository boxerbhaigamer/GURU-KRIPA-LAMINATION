# Razorpay Quick Setup Guide

## 🚀 Quick Start (5 Steps)

### Step 1: Get Your API Keys (2 minutes)

1. Login to Razorpay Dashboard: https://dashboard.razorpay.com/
2. Go to **Settings** → **API Keys**
3. Click **Generate Test Keys** (or use existing)
4. Copy both:
   - **Key ID** (starts with `rzp_test_`)
   - **Key Secret** (keep secret!)

### Step 2: Add Keys to Config (1 minute)

Open: `config/config.php`

Replace these lines:
```php
define('RAZORPAY_KEY_ID', 'rzp_test_YOUR_KEY_ID_HERE');
define('RAZORPAY_KEY_SECRET', 'YOUR_KEY_SECRET_HERE');
```

With your actual keys:
```php
define('RAZORPAY_KEY_ID', 'rzp_test_1234567890abcd');  // Your Key ID
define('RAZORPAY_KEY_SECRET', 'abcdefghijklmnopqrstuvwxyz123456');  // Your Secret
```

### Step 3: Install Razorpay SDK (2 minutes)

**Option A - Using Composer (Recommended):**
```bash
cd c:\xampp\htdocs\phone ecom
composer require razorpay/razorpay
```

**Option B - Manual Download:**
1. Download: https://github.com/razorpay/razorpay-php/archive/refs/heads/master.zip
2. Extract to: `vendor/razorpay/razorpay`

### Step 4: Update Database (1 minute)

Run this SQL in phpMyAdmin:
```sql
ALTER TABLE orders 
ADD COLUMN razorpay_order_id VARCHAR(100) AFTER id,
ADD COLUMN razorpay_payment_id VARCHAR(100) AFTER razorpay_order_id,
ADD COLUMN razorpay_signature VARCHAR(255) AFTER razorpay_payment_id,
ADD COLUMN payment_method VARCHAR(50) DEFAULT 'razorpay' AFTER payment_status;
```

Or import: `migrations/add_razorpay_columns.sql`

### Step 5: Test Payment (2 minutes)

1. Go to: `http://localhost/phone%20ecom/checkout-razorpay.php`
2. Fill shipping details
3. Click "Pay" button
4. Use test card:
   - **Card Number**: 4111 1111 1111 1111
   - **CVV**: 123
   - **Expiry**: Any future date (e.g., 12/25)
   - **Name**: Test User

✅ **Done! Payment integration is working!**

---

## 📝 Files Created

✅ `config/config.php` - Razorpay config added
✅ `includes/razorpay-helper.php` - Helper functions
✅ `checkout-razorpay.php` - Checkout page
✅ `api/create-razorpay-order.php` - Create order API
✅ `api/verify-razorpay-payment.php` - Verify payment API
✅ `webhook-razorpay.php` - Webhook handler
✅ `migrations/add_razorpay_columns.sql` - Database migration

---

## 🧪 Test Cards

### Success:
- **Card**: 4111 1111 1111 1111
- **CVV**: Any 3 digits
- **Expiry**: Any future date

### Failure:
- **Card**: 4000 0000 0000 0002

### UPI (Test):
- **UPI ID**: success@razorpay

---

## 🔧 Integration Points

### Update Cart Page
Add Razorpay checkout button in `cart.php`:

```php
<a href="checkout-razorpay.php" class="btn btn-primary">
    <i class="fas fa-lock"></i> Proceed to Checkout
</a>
```

### Update Order Success Page
Create `order-success.php` to show order confirmation.

---

## 🌐 Going Live

When ready for production:

1. **Complete KYC** in Razorpay Dashboard
2. **Get Live Keys** (Settings → API Keys → Generate Live Keys)
3. **Update Config**:
   ```php
   define('RAZORPAY_KEY_ID', 'rzp_live_YOUR_LIVE_KEY');
   define('RAZORPAY_KEY_SECRET', 'YOUR_LIVE_SECRET');
   define('RAZORPAY_MODE', 'live');
   ```
4. **Setup Webhook**:
   - URL: `https://yourdomain.com/webhook-razorpay.php`
   - Events: payment.authorized, payment.captured, payment.failed
5. **Test with real card** (small amount)
6. **Go Live!** 🚀

---

## 💰 Pricing

- **Domestic Cards**: 2% per transaction
- **UPI**: 2% per transaction
- **Net Banking**: 2% per transaction
- **Wallets**: 2% per transaction
- **No setup fee!**

---

## 🆘 Troubleshooting

### "Class 'Razorpay\Api\Api' not found"
→ Install Razorpay SDK (Step 3)

### "Invalid API Key"
→ Check your keys in `config/config.php`

### Payment not updating in database
→ Check `webhook-razorpay.php` is accessible

### Test card not working
→ Make sure you're in Test Mode

---

## 📞 Support

- **Docs**: https://razorpay.com/docs/
- **Email**: support@razorpay.com
- **Phone**: 1800-102-0480

---

## ✅ Checklist

- [ ] Got API keys from Razorpay
- [ ] Added keys to config.php
- [ ] Installed Razorpay SDK
- [ ] Ran database migration
- [ ] Tested with test card
- [ ] Payment successful!

**You're all set! 🎉**
