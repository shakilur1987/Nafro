-- ============================================================
-- NAFROBD - BANGLADESHI PURE FOOD & TRADITIONAL CRAFTS E-COMMERCE DATABASE
-- Complete Schema and Initial Seed Data
-- Database Engine: InnoDB, Charset: utf8mb4_unicode_ci
-- Target Environment: Hostinger Shared Hosting (MySQL 8.0+ / MariaDB 10.4+)
-- ============================================================

SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+06:00"; -- Bangladesh Standard Time

-- --------------------------------------------------------
-- Table: admins
-- Purpose: Backend administrative staff with hashed credentials
-- --------------------------------------------------------
DROP TABLE IF EXISTS `admins`;
CREATE TABLE `admins` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` ENUM('super_admin', 'admin', 'manager') NOT NULL DEFAULT 'admin',
  `status` ENUM('active', 'inactive', 'suspended') NOT NULL DEFAULT 'active',
  `last_login_at` DATETIME NULL DEFAULT NULL,
  `last_login_ip` VARCHAR(45) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_admin_email` (`email`),
  KEY `idx_admin_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table: users (Customers)
-- Purpose: Registered or quick-order customers
-- --------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `email` VARCHAR(150) NULL DEFAULT NULL,
  `password_hash` VARCHAR(255) NULL DEFAULT NULL,
  `delivery_address` TEXT NULL DEFAULT NULL,
  `division` VARCHAR(50) NULL DEFAULT 'Dhaka',
  `district` VARCHAR(50) NULL DEFAULT 'Dhaka',
  `upazila` VARCHAR(50) NULL DEFAULT NULL,
  `status` ENUM('active', 'inactive', 'banned') NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_user_phone` (`phone`),
  UNIQUE KEY `uk_user_email` (`email`),
  KEY `idx_user_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table: categories
-- Purpose: Food categories (Mustard Oil, Honey, Ghee, Spices, Dry Food, etc.)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `parent_id` INT UNSIGNED NULL DEFAULT NULL,
  `name` VARCHAR(150) NOT NULL,
  `slug` VARCHAR(180) NOT NULL,
  `description` TEXT NULL DEFAULT NULL,
  `image` VARCHAR(255) NULL DEFAULT NULL,
  `icon` VARCHAR(100) NULL DEFAULT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `meta_title` VARCHAR(255) NULL DEFAULT NULL,
  `meta_description` TEXT NULL DEFAULT NULL,
  `canonical_url` VARCHAR(255) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_category_slug` (`slug`),
  KEY `idx_category_parent` (`parent_id`),
  KEY `idx_category_active` (`is_active`),
  KEY `idx_category_sort` (`sort_order`),
  CONSTRAINT `fk_category_parent` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table: brands
-- Purpose: Trusted producers & manufacturer brands
-- --------------------------------------------------------
DROP TABLE IF EXISTS `brands`;
CREATE TABLE `brands` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `slug` VARCHAR(180) NOT NULL,
  `logo` VARCHAR(255) NULL DEFAULT NULL,
  `description` TEXT NULL DEFAULT NULL,
  `website` VARCHAR(255) NULL DEFAULT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_brand_slug` (`slug`),
  KEY `idx_brand_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table: products
