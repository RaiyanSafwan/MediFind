-- MySQL dump 10.13  Distrib 8.4.13, for Win64 (x86_64)
--
-- Host: localhost    Database: medifind
-- ------------------------------------------------------
-- Server version	8.4.13

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `availability_requests`
--

DROP TABLE IF EXISTS `availability_requests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `availability_requests` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `customer_id` bigint unsigned NOT NULL,
  `medicine_name` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `strength` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `dosage_form` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pack_unit` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `required_quantity` int unsigned NOT NULL,
  `preferred_contact_method` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_phone` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notification_consent` tinyint(1) NOT NULL DEFAULT '0',
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'open',
  `matched_medicine_pack_id` bigint unsigned DEFAULT NULL,
  `matched_branch_id` bigint unsigned DEFAULT NULL,
  `matched_at` timestamp NULL DEFAULT NULL,
  `closed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `availability_requests_matched_medicine_pack_id_foreign` (`matched_medicine_pack_id`),
  KEY `availability_inventory_match_fk` (`matched_branch_id`,`matched_medicine_pack_id`),
  KEY `availability_status_index` (`status`,`created_at`),
  KEY `availability_customer_index` (`customer_id`,`created_at`),
  KEY `availability_medicine_index` (`medicine_name`,`strength`),
  CONSTRAINT `availability_inventory_match_fk` FOREIGN KEY (`matched_branch_id`, `matched_medicine_pack_id`) REFERENCES `inventories` (`branch_id`, `medicine_pack_id`) ON DELETE RESTRICT,
  CONSTRAINT `availability_requests_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `availability_requests_matched_branch_id_foreign` FOREIGN KEY (`matched_branch_id`) REFERENCES `pharmacy_branches` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `availability_requests_matched_medicine_pack_id_foreign` FOREIGN KEY (`matched_medicine_pack_id`) REFERENCES `medicine_packs` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `chk_availability_contact_details` CHECK ((((`preferred_contact_method` = _utf8mb4'email') and (`contact_email` is not null) and (char_length(trim(`contact_email`)) > 0)) or ((`preferred_contact_method` = _utf8mb4'phone') and (`contact_phone` is not null) and (char_length(trim(`contact_phone`)) > 0)))),
  CONSTRAINT `chk_availability_contact_method` CHECK ((`preferred_contact_method` in (_utf8mb4'email',_utf8mb4'phone'))),
  CONSTRAINT `chk_availability_match_consistency` CHECK ((((`matched_medicine_pack_id` is null) and (`matched_branch_id` is null) and (`matched_at` is null)) or ((`matched_medicine_pack_id` is not null) and (`matched_branch_id` is not null) and (`matched_at` is not null)))),
  CONSTRAINT `chk_availability_quantity` CHECK ((`required_quantity` > 0)),
  CONSTRAINT `chk_availability_status` CHECK ((`status` in (_utf8mb4'open',_utf8mb4'matched',_utf8mb4'closed',_utf8mb4'cancelled'))),
  CONSTRAINT `chk_availability_status_timestamps` CHECK ((((`status` = _utf8mb4'open') and (`matched_at` is null) and (`closed_at` is null)) or ((`status` = _utf8mb4'matched') and (`matched_at` is not null) and (`closed_at` is null)) or ((`status` in (_utf8mb4'closed',_utf8mb4'cancelled')) and (`closed_at` is not null))))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `branch_opening_hours`
--

