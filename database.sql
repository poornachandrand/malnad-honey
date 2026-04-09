-- MALNADHONEY Database Schema
-- Digital Product Selling Website

CREATE DATABASE IF NOT EXISTS MALNADHONEY;
USE MALNADHONEY;

-- Users table
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    avatar VARCHAR(255),
    status ENUM('active', 'blocked') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Admin users table
CREATE TABLE admin_users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('super_admin', 'editor', 'manager') DEFAULT 'editor',
    status ENUM('active', 'inactive') DEFAULT 'active',
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Categories table
CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    description TEXT,
    image VARCHAR(255),
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Products table
CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(200) NOT NULL,
    slug VARCHAR(200) UNIQUE NOT NULL,
    description TEXT NOT NULL,
    short_description VARCHAR(500),
    price DECIMAL(10,2) NOT NULL,
    category_id INT,
    file_path VARCHAR(255), -- Digital file path
    file_size VARCHAR(50),
    file_type VARCHAR(50),
    download_limit INT DEFAULT 5, -- Download limit per purchase
    screenshot_images JSON, -- Array of screenshot URLs
    demo_url VARCHAR(255), -- Demo URL if available
    tags VARCHAR(255),
    status ENUM('active', 'inactive', 'draft') DEFAULT 'draft',
    featured BOOLEAN DEFAULT FALSE,
    popularity_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- Cart table
CREATE TABLE cart (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_cart_item (user_id, product_id)
);

-- Orders table
CREATE TABLE orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_number VARCHAR(50) UNIQUE NOT NULL,
    user_id INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    tax_amount DECIMAL(10,2) DEFAULT 0,
    discount_amount DECIMAL(10,2) DEFAULT 0,
    coupon_code VARCHAR(50),
    payment_method ENUM('razorpay', 'stripe', 'paypal') NOT NULL,
    payment_status ENUM('pending', 'completed', 'failed', 'refunded') DEFAULT 'pending',
    transaction_id VARCHAR(255),
    order_status ENUM('pending', 'processing', 'completed', 'cancelled') DEFAULT 'pending',
    billing_name VARCHAR(100) NOT NULL,
    billing_email VARCHAR(100) NOT NULL,
    billing_phone VARCHAR(20),
    billing_address TEXT,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Order items table
