# PhoneStore - E-Commerce Platform

A comprehensive phone accessories and repair services e-commerce platform built with PHP, MySQL, and MDBootstrap.

## Features

### User Panel
- **Authentication**
  - User registration and login
  - Password reset functionality
  - Social login (Google) integration ready
  
- **Product Catalog**
  - Browse accessories and spare parts
  - Advanced search and filtering
  - Product detail pages with image galleries
  - Customer reviews and ratings
  - Related products suggestions
  
- **Shopping Experience**
  - Add to cart functionality
  - Cart management (update quantities, remove items)
  - Secure checkout process
  - Multiple payment methods support
  - Order tracking
  
- **Repair Services**
  - Book repair requests
  - Track repair status
  - Mail-in repair process
  
- **User Account**
  - Dashboard with order history
  - Manage multiple addresses
  - Track repairs
  - Profile management

### Admin Panel
- **Dashboard**
  - Sales statistics
  - Order overview
  - Low stock alerts
  
- **Product Management**
  - Add/Edit/Delete products
  - Multiple image upload
  - Stock management
  - Category assignment
  
- **Order Management**
  - View all orders
  - Update order status
  - Filter by status
  
- **Repair Management**
  - View repair requests
  - Update repair status
  - Add admin notes
  
- **User Management**
  - View registered users
  - User details and order history
  
- **Content Management**
  - Manage promotional banners
  - Edit static pages (About, FAQ, etc.)

## Installation

### Prerequisites
- XAMPP (or any PHP development environment)
- PHP 7.4 or higher
- MySQL 5.7 or higher

### Setup Instructions

1. **Clone/Download the project**
   - Place the project folder in `C:\xampp\htdocs\phone ecom`

2. **Database Setup**
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Create a new database or import the SQL file:
     - Click on "Import" tab
     - Choose `database.sql` file
     - Click "Go"
   - The database will be created with sample data

3. **Configuration**
   - Open `config/config.php`
   - Update the following if needed:
     ```php
     define('SITE_URL', 'http://localhost/phone%20ecom');
     ```
   - Database credentials are in `config/database.php` (default XAMPP settings)

4. **File Permissions**
   - Ensure the `uploads` folder has write permissions
   - The system will auto-create subdirectories

5. **Access the Application**
   - User Panel: http://localhost/phone%20ecom
   - Admin Panel: http://localhost/phone%20ecom/admin
   
### Default Admin Credentials
- **Email:** admin@phonestore.com
- **Password:** admin123

**IMPORTANT:** Change the admin password immediately after first login!

## Project Structure

```
phone ecom/
├── admin/                  # Admin panel files
│   ├── index.php          # Admin dashboard
│   ├── products.php       # Product management
│   ├── orders.php         # Order management
│   ├── repairs.php        # Repair management
│   └── ...
├── auth/                  # Authentication files
│   ├── login.php
│   ├── register.php
│   ├── forgot-password.php
│   └── reset-password.php
├── account/               # User account pages
│   ├── dashboard.php
│   ├── orders.php
│   ├── repairs.php
│   ├── addresses.php
│   └── profile.php
├── ajax/                  # AJAX handlers
│   ├── add-to-cart.php
│   └── ...
├── config/                # Configuration files
│   ├── config.php
│   └── database.php
├── includes/              # Reusable components
│   ├── header.php
│   ├── footer.php
│   └── product-card.php
├── uploads/               # Uploaded files
│   ├── products/
│   └── banners/
├── index.php              # Homepage
├── products.php           # Product listing
├── product-detail.php     # Product details
├── cart.php               # Shopping cart
├── checkout.php           # Checkout process
├── book-repair.php        # Repair booking
└── database.sql           # Database schema
```

## Database Schema

### Main Tables
- `users` - User accounts (customers and admins)
- `products` - Product catalog
- `product_images` - Product image gallery
- `product_reviews` - Customer reviews
- `categories` - Product categories
- `phone_models` - Compatible phone models
- `orders` - Customer orders
- `order_items` - Order line items
- `cart` - Shopping cart items
- `repair_requests` - Repair service requests
- `addresses` - User shipping addresses
- `banners` - Homepage promotional banners
- `static_pages` - CMS pages

## Key Features Implementation

### Search & Filtering
- Global product search
- Filter by category
- Filter by phone model
- Price range filtering
- Sort by price, name, newest

### Shopping Cart
- Session-based for guests
- Database-stored for logged-in users
- Real-time cart count updates
- Quantity management
- Stock validation

### Checkout Process
1. Cart review
2. Shipping address selection
3. Shipping method selection
4. Payment method selection
5. Order confirmation

### Repair Booking
1. Customer fills repair form
2. Admin reviews request
3. Customer ships device
4. Admin updates repair status
5. Device shipped back to customer

## Security Features
- Password hashing (bcrypt)
- SQL injection prevention (prepared statements)
- XSS protection (input sanitization)
- CSRF protection ready
- Session management
- Admin role verification

## Customization

### Adding New Categories
1. Go to Admin Panel > Categories
2. Add category name and slug
3. Categories appear automatically in navigation

### Adding Products
1. Go to Admin Panel > Products
2. Click "Add Product"
3. Fill in details and upload images
4. Assign category and phone model (if applicable)

### Managing Banners
1. Go to Admin Panel > Banners
2. Upload banner image
3. Set display order and link URL
4. Activate/deactivate as needed

### Editing Static Pages
1. Go to Admin Panel > Pages
2. Select page to edit
3. Update content using HTML editor
4. Save changes

## Payment Gateway Integration

The platform is ready for payment gateway integration. To add payment processing:

1. **Razorpay Integration** (Recommended for India)
   - Sign up at https://razorpay.com
   - Get API keys
   - Add Razorpay SDK to checkout
   - Update `checkout.php` with payment processing

2. **Stripe Integration**
   - Sign up at https://stripe.com
   - Get API keys
   - Add Stripe SDK
   - Update payment processing logic

## Email Configuration

For password reset and order notifications:

1. Configure SMTP in `config/config.php`
2. Use PHPMailer or similar library
3. Update email templates in respective files

## Future Enhancements

- [ ] Wishlist functionality
- [ ] Product comparison
- [ ] Advanced analytics dashboard
- [ ] Inventory alerts
- [ ] Discount coupons
- [ ] Multi-currency support
- [ ] Live chat support
- [ ] Mobile app API

## Support

For issues or questions:
- Email: support@phonestore.com
- Phone: +91 1234567890

## License

This project is proprietary software. All rights reserved.

## Credits

- **Framework:** PHP 8.x
- **UI Library:** MDBootstrap 6.4.2
- **Icons:** Font Awesome 6.0
- **Database:** MySQL 8.0

---

**Version:** 1.0.0  
**Last Updated:** October 2024
