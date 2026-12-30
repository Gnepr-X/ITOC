-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: 127.0.0.1    Database: itsm_db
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
-- Table structure for table `acces_wifis`
--

DROP TABLE IF EXISTS `acces_wifis`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `acces_wifis` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `site_id` bigint(20) unsigned NOT NULL,
  `operateur` enum('ORANGE','MTN','AUTRE') NOT NULL,
  `type_equipement` enum('BOX','VSAT','POINT_ACCES') NOT NULL DEFAULT 'BOX',
  `nom_box` varchar(255) NOT NULL,
  `ssid` varchar(255) NOT NULL,
  `mot_de_passe` text NOT NULL,
  `adresse_ip` varchar(255) DEFAULT NULL,
  `adresse_mac` varchar(255) DEFAULT NULL,
  `date_installation` date DEFAULT NULL,
  `statut` enum('actif','inactif') NOT NULL DEFAULT 'actif',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `acces_wifis_site_id_foreign` (`site_id`),
  CONSTRAINT `acces_wifis_site_id_foreign` FOREIGN KEY (`site_id`) REFERENCES `sites` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `acces_wifis`
--

LOCK TABLES `acces_wifis` WRITE;
/*!40000 ALTER TABLE `acces_wifis` DISABLE KEYS */;
INSERT INTO `acces_wifis` VALUES (1,1,'ORANGE','BOX','FIBRE ORANGE - 27 32 70 76 54','LEAN SIEGE DIVO','Lean-dist@2025','192.168.1.54','38:af:29:0e:e0:08','2025-08-25','actif','Install├®e au bureau IT (si├¿ge LEAN DISTRIBUTION)','2026-08-24 16:41:25','2026-08-24 16:56:54'),(2,1,'AUTRE','POINT_ACCES','POINT D\'ACCES (Couloir bureau ADV)','LEAN SIEGE','Lean_DIVO@2025','192.168.1.53','d8:b3:70:e0:20:e4','2025-08-25','actif','Install├® dans le couloir bureau ADV','2026-08-24 16:52:40','2026-11-03 10:30:12'),(3,1,'AUTRE','POINT_ACCES','POINT D\'ACCES (Stock MG&LOG)','LEAN DISTRIBUTION MG & LOG','@Admin-mglog@','192.168.1.55','f4:92:bf:6c:57:d4','2025-08-25','actif','Install├® au stock du bureau LOGISTIQUE&MG','2026-08-24 16:56:03','2026-08-24 16:56:03'),(4,2,'ORANGE','BOX','BOX ORANGE - 27 24 33 56 42','Orange-494F','MMGM2JLQAGQ','192.168.1.1',NULL,'2025-08-25','actif','Install├®e au stock de l\"agence','2026-08-28 18:31:22','2026-08-28 18:31:22'),(5,2,'MTN','BOX','BOX MTN - 05 74 82 47 24','Lean Agence Divo','@@SAS_lean_divo','192.168.1.1',NULL,'2025-08-25','actif','Install├®e au stock de l\'agence','2026-08-28 18:33:16','2026-08-28 18:33:16'),(6,3,'ORANGE','BOX','BOX ORANGE - 27 20 24 82 21','ssid (defaut)','defaut_wifikey',NULL,NULL,NULL,'inactif','Retour en stock bureau IT (si├¿ge)','2026-08-28 18:53:49','2026-08-28 18:53:49'),(7,3,'ORANGE','VSAT','VSAT ORANGE | A-S00238898','ESPACE ORANGE HERMANKONO','Lean_HERMANKONO@2026',NULL,NULL,NULL,'actif','Install├®e au bureau de la caissi├¿re','2026-08-28 18:56:08','2026-08-28 18:57:22'),(8,3,'MTN','BOX','BOX MTN - 00 00 00 00 00','ssid (defaut)','defaut_wifikeys',NULL,NULL,NULL,'actif','Install├® au bureau de la caissi├¿re','2026-08-28 19:07:03','2026-08-28 19:07:03'),(9,3,'MTN','POINT_ACCES','POINT D\'ACCES (Hall Hermankono)','ESPACE ORANGE','Lean_Hermankono@2026',NULL,NULL,NULL,'actif',NULL,'2026-08-28 19:11:22','2026-08-28 19:11:22'),(10,4,'ORANGE','BOX','BOX ORANGE - 27 24 57 31 67','LEAN_DISTRIBUTION_HIRE','@@_SAS_Hire_@@','192.168.1.1',NULL,NULL,'inactif','Install├®e ├á la salle machine','2026-08-31 10:02:21','2026-08-31 10:02:52'),(11,4,'MTN','BOX','BOX MTN - 05 94 94 9294','MTN_E9CC','70726237','192.168.1.1',NULL,NULL,'actif','Install├®e ├á la salle machine','2026-08-31 10:04:30','2026-08-31 10:04:30'),(12,4,'AUTRE','VSAT','VSAT ORANGE | A-S00238895','ESPACE ORANGE','Lean_Hire@2025',NULL,NULL,NULL,'actif','Install├®e ├á la salle machine','2026-08-31 10:12:28','2026-08-31 10:14:22'),(13,5,'ORANGE','BOX','BOX ORANGE - 27 30 63 48 00','Flybox_1A4F_5G','btRDaF63Dh2A','192.168.1.1',NULL,NULL,'inactif','Restituer au bureau IT','2026-09-01 15:52:57','2026-09-01 15:52:57'),(14,5,'MTN','BOX','BOX MTN - 05 08 33 86 59','Espace Orange','Lean_Guitry@2025',NULL,NULL,NULL,'actif','Install├®e dans le rack  bureau ROM','2026-09-01 15:54:59','2026-09-01 15:54:59'),(15,5,'AUTRE','POINT_ACCES','POINT D\'ACCES GUITRY(Caisse1&2)','ESPACE ORANGE GUITRY','Lean_Guitry@2025','192.168.0.1',NULL,'2026-08-10','actif','Point d\'acc├¿s connect├® au VSAT ORANGE | A-S00238753\r\nLe SSID du VSAT a ├®t├® d├®sactiv├®s','2026-09-01 16:03:32','2026-09-01 16:03:32'),(16,6,'AUTRE','POINT_ACCES','POINT D\'ACCES(Magasin stock)','ESPACE ORANGE LAKOTA','Lean_Lakota@2025',NULL,NULL,NULL,'actif','Insttall├®e dans le rack du stock','2026-09-03 12:13:29','2026-09-03 12:13:29'),(17,6,'MTN','BOX','BOX MTN - 05 55 14 29 01','MTN_','A07C3ECD',NULL,NULL,NULL,'actif','Install├®e dans le rack du stock','2026-09-03 12:15:29','2026-09-03 12:15:29'),(18,7,'ORANGE','BOX','BOX ORANGE - 27 24 57 74 28','Lean-Distribution-Orange','@@_SAS_oume',NULL,NULL,NULL,'actif','Install├® dans le rack bureau RA','2026-09-03 12:25:50','2026-09-03 12:25:50'),(19,8,'ORANGE','BOX','BOX ORANGE - 27 35 95 91 66','Lean-distribution-orange','Lean_GAGNOA@2025',NULL,NULL,NULL,'actif','Install├®e dans le rack bureau Caisse','2026-09-03 12:45:31','2026-09-03 12:45:31'),(20,9,'ORANGE','BOX','BOX ORANGE - 27 34 75 80 86','LEAN DISTRIBUTION GUIBEROUA','Guiberoua@2025',NULL,NULL,NULL,'actif','Install├®e dans le rack au bureau de la caisse.','2026-09-03 15:26:25','2026-09-03 15:26:25'),(21,9,'AUTRE','POINT_ACCES','POINT D\'ACCES (Bureau AM)','ESPACE ORANGE','Lean_Guiberoua@2025',NULL,NULL,NULL,'actif','Install├®e dans le bureau du AM','2026-09-03 15:29:56','2026-09-03 15:29:56'),(22,9,'MTN','BOX','BOX MTN - 05 74 82 50 18','PDV LEAN DISTRIBUTION GUIBEROUA','@ReussiteLEAN2025@@',NULL,NULL,NULL,'actif','Install├®e au rack dans le bureau caisse','2026-09-03 15:32:31','2026-09-03 15:32:31'),(23,10,'AUTRE','POINT_ACCES','POINT D\'ACCES (Hall)','ESPACE ORANGE OURAGAHIO','Lean_Ouragahio@2025',NULL,NULL,NULL,'actif','Install├® dans le hall.\r\nLes SSID des box ont ├®t├® d├®sactiv├®s.','2026-09-03 15:42:00','2026-09-03 15:42:59'),(24,11,'ORANGE','BOX','BOX ORANGE - 00 00 00 00 00','Flybox-65672F','e73ouyxAtt3F','192.168.1.1',NULL,'2025-11-20','actif','Install├®e au bureau de la caisse','2026-09-03 15:55:00','2026-09-03 15:55:00'),(25,14,'AUTRE','POINT_ACCES','POINT D\'ACCES (Bureau Manager)','Espace Orange PDV (SASSANDRA)','Lean_Sassandra@2025',NULL,NULL,NULL,'actif','Install├® au bureau du Manager de zone','2026-09-03 16:29:35','2026-09-03 16:29:35'),(26,12,'AUTRE','POINT_ACCES','POINT D\'ACCES (Couloir Caisse)','Espace Orange','Lean_fresco@2025',NULL,NULL,NULL,'actif','Install├®e au couloir de la caisse','2026-09-03 16:31:11','2026-09-03 16:31:11'),(27,15,'AUTRE','POINT_ACCES','POINT D\'ACCES (Hall)','Espace ORANGE','Lean_Dakpadou@2025',NULL,NULL,NULL,'actif','Install├® dans le hall','2026-09-03 16:35:00','2026-09-03 16:35:00');
/*!40000 ALTER TABLE `acces_wifis` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `alarmes`
--

DROP TABLE IF EXISTS `alarmes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `alarmes` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `site_id` bigint(20) unsigned NOT NULL,
  `type_systeme` varchar(255) NOT NULL,
  `marque` varchar(255) DEFAULT NULL,
  `zone_couverte` varchar(255) NOT NULL,
  `code_acces` varchar(255) DEFAULT NULL,
  `date_installation` date DEFAULT NULL,
  `statut` enum('actif','inactif','en_panne') NOT NULL DEFAULT 'actif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `alarmes_site_id_foreign` (`site_id`),
  CONSTRAINT `alarmes_site_id_foreign` FOREIGN KEY (`site_id`) REFERENCES `sites` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `alarmes`
--

LOCK TABLES `alarmes` WRITE;
/*!40000 ALTER TABLE `alarmes` DISABLE KEYS */;
/*!40000 ALTER TABLE `alarmes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `attributions`
--

DROP TABLE IF EXISTS `attributions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `attributions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `numero_fiche` varchar(255) NOT NULL,
  `equipement_id` bigint(20) unsigned NOT NULL,
  `ressource_id` bigint(20) unsigned NOT NULL,
  `site_id` bigint(20) unsigned NOT NULL,
  `date_attribution` date NOT NULL,
  `attribue_par` varchar(255) NOT NULL,
  `observation` text DEFAULT NULL,
  `statut` enum('actif','restitue') NOT NULL DEFAULT 'actif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `attributions_numero_fiche_unique` (`numero_fiche`),
  KEY `attributions_equipement_id_foreign` (`equipement_id`),
  KEY `attributions_ressource_id_foreign` (`ressource_id`),
  KEY `attributions_site_id_foreign` (`site_id`),
  CONSTRAINT `attributions_equipement_id_foreign` FOREIGN KEY (`equipement_id`) REFERENCES `equipements` (`id`),
  CONSTRAINT `attributions_ressource_id_foreign` FOREIGN KEY (`ressource_id`) REFERENCES `ressources` (`id`),
  CONSTRAINT `attributions_site_id_foreign` FOREIGN KEY (`site_id`) REFERENCES `sites` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `attributions`
--

LOCK TABLES `attributions` WRITE;
/*!40000 ALTER TABLE `attributions` DISABLE KEYS */;
INSERT INTO `attributions` VALUES (1,'ATT-20210104-1',1,1,1,'2021-01-04','Bernard KOFFI','- ETAT DE L\'EQUIPEMENT : NEUF\r\n- AUTRES ACCESSOIRES : AUCUN','actif','2026-08-31 11:05:31','2026-08-31 11:05:31'),(2,'ATT-20210106-2',2,2,6,'2021-01-06','Bernard KOFFI','- Etat du mat├®riel : NEUF\r\n- Autres accessoires : AUCUN','actif','2026-09-03 16:46:47','2026-09-03 16:46:47'),(3,'ATT-20250203-3',3,3,12,'2025-02-03','Bernard KOFFI','- Etat du mat├®riel : NEUF \n- Autres accessoires : AUCUN','actif','2026-09-03 16:50:39','2026-09-03 16:50:39'),(4,'ATT-20200401-4',4,4,1,'2020-04-01','Bernard KOFFI','- Etat du mat├®riel : NEUF \r\n- Autres accessoires : AUCUN','actif','2026-09-03 16:54:53','2026-09-03 16:54:53'),(5,'ATT-20250106-5',5,5,1,'2025-01-06','Grace KOFFI','- Etat du mat├®riel : NEUF \r\n- Autres accessoires : SACOCHE PC','restitue','2026-09-03 17:04:02','2026-09-03 17:05:12'),(6,'ATT-20260905-6',6,6,1,'2026-09-05','GAEL GNEPROU','-Etat du mat├®riel : NEUF\r\n-Autres Accessoires : SACOCHE PC COULEUR (NOIR), NEUF','actif','2026-09-05 12:43:56','2026-09-05 12:43:56'),(7,'ATT-20260911-7',7,7,8,'2026-09-11','GAEL GNEPROU','-Etat du mat├®riel : NEUF\r\n-Autres accessoires : SACOCHE PC, Couleur : NOIR (NEUF)','actif','2026-09-11 12:38:03','2026-09-11 12:38:03'),(8,'ATT-20260911-8',8,8,2,'2026-09-11','GAEL GNEPROU','-Etat du mat├®riel : NEUF\r\n- Autres accessoires : SACOCHE PC, Couleur : NOIR (NEUF)','actif','2026-09-11 13:01:14','2026-09-11 13:01:14');
/*!40000 ALTER TABLE `attributions` ENABLE KEYS */;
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
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
INSERT INTO `cache` VALUES ('itsm_app_cache_spatie.permission.cache','a:3:{s:5:\"alias\";a:4:{s:1:\"a\";s:2:\"id\";s:1:\"b\";s:4:\"name\";s:1:\"c\";s:10:\"guard_name\";s:1:\"r\";s:5:\"roles\";}s:11:\"permissions\";a:49:{i:0;a:4:{s:1:\"a\";i:1;s:1:\"b\";s:10:\"sites.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:1;a:4:{s:1:\"a\";i:2;s:1:\"b\";s:12:\"sites.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:2;a:4:{s:1:\"a\";i:3;s:1:\"b\";s:12:\"sites.update\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:3;a:4:{s:1:\"a\";i:4;s:1:\"b\";s:12:\"sites.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:4;a:4:{s:1:\"a\";i:5;s:1:\"b\";s:16:\"equipements.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:5;a:4:{s:1:\"a\";i:6;s:1:\"b\";s:18:\"equipements.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:6;a:4:{s:1:\"a\";i:7;s:1:\"b\";s:18:\"equipements.update\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:7;a:4:{s:1:\"a\";i:8;s:1:\"b\";s:18:\"equipements.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:8;a:3:{s:1:\"a\";i:9;s:1:\"b\";s:12:\"alarmes.view\";s:1:\"c\";s:3:\"web\";}i:9;a:3:{s:1:\"a\";i:10;s:1:\"b\";s:14:\"alarmes.create\";s:1:\"c\";s:3:\"web\";}i:10;a:3:{s:1:\"a\";i:11;s:1:\"b\";s:14:\"alarmes.update\";s:1:\"c\";s:3:\"web\";}i:11;a:3:{s:1:\"a\";i:12;s:1:\"b\";s:14:\"alarmes.delete\";s:1:\"c\";s:3:\"web\";}i:12;a:3:{s:1:\"a\";i:13;s:1:\"b\";s:12:\"cameras.view\";s:1:\"c\";s:3:\"web\";}i:13;a:3:{s:1:\"a\";i:14;s:1:\"b\";s:14:\"cameras.create\";s:1:\"c\";s:3:\"web\";}i:14;a:3:{s:1:\"a\";i:15;s:1:\"b\";s:14:\"cameras.update\";s:1:\"c\";s:3:\"web\";}i:15;a:3:{s:1:\"a\";i:16;s:1:\"b\";s:14:\"cameras.delete\";s:1:\"c\";s:3:\"web\";}i:16;a:3:{s:1:\"a\";i:17;s:1:\"b\";s:18:\"interventions.view\";s:1:\"c\";s:3:\"web\";}i:17;a:3:{s:1:\"a\";i:18;s:1:\"b\";s:20:\"interventions.create\";s:1:\"c\";s:3:\"web\";}i:18;a:3:{s:1:\"a\";i:19;s:1:\"b\";s:20:\"interventions.update\";s:1:\"c\";s:3:\"web\";}i:19;a:3:{s:1:\"a\";i:20;s:1:\"b\";s:20:\"interventions.delete\";s:1:\"c\";s:3:\"web\";}i:20;a:3:{s:1:\"a\";i:21;s:1:\"b\";s:15:\"ressources.view\";s:1:\"c\";s:3:\"web\";}i:21;a:3:{s:1:\"a\";i:22;s:1:\"b\";s:17:\"ressources.create\";s:1:\"c\";s:3:\"web\";}i:22;a:3:{s:1:\"a\";i:23;s:1:\"b\";s:17:\"ressources.update\";s:1:\"c\";s:3:\"web\";}i:23;a:3:{s:1:\"a\";i:24;s:1:\"b\";s:17:\"ressources.delete\";s:1:\"c\";s:3:\"web\";}i:24;a:3:{s:1:\"a\";i:25;s:1:\"b\";s:17:\"attributions.view\";s:1:\"c\";s:3:\"web\";}i:25;a:3:{s:1:\"a\";i:26;s:1:\"b\";s:19:\"attributions.create\";s:1:\"c\";s:3:\"web\";}i:26;a:3:{s:1:\"a\";i:27;s:1:\"b\";s:19:\"attributions.update\";s:1:\"c\";s:3:\"web\";}i:27;a:3:{s:1:\"a\";i:28;s:1:\"b\";s:19:\"attributions.delete\";s:1:\"c\";s:3:\"web\";}i:28;a:3:{s:1:\"a\";i:29;s:1:\"b\";s:17:\"restitutions.view\";s:1:\"c\";s:3:\"web\";}i:29;a:3:{s:1:\"a\";i:30;s:1:\"b\";s:19:\"restitutions.create\";s:1:\"c\";s:3:\"web\";}i:30;a:3:{s:1:\"a\";i:31;s:1:\"b\";s:19:\"restitutions.update\";s:1:\"c\";s:3:\"web\";}i:31;a:3:{s:1:\"a\";i:32;s:1:\"b\";s:19:\"restitutions.delete\";s:1:\"c\";s:3:\"web\";}i:32;a:3:{s:1:\"a\";i:33;s:1:\"b\";s:16:\"acces-wifis.view\";s:1:\"c\";s:3:\"web\";}i:33;a:3:{s:1:\"a\";i:34;s:1:\"b\";s:18:\"acces-wifis.create\";s:1:\"c\";s:3:\"web\";}i:34;a:3:{s:1:\"a\";i:35;s:1:\"b\";s:18:\"acces-wifis.update\";s:1:\"c\";s:3:\"web\";}i:35;a:3:{s:1:\"a\";i:36;s:1:\"b\";s:18:\"acces-wifis.delete\";s:1:\"c\";s:3:\"web\";}i:36;a:3:{s:1:\"a\";i:37;s:1:\"b\";s:11:\"stocks.view\";s:1:\"c\";s:3:\"web\";}i:37;a:3:{s:1:\"a\";i:38;s:1:\"b\";s:13:\"stocks.create\";s:1:\"c\";s:3:\"web\";}i:38;a:3:{s:1:\"a\";i:39;s:1:\"b\";s:13:\"stocks.update\";s:1:\"c\";s:3:\"web\";}i:39;a:3:{s:1:\"a\";i:40;s:1:\"b\";s:13:\"stocks.delete\";s:1:\"c\";s:3:\"web\";}i:40;a:3:{s:1:\"a\";i:41;s:1:\"b\";s:13:\"missions.view\";s:1:\"c\";s:3:\"web\";}i:41;a:3:{s:1:\"a\";i:42;s:1:\"b\";s:15:\"missions.create\";s:1:\"c\";s:3:\"web\";}i:42;a:3:{s:1:\"a\";i:43;s:1:\"b\";s:15:\"missions.update\";s:1:\"c\";s:3:\"web\";}i:43;a:3:{s:1:\"a\";i:44;s:1:\"b\";s:15:\"missions.delete\";s:1:\"c\";s:3:\"web\";}i:44;a:3:{s:1:\"a\";i:45;s:1:\"b\";s:16:\"missions.approve\";s:1:\"c\";s:3:\"web\";}i:45;a:3:{s:1:\"a\";i:46;s:1:\"b\";s:21:\"mission-depenses.view\";s:1:\"c\";s:3:\"web\";}i:46;a:3:{s:1:\"a\";i:47;s:1:\"b\";s:23:\"mission-depenses.create\";s:1:\"c\";s:3:\"web\";}i:47;a:3:{s:1:\"a\";i:48;s:1:\"b\";s:23:\"mission-depenses.update\";s:1:\"c\";s:3:\"web\";}i:48;a:3:{s:1:\"a\";i:49;s:1:\"b\";s:23:\"mission-depenses.delete\";s:1:\"c\";s:3:\"web\";}}s:5:\"roles\";a:1:{i:0;a:3:{s:1:\"a\";i:1;s:1:\"b\";s:11:\"Super Admin\";s:1:\"c\";s:3:\"web\";}}}',1798149457);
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
  PRIMARY KEY (`key`)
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
-- Table structure for table `cameras`
--

