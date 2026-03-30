-- =============================================
-- E-Commerce Store Database Schema
-- =============================================
CREATE DATABASE IF NOT EXISTS ecommerce_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ecommerce_store;

-- Categories Table
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    icon VARCHAR(50) DEFAULT '📦',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Products Table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    old_price DECIMAL(10,2) DEFAULT NULL,
    image_url VARCHAR(500) NOT NULL,
    category_id INT,
    featured TINYINT(1) DEFAULT 0,
    rating DECIMAL(2,1) DEFAULT 4.0,
    stock INT DEFAULT 50,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Orders Table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(255) NOT NULL,
    customer_email VARCHAR(255) NOT NULL,
    customer_phone VARCHAR(50),
    address TEXT,
    total DECIMAL(10,2) NOT NULL,
    status ENUM('pending','processing','shipped','delivered') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Order Items Table
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =============================================
-- Seed Data
-- =============================================

INSERT INTO categories (name, icon) VALUES
('Smartphones', '📱'),
('Laptops', '💻'),
('Headphones', '🎧'),
('Smartwatches', '⌚'),
('Tablets', '📟'),
('Accessories', '🎒');

INSERT INTO products (name, description, price, old_price, image_url, category_id, featured, rating, stock) VALUES
-- Smartphones
('iPhone 16 Pro Max', 'The most advanced iPhone ever with A18 Pro chip, 48MP camera system, and titanium design. Experience the future of mobile technology.', 1199.99, 1299.99, 'https://images.unsplash.com/photo-1695048133142-1a20484d2569?w=600&h=600&fit=crop', 1, 1, 4.9, 25),
('Samsung Galaxy S25 Ultra', 'Unleash your creativity with the Galaxy S25 Ultra. Featuring a 200MP camera, S Pen, and the powerful Snapdragon 8 Gen 4.', 1099.99, 1199.99, 'https://images.unsplash.com/photo-1610945265064-0e34e5519bbf?w=600&h=600&fit=crop', 1, 1, 4.8, 30),
('Google Pixel 9 Pro', 'Pure Android experience with the best AI-powered camera. Magic Eraser, Photo Unblur, and seven years of updates.', 899.99, 999.99, 'https://images.unsplash.com/photo-1598327105666-5b89351aff97?w=600&h=600&fit=crop', 1, 0, 4.7, 40),
('OnePlus 13', 'Speed meets elegance. The OnePlus 13 delivers flagship performance with Snapdragon 8 Gen 4 and 100W SUPERVOOC charging.', 749.99, NULL, 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=600&h=600&fit=crop', 1, 0, 4.5, 55),

-- Laptops
('MacBook Pro 16" M4 Max', 'The most powerful MacBook Pro ever. M4 Max chip, up to 128GB unified memory, and a stunning Liquid Retina XDR display.', 2499.99, 2799.99, 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=600&h=600&fit=crop', 2, 1, 4.9, 15),
('Dell XPS 15', 'InfinityEdge display meets incredible power. 13th Gen Intel Core i9, NVIDIA GeForce RTX 4070, 32GB RAM.', 1899.99, 2099.99, 'https://images.unsplash.com/photo-1593642632559-0c6d3fc62b89?w=600&h=600&fit=crop', 2, 1, 4.7, 20),
('ASUS ROG Zephyrus G16', 'Gaming without compromise. RTX 4090, Intel Core i9, 240Hz OLED display, and ultra-slim design.', 2199.99, NULL, 'https://images.unsplash.com/photo-1603302576837-37561b2e2302?w=600&h=600&fit=crop', 2, 0, 4.6, 18),
('ThinkPad X1 Carbon Gen 12', 'Business elegance redefined. 14" 2.8K OLED display, Intel Core Ultra 9, up to 64GB RAM. Military-grade durability.', 1649.99, 1799.99, 'https://images.unsplash.com/photo-1525547719571-a2d4ac8945e2?w=600&h=600&fit=crop', 2, 0, 4.5, 35),

-- Headphones
('Sony WH-1000XM6', 'Industry-leading noise cancellation with exceptional sound quality. 40-hour battery life and multipoint connection.', 349.99, 399.99, 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=600&h=600&fit=crop', 3, 1, 4.8, 60),
('AirPods Max 2', 'Immersive high-fidelity audio with Active Noise Cancellation. USB-C, Adaptive Audio, and premium build quality.', 549.99, NULL, 'https://images.unsplash.com/photo-1546435770-a3e426bf472b?w=600&h=600&fit=crop', 3, 1, 4.7, 40),
('Bose QuietComfort Ultra', 'CustomTune sound calibration with Immersive Audio. The quietest Bose headphones with plush comfort.', 429.99, 479.99, 'https://images.unsplash.com/photo-1583394838336-acd977736f90?w=600&h=600&fit=crop', 3, 0, 4.6, 45),

-- Smartwatches
('Apple Watch Ultra 3', 'The ultimate adventure watch. Precision dual-frequency GPS, 72-hour battery life, and a rugged titanium case.', 799.99, 899.99, 'https://images.unsplash.com/photo-1434493789847-2f02dc6ca35d?w=600&h=600&fit=crop', 4, 1, 4.8, 22),
('Samsung Galaxy Watch 7 Ultra', 'AI-powered health tracking. Advanced sleep analysis, body composition, and a bright 3,000-nit AMOLED display.', 649.99, NULL, 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=600&h=600&fit=crop', 4, 0, 4.5, 30),

-- Tablets
('iPad Pro M4', 'Supercharged by M4. Ultra Retina XDR tandem OLED display, Apple Pencil Pro support, and Thunderbolt connectivity.', 1099.99, 1199.99, 'https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0?w=600&h=600&fit=crop', 5, 1, 4.8, 28),
('Samsung Galaxy Tab S10 Ultra', '14.6" Dynamic AMOLED 2X display, Snapdragon 8 Gen 3, S Pen included. The ultimate tablet for creators.', 999.99, 1099.99, 'https://images.unsplash.com/photo-1561154464-82e9adf32764?w=600&h=600&fit=crop', 5, 0, 4.6, 33),

-- Accessories
('MagSafe Wireless Charger Pro', '15W fast wireless charging with perfect alignment. Compatible with iPhone, AirPods, and Apple Watch.', 49.99, 59.99, 'https://images.unsplash.com/photo-1586495777744-4413f21062fa?w=600&h=600&fit=crop', 6, 0, 4.4, 100),
('Anker 737 Power Bank', '24,000mAh capacity with 140W output. Charge your laptop, tablet, and phone simultaneously.', 109.99, 129.99, 'https://images.unsplash.com/photo-1609091839311-d5365f9ff1c5?w=600&h=600&fit=crop', 6, 0, 4.5, 80),
('Logitech MX Master 3S', 'The most advanced ergonomic mouse. 8K DPI sensor, quiet clicks, and MagSpeed scroll wheel.', 99.99, NULL, 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=600&h=600&fit=crop', 6, 1, 4.7, 65);

-- Admins Table
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Replace this visually in your terminal if you need to manually insert an admin later:
-- INSERT INTO admins (username, password_hash) VALUES ('admin', '$2y$10$w...hash...here');
