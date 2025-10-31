-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Sep 18, 2025 at 07:39 PM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `laravelcareeproject`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_profile_data`
--

DROP TABLE IF EXISTS `admin_profile_data`;
CREATE TABLE IF NOT EXISTS `admin_profile_data` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `full_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `number` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_of_birth` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `profile_img` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `about_admin` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `zip_code` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `admin_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_profile_data`
--

INSERT INTO `admin_profile_data` (`id`, `full_name`, `email`, `number`, `date_of_birth`, `profile_img`, `about_admin`, `address`, `city`, `state`, `zip_code`, `country`, `admin_id`, `created_at`, `updated_at`) VALUES
(1, 'maria', 'mariafaisy@gmail.com', '12345678910', '15-june-1986', 'Dcwdklogin-banner.png', 'hey, I am the admin', 'Clifton Karachi', 'karachi', NULL, NULL, 'Pakistan', 3, '2025-09-18 14:34:56', '2025-09-18 14:37:22');

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

DROP TABLE IF EXISTS `appointments`;
CREATE TABLE IF NOT EXISTS `appointments` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `first_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `number` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `patient_id` int NOT NULL,
  `patient_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `doctor_id` int NOT NULL,
  `doctor_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `time` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `purpose` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Consulting_fee` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `booking_fee` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `first_name`, `last_name`, `email`, `number`, `address`, `patient_id`, `patient_name`, `doctor_id`, `doctor_name`, `date`, `time`, `purpose`, `Consulting_fee`, `booking_fee`, `total`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Maheen', 'Shahzad', 'maheen2407d@aptechgdn.net', '923158329411', 'karachi', 1, 'maheen', 2, 'Ali', '20 Sep 2025', '3:30 AM', 'Fever', '2200', '100', '2300', 'pending', '2025-09-18 14:28:15', '2025-09-18 14:28:15'),
(2, 'nomi', 'ashraf', 'noman@aptechgdn.net', '03102598345', 'DHA Karachi', 1, 'maheen', 2, 'Ali', '24 Sep 2025', '11:00 PM', 'General', '2200', '100', '2300', 'pending', '2025-09-18 14:29:02', '2025-09-18 14:29:02');

-- --------------------------------------------------------

--
-- Table structure for table `authmodels`
--

DROP TABLE IF EXISTS `authmodels`;
CREATE TABLE IF NOT EXISTS `authmodels` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_number` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'patient',
  `status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `authmodels`
--

INSERT INTO `authmodels` (`id`, `user_name`, `user_email`, `user_number`, `user_password`, `role`, `status`, `created_at`, `updated_at`) VALUES
(1, 'maheen', 'maheen2407d@aptechgdn.net', '923158329411', '$2y$12$ewkeFjJAobU1ST85T3TwQ.yMfzcIbn2AYEKWaaZaW/Mn0rwP3UV7u', 'patient', 'approved', '2025-09-18 14:14:47', '2025-09-18 14:14:47'),
(2, 'Ali', 'mmr.faisy@gmail.com', '03102235801', '$2y$12$pZLYMLSq3j95YXzsyDWrTuM0G6YXQxbOL3jcCnTeaDi5VVtzMMaLW', 'doctor', 'approved', '2025-09-18 14:19:28', '2025-09-18 14:19:28'),
(3, 'maria', 'mariafaisy@gmail.com', '12345678910', '$2y$12$bVtqM6PwgSwNYLbSX9Ha6.uamAi2C6Y4iQcAHbWvsjpmR.JgERa4q', 'admin', 'approved', '2025-09-18 14:34:19', '2025-09-18 14:34:19');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `doctors_time_slots`
--

DROP TABLE IF EXISTS `doctors_time_slots`;
CREATE TABLE IF NOT EXISTS `doctors_time_slots` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `doctor_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `doctor_email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `monday` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tuesday` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `wednesday` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `thursday` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `friday` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `saturday` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sunday` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `doctor_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `doctors_time_slots`
--

INSERT INTO `doctors_time_slots` (`id`, `doctor_name`, `doctor_email`, `monday`, `tuesday`, `wednesday`, `thursday`, `friday`, `saturday`, `sunday`, `doctor_id`, `created_at`, `updated_at`) VALUES
(1, 'Ali', 'mmr.faisy@gmail.com', '5.30 am - 3.30 pm', NULL, '10.30 pm - 11.30 pm', NULL, NULL, '12.00 am - 5.30 am', NULL, 2, '2025-09-18 14:21:14', '2025-09-18 14:21:32');

