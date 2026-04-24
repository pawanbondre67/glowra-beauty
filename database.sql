CREATE DATABASE IF NOT EXISTS glowra_beauty;
USE glowra_beauty;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('customer', 'admin') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(120) UNIQUE NOT NULL
);

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NULL,
    name VARCHAR(200) NOT NULL,
    slug VARCHAR(220) UNIQUE NOT NULL,
    description TEXT NULL,
    price DECIMAL(10,2) NOT NULL,
    stock INT DEFAULT 0,
    image VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY uq_cart_user_product (user_id, product_id)
);

CREATE TABLE IF NOT EXISTS wishlist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY uq_wishlist_user_product (user_id, product_id)
);

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    name VARCHAR(100) NULL,
    address TEXT NULL,
    phone VARCHAR(20) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT IGNORE INTO categories (name, slug) VALUES
('Skincare', 'skincare'),
('Makeup', 'makeup'),
('Haircare', 'haircare'),
('Personal Care', 'personal-care');

INSERT IGNORE INTO products (category_id, name, slug, description, price, stock, image) VALUES
((SELECT id FROM categories WHERE slug = 'skincare'), 'Rose Face Cream', 'rose-face-cream', 'Hydrating rose-infused daily cream for glowing skin.', 499.00, 45, ''),
((SELECT id FROM categories WHERE slug = 'skincare'), 'Vitamin C Serum', 'vitamin-c-serum', 'Brightening serum with vitamin C and hyaluronic acid.', 699.00, 35, ''),
((SELECT id FROM categories WHERE slug = 'makeup'), 'Velvet Matte Lipstick', 'velvet-matte-lipstick', 'Long-lasting matte lipstick with smooth finish.', 299.00, 60, ''),
((SELECT id FROM categories WHERE slug = 'makeup'), 'Dewy Finish Foundation', 'dewy-finish-foundation', 'Lightweight medium coverage foundation for daily wear.', 799.00, 30, ''),
((SELECT id FROM categories WHERE slug = 'haircare'), 'Shine Control Shampoo', 'shine-control-shampoo', 'Gentle shampoo for oil balance and scalp freshness.', 399.00, 55, ''),
((SELECT id FROM categories WHERE slug = 'haircare'), 'Keratin Repair Mask', 'keratin-repair-mask', 'Weekly deep-conditioning mask for damaged hair.', 549.00, 20, ''),
((SELECT id FROM categories WHERE slug = 'personal-care'), 'Aloe Body Lotion', 'aloe-body-lotion', 'Non-sticky moisturizing lotion with aloe vera.', 349.00, 40, ''),
((SELECT id FROM categories WHERE slug = 'personal-care'), 'Sakura Hand Cream', 'sakura-hand-cream', 'Nourishing hand cream with subtle floral fragrance.', 249.00, 80, ''),
((SELECT id FROM categories WHERE slug = 'skincare'), 'Clay Detox Face Wash', 'clay-detox-face-wash', 'Purifying cleanser to remove dirt and excess oil.', 299.00, 50, ''),
((SELECT id FROM categories WHERE slug = 'makeup'), 'Precision Eyeliner', 'precision-eyeliner', 'Smudge-proof liquid liner with fine tip.', 199.00, 70, ''),
((SELECT id FROM categories WHERE slug = 'haircare'), 'Argan Hair Serum', 'argan-hair-serum', 'Frizz-control serum for smooth and shiny hair.', 450.00, 42, ''),
((SELECT id FROM categories WHERE slug = 'personal-care'), 'Charcoal Face Scrub', 'charcoal-face-scrub', 'Exfoliating scrub for weekly deep cleansing.', 320.00, 28, '');