-- Purpose: Catalog master items (pure mustard oil, sundarban honey, etc.)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `products`;
CREATE TABLE `products` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` INT UNSIGNED NULL DEFAULT NULL,
  `brand_id` INT UNSIGNED NULL DEFAULT NULL,
  `name` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL,
  `sku` VARCHAR(100) NOT NULL,
  `short_description` TEXT NULL DEFAULT NULL,
  `full_description` LONGTEXT NULL DEFAULT NULL,
  `regular_price` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `discount_price` DECIMAL(10,2) NULL DEFAULT NULL,
  `stock_quantity` INT NOT NULL DEFAULT 0,
  `stock_status` ENUM('in_stock', 'out_of_stock', 'backorder') NOT NULL DEFAULT 'in_stock',
  `weight` VARCHAR(50) NULL DEFAULT NULL,
  `unit` VARCHAR(50) NOT NULL DEFAULT 'kg',
  `status` ENUM('active', 'inactive', 'draft', 'published', 'archived') NOT NULL DEFAULT 'active',
  `low_stock_threshold` INT NOT NULL DEFAULT 5,
  `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
  `is_best_seller` TINYINT(1) NOT NULL DEFAULT 0,
  `is_new` TINYINT(1) NOT NULL DEFAULT 1,
  `tags` VARCHAR(255) NULL DEFAULT NULL,
  `seo_title` VARCHAR(255) NULL DEFAULT NULL,
  `seo_description` TEXT NULL DEFAULT NULL,
  `canonical_url` VARCHAR(255) NULL DEFAULT NULL,
  `og_image` VARCHAR(255) NULL DEFAULT NULL,
  `view_count` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_product_slug` (`slug`),
  UNIQUE KEY `uk_product_sku` (`sku`),
  KEY `idx_product_category` (`category_id`),
  KEY `idx_product_brand` (`brand_id`),
  KEY `idx_product_status` (`status`),
  KEY `idx_product_featured` (`is_featured`),
  KEY `idx_product_best_seller` (`is_best_seller`),
  KEY `idx_product_price` (`regular_price`, `discount_price`),
  CONSTRAINT `fk_product_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_product_brand` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table: product_variants
-- Purpose: Packaging variations (500ml, 1 Liter, 2 Liter, 5 Liter, etc.)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `product_variants`;
CREATE TABLE `product_variants` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `product_id` INT UNSIGNED NOT NULL,
  `title` VARCHAR(100) NOT NULL,
  `sku` VARCHAR(100) NULL DEFAULT NULL,
  `price` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `discount_price` DECIMAL(10,2) NULL DEFAULT NULL,
  `stock_quantity` INT NOT NULL DEFAULT 0,
  `weight` VARCHAR(50) NULL DEFAULT NULL,
  `unit` VARCHAR(50) NOT NULL DEFAULT 'kg',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order` INT NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_variant_sku` (`sku`),
  KEY `idx_variant_product` (`product_id`),
  CONSTRAINT `fk_variant_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table: product_images
-- Purpose: Gallery and thumbnail images for each product
-- --------------------------------------------------------
DROP TABLE IF EXISTS `product_images`;
CREATE TABLE `product_images` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `product_id` INT UNSIGNED NOT NULL,
  `image_path` VARCHAR(255) NOT NULL,
  `alt_text` VARCHAR(255) NULL DEFAULT NULL,
  `is_thumbnail` TINYINT(1) NOT NULL DEFAULT 0,
  `sort_order` INT NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_image_product` (`product_id`),
  KEY `idx_image_thumbnail` (`is_thumbnail`),
  CONSTRAINT `fk_image_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table: orders