-- --------------------------------------------------------

--
-- Table structure for table `doctor_award_datas`
--

DROP TABLE IF EXISTS `doctor_award_datas`;
CREATE TABLE IF NOT EXISTS `doctor_award_datas` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `awards` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `year` int NOT NULL,
  `doctor_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `doctor_award_datas`
--

INSERT INTO `doctor_award_datas` (`id`, `awards`, `year`, `doctor_id`, `created_at`, `updated_at`) VALUES
(1, 'best performance of the year', 2024, 2, '2025-09-18 14:23:38', '2025-09-18 14:23:38');

-- --------------------------------------------------------

--
-- Table structure for table `doctor_education_datas`
--

DROP TABLE IF EXISTS `doctor_education_datas`;
CREATE TABLE IF NOT EXISTS `doctor_education_datas` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `degree` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `college_institute_university` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `year_of_completion` int NOT NULL,
  `doctor_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `doctor_education_datas`
--

INSERT INTO `doctor_education_datas` (`id`, `degree`, `college_institute_university`, `year_of_completion`, `doctor_id`, `created_at`, `updated_at`) VALUES
(1, 'MBBS', 'NED', 2019, 2, '2025-09-18 14:23:38', '2025-09-18 14:23:38');

-- --------------------------------------------------------

--
-- Table structure for table `doctor_experience_datas`
--

DROP TABLE IF EXISTS `doctor_experience_datas`;
CREATE TABLE IF NOT EXISTS `doctor_experience_datas` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `hospital_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `from` int NOT NULL,
  `to` int NOT NULL,
  `designation` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `doctor_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `doctor_experience_datas`
--

INSERT INTO `doctor_experience_datas` (`id`, `hospital_name`, `from`, `to`, `designation`, `doctor_id`, `created_at`, `updated_at`) VALUES
(1, 'Agha Khan hospital', 2019, 2024, 'dermatologist', 2, '2025-09-18 14:23:38', '2025-09-18 14:23:38');

-- --------------------------------------------------------

--
-- Table structure for table `doctor_profile_datas`
--

DROP TABLE IF EXISTS `doctor_profile_datas`;
CREATE TABLE IF NOT EXISTS `doctor_profile_datas` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `number` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gender` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_of_birth` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `profile_img` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `about_doctor` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `clinic_name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `clinic_address` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `clinic_img` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address_line1` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address_line2` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `postal_code` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `price` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `services` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `specialization` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `doctor_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `doctor_profile_datas`
--