DROP TABLE IF EXISTS `branch_opening_hours`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `branch_opening_hours` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `branch_id` bigint unsigned NOT NULL,
  `day_of_week` tinyint unsigned NOT NULL,
  `opens_at` time DEFAULT NULL,
  `closes_at` time DEFAULT NULL,
  `is_closed` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `branch_opening_day_unique` (`branch_id`,`day_of_week`),
  CONSTRAINT `branch_opening_hours_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `pharmacy_branches` (`id`) ON DELETE CASCADE,
  CONSTRAINT `chk_opening_day_range` CHECK ((`day_of_week` between 0 and 6)),
  CONSTRAINT `chk_opening_hours_consistency` CHECK ((((`is_closed` = 1) and (`opens_at` is null) and (`closes_at` is null)) or ((`is_closed` = 0) and (`opens_at` is not null) and (`closes_at` is not null))))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `branch_staff`
--

DROP TABLE IF EXISTS `branch_staff`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `branch_staff` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `branch_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `assigned_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `branch_staff_branch_id_user_id_unique` (`branch_id`,`user_id`),
  KEY `branch_staff_user_id_is_active_index` (`user_id`,`is_active`),
  CONSTRAINT `branch_staff_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `pharmacy_branches` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `branch_staff_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `inventories`
--

DROP TABLE IF EXISTS `inventories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `inventories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `branch_id` bigint unsigned NOT NULL,
  `medicine_pack_id` bigint unsigned NOT NULL,
  `displayed_price` decimal(12,2) NOT NULL,
  `low_stock_threshold` int unsigned NOT NULL DEFAULT '5',
  `last_stock_updated_at` timestamp NULL DEFAULT NULL,
  `is_listed` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `inventory_id_branch_pack_unique` (`id`,`branch_id`,`medicine_pack_id`),
  UNIQUE KEY `inventory_branch_pack_unique` (`branch_id`,`medicine_pack_id`),
  KEY `inventory_search_index` (`medicine_pack_id`,`is_listed`,`last_stock_updated_at`),
  CONSTRAINT `inventories_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `pharmacy_branches` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `inventories_medicine_pack_id_foreign` FOREIGN KEY (`medicine_pack_id`) REFERENCES `medicine_packs` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `chk_inventory_price` CHECK ((`displayed_price` >= 0))
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `inventory_batches`
--

DROP TABLE IF EXISTS `inventory_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `inventory_batches` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `inventory_id` bigint unsigned NOT NULL,
  `batch_number` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity_on_hand` int unsigned NOT NULL DEFAULT '0',
  `expiry_date` date DEFAULT NULL,
  `received_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `inventory_batch_parent_unique` (`id`,`inventory_id`),
  UNIQUE KEY `inventory_batch_unique` (`inventory_id`,`batch_number`),
  KEY `inventory_batch_expiry_index` (`expiry_date`,`quantity_on_hand`),
  CONSTRAINT `inventory_batches_inventory_id_foreign` FOREIGN KEY (`inventory_id`) REFERENCES `inventories` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `chk_batch_quantity` CHECK ((`quantity_on_hand` >= 0))
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `manufacturers`
--

DROP TABLE IF EXISTS `manufacturers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `manufacturers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `country` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `manufacturers_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `medicine_generics`
--

