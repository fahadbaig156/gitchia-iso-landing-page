-- =========================================================
-- Gitchia Institute of Global Certification
-- ISO Certification Landing Page – Database schema
-- MySQL 5.7+ / MariaDB 10.3+
-- =========================================================

CREATE DATABASE IF NOT EXISTS `gitchia_iso`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `gitchia_iso`;

-- ---------------------------------------------------------
-- Admin users
-- The first admin account is created from /admin/setup.php
-- (passwords are stored with PHP password_hash / bcrypt).
-- ---------------------------------------------------------
DROP TABLE IF EXISTS `admins`;
CREATE TABLE `admins` (
  `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`          VARCHAR(100) NOT NULL,
  `username`      VARCHAR(50)  NOT NULL,
  `email`         VARCHAR(150) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `last_login_at` DATETIME     NULL DEFAULT NULL,
  `created_at`    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_admins_username` (`username`),
  UNIQUE KEY `uq_admins_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- Customer inquiries
-- ---------------------------------------------------------
DROP TABLE IF EXISTS `inquiries`;
CREATE TABLE `inquiries` (
  `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `full_name`    VARCHAR(100) NOT NULL,
  `company_name` VARCHAR(150) NULL DEFAULT NULL,
  `email`        VARCHAR(150) NOT NULL,
  `phone`        VARCHAR(20)  NULL DEFAULT NULL,
  `city`         VARCHAR(100) NULL DEFAULT NULL,
  `iso_standard` VARCHAR(30)  NULL DEFAULT NULL,
  `service_type` ENUM('Certification','Training','Inspection','Consulting','Auditing','Global Assurance') NULL DEFAULT NULL,
  `employees`    VARCHAR(10)  NULL DEFAULT NULL,
  `message`      TEXT         NULL,
  `status`       ENUM('New','Contacted','Converted') NOT NULL DEFAULT 'New',
  `ip_address`   VARCHAR(45)  NULL DEFAULT NULL,
  `created_at`   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_inquiries_status` (`status`),
  KEY `idx_inquiries_created` (`created_at`),
  KEY `idx_inquiries_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- Sample inquiries (for demonstration – safe to delete)
-- ---------------------------------------------------------
INSERT INTO `inquiries`
  (`full_name`, `company_name`, `email`, `phone`, `city`, `iso_standard`, `service_type`, `employees`, `message`, `status`, `created_at`)
VALUES
  ('Ahmed Raza',   'Raza Textiles (Pvt) Ltd', 'ahmed.raza@example.com', '+92 300 1234567', 'Faisalabad, Pakistan', 'ISO 9001',  'Certification', '51-200',  'We need ISO 9001 certification for export orders. Please share the fee and timeline.', 'New',       NOW() - INTERVAL 1 DAY),
  ('Sara Khan',    'FreshBite Foods',         'sara.khan@example.com',  '+92 321 7654321', 'Lahore, Pakistan',     'ISO 22000', 'Certification', '11-50',   'Looking for ISO 22000 for our food processing unit.',                                 'Contacted', NOW() - INTERVAL 3 DAY),
  ('Usman Tariq',  'SecureNet Solutions',     'usman@example.com',      '+92 333 1112223', 'Karachi, Pakistan',    'ISO 27001', 'Auditing',      '201-500', 'Need a gap analysis before ISO 27001 certification.',                                 'Converted', NOW() - INTERVAL 7 DAY),
  ('Fatima Noor',  'BuildRight Constructions','fatima@example.com',     '+92 345 9998887', 'Islamabad, Pakistan',  'ISO 45001', 'Training',      '500+',    'Interested in ISO 45001 Lead Auditor training for 10 staff members.',                 'New',       NOW() - INTERVAL 2 HOUR);