CREATE TABLE order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    product_title VARCHAR(200) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    quantity INT NOT NULL,
    download_count INT DEFAULT 0,
    download_expiry TIMESTAMP NULL, -- Download expiry time
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Coupons table
CREATE TABLE coupons (
    id INT PRIMARY KEY AUTO_INCREMENT,
    code VARCHAR(50) UNIQUE NOT NULL,
    description TEXT,
    discount_type ENUM('percentage', 'fixed') NOT NULL,
    discount_value DECIMAL(10,2) NOT NULL,
    minimum_amount DECIMAL(10,2) DEFAULT 0,
    usage_limit INT,
    usage_count INT DEFAULT 0,
    start_date TIMESTAMP NULL,
    end_date TIMESTAMP NULL,
    status ENUM('active', 'inactive', 'expired') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Downloads table (Track download attempts)
CREATE TABLE downloads (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_item_id INT NOT NULL,
    user_id INT NOT NULL,
    ip_address VARCHAR(45),
    user_agent TEXT,
    download_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_item_id) REFERENCES order_items(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Support tickets table
CREATE TABLE support_tickets (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('open', 'in_progress', 'closed') DEFAULT 'open',
    priority ENUM('low', 'medium', 'high') DEFAULT 'medium',
    admin_reply TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- FAQ table
CREATE TABLE faq (
    id INT PRIMARY KEY AUTO_INCREMENT,
    question TEXT NOT NULL,
    answer TEXT NOT NULL,
    category VARCHAR(100),
    status ENUM('active', 'inactive') DEFAULT 'active',
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Settings table
CREATE TABLE settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    setting_type ENUM('text', 'number', 'boolean', 'json') DEFAULT 'text',
    description TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Payment gateway settings
CREATE TABLE payment_gateways (
    id INT PRIMARY KEY AUTO_INCREMENT,
    gateway_name ENUM('razorpay', 'stripe', 'paypal') NOT NULL,
    api_key TEXT,
    api_secret TEXT,
    webhook_secret TEXT,
    test_mode BOOLEAN DEFAULT TRUE,
    currency VARCHAR(3) DEFAULT 'USD',
    status ENUM('active', 'inactive') DEFAULT 'inactive',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert default admin user (password: admin123)
INSERT INTO admin_users (name, email, password, role) VALUES 
('Super Admin', 'admin@malnadhoney.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'super_admin');

-- Insert default categories
INSERT INTO categories (name, slug, description) VALUES 
('Honey', 'honey', 'Premium honey products and beekeeping supplies'),
('Recipes', 'recipes', 'Delicious recipes and cooking guides'),
('Images', 'images', 'Food photography and images'),
('Tools', 'tools', 'Kitchen and cooking tools');

-- Insert default settings
INSERT INTO settings (setting_key, setting_value, setting_type, description) VALUES 
('site_name', 'MALNADHONEY', 'text', 'Website name'),
('site_logo', '', 'text', 'Website logo path'),
('site_email', 'support@malnadhoney.com', 'text', 'Contact email'),
('currency', 'USD', 'text', 'Default currency'),
('tax_rate', '0', 'number', 'Tax rate in percentage'),
('enable_registration', '1', 'boolean', 'Enable user registration'),
('maintenance_mode', '0', 'boolean', 'Maintenance mode'),
('dark_mode_default', '0', 'boolean', 'Default to dark mode');

-- Insert sample products
INSERT INTO products (title, slug, description, short_description, price, category_id, status, featured) VALUES 
('Premium Honey Collection', 'premium-honey-collection', 'A collection of premium honey varieties from around the world. Perfect for honey lovers and connoisseurs.', 'Premium honey varieties from different regions', 39.99, 1, 'active', TRUE),
('Recipe E-book Bundle', 'recipe-ebook-bundle', 'Complete collection of 50+ recipes for honey-based dishes and desserts. Includes nutritional information and cooking tips.', '50+ honey recipes and cooking guide', 24.99, 2, 'active', TRUE),
('Food Photography Pack', 'food-photography-pack', 'Professional food photography pack with 100+ high-quality images of honey, dishes, and food presentations. Perfect for marketing and social media.', '100+ food photography images', 49.99, 3, 'active', FALSE),
('Organic Honey Set', 'organic-honey-set', 'Premium organic honey collection including wildflower, clover, and acacia varieties. Raw and unfiltered for maximum health benefits.', 'Organic honey varieties - raw and unfiltered', 54.99, 1, 'active', TRUE),
('Honey Varieties Guide', 'honey-varieties-guide', 'Comprehensive guide to different honey types, their origins, flavors, and best uses. Perfect for honey enthusiasts and professionals.', 'Educational honey guide', 19.99, 2, 'active', TRUE),
('Beekeeping Equipment', 'beekeeping-equipment', 'Professional beekeeping starter kit with all essential tools and equipment. Perfect for beginners and experienced beekeepers.', 'Beekeeping tools and equipment', 89.99, 4, 'active', TRUE),
('Honey Recipes Book', 'honey-recipes-book', 'Delicious recipes featuring honey as the main ingredient. From breakfast to desserts, learn how to cook with honey.', 'Honey-based recipes cookbook', 29.99, 2, 'active', TRUE),
('Royal Jelly Collection', 'royal-jelly-collection', 'Premium royal jelly collection from different bee farms. Known for its health benefits and unique flavor profile.', 'Royal jelly varieties', 34.99, 1, 'active', FALSE),
('Beeswax Products', 'beeswax-products', 'Natural beeswax products including candles, wraps, and cosmetics. Pure and chemical-free for all your needs.', 'Beeswax items and accessories', 44.99, 3, 'active', TRUE),
('Propolis Extract', 'propolis-extract', 'High-quality propolis extract in tincture and capsule form. Natural immune support and antibacterial properties.', 'Health supplements', 39.99, 2, 'active', TRUE),
('Honey Gift Box', 'honey-gift-box', 'Curated gift box with 3 premium honey varieties and honey dipper. Perfect for gifting and special occasions.', 'Gift sets and assortments', 69.99, 1, 'active', TRUE);

-- Insert sample FAQ
INSERT INTO faq (question, answer, category) VALUES 
('How do I download my purchased honey products?', 'After successful payment, you can download your products from Orders page in your dashboard. Each product has a download limit.', 'General'),
('What payment methods do you accept?', 'We accept credit/debit cards, UPI, and various digital payment methods through our secure payment gateways.', 'Payment'),
('Can I get a refund for honey products?', 'We offer a 7-day refund policy for digital products. Please contact our support team for refund requests.', 'Refunds'),
('How long do I have access to downloaded honey recipes?', 'Once downloaded, products are yours to keep. Download links typically expire after 7 days for security reasons.', 'Downloads');
