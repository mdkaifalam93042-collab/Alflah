-- iRepair DB Backup
-- Host: 
-- Database: kathuriatechmech_db
-- Generation Time: 2026-05-15 10:13:55

DROP TABLE IF EXISTS `admin`;
CREATE TABLE `admin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(200) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `login_ip` varchar(100) NOT NULL,
  `login_date` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `admin` VALUES('1','Kathuria Techmech','admin@gmail.com','$2y$10$1LJv49.36FU3t4/iisGVMex7d5bBqtK/bFywE9mcORb7R7OjX86gW','9711466783','file_img_20260515_094557_6a069dfd58aa2.webp','::1','2026-05-15 09:21:56','2025-08-21 00:02:26','2026-05-15 09:45:57');

DROP TABLE IF EXISTS `pdf_items`;
CREATE TABLE `pdf_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `pdf_file` varchar(255) NOT NULL,
  `status` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `pdf_items` VALUES('24','Other Information','other-information','1778743200_download-1.jpg','1778743200_Kathuria-Techmech-updated-flyer-1.pdf','1','2026-05-14 12:50:00','2026-05-14 12:50:00');
INSERT INTO `pdf_items` VALUES('25','TC Rings Cooling Information','tc-rings-cooling-information','1778743248_download-2.jpg','1778743248_KTPL-TC-Rings-Cooling-System.pdf','1','2026-05-14 12:50:48','2026-05-14 12:50:48');
INSERT INTO `pdf_items` VALUES('26','Ready Stock List','ready-stock-list','1778743318_download-3.jpg','1778743318_STOCK-LIST-ON-09.05.2026.pdf','1','2026-05-14 12:51:58','2026-05-14 12:51:58');
INSERT INTO `pdf_items` VALUES('27','Kathuria Techmech Leaflet','kathuria-techmech-leaflet','1778743351_download-1.jpg','1778743351_Kathuria-Techmech-updated-flyer.pdf','1','2026-05-14 12:52:31','2026-05-14 12:57:56');