DROP TABLE IF EXISTS `cameras`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cameras` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `site_id` bigint(20) unsigned NOT NULL,
  `reference` varchar(255) NOT NULL,
  `marque` varchar(255) DEFAULT NULL,
  `modele` varchar(255) DEFAULT NULL,
  `emplacement` varchar(255) NOT NULL,
  `adresse_ip` varchar(255) DEFAULT NULL,
  `date_installation` date DEFAULT NULL,
  `statut` enum('actif','inactif','en_panne') NOT NULL DEFAULT 'actif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `cameras_site_id_foreign` (`site_id`),
  CONSTRAINT `cameras_site_id_foreign` FOREIGN KEY (`site_id`) REFERENCES `sites` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cameras`
--

LOCK TABLES `cameras` WRITE;
/*!40000 ALTER TABLE `cameras` DISABLE KEYS */;
INSERT INTO `cameras` VALUES (1,2,'CAM01 - ENTREE PRINCIPALE','HIKVISION','DS-7608NI-K1/8P(B)','Entr├®e principale agence DIVO',NULL,NULL,'actif','2026-08-28 18:40:10','2026-08-28 18:40:10'),(2,2,'CAM02 - HALL','HIKVISION','DS-7608NI-K1/8P(B)','Hall agence DIVO',NULL,NULL,'actif','2026-08-28 18:41:24','2026-08-28 18:41:37'),(3,2,'CAM03 - ENTREE CFI/STOCK','HIKVISION','DS-7608NI-K1/8P(B)','Couloir d\'entr├®e CFI/STOCK',NULL,NULL,'actif','2026-08-28 18:42:56','2026-08-28 18:42:56'),(4,2,'CAM04 - CFI','HIKVISION','DS-7608NI-K1/8P(B)','Bureau CAISSIERE',NULL,NULL,'actif','2026-08-28 18:44:32','2026-08-28 18:44:32'),(5,2,'CAM05 - ENTREE ARRIERE','HIKVISION','DS-7608NI-K1/8P(B)','Couloir entr├®e arri├¿re',NULL,NULL,'actif','2026-08-28 18:45:44','2026-08-28 18:45:44'),(6,2,'CAM06 - ENTREE PORTE ARRIERE','HIKVISION','DS-7608NI-K1/8P(B)','Porte d\'entr├®e arri├¿re',NULL,NULL,'actif','2026-08-28 18:48:32','2026-08-28 18:48:32'),(7,2,'CAM07 - BUREAU RA','HIKVISION','DS-7608NI-K1/8P(B)','Burean du responsable d\'agence',NULL,NULL,'actif','2026-08-28 18:49:27','2026-08-28 18:49:27');
/*!40000 ALTER TABLE `cameras` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `departments`
--

DROP TABLE IF EXISTS `departments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `departments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) NOT NULL,
  `code` varchar(20) NOT NULL,
  `description` text DEFAULT NULL,
  `actif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `departments_code_unique` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `departments`
--

LOCK TABLES `departments` WRITE;
/*!40000 ALTER TABLE `departments` DISABLE KEYS */;
INSERT INTO `departments` VALUES (1,'Administration des ventes','ADV',NULL,1,NULL,NULL),(2,'Direction financi├¿re et comptable','DFC',NULL,1,NULL,NULL),(3,'Secr├®tariat g├®n├®ral','SG',NULL,1,NULL,NULL),(4,'Direction technique et moyens','DDTM',NULL,1,NULL,NULL);
/*!40000 ALTER TABLE `departments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `employee_mission`
--

DROP TABLE IF EXISTS `employee_mission`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `employee_mission` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `mission_id` bigint(20) unsigned NOT NULL,
  `employee_id` bigint(20) unsigned NOT NULL,
  `role` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `employee_mission_mission_id_employee_id_unique` (`mission_id`,`employee_id`),
  KEY `employee_mission_employee_id_foreign` (`employee_id`),
  CONSTRAINT `employee_mission_employee_id_foreign` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`),
  CONSTRAINT `employee_mission_mission_id_foreign` FOREIGN KEY (`mission_id`) REFERENCES `missions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `employee_mission`
--

LOCK TABLES `employee_mission` WRITE;
/*!40000 ALTER TABLE `employee_mission` DISABLE KEYS */;
/*!40000 ALTER TABLE `employee_mission` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `employees`
--

DROP TABLE IF EXISTS `employees`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `employees` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `matricule` varchar(255) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `prenom` varchar(255) NOT NULL,
  `poste` varchar(255) DEFAULT NULL,
  `department_id` bigint(20) unsigned DEFAULT NULL,
  `site_id` bigint(20) unsigned DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `telephone` varchar(255) DEFAULT NULL,
  `date_embauche` date DEFAULT NULL,
  `statut` enum('actif','inactif','suspendu','sorti') NOT NULL DEFAULT 'actif',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `employees_matricule_unique` (`matricule`),
  KEY `employees_department_id_foreign` (`department_id`),
  KEY `employees_site_id_foreign` (`site_id`),
  CONSTRAINT `employees_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL,
  CONSTRAINT `employees_site_id_foreign` FOREIGN KEY (`site_id`) REFERENCES `sites` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `employees`
--

LOCK TABLES `employees` WRITE;
/*!40000 ALTER TABLE `employees` DISABLE KEYS */;
INSERT INTO `employees` VALUES (1,'LD-0012021','ABOYA','Gnamian Josephine Epse KOUAME','Charg├®e Appro OM',1,1,'josephine.aboya@lean-dist.ci','07 47 85 60 41',NULL,'actif',NULL,'2026-08-31 11:01:11','2026-11-06 16:06:06',NULL),(2,'LD-0022021','ACHI','Mariette Paule Andrea','Caissi├¿re',2,6,'mariette.achi@lean-dist.ci','07 59 39 19 06',NULL,'actif',NULL,'2026-09-03 16:42:02','2026-11-06 16:06:06',NULL),(3,'LD-0032025','ADOU','Sopie Sidoine Elodie','Caissi├¿re',2,12,'elodieadou@lean-dist.ci','07 00 97 23 46',NULL,'actif',NULL,'2026-09-03 16:48:34','2026-11-06 16:06:06',NULL),(4,'LD-0042020','AGBASSI','Bissi Roselin','Assistant RH',3,1,'agbassibissi@lean-dist.ci','07 08 53 14 37',NULL,'actif',NULL,'2026-09-03 16:53:00','2026-11-06 16:06:06',NULL),(5,'LD-0052025','ALLIALI','Agoh In├¿s Michelle','Charg├®e Appro OM',1,1,'ines.alliali@lean-dist.ci','07 58 48 15 04',NULL,'actif',NULL,'2026-09-03 17:01:22','2026-11-06 16:06:06',NULL),(6,'LD-0062023','KAMAGATE','Sena Lassane','MOM & PDVLE',4,1,'sena.kamagate@lean-dist.ci','07 48 39 21 09',NULL,'actif',NULL,'2026-09-05 12:36:14','2026-11-06 16:06:06',NULL),(7,'LD-0072024','NADJE','Pacome Aurelien Ouesse','Team Leader',4,8,'pacome.nadje@lean-dist.ci','0749362921',NULL,'actif',NULL,'2026-09-11 12:21:39','2026-11-06 16:06:06',NULL),(8,'LD-0082024','KONAN','N\'dri Felix','Team Leader',4,2,'felix.konan@lean-dist.ci','07 08 75 75 06',NULL,'actif',NULL,'2026-09-11 12:55:25','2026-11-06 16:06:06',NULL);
/*!40000 ALTER TABLE `employees` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `equipements`
--

DROP TABLE IF EXISTS `equipements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `equipements` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code_inventaire` varchar(255) NOT NULL,
  `designation` varchar(255) NOT NULL,
  `type` enum('ordinateur','imprimante','serveur','switch','routeur','camera','alarme','autre') NOT NULL,
  `marque` varchar(255) DEFAULT NULL,
  `modele` varchar(255) DEFAULT NULL,
  `numero_serie` varchar(255) DEFAULT NULL,
  `statut` enum('disponible','attribue','en_reparation','hors_service') NOT NULL DEFAULT 'disponible',
  `site_id` bigint(20) unsigned NOT NULL,
  `date_acquisition` date DEFAULT NULL,
  `valeur` decimal(10,2) DEFAULT NULL,
  `qr_code` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `equipements_code_inventaire_unique` (`code_inventaire`),
  KEY `equipements_site_id_foreign` (`site_id`),
  CONSTRAINT `equipements_site_id_foreign` FOREIGN KEY (`site_id`) REFERENCES `sites` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `equipements`
--

LOCK TABLES `equipements` WRITE;
/*!40000 ALTER TABLE `equipements` DISABLE KEYS */;
INSERT INTO `equipements` VALUES (1,'EQ-ORD-00001','LENOVO Thinkpad','ordinateur','LENOVO','Thinkpad E16 Gen1','PF51M5ZT','attribue',1,'2021-01-04',750000.00,'qrcodes/EQ-ORD-00001.svg','LENOVO Thinkpad E16 Gen1 - PF51M5ZT \r\n1TB SDD/16Gb RAM/CORE i5','2026-08-31 11:04:31','2026-10-22 17:15:14'),(2,'EQ-ORD-00002','HP LAPTOP','ordinateur','HP','15-fd0065nk','1H84231HNL','attribue',6,NULL,340000.00,'qrcodes/EQ-ORD-00002.svg','HP 15-fd0065nk | 1H84231HNL \r\n500Gb SDD/8Gb RAM/CORE i3','2026-09-03 16:45:24','2026-09-11 12:59:45'),(3,'EQ-ORD-00003','HP LAPTOP','ordinateur','HP','15-fd0065nk','SN','attribue',12,NULL,340000.00,'qrcodes/EQ-ORD-00003.svg','HP 15-fd0065nk |S/N|500Gb SDD/8Gb RAM/CORE i3','2026-09-03 16:49:57','2026-09-03 16:50:39'),(4,'EQ-ORD-00004','HP LAPTOP','ordinateur','HP','15-fd0065nk','1H84231APB','attribue',1,NULL,340000.00,'qrcodes/EQ-ORD-00004.svg','HP 15-fd0065nk |1H84231APB\r\n500Gb SDD/8Gb RAM/CORE i3','2026-09-03 16:53:51','2026-09-03 16:54:53'),(5,'EQ-ORD-00005','HP LAPTOP','ordinateur','HP','15-fd0065nk','1H84231HMC','disponible',1,NULL,340000.00,'qrcodes/EQ-ORD-00005.svg','HP 15-fd0065nk |1H84231HMC\r\n500Gb SDD/8Gb RAM/CORE i3','2026-09-03 17:02:14','2026-09-03 17:05:12'),(6,'EQ-ORD-00006','HP LAPTOP','ordinateur','HP','PROBOOK 460 G1 inchNoteBook PC','1H85390RXT','attribue',1,'2026-05-18',533898.00,'qrcodes/EQ-ORD-00006.svg','HP PROBOOK 460 G11\r\nCORE I5 / 16 Go Ram - 512Go DISQUE DUR SSD\r\nReseau - wifi - webcam - licence win 11pro\r\nEcran LED 16\" - pav├® num├®rique - clavier retro├®clair├®\r\nHousse portable torrente','2026-09-05 12:42:33','2026-09-05 12:43:56'),(7,'EQ-ORD-00007','HP LAPTOP','ordinateur','HP','250 G10 - B39P5AT#BH4','5CD52443RB','attribue',8,'2026-05-18',320000.00,'qrcodes/EQ-ORD-00007.svg','HP 250 15,6 inch G10 NoteBook PC\r\n500Gb DD / 8Gb RAM - 13th Gen core i3','2026-09-11 12:35:20','2026-09-11 12:38:03'),(8,'EQ-ORD-00008','HP LAPTOP','ordinateur','HP','250 G10 - B39P5AT#BH4','5CD52443RB - BSH4B24','attribue',2,'2026-05-18',320000.00,'qrcodes/EQ-ORD-00008.svg','DESKTOP-BSH4B24\r\nHP 250 15,6 inch G10 NoteBook PC\r\n500Gb DD / 8Gb RAM - 13th Gen core i3','2026-09-11 12:58:54','2026-09-11 13:01:14'),(9,'EQ-ORD-00009','HP LAPTOP','ordinateur','HP','HP 250 G10','5CD5243B5H','disponible',16,'2026-05-18',315000.00,'qrcodes/EQ-ORD-00009.svg','HP 250 G10 500GB/8gb ram 13TH GEN core i3','2026-10-10 09:42:46','2026-10-10 09:42:46');
/*!40000 ALTER TABLE `equipements` ENABLE KEYS */;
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
-- Table structure for table `interventions`
--

