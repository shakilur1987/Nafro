-- ========================================================
-- Migration: Phase 6 Order Security & Cryptographic Token
-- Safe, non-destructive migration for Hostinger MySQL/MariaDB
-- ========================================================

ALTER TABLE `orders` 
  ADD COLUMN `order_token` VARCHAR(64) NOT NULL AFTER `order_number`,
  ADD UNIQUE KEY `uk_order_token` (`order_token`);