DROP TABLE IF EXISTS `medicine_generics`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `medicine_generics` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `medicine_generics_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `medicine_packs`
--

DROP TABLE IF EXISTS `medicine_packs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `medicine_packs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `medicine_id` bigint unsigned NOT NULL,
  `pack_quantity` int unsigned NOT NULL,
  `unit_name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pack_label` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `medicine_pack_identity_unique` (`medicine_id`,`pack_quantity`,`unit_name`),
  CONSTRAINT `medicine_packs_medicine_id_foreign` FOREIGN KEY (`medicine_id`) REFERENCES `medicines` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `chk_medicine_pack_quantity` CHECK ((`pack_quantity` > 0))
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `medicine_search_items`
--

DROP TABLE IF EXISTS `medicine_search_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `medicine_search_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `medicine_search_id` bigint unsigned NOT NULL,
  `medicine_pack_id` bigint unsigned DEFAULT NULL,
  `entered_medicine_name` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `entered_strength` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `entered_dosage_form` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `entered_pack_unit` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `requested_quantity` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `medicine_search_item_identity_unique` (`id`,`medicine_search_id`),
  UNIQUE KEY `medicine_search_item_pack_identity_unique` (`id`,`medicine_search_id`,`medicine_pack_id`),
  KEY `medicine_search_items_medicine_pack_id_foreign` (`medicine_pack_id`),
  KEY `medicine_search_item_pack_index` (`medicine_search_id`,`medicine_pack_id`),
  CONSTRAINT `medicine_search_items_medicine_pack_id_foreign` FOREIGN KEY (`medicine_pack_id`) REFERENCES `medicine_packs` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `medicine_search_items_medicine_search_id_foreign` FOREIGN KEY (`medicine_search_id`) REFERENCES `medicine_searches` (`id`) ON DELETE CASCADE,
  CONSTRAINT `chk_search_item_quantity` CHECK ((`requested_quantity` > 0))
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `medicine_searches`
--

DROP TABLE IF EXISTS `medicine_searches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `medicine_searches` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `customer_id` bigint unsigned NOT NULL,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'submitted',
  `max_pharmacies` tinyint unsigned NOT NULL DEFAULT '2',
  `submitted_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `medicine_search_customer_unique` (`id`,`customer_id`),
  KEY `medicine_search_customer_history_index` (`customer_id`,`created_at`),
  CONSTRAINT `medicine_searches_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `chk_medicine_search_completion` CHECK ((((`status` = _utf8mb4'completed') and (`completed_at` is not null)) or ((`status` <> _utf8mb4'completed') and (`completed_at` is null)))),
  CONSTRAINT `chk_medicine_search_max_pharmacies` CHECK ((`max_pharmacies` between 1 and 2)),
  CONSTRAINT `chk_medicine_search_status` CHECK ((`status` in (_utf8mb4'submitted',_utf8mb4'results_ready',_utf8mb4'pickup_requested',_utf8mb4'completed',_utf8mb4'cancelled')))
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `medicines`
--

DROP TABLE IF EXISTS `medicines`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `medicines` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `generic_id` bigint unsigned NOT NULL,
  `manufacturer_id` bigint unsigned NOT NULL,
  `brand_name` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `strength` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `dosage_form` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `medicines_variant_unique` (`manufacturer_id`,`brand_name`,`strength`,`dosage_form`),
  KEY `medicines_brand_name_index` (`brand_name`),
  KEY `medicines_generic_id_strength_dosage_form_index` (`generic_id`,`strength`,`dosage_form`),
  CONSTRAINT `medicines_generic_id_foreign` FOREIGN KEY (`generic_id`) REFERENCES `medicine_generics` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `medicines_manufacturer_id_foreign` FOREIGN KEY (`manufacturer_id`) REFERENCES `manufacturers` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `notification_attempts`
--