DROP TABLE IF EXISTS `interventions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `interventions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `numero_ticket` varchar(255) NOT NULL,
  `site_id` bigint(20) unsigned NOT NULL,
  `ressource_id` bigint(20) unsigned DEFAULT NULL,
  `equipement_id` bigint(20) unsigned DEFAULT NULL,
  `type` enum('depannage','installation','maintenance','support','autre') NOT NULL,
  `titre` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `priorite` enum('basse','normale','haute','critique') NOT NULL DEFAULT 'normale',
  `statut` enum('ouvert','en_cours','resolu','ferme') NOT NULL DEFAULT 'ouvert',
  `date_ouverture` date NOT NULL,
  `date_resolution` date DEFAULT NULL,
  `solution` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `interventions_numero_ticket_unique` (`numero_ticket`),
  KEY `interventions_site_id_foreign` (`site_id`),
  KEY `interventions_ressource_id_foreign` (`ressource_id`),
  KEY `interventions_equipement_id_foreign` (`equipement_id`),
  CONSTRAINT `interventions_equipement_id_foreign` FOREIGN KEY (`equipement_id`) REFERENCES `equipements` (`id`),
  CONSTRAINT `interventions_ressource_id_foreign` FOREIGN KEY (`ressource_id`) REFERENCES `ressources` (`id`),
  CONSTRAINT `interventions_site_id_foreign` FOREIGN KEY (`site_id`) REFERENCES `sites` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `interventions`
