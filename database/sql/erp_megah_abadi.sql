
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

/*!40000 DROP DATABASE IF EXISTS `erp_megah_abadi`*/;

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `erp_megah_abadi` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;

USE `erp_megah_abadi`;
DROP TABLE IF EXISTS `activity_rates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `activity_rates` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `material_id` bigint(20) unsigned NOT NULL,
  `cost_center` varchar(10) NOT NULL,
  `rate` decimal(18,2) NOT NULL COMMENT 'Rp per uom dasar output',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `activity_rates_material_id_foreign` (`material_id`),
  KEY `activity_rates_cost_center_foreign` (`cost_center`),
  CONSTRAINT `activity_rates_cost_center_foreign` FOREIGN KEY (`cost_center`) REFERENCES `cost_centers` (`code`),
  CONSTRAINT `activity_rates_material_id_foreign` FOREIGN KEY (`material_id`) REFERENCES `materials` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `activity_rates` WRITE;
/*!40000 ALTER TABLE `activity_rates` DISABLE KEYS */;
INSERT INTO `activity_rates` VALUES
(1,8,'CC-PROD',150000.00,'2026-11-30 18:00:57','2026-11-30 18:00:57'),
(2,9,'CC-PROD',60000.00,'2026-11-30 18:00:57','2026-11-30 18:00:57'),
(3,10,'CC-PROD',200000.00,'2026-11-30 18:00:57','2026-11-30 18:00:57'),
(4,6,'CC-PROD',30000.00,'2026-11-30 18:00:57','2026-11-30 18:00:57');
/*!40000 ALTER TABLE `activity_rates` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `billing_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `billing_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `billing_id` bigint(20) unsigned NOT NULL,
  `item_no` smallint(5) unsigned NOT NULL,
  `delivery_item_id` bigint(20) unsigned NOT NULL,
  `material_id` bigint(20) unsigned NOT NULL,
  `qty` decimal(14,3) NOT NULL,
  `price` decimal(18,2) NOT NULL,
  `net_value` decimal(18,2) NOT NULL,
  `profit_center` varchar(10) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `billing_items_billing_id_foreign` (`billing_id`),
  KEY `billing_items_delivery_item_id_foreign` (`delivery_item_id`),
  KEY `billing_items_material_id_foreign` (`material_id`),
  CONSTRAINT `billing_items_billing_id_foreign` FOREIGN KEY (`billing_id`) REFERENCES `billings` (`id`) ON DELETE CASCADE,
  CONSTRAINT `billing_items_delivery_item_id_foreign` FOREIGN KEY (`delivery_item_id`) REFERENCES `delivery_items` (`id`),
  CONSTRAINT `billing_items_material_id_foreign` FOREIGN KEY (`material_id`) REFERENCES `materials` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `billing_items` WRITE;
/*!40000 ALTER TABLE `billing_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `billing_items` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `billings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `billings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `number` varchar(12) NOT NULL,
  `billing_type` varchar(4) NOT NULL DEFAULT 'F2',
  `delivery_id` bigint(20) unsigned NOT NULL,
  `sales_order_id` bigint(20) unsigned NOT NULL,
  `customer_id` bigint(20) unsigned NOT NULL,
  `billing_date` date NOT NULL,
  `net_amount` decimal(18,2) NOT NULL,
  `tax_amount` decimal(18,2) NOT NULL,
  `gross_amount` decimal(18,2) NOT NULL,
  `fi_document_id` bigint(20) unsigned DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `billings_number_unique` (`number`),
  KEY `billings_delivery_id_foreign` (`delivery_id`),
  KEY `billings_sales_order_id_foreign` (`sales_order_id`),
  KEY `billings_customer_id_foreign` (`customer_id`),
  KEY `billings_created_by_foreign` (`created_by`),
  CONSTRAINT `billings_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  CONSTRAINT `billings_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`),
  CONSTRAINT `billings_delivery_id_foreign` FOREIGN KEY (`delivery_id`) REFERENCES `deliveries` (`id`),
  CONSTRAINT `billings_sales_order_id_foreign` FOREIGN KEY (`sales_order_id`) REFERENCES `sales_orders` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `billings` WRITE;
/*!40000 ALTER TABLE `billings` DISABLE KEYS */;
/*!40000 ALTER TABLE `billings` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `bom_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bom_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `bom_id` bigint(20) unsigned NOT NULL,
  `item_no` smallint(5) unsigned NOT NULL,
  `component_id` bigint(20) unsigned NOT NULL,
  `qty` decimal(14,3) NOT NULL,
  `uom` varchar(5) NOT NULL,
  `is_metal` tinyint(1) NOT NULL DEFAULT 0,
  `formula` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `bom_items_bom_id_foreign` (`bom_id`),
  KEY `bom_items_component_id_foreign` (`component_id`),
  CONSTRAINT `bom_items_bom_id_foreign` FOREIGN KEY (`bom_id`) REFERENCES `boms` (`id`) ON DELETE CASCADE,
  CONSTRAINT `bom_items_component_id_foreign` FOREIGN KEY (`component_id`) REFERENCES `materials` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `bom_items` WRITE;
/*!40000 ALTER TABLE `bom_items` DISABLE KEYS */;
INSERT INTO `bom_items` VALUES
(1,1,10,1,2.297,'g',1,'3 × 0,75 ÷ 0,999 × 1,02','2026-11-30 18:00:57','2026-11-30 18:00:57'),
(2,1,20,3,0.750,'g',1,'3 − (2,252 × 0,999)','2026-11-30 18:00:57','2026-11-30 18:00:57'),
(3,1,30,4,1.000,'pcs',0,'tetap','2026-11-30 18:00:57','2026-11-30 18:00:57'),
(4,1,40,5,1.000,'pcs',0,'tetap','2026-11-30 18:00:57','2026-11-30 18:00:57'),
(5,2,10,2,9.538,'g',1,'10 × 0,925 ÷ 0,999 × 1,03','2026-11-30 18:00:57','2026-11-30 18:00:57'),
(6,2,20,3,0.750,'g',1,'10 − (9,260 × 0,999)','2026-11-30 18:00:57','2026-11-30 18:00:57'),
(7,2,30,7,1.000,'pcs',0,'tetap','2026-11-30 18:00:57','2026-11-30 18:00:57'),
(8,2,40,5,1.000,'pcs',0,'tetap','2026-11-30 18:00:57','2026-11-30 18:00:57'),
(9,3,10,6,4.800,'g',1,'rantai 4,8 g','2026-11-30 18:00:57','2026-11-30 18:00:57'),
(10,3,20,7,1.000,'pcs',0,'tetap','2026-11-30 18:00:57','2026-11-30 18:00:57'),
(11,3,30,5,1.000,'pcs',0,'tetap','2026-11-30 18:00:57','2026-11-30 18:00:57'),
(12,4,10,1,0.766,'g',1,'1 × 0,75 ÷ 0,999 × 1,02','2026-11-30 18:00:57','2026-11-30 18:00:57'),
(13,4,20,3,0.250,'g',1,'1 − (0,751 × 0,999)','2026-11-30 18:00:57','2026-11-30 18:00:57');
/*!40000 ALTER TABLE `bom_items` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `boms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `boms` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `material_id` bigint(20) unsigned NOT NULL,
  `base_qty` decimal(12,3) NOT NULL DEFAULT 1.000,
  `loss_percent` decimal(5,2) NOT NULL DEFAULT 0.00,
  `note` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `boms_material_id_unique` (`material_id`),
  CONSTRAINT `boms_material_id_foreign` FOREIGN KEY (`material_id`) REFERENCES `materials` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `boms` WRITE;
/*!40000 ALTER TABLE `boms` DISABLE KEYS */;
INSERT INTO `boms` VALUES
(1,8,1.000,2.00,'Cincin 18K 3 g, susut emas 2%','2026-11-30 18:00:57','2026-11-30 18:00:57'),
(2,9,1.000,3.00,'Kalung perak 925 10 g, susut perak 3%','2026-11-30 18:00:57','2026-11-30 18:00:57'),
(3,10,1.000,0.00,'Gelang emas 18K (BOM bertingkat dengan rantai SC-2001)','2026-11-30 18:00:57','2026-11-30 18:00:57'),
(4,6,1.000,2.00,'Rantai emas 18K per 1 g, susut emas 2%','2026-11-30 18:00:57','2026-11-30 18:00:57');
/*!40000 ALTER TABLE `boms` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `co_documents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `co_documents` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `number` varchar(12) NOT NULL,
  `posting_date` date NOT NULL,
  `business_transaction` varchar(10) NOT NULL COMMENT 'COIN = dari FI, RKL = alokasi aktivitas, GR = output order',
  `fi_document_id` bigint(20) unsigned DEFAULT NULL,
  `text` varchar(255) DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `co_documents_number_unique` (`number`),
  KEY `co_documents_fi_document_id_foreign` (`fi_document_id`),
  KEY `co_documents_created_by_foreign` (`created_by`),
  CONSTRAINT `co_documents_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  CONSTRAINT `co_documents_fi_document_id_foreign` FOREIGN KEY (`fi_document_id`) REFERENCES `fi_documents` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `co_documents` WRITE;
/*!40000 ALTER TABLE `co_documents` DISABLE KEYS */;
/*!40000 ALTER TABLE `co_documents` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `co_lines`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `co_lines` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `co_document_id` bigint(20) unsigned NOT NULL,
  `cost_element` varchar(10) NOT NULL,
  `cost_center` varchar(10) DEFAULT NULL,
  `production_order_id` bigint(20) unsigned DEFAULT NULL,
  `profit_center` varchar(10) DEFAULT NULL,
  `amount` decimal(18,2) NOT NULL COMMENT 'positif = debit, negatif = kredit',
  `text` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `co_lines_co_document_id_foreign` (`co_document_id`),
  KEY `co_lines_production_order_id_foreign` (`production_order_id`),
  CONSTRAINT `co_lines_co_document_id_foreign` FOREIGN KEY (`co_document_id`) REFERENCES `co_documents` (`id`) ON DELETE CASCADE,
  CONSTRAINT `co_lines_production_order_id_foreign` FOREIGN KEY (`production_order_id`) REFERENCES `production_orders` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `co_lines` WRITE;
/*!40000 ALTER TABLE `co_lines` DISABLE KEYS */;
/*!40000 ALTER TABLE `co_lines` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `company_codes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `company_codes` (
  `code` varchar(4) NOT NULL,
  `name` varchar(255) NOT NULL,
  `currency` varchar(3) NOT NULL DEFAULT 'IDR',
  `controlling_area` varchar(4) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `company_codes` WRITE;
/*!40000 ALTER TABLE `company_codes` DISABLE KEYS */;
INSERT INTO `company_codes` VALUES
('1000','PT Megah Abadi','IDR','1000','2026-11-30 18:00:57','2026-11-30 18:00:57');
/*!40000 ALTER TABLE `company_codes` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `confirmations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `confirmations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `number` varchar(12) NOT NULL,
  `production_order_id` bigint(20) unsigned NOT NULL,
  `yield_qty` decimal(14,3) NOT NULL,
  `final` tinyint(1) NOT NULL DEFAULT 1,
  `qc_purity_ok` tinyint(1) NOT NULL DEFAULT 0,
  `qc_weight_ok` tinyint(1) NOT NULL DEFAULT 0,
  `qc_visual_ok` tinyint(1) NOT NULL DEFAULT 0,
  `qc_avg_weight` decimal(10,3) DEFAULT NULL,
  `qc_note` varchar(255) DEFAULT NULL,
  `gi_material_document_id` bigint(20) unsigned DEFAULT NULL,
  `gr_material_document_id` bigint(20) unsigned DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `confirmations_number_unique` (`number`),
  KEY `confirmations_production_order_id_foreign` (`production_order_id`),
  KEY `confirmations_created_by_foreign` (`created_by`),
  CONSTRAINT `confirmations_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  CONSTRAINT `confirmations_production_order_id_foreign` FOREIGN KEY (`production_order_id`) REFERENCES `production_orders` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `confirmations` WRITE;
/*!40000 ALTER TABLE `confirmations` DISABLE KEYS */;
/*!40000 ALTER TABLE `confirmations` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `cost_center_plans`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cost_center_plans` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `cost_center` varchar(10) NOT NULL,
  `gl_account` varchar(10) NOT NULL,
  `fiscal_year` smallint(5) unsigned NOT NULL,
  `plan_amount` decimal(18,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cost_center_plans_cost_center_gl_account_fiscal_year_unique` (`cost_center`,`gl_account`,`fiscal_year`),
  KEY `cost_center_plans_gl_account_foreign` (`gl_account`),
  CONSTRAINT `cost_center_plans_cost_center_foreign` FOREIGN KEY (`cost_center`) REFERENCES `cost_centers` (`code`),
  CONSTRAINT `cost_center_plans_gl_account_foreign` FOREIGN KEY (`gl_account`) REFERENCES `gl_accounts` (`number`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `cost_center_plans` WRITE;
/*!40000 ALTER TABLE `cost_center_plans` DISABLE KEYS */;
INSERT INTO `cost_center_plans` VALUES
(1,'CC-PROD','400000',2026,50000000.00,'2026-11-30 18:00:57','2026-11-30 18:00:57'),
(2,'CC-PROD','943000',2026,-2000000.00,'2026-11-30 18:00:57','2026-11-30 18:00:57'),
(3,'CC-ADM','476000',2026,2000000.00,'2026-11-30 18:00:57','2026-11-30 18:00:57'),
(4,'CC-GDG','476000',2026,500000.00,'2026-11-30 18:00:57','2026-11-30 18:00:57'),
(5,'CC-SLS','476000',2026,1000000.00,'2026-11-30 18:00:57','2026-11-30 18:00:57');
/*!40000 ALTER TABLE `cost_center_plans` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `cost_centers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cost_centers` (
  `code` varchar(10) NOT NULL,
  `name` varchar(255) NOT NULL,
  `category` varchar(1) NOT NULL COMMENT 'F produksi, H servis, V penjualan, W administrasi',
  `person_responsible` varchar(255) DEFAULT NULL,
  `profit_center` varchar(10) DEFAULT NULL,
  `valid_from` date DEFAULT NULL,
  `valid_to` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`code`),
  KEY `cost_centers_profit_center_foreign` (`profit_center`),
  CONSTRAINT `cost_centers_profit_center_foreign` FOREIGN KEY (`profit_center`) REFERENCES `profit_centers` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `cost_centers` WRITE;
/*!40000 ALTER TABLE `cost_centers` DISABLE KEYS */;
INSERT INTO `cost_centers` VALUES
('CC-ADM','Administrasi','W','Manajer Administrasi','PC-01','2026-01-01','9999-12-31','2026-11-30 18:00:57','2026-11-30 18:00:57'),
('CC-GDG','Gudang','H','Kepala Gudang','PC-01','2026-01-01','9999-12-31','2026-11-30 18:00:57','2026-11-30 18:00:57'),
('CC-PROD','Produksi','F','Kepala Produksi','PC-01','2026-01-01','9999-12-31','2026-11-30 18:00:57','2026-11-30 18:00:57'),
('CC-SLS','Penjualan & Marketing','V','Manajer Penjualan','PC-01','2026-01-01','9999-12-31','2026-11-30 18:00:57','2026-11-30 18:00:57');
/*!40000 ALTER TABLE `cost_centers` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `customers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `customers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(10) NOT NULL,
  `name` varchar(255) NOT NULL,
  `dist_channel` varchar(2) NOT NULL,
  `city` varchar(255) DEFAULT NULL,
  `payment_terms_days` smallint(5) unsigned NOT NULL DEFAULT 30,
  `recon_account` varchar(10) NOT NULL DEFAULT '140000',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `customers_code_unique` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `customers` WRITE;
/*!40000 ALTER TABLE `customers` DISABLE KEYS */;
INSERT INTO `customers` VALUES
(1,'CUST-01','Toko Megah Abadi Pusat','10','Surabaya',30,'140000','2026-11-30 18:00:57','2026-11-30 18:00:57'),
(2,'CUST-02','Toko Megah Abadi Cabang Surabaya','20','Surabaya',30,'140000','2026-11-30 18:00:57','2026-11-30 18:00:57'),
(3,'CUST-03','Reseller Perhiasan Cahaya','10','Sidoarjo',14,'140000','2026-11-30 18:00:57','2026-11-30 18:00:57');
/*!40000 ALTER TABLE `customers` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `deliveries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `deliveries` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `number` varchar(12) NOT NULL,
  `sales_order_id` bigint(20) unsigned NOT NULL,
  `shipping_point` varchar(4) NOT NULL DEFAULT '1000',
  `delivery_date` date NOT NULL,
  `status` varchar(15) NOT NULL DEFAULT 'CREATED' COMMENT 'CREATED, PGI, BILLED',
  `gi_material_document_id` bigint(20) unsigned DEFAULT NULL,
  `pgi_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `deliveries_number_unique` (`number`),
  KEY `deliveries_sales_order_id_foreign` (`sales_order_id`),
  KEY `deliveries_created_by_foreign` (`created_by`),
  CONSTRAINT `deliveries_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  CONSTRAINT `deliveries_sales_order_id_foreign` FOREIGN KEY (`sales_order_id`) REFERENCES `sales_orders` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `deliveries` WRITE;
/*!40000 ALTER TABLE `deliveries` DISABLE KEYS */;
/*!40000 ALTER TABLE `deliveries` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `delivery_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `delivery_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `delivery_id` bigint(20) unsigned NOT NULL,
  `item_no` smallint(5) unsigned NOT NULL,
  `sales_order_item_id` bigint(20) unsigned NOT NULL,
  `material_id` bigint(20) unsigned NOT NULL,
  `qty` decimal(14,3) NOT NULL,
  `uom` varchar(5) NOT NULL,
  `storage_location` varchar(4) NOT NULL,
  `lot_number` varchar(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `delivery_items_delivery_id_foreign` (`delivery_id`),
  KEY `delivery_items_sales_order_item_id_foreign` (`sales_order_item_id`),
  KEY `delivery_items_material_id_foreign` (`material_id`),
  CONSTRAINT `delivery_items_delivery_id_foreign` FOREIGN KEY (`delivery_id`) REFERENCES `deliveries` (`id`) ON DELETE CASCADE,
  CONSTRAINT `delivery_items_material_id_foreign` FOREIGN KEY (`material_id`) REFERENCES `materials` (`id`),
  CONSTRAINT `delivery_items_sales_order_item_id_foreign` FOREIGN KEY (`sales_order_item_id`) REFERENCES `sales_order_items` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `delivery_items` WRITE;
/*!40000 ALTER TABLE `delivery_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `delivery_items` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `document_links`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `document_links` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `source_type` varchar(20) NOT NULL,
  `source_id` bigint(20) unsigned NOT NULL,
  `target_type` varchar(20) NOT NULL,
  `target_id` bigint(20) unsigned NOT NULL,
  `note` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `document_links_source_type_source_id_index` (`source_type`,`source_id`),
  KEY `document_links_target_type_target_id_index` (`target_type`,`target_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `document_links` WRITE;
/*!40000 ALTER TABLE `document_links` DISABLE KEYS */;
/*!40000 ALTER TABLE `document_links` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `fi_document_lines`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `fi_document_lines` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `fi_document_id` bigint(20) unsigned NOT NULL,
  `line_no` smallint(5) unsigned NOT NULL,
  `gl_account` varchar(10) NOT NULL,
  `dc` char(1) NOT NULL COMMENT 'D = debit, C = kredit',
  `amount` decimal(18,2) NOT NULL,
  `vendor_id` bigint(20) unsigned DEFAULT NULL,
  `customer_id` bigint(20) unsigned DEFAULT NULL,
  `material_id` bigint(20) unsigned DEFAULT NULL,
  `cost_center` varchar(10) DEFAULT NULL,
  `profit_center` varchar(10) DEFAULT NULL,
  `production_order_id` bigint(20) unsigned DEFAULT NULL,
  `text` varchar(255) DEFAULT NULL,
  `is_open_item` tinyint(1) NOT NULL DEFAULT 0,
  `due_date` date DEFAULT NULL,
  `clearing_document_id` bigint(20) unsigned DEFAULT NULL,
  `cleared_at` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fi_document_lines_fi_document_id_foreign` (`fi_document_id`),
  KEY `fi_document_lines_vendor_id_foreign` (`vendor_id`),
  KEY `fi_document_lines_customer_id_foreign` (`customer_id`),
  KEY `fi_document_lines_material_id_foreign` (`material_id`),
  KEY `fi_document_lines_gl_account_foreign` (`gl_account`),
  CONSTRAINT `fi_document_lines_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`),
  CONSTRAINT `fi_document_lines_fi_document_id_foreign` FOREIGN KEY (`fi_document_id`) REFERENCES `fi_documents` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fi_document_lines_gl_account_foreign` FOREIGN KEY (`gl_account`) REFERENCES `gl_accounts` (`number`),
  CONSTRAINT `fi_document_lines_material_id_foreign` FOREIGN KEY (`material_id`) REFERENCES `materials` (`id`),
  CONSTRAINT `fi_document_lines_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `fi_document_lines` WRITE;
/*!40000 ALTER TABLE `fi_document_lines` DISABLE KEYS */;
INSERT INTO `fi_document_lines` VALUES
(1,1,1,'300000','D',19500000.00,NULL,NULL,1,NULL,'PC-01',NULL,'Saldo awal RM-1001',0,NULL,NULL,NULL,'2026-11-30 18:00:59','2026-11-30 18:00:59'),
(2,1,2,'300000','D',9000000.00,NULL,NULL,2,NULL,'PC-02',NULL,'Saldo awal RM-1002',0,NULL,NULL,NULL,'2026-11-30 18:00:59','2026-11-30 18:00:59'),
(3,1,3,'300000','D',250000.00,NULL,NULL,3,NULL,'PC-01',NULL,'Saldo awal RM-1003',0,NULL,NULL,NULL,'2026-11-30 18:00:59','2026-11-30 18:00:59'),
(4,1,4,'300000','D',750000.00,NULL,NULL,4,NULL,'PC-01',NULL,'Saldo awal RM-1004',0,NULL,NULL,NULL,'2026-11-30 18:00:59','2026-11-30 18:00:59'),
(5,1,5,'300000','D',1000000.00,NULL,NULL,5,NULL,'PC-01',NULL,'Saldo awal RM-1005',0,NULL,NULL,NULL,'2026-11-30 18:00:59','2026-11-30 18:00:59'),
(6,1,6,'310000','D',700000.00,NULL,NULL,7,NULL,'PC-01',NULL,'Saldo awal SC-2002',0,NULL,NULL,NULL,'2026-11-30 18:00:59','2026-11-30 18:00:59'),
(7,1,7,'792000','D',1475000.00,NULL,NULL,9,NULL,'PC-02',NULL,'Saldo awal FG-3002',0,NULL,NULL,NULL,'2026-11-30 18:00:59','2026-11-30 18:00:59'),
(8,1,8,'390000','C',32675000.00,NULL,NULL,NULL,NULL,NULL,NULL,'Saldo awal persediaan',0,NULL,NULL,NULL,'2026-11-30 18:00:59','2026-11-30 18:00:59'),
(9,2,1,'113100','D',500000000.00,NULL,NULL,NULL,NULL,NULL,NULL,'Saldo awal Bank',0,NULL,NULL,NULL,'2026-11-30 18:00:59','2026-11-30 18:00:59'),
(10,2,2,'390000','C',500000000.00,NULL,NULL,NULL,NULL,NULL,NULL,'Modal disetor',0,NULL,NULL,NULL,'2026-11-30 18:00:59','2026-11-30 18:00:59');
/*!40000 ALTER TABLE `fi_document_lines` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `fi_documents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `fi_documents` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `number` varchar(12) NOT NULL,
  `fiscal_year` smallint(5) unsigned NOT NULL,
  `company_code` varchar(4) NOT NULL DEFAULT '1000',
  `doc_type` varchar(2) NOT NULL COMMENT 'WE GR, WA GI, RE invoice, KR vendor, KZ bayar vendor, RV billing, DZ terima bayar',
  `posting_date` date NOT NULL,
  `reference` varchar(255) DEFAULT NULL,
  `header_text` varchar(255) DEFAULT NULL,
  `source_type` varchar(20) DEFAULT NULL,
  `source_id` bigint(20) unsigned DEFAULT NULL,
  `total` decimal(18,2) NOT NULL DEFAULT 0.00,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `fi_documents_number_fiscal_year_unique` (`number`,`fiscal_year`),
  KEY `fi_documents_created_by_foreign` (`created_by`),
  CONSTRAINT `fi_documents_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `fi_documents` WRITE;
/*!40000 ALTER TABLE `fi_documents` DISABLE KEYS */;
INSERT INTO `fi_documents` VALUES
(1,'100000001',2026,'1000','SA','2026-11-30','5000000001','Saldo awal persediaan','MAT',1,32675000.00,NULL,'2026-11-30 18:00:59','2026-11-30 18:00:59'),
(2,'100000002',2026,'1000','SA','2026-11-30',NULL,'Saldo awal bank',NULL,NULL,500000000.00,NULL,'2026-11-30 18:00:59','2026-11-30 18:00:59');
/*!40000 ALTER TABLE `fi_documents` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `gl_accounts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `gl_accounts` (
  `number` varchar(10) NOT NULL,
  `name` varchar(255) NOT NULL,
  `type` varchar(2) NOT NULL COMMENT 'BS = neraca, PL = laba rugi',
  `cost_element` varchar(10) DEFAULT NULL COMMENT 'primer, sekunder, pendapatan',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `gl_accounts` WRITE;
/*!40000 ALTER TABLE `gl_accounts` DISABLE KEYS */;
INSERT INTO `gl_accounts` VALUES
('113100','Bank','BS',NULL,'2026-11-30 18:00:57','2026-11-30 18:00:57'),
('140000','Piutang Usaha','BS',NULL,'2026-11-30 18:00:57','2026-11-30 18:00:57'),
('154000','PPN Masukan','BS',NULL,'2026-11-30 18:00:57','2026-11-30 18:00:57'),
('160000','Hutang Usaha','BS',NULL,'2026-11-30 18:00:57','2026-11-30 18:00:57'),
('175000','PPN Keluaran','BS',NULL,'2026-11-30 18:00:57','2026-11-30 18:00:57'),
('191100','GR/IR Clearing','BS',NULL,'2026-11-30 18:00:57','2026-11-30 18:00:57'),
('300000','Persediaan Bahan Baku','BS',NULL,'2026-11-30 18:00:57','2026-11-30 18:00:57'),
('310000','Persediaan Semi Komponen','BS',NULL,'2026-11-30 18:00:57','2026-11-30 18:00:57'),
('390000','Modal / Saldo Awal','BS',NULL,'2026-11-30 18:00:57','2026-11-30 18:00:57'),
('400000','Biaya Pemakaian Bahan','PL','primer','2026-11-30 18:00:57','2026-11-30 18:00:57'),
('476000','Biaya Perlengkapan Kantor','PL','primer','2026-11-30 18:00:57','2026-11-30 18:00:57'),
('500000','Harga Pokok Penjualan','PL','primer','2026-11-30 18:00:57','2026-11-30 18:00:57'),
('792000','Persediaan Barang Jadi','BS',NULL,'2026-11-30 18:00:57','2026-11-30 18:00:57'),
('800000','Pendapatan Penjualan','PL','pendapatan','2026-11-30 18:00:57','2026-11-30 18:00:57'),
('895000','Output Produksi (lawan GR FG/SC)','PL','primer','2026-11-30 18:00:57','2026-11-30 18:00:57'),
('943000','Alokasi Ongkos Produksi','CO','sekunder','2026-11-30 18:00:57','2026-11-30 18:00:57');
/*!40000 ALTER TABLE `gl_accounts` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `invoice_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `invoice_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `invoice_id` bigint(20) unsigned NOT NULL,
  `item_no` smallint(5) unsigned NOT NULL,
  `purchase_order_item_id` bigint(20) unsigned DEFAULT NULL,
  `material_id` bigint(20) unsigned DEFAULT NULL,
  `qty` decimal(14,3) DEFAULT NULL,
  `amount` decimal(18,2) NOT NULL,
  `gl_account` varchar(10) NOT NULL,
  `cost_center` varchar(10) DEFAULT NULL,
  `text` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `invoice_items_invoice_id_foreign` (`invoice_id`),
  KEY `invoice_items_purchase_order_item_id_foreign` (`purchase_order_item_id`),
  KEY `invoice_items_material_id_foreign` (`material_id`),
  CONSTRAINT `invoice_items_invoice_id_foreign` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE CASCADE,
  CONSTRAINT `invoice_items_material_id_foreign` FOREIGN KEY (`material_id`) REFERENCES `materials` (`id`),
  CONSTRAINT `invoice_items_purchase_order_item_id_foreign` FOREIGN KEY (`purchase_order_item_id`) REFERENCES `purchase_order_items` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `invoice_items` WRITE;
/*!40000 ALTER TABLE `invoice_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `invoice_items` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `invoices`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `invoices` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `number` varchar(12) NOT NULL,
  `type` varchar(5) NOT NULL COMMENT 'MIRO = invoice logistik, FB60 = invoice non-stok',
  `vendor_id` bigint(20) unsigned NOT NULL,
  `purchase_order_id` bigint(20) unsigned DEFAULT NULL,
  `invoice_date` date NOT NULL,
  `posting_date` date NOT NULL,
  `reference` varchar(255) DEFAULT NULL,
  `text` varchar(255) DEFAULT NULL,
  `net_amount` decimal(18,2) NOT NULL,
  `tax_amount` decimal(18,2) NOT NULL,
  `gross_amount` decimal(18,2) NOT NULL,
  `fi_document_id` bigint(20) unsigned DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `invoices_number_unique` (`number`),
  KEY `invoices_vendor_id_foreign` (`vendor_id`),
  KEY `invoices_purchase_order_id_foreign` (`purchase_order_id`),
  KEY `invoices_created_by_foreign` (`created_by`),
  CONSTRAINT `invoices_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  CONSTRAINT `invoices_purchase_order_id_foreign` FOREIGN KEY (`purchase_order_id`) REFERENCES `purchase_orders` (`id`),
  CONSTRAINT `invoices_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `invoices` WRITE;
/*!40000 ALTER TABLE `invoices` DISABLE KEYS */;
/*!40000 ALTER TABLE `invoices` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `material_document_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `material_document_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `material_document_id` bigint(20) unsigned NOT NULL,
  `item_no` smallint(5) unsigned NOT NULL,
  `material_id` bigint(20) unsigned NOT NULL,
  `movement_type` varchar(3) NOT NULL,
  `qty` decimal(14,3) NOT NULL,
  `uom` varchar(5) NOT NULL,
  `storage_location` varchar(4) NOT NULL,
  `lot_number` varchar(20) DEFAULT NULL,
  `amount` decimal(18,2) NOT NULL,
  `purchase_order_item_id` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `material_document_items_material_document_id_foreign` (`material_document_id`),
  KEY `material_document_items_material_id_foreign` (`material_id`),
  KEY `material_document_items_purchase_order_item_id_foreign` (`purchase_order_item_id`),
  CONSTRAINT `material_document_items_material_document_id_foreign` FOREIGN KEY (`material_document_id`) REFERENCES `material_documents` (`id`) ON DELETE CASCADE,
  CONSTRAINT `material_document_items_material_id_foreign` FOREIGN KEY (`material_id`) REFERENCES `materials` (`id`),
  CONSTRAINT `material_document_items_purchase_order_item_id_foreign` FOREIGN KEY (`purchase_order_item_id`) REFERENCES `purchase_order_items` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `material_document_items` WRITE;
/*!40000 ALTER TABLE `material_document_items` DISABLE KEYS */;
INSERT INTO `material_document_items` VALUES
(1,1,1,1,'561',10.000,'g','0001','RM-2611-0001',19500000.00,NULL,'2026-11-30 18:00:59','2026-11-30 18:00:59'),
(2,1,2,2,'561',500.000,'g','0001','RM-2611-0002',9000000.00,NULL,'2026-11-30 18:00:59','2026-11-30 18:00:59'),
(3,1,3,3,'561',10.000,'g','0001','RM-2611-0003',250000.00,NULL,'2026-11-30 18:00:59','2026-11-30 18:00:59'),
(4,1,4,4,'561',50.000,'pcs','0001','RM-2611-0004',750000.00,NULL,'2026-11-30 18:00:59','2026-11-30 18:00:59'),
(5,1,5,5,'561',100.000,'pcs','0001','RM-2611-0005',1000000.00,NULL,'2026-11-30 18:00:59','2026-11-30 18:00:59'),
(6,1,6,7,'561',20.000,'pcs','0002','SC-2611-0001',700000.00,NULL,'2026-11-30 18:00:59','2026-11-30 18:00:59'),
(7,1,7,9,'561',5.000,'pcs','0003','FG-2611-0001',1475000.00,NULL,'2026-11-30 18:00:59','2026-11-30 18:00:59');
/*!40000 ALTER TABLE `material_document_items` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `material_documents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `material_documents` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `number` varchar(12) NOT NULL,
  `fiscal_year` smallint(5) unsigned NOT NULL,
  `movement_type` varchar(3) NOT NULL COMMENT '101 GR, 261 GI produksi, 601 GI delivery, 561 saldo awal',
  `posting_date` date NOT NULL,
  `ref_type` varchar(20) DEFAULT NULL COMMENT 'PO, PRODUCTION_ORDER, DELIVERY',
  `ref_id` bigint(20) unsigned DEFAULT NULL,
  `header_text` varchar(255) DEFAULT NULL,
  `fi_document_id` bigint(20) unsigned DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `material_documents_number_unique` (`number`),
  KEY `material_documents_created_by_foreign` (`created_by`),
  CONSTRAINT `material_documents_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `material_documents` WRITE;
/*!40000 ALTER TABLE `material_documents` DISABLE KEYS */;
INSERT INTO `material_documents` VALUES
(1,'5000000001',2026,'561','2026-11-30',NULL,NULL,'Saldo awal stok',1,NULL,'2026-11-30 18:00:59','2026-11-30 18:00:59');
/*!40000 ALTER TABLE `material_documents` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `material_uoms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `material_uoms` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `material_id` bigint(20) unsigned NOT NULL,
  `uom` varchar(5) NOT NULL,
  `to_base` decimal(14,6) NOT NULL COMMENT '1 uom alternatif = x uom dasar',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `material_uoms_material_id_uom_unique` (`material_id`,`uom`),
  CONSTRAINT `material_uoms_material_id_foreign` FOREIGN KEY (`material_id`) REFERENCES `materials` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `material_uoms` WRITE;
/*!40000 ALTER TABLE `material_uoms` DISABLE KEYS */;
INSERT INTO `material_uoms` VALUES
(1,4,'ct',6.666667,'2026-11-30 18:00:57','2026-11-30 18:00:57');
/*!40000 ALTER TABLE `material_uoms` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `materials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `materials` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(10) NOT NULL,
  `name` varchar(255) NOT NULL,
  `type` varchar(2) NOT NULL COMMENT 'RM = ROH, SC = HALB, FG = FERT',
  `base_uom` varchar(5) NOT NULL,
  `material_group` varchar(20) DEFAULT NULL,
  `gross_weight` decimal(12,3) DEFAULT NULL COMMENT 'gram',
  `net_weight` decimal(12,3) DEFAULT NULL COMMENT 'gram',
  `purity` decimal(6,4) DEFAULT NULL COMMENT 'kadar, 0.75 = 18K',
  `storage_location` varchar(4) NOT NULL,
  `profit_center` varchar(10) DEFAULT NULL,
  `sales_price` decimal(18,2) DEFAULT NULL,
  `purchasing_group` varchar(3) DEFAULT NULL,
  `procurement_type` varchar(1) NOT NULL DEFAULT 'F' COMMENT 'F = beli, E = produksi sendiri',
  `mrp_type` varchar(2) NOT NULL DEFAULT 'PD',
  `lot_size` varchar(2) NOT NULL DEFAULT 'EX',
  `planned_delivery_days` smallint(5) unsigned NOT NULL DEFAULT 0,
  `production_days` smallint(5) unsigned NOT NULL DEFAULT 0,
  `safety_stock` decimal(12,3) NOT NULL DEFAULT 0.000,
  `price_control` varchar(1) NOT NULL DEFAULT 'V',
  `moving_price` decimal(18,2) NOT NULL DEFAULT 0.00,
  `valuated_qty` decimal(18,3) NOT NULL DEFAULT 0.000,
  `valuated_value` decimal(18,2) NOT NULL DEFAULT 0.00,
  `stock_account` varchar(10) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `materials_code_unique` (`code`),
  KEY `materials_storage_location_foreign` (`storage_location`),
  KEY `materials_profit_center_foreign` (`profit_center`),
  KEY `materials_stock_account_foreign` (`stock_account`),
  CONSTRAINT `materials_profit_center_foreign` FOREIGN KEY (`profit_center`) REFERENCES `profit_centers` (`code`),
  CONSTRAINT `materials_stock_account_foreign` FOREIGN KEY (`stock_account`) REFERENCES `gl_accounts` (`number`),
  CONSTRAINT `materials_storage_location_foreign` FOREIGN KEY (`storage_location`) REFERENCES `storage_locations` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `materials` WRITE;
/*!40000 ALTER TABLE `materials` DISABLE KEYS */;
INSERT INTO `materials` VALUES
(1,'RM-1001','Emas Murni 24K (99,9%)','RM','g','LOGAM-EMAS',NULL,NULL,0.9990,'0001','PC-01',NULL,'B01','F','PD','EX',3,0,0.000,'V',1950000.00,10.000,19500000.00,'300000','2026-11-30 18:00:57','2026-11-30 18:00:59'),
(2,'RM-1002','Perak Murni 999','RM','g','LOGAM-PERAK',NULL,NULL,0.9990,'0001','PC-02',NULL,'B01','F','PD','EX',3,0,0.000,'V',18000.00,500.000,9000000.00,'300000','2026-11-30 18:00:57','2026-11-30 18:00:59'),
(3,'RM-1003','Paduan Logam (alloy)','RM','g','LOGAM-PADUAN',NULL,NULL,NULL,'0001','PC-01',NULL,'B01','F','PD','EX',3,0,0.000,'V',25000.00,10.000,250000.00,'300000','2026-11-30 18:00:57','2026-11-30 18:00:59'),
(4,'RM-1004','Batu Zirkonia 3 mm','RM','pcs','BATU',0.030,0.030,NULL,'0001','PC-01',NULL,'B01','F','PD','EX',7,0,0.000,'V',15000.00,50.000,750000.00,'300000','2026-11-30 18:00:57','2026-11-30 18:00:59'),
(5,'RM-1005','Kotak Perhiasan','RM','pcs','KEMASAN',NULL,NULL,NULL,'0001','PC-01',NULL,'B01','F','PD','EX',5,0,0.000,'V',10000.00,100.000,1000000.00,'300000','2026-11-30 18:00:57','2026-11-30 18:00:59'),
(6,'SC-2001','Rantai Emas 18K','SC','g','SEMI-RANTAI',NULL,NULL,0.7500,'0002','PC-01',NULL,NULL,'E','PD','EX',0,2,0.000,'V',0.00,0.000,0.00,'310000','2026-11-30 18:00:57','2026-11-30 18:00:57'),
(7,'SC-2002','Kait / Pengunci','SC','pcs','SEMI-FINDINGS',NULL,NULL,NULL,'0002','PC-01',NULL,'B01','F','PD','EX',5,0,0.000,'V',35000.00,20.000,700000.00,'310000','2026-11-30 18:00:57','2026-11-30 18:00:59'),
(8,'FG-3001','Cincin Emas 18K Zirkonia 3 g','FG','pcs','FG-CINCIN',3.030,3.030,0.7500,'0003','PC-01',5500000.00,NULL,'E','PD','EX',0,3,0.000,'V',0.00,0.000,0.00,'792000','2026-11-30 18:00:57','2026-11-30 18:00:57'),
(9,'FG-3002','Kalung Perak 925 10 g','FG','pcs','FG-KALUNG',10.000,10.000,0.9250,'0003','PC-02',450000.00,NULL,'E','PD','EX',0,3,0.000,'V',295000.00,5.000,1475000.00,'792000','2026-11-30 18:00:57','2026-11-30 18:00:59'),
(10,'FG-3003','Gelang Emas 18K 5 g','FG','pcs','FG-GELANG',5.000,5.000,0.7500,'0003','PC-01',9200000.00,NULL,'E','PD','EX',0,3,0.000,'V',0.00,0.000,0.00,'792000','2026-11-30 18:00:57','2026-11-30 18:00:57');
/*!40000 ALTER TABLE `materials` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES
(1,'0001_01_01_000000_create_users_table',1),
(2,'0001_01_01_000001_create_cache_table',1),
(3,'2026_11_30_000001_create_organisasi_tables',1),
(4,'2026_11_30_000002_create_master_data_tables',1),
(5,'2026_11_30_000003_create_mm_tables',1),
(6,'2026_11_30_000004_create_sd_tables',1),
(7,'2026_11_30_000005_create_pp_tables',1),
(8,'2026_11_30_000006_create_fico_tables',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `number_ranges`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `number_ranges` (
  `object` varchar(20) NOT NULL,
  `description` varchar(255) NOT NULL,
  `prefix` varchar(10) NOT NULL DEFAULT '',
  `current_number` bigint(20) unsigned NOT NULL,
  `pad_length` tinyint(3) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`object`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `number_ranges` WRITE;
/*!40000 ALTER TABLE `number_ranges` DISABLE KEYS */;
INSERT INTO `number_ranges` VALUES
('BIL','Billing Document','',90000000,0,'2026-11-30 18:00:57','2026-11-30 18:00:57'),
('CNF','Confirmation','CNF',0,6,'2026-11-30 18:00:57','2026-11-30 18:00:57'),
('CO','Dokumen CO','',200000000,0,'2026-11-30 18:00:57','2026-11-30 18:00:57'),
('DLV','Outbound Delivery','',80000000,0,'2026-11-30 18:00:57','2026-11-30 18:00:57'),
('FI','Dokumen FI','',100000002,0,'2026-11-30 18:00:57','2026-11-30 18:00:59'),
('INV','Invoice (MIRO/FB60)','',5100000000,0,'2026-11-30 18:00:57','2026-11-30 18:00:57'),
('LOT-FG','Lot barang jadi','',1,4,'2026-11-30 18:00:57','2026-11-30 18:00:59'),
('LOT-RM','Lot bahan baku','',5,4,'2026-11-30 18:00:57','2026-11-30 18:00:59'),
('LOT-SC','Lot semi komponen','',1,4,'2026-11-30 18:00:57','2026-11-30 18:00:59'),
('MATDOC','Material Document','',5000000001,0,'2026-11-30 18:00:57','2026-11-30 18:00:59'),
('PLO','Planned Order','PLO-',0,6,'2026-11-30 18:00:57','2026-11-30 18:00:57'),
('PO','Purchase Order','',4500000000,0,'2026-11-30 18:00:57','2026-11-30 18:00:57'),
('PR','Purchase Requisition','',10000000,0,'2026-11-30 18:00:57','2026-11-30 18:00:57'),
('PRD','Production Order','PRD',1000000,0,'2026-11-30 18:00:57','2026-11-30 18:00:57'),
('SO','Sales Order','',1000000,0,'2026-11-30 18:00:57','2026-11-30 18:00:57');
/*!40000 ALTER TABLE `number_ranges` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `payments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `type` varchar(10) NOT NULL COMMENT 'VENDOR (F-53) atau CUSTOMER (F-28)',
  `vendor_id` bigint(20) unsigned DEFAULT NULL,
  `customer_id` bigint(20) unsigned DEFAULT NULL,
  `amount` decimal(18,2) NOT NULL,
  `bank_account` varchar(10) NOT NULL DEFAULT '113100',
  `posting_date` date NOT NULL,
  `fi_document_id` bigint(20) unsigned NOT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `payments_vendor_id_foreign` (`vendor_id`),
  KEY `payments_customer_id_foreign` (`customer_id`),
  KEY `payments_fi_document_id_foreign` (`fi_document_id`),
  KEY `payments_created_by_foreign` (`created_by`),
  CONSTRAINT `payments_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  CONSTRAINT `payments_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`),
  CONSTRAINT `payments_fi_document_id_foreign` FOREIGN KEY (`fi_document_id`) REFERENCES `fi_documents` (`id`),
  CONSTRAINT `payments_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `planned_orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `planned_orders` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `number` varchar(12) NOT NULL,
  `material_id` bigint(20) unsigned NOT NULL,
  `qty` decimal(14,3) NOT NULL,
  `uom` varchar(5) NOT NULL,
  `start_date` date NOT NULL,
  `finish_date` date NOT NULL,
  `sales_order_item_id` bigint(20) unsigned DEFAULT NULL,
  `parent_production_order_id` bigint(20) unsigned DEFAULT NULL,
  `status` varchar(12) NOT NULL DEFAULT 'OPEN' COMMENT 'OPEN, CONVERTED',
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `planned_orders_number_unique` (`number`),
  KEY `planned_orders_material_id_foreign` (`material_id`),
  KEY `planned_orders_sales_order_item_id_foreign` (`sales_order_item_id`),
  KEY `planned_orders_created_by_foreign` (`created_by`),
  CONSTRAINT `planned_orders_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  CONSTRAINT `planned_orders_material_id_foreign` FOREIGN KEY (`material_id`) REFERENCES `materials` (`id`),
  CONSTRAINT `planned_orders_sales_order_item_id_foreign` FOREIGN KEY (`sales_order_item_id`) REFERENCES `sales_order_items` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `planned_orders` WRITE;
/*!40000 ALTER TABLE `planned_orders` DISABLE KEYS */;
/*!40000 ALTER TABLE `planned_orders` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `plants`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `plants` (
  `code` varchar(4) NOT NULL,
  `name` varchar(255) NOT NULL,
  `company_code` varchar(4) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`code`),
  KEY `plants_company_code_foreign` (`company_code`),
  CONSTRAINT `plants_company_code_foreign` FOREIGN KEY (`company_code`) REFERENCES `company_codes` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `plants` WRITE;
/*!40000 ALTER TABLE `plants` DISABLE KEYS */;
INSERT INTO `plants` VALUES
('1000','Pabrik Perhiasan','1000','2026-11-30 18:00:57','2026-11-30 18:00:57');
/*!40000 ALTER TABLE `plants` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `production_order_components`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `production_order_components` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `production_order_id` bigint(20) unsigned NOT NULL,
  `item_no` smallint(5) unsigned NOT NULL,
  `material_id` bigint(20) unsigned NOT NULL,
  `required_qty` decimal(14,3) NOT NULL,
  `withdrawn_qty` decimal(14,3) NOT NULL DEFAULT 0.000,
  `uom` varchar(5) NOT NULL,
  `storage_location` varchar(4) NOT NULL,
  `formula` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `production_order_components_production_order_id_foreign` (`production_order_id`),
  KEY `production_order_components_material_id_foreign` (`material_id`),
  CONSTRAINT `production_order_components_material_id_foreign` FOREIGN KEY (`material_id`) REFERENCES `materials` (`id`),
  CONSTRAINT `production_order_components_production_order_id_foreign` FOREIGN KEY (`production_order_id`) REFERENCES `production_orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `production_order_components` WRITE;
/*!40000 ALTER TABLE `production_order_components` DISABLE KEYS */;
/*!40000 ALTER TABLE `production_order_components` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `production_orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `production_orders` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `number` varchar(12) NOT NULL,
  `order_type` varchar(4) NOT NULL DEFAULT 'PP01',
  `material_id` bigint(20) unsigned NOT NULL,
  `qty` decimal(14,3) NOT NULL,
  `uom` varchar(5) NOT NULL,
  `start_date` date NOT NULL,
  `finish_date` date NOT NULL,
  `planned_order_id` bigint(20) unsigned DEFAULT NULL,
  `sales_order_item_id` bigint(20) unsigned DEFAULT NULL,
  `parent_production_order_id` bigint(20) unsigned DEFAULT NULL,
  `cost_center` varchar(10) NOT NULL DEFAULT 'CC-PROD',
  `status` varchar(10) NOT NULL DEFAULT 'CRTD' COMMENT 'CRTD, REL, CNF, TECO',
  `confirmed_qty` decimal(14,3) NOT NULL DEFAULT 0.000,
  `material_cost` decimal(18,2) NOT NULL DEFAULT 0.00,
  `activity_cost` decimal(18,2) NOT NULL DEFAULT 0.00,
  `lot_number` varchar(20) DEFAULT NULL,
  `released_at` timestamp NULL DEFAULT NULL,
  `confirmed_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `production_orders_number_unique` (`number`),
  KEY `production_orders_material_id_foreign` (`material_id`),
  KEY `production_orders_planned_order_id_foreign` (`planned_order_id`),
  KEY `production_orders_sales_order_item_id_foreign` (`sales_order_item_id`),
  KEY `production_orders_created_by_foreign` (`created_by`),
  CONSTRAINT `production_orders_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  CONSTRAINT `production_orders_material_id_foreign` FOREIGN KEY (`material_id`) REFERENCES `materials` (`id`),
  CONSTRAINT `production_orders_planned_order_id_foreign` FOREIGN KEY (`planned_order_id`) REFERENCES `planned_orders` (`id`),
  CONSTRAINT `production_orders_sales_order_item_id_foreign` FOREIGN KEY (`sales_order_item_id`) REFERENCES `sales_order_items` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `production_orders` WRITE;
/*!40000 ALTER TABLE `production_orders` DISABLE KEYS */;
/*!40000 ALTER TABLE `production_orders` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `profit_centers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `profit_centers` (
  `code` varchar(10) NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `profit_centers` WRITE;
/*!40000 ALTER TABLE `profit_centers` DISABLE KEYS */;
INSERT INTO `profit_centers` VALUES
('PC-01','Perhiasan Emas',NULL,NULL),
('PC-02','Perhiasan Perak',NULL,NULL);
/*!40000 ALTER TABLE `profit_centers` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `purchase_order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `purchase_order_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `purchase_order_id` bigint(20) unsigned NOT NULL,
  `item_no` smallint(5) unsigned NOT NULL,
  `material_id` bigint(20) unsigned NOT NULL,
  `purchase_requisition_id` bigint(20) unsigned DEFAULT NULL,
  `order_qty` decimal(14,3) NOT NULL COMMENT 'dalam uom pesanan',
  `order_uom` varchar(5) NOT NULL,
  `qty` decimal(14,3) NOT NULL COMMENT 'dalam uom dasar',
  `uom` varchar(5) NOT NULL,
  `price` decimal(18,2) NOT NULL COMMENT 'per uom dasar',
  `net_value` decimal(18,2) NOT NULL,
  `storage_location` varchar(4) NOT NULL,
  `delivery_date` date NOT NULL,
  `received_qty` decimal(14,3) NOT NULL DEFAULT 0.000,
  `invoiced_qty` decimal(14,3) NOT NULL DEFAULT 0.000,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `purchase_order_items_purchase_order_id_foreign` (`purchase_order_id`),
  KEY `purchase_order_items_material_id_foreign` (`material_id`),
  KEY `purchase_order_items_purchase_requisition_id_foreign` (`purchase_requisition_id`),
  CONSTRAINT `purchase_order_items_material_id_foreign` FOREIGN KEY (`material_id`) REFERENCES `materials` (`id`),
  CONSTRAINT `purchase_order_items_purchase_order_id_foreign` FOREIGN KEY (`purchase_order_id`) REFERENCES `purchase_orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `purchase_order_items_purchase_requisition_id_foreign` FOREIGN KEY (`purchase_requisition_id`) REFERENCES `purchase_requisitions` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `purchase_order_items` WRITE;
/*!40000 ALTER TABLE `purchase_order_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `purchase_order_items` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `purchase_orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `purchase_orders` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `number` varchar(12) NOT NULL,
  `vendor_id` bigint(20) unsigned NOT NULL,
  `doc_date` date NOT NULL,
  `purch_org` varchar(4) NOT NULL DEFAULT '1000',
  `purch_group` varchar(3) NOT NULL DEFAULT 'B01',
  `company_code` varchar(4) NOT NULL DEFAULT '1000',
  `net_value` decimal(18,2) NOT NULL DEFAULT 0.00,
  `status` varchar(20) NOT NULL DEFAULT 'OPEN' COMMENT 'OPEN, PARTIAL, RECEIVED, INVOICED, PAID',
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `purchase_orders_number_unique` (`number`),
  KEY `purchase_orders_vendor_id_foreign` (`vendor_id`),
  KEY `purchase_orders_created_by_foreign` (`created_by`),
  CONSTRAINT `purchase_orders_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  CONSTRAINT `purchase_orders_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `purchase_orders` WRITE;
/*!40000 ALTER TABLE `purchase_orders` DISABLE KEYS */;
/*!40000 ALTER TABLE `purchase_orders` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `purchase_requisitions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `purchase_requisitions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `number` varchar(12) NOT NULL,
  `material_id` bigint(20) unsigned NOT NULL,
  `qty` decimal(14,3) NOT NULL,
  `uom` varchar(5) NOT NULL,
  `delivery_date` date NOT NULL,
  `purchasing_group` varchar(3) NOT NULL DEFAULT 'B01',
  `production_order_id` bigint(20) unsigned DEFAULT NULL COMMENT 'sumber kebutuhan (I2)',
  `status` varchar(12) NOT NULL DEFAULT 'OPEN' COMMENT 'OPEN, ORDERED',
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `purchase_requisitions_number_unique` (`number`),
  KEY `purchase_requisitions_material_id_foreign` (`material_id`),
  KEY `purchase_requisitions_created_by_foreign` (`created_by`),
  CONSTRAINT `purchase_requisitions_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  CONSTRAINT `purchase_requisitions_material_id_foreign` FOREIGN KEY (`material_id`) REFERENCES `materials` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `purchase_requisitions` WRITE;
/*!40000 ALTER TABLE `purchase_requisitions` DISABLE KEYS */;
/*!40000 ALTER TABLE `purchase_requisitions` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `sales_order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sales_order_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `sales_order_id` bigint(20) unsigned NOT NULL,
  `item_no` smallint(5) unsigned NOT NULL,
  `material_id` bigint(20) unsigned NOT NULL,
  `qty` decimal(14,3) NOT NULL,
  `uom` varchar(5) NOT NULL,
  `price` decimal(18,2) NOT NULL,
  `net_value` decimal(18,2) NOT NULL,
  `confirmed_qty` decimal(14,3) NOT NULL DEFAULT 0.000,
  `requirement_qty` decimal(14,3) NOT NULL DEFAULT 0.000 COMMENT 'kekurangan yang diteruskan ke PP (I1)',
  `delivered_qty` decimal(14,3) NOT NULL DEFAULT 0.000,
  `billed_qty` decimal(14,3) NOT NULL DEFAULT 0.000,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sales_order_items_sales_order_id_foreign` (`sales_order_id`),
  KEY `sales_order_items_material_id_foreign` (`material_id`),
  CONSTRAINT `sales_order_items_material_id_foreign` FOREIGN KEY (`material_id`) REFERENCES `materials` (`id`),
  CONSTRAINT `sales_order_items_sales_order_id_foreign` FOREIGN KEY (`sales_order_id`) REFERENCES `sales_orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `sales_order_items` WRITE;
/*!40000 ALTER TABLE `sales_order_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `sales_order_items` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `sales_orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sales_orders` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `number` varchar(12) NOT NULL,
  `order_type` varchar(4) NOT NULL DEFAULT 'OR',
  `customer_id` bigint(20) unsigned NOT NULL,
  `sales_org` varchar(4) NOT NULL DEFAULT '1000',
  `dist_channel` varchar(2) NOT NULL,
  `division` varchar(2) NOT NULL DEFAULT '00',
  `cust_reference` varchar(255) DEFAULT NULL,
  `doc_date` date NOT NULL,
  `req_delivery_date` date NOT NULL,
  `net_value` decimal(18,2) NOT NULL DEFAULT 0.00,
  `tax_amount` decimal(18,2) NOT NULL DEFAULT 0.00,
  `status` varchar(25) NOT NULL DEFAULT 'OPEN' COMMENT 'CONFIRMED, WAITING_PRODUCTION, PARTIALLY_DELIVERED, DELIVERED, BILLED, COMPLETED',
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sales_orders_number_unique` (`number`),
  KEY `sales_orders_customer_id_foreign` (`customer_id`),
  KEY `sales_orders_created_by_foreign` (`created_by`),
  CONSTRAINT `sales_orders_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  CONSTRAINT `sales_orders_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `sales_orders` WRITE;
/*!40000 ALTER TABLE `sales_orders` DISABLE KEYS */;
/*!40000 ALTER TABLE `sales_orders` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `settings` (
  `key` varchar(50) NOT NULL,
  `value` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES
('client','100','Client login',NULL,NULL),
('company_name','PT Megah Abadi','Nama perusahaan',NULL,NULL),
('tax_rate','11','Tarif PPN (%) untuk PO, invoice, dan billing',NULL,NULL);
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `stock_lots`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `stock_lots` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `material_id` bigint(20) unsigned NOT NULL,
  `storage_location` varchar(4) NOT NULL,
  `lot_number` varchar(20) NOT NULL,
  `qty` decimal(14,3) NOT NULL DEFAULT 0.000,
  `initial_qty` decimal(14,3) NOT NULL DEFAULT 0.000,
  `material_document_id` bigint(20) unsigned DEFAULT NULL,
  `production_order_id` bigint(20) unsigned DEFAULT NULL COMMENT 'SPK asal lot FG/SC',
  `purchase_order_id` bigint(20) unsigned DEFAULT NULL,
  `weight_gram` decimal(12,3) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `stock_lots_lot_number_unique` (`lot_number`),
  KEY `stock_lots_material_id_foreign` (`material_id`),
  KEY `stock_lots_material_document_id_foreign` (`material_document_id`),
  CONSTRAINT `stock_lots_material_document_id_foreign` FOREIGN KEY (`material_document_id`) REFERENCES `material_documents` (`id`),
  CONSTRAINT `stock_lots_material_id_foreign` FOREIGN KEY (`material_id`) REFERENCES `materials` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `stock_lots` WRITE;
/*!40000 ALTER TABLE `stock_lots` DISABLE KEYS */;
INSERT INTO `stock_lots` VALUES
(1,1,'0001','RM-2611-0001',10.000,10.000,1,NULL,NULL,NULL,'2026-11-30 18:00:59','2026-11-30 18:00:59'),
(2,2,'0001','RM-2611-0002',500.000,500.000,1,NULL,NULL,NULL,'2026-11-30 18:00:59','2026-11-30 18:00:59'),
(3,3,'0001','RM-2611-0003',10.000,10.000,1,NULL,NULL,NULL,'2026-11-30 18:00:59','2026-11-30 18:00:59'),
(4,4,'0001','RM-2611-0004',50.000,50.000,1,NULL,NULL,NULL,'2026-11-30 18:00:59','2026-11-30 18:00:59'),
(5,5,'0001','RM-2611-0005',100.000,100.000,1,NULL,NULL,NULL,'2026-11-30 18:00:59','2026-11-30 18:00:59'),
(6,7,'0002','SC-2611-0001',20.000,20.000,1,NULL,NULL,NULL,'2026-11-30 18:00:59','2026-11-30 18:00:59'),
(7,9,'0003','FG-2611-0001',5.000,5.000,1,NULL,NULL,NULL,'2026-11-30 18:00:59','2026-11-30 18:00:59');
/*!40000 ALTER TABLE `stock_lots` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `storage_locations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `storage_locations` (
  `code` varchar(4) NOT NULL,
  `name` varchar(255) NOT NULL,
  `plant_code` varchar(4) NOT NULL,
  `material_type` varchar(2) NOT NULL COMMENT 'RM, SC, FG',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`code`),
  KEY `storage_locations_plant_code_foreign` (`plant_code`),
  CONSTRAINT `storage_locations_plant_code_foreign` FOREIGN KEY (`plant_code`) REFERENCES `plants` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `storage_locations` WRITE;
/*!40000 ALTER TABLE `storage_locations` DISABLE KEYS */;
INSERT INTO `storage_locations` VALUES
('0001','Gudang Bahan Baku','1000','RM',NULL,NULL),
('0002','Gudang Semi Komponen','1000','SC',NULL,NULL),
('0003','Gudang Barang Jadi','1000','FG',NULL,NULL);
/*!40000 ALTER TABLE `storage_locations` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `user_favorites`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_favorites` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `tcode` varchar(20) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_favorites_user_id_tcode_unique` (`user_id`,`tcode`),
  CONSTRAINT `user_favorites_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `user_favorites` WRITE;
/*!40000 ALTER TABLE `user_favorites` DISABLE KEYS */;
INSERT INTO `user_favorites` VALUES
(1,1,'VA01','2026-11-30 18:00:58','2026-11-30 18:00:58'),
(2,1,'MD04','2026-11-30 18:00:58','2026-11-30 18:00:58'),
(3,1,'CO15','2026-11-30 18:00:58','2026-11-30 18:00:58'),
(4,1,'MIGO','2026-11-30 18:00:58','2026-11-30 18:00:58'),
(5,1,'S_ALR_87013611','2026-11-30 18:00:58','2026-11-30 18:00:58'),
(6,2,'ME53N','2026-11-30 18:00:58','2026-11-30 18:00:58'),
(7,2,'ME21N','2026-11-30 18:00:58','2026-11-30 18:00:58'),
(8,2,'ME23N','2026-11-30 18:00:58','2026-11-30 18:00:58'),
(9,3,'MIGO','2026-11-30 18:00:58','2026-11-30 18:00:58'),
(10,3,'VL01N','2026-11-30 18:00:58','2026-11-30 18:00:58'),
(11,3,'VL02N','2026-11-30 18:00:58','2026-11-30 18:00:58'),
(12,3,'MMBE','2026-11-30 18:00:58','2026-11-30 18:00:58'),
(13,4,'MD04','2026-11-30 18:00:58','2026-11-30 18:00:58'),
(14,4,'CO01','2026-11-30 18:00:58','2026-11-30 18:00:58'),
(15,4,'CO15','2026-11-30 18:00:58','2026-11-30 18:00:58'),
(16,5,'VA01','2026-11-30 18:00:59','2026-11-30 18:00:59'),
(17,5,'VA03','2026-11-30 18:00:59','2026-11-30 18:00:59'),
(18,5,'VF01','2026-11-30 18:00:59','2026-11-30 18:00:59'),
(19,6,'MIRO','2026-11-30 18:00:59','2026-11-30 18:00:59'),
(20,6,'F-53','2026-11-30 18:00:59','2026-11-30 18:00:59'),
(21,6,'F-28','2026-11-30 18:00:59','2026-11-30 18:00:59'),
(22,6,'FB60','2026-11-30 18:00:59','2026-11-30 18:00:59'),
(23,7,'S_ALR_87013611','2026-11-30 18:00:59','2026-11-30 18:00:59'),
(24,7,'KSB1','2026-11-30 18:00:59','2026-11-30 18:00:59'),
(25,7,'KP06','2026-11-30 18:00:59','2026-11-30 18:00:59');
/*!40000 ALTER TABLE `user_favorites` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(20) NOT NULL,
  `name` varchar(255) NOT NULL,
  `role` varchar(10) NOT NULL COMMENT 'ADMIN, PURCH, WH, PPIC, SALES, FIN, CTRL',
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_username_unique` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'ADMIN','Administrator ERP','ADMIN','$2y$12$z/e0RrCgJ6OVj1INih5eyOJyJn.F36iePhJKgt9FIQuRNGN9mXtH6',NULL,'2026-11-30 18:00:58','2026-11-30 18:00:58'),
(2,'PURCH-01','Staf Purchasing','PURCH','$2y$12$JcSsfkpwabxNcNDBmc7KaO8oFjRAUCm.xgwCr6KUvBC5E1v1zop92',NULL,'2026-11-30 18:00:58','2026-11-30 18:00:58'),
(3,'WH-01','Staf Gudang','WH','$2y$12$icQuFqCEwx1rd1xkFvtbQOPdzztkDrjyZoUCk65pTi/1KkSLVze06',NULL,'2026-11-30 18:00:58','2026-11-30 18:00:58'),
(4,'PPIC-01','Staf PPIC','PPIC','$2y$12$lke.llLZ9OCBk5WnBbYK0.FQ0aRcQp7SUhmE/KWW.k6cn8V2r6n9S',NULL,'2026-11-30 18:00:58','2026-11-30 18:00:58'),
(5,'SALES-01','Staf Sales','SALES','$2y$12$abAsB89SJdHvylrwZTG0det01O0DYyAlkPplQamLG1s2LnFq2bfRC',NULL,'2026-11-30 18:00:59','2026-11-30 18:00:59'),
(6,'FIN-01','Staf Finance','FIN','$2y$12$CBp4sZKX7qWTOlirjBBh..ecADSsqooSj4LaQYRmuLom8f7n49jKy',NULL,'2026-11-30 18:00:59','2026-11-30 18:00:59'),
(7,'CTRL-01','Staf Controlling','CTRL','$2y$12$IXml8rb3PzX/m.VnLk44A.b9J/chgjb5WUhVU50CKgnLd2zWyogUm',NULL,'2026-11-30 18:00:59','2026-11-30 18:00:59');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `vendors`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `vendors` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(10) NOT NULL,
  `name` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL,
  `city` varchar(255) DEFAULT NULL,
  `payment_terms_days` smallint(5) unsigned NOT NULL DEFAULT 30,
  `recon_account` varchar(10) NOT NULL DEFAULT '160000',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `vendors_code_unique` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `vendors` WRITE;
/*!40000 ALTER TABLE `vendors` DISABLE KEYS */;
INSERT INTO `vendors` VALUES
(1,'VEND-01','PT Logam Mulia Sejahtera','Pemasok emas & perak','Jakarta',30,'160000','2026-11-30 18:00:57','2026-11-30 18:00:57'),
(2,'VEND-02','CV Batu Permata Nusantara','Pemasok batu','Martapura',30,'160000','2026-11-30 18:00:57','2026-11-30 18:00:57'),
(3,'VEND-03','CV Kemasan Prima','Pemasok kotak & kait','Surabaya',14,'160000','2026-11-30 18:00:57','2026-11-30 18:00:57'),
(4,'VEND-04','Toko ATK Sentosa','Non-stok (FB60)','Surabaya',0,'160000','2026-11-30 18:00:57','2026-11-30 18:00:57');
/*!40000 ALTER TABLE `vendors` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

