# MALNADHONEY - Digital Product Selling Website

A comprehensive food product marketplace built with PHP, MySQL, and modern responsive design. Features include user authentication, product management, shopping cart, secure downloads, admin dashboard, and more.

## 🚀 Features

### User Side
- **Authentication**: User registration, login, password reset
- **Product Browsing**: Search, filter, and categorize honey products
- **Product Details**: Detailed product pages with screenshots and demos
- **Shopping Cart**: Add to cart, quantity management
- **Checkout**: Secure payment processing with multiple gateways
- **Order Management**: View order history and download purchased products
- **User Dashboard**: Profile management, order tracking, downloads
- **Responsive Design**: Mobile-first design with dark/light mode support

### Admin Side
- **Dashboard**: Comprehensive statistics and overview
- **Product Management**: Add, edit, delete products with file uploads
- **Order Management**: View and manage all orders
- **User Management: Manage registered users
- **Coupon System**: Create and manage discount codes
- **Support System**: Handle customer support tickets
- **Reports & Analytics**: Sales reports and insights
- **Settings**: Configure payment gateways, taxes, and site settings

## 📋 Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- PHP Extensions: PDO, PDO_MySQL, JSON, GD, cURL, mbstring

## 🛠️ Installation

### 1. Database Setup

1. Create a MySQL database named `MALNADHONEY`
2. Import the database schema from `database.sql`

```sql
mysql -u username -p MALNADHONEY < database.sql
```

### 2. Configuration

1. Copy and configure the database settings in `config/config.php`:

```php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'MALNADHONEY');
define('DB_USER', 'your_db_username');
define('DB_PASS', 'your_db_password');
```

2. Update site settings in the database or through admin panel:

```php
// Site Configuration
define('SITE_NAME', 'MALNADHONEY');
define('SITE_URL', 'http://localhost/YBT_DIGITAL/');
define('SITE_EMAIL', 'support@malnadhoney.com');
```

### 3. File Permissions

Set appropriate permissions for uploads directory:

```bash
chmod 755 uploads/
chmod 755 uploads/products/
chmod 755 uploads/avatars/
```

### 4. Web Server Configuration

#### Apache (.htaccess)

```apache
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php [QSA,L]
```

#### Nginx

```nginx
location / {
    try_files $uri $uri/ /index.php?$query_string;
}
```

## 🎯 Quick Start

1. **Access the website**: Open `http://localhost/YBT_DIGITAL/` in your browser
2. **Admin Access**: Go to `http://localhost/YBT_DIGITAL/admin/`
   - Default admin email: `admin@malnadhoney.com`
   - Default password: `admin123`
3. **Create Products**: Add your honey products through the admin panel
4. **Configure Payment**: Set up payment gateway credentials in admin settings

## 📁 Directory Structure

```
YBT_DIGITAL/
├── admin/                  # Admin panel files
│   ├── dashboard.php       # Admin dashboard
│   ├── login.php          # Admin login
│   ├── products.php        # Product management
│   ├── orders.php          # Order management
│   └── users.php           # User management
├── api/                    # API endpoints
│   ├── cart.php            # Cart operations
│   ├── download.php        # Download management
│   └── download-file.php   # File downloads
├── assets/                 # Static assets
│   ├── css/
│   │   └── style.css       # Main stylesheet
│   ├── js/
│   └── images/
├── config/                 # Configuration files
│   ├── config.php          # Main configuration
│   ├── database.php        # Database connection
│   └── functions.php       # Helper functions
├── includes/               # Include files
│   ├── header.php          # Site header
│   ├── footer.php          # Site footer
│   ├── admin_header.php    # Admin header
│   └── admin_footer.php    # Admin footer
├── uploads/                # User uploads
│   ├── products/           # Product files
│   └── avatars/            # User avatars
├── database.sql            # Database schema
├── index.php               # Homepage
├── login.php               # User login
├── register.php            # User registration
├── dashboard.php           # User dashboard
├── products.php            # Product listing
├── product.php             # Product details
├── cart.php                # Shopping cart
├── checkout.php            # Checkout process
├── faq.php                 # FAQ page
├── contact.php             # Contact page
└── README.md               # This file
```

