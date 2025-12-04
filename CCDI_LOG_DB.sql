/*
SQLyog Community v13.3.0 (64 bit)
MySQL - 10.4.32-MariaDB : Database - ccdilog
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`ccdilog` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;

USE `ccdilog`;

/*Table structure for table `users` */

DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','staff') DEFAULT 'staff',
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `users` */

insert  into `users`(`id`,`username`,`password`,`role`) values 
(1,'admin01','admin123','admin'),
(2,'mark01','staff01','staff');

/*Table structure for table `visitors` */

DROP TABLE IF EXISTS `visitors`;

CREATE TABLE `visitors` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `date_of_visit` date NOT NULL,
  `time_of_visit` time NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `contact` varchar(20) DEFAULT NULL,
  `school_office` varchar(150) DEFAULT NULL,
  `purpose` enum('inquiry','exam','visit') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=57 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `visitors` */

insert  into `visitors`(`id`,`first_name`,`last_name`,`date_of_visit`,`time_of_visit`,`address`,`contact`,`school_office`,`purpose`,`created_at`) values 
(1,'John','Dela Cruz','2025-11-01','08:30:00','Sorsogon City','09151230001','CCDI','inquiry','2025-12-02 13:02:17'),
(2,'Maria','Santos','2025-11-02','09:15:00','Casiguran','09151230002','CCDI','exam','2025-12-02 13:02:17'),
(3,'Erwin','Lopez','2025-11-03','10:00:00','Gubat','09151230003','SSU','exam','2025-12-02 13:02:17'),
(4,'Anne','Reyes','0000-00-00','10:45:00','Bulan','09151230004','CCDI','inquiry','2025-12-02 13:02:17'),
(5,'Kevin','Torres','0000-00-00','11:00:00','Barcelona','09151230005','DOT','visit','2025-12-02 13:02:17'),
(6,'Jessa','Marquez','0000-00-00','08:20:00','Sorsogon City','09151230006','DOH','visit','2025-12-02 13:02:17'),
(7,'Robert','Cruz','0000-00-00','09:05:00','Gubat','09151230007','PNP','visit','2025-12-02 13:02:17'),
(8,'Aira','Bautista','0000-00-00','10:30:00','Irosin','09151230008','TESDA','inquiry','2025-12-02 13:02:17'),
(9,'Mark','Luna','0000-00-00','11:45:00','Juban','09151230009','CCDI','exam','2025-12-02 13:02:17'),
(10,'Sophia','Garcia','0000-00-00','08:40:00','Sorsogon City','09151230010','SSU','exam','2025-12-02 13:02:17'),
(11,'Patrick','Ramos','0000-00-00','09:30:00','Prieto Diaz','09151230011','CCDI','visit','2025-12-02 13:02:17'),
(12,'Celine','Flores','0000-00-00','10:15:00','Matnog','09151230012','DepEd','inquiry','2025-12-02 13:02:17'),
(13,'Jake','Domingo','0000-00-00','11:20:00','Sta. Magdalena','09151230013','LGU','inquiry','2025-12-02 13:02:17'),
(14,'Hazel','Villanueva','0000-00-00','08:10:00','Bacon','09151230014','CCDI','visit','2025-12-02 13:02:17'),
(15,'Leonard','Ocampo','0000-00-00','09:25:00','Sorsogon City','09151230015','DOT','inquiry','2025-12-02 13:02:17'),
(16,'Faye','Ignacio','0000-00-00','10:50:00','Casiguran','09151230016','TESDA','visit','2025-12-02 13:02:17'),
(17,'Kyle','Rivera','0000-00-00','08:55:00','Gubat','09151230017','CCDI','inquiry','2025-12-02 13:02:17'),
(18,'Diane','Rosales','0000-00-00','09:40:00','Bulan','09151230018','CCDI','visit','2025-12-02 13:02:17'),
(19,'Joseph','Tan','0000-00-00','10:05:00','Barcelona','09151230019','SSU','inquiry','2025-12-02 13:02:17'),
(20,'Bea','Castro','0000-00-00','11:30:00','Irosin','09151230020','LGU','visit','2025-12-02 13:02:17'),
(21,'Rico','Sarmiento','0000-00-00','08:25:00','Sorsogon City','09151230021','DILG','visit','2025-12-02 13:02:17'),
(22,'Nina','Pascual','0000-00-00','09:45:00','Gubat','09151230022','TESDA','inquiry','2025-12-02 13:02:17'),
(23,'Daniel','Fernandez','0000-00-00','10:55:00','Casiguran','09151230023','CCDI','exam','2025-12-02 13:02:17'),
(24,'Kristine','Medina','0000-00-00','11:10:00','Bulan','09151230024','PNP','inquiry','2025-12-02 13:02:17'),
(25,'Allan','Ponce','0000-00-00','08:35:00','Sorsogon City','09151230025','DepEd','inquiry','2025-12-02 13:02:17'),
(26,'Mia','Rodriguez','0000-00-00','09:20:00','Irosin','09151230026','LGU','visit','2025-12-02 13:02:17'),
(27,'Harold','Jimenez','0000-00-00','10:15:00','Matnog','09151230027','DOH','visit','2025-12-02 13:02:17'),
(28,'Bianca','Navarro','0000-00-00','11:40:00','Juban','09151230028','CCDI','exam','2025-12-02 13:02:17'),
(29,'Cyril','Padilla','0000-00-00','08:50:00','Gubat','09151230029','TESDA','visit','2025-12-02 13:02:17'),
(30,'Lara','Santos','0000-00-00','09:55:00','Sorsogon City','09151230030','DILG','visit','2025-12-02 13:02:17'),
(31,'John','Dela Cruz','2025-11-01','08:30:00','Sorsogon City','09151230001','CCDI','inquiry','2025-12-03 19:31:07'),
(32,'Maria','Santos','2025-11-01','10:05:00','Legazpi City','09178934567','CCDI','exam','2025-12-03 19:31:07'),
(33,'Robert','Villanueva','2025-11-02','09:00:00','Daraga, Albay','09271238900','Guidance','visit','2025-12-03 19:31:07'),
(34,'Alyssa','Torres','2025-11-02','14:20:00','Sorsogon City','09185674321','Admissions','exam','2025-12-03 19:31:07'),
(35,'Daniel','Reyes','2025-11-03','08:50:00','Bulusan, Sorsogon','09981230045','CCDI','inquiry','2025-12-03 19:31:07'),
(36,'Jasmine','Ocampo','2025-11-03','13:40:00','Gubat, Sorsogon','09172346789','Dean Office','inquiry','2025-12-03 19:31:07'),
(37,'Mark','Guzman','2025-11-04','10:15:00','Tabaco City','09191237890','Registrar','inquiry','2025-12-03 19:31:07'),
(38,'Elena','Delos Reyes','2025-11-04','15:05:00','Legazpi City','09177880012','Accounting','inquiry','2025-12-03 19:31:07'),
(39,'Steven','Lopez','2025-11-05','09:25:00','Naga City','09071234566','Registrar','visit','2025-12-03 19:31:07'),
(40,'Hanna','Vergara','2025-11-05','14:50:00','Sorsogon City','09189923344','Guidance','inquiry','2025-12-03 19:31:07'),
(41,'Patrick','Navarro','2025-11-06','08:45:00','Daraga, Albay','09273445567','SSU','exam','2025-12-03 19:31:07'),
(42,'Angela','Fernandez','2025-11-06','11:20:00','Gubat, Sorsogon','09086752312','CCDI','inquiry','2025-12-03 19:31:07'),
(43,'Kyle','Santiago','2025-11-07','10:10:00','Tabaco City','09285564123','Dean Office','visit','2025-12-03 19:31:07'),
(44,'Jessa','Romero','2025-11-07','15:30:00','Legazpi City','09174562009','SSU','visit','2025-12-03 19:31:07'),
(45,'Miguel','Bautista','2025-11-08','09:00:00','Sorsogon City','09181230050','CCDI','inquiry','2025-12-03 19:31:07'),
(46,'Faith','Jimenez','2025-11-08','14:12:00','Daraga, Albay','09278895432','Guidance','inquiry','2025-12-03 19:31:07'),
(47,'Lucas','De Vera','2025-11-09','08:55:00','Naga City','09183450091','Admissions','visit','2025-12-03 19:31:07'),
(48,'Nicole','Velasco','2025-11-09','12:30:00','Legazpi City','09176543210','Accounting','exam','2025-12-03 19:31:07'),
(49,'Joseph','Aguilar','2025-11-10','09:45:00','Gubat, Sorsogon','09273334455','Registrar','inquiry','2025-12-03 19:31:07'),
(50,'Trixie','Cabrera','2025-11-10','15:00:00','Sorsogon City','09184567233','Dean Office','visit','2025-12-03 19:31:07'),
(51,'Rafael','Ramos','2025-11-11','08:35:00','Daraga, Albay','09192345678','CCDI','inquiry','2025-12-03 19:31:07'),
(52,'Chloe','Francisco','2025-11-11','13:25:00','Legazpi City','09084567781','SSU','exam','2025-12-03 19:31:07'),
(53,'Joel','Martinez','2025-11-12','09:20:00','Tabaco City','09195432108','Registrar','inquiry','2025-12-03 19:31:07'),
(54,'Celine','Soriano','2025-11-12','14:00:00','Gubat, Sorsogon','09082233441','Accounting','visit','2025-12-03 19:31:07'),
(55,'Brian','Ponce','2025-11-13','08:40:00','Legazpi City','09186633211','Admissions','inquiry','2025-12-03 19:31:07'),
(56,'Diana','Morales','2025-11-13','12:50:00','Naga City','09082334421','Dean Office','visit','2025-12-03 19:31:07');

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
