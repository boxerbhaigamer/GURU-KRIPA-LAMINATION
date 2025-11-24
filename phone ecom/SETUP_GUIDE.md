# PhoneStore - Complete Setup Guide

## Quick Start (5 Minutes)

### Step 1: Database Setup
1. Open **phpMyAdmin** (http://localhost/phpmyadmin)
2. Click **"Import"** tab
3. Choose file: `database.sql`
4. Click **"Go"**
5. Database `phone_ecommerce` will be created with sample data

### Step 2: Access the Application
- **User Website**: http://localhost/phone%20ecom
- **Admin Panel**: http://localhost/phone%20ecom/admin

### Step 3: Login Credentials

**Admin Account:**
- Email: `admin@phonestore.com`
- Password: `admin123`

**Test User Account (Create your own):**
- Go to: http://localhost/phone%20ecom/auth/register.php
- Register a new account

---

## Detailed Configuration

### Database Configuration
File: `config/database.php`

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'phone_ecommerce');
```

### Site Configuration
File: `config/config.php`

```php
define('SITE_URL', 'http://localhost/phone%20ecom');
```

**Important:** If you place the project in a different folder, update `SITE_URL` accordingly.

---

## Features Checklist

### ✅ User Panel Features
- [x] User Registration & Login
- [x] Password Reset Flow
- [x] Product Browsing with Filters
- [x] Search Functionality
- [x] Product Detail Pages
- [x] Shopping Cart
- [x] Checkout Process
- [x] Order Tracking
- [x] Repair Booking
- [x] Repair Status Tracking
- [x] User Dashboard
- [x] Address Management
- [x] Profile Management
- [x] Product Reviews

### ✅ Admin Panel Features
- [x] Admin Dashboard with Statistics
- [x] Product Management (Add/Edit/Delete)
- [x] Order Management
- [x] Order Status Updates
- [x] Repair Request Management
- [x] User Management
- [x] Category Management (via database)
- [x] Multi-image Upload

---

## Testing the Application

### 1. Test User Registration
1. Go to: http://localhost/phone%20ecom/auth/register.php
2. Fill in the form
3. Click "Register"
4. Login with your credentials

### 2. Test Product Browsing
1. Visit homepage
2. Click "Products" in navigation
3. Try filters (category, price range)
4. Click on a product to view details

### 3. Test Shopping Cart
1. Add products to cart
2. Go to cart page
3. Update quantities
4. Proceed to checkout

### 4. Test Checkout
1. Add address in "My Addresses"
2. Go to cart and checkout
3. Select address and payment method
4. Place order

### 5. Test Repair Booking
1. Click "Book a Repair"
2. Fill in the form
3. Submit request
4. Check "My Repairs" to track status

### 6. Test Admin Panel
1. Login as admin
2. View dashboard statistics
3. Add a new product with images
4. Update order status
5. Manage repair requests

---

## Adding Sample Products

### Method 1: Via Admin Panel
1. Login to admin panel
2. Go to "Products" → "Add Product"
3. Fill in product details
4. Upload images
5. Save

### Method 2: Via SQL
Run this in phpMyAdmin:

```sql
INSERT INTO products (name, slug, description, price, stock_quantity, category_id, is_featured) 
VALUES 
('iPhone 15 Pro Case', 'iphone-15-pro-case', 'Premium protective case', 999.00, 50, 1, 1),
('Fast Charger 20W', 'fast-charger-20w', 'Quick charging adapter', 1499.00, 100, 2, 1);
```

---

## File Upload Configuration

### Product Images
- Location: `uploads/products/`
- Supported formats: JPG, PNG, GIF, WEBP
- Recommended size: 800x800px
- Max file size: 5MB (configurable in php.ini)

### Banner Images
- Location: `uploads/banners/`
- Recommended size: 1920x600px

---

## Common Issues & Solutions

### Issue 1: Images not uploading
**Solution:**
1. Check folder permissions: `uploads/` should be writable
2. Increase upload size in `php.ini`:
   ```
   upload_max_filesize = 10M
   post_max_size = 10M
   ```

### Issue 2: Database connection error
**Solution:**
1. Verify XAMPP MySQL is running
2. Check credentials in `config/database.php`
3. Ensure database exists

### Issue 3: Session errors
**Solution:**
1. Clear browser cookies
2. Restart XAMPP
3. Check PHP session configuration

### Issue 4: CSS/JS not loading
**Solution:**
1. Check `SITE_URL` in `config/config.php`
2. Verify MDBootstrap CDN links in header
3. Clear browser cache

---

## Security Recommendations

### For Production Deployment

1. **Change Admin Password**
   ```sql
   UPDATE users SET password = '$2y$10$NEW_HASH' WHERE email = 'admin@phonestore.com';
   ```

2. **Update Site URL**
   - Change `SITE_URL` to your domain
   - Enable HTTPS redirect in `.htaccess`

3. **Secure Database**
   - Use strong database password
   - Restrict database user permissions

4. **Hide Error Messages**
   ```php
   // In config/config.php
   error_reporting(0);
   ini_set('display_errors', 0);
   ```

5. **Enable HTTPS**
   - Get SSL certificate
   - Uncomment HTTPS redirect in `.htaccess`

---

## Payment Gateway Integration

### Razorpay Setup (Recommended for India)

1. Sign up at https://razorpay.com
2. Get API keys from dashboard
3. Add to `config/config.php`:
   ```php
   define('RAZORPAY_KEY_ID', 'your_key_id');
   define('RAZORPAY_KEY_SECRET', 'your_key_secret');
   ```
4. Update `checkout.php` with Razorpay integration

### Stripe Setup

1. Sign up at https://stripe.com
2. Get API keys
3. Install Stripe PHP SDK
4. Update checkout process

---

## Email Configuration

### For Password Reset & Order Notifications

1. Install PHPMailer:
   ```bash
   composer require phpmailer/phpmailer
   ```

2. Configure SMTP in `config/config.php`:
   ```php
   define('SMTP_HOST', 'smtp.gmail.com');
   define('SMTP_PORT', 587);
   define('SMTP_USER', 'your-email@gmail.com');
   define('SMTP_PASS', 'your-app-password');
   ```

3. Update email functions in respective files

---

## Backup & Maintenance

### Database Backup
1. Go to phpMyAdmin
2. Select `phone_ecommerce` database
3. Click "Export"
4. Choose "Quick" export
5. Download SQL file

### File Backup
- Backup entire project folder
- Especially `uploads/` directory

### Regular Maintenance
- Clear old password reset tokens
- Archive old orders
- Optimize database tables
- Update product stock

---

## Support & Documentation

### File Structure
```
phone ecom/
├── admin/              # Admin panel
├── account/            # User account pages
├── auth/               # Authentication
├── ajax/               # AJAX handlers
├── config/             # Configuration
├── includes/           # Reusable components
├── uploads/            # Uploaded files
├── assets/             # Static assets
├── index.php           # Homepage
├── products.php        # Product listing
├── cart.php            # Shopping cart
├── checkout.php        # Checkout
└── database.sql        # Database schema
```

### Key Files
- `config/config.php` - Main configuration
- `config/database.php` - Database functions
- `includes/header.php` - Site header
- `includes/footer.php` - Site footer
- `includes/product-card.php` - Product display component

---

## Next Steps

1. ✅ Complete database setup
2. ✅ Login to admin panel
3. ✅ Add products with images
4. ✅ Test user registration
5. ✅ Test complete purchase flow
6. ✅ Test repair booking
7. ⬜ Configure payment gateway
8. ⬜ Setup email notifications
9. ⬜ Customize design/branding
10. ⬜ Deploy to production

---

## Contact & Support

For issues or questions:
- Check this guide first
- Review README.md
- Check code comments
- Test with default data

**Version:** 1.0.0  
**Last Updated:** October 2024