-- Purpose: Master purchase orders with delivery & payment state
-- --------------------------------------------------------
DROP TABLE IF EXISTS `orders`;
CREATE TABLE `orders` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_number` VARCHAR(32) NOT NULL,
  `order_token` VARCHAR(64) NOT NULL,
  `user_id` INT UNSIGNED NULL DEFAULT NULL,
  `customer_name` VARCHAR(120) NOT NULL,
  `customer_phone` VARCHAR(20) NOT NULL,
  `customer_email` VARCHAR(150) NULL DEFAULT NULL,
  `delivery_address` TEXT NOT NULL,
  `division` VARCHAR(50) NOT NULL DEFAULT 'Dhaka',
  `district` VARCHAR(50) NOT NULL DEFAULT 'Dhaka',
  `upazila` VARCHAR(50) NULL DEFAULT NULL,
  `subtotal` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `delivery_charge` DECIMAL(10,2) NOT NULL DEFAULT 60.00,
  `discount_amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `coupon_code` VARCHAR(50) NULL DEFAULT NULL,
  `total_amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `payment_method` ENUM('cod', 'bkash_personal') NOT NULL DEFAULT 'cod',
  `payment_status` ENUM('pending', 'paid', 'failed', 'cod') NOT NULL DEFAULT 'pending',
  `trx_id` VARCHAR(100) NULL DEFAULT NULL,
  `order_status` ENUM('pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled') NOT NULL DEFAULT 'pending',
  `customer_notes` TEXT NULL DEFAULT NULL,
  `admin_notes` TEXT NULL DEFAULT NULL,
  `ip_address` VARCHAR(45) NULL DEFAULT NULL,
  `user_agent` TEXT NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_order_number` (`order_number`),
  UNIQUE KEY `uk_order_token` (`order_token`),
  KEY `idx_order_user` (`user_id`),
  KEY `idx_order_status` (`order_status`),
  KEY `idx_order_payment_status` (`payment_status`),
  KEY `idx_order_phone` (`customer_phone`),
  KEY `idx_order_created` (`created_at`),
  CONSTRAINT `fk_order_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table: order_items
-- Purpose: Individual line items recorded with price snapshots
-- --------------------------------------------------------
DROP TABLE IF EXISTS `order_items`;
CREATE TABLE `order_items` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id` INT UNSIGNED NOT NULL,
  `product_id` INT UNSIGNED NULL DEFAULT NULL,
  `variant_id` INT UNSIGNED NULL DEFAULT NULL,
  `product_name` VARCHAR(255) NOT NULL,
  `variant_title` VARCHAR(100) NULL DEFAULT NULL,
  `sku` VARCHAR(100) NULL DEFAULT NULL,
  `unit_price` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `quantity` INT NOT NULL DEFAULT 1,
  `total_price` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (`id`),
  KEY `idx_item_order` (`order_id`),
  KEY `idx_item_product` (`product_id`),
  KEY `idx_item_variant` (`variant_id`),
  CONSTRAINT `fk_item_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_item_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_item_variant` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table: reviews
-- Purpose: Authentic customer reviews with admin approval gate
-- --------------------------------------------------------
DROP TABLE IF EXISTS `reviews`;
CREATE TABLE `reviews` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `product_id` INT UNSIGNED NOT NULL,
  `customer_name` VARCHAR(120) NOT NULL,
  `customer_phone` VARCHAR(20) NULL DEFAULT NULL,
  `rating` TINYINT(1) NOT NULL DEFAULT 5,
  `review_text` TEXT NOT NULL,
  `is_approved` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_review_product` (`product_id`),
  KEY `idx_review_approved` (`is_approved`),
  CONSTRAINT `fk_review_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table: coupons
-- Purpose: Promotional discount codes with validity rules
-- --------------------------------------------------------
DROP TABLE IF EXISTS `coupons`;
CREATE TABLE `coupons` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` VARCHAR(50) NOT NULL,
  `type` ENUM('percentage', 'fixed') NOT NULL DEFAULT 'fixed',
  `value` DECIMAL(10,2) NOT NULL,
  `min_order_amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `max_discount_amount` DECIMAL(10,2) NULL DEFAULT NULL,
  `start_date` DATE NULL DEFAULT NULL,
  `end_date` DATE NULL DEFAULT NULL,
  `usage_limit` INT NULL DEFAULT NULL,
  `times_used` INT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_coupon_code` (`code`),
  KEY `idx_coupon_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table: settings
