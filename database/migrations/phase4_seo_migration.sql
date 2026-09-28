-- ========================================================
-- Migration: Phase 4 SEO Architecture & Metadata
-- Safe, non-destructive migration for Hostinger MySQL/MariaDB
-- ========================================================

-- 1. Extend products table with custom canonical and social image overrides
ALTER TABLE `products` 
  ADD COLUMN `canonical_url` VARCHAR(255) NULL AFTER `seo_description`,
  ADD COLUMN `og_image` VARCHAR(255) NULL AFTER `canonical_url`;

-- 2. Extend categories table with custom canonical URL override
ALTER TABLE `categories` 
  ADD COLUMN `canonical_url` VARCHAR(255) NULL AFTER `meta_description`;

-- 3. Seed or update essential SEO & Organization settings in settings table
INSERT INTO `settings` (`setting_group`, `setting_key`, `setting_value`) VALUES
('seo', 'site_title', 'Shuddho Bazar | 100% Pure Food & Organic Grocery in Bangladesh'),
('seo', 'site_description', 'Buy pure mustard oil, natural honey, cow ghee, dates & spices online in Bangladesh. Fast Cash on Delivery with guaranteed purity.'),
('seo', 'default_keywords', 'mustard oil, pure ghee, natural honey, organic spices, dates, grocery online bangladesh, shuddho bazar'),
('seo', 'canonical_base_url', ''),
('seo', 'default_robots_policy', 'index, follow'),
('seo', 'default_og_image', ''),
('seo', 'organization_name', 'Shuddho Bazar Bangladesh'),
('seo', 'organization_logo', ''),
('seo', 'instagram_url', 'https://instagram.com/shuddhobazarbd')
ON DUPLICATE KEY UPDATE `setting_value` = VALUES(`setting_value`);