--

LOCK TABLES `interventions` WRITE;
/*!40000 ALTER TABLE `interventions` DISABLE KEYS */;
INSERT INTO `interventions` VALUES (1,'TKT-20261104-0001',1,1,1,'installation','NETTOYAGE PC','REINSTALLATION DU SYSTEME D\'EXPLOITATION ET NETTOYAGE','normale','resolu','2026-11-03','2026-11-04','R├®installation du syst├¿me','2026-11-04 21:34:00','2026-11-04 21:40:08');
/*!40000 ALTER TABLE `interventions` ENABLE KEYS */;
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `matricule_counters`
--

DROP TABLE IF EXISTS `matricule_counters`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `matricule_counters` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `last_number` int(10) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `matricule_counters_name_unique` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `matricule_counters`
--

LOCK TABLES `matricule_counters` WRITE;
/*!40000 ALTER TABLE `matricule_counters` DISABLE KEYS */;
/*!40000 ALTER TABLE `matricule_counters` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=35 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_06_09_124654_create_sites_table',1),(5,'2026_06_09_124655_create_equipements_table',1),(6,'2026_06_09_124655_create_ressources_table',1),(7,'2026_06_09_124656_create_attributions_table',1),(8,'2026_06_09_124656_create_restitutions_table',1),(9,'2026_06_09_124657_create_acces_wifis_table',1),(10,'2026_06_09_124657_create_cameras_table',1),(11,'2026_06_09_124658_create_alarmes_table',1),(12,'2026_06_09_124658_create_interventions_table',1),(13,'2026_06_09_124658_create_stocks_table',1),(14,'2026_09_07_102515_add_itoc_fields_to_sites_table',2),(15,'2026_09_07_102344_create_departments_table',3),(16,'2026_09_07_102718_create_employees_table',4),(17,'2026_09_07_103214_create_permission_tables',5),(18,'2026_09_07_102819_add_employee_id_to_users_table',6),(19,'2026_11_03_101739_add_type_equipement_to_acces_wifis_table',7),(20,'2026_11_12_165510_protect_stock_history_from_cascade_deletes',8),(21,'2026_11_16_125308_add_actif_to_ressources_table',8),(22,'2026_11_16_161833_protect_historical_resource_relations',8),(23,'2026_11_16_191442_protect_historical_equipment_relations',8),(24,'2026_11_17_100449_add_actif_to_users_table',8),(25,'2026_11_17_162554_protect_site_historical_relations',8),(26,'2026_11_18_142108_create_matricule_counters_table',8),(27,'2026_11_25_211429_change_mot_de_passe_to_text_in_acces_wifis_table',8),(28,'2026_11_27_104814_create_password_histories_table',8),(29,'2026_11_30_134238_create_missions_table',8),(30,'2026_11_30_134741_create_employee_mission_table',8),(31,'2026_11_30_135039_create_mission_depenses_table',8),(32,'2026_11_30_135526_create_mission_historiques_table',8),(33,'2026_12_06_133637_create_mission_counters_table',8),(34,'2026_12_08_230750_create_mission_depense_counters_table',8);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mission_counters`
--

DROP TABLE IF EXISTS `mission_counters`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mission_counters` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `annee` smallint(5) unsigned NOT NULL,
  `dernier_numero` int(10) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `mission_counters_annee_unique` (`annee`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mission_counters`
--

LOCK TABLES `mission_counters` WRITE;
/*!40000 ALTER TABLE `mission_counters` DISABLE KEYS */;
/*!40000 ALTER TABLE `mission_counters` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mission_depense_counters`
--

DROP TABLE IF EXISTS `mission_depense_counters`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mission_depense_counters` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `annee` smallint(5) unsigned NOT NULL,
  `dernier_numero` int(10) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `mission_depense_counters_annee_unique` (`annee`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mission_depense_counters`
--

LOCK TABLES `mission_depense_counters` WRITE;
/*!40000 ALTER TABLE `mission_depense_counters` DISABLE KEYS */;
/*!40000 ALTER TABLE `mission_depense_counters` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mission_depenses`
--

DROP TABLE IF EXISTS `mission_depenses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mission_depenses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `reference` varchar(255) NOT NULL,
  `mission_id` bigint(20) unsigned NOT NULL,
  `employee_id` bigint(20) unsigned DEFAULT NULL,
  `categorie` enum('transport','hebergement','restauration','achat_materiel','autres_frais') NOT NULL,
  `designation` varchar(255) NOT NULL,
  `montant` decimal(15,2) NOT NULL,
  `date_depense` date NOT NULL,
  `fournisseur` varchar(255) DEFAULT NULL,
  `numero_justificatif` varchar(255) DEFAULT NULL,
  `justificatif` text DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `mission_depenses_reference_unique` (`reference`),
  KEY `mission_depenses_mission_id_foreign` (`mission_id`),
  KEY `mission_depenses_employee_id_foreign` (`employee_id`),
  KEY `mission_depenses_created_by_foreign` (`created_by`),
  KEY `mission_depenses_categorie_index` (`categorie`),
  KEY `mission_depenses_date_depense_index` (`date_depense`),
  CONSTRAINT `mission_depenses_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  CONSTRAINT `mission_depenses_employee_id_foreign` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`),
  CONSTRAINT `mission_depenses_mission_id_foreign` FOREIGN KEY (`mission_id`) REFERENCES `missions` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mission_depenses`
--

LOCK TABLES `mission_depenses` WRITE;
/*!40000 ALTER TABLE `mission_depenses` DISABLE KEYS */;
/*!40000 ALTER TABLE `mission_depenses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mission_historiques`
--

DROP TABLE IF EXISTS `mission_historiques`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mission_historiques` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `mission_id` bigint(20) unsigned NOT NULL,
  `ancien_statut` varchar(255) DEFAULT NULL,
  `nouveau_statut` varchar(255) NOT NULL,
  `commentaire` text DEFAULT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `mission_historiques_mission_id_foreign` (`mission_id`),
  KEY `mission_historiques_user_id_foreign` (`user_id`),
  KEY `mission_historiques_nouveau_statut_index` (`nouveau_statut`),
  CONSTRAINT `mission_historiques_mission_id_foreign` FOREIGN KEY (`mission_id`) REFERENCES `missions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `mission_historiques_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mission_historiques`
--

LOCK TABLES `mission_historiques` WRITE;
/*!40000 ALTER TABLE `mission_historiques` DISABLE KEYS */;
/*!40000 ALTER TABLE `mission_historiques` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `missions`
--

DROP TABLE IF EXISTS `missions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `missions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `reference` varchar(255) NOT NULL,
  `objet` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `site_id` bigint(20) unsigned DEFAULT NULL,
  `demandeur_id` bigint(20) unsigned DEFAULT NULL,
  `date_depart` date NOT NULL,
  `date_retour_prevue` date NOT NULL,
  `date_retour_effective` date DEFAULT NULL,
  `moyen_transport` varchar(255) DEFAULT NULL,
  `statut` enum('en_attente','validee','en_cours','terminee','annulee') NOT NULL DEFAULT 'en_attente',
  `rapport` longtext DEFAULT NULL,
  `valide_par` bigint(20) unsigned DEFAULT NULL,
  `date_validation` timestamp NULL DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `missions_reference_unique` (`reference`),
  KEY `missions_site_id_foreign` (`site_id`),
  KEY `missions_demandeur_id_foreign` (`demandeur_id`),
  KEY `missions_valide_par_foreign` (`valide_par`),
  KEY `missions_created_by_foreign` (`created_by`),
  KEY `missions_statut_index` (`statut`),
  KEY `missions_date_depart_index` (`date_depart`),
  CONSTRAINT `missions_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  CONSTRAINT `missions_demandeur_id_foreign` FOREIGN KEY (`demandeur_id`) REFERENCES `employees` (`id`),
  CONSTRAINT `missions_site_id_foreign` FOREIGN KEY (`site_id`) REFERENCES `sites` (`id`),
  CONSTRAINT `missions_valide_par_foreign` FOREIGN KEY (`valide_par`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `missions`
--

LOCK TABLES `missions` WRITE;
/*!40000 ALTER TABLE `missions` DISABLE KEYS */;
/*!40000 ALTER TABLE `missions` ENABLE KEYS */;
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
INSERT INTO `model_has_roles` VALUES (1,'App\\Models\\User',1);
/*!40000 ALTER TABLE `model_has_roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_histories`
--

DROP TABLE IF EXISTS `password_histories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_histories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `password_histories_user_id_created_at_index` (`user_id`,`created_at`),
  CONSTRAINT `password_histories_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_histories`
--

LOCK TABLES `password_histories` WRITE;
/*!40000 ALTER TABLE `password_histories` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_histories` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=53 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permissions`
--

LOCK TABLES `permissions` WRITE;
/*!40000 ALTER TABLE `permissions` DISABLE KEYS */;
INSERT INTO `permissions` VALUES (1,'sites.view','web','2026-10-22 16:43:47','2026-10-22 16:43:47'),(2,'sites.create','web','2026-10-22 16:43:48','2026-10-22 16:43:48'),(3,'sites.update','web','2026-10-22 16:43:48','2026-10-22 16:43:48'),(4,'sites.delete','web','2026-10-22 16:43:48','2026-10-22 16:43:48'),(5,'equipements.view','web','2026-10-22 17:07:40','2026-10-22 17:07:40'),(6,'equipements.create','web','2026-10-22 17:07:40','2026-10-22 17:07:40'),(7,'equipements.update','web','2026-10-22 17:07:40','2026-10-22 17:07:40'),(8,'equipements.delete','web','2026-10-22 17:07:40','2026-10-22 17:07:40'),(9,'alarmes.view','web','2026-11-10 13:53:31','2026-11-10 13:53:31'),(10,'alarmes.create','web','2026-11-10 13:53:31','2026-11-10 13:53:31'),(11,'alarmes.update','web','2026-11-10 13:53:31','2026-11-10 13:53:31'),(12,'alarmes.delete','web','2026-11-10 13:53:31','2026-11-10 13:53:31'),(13,'cameras.view','web','2026-11-10 13:59:54','2026-11-10 13:59:54'),(14,'cameras.create','web','2026-11-10 13:59:54','2026-11-10 13:59:54'),(15,'cameras.update','web','2026-11-10 13:59:54','2026-11-10 13:59:54'),(16,'cameras.delete','web','2026-11-10 13:59:54','2026-11-10 13:59:54'),(17,'interventions.view','web','2026-11-10 15:15:49','2026-11-10 15:15:49'),(18,'interventions.create','web','2026-11-10 15:15:49','2026-11-10 15:15:49'),(19,'interventions.update','web','2026-11-10 15:15:49','2026-11-10 15:15:49'),(20,'interventions.delete','web','2026-11-10 15:15:49','2026-11-10 15:15:49'),(21,'ressources.view','web','2026-11-10 15:22:21','2026-11-10 15:22:21'),(22,'ressources.create','web','2026-11-10 15:22:21','2026-11-10 15:22:21'),(23,'ressources.update','web','2026-11-10 15:22:21','2026-11-10 15:22:21'),(24,'ressources.delete','web','2026-11-10 15:22:21','2026-11-10 15:22:21'),(25,'attributions.view','web','2026-11-10 15:26:12','2026-11-10 15:26:12'),(26,'attributions.create','web','2026-11-10 15:26:12','2026-11-10 15:26:12'),(27,'attributions.update','web','2026-11-10 15:26:12','2026-11-10 15:26:12'),(28,'attributions.delete','web','2026-11-10 15:26:12','2026-11-10 15:26:12'),(29,'restitutions.view','web','2026-11-10 15:31:11','2026-11-10 15:31:11'),(30,'restitutions.create','web','2026-11-10 15:31:11','2026-11-10 15:31:11'),(31,'restitutions.update','web','2026-11-10 15:31:11','2026-11-10 15:31:11'),(32,'restitutions.delete','web','2026-11-10 15:31:11','2026-11-10 15:31:11'),(33,'acces-wifis.view','web','2026-11-10 15:35:53','2026-11-10 15:35:53'),(34,'acces-wifis.create','web','2026-11-10 15:35:53','2026-11-10 15:35:53'),(35,'acces-wifis.update','web','2026-11-10 15:35:53','2026-11-10 15:35:53'),(36,'acces-wifis.delete','web','2026-11-10 15:35:53','2026-11-10 15:35:53'),(37,'stocks.view','web','2026-11-10 15:40:16','2026-11-10 15:40:16'),(38,'stocks.create','web','2026-11-10 15:40:16','2026-11-10 15:40:16'),(39,'stocks.update','web','2026-11-10 15:40:16','2026-11-10 15:40:16'),(40,'stocks.delete','web','2026-11-10 15:40:16','2026-11-10 15:40:16'),(41,'missions.view','web','2026-12-23 21:55:46','2026-12-23 21:55:46'),(42,'missions.create','web','2026-12-23 21:55:46','2026-12-23 21:55:46'),(43,'missions.update','web','2026-12-23 21:55:46','2026-12-23 21:55:46'),(44,'missions.delete','web','2026-12-23 21:55:46','2026-12-23 21:55:46'),(45,'missions.approve','web','2026-12-23 21:55:46','2026-12-23 21:55:46'),(46,'mission-depenses.view','web','2026-12-23 21:55:46','2026-12-23 21:55:46'),(47,'mission-depenses.create','web','2026-12-23 21:55:46','2026-12-23 21:55:46'),(48,'mission-depenses.update','web','2026-12-23 21:55:46','2026-12-23 21:55:46'),(49,'mission-depenses.delete','web','2026-12-23 21:55:46','2026-12-23 21:55:46');
/*!40000 ALTER TABLE `permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ressources`
--

DROP TABLE IF EXISTS `ressources`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ressources` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) NOT NULL,
  `prenom` varchar(255) NOT NULL,
  `matricule` varchar(255) NOT NULL,
  `poste` varchar(255) NOT NULL,
  `departement` varchar(255) DEFAULT NULL,
  `site_id` bigint(20) unsigned NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `telephone` varchar(255) DEFAULT NULL,
  `actif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ressources_matricule_unique` (`matricule`),
  KEY `ressources_site_id_foreign` (`site_id`),
  CONSTRAINT `ressources_site_id_foreign` FOREIGN KEY (`site_id`) REFERENCES `sites` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ressources`
--

LOCK TABLES `ressources` WRITE;
/*!40000 ALTER TABLE `ressources` DISABLE KEYS */;
INSERT INTO `ressources` VALUES (1,'ABOYA','Gnamian Josephine Epse KOUAME','LD-0012021','Charg├®e Appro OM','ADV',1,'josephine.aboya@lean-dist.ci','07 47 85 60 41',1,'2026-08-31 11:01:11','2026-08-31 11:01:11'),(2,'ACHI','Mariette Paule Andrea','LD-0022021','Caissi├¿re','DFC',6,'mariette.achi@lean-dist.ci','07 59 39 19 06',1,'2026-09-03 16:42:02','2026-09-03 16:42:02'),(3,'ADOU','Sopie Sidoine Elodie','LD-0032025','Caissi├¿re','DFC',12,'elodieadou@lean-dist.ci','07 00 97 23 46',1,'2026-09-03 16:48:34','2026-09-03 16:48:34'),(4,'AGBASSI','Bissi Roselin','LD-0042020','Assistant RH','SG',1,'agbassibissi@lean-dist.ci','07 08 53 14 37',1,'2026-09-03 16:53:00','2026-09-03 16:53:00'),(5,'ALLIALI','Agoh In├¿s Michelle','LD-0052025','Charg├®e Appro OM','ADV',1,'ines.alliali@lean-dist.ci','07 58 48 15 04',1,'2026-09-03 17:01:22','2026-09-03 17:01:22'),(6,'KAMAGATE','Sena Lassane','LD-0062023','MOM & PDVLE','DDTM',1,'sena.kamagate@lean-dist.ci','07 48 39 21 09',1,'2026-09-05 12:36:14','2026-09-05 12:36:14'),(7,'NADJE','Pacome Aurelien Ouesse','LD-0072024','Team Leader','DDTM',8,'pacome.nadje@lean-dist.ci','0749362921',1,'2026-09-11 12:21:39','2026-09-11 12:38:35'),(8,'KONAN','N\'dri Felix','LD-0082024','Team Leader','DDTM',2,'felix.konan@lean-dist.ci','07 08 75 75 06',1,'2026-09-11 12:55:25','2026-09-11 12:55:25');
/*!40000 ALTER TABLE `ressources` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `restitutions`
--

DROP TABLE IF EXISTS `restitutions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `restitutions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `attribution_id` bigint(20) unsigned NOT NULL,
  `date_restitution` date NOT NULL,
  `recu_par` varchar(255) NOT NULL,
  `etat_retour` enum('bon','acceptable','endommag├®','hors_service') NOT NULL,
  `observation` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `restitutions_attribution_id_foreign` (`attribution_id`),
  CONSTRAINT `restitutions_attribution_id_foreign` FOREIGN KEY (`attribution_id`) REFERENCES `attributions` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `restitutions`
--

LOCK TABLES `restitutions` WRITE;
/*!40000 ALTER TABLE `restitutions` DISABLE KEYS */;
INSERT INTO `restitutions` VALUES (1,5,'2025-04-05','GAEL GNEPROU','bon','Restitu├® suite ├á une rupture de contrat.','2026-09-03 17:05:12','2026-09-03 17:05:12');
/*!40000 ALTER TABLE `restitutions` ENABLE KEYS */;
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
INSERT INTO `role_has_permissions` VALUES (1,1),(2,1),(3,1),(4,1),(5,1),(6,1),(7,1),(8,1);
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
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'Super Admin','web','2026-10-22 16:45:14','2026-10-22 16:45:14');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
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
INSERT INTO `sessions` VALUES ('Fr93rEwQDNUWnmrVZHG5VU9pUJihbPc7xK8YHer7',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0','ZXlKcGRpSTZJa2xVWkZGNldFOHJlV0ZYTWpCWVlrUXJWMVZZYzBFOVBTSXNJblpoYkhWbElqb2lSaXMyUkhFMWIzQlpjMk5SVW1SVlFrWnZXbEIwY1VNdmFqZDVTR3RHUm1oNlJVSmFLMFpXVW5oYVlsWlpVRFJ0ZUZkSmVIcHNVa00wTW5VeE5rRTBVWFJDU1ZsSlpYVnhheXRtYlZSYVkxVnRORmszTlVaTFQzQjZTalpxZFdORk5XTjFSSFJJTTFreVUyRXZhemhRTmt0aFFXWnNSblE1ZUhwSFltMVdWalZXVkhjNU1VTkhVRFZhTlZrNGVFTTFSV2RNYmxWblNVWkhTM2RsYnpWamJVb3pTMjlOV1V4eEsxbExaVnBJTkRsUFN6RllUbWxpUkdOcWNISnZUSFZxSzFZd1RFbE9ORVo1WXpRMmNTODRaVWdyWkU1YVNVcDZiMlZ3YzI5aU5YSnhhRkI2ZFVwNmEweE5UMnQxVkVkYU5VNDFTR0pRWkRsVlp5OHpVVWxVUTI1NlYxWjJOUzkzZERCU2RtaFhaM2c0U0hOeFpXbHdkbmR3V2xwU1ZucHpNRVp0YzBkWGFEUjRjV1p3VUZsRVJGSllZa052Vms0M1ZFOU5jVnB6TkRSVFQxVkhPRFF6YW1aSWEwcDRNbXB0TmtWRVNtOVVOWEJ3WjNwbmNrVkxRelp4ZG5kRE16ZzNhVVpWYjFKUlJHeFJNMVV2VVRGSU5tdDZjRWhNTVhwcmQybHlRMVY1Vm1ZMU1YWXdVbGM1Y0haS1QxUXpSV1o2VTBjMFNHZ3djVTlTVkRNMGNtRm5TemhITlVGYVVIbG1lVmxqTVdOSmNUY3labVl2VjFsRWNHUjFVRFZrTm14eGNGSmFkVlZYUjNKT05IbExVMWxPVDFoNmJtMVZObXhXYTAxVU5VYzFjRWxJVmxKdVZGaHdhak14YVZoS1VHMUpabWhKYlU1c2NuVlJhMGg1ZEZWRGJ6TnJVbWsyVVVOSlJtOHplbFpSUkVnelVtMHZXbFJ3WmtadmFVdHBkM2hsVVVrMFBTSXNJbTFoWXlJNklqUXdNR1psWW1FMFpqWm1ZMkl6WlRSbU9HTm1NR1kxWlRjeVl6aGxPVFpsTVRBNFlqRXhPVEZrWlRNeU1XVTNOMkkxTTJJelpqRTVZakJqWXpFMlpUUWlMQ0owWVdjaU9pSWlmUT09',1798064670),('xD0gRl2t4JFisjb4cKuPFaJzYRbjx84rSt1FNj1P',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','YTo1OntzOjY6Il90b2tlbiI7czo0MDoid1l1QUhKeEs3UGtMTlZvZmNzUVpzVnFNakVqQUpTZUxuN2UyaU9CeCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjI3OiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvc2l0ZXMiO3M6NToicm91dGUiO3M6MTE6InNpdGVzLmluZGV4Ijt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9',1794393360);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sites`
--

DROP TABLE IF EXISTS `sites`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sites` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(20) DEFAULT NULL,
  `nom` varchar(255) NOT NULL,
  `ville` varchar(255) NOT NULL,
  `adresse` varchar(255) DEFAULT NULL,
  `responsable` varchar(255) DEFAULT NULL,
  `telephone` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `actif` tinyint(1) NOT NULL DEFAULT 1,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sites_code_unique` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sites`
