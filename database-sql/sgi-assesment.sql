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


-- Dumping database structure for sgi-assesment
DROP DATABASE IF EXISTS `sgi-assesment`;
CREATE DATABASE IF NOT EXISTS `sgi-assesment` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `sgi-assesment`;

-- Dumping structure for table sgi-assesment.cache
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table sgi-assesment.cache: ~0 rows (approximately)

-- Dumping structure for table sgi-assesment.cache_locks
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table sgi-assesment.cache_locks: ~0 rows (approximately)

-- Dumping structure for table sgi-assesment.failed_jobs
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table sgi-assesment.failed_jobs: ~0 rows (approximately)

-- Dumping structure for table sgi-assesment.jobs
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table sgi-assesment.jobs: ~0 rows (approximately)

-- Dumping structure for table sgi-assesment.job_batches
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table sgi-assesment.job_batches: ~0 rows (approximately)

-- Dumping structure for table sgi-assesment.mahasiswa
CREATE TABLE IF NOT EXISTS `mahasiswa` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nim` char(15) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `jenis_kelamin` varchar(20) DEFAULT NULL,
  `tempat_lahir` varchar(255) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `alamat` text,
  `jurusan` varchar(100) DEFAULT NULL,
  `created_by` varchar(50) DEFAULT NULL,
  `updated_by` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `mahasiswa_nim_unique` (`nim`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table sgi-assesment.mahasiswa: ~0 rows (approximately)
REPLACE INTO `mahasiswa` (`id`, `nim`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `alamat`, `jurusan`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
	(2, '789456123', 'Jhon Wick', 'Pria', 'Bogor', '1990-01-01', 'Bogor', 'Hunter', 'bimomuhamadramdhan', 'bimomuhamadramdhan', '2026-02-07 14:43:37', '2026-02-07 14:43:37'),
	(3, '123456789', 'Jhon Snow', 'Pria', 'Bogor', '1990-01-01', 'Bogor', 'Knight', 'bimomuhamadramdhan', 'bimomuhamadramdhan', '2026-02-07 14:44:14', '2026-02-07 14:44:14');

-- Dumping structure for table sgi-assesment.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=35 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table sgi-assesment.migrations: ~1 rows (approximately)
REPLACE INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(30, '0001_01_01_000000_create_users_table', 1),
	(31, '0001_01_01_000001_create_cache_table', 1),
	(32, '0001_01_01_000002_create_jobs_table', 1),
	(33, '2026_02_07_170002_create_user_activities_table', 1),
	(34, '2026_02_07_205525_create_mahasiswa_table', 1);

-- Dumping structure for table sgi-assesment.password_reset_tokens
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table sgi-assesment.password_reset_tokens: ~0 rows (approximately)

-- Dumping structure for table sgi-assesment.sessions
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `payload` longtext NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table sgi-assesment.sessions: ~1 rows (approximately)
REPLACE INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
	('92PbVUnQIDflXTIINmhSQZYobdhZ0w94pOBuOSRb', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiWVc1MFpzOWdvVmk5TjBnTUZzQzF3aGNmWFFUTkkzRDBtMmdZdUpiWCI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czoyNjoiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2hvbWUiO31zOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czoyNzoiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2xvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1770528039),
	('v19Pbm2QvQCXhUSpU3P6xFU31LoLKUK6P8cOR2b5', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiVjFSMk5FQ3R4Z0Ntajh6TWc5WFV6QlNiaFVvUVRjUkRLSk82eVdodiI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czoyNjoiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2hvbWUiO31zOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czoyNjoiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2hvbWUiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=', 1770501271);

-- Dumping structure for table sgi-assesment.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `fullname` varchar(255) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `roles` tinyint DEFAULT '1',
  `active` tinyint(1) DEFAULT '1',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_by` varchar(50) DEFAULT NULL,
  `updated_by` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table sgi-assesment.users: ~0 rows (approximately)
