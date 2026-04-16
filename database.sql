-- cPanel ready SQL (schema + migration data + image paths)
USE azlantra_youth_affair;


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
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(80) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'admin','$2y$10$t9/3Czeowtb6r4eWxEjegeA1w7pZTAZKg.mjHNzBOUizBQVe1URfO','2026-04-16 14:02:48');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
DROP TABLE IF EXISTS `appointments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `appointments` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `email` varchar(160) NOT NULL,
  `appointment_date` date NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `appointments` DISABLE KEYS */;
INSERT INTO `appointments` VALUES (1,'Bilal Ahmed','03001234567','bilal.ahmed@example.com','2026-04-25','Requesting meeting regarding youth internship initiatives in district schools.','2026-04-10 16:10:00');
INSERT INTO `appointments` VALUES (2,'Ayesha Noor','03112223344','ayesha.noor@example.com','2026-04-28','Need guidance on local sports facility rehabilitation proposal.','2026-04-11 19:30:00');
INSERT INTO `appointments` VALUES (3,'Hamza Javed','03219876543','hamza.javed@example.com','2026-05-02','Seeking appointment for youth entrepreneurship awareness collaboration.','2026-04-13 00:00:00');
/*!40000 ALTER TABLE `appointments` ENABLE KEYS */;
DROP TABLE IF EXISTS `complaints`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `complaints` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `city` varchar(120) NOT NULL,
  `complaint` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `complaints` DISABLE KEYS */;
INSERT INTO `complaints` VALUES (1,'Fahad Karim','Karachi','Streetlights not working in our neighborhood for the last two weeks.','uploads/gallery/gallery_seed_07.png','2026-04-10 03:15:00');
INSERT INTO `complaints` VALUES (2,'Zainab Hussain','Hyderabad','Public park boundary wall is damaged and needs urgent repair.',NULL,'2026-04-10 21:25:00');
INSERT INTO `complaints` VALUES (3,'Imran Shah','Larkana','Water supply pressure remains very low during evening hours.',NULL,'2026-04-11 15:40:00');
/*!40000 ALTER TABLE `complaints` ENABLE KEYS */;
DROP TABLE IF EXISTS `reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `reviews` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `rating` tinyint(3) unsigned NOT NULL CHECK (`rating` between 1 and 5),
  `comment` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `reviews` DISABLE KEYS */;
INSERT INTO `reviews` VALUES (1,'Ali Raza',5,'Very responsive platform. Appointment process was smooth and transparent.','2026-03-21 17:20:00');
INSERT INTO `reviews` VALUES (2,'Sara Baloch',5,'Complaint tracking is clear and the team followed up quickly.','2026-03-24 22:10:00');
INSERT INTO `reviews` VALUES (3,'Noman Khan',4,'Good communication and respectful public dealing throughout the process.','2026-03-27 18:40:00');
INSERT INTO `reviews` VALUES (4,'Hina Akhtar',5,'Strong focus on youth and practical solutions to local issues.','2026-03-29 16:35:00');
INSERT INTO `reviews` VALUES (5,'Usman Tariq',4,'Website experience is easy on mobile and form submission works well.','2026-04-01 20:15:00');
INSERT INTO `reviews` VALUES (6,'Mahnoor Fatima',5,'Professional presentation and timely response from the support team.','2026-04-04 23:50:00');
/*!40000 ALTER TABLE `reviews` ENABLE KEYS */;
DROP TABLE IF EXISTS `gallery`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `gallery` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `image` varchar(255) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `location` varchar(150) NOT NULL,
  `event_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `gallery` DISABLE KEYS */;
INSERT INTO `gallery` VALUES (1,'uploads/gallery/gallery_seed_01.png','Media Interaction on Youth Empowerment','Discussed youth opportunities, digital outreach, and public service priorities in an open interview format.','Karachi','2026-03-18','2026-04-16 16:13:16');
INSERT INTO `gallery` VALUES (2,'uploads/gallery/gallery_seed_02.png','Courtesy Meeting with Syed Yousaf Raza Gillani','Held a formal meeting to discuss public coordination and policy priorities for youth development.','Islamabad','2026-02-26','2026-04-16 16:13:16');
INSERT INTO `gallery` VALUES (3,'uploads/gallery/gallery_seed_03.png','Consultation with Diplomatic Leadership','Focused on civic engagement, institutional collaboration, and citizen facilitation pathways.','Islamabad','2026-01-30','2026-04-16 16:13:16');
INSERT INTO `gallery` VALUES (4,'uploads/gallery/gallery_seed_04.png','Provincial Coordination Dialogue','Reviewed regional governance challenges and citizen service priorities through direct consultation.','Quetta','2025-12-14','2026-04-16 16:13:16');
INSERT INTO `gallery` VALUES (5,'uploads/gallery/gallery_seed_05.png','Official Meeting on Governance Affairs','Discussed development priorities, administrative coordination, and constituency support mechanisms.','Karachi','2026-03-05','2026-04-16 16:13:16');
INSERT INTO `gallery` VALUES (6,'uploads/gallery/gallery_seed_06.png','Stakeholder Visit for Public Service Reforms','Engaged with senior stakeholders to improve response speed and quality in public facilitation.','Karachi','2026-02-11','2026-04-16 16:13:16');
INSERT INTO `gallery` VALUES (7,'uploads/gallery/gallery_seed_07.png','Youth Engagement Session with Civil Service Representatives','Discussed youth policy execution, citizen communication, and practical reform implementation steps.','Karachi','2026-01-19','2026-04-16 16:13:16');
/*!40000 ALTER TABLE `gallery` ENABLE KEYS */;
DROP TABLE IF EXISTS `hero_slides`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `hero_slides` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `image` varchar(255) NOT NULL,
  `display_order` int(10) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `hero_slides` DISABLE KEYS */;
/*!40000 ALTER TABLE `hero_slides` ENABLE KEYS */;
DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `settings` (
  `id` tinyint(3) unsigned NOT NULL,
  `main_image` varchar(255) DEFAULT NULL,
  `main_quote` varchar(255) NOT NULL,
  `about_text` text NOT NULL,
  `phone` varchar(40) NOT NULL DEFAULT '+92 300 0000000',
  `fax` varchar(40) NOT NULL DEFAULT '+92 91 0000000',
  `office_address` text DEFAULT NULL,
  `map_embed_url` varchar(500) NOT NULL DEFAULT 'https://www.google.com/maps?q=Pakistan&output=embed',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `contact_phone` varchar(50) DEFAULT NULL,
  `contact_fax` varchar(50) DEFAULT NULL,
  `contact_address` text DEFAULT NULL,
  `contact_map` text DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES (1,'uploads/gallery/gallery_seed_01.png','Youth is the strength of our nation.','Public service leader focused on youth inclusion, policy dialogue, and fast citizen response across appointments, grievance redressal, and community outreach programs.','+92 300 0000000','+92 91 0000000','Office of Youth Affairs, Peshawar, Khyber Pakhtunkhwa, Pakistan','https://www.google.com/maps?q=Pakistan&output=embed','2026-04-16 17:05:05',NULL,NULL,NULL,NULL);
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

