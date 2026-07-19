-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.4.3 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Dumping structure for table maintenance_db.activity_logs
CREATE TABLE IF NOT EXISTS `activity_logs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `activity` text,
  `user_name` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table maintenance_db.activity_logs: ~14 rows (approximately)
INSERT INTO `activity_logs` (`id`, `activity`, `user_name`, `created_at`) VALUES
	(1, 'Test Activity', 'Rishant', '2026-06-15 12:06:58'),
	(2, 'Test Activity', 'Rishant', '2026-06-15 12:07:10'),
	(3, 'Assigned ticket ID 1 to RAJ DAHIYA', '', '2026-06-16 09:10:45'),
	(4, 'Assigned ticket ID 3 to ', 'RISHANT KUMAR', '2026-06-16 09:15:42'),
	(5, 'Assigned ticket ID 3 to RAJ DAHIYA', 'RISHANT KUMAR', '2026-06-16 09:16:00'),
	(6, 'Assigned ticket ID 5 to RAJ DAHIYA', 'RISHANT KUMAR', '2026-06-16 09:25:46'),
	(7, 'Assigned ticket ID 6 to RAJ DAHIYA', 'RISHANT KUMAR', '2026-06-16 09:32:11'),
	(8, 'Assigned ticket ID 6 to RAJ DAHIYA', 'RISHANT KUMAR', '2026-06-16 09:42:14'),
	(9, 'Created a new ticket: CLEANNESS', 'ABHI', '2026-06-16 18:08:03'),
	(10, 'Assigned ticket ID 4 to Abhishek Kumar', 'RISHANT KUMAR', '2026-06-17 14:01:50'),
	(11, 'Created a new ticket: SHORT CIRCUIT', 'Rishika', '2026-06-17 16:55:47'),
	(12, 'Assigned ticket ID 5 to RAJ DAHIYA', 'RISHANT KUMAR', '2026-06-17 17:10:37'),
	(13, 'Completed ticket ID 5', 'RAJ DAHIYA', '2026-06-18 06:00:56'),
	(14, 'Completed ticket ID 5', 'RAJ DAHIYA', '2026-06-18 06:01:21');

-- Dumping structure for table maintenance_db.bills
CREATE TABLE IF NOT EXISTS `bills` (
  `id` int NOT NULL AUTO_INCREMENT,
  `client_name` varchar(100) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `paid_amount` decimal(10,2) DEFAULT NULL,
  `due_amount` decimal(10,2) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `payment_date` date DEFAULT NULL,
  `remarks` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `payment_link` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table maintenance_db.bills: ~2 rows (approximately)
INSERT INTO `bills` (`id`, `client_name`, `amount`, `paid_amount`, `due_amount`, `status`, `payment_date`, `remarks`, `created_at`, `payment_link`) VALUES
	(1, 'RISHIKA', 5000.00, 0.00, 5000.00, 'Due', '2026-06-02', 'Amound pending', '2026-06-15 08:22:43', NULL),
	(2, 'RISHIKA', 5000.00, 5000.00, 0.00, 'Paid', '2026-06-10', 'pay it asap.', '2026-06-15 09:02:32', 'https://pay.google.com');

-- Dumping structure for table maintenance_db.events
CREATE TABLE IF NOT EXISTS `events` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) DEFAULT NULL,
  `description` text,
  `event_date` date DEFAULT NULL,
  `event_time` time DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `is_read` int DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table maintenance_db.events: ~2 rows (approximately)
INSERT INTO `events` (`id`, `title`, `description`, `event_date`, `event_time`, `created_at`, `is_read`) VALUES
	(3, 'MOCK DRILL', 'there is a mock drill in society on 20th of June to learn about safety measures during any earthquake,etc.', '2027-06-20', '17:30:00', '2026-06-15 15:21:56', 1);

-- Dumping structure for table maintenance_db.maintenance_payments
CREATE TABLE IF NOT EXISTS `maintenance_payments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `client_name` varchar(100) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `utr_number` varchar(100) DEFAULT NULL,
  `payment_screenshot` varchar(255) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'Pending',
  `payment_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table maintenance_db.maintenance_payments: ~1 rows (approximately)
INSERT INTO `maintenance_payments` (`id`, `client_name`, `amount`, `utr_number`, `payment_screenshot`, `status`, `payment_date`) VALUES
	(1, 'ABHI', 8000.00, '74373430648', 'cropped-CIMAGE-Logo.jpg', 'Approved', '2026-06-19 09:41:27');

-- Dumping structure for table maintenance_db.maintenance_settings
CREATE TABLE IF NOT EXISTS `maintenance_settings` (
  `id` int NOT NULL AUTO_INCREMENT,
  `amount` decimal(10,2) NOT NULL,
  `qr_code` varchar(255) NOT NULL,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `due_day` int DEFAULT '10',
  `reminder_days` int DEFAULT '3',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table maintenance_db.maintenance_settings: ~1 rows (approximately)
INSERT INTO `maintenance_settings` (`id`, `amount`, `qr_code`, `updated_at`, `due_day`, `reminder_days`) VALUES
	(1, 8000.00, 'WhatsApp Image 2026-06-19 at 2.47.15 PM.jpeg', '2026-06-19 09:18:02', 10, 3);

-- Dumping structure for table maintenance_db.notices
CREATE TABLE IF NOT EXISTS `notices` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) DEFAULT NULL,
  `message` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL,
  `is_read` int DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table maintenance_db.notices: ~3 rows (approximately)
INSERT INTO `notices` (`id`, `title`, `message`, `created_at`, `updated_at`, `is_read`) VALUES
	(1, 'WATER SHORTAGE', 'There will be shortage in water supply in the society. Tommorow water will not come between 10 am to 8 pm, so store your water as per your convenience.', '2026-06-15 10:43:31', '2026-06-15 16:38:38', 1),
	(3, 'Ganesh Chaturthi', 'There will be a society meeting for discussing about all the things we will do during Ganesh Chaturthi. The meeting is on 22 June at 9 30 PM in society meeting room. Kindly be on time.', '2026-06-20 11:56:28', NULL, 0);

-- Dumping structure for table maintenance_db.tickets
CREATE TABLE IF NOT EXISTS `tickets` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `priority` varchar(50) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'New',
  `assigned_to` varchar(100) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_by` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `feedback` text,
  `rating` int DEFAULT NULL,
  `assigned_at` datetime DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL,
  `flat_no` varchar(50) DEFAULT NULL,
  `work_notes` text,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table maintenance_db.tickets: ~5 rows (approximately)