REPLACE INTO `users` (`id`, `fullname`, `username`, `email`, `email_verified_at`, `password`, `roles`, `active`, `remember_token`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
	(1, 'Bimo M Ramdhan', 'bimomuhamadramdhan', 'bimomuhamadr@gmail.com', NULL, '$2y$12$a1EyoDQuyVUIQzILh98Wse55vS5bB0jI.m1t6OliUBco5gXjWrSu6', 0, 1, NULL, 'signup-sys', 'signup-sys', '2026-02-07 14:41:00', '2026-02-07 21:55:59'),
	(2, 'Administrator', 'administrator', 'admin@email.com', NULL, '$2y$12$FZIxNN9gJ8SIheOBAvuvPOTv6cZOP/TPrF5f5FCHPU7e.Cj6cpp6G', 1, 1, NULL, 'bimomuhamadramdhan', 'bimomuhamadramdhan', '2026-02-07 21:13:10', '2026-02-07 22:02:17'),
	(3, 'Tim Lambesis', 'lambesis', 'tim@email.com', NULL, '$2y$12$qF9.BHl/7IZ9fsxMVHOf5.Y6fZy2rAzHEtut1tGwRjWIGgCyuY1ui', 0, 1, NULL, 'signup-sys', 'signup-sys', '2026-02-07 22:15:20', '2026-02-07 22:15:29');

-- Dumping structure for table sgi-assesment.user_activities
CREATE TABLE IF NOT EXISTS `user_activities` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(50) DEFAULT NULL,
  `ip_address` varchar(50) DEFAULT NULL,
  `act_type` varchar(50) DEFAULT NULL,
  `act_param` text,
  `act_descr` text,
  `model` varchar(150) DEFAULT NULL,
  `model_id` varchar(150) DEFAULT NULL,
  `reference` text,
  `server` varchar(150) DEFAULT NULL,
  `updated_by` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table sgi-assesment.user_activities: ~0 rows (approximately)
REPLACE INTO `user_activities` (`id`, `username`, `ip_address`, `act_type`, `act_param`, `act_descr`, `model`, `model_id`, `reference`, `server`, `updated_by`, `created_at`, `updated_at`) VALUES
	(1, 'bimomuhamadramdhan', '127.0.0.1', 'LOGIN', NULL, 'Success Login from 127.0.0.1', NULL, NULL, NULL, NULL, NULL, '2026-02-07 14:41:05', '2026-02-07 14:41:05'),
	(2, 'bimomuhamadramdhan', '127.0.0.1', 'LOGIN', NULL, 'Success Login from 127.0.0.1', NULL, NULL, NULL, NULL, NULL, '2026-02-07 21:11:48', '2026-02-07 21:11:48'),
	(3, 'bimomuhamadramdhan', '127.0.0.1', 'LOGOUT', NULL, 'Logout from 127.0.0.1', NULL, NULL, NULL, NULL, NULL, '2026-02-07 21:53:17', '2026-02-07 21:53:17'),
	(4, 'administrator', '127.0.0.1', 'LOGIN', NULL, 'Success Login from 127.0.0.1', NULL, NULL, NULL, NULL, NULL, '2026-02-07 21:53:34', '2026-02-07 21:53:34'),
	(5, 'administrator', '127.0.0.1', 'LOGOUT', NULL, 'Logout from 127.0.0.1', NULL, NULL, NULL, NULL, NULL, '2026-02-07 21:55:52', '2026-02-07 21:55:52'),
	(6, 'bimomuhamadramdhan', '127.0.0.1', 'LOGIN', NULL, 'Success Login from 127.0.0.1', NULL, NULL, NULL, NULL, NULL, '2026-02-07 21:55:59', '2026-02-07 21:55:59'),
	(7, 'bimomuhamadramdhan', '127.0.0.1', 'LOGOUT', NULL, 'Logout from 127.0.0.1', NULL, NULL, NULL, NULL, NULL, '2026-02-07 22:01:52', '2026-02-07 22:01:52'),
	(8, 'administrator', '127.0.0.1', 'LOGIN', NULL, 'Success Login from 127.0.0.1', NULL, NULL, NULL, NULL, NULL, '2026-02-07 22:02:17', '2026-02-07 22:02:17'),
	(9, 'administrator', '127.0.0.1', 'LOGOUT', NULL, 'Logout from 127.0.0.1', NULL, NULL, NULL, NULL, NULL, '2026-02-07 22:11:48', '2026-02-07 22:11:48'),
	(10, 'lambesis', '127.0.0.1', 'LOGIN', NULL, 'Success Login from 127.0.0.1', NULL, NULL, NULL, NULL, NULL, '2026-02-07 22:15:29', '2026-02-07 22:15:29'),
	(11, 'lambesis', '127.0.0.1', 'LOGOUT', NULL, 'Logout from 127.0.0.1', NULL, NULL, NULL, NULL, NULL, '2026-02-07 22:20:38', '2026-02-07 22:20:38');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
