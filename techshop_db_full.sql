-- =============================================
-- TechShop Electronics Database
-- Complete SQL for Full-Stack Website
-- =============================================

-- Create database if not exists
CREATE DATABASE IF NOT EXISTS `techshop_db`;
USE `techshop_db`;

-- =============================================
-- Table 1: users
-- =============================================
CREATE TABLE IF NOT EXISTS `users` (
  `user_id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `role` enum('customer','admin') DEFAULT 'customer',
  `address` text,
  `phone` varchar(20) DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- Table 2: categories
-- =============================================
CREATE TABLE IF NOT EXISTS `categories` (
  `category_id` int NOT NULL AUTO_INCREMENT,
  `category_name` varchar(50) NOT NULL,
  `description` text,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`category_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- Table 3: products
-- =============================================
CREATE TABLE IF NOT EXISTS `products` (
  `product_id` int NOT NULL AUTO_INCREMENT,
  `product_name` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock_quantity` int NOT NULL DEFAULT '0',
  `category_id` int DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `specifications` json DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`product_id`),
  KEY `category_id` (`category_id`),
  CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- Table 4: cart
-- =============================================
CREATE TABLE IF NOT EXISTS `cart` (
  `cart_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int NOT NULL DEFAULT '1',
  `added_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`cart_id`),
  UNIQUE KEY `unique_cart_item` (`user_id`,`product_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- Table 5: orders
-- =============================================
CREATE TABLE IF NOT EXISTS `orders` (
  `order_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `shipping_address` text NOT NULL,
  `order_status` enum('pending','processing','shipped','delivered','cancelled') DEFAULT 'pending',
  `payment_method` enum('credit_card','debit_card','paypal','cash_on_delivery') NOT NULL,
  `payment_status` enum('pending','completed','failed') DEFAULT 'pending',
  `order_date` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`order_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- Table 6: order_items
-- =============================================
CREATE TABLE IF NOT EXISTS `order_items` (
  `order_item_id` int NOT NULL AUTO_INCREMENT,
  `order_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  PRIMARY KEY (`order_item_id`),
  KEY `order_id` (`order_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- Table 7: reviews (optional)
-- =============================================
CREATE TABLE IF NOT EXISTS `reviews` (
  `review_id` int NOT NULL AUTO_INCREMENT,
  `product_id` int NOT NULL,
  `user_id` int NOT NULL,
  `rating` int DEFAULT NULL CHECK (`rating` >= 1 and `rating` <= 5),
  `comment` text,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`review_id`),
  KEY `product_id` (`product_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE,
  CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- INSERT SAMPLE DATA
-- =============================================

-- Insert Categories
INSERT INTO `categories` (`category_name`, `description`) VALUES
('Laptops', 'High-performance laptops for work and gaming'),
('Smartphones', 'Latest smartphones with advanced features'),
('Tablets', 'Portable tablets for entertainment and productivity'),
('Accessories', 'Chargers, cases, headphones, and other accessories'),
('Gaming', 'Gaming consoles, accessories, and peripherals');

-- Insert Products (with FIXED JSON syntax)
INSERT INTO `products` (`product_name`, `description`, `price`, `stock_quantity`, `category_id`, `image_url`, `specifications`) VALUES
('Gaming Laptop Pro', 'High-end gaming laptop with RTX 4070, 16GB RAM, 1TB SSD', 1499.99, 25, 1, 'laptop1.jpg', '{"processor": "Intel i7-13700H", "ram": "16GB", "storage": "1TB SSD", "display": "15.6\\" 144Hz"}'),
('Smartphone X10', 'Flagship smartphone with 5G, triple camera, 5000mAh battery', 899.99, 50, 2, 'phone1.jpg', '{"ram": "8GB", "storage": "256GB", "camera": "Triple 48MP", "battery": "5000mAh"}'),
('Wireless Earbuds Pro', 'Noise cancelling wireless earbuds with 30h battery', 129.99, 100, 4, 'earbuds1.jpg', '{"battery": "30 hours", "connectivity": "Bluetooth 5.3", "waterproof": "IPX4"}'),
('Gaming Console X', 'Next-gen gaming console with 4K support, 1TB storage', 499.99, 30, 5, 'console1.jpg', '{"storage": "1TB", "resolution": "4K", "controller": "Wireless"}'),
('Ultra Tablet Pro', 'Professional tablet for creatives with stylus included', 799.99, 40, 3, 'tablet1.jpg', '{"display": "12.9\\"", "stylus": "Included", "storage": "512GB"}'),
('Wireless Keyboard', 'Mechanical wireless keyboard with RGB lighting', 89.99, 75, 4, 'keyboard1.jpg', '{"type": "Mechanical", "connectivity": "Bluetooth", "backlight": "RGB"}'),
('Gaming Mouse', 'High-precision gaming mouse with programmable buttons', 59.99, 120, 4, 'mouse1.jpg', '{"dpi": "16000", "buttons": "8", "connectivity": "Wired"}'),
('Smart Watch', 'Smart watch with health monitoring and notifications', 249.99, 35, 4, 'watch1.jpg', '{"display": "AMOLED", "battery": "7 days", "features": "Heart rate, GPS"}'),
('External SSD', '1TB external SSD with USB 3.2 Gen 2', 129.99, 60, 4, 'ssd1.jpg', '{"capacity": "1TB", "interface": "USB 3.2", "speed": "1050MB/s"}'),
('Noise Cancelling Headphones', 'Over-ear headphones with active noise cancellation', 299.99, 25, 4, 'headphones1.jpg', '{"type": "Over-ear", "noise_cancelling": "Active", "battery": "30h"}');

-- Insert Users
-- Password for all test users: "password123"
INSERT INTO `users` (`username`, `email`, `password_hash`, `full_name`, `role`, `address`, `phone`) VALUES
('admin', 'admin@techshop.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator', 'admin', '123 Admin Street, Tech City', '555-0100'),
('john_doe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'John Doe', 'customer', '456 Customer Avenue, Some City', '555-0200'),
('jane_smith', 'jane@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Jane Smith', 'customer', '789 User Street, Another City', '555-0300'),
('bob_wilson', 'bob@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Bob Wilson', 'customer', '321 Test Road, Sample City', '555-0400');

-- Insert Cart Items
INSERT INTO `cart` (`user_id`, `product_id`, `quantity`) VALUES
(2, 1, 1),
(2, 3, 2),
(2, 5, 1),
(3, 2, 1),
(3, 4, 1);

-- Insert Orders
INSERT INTO `orders` (`user_id`, `total_amount`, `shipping_address`, `order_status`, `payment_method`, `payment_status`) VALUES
(2, 1759.97, '456 Customer Avenue, Some City', 'delivered', 'credit_card', 'completed'),
(2, 299.99, '456 Customer Avenue, Some City', 'shipped', 'paypal', 'completed'),
(3, 899.99, '789 User Street, Another City', 'processing', 'debit_card', 'completed'),
(4, 189.98, '321 Test Road, Sample City', 'pending', 'cash_on_delivery', 'pending');

-- Insert Order Items
INSERT INTO `order_items` (`order_id`, `product_id`, `quantity`, `unit_price`, `subtotal`) VALUES
(1, 1, 1, 1499.99, 1499.99),
(1, 3, 2, 129.99, 259.98),
(2, 10, 1, 299.99, 299.99),
(3, 2, 1, 899.99, 899.99),
(4, 6, 2, 89.99, 179.98),
(4, 7, 1, 59.99, 59.99);

-- Insert Reviews
INSERT INTO `reviews` (`product_id`, `user_id`, `rating`, `comment`) VALUES
(1, 2, 5, 'Excellent gaming laptop! Runs all games smoothly.'),
(2, 3, 4, 'Great phone, battery lasts all day. Camera could be better.'),
(3, 2, 5, 'Best earbuds I have ever owned!'),
(4, 4, 4, 'Great console, but controllers should have better battery.'),
(5, 3, 5, 'Perfect for graphic design work.'),
(6, 4, 3, 'Good keyboard but keys are a bit noisy.'),
(7, 2, 4, 'Very precise for gaming.'),
(8, 3, 5, 'Love the health tracking features.'),
(9, 4, 4, 'Fast transfer speeds as advertised.'),
(10, 2, 5, 'Noise cancellation is amazing!');

-- =============================================
-- CREATE INDEXES FOR PERFORMANCE
-- =============================================
CREATE INDEX idx_products_category ON products(category_id);
CREATE INDEX idx_products_active ON products(is_active);
CREATE INDEX idx_cart_user ON cart(user_id);
CREATE INDEX idx_orders_user ON orders(user_id);
CREATE INDEX idx_orders_status ON orders(order_status);
CREATE INDEX idx_order_items_order ON order_items(order_id);

-- =============================================
-- DATABASE STATISTICS
-- =============================================
SELECT 'Database created successfully!' as message;
SELECT COUNT(*) as total_users FROM users;
SELECT COUNT(*) as total_products FROM products;
SELECT COUNT(*) as total_categories FROM categories;
SELECT COUNT(*) as total_orders FROM orders;