INSERT INTO `tickets` (`id`, `title`, `description`, `category`, `priority`, `status`, `assigned_to`, `image`, `created_by`, `created_at`, `feedback`, `rating`, `assigned_at`, `completed_at`, `flat_no`, `work_notes`) VALUES
	(1, 'electricity', '', 'Electrical', 'Low', 'Completed', 'RAJ DAHIYA', '', 'Rishika', '2026-06-14 14:07:39', NULL, NULL, '2026-06-14 19:37:39', '2026-06-16 23:29:42', NULL, NULL),
	(2, 'electricity', 'electricity failure in flat 302D', 'Electrical', 'Medium', 'Completed', 'RAJ DAHIYA', '', 'Rishika', '2026-06-14 14:08:08', 'Work has been done but the technician was not that polite and it takes a lot of time in fixing the problem.', 3, '2026-06-14 19:38:08', '2026-06-16 23:29:42', NULL, ''),
	(3, 'PLUMBING', 'water leakage in falt 302D', 'Plumbing', 'Low', 'Completed', 'RAJ DAHIYA', '', 'Rishika', '2026-06-14 14:08:42', NULL, NULL, '2026-06-14 19:38:42', '2026-06-17 19:32:31', NULL, NULL),
	(4, 'CLEANNESS', 'There is no cleaning in the society since 4 days and even the garbage collector is not coming since 2 days, where we will throw the garbages now, fix this problem asap.', 'Cleaning', 'High', 'Completed', 'Abhishek Kumar', '', 'ABHI', '2026-06-16 18:08:03', NULL, NULL, '2026-06-17 19:31:50', '2026-06-18 16:50:23', NULL, NULL),
	(5, 'SHORT CIRCUIT', 'Suddenly 30 minutes ago, there was a short circuit in my flat and now there is no electricity in my flat. please kindly fix it asap.', 'Electrical', 'High', 'Completed', 'RAJ DAHIYA', '', 'Rishika', '2026-06-17 16:55:47', 'Service was very late, we have to spend our whole night without electricity', 3, '2026-06-17 22:40:37', NULL, 'B-302', 'Checked wiring\r\nReplaced Damaged switch');

