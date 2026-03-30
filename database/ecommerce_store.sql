-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 30, 2026 at 03:54 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ecommerce_store`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password_hash`, `created_at`) VALUES
(1, 'admin', '$2y$10$/10o55KSnT59sLHp0zVb.Opd0sI.R9RGq9dypxw8KtPs92xKWX2x.', '2026-03-30 01:38:43');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `icon` varchar(50) DEFAULT '­ƒôª',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `icon`, `created_at`) VALUES
(1, 'Smartphones', '📱', '2026-03-26 19:41:01'),
(2, 'Laptops', '💻', '2026-03-26 19:41:01'),
(3, 'Headphones', '🎧', '2026-03-26 19:41:01'),
(4, 'Smartwatches', '⌚', '2026-03-26 19:41:01'),
(5, 'Tablets', '📟', '2026-03-26 19:41:01'),
(6, 'Accessories', '🎒', '2026-03-26 19:41:01');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_email` varchar(255) NOT NULL,
  `customer_phone` varchar(50) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `total` decimal(10,2) NOT NULL,
  `status` enum('pending','processing','shipped','delivered') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `customer_name`, `customer_email`, `customer_phone`, `address`, `total`, `status`, `created_at`) VALUES
(2, 'fbxzczxc', 'vcv@gmail.com', 'wqre', 'czc', 3299.97, 'shipped', '2026-03-30 01:50:42'),
(3, 'dsf', 'vxcvx@gmail.com', 'e45636', 'vcxxv', 2499.99, 'delivered', '2026-03-30 01:53:40');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(3, 2, 2, 3, 1099.99),
(4, 3, 5, 1, 2499.99);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `old_price` decimal(10,2) DEFAULT NULL,
  `image_url` varchar(500) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `featured` tinyint(1) DEFAULT 0,
  `rating` decimal(2,1) DEFAULT 4.0,
  `stock` int(11) DEFAULT 50,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `old_price`, `image_url`, `category_id`, `featured`, `rating`, `stock`, `created_at`) VALUES
(1, 'iPhone 16 Pro Max', 'The most advanced iPhone ever with A18 Pro chip, 48MP camera system, and titanium design. Experience the future of mobile technology.', 1199.99, 1299.99, 'https://images.unsplash.com/photo-1695048133142-1a20484d2569?w=600&h=600&fit=crop', 1, 1, 4.9, 25, '2026-03-26 19:41:01'),
(2, 'Samsung Galaxy S25 Ultra', 'Unleash your creativity with the Galaxy S25 Ultra. Featuring a 200MP camera, S Pen, and the powerful Snapdragon 8 Gen 44\r\n.', 1099.99, 1199.99, 'https://images.unsplash.com/photo-1610945265064-0e34e5519bbf?w=600&h=600&fit=crop', 1, 1, 4.8, 29, '2026-03-26 19:41:01'),
(4, 'OnePlus 13', 'Speed meets elegance. The OnePlus 13 delivers flagship performance with Snapdragon 8 Gen 4 and 100W SUPERVOOC charging.', 749.99, NULL, 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=600&h=600&fit=crop', 1, 0, 4.5, 55, '2026-03-26 19:41:01'),
(5, 'MacBook Pro 16\" M4 Max', 'The most powerful MacBook Pro ever. M4 Max chip, up to 128GB unified memory, and a stunning Liquid Retina XDR display.', 2499.99, 2799.99, 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=600&h=600&fit=crop', 2, 1, 4.9, 15, '2026-03-26 19:41:01'),
(6, 'Dell XPS 15', 'InfinityEdge display meets incredible power. 13th Gen Intel Core i9, NVIDIA GeForce RTX 4070, 32GB RAM.', 1899.99, 2099.99, 'https://images.unsplash.com/photo-1593642632559-0c6d3fc62b89?w=600&h=600&fit=crop', 2, 1, 4.7, 20, '2026-03-26 19:41:01'),
(7, 'ASUS ROG Zephyrus G16', 'Gaming without compromise. RTX 4090, Intel Core i9, 240Hz OLED display, and ultra-slim design.', 2199.99, NULL, 'https://images.unsplash.com/photo-1603302576837-37561b2e2302?w=600&h=600&fit=crop', 2, 0, 4.6, 18, '2026-03-26 19:41:01'),
(8, 'ThinkPad X1 Carbon Gen 12', 'Business elegance redefined. 14\" 2.8K OLED display, Intel Core Ultra 9, up to 64GB RAM. Military-grade durability.', 1649.99, 1799.99, 'https://images.unsplash.com/photo-1525547719571-a2d4ac8945e2?w=600&h=600&fit=crop', 2, 0, 4.5, 35, '2026-03-26 19:41:01'),
(9, 'Sony WH-1000XM6', 'Industry-leading noise cancellation with exceptional sound quality. 40-hour battery life and multipoint connection.', 349.99, 399.99, 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=600&h=600&fit=crop', 3, 1, 4.8, 60, '2026-03-26 19:41:01'),
(10, 'AirPods Max 2', 'Immersive high-fidelity audio with Active Noise Cancellation. USB-C, Adaptive Audio, and premium build quality.', 549.99, NULL, 'https://images.unsplash.com/photo-1546435770-a3e426bf472b?w=600&h=600&fit=crop', 3, 1, 4.7, 40, '2026-03-26 19:41:01'),
(11, 'Bose QuietComfort Ultra', 'CustomTune sound calibration with Immersive Audio. The quietest Bose headphones with plush comfort.', 429.99, 479.99, 'https://images.unsplash.com/photo-1583394838336-acd977736f90?w=600&h=600&fit=crop', 3, 0, 4.6, 45, '2026-03-26 19:41:01'),
(12, 'Apple Watch Ultra 3', 'The ultimate adventure watch. Precision dual-frequency GPS, 72-hour battery life, and a rugged titanium case.', 799.99, 899.99, 'https://images.unsplash.com/photo-1434493789847-2f02dc6ca35d?w=600&h=600&fit=crop', 4, 1, 4.8, 22, '2026-03-26 19:41:01'),
(13, 'Samsung Galaxy Watch 7 Ultra', 'AI-powered health tracking. Advanced sleep analysis, body composition, and a bright 3,000-nit AMOLED display.', 649.99, NULL, 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=600&h=600&fit=crop', 4, 0, 4.5, 30, '2026-03-26 19:41:01'),
(14, 'iPad Pro M4', 'Supercharged by M4. Ultra Retina XDR tandem OLED display, Apple Pencil Pro support, and Thunderbolt connectivity.', 1099.99, 1199.99, 'https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0?w=600&h=600&fit=crop', 5, 1, 4.8, 28, '2026-03-26 19:41:01'),
(15, 'Samsung Galaxy Tab S10 Ultra', '14.6\" Dynamic AMOLED 2X display, Snapdragon 8 Gen 3, S Pen included. The ultimate tablet for creators.', 999.99, 1099.99, 'https://images.unsplash.com/photo-1561154464-82e9adf32764?w=600&h=600&fit=crop', 5, 0, 4.6, 33, '2026-03-26 19:41:01'),
(16, 'MagSafe Wireless Charger Pro', '15W fast wireless charging with perfect alignment. Compatible with iPhone, AirPods, and Apple Watch.', 49.99, 59.99, 'https://images.unsplash.com/photo-1586495777744-4413f21062fa?w=600&h=600&fit=crop', 6, 0, 4.4, 100, '2026-03-26 19:41:01'),
(17, 'Anker 737 Power Bank', '24,000mAh capacity with 140W output. Charge your laptop, tablet, and phone simultaneously.', 109.99, 129.99, 'https://images.unsplash.com/photo-1609091839311-d5365f9ff1c5?w=600&h=600&fit=crop', 6, 0, 4.5, 80, '2026-03-26 19:41:01'),
(18, 'Logitech MX Master 3S', 'The most advanced ergonomic mouse. 8K DPI sensor, quiet clicks, and MagSpeed scroll wheel.', 99.99, NULL, 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=600&h=600&fit=crop', 6, 1, 4.7, 65, '2026-03-26 19:41:01');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