-- Purpose: Key-value system configuration store
-- --------------------------------------------------------
DROP TABLE IF EXISTS `settings`;
CREATE TABLE `settings` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `setting_group` VARCHAR(50) NOT NULL DEFAULT 'general',
  `setting_key` VARCHAR(100) NOT NULL,
  `setting_value` LONGTEXT NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_setting_key` (`setting_key`),
  KEY `idx_setting_group` (`setting_group`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table: seo_settings
-- Purpose: Page-level metadata, Open Graph, and Structured Data
-- --------------------------------------------------------
DROP TABLE IF EXISTS `seo_settings`;
CREATE TABLE `seo_settings` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `page_type` VARCHAR(50) NOT NULL,
  `meta_title` VARCHAR(255) NOT NULL,
  `meta_description` TEXT NOT NULL,
  `canonical_url` VARCHAR(255) NULL DEFAULT NULL,
  `og_title` VARCHAR(255) NULL DEFAULT NULL,
  `og_description` TEXT NULL DEFAULT NULL,
  `og_image` VARCHAR(255) NULL DEFAULT NULL,
  `schema_json` LONGTEXT NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_seo_page_type` (`page_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================================
-- INITIAL SEED DATA
-- Default administrator, sample food categories & settings
-- ========================================================

-- Default Super Admin (Email: admin@nafrobd.com / Password: AdminPassword#2026)
-- Password hashed with PHP password_hash('AdminPassword#2026', PASSWORD_BCRYPT)
INSERT INTO `admins` (`id`, `name`, `email`, `password_hash`, `role`, `status`) VALUES
(1, 'Super Admin', 'admin@nafrobd.com', '$2y$10$tdZ3SZl89fYCc7kZYkUesuCEaqrPxAajdDi9Wc4VqMguLM7KiCa4K', 'super_admin', 'active')
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

-- Core Bangladeshi Organic Food & Traditional Crafts Categories for Nafro BD
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `icon`, `sort_order`, `is_active`) VALUES
(1, 'Pure Ghee (খাঁটি গাওয়া ঘি)', 'pure-ghee', 'পাবনা ও চরাঞ্চলের দেশি গাভীর খাঁটি দুধের সর ও মাখন থেকে প্রস্তুতকৃত ঘি।', 'sun', 1, 1),
(2, 'Mustard Oil (সরিষার তেল)', 'mustard-oil', '১০০% খাঁটি ঘানিভাঙ্গা সরিষার তেল। কোনো প্রকার কেমিক্যাল বা ঝাঁজ মিশ্রণ নেই।', 'droplet', 2, 1),
(3, 'Date Jaggery (খেজুরের গুড়)', 'date-jaggery', 'যশোরের তাজা খেজুর রসের খাঁটি ঝোলা গুড় ও দানাদার পাটালি গুড়।', 'star', 3, 1),
(4, 'Ayesha Hair Oil (হারবাল হেয়ার অয়েল)', 'hair-oil', '১০০% ভেষজ উপাদানে তৈরি আয়ুর্বেদিক ফর্মুলার হারবাল হেয়ার অয়েল।', 'sparkles', 4, 1),
(5, 'Natural Honey (প্রাকৃতিক মধু)', 'natural-honey', 'সুন্দরবনের খাঁটি মধু, খলিসা ফুলের মধু ও কালোজিরা ফুলের খাঁটি মধু।', 'amber', 5, 1),
(6, 'Traditional Shawls (হস্তশিল্পের শাল)', 'traditional-shawls', 'দক্ষ কারিগরদের নিখুঁত হাতের বুননে তৈরি আকর্ষণীয় উলেন ক্রুশেট শাল।', 'scissors', 6, 1),
(7, 'Traditional Sarees (সিল্ক ও কাত্তান শাড়ি)', 'silk-sarees', 'প্রিমিয়াম সফট সিল্ক ও সঞ্জনা কাত্তান শাড়ি।', 'package', 7, 1),
(8, 'Organic Spices (খাঁটি মশলা)', 'organic-spices', 'নিজস্ব তত্ত্বাবধানে বাছাইকৃত ও ভাঙানো খাঁটি হলুদ ও গুঁড়া মশলা।', 'flame', 8, 1)
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

-- Trusted Brands
INSERT INTO `brands` (`id`, `name`, `slug`, `description`, `sort_order`, `is_active`) VALUES
(1, 'Nafro - Always Pure', 'nafro-always-pure', '১০০% বিশুদ্ধ খাদ্যপণ্য ও ঐতিহ্যবাহী সামগ্রী (nafrobd.com)।', 1, 1),
(2, 'Ayesha Herbal by Nafro', 'ayesha-herbal', 'প্রাকৃতিক উপাদানে তৈরি নিরাপদ ভেষজ সৌন্দর্য চর্চা।', 2, 1),
(3, 'Nafro Crafts & Sarees', 'nafro-crafts', 'হস্তশিল্পের প্রিমিয়াম উলেন শাল ও কাত্তান সিল্ক শাড়ি।', 3, 1)
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

-- Default System Settings
INSERT INTO `settings` (`setting_group`, `setting_key`, `setting_value`) VALUES
('general', 'site_name', 'Nafro BD'),
('general', 'site_tagline', 'Nafro - Always Pure | শতভাগ খাঁটি খাদ্যপণ্য ও ঐতিহ্যবাহী হস্তশিল্প'),
('general', 'currency_symbol', '৳'),
('general', 'support_phone', '01553-777879'),
('general', 'support_email', 'info.nafrobd@gmail.com'),
('general', 'company_address', 'Dhaka, Bangladesh (Home Delivery Across 64 Districts)'),
('payment', 'bkash_personal_number', '01553777879'),
('payment', 'enable_cod', '1'),
('payment', 'enable_bkash', '1'),
('shipping', 'delivery_charge_inside_dhaka', '60.00'),
('shipping', 'delivery_charge_outside_dhaka', '120.00'),
('shipping', 'free_shipping_min_order', '2000.00'),
('social', 'whatsapp_number', '8801553777879'),
('social', 'facebook_page_url', 'https://facebook.com/nafrobd'),
('social', 'messenger_chat_url', 'https://m.me/nafrobd'),
('social', 'youtube_url', 'https://youtube.com/@nafrobd'),
('seo', 'google_search_console_code', ''),
('seo', 'google_analytics_id', ''),
('seo', 'facebook_pixel_id', ''),
('seo', 'site_title', 'Nafro BD | Always Pure - 100% Pure Food, Date Jaggery & Traditional Shawls'),
('seo', 'site_description', 'Buy pure cow ghee, cold-pressed mustard oil, date jaggery, Ayesha herbal hair oil & hand-woven crocheted shawls online in Bangladesh from Nafro BD (nafrobd.com).'),
('seo', 'default_keywords', 'nafro, nafro bd, nafro always pure, khati ghee, mustard oil, khejur gur, ayesha hair oil, woolen shawl, katan saree, bangladesh'),
('seo', 'canonical_base_url', 'https://nafrobd.com'),
('seo', 'default_robots_policy', 'index, follow'),
('seo', 'default_og_image', ''),
('seo', 'organization_name', 'Nafro BD (Always Pure)'),
('seo', 'organization_logo', ''),
('social', 'instagram_url', 'https://instagram.com/nafrobd')
ON DUPLICATE KEY UPDATE `setting_value` = VALUES(`setting_value`);

-- Default SEO Settings
INSERT INTO `seo_settings` (`page_type`, `meta_title`, `meta_description`, `og_title`, `og_description`) VALUES
('home', 'Nafro BD | Pure Cow Ghee, Mustard Oil, Date Jaggery & Hand-Woven Shawls', 'Order 100% pure cow ghee, cold-pressed mustard oil, authentic Khejur Jhola Gur, Ayesha herbal hair oil & woolen shawls online in Bangladesh.', 'Nafro BD - Always Pure', 'Order pure food and traditional craft products online with Cash on Delivery.'),
('shop', 'Shop Pure Food & Traditional Crafts Online | Nafro BD', 'Browse our wide collection of pure food products including ghee, mustard oil, date jaggery, herbal hair oil, shawls & silk sarees.', 'Shop All Nafro Products', 'Explore pure food and lifestyle items with guaranteed purity.'),
('checkout', 'Quick Checkout | Nafro BD Always Pure', 'Fast mobile checkout with Cash on Delivery across Bangladesh.', 'Fast Checkout - Nafro BD', 'Instant order without account creation.')
ON DUPLICATE KEY UPDATE `meta_title` = VALUES(`meta_title`);

SET FOREIGN_KEY_CHECKS = 1;
COMMIT;
