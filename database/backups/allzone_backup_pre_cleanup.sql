-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: allzone
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `activity_log`
--

DROP TABLE IF EXISTS `activity_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `activity_log` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `log_name` varchar(255) DEFAULT NULL,
  `description` text NOT NULL,
  `subject_type` varchar(255) DEFAULT NULL,
  `event` varchar(255) DEFAULT NULL,
  `subject_id` bigint(20) unsigned DEFAULT NULL,
  `causer_type` varchar(255) DEFAULT NULL,
  `causer_id` bigint(20) unsigned DEFAULT NULL,
  `properties` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`properties`)),
  `batch_uuid` char(36) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `subject` (`subject_type`,`subject_id`),
  KEY `causer` (`causer_type`,`causer_id`),
  KEY `activity_log_log_name_index` (`log_name`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activity_log`
--

LOCK TABLES `activity_log` WRITE;
/*!40000 ALTER TABLE `activity_log` DISABLE KEYS */;
INSERT INTO `activity_log` VALUES (1,'auth','User successfully signed in',NULL,NULL,NULL,'App\\Models\\User',2,'{\"ip\":\"127.0.0.1\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/158.0.0.0 Safari\\/537.36\"}',NULL,'2026-11-25 15:33:20','2026-11-25 15:33:20'),(2,'seller_profile','Seller merchant profile updated','App\\Models\\Seller',NULL,1,'App\\Models\\User',2,'[]',NULL,'2026-11-25 16:24:17','2026-11-25 16:24:17'),(3,'auth','User successfully signed in',NULL,NULL,NULL,'App\\Models\\User',1,'{\"ip\":\"127.0.0.1\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/158.0.0.0 Safari\\/537.36\"}',NULL,'2026-11-25 17:52:03','2026-11-25 17:52:03'),(4,'auth','User successfully signed in',NULL,NULL,NULL,'App\\Models\\User',2,'{\"ip\":\"127.0.0.1\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/158.0.0.0 Safari\\/537.36\"}',NULL,'2026-11-25 17:58:35','2026-11-25 17:58:35'),(5,'auth','Seller signed out',NULL,NULL,NULL,'App\\Models\\User',2,'[]',NULL,'2026-11-25 18:39:29','2026-11-25 18:39:29'),(6,'auth','User successfully signed in',NULL,NULL,NULL,'App\\Models\\User',1,'{\"ip\":\"127.0.0.1\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/158.0.0.0 Safari\\/537.36\"}',NULL,'2026-11-25 18:39:55','2026-11-25 18:39:55'),(7,'auth','User successfully signed in',NULL,NULL,NULL,'App\\Models\\User',1,'{\"ip\":\"127.0.0.1\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/158.0.0.0 Safari\\/537.36\"}',NULL,'2026-11-25 19:05:56','2026-11-25 19:05:56');
/*!40000 ALTER TABLE `activity_log` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ai_action_logs`
--

DROP TABLE IF EXISTS `ai_action_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ai_action_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `feature` varchar(50) NOT NULL,
  `action` varchar(80) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `seller_id` bigint(20) unsigned DEFAULT NULL,
  `prompt_summary` varchar(255) DEFAULT NULL,
  `input_payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`input_payload`)),
  `output_payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`output_payload`)),
  `model_or_driver` varchar(50) NOT NULL DEFAULT 'rule_based',
  `tokens_used` int(10) unsigned NOT NULL DEFAULT 0,
  `latency_ms` decimal(8,2) NOT NULL DEFAULT 0.00,
  `status` varchar(30) NOT NULL DEFAULT 'success',
  `error_message` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `ai_action_logs_user_id_foreign` (`user_id`),
  KEY `ai_action_logs_seller_id_feature_index` (`seller_id`,`feature`),
  KEY `ai_action_logs_created_at_index` (`created_at`),
  KEY `ai_action_logs_feature_index` (`feature`),
  KEY `ai_action_logs_action_index` (`action`),
  KEY `ai_action_logs_status_index` (`status`),
  CONSTRAINT `ai_action_logs_seller_id_foreign` FOREIGN KEY (`seller_id`) REFERENCES `sellers` (`id`) ON DELETE SET NULL,
  CONSTRAINT `ai_action_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ai_action_logs`
--

LOCK TABLES `ai_action_logs` WRITE;
/*!40000 ALTER TABLE `ai_action_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `ai_action_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `api_credentials`
--

DROP TABLE IF EXISTS `api_credentials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `api_credentials` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `seller_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `key` varchar(64) NOT NULL,
  `hashed_secret` varchar(255) NOT NULL,
  `scopes` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`scopes`)),
  `last_used_at` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `api_credentials_key_unique` (`key`),
  KEY `api_credentials_seller_id_foreign` (`seller_id`),
  KEY `api_credentials_is_active_index` (`is_active`),
  CONSTRAINT `api_credentials_seller_id_foreign` FOREIGN KEY (`seller_id`) REFERENCES `sellers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `api_credentials`
--

LOCK TABLES `api_credentials` WRITE;
/*!40000 ALTER TABLE `api_credentials` DISABLE KEYS */;
/*!40000 ALTER TABLE `api_credentials` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `banners`
--

DROP TABLE IF EXISTS `banners`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `banners` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) DEFAULT NULL,
  `position` varchar(50) NOT NULL DEFAULT 'home_hero',
  `image` varchar(255) NOT NULL,
  `link` varchar(255) DEFAULT NULL,
  `sort` int(11) NOT NULL DEFAULT 0,
  `starts_at` timestamp NULL DEFAULT NULL,
  `ends_at` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `banners_position_index` (`position`),
  KEY `banners_is_active_index` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `banners`
--

LOCK TABLES `banners` WRITE;
/*!40000 ALTER TABLE `banners` DISABLE KEYS */;
INSERT INTO `banners` VALUES (1,'Latest Electronics & Smart Devices','home_hero','banners/hero-electronics-sale.jpg','/search?q=electronics',1,NULL,NULL,1,'2026-11-25 15:08:51','2026-11-25 15:08:51'),(2,'Premium Refrigerators & Cooling Solutions','home_hero','banners/hero-sk-refrigeration.jpg','/c/refrigerators-freezers',2,NULL,NULL,1,'2026-11-25 15:08:51','2026-11-25 15:08:51'),(3,'Smart TVs & Home Entertainment','home_hero','banners/hero-smart-tvs.jpg','/c/televisions',3,NULL,NULL,1,'2026-11-25 15:08:51','2026-11-25 15:08:51'),(4,'SK Refrigeration Super Cooling Days','home_sub','banners/promo-cooling-deals.svg','/c/air-conditioners',1,NULL,NULL,1,'2026-11-25 15:08:51','2026-11-25 15:08:51'),(5,'Mega Audio & Wearables Fest','home_sub','banners/promo-audio-fest.svg','/c/audio-headphones',2,NULL,NULL,1,'2026-11-25 15:08:51','2026-11-25 15:08:51');
/*!40000 ALTER TABLE `banners` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `brands`
--

DROP TABLE IF EXISTS `brands`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `brands` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `og_image` varchar(255) DEFAULT NULL,
  `canonical_url` varchar(255) DEFAULT NULL,
  `seller_id` bigint(20) unsigned DEFAULT NULL,
  `is_verified` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `brands_slug_unique` (`slug`),
  KEY `brands_seller_id_is_verified_index` (`seller_id`,`is_verified`),
  KEY `brands_is_verified_index` (`is_verified`),
  FULLTEXT KEY `brand_fulltext_idx` (`name`),
  CONSTRAINT `brands_seller_id_foreign` FOREIGN KEY (`seller_id`) REFERENCES `sellers` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `brands`
--

LOCK TABLES `brands` WRITE;
/*!40000 ALTER TABLE `brands` DISABLE KEYS */;
INSERT INTO `brands` VALUES (1,'Amul',NULL,NULL,'amul','brands/amul.png',NULL,NULL,NULL,1,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(2,'Tata Sampann',NULL,NULL,'tata-sampann','brands/tatasampann.png',NULL,NULL,NULL,1,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(3,'Aashirvaad',NULL,NULL,'aashirvaad','brands/aashirvaad.png',NULL,NULL,NULL,1,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(4,'Fortune',NULL,NULL,'fortune','brands/fortune.png',NULL,NULL,NULL,1,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(5,'Boat',NULL,NULL,'boat','brands/boat.png',NULL,NULL,NULL,1,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(6,'Noise',NULL,NULL,'noise','brands/noise.png',NULL,NULL,NULL,1,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(7,'OnePlus',NULL,NULL,'oneplus','brands/oneplus.png',NULL,NULL,NULL,1,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(8,'Samsung',NULL,NULL,'samsung','brands/samsung.png',NULL,NULL,NULL,1,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(9,'Dettol',NULL,NULL,'dettol','brands/dettol.png',NULL,NULL,NULL,1,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(10,'Milton',NULL,NULL,'milton','brands/milton.png',NULL,NULL,NULL,1,'2026-11-25 15:08:41','2026-11-25 15:08:41');
/*!40000 ALTER TABLE `brands` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
INSERT INTO `cache` VALUES ('allzone-cache-admin_chart_top_sellers_30d','a:5:{i:0;a:8:{s:2:\"id\";i:3;s:13:\"business_name\";s:24:\"TechZone Electronics Hub\";s:10:\"owner_name\";s:30:\"TechZone Electronics Hub Owner\";s:11:\"seller_type\";s:26:\"Multi-Store Merchant Chain\";s:11:\"total_sales\";d:1741384;s:15:\"formatted_sales\";s:15:\"₹1,741,384.00\";s:11:\"order_count\";i:20;s:9:\"sparkline\";a:7:{i:0;i:11;i:1;i:54;i:2;i:63;i:3;i:87;i:4;i:115;i:5;i:117;i:6;i:20;}}i:1;a:8:{s:2:\"id\";i:1;s:13:\"business_name\";s:5:\"noida\";s:10:\"owner_name\";s:5:\"noida\";s:11:\"seller_type\";s:18:\"Local Retail Store\";s:11:\"total_sales\";d:1608206;s:15:\"formatted_sales\";s:15:\"₹1,608,206.00\";s:11:\"order_count\";i:20;s:9:\"sparkline\";a:7:{i:0;i:50;i:1;i:69;i:2;i:87;i:3;i:74;i:4;i:61;i:5;i:60;i:6;i:20;}}i:2;a:8:{s:2:\"id\";i:4;s:13:\"business_name\";s:29:\"ALLZONE Express Dark Store #1\";s:10:\"owner_name\";s:35:\"ALLZONE Express Dark Store #1 Owner\";s:11:\"seller_type\";s:20:\"ALLZONE Direct Store\";s:11:\"total_sales\";d:1520458;s:15:\"formatted_sales\";s:15:\"₹1,520,458.00\";s:11:\"order_count\";i:20;s:9:\"sparkline\";a:7:{i:0;i:15;i:1;i:60;i:2;i:56;i:3;i:66;i:4;i:78;i:5;i:129;i:6;i:20;}}i:3;a:8:{s:2:\"id\";i:5;s:13:\"business_name\";s:38:\"Deccan Electronics & Appliances Retail\";s:10:\"owner_name\";s:44:\"Deccan Electronics & Appliances Retail Owner\";s:11:\"seller_type\";s:18:\"Marketplace Vendor\";s:11:\"total_sales\";d:1407830;s:15:\"formatted_sales\";s:15:\"₹1,407,830.00\";s:11:\"order_count\";i:20;s:9:\"sparkline\";a:7:{i:0;i:29;i:1;i:64;i:2;i:56;i:3;i:70;i:4;i:112;i:5;i:67;i:6;i:20;}}i:4;a:8:{s:2:\"id\";i:2;s:13:\"business_name\";s:35:\"Karnataka Digital & Home Appliances\";s:10:\"owner_name\";s:41:\"Karnataka Digital & Home Appliances Owner\";s:11:\"seller_type\";s:18:\"Direct Brand Store\";s:11:\"total_sales\";d:1313461;s:15:\"formatted_sales\";s:15:\"₹1,313,461.00\";s:11:\"order_count\";i:20;s:9:\"sparkline\";a:7:{i:0;i:20;i:1;i:61;i:2;i:46;i:3;i:55;i:4;i:114;i:5;i:137;i:6;i:20;}}}',1795635296),('allzone-cache-admin_dash_top_stats_30d','a:8:{s:9:\"total_gmv\";a:3:{s:5:\"value\";d:7939967.82;s:9:\"formatted\";s:15:\"₹7,939,967.82\";s:5:\"trend\";a:2:{s:4:\"text\";s:13:\"+100% vs prev\";s:4:\"type\";s:2:\"up\";}}s:12:\"total_orders\";a:3:{s:5:\"value\";i:100;s:9:\"formatted\";s:3:\"100\";s:5:\"trend\";a:2:{s:4:\"text\";s:13:\"+100% vs prev\";s:4:\"type\";s:2:\"up\";}}s:14:\"active_sellers\";a:3:{s:5:\"value\";i:5;s:9:\"formatted\";s:1:\"5\";s:5:\"trend\";a:2:{s:4:\"text\";s:14:\"+0 this period\";s:4:\"type\";s:2:\"up\";}}s:16:\"active_customers\";a:3:{s:5:\"value\";i:20;s:9:\"formatted\";s:2:\"20\";s:5:\"trend\";a:2:{s:4:\"text\";s:7:\"+20 new\";s:4:\"type\";s:2:\"up\";}}s:24:\"pending_seller_approvals\";a:3:{s:5:\"value\";i:0;s:9:\"formatted\";s:1:\"0\";s:5:\"trend\";a:2:{s:4:\"text\";s:11:\"Queue clear\";s:4:\"type\";s:7:\"neutral\";}}s:23:\"pending_product_reviews\";a:3:{s:5:\"value\";i:0;s:9:\"formatted\";s:1:\"0\";s:5:\"trend\";a:2:{s:4:\"text\";s:9:\"All clear\";s:4:\"type\";s:7:\"neutral\";}}s:12:\"quick_orders\";a:3:{s:5:\"value\";i:30;s:9:\"formatted\";s:2:\"30\";s:5:\"trend\";a:2:{s:4:\"text\";s:13:\"+100% vs prev\";s:4:\"type\";s:2:\"up\";}}s:19:\"platform_commission\";a:3:{s:5:\"value\";d:759133.9;s:9:\"formatted\";s:13:\"₹759,133.90\";s:5:\"trend\";a:2:{s:4:\"text\";s:13:\"+100% vs prev\";s:4:\"type\";s:2:\"up\";}}}',1795635295),('allzone-cache-admin_dash_widgets','a:8:{s:13:\"recent_orders\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:6:{i:0;O:16:\"App\\Models\\Order\":34:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:6:\"orders\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:1;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:17:{s:2:\"id\";i:48;s:12:\"order_number\";s:12:\"OS-ORD-00048\";s:11:\"customer_id\";i:9;s:16:\"address_snapshot\";s:148:\"{\"name\":\"Customer 9 Rao\",\"phone\":\"+919910000009\",\"line1\":\"Flat #677, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}\";s:8:\"subtotal\";s:8:\"85960.00\";s:8:\"discount\";s:4:\"0.00\";s:12:\"delivery_fee\";s:4:\"0.00\";s:3:\"tax\";s:8:\"15472.80\";s:5:\"total\";s:9:\"101432.80\";s:14:\"payment_method\";s:3:\"cod\";s:14:\"payment_status\";s:4:\"paid\";s:6:\"status\";s:16:\"out_for_delivery\";s:5:\"notes\";N;s:15:\"idempotency_key\";N;s:10:\"created_at\";s:19:\"2026-11-25 14:38:49\";s:10:\"updated_at\";s:19:\"2026-11-25 14:38:49\";s:10:\"deleted_at\";N;}s:11:\"\0*\0original\";a:17:{s:2:\"id\";i:48;s:12:\"order_number\";s:12:\"OS-ORD-00048\";s:11:\"customer_id\";i:9;s:16:\"address_snapshot\";s:148:\"{\"name\":\"Customer 9 Rao\",\"phone\":\"+919910000009\",\"line1\":\"Flat #677, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}\";s:8:\"subtotal\";s:8:\"85960.00\";s:8:\"discount\";s:4:\"0.00\";s:12:\"delivery_fee\";s:4:\"0.00\";s:3:\"tax\";s:8:\"15472.80\";s:5:\"total\";s:9:\"101432.80\";s:14:\"payment_method\";s:3:\"cod\";s:14:\"payment_status\";s:4:\"paid\";s:6:\"status\";s:16:\"out_for_delivery\";s:5:\"notes\";N;s:15:\"idempotency_key\";N;s:10:\"created_at\";s:19:\"2026-11-25 14:38:49\";s:10:\"updated_at\";s:19:\"2026-11-25 14:38:49\";s:10:\"deleted_at\";N;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:10:{s:16:\"address_snapshot\";s:5:\"array\";s:8:\"subtotal\";s:9:\"decimal:2\";s:8:\"discount\";s:9:\"decimal:2\";s:12:\"delivery_fee\";s:9:\"decimal:2\";s:3:\"tax\";s:9:\"decimal:2\";s:5:\"total\";s:9:\"decimal:2\";s:14:\"payment_method\";s:23:\"App\\Enums\\PaymentMethod\";s:14:\"payment_status\";s:23:\"App\\Enums\\PaymentStatus\";s:6:\"status\";s:21:\"App\\Enums\\OrderStatus\";s:10:\"deleted_at\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:2:{s:8:\"customer\";O:19:\"App\\Models\\Customer\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:9:\"customers\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:1;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:7:{s:2:\"id\";i:9;s:7:\"user_id\";i:15;s:6:\"gender\";s:4:\"male\";s:3:\"dob\";s:10:\"1999-05-15\";s:20:\"wishlist_share_token\";N;s:10:\"created_at\";s:19:\"2026-11-25 20:38:45\";s:10:\"updated_at\";s:19:\"2026-11-25 20:38:45\";}s:11:\"\0*\0original\";a:7:{s:2:\"id\";i:9;s:7:\"user_id\";i:15;s:6:\"gender\";s:4:\"male\";s:3:\"dob\";s:10:\"1999-05-15\";s:20:\"wishlist_share_token\";N;s:10:\"created_at\";s:19:\"2026-11-25 20:38:45\";s:10:\"updated_at\";s:19:\"2026-11-25 20:38:45\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:3:\"dob\";s:4:\"date\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:1:{s:4:\"user\";O:15:\"App\\Models\\User\":37:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:5:\"users\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:1;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:14:{s:2:\"id\";i:15;s:4:\"name\";s:14:\"Customer 9 Rao\";s:5:\"email\";s:21:\"customer9@example.com\";s:5:\"phone\";s:13:\"+919910000009\";s:17:\"email_verified_at\";s:19:\"2026-11-25 20:38:45\";s:17:\"phone_verified_at\";N;s:8:\"password\";s:60:\"$2y$10$Z0lPFEi6SwSJHDAzdKGTgeOdj/K/3oeYoAaJ8P4EARZHhAatKL7QC\";s:6:\"status\";s:6:\"active\";s:14:\"wallet_balance\";s:4:\"0.00\";s:13:\"last_login_at\";N;s:14:\"remember_token\";N;s:10:\"created_at\";s:19:\"2026-11-25 20:38:45\";s:10:\"updated_at\";s:19:\"2026-11-25 20:38:45\";s:10:\"deleted_at\";N;}s:11:\"\0*\0original\";a:14:{s:2:\"id\";i:15;s:4:\"name\";s:14:\"Customer 9 Rao\";s:5:\"email\";s:21:\"customer9@example.com\";s:5:\"phone\";s:13:\"+919910000009\";s:17:\"email_verified_at\";s:19:\"2026-11-25 20:38:45\";s:17:\"phone_verified_at\";N;s:8:\"password\";s:60:\"$2y$10$Z0lPFEi6SwSJHDAzdKGTgeOdj/K/3oeYoAaJ8P4EARZHhAatKL7QC\";s:6:\"status\";s:6:\"active\";s:14:\"wallet_balance\";s:4:\"0.00\";s:13:\"last_login_at\";N;s:14:\"remember_token\";N;s:10:\"created_at\";s:19:\"2026-11-25 20:38:45\";s:10:\"updated_at\";s:19:\"2026-11-25 20:38:45\";s:10:\"deleted_at\";N;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:6:{s:17:\"email_verified_at\";s:8:\"datetime\";s:17:\"phone_verified_at\";s:8:\"datetime\";s:13:\"last_login_at\";s:8:\"datetime\";s:8:\"password\";s:6:\"hashed\";s:6:\"status\";s:20:\"App\\Enums\\UserStatus\";s:10:\"deleted_at\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:2:{i:0;s:8:\"password\";i:1;s:14:\"remember_token\";}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:9:{i:0;s:4:\"name\";i:1;s:5:\"email\";i:2;s:5:\"phone\";i:3;s:8:\"password\";i:4;s:6:\"status\";i:5;s:14:\"wallet_balance\";i:6;s:17:\"email_verified_at\";i:7;s:17:\"phone_verified_at\";i:8;s:13:\"last_login_at\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}s:19:\"\0*\0authPasswordName\";s:8:\"password\";s:20:\"\0*\0rememberTokenName\";s:14:\"remember_token\";s:14:\"\0*\0accessToken\";N;s:16:\"\0*\0forceDeleting\";b:0;}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:4:{i:0;s:7:\"user_id\";i:1;s:6:\"gender\";i:2;s:3:\"dob\";i:3;s:20:\"wishlist_share_token\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}s:16:\"fulfilmentOrders\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:1:{i:0;O:26:\"App\\Models\\FulfilmentOrder\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:17:\"fulfilment_orders\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:1;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:22:{s:2:\"id\";i:48;s:8:\"order_id\";i:48;s:23:\"fulfilment_order_number\";s:11:\"OS-FO-00048\";s:9:\"seller_id\";i:4;s:8:\"store_id\";i:4;s:24:\"reassigned_from_store_id\";N;s:21:\"inventory_location_id\";i:4;s:15:\"fulfilment_type\";s:5:\"quick\";s:12:\"delivery_otp\";N;s:11:\"accepted_at\";N;s:9:\"packed_at\";N;s:8:\"ready_at\";N;s:6:\"status\";s:16:\"out_for_delivery\";s:8:\"subtotal\";s:8:\"85960.00\";s:17:\"commission_amount\";s:7:\"8596.00\";s:14:\"seller_payable\";s:8:\"77364.00\";s:12:\"delivery_fee\";s:4:\"0.00\";s:21:\"estimated_delivery_at\";s:19:\"2026-11-25 15:08:49\";s:12:\"delivered_at\";N;s:12:\"cancelled_at\";N;s:10:\"created_at\";s:19:\"2026-11-25 14:38:49\";s:10:\"updated_at\";s:19:\"2026-11-25 14:38:49\";}s:11:\"\0*\0original\";a:22:{s:2:\"id\";i:48;s:8:\"order_id\";i:48;s:23:\"fulfilment_order_number\";s:11:\"OS-FO-00048\";s:9:\"seller_id\";i:4;s:8:\"store_id\";i:4;s:24:\"reassigned_from_store_id\";N;s:21:\"inventory_location_id\";i:4;s:15:\"fulfilment_type\";s:5:\"quick\";s:12:\"delivery_otp\";N;s:11:\"accepted_at\";N;s:9:\"packed_at\";N;s:8:\"ready_at\";N;s:6:\"status\";s:16:\"out_for_delivery\";s:8:\"subtotal\";s:8:\"85960.00\";s:17:\"commission_amount\";s:7:\"8596.00\";s:14:\"seller_payable\";s:8:\"77364.00\";s:12:\"delivery_fee\";s:4:\"0.00\";s:21:\"estimated_delivery_at\";s:19:\"2026-11-25 15:08:49\";s:12:\"delivered_at\";N;s:12:\"cancelled_at\";N;s:10:\"created_at\";s:19:\"2026-11-25 14:38:49\";s:10:\"updated_at\";s:19:\"2026-11-25 14:38:49\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:11:{s:15:\"fulfilment_type\";s:24:\"App\\Enums\\FulfilmentType\";s:8:\"subtotal\";s:9:\"decimal:2\";s:17:\"commission_amount\";s:9:\"decimal:2\";s:14:\"seller_payable\";s:9:\"decimal:2\";s:12:\"delivery_fee\";s:9:\"decimal:2\";s:11:\"accepted_at\";s:8:\"datetime\";s:9:\"packed_at\";s:8:\"datetime\";s:8:\"ready_at\";s:8:\"datetime\";s:21:\"estimated_delivery_at\";s:8:\"datetime\";s:12:\"delivered_at\";s:8:\"datetime\";s:12:\"cancelled_at\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:3:{i:0;s:12:\"total_amount\";i:1;s:20:\"minutes_since_placed\";i:2;s:15:\"is_sla_breached\";}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:19:{i:0;s:8:\"order_id\";i:1;s:23:\"fulfilment_order_number\";i:2;s:9:\"seller_id\";i:3;s:8:\"store_id\";i:4;s:21:\"inventory_location_id\";i:5;s:15:\"fulfilment_type\";i:6;s:12:\"delivery_otp\";i:7;s:11:\"accepted_at\";i:8;s:9:\"packed_at\";i:9;s:8:\"ready_at\";i:10;s:24:\"reassigned_from_store_id\";i:11;s:6:\"status\";i:12;s:8:\"subtotal\";i:13;s:17:\"commission_amount\";i:14;s:14:\"seller_payable\";i:15;s:12:\"delivery_fee\";i:16;s:21:\"estimated_delivery_at\";i:17;s:12:\"delivered_at\";i:18;s:12:\"cancelled_at\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:13:{i:0;s:12:\"order_number\";i:1;s:11:\"customer_id\";i:2;s:16:\"address_snapshot\";i:3;s:8:\"subtotal\";i:4;s:8:\"discount\";i:5;s:12:\"delivery_fee\";i:6;s:3:\"tax\";i:7;s:5:\"total\";i:8;s:14:\"payment_method\";i:9;s:14:\"payment_status\";i:10;s:6:\"status\";i:11;s:5:\"notes\";i:12;s:15:\"idempotency_key\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}s:16:\"\0*\0forceDeleting\";b:0;}i:1;O:16:\"App\\Models\\Order\":34:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:6:\"orders\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:1;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:17:{s:2:\"id\";i:79;s:12:\"order_number\";s:12:\"OS-ORD-00079\";s:11:\"customer_id\";i:20;s:16:\"address_snapshot\";s:149:\"{\"name\":\"Customer 20 Rao\",\"phone\":\"+919910000020\",\"line1\":\"Flat #887, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}\";s:8:\"subtotal\";s:8:\"16490.00\";s:8:\"discount\";s:4:\"0.00\";s:12:\"delivery_fee\";s:4:\"0.00\";s:3:\"tax\";s:7:\"2968.20\";s:5:\"total\";s:8:\"19458.20\";s:14:\"payment_method\";s:3:\"upi\";s:14:\"payment_status\";s:7:\"pending\";s:6:\"status\";s:9:\"cancelled\";s:5:\"notes\";N;s:15:\"idempotency_key\";N;s:10:\"created_at\";s:19:\"2026-11-25 11:38:50\";s:10:\"updated_at\";s:19:\"2026-11-25 11:38:50\";s:10:\"deleted_at\";N;}s:11:\"\0*\0original\";a:17:{s:2:\"id\";i:79;s:12:\"order_number\";s:12:\"OS-ORD-00079\";s:11:\"customer_id\";i:20;s:16:\"address_snapshot\";s:149:\"{\"name\":\"Customer 20 Rao\",\"phone\":\"+919910000020\",\"line1\":\"Flat #887, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}\";s:8:\"subtotal\";s:8:\"16490.00\";s:8:\"discount\";s:4:\"0.00\";s:12:\"delivery_fee\";s:4:\"0.00\";s:3:\"tax\";s:7:\"2968.20\";s:5:\"total\";s:8:\"19458.20\";s:14:\"payment_method\";s:3:\"upi\";s:14:\"payment_status\";s:7:\"pending\";s:6:\"status\";s:9:\"cancelled\";s:5:\"notes\";N;s:15:\"idempotency_key\";N;s:10:\"created_at\";s:19:\"2026-11-25 11:38:50\";s:10:\"updated_at\";s:19:\"2026-11-25 11:38:50\";s:10:\"deleted_at\";N;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:10:{s:16:\"address_snapshot\";s:5:\"array\";s:8:\"subtotal\";s:9:\"decimal:2\";s:8:\"discount\";s:9:\"decimal:2\";s:12:\"delivery_fee\";s:9:\"decimal:2\";s:3:\"tax\";s:9:\"decimal:2\";s:5:\"total\";s:9:\"decimal:2\";s:14:\"payment_method\";s:23:\"App\\Enums\\PaymentMethod\";s:14:\"payment_status\";s:23:\"App\\Enums\\PaymentStatus\";s:6:\"status\";s:21:\"App\\Enums\\OrderStatus\";s:10:\"deleted_at\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:2:{s:8:\"customer\";O:19:\"App\\Models\\Customer\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:9:\"customers\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:1;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:7:{s:2:\"id\";i:20;s:7:\"user_id\";i:26;s:6:\"gender\";s:6:\"female\";s:3:\"dob\";s:10:\"1990-05-15\";s:20:\"wishlist_share_token\";N;s:10:\"created_at\";s:19:\"2026-11-25 20:38:48\";s:10:\"updated_at\";s:19:\"2026-11-25 20:38:48\";}s:11:\"\0*\0original\";a:7:{s:2:\"id\";i:20;s:7:\"user_id\";i:26;s:6:\"gender\";s:6:\"female\";s:3:\"dob\";s:10:\"1990-05-15\";s:20:\"wishlist_share_token\";N;s:10:\"created_at\";s:19:\"2026-11-25 20:38:48\";s:10:\"updated_at\";s:19:\"2026-11-25 20:38:48\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:3:\"dob\";s:4:\"date\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:1:{s:4:\"user\";O:15:\"App\\Models\\User\":37:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:5:\"users\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:1;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:14:{s:2:\"id\";i:26;s:4:\"name\";s:15:\"Customer 20 Rao\";s:5:\"email\";s:22:\"customer20@example.com\";s:5:\"phone\";s:13:\"+919910000020\";s:17:\"email_verified_at\";s:19:\"2026-11-25 20:38:48\";s:17:\"phone_verified_at\";N;s:8:\"password\";s:60:\"$2y$10$Z0lPFEi6SwSJHDAzdKGTgeOdj/K/3oeYoAaJ8P4EARZHhAatKL7QC\";s:6:\"status\";s:6:\"active\";s:14:\"wallet_balance\";s:4:\"0.00\";s:13:\"last_login_at\";N;s:14:\"remember_token\";N;s:10:\"created_at\";s:19:\"2026-11-25 20:38:48\";s:10:\"updated_at\";s:19:\"2026-11-25 20:38:48\";s:10:\"deleted_at\";N;}s:11:\"\0*\0original\";a:14:{s:2:\"id\";i:26;s:4:\"name\";s:15:\"Customer 20 Rao\";s:5:\"email\";s:22:\"customer20@example.com\";s:5:\"phone\";s:13:\"+919910000020\";s:17:\"email_verified_at\";s:19:\"2026-11-25 20:38:48\";s:17:\"phone_verified_at\";N;s:8:\"password\";s:60:\"$2y$10$Z0lPFEi6SwSJHDAzdKGTgeOdj/K/3oeYoAaJ8P4EARZHhAatKL7QC\";s:6:\"status\";s:6:\"active\";s:14:\"wallet_balance\";s:4:\"0.00\";s:13:\"last_login_at\";N;s:14:\"remember_token\";N;s:10:\"created_at\";s:19:\"2026-11-25 20:38:48\";s:10:\"updated_at\";s:19:\"2026-11-25 20:38:48\";s:10:\"deleted_at\";N;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:6:{s:17:\"email_verified_at\";s:8:\"datetime\";s:17:\"phone_verified_at\";s:8:\"datetime\";s:13:\"last_login_at\";s:8:\"datetime\";s:8:\"password\";s:6:\"hashed\";s:6:\"status\";s:20:\"App\\Enums\\UserStatus\";s:10:\"deleted_at\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:2:{i:0;s:8:\"password\";i:1;s:14:\"remember_token\";}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:9:{i:0;s:4:\"name\";i:1;s:5:\"email\";i:2;s:5:\"phone\";i:3;s:8:\"password\";i:4;s:6:\"status\";i:5;s:14:\"wallet_balance\";i:6;s:17:\"email_verified_at\";i:7;s:17:\"phone_verified_at\";i:8;s:13:\"last_login_at\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}s:19:\"\0*\0authPasswordName\";s:8:\"password\";s:20:\"\0*\0rememberTokenName\";s:14:\"remember_token\";s:14:\"\0*\0accessToken\";N;s:16:\"\0*\0forceDeleting\";b:0;}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:4:{i:0;s:7:\"user_id\";i:1;s:6:\"gender\";i:2;s:3:\"dob\";i:3;s:20:\"wishlist_share_token\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}s:16:\"fulfilmentOrders\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:1:{i:0;O:26:\"App\\Models\\FulfilmentOrder\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:17:\"fulfilment_orders\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:1;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:22:{s:2:\"id\";i:79;s:8:\"order_id\";i:79;s:23:\"fulfilment_order_number\";s:11:\"OS-FO-00079\";s:9:\"seller_id\";i:5;s:8:\"store_id\";i:5;s:24:\"reassigned_from_store_id\";N;s:21:\"inventory_location_id\";i:5;s:15:\"fulfilment_type\";s:8:\"standard\";s:12:\"delivery_otp\";N;s:11:\"accepted_at\";N;s:9:\"packed_at\";N;s:8:\"ready_at\";N;s:6:\"status\";s:10:\"in_transit\";s:8:\"subtotal\";s:8:\"16490.00\";s:17:\"commission_amount\";s:7:\"1649.00\";s:14:\"seller_payable\";s:8:\"14841.00\";s:12:\"delivery_fee\";s:4:\"0.00\";s:21:\"estimated_delivery_at\";s:19:\"2026-11-27 11:38:50\";s:12:\"delivered_at\";N;s:12:\"cancelled_at\";N;s:10:\"created_at\";s:19:\"2026-11-25 11:38:50\";s:10:\"updated_at\";s:19:\"2026-11-25 11:38:50\";}s:11:\"\0*\0original\";a:22:{s:2:\"id\";i:79;s:8:\"order_id\";i:79;s:23:\"fulfilment_order_number\";s:11:\"OS-FO-00079\";s:9:\"seller_id\";i:5;s:8:\"store_id\";i:5;s:24:\"reassigned_from_store_id\";N;s:21:\"inventory_location_id\";i:5;s:15:\"fulfilment_type\";s:8:\"standard\";s:12:\"delivery_otp\";N;s:11:\"accepted_at\";N;s:9:\"packed_at\";N;s:8:\"ready_at\";N;s:6:\"status\";s:10:\"in_transit\";s:8:\"subtotal\";s:8:\"16490.00\";s:17:\"commission_amount\";s:7:\"1649.00\";s:14:\"seller_payable\";s:8:\"14841.00\";s:12:\"delivery_fee\";s:4:\"0.00\";s:21:\"estimated_delivery_at\";s:19:\"2026-11-27 11:38:50\";s:12:\"delivered_at\";N;s:12:\"cancelled_at\";N;s:10:\"created_at\";s:19:\"2026-11-25 11:38:50\";s:10:\"updated_at\";s:19:\"2026-11-25 11:38:50\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:11:{s:15:\"fulfilment_type\";s:24:\"App\\Enums\\FulfilmentType\";s:8:\"subtotal\";s:9:\"decimal:2\";s:17:\"commission_amount\";s:9:\"decimal:2\";s:14:\"seller_payable\";s:9:\"decimal:2\";s:12:\"delivery_fee\";s:9:\"decimal:2\";s:11:\"accepted_at\";s:8:\"datetime\";s:9:\"packed_at\";s:8:\"datetime\";s:8:\"ready_at\";s:8:\"datetime\";s:21:\"estimated_delivery_at\";s:8:\"datetime\";s:12:\"delivered_at\";s:8:\"datetime\";s:12:\"cancelled_at\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:3:{i:0;s:12:\"total_amount\";i:1;s:20:\"minutes_since_placed\";i:2;s:15:\"is_sla_breached\";}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:19:{i:0;s:8:\"order_id\";i:1;s:23:\"fulfilment_order_number\";i:2;s:9:\"seller_id\";i:3;s:8:\"store_id\";i:4;s:21:\"inventory_location_id\";i:5;s:15:\"fulfilment_type\";i:6;s:12:\"delivery_otp\";i:7;s:11:\"accepted_at\";i:8;s:9:\"packed_at\";i:9;s:8:\"ready_at\";i:10;s:24:\"reassigned_from_store_id\";i:11;s:6:\"status\";i:12;s:8:\"subtotal\";i:13;s:17:\"commission_amount\";i:14;s:14:\"seller_payable\";i:15;s:12:\"delivery_fee\";i:16;s:21:\"estimated_delivery_at\";i:17;s:12:\"delivered_at\";i:18;s:12:\"cancelled_at\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:13:{i:0;s:12:\"order_number\";i:1;s:11:\"customer_id\";i:2;s:16:\"address_snapshot\";i:3;s:8:\"subtotal\";i:4;s:8:\"discount\";i:5;s:12:\"delivery_fee\";i:6;s:3:\"tax\";i:7;s:5:\"total\";i:8;s:14:\"payment_method\";i:9;s:14:\"payment_status\";i:10;s:6:\"status\";i:11;s:5:\"notes\";i:12;s:15:\"idempotency_key\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}s:16:\"\0*\0forceDeleting\";b:0;}i:2;O:16:\"App\\Models\\Order\":34:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:6:\"orders\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:1;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:17:{s:2:\"id\";i:19;s:12:\"order_number\";s:12:\"OS-ORD-00019\";s:11:\"customer_id\";i:20;s:16:\"address_snapshot\";s:149:\"{\"name\":\"Customer 20 Rao\",\"phone\":\"+919910000020\",\"line1\":\"Flat #856, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}\";s:8:\"subtotal\";s:8:\"85998.00\";s:8:\"discount\";s:4:\"0.00\";s:12:\"delivery_fee\";s:4:\"0.00\";s:3:\"tax\";s:8:\"15479.64\";s:5:\"total\";s:9:\"101477.64\";s:14:\"payment_method\";s:3:\"upi\";s:14:\"payment_status\";s:4:\"paid\";s:6:\"status\";s:9:\"delivered\";s:5:\"notes\";N;s:15:\"idempotency_key\";N;s:10:\"created_at\";s:19:\"2026-11-25 07:38:48\";s:10:\"updated_at\";s:19:\"2026-11-25 07:38:48\";s:10:\"deleted_at\";N;}s:11:\"\0*\0original\";a:17:{s:2:\"id\";i:19;s:12:\"order_number\";s:12:\"OS-ORD-00019\";s:11:\"customer_id\";i:20;s:16:\"address_snapshot\";s:149:\"{\"name\":\"Customer 20 Rao\",\"phone\":\"+919910000020\",\"line1\":\"Flat #856, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}\";s:8:\"subtotal\";s:8:\"85998.00\";s:8:\"discount\";s:4:\"0.00\";s:12:\"delivery_fee\";s:4:\"0.00\";s:3:\"tax\";s:8:\"15479.64\";s:5:\"total\";s:9:\"101477.64\";s:14:\"payment_method\";s:3:\"upi\";s:14:\"payment_status\";s:4:\"paid\";s:6:\"status\";s:9:\"delivered\";s:5:\"notes\";N;s:15:\"idempotency_key\";N;s:10:\"created_at\";s:19:\"2026-11-25 07:38:48\";s:10:\"updated_at\";s:19:\"2026-11-25 07:38:48\";s:10:\"deleted_at\";N;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:10:{s:16:\"address_snapshot\";s:5:\"array\";s:8:\"subtotal\";s:9:\"decimal:2\";s:8:\"discount\";s:9:\"decimal:2\";s:12:\"delivery_fee\";s:9:\"decimal:2\";s:3:\"tax\";s:9:\"decimal:2\";s:5:\"total\";s:9:\"decimal:2\";s:14:\"payment_method\";s:23:\"App\\Enums\\PaymentMethod\";s:14:\"payment_status\";s:23:\"App\\Enums\\PaymentStatus\";s:6:\"status\";s:21:\"App\\Enums\\OrderStatus\";s:10:\"deleted_at\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:2:{s:8:\"customer\";r:419;s:16:\"fulfilmentOrders\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:1:{i:0;O:26:\"App\\Models\\FulfilmentOrder\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:17:\"fulfilment_orders\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:1;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:22:{s:2:\"id\";i:19;s:8:\"order_id\";i:19;s:23:\"fulfilment_order_number\";s:11:\"OS-FO-00019\";s:9:\"seller_id\";i:5;s:8:\"store_id\";i:5;s:24:\"reassigned_from_store_id\";N;s:21:\"inventory_location_id\";i:5;s:15:\"fulfilment_type\";s:8:\"standard\";s:12:\"delivery_otp\";N;s:11:\"accepted_at\";N;s:9:\"packed_at\";N;s:8:\"ready_at\";N;s:6:\"status\";s:9:\"delivered\";s:8:\"subtotal\";s:8:\"85998.00\";s:17:\"commission_amount\";s:7:\"8599.80\";s:14:\"seller_payable\";s:8:\"77398.20\";s:12:\"delivery_fee\";s:4:\"0.00\";s:21:\"estimated_delivery_at\";s:19:\"2026-11-27 07:38:48\";s:12:\"delivered_at\";s:19:\"2026-11-26 23:38:48\";s:12:\"cancelled_at\";N;s:10:\"created_at\";s:19:\"2026-11-25 07:38:48\";s:10:\"updated_at\";s:19:\"2026-11-25 07:38:48\";}s:11:\"\0*\0original\";a:22:{s:2:\"id\";i:19;s:8:\"order_id\";i:19;s:23:\"fulfilment_order_number\";s:11:\"OS-FO-00019\";s:9:\"seller_id\";i:5;s:8:\"store_id\";i:5;s:24:\"reassigned_from_store_id\";N;s:21:\"inventory_location_id\";i:5;s:15:\"fulfilment_type\";s:8:\"standard\";s:12:\"delivery_otp\";N;s:11:\"accepted_at\";N;s:9:\"packed_at\";N;s:8:\"ready_at\";N;s:6:\"status\";s:9:\"delivered\";s:8:\"subtotal\";s:8:\"85998.00\";s:17:\"commission_amount\";s:7:\"8599.80\";s:14:\"seller_payable\";s:8:\"77398.20\";s:12:\"delivery_fee\";s:4:\"0.00\";s:21:\"estimated_delivery_at\";s:19:\"2026-11-27 07:38:48\";s:12:\"delivered_at\";s:19:\"2026-11-26 23:38:48\";s:12:\"cancelled_at\";N;s:10:\"created_at\";s:19:\"2026-11-25 07:38:48\";s:10:\"updated_at\";s:19:\"2026-11-25 07:38:48\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:11:{s:15:\"fulfilment_type\";s:24:\"App\\Enums\\FulfilmentType\";s:8:\"subtotal\";s:9:\"decimal:2\";s:17:\"commission_amount\";s:9:\"decimal:2\";s:14:\"seller_payable\";s:9:\"decimal:2\";s:12:\"delivery_fee\";s:9:\"decimal:2\";s:11:\"accepted_at\";s:8:\"datetime\";s:9:\"packed_at\";s:8:\"datetime\";s:8:\"ready_at\";s:8:\"datetime\";s:21:\"estimated_delivery_at\";s:8:\"datetime\";s:12:\"delivered_at\";s:8:\"datetime\";s:12:\"cancelled_at\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:3:{i:0;s:12:\"total_amount\";i:1;s:20:\"minutes_since_placed\";i:2;s:15:\"is_sla_breached\";}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:19:{i:0;s:8:\"order_id\";i:1;s:23:\"fulfilment_order_number\";i:2;s:9:\"seller_id\";i:3;s:8:\"store_id\";i:4;s:21:\"inventory_location_id\";i:5;s:15:\"fulfilment_type\";i:6;s:12:\"delivery_otp\";i:7;s:11:\"accepted_at\";i:8;s:9:\"packed_at\";i:9;s:8:\"ready_at\";i:10;s:24:\"reassigned_from_store_id\";i:11;s:6:\"status\";i:12;s:8:\"subtotal\";i:13;s:17:\"commission_amount\";i:14;s:14:\"seller_payable\";i:15;s:12:\"delivery_fee\";i:16;s:21:\"estimated_delivery_at\";i:17;s:12:\"delivered_at\";i:18;s:12:\"cancelled_at\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:13:{i:0;s:12:\"order_number\";i:1;s:11:\"customer_id\";i:2;s:16:\"address_snapshot\";i:3;s:8:\"subtotal\";i:4;s:8:\"discount\";i:5;s:12:\"delivery_fee\";i:6;s:3:\"tax\";i:7;s:5:\"total\";i:8;s:14:\"payment_method\";i:9;s:14:\"payment_status\";i:10;s:6:\"status\";i:11;s:5:\"notes\";i:12;s:15:\"idempotency_key\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}s:16:\"\0*\0forceDeleting\";b:0;}i:3;O:16:\"App\\Models\\Order\":34:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:6:\"orders\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:1;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:17:{s:2:\"id\";i:36;s:12:\"order_number\";s:12:\"OS-ORD-00036\";s:11:\"customer_id\";i:17;s:16:\"address_snapshot\";s:149:\"{\"name\":\"Customer 17 Rao\",\"phone\":\"+919910000017\",\"line1\":\"Flat #179, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}\";s:8:\"subtotal\";s:7:\"3299.00\";s:8:\"discount\";s:4:\"0.00\";s:12:\"delivery_fee\";s:4:\"0.00\";s:3:\"tax\";s:6:\"593.82\";s:5:\"total\";s:7:\"3892.82\";s:14:\"payment_method\";s:3:\"cod\";s:14:\"payment_status\";s:4:\"paid\";s:6:\"status\";s:9:\"delivered\";s:5:\"notes\";N;s:15:\"idempotency_key\";N;s:10:\"created_at\";s:19:\"2026-11-25 06:38:49\";s:10:\"updated_at\";s:19:\"2026-11-25 06:38:49\";s:10:\"deleted_at\";N;}s:11:\"\0*\0original\";a:17:{s:2:\"id\";i:36;s:12:\"order_number\";s:12:\"OS-ORD-00036\";s:11:\"customer_id\";i:17;s:16:\"address_snapshot\";s:149:\"{\"name\":\"Customer 17 Rao\",\"phone\":\"+919910000017\",\"line1\":\"Flat #179, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}\";s:8:\"subtotal\";s:7:\"3299.00\";s:8:\"discount\";s:4:\"0.00\";s:12:\"delivery_fee\";s:4:\"0.00\";s:3:\"tax\";s:6:\"593.82\";s:5:\"total\";s:7:\"3892.82\";s:14:\"payment_method\";s:3:\"cod\";s:14:\"payment_status\";s:4:\"paid\";s:6:\"status\";s:9:\"delivered\";s:5:\"notes\";N;s:15:\"idempotency_key\";N;s:10:\"created_at\";s:19:\"2026-11-25 06:38:49\";s:10:\"updated_at\";s:19:\"2026-11-25 06:38:49\";s:10:\"deleted_at\";N;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:10:{s:16:\"address_snapshot\";s:5:\"array\";s:8:\"subtotal\";s:9:\"decimal:2\";s:8:\"discount\";s:9:\"decimal:2\";s:12:\"delivery_fee\";s:9:\"decimal:2\";s:3:\"tax\";s:9:\"decimal:2\";s:5:\"total\";s:9:\"decimal:2\";s:14:\"payment_method\";s:23:\"App\\Enums\\PaymentMethod\";s:14:\"payment_status\";s:23:\"App\\Enums\\PaymentStatus\";s:6:\"status\";s:21:\"App\\Enums\\OrderStatus\";s:10:\"deleted_at\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:2:{s:8:\"customer\";O:19:\"App\\Models\\Customer\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:9:\"customers\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:1;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:7:{s:2:\"id\";i:17;s:7:\"user_id\";i:23;s:6:\"gender\";s:4:\"male\";s:3:\"dob\";s:10:\"1997-05-15\";s:20:\"wishlist_share_token\";N;s:10:\"created_at\";s:19:\"2026-11-25 20:38:47\";s:10:\"updated_at\";s:19:\"2026-11-25 20:38:47\";}s:11:\"\0*\0original\";a:7:{s:2:\"id\";i:17;s:7:\"user_id\";i:23;s:6:\"gender\";s:4:\"male\";s:3:\"dob\";s:10:\"1997-05-15\";s:20:\"wishlist_share_token\";N;s:10:\"created_at\";s:19:\"2026-11-25 20:38:47\";s:10:\"updated_at\";s:19:\"2026-11-25 20:38:47\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:3:\"dob\";s:4:\"date\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:1:{s:4:\"user\";O:15:\"App\\Models\\User\":37:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:5:\"users\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:1;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:14:{s:2:\"id\";i:23;s:4:\"name\";s:15:\"Customer 17 Rao\";s:5:\"email\";s:22:\"customer17@example.com\";s:5:\"phone\";s:13:\"+919910000017\";s:17:\"email_verified_at\";s:19:\"2026-11-25 20:38:47\";s:17:\"phone_verified_at\";N;s:8:\"password\";s:60:\"$2y$10$Z0lPFEi6SwSJHDAzdKGTgeOdj/K/3oeYoAaJ8P4EARZHhAatKL7QC\";s:6:\"status\";s:6:\"active\";s:14:\"wallet_balance\";s:4:\"0.00\";s:13:\"last_login_at\";N;s:14:\"remember_token\";N;s:10:\"created_at\";s:19:\"2026-11-25 20:38:47\";s:10:\"updated_at\";s:19:\"2026-11-25 20:38:47\";s:10:\"deleted_at\";N;}s:11:\"\0*\0original\";a:14:{s:2:\"id\";i:23;s:4:\"name\";s:15:\"Customer 17 Rao\";s:5:\"email\";s:22:\"customer17@example.com\";s:5:\"phone\";s:13:\"+919910000017\";s:17:\"email_verified_at\";s:19:\"2026-11-25 20:38:47\";s:17:\"phone_verified_at\";N;s:8:\"password\";s:60:\"$2y$10$Z0lPFEi6SwSJHDAzdKGTgeOdj/K/3oeYoAaJ8P4EARZHhAatKL7QC\";s:6:\"status\";s:6:\"active\";s:14:\"wallet_balance\";s:4:\"0.00\";s:13:\"last_login_at\";N;s:14:\"remember_token\";N;s:10:\"created_at\";s:19:\"2026-11-25 20:38:47\";s:10:\"updated_at\";s:19:\"2026-11-25 20:38:47\";s:10:\"deleted_at\";N;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:6:{s:17:\"email_verified_at\";s:8:\"datetime\";s:17:\"phone_verified_at\";s:8:\"datetime\";s:13:\"last_login_at\";s:8:\"datetime\";s:8:\"password\";s:6:\"hashed\";s:6:\"status\";s:20:\"App\\Enums\\UserStatus\";s:10:\"deleted_at\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:2:{i:0;s:8:\"password\";i:1;s:14:\"remember_token\";}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:9:{i:0;s:4:\"name\";i:1;s:5:\"email\";i:2;s:5:\"phone\";i:3;s:8:\"password\";i:4;s:6:\"status\";i:5;s:14:\"wallet_balance\";i:6;s:17:\"email_verified_at\";i:7;s:17:\"phone_verified_at\";i:8;s:13:\"last_login_at\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}s:19:\"\0*\0authPasswordName\";s:8:\"password\";s:20:\"\0*\0rememberTokenName\";s:14:\"remember_token\";s:14:\"\0*\0accessToken\";N;s:16:\"\0*\0forceDeleting\";b:0;}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:4:{i:0;s:7:\"user_id\";i:1;s:6:\"gender\";i:2;s:3:\"dob\";i:3;s:20:\"wishlist_share_token\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}s:16:\"fulfilmentOrders\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:1:{i:0;O:26:\"App\\Models\\FulfilmentOrder\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:17:\"fulfilment_orders\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:1;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:22:{s:2:\"id\";i:36;s:8:\"order_id\";i:36;s:23:\"fulfilment_order_number\";s:11:\"OS-FO-00036\";s:9:\"seller_id\";i:2;s:8:\"store_id\";i:2;s:24:\"reassigned_from_store_id\";N;s:21:\"inventory_location_id\";i:2;s:15:\"fulfilment_type\";s:5:\"quick\";s:12:\"delivery_otp\";N;s:11:\"accepted_at\";N;s:9:\"packed_at\";N;s:8:\"ready_at\";N;s:6:\"status\";s:9:\"delivered\";s:8:\"subtotal\";s:7:\"3299.00\";s:17:\"commission_amount\";s:6:\"329.90\";s:14:\"seller_payable\";s:7:\"2969.10\";s:12:\"delivery_fee\";s:4:\"0.00\";s:21:\"estimated_delivery_at\";s:19:\"2026-11-25 07:08:49\";s:12:\"delivered_at\";s:19:\"2026-11-25 07:03:49\";s:12:\"cancelled_at\";N;s:10:\"created_at\";s:19:\"2026-11-25 06:38:49\";s:10:\"updated_at\";s:19:\"2026-11-25 06:38:49\";}s:11:\"\0*\0original\";a:22:{s:2:\"id\";i:36;s:8:\"order_id\";i:36;s:23:\"fulfilment_order_number\";s:11:\"OS-FO-00036\";s:9:\"seller_id\";i:2;s:8:\"store_id\";i:2;s:24:\"reassigned_from_store_id\";N;s:21:\"inventory_location_id\";i:2;s:15:\"fulfilment_type\";s:5:\"quick\";s:12:\"delivery_otp\";N;s:11:\"accepted_at\";N;s:9:\"packed_at\";N;s:8:\"ready_at\";N;s:6:\"status\";s:9:\"delivered\";s:8:\"subtotal\";s:7:\"3299.00\";s:17:\"commission_amount\";s:6:\"329.90\";s:14:\"seller_payable\";s:7:\"2969.10\";s:12:\"delivery_fee\";s:4:\"0.00\";s:21:\"estimated_delivery_at\";s:19:\"2026-11-25 07:08:49\";s:12:\"delivered_at\";s:19:\"2026-11-25 07:03:49\";s:12:\"cancelled_at\";N;s:10:\"created_at\";s:19:\"2026-11-25 06:38:49\";s:10:\"updated_at\";s:19:\"2026-11-25 06:38:49\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:11:{s:15:\"fulfilment_type\";s:24:\"App\\Enums\\FulfilmentType\";s:8:\"subtotal\";s:9:\"decimal:2\";s:17:\"commission_amount\";s:9:\"decimal:2\";s:14:\"seller_payable\";s:9:\"decimal:2\";s:12:\"delivery_fee\";s:9:\"decimal:2\";s:11:\"accepted_at\";s:8:\"datetime\";s:9:\"packed_at\";s:8:\"datetime\";s:8:\"ready_at\";s:8:\"datetime\";s:21:\"estimated_delivery_at\";s:8:\"datetime\";s:12:\"delivered_at\";s:8:\"datetime\";s:12:\"cancelled_at\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:3:{i:0;s:12:\"total_amount\";i:1;s:20:\"minutes_since_placed\";i:2;s:15:\"is_sla_breached\";}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:19:{i:0;s:8:\"order_id\";i:1;s:23:\"fulfilment_order_number\";i:2;s:9:\"seller_id\";i:3;s:8:\"store_id\";i:4;s:21:\"inventory_location_id\";i:5;s:15:\"fulfilment_type\";i:6;s:12:\"delivery_otp\";i:7;s:11:\"accepted_at\";i:8;s:9:\"packed_at\";i:9;s:8:\"ready_at\";i:10;s:24:\"reassigned_from_store_id\";i:11;s:6:\"status\";i:12;s:8:\"subtotal\";i:13;s:17:\"commission_amount\";i:14;s:14:\"seller_payable\";i:15;s:12:\"delivery_fee\";i:16;s:21:\"estimated_delivery_at\";i:17;s:12:\"delivered_at\";i:18;s:12:\"cancelled_at\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:13:{i:0;s:12:\"order_number\";i:1;s:11:\"customer_id\";i:2;s:16:\"address_snapshot\";i:3;s:8:\"subtotal\";i:4;s:8:\"discount\";i:5;s:12:\"delivery_fee\";i:6;s:3:\"tax\";i:7;s:5:\"total\";i:8;s:14:\"payment_method\";i:9;s:14:\"payment_status\";i:10;s:6:\"status\";i:11;s:5:\"notes\";i:12;s:15:\"idempotency_key\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}s:16:\"\0*\0forceDeleting\";b:0;}i:4;O:16:\"App\\Models\\Order\":34:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:6:\"orders\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:1;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:17:{s:2:\"id\";i:16;s:12:\"order_number\";s:12:\"OS-ORD-00016\";s:11:\"customer_id\";i:17;s:16:\"address_snapshot\";s:149:\"{\"name\":\"Customer 17 Rao\",\"phone\":\"+919910000017\",\"line1\":\"Flat #202, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}\";s:8:\"subtotal\";s:7:\"5396.00\";s:8:\"discount\";s:4:\"0.00\";s:12:\"delivery_fee\";s:4:\"0.00\";s:3:\"tax\";s:6:\"971.28\";s:5:\"total\";s:7:\"6367.28\";s:14:\"payment_method\";s:3:\"cod\";s:14:\"payment_status\";s:7:\"pending\";s:6:\"status\";s:9:\"cancelled\";s:5:\"notes\";N;s:15:\"idempotency_key\";N;s:10:\"created_at\";s:19:\"2026-11-25 04:38:48\";s:10:\"updated_at\";s:19:\"2026-11-25 04:38:48\";s:10:\"deleted_at\";N;}s:11:\"\0*\0original\";a:17:{s:2:\"id\";i:16;s:12:\"order_number\";s:12:\"OS-ORD-00016\";s:11:\"customer_id\";i:17;s:16:\"address_snapshot\";s:149:\"{\"name\":\"Customer 17 Rao\",\"phone\":\"+919910000017\",\"line1\":\"Flat #202, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}\";s:8:\"subtotal\";s:7:\"5396.00\";s:8:\"discount\";s:4:\"0.00\";s:12:\"delivery_fee\";s:4:\"0.00\";s:3:\"tax\";s:6:\"971.28\";s:5:\"total\";s:7:\"6367.28\";s:14:\"payment_method\";s:3:\"cod\";s:14:\"payment_status\";s:7:\"pending\";s:6:\"status\";s:9:\"cancelled\";s:5:\"notes\";N;s:15:\"idempotency_key\";N;s:10:\"created_at\";s:19:\"2026-11-25 04:38:48\";s:10:\"updated_at\";s:19:\"2026-11-25 04:38:48\";s:10:\"deleted_at\";N;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:10:{s:16:\"address_snapshot\";s:5:\"array\";s:8:\"subtotal\";s:9:\"decimal:2\";s:8:\"discount\";s:9:\"decimal:2\";s:12:\"delivery_fee\";s:9:\"decimal:2\";s:3:\"tax\";s:9:\"decimal:2\";s:5:\"total\";s:9:\"decimal:2\";s:14:\"payment_method\";s:23:\"App\\Enums\\PaymentMethod\";s:14:\"payment_status\";s:23:\"App\\Enums\\PaymentStatus\";s:6:\"status\";s:21:\"App\\Enums\\OrderStatus\";s:10:\"deleted_at\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:2:{s:8:\"customer\";r:974;s:16:\"fulfilmentOrders\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:1:{i:0;O:26:\"App\\Models\\FulfilmentOrder\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:17:\"fulfilment_orders\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:1;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:22:{s:2:\"id\";i:16;s:8:\"order_id\";i:16;s:23:\"fulfilment_order_number\";s:11:\"OS-FO-00016\";s:9:\"seller_id\";i:2;s:8:\"store_id\";i:2;s:24:\"reassigned_from_store_id\";N;s:21:\"inventory_location_id\";i:2;s:15:\"fulfilment_type\";s:5:\"quick\";s:12:\"delivery_otp\";N;s:11:\"accepted_at\";N;s:9:\"packed_at\";N;s:8:\"ready_at\";N;s:6:\"status\";s:16:\"out_for_delivery\";s:8:\"subtotal\";s:7:\"5396.00\";s:17:\"commission_amount\";s:6:\"539.60\";s:14:\"seller_payable\";s:7:\"4856.40\";s:12:\"delivery_fee\";s:4:\"0.00\";s:21:\"estimated_delivery_at\";s:19:\"2026-11-25 05:08:48\";s:12:\"delivered_at\";N;s:12:\"cancelled_at\";N;s:10:\"created_at\";s:19:\"2026-11-25 04:38:48\";s:10:\"updated_at\";s:19:\"2026-11-25 04:38:48\";}s:11:\"\0*\0original\";a:22:{s:2:\"id\";i:16;s:8:\"order_id\";i:16;s:23:\"fulfilment_order_number\";s:11:\"OS-FO-00016\";s:9:\"seller_id\";i:2;s:8:\"store_id\";i:2;s:24:\"reassigned_from_store_id\";N;s:21:\"inventory_location_id\";i:2;s:15:\"fulfilment_type\";s:5:\"quick\";s:12:\"delivery_otp\";N;s:11:\"accepted_at\";N;s:9:\"packed_at\";N;s:8:\"ready_at\";N;s:6:\"status\";s:16:\"out_for_delivery\";s:8:\"subtotal\";s:7:\"5396.00\";s:17:\"commission_amount\";s:6:\"539.60\";s:14:\"seller_payable\";s:7:\"4856.40\";s:12:\"delivery_fee\";s:4:\"0.00\";s:21:\"estimated_delivery_at\";s:19:\"2026-11-25 05:08:48\";s:12:\"delivered_at\";N;s:12:\"cancelled_at\";N;s:10:\"created_at\";s:19:\"2026-11-25 04:38:48\";s:10:\"updated_at\";s:19:\"2026-11-25 04:38:48\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:11:{s:15:\"fulfilment_type\";s:24:\"App\\Enums\\FulfilmentType\";s:8:\"subtotal\";s:9:\"decimal:2\";s:17:\"commission_amount\";s:9:\"decimal:2\";s:14:\"seller_payable\";s:9:\"decimal:2\";s:12:\"delivery_fee\";s:9:\"decimal:2\";s:11:\"accepted_at\";s:8:\"datetime\";s:9:\"packed_at\";s:8:\"datetime\";s:8:\"ready_at\";s:8:\"datetime\";s:21:\"estimated_delivery_at\";s:8:\"datetime\";s:12:\"delivered_at\";s:8:\"datetime\";s:12:\"cancelled_at\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:3:{i:0;s:12:\"total_amount\";i:1;s:20:\"minutes_since_placed\";i:2;s:15:\"is_sla_breached\";}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:19:{i:0;s:8:\"order_id\";i:1;s:23:\"fulfilment_order_number\";i:2;s:9:\"seller_id\";i:3;s:8:\"store_id\";i:4;s:21:\"inventory_location_id\";i:5;s:15:\"fulfilment_type\";i:6;s:12:\"delivery_otp\";i:7;s:11:\"accepted_at\";i:8;s:9:\"packed_at\";i:9;s:8:\"ready_at\";i:10;s:24:\"reassigned_from_store_id\";i:11;s:6:\"status\";i:12;s:8:\"subtotal\";i:13;s:17:\"commission_amount\";i:14;s:14:\"seller_payable\";i:15;s:12:\"delivery_fee\";i:16;s:21:\"estimated_delivery_at\";i:17;s:12:\"delivered_at\";i:18;s:12:\"cancelled_at\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:13:{i:0;s:12:\"order_number\";i:1;s:11:\"customer_id\";i:2;s:16:\"address_snapshot\";i:3;s:8:\"subtotal\";i:4;s:8:\"discount\";i:5;s:12:\"delivery_fee\";i:6;s:3:\"tax\";i:7;s:5:\"total\";i:8;s:14:\"payment_method\";i:9;s:14:\"payment_status\";i:10;s:6:\"status\";i:11;s:5:\"notes\";i:12;s:15:\"idempotency_key\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}s:16:\"\0*\0forceDeleting\";b:0;}i:5;O:16:\"App\\Models\\Order\":34:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:6:\"orders\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:1;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:17:{s:2:\"id\";i:13;s:12:\"order_number\";s:12:\"OS-ORD-00013\";s:11:\"customer_id\";i:14;s:16:\"address_snapshot\";s:149:\"{\"name\":\"Customer 14 Rao\",\"phone\":\"+919910000014\",\"line1\":\"Flat #286, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}\";s:8:\"subtotal\";s:7:\"1299.00\";s:8:\"discount\";s:4:\"0.00\";s:12:\"delivery_fee\";s:4:\"0.00\";s:3:\"tax\";s:6:\"233.82\";s:5:\"total\";s:7:\"1532.82\";s:14:\"payment_method\";s:3:\"upi\";s:14:\"payment_status\";s:4:\"paid\";s:6:\"status\";s:10:\"processing\";s:5:\"notes\";N;s:15:\"idempotency_key\";N;s:10:\"created_at\";s:19:\"2026-11-24 23:38:48\";s:10:\"updated_at\";s:19:\"2026-11-24 23:38:48\";s:10:\"deleted_at\";N;}s:11:\"\0*\0original\";a:17:{s:2:\"id\";i:13;s:12:\"order_number\";s:12:\"OS-ORD-00013\";s:11:\"customer_id\";i:14;s:16:\"address_snapshot\";s:149:\"{\"name\":\"Customer 14 Rao\",\"phone\":\"+919910000014\",\"line1\":\"Flat #286, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}\";s:8:\"subtotal\";s:7:\"1299.00\";s:8:\"discount\";s:4:\"0.00\";s:12:\"delivery_fee\";s:4:\"0.00\";s:3:\"tax\";s:6:\"233.82\";s:5:\"total\";s:7:\"1532.82\";s:14:\"payment_method\";s:3:\"upi\";s:14:\"payment_status\";s:4:\"paid\";s:6:\"status\";s:10:\"processing\";s:5:\"notes\";N;s:15:\"idempotency_key\";N;s:10:\"created_at\";s:19:\"2026-11-24 23:38:48\";s:10:\"updated_at\";s:19:\"2026-11-24 23:38:48\";s:10:\"deleted_at\";N;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:10:{s:16:\"address_snapshot\";s:5:\"array\";s:8:\"subtotal\";s:9:\"decimal:2\";s:8:\"discount\";s:9:\"decimal:2\";s:12:\"delivery_fee\";s:9:\"decimal:2\";s:3:\"tax\";s:9:\"decimal:2\";s:5:\"total\";s:9:\"decimal:2\";s:14:\"payment_method\";s:23:\"App\\Enums\\PaymentMethod\";s:14:\"payment_status\";s:23:\"App\\Enums\\PaymentStatus\";s:6:\"status\";s:21:\"App\\Enums\\OrderStatus\";s:10:\"deleted_at\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:2:{s:8:\"customer\";O:19:\"App\\Models\\Customer\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:9:\"customers\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:1;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:7:{s:2:\"id\";i:14;s:7:\"user_id\";i:20;s:6:\"gender\";s:6:\"female\";s:3:\"dob\";s:10:\"1994-05-15\";s:20:\"wishlist_share_token\";N;s:10:\"created_at\";s:19:\"2026-11-25 20:38:46\";s:10:\"updated_at\";s:19:\"2026-11-25 20:38:46\";}s:11:\"\0*\0original\";a:7:{s:2:\"id\";i:14;s:7:\"user_id\";i:20;s:6:\"gender\";s:6:\"female\";s:3:\"dob\";s:10:\"1994-05-15\";s:20:\"wishlist_share_token\";N;s:10:\"created_at\";s:19:\"2026-11-25 20:38:46\";s:10:\"updated_at\";s:19:\"2026-11-25 20:38:46\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:3:\"dob\";s:4:\"date\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:1:{s:4:\"user\";O:15:\"App\\Models\\User\":37:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:5:\"users\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:1;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:14:{s:2:\"id\";i:20;s:4:\"name\";s:15:\"Customer 14 Rao\";s:5:\"email\";s:22:\"customer14@example.com\";s:5:\"phone\";s:13:\"+919910000014\";s:17:\"email_verified_at\";s:19:\"2026-11-25 20:38:46\";s:17:\"phone_verified_at\";N;s:8:\"password\";s:60:\"$2y$10$Z0lPFEi6SwSJHDAzdKGTgeOdj/K/3oeYoAaJ8P4EARZHhAatKL7QC\";s:6:\"status\";s:6:\"active\";s:14:\"wallet_balance\";s:4:\"0.00\";s:13:\"last_login_at\";N;s:14:\"remember_token\";N;s:10:\"created_at\";s:19:\"2026-11-25 20:38:46\";s:10:\"updated_at\";s:19:\"2026-11-25 20:38:46\";s:10:\"deleted_at\";N;}s:11:\"\0*\0original\";a:14:{s:2:\"id\";i:20;s:4:\"name\";s:15:\"Customer 14 Rao\";s:5:\"email\";s:22:\"customer14@example.com\";s:5:\"phone\";s:13:\"+919910000014\";s:17:\"email_verified_at\";s:19:\"2026-11-25 20:38:46\";s:17:\"phone_verified_at\";N;s:8:\"password\";s:60:\"$2y$10$Z0lPFEi6SwSJHDAzdKGTgeOdj/K/3oeYoAaJ8P4EARZHhAatKL7QC\";s:6:\"status\";s:6:\"active\";s:14:\"wallet_balance\";s:4:\"0.00\";s:13:\"last_login_at\";N;s:14:\"remember_token\";N;s:10:\"created_at\";s:19:\"2026-11-25 20:38:46\";s:10:\"updated_at\";s:19:\"2026-11-25 20:38:46\";s:10:\"deleted_at\";N;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:6:{s:17:\"email_verified_at\";s:8:\"datetime\";s:17:\"phone_verified_at\";s:8:\"datetime\";s:13:\"last_login_at\";s:8:\"datetime\";s:8:\"password\";s:6:\"hashed\";s:6:\"status\";s:20:\"App\\Enums\\UserStatus\";s:10:\"deleted_at\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:2:{i:0;s:8:\"password\";i:1;s:14:\"remember_token\";}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:9:{i:0;s:4:\"name\";i:1;s:5:\"email\";i:2;s:5:\"phone\";i:3;s:8:\"password\";i:4;s:6:\"status\";i:5;s:14:\"wallet_balance\";i:6;s:17:\"email_verified_at\";i:7;s:17:\"phone_verified_at\";i:8;s:13:\"last_login_at\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}s:19:\"\0*\0authPasswordName\";s:8:\"password\";s:20:\"\0*\0rememberTokenName\";s:14:\"remember_token\";s:14:\"\0*\0accessToken\";N;s:16:\"\0*\0forceDeleting\";b:0;}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:4:{i:0;s:7:\"user_id\";i:1;s:6:\"gender\";i:2;s:3:\"dob\";i:3;s:20:\"wishlist_share_token\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}s:16:\"fulfilmentOrders\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:1:{i:0;O:26:\"App\\Models\\FulfilmentOrder\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:17:\"fulfilment_orders\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:1;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:22:{s:2:\"id\";i:13;s:8:\"order_id\";i:13;s:23:\"fulfilment_order_number\";s:11:\"OS-FO-00013\";s:9:\"seller_id\";i:4;s:8:\"store_id\";i:4;s:24:\"reassigned_from_store_id\";N;s:21:\"inventory_location_id\";i:4;s:15:\"fulfilment_type\";s:8:\"standard\";s:12:\"delivery_otp\";N;s:11:\"accepted_at\";N;s:9:\"packed_at\";N;s:8:\"ready_at\";N;s:6:\"status\";s:10:\"in_transit\";s:8:\"subtotal\";s:7:\"1299.00\";s:17:\"commission_amount\";s:6:\"129.90\";s:14:\"seller_payable\";s:7:\"1169.10\";s:12:\"delivery_fee\";s:4:\"0.00\";s:21:\"estimated_delivery_at\";s:19:\"2026-11-26 23:38:48\";s:12:\"delivered_at\";N;s:12:\"cancelled_at\";N;s:10:\"created_at\";s:19:\"2026-11-24 23:38:48\";s:10:\"updated_at\";s:19:\"2026-11-24 23:38:48\";}s:11:\"\0*\0original\";a:22:{s:2:\"id\";i:13;s:8:\"order_id\";i:13;s:23:\"fulfilment_order_number\";s:11:\"OS-FO-00013\";s:9:\"seller_id\";i:4;s:8:\"store_id\";i:4;s:24:\"reassigned_from_store_id\";N;s:21:\"inventory_location_id\";i:4;s:15:\"fulfilment_type\";s:8:\"standard\";s:12:\"delivery_otp\";N;s:11:\"accepted_at\";N;s:9:\"packed_at\";N;s:8:\"ready_at\";N;s:6:\"status\";s:10:\"in_transit\";s:8:\"subtotal\";s:7:\"1299.00\";s:17:\"commission_amount\";s:6:\"129.90\";s:14:\"seller_payable\";s:7:\"1169.10\";s:12:\"delivery_fee\";s:4:\"0.00\";s:21:\"estimated_delivery_at\";s:19:\"2026-11-26 23:38:48\";s:12:\"delivered_at\";N;s:12:\"cancelled_at\";N;s:10:\"created_at\";s:19:\"2026-11-24 23:38:48\";s:10:\"updated_at\";s:19:\"2026-11-24 23:38:48\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:11:{s:15:\"fulfilment_type\";s:24:\"App\\Enums\\FulfilmentType\";s:8:\"subtotal\";s:9:\"decimal:2\";s:17:\"commission_amount\";s:9:\"decimal:2\";s:14:\"seller_payable\";s:9:\"decimal:2\";s:12:\"delivery_fee\";s:9:\"decimal:2\";s:11:\"accepted_at\";s:8:\"datetime\";s:9:\"packed_at\";s:8:\"datetime\";s:8:\"ready_at\";s:8:\"datetime\";s:21:\"estimated_delivery_at\";s:8:\"datetime\";s:12:\"delivered_at\";s:8:\"datetime\";s:12:\"cancelled_at\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:3:{i:0;s:12:\"total_amount\";i:1;s:20:\"minutes_since_placed\";i:2;s:15:\"is_sla_breached\";}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:19:{i:0;s:8:\"order_id\";i:1;s:23:\"fulfilment_order_number\";i:2;s:9:\"seller_id\";i:3;s:8:\"store_id\";i:4;s:21:\"inventory_location_id\";i:5;s:15:\"fulfilment_type\";i:6;s:12:\"delivery_otp\";i:7;s:11:\"accepted_at\";i:8;s:9:\"packed_at\";i:9;s:8:\"ready_at\";i:10;s:24:\"reassigned_from_store_id\";i:11;s:6:\"status\";i:12;s:8:\"subtotal\";i:13;s:17:\"commission_amount\";i:14;s:14:\"seller_payable\";i:15;s:12:\"delivery_fee\";i:16;s:21:\"estimated_delivery_at\";i:17;s:12:\"delivered_at\";i:18;s:12:\"cancelled_at\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:13:{i:0;s:12:\"order_number\";i:1;s:11:\"customer_id\";i:2;s:16:\"address_snapshot\";i:3;s:8:\"subtotal\";i:4;s:8:\"discount\";i:5;s:12:\"delivery_fee\";i:6;s:3:\"tax\";i:7;s:5:\"total\";i:8;s:14:\"payment_method\";i:9;s:14:\"payment_status\";i:10;s:6:\"status\";i:11;s:5:\"notes\";i:12;s:15:\"idempotency_key\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}s:16:\"\0*\0forceDeleting\";b:0;}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}s:11:\"pending_kyc\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:0:{}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}s:12:\"open_tickets\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:1:{i:0;O:24:\"App\\Models\\SupportTicket\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:15:\"support_tickets\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:12:{s:2:\"id\";i:1;s:13:\"ticket_number\";s:13:\"TKT-2026-0001\";s:7:\"user_id\";i:7;s:9:\"seller_id\";i:1;s:8:\"order_id\";i:1;s:7:\"subject\";s:48:\"Need updated GST invoice for Order #OS-ORD-00001\";s:8:\"category\";s:5:\"order\";s:8:\"priority\";s:6:\"medium\";s:6:\"status\";s:11:\"in_progress\";s:11:\"assigned_to\";N;s:10:\"created_at\";s:19:\"2026-11-25 20:38:51\";s:10:\"updated_at\";s:19:\"2026-11-25 20:38:51\";}s:11:\"\0*\0original\";a:12:{s:2:\"id\";i:1;s:13:\"ticket_number\";s:13:\"TKT-2026-0001\";s:7:\"user_id\";i:7;s:9:\"seller_id\";i:1;s:8:\"order_id\";i:1;s:7:\"subject\";s:48:\"Need updated GST invoice for Order #OS-ORD-00001\";s:8:\"category\";s:5:\"order\";s:8:\"priority\";s:6:\"medium\";s:6:\"status\";s:11:\"in_progress\";s:11:\"assigned_to\";N;s:10:\"created_at\";s:19:\"2026-11-25 20:38:51\";s:10:\"updated_at\";s:19:\"2026-11-25 20:38:51\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:8:\"priority\";s:24:\"App\\Enums\\TicketPriority\";s:6:\"status\";s:22:\"App\\Enums\\TicketStatus\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:1:{s:4:\"user\";O:15:\"App\\Models\\User\":37:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:5:\"users\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:14:{s:2:\"id\";i:7;s:4:\"name\";s:14:\"Customer 1 Rao\";s:5:\"email\";s:20:\"customer@example.com\";s:5:\"phone\";s:13:\"+919910000001\";s:17:\"email_verified_at\";s:19:\"2026-11-25 20:38:43\";s:17:\"phone_verified_at\";N;s:8:\"password\";s:60:\"$2y$10$Z0lPFEi6SwSJHDAzdKGTgeOdj/K/3oeYoAaJ8P4EARZHhAatKL7QC\";s:6:\"status\";s:6:\"active\";s:14:\"wallet_balance\";s:4:\"0.00\";s:13:\"last_login_at\";N;s:14:\"remember_token\";N;s:10:\"created_at\";s:19:\"2026-11-25 20:38:43\";s:10:\"updated_at\";s:19:\"2026-11-25 20:38:43\";s:10:\"deleted_at\";N;}s:11:\"\0*\0original\";a:14:{s:2:\"id\";i:7;s:4:\"name\";s:14:\"Customer 1 Rao\";s:5:\"email\";s:20:\"customer@example.com\";s:5:\"phone\";s:13:\"+919910000001\";s:17:\"email_verified_at\";s:19:\"2026-11-25 20:38:43\";s:17:\"phone_verified_at\";N;s:8:\"password\";s:60:\"$2y$10$Z0lPFEi6SwSJHDAzdKGTgeOdj/K/3oeYoAaJ8P4EARZHhAatKL7QC\";s:6:\"status\";s:6:\"active\";s:14:\"wallet_balance\";s:4:\"0.00\";s:13:\"last_login_at\";N;s:14:\"remember_token\";N;s:10:\"created_at\";s:19:\"2026-11-25 20:38:43\";s:10:\"updated_at\";s:19:\"2026-11-25 20:38:43\";s:10:\"deleted_at\";N;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:6:{s:17:\"email_verified_at\";s:8:\"datetime\";s:17:\"phone_verified_at\";s:8:\"datetime\";s:13:\"last_login_at\";s:8:\"datetime\";s:8:\"password\";s:6:\"hashed\";s:6:\"status\";s:20:\"App\\Enums\\UserStatus\";s:10:\"deleted_at\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:2:{i:0;s:8:\"password\";i:1;s:14:\"remember_token\";}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:9:{i:0;s:4:\"name\";i:1;s:5:\"email\";i:2;s:5:\"phone\";i:3;s:8:\"password\";i:4;s:6:\"status\";i:5;s:14:\"wallet_balance\";i:6;s:17:\"email_verified_at\";i:7;s:17:\"phone_verified_at\";i:8;s:13:\"last_login_at\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}s:19:\"\0*\0authPasswordName\";s:8:\"password\";s:20:\"\0*\0rememberTokenName\";s:14:\"remember_token\";s:14:\"\0*\0accessToken\";N;s:16:\"\0*\0forceDeleting\";b:0;}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:9:{i:0;s:13:\"ticket_number\";i:1;s:7:\"user_id\";i:2;s:9:\"seller_id\";i:3;s:8:\"order_id\";i:4;s:7:\"subject\";i:5;s:8:\"category\";i:6;s:8:\"priority\";i:7;s:6:\"status\";i:8;s:11:\"assigned_to\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}s:15:\"due_settlements\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:0:{}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}s:20:\"total_pending_payout\";d:0;s:13:\"queue_backlog\";i:2;s:11:\"failed_jobs\";i:0;s:15:\"flagged_sellers\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:0:{}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}}',1795635296),('allzone-cache-allzone_settings_all','O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:24:{s:22:\"default_commission_pct\";O:18:\"App\\Models\\Setting\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:8:\"settings\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:1;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:10:{s:2:\"id\";i:1;s:3:\"key\";s:22:\"default_commission_pct\";s:5:\"value\";s:5:\"10.00\";s:4:\"type\";s:5:\"float\";s:5:\"group\";s:10:\"commission\";s:5:\"label\";s:36:\"Default Platform Commission Rate (%)\";s:11:\"description\";s:63:\"Platform fee percentage charged on completed marketplace orders\";s:9:\"is_public\";i:0;s:10:\"created_at\";s:19:\"2026-11-25 20:38:41\";s:10:\"updated_at\";s:19:\"2026-11-25 20:38:41\";}s:11:\"\0*\0original\";a:10:{s:2:\"id\";i:1;s:3:\"key\";s:22:\"default_commission_pct\";s:5:\"value\";s:5:\"10.00\";s:4:\"type\";s:5:\"float\";s:5:\"group\";s:10:\"commission\";s:5:\"label\";s:36:\"Default Platform Commission Rate (%)\";s:11:\"description\";s:63:\"Platform fee percentage charged on completed marketplace orders\";s:9:\"is_public\";i:0;s:10:\"created_at\";s:19:\"2026-11-25 20:38:41\";s:10:\"updated_at\";s:19:\"2026-11-25 20:38:41\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:9:\"is_public\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:3:\"key\";i:1;s:5:\"value\";i:2;s:4:\"type\";i:3;s:5:\"group\";i:4;s:5:\"label\";i:5;s:11:\"description\";i:6;s:9:\"is_public\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}s:26:\"default_delivery_radius_km\";O:18:\"App\\Models\\Setting\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:8:\"settings\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:1;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:10:{s:2:\"id\";i:2;s:3:\"key\";s:26:\"default_delivery_radius_km\";s:5:\"value\";s:4:\"8.00\";s:4:\"type\";s:5:\"float\";s:5:\"group\";s:9:\"logistics\";s:5:\"label\";s:35:\"Quick Commerce Delivery Radius (km)\";s:11:\"description\";s:87:\"Maximum distance radius for physical store connect and 10-30 min hyper-local deliveries\";s:9:\"is_public\";i:1;s:10:\"created_at\";s:19:\"2026-11-25 20:38:41\";s:10:\"updated_at\";s:19:\"2026-11-25 20:38:41\";}s:11:\"\0*\0original\";a:10:{s:2:\"id\";i:2;s:3:\"key\";s:26:\"default_delivery_radius_km\";s:5:\"value\";s:4:\"8.00\";s:4:\"type\";s:5:\"float\";s:5:\"group\";s:9:\"logistics\";s:5:\"label\";s:35:\"Quick Commerce Delivery Radius (km)\";s:11:\"description\";s:87:\"Maximum distance radius for physical store connect and 10-30 min hyper-local deliveries\";s:9:\"is_public\";i:1;s:10:\"created_at\";s:19:\"2026-11-25 20:38:41\";s:10:\"updated_at\";s:19:\"2026-11-25 20:38:41\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:9:\"is_public\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:3:\"key\";i:1;s:5:\"value\";i:2;s:4:\"type\";i:3;s:5:\"group\";i:4;s:5:\"label\";i:5;s:11:\"description\";i:6;s:9:\"is_public\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}s:17:\"base_delivery_fee\";O:18:\"App\\Models\\Setting\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:8:\"settings\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:1;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:10:{s:2:\"id\";i:3;s:3:\"key\";s:17:\"base_delivery_fee\";s:5:\"value\";s:5:\"40.00\";s:4:\"type\";s:5:\"float\";s:5:\"group\";s:9:\"logistics\";s:5:\"label\";s:17:\"Base Delivery Fee\";s:11:\"description\";s:54:\"Standard starting shipping charge for local deliveries\";s:9:\"is_public\";i:1;s:10:\"created_at\";s:19:\"2026-11-25 20:38:41\";s:10:\"updated_at\";s:19:\"2026-11-25 20:38:41\";}s:11:\"\0*\0original\";a:10:{s:2:\"id\";i:3;s:3:\"key\";s:17:\"base_delivery_fee\";s:5:\"value\";s:5:\"40.00\";s:4:\"type\";s:5:\"float\";s:5:\"group\";s:9:\"logistics\";s:5:\"label\";s:17:\"Base Delivery Fee\";s:11:\"description\";s:54:\"Standard starting shipping charge for local deliveries\";s:9:\"is_public\";i:1;s:10:\"created_at\";s:19:\"2026-11-25 20:38:41\";s:10:\"updated_at\";s:19:\"2026-11-25 20:38:41\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:9:\"is_public\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:3:\"key\";i:1;s:5:\"value\";i:2;s:4:\"type\";i:3;s:5:\"group\";i:4;s:5:\"label\";i:5;s:11:\"description\";i:6;s:9:\"is_public\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}s:23:\"free_delivery_threshold\";O:18:\"App\\Models\\Setting\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:8:\"settings\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:1;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:10:{s:2:\"id\";i:4;s:3:\"key\";s:23:\"free_delivery_threshold\";s:5:\"value\";s:6:\"499.00\";s:4:\"type\";s:5:\"float\";s:5:\"group\";s:9:\"logistics\";s:5:\"label\";s:26:\"Free Delivery Cart Minimum\";s:11:\"description\";s:51:\"Cart subtotal required to qualify for free shipping\";s:9:\"is_public\";i:1;s:10:\"created_at\";s:19:\"2026-11-25 20:38:41\";s:10:\"updated_at\";s:19:\"2026-11-25 20:38:41\";}s:11:\"\0*\0original\";a:10:{s:2:\"id\";i:4;s:3:\"key\";s:23:\"free_delivery_threshold\";s:5:\"value\";s:6:\"499.00\";s:4:\"type\";s:5:\"float\";s:5:\"group\";s:9:\"logistics\";s:5:\"label\";s:26:\"Free Delivery Cart Minimum\";s:11:\"description\";s:51:\"Cart subtotal required to qualify for free shipping\";s:9:\"is_public\";i:1;s:10:\"created_at\";s:19:\"2026-11-25 20:38:41\";s:10:\"updated_at\";s:19:\"2026-11-25 20:38:41\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:9:\"is_public\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:3:\"key\";i:1;s:5:\"value\";i:2;s:4:\"type\";i:3;s:5:\"group\";i:4;s:5:\"label\";i:5;s:11:\"description\";i:6;s:9:\"is_public\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}s:19:\"order_number_prefix\";O:18:\"App\\Models\\Setting\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:8:\"settings\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:1;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:10:{s:2:\"id\";i:5;s:3:\"key\";s:19:\"order_number_prefix\";s:5:\"value\";s:3:\"AZ-\";s:4:\"type\";s:6:\"string\";s:5:\"group\";s:6:\"orders\";s:5:\"label\";s:17:\"Order Code Prefix\";s:11:\"description\";s:45:\"Prefix assigned to customer order identifiers\";s:9:\"is_public\";i:0;s:10:\"created_at\";s:19:\"2026-11-25 20:38:41\";s:10:\"updated_at\";s:19:\"2026-11-26 00:51:38\";}s:11:\"\0*\0original\";a:10:{s:2:\"id\";i:5;s:3:\"key\";s:19:\"order_number_prefix\";s:5:\"value\";s:3:\"AZ-\";s:4:\"type\";s:6:\"string\";s:5:\"group\";s:6:\"orders\";s:5:\"label\";s:17:\"Order Code Prefix\";s:11:\"description\";s:45:\"Prefix assigned to customer order identifiers\";s:9:\"is_public\";i:0;s:10:\"created_at\";s:19:\"2026-11-25 20:38:41\";s:10:\"updated_at\";s:19:\"2026-11-26 00:51:38\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:9:\"is_public\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:3:\"key\";i:1;s:5:\"value\";i:2;s:4:\"type\";i:3;s:5:\"group\";i:4;s:5:\"label\";i:5;s:11:\"description\";i:6;s:9:\"is_public\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}s:21:\"cargo_tracking_prefix\";O:18:\"App\\Models\\Setting\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:8:\"settings\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:1;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:10:{s:2:\"id\";i:6;s:3:\"key\";s:21:\"cargo_tracking_prefix\";s:5:\"value\";s:4:\"AZL-\";s:4:\"type\";s:6:\"string\";s:5:\"group\";s:5:\"cargo\";s:5:\"label\";s:20:\"Cargo Waybill Prefix\";s:11:\"description\";s:63:\"Tracking number prefix for ALLZONE Cargo logistics consignments\";s:9:\"is_public\";i:1;s:10:\"created_at\";s:19:\"2026-11-25 20:38:41\";s:10:\"updated_at\";s:19:\"2026-11-26 00:51:38\";}s:11:\"\0*\0original\";a:10:{s:2:\"id\";i:6;s:3:\"key\";s:21:\"cargo_tracking_prefix\";s:5:\"value\";s:4:\"AZL-\";s:4:\"type\";s:6:\"string\";s:5:\"group\";s:5:\"cargo\";s:5:\"label\";s:20:\"Cargo Waybill Prefix\";s:11:\"description\";s:63:\"Tracking number prefix for ALLZONE Cargo logistics consignments\";s:9:\"is_public\";i:1;s:10:\"created_at\";s:19:\"2026-11-25 20:38:41\";s:10:\"updated_at\";s:19:\"2026-11-26 00:51:38\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:9:\"is_public\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:3:\"key\";i:1;s:5:\"value\";i:2;s:4:\"type\";i:3;s:5:\"group\";i:4;s:5:\"label\";i:5;s:11:\"description\";i:6;s:9:\"is_public\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}s:19:\"fulfilment_priority\";O:18:\"App\\Models\\Setting\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:8:\"settings\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:1;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:10:{s:2:\"id\";i:7;s:3:\"key\";s:19:\"fulfilment_priority\";s:5:\"value\";s:82:\"[\"PHYSICAL_STORE_CONNECT\",\"SELLER_WAREHOUSE\",\"ALLZONE_FULFILMENT_HUB\",\"CARGO_HUB\"]\";s:4:\"type\";s:4:\"json\";s:5:\"group\";s:10:\"fulfilment\";s:5:\"label\";s:30:\"Fulfilment Node Priority Order\";s:11:\"description\";s:62:\"Order in which routing algorithm searches for stock allocation\";s:9:\"is_public\";i:0;s:10:\"created_at\";s:19:\"2026-11-25 20:38:41\";s:10:\"updated_at\";s:19:\"2026-11-26 00:51:38\";}s:11:\"\0*\0original\";a:10:{s:2:\"id\";i:7;s:3:\"key\";s:19:\"fulfilment_priority\";s:5:\"value\";s:82:\"[\"PHYSICAL_STORE_CONNECT\",\"SELLER_WAREHOUSE\",\"ALLZONE_FULFILMENT_HUB\",\"CARGO_HUB\"]\";s:4:\"type\";s:4:\"json\";s:5:\"group\";s:10:\"fulfilment\";s:5:\"label\";s:30:\"Fulfilment Node Priority Order\";s:11:\"description\";s:62:\"Order in which routing algorithm searches for stock allocation\";s:9:\"is_public\";i:0;s:10:\"created_at\";s:19:\"2026-11-25 20:38:41\";s:10:\"updated_at\";s:19:\"2026-11-26 00:51:38\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:9:\"is_public\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:3:\"key\";i:1;s:5:\"value\";i:2;s:4:\"type\";i:3;s:5:\"group\";i:4;s:5:\"label\";i:5;s:11:\"description\";i:6;s:9:\"is_public\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}s:8:\"currency\";O:18:\"App\\Models\\Setting\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:8:\"settings\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:1;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:10:{s:2:\"id\";i:8;s:3:\"key\";s:8:\"currency\";s:5:\"value\";s:3:\"INR\";s:4:\"type\";s:6:\"string\";s:5:\"group\";s:7:\"general\";s:5:\"label\";s:19:\"Store Currency Code\";s:11:\"description\";s:38:\"ISO standard 3-character currency code\";s:9:\"is_public\";i:1;s:10:\"created_at\";s:19:\"2026-11-25 20:38:41\";s:10:\"updated_at\";s:19:\"2026-11-25 20:38:41\";}s:11:\"\0*\0original\";a:10:{s:2:\"id\";i:8;s:3:\"key\";s:8:\"currency\";s:5:\"value\";s:3:\"INR\";s:4:\"type\";s:6:\"string\";s:5:\"group\";s:7:\"general\";s:5:\"label\";s:19:\"Store Currency Code\";s:11:\"description\";s:38:\"ISO standard 3-character currency code\";s:9:\"is_public\";i:1;s:10:\"created_at\";s:19:\"2026-11-25 20:38:41\";s:10:\"updated_at\";s:19:\"2026-11-25 20:38:41\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:9:\"is_public\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:3:\"key\";i:1;s:5:\"value\";i:2;s:4:\"type\";i:3;s:5:\"group\";i:4;s:5:\"label\";i:5;s:11:\"description\";i:6;s:9:\"is_public\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}s:15:\"currency_symbol\";O:18:\"App\\Models\\Setting\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:8:\"settings\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:1;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:10:{s:2:\"id\";i:9;s:3:\"key\";s:15:\"currency_symbol\";s:5:\"value\";s:3:\"₹\";s:4:\"type\";s:6:\"string\";s:5:\"group\";s:7:\"general\";s:5:\"label\";s:15:\"Currency Symbol\";s:11:\"description\";s:21:\"Visual currency glyph\";s:9:\"is_public\";i:1;s:10:\"created_at\";s:19:\"2026-11-25 20:38:41\";s:10:\"updated_at\";s:19:\"2026-11-25 20:38:41\";}s:11:\"\0*\0original\";a:10:{s:2:\"id\";i:9;s:3:\"key\";s:15:\"currency_symbol\";s:5:\"value\";s:3:\"₹\";s:4:\"type\";s:6:\"string\";s:5:\"group\";s:7:\"general\";s:5:\"label\";s:15:\"Currency Symbol\";s:11:\"description\";s:21:\"Visual currency glyph\";s:9:\"is_public\";i:1;s:10:\"created_at\";s:19:\"2026-11-25 20:38:41\";s:10:\"updated_at\";s:19:\"2026-11-25 20:38:41\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:9:\"is_public\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:3:\"key\";i:1;s:5:\"value\";i:2;s:4:\"type\";i:3;s:5:\"group\";i:4;s:5:\"label\";i:5;s:11:\"description\";i:6;s:9:\"is_public\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}s:4:\"name\";O:18:\"App\\Models\\Setting\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:8:\"settings\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:1;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:10:{s:2:\"id\";i:10;s:3:\"key\";s:4:\"name\";s:5:\"value\";s:7:\"ALLZONE\";s:4:\"type\";s:6:\"string\";s:5:\"group\";s:7:\"general\";s:5:\"label\";s:13:\"Platform Name\";s:11:\"description\";s:26:\"Brand name of the platform\";s:9:\"is_public\";i:1;s:10:\"created_at\";s:19:\"2026-11-26 00:51:38\";s:10:\"updated_at\";s:19:\"2026-11-26 00:51:38\";}s:11:\"\0*\0original\";a:10:{s:2:\"id\";i:10;s:3:\"key\";s:4:\"name\";s:5:\"value\";s:7:\"ALLZONE\";s:4:\"type\";s:6:\"string\";s:5:\"group\";s:7:\"general\";s:5:\"label\";s:13:\"Platform Name\";s:11:\"description\";s:26:\"Brand name of the platform\";s:9:\"is_public\";i:1;s:10:\"created_at\";s:19:\"2026-11-26 00:51:38\";s:10:\"updated_at\";s:19:\"2026-11-26 00:51:38\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:9:\"is_public\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:3:\"key\";i:1;s:5:\"value\";i:2;s:4:\"type\";i:3;s:5:\"group\";i:4;s:5:\"label\";i:5;s:11:\"description\";i:6;s:9:\"is_public\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}s:12:\"company_name\";O:18:\"App\\Models\\Setting\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:8:\"settings\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:1;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:10:{s:2:\"id\";i:11;s:3:\"key\";s:12:\"company_name\";s:5:\"value\";s:16:\"SK Refrigeration\";s:4:\"type\";s:6:\"string\";s:5:\"group\";s:7:\"general\";s:5:\"label\";s:18:\"Company Legal Name\";s:11:\"description\";s:32:\"Registered corporate entity name\";s:9:\"is_public\";i:1;s:10:\"created_at\";s:19:\"2026-11-26 00:51:38\";s:10:\"updated_at\";s:19:\"2026-11-26 00:51:38\";}s:11:\"\0*\0original\";a:10:{s:2:\"id\";i:11;s:3:\"key\";s:12:\"company_name\";s:5:\"value\";s:16:\"SK Refrigeration\";s:4:\"type\";s:6:\"string\";s:5:\"group\";s:7:\"general\";s:5:\"label\";s:18:\"Company Legal Name\";s:11:\"description\";s:32:\"Registered corporate entity name\";s:9:\"is_public\";i:1;s:10:\"created_at\";s:19:\"2026-11-26 00:51:38\";s:10:\"updated_at\";s:19:\"2026-11-26 00:51:38\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:9:\"is_public\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:3:\"key\";i:1;s:5:\"value\";i:2;s:4:\"type\";i:3;s:5:\"group\";i:4;s:5:\"label\";i:5;s:11:\"description\";i:6;s:9:\"is_public\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}s:15:\"company_address\";O:18:\"App\\Models\\Setting\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:8:\"settings\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:1;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:10:{s:2:\"id\";i:12;s:3:\"key\";s:15:\"company_address\";s:5:\"value\";s:71:\"Plot No 5326 Street no 1 preet nagar tajpur road Ludhiana Punjab 141010\";s:4:\"type\";s:6:\"string\";s:5:\"group\";s:7:\"general\";s:5:\"label\";s:25:\"Registered Office Address\";s:11:\"description\";s:37:\"Official corporate registered address\";s:9:\"is_public\";i:1;s:10:\"created_at\";s:19:\"2026-11-26 00:51:38\";s:10:\"updated_at\";s:19:\"2026-11-26 00:51:38\";}s:11:\"\0*\0original\";a:10:{s:2:\"id\";i:12;s:3:\"key\";s:15:\"company_address\";s:5:\"value\";s:71:\"Plot No 5326 Street no 1 preet nagar tajpur road Ludhiana Punjab 141010\";s:4:\"type\";s:6:\"string\";s:5:\"group\";s:7:\"general\";s:5:\"label\";s:25:\"Registered Office Address\";s:11:\"description\";s:37:\"Official corporate registered address\";s:9:\"is_public\";i:1;s:10:\"created_at\";s:19:\"2026-11-26 00:51:38\";s:10:\"updated_at\";s:19:\"2026-11-26 00:51:38\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:9:\"is_public\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:3:\"key\";i:1;s:5:\"value\";i:2;s:4:\"type\";i:3;s:5:\"group\";i:4;s:5:\"label\";i:5;s:11:\"description\";i:6;s:9:\"is_public\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}s:14:\"office_address\";O:18:\"App\\Models\\Setting\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:8:\"settings\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:1;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:10:{s:2:\"id\";i:13;s:3:\"key\";s:14:\"office_address\";s:5:\"value\";s:71:\"Plot No 5326 Street no 1 preet nagar tajpur road Ludhiana Punjab 141010\";s:4:\"type\";s:6:\"string\";s:5:\"group\";s:7:\"general\";s:5:\"label\";s:23:\"Business Office Address\";s:11:\"description\";s:40:\"Official business correspondence address\";s:9:\"is_public\";i:1;s:10:\"created_at\";s:19:\"2026-11-26 00:51:38\";s:10:\"updated_at\";s:19:\"2026-11-26 00:51:38\";}s:11:\"\0*\0original\";a:10:{s:2:\"id\";i:13;s:3:\"key\";s:14:\"office_address\";s:5:\"value\";s:71:\"Plot No 5326 Street no 1 preet nagar tajpur road Ludhiana Punjab 141010\";s:4:\"type\";s:6:\"string\";s:5:\"group\";s:7:\"general\";s:5:\"label\";s:23:\"Business Office Address\";s:11:\"description\";s:40:\"Official business correspondence address\";s:9:\"is_public\";i:1;s:10:\"created_at\";s:19:\"2026-11-26 00:51:38\";s:10:\"updated_at\";s:19:\"2026-11-26 00:51:38\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:9:\"is_public\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:3:\"key\";i:1;s:5:\"value\";i:2;s:4:\"type\";i:3;s:5:\"group\";i:4;s:5:\"label\";i:5;s:11:\"description\";i:6;s:9:\"is_public\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}s:13:\"company_gstin\";O:18:\"App\\Models\\Setting\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:8:\"settings\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:1;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:10:{s:2:\"id\";i:14;s:3:\"key\";s:13:\"company_gstin\";s:5:\"value\";s:15:\"03ASJPM4611Q1ZH\";s:4:\"type\";s:6:\"string\";s:5:\"group\";s:7:\"general\";s:5:\"label\";s:20:\"Company GSTIN Number\";s:11:\"description\";s:47:\"15-digit GST registration identification number\";s:9:\"is_public\";i:1;s:10:\"created_at\";s:19:\"2026-11-26 00:51:38\";s:10:\"updated_at\";s:19:\"2026-11-26 00:51:38\";}s:11:\"\0*\0original\";a:10:{s:2:\"id\";i:14;s:3:\"key\";s:13:\"company_gstin\";s:5:\"value\";s:15:\"03ASJPM4611Q1ZH\";s:4:\"type\";s:6:\"string\";s:5:\"group\";s:7:\"general\";s:5:\"label\";s:20:\"Company GSTIN Number\";s:11:\"description\";s:47:\"15-digit GST registration identification number\";s:9:\"is_public\";i:1;s:10:\"created_at\";s:19:\"2026-11-26 00:51:38\";s:10:\"updated_at\";s:19:\"2026-11-26 00:51:38\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:9:\"is_public\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:3:\"key\";i:1;s:5:\"value\";i:2;s:4:\"type\";i:3;s:5:\"group\";i:4;s:5:\"label\";i:5;s:11:\"description\";i:6;s:9:\"is_public\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}s:14:\"platform_gstin\";O:18:\"App\\Models\\Setting\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:8:\"settings\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:1;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:10:{s:2:\"id\";i:15;s:3:\"key\";s:14:\"platform_gstin\";s:5:\"value\";s:15:\"03ASJPM4611Q1ZH\";s:4:\"type\";s:6:\"string\";s:5:\"group\";s:7:\"general\";s:5:\"label\";s:14:\"Platform GSTIN\";s:11:\"description\";s:40:\"Marketplace platform GSTIN for invoicing\";s:9:\"is_public\";i:1;s:10:\"created_at\";s:19:\"2026-11-26 00:51:38\";s:10:\"updated_at\";s:19:\"2026-11-26 00:51:38\";}s:11:\"\0*\0original\";a:10:{s:2:\"id\";i:15;s:3:\"key\";s:14:\"platform_gstin\";s:5:\"value\";s:15:\"03ASJPM4611Q1ZH\";s:4:\"type\";s:6:\"string\";s:5:\"group\";s:7:\"general\";s:5:\"label\";s:14:\"Platform GSTIN\";s:11:\"description\";s:40:\"Marketplace platform GSTIN for invoicing\";s:9:\"is_public\";i:1;s:10:\"created_at\";s:19:\"2026-11-26 00:51:38\";s:10:\"updated_at\";s:19:\"2026-11-26 00:51:38\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:9:\"is_public\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:3:\"key\";i:1;s:5:\"value\";i:2;s:4:\"type\";i:3;s:5:\"group\";i:4;s:5:\"label\";i:5;s:11:\"description\";i:6;s:9:\"is_public\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}s:13:\"support_phone\";O:18:\"App\\Models\\Setting\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:8:\"settings\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:1;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:10:{s:2:\"id\";i:16;s:3:\"key\";s:13:\"support_phone\";s:5:\"value\";s:10:\"9839991773\";s:4:\"type\";s:6:\"string\";s:5:\"group\";s:7:\"general\";s:5:\"label\";s:21:\"Customer Care Hotline\";s:11:\"description\";s:41:\"Primary customer support telephone number\";s:9:\"is_public\";i:1;s:10:\"created_at\";s:19:\"2026-11-26 00:51:38\";s:10:\"updated_at\";s:19:\"2026-11-26 00:51:38\";}s:11:\"\0*\0original\";a:10:{s:2:\"id\";i:16;s:3:\"key\";s:13:\"support_phone\";s:5:\"value\";s:10:\"9839991773\";s:4:\"type\";s:6:\"string\";s:5:\"group\";s:7:\"general\";s:5:\"label\";s:21:\"Customer Care Hotline\";s:11:\"description\";s:41:\"Primary customer support telephone number\";s:9:\"is_public\";i:1;s:10:\"created_at\";s:19:\"2026-11-26 00:51:38\";s:10:\"updated_at\";s:19:\"2026-11-26 00:51:38\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:9:\"is_public\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:3:\"key\";i:1;s:5:\"value\";i:2;s:4:\"type\";i:3;s:5:\"group\";i:4;s:5:\"label\";i:5;s:11:\"description\";i:6;s:9:\"is_public\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}s:16:\"support_whatsapp\";O:18:\"App\\Models\\Setting\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:8:\"settings\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:1;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:10:{s:2:\"id\";i:17;s:3:\"key\";s:16:\"support_whatsapp\";s:5:\"value\";s:10:\"9839991773\";s:4:\"type\";s:6:\"string\";s:5:\"group\";s:7:\"general\";s:5:\"label\";s:23:\"Support WhatsApp Number\";s:11:\"description\";s:39:\"Official customer care WhatsApp contact\";s:9:\"is_public\";i:1;s:10:\"created_at\";s:19:\"2026-11-26 00:51:38\";s:10:\"updated_at\";s:19:\"2026-11-26 00:51:38\";}s:11:\"\0*\0original\";a:10:{s:2:\"id\";i:17;s:3:\"key\";s:16:\"support_whatsapp\";s:5:\"value\";s:10:\"9839991773\";s:4:\"type\";s:6:\"string\";s:5:\"group\";s:7:\"general\";s:5:\"label\";s:23:\"Support WhatsApp Number\";s:11:\"description\";s:39:\"Official customer care WhatsApp contact\";s:9:\"is_public\";i:1;s:10:\"created_at\";s:19:\"2026-11-26 00:51:38\";s:10:\"updated_at\";s:19:\"2026-11-26 00:51:38\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:9:\"is_public\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:3:\"key\";i:1;s:5:\"value\";i:2;s:4:\"type\";i:3;s:5:\"group\";i:4;s:5:\"label\";i:5;s:11:\"description\";i:6;s:9:\"is_public\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}s:13:\"support_email\";O:18:\"App\\Models\\Setting\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:8:\"settings\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:1;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:10:{s:2:\"id\";i:18;s:3:\"key\";s:13:\"support_email\";s:5:\"value\";s:34:\"gatimaan.enterprises1986@gmail.com\";s:4:\"type\";s:6:\"string\";s:5:\"group\";s:7:\"general\";s:5:\"label\";s:21:\"Support Email Address\";s:11:\"description\";s:30:\"Primary customer support inbox\";s:9:\"is_public\";i:1;s:10:\"created_at\";s:19:\"2026-11-26 00:51:38\";s:10:\"updated_at\";s:19:\"2026-11-26 00:51:38\";}s:11:\"\0*\0original\";a:10:{s:2:\"id\";i:18;s:3:\"key\";s:13:\"support_email\";s:5:\"value\";s:34:\"gatimaan.enterprises1986@gmail.com\";s:4:\"type\";s:6:\"string\";s:5:\"group\";s:7:\"general\";s:5:\"label\";s:21:\"Support Email Address\";s:11:\"description\";s:30:\"Primary customer support inbox\";s:9:\"is_public\";i:1;s:10:\"created_at\";s:19:\"2026-11-26 00:51:38\";s:10:\"updated_at\";s:19:\"2026-11-26 00:51:38\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:9:\"is_public\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:3:\"key\";i:1;s:5:\"value\";i:2;s:4:\"type\";i:3;s:5:\"group\";i:4;s:5:\"label\";i:5;s:11:\"description\";i:6;s:9:\"is_public\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}s:13:\"brand_tagline\";O:18:\"App\\Models\\Setting\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:8:\"settings\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:1;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:10:{s:2:\"id\";i:19;s:3:\"key\";s:13:\"brand_tagline\";s:5:\"value\";s:26:\"Shop Smart • Live Better\";s:4:\"type\";s:6:\"string\";s:5:\"group\";s:7:\"general\";s:5:\"label\";s:19:\"Marketplace Tagline\";s:11:\"description\";s:31:\"Official ALLZONE slogan / motto\";s:9:\"is_public\";i:1;s:10:\"created_at\";s:19:\"2026-11-26 00:51:38\";s:10:\"updated_at\";s:19:\"2026-11-26 00:51:38\";}s:11:\"\0*\0original\";a:10:{s:2:\"id\";i:19;s:3:\"key\";s:13:\"brand_tagline\";s:5:\"value\";s:26:\"Shop Smart • Live Better\";s:4:\"type\";s:6:\"string\";s:5:\"group\";s:7:\"general\";s:5:\"label\";s:19:\"Marketplace Tagline\";s:11:\"description\";s:31:\"Official ALLZONE slogan / motto\";s:9:\"is_public\";i:1;s:10:\"created_at\";s:19:\"2026-11-26 00:51:38\";s:10:\"updated_at\";s:19:\"2026-11-26 00:51:38\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:9:\"is_public\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:3:\"key\";i:1;s:5:\"value\";i:2;s:4:\"type\";i:3;s:5:\"group\";i:4;s:5:\"label\";i:5;s:11:\"description\";i:6;s:9:\"is_public\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}s:12:\"default_city\";O:18:\"App\\Models\\Setting\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:8:\"settings\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:1;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:10:{s:2:\"id\";i:20;s:3:\"key\";s:12:\"default_city\";s:5:\"value\";s:8:\"Ludhiana\";s:4:\"type\";s:6:\"string\";s:5:\"group\";s:7:\"general\";s:5:\"label\";s:24:\"Default Operational City\";s:11:\"description\";s:48:\"Default hub city for location detection fallback\";s:9:\"is_public\";i:1;s:10:\"created_at\";s:19:\"2026-11-26 00:51:38\";s:10:\"updated_at\";s:19:\"2026-11-26 00:51:38\";}s:11:\"\0*\0original\";a:10:{s:2:\"id\";i:20;s:3:\"key\";s:12:\"default_city\";s:5:\"value\";s:8:\"Ludhiana\";s:4:\"type\";s:6:\"string\";s:5:\"group\";s:7:\"general\";s:5:\"label\";s:24:\"Default Operational City\";s:11:\"description\";s:48:\"Default hub city for location detection fallback\";s:9:\"is_public\";i:1;s:10:\"created_at\";s:19:\"2026-11-26 00:51:38\";s:10:\"updated_at\";s:19:\"2026-11-26 00:51:38\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:9:\"is_public\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:3:\"key\";i:1;s:5:\"value\";i:2;s:4:\"type\";i:3;s:5:\"group\";i:4;s:5:\"label\";i:5;s:11:\"description\";i:6;s:9:\"is_public\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}s:13:\"default_state\";O:18:\"App\\Models\\Setting\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:8:\"settings\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:1;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:10:{s:2:\"id\";i:21;s:3:\"key\";s:13:\"default_state\";s:5:\"value\";s:6:\"Punjab\";s:4:\"type\";s:6:\"string\";s:5:\"group\";s:7:\"general\";s:5:\"label\";s:25:\"Default Operational State\";s:11:\"description\";s:17:\"Default hub state\";s:9:\"is_public\";i:1;s:10:\"created_at\";s:19:\"2026-11-26 00:51:38\";s:10:\"updated_at\";s:19:\"2026-11-26 00:51:38\";}s:11:\"\0*\0original\";a:10:{s:2:\"id\";i:21;s:3:\"key\";s:13:\"default_state\";s:5:\"value\";s:6:\"Punjab\";s:4:\"type\";s:6:\"string\";s:5:\"group\";s:7:\"general\";s:5:\"label\";s:25:\"Default Operational State\";s:11:\"description\";s:17:\"Default hub state\";s:9:\"is_public\";i:1;s:10:\"created_at\";s:19:\"2026-11-26 00:51:38\";s:10:\"updated_at\";s:19:\"2026-11-26 00:51:38\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:9:\"is_public\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:3:\"key\";i:1;s:5:\"value\";i:2;s:4:\"type\";i:3;s:5:\"group\";i:4;s:5:\"label\";i:5;s:11:\"description\";i:6;s:9:\"is_public\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}s:15:\"default_pincode\";O:18:\"App\\Models\\Setting\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:8:\"settings\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:1;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:10:{s:2:\"id\";i:22;s:3:\"key\";s:15:\"default_pincode\";s:5:\"value\";s:6:\"141010\";s:4:\"type\";s:6:\"string\";s:5:\"group\";s:7:\"general\";s:5:\"label\";s:15:\"Default Pincode\";s:11:\"description\";s:28:\"Default postal code fallback\";s:9:\"is_public\";i:1;s:10:\"created_at\";s:19:\"2026-11-26 00:51:38\";s:10:\"updated_at\";s:19:\"2026-11-26 00:51:38\";}s:11:\"\0*\0original\";a:10:{s:2:\"id\";i:22;s:3:\"key\";s:15:\"default_pincode\";s:5:\"value\";s:6:\"141010\";s:4:\"type\";s:6:\"string\";s:5:\"group\";s:7:\"general\";s:5:\"label\";s:15:\"Default Pincode\";s:11:\"description\";s:28:\"Default postal code fallback\";s:9:\"is_public\";i:1;s:10:\"created_at\";s:19:\"2026-11-26 00:51:38\";s:10:\"updated_at\";s:19:\"2026-11-26 00:51:38\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:9:\"is_public\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:3:\"key\";i:1;s:5:\"value\";i:2;s:4:\"type\";i:3;s:5:\"group\";i:4;s:5:\"label\";i:5;s:11:\"description\";i:6;s:9:\"is_public\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}s:7:\"tagline\";O:18:\"App\\Models\\Setting\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:8:\"settings\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:1;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:10:{s:2:\"id\";i:23;s:3:\"key\";s:7:\"tagline\";s:5:\"value\";s:26:\"Shop Smart • Live Better\";s:4:\"type\";s:6:\"string\";s:5:\"group\";s:7:\"general\";s:5:\"label\";s:7:\"Tagline\";s:11:\"description\";s:31:\"Official ALLZONE slogan / motto\";s:9:\"is_public\";i:1;s:10:\"created_at\";s:19:\"2026-11-26 00:57:49\";s:10:\"updated_at\";s:19:\"2026-11-26 00:57:49\";}s:11:\"\0*\0original\";a:10:{s:2:\"id\";i:23;s:3:\"key\";s:7:\"tagline\";s:5:\"value\";s:26:\"Shop Smart • Live Better\";s:4:\"type\";s:6:\"string\";s:5:\"group\";s:7:\"general\";s:5:\"label\";s:7:\"Tagline\";s:11:\"description\";s:31:\"Official ALLZONE slogan / motto\";s:9:\"is_public\";i:1;s:10:\"created_at\";s:19:\"2026-11-26 00:57:49\";s:10:\"updated_at\";s:19:\"2026-11-26 00:57:49\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:9:\"is_public\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:3:\"key\";i:1;s:5:\"value\";i:2;s:4:\"type\";i:3;s:5:\"group\";i:4;s:5:\"label\";i:5;s:11:\"description\";i:6;s:9:\"is_public\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}s:8:\"logo_url\";O:18:\"App\\Models\\Setting\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:8:\"settings\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:1;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:10:{s:2:\"id\";i:24;s:3:\"key\";s:8:\"logo_url\";s:5:\"value\";s:33:\"/images/allzone-official-logo.jpg\";s:4:\"type\";s:6:\"string\";s:5:\"group\";s:7:\"general\";s:5:\"label\";s:25:\"Marketplace Official Logo\";s:11:\"description\";s:25:\"Official ALLZONE logo URL\";s:9:\"is_public\";i:1;s:10:\"created_at\";s:19:\"2026-11-26 00:57:49\";s:10:\"updated_at\";s:19:\"2026-11-26 00:57:49\";}s:11:\"\0*\0original\";a:10:{s:2:\"id\";i:24;s:3:\"key\";s:8:\"logo_url\";s:5:\"value\";s:33:\"/images/allzone-official-logo.jpg\";s:4:\"type\";s:6:\"string\";s:5:\"group\";s:7:\"general\";s:5:\"label\";s:25:\"Marketplace Official Logo\";s:11:\"description\";s:25:\"Official ALLZONE logo URL\";s:9:\"is_public\";i:1;s:10:\"created_at\";s:19:\"2026-11-26 00:57:49\";s:10:\"updated_at\";s:19:\"2026-11-26 00:57:49\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:9:\"is_public\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:3:\"key\";i:1;s:5:\"value\";i:2;s:4:\"type\";i:3;s:5:\"group\";i:4;s:5:\"label\";i:5;s:11:\"description\";i:6;s:9:\"is_public\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}',1795638596),('allzone-cache-redirect_rules.map','a:0:{}',1795638545);
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `campaigns`
--

DROP TABLE IF EXISTS `campaigns`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `campaigns` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `type` varchar(50) NOT NULL DEFAULT 'seasonal',
  `starts_at` timestamp NULL DEFAULT NULL,
  `ends_at` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `campaigns_slug_unique` (`slug`),
  KEY `campaigns_is_active_index` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `campaigns`
--

LOCK TABLES `campaigns` WRITE;
/*!40000 ALTER TABLE `campaigns` DISABLE KEYS */;
/*!40000 ALTER TABLE `campaigns` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cart_items`
--

DROP TABLE IF EXISTS `cart_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cart_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `cart_id` bigint(20) unsigned NOT NULL,
  `variant_id` bigint(20) unsigned NOT NULL,
  `quantity` int(10) unsigned NOT NULL DEFAULT 1,
  `price_snapshot` decimal(12,2) DEFAULT NULL,
  `is_saved_for_later` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cart_items_cart_id_variant_id_unique` (`cart_id`,`variant_id`),
  KEY `cart_items_variant_id_foreign` (`variant_id`),
  KEY `cart_items_is_saved_for_later_index` (`is_saved_for_later`),
  CONSTRAINT `cart_items_cart_id_foreign` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `cart_items_variant_id_foreign` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cart_items`
--

LOCK TABLES `cart_items` WRITE;
/*!40000 ALTER TABLE `cart_items` DISABLE KEYS */;
INSERT INTO `cart_items` VALUES (1,2,2,2,25990.00,0,'2026-11-25 15:08:43','2026-11-25 15:08:43'),(2,3,3,2,14990.00,0,'2026-11-25 15:08:43','2026-11-25 15:08:43'),(3,4,4,2,34990.00,0,'2026-11-25 15:08:43','2026-11-25 15:08:43'),(4,5,5,2,36490.00,0,'2026-11-25 15:08:44','2026-11-25 15:08:44'),(5,6,6,2,45490.00,0,'2026-11-25 15:08:44','2026-11-25 15:08:44'),(6,7,7,2,46990.00,0,'2026-11-25 15:08:44','2026-11-25 15:08:44'),(7,8,8,2,57990.00,0,'2026-11-25 15:08:44','2026-11-25 15:08:44'),(8,9,9,2,28990.00,0,'2026-11-25 15:08:45','2026-11-25 15:08:45'),(9,10,10,2,13990.00,0,'2026-11-25 15:08:45','2026-11-25 15:08:45'),(10,11,11,2,52990.00,0,'2026-11-25 15:08:45','2026-11-25 15:08:45'),(11,12,12,2,36990.00,0,'2026-11-25 15:08:46','2026-11-25 15:08:46'),(12,13,13,2,84990.00,0,'2026-11-25 15:08:46','2026-11-25 15:08:46'),(13,14,14,2,1299.00,0,'2026-11-25 15:08:46','2026-11-25 15:08:46'),(14,15,15,2,1499.00,0,'2026-11-25 15:08:46','2026-11-25 15:08:46'),(15,16,16,2,999.00,0,'2026-11-25 15:08:47','2026-11-25 15:08:47'),(16,17,17,2,1499.00,0,'2026-11-25 15:08:47','2026-11-25 15:08:47'),(17,18,18,2,1199.00,0,'2026-11-25 15:08:47','2026-11-25 15:08:47'),(18,19,19,2,19999.00,0,'2026-11-25 15:08:47','2026-11-25 15:08:47'),(19,20,20,2,42999.00,0,'2026-11-25 15:08:48','2026-11-25 15:08:48'),(20,21,21,2,13499.00,0,'2026-11-25 15:08:48','2026-11-25 15:08:48');
/*!40000 ALTER TABLE `cart_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `carts`
--

DROP TABLE IF EXISTS `carts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `carts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `customer_id` bigint(20) unsigned DEFAULT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `session_id` varchar(100) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `coupon_code` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `carts_customer_id_foreign` (`customer_id`),
  KEY `carts_user_id_foreign` (`user_id`),
  KEY `carts_session_id_index` (`session_id`),
  KEY `carts_is_active_index` (`is_active`),
  CONSTRAINT `carts_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `carts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `carts`
--

LOCK TABLES `carts` WRITE;
/*!40000 ALTER TABLE `carts` DISABLE KEYS */;
INSERT INTO `carts` VALUES (1,NULL,NULL,'oQW17pYdV8eWfO65TGmB9weOccHD6BbXzw6PuaUX',1,NULL,'2026-11-25 15:08:14','2026-11-25 15:08:14'),(2,1,NULL,'b9892958-caf0-47f2-b0b3-688c21cf1eb4',1,NULL,'2026-11-25 15:08:43','2026-11-25 15:08:43'),(3,2,NULL,'1031d4cb-1b49-413d-b66e-483eff04528b',1,NULL,'2026-11-25 15:08:43','2026-11-25 15:08:43'),(4,3,NULL,'272bb9b3-a17d-4271-80d0-d6008694ae63',1,NULL,'2026-11-25 15:08:43','2026-11-25 15:08:43'),(5,4,NULL,'50174294-8469-46b3-b3c3-0ad3185530cf',1,NULL,'2026-11-25 15:08:44','2026-11-25 15:08:44'),(6,5,NULL,'c0e4cd7b-789e-4b14-a6ba-e55fd5b1f42a',1,NULL,'2026-11-25 15:08:44','2026-11-25 15:08:44'),(7,6,NULL,'4b9f9fd0-8e8c-4d13-bb95-9b3208446610',1,NULL,'2026-11-25 15:08:44','2026-11-25 15:08:44'),(8,7,NULL,'d4a32c81-5c35-4bf9-9775-bcecfa4425cb',1,NULL,'2026-11-25 15:08:44','2026-11-25 15:08:44'),(9,8,NULL,'ad9a0b7c-27dc-4f48-9596-f8361761969d',1,NULL,'2026-11-25 15:08:45','2026-11-25 15:08:45'),(10,9,NULL,'2f9c9874-db03-4f2a-86de-90ae6700c50a',1,NULL,'2026-11-25 15:08:45','2026-11-25 15:08:45'),(11,10,NULL,'3fd8afec-8cf1-421f-aab2-a4aa6b0f237d',1,NULL,'2026-11-25 15:08:45','2026-11-25 15:08:45'),(12,11,NULL,'77b42b90-1c8e-49ad-b5ce-159c81ca3fe4',1,NULL,'2026-11-25 15:08:46','2026-11-25 15:08:46'),(13,12,NULL,'aeaaf895-d03d-42cd-b47e-96fefe0caa06',1,NULL,'2026-11-25 15:08:46','2026-11-25 15:08:46'),(14,13,NULL,'0a42c729-c588-4774-97af-b3d9455faceb',1,NULL,'2026-11-25 15:08:46','2026-11-25 15:08:46'),(15,14,NULL,'9703335e-f014-42f0-a190-557b1144e3ce',1,NULL,'2026-11-25 15:08:46','2026-11-25 15:08:46'),(16,15,NULL,'a20febbc-06ea-4b98-a48d-5793cf5a6d23',1,NULL,'2026-11-25 15:08:47','2026-11-25 15:08:47'),(17,16,NULL,'f9d9f22f-73af-4503-a28c-d6b7be80c57d',1,NULL,'2026-11-25 15:08:47','2026-11-25 15:08:47'),(18,17,NULL,'e3b0b40d-9db0-479c-b7f5-448db5ce6f5c',1,NULL,'2026-11-25 15:08:47','2026-11-25 15:08:47'),(19,18,NULL,'0bed73e9-1eee-45a2-aed8-f5e5097b7155',1,NULL,'2026-11-25 15:08:47','2026-11-25 15:08:47'),(20,19,NULL,'7a0cbf86-1a5b-4d5f-8749-15166f5a694c',1,NULL,'2026-11-25 15:08:48','2026-11-25 15:08:48'),(21,20,NULL,'dcfd81f2-82db-4a93-b7a2-b5a4326d4b03',1,NULL,'2026-11-25 15:08:48','2026-11-25 15:08:48'),(22,NULL,2,'Bqn5JmBE6p9vbYxbwo6Sj8C4VSKoTEZWa5vahnti',1,NULL,'2026-11-25 15:33:23','2026-11-25 15:33:23'),(23,NULL,NULL,'1J7dez7XuhI1imS0aQPrekVwxgjyze0sqkTkn4aW',1,NULL,'2026-11-25 17:51:43','2026-11-25 17:51:43'),(24,NULL,1,'7cu2R6lO5LA7ft58ldUcuYnaZujJSdLSKtoGC3Qz',1,NULL,'2026-11-25 17:52:06','2026-11-25 17:52:06'),(25,NULL,NULL,'74ThZxtnmocqBIZIS0GWoy1MESA4FyL3dlyiqrjl',1,NULL,'2026-11-25 17:58:25','2026-11-25 17:58:25'),(26,NULL,NULL,'Rxbj3UXORUtapI6DLkhYT9owplIrk3Ho4PR3GhJ2',1,NULL,'2026-11-25 18:39:33','2026-11-25 18:39:33'),(27,NULL,NULL,'dJtNs6nl476Xj7ARmg8QPUqmglrcvt8XN5lOTTNY',1,NULL,'2026-11-25 19:05:28','2026-11-25 19:05:28');
/*!40000 ALTER TABLE `carts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `catalog_imports`
--

DROP TABLE IF EXISTS `catalog_imports`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `catalog_imports` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `seller_id` bigint(20) unsigned NOT NULL,
  `store_id` bigint(20) unsigned NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `type` varchar(32) NOT NULL DEFAULT 'products',
  `status` varchar(32) NOT NULL DEFAULT 'pending',
  `total_rows` int(10) unsigned NOT NULL DEFAULT 0,
  `imported_rows` int(10) unsigned NOT NULL DEFAULT 0,
  `failed_rows` int(10) unsigned NOT NULL DEFAULT 0,
  `column_mapping` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`column_mapping`)),
  `errors` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`errors`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `catalog_imports_seller_id_created_at_index` (`seller_id`,`created_at`),
  KEY `catalog_imports_store_id_status_index` (`store_id`,`status`),
  KEY `catalog_imports_status_index` (`status`),
  CONSTRAINT `catalog_imports_seller_id_foreign` FOREIGN KEY (`seller_id`) REFERENCES `sellers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `catalog_imports_store_id_foreign` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `catalog_imports`
--

LOCK TABLES `catalog_imports` WRITE;
/*!40000 ALTER TABLE `catalog_imports` DISABLE KEYS */;
/*!40000 ALTER TABLE `catalog_imports` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `parent_id` bigint(20) unsigned DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `commission_percent` decimal(5,2) DEFAULT NULL,
  `is_quick_eligible` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(10) unsigned NOT NULL DEFAULT 0,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `og_image` varchar(255) DEFAULT NULL,
  `canonical_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`),
  KEY `categories_parent_id_is_active_sort_order_index` (`parent_id`,`is_active`,`sort_order`),
  KEY `categories_is_quick_eligible_index` (`is_quick_eligible`),
  KEY `categories_is_active_index` (`is_active`),
  KEY `categories_sort_order_index` (`sort_order`),
  CONSTRAINT `categories_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,NULL,'Refrigerators & Freezers','refrigerators-freezers','categories/refrigerators-freezers.svg',5.00,0,1,1,'Refrigerators & Freezers | ALLZONE Electronics & Appliances','Shop verified Refrigerators & Freezers with brand warranty and fast delivery on ALLZONE.',NULL,NULL,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(2,NULL,'Mobiles & Smartphones','mobiles-smartphones','categories/mobiles-smartphones.svg',5.00,1,1,2,'Mobiles & Smartphones | ALLZONE Electronics & Appliances','Shop verified Mobiles & Smartphones with brand warranty and fast delivery on ALLZONE.',NULL,NULL,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(3,NULL,'Televisions','televisions','categories/televisions.svg',5.00,0,1,3,'Televisions | ALLZONE Electronics & Appliances','Shop verified Televisions with brand warranty and fast delivery on ALLZONE.',NULL,NULL,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(4,NULL,'Air Conditioners','air-conditioners','categories/air-conditioners.svg',5.00,0,1,4,'Air Conditioners | ALLZONE Electronics & Appliances','Shop verified Air Conditioners with brand warranty and fast delivery on ALLZONE.',NULL,NULL,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(5,NULL,'Laptops & Computers','laptops-computers','categories/laptops-computers.svg',5.00,0,1,5,'Laptops & Computers | ALLZONE Electronics & Appliances','Shop verified Laptops & Computers with brand warranty and fast delivery on ALLZONE.',NULL,NULL,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(6,NULL,'Audio & Headphones','audio-headphones','categories/audio-headphones.svg',8.00,0,1,6,'Audio & Headphones | ALLZONE Electronics & Appliances','Shop verified Audio & Headphones with brand warranty and fast delivery on ALLZONE.',NULL,NULL,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(7,NULL,'Home Appliances','home-appliances','categories/home-appliances.svg',5.00,0,1,7,'Home Appliances | ALLZONE Electronics & Appliances','Shop verified Home Appliances with brand warranty and fast delivery on ALLZONE.',NULL,NULL,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(8,NULL,'Computer Accessories','computer-accessories','categories/computer-accessories.svg',8.00,0,1,8,'Computer Accessories | ALLZONE Electronics & Appliances','Shop verified Computer Accessories with brand warranty and fast delivery on ALLZONE.',NULL,NULL,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(9,NULL,'Toys & Baby','toys-baby','categories/toys-early-learning.jpg',5.00,1,1,1,NULL,NULL,NULL,NULL,'2026-11-25 16:03:44','2026-11-25 16:03:44'),(10,NULL,'Fashion & Garments','fashion-garments','categories/fashion-apparel.jpg',5.00,0,1,2,NULL,NULL,NULL,NULL,'2026-11-25 16:03:44','2026-11-25 16:03:44'),(11,NULL,'Electronics','electronics','categories/mobiles-smartphones.svg',5.00,0,1,3,NULL,NULL,NULL,NULL,'2026-11-25 16:03:44','2026-11-25 16:03:44'),(12,NULL,'Home & Kitchen','home-kitchen','categories/home-kitchen.jpg',5.00,0,1,4,NULL,NULL,NULL,NULL,'2026-11-25 16:03:44','2026-11-25 16:03:44'),(13,NULL,'Grocery & FMCG','grocery-fmcg','categories/groceries-staples.jpg',5.00,1,1,5,NULL,NULL,NULL,NULL,'2026-11-25 16:03:44','2026-11-25 16:03:44'),(14,NULL,'Beauty & Personal Care','beauty-personal-care','categories/beauty-cosmetics.jpg',5.00,1,1,6,NULL,NULL,NULL,NULL,'2026-11-25 16:03:44','2026-11-25 16:03:44'),(15,NULL,'Sports & Fitness','sports-fitness','categories/smartwatches-fitness.jpg',5.00,0,1,7,NULL,NULL,NULL,NULL,'2026-11-25 16:03:44','2026-11-25 16:03:44'),(16,NULL,'Books & Stationery','books-stationery','categories/stationery-office-supplies.jpg',5.00,0,1,8,NULL,NULL,NULL,NULL,'2026-11-25 16:03:44','2026-11-25 16:03:44'),(17,NULL,'Health & Wellness','health-wellness','categories/health-wellness.jpg',5.00,1,1,9,NULL,NULL,NULL,NULL,'2026-11-25 16:03:44','2026-11-25 16:03:44');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cms_pages`
--

DROP TABLE IF EXISTS `cms_pages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cms_pages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `content` longtext NOT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cms_pages_slug_unique` (`slug`),
  KEY `cms_pages_is_active_index` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cms_pages`
--

LOCK TABLES `cms_pages` WRITE;
/*!40000 ALTER TABLE `cms_pages` DISABLE KEYS */;
INSERT INTO `cms_pages` VALUES (1,'About ALLZONE','about-us','Welcome to ALLZONE – Your Premier Multi-Vendor E-Commerce Marketplace (A Unit of SK Refrigeration).\n\nAt ALLZONE, we bridge the gap between traditional retail and modern digital commerce. Our unified platform connects customers with verified local neighborhood stores for 10-30 minute quick deliveries while providing nationwide access to trusted brands and authorized merchants.\n\nOur Mission:\nTo empower retailers with cutting-edge digital inventory tools, automated cargo logistics, and instant fulfillment capabilities while giving shoppers unparalleled speed, genuine products, and unbeatable prices.\n\nWhy ALLZONE?\n- Hyperlocal Speed: Partnering with local stores for under 30-minute delivery.\n- 100% Authenticity: Direct partnerships with authorized brand distributors.\n- Omnichannel Flexibility: Doorstep delivery, store pickup, and nationwide freight shipping.\n- Secure Payments: Protected transactions via UPI, Cards, NetBanking, and Cash on Delivery.','About Us - ALLZONE (SK Refrigeration)','Learn more about ALLZONE, an enterprise multi-vendor e-commerce marketplace operated by SK Refrigeration, connecting local stores with national commerce.',1,'2026-11-25 15:08:51','2026-11-25 15:08:51'),(2,'Privacy Policy','privacy-policy','ALLZONE / SK Refrigeration (\"ALLZONE\", \"we\", \"us\", or \"our\") is committed to protecting your personal information and privacy rights.\n\n1. Information We Collect:\n- Personal Identification: Name, phone number, email address, and delivery addresses.\n- Geolocation Data: Precise or approximate GPS coordinates collected to locate nearby stores and calculate dynamic delivery times.\n- Transaction Information: Order history, items purchased, and payment method details (we do not store raw card numbers or CVVs).\n\n2. How We Use Your Data:\n- To fulfill and deliver orders from nearby partner stores and warehouses.\n- To provide live order tracking and rider updates.\n- To detect fraud and protect the security of our platform.\n- To send important transactional notifications regarding your orders.\n\n3. Data Protection & Sharing:\nWe never sell your personal data. We only share necessary delivery information (address and contact phone) with verified fulfillment partners and delivery riders for the sole purpose of delivering your orders.\n\n4. Your Rights:\nYou may request access to, correction of, or deletion of your personal account data at any time by contacting our privacy team at privacy@allzone.in.','Privacy Policy - ALLZONE','Read ALLZONE\'s privacy policy regarding customer data protection, tracking, and compliance.',1,'2026-11-25 15:08:51','2026-11-25 15:08:51'),(3,'Terms of Service','terms-of-service','Please read these Terms of Service carefully before accessing or using ALLZONE.\n\n1. Acceptance of Terms:\nBy using ALLZONE\'s website, application, or services, you agree to be bound by these Terms and our Privacy Policy.\n\n2. User Accounts:\nYou are responsible for maintaining the confidentiality of your login credentials and for all activities that occur under your account.\n\n3. Orders and Pricing:\nAll orders placed through ALLZONE are subject to seller acceptance and product availability in the respective fulfillment location. Prices and delivery fees are clearly displayed prior to order confirmation.\n\n4. Delivery Commitments:\nHyperlocal delivery estimates (10-30 minutes) are provided based on real-time traffic and store preparation conditions. While we strive to meet every ETA, severe weather or peak rush may cause minor delays.\n\n5. Merchant Marketplace:\nALLZONE facilitates transactions between customers and registered independent sellers. Each merchant is responsible for item quality, warranties, and regulatory compliance.','Terms & Conditions of Service - ALLZONE','Terms and conditions governing the use of ALLZONE web and mobile applications.',1,'2026-11-25 15:08:51','2026-11-25 15:08:51'),(4,'Returns & Cancellation Policy','returns-and-cancellation','At ALLZONE, customer satisfaction is our top priority. We offer a transparent, customer-first return and refund experience.\n\n1. Cancellation:\n- Orders can be cancelled at any time before dispatch or packaging begins directly from the \'My Orders\' section.\n- For Quick Commerce orders, cancellations must be made within 2 minutes of placement due to rapid picking and dispatch.\n\n2. Return Window:\n- General Merchandise & Electronics: 7 days from delivery date.\n- Perishables, Dairy & Fresh Groceries: Immediate inspection upon delivery; returns accepted on the spot or within 24 hours if damaged/spoiled.\n\n3. Refund Processing:\n- Instant refunds for UPI and wallet payments within 2-4 hours of return approval.\n- Credit/Debit cards & NetBanking: 3-5 business days as per banking standards.\n- Cash on Delivery orders: Refund credited directly to your bank account or store wallet.','Returns, Refunds & Cancellations - ALLZONE','Information on our hassle-free 7-day return policy and order cancellation guidelines.',1,'2026-11-25 15:08:51','2026-11-25 15:08:51'),(5,'Shipping & Delivery Policy','shipping-policy','ALLZONE operates a hybrid fulfillment model ensuring lightning-fast delivery across Indian cities.\n\n1. Quick Commerce Delivery (10-30 Mins):\n- Sourced directly from local neighborhood shops and dark store hubs within an 8 km radius.\n- Real-time GPS tracking of your delivery rider from store pickup to your doorstep.\n\n2. Standard Marketplace Delivery (1-3 Days):\n- Dispatched from regional warehouses or brand headquarters via our ALLZONE Cargo logistics network.\n- Comprehensive SMS and WhatsApp updates at every stage of transit.\n\n3. Shipping Charges:\n- Free delivery on orders exceeding the threshold (currently ₹499).\n- Standard nominal delivery fee of ₹40 applies on orders below the threshold.\n- No hidden charges or packaging surcharges.','Shipping & Delivery Guidelines - ALLZONE','Details on express quick commerce delivery, standard courier delivery, and shipping fees.',1,'2026-11-25 15:08:51','2026-11-25 15:08:51'),(6,'Help & Customer Support Desk','help-support','Need help with an order or have questions about ALLZONE?\n\nOur customer care team is available 24/7 to assist you.\n\nContact Channels:\n- Toll-Free Hotline: 1800-ALLZONE\n- Email Support: support@allzone.in\n- Merchant Queries: sellers@allzone.in\n- Rider Inquiries: riders@allzone.in\n\nFrequently Asked Questions:\nQ: How do I track my active order?\nA: Go to \'My Orders\' in your account menu or click the live tracking link sent via SMS.\n\nQ: Can I change my delivery address after placing an order?\nA: If your order has not been dispatched, you can update the address from your order details page or by contacting customer support.\n\nQ: What payment methods are supported?\nA: We accept UPI (Google Pay, PhonePe, Paytm), Visa/Mastercard/RuPay credit & debit cards, NetBanking, and Cash on Delivery (COD).','Customer Support & Help Center - ALLZONE','Get in touch with ALLZONE support for order queries, returns, and merchant assistance.',1,'2026-11-25 15:08:51','2026-11-25 15:08:51'),(7,'Security & Trust Center','security','At ALLZONE, security and customer trust form the bedrock of our retail experience.\n\n1. Payment Security:\n- End-to-end 256-bit SSL encryption across all web and mobile endpoints.\n- PCI-DSS Level 1 compliant payment gateway integrations.\n- Mandatory Two-Factor Authentication (2FA) and OTP verification for all financial transactions.\n\n2. Seller Verification:\n- Every merchant on the ALLZONE network undergoes rigorous GSTIN, PAN, and bank penny-drop verification before listing items.\n- Random catalog quality audits ensure that counterfeit or substandard products are strictly banned.\n\n3. Delivery Security:\n- Secure OTP-based delivery handshakes ensure your package is handed only to you.\n- Tamper-evident packaging on all marketplace shipments.','Security, Fraud Prevention & Trust - ALLZONE','How ALLZONE protects your data, verifies sellers, and secures financial transactions.',1,'2026-11-25 15:08:51','2026-11-25 15:08:51'),(8,'Contact Us','contact-us','Get in touch with ALLZONE (A Unit of SK Refrigeration).\n\nCorporate Office:\nALLZONE / SK Refrigeration\nIndia\n\nSupport Email: support@allzone.in\nPress & Media: press@allzone.in\nPartnerships: business@allzone.in\nToll-Free Customer Hotline: 1800-ALLZONE','Contact Us - ALLZONE / SK Refrigeration','Official contact details and corporate office address of ALLZONE (SK Refrigeration).',1,'2026-11-25 15:08:51','2026-11-25 15:08:51');
/*!40000 ALTER TABLE `cms_pages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cod_remittances`
--

DROP TABLE IF EXISTS `cod_remittances`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cod_remittances` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `shipment_id` bigint(20) unsigned DEFAULT NULL,
  `seller_id` bigint(20) unsigned NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `status` varchar(32) NOT NULL DEFAULT 'pending',
  `collected_at` timestamp NULL DEFAULT NULL,
  `remitted_at` timestamp NULL DEFAULT NULL,
  `reference` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `cod_remittances_shipment_id_foreign` (`shipment_id`),
  KEY `cod_remittances_seller_id_status_index` (`seller_id`,`status`),
  KEY `cod_remittances_status_index` (`status`),
  KEY `cod_remittances_reference_index` (`reference`),
  CONSTRAINT `cod_remittances_seller_id_foreign` FOREIGN KEY (`seller_id`) REFERENCES `sellers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `cod_remittances_shipment_id_foreign` FOREIGN KEY (`shipment_id`) REFERENCES `shipments` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cod_remittances`
--

LOCK TABLES `cod_remittances` WRITE;
/*!40000 ALTER TABLE `cod_remittances` DISABLE KEYS */;
/*!40000 ALTER TABLE `cod_remittances` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `commission_entries`
--

DROP TABLE IF EXISTS `commission_entries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `commission_entries` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `fulfilment_order_id` bigint(20) unsigned NOT NULL,
  `rule_id` bigint(20) unsigned DEFAULT NULL,
  `base_amount` decimal(12,2) NOT NULL,
  `commission` decimal(12,2) NOT NULL,
  `tax_on_commission` decimal(12,2) NOT NULL DEFAULT 0.00,
  `gateway_fee` decimal(12,2) NOT NULL DEFAULT 0.00,
  `shipping_adjustment` decimal(12,2) NOT NULL DEFAULT 0.00,
  `net_payable` decimal(12,2) NOT NULL,
  `entry_type` varchar(32) NOT NULL DEFAULT 'standard',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `commission_entries_rule_id_foreign` (`rule_id`),
  KEY `commission_entries_fulfilment_order_id_index` (`fulfilment_order_id`),
  KEY `commission_entries_entry_type_index` (`entry_type`),
  CONSTRAINT `commission_entries_fulfilment_order_id_foreign` FOREIGN KEY (`fulfilment_order_id`) REFERENCES `fulfilment_orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `commission_entries_rule_id_foreign` FOREIGN KEY (`rule_id`) REFERENCES `commission_rules` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=101 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `commission_entries`
--

LOCK TABLES `commission_entries` WRITE;
/*!40000 ALTER TABLE `commission_entries` DISABLE KEYS */;
INSERT INTO `commission_entries` VALUES (1,1,NULL,75970.00,7597.00,0.00,1519.40,0.00,68373.00,'standard',NULL,'2026-11-04 18:08:48','2026-11-04 18:08:48'),(2,2,NULL,99960.00,9996.00,0.00,1999.20,0.00,89964.00,'standard',NULL,'2026-11-12 20:08:48','2026-11-12 20:08:48'),(3,3,NULL,142960.00,14296.00,0.00,2859.20,0.00,128664.00,'standard',NULL,'2026-11-17 19:08:48','2026-11-17 19:08:48'),(4,4,NULL,257940.00,25794.00,0.00,5158.80,0.00,232146.00,'standard',NULL,'2026-11-11 14:08:48','2026-11-11 14:08:48'),(5,5,NULL,300940.00,30094.00,0.00,6018.80,0.00,270846.00,'standard',NULL,'2026-11-20 09:08:48','2026-11-20 09:08:48'),(6,6,NULL,209960.00,20996.00,0.00,4199.20,0.00,188964.00,'standard',NULL,'2026-11-17 18:08:48','2026-11-17 18:08:48'),(7,7,NULL,158960.00,15896.00,0.00,3179.20,0.00,143064.00,'standard',NULL,'2026-11-12 16:08:48','2026-11-12 16:08:48'),(8,8,NULL,28990.00,2899.00,0.00,579.80,0.00,26091.00,'standard',NULL,'2026-11-13 18:08:48','2026-11-13 18:08:48'),(9,9,NULL,13990.00,1399.00,0.00,279.80,0.00,12591.00,'standard',NULL,'2026-11-22 22:08:48','2026-11-22 22:08:48'),(10,10,NULL,142970.00,14297.00,0.00,2859.40,0.00,128673.00,'standard',NULL,'2026-11-19 19:08:48','2026-11-19 19:08:48'),(11,11,NULL,73980.00,7398.00,0.00,1479.60,0.00,66582.00,'standard',NULL,'2026-11-08 02:08:48','2026-11-08 02:08:48'),(12,12,NULL,171279.00,17127.90,0.00,3425.58,0.00,154151.10,'standard',NULL,'2026-11-24 07:08:48','2026-11-24 07:08:48'),(13,13,NULL,1299.00,129.90,0.00,25.98,0.00,1169.10,'standard',NULL,'2026-11-24 18:08:48','2026-11-24 18:08:48'),(14,14,NULL,3997.00,399.70,0.00,79.94,0.00,3597.30,'standard',NULL,'2026-11-21 02:08:48','2026-11-21 02:08:48'),(15,15,NULL,6195.00,619.50,0.00,123.90,0.00,5575.50,'standard',NULL,'2026-11-24 08:08:48','2026-11-24 08:08:48'),(16,16,NULL,5396.00,539.60,0.00,107.92,0.00,4856.40,'standard',NULL,'2026-11-24 23:08:48','2026-11-24 23:08:48'),(17,17,NULL,42396.00,4239.60,0.00,847.92,0.00,38156.40,'standard',NULL,'2026-11-11 17:08:48','2026-11-11 17:08:48'),(18,18,NULL,39998.00,3999.80,0.00,799.96,0.00,35998.20,'standard',NULL,'2026-11-15 11:08:48','2026-11-15 11:08:48'),(19,19,NULL,85998.00,8599.80,0.00,1719.96,0.00,77398.20,'standard',NULL,'2026-11-25 02:08:48','2026-11-25 02:08:48'),(20,20,NULL,13499.00,1349.90,0.00,269.98,0.00,12149.10,'standard',NULL,'2026-11-20 18:08:48','2026-11-20 18:08:48'),(21,21,NULL,141179.00,14117.90,0.00,2823.58,0.00,127061.10,'standard',NULL,'2026-11-23 18:08:48','2026-11-23 18:08:48'),(22,22,NULL,315940.00,31594.00,0.00,6318.80,0.00,284346.00,'standard',NULL,'2026-10-27 09:08:48','2026-10-27 09:08:48'),(23,23,NULL,233940.00,23394.00,0.00,4678.80,0.00,210546.00,'standard',NULL,'2026-11-01 18:08:48','2026-11-01 18:08:48'),(24,24,NULL,111459.00,11145.90,0.00,2229.18,0.00,100313.10,'standard',NULL,'2026-11-22 13:08:48','2026-11-22 13:08:48'),(25,25,NULL,72978.00,7297.80,0.00,1459.56,0.00,65680.20,'standard',NULL,'2026-10-28 20:08:49','2026-10-28 20:08:49'),(26,26,NULL,7499.00,749.90,0.00,149.98,0.00,6749.10,'standard',NULL,'2026-11-18 23:08:49','2026-11-18 23:08:49'),(27,27,NULL,35175.00,3517.50,0.00,703.50,0.00,31657.50,'standard',NULL,'2026-11-15 14:08:49','2026-11-15 14:08:49'),(28,28,NULL,6892.00,689.20,0.00,137.84,0.00,6202.80,'standard',NULL,'2026-11-14 03:08:49','2026-11-14 03:08:49'),(29,29,NULL,6996.00,699.60,0.00,139.92,0.00,6296.40,'standard',NULL,'2026-11-05 10:08:49','2026-11-05 10:08:49'),(30,30,NULL,35086.00,3508.60,0.00,701.72,0.00,31577.40,'standard',NULL,'2026-11-19 23:08:49','2026-11-19 23:08:49'),(31,31,NULL,45978.00,4597.80,0.00,919.56,0.00,41380.20,'standard',NULL,'2026-11-23 13:08:49','2026-11-23 13:08:49'),(32,32,NULL,15490.00,1549.00,0.00,309.80,0.00,13941.00,'standard',NULL,'2026-10-29 21:08:49','2026-10-29 21:08:49'),(33,33,NULL,78169.00,7816.90,0.00,1563.38,0.00,70352.10,'standard',NULL,'2026-11-01 11:08:49','2026-11-01 11:08:49'),(34,34,NULL,93568.00,9356.80,0.00,1871.36,0.00,84211.20,'standard',NULL,'2026-10-31 18:08:49','2026-10-31 18:08:49'),(35,35,NULL,44578.00,4457.80,0.00,891.56,0.00,40120.20,'standard',NULL,'2026-11-16 03:08:49','2026-11-16 03:08:49'),(36,36,NULL,3299.00,329.90,0.00,65.98,0.00,2969.10,'standard',NULL,'2026-11-25 01:08:49','2026-11-25 01:08:49'),(37,37,NULL,1499.00,149.90,0.00,29.98,0.00,1349.10,'standard',NULL,'2026-11-08 13:08:49','2026-11-08 13:08:49'),(38,38,NULL,48970.00,4897.00,0.00,979.40,0.00,44073.00,'standard',NULL,'2026-11-18 18:08:49','2026-11-18 18:08:49'),(39,39,NULL,57470.00,5747.00,0.00,1149.40,0.00,51723.00,'standard',NULL,'2026-11-10 08:08:49','2026-11-10 08:08:49'),(40,40,NULL,89960.00,8996.00,0.00,1799.20,0.00,80964.00,'standard',NULL,'2026-11-07 02:08:49','2026-11-07 02:08:49'),(41,41,NULL,40980.00,4098.00,0.00,819.60,0.00,36882.00,'standard',NULL,'2026-11-12 22:08:49','2026-11-12 22:08:49'),(42,42,NULL,14990.00,1499.00,0.00,299.80,0.00,13491.00,'standard',NULL,'2026-11-01 20:08:49','2026-11-01 20:08:49'),(43,43,NULL,116970.00,11697.00,0.00,2339.40,0.00,105273.00,'standard',NULL,'2026-11-04 08:08:49','2026-11-04 08:08:49'),(44,44,NULL,81980.00,8198.00,0.00,1639.60,0.00,73782.00,'standard',NULL,'2026-11-21 09:08:49','2026-11-21 09:08:49'),(45,45,NULL,253950.00,25395.00,0.00,5079.00,0.00,228555.00,'standard',NULL,'2026-11-02 18:08:49','2026-11-02 18:08:49'),(46,46,NULL,104980.00,10498.00,0.00,2099.60,0.00,94482.00,'standard',NULL,'2026-11-07 05:08:49','2026-11-07 05:08:49'),(47,47,NULL,173960.00,17396.00,0.00,3479.20,0.00,156564.00,'standard',NULL,'2026-11-18 06:08:49','2026-11-18 06:08:49'),(48,48,NULL,85960.00,8596.00,0.00,1719.20,0.00,77364.00,'standard',NULL,'2026-11-25 09:08:49','2026-11-25 09:08:49'),(49,49,NULL,117960.00,11796.00,0.00,2359.20,0.00,106164.00,'standard',NULL,'2026-10-28 07:08:49','2026-10-28 07:08:49'),(50,50,NULL,52990.00,5299.00,0.00,1059.80,0.00,47691.00,'standard',NULL,'2026-11-22 21:08:49','2026-11-22 21:08:49'),(51,51,NULL,121980.00,12198.00,0.00,2439.60,0.00,109782.00,'standard',NULL,'2026-11-04 23:08:49','2026-11-04 23:08:49'),(52,52,NULL,172578.00,17257.80,0.00,3451.56,0.00,155320.20,'standard',NULL,'2026-10-29 09:08:49','2026-10-29 09:08:49'),(53,53,NULL,4297.00,429.70,0.00,85.94,0.00,3867.30,'standard',NULL,'2026-11-03 10:08:49','2026-11-03 10:08:49'),(54,54,NULL,6495.00,649.50,0.00,129.90,0.00,5845.50,'standard',NULL,'2026-11-10 22:08:49','2026-11-10 22:08:49'),(55,55,NULL,5895.00,589.50,0.00,117.90,0.00,5305.50,'standard',NULL,'2026-11-09 12:08:49','2026-11-09 12:08:49'),(56,56,NULL,2998.00,299.80,0.00,59.96,0.00,2698.20,'standard',NULL,'2026-11-13 14:08:49','2026-11-13 14:08:49'),(57,57,NULL,21198.00,2119.80,0.00,423.96,0.00,19078.20,'standard',NULL,'2026-11-24 08:08:49','2026-11-24 08:08:49'),(58,58,NULL,89996.00,8999.60,0.00,1799.92,0.00,80996.40,'standard',NULL,'2026-11-01 14:08:49','2026-11-01 14:08:49'),(59,59,NULL,85998.00,8599.80,0.00,1719.96,0.00,77398.20,'standard',NULL,'2026-11-13 18:08:50','2026-11-13 18:08:50'),(60,60,NULL,99386.00,9938.60,0.00,1987.72,0.00,89447.40,'standard',NULL,'2026-11-09 18:08:50','2026-11-09 18:08:50'),(61,61,NULL,2398.00,239.80,0.00,47.96,0.00,2158.20,'standard',NULL,'2026-10-29 12:08:50','2026-10-29 12:08:50'),(62,62,NULL,139980.00,13998.00,0.00,2799.60,0.00,125982.00,'standard',NULL,'2026-11-18 13:08:50','2026-11-18 13:08:50'),(63,63,NULL,152970.00,15297.00,0.00,3059.40,0.00,137673.00,'standard',NULL,'2026-11-09 04:08:50','2026-11-09 04:08:50'),(64,64,NULL,22990.00,2299.00,0.00,459.80,0.00,20691.00,'standard',NULL,'2026-11-08 00:08:50','2026-11-08 00:08:50'),(65,65,NULL,36489.00,3648.90,0.00,729.78,0.00,32840.10,'standard',NULL,'2026-11-12 21:08:50','2026-11-12 21:08:50'),(66,66,NULL,33683.00,3368.30,0.00,673.66,0.00,30314.70,'standard',NULL,'2026-11-12 04:08:50','2026-11-12 04:08:50'),(67,67,NULL,23278.00,2327.80,0.00,465.56,0.00,20950.20,'standard',NULL,'2026-11-02 20:08:50','2026-11-02 20:08:50'),(68,68,NULL,5693.00,569.30,0.00,113.86,0.00,5123.70,'standard',NULL,'2026-11-06 11:08:50','2026-11-06 11:08:50'),(69,69,NULL,2398.00,239.80,0.00,47.96,0.00,2158.20,'standard',NULL,'2026-11-23 18:08:50','2026-11-23 18:08:50'),(70,70,NULL,12097.00,1209.70,0.00,241.94,0.00,10887.30,'standard',NULL,'2026-11-19 23:08:50','2026-11-19 23:08:50'),(71,71,NULL,44678.00,4467.80,0.00,893.56,0.00,40210.20,'standard',NULL,'2026-11-06 15:08:50','2026-11-06 15:08:50'),(72,72,NULL,43378.00,4337.80,0.00,867.56,0.00,39040.20,'standard',NULL,'2026-11-04 02:08:50','2026-11-04 02:08:50'),(73,73,NULL,74179.00,7417.90,0.00,1483.58,0.00,66761.10,'standard',NULL,'2026-11-23 04:08:50','2026-11-23 04:08:50'),(74,74,NULL,67980.00,6798.00,0.00,1359.60,0.00,61182.00,'standard',NULL,'2026-11-19 22:08:50','2026-11-19 22:08:50'),(75,75,NULL,25588.00,2558.80,0.00,511.76,0.00,23029.20,'standard',NULL,'2026-10-30 09:08:50','2026-10-30 09:08:50'),(76,76,NULL,4798.00,479.80,0.00,95.96,0.00,4318.20,'standard',NULL,'2026-11-17 23:08:50','2026-11-17 23:08:50'),(77,77,NULL,67958.00,6795.80,0.00,1359.16,0.00,61162.20,'standard',NULL,'2026-11-11 12:08:50','2026-11-11 12:08:50'),(78,78,NULL,64960.00,6496.00,0.00,1299.20,0.00,58464.00,'standard',NULL,'2026-10-30 09:08:50','2026-10-30 09:08:50'),(79,79,NULL,16490.00,1649.00,0.00,329.80,0.00,14841.00,'standard',NULL,'2026-11-25 06:08:50','2026-11-25 06:08:50'),(80,80,NULL,91460.00,9146.00,0.00,1829.20,0.00,82314.00,'standard',NULL,'2026-11-03 01:08:50','2026-11-03 01:08:50'),(81,81,NULL,75970.00,7597.00,0.00,1519.40,0.00,68373.00,'standard',NULL,'2026-10-29 20:08:50','2026-10-29 20:08:50'),(82,82,NULL,14990.00,1499.00,0.00,299.80,0.00,13491.00,'standard',NULL,'2026-11-17 14:08:50','2026-11-17 14:08:50'),(83,83,NULL,151960.00,15196.00,0.00,3039.20,0.00,136764.00,'standard',NULL,'2026-11-09 07:08:50','2026-11-09 07:08:50'),(84,84,NULL,72980.00,7298.00,0.00,1459.60,0.00,65682.00,'standard',NULL,'2026-11-09 13:08:50','2026-11-09 13:08:50'),(85,85,NULL,45490.00,4549.00,0.00,909.80,0.00,40941.00,'standard',NULL,'2026-11-03 22:08:50','2026-11-03 22:08:50'),(86,86,NULL,151970.00,15197.00,0.00,3039.40,0.00,136773.00,'standard',NULL,'2026-11-01 19:08:50','2026-11-01 19:08:50'),(87,87,NULL,57990.00,5799.00,0.00,1159.80,0.00,52191.00,'standard',NULL,'2026-11-06 18:08:50','2026-11-06 18:08:50'),(88,88,NULL,124960.00,12496.00,0.00,2499.20,0.00,112464.00,'standard',NULL,'2026-11-20 10:08:50','2026-11-20 10:08:50'),(89,89,NULL,193950.00,19395.00,0.00,3879.00,0.00,174555.00,'standard',NULL,'2026-11-10 18:08:50','2026-11-10 18:08:50'),(90,90,NULL,259960.00,25996.00,0.00,5199.20,0.00,233964.00,'standard',NULL,'2026-11-01 01:08:50','2026-11-01 01:08:50'),(91,91,NULL,161568.00,16156.80,0.00,3231.36,0.00,145411.20,'standard',NULL,'2026-11-16 15:08:50','2026-11-16 15:08:50'),(92,92,NULL,84990.00,8499.00,0.00,1699.80,0.00,76491.00,'standard',NULL,'2026-11-16 20:08:50','2026-11-16 20:08:50'),(93,93,NULL,4297.00,429.70,0.00,85.94,0.00,3867.30,'standard',NULL,'2026-11-04 17:08:50','2026-11-04 17:08:50'),(94,94,NULL,6495.00,649.50,0.00,129.90,0.00,5845.50,'standard',NULL,'2026-10-30 01:08:50','2026-10-30 01:08:50'),(95,95,NULL,5196.00,519.60,0.00,103.92,0.00,4676.40,'standard',NULL,'2026-10-28 06:08:50','2026-10-28 06:08:50'),(96,96,NULL,4197.00,419.70,0.00,83.94,0.00,3777.30,'standard',NULL,'2026-11-13 20:08:50','2026-11-13 20:08:50'),(97,97,NULL,85395.00,8539.50,0.00,1707.90,0.00,76855.50,'standard',NULL,'2026-11-02 02:08:50','2026-11-02 02:08:50'),(98,98,NULL,62998.00,6299.80,0.00,1259.96,0.00,56698.20,'standard',NULL,'2026-11-23 10:08:50','2026-11-23 10:08:50'),(99,99,NULL,100696.00,10069.60,0.00,2013.92,0.00,90626.40,'standard',NULL,'2026-11-02 22:08:50','2026-11-02 22:08:50'),(100,100,NULL,13499.00,1349.90,0.00,269.98,0.00,12149.10,'standard',NULL,'2026-11-01 17:08:51','2026-11-01 17:08:51');
/*!40000 ALTER TABLE `commission_entries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `commission_rules`
--

DROP TABLE IF EXISTS `commission_rules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `commission_rules` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `scope` varchar(32) NOT NULL DEFAULT 'global',
  `category_id` bigint(20) unsigned DEFAULT NULL,
  `seller_id` bigint(20) unsigned DEFAULT NULL,
  `percent` decimal(5,2) NOT NULL DEFAULT 0.00,
  `fixed_fee` decimal(12,2) NOT NULL DEFAULT 0.00,
  `starts_at` timestamp NULL DEFAULT NULL,
  `ends_at` timestamp NULL DEFAULT NULL,
  `priority` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `commission_rules_category_id_foreign` (`category_id`),
  KEY `commission_rules_seller_id_foreign` (`seller_id`),
  KEY `commission_rules_scope_is_active_priority_index` (`scope`,`is_active`,`priority`),
  KEY `commission_rules_scope_index` (`scope`),
  KEY `commission_rules_is_active_index` (`is_active`),
  CONSTRAINT `commission_rules_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  CONSTRAINT `commission_rules_seller_id_foreign` FOREIGN KEY (`seller_id`) REFERENCES `sellers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `commission_rules`
--

LOCK TABLES `commission_rules` WRITE;
/*!40000 ALTER TABLE `commission_rules` DISABLE KEYS */;
INSERT INTO `commission_rules` VALUES (1,'Default Global Commission Rule','global',NULL,NULL,10.00,0.00,NULL,NULL,0,1,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(2,'Refrigerators & Freezers Rule','category',1,NULL,5.00,0.00,NULL,NULL,10,1,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(3,'Mobiles & Smartphones Rule','category',2,NULL,5.00,0.00,NULL,NULL,10,1,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(4,'Televisions Rule','category',3,NULL,5.00,0.00,NULL,NULL,10,1,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(5,'Air Conditioners Rule','category',4,NULL,5.00,0.00,NULL,NULL,10,1,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(6,'Laptops & Computers Rule','category',5,NULL,5.00,0.00,NULL,NULL,10,1,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(7,'Audio & Headphones Rule','category',6,NULL,8.00,0.00,NULL,NULL,10,1,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(8,'Home Appliances Rule','category',7,NULL,5.00,0.00,NULL,NULL,10,1,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(9,'Computer Accessories Rule','category',8,NULL,8.00,0.00,NULL,NULL,10,1,'2026-11-25 15:08:41','2026-11-25 15:08:41');
/*!40000 ALTER TABLE `commission_rules` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `coupon_usages`
--

DROP TABLE IF EXISTS `coupon_usages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `coupon_usages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `coupon_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `order_id` bigint(20) unsigned NOT NULL,
  `discount_amount` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `coupon_usages_user_id_foreign` (`user_id`),
  KEY `coupon_usages_order_id_foreign` (`order_id`),
  KEY `coupon_usages_coupon_id_user_id_index` (`coupon_id`,`user_id`),
  CONSTRAINT `coupon_usages_coupon_id_foreign` FOREIGN KEY (`coupon_id`) REFERENCES `coupons` (`id`) ON DELETE CASCADE,
  CONSTRAINT `coupon_usages_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `coupon_usages_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `coupon_usages`
--

LOCK TABLES `coupon_usages` WRITE;
/*!40000 ALTER TABLE `coupon_usages` DISABLE KEYS */;
/*!40000 ALTER TABLE `coupon_usages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `coupons`
--

DROP TABLE IF EXISTS `coupons`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `coupons` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(255) NOT NULL,
  `type` varchar(20) NOT NULL DEFAULT 'percent',
  `value` decimal(12,2) NOT NULL,
  `max_discount` decimal(12,2) DEFAULT NULL,
  `min_order` decimal(12,2) NOT NULL DEFAULT 0.00,
  `usage_limit` int(10) unsigned DEFAULT NULL,
  `per_user_limit` int(10) unsigned NOT NULL DEFAULT 1,
  `seller_id` bigint(20) unsigned DEFAULT NULL,
  `applies_to` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`applies_to`)),
  `starts_at` timestamp NULL DEFAULT NULL,
  `ends_at` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `coupons_code_unique` (`code`),
  KEY `coupons_seller_id_foreign` (`seller_id`),
  KEY `coupons_code_is_active_index` (`code`,`is_active`),
  KEY `coupons_is_active_index` (`is_active`),
  CONSTRAINT `coupons_seller_id_foreign` FOREIGN KEY (`seller_id`) REFERENCES `sellers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `coupons`
--

LOCK TABLES `coupons` WRITE;
/*!40000 ALTER TABLE `coupons` DISABLE KEYS */;
INSERT INTO `coupons` VALUES (1,'WELCOME100','flat',100.00,100.00,499.00,5000,1,NULL,NULL,'2026-10-25 15:08:51','2027-05-25 15:08:51',1,'2026-11-25 15:08:51','2026-11-25 15:08:51'),(2,'SUPER50','percent',50.00,150.00,299.00,10000,2,NULL,NULL,'2026-11-15 15:08:51','2027-02-25 15:08:51',1,'2026-11-25 15:08:51','2026-11-25 15:08:51'),(3,'FESTIVE20','percent',20.00,500.00,999.00,20000,3,NULL,NULL,'2026-11-20 15:08:51','2027-01-25 15:08:51',1,'2026-11-25 15:08:51','2026-11-25 15:08:51');
/*!40000 ALTER TABLE `coupons` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `customer_addresses`
--

DROP TABLE IF EXISTS `customer_addresses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `customer_addresses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `customer_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `type` varchar(20) NOT NULL DEFAULT 'home',
  `name` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `line1` varchar(255) NOT NULL,
  `line2` varchar(255) DEFAULT NULL,
  `landmark` varchar(255) DEFAULT NULL,
  `city` varchar(100) NOT NULL,
  `state` varchar(100) NOT NULL,
  `pincode` varchar(10) NOT NULL,
  `lat` decimal(10,7) DEFAULT NULL,
  `lng` decimal(10,7) DEFAULT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `customer_addresses_customer_id_foreign` (`customer_id`),
  KEY `customer_addresses_lat_lng_index` (`lat`,`lng`),
  KEY `customer_addresses_user_id_is_default_index` (`user_id`,`is_default`),
  KEY `customer_addresses_pincode_index` (`pincode`),
  CONSTRAINT `customer_addresses_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `customer_addresses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customer_addresses`
--

LOCK TABLES `customer_addresses` WRITE;
/*!40000 ALTER TABLE `customer_addresses` DISABLE KEYS */;
INSERT INTO `customer_addresses` VALUES (1,1,7,'home','Customer 1 Rao','+919910000001','Flat #102, Sunshine Residency','100 Feet Road, 4th Block','Near Sony World Junction','Bengaluru','Karnataka','560034',12.9362000,77.6255000,1,'2026-11-25 15:08:43','2026-11-25 15:08:43'),(2,2,8,'home','Customer 2 Rao','+919910000002','Flat #202, Sunshine Residency','100 Feet Road, 4th Block','Near Sony World Junction','Bengaluru','Karnataka','560034',12.9372000,77.6265000,1,'2026-11-25 15:08:43','2026-11-25 15:08:43'),(3,3,9,'home','Customer 3 Rao','+919910000003','Flat #302, Sunshine Residency','100 Feet Road, 4th Block','Near Sony World Junction','Bengaluru','Karnataka','560034',12.9382000,77.6275000,1,'2026-11-25 15:08:43','2026-11-25 15:08:43'),(4,4,10,'home','Customer 4 Rao','+919910000004','Flat #402, Sunshine Residency','100 Feet Road, 4th Block','Near Sony World Junction','Bengaluru','Karnataka','560034',12.9392000,77.6285000,1,'2026-11-25 15:08:44','2026-11-25 15:08:44'),(5,5,11,'home','Customer 5 Rao','+919910000005','Flat #502, Sunshine Residency','100 Feet Road, 4th Block','Near Sony World Junction','Bengaluru','Karnataka','560034',12.9402000,77.6295000,1,'2026-11-25 15:08:44','2026-11-25 15:08:44'),(6,6,12,'home','Customer 6 Rao','+919910000006','Flat #602, Sunshine Residency','100 Feet Road, 4th Block','Near Sony World Junction','Bengaluru','Karnataka','560034',12.9412000,77.6305000,1,'2026-11-25 15:08:44','2026-11-25 15:08:44'),(7,7,13,'home','Customer 7 Rao','+919910000007','Flat #702, Sunshine Residency','100 Feet Road, 4th Block','Near Sony World Junction','Bengaluru','Karnataka','560034',12.9422000,77.6315000,1,'2026-11-25 15:08:44','2026-11-25 15:08:44'),(8,8,14,'home','Customer 8 Rao','+919910000008','Flat #802, Sunshine Residency','100 Feet Road, 4th Block','Near Sony World Junction','Bengaluru','Karnataka','560034',12.9432000,77.6325000,1,'2026-11-25 15:08:45','2026-11-25 15:08:45'),(9,9,15,'home','Customer 9 Rao','+919910000009','Flat #902, Sunshine Residency','100 Feet Road, 4th Block','Near Sony World Junction','Bengaluru','Karnataka','560034',12.9442000,77.6335000,1,'2026-11-25 15:08:45','2026-11-25 15:08:45'),(10,10,16,'home','Customer 10 Rao','+919910000010','Flat #1002, Sunshine Residency','100 Feet Road, 4th Block','Near Sony World Junction','Bengaluru','Karnataka','560034',12.9452000,77.6345000,1,'2026-11-25 15:08:45','2026-11-25 15:08:45'),(11,11,17,'home','Customer 11 Rao','+919910000011','Flat #1102, Sunshine Residency','100 Feet Road, 4th Block','Near Sony World Junction','Bengaluru','Karnataka','560034',12.9462000,77.6355000,1,'2026-11-25 15:08:46','2026-11-25 15:08:46'),(12,12,18,'home','Customer 12 Rao','+919910000012','Flat #1202, Sunshine Residency','100 Feet Road, 4th Block','Near Sony World Junction','Bengaluru','Karnataka','560034',12.9472000,77.6365000,1,'2026-11-25 15:08:46','2026-11-25 15:08:46'),(13,13,19,'home','Customer 13 Rao','+919910000013','Flat #1302, Sunshine Residency','100 Feet Road, 4th Block','Near Sony World Junction','Bengaluru','Karnataka','560034',12.9482000,77.6375000,1,'2026-11-25 15:08:46','2026-11-25 15:08:46'),(14,14,20,'home','Customer 14 Rao','+919910000014','Flat #1402, Sunshine Residency','100 Feet Road, 4th Block','Near Sony World Junction','Bengaluru','Karnataka','560034',12.9492000,77.6385000,1,'2026-11-25 15:08:46','2026-11-25 15:08:46'),(15,15,21,'home','Customer 15 Rao','+919910000015','Flat #1502, Sunshine Residency','100 Feet Road, 4th Block','Near Sony World Junction','Bengaluru','Karnataka','560034',12.9502000,77.6395000,1,'2026-11-25 15:08:47','2026-11-25 15:08:47'),(16,16,22,'home','Customer 16 Rao','+919910000016','Flat #1602, Sunshine Residency','100 Feet Road, 4th Block','Near Sony World Junction','Bengaluru','Karnataka','560034',12.9512000,77.6405000,1,'2026-11-25 15:08:47','2026-11-25 15:08:47'),(17,17,23,'home','Customer 17 Rao','+919910000017','Flat #1702, Sunshine Residency','100 Feet Road, 4th Block','Near Sony World Junction','Bengaluru','Karnataka','560034',12.9522000,77.6415000,1,'2026-11-25 15:08:47','2026-11-25 15:08:47'),(18,18,24,'home','Customer 18 Rao','+919910000018','Flat #1802, Sunshine Residency','100 Feet Road, 4th Block','Near Sony World Junction','Bengaluru','Karnataka','560034',12.9532000,77.6425000,1,'2026-11-25 15:08:47','2026-11-25 15:08:47'),(19,19,25,'home','Customer 19 Rao','+919910000019','Flat #1902, Sunshine Residency','100 Feet Road, 4th Block','Near Sony World Junction','Bengaluru','Karnataka','560034',12.9542000,77.6435000,1,'2026-11-25 15:08:48','2026-11-25 15:08:48'),(20,20,26,'home','Customer 20 Rao','+919910000020','Flat #2002, Sunshine Residency','100 Feet Road, 4th Block','Near Sony World Junction','Bengaluru','Karnataka','560034',12.9552000,77.6445000,1,'2026-11-25 15:08:48','2026-11-25 15:08:48');
/*!40000 ALTER TABLE `customer_addresses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `customers`
--

DROP TABLE IF EXISTS `customers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `customers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `gender` varchar(20) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `wishlist_share_token` varchar(64) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `customers_user_id_unique` (`user_id`),
  UNIQUE KEY `customers_wishlist_share_token_unique` (`wishlist_share_token`),
  CONSTRAINT `customers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customers`
--

LOCK TABLES `customers` WRITE;
/*!40000 ALTER TABLE `customers` DISABLE KEYS */;
INSERT INTO `customers` VALUES (1,7,'male','1991-05-15',NULL,'2026-11-25 15:08:43','2026-11-25 15:08:43'),(2,8,'female','1992-05-15',NULL,'2026-11-25 15:08:43','2026-11-25 15:08:43'),(3,9,'male','1993-05-15',NULL,'2026-11-25 15:08:43','2026-11-25 15:08:43'),(4,10,'female','1994-05-15',NULL,'2026-11-25 15:08:44','2026-11-25 15:08:44'),(5,11,'male','1995-05-15',NULL,'2026-11-25 15:08:44','2026-11-25 15:08:44'),(6,12,'female','1996-05-15',NULL,'2026-11-25 15:08:44','2026-11-25 15:08:44'),(7,13,'male','1997-05-15',NULL,'2026-11-25 15:08:44','2026-11-25 15:08:44'),(8,14,'female','1998-05-15',NULL,'2026-11-25 15:08:45','2026-11-25 15:08:45'),(9,15,'male','1999-05-15',NULL,'2026-11-25 15:08:45','2026-11-25 15:08:45'),(10,16,'female','1990-05-15',NULL,'2026-11-25 15:08:45','2026-11-25 15:08:45'),(11,17,'male','1991-05-15',NULL,'2026-11-25 15:08:46','2026-11-25 15:08:46'),(12,18,'female','1992-05-15',NULL,'2026-11-25 15:08:46','2026-11-25 15:08:46'),(13,19,'male','1993-05-15',NULL,'2026-11-25 15:08:46','2026-11-25 15:08:46'),(14,20,'female','1994-05-15',NULL,'2026-11-25 15:08:46','2026-11-25 15:08:46'),(15,21,'male','1995-05-15',NULL,'2026-11-25 15:08:47','2026-11-25 15:08:47'),(16,22,'female','1996-05-15',NULL,'2026-11-25 15:08:47','2026-11-25 15:08:47'),(17,23,'male','1997-05-15',NULL,'2026-11-25 15:08:47','2026-11-25 15:08:47'),(18,24,'female','1998-05-15',NULL,'2026-11-25 15:08:47','2026-11-25 15:08:47'),(19,25,'male','1999-05-15',NULL,'2026-11-25 15:08:48','2026-11-25 15:08:48'),(20,26,'female','1990-05-15',NULL,'2026-11-25 15:08:48','2026-11-25 15:08:48');
/*!40000 ALTER TABLE `customers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fulfilment_orders`
--

DROP TABLE IF EXISTS `fulfilment_orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fulfilment_orders` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `fulfilment_order_number` varchar(255) NOT NULL,
  `seller_id` bigint(20) unsigned NOT NULL,
  `store_id` bigint(20) unsigned DEFAULT NULL,
  `reassigned_from_store_id` bigint(20) unsigned DEFAULT NULL,
  `inventory_location_id` bigint(20) unsigned DEFAULT NULL,
  `fulfilment_type` varchar(32) NOT NULL DEFAULT 'standard',
  `delivery_otp` varchar(6) DEFAULT NULL,
  `accepted_at` timestamp NULL DEFAULT NULL,
  `packed_at` timestamp NULL DEFAULT NULL,
  `ready_at` timestamp NULL DEFAULT NULL,
  `status` varchar(32) NOT NULL DEFAULT 'placed',
  `subtotal` decimal(12,2) NOT NULL,
  `commission_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `seller_payable` decimal(12,2) NOT NULL DEFAULT 0.00,
  `delivery_fee` decimal(12,2) NOT NULL DEFAULT 0.00,
  `estimated_delivery_at` timestamp NULL DEFAULT NULL,
  `delivered_at` timestamp NULL DEFAULT NULL,
  `cancelled_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `fulfilment_orders_fulfilment_order_number_unique` (`fulfilment_order_number`),
  KEY `fulfilment_orders_store_id_foreign` (`store_id`),
  KEY `fulfilment_orders_inventory_location_id_foreign` (`inventory_location_id`),
  KEY `fulfilment_orders_seller_id_status_index` (`seller_id`,`status`),
  KEY `fulfilment_orders_created_at_status_index` (`created_at`,`status`),
  KEY `fulfilment_orders_order_id_seller_id_index` (`order_id`,`seller_id`),
  KEY `fulfilment_orders_status_index` (`status`),
  KEY `fulfilment_orders_reassigned_from_store_id_foreign` (`reassigned_from_store_id`),
  CONSTRAINT `fulfilment_orders_inventory_location_id_foreign` FOREIGN KEY (`inventory_location_id`) REFERENCES `inventory_locations` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fulfilment_orders_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fulfilment_orders_reassigned_from_store_id_foreign` FOREIGN KEY (`reassigned_from_store_id`) REFERENCES `stores` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fulfilment_orders_seller_id_foreign` FOREIGN KEY (`seller_id`) REFERENCES `sellers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fulfilment_orders_store_id_foreign` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=101 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fulfilment_orders`
--

LOCK TABLES `fulfilment_orders` WRITE;
/*!40000 ALTER TABLE `fulfilment_orders` DISABLE KEYS */;
INSERT INTO `fulfilment_orders` VALUES (1,1,'OS-FO-00001',2,2,NULL,2,'standard',NULL,NULL,NULL,NULL,'delivered',75970.00,7597.00,68373.00,0.00,'2026-11-06 18:08:48','2026-11-06 10:08:48',NULL,'2026-11-04 18:08:48','2026-11-04 18:08:48'),(2,2,'OS-FO-00002',3,3,NULL,3,'standard',NULL,NULL,NULL,NULL,'delivered',99960.00,9996.00,89964.00,0.00,'2026-11-14 20:08:48','2026-11-14 12:08:48',NULL,'2026-11-12 20:08:48','2026-11-12 20:08:48'),(3,3,'OS-FO-00003',4,4,NULL,4,'standard',NULL,NULL,NULL,NULL,'in_transit',142960.00,14296.00,128664.00,0.00,'2026-11-19 19:08:48',NULL,NULL,'2026-11-17 19:08:48','2026-11-17 19:08:48'),(4,4,'OS-FO-00004',5,5,NULL,5,'standard',NULL,NULL,NULL,NULL,'in_transit',257940.00,25794.00,232146.00,0.00,'2026-11-13 14:08:48',NULL,NULL,'2026-11-11 14:08:48','2026-11-11 14:08:48'),(5,5,'OS-FO-00005',1,1,NULL,1,'standard',NULL,NULL,NULL,NULL,'in_transit',300940.00,30094.00,270846.00,0.00,'2026-11-22 09:08:48',NULL,NULL,'2026-11-20 09:08:48','2026-11-20 09:08:48'),(6,6,'OS-FO-00006',2,2,NULL,2,'quick',NULL,NULL,NULL,NULL,'out_for_delivery',209960.00,20996.00,188964.00,0.00,'2026-11-17 18:38:48',NULL,NULL,'2026-11-17 18:08:48','2026-11-17 18:08:48'),(7,7,'OS-FO-00007',3,3,NULL,3,'standard',NULL,NULL,NULL,NULL,'in_transit',158960.00,15896.00,143064.00,0.00,'2026-11-14 16:08:48',NULL,NULL,'2026-11-12 16:08:48','2026-11-12 16:08:48'),(8,8,'OS-FO-00008',4,4,NULL,4,'quick',NULL,NULL,NULL,NULL,'out_for_delivery',28990.00,2899.00,26091.00,0.00,'2026-11-13 18:38:48',NULL,NULL,'2026-11-13 18:08:48','2026-11-13 18:08:48'),(9,9,'OS-FO-00009',5,5,NULL,5,'standard',NULL,NULL,NULL,NULL,'delivered',13990.00,1399.00,12591.00,0.00,'2026-11-24 22:08:48','2026-11-24 14:08:48',NULL,'2026-11-22 22:08:48','2026-11-22 22:08:48'),(10,10,'OS-FO-00010',1,1,NULL,1,'quick',NULL,NULL,NULL,NULL,'delivered',142970.00,14297.00,128673.00,0.00,'2026-11-19 19:38:48','2026-11-19 19:33:48',NULL,'2026-11-19 19:08:48','2026-11-19 19:08:48'),(11,11,'OS-FO-00011',2,2,NULL,2,'standard',NULL,NULL,NULL,NULL,'delivered',73980.00,7398.00,66582.00,0.00,'2026-11-10 02:08:48','2026-11-09 18:08:48',NULL,'2026-11-08 02:08:48','2026-11-08 02:08:48'),(12,12,'OS-FO-00012',3,3,NULL,3,'standard',NULL,NULL,NULL,NULL,'in_transit',171279.00,17127.90,154151.10,0.00,'2026-11-26 07:08:48',NULL,NULL,'2026-11-24 07:08:48','2026-11-24 07:08:48'),(13,13,'OS-FO-00013',4,4,NULL,4,'standard',NULL,NULL,NULL,NULL,'in_transit',1299.00,129.90,1169.10,0.00,'2026-11-26 18:08:48',NULL,NULL,'2026-11-24 18:08:48','2026-11-24 18:08:48'),(14,14,'OS-FO-00014',5,5,NULL,5,'standard',NULL,NULL,NULL,NULL,'in_transit',3997.00,399.70,3597.30,0.00,'2026-11-23 02:08:48',NULL,NULL,'2026-11-21 02:08:48','2026-11-21 02:08:48'),(15,15,'OS-FO-00015',1,1,NULL,1,'standard',NULL,NULL,NULL,NULL,'in_transit',6195.00,619.50,5575.50,0.00,'2026-11-26 08:08:48',NULL,NULL,'2026-11-24 08:08:48','2026-11-24 08:08:48'),(16,16,'OS-FO-00016',2,2,NULL,2,'quick',NULL,NULL,NULL,NULL,'out_for_delivery',5396.00,539.60,4856.40,0.00,'2026-11-24 23:38:48',NULL,NULL,'2026-11-24 23:08:48','2026-11-24 23:08:48'),(17,17,'OS-FO-00017',3,3,NULL,3,'standard',NULL,NULL,NULL,NULL,'in_transit',42396.00,4239.60,38156.40,0.00,'2026-11-13 17:08:48',NULL,NULL,'2026-11-11 17:08:48','2026-11-11 17:08:48'),(18,18,'OS-FO-00018',4,4,NULL,4,'quick',NULL,NULL,NULL,NULL,'delivered',39998.00,3999.80,35998.20,0.00,'2026-11-15 11:38:48','2026-11-15 11:33:48',NULL,'2026-11-15 11:08:48','2026-11-15 11:08:48'),(19,19,'OS-FO-00019',5,5,NULL,5,'standard',NULL,NULL,NULL,NULL,'delivered',85998.00,8599.80,77398.20,0.00,'2026-11-27 02:08:48','2026-11-26 18:08:48',NULL,'2026-11-25 02:08:48','2026-11-25 02:08:48'),(20,20,'OS-FO-00020',1,1,NULL,1,'quick',NULL,NULL,NULL,NULL,'delivered',13499.00,1349.90,12149.10,0.00,'2026-11-20 18:38:48','2026-11-20 18:33:48',NULL,'2026-11-20 18:08:48','2026-11-20 18:08:48'),(21,21,'OS-FO-00021',2,2,NULL,2,'standard',NULL,NULL,NULL,NULL,'in_transit',141179.00,14117.90,127061.10,0.00,'2026-11-25 18:08:48',NULL,NULL,'2026-11-23 18:08:48','2026-11-23 18:08:48'),(22,22,'OS-FO-00022',3,3,NULL,3,'standard',NULL,NULL,NULL,NULL,'in_transit',315940.00,31594.00,284346.00,0.00,'2026-10-29 09:08:48',NULL,NULL,'2026-10-27 09:08:48','2026-10-27 09:08:48'),(23,23,'OS-FO-00023',4,4,NULL,4,'standard',NULL,NULL,NULL,NULL,'in_transit',233940.00,23394.00,210546.00,0.00,'2026-11-03 18:08:48',NULL,NULL,'2026-11-01 18:08:48','2026-11-01 18:08:48'),(24,24,'OS-FO-00024',5,5,NULL,5,'standard',NULL,NULL,NULL,NULL,'in_transit',111459.00,11145.90,100313.10,0.00,'2026-11-24 13:08:48',NULL,NULL,'2026-11-22 13:08:48','2026-11-22 13:08:48'),(25,25,'OS-FO-00025',1,1,NULL,1,'standard',NULL,NULL,NULL,NULL,'in_transit',72978.00,7297.80,65680.20,0.00,'2026-10-30 20:08:49',NULL,NULL,'2026-10-28 20:08:49','2026-10-28 20:08:49'),(26,26,'OS-FO-00026',2,2,NULL,2,'quick',NULL,NULL,NULL,NULL,'out_for_delivery',7499.00,749.90,6749.10,0.00,'2026-11-18 23:38:49',NULL,NULL,'2026-11-18 23:08:49','2026-11-18 23:08:49'),(27,27,'OS-FO-00027',3,3,NULL,3,'standard',NULL,NULL,NULL,NULL,'delivered',35175.00,3517.50,31657.50,0.00,'2026-11-17 14:08:49','2026-11-17 06:08:49',NULL,'2026-11-15 14:08:49','2026-11-15 14:08:49'),(28,28,'OS-FO-00028',4,4,NULL,4,'quick',NULL,NULL,NULL,NULL,'delivered',6892.00,689.20,6202.80,0.00,'2026-11-14 03:38:49','2026-11-14 03:33:49',NULL,'2026-11-14 03:08:49','2026-11-14 03:08:49'),(29,29,'OS-FO-00029',5,5,NULL,5,'standard',NULL,NULL,NULL,NULL,'delivered',6996.00,699.60,6296.40,0.00,'2026-11-07 10:08:49','2026-11-07 02:08:49',NULL,'2026-11-05 10:08:49','2026-11-05 10:08:49'),(30,30,'OS-FO-00030',1,1,NULL,1,'quick',NULL,NULL,NULL,NULL,'out_for_delivery',35086.00,3508.60,31577.40,0.00,'2026-11-19 23:38:49',NULL,NULL,'2026-11-19 23:08:49','2026-11-19 23:08:49'),(31,31,'OS-FO-00031',2,2,NULL,2,'standard',NULL,NULL,NULL,NULL,'in_transit',45978.00,4597.80,41380.20,0.00,'2026-11-25 13:08:49',NULL,NULL,'2026-11-23 13:08:49','2026-11-23 13:08:49'),(32,32,'OS-FO-00032',3,3,NULL,3,'standard',NULL,NULL,NULL,NULL,'in_transit',15490.00,1549.00,13941.00,0.00,'2026-10-31 21:08:49',NULL,NULL,'2026-10-29 21:08:49','2026-10-29 21:08:49'),(33,33,'OS-FO-00033',4,4,NULL,4,'standard',NULL,NULL,NULL,NULL,'in_transit',78169.00,7816.90,70352.10,0.00,'2026-11-03 11:08:49',NULL,NULL,'2026-11-01 11:08:49','2026-11-01 11:08:49'),(34,34,'OS-FO-00034',5,5,NULL,5,'standard',NULL,NULL,NULL,NULL,'in_transit',93568.00,9356.80,84211.20,0.00,'2026-11-02 18:08:49',NULL,NULL,'2026-10-31 18:08:49','2026-10-31 18:08:49'),(35,35,'OS-FO-00035',1,1,NULL,1,'standard',NULL,NULL,NULL,NULL,'in_transit',44578.00,4457.80,40120.20,0.00,'2026-11-18 03:08:49',NULL,NULL,'2026-11-16 03:08:49','2026-11-16 03:08:49'),(36,36,'OS-FO-00036',2,2,NULL,2,'quick',NULL,NULL,NULL,NULL,'delivered',3299.00,329.90,2969.10,0.00,'2026-11-25 01:38:49','2026-11-25 01:33:49',NULL,'2026-11-25 01:08:49','2026-11-25 01:08:49'),(37,37,'OS-FO-00037',3,3,NULL,3,'standard',NULL,NULL,NULL,NULL,'delivered',1499.00,149.90,1349.10,0.00,'2026-11-10 13:08:49','2026-11-10 05:08:49',NULL,'2026-11-08 13:08:49','2026-11-08 13:08:49'),(38,38,'OS-FO-00038',4,4,NULL,4,'quick',NULL,NULL,NULL,NULL,'delivered',48970.00,4897.00,44073.00,0.00,'2026-11-18 18:38:49','2026-11-18 18:33:49',NULL,'2026-11-18 18:08:49','2026-11-18 18:08:49'),(39,39,'OS-FO-00039',5,5,NULL,5,'standard',NULL,NULL,NULL,NULL,'in_transit',57470.00,5747.00,51723.00,0.00,'2026-11-12 08:08:49',NULL,NULL,'2026-11-10 08:08:49','2026-11-10 08:08:49'),(40,40,'OS-FO-00040',1,1,NULL,1,'quick',NULL,NULL,NULL,NULL,'out_for_delivery',89960.00,8996.00,80964.00,0.00,'2026-11-07 02:38:49',NULL,NULL,'2026-11-07 02:08:49','2026-11-07 02:08:49'),(41,41,'OS-FO-00041',2,2,NULL,2,'standard',NULL,NULL,NULL,NULL,'in_transit',40980.00,4098.00,36882.00,0.00,'2026-11-14 22:08:49',NULL,NULL,'2026-11-12 22:08:49','2026-11-12 22:08:49'),(42,42,'OS-FO-00042',3,3,NULL,3,'standard',NULL,NULL,NULL,NULL,'in_transit',14990.00,1499.00,13491.00,0.00,'2026-11-03 20:08:49',NULL,NULL,'2026-11-01 20:08:49','2026-11-01 20:08:49'),(43,43,'OS-FO-00043',4,4,NULL,4,'standard',NULL,NULL,NULL,NULL,'in_transit',116970.00,11697.00,105273.00,0.00,'2026-11-06 08:08:49',NULL,NULL,'2026-11-04 08:08:49','2026-11-04 08:08:49'),(44,44,'OS-FO-00044',5,5,NULL,5,'standard',NULL,NULL,NULL,NULL,'in_transit',81980.00,8198.00,73782.00,0.00,'2026-11-23 09:08:49',NULL,NULL,'2026-11-21 09:08:49','2026-11-21 09:08:49'),(45,45,'OS-FO-00045',1,1,NULL,1,'standard',NULL,NULL,NULL,NULL,'delivered',253950.00,25395.00,228555.00,0.00,'2026-11-04 18:08:49','2026-11-04 10:08:49',NULL,'2026-11-02 18:08:49','2026-11-02 18:08:49'),(46,46,'OS-FO-00046',2,2,NULL,2,'quick',NULL,NULL,NULL,NULL,'delivered',104980.00,10498.00,94482.00,0.00,'2026-11-07 05:38:49','2026-11-07 05:33:49',NULL,'2026-11-07 05:08:49','2026-11-07 05:08:49'),(47,47,'OS-FO-00047',3,3,NULL,3,'standard',NULL,NULL,NULL,NULL,'delivered',173960.00,17396.00,156564.00,0.00,'2026-11-20 06:08:49','2026-11-19 22:08:49',NULL,'2026-11-18 06:08:49','2026-11-18 06:08:49'),(48,48,'OS-FO-00048',4,4,NULL,4,'quick',NULL,NULL,NULL,NULL,'out_for_delivery',85960.00,8596.00,77364.00,0.00,'2026-11-25 09:38:49',NULL,NULL,'2026-11-25 09:08:49','2026-11-25 09:08:49'),(49,49,'OS-FO-00049',5,5,NULL,5,'standard',NULL,NULL,NULL,NULL,'in_transit',117960.00,11796.00,106164.00,0.00,'2026-10-30 07:08:49',NULL,NULL,'2026-10-28 07:08:49','2026-10-28 07:08:49'),(50,50,'OS-FO-00050',1,1,NULL,1,'quick',NULL,NULL,NULL,NULL,'out_for_delivery',52990.00,5299.00,47691.00,0.00,'2026-11-22 21:38:49',NULL,NULL,'2026-11-22 21:08:49','2026-11-22 21:08:49'),(51,51,'OS-FO-00051',2,2,NULL,2,'standard',NULL,NULL,NULL,NULL,'in_transit',121980.00,12198.00,109782.00,0.00,'2026-11-06 23:08:49',NULL,NULL,'2026-11-04 23:08:49','2026-11-04 23:08:49'),(52,52,'OS-FO-00052',3,3,NULL,3,'standard',NULL,NULL,NULL,NULL,'in_transit',172578.00,17257.80,155320.20,0.00,'2026-10-31 09:08:49',NULL,NULL,'2026-10-29 09:08:49','2026-10-29 09:08:49'),(53,53,'OS-FO-00053',4,4,NULL,4,'standard',NULL,NULL,NULL,NULL,'in_transit',4297.00,429.70,3867.30,0.00,'2026-11-05 10:08:49',NULL,NULL,'2026-11-03 10:08:49','2026-11-03 10:08:49'),(54,54,'OS-FO-00054',5,5,NULL,5,'standard',NULL,NULL,NULL,NULL,'delivered',6495.00,649.50,5845.50,0.00,'2026-11-12 22:08:49','2026-11-12 14:08:49',NULL,'2026-11-10 22:08:49','2026-11-10 22:08:49'),(55,55,'OS-FO-00055',1,1,NULL,1,'standard',NULL,NULL,NULL,NULL,'delivered',5895.00,589.50,5305.50,0.00,'2026-11-11 12:08:49','2026-11-11 04:08:49',NULL,'2026-11-09 12:08:49','2026-11-09 12:08:49'),(56,56,'OS-FO-00056',2,2,NULL,2,'quick',NULL,NULL,NULL,NULL,'delivered',2998.00,299.80,2698.20,0.00,'2026-11-13 14:38:49','2026-11-13 14:33:49',NULL,'2026-11-13 14:08:49','2026-11-13 14:08:49'),(57,57,'OS-FO-00057',3,3,NULL,3,'standard',NULL,NULL,NULL,NULL,'in_transit',21198.00,2119.80,19078.20,0.00,'2026-11-26 08:08:49',NULL,NULL,'2026-11-24 08:08:49','2026-11-24 08:08:49'),(58,58,'OS-FO-00058',4,4,NULL,4,'quick',NULL,NULL,NULL,NULL,'out_for_delivery',89996.00,8999.60,80996.40,0.00,'2026-11-01 14:38:49',NULL,NULL,'2026-11-01 14:08:49','2026-11-01 14:08:49'),(59,59,'OS-FO-00059',5,5,NULL,5,'standard',NULL,NULL,NULL,NULL,'in_transit',85998.00,8599.80,77398.20,0.00,'2026-11-15 18:08:50',NULL,NULL,'2026-11-13 18:08:50','2026-11-13 18:08:50'),(60,60,'OS-FO-00060',1,1,NULL,1,'quick',NULL,NULL,NULL,NULL,'out_for_delivery',99386.00,9938.60,89447.40,0.00,'2026-11-09 18:38:50',NULL,NULL,'2026-11-09 18:08:50','2026-11-09 18:08:50'),(61,61,'OS-FO-00061',2,2,NULL,2,'standard',NULL,NULL,NULL,NULL,'in_transit',2398.00,239.80,2158.20,0.00,'2026-10-31 12:08:50',NULL,NULL,'2026-10-29 12:08:50','2026-10-29 12:08:50'),(62,62,'OS-FO-00062',3,3,NULL,3,'standard',NULL,NULL,NULL,NULL,'in_transit',139980.00,13998.00,125982.00,0.00,'2026-11-20 13:08:50',NULL,NULL,'2026-11-18 13:08:50','2026-11-18 13:08:50'),(63,63,'OS-FO-00063',4,4,NULL,4,'standard',NULL,NULL,NULL,NULL,'delivered',152970.00,15297.00,137673.00,0.00,'2026-11-11 04:08:50','2026-11-10 20:08:50',NULL,'2026-11-09 04:08:50','2026-11-09 04:08:50'),(64,64,'OS-FO-00064',5,5,NULL,5,'standard',NULL,NULL,NULL,NULL,'delivered',22990.00,2299.00,20691.00,0.00,'2026-11-10 00:08:50','2026-11-09 16:08:50',NULL,'2026-11-08 00:08:50','2026-11-08 00:08:50'),(65,65,'OS-FO-00065',1,1,NULL,1,'standard',NULL,NULL,NULL,NULL,'delivered',36489.00,3648.90,32840.10,0.00,'2026-11-14 21:08:50','2026-11-14 13:08:50',NULL,'2026-11-12 21:08:50','2026-11-12 21:08:50'),(66,66,'OS-FO-00066',2,2,NULL,2,'quick',NULL,NULL,NULL,NULL,'out_for_delivery',33683.00,3368.30,30314.70,0.00,'2026-11-12 04:38:50',NULL,NULL,'2026-11-12 04:08:50','2026-11-12 04:08:50'),(67,67,'OS-FO-00067',3,3,NULL,3,'standard',NULL,NULL,NULL,NULL,'in_transit',23278.00,2327.80,20950.20,0.00,'2026-11-04 20:08:50',NULL,NULL,'2026-11-02 20:08:50','2026-11-02 20:08:50'),(68,68,'OS-FO-00068',4,4,NULL,4,'quick',NULL,NULL,NULL,NULL,'out_for_delivery',5693.00,569.30,5123.70,0.00,'2026-11-06 11:38:50',NULL,NULL,'2026-11-06 11:08:50','2026-11-06 11:08:50'),(69,69,'OS-FO-00069',5,5,NULL,5,'standard',NULL,NULL,NULL,NULL,'in_transit',2398.00,239.80,2158.20,0.00,'2026-11-25 18:08:50',NULL,NULL,'2026-11-23 18:08:50','2026-11-23 18:08:50'),(70,70,'OS-FO-00070',1,1,NULL,1,'quick',NULL,NULL,NULL,NULL,'out_for_delivery',12097.00,1209.70,10887.30,0.00,'2026-11-19 23:38:50',NULL,NULL,'2026-11-19 23:08:50','2026-11-19 23:08:50'),(71,71,'OS-FO-00071',2,2,NULL,2,'standard',NULL,NULL,NULL,NULL,'in_transit',44678.00,4467.80,40210.20,0.00,'2026-11-08 15:08:50',NULL,NULL,'2026-11-06 15:08:50','2026-11-06 15:08:50'),(72,72,'OS-FO-00072',3,3,NULL,3,'standard',NULL,NULL,NULL,NULL,'delivered',43378.00,4337.80,39040.20,0.00,'2026-11-06 02:08:50','2026-11-05 18:08:50',NULL,'2026-11-04 02:08:50','2026-11-04 02:08:50'),(73,73,'OS-FO-00073',4,4,NULL,4,'standard',NULL,NULL,NULL,NULL,'delivered',74179.00,7417.90,66761.10,0.00,'2026-11-25 04:08:50','2026-11-24 20:08:50',NULL,'2026-11-23 04:08:50','2026-11-23 04:08:50'),(74,74,'OS-FO-00074',5,5,NULL,5,'standard',NULL,NULL,NULL,NULL,'delivered',67980.00,6798.00,61182.00,0.00,'2026-11-21 22:08:50','2026-11-21 14:08:50',NULL,'2026-11-19 22:08:50','2026-11-19 22:08:50'),(75,75,'OS-FO-00075',1,1,NULL,1,'standard',NULL,NULL,NULL,NULL,'in_transit',25588.00,2558.80,23029.20,0.00,'2026-11-01 09:08:50',NULL,NULL,'2026-10-30 09:08:50','2026-10-30 09:08:50'),(76,76,'OS-FO-00076',2,2,NULL,2,'quick',NULL,NULL,NULL,NULL,'out_for_delivery',4798.00,479.80,4318.20,0.00,'2026-11-17 23:38:50',NULL,NULL,'2026-11-17 23:08:50','2026-11-17 23:08:50'),(77,77,'OS-FO-00077',3,3,NULL,3,'standard',NULL,NULL,NULL,NULL,'in_transit',67958.00,6795.80,61162.20,0.00,'2026-11-13 12:08:50',NULL,NULL,'2026-11-11 12:08:50','2026-11-11 12:08:50'),(78,78,'OS-FO-00078',4,4,NULL,4,'quick',NULL,NULL,NULL,NULL,'out_for_delivery',64960.00,6496.00,58464.00,0.00,'2026-10-30 09:38:50',NULL,NULL,'2026-10-30 09:08:50','2026-10-30 09:08:50'),(79,79,'OS-FO-00079',5,5,NULL,5,'standard',NULL,NULL,NULL,NULL,'in_transit',16490.00,1649.00,14841.00,0.00,'2026-11-27 06:08:50',NULL,NULL,'2026-11-25 06:08:50','2026-11-25 06:08:50'),(80,80,'OS-FO-00080',1,1,NULL,1,'quick',NULL,NULL,NULL,NULL,'out_for_delivery',91460.00,9146.00,82314.00,0.00,'2026-11-03 01:38:50',NULL,NULL,'2026-11-03 01:08:50','2026-11-03 01:08:50'),(81,81,'OS-FO-00081',2,2,NULL,2,'standard',NULL,NULL,NULL,NULL,'delivered',75970.00,7597.00,68373.00,0.00,'2026-10-31 20:08:50','2026-10-31 12:08:50',NULL,'2026-10-29 20:08:50','2026-10-29 20:08:50'),(82,82,'OS-FO-00082',3,3,NULL,3,'standard',NULL,NULL,NULL,NULL,'delivered',14990.00,1499.00,13491.00,0.00,'2026-11-19 14:08:50','2026-11-19 06:08:50',NULL,'2026-11-17 14:08:50','2026-11-17 14:08:50'),(83,83,'OS-FO-00083',4,4,NULL,4,'standard',NULL,NULL,NULL,NULL,'delivered',151960.00,15196.00,136764.00,0.00,'2026-11-11 07:08:50','2026-11-10 23:08:50',NULL,'2026-11-09 07:08:50','2026-11-09 07:08:50'),(84,84,'OS-FO-00084',5,5,NULL,5,'standard',NULL,NULL,NULL,NULL,'in_transit',72980.00,7298.00,65682.00,0.00,'2026-11-11 13:08:50',NULL,NULL,'2026-11-09 13:08:50','2026-11-09 13:08:50'),(85,85,'OS-FO-00085',1,1,NULL,1,'standard',NULL,NULL,NULL,NULL,'in_transit',45490.00,4549.00,40941.00,0.00,'2026-11-05 22:08:50',NULL,NULL,'2026-11-03 22:08:50','2026-11-03 22:08:50'),(86,86,'OS-FO-00086',2,2,NULL,2,'quick',NULL,NULL,NULL,NULL,'out_for_delivery',151970.00,15197.00,136773.00,0.00,'2026-11-01 19:38:50',NULL,NULL,'2026-11-01 19:08:50','2026-11-01 19:08:50'),(87,87,'OS-FO-00087',3,3,NULL,3,'standard',NULL,NULL,NULL,NULL,'in_transit',57990.00,5799.00,52191.00,0.00,'2026-11-08 18:08:50',NULL,NULL,'2026-11-06 18:08:50','2026-11-06 18:08:50'),(88,88,'OS-FO-00088',4,4,NULL,4,'quick',NULL,NULL,NULL,NULL,'out_for_delivery',124960.00,12496.00,112464.00,0.00,'2026-11-20 10:38:50',NULL,NULL,'2026-11-20 10:08:50','2026-11-20 10:08:50'),(89,89,'OS-FO-00089',5,5,NULL,5,'standard',NULL,NULL,NULL,NULL,'in_transit',193950.00,19395.00,174555.00,0.00,'2026-11-12 18:08:50',NULL,NULL,'2026-11-10 18:08:50','2026-11-10 18:08:50'),(90,90,'OS-FO-00090',1,1,NULL,1,'quick',NULL,NULL,NULL,NULL,'delivered',259960.00,25996.00,233964.00,0.00,'2026-11-01 01:38:50','2026-11-01 01:33:50',NULL,'2026-11-01 01:08:50','2026-11-01 01:08:50'),(91,91,'OS-FO-00091',2,2,NULL,2,'standard',NULL,NULL,NULL,NULL,'delivered',161568.00,16156.80,145411.20,0.00,'2026-11-18 15:08:50','2026-11-18 07:08:50',NULL,'2026-11-16 15:08:50','2026-11-16 15:08:50'),(92,92,'OS-FO-00092',3,3,NULL,3,'standard',NULL,NULL,NULL,NULL,'delivered',84990.00,8499.00,76491.00,0.00,'2026-11-18 20:08:50','2026-11-18 12:08:50',NULL,'2026-11-16 20:08:50','2026-11-16 20:08:50'),(93,93,'OS-FO-00093',4,4,NULL,4,'standard',NULL,NULL,NULL,NULL,'in_transit',4297.00,429.70,3867.30,0.00,'2026-11-06 17:08:50',NULL,NULL,'2026-11-04 17:08:50','2026-11-04 17:08:50'),(94,94,'OS-FO-00094',5,5,NULL,5,'standard',NULL,NULL,NULL,NULL,'in_transit',6495.00,649.50,5845.50,0.00,'2026-11-01 01:08:50',NULL,NULL,'2026-10-30 01:08:50','2026-10-30 01:08:50'),(95,95,'OS-FO-00095',1,1,NULL,1,'standard',NULL,NULL,NULL,NULL,'in_transit',5196.00,519.60,4676.40,0.00,'2026-10-30 06:08:50',NULL,NULL,'2026-10-28 06:08:50','2026-10-28 06:08:50'),(96,96,'OS-FO-00096',2,2,NULL,2,'quick',NULL,NULL,NULL,NULL,'out_for_delivery',4197.00,419.70,3777.30,0.00,'2026-11-13 20:38:50',NULL,NULL,'2026-11-13 20:08:50','2026-11-13 20:08:50'),(97,97,'OS-FO-00097',3,3,NULL,3,'standard',NULL,NULL,NULL,NULL,'in_transit',85395.00,8539.50,76855.50,0.00,'2026-11-04 02:08:50',NULL,NULL,'2026-11-02 02:08:50','2026-11-02 02:08:50'),(98,98,'OS-FO-00098',4,4,NULL,4,'quick',NULL,NULL,NULL,NULL,'out_for_delivery',62998.00,6299.80,56698.20,0.00,'2026-11-23 10:38:50',NULL,NULL,'2026-11-23 10:08:50','2026-11-23 10:08:50'),(99,99,'OS-FO-00099',5,5,NULL,5,'standard',NULL,NULL,NULL,NULL,'delivered',100696.00,10069.60,90626.40,0.00,'2026-11-04 22:08:50','2026-11-04 14:08:50',NULL,'2026-11-02 22:08:50','2026-11-02 22:08:50'),(100,100,'OS-FO-00100',1,1,NULL,1,'quick',NULL,NULL,NULL,NULL,'delivered',13499.00,1349.90,12149.10,0.00,'2026-11-01 17:38:51','2026-11-01 17:33:51',NULL,'2026-11-01 17:08:51','2026-11-01 17:08:51');
/*!40000 ALTER TABLE `fulfilment_orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inventory`
--

DROP TABLE IF EXISTS `inventory`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `inventory` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `variant_id` bigint(20) unsigned NOT NULL,
  `location_id` bigint(20) unsigned NOT NULL,
  `quantity_on_hand` int(11) NOT NULL DEFAULT 0,
  `quantity_reserved` int(11) NOT NULL DEFAULT 0,
  `low_stock_threshold` int(10) unsigned NOT NULL DEFAULT 5,
  `is_quick_available` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `inventory_variant_id_location_id_unique` (`variant_id`,`location_id`),
  KEY `inventory_location_id_is_quick_available_index` (`location_id`,`is_quick_available`),
  KEY `inventory_variant_id_is_quick_available_index` (`variant_id`,`is_quick_available`),
  CONSTRAINT `inventory_location_id_foreign` FOREIGN KEY (`location_id`) REFERENCES `inventory_locations` (`id`) ON DELETE CASCADE,
  CONSTRAINT `inventory_variant_id_foreign` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=42 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inventory`
--

LOCK TABLES `inventory` WRITE;
/*!40000 ALTER TABLE `inventory` DISABLE KEYS */;
INSERT INTO `inventory` VALUES (1,1,1,100,5,10,0,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(2,2,2,100,5,10,0,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(3,3,3,100,5,10,0,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(4,4,4,100,5,10,0,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(5,5,5,100,5,10,0,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(6,6,1,100,5,10,0,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(7,7,2,100,5,10,0,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(8,8,3,100,5,10,0,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(9,9,4,100,5,10,0,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(10,10,5,100,5,10,0,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(11,11,1,100,5,10,0,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(12,12,2,100,5,10,0,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(13,13,3,100,5,10,0,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(14,14,4,100,5,10,1,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(15,15,5,100,5,10,1,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(16,16,1,100,5,10,1,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(17,17,2,100,5,10,1,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(18,18,3,100,5,10,1,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(19,19,4,100,5,10,1,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(20,20,5,100,5,10,1,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(21,21,1,100,5,10,1,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(22,22,2,100,5,10,1,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(23,23,3,100,5,10,1,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(24,24,4,100,5,10,1,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(25,25,5,100,5,10,1,'2026-11-25 15:08:43','2026-11-25 15:08:43'),(26,26,1,100,5,10,0,'2026-11-25 15:08:43','2026-11-25 15:08:43'),(27,27,2,100,5,10,0,'2026-11-25 15:08:43','2026-11-25 15:08:43'),(28,28,3,100,5,10,0,'2026-11-25 15:08:43','2026-11-25 15:08:43'),(29,29,4,100,5,10,1,'2026-11-25 15:08:43','2026-11-25 15:08:43'),(30,30,5,100,5,10,1,'2026-11-25 15:08:43','2026-11-25 15:08:43'),(31,31,1,100,5,10,1,'2026-11-25 15:08:43','2026-11-25 15:08:43'),(32,32,2,100,5,10,1,'2026-11-25 15:08:43','2026-11-25 15:08:43'),(33,33,3,100,5,10,0,'2026-11-25 15:08:43','2026-11-25 15:08:43'),(34,34,4,100,5,10,0,'2026-11-25 15:08:43','2026-11-25 15:08:43'),(35,35,5,100,5,10,0,'2026-11-25 15:08:43','2026-11-25 15:08:43'),(36,36,1,100,5,10,0,'2026-11-25 15:08:43','2026-11-25 15:08:43'),(37,37,2,100,5,10,0,'2026-11-25 15:08:43','2026-11-25 15:08:43'),(38,38,3,100,5,10,1,'2026-11-25 15:08:43','2026-11-25 15:08:43'),(39,39,4,100,5,10,1,'2026-11-25 15:08:43','2026-11-25 15:08:43'),(40,40,5,100,5,10,0,'2026-11-25 15:08:43','2026-11-25 15:08:43'),(41,41,1,100,0,5,1,'2026-11-25 18:25:50','2026-11-25 18:25:50');
/*!40000 ALTER TABLE `inventory` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inventory_locations`
--

DROP TABLE IF EXISTS `inventory_locations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `inventory_locations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `type` varchar(32) NOT NULL,
  `store_id` bigint(20) unsigned DEFAULT NULL,
  `seller_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `lat` decimal(10,7) DEFAULT NULL,
  `lng` decimal(10,7) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `inventory_locations_store_id_foreign` (`store_id`),
  KEY `inventory_locations_seller_id_is_active_index` (`seller_id`,`is_active`),
  KEY `inventory_locations_type_is_active_index` (`type`,`is_active`),
  KEY `inventory_locations_lat_lng_index` (`lat`,`lng`),
  KEY `inventory_locations_type_index` (`type`),
  KEY `inventory_locations_is_active_index` (`is_active`),
  CONSTRAINT `inventory_locations_seller_id_foreign` FOREIGN KEY (`seller_id`) REFERENCES `sellers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `inventory_locations_store_id_foreign` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inventory_locations`
--

LOCK TABLES `inventory_locations` WRITE;
/*!40000 ALTER TABLE `inventory_locations` DISABLE KEYS */;
INSERT INTO `inventory_locations` VALUES (1,'store',1,1,'Bengaluru Electronics Flagship Hub Fulfillment Center',12.9352000,77.6245000,1,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(2,'store',2,2,'Karnataka Digital Hub Fulfillment Center',12.9716000,77.5946000,1,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(3,'warehouse',3,3,'TechZone Flagship Store Indiranagar Fulfillment Center',12.9784000,77.6408000,1,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(4,'onestall_store',4,4,'ALLZONE Express Quick Pod HSR Fulfillment Center',12.9121000,77.6446000,1,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(5,'warehouse',5,5,'Deccan Electronics Store Fulfillment Center',12.9279000,77.6271000,1,'2026-11-25 15:08:42','2026-11-25 15:08:42');
/*!40000 ALTER TABLE `inventory_locations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inventory_reservations`
--

DROP TABLE IF EXISTS `inventory_reservations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `inventory_reservations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `inventory_id` bigint(20) unsigned NOT NULL,
  `order_ref` varchar(255) DEFAULT NULL,
  `cart_ref` varchar(255) DEFAULT NULL,
  `quantity` int(10) unsigned NOT NULL,
  `expires_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` varchar(32) NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `inventory_reservations_inventory_id_status_index` (`inventory_id`,`status`),
  KEY `inventory_reservations_order_ref_index` (`order_ref`),
  KEY `inventory_reservations_cart_ref_index` (`cart_ref`),
  KEY `inventory_reservations_expires_at_index` (`expires_at`),
  KEY `inventory_reservations_status_index` (`status`),
  CONSTRAINT `inventory_reservations_inventory_id_foreign` FOREIGN KEY (`inventory_id`) REFERENCES `inventory` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inventory_reservations`
--

LOCK TABLES `inventory_reservations` WRITE;
/*!40000 ALTER TABLE `inventory_reservations` DISABLE KEYS */;
/*!40000 ALTER TABLE `inventory_reservations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
INSERT INTO `jobs` VALUES (1,'default','{\"uuid\":\"d9ef4bfd-eb2f-4f5e-97cd-04dec6677685\",\"displayName\":\"App\\\\Jobs\\\\OptimizeProductMediaJob\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"App\\\\Jobs\\\\OptimizeProductMediaJob\",\"command\":\"O:32:\\\"App\\\\Jobs\\\\OptimizeProductMediaJob\\\":1:{s:7:\\\"mediaId\\\";i:41;}\",\"batchId\":null},\"createdAt\":1795631150,\"delay\":null}',0,NULL,1795631150,1795631150),(2,'default','{\"uuid\":\"9c07ce2a-a523-4550-b7cb-32d728204e21\",\"displayName\":\"App\\\\Jobs\\\\OptimizeProductMediaJob\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"App\\\\Jobs\\\\OptimizeProductMediaJob\",\"command\":\"O:32:\\\"App\\\\Jobs\\\\OptimizeProductMediaJob\\\":1:{s:7:\\\"mediaId\\\";i:42;}\",\"batchId\":null},\"createdAt\":1795631150,\"delay\":null}',0,NULL,1795631150,1795631150);
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=95 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_11_04_205240_create_permission_tables',1),(5,'2026_11_04_205245_create_activity_log_table',1),(6,'2026_11_04_205246_add_event_column_to_activity_log_table',1),(7,'2026_11_04_205247_add_batch_uuid_column_to_activity_log_table',1),(8,'2026_11_04_205250_create_personal_access_tokens_table',1),(9,'2026_11_05_000000_create_settings_table',1),(10,'2026_11_05_010000_add_identity_fields_to_users_table',1),(11,'2026_11_05_010001_create_customers_table',1),(12,'2026_11_05_010002_create_customer_addresses_table',1),(13,'2026_11_05_010003_create_sellers_table',1),(14,'2026_11_05_010004_create_seller_documents_table',1),(15,'2026_11_05_010005_create_seller_bank_accounts_table',1),(16,'2026_11_05_010006_create_stores_table',1),(17,'2026_11_05_010007_create_store_locations_table',1),(18,'2026_11_05_010008_create_store_timings_table',1),(19,'2026_11_05_010009_create_store_delivery_zones_table',1),(20,'2026_11_05_010010_create_store_staff_table',1),(21,'2026_11_05_010011_create_store_followers_table',1),(22,'2026_11_05_020000_create_categories_table',1),(23,'2026_11_05_020001_create_brands_table',1),(24,'2026_11_05_020002_create_products_table',1),(25,'2026_11_05_020003_create_product_variants_table',1),(26,'2026_11_05_020004_create_product_attributes_table',1),(27,'2026_11_05_020005_create_product_attribute_values_table',1),(28,'2026_11_05_020006_create_product_media_table',1),(29,'2026_11_05_020007_create_product_specifications_table',1),(30,'2026_11_05_020008_create_inventory_locations_table',1),(31,'2026_11_05_020009_create_inventory_table',1),(32,'2026_11_05_020010_create_stock_movements_table',1),(33,'2026_11_05_020011_create_inventory_reservations_table',1),(34,'2026_11_05_030000_create_carts_table',1),(35,'2026_11_05_030001_create_cart_items_table',1),(36,'2026_11_05_030002_create_wishlists_table',1),(37,'2026_11_05_030003_create_orders_table',1),(38,'2026_11_05_030004_create_fulfilment_orders_table',1),(39,'2026_11_05_030005_create_order_items_table',1),(40,'2026_11_05_030006_create_order_status_history_table',1),(41,'2026_11_05_030010_create_payments_table',1),(42,'2026_11_05_030011_create_refunds_table',1),(43,'2026_11_05_030012_create_commission_rules_table',1),(44,'2026_11_05_030013_create_commission_entries_table',1),(45,'2026_11_05_030014_create_seller_settlements_table',1),(46,'2026_11_05_030015_create_settlement_items_table',1),(47,'2026_11_05_030020_create_shipments_table',1),(48,'2026_11_05_030021_create_shipment_tracking_table',1),(49,'2026_11_05_030022_create_delivery_partners_table',1),(50,'2026_11_05_030023_create_delivery_assignments_table',1),(51,'2026_11_05_030024_create_ndr_cases_table',1),(52,'2026_11_05_030025_create_rto_cases_table',1),(53,'2026_11_05_030026_create_returns_table',1),(54,'2026_11_05_030027_create_cod_remittances_table',1),(55,'2026_11_05_030027_create_wallets_table',1),(56,'2026_11_05_035106_add_rejection_and_suspension_reasons_to_sellers_table',1),(57,'2026_11_05_040000_create_coupons_table',1),(58,'2026_11_05_040001_create_coupon_usages_table',1),(59,'2026_11_05_040002_add_seo_to_categories_and_rejection_to_products',1),(60,'2026_11_05_040002_create_offers_table',1),(61,'2026_11_05_040003_create_campaigns_table',1),(62,'2026_11_05_040004_create_banners_table',1),(63,'2026_11_05_040005_create_reviews_table',1),(64,'2026_11_05_040006_create_cms_pages_table',1),(65,'2026_11_05_040010_create_store_connections_table',1),(66,'2026_11_05_040011_create_woocommerce_connections_table',1),(67,'2026_11_05_040012_create_api_credentials_table',1),(68,'2026_11_05_040013_create_webhooks_table',1),(69,'2026_11_05_040014_create_sync_logs_table',1),(70,'2026_11_05_040020_create_notifications_table',1),(71,'2026_11_05_040021_create_support_tickets_table',1),(72,'2026_11_05_040022_create_ticket_messages_table',1),(73,'2026_11_05_041258_update_sellers_and_users_for_onboarding',1),(74,'2026_11_05_042916_update_stores_for_storefront_and_zones',1),(75,'2026_11_05_151242_create_product_qa_and_fulltext_indexes',1),(76,'2026_11_05_152936_add_coupon_and_save_for_later_to_cart_and_wishlist',1),(77,'2026_11_05_154600_add_idempotency_key_to_orders_table',1),(78,'2026_11_05_163200_enhance_commission_and_settlement_tables',1),(79,'2026_11_05_183000_enhance_multi_store_and_connect_shop_tables',1),(80,'2026_11_05_190000_enhance_quick_commerce_tables',1),(81,'2026_11_05_200000_create_notification_system_tables',1),(82,'2026_11_05_210000_create_seo_and_redirects_tables',1),(83,'2026_11_05_220000_create_ai_features_and_action_logs_tables',1),(84,'2026_11_05_230000_add_missing_workflow_columns_to_returns_table',1),(85,'2026_11_16_010000_enhance_delivery_partners_table',1),(86,'2026_11_16_010001_enhance_delivery_assignments_table',1),(87,'2026_11_16_010002_create_delivery_documents_table',1),(88,'2026_11_16_010003_create_rider_earnings_table',1),(89,'2026_11_16_010004_create_rider_wallets_table',1),(90,'2026_11_16_010005_create_rider_locations_history_table',1),(91,'2026_11_16_020000_add_avatar_to_delivery_partners_table',1),(92,'2026_11_16_030000_remove_internal_rider_module_tables',1),(93,'2026_11_16_040000_remove_obsolete_grocery_categories',1),(94,'2026_11_25_232914_create_seller_campaigns_table',2);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `model_has_permissions`
--

DROP TABLE IF EXISTS `model_has_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) unsigned NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `model_has_permissions`
--

LOCK TABLES `model_has_permissions` WRITE;
/*!40000 ALTER TABLE `model_has_permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `model_has_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `model_has_roles`
--

DROP TABLE IF EXISTS `model_has_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) unsigned NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `model_has_roles`
--

LOCK TABLES `model_has_roles` WRITE;
/*!40000 ALTER TABLE `model_has_roles` DISABLE KEYS */;
INSERT INTO `model_has_roles` VALUES (1,'App\\Models\\User',1),(2,'App\\Models\\User',1),(4,'App\\Models\\User',2),(4,'App\\Models\\User',3),(4,'App\\Models\\User',4),(4,'App\\Models\\User',5),(4,'App\\Models\\User',6),(10,'App\\Models\\User',7),(10,'App\\Models\\User',8),(10,'App\\Models\\User',9),(10,'App\\Models\\User',10),(10,'App\\Models\\User',11),(10,'App\\Models\\User',12),(10,'App\\Models\\User',13),(10,'App\\Models\\User',14),(10,'App\\Models\\User',15),(10,'App\\Models\\User',16),(10,'App\\Models\\User',17),(10,'App\\Models\\User',18),(10,'App\\Models\\User',19),(10,'App\\Models\\User',20),(10,'App\\Models\\User',21),(10,'App\\Models\\User',22),(10,'App\\Models\\User',23),(10,'App\\Models\\User',24),(10,'App\\Models\\User',25),(10,'App\\Models\\User',26);
/*!40000 ALTER TABLE `model_has_roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ndr_cases`
--

DROP TABLE IF EXISTS `ndr_cases`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ndr_cases` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `shipment_id` bigint(20) unsigned NOT NULL,
  `reason` varchar(255) NOT NULL,
  `attempts` int(10) unsigned NOT NULL DEFAULT 1,
  `status` varchar(32) NOT NULL DEFAULT 'pending',
  `customer_action` varchar(255) DEFAULT NULL,
  `action_notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `ndr_cases_shipment_id_status_index` (`shipment_id`,`status`),
  KEY `ndr_cases_status_index` (`status`),
  CONSTRAINT `ndr_cases_shipment_id_foreign` FOREIGN KEY (`shipment_id`) REFERENCES `shipments` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ndr_cases`
--

LOCK TABLES `ndr_cases` WRITE;
/*!40000 ALTER TABLE `ndr_cases` DISABLE KEYS */;
/*!40000 ALTER TABLE `ndr_cases` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notification_logs`
--

DROP TABLE IF EXISTS `notification_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `notification_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `notifiable_type` varchar(255) DEFAULT NULL,
  `notifiable_id` bigint(20) unsigned DEFAULT NULL,
  `event_key` varchar(64) NOT NULL,
  `channel` varchar(32) NOT NULL,
  `recipient` varchar(255) NOT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `content` text NOT NULL,
  `status` varchar(32) NOT NULL DEFAULT 'sent',
  `error_message` text DEFAULT NULL,
  `retry_count` int(10) unsigned NOT NULL DEFAULT 0,
  `sent_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notification_logs_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`),
  KEY `notification_logs_event_key_status_index` (`event_key`,`status`),
  KEY `notification_logs_created_at_status_index` (`created_at`,`status`),
  KEY `notification_logs_event_key_index` (`event_key`),
  KEY `notification_logs_channel_index` (`channel`),
  KEY `notification_logs_status_index` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notification_logs`
--

LOCK TABLES `notification_logs` WRITE;
/*!40000 ALTER TABLE `notification_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `notification_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notification_templates`
--

DROP TABLE IF EXISTS `notification_templates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `notification_templates` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `event_key` varchar(64) NOT NULL,
  `channel` varchar(32) NOT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `body` text NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `notification_templates_event_key_channel_unique` (`event_key`,`channel`),
  KEY `notification_templates_event_key_index` (`event_key`),
  KEY `notification_templates_channel_index` (`channel`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notification_templates`
--

LOCK TABLES `notification_templates` WRITE;
/*!40000 ALTER TABLE `notification_templates` DISABLE KEYS */;
/*!40000 ALTER TABLE `notification_templates` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `notifications` (
  `id` char(36) NOT NULL,
  `type` varchar(255) NOT NULL,
  `notifiable_type` varchar(255) NOT NULL,
  `notifiable_id` bigint(20) unsigned NOT NULL,
  `data` text NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `offers`
--

DROP TABLE IF EXISTS `offers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `offers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `banner` varchar(255) DEFAULT NULL,
  `type` varchar(32) NOT NULL DEFAULT 'discount',
  `value` decimal(12,2) NOT NULL DEFAULT 0.00,
  `starts_at` timestamp NULL DEFAULT NULL,
  `ends_at` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `offers_slug_unique` (`slug`),
  KEY `offers_is_active_index` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `offers`
--

LOCK TABLES `offers` WRITE;
/*!40000 ALTER TABLE `offers` DISABLE KEYS */;
/*!40000 ALTER TABLE `offers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_fraud_assessments`
--

DROP TABLE IF EXISTS `order_fraud_assessments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `order_fraud_assessments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `risk_score` smallint(5) unsigned NOT NULL DEFAULT 0,
  `risk_level` varchar(20) NOT NULL DEFAULT 'low',
  `reasons` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`reasons`)),
  `signals` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`signals`)),
  `decision` varchar(30) NOT NULL DEFAULT 'approved',
  `reviewed_by` bigint(20) unsigned DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_fraud_assessments_order_id_foreign` (`order_id`),
  KEY `order_fraud_assessments_reviewed_by_foreign` (`reviewed_by`),
  KEY `order_fraud_assessments_risk_level_index` (`risk_level`),
  KEY `order_fraud_assessments_decision_index` (`decision`),
  CONSTRAINT `order_fraud_assessments_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_fraud_assessments_reviewed_by_foreign` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_fraud_assessments`
--

LOCK TABLES `order_fraud_assessments` WRITE;
/*!40000 ALTER TABLE `order_fraud_assessments` DISABLE KEYS */;
/*!40000 ALTER TABLE `order_fraud_assessments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `order_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `fulfilment_order_id` bigint(20) unsigned NOT NULL,
  `product_id` bigint(20) unsigned NOT NULL,
  `variant_id` bigint(20) unsigned NOT NULL,
  `title` varchar(255) NOT NULL,
  `variant_name` varchar(255) DEFAULT NULL,
  `sku` varchar(255) NOT NULL,
  `qty` int(10) unsigned NOT NULL DEFAULT 1,
  `price` decimal(12,2) NOT NULL,
  `tax` decimal(12,2) NOT NULL DEFAULT 0.00,
  `discount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_items_product_id_foreign` (`product_id`),
  KEY `order_items_variant_id_foreign` (`variant_id`),
  KEY `order_items_fulfilment_order_id_product_id_index` (`fulfilment_order_id`,`product_id`),
  CONSTRAINT `order_items_fulfilment_order_id_foreign` FOREIGN KEY (`fulfilment_order_id`) REFERENCES `fulfilment_orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_variant_id_foreign` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=210 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
INSERT INTO `order_items` VALUES (1,1,2,2,'LG 242L 3-Star Smart Inverter Frost-Free Double Door Refrigerator','Standard Pack','AZ-SKU-0002',1,25990.00,4678.20,0.00,30668.20,'2026-11-04 18:08:48','2026-11-04 18:08:48'),(2,1,3,3,'Whirlpool 192L 3-Star Direct-Cool Single Door Refrigerator','Standard Pack','AZ-SKU-0003',1,14990.00,2698.20,0.00,17688.20,'2026-11-04 18:08:48','2026-11-04 18:08:48'),(3,1,4,4,'Haier 325L 3-Star Frost Free Bottom Mounted Refrigerator','Standard Pack','AZ-SKU-0004',1,34990.00,6298.20,0.00,41288.20,'2026-11-04 18:08:48','2026-11-04 18:08:48'),(4,2,3,3,'Whirlpool 192L 3-Star Direct-Cool Single Door Refrigerator','Standard Pack','AZ-SKU-0003',2,14990.00,5396.40,0.00,35376.40,'2026-11-12 20:08:48','2026-11-12 20:08:48'),(5,2,4,4,'Haier 325L 3-Star Frost Free Bottom Mounted Refrigerator','Standard Pack','AZ-SKU-0004',2,34990.00,12596.40,0.00,82576.40,'2026-11-12 20:08:48','2026-11-12 20:08:48'),(6,3,4,4,'Haier 325L 3-Star Frost Free Bottom Mounted Refrigerator','Standard Pack','AZ-SKU-0004',2,34990.00,12596.40,0.00,82576.40,'2026-11-17 19:08:48','2026-11-17 19:08:48'),(7,3,5,5,'Voltas 1.5 Ton 3 Star Inverter Split AC (Copper Condenser)','Standard Pack','AZ-SKU-0005',2,36490.00,13136.40,0.00,86116.40,'2026-11-17 19:08:48','2026-11-17 19:08:48'),(8,4,5,5,'Voltas 1.5 Ton 3 Star Inverter Split AC (Copper Condenser)','Standard Pack','AZ-SKU-0005',2,36490.00,13136.40,0.00,86116.40,'2026-11-11 14:08:48','2026-11-11 14:08:48'),(9,4,6,6,'Daikin 1.5 Ton 5 Star Inverter Split AC with PM 2.5 Filter','Standard Pack','AZ-SKU-0006',2,45490.00,16376.40,0.00,107356.40,'2026-11-11 14:08:48','2026-11-11 14:08:48'),(10,4,7,7,'LG 1.5 Ton 5 Star AI DUAL Inverter Split AC','Standard Pack','AZ-SKU-0007',2,46990.00,16916.40,0.00,110896.40,'2026-11-11 14:08:48','2026-11-11 14:08:48'),(11,5,6,6,'Daikin 1.5 Ton 5 Star Inverter Split AC with PM 2.5 Filter','Standard Pack','AZ-SKU-0006',2,45490.00,16376.40,0.00,107356.40,'2026-11-20 09:08:48','2026-11-20 09:08:48'),(12,5,7,7,'LG 1.5 Ton 5 Star AI DUAL Inverter Split AC','Standard Pack','AZ-SKU-0007',2,46990.00,16916.40,0.00,110896.40,'2026-11-20 09:08:48','2026-11-20 09:08:48'),(13,5,8,8,'Sony Bravia 139 cm (55 inches) 4K Ultra HD Smart LED Google TV','Standard Pack','AZ-SKU-0008',2,57990.00,20876.40,0.00,136856.40,'2026-11-20 09:08:48','2026-11-20 09:08:48'),(14,6,7,7,'LG 1.5 Ton 5 Star AI DUAL Inverter Split AC','Standard Pack','AZ-SKU-0007',2,46990.00,16916.40,0.00,110896.40,'2026-11-17 18:08:48','2026-11-17 18:08:48'),(15,6,8,8,'Sony Bravia 139 cm (55 inches) 4K Ultra HD Smart LED Google TV','Standard Pack','AZ-SKU-0008',2,57990.00,20876.40,0.00,136856.40,'2026-11-17 18:08:48','2026-11-17 18:08:48'),(16,7,8,8,'Sony Bravia 139 cm (55 inches) 4K Ultra HD Smart LED Google TV','Standard Pack','AZ-SKU-0008',2,57990.00,20876.40,0.00,136856.40,'2026-11-12 16:08:48','2026-11-12 16:08:48'),(17,7,9,9,'Samsung 108 cm (43 inches) Crystal 4K Vivid Pro Ultra HD Smart TV','Standard Pack','AZ-SKU-0009',1,28990.00,5218.20,0.00,34208.20,'2026-11-12 16:08:48','2026-11-12 16:08:48'),(18,7,10,10,'LG 80 cm (32 inches) HD Ready Smart LED TV 32LM563BPTC','Standard Pack','AZ-SKU-0010',1,13990.00,2518.20,0.00,16508.20,'2026-11-12 16:08:48','2026-11-12 16:08:48'),(19,8,9,9,'Samsung 108 cm (43 inches) Crystal 4K Vivid Pro Ultra HD Smart TV','Standard Pack','AZ-SKU-0009',1,28990.00,5218.20,0.00,34208.20,'2026-11-13 18:08:48','2026-11-13 18:08:48'),(20,9,10,10,'LG 80 cm (32 inches) HD Ready Smart LED TV 32LM563BPTC','Standard Pack','AZ-SKU-0010',1,13990.00,2518.20,0.00,16508.20,'2026-11-22 22:08:48','2026-11-22 22:08:48'),(21,10,11,11,'HP 15s 12th Gen Intel Core i5 15.6-inch FHD Thin & Light Laptop','Standard Pack','AZ-SKU-0011',2,52990.00,19076.40,0.00,125056.40,'2026-11-19 19:08:48','2026-11-19 19:08:48'),(22,10,12,12,'Dell Inspiron 3520 12th Gen Intel Core i3 15.6\" Laptop','Standard Pack','AZ-SKU-0012',1,36990.00,6658.20,0.00,43648.20,'2026-11-19 19:08:48','2026-11-19 19:08:48'),(23,11,12,12,'Dell Inspiron 3520 12th Gen Intel Core i3 15.6\" Laptop','Standard Pack','AZ-SKU-0012',2,36990.00,13316.40,0.00,87296.40,'2026-11-08 02:08:48','2026-11-08 02:08:48'),(24,12,13,13,'Apple MacBook Air M2 Chip (13.6-inch, 8GB RAM, 256GB SSD) Midnight','Standard Pack','AZ-SKU-0013',2,84990.00,30596.40,0.00,200576.40,'2026-11-24 07:08:48','2026-11-24 07:08:48'),(25,12,14,14,'Boat Airdopes 141 Bluetooth Wireless Earbuds 42H Playtime','Standard Pack','AZ-SKU-0014',1,1299.00,233.82,0.00,1532.82,'2026-11-24 07:08:48','2026-11-24 07:08:48'),(26,13,14,14,'Boat Airdopes 141 Bluetooth Wireless Earbuds 42H Playtime','Standard Pack','AZ-SKU-0014',1,1299.00,233.82,0.00,1532.82,'2026-11-24 18:08:48','2026-11-24 18:08:48'),(27,14,15,15,'Boat Rockerz 450 Bluetooth On Ear Headphones with Mic','Standard Pack','AZ-SKU-0015',2,1499.00,539.64,0.00,3537.64,'2026-11-21 02:08:48','2026-11-21 02:08:48'),(28,14,16,16,'Boat Stone 180 5W Portable Bluetooth Speaker with IPX7','Standard Pack','AZ-SKU-0016',1,999.00,179.82,0.00,1178.82,'2026-11-21 02:08:48','2026-11-21 02:08:48'),(29,15,16,16,'Boat Stone 180 5W Portable Bluetooth Speaker with IPX7','Standard Pack','AZ-SKU-0016',2,999.00,359.64,0.00,2357.64,'2026-11-24 08:08:48','2026-11-24 08:08:48'),(30,15,17,17,'Noise ColorFit Pulse Grand Smartwatch 1.69\" HD Display','Standard Pack','AZ-SKU-0017',2,1499.00,539.64,0.00,3537.64,'2026-11-24 08:08:48','2026-11-24 08:08:48'),(31,15,18,18,'Noise Buds VS104 Truly Wireless Earbuds 45h Playtime','Standard Pack','AZ-SKU-0018',1,1199.00,215.82,0.00,1414.82,'2026-11-24 08:08:48','2026-11-24 08:08:48'),(32,16,17,17,'Noise ColorFit Pulse Grand Smartwatch 1.69\" HD Display','Standard Pack','AZ-SKU-0017',2,1499.00,539.64,0.00,3537.64,'2026-11-24 23:08:48','2026-11-24 23:08:48'),(33,16,18,18,'Noise Buds VS104 Truly Wireless Earbuds 45h Playtime','Standard Pack','AZ-SKU-0018',2,1199.00,431.64,0.00,2829.64,'2026-11-24 23:08:48','2026-11-24 23:08:48'),(34,17,18,18,'Noise Buds VS104 Truly Wireless Earbuds 45h Playtime','Standard Pack','AZ-SKU-0018',2,1199.00,431.64,0.00,2829.64,'2026-11-11 17:08:48','2026-11-11 17:08:48'),(35,17,19,19,'OnePlus Nord CE 4 Lite 5G (8GB RAM, 128GB Storage) Super Silver','Standard Pack','AZ-SKU-0019',2,19999.00,7199.64,0.00,47197.64,'2026-11-11 17:08:48','2026-11-11 17:08:48'),(36,18,19,19,'OnePlus Nord CE 4 Lite 5G (8GB RAM, 128GB Storage) Super Silver','Standard Pack','AZ-SKU-0019',2,19999.00,7199.64,0.00,47197.64,'2026-11-15 11:08:48','2026-11-15 11:08:48'),(37,19,20,20,'OnePlus 12R 5G (16GB RAM, 256GB Storage) Cool Blue','Standard Pack','AZ-SKU-0020',2,42999.00,15479.64,0.00,101477.64,'2026-11-25 02:08:48','2026-11-25 02:08:48'),(38,20,21,21,'Samsung Galaxy M15 5G (6GB RAM, 128GB Storage) Celestial Blue','Standard Pack','AZ-SKU-0021',1,13499.00,2429.82,0.00,15928.82,'2026-11-20 18:08:48','2026-11-20 18:08:48'),(39,21,22,22,'Samsung 25W Fast Type-C Travel Adapter (Without Cable)','Standard Pack','AZ-SKU-0022',1,1199.00,215.82,0.00,1414.82,'2026-11-23 18:08:48','2026-11-23 18:08:48'),(40,21,23,23,'Apple iPhone 15 (128 GB) - Blue with Dynamic Island','Standard Pack','AZ-SKU-0023',2,69990.00,25196.40,0.00,165176.40,'2026-11-23 18:08:48','2026-11-23 18:08:48'),(41,22,23,23,'Apple iPhone 15 (128 GB) - Blue with Dynamic Island','Standard Pack','AZ-SKU-0023',2,69990.00,25196.40,0.00,165176.40,'2026-10-27 09:08:48','2026-10-27 09:08:48'),(42,22,24,24,'Samsung Galaxy S24 5G (8GB RAM, 128GB Storage) Onyx Black','Standard Pack','AZ-SKU-0024',2,64990.00,23396.40,0.00,153376.40,'2026-10-27 09:08:48','2026-10-27 09:08:48'),(43,22,25,25,'Sony WH-1000XM4 Wireless Premium Noise Cancelling Headphones','Standard Pack','AZ-SKU-0025',2,22990.00,8276.40,0.00,54256.40,'2026-10-27 09:08:48','2026-10-27 09:08:48'),(44,23,24,24,'Samsung Galaxy S24 5G (8GB RAM, 128GB Storage) Onyx Black','Standard Pack','AZ-SKU-0024',2,64990.00,23396.40,0.00,153376.40,'2026-11-01 18:08:48','2026-11-01 18:08:48'),(45,23,25,25,'Sony WH-1000XM4 Wireless Premium Noise Cancelling Headphones','Standard Pack','AZ-SKU-0025',2,22990.00,8276.40,0.00,54256.40,'2026-11-01 18:08:48','2026-11-01 18:08:48'),(46,23,26,26,'IFB 7 Kg 5 Star Front Load Washing Machine with AI Powered Steam','Standard Pack','AZ-SKU-0026',2,28990.00,10436.40,0.00,68416.40,'2026-11-01 18:08:48','2026-11-01 18:08:48'),(47,24,25,25,'Sony WH-1000XM4 Wireless Premium Noise Cancelling Headphones','Standard Pack','AZ-SKU-0025',2,22990.00,8276.40,0.00,54256.40,'2026-11-22 13:08:48','2026-11-22 13:08:48'),(48,24,26,26,'IFB 7 Kg 5 Star Front Load Washing Machine with AI Powered Steam','Standard Pack','AZ-SKU-0026',2,28990.00,10436.40,0.00,68416.40,'2026-11-22 13:08:48','2026-11-22 13:08:48'),(49,24,27,27,'Philips Digital Air Fryer HD9252/90 with Rapid Air Technology 4.1L','Standard Pack','AZ-SKU-0027',1,7499.00,1349.82,0.00,8848.82,'2026-11-22 13:08:48','2026-11-22 13:08:48'),(50,25,26,26,'IFB 7 Kg 5 Star Front Load Washing Machine with AI Powered Steam','Standard Pack','AZ-SKU-0026',2,28990.00,10436.40,0.00,68416.40,'2026-10-28 20:08:49','2026-10-28 20:08:49'),(51,25,27,27,'Philips Digital Air Fryer HD9252/90 with Rapid Air Technology 4.1L','Standard Pack','AZ-SKU-0027',2,7499.00,2699.64,0.00,17697.64,'2026-10-28 20:08:49','2026-10-28 20:08:49'),(52,26,27,27,'Philips Digital Air Fryer HD9252/90 with Rapid Air Technology 4.1L','Standard Pack','AZ-SKU-0027',1,7499.00,1349.82,0.00,8848.82,'2026-11-18 23:08:49','2026-11-18 23:08:49'),(53,27,28,28,'LG 28L Convection Microwave Oven with Charcoal Heater (Black)','Standard Pack','AZ-SKU-0028',2,16490.00,5936.40,0.00,38916.40,'2026-11-15 14:08:49','2026-11-15 14:08:49'),(54,27,29,29,'Logitech MK295 Silent Wireless Keyboard and Mouse Combo','Standard Pack','AZ-SKU-0029',1,2195.00,395.10,0.00,2590.10,'2026-11-15 14:08:49','2026-11-15 14:08:49'),(55,28,29,29,'Logitech MK295 Silent Wireless Keyboard and Mouse Combo','Standard Pack','AZ-SKU-0029',1,2195.00,395.10,0.00,2590.10,'2026-11-14 03:08:49','2026-11-14 03:08:49'),(56,28,30,30,'SanDisk Ultra Dual Drive Go 128GB USB Type-C Flash Drive','Standard Pack','AZ-SKU-0030',2,1199.00,431.64,0.00,2829.64,'2026-11-14 03:08:49','2026-11-14 03:08:49'),(57,28,31,31,'TP-Link Archer C6 Gigabit Dual Band Wireless AC1200 MU-MIMO Router','Standard Pack','AZ-SKU-0031',1,2299.00,413.82,0.00,2712.82,'2026-11-14 03:08:49','2026-11-14 03:08:49'),(58,29,30,30,'SanDisk Ultra Dual Drive Go 128GB USB Type-C Flash Drive','Standard Pack','AZ-SKU-0030',2,1199.00,431.64,0.00,2829.64,'2026-11-05 10:08:49','2026-11-05 10:08:49'),(59,29,31,31,'TP-Link Archer C6 Gigabit Dual Band Wireless AC1200 MU-MIMO Router','Standard Pack','AZ-SKU-0031',2,2299.00,827.64,0.00,5425.64,'2026-11-05 10:08:49','2026-11-05 10:08:49'),(60,30,31,31,'TP-Link Archer C6 Gigabit Dual Band Wireless AC1200 MU-MIMO Router','Standard Pack','AZ-SKU-0031',2,2299.00,827.64,0.00,5425.64,'2026-11-19 23:08:49','2026-11-19 23:08:49'),(61,30,32,32,'Zebronics 24-inch 75Hz Full HD IPS Slim Bezel Gaming Monitor','Standard Pack','AZ-SKU-0032',2,7499.00,2699.64,0.00,17697.64,'2026-11-19 23:08:49','2026-11-19 23:08:49'),(62,30,33,33,'Kent Grand Plus RO+UV+UF+TDS Control Water Purifier 9L','Standard Pack','AZ-SKU-0033',1,15490.00,2788.20,0.00,18278.20,'2026-11-19 23:08:49','2026-11-19 23:08:49'),(63,31,32,32,'Zebronics 24-inch 75Hz Full HD IPS Slim Bezel Gaming Monitor','Standard Pack','AZ-SKU-0032',2,7499.00,2699.64,0.00,17697.64,'2026-11-23 13:08:49','2026-11-23 13:08:49'),(64,31,33,33,'Kent Grand Plus RO+UV+UF+TDS Control Water Purifier 9L','Standard Pack','AZ-SKU-0033',2,15490.00,5576.40,0.00,36556.40,'2026-11-23 13:08:49','2026-11-23 13:08:49'),(65,32,33,33,'Kent Grand Plus RO+UV+UF+TDS Control Water Purifier 9L','Standard Pack','AZ-SKU-0033',1,15490.00,2788.20,0.00,18278.20,'2026-10-29 21:08:49','2026-10-29 21:08:49'),(66,33,34,34,'Bajaj New Shakti Neo 15L Vertical Storage Water Heater Geyser','Standard Pack','AZ-SKU-0034',1,6199.00,1115.82,0.00,7314.82,'2026-11-01 11:08:49','2026-11-01 11:08:49'),(67,33,35,35,'Samsung 8.0 kg Fully-Automatic Front Loading Washing Machine','Standard Pack','AZ-SKU-0035',1,33990.00,6118.20,0.00,40108.20,'2026-11-01 11:08:49','2026-11-01 11:08:49'),(68,33,36,36,'Voltas Beko 8 Place Table Top Dishwasher (Silver)','Standard Pack','AZ-SKU-0036',2,18990.00,6836.40,0.00,44816.40,'2026-11-01 11:08:49','2026-11-01 11:08:49'),(69,34,35,35,'Samsung 8.0 kg Fully-Automatic Front Loading Washing Machine','Standard Pack','AZ-SKU-0035',2,33990.00,12236.40,0.00,80216.40,'2026-10-31 18:08:49','2026-10-31 18:08:49'),(70,34,36,36,'Voltas Beko 8 Place Table Top Dishwasher (Silver)','Standard Pack','AZ-SKU-0036',1,18990.00,3418.20,0.00,22408.20,'2026-10-31 18:08:49','2026-10-31 18:08:49'),(71,34,37,37,'Havells Glaze 1200mm BLDC Motor Energy Saving Ceiling Fan with Remote','Standard Pack','AZ-SKU-0037',2,3299.00,1187.64,0.00,7785.64,'2026-10-31 18:08:49','2026-10-31 18:08:49'),(72,35,36,36,'Voltas Beko 8 Place Table Top Dishwasher (Silver)','Standard Pack','AZ-SKU-0036',2,18990.00,6836.40,0.00,44816.40,'2026-11-16 03:08:49','2026-11-16 03:08:49'),(73,35,37,37,'Havells Glaze 1200mm BLDC Motor Energy Saving Ceiling Fan with Remote','Standard Pack','AZ-SKU-0037',2,3299.00,1187.64,0.00,7785.64,'2026-11-16 03:08:49','2026-11-16 03:08:49'),(74,36,37,37,'Havells Glaze 1200mm BLDC Motor Energy Saving Ceiling Fan with Remote','Standard Pack','AZ-SKU-0037',1,3299.00,593.82,0.00,3892.82,'2026-11-25 01:08:49','2026-11-25 01:08:49'),(75,37,38,38,'Boat Wave Call 2 Smart Watch with 1.83\" HD Display & Bluetooth Calling','Standard Pack','AZ-SKU-0038',1,1499.00,269.82,0.00,1768.82,'2026-11-08 13:08:49','2026-11-08 13:08:49'),(76,38,39,39,'Sony HT-S20R Real 5.1ch Dolby Digital Soundbar with Subwoofer 400W','Standard Pack','AZ-SKU-0039',1,15990.00,2878.20,0.00,18868.20,'2026-11-18 18:08:49','2026-11-18 18:08:49'),(77,38,40,40,'LG 190L 4-Star Smart Inverter Direct-Cool Single Door Refrigerator','Standard Pack','AZ-SKU-0040',2,16490.00,5936.40,0.00,38916.40,'2026-11-18 18:08:49','2026-11-18 18:08:49'),(78,39,40,40,'LG 190L 4-Star Smart Inverter Direct-Cool Single Door Refrigerator','Standard Pack','AZ-SKU-0040',2,16490.00,5936.40,0.00,38916.40,'2026-11-10 08:08:49','2026-11-10 08:08:49'),(79,39,1,1,'Samsung 253L 3-Star Inverter Double Door Refrigerator','Standard Pack','AZ-SKU-0001',1,24490.00,4408.20,0.00,28898.20,'2026-11-10 08:08:49','2026-11-10 08:08:49'),(80,40,1,1,'Samsung 253L 3-Star Inverter Double Door Refrigerator','Standard Pack','AZ-SKU-0001',2,24490.00,8816.40,0.00,57796.40,'2026-11-07 02:08:49','2026-11-07 02:08:49'),(81,40,2,2,'LG 242L 3-Star Smart Inverter Frost-Free Double Door Refrigerator','Standard Pack','AZ-SKU-0002',1,25990.00,4678.20,0.00,30668.20,'2026-11-07 02:08:49','2026-11-07 02:08:49'),(82,40,3,3,'Whirlpool 192L 3-Star Direct-Cool Single Door Refrigerator','Standard Pack','AZ-SKU-0003',1,14990.00,2698.20,0.00,17688.20,'2026-11-07 02:08:49','2026-11-07 02:08:49'),(83,41,2,2,'LG 242L 3-Star Smart Inverter Frost-Free Double Door Refrigerator','Standard Pack','AZ-SKU-0002',1,25990.00,4678.20,0.00,30668.20,'2026-11-12 22:08:49','2026-11-12 22:08:49'),(84,41,3,3,'Whirlpool 192L 3-Star Direct-Cool Single Door Refrigerator','Standard Pack','AZ-SKU-0003',1,14990.00,2698.20,0.00,17688.20,'2026-11-12 22:08:49','2026-11-12 22:08:49'),(85,42,3,3,'Whirlpool 192L 3-Star Direct-Cool Single Door Refrigerator','Standard Pack','AZ-SKU-0003',1,14990.00,2698.20,0.00,17688.20,'2026-11-01 20:08:49','2026-11-01 20:08:49'),(86,43,4,4,'Haier 325L 3-Star Frost Free Bottom Mounted Refrigerator','Standard Pack','AZ-SKU-0004',1,34990.00,6298.20,0.00,41288.20,'2026-11-04 08:08:49','2026-11-04 08:08:49'),(87,43,5,5,'Voltas 1.5 Ton 3 Star Inverter Split AC (Copper Condenser)','Standard Pack','AZ-SKU-0005',1,36490.00,6568.20,0.00,43058.20,'2026-11-04 08:08:49','2026-11-04 08:08:49'),(88,43,6,6,'Daikin 1.5 Ton 5 Star Inverter Split AC with PM 2.5 Filter','Standard Pack','AZ-SKU-0006',1,45490.00,8188.20,0.00,53678.20,'2026-11-04 08:08:49','2026-11-04 08:08:49'),(89,44,5,5,'Voltas 1.5 Ton 3 Star Inverter Split AC (Copper Condenser)','Standard Pack','AZ-SKU-0005',1,36490.00,6568.20,0.00,43058.20,'2026-11-21 09:08:49','2026-11-21 09:08:49'),(90,44,6,6,'Daikin 1.5 Ton 5 Star Inverter Split AC with PM 2.5 Filter','Standard Pack','AZ-SKU-0006',1,45490.00,8188.20,0.00,53678.20,'2026-11-21 09:08:49','2026-11-21 09:08:49'),(91,45,6,6,'Daikin 1.5 Ton 5 Star Inverter Split AC with PM 2.5 Filter','Standard Pack','AZ-SKU-0006',2,45490.00,16376.40,0.00,107356.40,'2026-11-02 18:08:49','2026-11-02 18:08:49'),(92,45,7,7,'LG 1.5 Ton 5 Star AI DUAL Inverter Split AC','Standard Pack','AZ-SKU-0007',1,46990.00,8458.20,0.00,55448.20,'2026-11-02 18:08:49','2026-11-02 18:08:49'),(93,45,8,8,'Sony Bravia 139 cm (55 inches) 4K Ultra HD Smart LED Google TV','Standard Pack','AZ-SKU-0008',2,57990.00,20876.40,0.00,136856.40,'2026-11-02 18:08:49','2026-11-02 18:08:49'),(94,46,7,7,'LG 1.5 Ton 5 Star AI DUAL Inverter Split AC','Standard Pack','AZ-SKU-0007',1,46990.00,8458.20,0.00,55448.20,'2026-11-07 05:08:49','2026-11-07 05:08:49'),(95,46,8,8,'Sony Bravia 139 cm (55 inches) 4K Ultra HD Smart LED Google TV','Standard Pack','AZ-SKU-0008',1,57990.00,10438.20,0.00,68428.20,'2026-11-07 05:08:49','2026-11-07 05:08:49'),(96,47,8,8,'Sony Bravia 139 cm (55 inches) 4K Ultra HD Smart LED Google TV','Standard Pack','AZ-SKU-0008',2,57990.00,20876.40,0.00,136856.40,'2026-11-18 06:08:49','2026-11-18 06:08:49'),(97,47,9,9,'Samsung 108 cm (43 inches) Crystal 4K Vivid Pro Ultra HD Smart TV','Standard Pack','AZ-SKU-0009',2,28990.00,10436.40,0.00,68416.40,'2026-11-18 06:08:49','2026-11-18 06:08:49'),(98,48,9,9,'Samsung 108 cm (43 inches) Crystal 4K Vivid Pro Ultra HD Smart TV','Standard Pack','AZ-SKU-0009',2,28990.00,10436.40,0.00,68416.40,'2026-11-25 09:08:49','2026-11-25 09:08:49'),(99,48,10,10,'LG 80 cm (32 inches) HD Ready Smart LED TV 32LM563BPTC','Standard Pack','AZ-SKU-0010',2,13990.00,5036.40,0.00,33016.40,'2026-11-25 09:08:49','2026-11-25 09:08:49'),(100,49,10,10,'LG 80 cm (32 inches) HD Ready Smart LED TV 32LM563BPTC','Standard Pack','AZ-SKU-0010',2,13990.00,5036.40,0.00,33016.40,'2026-10-28 07:08:49','2026-10-28 07:08:49'),(101,49,11,11,'HP 15s 12th Gen Intel Core i5 15.6-inch FHD Thin & Light Laptop','Standard Pack','AZ-SKU-0011',1,52990.00,9538.20,0.00,62528.20,'2026-10-28 07:08:49','2026-10-28 07:08:49'),(102,49,12,12,'Dell Inspiron 3520 12th Gen Intel Core i3 15.6\" Laptop','Standard Pack','AZ-SKU-0012',1,36990.00,6658.20,0.00,43648.20,'2026-10-28 07:08:49','2026-10-28 07:08:49'),(103,50,11,11,'HP 15s 12th Gen Intel Core i5 15.6-inch FHD Thin & Light Laptop','Standard Pack','AZ-SKU-0011',1,52990.00,9538.20,0.00,62528.20,'2026-11-22 21:08:49','2026-11-22 21:08:49'),(104,51,12,12,'Dell Inspiron 3520 12th Gen Intel Core i3 15.6\" Laptop','Standard Pack','AZ-SKU-0012',1,36990.00,6658.20,0.00,43648.20,'2026-11-04 23:08:49','2026-11-04 23:08:49'),(105,51,13,13,'Apple MacBook Air M2 Chip (13.6-inch, 8GB RAM, 256GB SSD) Midnight','Standard Pack','AZ-SKU-0013',1,84990.00,15298.20,0.00,100288.20,'2026-11-04 23:08:49','2026-11-04 23:08:49'),(106,52,13,13,'Apple MacBook Air M2 Chip (13.6-inch, 8GB RAM, 256GB SSD) Midnight','Standard Pack','AZ-SKU-0013',2,84990.00,30596.40,0.00,200576.40,'2026-10-29 09:08:49','2026-10-29 09:08:49'),(107,52,14,14,'Boat Airdopes 141 Bluetooth Wireless Earbuds 42H Playtime','Standard Pack','AZ-SKU-0014',2,1299.00,467.64,0.00,3065.64,'2026-10-29 09:08:49','2026-10-29 09:08:49'),(108,53,14,14,'Boat Airdopes 141 Bluetooth Wireless Earbuds 42H Playtime','Standard Pack','AZ-SKU-0014',1,1299.00,233.82,0.00,1532.82,'2026-11-03 10:08:49','2026-11-03 10:08:49'),(109,53,15,15,'Boat Rockerz 450 Bluetooth On Ear Headphones with Mic','Standard Pack','AZ-SKU-0015',2,1499.00,539.64,0.00,3537.64,'2026-11-03 10:08:49','2026-11-03 10:08:49'),(110,54,15,15,'Boat Rockerz 450 Bluetooth On Ear Headphones with Mic','Standard Pack','AZ-SKU-0015',2,1499.00,539.64,0.00,3537.64,'2026-11-10 22:08:49','2026-11-10 22:08:49'),(111,54,16,16,'Boat Stone 180 5W Portable Bluetooth Speaker with IPX7','Standard Pack','AZ-SKU-0016',2,999.00,359.64,0.00,2357.64,'2026-11-10 22:08:49','2026-11-10 22:08:49'),(112,54,17,17,'Noise ColorFit Pulse Grand Smartwatch 1.69\" HD Display','Standard Pack','AZ-SKU-0017',1,1499.00,269.82,0.00,1768.82,'2026-11-10 22:08:49','2026-11-10 22:08:49'),(113,55,16,16,'Boat Stone 180 5W Portable Bluetooth Speaker with IPX7','Standard Pack','AZ-SKU-0016',2,999.00,359.64,0.00,2357.64,'2026-11-09 12:08:49','2026-11-09 12:08:49'),(114,55,17,17,'Noise ColorFit Pulse Grand Smartwatch 1.69\" HD Display','Standard Pack','AZ-SKU-0017',1,1499.00,269.82,0.00,1768.82,'2026-11-09 12:08:49','2026-11-09 12:08:49'),(115,55,18,18,'Noise Buds VS104 Truly Wireless Earbuds 45h Playtime','Standard Pack','AZ-SKU-0018',2,1199.00,431.64,0.00,2829.64,'2026-11-09 12:08:49','2026-11-09 12:08:49'),(116,56,17,17,'Noise ColorFit Pulse Grand Smartwatch 1.69\" HD Display','Standard Pack','AZ-SKU-0017',2,1499.00,539.64,0.00,3537.64,'2026-11-13 14:08:49','2026-11-13 14:08:49'),(117,57,18,18,'Noise Buds VS104 Truly Wireless Earbuds 45h Playtime','Standard Pack','AZ-SKU-0018',1,1199.00,215.82,0.00,1414.82,'2026-11-24 08:08:49','2026-11-24 08:08:49'),(118,57,19,19,'OnePlus Nord CE 4 Lite 5G (8GB RAM, 128GB Storage) Super Silver','Standard Pack','AZ-SKU-0019',1,19999.00,3599.82,0.00,23598.82,'2026-11-24 08:08:49','2026-11-24 08:08:49'),(119,58,19,19,'OnePlus Nord CE 4 Lite 5G (8GB RAM, 128GB Storage) Super Silver','Standard Pack','AZ-SKU-0019',1,19999.00,3599.82,0.00,23598.82,'2026-11-01 14:08:49','2026-11-01 14:08:49'),(120,58,20,20,'OnePlus 12R 5G (16GB RAM, 256GB Storage) Cool Blue','Standard Pack','AZ-SKU-0020',1,42999.00,7739.82,0.00,50738.82,'2026-11-01 14:08:49','2026-11-01 14:08:49'),(121,58,21,21,'Samsung Galaxy M15 5G (6GB RAM, 128GB Storage) Celestial Blue','Standard Pack','AZ-SKU-0021',2,13499.00,4859.64,0.00,31857.64,'2026-11-01 14:08:49','2026-11-01 14:08:49'),(122,59,20,20,'OnePlus 12R 5G (16GB RAM, 256GB Storage) Cool Blue','Standard Pack','AZ-SKU-0020',2,42999.00,15479.64,0.00,101477.64,'2026-11-13 18:08:50','2026-11-13 18:08:50'),(123,60,21,21,'Samsung Galaxy M15 5G (6GB RAM, 128GB Storage) Celestial Blue','Standard Pack','AZ-SKU-0021',2,13499.00,4859.64,0.00,31857.64,'2026-11-09 18:08:50','2026-11-09 18:08:50'),(124,60,22,22,'Samsung 25W Fast Type-C Travel Adapter (Without Cable)','Standard Pack','AZ-SKU-0022',2,1199.00,431.64,0.00,2829.64,'2026-11-09 18:08:50','2026-11-09 18:08:50'),(125,60,23,23,'Apple iPhone 15 (128 GB) - Blue with Dynamic Island','Standard Pack','AZ-SKU-0023',1,69990.00,12598.20,0.00,82588.20,'2026-11-09 18:08:50','2026-11-09 18:08:50'),(126,61,22,22,'Samsung 25W Fast Type-C Travel Adapter (Without Cable)','Standard Pack','AZ-SKU-0022',2,1199.00,431.64,0.00,2829.64,'2026-10-29 12:08:50','2026-10-29 12:08:50'),(127,62,23,23,'Apple iPhone 15 (128 GB) - Blue with Dynamic Island','Standard Pack','AZ-SKU-0023',2,69990.00,25196.40,0.00,165176.40,'2026-11-18 13:08:50','2026-11-18 13:08:50'),(128,63,24,24,'Samsung Galaxy S24 5G (8GB RAM, 128GB Storage) Onyx Black','Standard Pack','AZ-SKU-0024',2,64990.00,23396.40,0.00,153376.40,'2026-11-09 04:08:50','2026-11-09 04:08:50'),(129,63,25,25,'Sony WH-1000XM4 Wireless Premium Noise Cancelling Headphones','Standard Pack','AZ-SKU-0025',1,22990.00,4138.20,0.00,27128.20,'2026-11-09 04:08:50','2026-11-09 04:08:50'),(130,64,25,25,'Sony WH-1000XM4 Wireless Premium Noise Cancelling Headphones','Standard Pack','AZ-SKU-0025',1,22990.00,4138.20,0.00,27128.20,'2026-11-08 00:08:50','2026-11-08 00:08:50'),(131,65,26,26,'IFB 7 Kg 5 Star Front Load Washing Machine with AI Powered Steam','Standard Pack','AZ-SKU-0026',1,28990.00,5218.20,0.00,34208.20,'2026-11-12 21:08:50','2026-11-12 21:08:50'),(132,65,27,27,'Philips Digital Air Fryer HD9252/90 with Rapid Air Technology 4.1L','Standard Pack','AZ-SKU-0027',1,7499.00,1349.82,0.00,8848.82,'2026-11-12 21:08:50','2026-11-12 21:08:50'),(133,66,27,27,'Philips Digital Air Fryer HD9252/90 with Rapid Air Technology 4.1L','Standard Pack','AZ-SKU-0027',2,7499.00,2699.64,0.00,17697.64,'2026-11-12 04:08:50','2026-11-12 04:08:50'),(134,66,28,28,'LG 28L Convection Microwave Oven with Charcoal Heater (Black)','Standard Pack','AZ-SKU-0028',1,16490.00,2968.20,0.00,19458.20,'2026-11-12 04:08:50','2026-11-12 04:08:50'),(135,66,29,29,'Logitech MK295 Silent Wireless Keyboard and Mouse Combo','Standard Pack','AZ-SKU-0029',1,2195.00,395.10,0.00,2590.10,'2026-11-12 04:08:50','2026-11-12 04:08:50'),(136,67,28,28,'LG 28L Convection Microwave Oven with Charcoal Heater (Black)','Standard Pack','AZ-SKU-0028',1,16490.00,2968.20,0.00,19458.20,'2026-11-02 20:08:50','2026-11-02 20:08:50'),(137,67,29,29,'Logitech MK295 Silent Wireless Keyboard and Mouse Combo','Standard Pack','AZ-SKU-0029',2,2195.00,790.20,0.00,5180.20,'2026-11-02 20:08:50','2026-11-02 20:08:50'),(138,67,30,30,'SanDisk Ultra Dual Drive Go 128GB USB Type-C Flash Drive','Standard Pack','AZ-SKU-0030',2,1199.00,431.64,0.00,2829.64,'2026-11-02 20:08:50','2026-11-02 20:08:50'),(139,68,29,29,'Logitech MK295 Silent Wireless Keyboard and Mouse Combo','Standard Pack','AZ-SKU-0029',1,2195.00,395.10,0.00,2590.10,'2026-11-06 11:08:50','2026-11-06 11:08:50'),(140,68,30,30,'SanDisk Ultra Dual Drive Go 128GB USB Type-C Flash Drive','Standard Pack','AZ-SKU-0030',1,1199.00,215.82,0.00,1414.82,'2026-11-06 11:08:50','2026-11-06 11:08:50'),(141,68,31,31,'TP-Link Archer C6 Gigabit Dual Band Wireless AC1200 MU-MIMO Router','Standard Pack','AZ-SKU-0031',1,2299.00,413.82,0.00,2712.82,'2026-11-06 11:08:50','2026-11-06 11:08:50'),(142,69,30,30,'SanDisk Ultra Dual Drive Go 128GB USB Type-C Flash Drive','Standard Pack','AZ-SKU-0030',2,1199.00,431.64,0.00,2829.64,'2026-11-23 18:08:50','2026-11-23 18:08:50'),(143,70,31,31,'TP-Link Archer C6 Gigabit Dual Band Wireless AC1200 MU-MIMO Router','Standard Pack','AZ-SKU-0031',2,2299.00,827.64,0.00,5425.64,'2026-11-19 23:08:50','2026-11-19 23:08:50'),(144,70,32,32,'Zebronics 24-inch 75Hz Full HD IPS Slim Bezel Gaming Monitor','Standard Pack','AZ-SKU-0032',1,7499.00,1349.82,0.00,8848.82,'2026-11-19 23:08:50','2026-11-19 23:08:50'),(145,71,32,32,'Zebronics 24-inch 75Hz Full HD IPS Slim Bezel Gaming Monitor','Standard Pack','AZ-SKU-0032',1,7499.00,1349.82,0.00,8848.82,'2026-11-06 15:08:50','2026-11-06 15:08:50'),(146,71,33,33,'Kent Grand Plus RO+UV+UF+TDS Control Water Purifier 9L','Standard Pack','AZ-SKU-0033',2,15490.00,5576.40,0.00,36556.40,'2026-11-06 15:08:50','2026-11-06 15:08:50'),(147,71,34,34,'Bajaj New Shakti Neo 15L Vertical Storage Water Heater Geyser','Standard Pack','AZ-SKU-0034',1,6199.00,1115.82,0.00,7314.82,'2026-11-06 15:08:50','2026-11-06 15:08:50'),(148,72,33,33,'Kent Grand Plus RO+UV+UF+TDS Control Water Purifier 9L','Standard Pack','AZ-SKU-0033',2,15490.00,5576.40,0.00,36556.40,'2026-11-04 02:08:50','2026-11-04 02:08:50'),(149,72,34,34,'Bajaj New Shakti Neo 15L Vertical Storage Water Heater Geyser','Standard Pack','AZ-SKU-0034',2,6199.00,2231.64,0.00,14629.64,'2026-11-04 02:08:50','2026-11-04 02:08:50'),(150,73,34,34,'Bajaj New Shakti Neo 15L Vertical Storage Water Heater Geyser','Standard Pack','AZ-SKU-0034',1,6199.00,1115.82,0.00,7314.82,'2026-11-23 04:08:50','2026-11-23 04:08:50'),(151,73,35,35,'Samsung 8.0 kg Fully-Automatic Front Loading Washing Machine','Standard Pack','AZ-SKU-0035',2,33990.00,12236.40,0.00,80216.40,'2026-11-23 04:08:50','2026-11-23 04:08:50'),(152,74,35,35,'Samsung 8.0 kg Fully-Automatic Front Loading Washing Machine','Standard Pack','AZ-SKU-0035',2,33990.00,12236.40,0.00,80216.40,'2026-11-19 22:08:50','2026-11-19 22:08:50'),(153,75,36,36,'Voltas Beko 8 Place Table Top Dishwasher (Silver)','Standard Pack','AZ-SKU-0036',1,18990.00,3418.20,0.00,22408.20,'2026-10-30 09:08:50','2026-10-30 09:08:50'),(154,75,37,37,'Havells Glaze 1200mm BLDC Motor Energy Saving Ceiling Fan with Remote','Standard Pack','AZ-SKU-0037',2,3299.00,1187.64,0.00,7785.64,'2026-10-30 09:08:50','2026-10-30 09:08:50'),(155,76,37,37,'Havells Glaze 1200mm BLDC Motor Energy Saving Ceiling Fan with Remote','Standard Pack','AZ-SKU-0037',1,3299.00,593.82,0.00,3892.82,'2026-11-17 23:08:50','2026-11-17 23:08:50'),(156,76,38,38,'Boat Wave Call 2 Smart Watch with 1.83\" HD Display & Bluetooth Calling','Standard Pack','AZ-SKU-0038',1,1499.00,269.82,0.00,1768.82,'2026-11-17 23:08:50','2026-11-17 23:08:50'),(157,77,38,38,'Boat Wave Call 2 Smart Watch with 1.83\" HD Display & Bluetooth Calling','Standard Pack','AZ-SKU-0038',2,1499.00,539.64,0.00,3537.64,'2026-11-11 12:08:50','2026-11-11 12:08:50'),(158,77,39,39,'Sony HT-S20R Real 5.1ch Dolby Digital Soundbar with Subwoofer 400W','Standard Pack','AZ-SKU-0039',2,15990.00,5756.40,0.00,37736.40,'2026-11-11 12:08:50','2026-11-11 12:08:50'),(159,77,40,40,'LG 190L 4-Star Smart Inverter Direct-Cool Single Door Refrigerator','Standard Pack','AZ-SKU-0040',2,16490.00,5936.40,0.00,38916.40,'2026-11-11 12:08:50','2026-11-11 12:08:50'),(160,78,39,39,'Sony HT-S20R Real 5.1ch Dolby Digital Soundbar with Subwoofer 400W','Standard Pack','AZ-SKU-0039',2,15990.00,5756.40,0.00,37736.40,'2026-10-30 09:08:50','2026-10-30 09:08:50'),(161,78,40,40,'LG 190L 4-Star Smart Inverter Direct-Cool Single Door Refrigerator','Standard Pack','AZ-SKU-0040',2,16490.00,5936.40,0.00,38916.40,'2026-10-30 09:08:50','2026-10-30 09:08:50'),(162,79,40,40,'LG 190L 4-Star Smart Inverter Direct-Cool Single Door Refrigerator','Standard Pack','AZ-SKU-0040',1,16490.00,2968.20,0.00,19458.20,'2026-11-25 06:08:50','2026-11-25 06:08:50'),(163,80,1,1,'Samsung 253L 3-Star Inverter Double Door Refrigerator','Standard Pack','AZ-SKU-0001',1,24490.00,4408.20,0.00,28898.20,'2026-11-03 01:08:50','2026-11-03 01:08:50'),(164,80,2,2,'LG 242L 3-Star Smart Inverter Frost-Free Double Door Refrigerator','Standard Pack','AZ-SKU-0002',2,25990.00,9356.40,0.00,61336.40,'2026-11-03 01:08:50','2026-11-03 01:08:50'),(165,80,3,3,'Whirlpool 192L 3-Star Direct-Cool Single Door Refrigerator','Standard Pack','AZ-SKU-0003',1,14990.00,2698.20,0.00,17688.20,'2026-11-03 01:08:50','2026-11-03 01:08:50'),(166,81,2,2,'LG 242L 3-Star Smart Inverter Frost-Free Double Door Refrigerator','Standard Pack','AZ-SKU-0002',1,25990.00,4678.20,0.00,30668.20,'2026-10-29 20:08:50','2026-10-29 20:08:50'),(167,81,3,3,'Whirlpool 192L 3-Star Direct-Cool Single Door Refrigerator','Standard Pack','AZ-SKU-0003',1,14990.00,2698.20,0.00,17688.20,'2026-10-29 20:08:50','2026-10-29 20:08:50'),(168,81,4,4,'Haier 325L 3-Star Frost Free Bottom Mounted Refrigerator','Standard Pack','AZ-SKU-0004',1,34990.00,6298.20,0.00,41288.20,'2026-10-29 20:08:50','2026-10-29 20:08:50'),(169,82,3,3,'Whirlpool 192L 3-Star Direct-Cool Single Door Refrigerator','Standard Pack','AZ-SKU-0003',1,14990.00,2698.20,0.00,17688.20,'2026-11-17 14:08:50','2026-11-17 14:08:50'),(170,83,4,4,'Haier 325L 3-Star Frost Free Bottom Mounted Refrigerator','Standard Pack','AZ-SKU-0004',2,34990.00,12596.40,0.00,82576.40,'2026-11-09 07:08:50','2026-11-09 07:08:50'),(171,83,5,5,'Voltas 1.5 Ton 3 Star Inverter Split AC (Copper Condenser)','Standard Pack','AZ-SKU-0005',1,36490.00,6568.20,0.00,43058.20,'2026-11-09 07:08:50','2026-11-09 07:08:50'),(172,83,6,6,'Daikin 1.5 Ton 5 Star Inverter Split AC with PM 2.5 Filter','Standard Pack','AZ-SKU-0006',1,45490.00,8188.20,0.00,53678.20,'2026-11-09 07:08:50','2026-11-09 07:08:50'),(173,84,5,5,'Voltas 1.5 Ton 3 Star Inverter Split AC (Copper Condenser)','Standard Pack','AZ-SKU-0005',2,36490.00,13136.40,0.00,86116.40,'2026-11-09 13:08:50','2026-11-09 13:08:50'),(174,85,6,6,'Daikin 1.5 Ton 5 Star Inverter Split AC with PM 2.5 Filter','Standard Pack','AZ-SKU-0006',1,45490.00,8188.20,0.00,53678.20,'2026-11-03 22:08:50','2026-11-03 22:08:50'),(175,86,7,7,'LG 1.5 Ton 5 Star AI DUAL Inverter Split AC','Standard Pack','AZ-SKU-0007',2,46990.00,16916.40,0.00,110896.40,'2026-11-01 19:08:50','2026-11-01 19:08:50'),(176,86,8,8,'Sony Bravia 139 cm (55 inches) 4K Ultra HD Smart LED Google TV','Standard Pack','AZ-SKU-0008',1,57990.00,10438.20,0.00,68428.20,'2026-11-01 19:08:50','2026-11-01 19:08:50'),(177,87,8,8,'Sony Bravia 139 cm (55 inches) 4K Ultra HD Smart LED Google TV','Standard Pack','AZ-SKU-0008',1,57990.00,10438.20,0.00,68428.20,'2026-11-06 18:08:50','2026-11-06 18:08:50'),(178,88,9,9,'Samsung 108 cm (43 inches) Crystal 4K Vivid Pro Ultra HD Smart TV','Standard Pack','AZ-SKU-0009',2,28990.00,10436.40,0.00,68416.40,'2026-11-20 10:08:50','2026-11-20 10:08:50'),(179,88,10,10,'LG 80 cm (32 inches) HD Ready Smart LED TV 32LM563BPTC','Standard Pack','AZ-SKU-0010',1,13990.00,2518.20,0.00,16508.20,'2026-11-20 10:08:50','2026-11-20 10:08:50'),(180,88,11,11,'HP 15s 12th Gen Intel Core i5 15.6-inch FHD Thin & Light Laptop','Standard Pack','AZ-SKU-0011',1,52990.00,9538.20,0.00,62528.20,'2026-11-20 10:08:50','2026-11-20 10:08:50'),(181,89,10,10,'LG 80 cm (32 inches) HD Ready Smart LED TV 32LM563BPTC','Standard Pack','AZ-SKU-0010',1,13990.00,2518.20,0.00,16508.20,'2026-11-10 18:08:50','2026-11-10 18:08:50'),(182,89,11,11,'HP 15s 12th Gen Intel Core i5 15.6-inch FHD Thin & Light Laptop','Standard Pack','AZ-SKU-0011',2,52990.00,19076.40,0.00,125056.40,'2026-11-10 18:08:50','2026-11-10 18:08:50'),(183,89,12,12,'Dell Inspiron 3520 12th Gen Intel Core i3 15.6\" Laptop','Standard Pack','AZ-SKU-0012',2,36990.00,13316.40,0.00,87296.40,'2026-11-10 18:08:50','2026-11-10 18:08:50'),(184,90,11,11,'HP 15s 12th Gen Intel Core i5 15.6-inch FHD Thin & Light Laptop','Standard Pack','AZ-SKU-0011',1,52990.00,9538.20,0.00,62528.20,'2026-11-01 01:08:50','2026-11-01 01:08:50'),(185,90,12,12,'Dell Inspiron 3520 12th Gen Intel Core i3 15.6\" Laptop','Standard Pack','AZ-SKU-0012',1,36990.00,6658.20,0.00,43648.20,'2026-11-01 01:08:50','2026-11-01 01:08:50'),(186,90,13,13,'Apple MacBook Air M2 Chip (13.6-inch, 8GB RAM, 256GB SSD) Midnight','Standard Pack','AZ-SKU-0013',2,84990.00,30596.40,0.00,200576.40,'2026-11-01 01:08:50','2026-11-01 01:08:50'),(187,91,12,12,'Dell Inspiron 3520 12th Gen Intel Core i3 15.6\" Laptop','Standard Pack','AZ-SKU-0012',2,36990.00,13316.40,0.00,87296.40,'2026-11-16 15:08:50','2026-11-16 15:08:50'),(188,91,13,13,'Apple MacBook Air M2 Chip (13.6-inch, 8GB RAM, 256GB SSD) Midnight','Standard Pack','AZ-SKU-0013',1,84990.00,15298.20,0.00,100288.20,'2026-11-16 15:08:50','2026-11-16 15:08:50'),(189,91,14,14,'Boat Airdopes 141 Bluetooth Wireless Earbuds 42H Playtime','Standard Pack','AZ-SKU-0014',2,1299.00,467.64,0.00,3065.64,'2026-11-16 15:08:50','2026-11-16 15:08:50'),(190,92,13,13,'Apple MacBook Air M2 Chip (13.6-inch, 8GB RAM, 256GB SSD) Midnight','Standard Pack','AZ-SKU-0013',1,84990.00,15298.20,0.00,100288.20,'2026-11-16 20:08:50','2026-11-16 20:08:50'),(191,93,14,14,'Boat Airdopes 141 Bluetooth Wireless Earbuds 42H Playtime','Standard Pack','AZ-SKU-0014',1,1299.00,233.82,0.00,1532.82,'2026-11-04 17:08:50','2026-11-04 17:08:50'),(192,93,15,15,'Boat Rockerz 450 Bluetooth On Ear Headphones with Mic','Standard Pack','AZ-SKU-0015',2,1499.00,539.64,0.00,3537.64,'2026-11-04 17:08:50','2026-11-04 17:08:50'),(193,94,15,15,'Boat Rockerz 450 Bluetooth On Ear Headphones with Mic','Standard Pack','AZ-SKU-0015',2,1499.00,539.64,0.00,3537.64,'2026-10-30 01:08:50','2026-10-30 01:08:50'),(194,94,16,16,'Boat Stone 180 5W Portable Bluetooth Speaker with IPX7','Standard Pack','AZ-SKU-0016',2,999.00,359.64,0.00,2357.64,'2026-10-30 01:08:50','2026-10-30 01:08:50'),(195,94,17,17,'Noise ColorFit Pulse Grand Smartwatch 1.69\" HD Display','Standard Pack','AZ-SKU-0017',1,1499.00,269.82,0.00,1768.82,'2026-10-30 01:08:50','2026-10-30 01:08:50'),(196,95,16,16,'Boat Stone 180 5W Portable Bluetooth Speaker with IPX7','Standard Pack','AZ-SKU-0016',1,999.00,179.82,0.00,1178.82,'2026-10-28 06:08:50','2026-10-28 06:08:50'),(197,95,17,17,'Noise ColorFit Pulse Grand Smartwatch 1.69\" HD Display','Standard Pack','AZ-SKU-0017',2,1499.00,539.64,0.00,3537.64,'2026-10-28 06:08:50','2026-10-28 06:08:50'),(198,95,18,18,'Noise Buds VS104 Truly Wireless Earbuds 45h Playtime','Standard Pack','AZ-SKU-0018',1,1199.00,215.82,0.00,1414.82,'2026-10-28 06:08:50','2026-10-28 06:08:50'),(199,96,17,17,'Noise ColorFit Pulse Grand Smartwatch 1.69\" HD Display','Standard Pack','AZ-SKU-0017',2,1499.00,539.64,0.00,3537.64,'2026-11-13 20:08:50','2026-11-13 20:08:50'),(200,96,18,18,'Noise Buds VS104 Truly Wireless Earbuds 45h Playtime','Standard Pack','AZ-SKU-0018',1,1199.00,215.82,0.00,1414.82,'2026-11-13 20:08:50','2026-11-13 20:08:50'),(201,97,18,18,'Noise Buds VS104 Truly Wireless Earbuds 45h Playtime','Standard Pack','AZ-SKU-0018',2,1199.00,431.64,0.00,2829.64,'2026-11-02 02:08:50','2026-11-02 02:08:50'),(202,97,19,19,'OnePlus Nord CE 4 Lite 5G (8GB RAM, 128GB Storage) Super Silver','Standard Pack','AZ-SKU-0019',2,19999.00,7199.64,0.00,47197.64,'2026-11-02 02:08:50','2026-11-02 02:08:50'),(203,97,20,20,'OnePlus 12R 5G (16GB RAM, 256GB Storage) Cool Blue','Standard Pack','AZ-SKU-0020',1,42999.00,7739.82,0.00,50738.82,'2026-11-02 02:08:50','2026-11-02 02:08:50'),(204,98,19,19,'OnePlus Nord CE 4 Lite 5G (8GB RAM, 128GB Storage) Super Silver','Standard Pack','AZ-SKU-0019',1,19999.00,3599.82,0.00,23598.82,'2026-11-23 10:08:50','2026-11-23 10:08:50'),(205,98,20,20,'OnePlus 12R 5G (16GB RAM, 256GB Storage) Cool Blue','Standard Pack','AZ-SKU-0020',1,42999.00,7739.82,0.00,50738.82,'2026-11-23 10:08:50','2026-11-23 10:08:50'),(206,99,20,20,'OnePlus 12R 5G (16GB RAM, 256GB Storage) Cool Blue','Standard Pack','AZ-SKU-0020',2,42999.00,15479.64,0.00,101477.64,'2026-11-02 22:08:50','2026-11-02 22:08:50'),(207,99,21,21,'Samsung Galaxy M15 5G (6GB RAM, 128GB Storage) Celestial Blue','Standard Pack','AZ-SKU-0021',1,13499.00,2429.82,0.00,15928.82,'2026-11-02 22:08:50','2026-11-02 22:08:50'),(208,99,22,22,'Samsung 25W Fast Type-C Travel Adapter (Without Cable)','Standard Pack','AZ-SKU-0022',1,1199.00,215.82,0.00,1414.82,'2026-11-02 22:08:50','2026-11-02 22:08:50'),(209,100,21,21,'Samsung Galaxy M15 5G (6GB RAM, 128GB Storage) Celestial Blue','Standard Pack','AZ-SKU-0021',1,13499.00,2429.82,0.00,15928.82,'2026-11-01 17:08:51','2026-11-01 17:08:51');
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_status_history`
--

DROP TABLE IF EXISTS `order_status_history`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `order_status_history` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `orderable_type` varchar(255) NOT NULL,
  `orderable_id` bigint(20) unsigned NOT NULL,
  `from_status` varchar(50) DEFAULT NULL,
  `to_status` varchar(50) NOT NULL,
  `note` text DEFAULT NULL,
  `changed_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_status_history_orderable_type_orderable_id_index` (`orderable_type`,`orderable_id`),
  KEY `order_status_history_changed_by_foreign` (`changed_by`),
  CONSTRAINT `order_status_history_changed_by_foreign` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=101 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_status_history`
--

LOCK TABLES `order_status_history` WRITE;
/*!40000 ALTER TABLE `order_status_history` DISABLE KEYS */;
INSERT INTO `order_status_history` VALUES (1,'App\\Models\\FulfilmentOrder',1,'placed','delivered','System batch event update',NULL,'2026-11-04 18:08:48','2026-11-04 18:08:48'),(2,'App\\Models\\FulfilmentOrder',2,'placed','delivered','System batch event update',NULL,'2026-11-12 20:08:48','2026-11-12 20:08:48'),(3,'App\\Models\\FulfilmentOrder',3,'placed','in_transit','System batch event update',NULL,'2026-11-17 19:08:48','2026-11-17 19:08:48'),(4,'App\\Models\\FulfilmentOrder',4,'placed','in_transit','System batch event update',NULL,'2026-11-11 14:08:48','2026-11-11 14:08:48'),(5,'App\\Models\\FulfilmentOrder',5,'placed','in_transit','System batch event update',NULL,'2026-11-20 09:08:48','2026-11-20 09:08:48'),(6,'App\\Models\\FulfilmentOrder',6,'placed','out_for_delivery','System batch event update',NULL,'2026-11-17 18:08:48','2026-11-17 18:08:48'),(7,'App\\Models\\FulfilmentOrder',7,'placed','in_transit','System batch event update',NULL,'2026-11-12 16:08:48','2026-11-12 16:08:48'),(8,'App\\Models\\FulfilmentOrder',8,'placed','out_for_delivery','System batch event update',NULL,'2026-11-13 18:08:48','2026-11-13 18:08:48'),(9,'App\\Models\\FulfilmentOrder',9,'placed','delivered','System batch event update',NULL,'2026-11-22 22:08:48','2026-11-22 22:08:48'),(10,'App\\Models\\FulfilmentOrder',10,'placed','delivered','System batch event update',NULL,'2026-11-19 19:08:48','2026-11-19 19:08:48'),(11,'App\\Models\\FulfilmentOrder',11,'placed','delivered','System batch event update',NULL,'2026-11-08 02:08:48','2026-11-08 02:08:48'),(12,'App\\Models\\FulfilmentOrder',12,'placed','in_transit','System batch event update',NULL,'2026-11-24 07:08:48','2026-11-24 07:08:48'),(13,'App\\Models\\FulfilmentOrder',13,'placed','in_transit','System batch event update',NULL,'2026-11-24 18:08:48','2026-11-24 18:08:48'),(14,'App\\Models\\FulfilmentOrder',14,'placed','in_transit','System batch event update',NULL,'2026-11-21 02:08:48','2026-11-21 02:08:48'),(15,'App\\Models\\FulfilmentOrder',15,'placed','in_transit','System batch event update',NULL,'2026-11-24 08:08:48','2026-11-24 08:08:48'),(16,'App\\Models\\FulfilmentOrder',16,'placed','out_for_delivery','System batch event update',NULL,'2026-11-24 23:08:48','2026-11-24 23:08:48'),(17,'App\\Models\\FulfilmentOrder',17,'placed','in_transit','System batch event update',NULL,'2026-11-11 17:08:48','2026-11-11 17:08:48'),(18,'App\\Models\\FulfilmentOrder',18,'placed','delivered','System batch event update',NULL,'2026-11-15 11:08:48','2026-11-15 11:08:48'),(19,'App\\Models\\FulfilmentOrder',19,'placed','delivered','System batch event update',NULL,'2026-11-25 02:08:48','2026-11-25 02:08:48'),(20,'App\\Models\\FulfilmentOrder',20,'placed','delivered','System batch event update',NULL,'2026-11-20 18:08:48','2026-11-20 18:08:48'),(21,'App\\Models\\FulfilmentOrder',21,'placed','in_transit','System batch event update',NULL,'2026-11-23 18:08:48','2026-11-23 18:08:48'),(22,'App\\Models\\FulfilmentOrder',22,'placed','in_transit','System batch event update',NULL,'2026-10-27 09:08:48','2026-10-27 09:08:48'),(23,'App\\Models\\FulfilmentOrder',23,'placed','in_transit','System batch event update',NULL,'2026-11-01 18:08:48','2026-11-01 18:08:48'),(24,'App\\Models\\FulfilmentOrder',24,'placed','in_transit','System batch event update',NULL,'2026-11-22 13:08:48','2026-11-22 13:08:48'),(25,'App\\Models\\FulfilmentOrder',25,'placed','in_transit','System batch event update',NULL,'2026-10-28 20:08:49','2026-10-28 20:08:49'),(26,'App\\Models\\FulfilmentOrder',26,'placed','out_for_delivery','System batch event update',NULL,'2026-11-18 23:08:49','2026-11-18 23:08:49'),(27,'App\\Models\\FulfilmentOrder',27,'placed','delivered','System batch event update',NULL,'2026-11-15 14:08:49','2026-11-15 14:08:49'),(28,'App\\Models\\FulfilmentOrder',28,'placed','delivered','System batch event update',NULL,'2026-11-14 03:08:49','2026-11-14 03:08:49'),(29,'App\\Models\\FulfilmentOrder',29,'placed','delivered','System batch event update',NULL,'2026-11-05 10:08:49','2026-11-05 10:08:49'),(30,'App\\Models\\FulfilmentOrder',30,'placed','out_for_delivery','System batch event update',NULL,'2026-11-19 23:08:49','2026-11-19 23:08:49'),(31,'App\\Models\\FulfilmentOrder',31,'placed','in_transit','System batch event update',NULL,'2026-11-23 13:08:49','2026-11-23 13:08:49'),(32,'App\\Models\\FulfilmentOrder',32,'placed','in_transit','System batch event update',NULL,'2026-10-29 21:08:49','2026-10-29 21:08:49'),(33,'App\\Models\\FulfilmentOrder',33,'placed','in_transit','System batch event update',NULL,'2026-11-01 11:08:49','2026-11-01 11:08:49'),(34,'App\\Models\\FulfilmentOrder',34,'placed','in_transit','System batch event update',NULL,'2026-10-31 18:08:49','2026-10-31 18:08:49'),(35,'App\\Models\\FulfilmentOrder',35,'placed','in_transit','System batch event update',NULL,'2026-11-16 03:08:49','2026-11-16 03:08:49'),(36,'App\\Models\\FulfilmentOrder',36,'placed','delivered','System batch event update',NULL,'2026-11-25 01:08:49','2026-11-25 01:08:49'),(37,'App\\Models\\FulfilmentOrder',37,'placed','delivered','System batch event update',NULL,'2026-11-08 13:08:49','2026-11-08 13:08:49'),(38,'App\\Models\\FulfilmentOrder',38,'placed','delivered','System batch event update',NULL,'2026-11-18 18:08:49','2026-11-18 18:08:49'),(39,'App\\Models\\FulfilmentOrder',39,'placed','in_transit','System batch event update',NULL,'2026-11-10 08:08:49','2026-11-10 08:08:49'),(40,'App\\Models\\FulfilmentOrder',40,'placed','out_for_delivery','System batch event update',NULL,'2026-11-07 02:08:49','2026-11-07 02:08:49'),(41,'App\\Models\\FulfilmentOrder',41,'placed','in_transit','System batch event update',NULL,'2026-11-12 22:08:49','2026-11-12 22:08:49'),(42,'App\\Models\\FulfilmentOrder',42,'placed','in_transit','System batch event update',NULL,'2026-11-01 20:08:49','2026-11-01 20:08:49'),(43,'App\\Models\\FulfilmentOrder',43,'placed','in_transit','System batch event update',NULL,'2026-11-04 08:08:49','2026-11-04 08:08:49'),(44,'App\\Models\\FulfilmentOrder',44,'placed','in_transit','System batch event update',NULL,'2026-11-21 09:08:49','2026-11-21 09:08:49'),(45,'App\\Models\\FulfilmentOrder',45,'placed','delivered','System batch event update',NULL,'2026-11-02 18:08:49','2026-11-02 18:08:49'),(46,'App\\Models\\FulfilmentOrder',46,'placed','delivered','System batch event update',NULL,'2026-11-07 05:08:49','2026-11-07 05:08:49'),(47,'App\\Models\\FulfilmentOrder',47,'placed','delivered','System batch event update',NULL,'2026-11-18 06:08:49','2026-11-18 06:08:49'),(48,'App\\Models\\FulfilmentOrder',48,'placed','out_for_delivery','System batch event update',NULL,'2026-11-25 09:08:49','2026-11-25 09:08:49'),(49,'App\\Models\\FulfilmentOrder',49,'placed','in_transit','System batch event update',NULL,'2026-10-28 07:08:49','2026-10-28 07:08:49'),(50,'App\\Models\\FulfilmentOrder',50,'placed','out_for_delivery','System batch event update',NULL,'2026-11-22 21:08:49','2026-11-22 21:08:49'),(51,'App\\Models\\FulfilmentOrder',51,'placed','in_transit','System batch event update',NULL,'2026-11-04 23:08:49','2026-11-04 23:08:49'),(52,'App\\Models\\FulfilmentOrder',52,'placed','in_transit','System batch event update',NULL,'2026-10-29 09:08:49','2026-10-29 09:08:49'),(53,'App\\Models\\FulfilmentOrder',53,'placed','in_transit','System batch event update',NULL,'2026-11-03 10:08:49','2026-11-03 10:08:49'),(54,'App\\Models\\FulfilmentOrder',54,'placed','delivered','System batch event update',NULL,'2026-11-10 22:08:49','2026-11-10 22:08:49'),(55,'App\\Models\\FulfilmentOrder',55,'placed','delivered','System batch event update',NULL,'2026-11-09 12:08:49','2026-11-09 12:08:49'),(56,'App\\Models\\FulfilmentOrder',56,'placed','delivered','System batch event update',NULL,'2026-11-13 14:08:49','2026-11-13 14:08:49'),(57,'App\\Models\\FulfilmentOrder',57,'placed','in_transit','System batch event update',NULL,'2026-11-24 08:08:49','2026-11-24 08:08:49'),(58,'App\\Models\\FulfilmentOrder',58,'placed','out_for_delivery','System batch event update',NULL,'2026-11-01 14:08:49','2026-11-01 14:08:49'),(59,'App\\Models\\FulfilmentOrder',59,'placed','in_transit','System batch event update',NULL,'2026-11-13 18:08:50','2026-11-13 18:08:50'),(60,'App\\Models\\FulfilmentOrder',60,'placed','out_for_delivery','System batch event update',NULL,'2026-11-09 18:08:50','2026-11-09 18:08:50'),(61,'App\\Models\\FulfilmentOrder',61,'placed','in_transit','System batch event update',NULL,'2026-10-29 12:08:50','2026-10-29 12:08:50'),(62,'App\\Models\\FulfilmentOrder',62,'placed','in_transit','System batch event update',NULL,'2026-11-18 13:08:50','2026-11-18 13:08:50'),(63,'App\\Models\\FulfilmentOrder',63,'placed','delivered','System batch event update',NULL,'2026-11-09 04:08:50','2026-11-09 04:08:50'),(64,'App\\Models\\FulfilmentOrder',64,'placed','delivered','System batch event update',NULL,'2026-11-08 00:08:50','2026-11-08 00:08:50'),(65,'App\\Models\\FulfilmentOrder',65,'placed','delivered','System batch event update',NULL,'2026-11-12 21:08:50','2026-11-12 21:08:50'),(66,'App\\Models\\FulfilmentOrder',66,'placed','out_for_delivery','System batch event update',NULL,'2026-11-12 04:08:50','2026-11-12 04:08:50'),(67,'App\\Models\\FulfilmentOrder',67,'placed','in_transit','System batch event update',NULL,'2026-11-02 20:08:50','2026-11-02 20:08:50'),(68,'App\\Models\\FulfilmentOrder',68,'placed','out_for_delivery','System batch event update',NULL,'2026-11-06 11:08:50','2026-11-06 11:08:50'),(69,'App\\Models\\FulfilmentOrder',69,'placed','in_transit','System batch event update',NULL,'2026-11-23 18:08:50','2026-11-23 18:08:50'),(70,'App\\Models\\FulfilmentOrder',70,'placed','out_for_delivery','System batch event update',NULL,'2026-11-19 23:08:50','2026-11-19 23:08:50'),(71,'App\\Models\\FulfilmentOrder',71,'placed','in_transit','System batch event update',NULL,'2026-11-06 15:08:50','2026-11-06 15:08:50'),(72,'App\\Models\\FulfilmentOrder',72,'placed','delivered','System batch event update',NULL,'2026-11-04 02:08:50','2026-11-04 02:08:50'),(73,'App\\Models\\FulfilmentOrder',73,'placed','delivered','System batch event update',NULL,'2026-11-23 04:08:50','2026-11-23 04:08:50'),(74,'App\\Models\\FulfilmentOrder',74,'placed','delivered','System batch event update',NULL,'2026-11-19 22:08:50','2026-11-19 22:08:50'),(75,'App\\Models\\FulfilmentOrder',75,'placed','in_transit','System batch event update',NULL,'2026-10-30 09:08:50','2026-10-30 09:08:50'),(76,'App\\Models\\FulfilmentOrder',76,'placed','out_for_delivery','System batch event update',NULL,'2026-11-17 23:08:50','2026-11-17 23:08:50'),(77,'App\\Models\\FulfilmentOrder',77,'placed','in_transit','System batch event update',NULL,'2026-11-11 12:08:50','2026-11-11 12:08:50'),(78,'App\\Models\\FulfilmentOrder',78,'placed','out_for_delivery','System batch event update',NULL,'2026-10-30 09:08:50','2026-10-30 09:08:50'),(79,'App\\Models\\FulfilmentOrder',79,'placed','in_transit','System batch event update',NULL,'2026-11-25 06:08:50','2026-11-25 06:08:50'),(80,'App\\Models\\FulfilmentOrder',80,'placed','out_for_delivery','System batch event update',NULL,'2026-11-03 01:08:50','2026-11-03 01:08:50'),(81,'App\\Models\\FulfilmentOrder',81,'placed','delivered','System batch event update',NULL,'2026-10-29 20:08:50','2026-10-29 20:08:50'),(82,'App\\Models\\FulfilmentOrder',82,'placed','delivered','System batch event update',NULL,'2026-11-17 14:08:50','2026-11-17 14:08:50'),(83,'App\\Models\\FulfilmentOrder',83,'placed','delivered','System batch event update',NULL,'2026-11-09 07:08:50','2026-11-09 07:08:50'),(84,'App\\Models\\FulfilmentOrder',84,'placed','in_transit','System batch event update',NULL,'2026-11-09 13:08:50','2026-11-09 13:08:50'),(85,'App\\Models\\FulfilmentOrder',85,'placed','in_transit','System batch event update',NULL,'2026-11-03 22:08:50','2026-11-03 22:08:50'),(86,'App\\Models\\FulfilmentOrder',86,'placed','out_for_delivery','System batch event update',NULL,'2026-11-01 19:08:50','2026-11-01 19:08:50'),(87,'App\\Models\\FulfilmentOrder',87,'placed','in_transit','System batch event update',NULL,'2026-11-06 18:08:50','2026-11-06 18:08:50'),(88,'App\\Models\\FulfilmentOrder',88,'placed','out_for_delivery','System batch event update',NULL,'2026-11-20 10:08:50','2026-11-20 10:08:50'),(89,'App\\Models\\FulfilmentOrder',89,'placed','in_transit','System batch event update',NULL,'2026-11-10 18:08:50','2026-11-10 18:08:50'),(90,'App\\Models\\FulfilmentOrder',90,'placed','delivered','System batch event update',NULL,'2026-11-01 01:08:50','2026-11-01 01:08:50'),(91,'App\\Models\\FulfilmentOrder',91,'placed','delivered','System batch event update',NULL,'2026-11-16 15:08:50','2026-11-16 15:08:50'),(92,'App\\Models\\FulfilmentOrder',92,'placed','delivered','System batch event update',NULL,'2026-11-16 20:08:50','2026-11-16 20:08:50'),(93,'App\\Models\\FulfilmentOrder',93,'placed','in_transit','System batch event update',NULL,'2026-11-04 17:08:50','2026-11-04 17:08:50'),(94,'App\\Models\\FulfilmentOrder',94,'placed','in_transit','System batch event update',NULL,'2026-10-30 01:08:50','2026-10-30 01:08:50'),(95,'App\\Models\\FulfilmentOrder',95,'placed','in_transit','System batch event update',NULL,'2026-10-28 06:08:50','2026-10-28 06:08:50'),(96,'App\\Models\\FulfilmentOrder',96,'placed','out_for_delivery','System batch event update',NULL,'2026-11-13 20:08:50','2026-11-13 20:08:50'),(97,'App\\Models\\FulfilmentOrder',97,'placed','in_transit','System batch event update',NULL,'2026-11-02 02:08:50','2026-11-02 02:08:50'),(98,'App\\Models\\FulfilmentOrder',98,'placed','out_for_delivery','System batch event update',NULL,'2026-11-23 10:08:50','2026-11-23 10:08:50'),(99,'App\\Models\\FulfilmentOrder',99,'placed','delivered','System batch event update',NULL,'2026-11-02 22:08:50','2026-11-02 22:08:50'),(100,'App\\Models\\FulfilmentOrder',100,'placed','delivered','System batch event update',NULL,'2026-11-01 17:08:51','2026-11-01 17:08:51');
/*!40000 ALTER TABLE `order_status_history` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `orders` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_number` varchar(255) NOT NULL,
  `customer_id` bigint(20) unsigned NOT NULL,
  `address_snapshot` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`address_snapshot`)),
  `subtotal` decimal(12,2) NOT NULL,
  `discount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `delivery_fee` decimal(12,2) NOT NULL DEFAULT 0.00,
  `tax` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total` decimal(12,2) NOT NULL,
  `payment_method` varchar(32) NOT NULL DEFAULT 'cod',
  `payment_status` varchar(32) NOT NULL DEFAULT 'pending',
  `status` varchar(32) NOT NULL DEFAULT 'placed',
  `notes` text DEFAULT NULL,
  `idempotency_key` varchar(64) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `orders_order_number_unique` (`order_number`),
  UNIQUE KEY `orders_idempotency_key_unique` (`idempotency_key`),
  KEY `orders_customer_id_foreign` (`customer_id`),
  KEY `orders_created_at_status_index` (`created_at`,`status`),
  KEY `orders_payment_status_index` (`payment_status`),
  KEY `orders_status_index` (`status`),
  CONSTRAINT `orders_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=101 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES (1,'OS-ORD-00001',2,'{\"name\":\"Customer 2 Rao\",\"phone\":\"+919910000002\",\"line1\":\"Flat #595, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',75970.00,0.00,0.00,13674.60,89644.60,'upi','paid','delivered',NULL,NULL,'2026-11-04 18:08:48','2026-11-04 18:08:48',NULL),(2,'OS-ORD-00002',3,'{\"name\":\"Customer 3 Rao\",\"phone\":\"+919910000003\",\"line1\":\"Flat #524, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',99960.00,0.00,0.00,17992.80,117952.80,'upi','paid','delivered',NULL,NULL,'2026-11-12 20:08:48','2026-11-12 20:08:48',NULL),(3,'OS-ORD-00003',4,'{\"name\":\"Customer 4 Rao\",\"phone\":\"+919910000004\",\"line1\":\"Flat #459, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',142960.00,0.00,0.00,25732.80,168692.80,'upi','paid','out_for_delivery',NULL,NULL,'2026-11-17 19:08:48','2026-11-17 19:08:48',NULL),(4,'OS-ORD-00004',5,'{\"name\":\"Customer 5 Rao\",\"phone\":\"+919910000005\",\"line1\":\"Flat #559, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',257940.00,0.00,0.00,46429.20,304369.20,'cod','paid','processing',NULL,NULL,'2026-11-11 14:08:48','2026-11-11 14:08:48',NULL),(5,'OS-ORD-00005',6,'{\"name\":\"Customer 6 Rao\",\"phone\":\"+919910000006\",\"line1\":\"Flat #751, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',300940.00,50.00,0.00,54169.20,355059.20,'upi','paid','confirmed',NULL,NULL,'2026-11-20 09:08:48','2026-11-20 09:08:48',NULL),(6,'OS-ORD-00006',7,'{\"name\":\"Customer 7 Rao\",\"phone\":\"+919910000007\",\"line1\":\"Flat #782, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',209960.00,0.00,0.00,37792.80,247752.80,'upi','pending','placed',NULL,NULL,'2026-11-17 18:08:48','2026-11-17 18:08:48',NULL),(7,'OS-ORD-00007',8,'{\"name\":\"Customer 8 Rao\",\"phone\":\"+919910000008\",\"line1\":\"Flat #709, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',158960.00,0.00,0.00,28612.80,187572.80,'upi','pending','cancelled',NULL,NULL,'2026-11-12 16:08:48','2026-11-12 16:08:48',NULL),(8,'OS-ORD-00008',9,'{\"name\":\"Customer 9 Rao\",\"phone\":\"+919910000009\",\"line1\":\"Flat #104, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',28990.00,0.00,0.00,5218.20,34208.20,'cod','refunded','refunded',NULL,NULL,'2026-11-13 18:08:48','2026-11-13 18:08:48',NULL),(9,'OS-ORD-00009',10,'{\"name\":\"Customer 10 Rao\",\"phone\":\"+919910000010\",\"line1\":\"Flat #557, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',13990.00,0.00,0.00,2518.20,16508.20,'upi','paid','delivered',NULL,NULL,'2026-11-22 22:08:48','2026-11-22 22:08:48',NULL),(10,'OS-ORD-00010',11,'{\"name\":\"Customer 11 Rao\",\"phone\":\"+919910000011\",\"line1\":\"Flat #273, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',142970.00,50.00,0.00,25734.60,168654.60,'upi','paid','delivered',NULL,NULL,'2026-11-19 19:08:48','2026-11-19 19:08:48',NULL),(11,'OS-ORD-00011',12,'{\"name\":\"Customer 12 Rao\",\"phone\":\"+919910000012\",\"line1\":\"Flat #329, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',73980.00,0.00,0.00,13316.40,87296.40,'upi','paid','delivered',NULL,NULL,'2026-11-08 02:08:48','2026-11-08 02:08:48',NULL),(12,'OS-ORD-00012',13,'{\"name\":\"Customer 13 Rao\",\"phone\":\"+919910000013\",\"line1\":\"Flat #381, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',171279.00,0.00,0.00,30830.22,202109.22,'cod','paid','out_for_delivery',NULL,NULL,'2026-11-24 07:08:48','2026-11-24 07:08:48',NULL),(13,'OS-ORD-00013',14,'{\"name\":\"Customer 14 Rao\",\"phone\":\"+919910000014\",\"line1\":\"Flat #286, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',1299.00,0.00,0.00,233.82,1532.82,'upi','paid','processing',NULL,NULL,'2026-11-24 18:08:48','2026-11-24 18:08:48',NULL),(14,'OS-ORD-00014',15,'{\"name\":\"Customer 15 Rao\",\"phone\":\"+919910000015\",\"line1\":\"Flat #376, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',3997.00,0.00,0.00,719.46,4716.46,'upi','paid','confirmed',NULL,NULL,'2026-11-21 02:08:48','2026-11-21 02:08:48',NULL),(15,'OS-ORD-00015',16,'{\"name\":\"Customer 16 Rao\",\"phone\":\"+919910000016\",\"line1\":\"Flat #322, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',6195.00,50.00,0.00,1115.10,7260.10,'upi','pending','placed',NULL,NULL,'2026-11-24 08:08:48','2026-11-24 08:08:48',NULL),(16,'OS-ORD-00016',17,'{\"name\":\"Customer 17 Rao\",\"phone\":\"+919910000017\",\"line1\":\"Flat #202, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',5396.00,0.00,0.00,971.28,6367.28,'cod','pending','cancelled',NULL,NULL,'2026-11-24 23:08:48','2026-11-24 23:08:48',NULL),(17,'OS-ORD-00017',18,'{\"name\":\"Customer 18 Rao\",\"phone\":\"+919910000018\",\"line1\":\"Flat #324, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',42396.00,0.00,0.00,7631.28,50027.28,'upi','refunded','refunded',NULL,NULL,'2026-11-11 17:08:48','2026-11-11 17:08:48',NULL),(18,'OS-ORD-00018',19,'{\"name\":\"Customer 19 Rao\",\"phone\":\"+919910000019\",\"line1\":\"Flat #661, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',39998.00,0.00,0.00,7199.64,47197.64,'upi','paid','delivered',NULL,NULL,'2026-11-15 11:08:48','2026-11-15 11:08:48',NULL),(19,'OS-ORD-00019',20,'{\"name\":\"Customer 20 Rao\",\"phone\":\"+919910000020\",\"line1\":\"Flat #856, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',85998.00,0.00,0.00,15479.64,101477.64,'upi','paid','delivered',NULL,NULL,'2026-11-25 02:08:48','2026-11-25 02:08:48',NULL),(20,'OS-ORD-00020',1,'{\"name\":\"Customer 1 Rao\",\"phone\":\"+919910000001\",\"line1\":\"Flat #839, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',13499.00,50.00,0.00,2429.82,15878.82,'cod','paid','delivered',NULL,NULL,'2026-11-20 18:08:48','2026-11-20 18:08:48',NULL),(21,'OS-ORD-00021',2,'{\"name\":\"Customer 2 Rao\",\"phone\":\"+919910000002\",\"line1\":\"Flat #844, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',141179.00,0.00,0.00,25412.22,166591.22,'upi','paid','out_for_delivery',NULL,NULL,'2026-11-23 18:08:48','2026-11-23 18:08:48',NULL),(22,'OS-ORD-00022',3,'{\"name\":\"Customer 3 Rao\",\"phone\":\"+919910000003\",\"line1\":\"Flat #712, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',315940.00,0.00,0.00,56869.20,372809.20,'upi','paid','processing',NULL,NULL,'2026-10-27 09:08:48','2026-10-27 09:08:48',NULL),(23,'OS-ORD-00023',4,'{\"name\":\"Customer 4 Rao\",\"phone\":\"+919910000004\",\"line1\":\"Flat #899, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',233940.00,0.00,0.00,42109.20,276049.20,'upi','paid','confirmed',NULL,NULL,'2026-11-01 18:08:48','2026-11-01 18:08:48',NULL),(24,'OS-ORD-00024',5,'{\"name\":\"Customer 5 Rao\",\"phone\":\"+919910000005\",\"line1\":\"Flat #885, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',111459.00,0.00,0.00,20062.62,131521.62,'cod','pending','placed',NULL,NULL,'2026-11-22 13:08:48','2026-11-22 13:08:48',NULL),(25,'OS-ORD-00025',6,'{\"name\":\"Customer 6 Rao\",\"phone\":\"+919910000006\",\"line1\":\"Flat #539, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',72978.00,50.00,0.00,13136.04,86064.04,'upi','pending','cancelled',NULL,NULL,'2026-10-28 20:08:49','2026-10-28 20:08:49',NULL),(26,'OS-ORD-00026',7,'{\"name\":\"Customer 7 Rao\",\"phone\":\"+919910000007\",\"line1\":\"Flat #457, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',7499.00,0.00,0.00,1349.82,8848.82,'upi','refunded','refunded',NULL,NULL,'2026-11-18 23:08:49','2026-11-18 23:08:49',NULL),(27,'OS-ORD-00027',8,'{\"name\":\"Customer 8 Rao\",\"phone\":\"+919910000008\",\"line1\":\"Flat #711, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',35175.00,0.00,0.00,6331.50,41506.50,'upi','paid','delivered',NULL,NULL,'2026-11-15 14:08:49','2026-11-15 14:08:49',NULL),(28,'OS-ORD-00028',9,'{\"name\":\"Customer 9 Rao\",\"phone\":\"+919910000009\",\"line1\":\"Flat #353, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',6892.00,0.00,0.00,1240.56,8132.56,'cod','paid','delivered',NULL,NULL,'2026-11-14 03:08:49','2026-11-14 03:08:49',NULL),(29,'OS-ORD-00029',10,'{\"name\":\"Customer 10 Rao\",\"phone\":\"+919910000010\",\"line1\":\"Flat #386, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',6996.00,0.00,0.00,1259.28,8255.28,'upi','paid','delivered',NULL,NULL,'2026-11-05 10:08:49','2026-11-05 10:08:49',NULL),(30,'OS-ORD-00030',11,'{\"name\":\"Customer 11 Rao\",\"phone\":\"+919910000011\",\"line1\":\"Flat #224, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',35086.00,50.00,0.00,6315.48,41351.48,'upi','paid','out_for_delivery',NULL,NULL,'2026-11-19 23:08:49','2026-11-19 23:08:49',NULL),(31,'OS-ORD-00031',12,'{\"name\":\"Customer 12 Rao\",\"phone\":\"+919910000012\",\"line1\":\"Flat #853, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',45978.00,0.00,0.00,8276.04,54254.04,'upi','paid','processing',NULL,NULL,'2026-11-23 13:08:49','2026-11-23 13:08:49',NULL),(32,'OS-ORD-00032',13,'{\"name\":\"Customer 13 Rao\",\"phone\":\"+919910000013\",\"line1\":\"Flat #546, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',15490.00,0.00,0.00,2788.20,18278.20,'cod','paid','confirmed',NULL,NULL,'2026-10-29 21:08:49','2026-10-29 21:08:49',NULL),(33,'OS-ORD-00033',14,'{\"name\":\"Customer 14 Rao\",\"phone\":\"+919910000014\",\"line1\":\"Flat #338, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',78169.00,0.00,0.00,14070.42,92239.42,'upi','pending','placed',NULL,NULL,'2026-11-01 11:08:49','2026-11-01 11:08:49',NULL),(34,'OS-ORD-00034',15,'{\"name\":\"Customer 15 Rao\",\"phone\":\"+919910000015\",\"line1\":\"Flat #325, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',93568.00,0.00,0.00,16842.24,110410.24,'upi','pending','cancelled',NULL,NULL,'2026-10-31 18:08:49','2026-10-31 18:08:49',NULL),(35,'OS-ORD-00035',16,'{\"name\":\"Customer 16 Rao\",\"phone\":\"+919910000016\",\"line1\":\"Flat #487, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',44578.00,50.00,0.00,8024.04,52552.04,'upi','refunded','refunded',NULL,NULL,'2026-11-16 03:08:49','2026-11-16 03:08:49',NULL),(36,'OS-ORD-00036',17,'{\"name\":\"Customer 17 Rao\",\"phone\":\"+919910000017\",\"line1\":\"Flat #179, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',3299.00,0.00,0.00,593.82,3892.82,'cod','paid','delivered',NULL,NULL,'2026-11-25 01:08:49','2026-11-25 01:08:49',NULL),(37,'OS-ORD-00037',18,'{\"name\":\"Customer 18 Rao\",\"phone\":\"+919910000018\",\"line1\":\"Flat #842, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',1499.00,0.00,0.00,269.82,1768.82,'upi','paid','delivered',NULL,NULL,'2026-11-08 13:08:49','2026-11-08 13:08:49',NULL),(38,'OS-ORD-00038',19,'{\"name\":\"Customer 19 Rao\",\"phone\":\"+919910000019\",\"line1\":\"Flat #823, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',48970.00,0.00,0.00,8814.60,57784.60,'upi','paid','delivered',NULL,NULL,'2026-11-18 18:08:49','2026-11-18 18:08:49',NULL),(39,'OS-ORD-00039',20,'{\"name\":\"Customer 20 Rao\",\"phone\":\"+919910000020\",\"line1\":\"Flat #845, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',57470.00,0.00,0.00,10344.60,67814.60,'upi','paid','out_for_delivery',NULL,NULL,'2026-11-10 08:08:49','2026-11-10 08:08:49',NULL),(40,'OS-ORD-00040',1,'{\"name\":\"Customer 1 Rao\",\"phone\":\"+919910000001\",\"line1\":\"Flat #248, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',89960.00,50.00,0.00,16192.80,106102.80,'cod','paid','processing',NULL,NULL,'2026-11-07 02:08:49','2026-11-07 02:08:49',NULL),(41,'OS-ORD-00041',2,'{\"name\":\"Customer 2 Rao\",\"phone\":\"+919910000002\",\"line1\":\"Flat #322, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',40980.00,0.00,0.00,7376.40,48356.40,'upi','paid','confirmed',NULL,NULL,'2026-11-12 22:08:49','2026-11-12 22:08:49',NULL),(42,'OS-ORD-00042',3,'{\"name\":\"Customer 3 Rao\",\"phone\":\"+919910000003\",\"line1\":\"Flat #339, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',14990.00,0.00,0.00,2698.20,17688.20,'upi','pending','placed',NULL,NULL,'2026-11-01 20:08:49','2026-11-01 20:08:49',NULL),(43,'OS-ORD-00043',4,'{\"name\":\"Customer 4 Rao\",\"phone\":\"+919910000004\",\"line1\":\"Flat #236, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',116970.00,0.00,0.00,21054.60,138024.60,'upi','pending','cancelled',NULL,NULL,'2026-11-04 08:08:49','2026-11-04 08:08:49',NULL),(44,'OS-ORD-00044',5,'{\"name\":\"Customer 5 Rao\",\"phone\":\"+919910000005\",\"line1\":\"Flat #734, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',81980.00,0.00,0.00,14756.40,96736.40,'cod','refunded','refunded',NULL,NULL,'2026-11-21 09:08:49','2026-11-21 09:08:49',NULL),(45,'OS-ORD-00045',6,'{\"name\":\"Customer 6 Rao\",\"phone\":\"+919910000006\",\"line1\":\"Flat #436, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',253950.00,50.00,0.00,45711.00,299611.00,'upi','paid','delivered',NULL,NULL,'2026-11-02 18:08:49','2026-11-02 18:08:49',NULL),(46,'OS-ORD-00046',7,'{\"name\":\"Customer 7 Rao\",\"phone\":\"+919910000007\",\"line1\":\"Flat #867, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',104980.00,0.00,0.00,18896.40,123876.40,'upi','paid','delivered',NULL,NULL,'2026-11-07 05:08:49','2026-11-07 05:08:49',NULL),(47,'OS-ORD-00047',8,'{\"name\":\"Customer 8 Rao\",\"phone\":\"+919910000008\",\"line1\":\"Flat #291, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',173960.00,0.00,0.00,31312.80,205272.80,'upi','paid','delivered',NULL,NULL,'2026-11-18 06:08:49','2026-11-18 06:08:49',NULL),(48,'OS-ORD-00048',9,'{\"name\":\"Customer 9 Rao\",\"phone\":\"+919910000009\",\"line1\":\"Flat #677, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',85960.00,0.00,0.00,15472.80,101432.80,'cod','paid','out_for_delivery',NULL,NULL,'2026-11-25 09:08:49','2026-11-25 09:08:49',NULL),(49,'OS-ORD-00049',10,'{\"name\":\"Customer 10 Rao\",\"phone\":\"+919910000010\",\"line1\":\"Flat #669, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',117960.00,0.00,0.00,21232.80,139192.80,'upi','paid','processing',NULL,NULL,'2026-10-28 07:08:49','2026-10-28 07:08:49',NULL),(50,'OS-ORD-00050',11,'{\"name\":\"Customer 11 Rao\",\"phone\":\"+919910000011\",\"line1\":\"Flat #471, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',52990.00,50.00,0.00,9538.20,62478.20,'upi','paid','confirmed',NULL,NULL,'2026-11-22 21:08:49','2026-11-22 21:08:49',NULL),(51,'OS-ORD-00051',12,'{\"name\":\"Customer 12 Rao\",\"phone\":\"+919910000012\",\"line1\":\"Flat #356, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',121980.00,0.00,0.00,21956.40,143936.40,'upi','pending','placed',NULL,NULL,'2026-11-04 23:08:49','2026-11-04 23:08:49',NULL),(52,'OS-ORD-00052',13,'{\"name\":\"Customer 13 Rao\",\"phone\":\"+919910000013\",\"line1\":\"Flat #476, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',172578.00,0.00,0.00,31064.04,203642.04,'cod','pending','cancelled',NULL,NULL,'2026-10-29 09:08:49','2026-10-29 09:08:49',NULL),(53,'OS-ORD-00053',14,'{\"name\":\"Customer 14 Rao\",\"phone\":\"+919910000014\",\"line1\":\"Flat #161, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',4297.00,0.00,0.00,773.46,5070.46,'upi','refunded','refunded',NULL,NULL,'2026-11-03 10:08:49','2026-11-03 10:08:49',NULL),(54,'OS-ORD-00054',15,'{\"name\":\"Customer 15 Rao\",\"phone\":\"+919910000015\",\"line1\":\"Flat #323, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',6495.00,0.00,0.00,1169.10,7664.10,'upi','paid','delivered',NULL,NULL,'2026-11-10 22:08:49','2026-11-10 22:08:49',NULL),(55,'OS-ORD-00055',16,'{\"name\":\"Customer 16 Rao\",\"phone\":\"+919910000016\",\"line1\":\"Flat #670, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',5895.00,50.00,0.00,1061.10,6906.10,'upi','paid','delivered',NULL,NULL,'2026-11-09 12:08:49','2026-11-09 12:08:49',NULL),(56,'OS-ORD-00056',17,'{\"name\":\"Customer 17 Rao\",\"phone\":\"+919910000017\",\"line1\":\"Flat #728, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',2998.00,0.00,0.00,539.64,3537.64,'cod','paid','delivered',NULL,NULL,'2026-11-13 14:08:49','2026-11-13 14:08:49',NULL),(57,'OS-ORD-00057',18,'{\"name\":\"Customer 18 Rao\",\"phone\":\"+919910000018\",\"line1\":\"Flat #768, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',21198.00,0.00,0.00,3815.64,25013.64,'upi','paid','out_for_delivery',NULL,NULL,'2026-11-24 08:08:49','2026-11-24 08:08:49',NULL),(58,'OS-ORD-00058',19,'{\"name\":\"Customer 19 Rao\",\"phone\":\"+919910000019\",\"line1\":\"Flat #582, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',89996.00,0.00,0.00,16199.28,106195.28,'upi','paid','processing',NULL,NULL,'2026-11-01 14:08:49','2026-11-01 14:08:49',NULL),(59,'OS-ORD-00059',20,'{\"name\":\"Customer 20 Rao\",\"phone\":\"+919910000020\",\"line1\":\"Flat #598, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',85998.00,0.00,0.00,15479.64,101477.64,'upi','paid','confirmed',NULL,NULL,'2026-11-13 18:08:50','2026-11-13 18:08:50',NULL),(60,'OS-ORD-00060',1,'{\"name\":\"Customer 1 Rao\",\"phone\":\"+919910000001\",\"line1\":\"Flat #236, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',99386.00,50.00,0.00,17889.48,117225.48,'cod','pending','placed',NULL,NULL,'2026-11-09 18:08:50','2026-11-09 18:08:50',NULL),(61,'OS-ORD-00061',2,'{\"name\":\"Customer 2 Rao\",\"phone\":\"+919910000002\",\"line1\":\"Flat #278, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',2398.00,0.00,0.00,431.64,2829.64,'upi','pending','cancelled',NULL,NULL,'2026-10-29 12:08:50','2026-10-29 12:08:50',NULL),(62,'OS-ORD-00062',3,'{\"name\":\"Customer 3 Rao\",\"phone\":\"+919910000003\",\"line1\":\"Flat #429, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',139980.00,0.00,0.00,25196.40,165176.40,'upi','refunded','refunded',NULL,NULL,'2026-11-18 13:08:50','2026-11-18 13:08:50',NULL),(63,'OS-ORD-00063',4,'{\"name\":\"Customer 4 Rao\",\"phone\":\"+919910000004\",\"line1\":\"Flat #727, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',152970.00,0.00,0.00,27534.60,180504.60,'upi','paid','delivered',NULL,NULL,'2026-11-09 04:08:50','2026-11-09 04:08:50',NULL),(64,'OS-ORD-00064',5,'{\"name\":\"Customer 5 Rao\",\"phone\":\"+919910000005\",\"line1\":\"Flat #102, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',22990.00,0.00,0.00,4138.20,27128.20,'cod','paid','delivered',NULL,NULL,'2026-11-08 00:08:50','2026-11-08 00:08:50',NULL),(65,'OS-ORD-00065',6,'{\"name\":\"Customer 6 Rao\",\"phone\":\"+919910000006\",\"line1\":\"Flat #442, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',36489.00,50.00,0.00,6568.02,43007.02,'upi','paid','delivered',NULL,NULL,'2026-11-12 21:08:50','2026-11-12 21:08:50',NULL),(66,'OS-ORD-00066',7,'{\"name\":\"Customer 7 Rao\",\"phone\":\"+919910000007\",\"line1\":\"Flat #547, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',33683.00,0.00,0.00,6062.94,39745.94,'upi','paid','out_for_delivery',NULL,NULL,'2026-11-12 04:08:50','2026-11-12 04:08:50',NULL),(67,'OS-ORD-00067',8,'{\"name\":\"Customer 8 Rao\",\"phone\":\"+919910000008\",\"line1\":\"Flat #626, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',23278.00,0.00,0.00,4190.04,27468.04,'upi','paid','processing',NULL,NULL,'2026-11-02 20:08:50','2026-11-02 20:08:50',NULL),(68,'OS-ORD-00068',9,'{\"name\":\"Customer 9 Rao\",\"phone\":\"+919910000009\",\"line1\":\"Flat #858, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',5693.00,0.00,0.00,1024.74,6717.74,'cod','paid','confirmed',NULL,NULL,'2026-11-06 11:08:50','2026-11-06 11:08:50',NULL),(69,'OS-ORD-00069',10,'{\"name\":\"Customer 10 Rao\",\"phone\":\"+919910000010\",\"line1\":\"Flat #343, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',2398.00,0.00,0.00,431.64,2829.64,'upi','pending','placed',NULL,NULL,'2026-11-23 18:08:50','2026-11-23 18:08:50',NULL),(70,'OS-ORD-00070',11,'{\"name\":\"Customer 11 Rao\",\"phone\":\"+919910000011\",\"line1\":\"Flat #419, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',12097.00,50.00,0.00,2177.46,14224.46,'upi','pending','cancelled',NULL,NULL,'2026-11-19 23:08:50','2026-11-19 23:08:50',NULL),(71,'OS-ORD-00071',12,'{\"name\":\"Customer 12 Rao\",\"phone\":\"+919910000012\",\"line1\":\"Flat #507, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',44678.00,0.00,0.00,8042.04,52720.04,'upi','refunded','refunded',NULL,NULL,'2026-11-06 15:08:50','2026-11-06 15:08:50',NULL),(72,'OS-ORD-00072',13,'{\"name\":\"Customer 13 Rao\",\"phone\":\"+919910000013\",\"line1\":\"Flat #207, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',43378.00,0.00,0.00,7808.04,51186.04,'cod','paid','delivered',NULL,NULL,'2026-11-04 02:08:50','2026-11-04 02:08:50',NULL),(73,'OS-ORD-00073',14,'{\"name\":\"Customer 14 Rao\",\"phone\":\"+919910000014\",\"line1\":\"Flat #617, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',74179.00,0.00,0.00,13352.22,87531.22,'upi','paid','delivered',NULL,NULL,'2026-11-23 04:08:50','2026-11-23 04:08:50',NULL),(74,'OS-ORD-00074',15,'{\"name\":\"Customer 15 Rao\",\"phone\":\"+919910000015\",\"line1\":\"Flat #646, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',67980.00,0.00,0.00,12236.40,80216.40,'upi','paid','delivered',NULL,NULL,'2026-11-19 22:08:50','2026-11-19 22:08:50',NULL),(75,'OS-ORD-00075',16,'{\"name\":\"Customer 16 Rao\",\"phone\":\"+919910000016\",\"line1\":\"Flat #406, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',25588.00,50.00,0.00,4605.84,30143.84,'upi','paid','out_for_delivery',NULL,NULL,'2026-10-30 09:08:50','2026-10-30 09:08:50',NULL),(76,'OS-ORD-00076',17,'{\"name\":\"Customer 17 Rao\",\"phone\":\"+919910000017\",\"line1\":\"Flat #460, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',4798.00,0.00,0.00,863.64,5661.64,'cod','paid','processing',NULL,NULL,'2026-11-17 23:08:50','2026-11-17 23:08:50',NULL),(77,'OS-ORD-00077',18,'{\"name\":\"Customer 18 Rao\",\"phone\":\"+919910000018\",\"line1\":\"Flat #306, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',67958.00,0.00,0.00,12232.44,80190.44,'upi','paid','confirmed',NULL,NULL,'2026-11-11 12:08:50','2026-11-11 12:08:50',NULL),(78,'OS-ORD-00078',19,'{\"name\":\"Customer 19 Rao\",\"phone\":\"+919910000019\",\"line1\":\"Flat #464, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',64960.00,0.00,0.00,11692.80,76652.80,'upi','pending','placed',NULL,NULL,'2026-10-30 09:08:50','2026-10-30 09:08:50',NULL),(79,'OS-ORD-00079',20,'{\"name\":\"Customer 20 Rao\",\"phone\":\"+919910000020\",\"line1\":\"Flat #887, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',16490.00,0.00,0.00,2968.20,19458.20,'upi','pending','cancelled',NULL,NULL,'2026-11-25 06:08:50','2026-11-25 06:08:50',NULL),(80,'OS-ORD-00080',1,'{\"name\":\"Customer 1 Rao\",\"phone\":\"+919910000001\",\"line1\":\"Flat #182, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',91460.00,50.00,0.00,16462.80,107872.80,'cod','refunded','refunded',NULL,NULL,'2026-11-03 01:08:50','2026-11-03 01:08:50',NULL),(81,'OS-ORD-00081',2,'{\"name\":\"Customer 2 Rao\",\"phone\":\"+919910000002\",\"line1\":\"Flat #729, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',75970.00,0.00,0.00,13674.60,89644.60,'upi','paid','delivered',NULL,NULL,'2026-10-29 20:08:50','2026-10-29 20:08:50',NULL),(82,'OS-ORD-00082',3,'{\"name\":\"Customer 3 Rao\",\"phone\":\"+919910000003\",\"line1\":\"Flat #494, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',14990.00,0.00,0.00,2698.20,17688.20,'upi','paid','delivered',NULL,NULL,'2026-11-17 14:08:50','2026-11-17 14:08:50',NULL),(83,'OS-ORD-00083',4,'{\"name\":\"Customer 4 Rao\",\"phone\":\"+919910000004\",\"line1\":\"Flat #103, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',151960.00,0.00,0.00,27352.80,179312.80,'upi','paid','delivered',NULL,NULL,'2026-11-09 07:08:50','2026-11-09 07:08:50',NULL),(84,'OS-ORD-00084',5,'{\"name\":\"Customer 5 Rao\",\"phone\":\"+919910000005\",\"line1\":\"Flat #648, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',72980.00,0.00,0.00,13136.40,86116.40,'cod','paid','out_for_delivery',NULL,NULL,'2026-11-09 13:08:50','2026-11-09 13:08:50',NULL),(85,'OS-ORD-00085',6,'{\"name\":\"Customer 6 Rao\",\"phone\":\"+919910000006\",\"line1\":\"Flat #370, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',45490.00,50.00,0.00,8188.20,53628.20,'upi','paid','processing',NULL,NULL,'2026-11-03 22:08:50','2026-11-03 22:08:50',NULL),(86,'OS-ORD-00086',7,'{\"name\":\"Customer 7 Rao\",\"phone\":\"+919910000007\",\"line1\":\"Flat #481, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',151970.00,0.00,0.00,27354.60,179324.60,'upi','paid','confirmed',NULL,NULL,'2026-11-01 19:08:50','2026-11-01 19:08:50',NULL),(87,'OS-ORD-00087',8,'{\"name\":\"Customer 8 Rao\",\"phone\":\"+919910000008\",\"line1\":\"Flat #440, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',57990.00,0.00,0.00,10438.20,68428.20,'upi','pending','placed',NULL,NULL,'2026-11-06 18:08:50','2026-11-06 18:08:50',NULL),(88,'OS-ORD-00088',9,'{\"name\":\"Customer 9 Rao\",\"phone\":\"+919910000009\",\"line1\":\"Flat #223, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',124960.00,0.00,0.00,22492.80,147452.80,'cod','pending','cancelled',NULL,NULL,'2026-11-20 10:08:50','2026-11-20 10:08:50',NULL),(89,'OS-ORD-00089',10,'{\"name\":\"Customer 10 Rao\",\"phone\":\"+919910000010\",\"line1\":\"Flat #799, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',193950.00,0.00,0.00,34911.00,228861.00,'upi','refunded','refunded',NULL,NULL,'2026-11-10 18:08:50','2026-11-10 18:08:50',NULL),(90,'OS-ORD-00090',11,'{\"name\":\"Customer 11 Rao\",\"phone\":\"+919910000011\",\"line1\":\"Flat #172, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',259960.00,50.00,0.00,46792.80,306702.80,'upi','paid','delivered',NULL,NULL,'2026-11-01 01:08:50','2026-11-01 01:08:50',NULL),(91,'OS-ORD-00091',12,'{\"name\":\"Customer 12 Rao\",\"phone\":\"+919910000012\",\"line1\":\"Flat #903, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',161568.00,0.00,0.00,29082.24,190650.24,'upi','paid','delivered',NULL,NULL,'2026-11-16 15:08:50','2026-11-16 15:08:50',NULL),(92,'OS-ORD-00092',13,'{\"name\":\"Customer 13 Rao\",\"phone\":\"+919910000013\",\"line1\":\"Flat #753, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',84990.00,0.00,0.00,15298.20,100288.20,'cod','paid','delivered',NULL,NULL,'2026-11-16 20:08:50','2026-11-16 20:08:50',NULL),(93,'OS-ORD-00093',14,'{\"name\":\"Customer 14 Rao\",\"phone\":\"+919910000014\",\"line1\":\"Flat #803, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',4297.00,0.00,0.00,773.46,5070.46,'upi','paid','out_for_delivery',NULL,NULL,'2026-11-04 17:08:50','2026-11-04 17:08:50',NULL),(94,'OS-ORD-00094',15,'{\"name\":\"Customer 15 Rao\",\"phone\":\"+919910000015\",\"line1\":\"Flat #454, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',6495.00,0.00,0.00,1169.10,7664.10,'upi','paid','processing',NULL,NULL,'2026-10-30 01:08:50','2026-10-30 01:08:50',NULL),(95,'OS-ORD-00095',16,'{\"name\":\"Customer 16 Rao\",\"phone\":\"+919910000016\",\"line1\":\"Flat #584, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',5196.00,50.00,0.00,935.28,6081.28,'upi','paid','confirmed',NULL,NULL,'2026-10-28 06:08:50','2026-10-28 06:08:50',NULL),(96,'OS-ORD-00096',17,'{\"name\":\"Customer 17 Rao\",\"phone\":\"+919910000017\",\"line1\":\"Flat #858, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',4197.00,0.00,0.00,755.46,4952.46,'cod','pending','placed',NULL,NULL,'2026-11-13 20:08:50','2026-11-13 20:08:50',NULL),(97,'OS-ORD-00097',18,'{\"name\":\"Customer 18 Rao\",\"phone\":\"+919910000018\",\"line1\":\"Flat #555, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',85395.00,0.00,0.00,15371.10,100766.10,'upi','pending','cancelled',NULL,NULL,'2026-11-02 02:08:50','2026-11-02 02:08:50',NULL),(98,'OS-ORD-00098',19,'{\"name\":\"Customer 19 Rao\",\"phone\":\"+919910000019\",\"line1\":\"Flat #847, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',62998.00,0.00,0.00,11339.64,74337.64,'upi','refunded','refunded',NULL,NULL,'2026-11-23 10:08:50','2026-11-23 10:08:50',NULL),(99,'OS-ORD-00099',20,'{\"name\":\"Customer 20 Rao\",\"phone\":\"+919910000020\",\"line1\":\"Flat #835, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',100696.00,0.00,0.00,18125.28,118821.28,'upi','paid','delivered',NULL,NULL,'2026-11-02 22:08:50','2026-11-02 22:08:50',NULL),(100,'OS-ORD-00100',1,'{\"name\":\"Customer 1 Rao\",\"phone\":\"+919910000001\",\"line1\":\"Flat #670, Koramangala Heights\",\"city\":\"Bengaluru\",\"state\":\"Karnataka\",\"pincode\":\"560034\"}',13499.00,50.00,0.00,2429.82,15878.82,'cod','paid','delivered',NULL,NULL,'2026-11-01 17:08:51','2026-11-01 17:08:51',NULL);
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `payments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `gateway` varchar(50) NOT NULL,
  `gateway_order_id` varchar(255) DEFAULT NULL,
  `gateway_payment_id` varchar(255) DEFAULT NULL,
  `method` varchar(32) NOT NULL DEFAULT 'upi',
  `amount` decimal(12,2) NOT NULL,
  `currency` varchar(3) NOT NULL DEFAULT 'INR',
  `status` varchar(32) NOT NULL DEFAULT 'pending',
  `raw_response` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`raw_response`)),
  `verified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `payments_order_id_status_index` (`order_id`,`status`),
  KEY `payments_gateway_order_id_index` (`gateway_order_id`),
  KEY `payments_gateway_payment_id_index` (`gateway_payment_id`),
  KEY `payments_status_index` (`status`),
  CONSTRAINT `payments_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=68 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
INSERT INTO `payments` VALUES (1,1,'razorpay','order_rzp_1','pay_rzp_1','upi',89644.60,'INR','paid','{\"status\":\"captured\"}','2026-11-04 18:08:48','2026-11-04 18:08:48','2026-11-04 18:08:48'),(2,2,'razorpay','order_rzp_2','pay_rzp_2','upi',117952.80,'INR','paid','{\"status\":\"captured\"}','2026-11-12 20:08:48','2026-11-12 20:08:48','2026-11-12 20:08:48'),(3,3,'razorpay','order_rzp_3','pay_rzp_3','upi',168692.80,'INR','paid','{\"status\":\"captured\"}','2026-11-17 19:08:48','2026-11-17 19:08:48','2026-11-17 19:08:48'),(4,4,'razorpay','order_rzp_4','pay_rzp_4','upi',304369.20,'INR','paid','{\"status\":\"captured\"}','2026-11-11 14:08:48','2026-11-11 14:08:48','2026-11-11 14:08:48'),(5,5,'razorpay','order_rzp_5','pay_rzp_5','upi',355059.20,'INR','paid','{\"status\":\"captured\"}','2026-11-20 09:08:48','2026-11-20 09:08:48','2026-11-20 09:08:48'),(6,9,'razorpay','order_rzp_9','pay_rzp_9','upi',16508.20,'INR','paid','{\"status\":\"captured\"}','2026-11-22 22:08:48','2026-11-22 22:08:48','2026-11-22 22:08:48'),(7,10,'razorpay','order_rzp_10','pay_rzp_10','upi',168654.60,'INR','paid','{\"status\":\"captured\"}','2026-11-19 19:08:48','2026-11-19 19:08:48','2026-11-19 19:08:48'),(8,11,'razorpay','order_rzp_11','pay_rzp_11','upi',87296.40,'INR','paid','{\"status\":\"captured\"}','2026-11-08 02:08:48','2026-11-08 02:08:48','2026-11-08 02:08:48'),(9,12,'razorpay','order_rzp_12','pay_rzp_12','upi',202109.22,'INR','paid','{\"status\":\"captured\"}','2026-11-24 07:08:48','2026-11-24 07:08:48','2026-11-24 07:08:48'),(10,13,'razorpay','order_rzp_13','pay_rzp_13','upi',1532.82,'INR','paid','{\"status\":\"captured\"}','2026-11-24 18:08:48','2026-11-24 18:08:48','2026-11-24 18:08:48'),(11,14,'razorpay','order_rzp_14','pay_rzp_14','upi',4716.46,'INR','paid','{\"status\":\"captured\"}','2026-11-21 02:08:48','2026-11-21 02:08:48','2026-11-21 02:08:48'),(12,18,'razorpay','order_rzp_18','pay_rzp_18','upi',47197.64,'INR','paid','{\"status\":\"captured\"}','2026-11-15 11:08:48','2026-11-15 11:08:48','2026-11-15 11:08:48'),(13,19,'razorpay','order_rzp_19','pay_rzp_19','upi',101477.64,'INR','paid','{\"status\":\"captured\"}','2026-11-25 02:08:48','2026-11-25 02:08:48','2026-11-25 02:08:48'),(14,20,'razorpay','order_rzp_20','pay_rzp_20','upi',15878.82,'INR','paid','{\"status\":\"captured\"}','2026-11-20 18:08:48','2026-11-20 18:08:48','2026-11-20 18:08:48'),(15,21,'razorpay','order_rzp_21','pay_rzp_21','upi',166591.22,'INR','paid','{\"status\":\"captured\"}','2026-11-23 18:08:48','2026-11-23 18:08:48','2026-11-23 18:08:48'),(16,22,'razorpay','order_rzp_22','pay_rzp_22','upi',372809.20,'INR','paid','{\"status\":\"captured\"}','2026-10-27 09:08:48','2026-10-27 09:08:48','2026-10-27 09:08:48'),(17,23,'razorpay','order_rzp_23','pay_rzp_23','upi',276049.20,'INR','paid','{\"status\":\"captured\"}','2026-11-01 18:08:48','2026-11-01 18:08:48','2026-11-01 18:08:48'),(18,27,'razorpay','order_rzp_27','pay_rzp_27','upi',41506.50,'INR','paid','{\"status\":\"captured\"}','2026-11-15 14:08:49','2026-11-15 14:08:49','2026-11-15 14:08:49'),(19,28,'razorpay','order_rzp_28','pay_rzp_28','upi',8132.56,'INR','paid','{\"status\":\"captured\"}','2026-11-14 03:08:49','2026-11-14 03:08:49','2026-11-14 03:08:49'),(20,29,'razorpay','order_rzp_29','pay_rzp_29','upi',8255.28,'INR','paid','{\"status\":\"captured\"}','2026-11-05 10:08:49','2026-11-05 10:08:49','2026-11-05 10:08:49'),(21,30,'razorpay','order_rzp_30','pay_rzp_30','upi',41351.48,'INR','paid','{\"status\":\"captured\"}','2026-11-19 23:08:49','2026-11-19 23:08:49','2026-11-19 23:08:49'),(22,31,'razorpay','order_rzp_31','pay_rzp_31','upi',54254.04,'INR','paid','{\"status\":\"captured\"}','2026-11-23 13:08:49','2026-11-23 13:08:49','2026-11-23 13:08:49'),(23,32,'razorpay','order_rzp_32','pay_rzp_32','upi',18278.20,'INR','paid','{\"status\":\"captured\"}','2026-10-29 21:08:49','2026-10-29 21:08:49','2026-10-29 21:08:49'),(24,36,'razorpay','order_rzp_36','pay_rzp_36','upi',3892.82,'INR','paid','{\"status\":\"captured\"}','2026-11-25 01:08:49','2026-11-25 01:08:49','2026-11-25 01:08:49'),(25,37,'razorpay','order_rzp_37','pay_rzp_37','upi',1768.82,'INR','paid','{\"status\":\"captured\"}','2026-11-08 13:08:49','2026-11-08 13:08:49','2026-11-08 13:08:49'),(26,38,'razorpay','order_rzp_38','pay_rzp_38','upi',57784.60,'INR','paid','{\"status\":\"captured\"}','2026-11-18 18:08:49','2026-11-18 18:08:49','2026-11-18 18:08:49'),(27,39,'razorpay','order_rzp_39','pay_rzp_39','upi',67814.60,'INR','paid','{\"status\":\"captured\"}','2026-11-10 08:08:49','2026-11-10 08:08:49','2026-11-10 08:08:49'),(28,40,'razorpay','order_rzp_40','pay_rzp_40','upi',106102.80,'INR','paid','{\"status\":\"captured\"}','2026-11-07 02:08:49','2026-11-07 02:08:49','2026-11-07 02:08:49'),(29,41,'razorpay','order_rzp_41','pay_rzp_41','upi',48356.40,'INR','paid','{\"status\":\"captured\"}','2026-11-12 22:08:49','2026-11-12 22:08:49','2026-11-12 22:08:49'),(30,45,'razorpay','order_rzp_45','pay_rzp_45','upi',299611.00,'INR','paid','{\"status\":\"captured\"}','2026-11-02 18:08:49','2026-11-02 18:08:49','2026-11-02 18:08:49'),(31,46,'razorpay','order_rzp_46','pay_rzp_46','upi',123876.40,'INR','paid','{\"status\":\"captured\"}','2026-11-07 05:08:49','2026-11-07 05:08:49','2026-11-07 05:08:49'),(32,47,'razorpay','order_rzp_47','pay_rzp_47','upi',205272.80,'INR','paid','{\"status\":\"captured\"}','2026-11-18 06:08:49','2026-11-18 06:08:49','2026-11-18 06:08:49'),(33,48,'razorpay','order_rzp_48','pay_rzp_48','upi',101432.80,'INR','paid','{\"status\":\"captured\"}','2026-11-25 09:08:49','2026-11-25 09:08:49','2026-11-25 09:08:49'),(34,49,'razorpay','order_rzp_49','pay_rzp_49','upi',139192.80,'INR','paid','{\"status\":\"captured\"}','2026-10-28 07:08:49','2026-10-28 07:08:49','2026-10-28 07:08:49'),(35,50,'razorpay','order_rzp_50','pay_rzp_50','upi',62478.20,'INR','paid','{\"status\":\"captured\"}','2026-11-22 21:08:49','2026-11-22 21:08:49','2026-11-22 21:08:49'),(36,54,'razorpay','order_rzp_54','pay_rzp_54','upi',7664.10,'INR','paid','{\"status\":\"captured\"}','2026-11-10 22:08:49','2026-11-10 22:08:49','2026-11-10 22:08:49'),(37,55,'razorpay','order_rzp_55','pay_rzp_55','upi',6906.10,'INR','paid','{\"status\":\"captured\"}','2026-11-09 12:08:49','2026-11-09 12:08:49','2026-11-09 12:08:49'),(38,56,'razorpay','order_rzp_56','pay_rzp_56','upi',3537.64,'INR','paid','{\"status\":\"captured\"}','2026-11-13 14:08:49','2026-11-13 14:08:49','2026-11-13 14:08:49'),(39,57,'razorpay','order_rzp_57','pay_rzp_57','upi',25013.64,'INR','paid','{\"status\":\"captured\"}','2026-11-24 08:08:49','2026-11-24 08:08:49','2026-11-24 08:08:49'),(40,58,'razorpay','order_rzp_58','pay_rzp_58','upi',106195.28,'INR','paid','{\"status\":\"captured\"}','2026-11-01 14:08:49','2026-11-01 14:08:49','2026-11-01 14:08:49'),(41,59,'razorpay','order_rzp_59','pay_rzp_59','upi',101477.64,'INR','paid','{\"status\":\"captured\"}','2026-11-13 18:08:50','2026-11-13 18:08:50','2026-11-13 18:08:50'),(42,63,'razorpay','order_rzp_63','pay_rzp_63','upi',180504.60,'INR','paid','{\"status\":\"captured\"}','2026-11-09 04:08:50','2026-11-09 04:08:50','2026-11-09 04:08:50'),(43,64,'razorpay','order_rzp_64','pay_rzp_64','upi',27128.20,'INR','paid','{\"status\":\"captured\"}','2026-11-08 00:08:50','2026-11-08 00:08:50','2026-11-08 00:08:50'),(44,65,'razorpay','order_rzp_65','pay_rzp_65','upi',43007.02,'INR','paid','{\"status\":\"captured\"}','2026-11-12 21:08:50','2026-11-12 21:08:50','2026-11-12 21:08:50'),(45,66,'razorpay','order_rzp_66','pay_rzp_66','upi',39745.94,'INR','paid','{\"status\":\"captured\"}','2026-11-12 04:08:50','2026-11-12 04:08:50','2026-11-12 04:08:50'),(46,67,'razorpay','order_rzp_67','pay_rzp_67','upi',27468.04,'INR','paid','{\"status\":\"captured\"}','2026-11-02 20:08:50','2026-11-02 20:08:50','2026-11-02 20:08:50'),(47,68,'razorpay','order_rzp_68','pay_rzp_68','upi',6717.74,'INR','paid','{\"status\":\"captured\"}','2026-11-06 11:08:50','2026-11-06 11:08:50','2026-11-06 11:08:50'),(48,72,'razorpay','order_rzp_72','pay_rzp_72','upi',51186.04,'INR','paid','{\"status\":\"captured\"}','2026-11-04 02:08:50','2026-11-04 02:08:50','2026-11-04 02:08:50'),(49,73,'razorpay','order_rzp_73','pay_rzp_73','upi',87531.22,'INR','paid','{\"status\":\"captured\"}','2026-11-23 04:08:50','2026-11-23 04:08:50','2026-11-23 04:08:50'),(50,74,'razorpay','order_rzp_74','pay_rzp_74','upi',80216.40,'INR','paid','{\"status\":\"captured\"}','2026-11-19 22:08:50','2026-11-19 22:08:50','2026-11-19 22:08:50'),(51,75,'razorpay','order_rzp_75','pay_rzp_75','upi',30143.84,'INR','paid','{\"status\":\"captured\"}','2026-10-30 09:08:50','2026-10-30 09:08:50','2026-10-30 09:08:50'),(52,76,'razorpay','order_rzp_76','pay_rzp_76','upi',5661.64,'INR','paid','{\"status\":\"captured\"}','2026-11-17 23:08:50','2026-11-17 23:08:50','2026-11-17 23:08:50'),(53,77,'razorpay','order_rzp_77','pay_rzp_77','upi',80190.44,'INR','paid','{\"status\":\"captured\"}','2026-11-11 12:08:50','2026-11-11 12:08:50','2026-11-11 12:08:50'),(54,81,'razorpay','order_rzp_81','pay_rzp_81','upi',89644.60,'INR','paid','{\"status\":\"captured\"}','2026-10-29 20:08:50','2026-10-29 20:08:50','2026-10-29 20:08:50'),(55,82,'razorpay','order_rzp_82','pay_rzp_82','upi',17688.20,'INR','paid','{\"status\":\"captured\"}','2026-11-17 14:08:50','2026-11-17 14:08:50','2026-11-17 14:08:50'),(56,83,'razorpay','order_rzp_83','pay_rzp_83','upi',179312.80,'INR','paid','{\"status\":\"captured\"}','2026-11-09 07:08:50','2026-11-09 07:08:50','2026-11-09 07:08:50'),(57,84,'razorpay','order_rzp_84','pay_rzp_84','upi',86116.40,'INR','paid','{\"status\":\"captured\"}','2026-11-09 13:08:50','2026-11-09 13:08:50','2026-11-09 13:08:50'),(58,85,'razorpay','order_rzp_85','pay_rzp_85','upi',53628.20,'INR','paid','{\"status\":\"captured\"}','2026-11-03 22:08:50','2026-11-03 22:08:50','2026-11-03 22:08:50'),(59,86,'razorpay','order_rzp_86','pay_rzp_86','upi',179324.60,'INR','paid','{\"status\":\"captured\"}','2026-11-01 19:08:50','2026-11-01 19:08:50','2026-11-01 19:08:50'),(60,90,'razorpay','order_rzp_90','pay_rzp_90','upi',306702.80,'INR','paid','{\"status\":\"captured\"}','2026-11-01 01:08:50','2026-11-01 01:08:50','2026-11-01 01:08:50'),(61,91,'razorpay','order_rzp_91','pay_rzp_91','upi',190650.24,'INR','paid','{\"status\":\"captured\"}','2026-11-16 15:08:50','2026-11-16 15:08:50','2026-11-16 15:08:50'),(62,92,'razorpay','order_rzp_92','pay_rzp_92','upi',100288.20,'INR','paid','{\"status\":\"captured\"}','2026-11-16 20:08:50','2026-11-16 20:08:50','2026-11-16 20:08:50'),(63,93,'razorpay','order_rzp_93','pay_rzp_93','upi',5070.46,'INR','paid','{\"status\":\"captured\"}','2026-11-04 17:08:50','2026-11-04 17:08:50','2026-11-04 17:08:50'),(64,94,'razorpay','order_rzp_94','pay_rzp_94','upi',7664.10,'INR','paid','{\"status\":\"captured\"}','2026-10-30 01:08:50','2026-10-30 01:08:50','2026-10-30 01:08:50'),(65,95,'razorpay','order_rzp_95','pay_rzp_95','upi',6081.28,'INR','paid','{\"status\":\"captured\"}','2026-10-28 06:08:50','2026-10-28 06:08:50','2026-10-28 06:08:50'),(66,99,'razorpay','order_rzp_99','pay_rzp_99','upi',118821.28,'INR','paid','{\"status\":\"captured\"}','2026-11-02 22:08:50','2026-11-02 22:08:50','2026-11-02 22:08:50'),(67,100,'razorpay','order_rzp_100','pay_rzp_100','upi',15878.82,'INR','paid','{\"status\":\"captured\"}','2026-11-01 17:08:51','2026-11-01 17:08:51','2026-11-01 17:08:51');
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permissions`
--

DROP TABLE IF EXISTS `permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `permissions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=50 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permissions`
--

LOCK TABLES `permissions` WRITE;
/*!40000 ALTER TABLE `permissions` DISABLE KEYS */;
INSERT INTO `permissions` VALUES (1,'settings.view','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(2,'settings.manage','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(3,'audit_logs.view','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(4,'users.view','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(5,'users.create','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(6,'users.edit','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(7,'users.delete','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(8,'roles.manage','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(9,'sellers.view','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(10,'sellers.approve','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(11,'sellers.suspend','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(12,'sellers.manage','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(13,'stores.view','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(14,'stores.create','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(15,'stores.edit','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(16,'stores.manage','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(17,'categories.manage','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(18,'brands.manage','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(19,'products.view','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(20,'products.create','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(21,'products.edit','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(22,'products.delete','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(23,'products.approve','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(24,'inventory.view','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(25,'inventory.manage','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(26,'inventory.transfer','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(27,'orders.view','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(28,'orders.create','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(29,'orders.manage','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(30,'orders.cancel','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(31,'fulfilment.view','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(32,'fulfilment.accept','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(33,'fulfilment.pack','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(34,'fulfilment.dispatch','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(35,'cargo.view','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(36,'cargo.manage','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(37,'cargo.dispatch_shipment','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(38,'cargo.update_status','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(39,'payments.view','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(40,'payments.refund','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(41,'commissions.manage','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(42,'settlements.view','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(43,'settlements.process','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(44,'coupons.manage','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(45,'banners.manage','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(46,'reviews.moderate','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(47,'tickets.view','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(48,'tickets.reply','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(49,'tickets.assign','web','2026-11-25 15:08:40','2026-11-25 15:08:40');
/*!40000 ALTER TABLE `permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) unsigned NOT NULL,
  `name` text NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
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
-- Dumping data for table `personal_access_tokens`
--

LOCK TABLES `personal_access_tokens` WRITE;
/*!40000 ALTER TABLE `personal_access_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `personal_access_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_answers`
--

DROP TABLE IF EXISTS `product_answers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `product_answers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `question_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `answer` text NOT NULL,
  `is_seller_answer` tinyint(1) NOT NULL DEFAULT 0,
  `is_approved` tinyint(1) NOT NULL DEFAULT 1,
  `upvotes` int(10) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `product_answers_user_id_foreign` (`user_id`),
  KEY `product_answers_question_id_is_approved_index` (`question_id`,`is_approved`),
  KEY `product_answers_is_approved_index` (`is_approved`),
  CONSTRAINT `product_answers_question_id_foreign` FOREIGN KEY (`question_id`) REFERENCES `product_questions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `product_answers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_answers`
--

LOCK TABLES `product_answers` WRITE;
/*!40000 ALTER TABLE `product_answers` DISABLE KEYS */;
/*!40000 ALTER TABLE `product_answers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_attribute_values`
--

DROP TABLE IF EXISTS `product_attribute_values`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `product_attribute_values` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `product_attribute_id` bigint(20) unsigned NOT NULL,
  `value` varchar(255) NOT NULL,
  `code` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `product_attribute_values_product_attribute_id_value_unique` (`product_attribute_id`,`value`),
  CONSTRAINT `product_attribute_values_product_attribute_id_foreign` FOREIGN KEY (`product_attribute_id`) REFERENCES `product_attributes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=44 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_attribute_values`
--

LOCK TABLES `product_attribute_values` WRITE;
/*!40000 ALTER TABLE `product_attribute_values` DISABLE KEYS */;
INSERT INTO `product_attribute_values` VALUES (1,1,'250g',NULL,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(2,1,'500g',NULL,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(3,1,'1kg',NULL,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(4,1,'2kg',NULL,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(5,1,'5kg',NULL,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(6,1,'10kg',NULL,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(7,1,'250ml',NULL,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(8,1,'500ml',NULL,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(9,1,'1L',NULL,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(10,1,'2L',NULL,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(11,1,'Small (S)',NULL,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(12,1,'Medium (M)',NULL,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(13,1,'Large (L)',NULL,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(14,1,'Extra Large (XL)',NULL,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(15,1,'Double XL (XXL)',NULL,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(16,2,'Midnight Black','#111827','2026-11-25 15:08:41','2026-11-25 15:08:41'),(17,2,'Pearl White','#F9FAFB','2026-11-25 15:08:41','2026-11-25 15:08:41'),(18,2,'Navy Blue','#1E3A8A','2026-11-25 15:08:41','2026-11-25 15:08:41'),(19,2,'Crimson Red','#DC2626','2026-11-25 15:08:41','2026-11-25 15:08:41'),(20,2,'Forest Green','#15803D','2026-11-25 15:08:41','2026-11-25 15:08:41'),(21,2,'Space Grey','#4B5563','2026-11-25 15:08:41','2026-11-25 15:08:41'),(22,2,'Royal Amber','#D97706','2026-11-25 15:08:41','2026-11-25 15:08:41'),(23,3,'64GB',NULL,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(24,3,'128GB',NULL,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(25,3,'256GB',NULL,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(26,3,'512GB',NULL,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(27,3,'1TB',NULL,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(28,4,'4GB',NULL,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(29,4,'6GB',NULL,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(30,4,'8GB',NULL,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(31,4,'12GB',NULL,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(32,4,'16GB',NULL,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(33,5,'Single Unit (1 Pack)',NULL,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(34,5,'Pack of 2',NULL,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(35,5,'Pack of 3',NULL,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(36,5,'Pack of 4',NULL,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(37,5,'Family Pack (5+)',NULL,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(38,6,'Classic / Natural',NULL,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(39,6,'Rich Chocolate',NULL,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(40,6,'French Vanilla',NULL,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(41,6,'Wild Strawberry',NULL,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(42,6,'Royal Elaichi',NULL,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(43,6,'Alphonso Mango',NULL,'2026-11-25 15:08:41','2026-11-25 15:08:41');
/*!40000 ALTER TABLE `product_attribute_values` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_attributes`
--

DROP TABLE IF EXISTS `product_attributes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `product_attributes` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `product_attributes_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_attributes`
--

LOCK TABLES `product_attributes` WRITE;
/*!40000 ALTER TABLE `product_attributes` DISABLE KEYS */;
INSERT INTO `product_attributes` VALUES (1,'Size / Weight','size','2026-11-25 15:08:41','2026-11-25 15:08:41'),(2,'Color','color','2026-11-25 15:08:41','2026-11-25 15:08:41'),(3,'Storage Capacity','storage','2026-11-25 15:08:41','2026-11-25 15:08:41'),(4,'System RAM','ram','2026-11-25 15:08:41','2026-11-25 15:08:41'),(5,'Pack Size','pack','2026-11-25 15:08:41','2026-11-25 15:08:41'),(6,'Flavour','flavour','2026-11-25 15:08:41','2026-11-25 15:08:41');
/*!40000 ALTER TABLE `product_attributes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_media`
--

DROP TABLE IF EXISTS `product_media`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `product_media` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint(20) unsigned NOT NULL,
  `variant_id` bigint(20) unsigned DEFAULT NULL,
  `type` varchar(20) NOT NULL DEFAULT 'image',
  `path` varchar(255) NOT NULL,
  `sort_order` smallint(5) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `product_media_product_id_sort_order_index` (`product_id`,`sort_order`),
  KEY `product_media_variant_id_sort_order_index` (`variant_id`,`sort_order`),
  KEY `product_media_sort_order_index` (`sort_order`),
  CONSTRAINT `product_media_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `product_media_variant_id_foreign` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=43 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_media`
--

LOCK TABLES `product_media` WRITE;
/*!40000 ALTER TABLE `product_media` DISABLE KEYS */;
INSERT INTO `product_media` VALUES (1,1,1,'image','products/demo-item-1.jpg',1,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(2,2,2,'image','products/demo-item-2.jpg',1,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(3,3,3,'image','products/demo-item-3.jpg',1,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(4,4,4,'image','products/demo-item-4.jpg',1,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(5,5,5,'image','products/demo-item-5.jpg',1,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(6,6,6,'image','products/demo-item-6.jpg',1,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(7,7,7,'image','products/demo-item-7.jpg',1,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(8,8,8,'image','products/demo-item-8.jpg',1,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(9,9,9,'image','products/demo-item-1.jpg',1,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(10,10,10,'image','products/demo-item-2.jpg',1,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(11,11,11,'image','products/demo-item-3.jpg',1,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(12,12,12,'image','products/demo-item-4.jpg',1,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(13,13,13,'image','products/demo-item-5.jpg',1,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(14,14,14,'image','products/demo-item-6.jpg',1,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(15,15,15,'image','products/demo-item-7.jpg',1,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(16,16,16,'image','products/demo-item-8.jpg',1,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(17,17,17,'image','products/demo-item-1.jpg',1,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(18,18,18,'image','products/demo-item-2.jpg',1,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(19,19,19,'image','products/demo-item-3.jpg',1,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(20,20,20,'image','products/demo-item-4.jpg',1,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(21,21,21,'image','products/demo-item-5.jpg',1,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(22,22,22,'image','products/demo-item-6.jpg',1,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(23,23,23,'image','products/demo-item-7.jpg',1,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(24,24,24,'image','products/demo-item-8.jpg',1,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(25,25,25,'image','products/demo-item-1.jpg',1,'2026-11-25 15:08:43','2026-11-25 15:08:43'),(26,26,26,'image','products/demo-item-2.jpg',1,'2026-11-25 15:08:43','2026-11-25 15:08:43'),(27,27,27,'image','products/demo-item-3.jpg',1,'2026-11-25 15:08:43','2026-11-25 15:08:43'),(28,28,28,'image','products/demo-item-4.jpg',1,'2026-11-25 15:08:43','2026-11-25 15:08:43'),(29,29,29,'image','products/demo-item-5.jpg',1,'2026-11-25 15:08:43','2026-11-25 15:08:43'),(30,30,30,'image','products/demo-item-6.jpg',1,'2026-11-25 15:08:43','2026-11-25 15:08:43'),(31,31,31,'image','products/demo-item-7.jpg',1,'2026-11-25 15:08:43','2026-11-25 15:08:43'),(32,32,32,'image','products/demo-item-8.jpg',1,'2026-11-25 15:08:43','2026-11-25 15:08:43'),(33,33,33,'image','products/demo-item-1.jpg',1,'2026-11-25 15:08:43','2026-11-25 15:08:43'),(34,34,34,'image','products/demo-item-2.jpg',1,'2026-11-25 15:08:43','2026-11-25 15:08:43'),(35,35,35,'image','products/demo-item-3.jpg',1,'2026-11-25 15:08:43','2026-11-25 15:08:43'),(36,36,36,'image','products/demo-item-4.jpg',1,'2026-11-25 15:08:43','2026-11-25 15:08:43'),(37,37,37,'image','products/demo-item-5.jpg',1,'2026-11-25 15:08:43','2026-11-25 15:08:43'),(38,38,38,'image','products/demo-item-6.jpg',1,'2026-11-25 15:08:43','2026-11-25 15:08:43'),(39,39,39,'image','products/demo-item-7.jpg',1,'2026-11-25 15:08:43','2026-11-25 15:08:43'),(40,40,40,'image','products/demo-item-8.jpg',1,'2026-11-25 15:08:43','2026-11-25 15:08:43'),(41,41,NULL,'image','products/images/prod-41-1795631150-0QZEyu.jpeg',1,'2026-11-25 18:25:50','2026-11-25 18:25:50'),(42,41,NULL,'image','products/images/prod-41-1795631150-xnz5Lo.jpeg',2,'2026-11-25 18:25:50','2026-11-25 18:25:50');
/*!40000 ALTER TABLE `product_media` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_questions`
--

DROP TABLE IF EXISTS `product_questions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `product_questions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `question` text NOT NULL,
  `is_approved` tinyint(1) NOT NULL DEFAULT 1,
  `upvotes` int(10) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `product_questions_user_id_foreign` (`user_id`),
  KEY `product_questions_product_id_is_approved_index` (`product_id`,`is_approved`),
  KEY `product_questions_is_approved_index` (`is_approved`),
  CONSTRAINT `product_questions_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `product_questions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_questions`
--

LOCK TABLES `product_questions` WRITE;
/*!40000 ALTER TABLE `product_questions` DISABLE KEYS */;
/*!40000 ALTER TABLE `product_questions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_specifications`
--

DROP TABLE IF EXISTS `product_specifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `product_specifications` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint(20) unsigned NOT NULL,
  `group` varchar(100) NOT NULL DEFAULT 'General',
  `key` varchar(100) NOT NULL,
  `value` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `product_specifications_product_id_group_index` (`product_id`,`group`),
  KEY `product_specifications_group_index` (`group`),
  KEY `product_specifications_key_index` (`key`),
  CONSTRAINT `product_specifications_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_specifications`
--

LOCK TABLES `product_specifications` WRITE;
/*!40000 ALTER TABLE `product_specifications` DISABLE KEYS */;
INSERT INTO `product_specifications` VALUES (1,1,'General','Brand','Samsung','2026-11-25 15:08:42','2026-11-25 15:08:42'),(2,2,'General','Brand','Amul','2026-11-25 15:08:42','2026-11-25 15:08:42'),(3,3,'General','Brand','Amul','2026-11-25 15:08:42','2026-11-25 15:08:42'),(4,4,'General','Brand','Samsung','2026-11-25 15:08:42','2026-11-25 15:08:42'),(5,5,'General','Brand','Amul','2026-11-25 15:08:42','2026-11-25 15:08:42'),(6,6,'General','Brand','Amul','2026-11-25 15:08:42','2026-11-25 15:08:42'),(7,7,'General','Brand','Amul','2026-11-25 15:08:42','2026-11-25 15:08:42'),(8,8,'General','Brand','Amul','2026-11-25 15:08:42','2026-11-25 15:08:42'),(9,9,'General','Brand','Samsung','2026-11-25 15:08:42','2026-11-25 15:08:42'),(10,10,'General','Brand','Amul','2026-11-25 15:08:42','2026-11-25 15:08:42'),(11,11,'General','Brand','Amul','2026-11-25 15:08:42','2026-11-25 15:08:42'),(12,12,'General','Brand','Amul','2026-11-25 15:08:42','2026-11-25 15:08:42'),(13,13,'General','Brand','Amul','2026-11-25 15:08:42','2026-11-25 15:08:42'),(14,14,'General','Brand','Boat','2026-11-25 15:08:42','2026-11-25 15:08:42'),(15,15,'General','Brand','Boat','2026-11-25 15:08:42','2026-11-25 15:08:42'),(16,16,'General','Brand','Boat','2026-11-25 15:08:42','2026-11-25 15:08:42'),(17,17,'General','Brand','Noise','2026-11-25 15:08:42','2026-11-25 15:08:42'),(18,18,'General','Brand','Noise','2026-11-25 15:08:42','2026-11-25 15:08:42'),(19,19,'General','Brand','OnePlus','2026-11-25 15:08:42','2026-11-25 15:08:42'),(20,20,'General','Brand','OnePlus','2026-11-25 15:08:42','2026-11-25 15:08:42'),(21,21,'General','Brand','Samsung','2026-11-25 15:08:42','2026-11-25 15:08:42'),(22,22,'General','Brand','Samsung','2026-11-25 15:08:42','2026-11-25 15:08:42'),(23,23,'General','Brand','Amul','2026-11-25 15:08:42','2026-11-25 15:08:42'),(24,24,'General','Brand','Samsung','2026-11-25 15:08:42','2026-11-25 15:08:42'),(25,25,'General','Brand','Amul','2026-11-25 15:08:43','2026-11-25 15:08:43'),(26,26,'General','Brand','Amul','2026-11-25 15:08:43','2026-11-25 15:08:43'),(27,27,'General','Brand','Amul','2026-11-25 15:08:43','2026-11-25 15:08:43'),(28,28,'General','Brand','Amul','2026-11-25 15:08:43','2026-11-25 15:08:43'),(29,29,'General','Brand','Amul','2026-11-25 15:08:43','2026-11-25 15:08:43'),(30,30,'General','Brand','Amul','2026-11-25 15:08:43','2026-11-25 15:08:43'),(31,31,'General','Brand','Boat','2026-11-25 15:08:43','2026-11-25 15:08:43'),(32,32,'General','Brand','Samsung','2026-11-25 15:08:43','2026-11-25 15:08:43'),(33,33,'General','Brand','Amul','2026-11-25 15:08:43','2026-11-25 15:08:43'),(34,34,'General','Brand','Amul','2026-11-25 15:08:43','2026-11-25 15:08:43'),(35,35,'General','Brand','Samsung','2026-11-25 15:08:43','2026-11-25 15:08:43'),(36,36,'General','Brand','Amul','2026-11-25 15:08:43','2026-11-25 15:08:43'),(37,37,'General','Brand','Amul','2026-11-25 15:08:43','2026-11-25 15:08:43'),(38,38,'General','Brand','Boat','2026-11-25 15:08:43','2026-11-25 15:08:43'),(39,39,'General','Brand','Amul','2026-11-25 15:08:43','2026-11-25 15:08:43'),(40,40,'General','Brand','Amul','2026-11-25 15:08:43','2026-11-25 15:08:43');
/*!40000 ALTER TABLE `product_specifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_variants`
--

DROP TABLE IF EXISTS `product_variants`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `product_variants` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint(20) unsigned NOT NULL,
  `sku` varchar(255) NOT NULL,
  `barcode` varchar(50) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `attributes` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`attributes`)),
  `mrp` decimal(12,2) NOT NULL,
  `selling_price` decimal(12,2) NOT NULL,
  `cost_price` decimal(12,2) DEFAULT NULL,
  `weight_grams` int(10) unsigned NOT NULL DEFAULT 0,
  `length` decimal(8,2) DEFAULT NULL,
  `width` decimal(8,2) DEFAULT NULL,
  `height` decimal(8,2) DEFAULT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `product_variants_sku_unique` (`sku`),
  KEY `product_variants_product_id_is_active_is_default_index` (`product_id`,`is_active`,`is_default`),
  KEY `product_variants_barcode_index` (`barcode`),
  KEY `product_variants_is_active_index` (`is_active`),
  CONSTRAINT `product_variants_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=42 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_variants`
--

LOCK TABLES `product_variants` WRITE;
/*!40000 ALTER TABLE `product_variants` DISABLE KEYS */;
INSERT INTO `product_variants` VALUES (1,1,'AZ-SKU-0001','8901234567890','Standard Pack','{\"standard\":\"true\"}',31990.00,24490.00,18367.50,500,15.00,10.00,8.00,1,1,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(2,2,'AZ-SKU-0002','8901234567891','Standard Pack','{\"standard\":\"true\"}',32499.00,25990.00,19492.50,500,15.00,10.00,8.00,1,1,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(3,3,'AZ-SKU-0003','8901234567892','Standard Pack','{\"standard\":\"true\"}',18490.00,14990.00,11242.50,500,15.00,10.00,8.00,1,1,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(4,4,'AZ-SKU-0004','8901234567893','Standard Pack','{\"standard\":\"true\"}',45990.00,34990.00,26242.50,500,15.00,10.00,8.00,1,1,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(5,5,'AZ-SKU-0005','8901234567894','Standard Pack','{\"standard\":\"true\"}',62990.00,36490.00,27367.50,500,15.00,10.00,8.00,1,1,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(6,6,'AZ-SKU-0006','8901234567895','Standard Pack','{\"standard\":\"true\"}',67200.00,45490.00,34117.50,500,15.00,10.00,8.00,1,1,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(7,7,'AZ-SKU-0007','8901234567896','Standard Pack','{\"standard\":\"true\"}',75990.00,46990.00,35242.50,500,15.00,10.00,8.00,1,1,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(8,8,'AZ-SKU-0008','8901234567897','Standard Pack','{\"standard\":\"true\"}',99900.00,57990.00,43492.50,500,15.00,10.00,8.00,1,1,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(9,9,'AZ-SKU-0009','8901234567898','Standard Pack','{\"standard\":\"true\"}',44900.00,28990.00,21742.50,500,15.00,10.00,8.00,1,1,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(10,10,'AZ-SKU-0010','8901234567899','Standard Pack','{\"standard\":\"true\"}',21990.00,13990.00,10492.50,500,15.00,10.00,8.00,1,1,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(11,11,'AZ-SKU-0011','8901234567900','Standard Pack','{\"standard\":\"true\"}',68249.00,52990.00,39742.50,500,15.00,10.00,8.00,1,1,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(12,12,'AZ-SKU-0012','8901234567901','Standard Pack','{\"standard\":\"true\"}',48990.00,36990.00,27742.50,500,15.00,10.00,8.00,1,1,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(13,13,'AZ-SKU-0013','8901234567902','Standard Pack','{\"standard\":\"true\"}',99900.00,84990.00,63742.50,500,15.00,10.00,8.00,1,1,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(14,14,'AZ-SKU-0014','8901234567903','Standard Pack','{\"standard\":\"true\"}',4490.00,1299.00,974.25,500,15.00,10.00,8.00,1,1,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(15,15,'AZ-SKU-0015','8901234567904','Standard Pack','{\"standard\":\"true\"}',3990.00,1499.00,1124.25,500,15.00,10.00,8.00,1,1,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(16,16,'AZ-SKU-0016','8901234567905','Standard Pack','{\"standard\":\"true\"}',2490.00,999.00,749.25,500,15.00,10.00,8.00,1,1,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(17,17,'AZ-SKU-0017','8901234567906','Standard Pack','{\"standard\":\"true\"}',3999.00,1499.00,1124.25,500,15.00,10.00,8.00,1,1,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(18,18,'AZ-SKU-0018','8901234567907','Standard Pack','{\"standard\":\"true\"}',3499.00,1199.00,899.25,500,15.00,10.00,8.00,1,1,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(19,19,'AZ-SKU-0019','8901234567908','Standard Pack','{\"standard\":\"true\"}',20999.00,19999.00,14999.25,500,15.00,10.00,8.00,1,1,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(20,20,'AZ-SKU-0020','8901234567909','Standard Pack','{\"standard\":\"true\"}',45999.00,42999.00,32249.25,500,15.00,10.00,8.00,1,1,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(21,21,'AZ-SKU-0021','8901234567910','Standard Pack','{\"standard\":\"true\"}',16999.00,13499.00,10124.25,500,15.00,10.00,8.00,1,1,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(22,22,'AZ-SKU-0022','8901234567911','Standard Pack','{\"standard\":\"true\"}',1699.00,1199.00,899.25,500,15.00,10.00,8.00,1,1,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(23,23,'AZ-SKU-0023','8901234567912','Standard Pack','{\"standard\":\"true\"}',79900.00,69990.00,52492.50,500,15.00,10.00,8.00,1,1,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(24,24,'AZ-SKU-0024','8901234567913','Standard Pack','{\"standard\":\"true\"}',79999.00,64990.00,48742.50,500,15.00,10.00,8.00,1,1,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(25,25,'AZ-SKU-0025','8901234567914','Standard Pack','{\"standard\":\"true\"}',29990.00,22990.00,17242.50,500,15.00,10.00,8.00,1,1,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(26,26,'AZ-SKU-0026','8901234567915','Standard Pack','{\"standard\":\"true\"}',38990.00,28990.00,21742.50,500,15.00,10.00,8.00,1,1,'2026-11-25 15:08:43','2026-11-25 15:08:43',NULL),(27,27,'AZ-SKU-0027','8901234567916','Standard Pack','{\"standard\":\"true\"}',11995.00,7499.00,5624.25,500,15.00,10.00,8.00,1,1,'2026-11-25 15:08:43','2026-11-25 15:08:43',NULL),(28,28,'AZ-SKU-0028','8901234567917','Standard Pack','{\"standard\":\"true\"}',24499.00,16490.00,12367.50,500,15.00,10.00,8.00,1,1,'2026-11-25 15:08:43','2026-11-25 15:08:43',NULL),(29,29,'AZ-SKU-0029','8901234567918','Standard Pack','{\"standard\":\"true\"}',2995.00,2195.00,1646.25,500,15.00,10.00,8.00,1,1,'2026-11-25 15:08:43','2026-11-25 15:08:43',NULL),(30,30,'AZ-SKU-0030','8901234567919','Standard Pack','{\"standard\":\"true\"}',2100.00,1199.00,899.25,500,15.00,10.00,8.00,1,1,'2026-11-25 15:08:43','2026-11-25 15:08:43',NULL),(31,31,'AZ-SKU-0031','8901234567920','Standard Pack','{\"standard\":\"true\"}',3499.00,2299.00,1724.25,500,15.00,10.00,8.00,1,1,'2026-11-25 15:08:43','2026-11-25 15:08:43',NULL),(32,32,'AZ-SKU-0032','8901234567921','Standard Pack','{\"standard\":\"true\"}',12999.00,7499.00,5624.25,500,15.00,10.00,8.00,1,1,'2026-11-25 15:08:43','2026-11-25 15:08:43',NULL),(33,33,'AZ-SKU-0033','8901234567922','Standard Pack','{\"standard\":\"true\"}',20500.00,15490.00,11617.50,500,15.00,10.00,8.00,1,1,'2026-11-25 15:08:43','2026-11-25 15:08:43',NULL),(34,34,'AZ-SKU-0034','8901234567923','Standard Pack','{\"standard\":\"true\"}',10250.00,6199.00,4649.25,500,15.00,10.00,8.00,1,1,'2026-11-25 15:08:43','2026-11-25 15:08:43',NULL),(35,35,'AZ-SKU-0035','8901234567924','Standard Pack','{\"standard\":\"true\"}',45990.00,33990.00,25492.50,500,15.00,10.00,8.00,1,1,'2026-11-25 15:08:43','2026-11-25 15:08:43',NULL),(36,36,'AZ-SKU-0036','8901234567925','Standard Pack','{\"standard\":\"true\"}',26990.00,18990.00,14242.50,500,15.00,10.00,8.00,1,1,'2026-11-25 15:08:43','2026-11-25 15:08:43',NULL),(37,37,'AZ-SKU-0037','8901234567926','Standard Pack','{\"standard\":\"true\"}',4990.00,3299.00,2474.25,500,15.00,10.00,8.00,1,1,'2026-11-25 15:08:43','2026-11-25 15:08:43',NULL),(38,38,'AZ-SKU-0038','8901234567927','Standard Pack','{\"standard\":\"true\"}',6990.00,1499.00,1124.25,500,15.00,10.00,8.00,1,1,'2026-11-25 15:08:43','2026-11-25 15:08:43',NULL),(39,39,'AZ-SKU-0039','8901234567928','Standard Pack','{\"standard\":\"true\"}',19990.00,15990.00,11992.50,500,15.00,10.00,8.00,1,1,'2026-11-25 15:08:43','2026-11-25 15:08:43',NULL),(40,40,'AZ-SKU-0040','8901234567929','Standard Pack','{\"standard\":\"true\"}',20990.00,16490.00,12367.50,500,15.00,10.00,8.00,1,1,'2026-11-25 15:08:43','2026-11-25 15:08:43',NULL),(41,41,'OXM-001','8901234567890','mobile23',NULL,999.00,499.00,250.00,500,15.00,10.00,5.00,1,1,'2026-11-25 18:25:50','2026-11-25 18:25:50',NULL);
/*!40000 ALTER TABLE `product_variants` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `products` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `seller_id` bigint(20) unsigned NOT NULL,
  `brand_id` bigint(20) unsigned DEFAULT NULL,
  `category_id` bigint(20) unsigned NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `short_desc` text DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `status` varchar(32) NOT NULL DEFAULT 'draft',
  `rejection_reason` text DEFAULT NULL,
  `product_type` varchar(32) NOT NULL DEFAULT 'simple',
  `hsn_code` varchar(20) DEFAULT NULL,
  `tax_percent` decimal(5,2) NOT NULL DEFAULT 0.00,
  `return_window_days` smallint(5) unsigned NOT NULL DEFAULT 7,
  `is_returnable` tinyint(1) NOT NULL DEFAULT 1,
  `is_cod_allowed` tinyint(1) NOT NULL DEFAULT 1,
  `is_quick_capable` tinyint(1) NOT NULL DEFAULT 0,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `og_image` varchar(255) DEFAULT NULL,
  `canonical_url` varchar(255) DEFAULT NULL,
  `noindex` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_slug_unique` (`slug`),
  KEY `products_seller_id_status_index` (`seller_id`,`status`),
  KEY `products_category_id_status_index` (`category_id`,`status`),
  KEY `products_brand_id_status_index` (`brand_id`,`status`),
  KEY `products_is_quick_capable_status_index` (`is_quick_capable`,`status`),
  KEY `products_status_index` (`status`),
  KEY `products_is_quick_capable_index` (`is_quick_capable`),
  FULLTEXT KEY `product_fulltext_idx` (`title`,`short_desc`),
  CONSTRAINT `products_brand_id_foreign` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON DELETE SET NULL,
  CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  CONSTRAINT `products_seller_id_foreign` FOREIGN KEY (`seller_id`) REFERENCES `sellers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=42 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,1,8,1,'Samsung 253L 3-Star Inverter Double Door Refrigerator','samsung-253l-3-star-inverter-double-door-refrigerator','High quality authentic product guaranteed with express doorstep dispatch.','Samsung 253L 3-Star Inverter Double Door Refrigerator is carefully sourced and quality certified. Best price and guaranteed authenticity on ALLZONE.','active',NULL,'simple','HSN10000000',18.00,7,1,1,0,'Samsung 253L 3-Star Inverter Double Door Refrigerator | Buy Online at Best Price on ALLZONE','Order Samsung 253L 3-Star Inverter Double Door Refrigerator online with fast delivery on ALLZONE.',NULL,NULL,0,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(2,2,1,1,'LG 242L 3-Star Smart Inverter Frost-Free Double Door Refrigerator','lg-242l-3-star-smart-inverter-frost-free-double-door-refrigerator','High quality authentic product guaranteed with express doorstep dispatch.','LG 242L 3-Star Smart Inverter Frost-Free Double Door Refrigerator is carefully sourced and quality certified. Best price and guaranteed authenticity on ALLZONE.','active',NULL,'simple','HSN10000001',18.00,7,1,1,0,'LG 242L 3-Star Smart Inverter Frost-Free Double Door Refrigerator | Buy Online at Best Price on ALLZONE','Order LG 242L 3-Star Smart Inverter Frost-Free Double Door Refrigerator online with fast delivery on ALLZONE.',NULL,NULL,0,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(3,3,1,1,'Whirlpool 192L 3-Star Direct-Cool Single Door Refrigerator','whirlpool-192l-3-star-direct-cool-single-door-refrigerator','High quality authentic product guaranteed with express doorstep dispatch.','Whirlpool 192L 3-Star Direct-Cool Single Door Refrigerator is carefully sourced and quality certified. Best price and guaranteed authenticity on ALLZONE.','active',NULL,'simple','HSN10000002',18.00,7,1,1,0,'Whirlpool 192L 3-Star Direct-Cool Single Door Refrigerator | Buy Online at Best Price on ALLZONE','Order Whirlpool 192L 3-Star Direct-Cool Single Door Refrigerator online with fast delivery on ALLZONE.',NULL,NULL,0,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(4,4,8,1,'Haier 325L 3-Star Frost Free Bottom Mounted Refrigerator','haier-325l-3-star-frost-free-bottom-mounted-refrigerator','High quality authentic product guaranteed with express doorstep dispatch.','Haier 325L 3-Star Frost Free Bottom Mounted Refrigerator is carefully sourced and quality certified. Best price and guaranteed authenticity on ALLZONE.','active',NULL,'simple','HSN10000003',18.00,7,1,1,0,'Haier 325L 3-Star Frost Free Bottom Mounted Refrigerator | Buy Online at Best Price on ALLZONE','Order Haier 325L 3-Star Frost Free Bottom Mounted Refrigerator online with fast delivery on ALLZONE.',NULL,NULL,0,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(5,5,1,4,'Voltas 1.5 Ton 3 Star Inverter Split AC (Copper Condenser)','voltas-15-ton-3-star-inverter-split-ac-copper-condenser','High quality authentic product guaranteed with express doorstep dispatch.','Voltas 1.5 Ton 3 Star Inverter Split AC (Copper Condenser) is carefully sourced and quality certified. Best price and guaranteed authenticity on ALLZONE.','active',NULL,'simple','HSN10000004',18.00,7,1,1,0,'Voltas 1.5 Ton 3 Star Inverter Split AC (Copper Condenser) | Buy Online at Best Price on ALLZONE','Order Voltas 1.5 Ton 3 Star Inverter Split AC (Copper Condenser) online with fast delivery on ALLZONE.',NULL,NULL,0,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(6,1,1,4,'Daikin 1.5 Ton 5 Star Inverter Split AC with PM 2.5 Filter','daikin-15-ton-5-star-inverter-split-ac-with-pm-25-filter','High quality authentic product guaranteed with express doorstep dispatch.','Daikin 1.5 Ton 5 Star Inverter Split AC with PM 2.5 Filter is carefully sourced and quality certified. Best price and guaranteed authenticity on ALLZONE.','active',NULL,'simple','HSN10000005',18.00,7,1,1,0,'Daikin 1.5 Ton 5 Star Inverter Split AC with PM 2.5 Filter | Buy Online at Best Price on ALLZONE','Order Daikin 1.5 Ton 5 Star Inverter Split AC with PM 2.5 Filter online with fast delivery on ALLZONE.',NULL,NULL,0,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(7,2,1,4,'LG 1.5 Ton 5 Star AI DUAL Inverter Split AC','lg-15-ton-5-star-ai-dual-inverter-split-ac','High quality authentic product guaranteed with express doorstep dispatch.','LG 1.5 Ton 5 Star AI DUAL Inverter Split AC is carefully sourced and quality certified. Best price and guaranteed authenticity on ALLZONE.','active',NULL,'simple','HSN10000006',18.00,7,1,1,0,'LG 1.5 Ton 5 Star AI DUAL Inverter Split AC | Buy Online at Best Price on ALLZONE','Order LG 1.5 Ton 5 Star AI DUAL Inverter Split AC online with fast delivery on ALLZONE.',NULL,NULL,0,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(8,3,1,3,'Sony Bravia 139 cm (55 inches) 4K Ultra HD Smart LED Google TV','sony-bravia-139-cm-55-inches-4k-ultra-hd-smart-led-google-tv','High quality authentic product guaranteed with express doorstep dispatch.','Sony Bravia 139 cm (55 inches) 4K Ultra HD Smart LED Google TV is carefully sourced and quality certified. Best price and guaranteed authenticity on ALLZONE.','active',NULL,'simple','HSN10000007',18.00,7,1,1,0,'Sony Bravia 139 cm (55 inches) 4K Ultra HD Smart LED Google TV | Buy Online at Best Price on ALLZONE','Order Sony Bravia 139 cm (55 inches) 4K Ultra HD Smart LED Google TV online with fast delivery on ALLZONE.',NULL,NULL,0,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(9,4,8,3,'Samsung 108 cm (43 inches) Crystal 4K Vivid Pro Ultra HD Smart TV','samsung-108-cm-43-inches-crystal-4k-vivid-pro-ultra-hd-smart-tv','High quality authentic product guaranteed with express doorstep dispatch.','Samsung 108 cm (43 inches) Crystal 4K Vivid Pro Ultra HD Smart TV is carefully sourced and quality certified. Best price and guaranteed authenticity on ALLZONE.','active',NULL,'simple','HSN10000008',18.00,7,1,1,0,'Samsung 108 cm (43 inches) Crystal 4K Vivid Pro Ultra HD Smart TV | Buy Online at Best Price on ALLZONE','Order Samsung 108 cm (43 inches) Crystal 4K Vivid Pro Ultra HD Smart TV online with fast delivery on ALLZONE.',NULL,NULL,0,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(10,5,1,3,'LG 80 cm (32 inches) HD Ready Smart LED TV 32LM563BPTC','lg-80-cm-32-inches-hd-ready-smart-led-tv-32lm563bptc','High quality authentic product guaranteed with express doorstep dispatch.','LG 80 cm (32 inches) HD Ready Smart LED TV 32LM563BPTC is carefully sourced and quality certified. Best price and guaranteed authenticity on ALLZONE.','active',NULL,'simple','HSN10000009',18.00,7,1,1,0,'LG 80 cm (32 inches) HD Ready Smart LED TV 32LM563BPTC | Buy Online at Best Price on ALLZONE','Order LG 80 cm (32 inches) HD Ready Smart LED TV 32LM563BPTC online with fast delivery on ALLZONE.',NULL,NULL,0,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(11,1,1,5,'HP 15s 12th Gen Intel Core i5 15.6-inch FHD Thin & Light Laptop','hp-15s-12th-gen-intel-core-i5-156-inch-fhd-thin-light-laptop','High quality authentic product guaranteed with express doorstep dispatch.','HP 15s 12th Gen Intel Core i5 15.6-inch FHD Thin & Light Laptop is carefully sourced and quality certified. Best price and guaranteed authenticity on ALLZONE.','active',NULL,'simple','HSN10000010',18.00,7,1,1,0,'HP 15s 12th Gen Intel Core i5 15.6-inch FHD Thin & Light Laptop | Buy Online at Best Price on ALLZONE','Order HP 15s 12th Gen Intel Core i5 15.6-inch FHD Thin & Light Laptop online with fast delivery on ALLZONE.',NULL,NULL,0,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(12,2,1,5,'Dell Inspiron 3520 12th Gen Intel Core i3 15.6\" Laptop','dell-inspiron-3520-12th-gen-intel-core-i3-156-laptop','High quality authentic product guaranteed with express doorstep dispatch.','Dell Inspiron 3520 12th Gen Intel Core i3 15.6\" Laptop is carefully sourced and quality certified. Best price and guaranteed authenticity on ALLZONE.','active',NULL,'simple','HSN10000011',18.00,7,1,1,0,'Dell Inspiron 3520 12th Gen Intel Core i3 15.6\" Laptop | Buy Online at Best Price on ALLZONE','Order Dell Inspiron 3520 12th Gen Intel Core i3 15.6\" Laptop online with fast delivery on ALLZONE.',NULL,NULL,0,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(13,3,1,5,'Apple MacBook Air M2 Chip (13.6-inch, 8GB RAM, 256GB SSD) Midnight','apple-macbook-air-m2-chip-136-inch-8gb-ram-256gb-ssd-midnight','High quality authentic product guaranteed with express doorstep dispatch.','Apple MacBook Air M2 Chip (13.6-inch, 8GB RAM, 256GB SSD) Midnight is carefully sourced and quality certified. Best price and guaranteed authenticity on ALLZONE.','active',NULL,'simple','HSN10000012',18.00,7,1,1,0,'Apple MacBook Air M2 Chip (13.6-inch, 8GB RAM, 256GB SSD) Midnight | Buy Online at Best Price on ALLZONE','Order Apple MacBook Air M2 Chip (13.6-inch, 8GB RAM, 256GB SSD) Midnight online with fast delivery on ALLZONE.',NULL,NULL,0,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(14,4,5,6,'Boat Airdopes 141 Bluetooth Wireless Earbuds 42H Playtime','boat-airdopes-141-bluetooth-wireless-earbuds-42h-playtime','High quality authentic product guaranteed with express doorstep dispatch.','Boat Airdopes 141 Bluetooth Wireless Earbuds 42H Playtime is carefully sourced and quality certified. Best price and guaranteed authenticity on ALLZONE.','active',NULL,'simple','HSN10000013',18.00,7,1,1,1,'Boat Airdopes 141 Bluetooth Wireless Earbuds 42H Playtime | Buy Online at Best Price on ALLZONE','Order Boat Airdopes 141 Bluetooth Wireless Earbuds 42H Playtime online with fast delivery on ALLZONE.',NULL,NULL,0,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(15,5,5,6,'Boat Rockerz 450 Bluetooth On Ear Headphones with Mic','boat-rockerz-450-bluetooth-on-ear-headphones-with-mic','High quality authentic product guaranteed with express doorstep dispatch.','Boat Rockerz 450 Bluetooth On Ear Headphones with Mic is carefully sourced and quality certified. Best price and guaranteed authenticity on ALLZONE.','active',NULL,'simple','HSN10000014',18.00,7,1,1,1,'Boat Rockerz 450 Bluetooth On Ear Headphones with Mic | Buy Online at Best Price on ALLZONE','Order Boat Rockerz 450 Bluetooth On Ear Headphones with Mic online with fast delivery on ALLZONE.',NULL,NULL,0,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(16,1,5,6,'Boat Stone 180 5W Portable Bluetooth Speaker with IPX7','boat-stone-180-5w-portable-bluetooth-speaker-with-ipx7','High quality authentic product guaranteed with express doorstep dispatch.','Boat Stone 180 5W Portable Bluetooth Speaker with IPX7 is carefully sourced and quality certified. Best price and guaranteed authenticity on ALLZONE.','active',NULL,'simple','HSN10000015',18.00,7,1,1,1,'Boat Stone 180 5W Portable Bluetooth Speaker with IPX7 | Buy Online at Best Price on ALLZONE','Order Boat Stone 180 5W Portable Bluetooth Speaker with IPX7 online with fast delivery on ALLZONE.',NULL,NULL,0,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(17,2,6,8,'Noise ColorFit Pulse Grand Smartwatch 1.69\" HD Display','noise-colorfit-pulse-grand-smartwatch-169-hd-display','High quality authentic product guaranteed with express doorstep dispatch.','Noise ColorFit Pulse Grand Smartwatch 1.69\" HD Display is carefully sourced and quality certified. Best price and guaranteed authenticity on ALLZONE.','active',NULL,'simple','HSN10000016',18.00,7,1,1,1,'Noise ColorFit Pulse Grand Smartwatch 1.69\" HD Display | Buy Online at Best Price on ALLZONE','Order Noise ColorFit Pulse Grand Smartwatch 1.69\" HD Display online with fast delivery on ALLZONE.',NULL,NULL,0,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(18,3,6,6,'Noise Buds VS104 Truly Wireless Earbuds 45h Playtime','noise-buds-vs104-truly-wireless-earbuds-45h-playtime','High quality authentic product guaranteed with express doorstep dispatch.','Noise Buds VS104 Truly Wireless Earbuds 45h Playtime is carefully sourced and quality certified. Best price and guaranteed authenticity on ALLZONE.','active',NULL,'simple','HSN10000017',18.00,7,1,1,1,'Noise Buds VS104 Truly Wireless Earbuds 45h Playtime | Buy Online at Best Price on ALLZONE','Order Noise Buds VS104 Truly Wireless Earbuds 45h Playtime online with fast delivery on ALLZONE.',NULL,NULL,0,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(19,4,7,2,'OnePlus Nord CE 4 Lite 5G (8GB RAM, 128GB Storage) Super Silver','oneplus-nord-ce-4-lite-5g-8gb-ram-128gb-storage-super-silver','High quality authentic product guaranteed with express doorstep dispatch.','OnePlus Nord CE 4 Lite 5G (8GB RAM, 128GB Storage) Super Silver is carefully sourced and quality certified. Best price and guaranteed authenticity on ALLZONE.','active',NULL,'simple','HSN10000018',18.00,7,1,1,1,'OnePlus Nord CE 4 Lite 5G (8GB RAM, 128GB Storage) Super Silver | Buy Online at Best Price on ALLZONE','Order OnePlus Nord CE 4 Lite 5G (8GB RAM, 128GB Storage) Super Silver online with fast delivery on ALLZONE.',NULL,NULL,0,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(20,5,7,2,'OnePlus 12R 5G (16GB RAM, 256GB Storage) Cool Blue','oneplus-12r-5g-16gb-ram-256gb-storage-cool-blue','High quality authentic product guaranteed with express doorstep dispatch.','OnePlus 12R 5G (16GB RAM, 256GB Storage) Cool Blue is carefully sourced and quality certified. Best price and guaranteed authenticity on ALLZONE.','active',NULL,'simple','HSN10000019',18.00,7,1,1,1,'OnePlus 12R 5G (16GB RAM, 256GB Storage) Cool Blue | Buy Online at Best Price on ALLZONE','Order OnePlus 12R 5G (16GB RAM, 256GB Storage) Cool Blue online with fast delivery on ALLZONE.',NULL,NULL,0,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(21,1,8,2,'Samsung Galaxy M15 5G (6GB RAM, 128GB Storage) Celestial Blue','samsung-galaxy-m15-5g-6gb-ram-128gb-storage-celestial-blue','High quality authentic product guaranteed with express doorstep dispatch.','Samsung Galaxy M15 5G (6GB RAM, 128GB Storage) Celestial Blue is carefully sourced and quality certified. Best price and guaranteed authenticity on ALLZONE.','active',NULL,'simple','HSN10000020',18.00,7,1,1,1,'Samsung Galaxy M15 5G (6GB RAM, 128GB Storage) Celestial Blue | Buy Online at Best Price on ALLZONE','Order Samsung Galaxy M15 5G (6GB RAM, 128GB Storage) Celestial Blue online with fast delivery on ALLZONE.',NULL,NULL,0,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(22,2,8,8,'Samsung 25W Fast Type-C Travel Adapter (Without Cable)','samsung-25w-fast-type-c-travel-adapter-without-cable','High quality authentic product guaranteed with express doorstep dispatch.','Samsung 25W Fast Type-C Travel Adapter (Without Cable) is carefully sourced and quality certified. Best price and guaranteed authenticity on ALLZONE.','active',NULL,'simple','HSN10000021',18.00,7,1,1,1,'Samsung 25W Fast Type-C Travel Adapter (Without Cable) | Buy Online at Best Price on ALLZONE','Order Samsung 25W Fast Type-C Travel Adapter (Without Cable) online with fast delivery on ALLZONE.',NULL,NULL,0,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(23,3,1,2,'Apple iPhone 15 (128 GB) - Blue with Dynamic Island','apple-iphone-15-128-gb-blue-with-dynamic-island','High quality authentic product guaranteed with express doorstep dispatch.','Apple iPhone 15 (128 GB) - Blue with Dynamic Island is carefully sourced and quality certified. Best price and guaranteed authenticity on ALLZONE.','active',NULL,'simple','HSN10000022',18.00,7,1,1,1,'Apple iPhone 15 (128 GB) - Blue with Dynamic Island | Buy Online at Best Price on ALLZONE','Order Apple iPhone 15 (128 GB) - Blue with Dynamic Island online with fast delivery on ALLZONE.',NULL,NULL,0,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(24,4,8,2,'Samsung Galaxy S24 5G (8GB RAM, 128GB Storage) Onyx Black','samsung-galaxy-s24-5g-8gb-ram-128gb-storage-onyx-black','High quality authentic product guaranteed with express doorstep dispatch.','Samsung Galaxy S24 5G (8GB RAM, 128GB Storage) Onyx Black is carefully sourced and quality certified. Best price and guaranteed authenticity on ALLZONE.','active',NULL,'simple','HSN10000023',18.00,7,1,1,1,'Samsung Galaxy S24 5G (8GB RAM, 128GB Storage) Onyx Black | Buy Online at Best Price on ALLZONE','Order Samsung Galaxy S24 5G (8GB RAM, 128GB Storage) Onyx Black online with fast delivery on ALLZONE.',NULL,NULL,0,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(25,5,1,6,'Sony WH-1000XM4 Wireless Premium Noise Cancelling Headphones','sony-wh-1000xm4-wireless-premium-noise-cancelling-headphones','High quality authentic product guaranteed with express doorstep dispatch.','Sony WH-1000XM4 Wireless Premium Noise Cancelling Headphones is carefully sourced and quality certified. Best price and guaranteed authenticity on ALLZONE.','active',NULL,'simple','HSN10000024',18.00,7,1,1,1,'Sony WH-1000XM4 Wireless Premium Noise Cancelling Headphones | Buy Online at Best Price on ALLZONE','Order Sony WH-1000XM4 Wireless Premium Noise Cancelling Headphones online with fast delivery on ALLZONE.',NULL,NULL,0,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(26,1,1,7,'IFB 7 Kg 5 Star Front Load Washing Machine with AI Powered Steam','ifb-7-kg-5-star-front-load-washing-machine-with-ai-powered-steam','High quality authentic product guaranteed with express doorstep dispatch.','IFB 7 Kg 5 Star Front Load Washing Machine with AI Powered Steam is carefully sourced and quality certified. Best price and guaranteed authenticity on ALLZONE.','active',NULL,'simple','HSN10000025',18.00,7,1,1,0,'IFB 7 Kg 5 Star Front Load Washing Machine with AI Powered Steam | Buy Online at Best Price on ALLZONE','Order IFB 7 Kg 5 Star Front Load Washing Machine with AI Powered Steam online with fast delivery on ALLZONE.',NULL,NULL,0,'2026-11-25 15:08:43','2026-11-25 15:08:43',NULL),(27,2,1,7,'Philips Digital Air Fryer HD9252/90 with Rapid Air Technology 4.1L','philips-digital-air-fryer-hd925290-with-rapid-air-technology-41l','High quality authentic product guaranteed with express doorstep dispatch.','Philips Digital Air Fryer HD9252/90 with Rapid Air Technology 4.1L is carefully sourced and quality certified. Best price and guaranteed authenticity on ALLZONE.','active',NULL,'simple','HSN10000026',18.00,7,1,1,0,'Philips Digital Air Fryer HD9252/90 with Rapid Air Technology 4.1L | Buy Online at Best Price on ALLZONE','Order Philips Digital Air Fryer HD9252/90 with Rapid Air Technology 4.1L online with fast delivery on ALLZONE.',NULL,NULL,0,'2026-11-25 15:08:43','2026-11-25 15:08:43',NULL),(28,3,1,7,'LG 28L Convection Microwave Oven with Charcoal Heater (Black)','lg-28l-convection-microwave-oven-with-charcoal-heater-black','High quality authentic product guaranteed with express doorstep dispatch.','LG 28L Convection Microwave Oven with Charcoal Heater (Black) is carefully sourced and quality certified. Best price and guaranteed authenticity on ALLZONE.','active',NULL,'simple','HSN10000027',18.00,7,1,1,0,'LG 28L Convection Microwave Oven with Charcoal Heater (Black) | Buy Online at Best Price on ALLZONE','Order LG 28L Convection Microwave Oven with Charcoal Heater (Black) online with fast delivery on ALLZONE.',NULL,NULL,0,'2026-11-25 15:08:43','2026-11-25 15:08:43',NULL),(29,4,1,8,'Logitech MK295 Silent Wireless Keyboard and Mouse Combo','logitech-mk295-silent-wireless-keyboard-and-mouse-combo','High quality authentic product guaranteed with express doorstep dispatch.','Logitech MK295 Silent Wireless Keyboard and Mouse Combo is carefully sourced and quality certified. Best price and guaranteed authenticity on ALLZONE.','active',NULL,'simple','HSN10000028',18.00,7,1,1,1,'Logitech MK295 Silent Wireless Keyboard and Mouse Combo | Buy Online at Best Price on ALLZONE','Order Logitech MK295 Silent Wireless Keyboard and Mouse Combo online with fast delivery on ALLZONE.',NULL,NULL,0,'2026-11-25 15:08:43','2026-11-25 15:08:43',NULL),(30,5,1,8,'SanDisk Ultra Dual Drive Go 128GB USB Type-C Flash Drive','sandisk-ultra-dual-drive-go-128gb-usb-type-c-flash-drive','High quality authentic product guaranteed with express doorstep dispatch.','SanDisk Ultra Dual Drive Go 128GB USB Type-C Flash Drive is carefully sourced and quality certified. Best price and guaranteed authenticity on ALLZONE.','active',NULL,'simple','HSN10000029',18.00,7,1,1,1,'SanDisk Ultra Dual Drive Go 128GB USB Type-C Flash Drive | Buy Online at Best Price on ALLZONE','Order SanDisk Ultra Dual Drive Go 128GB USB Type-C Flash Drive online with fast delivery on ALLZONE.',NULL,NULL,0,'2026-11-25 15:08:43','2026-11-25 15:08:43',NULL),(31,1,5,8,'TP-Link Archer C6 Gigabit Dual Band Wireless AC1200 MU-MIMO Router','tp-link-archer-c6-gigabit-dual-band-wireless-ac1200-mu-mimo-router','High quality authentic product guaranteed with express doorstep dispatch.','TP-Link Archer C6 Gigabit Dual Band Wireless AC1200 MU-MIMO Router is carefully sourced and quality certified. Best price and guaranteed authenticity on ALLZONE.','active',NULL,'simple','HSN10000030',18.00,7,1,1,1,'TP-Link Archer C6 Gigabit Dual Band Wireless AC1200 MU-MIMO Router | Buy Online at Best Price on ALLZONE','Order TP-Link Archer C6 Gigabit Dual Band Wireless AC1200 MU-MIMO Router online with fast delivery on ALLZONE.',NULL,NULL,0,'2026-11-25 15:08:43','2026-11-25 15:08:43',NULL),(32,2,8,8,'Zebronics 24-inch 75Hz Full HD IPS Slim Bezel Gaming Monitor','zebronics-24-inch-75hz-full-hd-ips-slim-bezel-gaming-monitor','High quality authentic product guaranteed with express doorstep dispatch.','Zebronics 24-inch 75Hz Full HD IPS Slim Bezel Gaming Monitor is carefully sourced and quality certified. Best price and guaranteed authenticity on ALLZONE.','active',NULL,'simple','HSN10000031',18.00,7,1,1,1,'Zebronics 24-inch 75Hz Full HD IPS Slim Bezel Gaming Monitor | Buy Online at Best Price on ALLZONE','Order Zebronics 24-inch 75Hz Full HD IPS Slim Bezel Gaming Monitor online with fast delivery on ALLZONE.',NULL,NULL,0,'2026-11-25 15:08:43','2026-11-25 15:08:43',NULL),(33,3,1,7,'Kent Grand Plus RO+UV+UF+TDS Control Water Purifier 9L','kent-grand-plus-rouvuftds-control-water-purifier-9l','High quality authentic product guaranteed with express doorstep dispatch.','Kent Grand Plus RO+UV+UF+TDS Control Water Purifier 9L is carefully sourced and quality certified. Best price and guaranteed authenticity on ALLZONE.','active',NULL,'simple','HSN10000032',18.00,7,1,1,0,'Kent Grand Plus RO+UV+UF+TDS Control Water Purifier 9L | Buy Online at Best Price on ALLZONE','Order Kent Grand Plus RO+UV+UF+TDS Control Water Purifier 9L online with fast delivery on ALLZONE.',NULL,NULL,0,'2026-11-25 15:08:43','2026-11-25 15:08:43',NULL),(34,4,1,7,'Bajaj New Shakti Neo 15L Vertical Storage Water Heater Geyser','bajaj-new-shakti-neo-15l-vertical-storage-water-heater-geyser','High quality authentic product guaranteed with express doorstep dispatch.','Bajaj New Shakti Neo 15L Vertical Storage Water Heater Geyser is carefully sourced and quality certified. Best price and guaranteed authenticity on ALLZONE.','active',NULL,'simple','HSN10000033',18.00,7,1,1,0,'Bajaj New Shakti Neo 15L Vertical Storage Water Heater Geyser | Buy Online at Best Price on ALLZONE','Order Bajaj New Shakti Neo 15L Vertical Storage Water Heater Geyser online with fast delivery on ALLZONE.',NULL,NULL,0,'2026-11-25 15:08:43','2026-11-25 15:08:43',NULL),(35,5,8,7,'Samsung 8.0 kg Fully-Automatic Front Loading Washing Machine','samsung-80-kg-fully-automatic-front-loading-washing-machine','High quality authentic product guaranteed with express doorstep dispatch.','Samsung 8.0 kg Fully-Automatic Front Loading Washing Machine is carefully sourced and quality certified. Best price and guaranteed authenticity on ALLZONE.','active',NULL,'simple','HSN10000034',18.00,7,1,1,0,'Samsung 8.0 kg Fully-Automatic Front Loading Washing Machine | Buy Online at Best Price on ALLZONE','Order Samsung 8.0 kg Fully-Automatic Front Loading Washing Machine online with fast delivery on ALLZONE.',NULL,NULL,0,'2026-11-25 15:08:43','2026-11-25 15:08:43',NULL),(36,1,1,7,'Voltas Beko 8 Place Table Top Dishwasher (Silver)','voltas-beko-8-place-table-top-dishwasher-silver','High quality authentic product guaranteed with express doorstep dispatch.','Voltas Beko 8 Place Table Top Dishwasher (Silver) is carefully sourced and quality certified. Best price and guaranteed authenticity on ALLZONE.','active',NULL,'simple','HSN10000035',18.00,7,1,1,0,'Voltas Beko 8 Place Table Top Dishwasher (Silver) | Buy Online at Best Price on ALLZONE','Order Voltas Beko 8 Place Table Top Dishwasher (Silver) online with fast delivery on ALLZONE.',NULL,NULL,0,'2026-11-25 15:08:43','2026-11-25 15:08:43',NULL),(37,2,1,7,'Havells Glaze 1200mm BLDC Motor Energy Saving Ceiling Fan with Remote','havells-glaze-1200mm-bldc-motor-energy-saving-ceiling-fan-with-remote','High quality authentic product guaranteed with express doorstep dispatch.','Havells Glaze 1200mm BLDC Motor Energy Saving Ceiling Fan with Remote is carefully sourced and quality certified. Best price and guaranteed authenticity on ALLZONE.','active',NULL,'simple','HSN10000036',18.00,7,1,1,0,'Havells Glaze 1200mm BLDC Motor Energy Saving Ceiling Fan with Remote | Buy Online at Best Price on ALLZONE','Order Havells Glaze 1200mm BLDC Motor Energy Saving Ceiling Fan with Remote online with fast delivery on ALLZONE.',NULL,NULL,0,'2026-11-25 15:08:43','2026-11-25 15:08:43',NULL),(38,3,5,8,'Boat Wave Call 2 Smart Watch with 1.83\" HD Display & Bluetooth Calling','boat-wave-call-2-smart-watch-with-183-hd-display-bluetooth-calling','High quality authentic product guaranteed with express doorstep dispatch.','Boat Wave Call 2 Smart Watch with 1.83\" HD Display & Bluetooth Calling is carefully sourced and quality certified. Best price and guaranteed authenticity on ALLZONE.','active',NULL,'simple','HSN10000037',18.00,7,1,1,1,'Boat Wave Call 2 Smart Watch with 1.83\" HD Display & Bluetooth Calling | Buy Online at Best Price on ALLZONE','Order Boat Wave Call 2 Smart Watch with 1.83\" HD Display & Bluetooth Calling online with fast delivery on ALLZONE.',NULL,NULL,0,'2026-11-25 15:08:43','2026-11-25 15:08:43',NULL),(39,4,1,6,'Sony HT-S20R Real 5.1ch Dolby Digital Soundbar with Subwoofer 400W','sony-ht-s20r-real-51ch-dolby-digital-soundbar-with-subwoofer-400w','High quality authentic product guaranteed with express doorstep dispatch.','Sony HT-S20R Real 5.1ch Dolby Digital Soundbar with Subwoofer 400W is carefully sourced and quality certified. Best price and guaranteed authenticity on ALLZONE.','active',NULL,'simple','HSN10000038',18.00,7,1,1,1,'Sony HT-S20R Real 5.1ch Dolby Digital Soundbar with Subwoofer 400W | Buy Online at Best Price on ALLZONE','Order Sony HT-S20R Real 5.1ch Dolby Digital Soundbar with Subwoofer 400W online with fast delivery on ALLZONE.',NULL,NULL,0,'2026-11-25 15:08:43','2026-11-25 15:08:43',NULL),(40,5,1,1,'LG 190L 4-Star Smart Inverter Direct-Cool Single Door Refrigerator','lg-190l-4-star-smart-inverter-direct-cool-single-door-refrigerator','High quality authentic product guaranteed with express doorstep dispatch.','LG 190L 4-Star Smart Inverter Direct-Cool Single Door Refrigerator is carefully sourced and quality certified. Best price and guaranteed authenticity on ALLZONE.','active',NULL,'simple','HSN10000039',18.00,7,1,1,0,'LG 190L 4-Star Smart Inverter Direct-Cool Single Door Refrigerator | Buy Online at Best Price on ALLZONE','Order LG 190L 4-Star Smart Inverter Direct-Cool Single Door Refrigerator online with fast delivery on ALLZONE.',NULL,NULL,0,'2026-11-25 15:08:43','2026-11-25 15:08:43',NULL),(41,1,4,2,'mobile23','mobile23','high value item in up','detailed and decription of this product that are not require','draft',NULL,'simple','950300',18.00,7,1,1,1,NULL,NULL,NULL,NULL,0,'2026-11-25 18:25:50','2026-11-25 18:25:50',NULL);
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `redirect_rules`
--

DROP TABLE IF EXISTS `redirect_rules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `redirect_rules` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `source_path` varchar(255) NOT NULL,
  `target_path` varchar(255) NOT NULL,
  `status_code` smallint(5) unsigned NOT NULL DEFAULT 301,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `hit_count` bigint(20) unsigned NOT NULL DEFAULT 0,
  `last_accessed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `redirect_rules_source_path_unique` (`source_path`),
  KEY `redirect_rules_is_active_index` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `redirect_rules`
--

LOCK TABLES `redirect_rules` WRITE;
/*!40000 ALTER TABLE `redirect_rules` DISABLE KEYS */;
/*!40000 ALTER TABLE `redirect_rules` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `refunds`
--

DROP TABLE IF EXISTS `refunds`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `refunds` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `payment_id` bigint(20) unsigned NOT NULL,
  `fulfilment_order_id` bigint(20) unsigned DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `status` varchar(32) NOT NULL DEFAULT 'pending',
  `gateway_refund_id` varchar(255) DEFAULT NULL,
  `raw_response` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`raw_response`)),
  `processed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `refunds_payment_id_foreign` (`payment_id`),
  KEY `refunds_fulfilment_order_id_foreign` (`fulfilment_order_id`),
  KEY `refunds_status_index` (`status`),
  KEY `refunds_gateway_refund_id_index` (`gateway_refund_id`),
  CONSTRAINT `refunds_fulfilment_order_id_foreign` FOREIGN KEY (`fulfilment_order_id`) REFERENCES `fulfilment_orders` (`id`) ON DELETE SET NULL,
  CONSTRAINT `refunds_payment_id_foreign` FOREIGN KEY (`payment_id`) REFERENCES `payments` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `refunds`
--

LOCK TABLES `refunds` WRITE;
/*!40000 ALTER TABLE `refunds` DISABLE KEYS */;
/*!40000 ALTER TABLE `refunds` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `returns`
--

DROP TABLE IF EXISTS `returns`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `returns` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `return_number` varchar(255) NOT NULL,
  `type` varchar(20) NOT NULL DEFAULT 'return',
  `order_item_id` bigint(20) unsigned NOT NULL,
  `reason` varchar(255) NOT NULL,
  `customer_notes` text DEFAULT NULL,
  `photos` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`photos`)),
  `status` varchar(32) NOT NULL DEFAULT 'requested',
  `pickup_shipment_id` bigint(20) unsigned DEFAULT NULL,
  `pickup_waybill` varchar(100) DEFAULT NULL,
  `qc_status` varchar(32) NOT NULL DEFAULT 'pending',
  `qc_notes` text DEFAULT NULL,
  `is_resellable` tinyint(1) NOT NULL DEFAULT 1,
  `refund_id` bigint(20) unsigned DEFAULT NULL,
  `refund_mode` varchar(20) NOT NULL DEFAULT 'gateway',
  `refund_amount` decimal(10,2) DEFAULT NULL,
  `rejection_reason` text DEFAULT NULL,
  `seller_notes` text DEFAULT NULL,
  `admin_notes` text DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `picked_up_at` timestamp NULL DEFAULT NULL,
  `received_at` timestamp NULL DEFAULT NULL,
  `qc_completed_at` timestamp NULL DEFAULT NULL,
  `refunded_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `returns_return_number_unique` (`return_number`),
  KEY `returns_pickup_shipment_id_foreign` (`pickup_shipment_id`),
  KEY `returns_refund_id_foreign` (`refund_id`),
  KEY `returns_order_item_id_status_index` (`order_item_id`,`status`),
  KEY `returns_type_index` (`type`),
  KEY `returns_status_index` (`status`),
  KEY `returns_qc_status_index` (`qc_status`),
  CONSTRAINT `returns_order_item_id_foreign` FOREIGN KEY (`order_item_id`) REFERENCES `order_items` (`id`) ON DELETE CASCADE,
  CONSTRAINT `returns_pickup_shipment_id_foreign` FOREIGN KEY (`pickup_shipment_id`) REFERENCES `shipments` (`id`) ON DELETE SET NULL,
  CONSTRAINT `returns_refund_id_foreign` FOREIGN KEY (`refund_id`) REFERENCES `refunds` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `returns`
--

LOCK TABLES `returns` WRITE;
/*!40000 ALTER TABLE `returns` DISABLE KEYS */;
/*!40000 ALTER TABLE `returns` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reviews`
--

DROP TABLE IF EXISTS `reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `reviews` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `rating` tinyint(3) unsigned NOT NULL DEFAULT 5,
  `title` varchar(255) DEFAULT NULL,
  `body` text DEFAULT NULL,
  `media` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`media`)),
  `is_verified_purchase` tinyint(1) NOT NULL DEFAULT 0,
  `status` varchar(32) NOT NULL DEFAULT 'approved',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `reviews_user_id_foreign` (`user_id`),
  KEY `reviews_product_id_status_rating_index` (`product_id`,`status`,`rating`),
  KEY `reviews_status_index` (`status`),
  CONSTRAINT `reviews_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reviews`
--

LOCK TABLES `reviews` WRITE;
/*!40000 ALTER TABLE `reviews` DISABLE KEYS */;
INSERT INTO `reviews` VALUES (1,1,7,5,'Excellent quality and super fast delivery!','Received the exact genuine product within 30 minutes from the nearby store. Highly recommended!',NULL,1,'approved','2026-11-25 15:08:51','2026-11-25 15:08:51'),(2,2,7,5,'Excellent quality and super fast delivery!','Received the exact genuine product within 30 minutes from the nearby store. Highly recommended!',NULL,1,'approved','2026-11-25 15:08:51','2026-11-25 15:08:51'),(3,3,7,5,'Excellent quality and super fast delivery!','Received the exact genuine product within 30 minutes from the nearby store. Highly recommended!',NULL,1,'approved','2026-11-25 15:08:51','2026-11-25 15:08:51'),(4,4,7,5,'Excellent quality and super fast delivery!','Received the exact genuine product within 30 minutes from the nearby store. Highly recommended!',NULL,1,'approved','2026-11-25 15:08:51','2026-11-25 15:08:51'),(5,5,7,5,'Excellent quality and super fast delivery!','Received the exact genuine product within 30 minutes from the nearby store. Highly recommended!',NULL,1,'approved','2026-11-25 15:08:51','2026-11-25 15:08:51'),(6,6,7,5,'Excellent quality and super fast delivery!','Received the exact genuine product within 30 minutes from the nearby store. Highly recommended!',NULL,1,'approved','2026-11-25 15:08:51','2026-11-25 15:08:51'),(7,7,7,5,'Excellent quality and super fast delivery!','Received the exact genuine product within 30 minutes from the nearby store. Highly recommended!',NULL,1,'approved','2026-11-25 15:08:51','2026-11-25 15:08:51'),(8,8,7,5,'Excellent quality and super fast delivery!','Received the exact genuine product within 30 minutes from the nearby store. Highly recommended!',NULL,1,'approved','2026-11-25 15:08:51','2026-11-25 15:08:51'),(9,9,7,5,'Excellent quality and super fast delivery!','Received the exact genuine product within 30 minutes from the nearby store. Highly recommended!',NULL,1,'approved','2026-11-25 15:08:51','2026-11-25 15:08:51'),(10,10,7,5,'Excellent quality and super fast delivery!','Received the exact genuine product within 30 minutes from the nearby store. Highly recommended!',NULL,1,'approved','2026-11-25 15:08:51','2026-11-25 15:08:51');
/*!40000 ALTER TABLE `reviews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `role_has_permissions`
--

DROP TABLE IF EXISTS `role_has_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) unsigned NOT NULL,
  `role_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `role_has_permissions_role_id_foreign` (`role_id`),
  CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `role_has_permissions`
--

LOCK TABLES `role_has_permissions` WRITE;
/*!40000 ALTER TABLE `role_has_permissions` DISABLE KEYS */;
INSERT INTO `role_has_permissions` VALUES (1,1),(1,2),(2,1),(3,1),(3,2),(4,1),(4,2),(5,1),(5,2),(6,1),(6,2),(7,1),(8,1),(9,1),(9,2),(10,1),(10,2),(11,1),(11,2),(12,1),(13,1),(13,2),(13,4),(13,5),(14,1),(15,1),(15,4),(15,5),(16,1),(16,2),(17,1),(17,2),(18,1),(18,2),(19,1),(19,2),(19,4),(19,5),(19,6),(20,1),(20,2),(20,4),(20,5),(21,1),(21,2),(21,4),(21,5),(22,1),(22,2),(22,4),(23,1),(23,2),(24,1),(24,2),(24,4),(24,5),(24,6),(25,1),(25,4),(25,5),(25,6),(26,1),(26,6),(27,1),(27,2),(27,3),(27,4),(27,5),(27,9),(27,10),(28,1),(28,10),(29,1),(29,2),(29,3),(30,1),(30,10),(31,1),(31,2),(31,4),(31,5),(31,7),(32,1),(32,4),(32,5),(32,7),(33,1),(33,4),(33,5),(33,7),(34,1),(34,4),(34,5),(35,1),(35,2),(35,8),(36,1),(36,2),(37,1),(38,1),(38,8),(39,1),(39,2),(39,3),(40,1),(40,2),(40,3),(41,1),(41,2),(42,1),(42,2),(42,4),(43,1),(43,2),(44,1),(44,2),(44,4),(45,1),(45,2),(46,1),(46,2),(46,3),(47,1),(47,2),(47,3),(47,4),(47,9),(47,10),(48,1),(48,2),(48,3),(48,4),(48,9),(48,10),(49,1),(49,2),(49,3);
/*!40000 ALTER TABLE `role_has_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `roles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'super_admin','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(2,'admin','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(3,'support_admin','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(4,'seller_owner','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(5,'store_manager','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(6,'inventory_staff','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(7,'packing_staff','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(8,'delivery_staff','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(9,'support_staff','web','2026-11-25 15:08:40','2026-11-25 15:08:40'),(10,'customer','web','2026-11-25 15:08:40','2026-11-25 15:08:40');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rto_cases`
--

DROP TABLE IF EXISTS `rto_cases`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rto_cases` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `shipment_id` bigint(20) unsigned NOT NULL,
  `reason` varchar(255) NOT NULL,
  `status` varchar(32) NOT NULL DEFAULT 'initiated',
  `initiated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `delivered_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `rto_cases_shipment_id_status_index` (`shipment_id`,`status`),
  KEY `rto_cases_status_index` (`status`),
  CONSTRAINT `rto_cases_shipment_id_foreign` FOREIGN KEY (`shipment_id`) REFERENCES `shipments` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rto_cases`
--

LOCK TABLES `rto_cases` WRITE;
/*!40000 ALTER TABLE `rto_cases` DISABLE KEYS */;
/*!40000 ALTER TABLE `rto_cases` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `seller_bank_accounts`
--

DROP TABLE IF EXISTS `seller_bank_accounts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `seller_bank_accounts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `seller_id` bigint(20) unsigned NOT NULL,
  `account_holder` varchar(255) NOT NULL,
  `account_no` text NOT NULL,
  `ifsc` varchar(20) NOT NULL,
  `bank_name` varchar(100) NOT NULL,
  `branch_name` varchar(100) DEFAULT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT 1,
  `verified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `seller_bank_accounts_seller_id_is_primary_index` (`seller_id`,`is_primary`),
  KEY `seller_bank_accounts_ifsc_index` (`ifsc`),
  CONSTRAINT `seller_bank_accounts_seller_id_foreign` FOREIGN KEY (`seller_id`) REFERENCES `sellers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `seller_bank_accounts`
--

LOCK TABLES `seller_bank_accounts` WRITE;
/*!40000 ALTER TABLE `seller_bank_accounts` DISABLE KEYS */;
INSERT INTO `seller_bank_accounts` VALUES (1,1,'Bengaluru Electronics Hub','eyJpdiI6IjZ3UHhab2VWc3Z4ZXNHSTRHRGlIbkE9PSIsInZhbHVlIjoiRXJoZjhySkR4NkEzU0hxck83VGk3dz09IiwibWFjIjoiZmMxNDUxMGI5ZDkwYjA2ZDZlOTYxMGYzNWM0MTA2YmZlNGZjNTVkYzIxYjQ0YTg3NWYzMDAzOTE3Y2MzMGZjOSIsInRhZyI6IiJ9','HDFC0001234','HDFC Bank Ltd',NULL,1,'2026-05-25 15:08:41','2026-11-25 15:08:41','2026-11-25 15:08:41'),(2,2,'Karnataka Digital & Home Appliances','eyJpdiI6Ik0zV1k2ajhERlVGSW1tbXdUNEI4YlE9PSIsInZhbHVlIjoiN0EydldqRFBZWUpUak1wR21kY2lMdz09IiwibWFjIjoiMzczYWI4NmNhMWM4MzI0Mjg3NmIyNmU3MTNkZjkxZmE2YjhlYmNmNDY0Njk5NTA1MzZmZmFmZWZhOTc2ZWRjYiIsInRhZyI6IiJ9','HDFC0001234','HDFC Bank Ltd',NULL,1,'2026-05-25 15:08:41','2026-11-25 15:08:41','2026-11-25 15:08:41'),(3,3,'TechZone Electronics Hub','eyJpdiI6ImppRlhpaG1CUmwrZkYybjdaVHQzeEE9PSIsInZhbHVlIjoiTkRoeFRzSHZsVlkveXl2eVBHeG9MZz09IiwibWFjIjoiNGU5YTg2YjEyYmY0NDZlZTZhMjNiNmQ0MDgyZDhiNDMzY2RhM2JhZTFkMzI4ZWU5MDJhODE0ZDFlZTBhYmUyNiIsInRhZyI6IiJ9','HDFC0001234','HDFC Bank Ltd',NULL,1,'2026-05-25 15:08:42','2026-11-25 15:08:42','2026-11-25 15:08:42'),(4,4,'ALLZONE Express Dark Store #1','eyJpdiI6Ik1ldXErS3dBekhPeW1aN3FocmJ6UEE9PSIsInZhbHVlIjoicW5MSGVhTjBLRUE5U2t5cVZYaVdKQT09IiwibWFjIjoiZmU3Y2QzYWMzZWFjOTdmNGVlMDM4YjZhMTlkOWI2NjdjOWRkM2FlYTMzZTlkODJhZTBkMzIxMjMwNzAwZmQzYSIsInRhZyI6IiJ9','HDFC0001234','HDFC Bank Ltd',NULL,1,'2026-05-25 15:08:42','2026-11-25 15:08:42','2026-11-25 15:08:42'),(5,5,'Deccan Electronics & Appliances Retail','eyJpdiI6Ino3dHpJc3NaN25Ha3Y3RHhNZGxqSWc9PSIsInZhbHVlIjoiS1d2SjQwV3YzQXhoclVwTVhnbXE4QT09IiwibWFjIjoiMDY4ZTFhMWFiMzc4Yjc4OTcyNTgwZWNmNzVhMzdlYjBkY2MxNzY0NzljYzhmNDk2ZTdmZDlmNWE4ZWQ2NDM5OSIsInRhZyI6IiJ9','HDFC0001234','HDFC Bank Ltd',NULL,1,'2026-05-25 15:08:42','2026-11-25 15:08:42','2026-11-25 15:08:42');
/*!40000 ALTER TABLE `seller_bank_accounts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `seller_campaign_products`
--

DROP TABLE IF EXISTS `seller_campaign_products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `seller_campaign_products` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `seller_campaign_id` bigint(20) unsigned NOT NULL,
  `product_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `seller_campaign_products_seller_campaign_id_foreign` (`seller_campaign_id`),
  KEY `seller_campaign_products_product_id_foreign` (`product_id`),
  CONSTRAINT `seller_campaign_products_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `seller_campaign_products_seller_campaign_id_foreign` FOREIGN KEY (`seller_campaign_id`) REFERENCES `seller_campaigns` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `seller_campaign_products`
--

LOCK TABLES `seller_campaign_products` WRITE;
/*!40000 ALTER TABLE `seller_campaign_products` DISABLE KEYS */;
INSERT INTO `seller_campaign_products` VALUES (1,1,36,NULL,NULL),(2,1,11,NULL,NULL);
/*!40000 ALTER TABLE `seller_campaign_products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `seller_campaigns`
--

DROP TABLE IF EXISTS `seller_campaigns`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `seller_campaigns` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `seller_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `bidding_type` varchar(32) NOT NULL DEFAULT 'auto',
  `cpc_bid` decimal(8,2) DEFAULT NULL,
  `daily_budget` decimal(10,2) NOT NULL,
  `total_budget` decimal(10,2) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `status` varchar(32) NOT NULL DEFAULT 'active',
  `views_count` bigint(20) unsigned NOT NULL DEFAULT 0,
  `clicks_count` bigint(20) unsigned NOT NULL DEFAULT 0,
  `orders_count` int(10) unsigned NOT NULL DEFAULT 0,
  `spend` decimal(10,2) NOT NULL DEFAULT 0.00,
  `revenue` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `seller_campaigns_seller_id_foreign` (`seller_id`),
  KEY `seller_campaigns_status_index` (`status`),
  CONSTRAINT `seller_campaigns_seller_id_foreign` FOREIGN KEY (`seller_id`) REFERENCES `sellers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `seller_campaigns`
--

LOCK TABLES `seller_campaigns` WRITE;
/*!40000 ALTER TABLE `seller_campaigns` DISABLE KEYS */;
INSERT INTO `seller_campaigns` VALUES (1,1,'Boost Catalog Promo - Nov 2026','auto',NULL,500.00,NULL,'2026-11-25','2026-12-09','active',0,0,0,0.00,0.00,'2026-11-25 18:21:52','2026-11-25 18:21:52');
/*!40000 ALTER TABLE `seller_campaigns` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `seller_demand_forecasts`
--

DROP TABLE IF EXISTS `seller_demand_forecasts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `seller_demand_forecasts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `seller_id` bigint(20) unsigned NOT NULL,
  `variant_id` bigint(20) unsigned NOT NULL,
  `daily_sales_velocity` decimal(8,2) NOT NULL DEFAULT 0.00,
  `days_to_stockout` decimal(8,1) DEFAULT NULL,
  `predicted_demand_30d` decimal(8,2) NOT NULL DEFAULT 0.00,
  `recommended_reorder_qty` int(10) unsigned NOT NULL DEFAULT 0,
  `stock_status` varchar(30) NOT NULL DEFAULT 'healthy',
  `forecast_metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`forecast_metadata`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `seller_demand_forecasts_seller_id_variant_id_unique` (`seller_id`,`variant_id`),
  KEY `seller_demand_forecasts_variant_id_foreign` (`variant_id`),
  KEY `seller_demand_forecasts_seller_id_stock_status_index` (`seller_id`,`stock_status`),
  KEY `seller_demand_forecasts_stock_status_index` (`stock_status`),
  CONSTRAINT `seller_demand_forecasts_seller_id_foreign` FOREIGN KEY (`seller_id`) REFERENCES `sellers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `seller_demand_forecasts_variant_id_foreign` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `seller_demand_forecasts`
--

LOCK TABLES `seller_demand_forecasts` WRITE;
/*!40000 ALTER TABLE `seller_demand_forecasts` DISABLE KEYS */;
/*!40000 ALTER TABLE `seller_demand_forecasts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `seller_documents`
--

DROP TABLE IF EXISTS `seller_documents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `seller_documents` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `seller_id` bigint(20) unsigned NOT NULL,
  `type` varchar(50) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `status` varchar(32) NOT NULL DEFAULT 'pending',
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `seller_documents_seller_id_type_index` (`seller_id`,`type`),
  KEY `seller_documents_type_index` (`type`),
  KEY `seller_documents_status_index` (`status`),
  CONSTRAINT `seller_documents_seller_id_foreign` FOREIGN KEY (`seller_id`) REFERENCES `sellers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `seller_documents`
--

LOCK TABLES `seller_documents` WRITE;
/*!40000 ALTER TABLE `seller_documents` DISABLE KEYS */;
/*!40000 ALTER TABLE `seller_documents` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `seller_settlements`
--

DROP TABLE IF EXISTS `seller_settlements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `seller_settlements` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `seller_id` bigint(20) unsigned NOT NULL,
  `settlement_number` varchar(255) NOT NULL,
  `period_start` date NOT NULL,
  `period_end` date NOT NULL,
  `gross` decimal(12,2) NOT NULL,
  `commission` decimal(12,2) NOT NULL,
  `tax_on_commission` decimal(12,2) NOT NULL DEFAULT 0.00,
  `cod_collected` decimal(12,2) NOT NULL DEFAULT 0.00,
  `adjustments` decimal(12,2) NOT NULL DEFAULT 0.00,
  `net` decimal(12,2) NOT NULL,
  `status` varchar(32) NOT NULL DEFAULT 'pending',
  `hold_reason` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `reference` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `seller_settlements_settlement_number_unique` (`settlement_number`),
  KEY `seller_settlements_seller_id_status_index` (`seller_id`,`status`),
  KEY `seller_settlements_created_at_status_index` (`created_at`,`status`),
  KEY `seller_settlements_status_index` (`status`),
  KEY `seller_settlements_reference_index` (`reference`),
  CONSTRAINT `seller_settlements_seller_id_foreign` FOREIGN KEY (`seller_id`) REFERENCES `sellers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `seller_settlements`
--

LOCK TABLES `seller_settlements` WRITE;
/*!40000 ALTER TABLE `seller_settlements` DISABLE KEYS */;
/*!40000 ALTER TABLE `seller_settlements` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sellers`
--

DROP TABLE IF EXISTS `sellers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sellers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `business_name` varchar(255) NOT NULL,
  `legal_name` varchar(255) NOT NULL,
  `seller_type` varchar(32) NOT NULL DEFAULT 'marketplace',
  `category_focus` varchar(255) DEFAULT NULL,
  `pan` text DEFAULT NULL,
  `gstin` text DEFAULT NULL,
  `status` varchar(32) NOT NULL DEFAULT 'pending',
  `onboarding_step` tinyint(3) unsigned NOT NULL DEFAULT 1,
  `rejection_reason` text DEFAULT NULL,
  `suspension_reason` text DEFAULT NULL,
  `commission_override` decimal(5,2) DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `submitted_at` timestamp NULL DEFAULT NULL,
  `approved_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sellers_user_id_unique` (`user_id`),
  KEY `sellers_approved_by_foreign` (`approved_by`),
  KEY `sellers_business_name_index` (`business_name`),
  KEY `sellers_seller_type_index` (`seller_type`),
  KEY `sellers_status_index` (`status`),
  CONSTRAINT `sellers_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `sellers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sellers`
--

LOCK TABLES `sellers` WRITE;
/*!40000 ALTER TABLE `sellers` DISABLE KEYS */;
INSERT INTO `sellers` VALUES (1,2,'noida','noida','local_store',NULL,'eyJpdiI6IldIaE90UTdDVUxNTWZGS1NlZ25VVkE9PSIsInZhbHVlIjoiQTNaZ1pkRVRkb2pvVEUwQnIxMVFKUT09IiwibWFjIjoiM2E4ZWNlNzEyYmY1NzFmZmM4ZTJlMjM4NmZhYzM1YWQ0YTQwMzMzODQyYmQ0YzcyZTMzNjlhMThiZmU4NWM4YiIsInRhZyI6IiJ9','eyJpdiI6InUyYnNJM3E5WFNESGR0VVo2aHNuanc9PSIsInZhbHVlIjoicWtqb1h4cWVFeU52U21MeFlKTFpWZz09IiwibWFjIjoiOTExN2E5YmJlZWUzZDYwZmI2NzMwZTQ4ZWI2MDk3ODNlMDA1NjcwMjI2Yzc3MDQ1NWQxZjlmNzE5N2EwOTQ2OSIsInRhZyI6IiJ9','approved',1,NULL,NULL,NULL,'2026-05-25 15:08:41',NULL,NULL,'2026-11-25 15:08:41','2026-11-25 16:24:17',NULL),(2,3,'Karnataka Digital & Home Appliances','Karnataka Digital & Home Appliances Pvt Ltd','brand',NULL,'eyJpdiI6IlFac0dRbkp2WGZhbENmYnJXQllFTUE9PSIsInZhbHVlIjoid3pXWHF3T2labEdIZTZYZDVBYmM1Zz09IiwibWFjIjoiZDQ0ZjEwZmQ3MDk3ODA4NzVhNDBiMGM5MWRlZmYzM2JlYTM1YTJkOTFhNTk0ZjZjZDgwZTc3OTM4N2MwMGI0NiIsInRhZyI6IiJ9','eyJpdiI6InkreCtmRXd4dFEwcGt2OE9FOHBOUHc9PSIsInZhbHVlIjoieDYvTjdmMTcyOVBMaWs2YTNZK2VRQT09IiwibWFjIjoiODE3MjFkZmJkNWU2ZWQ5Zjk0YTQ5YWExYjBhYjAyMjk1OGQwNmY5MTk0ZTMxNGY1Zjc5ZTQ2YmJjMjEyMmU3MyIsInRhZyI6IiJ9','approved',1,NULL,NULL,NULL,'2026-05-25 15:08:41',NULL,NULL,'2026-11-25 15:08:41','2026-11-25 15:08:41',NULL),(3,4,'TechZone Electronics Hub','TechZone Electronics Hub Pvt Ltd','multi_store',NULL,'eyJpdiI6Ik52NU9EdjVmdEt5SU5DZTRwdXBPWGc9PSIsInZhbHVlIjoibllIMzFLbTNLU25DS0NWMDFHMDkrUT09IiwibWFjIjoiYThlMGJjZGZlYWE5NDI0MGU3MGIwNmM3OTA3MmYyNmU3MGUzMmMwYWVlYmYxYzhjMzM3MDAwZTliNWZjMzUwNSIsInRhZyI6IiJ9','eyJpdiI6IjhDZTNKYXAydGE4ZGl6Q1lVc1VacXc9PSIsInZhbHVlIjoieXY2V2RHYnI3emRUMXhpaDJDWGRBUT09IiwibWFjIjoiZTNlMmM4MmM2M2FhNTQyOWQ3YTk2OGFhYzNjMTBlOTJlY2ViNTEwNTYxMzEzMTUxZGMwOWMzNjhlYjM3MGM0ZSIsInRhZyI6IiJ9','approved',1,NULL,NULL,NULL,'2026-05-25 15:08:42',NULL,NULL,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(4,5,'ALLZONE Express Dark Store #1','ALLZONE Express Dark Store #1 Pvt Ltd','onestall_store',NULL,'eyJpdiI6IkRMZmVaNEJJVXliOVZmRTJxdWkxTnc9PSIsInZhbHVlIjoiUS9WQmVHTTB3TUhwZGdSV2x0czhKdz09IiwibWFjIjoiZjhhNWZhMWMwNWQzNjIxYWZiYTQxYzkxYTUwNjMzNzM0NTgwMzA4YjhhNGEzM2U4YjI0YjZlYjhlNWJmNmMyYiIsInRhZyI6IiJ9','eyJpdiI6IlJlRGRmT0plVHIzWW5pU295S2hLNUE9PSIsInZhbHVlIjoiRW5oTGlOeFppS3FscnJzaU9EaE16UT09IiwibWFjIjoiMGRhNzJjZGY4YmY2NDcwZjdhOWQ2MjA3Y2RlMjc0YWI0YTVhMmRkMjhhNzgxZjcyMjhjN2FiNGFjMTQyZmI3ZSIsInRhZyI6IiJ9','approved',1,NULL,NULL,0.00,'2026-05-25 15:08:42',NULL,NULL,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(5,6,'Deccan Electronics & Appliances Retail','Deccan Electronics & Appliances Retail Pvt Ltd','marketplace',NULL,'eyJpdiI6IjJlT0JraGZPeHRXR2VIdGlJWWJONWc9PSIsInZhbHVlIjoiV0hydkdsNUt2M3ZnYmRScEtLZkRXUT09IiwibWFjIjoiMGExOGNlMzc3ZTA0YjRmZGMyZmUxYWNhNjRjNmE2ZDBlOTcxYzAxMmZhMDZkZTdhZjY0ZDlkMjliMmMxOTA0NSIsInRhZyI6IiJ9','eyJpdiI6ImM4ZnNxbW1GSFRnZUx6WHQ5cEJjSVE9PSIsInZhbHVlIjoiRnp1TEhxcXJ0aWFEOUtVc2Y3SXJ0dz09IiwibWFjIjoiOGE3ZTExM2FhZDEwNDQzMjczMTNmYWI4YjBhMGY0ZDA3N2JmODlkZDJlOTYyNjk4MzIyNDMzYmQ0M2I5MjEwMSIsInRhZyI6IiJ9','approved',1,NULL,NULL,NULL,'2026-05-25 15:08:42',NULL,NULL,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL);
/*!40000 ALTER TABLE `sellers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('7cu2R6lO5LA7ft58ldUcuYnaZujJSdLSKtoGC3Qz',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','YTo2OntzOjY6Il90b2tlbiI7czo0MDoiNFF6NmRDRmptTWFPRWVzUVZlWkFtU2dhSEg5N01lSk1rdGprWjlMRCI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjUzOiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvYXBpL3N0b3JlZnJvbnQvbG9jYXRpb24vY3VycmVudCI7czo1OiJyb3V0ZSI7czoyNzoic3RvcmVmcm9udC5sb2NhdGlvbi5jdXJyZW50Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiYmVlZGFkZTYyMmM2MWI4OWQ4ODY5ZDZjNjU5MDc2ZjY1ZmFiZmQzMThlMTliZjMzNTdhNTA3NjU1ZmRiMzIzZiI7fQ==',1795629187),('Bqn5JmBE6p9vbYxbwo6Sj8C4VSKoTEZWa5vahnti',2,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','YTo3OntzOjY6Il90b2tlbiI7czo0MDoibE5EWVVBWFFZRFFlQk1vaDhiWjlsNEZUQ0hqcU9wSFI0Vkh0dFJWUiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9zZWxsZXIvYXBpL29yZGVycy9wZW5kaW5nLWNvdW50IjtzOjU6InJvdXRlIjtzOjI3OiJzZWxsZXIub3JkZXJzLnBlbmRpbmdfY291bnQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjM6InVybCI7YTowOnt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MjtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiYjViMWI5ZmNhZWQ5MmJiYjllMWUxMDk4MjM3NjdmYTQ5OWQ3NGIwOTkzMDk2Mzk4MGZiM2I2NTJhOTk1YjY1NSI7czoyMjoic2VsbGVyX2FjdGl2ZV9zdG9yZV9pZCI7aToxO30=',1795634944),('C8PqqVvOFuivmvtPo8urd1p6EobI10OhX1GN5Zq9',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','YTo2OntzOjY6Il90b2tlbiI7czo0MDoiZWdFV3kyS3BkNG55RmJncEZkejA5UWRSaHNVZDE5c1FxTG54aTYyaiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hcGkvc3RvcmVmcm9udC9sb2NhdGlvbi9jdXJyZW50IjtzOjU6InJvdXRlIjtzOjI3OiJzdG9yZWZyb250LmxvY2F0aW9uLmN1cnJlbnQiO31zOjM6InVybCI7YTowOnt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiYmVlZGFkZTYyMmM2MWI4OWQ4ODY5ZDZjNjU5MDc2ZjY1ZmFiZmQzMThlMTliZjMzNTdhNTA3NjU1ZmRiMzIzZiI7fQ==',1795632672),('qhtUyD4F5hkaIR8Nk4PVhIIZ3AkikJ5BXiTANdMQ',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','YTo2OntzOjY6Il90b2tlbiI7czo0MDoiZmlYcGU2VXJXZzVQMWM0MDFXRnB0RGhlYjlnWlc2UEg2TDNWT09jdyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hcGkvc3RvcmVmcm9udC9jYXJ0L3N1bW1hcnkiO3M6NToicm91dGUiO3M6MjM6InN0b3JlZnJvbnQuY2FydC5zdW1tYXJ5Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czozOiJ1cmwiO2E6MDp7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7czoxNzoicGFzc3dvcmRfaGFzaF93ZWIiO3M6NjQ6ImJlZWRhZGU2MjJjNjFiODlkODg2OWQ2YzY1OTA3NmY2NWZhYmZkMzE4ZTE5YmYzMzU3YTUwNzY1NWZkYjMyM2YiO30=',1795634997);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) NOT NULL,
  `value` longtext DEFAULT NULL,
  `type` varchar(32) NOT NULL DEFAULT 'string',
  `group` varchar(64) NOT NULL DEFAULT 'general',
  `label` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `is_public` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `settings_key_unique` (`key`),
  KEY `settings_group_index` (`group`),
  KEY `settings_is_public_index` (`is_public`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES (1,'default_commission_pct','10.00','float','commission','Default Platform Commission Rate (%)','Platform fee percentage charged on completed marketplace orders',0,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(2,'default_delivery_radius_km','8.00','float','logistics','Quick Commerce Delivery Radius (km)','Maximum distance radius for physical store connect and 10-30 min hyper-local deliveries',1,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(3,'base_delivery_fee','40.00','float','logistics','Base Delivery Fee','Standard starting shipping charge for local deliveries',1,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(4,'free_delivery_threshold','499.00','float','logistics','Free Delivery Cart Minimum','Cart subtotal required to qualify for free shipping',1,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(5,'order_number_prefix','AZ-','string','orders','Order Code Prefix','Prefix assigned to customer order identifiers',0,'2026-11-25 15:08:41','2026-11-25 19:21:38'),(6,'cargo_tracking_prefix','AZL-','string','cargo','Cargo Waybill Prefix','Tracking number prefix for ALLZONE Cargo logistics consignments',1,'2026-11-25 15:08:41','2026-11-25 19:21:38'),(7,'fulfilment_priority','[\"PHYSICAL_STORE_CONNECT\",\"SELLER_WAREHOUSE\",\"ALLZONE_FULFILMENT_HUB\",\"CARGO_HUB\"]','json','fulfilment','Fulfilment Node Priority Order','Order in which routing algorithm searches for stock allocation',0,'2026-11-25 15:08:41','2026-11-25 19:21:38'),(8,'currency','INR','string','general','Store Currency Code','ISO standard 3-character currency code',1,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(9,'currency_symbol','₹','string','general','Currency Symbol','Visual currency glyph',1,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(10,'name','ALLZONE','string','general','Platform Name','Brand name of the platform',1,'2026-11-25 19:21:38','2026-11-25 19:21:38'),(11,'company_name','SK Refrigeration','string','general','Company Legal Name','Registered corporate entity name',1,'2026-11-25 19:21:38','2026-11-25 19:21:38'),(12,'company_address','Plot No 5326 Street no 1 preet nagar tajpur road Ludhiana Punjab 141010','string','general','Registered Office Address','Official corporate registered address',1,'2026-11-25 19:21:38','2026-11-25 19:21:38'),(13,'office_address','Plot No 5326 Street no 1 preet nagar tajpur road Ludhiana Punjab 141010','string','general','Business Office Address','Official business correspondence address',1,'2026-11-25 19:21:38','2026-11-25 19:21:38'),(14,'company_gstin','03ASJPM4611Q1ZH','string','general','Company GSTIN Number','15-digit GST registration identification number',1,'2026-11-25 19:21:38','2026-11-25 19:21:38'),(15,'platform_gstin','03ASJPM4611Q1ZH','string','general','Platform GSTIN','Marketplace platform GSTIN for invoicing',1,'2026-11-25 19:21:38','2026-11-25 19:21:38'),(16,'support_phone','9839991773','string','general','Customer Care Hotline','Primary customer support telephone number',1,'2026-11-25 19:21:38','2026-11-25 19:21:38'),(17,'support_whatsapp','9839991773','string','general','Support WhatsApp Number','Official customer care WhatsApp contact',1,'2026-11-25 19:21:38','2026-11-25 19:21:38'),(18,'support_email','gatimaan.enterprises1986@gmail.com','string','general','Support Email Address','Primary customer support inbox',1,'2026-11-25 19:21:38','2026-11-25 19:21:38'),(19,'brand_tagline','Shop Smart • Live Better','string','general','Marketplace Tagline','Official ALLZONE slogan / motto',1,'2026-11-25 19:21:38','2026-11-25 19:21:38'),(20,'default_city','Ludhiana','string','general','Default Operational City','Default hub city for location detection fallback',1,'2026-11-25 19:21:38','2026-11-25 19:21:38'),(21,'default_state','Punjab','string','general','Default Operational State','Default hub state',1,'2026-11-25 19:21:38','2026-11-25 19:21:38'),(22,'default_pincode','141010','string','general','Default Pincode','Default postal code fallback',1,'2026-11-25 19:21:38','2026-11-25 19:21:38'),(23,'tagline','Shop Smart • Live Better','string','general','Tagline','Official ALLZONE slogan / motto',1,'2026-11-25 19:27:49','2026-11-25 19:27:49'),(24,'logo_url','/images/allzone-official-logo.jpg','string','general','Marketplace Official Logo','Official ALLZONE logo URL',1,'2026-11-25 19:27:49','2026-11-25 19:27:49');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settlement_items`
--

DROP TABLE IF EXISTS `settlement_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `settlement_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `seller_settlement_id` bigint(20) unsigned NOT NULL,
  `fulfilment_order_id` bigint(20) unsigned DEFAULT NULL,
  `commission_entry_id` bigint(20) unsigned DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL,
  `type` varchar(32) NOT NULL DEFAULT 'order_payout',
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `settlement_items_fulfilment_order_id_foreign` (`fulfilment_order_id`),
  KEY `settlement_items_commission_entry_id_foreign` (`commission_entry_id`),
  KEY `settlement_items_seller_settlement_id_index` (`seller_settlement_id`),
  CONSTRAINT `settlement_items_commission_entry_id_foreign` FOREIGN KEY (`commission_entry_id`) REFERENCES `commission_entries` (`id`) ON DELETE SET NULL,
  CONSTRAINT `settlement_items_fulfilment_order_id_foreign` FOREIGN KEY (`fulfilment_order_id`) REFERENCES `fulfilment_orders` (`id`) ON DELETE SET NULL,
  CONSTRAINT `settlement_items_seller_settlement_id_foreign` FOREIGN KEY (`seller_settlement_id`) REFERENCES `seller_settlements` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settlement_items`
--

LOCK TABLES `settlement_items` WRITE;
/*!40000 ALTER TABLE `settlement_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `settlement_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `shipment_tracking`
--

DROP TABLE IF EXISTS `shipment_tracking`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `shipment_tracking` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `shipment_id` bigint(20) unsigned NOT NULL,
  `status` varchar(50) NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `event_time` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `raw` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`raw`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `shipment_tracking_shipment_id_event_time_index` (`shipment_id`,`event_time`),
  KEY `shipment_tracking_status_index` (`status`),
  KEY `shipment_tracking_event_time_index` (`event_time`),
  CONSTRAINT `shipment_tracking_shipment_id_foreign` FOREIGN KEY (`shipment_id`) REFERENCES `shipments` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=101 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `shipment_tracking`
--

LOCK TABLES `shipment_tracking` WRITE;
/*!40000 ALTER TABLE `shipment_tracking` DISABLE KEYS */;
INSERT INTO `shipment_tracking` VALUES (1,1,'delivered','Bengaluru Distribution Center','2026-11-04 18:08:48','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-04 18:08:48','2026-11-04 18:08:48'),(2,2,'delivered','Bengaluru Distribution Center','2026-11-12 20:08:48','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-12 20:08:48','2026-11-12 20:08:48'),(3,3,'in_transit','Bengaluru Distribution Center','2026-11-17 19:08:48','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-17 19:08:48','2026-11-17 19:08:48'),(4,4,'in_transit','Bengaluru Distribution Center','2026-11-11 14:08:48','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-11 14:08:48','2026-11-11 14:08:48'),(5,5,'in_transit','Bengaluru Distribution Center','2026-11-20 09:08:48','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-20 09:08:48','2026-11-20 09:08:48'),(6,6,'in_transit','Bengaluru Distribution Center','2026-11-17 18:08:48','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-17 18:08:48','2026-11-17 18:08:48'),(7,7,'in_transit','Bengaluru Distribution Center','2026-11-12 16:08:48','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-12 16:08:48','2026-11-12 16:08:48'),(8,8,'in_transit','Bengaluru Distribution Center','2026-11-13 18:08:48','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-13 18:08:48','2026-11-13 18:08:48'),(9,9,'delivered','Bengaluru Distribution Center','2026-11-22 22:08:48','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-22 22:08:48','2026-11-22 22:08:48'),(10,10,'delivered','Bengaluru Distribution Center','2026-11-19 19:08:48','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-19 19:08:48','2026-11-19 19:08:48'),(11,11,'delivered','Bengaluru Distribution Center','2026-11-08 02:08:48','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-08 02:08:48','2026-11-08 02:08:48'),(12,12,'in_transit','Bengaluru Distribution Center','2026-11-24 07:08:48','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-24 07:08:48','2026-11-24 07:08:48'),(13,13,'in_transit','Bengaluru Distribution Center','2026-11-24 18:08:48','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-24 18:08:48','2026-11-24 18:08:48'),(14,14,'in_transit','Bengaluru Distribution Center','2026-11-21 02:08:48','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-21 02:08:48','2026-11-21 02:08:48'),(15,15,'in_transit','Bengaluru Distribution Center','2026-11-24 08:08:48','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-24 08:08:48','2026-11-24 08:08:48'),(16,16,'in_transit','Bengaluru Distribution Center','2026-11-24 23:08:48','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-24 23:08:48','2026-11-24 23:08:48'),(17,17,'in_transit','Bengaluru Distribution Center','2026-11-11 17:08:48','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-11 17:08:48','2026-11-11 17:08:48'),(18,18,'delivered','Bengaluru Distribution Center','2026-11-15 11:08:48','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-15 11:08:48','2026-11-15 11:08:48'),(19,19,'delivered','Bengaluru Distribution Center','2026-11-25 02:08:48','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-25 02:08:48','2026-11-25 02:08:48'),(20,20,'delivered','Bengaluru Distribution Center','2026-11-20 18:08:48','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-20 18:08:48','2026-11-20 18:08:48'),(21,21,'in_transit','Bengaluru Distribution Center','2026-11-23 18:08:48','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-23 18:08:48','2026-11-23 18:08:48'),(22,22,'in_transit','Bengaluru Distribution Center','2026-10-27 09:08:48','{\"source\":\"OneStall Cargo Scanner\"}','2026-10-27 09:08:48','2026-10-27 09:08:48'),(23,23,'in_transit','Bengaluru Distribution Center','2026-11-01 18:08:48','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-01 18:08:48','2026-11-01 18:08:48'),(24,24,'in_transit','Bengaluru Distribution Center','2026-11-22 13:08:48','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-22 13:08:48','2026-11-22 13:08:48'),(25,25,'in_transit','Bengaluru Distribution Center','2026-10-28 20:08:49','{\"source\":\"OneStall Cargo Scanner\"}','2026-10-28 20:08:49','2026-10-28 20:08:49'),(26,26,'in_transit','Bengaluru Distribution Center','2026-11-18 23:08:49','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-18 23:08:49','2026-11-18 23:08:49'),(27,27,'delivered','Bengaluru Distribution Center','2026-11-15 14:08:49','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-15 14:08:49','2026-11-15 14:08:49'),(28,28,'delivered','Bengaluru Distribution Center','2026-11-14 03:08:49','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-14 03:08:49','2026-11-14 03:08:49'),(29,29,'delivered','Bengaluru Distribution Center','2026-11-05 10:08:49','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-05 10:08:49','2026-11-05 10:08:49'),(30,30,'in_transit','Bengaluru Distribution Center','2026-11-19 23:08:49','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-19 23:08:49','2026-11-19 23:08:49'),(31,31,'in_transit','Bengaluru Distribution Center','2026-11-23 13:08:49','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-23 13:08:49','2026-11-23 13:08:49'),(32,32,'in_transit','Bengaluru Distribution Center','2026-10-29 21:08:49','{\"source\":\"OneStall Cargo Scanner\"}','2026-10-29 21:08:49','2026-10-29 21:08:49'),(33,33,'in_transit','Bengaluru Distribution Center','2026-11-01 11:08:49','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-01 11:08:49','2026-11-01 11:08:49'),(34,34,'in_transit','Bengaluru Distribution Center','2026-10-31 18:08:49','{\"source\":\"OneStall Cargo Scanner\"}','2026-10-31 18:08:49','2026-10-31 18:08:49'),(35,35,'in_transit','Bengaluru Distribution Center','2026-11-16 03:08:49','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-16 03:08:49','2026-11-16 03:08:49'),(36,36,'delivered','Bengaluru Distribution Center','2026-11-25 01:08:49','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-25 01:08:49','2026-11-25 01:08:49'),(37,37,'delivered','Bengaluru Distribution Center','2026-11-08 13:08:49','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-08 13:08:49','2026-11-08 13:08:49'),(38,38,'delivered','Bengaluru Distribution Center','2026-11-18 18:08:49','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-18 18:08:49','2026-11-18 18:08:49'),(39,39,'in_transit','Bengaluru Distribution Center','2026-11-10 08:08:49','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-10 08:08:49','2026-11-10 08:08:49'),(40,40,'in_transit','Bengaluru Distribution Center','2026-11-07 02:08:49','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-07 02:08:49','2026-11-07 02:08:49'),(41,41,'in_transit','Bengaluru Distribution Center','2026-11-12 22:08:49','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-12 22:08:49','2026-11-12 22:08:49'),(42,42,'in_transit','Bengaluru Distribution Center','2026-11-01 20:08:49','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-01 20:08:49','2026-11-01 20:08:49'),(43,43,'in_transit','Bengaluru Distribution Center','2026-11-04 08:08:49','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-04 08:08:49','2026-11-04 08:08:49'),(44,44,'in_transit','Bengaluru Distribution Center','2026-11-21 09:08:49','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-21 09:08:49','2026-11-21 09:08:49'),(45,45,'delivered','Bengaluru Distribution Center','2026-11-02 18:08:49','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-02 18:08:49','2026-11-02 18:08:49'),(46,46,'delivered','Bengaluru Distribution Center','2026-11-07 05:08:49','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-07 05:08:49','2026-11-07 05:08:49'),(47,47,'delivered','Bengaluru Distribution Center','2026-11-18 06:08:49','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-18 06:08:49','2026-11-18 06:08:49'),(48,48,'in_transit','Bengaluru Distribution Center','2026-11-25 09:08:49','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-25 09:08:49','2026-11-25 09:08:49'),(49,49,'in_transit','Bengaluru Distribution Center','2026-10-28 07:08:49','{\"source\":\"OneStall Cargo Scanner\"}','2026-10-28 07:08:49','2026-10-28 07:08:49'),(50,50,'in_transit','Bengaluru Distribution Center','2026-11-22 21:08:49','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-22 21:08:49','2026-11-22 21:08:49'),(51,51,'in_transit','Bengaluru Distribution Center','2026-11-04 23:08:49','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-04 23:08:49','2026-11-04 23:08:49'),(52,52,'in_transit','Bengaluru Distribution Center','2026-10-29 09:08:49','{\"source\":\"OneStall Cargo Scanner\"}','2026-10-29 09:08:49','2026-10-29 09:08:49'),(53,53,'in_transit','Bengaluru Distribution Center','2026-11-03 10:08:49','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-03 10:08:49','2026-11-03 10:08:49'),(54,54,'delivered','Bengaluru Distribution Center','2026-11-10 22:08:49','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-10 22:08:49','2026-11-10 22:08:49'),(55,55,'delivered','Bengaluru Distribution Center','2026-11-09 12:08:49','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-09 12:08:49','2026-11-09 12:08:49'),(56,56,'delivered','Bengaluru Distribution Center','2026-11-13 14:08:49','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-13 14:08:49','2026-11-13 14:08:49'),(57,57,'in_transit','Bengaluru Distribution Center','2026-11-24 08:08:49','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-24 08:08:49','2026-11-24 08:08:49'),(58,58,'in_transit','Bengaluru Distribution Center','2026-11-01 14:08:49','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-01 14:08:49','2026-11-01 14:08:49'),(59,59,'in_transit','Bengaluru Distribution Center','2026-11-13 18:08:50','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-13 18:08:50','2026-11-13 18:08:50'),(60,60,'in_transit','Bengaluru Distribution Center','2026-11-09 18:08:50','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-09 18:08:50','2026-11-09 18:08:50'),(61,61,'in_transit','Bengaluru Distribution Center','2026-10-29 12:08:50','{\"source\":\"OneStall Cargo Scanner\"}','2026-10-29 12:08:50','2026-10-29 12:08:50'),(62,62,'in_transit','Bengaluru Distribution Center','2026-11-18 13:08:50','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-18 13:08:50','2026-11-18 13:08:50'),(63,63,'delivered','Bengaluru Distribution Center','2026-11-09 04:08:50','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-09 04:08:50','2026-11-09 04:08:50'),(64,64,'delivered','Bengaluru Distribution Center','2026-11-08 00:08:50','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-08 00:08:50','2026-11-08 00:08:50'),(65,65,'delivered','Bengaluru Distribution Center','2026-11-12 21:08:50','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-12 21:08:50','2026-11-12 21:08:50'),(66,66,'in_transit','Bengaluru Distribution Center','2026-11-12 04:08:50','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-12 04:08:50','2026-11-12 04:08:50'),(67,67,'in_transit','Bengaluru Distribution Center','2026-11-02 20:08:50','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-02 20:08:50','2026-11-02 20:08:50'),(68,68,'in_transit','Bengaluru Distribution Center','2026-11-06 11:08:50','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-06 11:08:50','2026-11-06 11:08:50'),(69,69,'in_transit','Bengaluru Distribution Center','2026-11-23 18:08:50','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-23 18:08:50','2026-11-23 18:08:50'),(70,70,'in_transit','Bengaluru Distribution Center','2026-11-19 23:08:50','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-19 23:08:50','2026-11-19 23:08:50'),(71,71,'in_transit','Bengaluru Distribution Center','2026-11-06 15:08:50','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-06 15:08:50','2026-11-06 15:08:50'),(72,72,'delivered','Bengaluru Distribution Center','2026-11-04 02:08:50','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-04 02:08:50','2026-11-04 02:08:50'),(73,73,'delivered','Bengaluru Distribution Center','2026-11-23 04:08:50','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-23 04:08:50','2026-11-23 04:08:50'),(74,74,'delivered','Bengaluru Distribution Center','2026-11-19 22:08:50','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-19 22:08:50','2026-11-19 22:08:50'),(75,75,'in_transit','Bengaluru Distribution Center','2026-10-30 09:08:50','{\"source\":\"OneStall Cargo Scanner\"}','2026-10-30 09:08:50','2026-10-30 09:08:50'),(76,76,'in_transit','Bengaluru Distribution Center','2026-11-17 23:08:50','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-17 23:08:50','2026-11-17 23:08:50'),(77,77,'in_transit','Bengaluru Distribution Center','2026-11-11 12:08:50','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-11 12:08:50','2026-11-11 12:08:50'),(78,78,'in_transit','Bengaluru Distribution Center','2026-10-30 09:08:50','{\"source\":\"OneStall Cargo Scanner\"}','2026-10-30 09:08:50','2026-10-30 09:08:50'),(79,79,'in_transit','Bengaluru Distribution Center','2026-11-25 06:08:50','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-25 06:08:50','2026-11-25 06:08:50'),(80,80,'in_transit','Bengaluru Distribution Center','2026-11-03 01:08:50','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-03 01:08:50','2026-11-03 01:08:50'),(81,81,'delivered','Bengaluru Distribution Center','2026-10-29 20:08:50','{\"source\":\"OneStall Cargo Scanner\"}','2026-10-29 20:08:50','2026-10-29 20:08:50'),(82,82,'delivered','Bengaluru Distribution Center','2026-11-17 14:08:50','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-17 14:08:50','2026-11-17 14:08:50'),(83,83,'delivered','Bengaluru Distribution Center','2026-11-09 07:08:50','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-09 07:08:50','2026-11-09 07:08:50'),(84,84,'in_transit','Bengaluru Distribution Center','2026-11-09 13:08:50','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-09 13:08:50','2026-11-09 13:08:50'),(85,85,'in_transit','Bengaluru Distribution Center','2026-11-03 22:08:50','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-03 22:08:50','2026-11-03 22:08:50'),(86,86,'in_transit','Bengaluru Distribution Center','2026-11-01 19:08:50','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-01 19:08:50','2026-11-01 19:08:50'),(87,87,'in_transit','Bengaluru Distribution Center','2026-11-06 18:08:50','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-06 18:08:50','2026-11-06 18:08:50'),(88,88,'in_transit','Bengaluru Distribution Center','2026-11-20 10:08:50','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-20 10:08:50','2026-11-20 10:08:50'),(89,89,'in_transit','Bengaluru Distribution Center','2026-11-10 18:08:50','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-10 18:08:50','2026-11-10 18:08:50'),(90,90,'delivered','Bengaluru Distribution Center','2026-11-01 01:08:50','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-01 01:08:50','2026-11-01 01:08:50'),(91,91,'delivered','Bengaluru Distribution Center','2026-11-16 15:08:50','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-16 15:08:50','2026-11-16 15:08:50'),(92,92,'delivered','Bengaluru Distribution Center','2026-11-16 20:08:50','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-16 20:08:50','2026-11-16 20:08:50'),(93,93,'in_transit','Bengaluru Distribution Center','2026-11-04 17:08:50','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-04 17:08:50','2026-11-04 17:08:50'),(94,94,'in_transit','Bengaluru Distribution Center','2026-10-30 01:08:50','{\"source\":\"OneStall Cargo Scanner\"}','2026-10-30 01:08:50','2026-10-30 01:08:50'),(95,95,'in_transit','Bengaluru Distribution Center','2026-10-28 06:08:50','{\"source\":\"OneStall Cargo Scanner\"}','2026-10-28 06:08:50','2026-10-28 06:08:50'),(96,96,'in_transit','Bengaluru Distribution Center','2026-11-13 20:08:50','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-13 20:08:50','2026-11-13 20:08:50'),(97,97,'in_transit','Bengaluru Distribution Center','2026-11-02 02:08:50','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-02 02:08:50','2026-11-02 02:08:50'),(98,98,'in_transit','Bengaluru Distribution Center','2026-11-23 10:08:50','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-23 10:08:50','2026-11-23 10:08:50'),(99,99,'delivered','Bengaluru Distribution Center','2026-11-02 22:08:50','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-02 22:08:50','2026-11-02 22:08:50'),(100,100,'delivered','Bengaluru Distribution Center','2026-11-01 17:08:51','{\"source\":\"OneStall Cargo Scanner\"}','2026-11-01 17:08:51','2026-11-01 17:08:51');
/*!40000 ALTER TABLE `shipment_tracking` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `shipments`
--

DROP TABLE IF EXISTS `shipments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `shipments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `fulfilment_order_id` bigint(20) unsigned NOT NULL,
  `shipment_number` varchar(255) NOT NULL,
  `provider` varchar(50) NOT NULL DEFAULT 'onestall_cargo',
  `awb` varchar(100) DEFAULT NULL,
  `courier` varchar(50) DEFAULT NULL,
  `service` varchar(50) DEFAULT NULL,
  `status` varchar(32) NOT NULL DEFAULT 'pending',
  `pickup_status` varchar(32) NOT NULL DEFAULT 'pending',
  `label_url` varchar(255) DEFAULT NULL,
  `cod_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `weight` decimal(8,2) NOT NULL DEFAULT 0.00,
  `charges` decimal(12,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `shipments_shipment_number_unique` (`shipment_number`),
  KEY `shipments_fulfilment_order_id_status_index` (`fulfilment_order_id`,`status`),
  KEY `shipments_awb_index` (`awb`),
  KEY `shipments_status_index` (`status`),
  CONSTRAINT `shipments_fulfilment_order_id_foreign` FOREIGN KEY (`fulfilment_order_id`) REFERENCES `fulfilment_orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=101 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `shipments`
--

LOCK TABLES `shipments` WRITE;
/*!40000 ALTER TABLE `shipments` DISABLE KEYS */;
INSERT INTO `shipments` VALUES (1,1,'OSC-SHP-00001','onestall_cargo','AWB9000000001','ALLZONE Cargo Linehaul','Surface Express','delivered','picked_up',NULL,0.00,1.25,45.00,'2026-11-04 18:08:48','2026-11-04 18:08:48'),(2,2,'OSC-SHP-00002','onestall_cargo','AWB9000000002','ALLZONE Cargo Linehaul','Surface Express','delivered','picked_up',NULL,0.00,1.25,45.00,'2026-11-12 20:08:48','2026-11-12 20:08:48'),(3,3,'OSC-SHP-00003','onestall_cargo','AWB9000000003','ALLZONE Cargo Linehaul','Surface Express','in_transit','picked_up',NULL,0.00,1.25,45.00,'2026-11-17 19:08:48','2026-11-17 19:08:48'),(4,4,'OSC-SHP-00004','onestall_cargo','AWB9000000004','ALLZONE Cargo Linehaul','Surface Express','in_transit','picked_up',NULL,304369.20,1.25,45.00,'2026-11-11 14:08:48','2026-11-11 14:08:48'),(5,5,'OSC-SHP-00005','onestall_cargo','AWB9000000005','ALLZONE Cargo Linehaul','Surface Express','in_transit','picked_up',NULL,0.00,1.25,45.00,'2026-11-20 09:08:48','2026-11-20 09:08:48'),(6,6,'OSC-SHP-00006','onestall_cargo','AWB9000000006','ALLZONE Hyperlocal Express','Hyperlocal','in_transit','picked_up',NULL,0.00,1.25,45.00,'2026-11-17 18:08:48','2026-11-17 18:08:48'),(7,7,'OSC-SHP-00007','onestall_cargo','AWB9000000007','ALLZONE Cargo Linehaul','Surface Express','in_transit','picked_up',NULL,0.00,1.25,45.00,'2026-11-12 16:08:48','2026-11-12 16:08:48'),(8,8,'OSC-SHP-00008','onestall_cargo','AWB9000000008','ALLZONE Hyperlocal Express','Hyperlocal','in_transit','picked_up',NULL,34208.20,1.25,45.00,'2026-11-13 18:08:48','2026-11-13 18:08:48'),(9,9,'OSC-SHP-00009','onestall_cargo','AWB9000000009','ALLZONE Cargo Linehaul','Surface Express','delivered','picked_up',NULL,0.00,1.25,45.00,'2026-11-22 22:08:48','2026-11-22 22:08:48'),(10,10,'OSC-SHP-00010','onestall_cargo','AWB9000000010','ALLZONE Hyperlocal Express','Hyperlocal','delivered','picked_up',NULL,0.00,1.25,45.00,'2026-11-19 19:08:48','2026-11-19 19:08:48'),(11,11,'OSC-SHP-00011','onestall_cargo','AWB9000000011','ALLZONE Cargo Linehaul','Surface Express','delivered','picked_up',NULL,0.00,1.25,45.00,'2026-11-08 02:08:48','2026-11-08 02:08:48'),(12,12,'OSC-SHP-00012','onestall_cargo','AWB9000000012','ALLZONE Cargo Linehaul','Surface Express','in_transit','picked_up',NULL,202109.22,1.25,45.00,'2026-11-24 07:08:48','2026-11-24 07:08:48'),(13,13,'OSC-SHP-00013','onestall_cargo','AWB9000000013','ALLZONE Cargo Linehaul','Surface Express','in_transit','picked_up',NULL,0.00,1.25,45.00,'2026-11-24 18:08:48','2026-11-24 18:08:48'),(14,14,'OSC-SHP-00014','onestall_cargo','AWB9000000014','ALLZONE Cargo Linehaul','Surface Express','in_transit','picked_up',NULL,0.00,1.25,45.00,'2026-11-21 02:08:48','2026-11-21 02:08:48'),(15,15,'OSC-SHP-00015','onestall_cargo','AWB9000000015','ALLZONE Cargo Linehaul','Surface Express','in_transit','picked_up',NULL,0.00,1.25,45.00,'2026-11-24 08:08:48','2026-11-24 08:08:48'),(16,16,'OSC-SHP-00016','onestall_cargo','AWB9000000016','ALLZONE Hyperlocal Express','Hyperlocal','in_transit','picked_up',NULL,6367.28,1.25,45.00,'2026-11-24 23:08:48','2026-11-24 23:08:48'),(17,17,'OSC-SHP-00017','onestall_cargo','AWB9000000017','ALLZONE Cargo Linehaul','Surface Express','in_transit','picked_up',NULL,0.00,1.25,45.00,'2026-11-11 17:08:48','2026-11-11 17:08:48'),(18,18,'OSC-SHP-00018','onestall_cargo','AWB9000000018','ALLZONE Hyperlocal Express','Hyperlocal','delivered','picked_up',NULL,0.00,1.25,45.00,'2026-11-15 11:08:48','2026-11-15 11:08:48'),(19,19,'OSC-SHP-00019','onestall_cargo','AWB9000000019','ALLZONE Cargo Linehaul','Surface Express','delivered','picked_up',NULL,0.00,1.25,45.00,'2026-11-25 02:08:48','2026-11-25 02:08:48'),(20,20,'OSC-SHP-00020','onestall_cargo','AWB9000000020','ALLZONE Hyperlocal Express','Hyperlocal','delivered','picked_up',NULL,15878.82,1.25,45.00,'2026-11-20 18:08:48','2026-11-20 18:08:48'),(21,21,'OSC-SHP-00021','onestall_cargo','AWB9000000021','ALLZONE Cargo Linehaul','Surface Express','in_transit','picked_up',NULL,0.00,1.25,45.00,'2026-11-23 18:08:48','2026-11-23 18:08:48'),(22,22,'OSC-SHP-00022','onestall_cargo','AWB9000000022','ALLZONE Cargo Linehaul','Surface Express','in_transit','picked_up',NULL,0.00,1.25,45.00,'2026-10-27 09:08:48','2026-10-27 09:08:48'),(23,23,'OSC-SHP-00023','onestall_cargo','AWB9000000023','ALLZONE Cargo Linehaul','Surface Express','in_transit','picked_up',NULL,0.00,1.25,45.00,'2026-11-01 18:08:48','2026-11-01 18:08:48'),(24,24,'OSC-SHP-00024','onestall_cargo','AWB9000000024','ALLZONE Cargo Linehaul','Surface Express','in_transit','picked_up',NULL,131521.62,1.25,45.00,'2026-11-22 13:08:48','2026-11-22 13:08:48'),(25,25,'OSC-SHP-00025','onestall_cargo','AWB9000000025','ALLZONE Cargo Linehaul','Surface Express','in_transit','picked_up',NULL,0.00,1.25,45.00,'2026-10-28 20:08:49','2026-10-28 20:08:49'),(26,26,'OSC-SHP-00026','onestall_cargo','AWB9000000026','ALLZONE Hyperlocal Express','Hyperlocal','in_transit','picked_up',NULL,0.00,1.25,45.00,'2026-11-18 23:08:49','2026-11-18 23:08:49'),(27,27,'OSC-SHP-00027','onestall_cargo','AWB9000000027','ALLZONE Cargo Linehaul','Surface Express','delivered','picked_up',NULL,0.00,1.25,45.00,'2026-11-15 14:08:49','2026-11-15 14:08:49'),(28,28,'OSC-SHP-00028','onestall_cargo','AWB9000000028','ALLZONE Hyperlocal Express','Hyperlocal','delivered','picked_up',NULL,8132.56,1.25,45.00,'2026-11-14 03:08:49','2026-11-14 03:08:49'),(29,29,'OSC-SHP-00029','onestall_cargo','AWB9000000029','ALLZONE Cargo Linehaul','Surface Express','delivered','picked_up',NULL,0.00,1.25,45.00,'2026-11-05 10:08:49','2026-11-05 10:08:49'),(30,30,'OSC-SHP-00030','onestall_cargo','AWB9000000030','ALLZONE Hyperlocal Express','Hyperlocal','in_transit','picked_up',NULL,0.00,1.25,45.00,'2026-11-19 23:08:49','2026-11-19 23:08:49'),(31,31,'OSC-SHP-00031','onestall_cargo','AWB9000000031','ALLZONE Cargo Linehaul','Surface Express','in_transit','picked_up',NULL,0.00,1.25,45.00,'2026-11-23 13:08:49','2026-11-23 13:08:49'),(32,32,'OSC-SHP-00032','onestall_cargo','AWB9000000032','ALLZONE Cargo Linehaul','Surface Express','in_transit','picked_up',NULL,18278.20,1.25,45.00,'2026-10-29 21:08:49','2026-10-29 21:08:49'),(33,33,'OSC-SHP-00033','onestall_cargo','AWB9000000033','ALLZONE Cargo Linehaul','Surface Express','in_transit','picked_up',NULL,0.00,1.25,45.00,'2026-11-01 11:08:49','2026-11-01 11:08:49'),(34,34,'OSC-SHP-00034','onestall_cargo','AWB9000000034','ALLZONE Cargo Linehaul','Surface Express','in_transit','picked_up',NULL,0.00,1.25,45.00,'2026-10-31 18:08:49','2026-10-31 18:08:49'),(35,35,'OSC-SHP-00035','onestall_cargo','AWB9000000035','ALLZONE Cargo Linehaul','Surface Express','in_transit','picked_up',NULL,0.00,1.25,45.00,'2026-11-16 03:08:49','2026-11-16 03:08:49'),(36,36,'OSC-SHP-00036','onestall_cargo','AWB9000000036','ALLZONE Hyperlocal Express','Hyperlocal','delivered','picked_up',NULL,3892.82,1.25,45.00,'2026-11-25 01:08:49','2026-11-25 01:08:49'),(37,37,'OSC-SHP-00037','onestall_cargo','AWB9000000037','ALLZONE Cargo Linehaul','Surface Express','delivered','picked_up',NULL,0.00,1.25,45.00,'2026-11-08 13:08:49','2026-11-08 13:08:49'),(38,38,'OSC-SHP-00038','onestall_cargo','AWB9000000038','ALLZONE Hyperlocal Express','Hyperlocal','delivered','picked_up',NULL,0.00,1.25,45.00,'2026-11-18 18:08:49','2026-11-18 18:08:49'),(39,39,'OSC-SHP-00039','onestall_cargo','AWB9000000039','ALLZONE Cargo Linehaul','Surface Express','in_transit','picked_up',NULL,0.00,1.25,45.00,'2026-11-10 08:08:49','2026-11-10 08:08:49'),(40,40,'OSC-SHP-00040','onestall_cargo','AWB9000000040','ALLZONE Hyperlocal Express','Hyperlocal','in_transit','picked_up',NULL,106102.80,1.25,45.00,'2026-11-07 02:08:49','2026-11-07 02:08:49'),(41,41,'OSC-SHP-00041','onestall_cargo','AWB9000000041','ALLZONE Cargo Linehaul','Surface Express','in_transit','picked_up',NULL,0.00,1.25,45.00,'2026-11-12 22:08:49','2026-11-12 22:08:49'),(42,42,'OSC-SHP-00042','onestall_cargo','AWB9000000042','ALLZONE Cargo Linehaul','Surface Express','in_transit','picked_up',NULL,0.00,1.25,45.00,'2026-11-01 20:08:49','2026-11-01 20:08:49'),(43,43,'OSC-SHP-00043','onestall_cargo','AWB9000000043','ALLZONE Cargo Linehaul','Surface Express','in_transit','picked_up',NULL,0.00,1.25,45.00,'2026-11-04 08:08:49','2026-11-04 08:08:49'),(44,44,'OSC-SHP-00044','onestall_cargo','AWB9000000044','ALLZONE Cargo Linehaul','Surface Express','in_transit','picked_up',NULL,96736.40,1.25,45.00,'2026-11-21 09:08:49','2026-11-21 09:08:49'),(45,45,'OSC-SHP-00045','onestall_cargo','AWB9000000045','ALLZONE Cargo Linehaul','Surface Express','delivered','picked_up',NULL,0.00,1.25,45.00,'2026-11-02 18:08:49','2026-11-02 18:08:49'),(46,46,'OSC-SHP-00046','onestall_cargo','AWB9000000046','ALLZONE Hyperlocal Express','Hyperlocal','delivered','picked_up',NULL,0.00,1.25,45.00,'2026-11-07 05:08:49','2026-11-07 05:08:49'),(47,47,'OSC-SHP-00047','onestall_cargo','AWB9000000047','ALLZONE Cargo Linehaul','Surface Express','delivered','picked_up',NULL,0.00,1.25,45.00,'2026-11-18 06:08:49','2026-11-18 06:08:49'),(48,48,'OSC-SHP-00048','onestall_cargo','AWB9000000048','ALLZONE Hyperlocal Express','Hyperlocal','in_transit','picked_up',NULL,101432.80,1.25,45.00,'2026-11-25 09:08:49','2026-11-25 09:08:49'),(49,49,'OSC-SHP-00049','onestall_cargo','AWB9000000049','ALLZONE Cargo Linehaul','Surface Express','in_transit','picked_up',NULL,0.00,1.25,45.00,'2026-10-28 07:08:49','2026-10-28 07:08:49'),(50,50,'OSC-SHP-00050','onestall_cargo','AWB9000000050','ALLZONE Hyperlocal Express','Hyperlocal','in_transit','picked_up',NULL,0.00,1.25,45.00,'2026-11-22 21:08:49','2026-11-22 21:08:49'),(51,51,'OSC-SHP-00051','onestall_cargo','AWB9000000051','ALLZONE Cargo Linehaul','Surface Express','in_transit','picked_up',NULL,0.00,1.25,45.00,'2026-11-04 23:08:49','2026-11-04 23:08:49'),(52,52,'OSC-SHP-00052','onestall_cargo','AWB9000000052','ALLZONE Cargo Linehaul','Surface Express','in_transit','picked_up',NULL,203642.04,1.25,45.00,'2026-10-29 09:08:49','2026-10-29 09:08:49'),(53,53,'OSC-SHP-00053','onestall_cargo','AWB9000000053','ALLZONE Cargo Linehaul','Surface Express','in_transit','picked_up',NULL,0.00,1.25,45.00,'2026-11-03 10:08:49','2026-11-03 10:08:49'),(54,54,'OSC-SHP-00054','onestall_cargo','AWB9000000054','ALLZONE Cargo Linehaul','Surface Express','delivered','picked_up',NULL,0.00,1.25,45.00,'2026-11-10 22:08:49','2026-11-10 22:08:49'),(55,55,'OSC-SHP-00055','onestall_cargo','AWB9000000055','ALLZONE Cargo Linehaul','Surface Express','delivered','picked_up',NULL,0.00,1.25,45.00,'2026-11-09 12:08:49','2026-11-09 12:08:49'),(56,56,'OSC-SHP-00056','onestall_cargo','AWB9000000056','ALLZONE Hyperlocal Express','Hyperlocal','delivered','picked_up',NULL,3537.64,1.25,45.00,'2026-11-13 14:08:49','2026-11-13 14:08:49'),(57,57,'OSC-SHP-00057','onestall_cargo','AWB9000000057','ALLZONE Cargo Linehaul','Surface Express','in_transit','picked_up',NULL,0.00,1.25,45.00,'2026-11-24 08:08:49','2026-11-24 08:08:49'),(58,58,'OSC-SHP-00058','onestall_cargo','AWB9000000058','ALLZONE Hyperlocal Express','Hyperlocal','in_transit','picked_up',NULL,0.00,1.25,45.00,'2026-11-01 14:08:49','2026-11-01 14:08:49'),(59,59,'OSC-SHP-00059','onestall_cargo','AWB9000000059','ALLZONE Cargo Linehaul','Surface Express','in_transit','picked_up',NULL,0.00,1.25,45.00,'2026-11-13 18:08:50','2026-11-13 18:08:50'),(60,60,'OSC-SHP-00060','onestall_cargo','AWB9000000060','ALLZONE Hyperlocal Express','Hyperlocal','in_transit','picked_up',NULL,117225.48,1.25,45.00,'2026-11-09 18:08:50','2026-11-09 18:08:50'),(61,61,'OSC-SHP-00061','onestall_cargo','AWB9000000061','ALLZONE Cargo Linehaul','Surface Express','in_transit','picked_up',NULL,0.00,1.25,45.00,'2026-10-29 12:08:50','2026-10-29 12:08:50'),(62,62,'OSC-SHP-00062','onestall_cargo','AWB9000000062','ALLZONE Cargo Linehaul','Surface Express','in_transit','picked_up',NULL,0.00,1.25,45.00,'2026-11-18 13:08:50','2026-11-18 13:08:50'),(63,63,'OSC-SHP-00063','onestall_cargo','AWB9000000063','ALLZONE Cargo Linehaul','Surface Express','delivered','picked_up',NULL,0.00,1.25,45.00,'2026-11-09 04:08:50','2026-11-09 04:08:50'),(64,64,'OSC-SHP-00064','onestall_cargo','AWB9000000064','ALLZONE Cargo Linehaul','Surface Express','delivered','picked_up',NULL,27128.20,1.25,45.00,'2026-11-08 00:08:50','2026-11-08 00:08:50'),(65,65,'OSC-SHP-00065','onestall_cargo','AWB9000000065','ALLZONE Cargo Linehaul','Surface Express','delivered','picked_up',NULL,0.00,1.25,45.00,'2026-11-12 21:08:50','2026-11-12 21:08:50'),(66,66,'OSC-SHP-00066','onestall_cargo','AWB9000000066','ALLZONE Hyperlocal Express','Hyperlocal','in_transit','picked_up',NULL,0.00,1.25,45.00,'2026-11-12 04:08:50','2026-11-12 04:08:50'),(67,67,'OSC-SHP-00067','onestall_cargo','AWB9000000067','ALLZONE Cargo Linehaul','Surface Express','in_transit','picked_up',NULL,0.00,1.25,45.00,'2026-11-02 20:08:50','2026-11-02 20:08:50'),(68,68,'OSC-SHP-00068','onestall_cargo','AWB9000000068','ALLZONE Hyperlocal Express','Hyperlocal','in_transit','picked_up',NULL,6717.74,1.25,45.00,'2026-11-06 11:08:50','2026-11-06 11:08:50'),(69,69,'OSC-SHP-00069','onestall_cargo','AWB9000000069','ALLZONE Cargo Linehaul','Surface Express','in_transit','picked_up',NULL,0.00,1.25,45.00,'2026-11-23 18:08:50','2026-11-23 18:08:50'),(70,70,'OSC-SHP-00070','onestall_cargo','AWB9000000070','ALLZONE Hyperlocal Express','Hyperlocal','in_transit','picked_up',NULL,0.00,1.25,45.00,'2026-11-19 23:08:50','2026-11-19 23:08:50'),(71,71,'OSC-SHP-00071','onestall_cargo','AWB9000000071','ALLZONE Cargo Linehaul','Surface Express','in_transit','picked_up',NULL,0.00,1.25,45.00,'2026-11-06 15:08:50','2026-11-06 15:08:50'),(72,72,'OSC-SHP-00072','onestall_cargo','AWB9000000072','ALLZONE Cargo Linehaul','Surface Express','delivered','picked_up',NULL,51186.04,1.25,45.00,'2026-11-04 02:08:50','2026-11-04 02:08:50'),(73,73,'OSC-SHP-00073','onestall_cargo','AWB9000000073','ALLZONE Cargo Linehaul','Surface Express','delivered','picked_up',NULL,0.00,1.25,45.00,'2026-11-23 04:08:50','2026-11-23 04:08:50'),(74,74,'OSC-SHP-00074','onestall_cargo','AWB9000000074','ALLZONE Cargo Linehaul','Surface Express','delivered','picked_up',NULL,0.00,1.25,45.00,'2026-11-19 22:08:50','2026-11-19 22:08:50'),(75,75,'OSC-SHP-00075','onestall_cargo','AWB9000000075','ALLZONE Cargo Linehaul','Surface Express','in_transit','picked_up',NULL,0.00,1.25,45.00,'2026-10-30 09:08:50','2026-10-30 09:08:50'),(76,76,'OSC-SHP-00076','onestall_cargo','AWB9000000076','ALLZONE Hyperlocal Express','Hyperlocal','in_transit','picked_up',NULL,5661.64,1.25,45.00,'2026-11-17 23:08:50','2026-11-17 23:08:50'),(77,77,'OSC-SHP-00077','onestall_cargo','AWB9000000077','ALLZONE Cargo Linehaul','Surface Express','in_transit','picked_up',NULL,0.00,1.25,45.00,'2026-11-11 12:08:50','2026-11-11 12:08:50'),(78,78,'OSC-SHP-00078','onestall_cargo','AWB9000000078','ALLZONE Hyperlocal Express','Hyperlocal','in_transit','picked_up',NULL,0.00,1.25,45.00,'2026-10-30 09:08:50','2026-10-30 09:08:50'),(79,79,'OSC-SHP-00079','onestall_cargo','AWB9000000079','ALLZONE Cargo Linehaul','Surface Express','in_transit','picked_up',NULL,0.00,1.25,45.00,'2026-11-25 06:08:50','2026-11-25 06:08:50'),(80,80,'OSC-SHP-00080','onestall_cargo','AWB9000000080','ALLZONE Hyperlocal Express','Hyperlocal','in_transit','picked_up',NULL,107872.80,1.25,45.00,'2026-11-03 01:08:50','2026-11-03 01:08:50'),(81,81,'OSC-SHP-00081','onestall_cargo','AWB9000000081','ALLZONE Cargo Linehaul','Surface Express','delivered','picked_up',NULL,0.00,1.25,45.00,'2026-10-29 20:08:50','2026-10-29 20:08:50'),(82,82,'OSC-SHP-00082','onestall_cargo','AWB9000000082','ALLZONE Cargo Linehaul','Surface Express','delivered','picked_up',NULL,0.00,1.25,45.00,'2026-11-17 14:08:50','2026-11-17 14:08:50'),(83,83,'OSC-SHP-00083','onestall_cargo','AWB9000000083','ALLZONE Cargo Linehaul','Surface Express','delivered','picked_up',NULL,0.00,1.25,45.00,'2026-11-09 07:08:50','2026-11-09 07:08:50'),(84,84,'OSC-SHP-00084','onestall_cargo','AWB9000000084','ALLZONE Cargo Linehaul','Surface Express','in_transit','picked_up',NULL,86116.40,1.25,45.00,'2026-11-09 13:08:50','2026-11-09 13:08:50'),(85,85,'OSC-SHP-00085','onestall_cargo','AWB9000000085','ALLZONE Cargo Linehaul','Surface Express','in_transit','picked_up',NULL,0.00,1.25,45.00,'2026-11-03 22:08:50','2026-11-03 22:08:50'),(86,86,'OSC-SHP-00086','onestall_cargo','AWB9000000086','ALLZONE Hyperlocal Express','Hyperlocal','in_transit','picked_up',NULL,0.00,1.25,45.00,'2026-11-01 19:08:50','2026-11-01 19:08:50'),(87,87,'OSC-SHP-00087','onestall_cargo','AWB9000000087','ALLZONE Cargo Linehaul','Surface Express','in_transit','picked_up',NULL,0.00,1.25,45.00,'2026-11-06 18:08:50','2026-11-06 18:08:50'),(88,88,'OSC-SHP-00088','onestall_cargo','AWB9000000088','ALLZONE Hyperlocal Express','Hyperlocal','in_transit','picked_up',NULL,147452.80,1.25,45.00,'2026-11-20 10:08:50','2026-11-20 10:08:50'),(89,89,'OSC-SHP-00089','onestall_cargo','AWB9000000089','ALLZONE Cargo Linehaul','Surface Express','in_transit','picked_up',NULL,0.00,1.25,45.00,'2026-11-10 18:08:50','2026-11-10 18:08:50'),(90,90,'OSC-SHP-00090','onestall_cargo','AWB9000000090','ALLZONE Hyperlocal Express','Hyperlocal','delivered','picked_up',NULL,0.00,1.25,45.00,'2026-11-01 01:08:50','2026-11-01 01:08:50'),(91,91,'OSC-SHP-00091','onestall_cargo','AWB9000000091','ALLZONE Cargo Linehaul','Surface Express','delivered','picked_up',NULL,0.00,1.25,45.00,'2026-11-16 15:08:50','2026-11-16 15:08:50'),(92,92,'OSC-SHP-00092','onestall_cargo','AWB9000000092','ALLZONE Cargo Linehaul','Surface Express','delivered','picked_up',NULL,100288.20,1.25,45.00,'2026-11-16 20:08:50','2026-11-16 20:08:50'),(93,93,'OSC-SHP-00093','onestall_cargo','AWB9000000093','ALLZONE Cargo Linehaul','Surface Express','in_transit','picked_up',NULL,0.00,1.25,45.00,'2026-11-04 17:08:50','2026-11-04 17:08:50'),(94,94,'OSC-SHP-00094','onestall_cargo','AWB9000000094','ALLZONE Cargo Linehaul','Surface Express','in_transit','picked_up',NULL,0.00,1.25,45.00,'2026-10-30 01:08:50','2026-10-30 01:08:50'),(95,95,'OSC-SHP-00095','onestall_cargo','AWB9000000095','ALLZONE Cargo Linehaul','Surface Express','in_transit','picked_up',NULL,0.00,1.25,45.00,'2026-10-28 06:08:50','2026-10-28 06:08:50'),(96,96,'OSC-SHP-00096','onestall_cargo','AWB9000000096','ALLZONE Hyperlocal Express','Hyperlocal','in_transit','picked_up',NULL,4952.46,1.25,45.00,'2026-11-13 20:08:50','2026-11-13 20:08:50'),(97,97,'OSC-SHP-00097','onestall_cargo','AWB9000000097','ALLZONE Cargo Linehaul','Surface Express','in_transit','picked_up',NULL,0.00,1.25,45.00,'2026-11-02 02:08:50','2026-11-02 02:08:50'),(98,98,'OSC-SHP-00098','onestall_cargo','AWB9000000098','ALLZONE Hyperlocal Express','Hyperlocal','in_transit','picked_up',NULL,0.00,1.25,45.00,'2026-11-23 10:08:50','2026-11-23 10:08:50'),(99,99,'OSC-SHP-00099','onestall_cargo','AWB9000000099','ALLZONE Cargo Linehaul','Surface Express','delivered','picked_up',NULL,0.00,1.25,45.00,'2026-11-02 22:08:50','2026-11-02 22:08:50'),(100,100,'OSC-SHP-00100','onestall_cargo','AWB9000000100','ALLZONE Hyperlocal Express','Hyperlocal','delivered','picked_up',NULL,15878.82,1.25,45.00,'2026-11-01 17:08:51','2026-11-01 17:08:51');
/*!40000 ALTER TABLE `shipments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `stock_movements`
--

DROP TABLE IF EXISTS `stock_movements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `stock_movements` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `inventory_id` bigint(20) unsigned NOT NULL,
  `type` varchar(32) NOT NULL,
  `quantity` int(11) NOT NULL,
  `reference_type` varchar(255) DEFAULT NULL,
  `reference_id` bigint(20) unsigned DEFAULT NULL,
  `note` varchar(255) DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `stock_movements_reference_type_reference_id_index` (`reference_type`,`reference_id`),
  KEY `stock_movements_created_by_foreign` (`created_by`),
  KEY `stock_movements_inventory_id_type_index` (`inventory_id`,`type`),
  KEY `stock_movements_inventory_id_created_at_index` (`inventory_id`,`created_at`),
  KEY `stock_movements_type_index` (`type`),
  CONSTRAINT `stock_movements_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `stock_movements_inventory_id_foreign` FOREIGN KEY (`inventory_id`) REFERENCES `inventory` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stock_movements`
--

LOCK TABLES `stock_movements` WRITE;
/*!40000 ALTER TABLE `stock_movements` DISABLE KEYS */;
/*!40000 ALTER TABLE `stock_movements` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `store_connections`
--

DROP TABLE IF EXISTS `store_connections`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `store_connections` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `store_id` bigint(20) unsigned NOT NULL,
  `type` varchar(32) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `status` varchar(32) NOT NULL DEFAULT 'active',
  `api_key` varchar(64) DEFAULT NULL,
  `api_secret_hash` varchar(128) DEFAULT NULL,
  `config` text DEFAULT NULL,
  `webhook_url` varchar(500) DEFAULT NULL,
  `webhook_secret` varchar(128) DEFAULT NULL,
  `last_synced_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `store_connections_api_key_unique` (`api_key`),
  KEY `store_connections_store_id_type_index` (`store_id`,`type`),
  KEY `store_connections_status_index` (`status`),
  CONSTRAINT `store_connections_store_id_foreign` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `store_connections`
--

LOCK TABLES `store_connections` WRITE;
/*!40000 ALTER TABLE `store_connections` DISABLE KEYS */;
/*!40000 ALTER TABLE `store_connections` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `store_delivery_zones`
--

DROP TABLE IF EXISTS `store_delivery_zones`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `store_delivery_zones` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `store_id` bigint(20) unsigned NOT NULL,
  `type` varchar(32) NOT NULL DEFAULT 'radius',
  `radius_km` decimal(8,2) DEFAULT NULL,
  `pincodes` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`pincodes`)),
  `min_order_value` decimal(12,2) NOT NULL DEFAULT 0.00,
  `delivery_fee` decimal(12,2) NOT NULL DEFAULT 0.00,
  `is_quick` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `store_delivery_zones_store_id_is_quick_index` (`store_id`,`is_quick`),
  KEY `store_delivery_zones_is_quick_index` (`is_quick`),
  CONSTRAINT `store_delivery_zones_store_id_foreign` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `store_delivery_zones`
--

LOCK TABLES `store_delivery_zones` WRITE;
/*!40000 ALTER TABLE `store_delivery_zones` DISABLE KEYS */;
INSERT INTO `store_delivery_zones` VALUES (1,1,'radius',8.00,NULL,99.00,35.00,1,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(2,2,'radius',8.00,NULL,99.00,35.00,1,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(3,3,'radius',8.00,NULL,99.00,35.00,0,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(4,4,'radius',8.00,NULL,99.00,35.00,1,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(5,5,'radius',8.00,NULL,99.00,35.00,0,'2026-11-25 15:08:42','2026-11-25 15:08:42');
/*!40000 ALTER TABLE `store_delivery_zones` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `store_followers`
--

DROP TABLE IF EXISTS `store_followers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `store_followers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `store_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `store_followers_store_id_user_id_unique` (`store_id`,`user_id`),
  KEY `store_followers_user_id_foreign` (`user_id`),
  CONSTRAINT `store_followers_store_id_foreign` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE,
  CONSTRAINT `store_followers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `store_followers`
--

LOCK TABLES `store_followers` WRITE;
/*!40000 ALTER TABLE `store_followers` DISABLE KEYS */;
/*!40000 ALTER TABLE `store_followers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `store_locations`
--

DROP TABLE IF EXISTS `store_locations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `store_locations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `store_id` bigint(20) unsigned NOT NULL,
  `address` varchar(255) NOT NULL,
  `city` varchar(100) NOT NULL,
  `state` varchar(100) NOT NULL,
  `pincode` varchar(10) NOT NULL,
  `lat` decimal(10,7) NOT NULL,
  `lng` decimal(10,7) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `store_locations_store_id_unique` (`store_id`),
  KEY `store_locations_lat_lng_index` (`lat`,`lng`),
  KEY `store_locations_city_index` (`city`),
  KEY `store_locations_pincode_index` (`pincode`),
  CONSTRAINT `store_locations_store_id_foreign` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `store_locations`
--

LOCK TABLES `store_locations` WRITE;
/*!40000 ALTER TABLE `store_locations` DISABLE KEYS */;
INSERT INTO `store_locations` VALUES (1,1,'Plot #10, Main Commercial Road','Bengaluru','Karnataka','560030',12.9352000,77.6245000,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(2,2,'Plot #11, Main Commercial Road','Bengaluru','Karnataka','560031',12.9716000,77.5946000,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(3,3,'Plot #12, Main Commercial Road','Bengaluru','Karnataka','560032',12.9784000,77.6408000,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(4,4,'Plot #13, Main Commercial Road','Bengaluru','Karnataka','560033',12.9121000,77.6446000,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(5,5,'Plot #14, Main Commercial Road','Bengaluru','Karnataka','560034',12.9279000,77.6271000,'2026-11-25 15:08:42','2026-11-25 15:08:42');
/*!40000 ALTER TABLE `store_locations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `store_staff`
--

DROP TABLE IF EXISTS `store_staff`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `store_staff` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `store_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `role` varchar(50) NOT NULL DEFAULT 'manager',
  `status` varchar(32) NOT NULL DEFAULT 'active',
  `invite_token` varchar(64) DEFAULT NULL,
  `permissions` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`permissions`)),
  `invited_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `store_staff_store_id_user_id_unique` (`store_id`,`user_id`),
  UNIQUE KEY `store_staff_invite_token_unique` (`invite_token`),
  KEY `store_staff_user_id_foreign` (`user_id`),
  KEY `store_staff_role_index` (`role`),
  KEY `store_staff_invited_by_foreign` (`invited_by`),
  KEY `store_staff_status_index` (`status`),
  CONSTRAINT `store_staff_invited_by_foreign` FOREIGN KEY (`invited_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `store_staff_store_id_foreign` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE,
  CONSTRAINT `store_staff_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `store_staff`
--

LOCK TABLES `store_staff` WRITE;
/*!40000 ALTER TABLE `store_staff` DISABLE KEYS */;
/*!40000 ALTER TABLE `store_staff` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `store_timings`
--

DROP TABLE IF EXISTS `store_timings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `store_timings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `store_id` bigint(20) unsigned NOT NULL,
  `day_of_week` tinyint(3) unsigned NOT NULL,
  `opens_at` time DEFAULT NULL,
  `closes_at` time DEFAULT NULL,
  `is_closed` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `store_timings_store_id_day_of_week_unique` (`store_id`,`day_of_week`),
  CONSTRAINT `store_timings_store_id_foreign` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `store_timings`
--

LOCK TABLES `store_timings` WRITE;
/*!40000 ALTER TABLE `store_timings` DISABLE KEYS */;
INSERT INTO `store_timings` VALUES (1,1,0,'07:00:00','23:00:00',0,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(2,1,1,'07:00:00','23:00:00',0,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(3,1,2,'07:00:00','23:00:00',0,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(4,1,3,'07:00:00','23:00:00',0,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(5,1,4,'07:00:00','23:00:00',0,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(6,1,5,'07:00:00','23:00:00',0,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(7,1,6,'07:00:00','23:00:00',0,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(8,2,0,'07:00:00','23:00:00',0,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(9,2,1,'07:00:00','23:00:00',0,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(10,2,2,'07:00:00','23:00:00',0,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(11,2,3,'07:00:00','23:00:00',0,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(12,2,4,'07:00:00','23:00:00',0,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(13,2,5,'07:00:00','23:00:00',0,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(14,2,6,'07:00:00','23:00:00',0,'2026-11-25 15:08:41','2026-11-25 15:08:41'),(15,3,0,'07:00:00','23:00:00',0,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(16,3,1,'07:00:00','23:00:00',0,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(17,3,2,'07:00:00','23:00:00',0,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(18,3,3,'07:00:00','23:00:00',0,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(19,3,4,'07:00:00','23:00:00',0,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(20,3,5,'07:00:00','23:00:00',0,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(21,3,6,'07:00:00','23:00:00',0,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(22,4,0,'07:00:00','23:00:00',0,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(23,4,1,'07:00:00','23:00:00',0,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(24,4,2,'07:00:00','23:00:00',0,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(25,4,3,'07:00:00','23:00:00',0,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(26,4,4,'07:00:00','23:00:00',0,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(27,4,5,'07:00:00','23:00:00',0,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(28,4,6,'07:00:00','23:00:00',0,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(29,5,0,'07:00:00','23:00:00',0,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(30,5,1,'07:00:00','23:00:00',0,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(31,5,2,'07:00:00','23:00:00',0,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(32,5,3,'07:00:00','23:00:00',0,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(33,5,4,'07:00:00','23:00:00',0,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(34,5,5,'07:00:00','23:00:00',0,'2026-11-25 15:08:42','2026-11-25 15:08:42'),(35,5,6,'07:00:00','23:00:00',0,'2026-11-25 15:08:42','2026-11-25 15:08:42');
/*!40000 ALTER TABLE `store_timings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `stores`
--

DROP TABLE IF EXISTS `stores`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `stores` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `seller_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `banner` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `og_image` varchar(255) DEFAULT NULL,
  `canonical_url` varchar(255) DEFAULT NULL,
  `delivery_radius_km` decimal(8,2) DEFAULT NULL,
  `category_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`category_ids`)),
  `status` varchar(32) NOT NULL DEFAULT 'draft',
  `is_onestall_owned` tinyint(1) NOT NULL DEFAULT 0,
  `accepts_quick_commerce` tinyint(1) NOT NULL DEFAULT 0,
  `quick_max_orders` int(10) unsigned NOT NULL DEFAULT 15,
  `quick_prep_time_minutes` int(10) unsigned NOT NULL DEFAULT 10,
  `quick_order_timeout_seconds` int(10) unsigned NOT NULL DEFAULT 120,
  `accepts_pickup` tinyint(1) NOT NULL DEFAULT 1,
  `rating_avg` decimal(3,2) NOT NULL DEFAULT 0.00,
  `rating_count` int(10) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `stores_slug_unique` (`slug`),
  KEY `stores_seller_id_status_index` (`seller_id`,`status`),
  KEY `stores_accepts_quick_commerce_status_index` (`accepts_quick_commerce`,`status`),
  KEY `stores_status_index` (`status`),
  KEY `stores_is_onestall_owned_index` (`is_onestall_owned`),
  KEY `stores_accepts_quick_commerce_index` (`accepts_quick_commerce`),
  FULLTEXT KEY `store_fulltext_idx` (`name`,`description`),
  CONSTRAINT `stores_seller_id_foreign` FOREIGN KEY (`seller_id`) REFERENCES `sellers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stores`
--

LOCK TABLES `stores` WRITE;
/*!40000 ALTER TABLE `stores` DISABLE KEYS */;
INSERT INTO `stores` VALUES (1,1,'Bengaluru Electronics Flagship Hub','bengaluru-electronics-flagship-hub','Official verified partner on ALLZONE.',NULL,NULL,'+919811100001','seller.supermart@allzone.in',NULL,NULL,NULL,NULL,NULL,NULL,'active',0,1,15,10,120,1,4.75,120,'2026-11-25 15:08:41','2026-11-25 18:38:43',NULL),(2,2,'Karnataka Digital Hub','karnataka-digital-hub','Official verified partner on ALLZONE.',NULL,NULL,'+919811100002','seller.agro@allzone.in',NULL,NULL,NULL,NULL,NULL,NULL,'active',0,1,15,10,120,1,4.75,120,'2026-11-25 15:08:41','2026-11-25 15:08:41',NULL),(3,3,'TechZone Flagship Store Indiranagar','techzone-flagship-store-indiranagar','Official verified partner on ALLZONE.',NULL,NULL,'+919811100003','seller.techzone@allzone.in',NULL,NULL,NULL,NULL,NULL,NULL,'active',0,0,15,10,120,1,4.75,120,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(4,4,'ALLZONE Express Quick Pod HSR','allzone-express-quick-pod-hsr','Official verified partner on ALLZONE.',NULL,NULL,'+919811100004','darkstore1@allzone.in',NULL,NULL,NULL,NULL,NULL,NULL,'active',1,1,15,10,120,1,4.75,120,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(5,5,'Deccan Electronics Store','deccan-electronics-store','Official verified partner on ALLZONE.',NULL,NULL,'+919811100005','seller.deccan@allzone.in',NULL,NULL,NULL,NULL,NULL,NULL,'active',0,0,15,10,120,1,4.75,120,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL);
/*!40000 ALTER TABLE `stores` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `support_tickets`
--

DROP TABLE IF EXISTS `support_tickets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `support_tickets` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `ticket_number` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `seller_id` bigint(20) unsigned DEFAULT NULL,
  `order_id` bigint(20) unsigned DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `category` varchar(50) NOT NULL DEFAULT 'general',
  `priority` varchar(20) NOT NULL DEFAULT 'medium',
  `status` varchar(32) NOT NULL DEFAULT 'open',
  `assigned_to` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `support_tickets_ticket_number_unique` (`ticket_number`),
  KEY `support_tickets_seller_id_foreign` (`seller_id`),
  KEY `support_tickets_order_id_foreign` (`order_id`),
  KEY `support_tickets_assigned_to_foreign` (`assigned_to`),
  KEY `support_tickets_user_id_status_index` (`user_id`,`status`),
  KEY `support_tickets_priority_index` (`priority`),
  KEY `support_tickets_status_index` (`status`),
  CONSTRAINT `support_tickets_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `support_tickets_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL,
  CONSTRAINT `support_tickets_seller_id_foreign` FOREIGN KEY (`seller_id`) REFERENCES `sellers` (`id`) ON DELETE SET NULL,
  CONSTRAINT `support_tickets_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `support_tickets`
--

LOCK TABLES `support_tickets` WRITE;
/*!40000 ALTER TABLE `support_tickets` DISABLE KEYS */;
INSERT INTO `support_tickets` VALUES (1,'TKT-2026-0001',7,1,1,'Need updated GST invoice for Order #OS-ORD-00001','order','medium','in_progress',NULL,'2026-11-25 15:08:51','2026-11-25 15:08:51');
/*!40000 ALTER TABLE `support_tickets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sync_logs`
--

DROP TABLE IF EXISTS `sync_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sync_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `connection_id` bigint(20) unsigned NOT NULL,
  `direction` varchar(20) NOT NULL DEFAULT 'inward',
  `entity` varchar(50) NOT NULL,
  `status` varchar(32) NOT NULL DEFAULT 'success',
  `message` text DEFAULT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`payload`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sync_logs_connection_id_created_at_index` (`connection_id`,`created_at`),
  KEY `sync_logs_status_index` (`status`),
  CONSTRAINT `sync_logs_connection_id_foreign` FOREIGN KEY (`connection_id`) REFERENCES `store_connections` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sync_logs`
--

LOCK TABLES `sync_logs` WRITE;
/*!40000 ALTER TABLE `sync_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `sync_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ticket_messages`
--

DROP TABLE IF EXISTS `ticket_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ticket_messages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `support_ticket_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `message` text NOT NULL,
  `attachments` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`attachments`)),
  `is_internal` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `ticket_messages_user_id_foreign` (`user_id`),
  KEY `ticket_messages_support_ticket_id_index` (`support_ticket_id`),
  CONSTRAINT `ticket_messages_support_ticket_id_foreign` FOREIGN KEY (`support_ticket_id`) REFERENCES `support_tickets` (`id`) ON DELETE CASCADE,
  CONSTRAINT `ticket_messages_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ticket_messages`
--

LOCK TABLES `ticket_messages` WRITE;
/*!40000 ALTER TABLE `ticket_messages` DISABLE KEYS */;
INSERT INTO `ticket_messages` VALUES (1,1,7,'Hi ALLZONE team, could you please email me the GST invoice with business PAN added?',NULL,0,'2026-11-25 15:08:51','2026-11-25 15:08:51');
/*!40000 ALTER TABLE `ticket_messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_notification_preferences`
--

DROP TABLE IF EXISTS `user_notification_preferences`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_notification_preferences` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `category` varchar(64) NOT NULL DEFAULT 'orders',
  `channel_database` tinyint(1) NOT NULL DEFAULT 1,
  `channel_mail` tinyint(1) NOT NULL DEFAULT 1,
  `channel_sms` tinyint(1) NOT NULL DEFAULT 1,
  `channel_whatsapp` tinyint(1) NOT NULL DEFAULT 1,
  `channel_push` tinyint(1) NOT NULL DEFAULT 1,
  `promotional_consent` tinyint(1) NOT NULL DEFAULT 0,
  `promotional_consent_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_notification_preferences_user_id_category_unique` (`user_id`,`category`),
  CONSTRAINT `user_notification_preferences_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_notification_preferences`
--

LOCK TABLES `user_notification_preferences` WRITE;
/*!40000 ALTER TABLE `user_notification_preferences` DISABLE KEYS */;
INSERT INTO `user_notification_preferences` VALUES (1,2,'orders',1,1,1,1,1,0,NULL,'2026-11-25 16:15:31','2026-11-25 16:15:31'),(2,2,'account',1,1,1,1,1,0,NULL,'2026-11-25 16:15:31','2026-11-25 16:15:31'),(3,2,'security',1,1,1,1,1,0,NULL,'2026-11-25 16:15:31','2026-11-25 16:15:31'),(4,2,'promotions',1,1,0,0,1,0,NULL,'2026-11-25 16:15:31','2026-11-25 16:15:31');
/*!40000 ALTER TABLE `user_notification_preferences` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `phone_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `status` varchar(32) NOT NULL DEFAULT 'active',
  `wallet_balance` decimal(12,2) NOT NULL DEFAULT 0.00,
  `last_login_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_phone_unique` (`phone`),
  KEY `users_status_index` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'ALLZONE Super Admin','admin@allzone.in','+919999900000','2026-11-25 15:08:41',NULL,'$2y$12$nl2tTb44ydnRYlL6SchW/OFwZyzKqczF9LLCyrePvloxS76QlwMFK','active',0.00,'2026-11-25 19:05:56',NULL,'2026-11-25 15:08:41','2026-11-25 19:05:56',NULL),(2,'noida','seller@allzone.in','+919811100001','2026-11-25 15:08:41',NULL,'$2y$12$WUodbkvSwU/9ISXA7hWQ7.mkQuTdhO..DO2uBGscnp9FXnAQyT7By','active',0.00,'2026-11-25 17:58:35','dnzDe3qLAFXbt41XCWJm6ERZlnjeqkFWFVrKWF8Uj3FXuDAv8VymANeR1LSU','2026-11-25 15:08:41','2026-11-25 17:58:35',NULL),(3,'Karnataka Digital & Home Appliances Owner','seller.agro@allzone.in','+919811100002','2026-11-25 15:08:41',NULL,'$2y$10$Z0lPFEi6SwSJHDAzdKGTgeOdj/K/3oeYoAaJ8P4EARZHhAatKL7QC','active',0.00,NULL,NULL,'2026-11-25 15:08:41','2026-11-25 15:08:41',NULL),(4,'TechZone Electronics Hub Owner','seller.techzone@allzone.in','+919811100003','2026-11-25 15:08:42',NULL,'$2y$10$Z0lPFEi6SwSJHDAzdKGTgeOdj/K/3oeYoAaJ8P4EARZHhAatKL7QC','active',0.00,NULL,NULL,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(5,'ALLZONE Express Dark Store #1 Owner','darkstore1@allzone.in','+919811100004','2026-11-25 15:08:42',NULL,'$2y$10$Z0lPFEi6SwSJHDAzdKGTgeOdj/K/3oeYoAaJ8P4EARZHhAatKL7QC','active',0.00,NULL,NULL,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(6,'Deccan Electronics & Appliances Retail Owner','seller.deccan@allzone.in','+919811100005','2026-11-25 15:08:42',NULL,'$2y$10$Z0lPFEi6SwSJHDAzdKGTgeOdj/K/3oeYoAaJ8P4EARZHhAatKL7QC','active',0.00,NULL,NULL,'2026-11-25 15:08:42','2026-11-25 15:08:42',NULL),(7,'Customer 1 Rao','customer@example.com','+919910000001','2026-11-25 15:08:43',NULL,'$2y$10$Z0lPFEi6SwSJHDAzdKGTgeOdj/K/3oeYoAaJ8P4EARZHhAatKL7QC','active',0.00,NULL,NULL,'2026-11-25 15:08:43','2026-11-25 15:08:43',NULL),(8,'Customer 2 Rao','customer2@example.com','+919910000002','2026-11-25 15:08:43',NULL,'$2y$10$Z0lPFEi6SwSJHDAzdKGTgeOdj/K/3oeYoAaJ8P4EARZHhAatKL7QC','active',0.00,NULL,NULL,'2026-11-25 15:08:43','2026-11-25 15:08:43',NULL),(9,'Customer 3 Rao','customer3@example.com','+919910000003','2026-11-25 15:08:43',NULL,'$2y$10$Z0lPFEi6SwSJHDAzdKGTgeOdj/K/3oeYoAaJ8P4EARZHhAatKL7QC','active',0.00,NULL,NULL,'2026-11-25 15:08:43','2026-11-25 15:08:43',NULL),(10,'Customer 4 Rao','customer4@example.com','+919910000004','2026-11-25 15:08:44',NULL,'$2y$10$Z0lPFEi6SwSJHDAzdKGTgeOdj/K/3oeYoAaJ8P4EARZHhAatKL7QC','active',0.00,NULL,NULL,'2026-11-25 15:08:44','2026-11-25 15:08:44',NULL),(11,'Customer 5 Rao','customer5@example.com','+919910000005','2026-11-25 15:08:44',NULL,'$2y$10$Z0lPFEi6SwSJHDAzdKGTgeOdj/K/3oeYoAaJ8P4EARZHhAatKL7QC','active',0.00,NULL,NULL,'2026-11-25 15:08:44','2026-11-25 15:08:44',NULL),(12,'Customer 6 Rao','customer6@example.com','+919910000006','2026-11-25 15:08:44',NULL,'$2y$10$Z0lPFEi6SwSJHDAzdKGTgeOdj/K/3oeYoAaJ8P4EARZHhAatKL7QC','active',0.00,NULL,NULL,'2026-11-25 15:08:44','2026-11-25 15:08:44',NULL),(13,'Customer 7 Rao','customer7@example.com','+919910000007','2026-11-25 15:08:44',NULL,'$2y$10$Z0lPFEi6SwSJHDAzdKGTgeOdj/K/3oeYoAaJ8P4EARZHhAatKL7QC','active',0.00,NULL,NULL,'2026-11-25 15:08:44','2026-11-25 15:08:44',NULL),(14,'Customer 8 Rao','customer8@example.com','+919910000008','2026-11-25 15:08:45',NULL,'$2y$10$Z0lPFEi6SwSJHDAzdKGTgeOdj/K/3oeYoAaJ8P4EARZHhAatKL7QC','active',0.00,NULL,NULL,'2026-11-25 15:08:45','2026-11-25 15:08:45',NULL),(15,'Customer 9 Rao','customer9@example.com','+919910000009','2026-11-25 15:08:45',NULL,'$2y$10$Z0lPFEi6SwSJHDAzdKGTgeOdj/K/3oeYoAaJ8P4EARZHhAatKL7QC','active',0.00,NULL,NULL,'2026-11-25 15:08:45','2026-11-25 15:08:45',NULL),(16,'Customer 10 Rao','customer10@example.com','+919910000010','2026-11-25 15:08:45',NULL,'$2y$10$Z0lPFEi6SwSJHDAzdKGTgeOdj/K/3oeYoAaJ8P4EARZHhAatKL7QC','active',0.00,NULL,NULL,'2026-11-25 15:08:45','2026-11-25 15:08:45',NULL),(17,'Customer 11 Rao','customer11@example.com','+919910000011','2026-11-25 15:08:45',NULL,'$2y$10$Z0lPFEi6SwSJHDAzdKGTgeOdj/K/3oeYoAaJ8P4EARZHhAatKL7QC','active',0.00,NULL,NULL,'2026-11-25 15:08:45','2026-11-25 15:08:45',NULL),(18,'Customer 12 Rao','customer12@example.com','+919910000012','2026-11-25 15:08:46',NULL,'$2y$10$Z0lPFEi6SwSJHDAzdKGTgeOdj/K/3oeYoAaJ8P4EARZHhAatKL7QC','active',0.00,NULL,NULL,'2026-11-25 15:08:46','2026-11-25 15:08:46',NULL),(19,'Customer 13 Rao','customer13@example.com','+919910000013','2026-11-25 15:08:46',NULL,'$2y$10$Z0lPFEi6SwSJHDAzdKGTgeOdj/K/3oeYoAaJ8P4EARZHhAatKL7QC','active',0.00,NULL,NULL,'2026-11-25 15:08:46','2026-11-25 15:08:46',NULL),(20,'Customer 14 Rao','customer14@example.com','+919910000014','2026-11-25 15:08:46',NULL,'$2y$10$Z0lPFEi6SwSJHDAzdKGTgeOdj/K/3oeYoAaJ8P4EARZHhAatKL7QC','active',0.00,NULL,NULL,'2026-11-25 15:08:46','2026-11-25 15:08:46',NULL),(21,'Customer 15 Rao','customer15@example.com','+919910000015','2026-11-25 15:08:47',NULL,'$2y$10$Z0lPFEi6SwSJHDAzdKGTgeOdj/K/3oeYoAaJ8P4EARZHhAatKL7QC','active',0.00,NULL,NULL,'2026-11-25 15:08:47','2026-11-25 15:08:47',NULL),(22,'Customer 16 Rao','customer16@example.com','+919910000016','2026-11-25 15:08:47',NULL,'$2y$10$Z0lPFEi6SwSJHDAzdKGTgeOdj/K/3oeYoAaJ8P4EARZHhAatKL7QC','active',0.00,NULL,NULL,'2026-11-25 15:08:47','2026-11-25 15:08:47',NULL),(23,'Customer 17 Rao','customer17@example.com','+919910000017','2026-11-25 15:08:47',NULL,'$2y$10$Z0lPFEi6SwSJHDAzdKGTgeOdj/K/3oeYoAaJ8P4EARZHhAatKL7QC','active',0.00,NULL,NULL,'2026-11-25 15:08:47','2026-11-25 15:08:47',NULL),(24,'Customer 18 Rao','customer18@example.com','+919910000018','2026-11-25 15:08:47',NULL,'$2y$10$Z0lPFEi6SwSJHDAzdKGTgeOdj/K/3oeYoAaJ8P4EARZHhAatKL7QC','active',0.00,NULL,NULL,'2026-11-25 15:08:47','2026-11-25 15:08:47',NULL),(25,'Customer 19 Rao','customer19@example.com','+919910000019','2026-11-25 15:08:48',NULL,'$2y$10$Z0lPFEi6SwSJHDAzdKGTgeOdj/K/3oeYoAaJ8P4EARZHhAatKL7QC','active',0.00,NULL,NULL,'2026-11-25 15:08:48','2026-11-25 15:08:48',NULL),(26,'Customer 20 Rao','customer20@example.com','+919910000020','2026-11-25 15:08:48',NULL,'$2y$10$Z0lPFEi6SwSJHDAzdKGTgeOdj/K/3oeYoAaJ8P4EARZHhAatKL7QC','active',0.00,NULL,NULL,'2026-11-25 15:08:48','2026-11-25 15:08:48',NULL);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wallet_transactions`
--

DROP TABLE IF EXISTS `wallet_transactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `wallet_transactions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `type` varchar(20) NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `balance_after` decimal(12,2) NOT NULL,
  `reference_type` varchar(255) DEFAULT NULL,
  `reference_id` bigint(20) unsigned DEFAULT NULL,
  `description` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `wallet_transactions_user_id_created_at_index` (`user_id`,`created_at`),
  CONSTRAINT `wallet_transactions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wallet_transactions`
--

LOCK TABLES `wallet_transactions` WRITE;
/*!40000 ALTER TABLE `wallet_transactions` DISABLE KEYS */;
/*!40000 ALTER TABLE `wallet_transactions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `webhooks`
--

DROP TABLE IF EXISTS `webhooks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `webhooks` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `seller_id` bigint(20) unsigned NOT NULL,
  `url` varchar(255) NOT NULL,
  `events` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`events`)),
  `secret` varchar(255) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `webhooks_seller_id_foreign` (`seller_id`),
  KEY `webhooks_is_active_index` (`is_active`),
  CONSTRAINT `webhooks_seller_id_foreign` FOREIGN KEY (`seller_id`) REFERENCES `sellers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `webhooks`
--

LOCK TABLES `webhooks` WRITE;
/*!40000 ALTER TABLE `webhooks` DISABLE KEYS */;
/*!40000 ALTER TABLE `webhooks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wishlists`
--

DROP TABLE IF EXISTS `wishlists`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `wishlists` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `customer_id` bigint(20) unsigned NOT NULL,
  `product_id` bigint(20) unsigned NOT NULL,
  `variant_id` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `wishlists_customer_id_product_id_variant_id_unique` (`customer_id`,`product_id`,`variant_id`),
  KEY `wishlists_product_id_foreign` (`product_id`),
  KEY `wishlists_variant_id_foreign` (`variant_id`),
  CONSTRAINT `wishlists_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `wishlists_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `wishlists_variant_id_foreign` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wishlists`
--

LOCK TABLES `wishlists` WRITE;
/*!40000 ALTER TABLE `wishlists` DISABLE KEYS */;
INSERT INTO `wishlists` VALUES (1,1,2,2,'2026-11-25 15:08:43','2026-11-25 15:08:43'),(2,2,3,3,'2026-11-25 15:08:43','2026-11-25 15:08:43'),(3,3,4,4,'2026-11-25 15:08:43','2026-11-25 15:08:43'),(4,4,5,5,'2026-11-25 15:08:44','2026-11-25 15:08:44'),(5,5,6,6,'2026-11-25 15:08:44','2026-11-25 15:08:44'),(6,6,7,7,'2026-11-25 15:08:44','2026-11-25 15:08:44'),(7,7,8,8,'2026-11-25 15:08:44','2026-11-25 15:08:44'),(8,8,9,9,'2026-11-25 15:08:45','2026-11-25 15:08:45'),(9,9,10,10,'2026-11-25 15:08:45','2026-11-25 15:08:45'),(10,10,11,11,'2026-11-25 15:08:45','2026-11-25 15:08:45'),(11,11,12,12,'2026-11-25 15:08:46','2026-11-25 15:08:46'),(12,12,13,13,'2026-11-25 15:08:46','2026-11-25 15:08:46'),(13,13,14,14,'2026-11-25 15:08:46','2026-11-25 15:08:46'),(14,14,15,15,'2026-11-25 15:08:46','2026-11-25 15:08:46'),(15,15,16,16,'2026-11-25 15:08:47','2026-11-25 15:08:47'),(16,16,17,17,'2026-11-25 15:08:47','2026-11-25 15:08:47'),(17,17,18,18,'2026-11-25 15:08:47','2026-11-25 15:08:47'),(18,18,19,19,'2026-11-25 15:08:47','2026-11-25 15:08:47'),(19,19,20,20,'2026-11-25 15:08:48','2026-11-25 15:08:48'),(20,20,21,21,'2026-11-25 15:08:48','2026-11-25 15:08:48');
/*!40000 ALTER TABLE `wishlists` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `woocommerce_connections`
--

DROP TABLE IF EXISTS `woocommerce_connections`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `woocommerce_connections` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `store_connection_id` bigint(20) unsigned DEFAULT NULL,
  `store_id` bigint(20) unsigned NOT NULL,
  `store_url` varchar(255) NOT NULL,
  `consumer_key` varchar(255) NOT NULL,
  `consumer_secret` text NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `last_synced_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `woocommerce_connections_store_connection_id_foreign` (`store_connection_id`),
  KEY `woocommerce_connections_store_id_foreign` (`store_id`),
  CONSTRAINT `woocommerce_connections_store_connection_id_foreign` FOREIGN KEY (`store_connection_id`) REFERENCES `store_connections` (`id`) ON DELETE CASCADE,
  CONSTRAINT `woocommerce_connections_store_id_foreign` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `woocommerce_connections`
--

LOCK TABLES `woocommerce_connections` WRITE;
/*!40000 ALTER TABLE `woocommerce_connections` DISABLE KEYS */;
/*!40000 ALTER TABLE `woocommerce_connections` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-26  0:59:59