DROP TABLE IF EXISTS `notification_attempts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notification_attempts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `notification_id` bigint unsigned NOT NULL,
  `provider` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'resend',
  `attempt_number` int unsigned NOT NULL,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `provider_message_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `http_status_code` smallint unsigned DEFAULT NULL,
  `error_message` text COLLATE utf8mb4_unicode_ci,
  `attempted_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `notification_attempt_sequence_unique` (`notification_id`,`attempt_number`),
  KEY `notification_provider_message_index` (`provider`,`provider_message_id`),
  CONSTRAINT `notification_attempts_notification_id_foreign` FOREIGN KEY (`notification_id`) REFERENCES `notifications` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `chk_notification_attempt_number` CHECK ((`attempt_number` > 0)),
  CONSTRAINT `chk_notification_attempt_status` CHECK ((`status` in (_utf8mb4'pending',_utf8mb4'sent',_utf8mb4'failed'))),
  CONSTRAINT `chk_notification_http_status` CHECK (((`http_status_code` is null) or (`http_status_code` between 100 and 599))),
  CONSTRAINT `chk_notification_provider` CHECK ((`provider` = _utf8mb4'resend'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `notification_preferences`
--

DROP TABLE IF EXISTS `notification_preferences`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notification_preferences` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `email_enabled` tinyint(1) NOT NULL DEFAULT '0',
  `pickup_updates` tinyint(1) NOT NULL DEFAULT '0',
  `availability_updates` tinyint(1) NOT NULL DEFAULT '0',
  `expiry_updates` tinyint(1) NOT NULL DEFAULT '0',
  `consented_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `notification_preferences_user_id_unique` (`user_id`),
  CONSTRAINT `notification_preferences_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `chk_notification_email_consent` CHECK (((`email_enabled` = 0) or (`consented_at` is not null)))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `type` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `channel` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'email',
  `subject` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `related_type` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `related_id` bigint unsigned DEFAULT NULL,
  `sent_at` timestamp NULL DEFAULT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_user_history_index` (`user_id`,`created_at`),
  KEY `notifications_status_index` (`status`,`created_at`),
  KEY `notifications_related_index` (`related_type`,`related_id`),
  CONSTRAINT `notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `chk_notification_channel` CHECK ((`channel` = _utf8mb4'email')),
  CONSTRAINT `chk_notification_related_pair` CHECK ((((`related_type` is null) and (`related_id` is null)) or ((`related_type` is not null) and (`related_id` is not null)))),
  CONSTRAINT `chk_notification_sent_timestamp` CHECK ((((`status` = _utf8mb4'sent') and (`sent_at` is not null)) or ((`status` <> _utf8mb4'sent') and (`sent_at` is null)))),
  CONSTRAINT `chk_notification_status` CHECK ((`status` in (_utf8mb4'pending',_utf8mb4'sent',_utf8mb4'failed',_utf8mb4'cancelled')))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  KEY `personal_access_tokens_expires_at_index` (`expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `pharmacies`
--

DROP TABLE IF EXISTS `pharmacies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pharmacies` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `owner_id` bigint unsigned NOT NULL,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `registration_number` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_phone` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `approved_by` bigint unsigned DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pharmacies_owner_id_foreign` (`owner_id`),
  KEY `pharmacies_approved_by_foreign` (`approved_by`),
  KEY `pharmacies_status_name_index` (`status`,`name`),
  CONSTRAINT `pharmacies_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `pharmacies_owner_id_foreign` FOREIGN KEY (`owner_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `chk_pharmacy_approval_consistency` CHECK ((((`status` = _utf8mb4'approved') and (`approved_by` is not null) and (`approved_at` is not null)) or (`status` <> _utf8mb4'approved'))),
  CONSTRAINT `chk_pharmacy_status` CHECK ((`status` in (_utf8mb4'pending',_utf8mb4'approved',_utf8mb4'rejected',_utf8mb4'suspended')))
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `pharmacy_branches`
--

DROP TABLE IF EXISTS `pharmacy_branches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pharmacy_branches` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `pharmacy_id` bigint unsigned NOT NULL,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `location_source` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location_verified_at` timestamp NULL DEFAULT NULL,
  `contact_phone` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `listing_status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pharmacy_branches_pharmacy_id_listing_status_index` (`pharmacy_id`,`listing_status`),
  KEY `pharmacy_branches_location_verified_at_index` (`location_verified_at`),
  CONSTRAINT `pharmacy_branches_pharmacy_id_foreign` FOREIGN KEY (`pharmacy_id`) REFERENCES `pharmacies` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `chk_branch_coordinate_pair` CHECK ((((`latitude` is null) and (`longitude` is null)) or ((`latitude` is not null) and (`longitude` is not null)))),
  CONSTRAINT `chk_branch_latitude` CHECK (((`latitude` is null) or (`latitude` between -(90) and 90))),
  CONSTRAINT `chk_branch_listing_status` CHECK ((`listing_status` in (_utf8mb4'draft',_utf8mb4'active',_utf8mb4'inactive',_utf8mb4'suspended'))),
  CONSTRAINT `chk_branch_location_source` CHECK (((`location_source` is null) or (`location_source` in (_utf8mb4'nominatim',_utf8mb4'manual',_utf8mb4'admin')))),
  CONSTRAINT `chk_branch_location_verification` CHECK (((`location_verified_at` is null) or ((`latitude` is not null) and (`longitude` is not null) and (`location_source` is not null)))),
  CONSTRAINT `chk_branch_longitude` CHECK (((`longitude` is null) or (`longitude` between -(180) and 180)))
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `pharmacy_registration_requests`
--

DROP TABLE IF EXISTS `pharmacy_registration_requests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pharmacy_registration_requests` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `applicant_id` bigint unsigned NOT NULL,
  `pharmacy_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `registration_number` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_phone` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `reviewed_by` bigint unsigned DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `review_notes` text COLLATE utf8mb4_unicode_ci,
  `pharmacy_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pharmacy_registration_requests_reviewed_by_foreign` (`reviewed_by`),
  KEY `pharmacy_registration_requests_pharmacy_id_foreign` (`pharmacy_id`),
  KEY `pharmacy_registration_requests_applicant_id_status_index` (`applicant_id`,`status`),
  KEY `pharmacy_registration_requests_status_created_at_index` (`status`,`created_at`),
  CONSTRAINT `pharmacy_registration_requests_applicant_id_foreign` FOREIGN KEY (`applicant_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `pharmacy_registration_requests_pharmacy_id_foreign` FOREIGN KEY (`pharmacy_id`) REFERENCES `pharmacies` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `pharmacy_registration_requests_reviewed_by_foreign` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `chk_pharmacy_registration_review` CHECK ((((`status` = _utf8mb4'pending') and (`reviewed_by` is null) and (`reviewed_at` is null) and (`pharmacy_id` is null)) or ((`status` = _utf8mb4'approved') and (`reviewed_by` is not null) and (`reviewed_at` is not null) and (`pharmacy_id` is not null)) or ((`status` = _utf8mb4'rejected') and (`reviewed_by` is not null) and (`reviewed_at` is not null) and (`pharmacy_id` is null)))),
  CONSTRAINT `chk_pharmacy_registration_status` CHECK ((`status` in (_utf8mb4'pending',_utf8mb4'approved',_utf8mb4'rejected')))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `pickup_request_items`
--

DROP TABLE IF EXISTS `pickup_request_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pickup_request_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `pickup_request_id` bigint unsigned NOT NULL,
  `medicine_search_id` bigint unsigned NOT NULL,
  `medicine_search_item_id` bigint unsigned NOT NULL,
  `medicine_pack_id` bigint unsigned NOT NULL,
  `requested_quantity` int unsigned NOT NULL,
  `reported_unit_price` decimal(12,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pickup_item_request_pack_unique` (`id`,`pickup_request_id`,`medicine_pack_id`),
  UNIQUE KEY `pickup_request_pack_unique` (`pickup_request_id`,`medicine_pack_id`),
  KEY `pickup_request_items_medicine_pack_id_foreign` (`medicine_pack_id`),
  KEY `pickup_item_request_search_fk` (`pickup_request_id`,`medicine_search_id`),
  KEY `pickup_item_exact_pack_fk` (`medicine_search_item_id`,`medicine_search_id`,`medicine_pack_id`),
  CONSTRAINT `pickup_item_exact_pack_fk` FOREIGN KEY (`medicine_search_item_id`, `medicine_search_id`, `medicine_pack_id`) REFERENCES `medicine_search_items` (`id`, `medicine_search_id`, `medicine_pack_id`) ON DELETE RESTRICT,
  CONSTRAINT `pickup_item_request_search_fk` FOREIGN KEY (`pickup_request_id`, `medicine_search_id`) REFERENCES `pickup_requests` (`id`, `medicine_search_id`) ON DELETE RESTRICT,
  CONSTRAINT `pickup_item_search_item_fk` FOREIGN KEY (`medicine_search_item_id`, `medicine_search_id`) REFERENCES `medicine_search_items` (`id`, `medicine_search_id`) ON DELETE RESTRICT,
  CONSTRAINT `pickup_request_items_medicine_pack_id_foreign` FOREIGN KEY (`medicine_pack_id`) REFERENCES `medicine_packs` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `pickup_request_items_pickup_request_id_foreign` FOREIGN KEY (`pickup_request_id`) REFERENCES `pickup_requests` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `chk_pickup_reported_price` CHECK (((`reported_unit_price` is null) or (`reported_unit_price` >= 0))),
  CONSTRAINT `chk_pickup_requested_quantity` CHECK ((`requested_quantity` > 0))
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `pickup_requests`
--

DROP TABLE IF EXISTS `pickup_requests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pickup_requests` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `medicine_search_id` bigint unsigned NOT NULL,
  `customer_id` bigint unsigned NOT NULL,
  `branch_id` bigint unsigned NOT NULL,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `reviewed_by` bigint unsigned DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `confirmed_at` timestamp NULL DEFAULT NULL,
  `decline_reason` text COLLATE utf8mb4_unicode_ci,
  `customer_notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pickup_request_branch_unique` (`id`,`branch_id`),
  UNIQUE KEY `pickup_request_search_unique` (`id`,`medicine_search_id`),
  UNIQUE KEY `pickup_request_search_branch_unique` (`medicine_search_id`,`branch_id`),
  KEY `pickup_requests_reviewed_by_foreign` (`reviewed_by`),
  KEY `pickup_branch_status_index` (`branch_id`,`status`,`created_at`),
  KEY `pickup_customer_history_index` (`customer_id`,`created_at`),
  KEY `pickup_request_search_customer_fk` (`medicine_search_id`,`customer_id`),
  CONSTRAINT `pickup_request_search_customer_fk` FOREIGN KEY (`medicine_search_id`, `customer_id`) REFERENCES `medicine_searches` (`id`, `customer_id`) ON DELETE RESTRICT,
  CONSTRAINT `pickup_requests_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `pharmacy_branches` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `pickup_requests_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `pickup_requests_reviewed_by_foreign` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `chk_pickup_request_status` CHECK ((`status` in (_utf8mb4'pending',_utf8mb4'confirmed',_utf8mb4'ready',_utf8mb4'collected',_utf8mb4'expired',_utf8mb4'cancelled',_utf8mb4'declined'))),
  CONSTRAINT `chk_pickup_review_pair` CHECK ((((`reviewed_by` is null) and (`reviewed_at` is null)) or ((`reviewed_by` is not null) and (`reviewed_at` is not null)))),
  CONSTRAINT `chk_pickup_status_timestamps` CHECK ((((`status` = _utf8mb4'pending') and (`reviewed_by` is null) and (`reviewed_at` is null) and (`confirmed_at` is null)) or ((`status` in (_utf8mb4'confirmed',_utf8mb4'ready',_utf8mb4'collected')) and (`reviewed_by` is not null) and (`reviewed_at` is not null) and (`confirmed_at` is not null)) or ((`status` = _utf8mb4'declined') and (`reviewed_by` is not null) and (`reviewed_at` is not null) and (`confirmed_at` is null)) or (`status` in (_utf8mb4'expired',_utf8mb4'cancelled'))))
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `pickup_reservations`
--

DROP TABLE IF EXISTS `pickup_reservations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pickup_reservations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `pickup_request_item_id` bigint unsigned NOT NULL,
  `pickup_request_id` bigint unsigned NOT NULL,
  `branch_id` bigint unsigned NOT NULL,
  `medicine_pack_id` bigint unsigned NOT NULL,
  `inventory_id` bigint unsigned NOT NULL,
  `inventory_batch_id` bigint unsigned NOT NULL,
  `reserved_quantity` int unsigned NOT NULL,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `reserved_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `released_at` timestamp NULL DEFAULT NULL,
  `fulfilled_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pickup_item_batch_unique` (`pickup_request_item_id`,`inventory_batch_id`),
  KEY `reservation_item_identity_fk` (`pickup_request_item_id`,`pickup_request_id`,`medicine_pack_id`),
  KEY `reservation_request_branch_fk` (`pickup_request_id`,`branch_id`),
  KEY `reservation_inventory_identity_fk` (`inventory_id`,`branch_id`,`medicine_pack_id`),
  KEY `reservation_batch_inventory_fk` (`inventory_batch_id`,`inventory_id`),
  KEY `reservation_batch_status_index` (`inventory_batch_id`,`status`),
  CONSTRAINT `reservation_batch_inventory_fk` FOREIGN KEY (`inventory_batch_id`, `inventory_id`) REFERENCES `inventory_batches` (`id`, `inventory_id`) ON DELETE RESTRICT,
  CONSTRAINT `reservation_inventory_identity_fk` FOREIGN KEY (`inventory_id`, `branch_id`, `medicine_pack_id`) REFERENCES `inventories` (`id`, `branch_id`, `medicine_pack_id`) ON DELETE RESTRICT,
  CONSTRAINT `reservation_item_identity_fk` FOREIGN KEY (`pickup_request_item_id`, `pickup_request_id`, `medicine_pack_id`) REFERENCES `pickup_request_items` (`id`, `pickup_request_id`, `medicine_pack_id`) ON DELETE RESTRICT,
  CONSTRAINT `reservation_request_branch_fk` FOREIGN KEY (`pickup_request_id`, `branch_id`) REFERENCES `pickup_requests` (`id`, `branch_id`) ON DELETE RESTRICT,
  CONSTRAINT `chk_reservation_lifecycle` CHECK ((((`status` = _utf8mb4'active') and (`released_at` is null) and (`fulfilled_at` is null)) or ((`status` = _utf8mb4'released') and (`released_at` is not null) and (`fulfilled_at` is null)) or ((`status` = _utf8mb4'fulfilled') and (`released_at` is null) and (`fulfilled_at` is not null)))),
  CONSTRAINT `chk_reservation_status` CHECK ((`status` in (_utf8mb4'active',_utf8mb4'released',_utf8mb4'fulfilled'))),
  CONSTRAINT `chk_reserved_quantity` CHECK ((`reserved_quantity` > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `stock_movements`
--

DROP TABLE IF EXISTS `stock_movements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `stock_movements` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `inventory_batch_id` bigint unsigned NOT NULL,
  `performed_by` bigint unsigned DEFAULT NULL,
  `movement_type` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity_change` int NOT NULL,
  `quantity_before` int unsigned NOT NULL,
  `quantity_after` int unsigned NOT NULL,
  `reference_type` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reference_id` bigint unsigned DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `stock_movements_performed_by_foreign` (`performed_by`),
  KEY `stock_movement_history_index` (`inventory_batch_id`,`created_at`),
  KEY `stock_movement_reference_index` (`reference_type`,`reference_id`),
  CONSTRAINT `stock_movements_inventory_batch_id_foreign` FOREIGN KEY (`inventory_batch_id`) REFERENCES `inventory_batches` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `stock_movements_performed_by_foreign` FOREIGN KEY (`performed_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `chk_stock_movement_balance` CHECK ((`quantity_after` = (`quantity_before` + `quantity_change`))),
  CONSTRAINT `chk_stock_movement_direction` CHECK ((((`movement_type` = _utf8mb4'restock') and (`quantity_change` > 0)) or ((`movement_type` in (_utf8mb4'sale',_utf8mb4'expired',_utf8mb4'damaged')) and (`quantity_change` < 0)) or ((`movement_type` = _utf8mb4'adjustment') and (`quantity_change` <> 0)))),
  CONSTRAINT `chk_stock_movement_type` CHECK ((`movement_type` in (_utf8mb4'restock',_utf8mb4'sale',_utf8mb4'adjustment',_utf8mb4'expired',_utf8mb4'damaged')))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `system_settings`
--

DROP TABLE IF EXISTS `system_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `system_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `system_settings_key_unique` (`key`),
  KEY `system_settings_updated_by_foreign` (`updated_by`),
  CONSTRAINT `system_settings_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `chk_system_setting_type` CHECK ((`type` in (_utf8mb4'string',_utf8mb4'integer',_utf8mb4'boolean',_utf8mb4'json')))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('customer','pharmacy_owner','pharmacy_staff','admin') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'customer',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed
