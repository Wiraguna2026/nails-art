-- MariaDB dump 10.19  Distrib 10.11.14-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: localhost    Database: orbit_nails
-- ------------------------------------------------------
-- Server version	10.11.14-MariaDB-0ubuntu0.24.04.1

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
-- Table structure for table `designs`
--

DROP TABLE IF EXISTS `designs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `designs` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(80) NOT NULL,
  `category` varchar(30) NOT NULL,
  `price` int(10) unsigned NOT NULL DEFAULT 0,
  `duration` int(10) unsigned NOT NULL DEFAULT 0,
  `description` varchar(500) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `designs`
--

LOCK TABLES `designs` WRITE;
/*!40000 ALTER TABLE `designs` DISABLE KEYS */;
INSERT INTO `designs` VALUES
(1,'Rosé Orbit','Galaxy',185000,90,'Gel rosé mengilap dengan garis orbital tipis, kilau halus, dan detail bintang yang dilukis tangan.','rose-orbit.jpg',NULL,'2026-12-26 23:33:31','2026-12-26 23:33:31'),
(2,'French Pearl','French',165000,75,'French tip putih yang bersih di atas warna nude mengilap, dengan aksen mutiara kecil.','french-pearl.jpg',NULL,'2026-12-26 23:33:31','2026-12-26 23:33:31'),
(3,'Sugar Hearts','French',175000,80,'French tip merah muda dengan hiasan hati mungil yang dilukis tangan.','sugar-hearts.jpg',NULL,'2026-12-26 23:33:31','2026-12-26 23:33:31'),
(4,'Lilac Comet','Galaxy',195000,95,'Gel lilac berkilau dengan sapuan garis seperti ekor komet.','lilac-comet.jpg',NULL,'2026-12-26 23:33:31','2026-12-26 23:33:31');
/*!40000 ALTER TABLE `designs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES
(4,'2026-06-01-000000','App\\Database\\Migrations\\CreateOrbitTables','default','App',1798302811,1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL,
  `design_id` int(10) unsigned NOT NULL,
  `design_name` varchar(80) NOT NULL,
  `service` varchar(10) NOT NULL,
  `price` int(10) unsigned NOT NULL DEFAULT 0,
  `transport` int(10) unsigned NOT NULL DEFAULT 0,
  `total` int(10) unsigned NOT NULL DEFAULT 0,
  `schedule_date` date NOT NULL,
  `schedule_time` varchar(5) NOT NULL,
  `note` varchar(300) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `status` varchar(15) NOT NULL,
  `reject_reason` varchar(200) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `orders_user_id_foreign` (`user_id`),
  KEY `orders_design_id_foreign` (`design_id`),
  KEY `schedule_date_status` (`schedule_date`,`status`),
  CONSTRAINT `orders_design_id_foreign` FOREIGN KEY (`design_id`) REFERENCES `designs` (`id`),
  CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1049 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES
(901,3,1,'Rosé Orbit','studio',185000,0,185000,'2026-05-01','10:00',NULL,NULL,'0813 1111 2222','selesai',NULL,'2026-05-01 08:00:00','2026-05-01 08:00:00'),
(902,4,2,'French Pearl','studio',165000,0,165000,'2026-05-02','14:00',NULL,NULL,'0813 3333 4444','selesai',NULL,'2026-05-02 08:00:00','2026-05-02 08:00:00'),
(903,5,3,'Sugar Hearts','studio',175000,0,175000,'2026-05-03','10:00',NULL,NULL,'0813 5555 6666','selesai',NULL,'2026-05-03 08:00:00','2026-05-03 08:00:00'),
(904,6,4,'Lilac Comet','studio',195000,0,195000,'2026-05-04','14:00',NULL,NULL,'0813 7777 8888','selesai',NULL,'2026-05-04 08:00:00','2026-05-04 08:00:00'),
(905,3,1,'Rosé Orbit','studio',185000,0,185000,'2026-05-05','10:00',NULL,NULL,'0813 1111 2222','selesai',NULL,'2026-05-05 08:00:00','2026-05-05 08:00:00'),
(906,4,1,'Rosé Orbit','studio',185000,0,185000,'2026-05-06','14:00',NULL,NULL,'0813 3333 4444','selesai',NULL,'2026-05-06 08:00:00','2026-05-06 08:00:00'),
(907,5,2,'French Pearl','studio',165000,0,165000,'2026-05-07','10:00',NULL,NULL,'0813 5555 6666','selesai',NULL,'2026-05-07 08:00:00','2026-05-07 08:00:00'),
(908,6,3,'Sugar Hearts','studio',175000,0,175000,'2026-05-08','14:00',NULL,NULL,'0813 7777 8888','selesai',NULL,'2026-05-08 08:00:00','2026-05-08 08:00:00'),
(909,3,4,'Lilac Comet','studio',195000,0,195000,'2026-05-09','10:00',NULL,NULL,'0813 1111 2222','selesai',NULL,'2026-05-09 08:00:00','2026-05-09 08:00:00'),
(910,4,1,'Rosé Orbit','studio',185000,0,185000,'2026-05-10','14:00',NULL,NULL,'0813 3333 4444','selesai',NULL,'2026-05-10 08:00:00','2026-05-10 08:00:00'),
(911,5,1,'Rosé Orbit','studio',185000,0,185000,'2026-05-11','10:00',NULL,NULL,'0813 5555 6666','selesai',NULL,'2026-05-11 08:00:00','2026-05-11 08:00:00'),
(912,6,2,'French Pearl','studio',165000,0,165000,'2026-05-12','14:00',NULL,NULL,'0813 7777 8888','selesai',NULL,'2026-05-12 08:00:00','2026-05-12 08:00:00'),
(913,3,3,'Sugar Hearts','studio',175000,0,175000,'2026-05-13','10:00',NULL,NULL,'0813 1111 2222','selesai',NULL,'2026-05-13 08:00:00','2026-05-13 08:00:00'),
(914,4,4,'Lilac Comet','studio',195000,0,195000,'2026-05-14','14:00',NULL,NULL,'0813 3333 4444','selesai',NULL,'2026-05-14 08:00:00','2026-05-14 08:00:00'),
(915,5,1,'Rosé Orbit','studio',185000,0,185000,'2026-05-15','10:00',NULL,NULL,'0813 5555 6666','selesai',NULL,'2026-05-15 08:00:00','2026-05-15 08:00:00'),
(916,6,1,'Rosé Orbit','studio',185000,0,185000,'2026-05-16','14:00',NULL,NULL,'0813 7777 8888','selesai',NULL,'2026-05-16 08:00:00','2026-05-16 08:00:00'),
(917,3,2,'French Pearl','studio',165000,0,165000,'2026-05-17','10:00',NULL,NULL,'0813 1111 2222','selesai',NULL,'2026-05-17 08:00:00','2026-05-17 08:00:00'),
(918,4,3,'Sugar Hearts','studio',175000,0,175000,'2026-05-18','14:00',NULL,NULL,'0813 3333 4444','selesai',NULL,'2026-05-18 08:00:00','2026-05-18 08:00:00'),
(919,5,4,'Lilac Comet','studio',195000,0,195000,'2026-05-19','10:00',NULL,NULL,'0813 5555 6666','selesai',NULL,'2026-05-19 08:00:00','2026-05-19 08:00:00'),
(920,6,1,'Rosé Orbit','studio',185000,0,185000,'2026-05-20','14:00',NULL,NULL,'0813 7777 8888','selesai',NULL,'2026-05-20 08:00:00','2026-05-20 08:00:00'),
(921,3,1,'Rosé Orbit','studio',185000,0,185000,'2026-05-21','10:00',NULL,NULL,'0813 1111 2222','selesai',NULL,'2026-05-21 08:00:00','2026-05-21 08:00:00'),
(922,4,2,'French Pearl','studio',165000,0,165000,'2026-05-22','14:00',NULL,NULL,'0813 3333 4444','selesai',NULL,'2026-05-22 08:00:00','2026-05-22 08:00:00'),
(923,5,3,'Sugar Hearts','studio',175000,0,175000,'2026-05-23','10:00',NULL,NULL,'0813 5555 6666','selesai',NULL,'2026-05-23 08:00:00','2026-05-23 08:00:00'),
(924,6,4,'Lilac Comet','studio',195000,0,195000,'2026-05-24','14:00',NULL,NULL,'0813 7777 8888','selesai',NULL,'2026-05-24 08:00:00','2026-05-24 08:00:00'),
(925,3,1,'Rosé Orbit','studio',185000,0,185000,'2026-05-25','10:00',NULL,NULL,'0813 1111 2222','selesai',NULL,'2026-05-25 08:00:00','2026-05-25 08:00:00'),
(926,4,1,'Rosé Orbit','studio',185000,0,185000,'2026-05-26','14:00',NULL,NULL,'0813 3333 4444','selesai',NULL,'2026-05-26 08:00:00','2026-05-26 08:00:00'),
(927,5,2,'French Pearl','studio',165000,0,165000,'2026-05-01','10:00',NULL,NULL,'0813 5555 6666','selesai',NULL,'2026-05-01 08:00:00','2026-05-01 08:00:00'),
(928,6,3,'Sugar Hearts','studio',175000,0,175000,'2026-05-02','14:00',NULL,NULL,'0813 7777 8888','selesai',NULL,'2026-05-02 08:00:00','2026-05-02 08:00:00'),
(929,3,4,'Lilac Comet','studio',195000,0,195000,'2026-05-03','10:00',NULL,NULL,'0813 1111 2222','selesai',NULL,'2026-05-03 08:00:00','2026-05-03 08:00:00'),
(930,2,3,'Sugar Hearts','home',175000,35000,210000,'2026-05-27','12:00',NULL,'Jl. Kemang Raya No. 18, Jakarta Selatan','0812 3456 7890','ditolak',NULL,'2026-05-27 08:00:00','2026-05-27 08:00:00'),
(1001,3,1,'Rosé Orbit','home',185000,35000,220000,'2026-06-01','10:00',NULL,'Jl. Cipete Raya No. 5, Jakarta Selatan','0813 1111 2222','selesai',NULL,'2026-06-01 08:00:00','2026-06-01 08:00:00'),
(1002,4,1,'Rosé Orbit','studio',185000,0,185000,'2026-06-01','14:00',NULL,NULL,'0813 3333 4444','selesai',NULL,'2026-06-01 08:00:00','2026-06-01 08:00:00'),
(1003,5,1,'Rosé Orbit','studio',185000,0,185000,'2026-06-02','10:00',NULL,NULL,'0813 5555 6666','selesai',NULL,'2026-06-02 08:00:00','2026-06-02 08:00:00'),
(1004,3,2,'French Pearl','studio',165000,0,165000,'2026-06-02','14:00',NULL,NULL,'0813 1111 2222','selesai',NULL,'2026-06-02 08:00:00','2026-06-02 08:00:00'),
(1005,4,2,'French Pearl','studio',165000,0,165000,'2026-06-03','10:00',NULL,NULL,'0813 3333 4444','selesai',NULL,'2026-06-03 08:00:00','2026-06-03 08:00:00'),
(1006,5,4,'Lilac Comet','studio',195000,0,195000,'2026-06-03','14:00',NULL,NULL,'0813 5555 6666','selesai',NULL,'2026-06-03 08:00:00','2026-06-03 08:00:00'),
(1007,3,1,'Rosé Orbit','home',185000,35000,220000,'2026-06-08','10:00',NULL,'Jl. Cipete Raya No. 5, Jakarta Selatan','0813 1111 2222','selesai',NULL,'2026-06-08 08:00:00','2026-06-08 08:00:00'),
(1008,4,1,'Rosé Orbit','studio',185000,0,185000,'2026-06-08','14:00',NULL,NULL,'0813 3333 4444','selesai',NULL,'2026-06-08 08:00:00','2026-06-08 08:00:00'),
(1009,5,1,'Rosé Orbit','studio',185000,0,185000,'2026-06-09','10:00',NULL,NULL,'0813 5555 6666','selesai',NULL,'2026-06-09 08:00:00','2026-06-09 08:00:00'),
(1010,3,2,'French Pearl','studio',165000,0,165000,'2026-06-09','14:00',NULL,NULL,'0813 1111 2222','selesai',NULL,'2026-06-09 08:00:00','2026-06-09 08:00:00'),
(1011,4,2,'French Pearl','studio',165000,0,165000,'2026-06-10','10:00',NULL,NULL,'0813 3333 4444','selesai',NULL,'2026-06-10 08:00:00','2026-06-10 08:00:00'),
(1012,5,3,'Sugar Hearts','studio',175000,0,175000,'2026-06-10','14:00',NULL,NULL,'0813 5555 6666','selesai',NULL,'2026-06-10 08:00:00','2026-06-10 08:00:00'),
(1013,3,4,'Lilac Comet','studio',195000,0,195000,'2026-06-11','10:00',NULL,NULL,'0813 1111 2222','selesai',NULL,'2026-06-11 08:00:00','2026-06-11 08:00:00'),
(1014,4,4,'Lilac Comet','studio',195000,0,195000,'2026-06-11','14:00',NULL,NULL,'0813 3333 4444','selesai',NULL,'2026-06-11 08:00:00','2026-06-11 08:00:00'),
(1015,5,3,'Sugar Hearts','studio',175000,0,175000,'2026-06-12','10:00',NULL,NULL,'0813 5555 6666','selesai',NULL,'2026-06-12 08:00:00','2026-06-12 08:00:00'),
(1016,3,1,'Rosé Orbit','home',185000,20000,205000,'2026-06-15','10:00',NULL,'Jl. Cipete Raya No. 5, Jakarta Selatan','0813 1111 2222','selesai',NULL,'2026-06-15 08:00:00','2026-06-15 08:00:00'),
(1017,4,1,'Rosé Orbit','studio',185000,0,185000,'2026-06-15','14:00',NULL,NULL,'0813 3333 4444','selesai',NULL,'2026-06-15 08:00:00','2026-06-15 08:00:00'),
(1018,5,1,'Rosé Orbit','studio',185000,0,185000,'2026-06-16','10:00',NULL,NULL,'0813 5555 6666','selesai',NULL,'2026-06-16 08:00:00','2026-06-16 08:00:00'),
(1019,3,2,'French Pearl','studio',165000,0,165000,'2026-06-16','14:00',NULL,NULL,'0813 1111 2222','selesai',NULL,'2026-06-16 08:00:00','2026-06-16 08:00:00'),
(1020,4,3,'Sugar Hearts','studio',175000,0,175000,'2026-06-17','10:00',NULL,NULL,'0813 3333 4444','selesai',NULL,'2026-06-17 08:00:00','2026-06-17 08:00:00'),
(1021,5,3,'Sugar Hearts','studio',175000,0,175000,'2026-06-17','14:00',NULL,NULL,'0813 5555 6666','selesai',NULL,'2026-06-17 08:00:00','2026-06-17 08:00:00'),
(1022,3,4,'Lilac Comet','studio',195000,0,195000,'2026-06-18','10:00',NULL,NULL,'0813 1111 2222','selesai',NULL,'2026-06-18 08:00:00','2026-06-18 08:00:00'),
(1023,3,1,'Rosé Orbit','studio',185000,0,185000,'2026-06-22','10:00',NULL,NULL,'0813 1111 2222','selesai',NULL,'2026-06-22 08:00:00','2026-06-22 08:00:00'),
(1024,4,1,'Rosé Orbit','studio',185000,0,185000,'2026-06-22','14:00',NULL,NULL,'0813 3333 4444','selesai',NULL,'2026-06-22 08:00:00','2026-06-22 08:00:00'),
(1025,5,1,'Rosé Orbit','studio',185000,0,185000,'2026-06-23','10:00',NULL,NULL,'0813 5555 6666','selesai',NULL,'2026-06-23 08:00:00','2026-06-23 08:00:00'),
(1026,3,2,'French Pearl','studio',165000,0,165000,'2026-06-23','14:00',NULL,NULL,'0813 1111 2222','selesai',NULL,'2026-06-23 08:00:00','2026-06-23 08:00:00'),
(1027,4,2,'French Pearl','studio',165000,0,165000,'2026-06-24','10:00',NULL,NULL,'0813 3333 4444','selesai',NULL,'2026-06-24 08:00:00','2026-06-24 08:00:00'),
(1028,5,3,'Sugar Hearts','studio',175000,0,175000,'2026-06-24','14:00',NULL,NULL,'0813 5555 6666','selesai',NULL,'2026-06-24 08:00:00','2026-06-24 08:00:00'),
(1029,3,4,'Lilac Comet','studio',195000,0,195000,'2026-06-25','10:00',NULL,NULL,'0813 1111 2222','selesai',NULL,'2026-06-25 08:00:00','2026-06-25 08:00:00'),
(1030,4,4,'Lilac Comet','studio',195000,0,195000,'2026-06-25','14:00',NULL,NULL,'0813 3333 4444','selesai',NULL,'2026-06-25 08:00:00','2026-06-25 08:00:00'),
(1031,2,2,'French Pearl','studio',165000,0,165000,'2026-06-12','15:00',NULL,NULL,'0812 3456 7890','selesai',NULL,'2026-06-12 08:00:00','2026-06-12 08:00:00'),
(1044,6,3,'Sugar Hearts','home',175000,35000,210000,'2026-06-17','12:00',NULL,'Jl. Cilandak KKO No. 9, Jakarta Selatan','0813 7777 8888','ditolak',NULL,'2026-06-17 08:00:00','2026-06-17 08:00:00'),
(1045,5,2,'French Pearl','studio',165000,0,165000,'2026-06-18','14:00',NULL,NULL,'0813 5555 6666','selesai',NULL,'2026-06-18 08:00:00','2026-06-18 08:00:00'),
(1046,4,1,'Rosé Orbit','studio',185000,0,185000,'2026-06-19','16:00',NULL,NULL,'0813 3333 4444','dikonfirmasi',NULL,'2026-06-19 08:00:00','2026-06-19 08:00:00'),
(1047,3,4,'Lilac Comet','home',195000,35000,230000,'2026-06-20','11:00',NULL,'Jl. Cipete Raya No. 5, Jakarta Selatan','0813 1111 2222','diproses',NULL,'2026-06-20 08:00:00','2026-06-20 08:00:00'),
(1048,2,1,'Rosé Orbit','studio',185000,0,185000,'2026-06-20','13:00',NULL,NULL,'0812 3456 7890','menunggu',NULL,'2026-06-20 08:00:00','2026-06-20 08:00:00');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `settings` (
  `name` varchar(50) NOT NULL,
  `value` varchar(500) DEFAULT NULL,
  PRIMARY KEY (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES
('address','Jl. Kemang Raya No. 18, Jakarta Selatan'),
('areas','Kemang, Cipete, Cilandak, Pondok Indah'),
('city','Jakarta Selatan'),
('email','halo@orbitnails.id'),
('name','Orbit Nails Studio'),
('transport','35000'),
('weekday_close','19:00'),
('weekday_open','10:00'),
('weekend_close','18:00'),
('weekend_open','09:00'),
('whatsapp','+62 812 3456 7890');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` varchar(10) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'Orbit Nails Studio','admin@orbitnails.id','0812 3456 7890','$2y$10$UGMH8aMnjZEhAVuce2d./u734sYh4HBung2WrJVAtyeWE51LR3api','admin',NULL,'2026-12-26 23:33:31','2026-12-26 23:33:31'),
(2,'Nadia Putri','nadia@email.com','0812 3456 7890','$2y$10$RfgachF3DwYXfagmgcG7k.p8Z9cMBvWhDyDpQR81Ea/SRFK6rLTCq','customer','Jl. Kemang Raya No. 18, Jakarta Selatan','2026-12-26 23:33:31','2026-12-26 23:33:31'),
(3,'Alya Ratri','alya@email.com','0813 1111 2222','$2y$10$6Lf4.Wqvb/E8uU3SUeW8P.QkAHRSUjrX59a6BOq9oqKCHgTxV735q','customer','Jl. Cipete Raya No. 5, Jakarta Selatan','2026-12-26 23:33:31','2026-12-26 23:33:31'),
(4,'Sinta Laras','sinta@email.com','0813 3333 4444','$2y$10$KLPAVJOzHEsouLico1Jhbua9LeqTW2Lf8nTJfYCOATgFX6v1VuyzC','customer',NULL,'2026-12-26 23:33:31','2026-12-26 23:33:31'),
(5,'Rani Putri','rani@email.com','0813 5555 6666','$2y$10$6OqE4bMpIGMiQyI5kp0g2ecqcU8AR4D9hFkQNDihYmsMlFohl9yAO','customer',NULL,'2026-12-26 23:33:31','2026-12-26 23:33:31'),
(6,'Dewi Amalia','dewi@email.com','0813 7777 8888','$2y$10$JW35W2LOlcy33xrH2DZigOeV5eUo9vzOZXdq4gbsMNzrOrEPEElza','customer','Jl. Cilandak KKO No. 9, Jakarta Selatan','2026-12-26 23:33:31','2026-12-26 23:33:31');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-26 23:33:31