--

LOCK TABLES `sites` WRITE;
/*!40000 ALTER TABLE `sites` DISABLE KEYS */;
INSERT INTO `sites` VALUES (1,'SITE-001','SIEGE LEAN DISTRIBUTION','DIVO (Loh-djiboua)','DIVO, quartier Gremien','HERVE STEPHANE EPONOU','0777393462',NULL,1,NULL,NULL,NULL,'2026-08-24 16:35:49','2026-08-28 19:08:59'),(2,'SITE-002','EO DIVO','DIVO (Loh-djiboua)','DIVO, quartier Pateau, derri├¿re ├á poste','IRIE Lou Djenan Suzanne','07 49 07 82 40',NULL,1,NULL,NULL,NULL,'2026-08-28 18:28:27','2026-09-03 16:08:21'),(3,'SITE-003','MINI-FRANCHISE HERMANKONO','HERMANKONO (L├┤h Djiboua)','Voix principale, route d\'abigan','MODA Mekapeu Elischa','07 48 06 61 27',NULL,1,NULL,NULL,NULL,'2026-08-28 18:34:57','2026-08-28 19:10:14'),(4,'SITE-004','EO HIRE','HIRE (L├┤h Djiboua)','Rue annexe pr├¿s de la banque NSIA','ZAGO Rachel Epse DALLI','07 09 03 24 28',NULL,1,NULL,NULL,NULL,'2026-08-31 09:59:15','2026-09-03 16:08:51'),(5,'SITE-005','MINI-FRANCHISE GUITRY','GUITRY (L├┤h Djiboua)','Axe principal, non loin de la gendarmerie nationale','OUATTARA Yadies Rosine Nad├¿ge Epse BROU','07 08 59 88 98',NULL,1,NULL,NULL,NULL,'2026-08-31 10:52:23','2026-08-31 10:52:23'),(6,'SITE-006','EO LAKOTA','LAKOTA (L├┤h Djiboua)','Voie secondaire juste derri├¿re la poste','ABOYA Nango Charles','07 79 55 05 94',NULL,1,NULL,NULL,NULL,'2026-09-01 16:05:54','2026-09-03 16:08:37'),(7,'SITE-007','EO OUME','OUME (G├┤h)','Voie principale non-loin de la station SHELL','BAILLY Ti├®ko F├®licit├®','07 07 02 05 68',NULL,1,NULL,NULL,NULL,'2026-09-03 12:19:47','2026-09-03 16:09:05'),(8,'SITE-008','BUREAU REGIONAL GAGNOA','GAGNOA (G├┤h)','Quartier Dioulabougou','N\'guessan Moro GILDAS Parfait','07 77 10 17 91',NULL,1,NULL,NULL,NULL,'2026-09-03 12:43:49','2026-11-02 12:10:38'),(9,'SITE-009','PDV GUIBEROUA','GUIBEROUA (G├┤h)','Voie principale, route de SINFRA','BEUGRE Rohon Aude-Ghislaine','07 59 21 59 39',NULL,1,NULL,NULL,NULL,'2026-09-03 12:49:19','2026-09-03 12:49:19'),(10,'SITE-010','MINI-FRANCHISE OURAGAHIO','OURAGAHIO (G├┤h)','March├® voie principale, route Bayota','ZADEON Ange Leatitia Bode','07 10 09 63 59',NULL,1,NULL,NULL,NULL,'2026-09-03 15:35:33','2026-09-03 16:12:17'),(11,'SITE-011','PDV BAYOTA','BAYOTA (G├┤h)','March├®, avant la gare SKAE','DJOUE Aya Wiliana','07 77 87 23 06',NULL,1,NULL,NULL,NULL,'2026-09-03 15:46:37','2026-09-03 15:46:37'),(12,'SITE-012','MINI-FRANCHISE FRESCO','FRESCO (Gb├┤kle)','Rue grand march├®','DJEDJESSE Meledje Etienne Alain','07 07 54 47 31',NULL,1,NULL,NULL,NULL,'2026-09-03 16:15:18','2026-09-03 16:15:18'),(13,'SITE-013','EO SASSANDRA','SASSANDRA (Gb├┤kle)','March├®, route de la chefferie','AMIAN Sylvestre Comoe N\'Guessan','07 09 44 04 07',NULL,1,NULL,NULL,NULL,'2026-09-03 16:17:36','2026-09-03 16:17:36'),(14,'SITE-014','PDV SASSANDRA','SASSANDRA (Gb├┤kle)','Rue ├á la descente du feu tricolor','KASSI Kouakou Arsene','07 49 91 06 28',NULL,1,NULL,NULL,NULL,'2026-09-03 16:19:29','2026-09-03 16:19:29'),(15,'SITE-015','PDV DAKPADOU','DAKPADOU (Gb├┤kle)','Voie principale','KONAN N\'guessan Anicet','07 47 02 67 20',NULL,1,NULL,NULL,NULL,'2026-09-03 16:21:05','2026-09-03 16:21:05'),(16,'SITE-016','PDV SAGO','SAGO (Gb├┤kle)','Voie principale','KONAN N\'guessan Anicet','07 47 02 67 20',NULL,1,NULL,NULL,NULL,'2026-09-03 16:22:23','2026-09-03 16:22:23');
/*!40000 ALTER TABLE `sites` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `stocks`
--

DROP TABLE IF EXISTS `stocks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `stocks` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `equipement_id` bigint(20) unsigned NOT NULL,
  `mouvement` enum('entree','sortie') NOT NULL,
  `quantite` int(11) NOT NULL DEFAULT 1,
  `motif` varchar(255) NOT NULL,
  `site_id` bigint(20) unsigned NOT NULL,
  `effectue_par` varchar(255) NOT NULL,
  `date_mouvement` date NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `stocks_equipement_id_foreign` (`equipement_id`),
  KEY `stocks_site_id_foreign` (`site_id`),
  CONSTRAINT `stocks_equipement_id_foreign` FOREIGN KEY (`equipement_id`) REFERENCES `equipements` (`id`),
  CONSTRAINT `stocks_site_id_foreign` FOREIGN KEY (`site_id`) REFERENCES `sites` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stocks`
--

LOCK TABLES `stocks` WRITE;
/*!40000 ALTER TABLE `stocks` DISABLE KEYS */;
/*!40000 ALTER TABLE `stocks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `employee_id` bigint(20) unsigned DEFAULT NULL,
  `actif` tinyint(1) NOT NULL DEFAULT 1,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_employee_id_unique` (`employee_id`),
  CONSTRAINT `users_employee_id_foreign` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,NULL,1,'Admin','admin@itsm.ci','2026-08-24 16:32:43','$2y$12$gSNXEgfmlPrLo2nV.xhpTOThW/HX5inBc6EEdHSPq6eGGHshE5Lsu',NULL,'2026-08-24 16:32:43','2026-08-24 16:32:43');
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

-- Dump completed on 2026-12-23 22:25:03