-- Dumping structure for table maintenance_db.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(50) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `reset_token` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text,
  `birthday` date DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `approval_status` varchar(20) DEFAULT 'Pending',
  `flat_no` varchar(50) DEFAULT NULL,
  `block_name` varchar(50) DEFAULT NULL,
  `emergency_contact` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table maintenance_db.users: ~6 rows (approximately)
INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`, `reset_token`, `phone`, `address`, `birthday`, `profile_image`, `approval_status`, `flat_no`, `block_name`, `emergency_contact`) VALUES
	(7, 'Rishika', 'workwithrishikaa@gmail.com', '$2y$10$.Y9YTBaYB9.OZzkAFO4.VupFtkA8Rn.sxPSdqPihkP6nwxxE8fPDS', 'Client', '2026-06-14 12:22:36', NULL, '9946552890', 'Gokuldham society, Powder Gilly, Goregaon west, Mumbai', '2002-07-09', '1781599256_Screenshot 2024-06-30 154545.png', 'Approved', 'C-403', 'BLOCK C', ''),
	(8, 'RISHANT KUMAR', 'rulstarrs@gmail.com', '$2y$10$tF9w1zs0LfO18I2Yl/Mh1uZ4OuSnUuFus74rXpVdB7N7vB1XCSHqu', 'Admin', '2026-06-14 14:10:29', 'e1e2dedfc0e5d428e9d0d78238863374', NULL, NULL, NULL, NULL, 'Approved', NULL, NULL, NULL),
	(9, 'RAJ DAHIYA', 'maintenancetracker2026@gmail.com', '$2y$10$WPVCCuezfppzpKQyZdIiFOoe2VwQHnHRY69WDh9u/d3Lsr1H4FG6W', 'Technician', '2026-06-14 14:55:08', NULL, NULL, NULL, NULL, NULL, 'Approved', NULL, NULL, NULL),
	(10, 'ABHI', 'abhinav420@gmail.com', '$2y$10$EqDareO0p8OHDtdp3NJofOmRRkxPKSw3EKUIx1kcpcn.Aus.hW5W.', 'Client', '2026-06-15 10:27:01', NULL, '6547839939', 'Gokuldham society, goregaon, Mumbai', '2004-06-09', '', 'Approved', 'B-302', 'BLOCK B', ''),
	(11, 'Ritik Singh', 'ritik123@gmail.com', '$2y$10$OSy1PTH52IabuWkXkXhnPOk1mp2LWKTd7COZb.mESext7G6GOfRgm', 'Client', '2026-06-16 15:28:42', NULL, NULL, NULL, NULL, NULL, 'Approved', NULL, NULL, NULL),
	(13, 'Abhishek Kumar', 'abhishek420@gmail.com', '$2y$10$90TmkJcauGtVe4sKkMbrcO0bQQjTITjjPIuKhrcDqQRye77eOdMKW', 'Technician', '2026-06-16 17:01:41', '19bd3a62cbd085e852417776007f1bdf', NULL, NULL, NULL, NULL, 'Approved', NULL, NULL, NULL);

-- Dumping structure for table maintenance_db.user_notifications
CREATE TABLE IF NOT EXISTS `user_notifications` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_name` varchar(100) DEFAULT NULL,
  `title` varchar(150) DEFAULT NULL,
  `message` text,
  `type` varchar(50) DEFAULT NULL,
  `is_read` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table maintenance_db.user_notifications: ~6 rows (approximately)
INSERT INTO `user_notifications` (`id`, `user_name`, `title`, `message`, `type`, `is_read`, `created_at`) VALUES
	(1, 'Rishika', 'New Notice', 'Ganesh Chaturthi', 'notice', 1, '2026-06-20 11:56:08'),
	(2, 'ABHI', 'New Notice', 'Ganesh Chaturthi', 'notice', 0, '2026-06-20 11:56:08'),
	(3, 'Ritik Singh', 'New Notice', 'Ganesh Chaturthi', 'notice', 0, '2026-06-20 11:56:08'),
	(4, 'Rishika', 'New Notice', 'Ganesh Chaturthi', 'notice', 1, '2026-06-20 11:56:28'),
	(5, 'ABHI', 'New Notice', 'Ganesh Chaturthi', 'notice', 0, '2026-06-20 11:56:28'),
	(6, 'Ritik Singh', 'New Notice', 'Ganesh Chaturthi', 'notice', 0, '2026-06-20 11:56:28');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