## 🔧 Configuration Options

### Payment Gateways

Configure payment gateways in the admin panel under Settings > Payment Gateways:

- **Razorpay**: For Indian payments (cards, UPI, net banking)
- **Stripe**: For international card payments
- **PayPal**: For PayPal account payments

### Email Configuration

Update email settings in `config/config.php`:

```php
// For basic PHP mail
define('SMTP_HOST', '');
define('SMTP_USER', '');
define('SMTP_PASS', '');
define('SMTP_PORT', 587);
```

### File Upload Settings

Configure upload limits and allowed file types:

```php
define('MAX_FILE_SIZE', 50 * 1024 * 1024); // 50MB
define('ALLOWED_FILE_TYPES', ['pdf', 'zip', 'rar', 'doc', 'docx']);
```

## 🎨 Customization

### Theming

The theme uses CSS variables for easy customization:

```css
:root {
  --primary-color: #6366f1;
  --secondary-color: #8b5cf6;
  --success-color: #10b981;
  --danger-color: #ef4444;
  /* ... more variables */
}
```

### Logo and Branding

1. Replace logo in `assets/images/`
2. Update site name in database settings
3. Customize colors in CSS variables

## 📊 Features in Detail

### User Features
- **Secure Authentication**: Password hashing, session management
- **Product Discovery**: Advanced search and filtering
- **Instant Downloads**: Secure file delivery with download limits
- **Order Tracking**: Complete order history and status updates
- **Responsive Design**: Works perfectly on all devices

### Admin Features
- **Product Management**: Bulk operations, file uploads, categorization
- **Order Processing**: Manual order status updates, refund management
- **User Management**: Block/unblock users, view purchase history
- **Analytics**: Sales reports, product performance metrics
- **Support System**: Ticket management and customer communication

## 🔒 Security Features

- **Password Hashing**: Using PHP's built-in password functions
- **SQL Injection Protection**: Prepared statements throughout
- **XSS Protection**: Input sanitization and output escaping
- **CSRF Protection**: Token-based form protection
- **Secure Downloads**: Protected file paths with access control
- **Session Security**: Secure session configuration

## 📱 Mobile Features

- **Mobile-First Design**: Optimized for mobile devices
- **Touch-Friendly UI**: Large buttons and touch targets
- **Bottom Navigation**: Native app-like navigation on mobile
- **Responsive Layouts**: Adaptive layouts for all screen sizes
- **Dark Mode Support**: System dark mode detection and manual toggle

## 🚀 Performance Optimization

- **Database Indexing**: Optimized database queries
- **Image Optimization**: Responsive images and lazy loading
- **CSS Optimization**: Efficient CSS with minimal redundancy
- **Caching**: Browser caching headers
- **Minification**: Production-ready minified assets

## 🤝 Support

For support and questions:

1. Check the FAQ section on the website
2. Create a support ticket through the admin panel
3. Email: support@ybt.digital

## 📄 License

This project is licensed under the MIT License. See LICENSE file for details.

## 🔄 Updates

Version 1.0.0 includes:
- Complete user authentication system
- Product management and catalog
- Shopping cart and checkout
- Admin dashboard
- Download management
- Support ticket system

Future updates planned:
- Multi-language support
- Advanced reporting
- API integrations
- Mobile app
- Affiliate system

## 🐛 Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Check database credentials in config.php
   - Ensure MySQL server is running
   - Verify database exists

2. **Upload Issues**
   - Check directory permissions
   - Verify PHP upload limits
   - Ensure file type is allowed

3. **Email Not Sending**
   - Check mail server configuration
   - Verify email settings in config
   - Check spam folder

4. **Download Not Working**
   - Check file permissions
   - Verify upload directory exists
   - Check download expiry settings

### Debug Mode

Enable debug mode by setting in config.php:

```php
ini_set('display_errors', 1);
error_reporting(E_ALL);
```

Remember to disable debug mode in production!

---

**Built with ❤️ for digital entrepreneurs**
