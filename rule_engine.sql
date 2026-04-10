-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.30 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Dumping structure for table rule_engine.rules
CREATE TABLE IF NOT EXISTS `rules` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('condition','decision') COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table rule_engine.rules: ~7 rows (approximately)
INSERT INTO `rules` (`id`, `name`, `type`) VALUES
	(1, 'Decision Rule 1', 'decision'),
	(2, 'Condition Rule 1', 'condition'),
	(3, 'Decision Rule 2', 'decision'),
	(4, 'Condition Rule 2', 'condition'),
	(5, 'Decision Rule 3', 'decision'),
	(6, 'Decision Rule 4', 'decision'),
	(7, 'Condition Rule 3', 'condition');

-- Dumping structure for table rule_engine.rule_assignments
CREATE TABLE IF NOT EXISTS `rule_assignments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `rule_group_id` int NOT NULL,
  `rule_id` int NOT NULL,
  `parent_id` int DEFAULT NULL,
  `tier` int NOT NULL,
  `sort_order` int DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `rule_group_id` (`rule_group_id`),
  KEY `rule_id` (`rule_id`),
  KEY `parent_id` (`parent_id`),
  CONSTRAINT `rule_assignments_ibfk_1` FOREIGN KEY (`rule_group_id`) REFERENCES `rule_groups` (`id`),
  CONSTRAINT `rule_assignments_ibfk_2` FOREIGN KEY (`rule_id`) REFERENCES `rules` (`id`),
  CONSTRAINT `rule_assignments_ibfk_3` FOREIGN KEY (`parent_id`) REFERENCES `rule_assignments` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table rule_engine.rule_assignments: ~14 rows (approximately)
INSERT INTO `rule_assignments` (`id`, `rule_group_id`, `rule_id`, `parent_id`, `tier`, `sort_order`) VALUES
	(1, 1, 1, NULL, 1, 1),
	(2, 1, 2, NULL, 1, 2),
	(3, 1, 1, 2, 2, 1),
	(4, 1, 3, 2, 2, 2),
	(5, 2, 1, NULL, 2, 0),
	(6, 2, 2, NULL, 1, 0),
	(7, 1, 2, 2, 3, 0),
	(9, 2, 2, 6, 1, 0),
	(10, 1, 1, 7, 1, 0),
	(12, 2, 2, 9, 2, 0),
	(13, 2, 1, 9, 1, 0),
	(14, 2, 3, 12, 3, 0),
	(15, 2, 2, 12, 1, 0),
	(16, 1, 2, 10, 2, 0);

-- Dumping structure for table rule_engine.rule_groups
CREATE TABLE IF NOT EXISTS `rule_groups` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table rule_engine.rule_groups: ~2 rows (approximately)
INSERT INTO `rule_groups` (`id`, `name`) VALUES
	(1, 'Group A'),
	(2, 'Group B');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
