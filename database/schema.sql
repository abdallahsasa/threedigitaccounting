CREATE DATABASE IF NOT EXISTS `three_digit_licensing` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `three_digit_licensing`;

CREATE TABLE IF NOT EXISTS `license_requests` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `store_name` varchar(255) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_phone` varchar(255) NOT NULL,
  `machine_id` varchar(32) NOT NULL,
  `transfer_number` varchar(64) NOT NULL,
  `plan_type` enum('MONTHLY','YEARLY','LIFETIME') NOT NULL DEFAULT 'YEARLY',
  `plan_label` varchar(255) NOT NULL,
  `status` enum('PENDING','APPROVED') NOT NULL DEFAULT 'PENDING',
  `reg_date` date DEFAULT NULL,
  `expiry_date` varchar(20) DEFAULT NULL,
  `activation_key` varchar(64) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `license_requests_machine_id_index` (`machine_id`),
  KEY `license_requests_transfer_number_index` (`transfer_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