INSERT INTO `doctor_profile_datas` (`id`, `user_name`, `email`, `number`, `gender`, `date_of_birth`, `profile_img`, `about_doctor`, `clinic_name`, `clinic_address`, `clinic_img`, `address_line1`, `address_line2`, `city`, `state`, `postal_code`, `country`, `price`, `services`, `specialization`, `doctor_id`, `created_at`, `updated_at`) VALUES
(1, 'Ali', 'mmr.faisy@gmail.com', '03102235801', 'male', '12-nov-2002', 'Almjwdoctor-02.jpg', 'I am A doctor of Skin with more than 5 years of experience and an authentic degree', 'Ali CLinic', 'Karachi', 'dSBxpfeature-01.jpg', NULL, NULL, 'karachi', NULL, NULL, 'Pakistan', '2200', 'Hair Problems ,Nail Problems, Skin Whitening', 'dermatologist', 2, '2025-09-18 14:20:45', '2025-09-18 14:23:38');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_08_22_141417_create_authmodels_table', 1),
(5, '2025_08_25_154346_create_specialities_table', 1),
(6, '2025_08_26_093400_create_website_settings_table', 1),
(7, '2025_08_26_190218_create_admin_profile_data_table', 1),
(8, '2025_08_27_191305_create_doctors_time_slots_table', 1),
(9, '2025_08_31_191854_create_doctor_profile_datas_table', 1),
(10, '2025_09_02_093936_create_doctor_education_datas_table', 1),
(11, '2025_09_02_124020_create_doctor_experience_datas_table', 1),
(12, '2025_09_02_151724_create_doctor_award_datas_table', 1),
(13, '2025_09_05_145254_create_appointments_table', 1),
(14, '2025_09_07_154523_create_patient_profile_datas_table', 1),
(15, '2025_09_16_075605_create_patient_reviews_table', 1),
(16, '2025_09_18_044954_create_patient_favourites_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `patient_favourites`
--

DROP TABLE IF EXISTS `patient_favourites`;
CREATE TABLE IF NOT EXISTS `patient_favourites` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `profile_img` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `specialization` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rating` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_of_feedback` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `price` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `doctor_id` int NOT NULL,
  `patient_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `patient_favourites`
--

INSERT INTO `patient_favourites` (`id`, `profile_img`, `user_name`, `specialization`, `rating`, `no_of_feedback`, `city`, `country`, `price`, `doctor_id`, `patient_id`, `created_at`, `updated_at`) VALUES
(1, 'Almjwdoctor-02.jpg', 'Ali', 'dermatologist', '0', '0', 'karachi', 'Pakistan', '2200', 2, 1, '2025-09-18 14:25:00', '2025-09-18 14:25:00');

-- --------------------------------------------------------

--
-- Table structure for table `patient_profile_datas`
--

DROP TABLE IF EXISTS `patient_profile_datas`;
CREATE TABLE IF NOT EXISTS `patient_profile_datas` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `first_name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_of_birth` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `blood_group` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `number` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gender` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `profile_img` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `zip_code` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `patient_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `patient_profile_datas`
--

INSERT INTO `patient_profile_datas` (`id`, `user_name`, `first_name`, `last_name`, `date_of_birth`, `blood_group`, `email`, `number`, `gender`, `profile_img`, `address`, `city`, `state`, `zip_code`, `country`, `patient_id`, `created_at`, `updated_at`) VALUES
(1, 'maheen', 'maheen', 'Shahzad', '12-oct-2007', 'AB+', 'maheen2407d@aptechgdn.net', '923158329411', 'female', 'eU6KMpatient1.jpg', NULL, 'karachi', NULL, NULL, 'Pakistan', 1, '2025-09-18 14:15:12', '2025-09-18 14:24:38');

-- --------------------------------------------------------

--
-- Table structure for table `patient_reviews`
--

DROP TABLE IF EXISTS `patient_reviews`;
CREATE TABLE IF NOT EXISTS `patient_reviews` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `patient_id` int NOT NULL,
  `patient_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `doctor_id` int NOT NULL,
  `doctor_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `rating` int NOT NULL,
  `review_title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `review_desc` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `patient_reviews`
--

INSERT INTO `patient_reviews` (`id`, `patient_id`, `patient_name`, `doctor_id`, `doctor_name`, `rating`, `review_title`, `review_desc`, `created_at`, `updated_at`) VALUES
(1, 1, 'maheen', 2, 'Ali', 4, 'Services', 'I am really amazed by the attention he gives to his patients. I have never seen such a good  doctor.', '2025-09-18 14:26:42', '2025-09-18 14:26:42'),
(2, 1, 'maheen', 2, 'Ali', 2, 'Medicine', 'Bad service. The last time I was pleased, but this time his behavior was completely different.', '2025-09-18 14:27:32', '2025-09-18 14:27:32');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `specialities`
--

DROP TABLE IF EXISTS `specialities`;
CREATE TABLE IF NOT EXISTS `specialities` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `speciality_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `speciality_img` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `specialities`
--

INSERT INTO `specialities` (`id`, `speciality_name`, `speciality_img`, `created_at`, `updated_at`) VALUES
(1, 'Psychoplogy', 'io6YWspecialities-02.png', '2025-09-18 14:35:40', '2025-09-18 14:35:40'),
(2, 'anapology', 'QQ4bsspecialities-03.png', '2025-09-18 14:35:50', '2025-09-18 14:35:50'),
(3, 'Urology', 'Yj8vsspecialities-01.png', '2025-09-18 14:36:00', '2025-09-18 14:36:00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `website_settings`
--

DROP TABLE IF EXISTS `website_settings`;
CREATE TABLE IF NOT EXISTS `website_settings` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `website_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `website_link` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Hospital_contact_number` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `website_settings`
--

INSERT INTO `website_settings` (`id`, `website_name`, `website_link`, `Hospital_contact_number`, `created_at`, `updated_at`) VALUES
(1, 'CARE', 'https://.care.hospital/', '13153695943', '2025-09-18 14:36:21', '2025-09-18 14:36:21');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
