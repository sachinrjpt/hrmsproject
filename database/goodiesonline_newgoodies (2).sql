-- phpMyAdmin SQL Dump
-- version 4.9.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Feb 03, 2026 at 06:33 PM
-- Server version: 5.7.44
-- PHP Version: 5.6.40

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `goodiesonline_newgoodies`
--

-- --------------------------------------------------------

--
-- Table structure for table `asset_category`
--

CREATE TABLE `asset_category` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` text COLLATE utf8mb4_unicode_ci,
  `status` enum('Y','N') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'N',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `depreciation_rate` text COLLATE utf8mb4_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `asset_category`
--

INSERT INTO `asset_category` (`id`, `name`, `status`, `created_at`, `updated_at`, `depreciation_rate`) VALUES
(12, 'Computing Devices', 'Y', '2025-12-16 12:16:51', '2025-12-16 12:16:51', '40'),
(13, 'Networking Devices', 'Y', '2025-12-16 12:38:22', '2025-12-16 12:38:22', '15'),
(14, 'Power & Backup Equipment', 'Y', '2025-12-16 12:43:18', '2025-12-16 12:43:18', '15'),
(15, 'Peripherals', 'Y', '2025-12-16 12:55:07', '2025-12-16 12:55:07', '15'),
(16, 'Printing & Scanning', 'Y', '2025-12-16 13:00:07', '2025-12-16 13:00:07', '15'),
(17, 'Storage Devices', 'Y', '2025-12-16 13:01:31', '2025-12-16 13:01:31', '15');

-- --------------------------------------------------------

--
-- Table structure for table `asset_maintenances`
--

CREATE TABLE `asset_maintenances` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `request_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `asset_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `asset_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `requested_by` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `request_date` date NOT NULL,
  `issue_description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('Pending','Approved','Completed','Non-Repairable','Requested','Rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pending',
  `project_names` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `budget_items` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `assigned_technician` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `repair_cost` decimal(20,0) DEFAULT NULL,
  `repair_description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `budget_requested_by` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `asset_maintenances`
--

INSERT INTO `asset_maintenances` (`id`, `request_id`, `asset_type`, `asset_id`, `requested_by`, `request_date`, `issue_description`, `status`, `project_names`, `budget_items`, `assigned_technician`, `repair_cost`, `repair_description`, `created_at`, `updated_at`, `budget_requested_by`) VALUES
(1, 'REQ1753419733', 'table', 'UT-tbl-0022', '18', '2025-07-25', 'ok', 'Completed', 'ok', 'ok', 'ok', '12', 'ok', '2025-07-24 23:32:13', '2025-07-25 00:12:01', '18');

-- --------------------------------------------------------

--
-- Table structure for table `asset_type`
--

CREATE TABLE `asset_type` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` text COLLATE utf8mb4_unicode_ci,
  `status` enum('Y','N') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `prefix` text COLLATE utf8mb4_unicode_ci,
  `concession` bigint(20) DEFAULT '0',
  `category` bigint(20) DEFAULT NULL,
  `depreciation_rate` text COLLATE utf8mb4_unicode_ci,
  `inv_no` int(11) NOT NULL DEFAULT '0',
  `asset_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `barcode` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `asset_type`
--

INSERT INTO `asset_type` (`id`, `name`, `status`, `created_at`, `updated_at`, `prefix`, `concession`, `category`, `depreciation_rate`, `inv_no`, `asset_type`, `barcode`) VALUES
(53, 'Desktop Computer', 'Y', '2025-12-16 12:18:29', '2025-12-16 12:36:08', 'DC', 0, 12, '40', 0, NULL, '7289590377'),
(54, 'Laptop', 'Y', '2025-12-16 12:36:25', '2025-12-16 12:36:25', 'LP', 0, 12, '40', 0, NULL, '9077248571'),
(55, 'Workstation', 'Y', '2025-12-16 12:36:42', '2025-12-16 12:36:42', 'WS', 0, 12, '40', 0, NULL, '8997051659'),
(56, 'Server (Physical)', 'Y', '2025-12-16 12:37:10', '2025-12-16 12:37:37', 'SP', 0, 12, '40', 0, NULL, '6957962556'),
(57, 'Virtual Server', 'Y', '2025-12-16 12:37:24', '2025-12-16 12:37:24', 'VS', 0, 12, '40', 0, NULL, '7939163839'),
(58, 'Thin Client', 'Y', '2025-12-16 12:37:56', '2025-12-16 12:37:56', 'TC', 0, 12, '40', 0, NULL, '8567293712'),
(59, 'Router', 'Y', '2025-12-16 12:38:52', '2025-12-16 12:38:52', 'RT', 0, 13, '15', 0, NULL, '3974344544'),
(60, 'Network Switch', 'Y', '2025-12-16 12:39:03', '2025-12-16 12:39:03', 'NS', 0, 13, '15', 0, NULL, '6138519334'),
(61, 'Firewall', 'Y', '2025-12-16 12:39:15', '2025-12-16 12:39:15', 'FW', 0, 13, '15', 0, NULL, '2279172772'),
(62, 'Modem', 'Y', '2025-12-16 12:39:29', '2025-12-16 12:39:29', 'MD', 0, 13, '15', 0, NULL, '5018338880'),
(63, 'Load Balancer', 'Y', '2025-12-16 12:39:41', '2025-12-16 12:39:41', 'LB', 0, 13, '15', 0, NULL, '8958649506'),
(64, 'Access Point (Wi-Fi)', 'Y', '2025-12-16 12:41:41', '2025-12-16 12:41:41', 'AP', 0, 13, '15', 0, NULL, '3465442744'),
(65, 'UPS', 'Y', '2025-12-16 12:43:47', '2025-12-16 12:43:47', 'UP', 0, 14, '15', 0, NULL, '4334976801'),
(66, 'Inverter', 'Y', '2025-12-16 12:44:04', '2025-12-16 12:44:04', 'IV', 0, 14, '15', 0, NULL, '2035578910'),
(67, 'Power Backup Unit', 'Y', '2025-12-16 12:44:28', '2025-12-16 12:44:28', 'PB', 0, 14, '15', 0, NULL, '1351593427'),
(68, 'SMPS', 'Y', '2025-12-16 12:44:39', '2025-12-16 12:44:39', 'SS', 0, 14, '15', 0, NULL, '3471768844'),
(69, 'Power Extension Boards', 'Y', '2025-12-16 12:45:03', '2025-12-16 12:45:03', 'EB', 0, 14, '15', 0, NULL, '9642205301'),
(70, 'Monitor', 'Y', '2025-12-16 12:56:46', '2025-12-16 12:56:46', 'MT', 0, 15, '15', 0, NULL, '4759187205'),
(71, 'Keyboard', 'Y', '2025-12-16 12:57:01', '2025-12-16 12:57:01', 'KB', 0, 15, '15', 0, NULL, '7864958743'),
(72, 'Mouse', 'Y', '2025-12-16 12:57:18', '2025-12-16 12:57:18', 'MU', 0, 15, '15', 0, NULL, '1376860010'),
(73, 'Webcam', 'Y', '2025-12-16 12:57:36', '2025-12-16 12:57:36', 'WC', 0, 15, '15', 0, NULL, '6932478217'),
(74, 'Headphones / Headset', 'Y', '2025-12-16 12:59:29', '2025-12-16 12:59:29', 'HS', 0, 15, '15', 0, NULL, '2631104934'),
(75, 'Docking Station', 'Y', '2025-12-16 12:59:44', '2025-12-16 12:59:44', 'DS', 0, 15, '15', 0, NULL, '1322486132'),
(76, 'Printer (Laser / Inkjet)', 'Y', '2025-12-16 13:00:26', '2025-12-16 13:00:26', 'PR', 0, 16, '15', 0, NULL, '2931339036'),
(77, 'Scanner', 'Y', '2025-12-16 13:00:42', '2025-12-16 13:00:42', 'SN', 0, 16, '15', 0, NULL, '1198502090'),
(78, 'All-in-One Printer', 'Y', '2025-12-16 13:01:00', '2025-12-16 13:01:00', 'OP', 0, 16, '15', 0, NULL, '5262783389'),
(79, 'Barcode Printer', 'Y', '2025-12-16 13:01:14', '2025-12-16 13:01:14', 'BP', 0, 16, '15', 0, NULL, '2543180012'),
(80, 'External Hard Disk', 'Y', '2025-12-16 13:01:51', '2025-12-16 13:01:51', 'ED', 0, 17, '15', 0, NULL, '7590083669'),
(81, 'Pen Drive', 'Y', '2025-12-16 13:02:02', '2025-12-16 13:02:02', 'PD', 0, 17, '15', 0, NULL, '1690318082'),
(82, 'NAS (Network Attached Storage)', 'Y', '2025-12-16 13:02:18', '2025-12-16 13:02:18', 'NA', 0, 17, '15', 0, NULL, '8463017427'),
(83, 'SSD / HDD', 'Y', '2025-12-16 13:02:39', '2025-12-16 13:02:39', 'HD', 0, 17, '15', 0, NULL, '7548227125'),
(84, 'Backup Tape Drive', 'Y', '2025-12-16 13:02:57', '2025-12-16 13:02:57', 'TD', 0, 17, '15', 0, NULL, '7316220042');

-- --------------------------------------------------------

--
-- Table structure for table `assignment`
--

CREATE TABLE `assignment` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `asset_name` text COLLATE utf8mb4_unicode_ci,
  `employee_name` text COLLATE utf8mb4_unicode_ci,
  `location` text COLLATE utf8mb4_unicode_ci,
  `department` text COLLATE utf8mb4_unicode_ci,
  `inventory` text COLLATE utf8mb4_unicode_ci,
  `status` enum('Y','N') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `all_return` text COLLATE utf8mb4_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `assignment`
--

INSERT INTO `assignment` (`id`, `asset_name`, `employee_name`, `location`, `department`, `inventory`, `status`, `created_at`, `updated_at`, `all_return`) VALUES
(5, '14', '6', 'Andhra', '2', '[{\"name\":\"Mouse\",\"date\":\"2025-03-08\",\"quantity\":\"10\",\"status\":\"Y\"},{\"name\":\"KeyBoard\",\"date\":\"2025-03-08\",\"quantity\":\"10\",\"status\":\"Y\"},{\"name\":\"Science Books\",\"date\":\"2025-03-27\",\"quantity\":\"2\",\"status\":\"Y\"},{\"name\":\"Test One\",\"date\":\"2025-03-29\",\"quantity\":\"1\",\"status\":\"Y\"},{\"name\":\"Test Two\",\"date\":\"2025-03-08\",\"quantity\":\"2\",\"status\":\"Y\"},{\"name\":\"Test Three\",\"date\":\"2025-03-28\",\"quantity\":\"1\",\"status\":\"Y\"}]', 'Y', '2025-03-08 10:47:42', '2025-05-17 06:35:03', 'Y'),
(6, '48', '17', 'asdfgn', '2', '[{\"name\":\"test\",\"date\":\"2025-05-13\",\"quantity\":\"2\",\"status\":\"N\"}]', 'Y', '2025-05-17 06:35:58', '2025-05-17 06:35:58', 'N'),
(7, '51', '7', 'asdfgn', '1', '[{\"name\":\"tv\",\"date\":\"2025-05-19\",\"quantity\":\"5\",\"status\":\"N\"}]', 'Y', '2025-05-17 06:37:58', '2025-05-17 06:38:23', 'N'),
(8, '47', '7', 'asdfgn', '1', '[{\"name\":\"1\",\"date\":\"2025-05-12\",\"quantity\":\"5\",\"status\":\"N\"},{\"name\":\"sdcs\",\"date\":\"2025-05-20\",\"quantity\":\"2\",\"status\":\"N\"},{\"name\":\"Zaxsdfgh\",\"date\":null,\"quantity\":\"52\",\"status\":\"N\"}]', 'Y', '2025-05-17 06:40:09', '2025-05-17 06:40:09', 'N'),
(9, '47', '17', 'asdfgn', '1', '[{\"name\":\"test\",\"date\":\"2025-05-30\",\"quantity\":\"3\",\"status\":\"N\"},{\"name\":\"cvkjfd\",\"date\":\"2025-05-05\",\"quantity\":\"5\",\"status\":\"N\"},{\"name\":\"na\",\"date\":\"2023-11-17\",\"quantity\":\"12\",\"status\":\"N\"}]', 'Y', '2025-05-17 06:41:58', '2025-05-17 06:41:58', 'N');

-- --------------------------------------------------------

--
-- Table structure for table `assign_asset`
--

CREATE TABLE `assign_asset` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `request_id` bigint(20) UNSIGNED NOT NULL,
  `asset_type_id` bigint(20) UNSIGNED NOT NULL,
  `asset_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remarks` text COLLATE utf8mb4_unicode_ci,
  `status` enum('assigned','return_request','final_returned') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'assigned',
  `assign_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `acknowledgement` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `assigned_by` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `acknowledgement_submitted_by` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `return_reason` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `returned_at` timestamp NULL DEFAULT NULL,
  `condition` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `comments` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `final_returned_by` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `final_returned_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `attendances`
--

CREATE TABLE `attendances` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `check_in` datetime DEFAULT NULL,
  `check_out` datetime DEFAULT NULL,
  `remark` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pending',
  `approved_by` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `from_check_in` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `from_check_out` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attendances`
--

INSERT INTO `attendances` (`id`, `user_id`, `check_in`, `check_out`, `remark`, `status`, `approved_by`, `from_check_in`, `from_check_out`, `created_at`, `updated_at`) VALUES
(278, 31, '2026-01-06 10:39:02', '2026-01-06 18:31:08', 'Present', 'full_day', NULL, 'Office', 'Office', '2026-01-06 05:09:02', '2026-01-06 13:01:08'),
(279, 30, '2026-01-06 10:40:11', '2026-01-06 18:32:29', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-06 05:10:11', '2026-01-06 13:02:29'),
(280, 32, '2026-01-06 10:40:40', '2026-01-06 18:30:54', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-06 05:10:40', '2026-01-06 13:00:54'),
(281, 29, '2026-01-06 11:07:04', '2026-01-06 18:38:39', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-06 05:37:04', '2026-01-06 13:08:39'),
(282, 31, '2026-01-07 10:44:16', '2026-01-07 18:36:43', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-07 05:14:16', '2026-01-07 13:06:43'),
(283, 32, '2026-01-07 10:44:53', '2026-01-07 18:47:26', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-07 05:14:53', '2026-01-07 13:17:26'),
(284, 30, '2026-01-07 10:51:58', '2026-01-07 18:40:08', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-07 05:21:58', '2026-01-07 13:10:08'),
(285, 29, '2026-01-07 10:52:38', '2026-01-07 18:43:19', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-07 05:22:38', '2026-01-07 13:13:19'),
(286, 31, '2026-01-08 10:39:49', '2026-01-08 18:32:19', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-08 05:09:49', '2026-01-08 13:02:19'),
(287, 32, '2026-01-08 10:40:01', '2026-01-08 18:36:23', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-08 05:10:01', '2026-01-08 13:06:23'),
(288, 30, '2026-01-08 10:51:12', NULL, NULL, 'present', NULL, 'Office', NULL, '2026-01-08 05:21:12', '2026-01-08 05:21:12'),
(289, 29, '2026-01-08 10:51:46', '2026-01-08 18:34:04', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-08 05:21:46', '2026-01-08 13:04:04'),
(290, 29, '2026-01-09 10:33:33', '2026-01-09 18:18:20', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-09 05:03:33', '2026-01-09 12:48:20'),
(291, 31, '2026-01-09 10:49:14', '2026-01-09 18:38:35', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-09 05:19:14', '2026-01-09 13:08:35'),
(292, 32, '2026-01-09 12:35:22', '2026-01-09 19:05:33', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-09 07:05:22', '2026-01-09 13:35:33'),
(293, 29, '2026-01-10 10:48:17', '2026-01-10 18:53:27', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-10 05:18:17', '2026-01-10 13:23:27'),
(294, 31, '2026-01-10 10:57:42', '2026-01-10 19:15:25', NULL, 'full_day', '34', 'Office', NULL, '2026-01-10 05:27:42', '2026-01-13 13:48:50'),
(295, 32, '2026-01-10 10:58:30', '2026-01-10 18:55:00', NULL, 'full_day', '34', 'Office', NULL, '2026-01-10 05:28:30', '2026-01-12 13:00:13'),
(296, 31, '2026-01-12 10:43:29', '2026-01-12 18:55:22', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-12 05:13:29', '2026-01-12 13:25:22'),
(297, 32, '2026-01-12 10:46:23', '2026-01-12 18:56:42', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-12 05:16:23', '2026-01-12 13:26:42'),
(298, 29, '2026-01-12 14:35:48', '2026-01-12 18:56:16', NULL, 'half_day', NULL, 'Office', 'Office', '2026-01-12 09:05:48', '2026-01-12 13:26:16'),
(299, 31, '2026-01-13 10:46:24', '2026-01-13 19:12:12', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-13 05:16:24', '2026-01-13 13:42:12'),
(300, 32, '2026-01-13 10:52:17', '2026-01-13 19:08:02', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-13 05:22:17', '2026-01-13 13:38:02'),
(301, 29, '2026-01-13 10:56:02', '2026-01-13 19:09:17', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-13 05:26:02', '2026-01-13 13:39:17'),
(302, 32, '2026-01-14 10:40:59', '2026-01-14 18:39:17', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-14 05:10:59', '2026-01-14 13:09:17'),
(303, 31, '2026-01-14 10:41:34', '2026-01-14 18:42:36', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-14 05:11:35', '2026-01-14 13:12:36'),
(304, 29, '2026-01-14 10:42:10', '2026-01-14 18:44:38', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-14 05:12:10', '2026-01-14 13:14:38'),
(305, 31, '2026-01-15 10:34:01', '2026-01-15 18:54:27', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-15 05:04:01', '2026-01-15 13:24:27'),
(306, 29, '2026-01-15 10:40:41', '2026-01-15 18:54:03', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-15 05:10:41', '2026-01-15 13:24:03'),
(307, 31, '2026-01-16 10:45:18', '2026-01-16 19:03:32', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-16 05:15:18', '2026-01-16 13:33:32'),
(308, 32, '2026-01-16 10:48:06', '2026-01-16 19:05:24', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-16 05:18:06', '2026-01-16 13:35:24'),
(309, 29, '2026-01-16 10:57:47', '2026-01-16 19:03:17', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-16 05:27:47', '2026-01-16 13:33:17'),
(310, 32, '2026-01-17 09:59:30', '2026-01-17 18:37:31', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-17 04:29:30', '2026-01-17 13:07:31'),
(311, 31, '2026-01-17 10:31:33', '2026-01-17 18:32:28', NULL, 'full_day', NULL, 'Office', 'Work from Home', '2026-01-17 05:01:33', '2026-01-17 13:02:28'),
(312, 29, '2026-01-17 10:40:16', '2026-01-17 18:31:18', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-17 05:10:16', '2026-01-17 13:01:18'),
(313, 31, '2026-01-19 10:38:23', '2026-01-19 18:39:43', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-19 05:08:23', '2026-01-19 13:09:43'),
(314, 32, '2026-01-19 10:38:26', '2026-01-19 18:40:45', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-19 05:08:26', '2026-01-19 13:10:45'),
(315, 29, '2026-01-19 10:44:37', '2026-01-19 18:41:34', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-19 05:14:37', '2026-01-19 13:11:34'),
(316, 29, '2026-01-20 10:35:59', '2026-01-20 18:40:34', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-20 05:05:59', '2026-01-20 13:10:34'),
(317, 31, '2026-01-20 10:42:59', '2026-01-20 18:39:52', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-20 05:12:59', '2026-01-20 13:09:52'),
(318, 32, '2026-01-20 10:44:51', '2026-01-20 18:39:40', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-20 05:14:51', '2026-01-20 13:09:40'),
(319, 31, '2026-01-21 10:44:36', '2026-01-21 18:44:58', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-21 05:14:36', '2026-01-21 13:14:58'),
(320, 32, '2026-01-21 10:46:45', '2026-01-21 18:45:06', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-21 05:16:45', '2026-01-21 13:15:06'),
(321, 29, '2026-01-21 10:59:20', '2026-01-21 18:44:11', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-21 05:29:20', '2026-01-21 13:14:11'),
(322, 31, '2026-01-22 10:41:20', '2026-01-22 19:07:39', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-22 05:11:20', '2026-01-22 13:37:39'),
(323, 32, '2026-01-22 10:41:42', '2026-01-22 19:08:53', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-22 05:11:42', '2026-01-22 13:38:53'),
(324, 29, '2026-01-22 10:44:54', '2026-01-22 19:46:43', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-22 05:14:54', '2026-01-22 14:16:43'),
(325, 32, '2026-01-23 11:39:01', '2026-01-23 19:08:58', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-23 06:09:01', '2026-01-23 13:38:58'),
(326, 31, '2026-01-23 11:56:49', '2026-01-23 19:09:14', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-23 06:26:49', '2026-01-23 13:39:14'),
(327, 29, '2026-01-23 13:02:33', '2026-01-23 19:08:04', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-23 07:32:33', '2026-01-23 13:38:04'),
(328, 32, '2026-01-27 10:42:58', '2026-01-27 19:11:46', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-27 05:12:58', '2026-01-27 13:41:46'),
(329, 29, '2026-01-27 10:57:07', '2026-01-27 19:12:18', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-27 05:27:07', '2026-01-27 13:42:18'),
(330, 37, '2026-01-27 14:24:38', '2026-01-27 19:20:58', NULL, 'half_day', NULL, 'Office', 'Office', '2026-01-27 08:54:38', '2026-01-27 13:50:58'),
(331, 29, '2026-01-28 10:23:52', '2026-01-28 18:37:53', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-28 04:53:52', '2026-01-28 13:07:53'),
(332, 36, '2026-01-28 10:25:16', '2026-01-28 18:38:53', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-28 04:55:16', '2026-01-28 13:08:53'),
(333, 31, '2026-01-28 10:50:46', '2026-01-28 18:38:17', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-28 05:20:46', '2026-01-28 13:08:17'),
(334, 32, '2026-01-28 10:51:35', '2026-01-28 18:38:36', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-28 05:21:35', '2026-01-28 13:08:36'),
(335, 37, '2026-01-28 11:03:36', '2026-01-28 18:38:35', NULL, 'full_day', '34', 'Office', NULL, '2026-01-28 05:33:36', '2026-01-29 05:23:08'),
(336, 36, '2026-01-29 10:17:31', '2026-01-29 18:58:39', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-29 04:47:31', '2026-01-29 13:28:39'),
(337, 37, '2026-01-29 10:35:37', '2026-01-29 18:37:44', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-29 05:05:37', '2026-01-29 13:07:44'),
(338, 29, '2026-01-29 10:44:17', '2026-01-29 18:58:14', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-29 05:14:17', '2026-01-29 13:28:14'),
(339, 32, '2026-01-29 10:48:31', '2026-01-29 18:58:58', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-29 05:18:31', '2026-01-29 13:28:58'),
(340, 31, '2026-01-29 10:48:48', '2026-01-29 18:58:35', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-29 05:18:48', '2026-01-29 13:28:35'),
(341, 36, '2026-01-30 10:23:11', '2026-01-30 18:55:03', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-30 04:53:11', '2026-01-30 13:25:03'),
(342, 31, '2026-01-30 10:45:51', '2026-01-30 18:49:41', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-30 05:15:51', '2026-01-30 13:19:41'),
(343, 32, '2026-01-30 10:51:30', '2026-01-30 18:52:12', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-30 05:21:30', '2026-01-30 13:22:12'),
(344, 37, '2026-01-30 10:51:34', '2026-01-30 18:47:26', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-30 05:21:34', '2026-01-30 13:17:26'),
(345, 36, '2026-01-31 10:28:55', '2026-01-31 18:58:55', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-31 04:58:55', '2026-01-31 13:28:55'),
(346, 32, '2026-01-31 10:49:27', '2026-01-31 18:58:28', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-31 05:19:27', '2026-01-31 13:28:28'),
(347, 29, '2026-01-31 10:51:51', '2026-01-31 18:53:57', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-31 05:21:51', '2026-01-31 13:23:57'),
(348, 37, '2026-01-31 11:10:05', '2026-01-31 19:48:44', NULL, 'full_day', NULL, 'Office', 'Office', '2026-01-31 05:40:05', '2026-01-31 14:18:44'),
(349, 36, '2026-02-02 10:29:23', '2026-02-02 19:15:05', NULL, 'full_day', NULL, 'Office', 'Office', '2026-02-02 04:59:23', '2026-02-02 13:45:05'),
(350, 31, '2026-02-02 10:34:21', '2026-02-02 10:34:22', NULL, 'half_day', NULL, 'Office', 'Office', '2026-02-02 05:04:21', '2026-02-02 05:04:22'),
(351, 32, '2026-02-02 10:35:09', '2026-02-02 19:14:57', NULL, 'full_day', NULL, 'Office', 'Office', '2026-02-02 05:05:09', '2026-02-02 13:44:57'),
(352, 37, '2026-02-02 10:36:30', NULL, NULL, 'present', NULL, 'Office', NULL, '2026-02-02 05:06:30', '2026-02-02 05:06:30'),
(353, 33, '2026-02-02 10:43:44', '2026-02-02 10:43:55', NULL, 'half_day', NULL, 'Office', 'Office', '2026-02-02 05:13:44', '2026-02-02 05:13:55'),
(354, 29, '2026-02-02 11:13:44', '2026-02-02 19:15:33', NULL, 'full_day', NULL, 'Office', 'Office', '2026-02-02 05:43:44', '2026-02-02 13:45:33'),
(355, 36, '2026-02-03 10:30:54', NULL, NULL, 'present', NULL, 'Office', NULL, '2026-02-03 05:00:54', '2026-02-03 05:00:54'),
(356, 29, '2026-02-03 10:35:23', NULL, NULL, 'present', NULL, 'Office', NULL, '2026-02-03 05:05:23', '2026-02-03 05:05:23'),
(357, 37, '2026-02-03 10:39:16', NULL, NULL, 'present', NULL, 'Office', NULL, '2026-02-03 05:09:16', '2026-02-03 05:09:16'),
(358, 32, '2026-02-03 10:40:10', NULL, NULL, 'present', NULL, 'Office', NULL, '2026-02-03 05:10:10', '2026-02-03 05:10:10'),
(359, 31, '2026-02-03 10:40:28', NULL, NULL, 'present', NULL, 'Office', NULL, '2026-02-03 05:10:28', '2026-02-03 05:10:28');

-- --------------------------------------------------------

--
-- Table structure for table `compensatory_leave_requests`
--

CREATE TABLE `compensatory_leave_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED DEFAULT NULL,
  `date` date DEFAULT NULL,
  `check_in` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `check_out` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `duration` decimal(3,1) DEFAULT NULL,
  `reporting_supervisor` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('Pending','Approved','Rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pending',
  `approved_at` timestamp NULL DEFAULT NULL,
  `rejected_at` timestamp NULL DEFAULT NULL,
  `reason` varchar(1000) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `department`
--

CREATE TABLE `department` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` text COLLATE utf8mb4_unicode_ci,
  `status` enum('Y','N') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `department`
--

INSERT INTO `department` (`id`, `name`, `status`, `created_at`, `updated_at`) VALUES
(8, 'Leadership / Management', 'Y', '2025-12-16 10:35:09', '2025-12-16 10:35:09'),
(9, 'Administration', 'Y', '2025-12-16 10:35:20', '2025-12-16 10:35:20'),
(10, 'Legal & Compliance', 'Y', '2025-12-16 10:35:27', '2025-12-16 10:35:27'),
(11, 'Operations', 'Y', '2025-12-16 10:35:35', '2025-12-16 10:35:35'),
(12, 'Finance & Accounts', 'Y', '2025-12-16 10:35:43', '2025-12-16 10:35:43'),
(13, 'Human Resources (HR)', 'Y', '2025-12-16 10:35:52', '2025-12-16 10:35:52'),
(14, 'Customer Success & Support', 'Y', '2025-12-16 10:36:00', '2025-12-16 10:36:00'),
(15, 'Sales & Marketing', 'Y', '2025-12-16 10:36:09', '2025-12-16 10:36:09'),
(16, 'Product & Project', 'Y', '2025-12-16 10:36:25', '2025-12-16 10:36:25'),
(17, 'Technology / Engineering', 'Y', '2025-12-16 10:36:30', '2025-12-16 10:36:30');

-- --------------------------------------------------------

--
-- Table structure for table `disposal`
--

CREATE TABLE `disposal` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` text COLLATE utf8mb4_unicode_ci,
  `first_name` text COLLATE utf8mb4_unicode_ci,
  `last_name` text COLLATE utf8mb4_unicode_ci,
  `middle_name` text COLLATE utf8mb4_unicode_ci,
  `profile_image` text COLLATE utf8mb4_unicode_ci,
  `phone` text COLLATE utf8mb4_unicode_ci,
  `email` text COLLATE utf8mb4_unicode_ci,
  `password` text COLLATE utf8mb4_unicode_ci,
  `status` enum('N','Y') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `emergency_contact` text COLLATE utf8mb4_unicode_ci,
  `country` text COLLATE utf8mb4_unicode_ci,
  `state` text COLLATE utf8mb4_unicode_ci,
  `district` text COLLATE utf8mb4_unicode_ci,
  `zip_code` text COLLATE utf8mb4_unicode_ci,
  `attendance_time` text COLLATE utf8mb4_unicode_ci,
  `employee_type` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `account_number` text COLLATE utf8mb4_unicode_ci,
  `bank_name` text COLLATE utf8mb4_unicode_ci,
  `ifsc_code` text COLLATE utf8mb4_unicode_ci,
  `branch_address` text COLLATE utf8mb4_unicode_ci,
  `account_holder_name` text COLLATE utf8mb4_unicode_ci,
  `account_type` text COLLATE utf8mb4_unicode_ci,
  `salaryType` text COLLATE utf8mb4_unicode_ci,
  `probation_start_date` date DEFAULT NULL,
  `probation_end_date` date DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `monthly_consultancy` text COLLATE utf8mb4_unicode_ci,
  `increment` text COLLATE utf8mb4_unicode_ci,
  `staff_loan_installment` text COLLATE utf8mb4_unicode_ci,
  `tds_deduction` text COLLATE utf8mb4_unicode_ci,
  `immediate_supervisor` text COLLATE utf8mb4_unicode_ci,
  `additional_supervisor` text COLLATE utf8mb4_unicode_ci,
  `uan_no` text COLLATE utf8mb4_unicode_ci,
  `pf_account_no` text COLLATE utf8mb4_unicode_ci,
  `basic_pay` text COLLATE utf8mb4_unicode_ci,
  `special_allowance` text COLLATE utf8mb4_unicode_ci,
  `hra` text COLLATE utf8mb4_unicode_ci,
  `conveyance_allowance` text COLLATE utf8mb4_unicode_ci,
  `medical_allowance` text COLLATE utf8mb4_unicode_ci,
  `total_pay` text COLLATE utf8mb4_unicode_ci,
  `deductions` text COLLATE utf8mb4_unicode_ci,
  `employees_provident_fund` text COLLATE utf8mb4_unicode_ci,
  `professional_tax` text COLLATE utf8mb4_unicode_ci,
  `income_tax` text COLLATE utf8mb4_unicode_ci,
  `employers_contribution` text COLLATE utf8mb4_unicode_ci,
  `employers_provident_fund` text COLLATE utf8mb4_unicode_ci,
  `gratuity` text COLLATE utf8mb4_unicode_ci,
  `cost_to_organization` text COLLATE utf8mb4_unicode_ci,
  `portfolio` text COLLATE utf8mb4_unicode_ci,
  `designation` text COLLATE utf8mb4_unicode_ci,
  `project_affiliation` text COLLATE utf8mb4_unicode_ci,
  `hire_date` date DEFAULT NULL,
  `joining_date` date DEFAULT NULL,
  `exit_date` date DEFAULT NULL,
  `tenure_of_work` text COLLATE utf8mb4_unicode_ci,
  `leaving_reason` text COLLATE utf8mb4_unicode_ci,
  `volunt_termination` text COLLATE utf8mb4_unicode_ci,
  `reporting_to` text COLLATE utf8mb4_unicode_ci,
  `reporting_supervisor` text COLLATE utf8mb4_unicode_ci,
  `mediclaim_policy` text COLLATE utf8mb4_unicode_ci,
  `next_of_kin` text COLLATE utf8mb4_unicode_ci,
  `no_of_adult_dependants` text COLLATE utf8mb4_unicode_ci,
  `minor_dependants` text COLLATE utf8mb4_unicode_ci,
  `qualification` text COLLATE utf8mb4_unicode_ci,
  `majorsubject` text COLLATE utf8mb4_unicode_ci,
  `dob` date DEFAULT NULL,
  `gender` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `marital_status` text COLLATE utf8mb4_unicode_ci,
  `social_category` text COLLATE utf8mb4_unicode_ci,
  `name_pan` text COLLATE utf8mb4_unicode_ci,
  `pan_no` text COLLATE utf8mb4_unicode_ci,
  `name_aadhar` text COLLATE utf8mb4_unicode_ci,
  `aadhar_no` text COLLATE utf8mb4_unicode_ci,
  `permanent_address` text COLLATE utf8mb4_unicode_ci,
  `present_address` text COLLATE utf8mb4_unicode_ci,
  `address_proof` text COLLATE utf8mb4_unicode_ci,
  `blood_group` text COLLATE utf8mb4_unicode_ci,
  `religion` text COLLATE utf8mb4_unicode_ci,
  `work_permit` text COLLATE utf8mb4_unicode_ci,
  `emergency_contact_person` text COLLATE utf8mb4_unicode_ci,
  `emergency_contact_relationship` text COLLATE utf8mb4_unicode_ci,
  `emergency_contact_number` text COLLATE utf8mb4_unicode_ci,
  `policy` longtext COLLATE utf8mb4_unicode_ci,
  `agent` longtext COLLATE utf8mb4_unicode_ci,
  `ipdata` longtext COLLATE utf8mb4_unicode_ci,
  `apdata` longtext COLLATE utf8mb4_unicode_ci,
  `is_team` enum('N','Y') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pass_id` text COLLATE utf8mb4_unicode_ci,
  `secondary_supervisor` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `branch` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hr` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`id`, `employee_id`, `first_name`, `last_name`, `middle_name`, `profile_image`, `phone`, `email`, `password`, `status`, `created_at`, `updated_at`, `emergency_contact`, `country`, `state`, `district`, `zip_code`, `attendance_time`, `employee_type`, `account_number`, `bank_name`, `ifsc_code`, `branch_address`, `account_holder_name`, `account_type`, `salaryType`, `probation_start_date`, `probation_end_date`, `start_date`, `end_date`, `monthly_consultancy`, `increment`, `staff_loan_installment`, `tds_deduction`, `immediate_supervisor`, `additional_supervisor`, `uan_no`, `pf_account_no`, `basic_pay`, `special_allowance`, `hra`, `conveyance_allowance`, `medical_allowance`, `total_pay`, `deductions`, `employees_provident_fund`, `professional_tax`, `income_tax`, `employers_contribution`, `employers_provident_fund`, `gratuity`, `cost_to_organization`, `portfolio`, `designation`, `project_affiliation`, `hire_date`, `joining_date`, `exit_date`, `tenure_of_work`, `leaving_reason`, `volunt_termination`, `reporting_to`, `reporting_supervisor`, `mediclaim_policy`, `next_of_kin`, `no_of_adult_dependants`, `minor_dependants`, `qualification`, `majorsubject`, `dob`, `gender`, `marital_status`, `social_category`, `name_pan`, `pan_no`, `name_aadhar`, `aadhar_no`, `permanent_address`, `present_address`, `address_proof`, `blood_group`, `religion`, `work_permit`, `emergency_contact_person`, `emergency_contact_relationship`, `emergency_contact_number`, `policy`, `agent`, `ipdata`, `apdata`, `is_team`, `pass_id`, `secondary_supervisor`, `branch`, `hr`) VALUES
(29, '000001', 'Keshav', 'Rai', NULL, 'uploads/employees/1767618280.jpg', '6299459298', 'keshav@makemybiz.in', '$2y$12$i/cqKbYebBpEgpLshcfBpOS4EZ5wuK0Zo1bFOvN159hDxblGEzy22', 'Y', '2026-01-05 13:04:40', '2026-01-31 05:20:28', '6299459298', 'India', 'Bihar', 'Gopalganj', '841437', 'General Timing(10:00 - 18:30)', '6', NULL, NULL, NULL, NULL, NULL, 'Savings', 'permanent', '2025-04-01', '2025-06-30', '2025-04-01', NULL, NULL, NULL, NULL, NULL, '34', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'admin@admin.com', '52', '34', NULL, '2025-03-28', '2025-04-01', NULL, 'N/A', NULL, NULL, NULL, '34', 'No', NULL, NULL, NULL, NULL, NULL, '2002-03-25', 'Male', 'Single', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Hindu', 'Yes', NULL, NULL, NULL, '{\"policy_no\":null,\"policy_name\":null,\"cover_note_no\":null,\"cover_note_date\":null,\"insured_code\":null,\"insured_name\":null,\"insured_address\":null,\"issue_office_name\":null,\"issue_office_address\":null,\"issue_office_code\":null}', '{\"dev_office_code\":null,\"agent_broker_name\":null,\"agent_broker_mobile\":null,\"agent_broker_address\":null,\"agent_broker_email\":null,\"policy_start_date\":null,\"policy_end_date\":null,\"sum_insured\":null,\"additional_covers\":null,\"gross_premium\":null,\"co_insurance_details\":null}', '{\"name\":null,\"relationship_with_insured\":null,\"age\":null,\"sex\":\"Male\",\"section\":null,\"sum_insured\":null,\"additional_covers\":null}', '{\"name\":null,\"occupation\":null,\"pre_existing_disabilities\":null,\"risk_group\":null,\"assignee_name\":null,\"ad_share_percent\":null,\"assignee_relationship\":null}', 'N', NULL, '35', '8', '35'),
(30, '000030', 'Nitin', 'Yadav', NULL, 'uploads/employees/1767618333.jpg', '7753054650', 'nitin@makemybiz.in', '$2y$12$jtI.QUedo.R0hNnaJwPYnOixdoLYXkSVLgb2KtcoGQUJ4I5Ak8O1u', 'N', '2026-01-05 13:05:33', '2026-01-09 06:25:19', NULL, 'India', 'Uttar Pradesh', 'Azamgarh', '276123', 'General Timing(10:00 - 18:30)', '6', NULL, NULL, NULL, NULL, NULL, 'Savings', 'permanent', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '52', '39', NULL, NULL, NULL, NULL, 'N/A', NULL, NULL, NULL, NULL, 'No', NULL, NULL, NULL, NULL, NULL, '2001-03-19', 'Male', 'Single', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Yes', NULL, NULL, NULL, '{\"policy_no\":null,\"policy_name\":null,\"cover_note_no\":null,\"cover_note_date\":null,\"insured_code\":null,\"insured_name\":null,\"insured_address\":null,\"issue_office_name\":null,\"issue_office_address\":null,\"issue_office_code\":null}', '{\"dev_office_code\":null,\"agent_broker_name\":null,\"agent_broker_mobile\":null,\"agent_broker_address\":null,\"agent_broker_email\":null,\"policy_start_date\":null,\"policy_end_date\":null,\"sum_insured\":null,\"additional_covers\":null,\"gross_premium\":null,\"co_insurance_details\":null}', '{\"name\":null,\"relationship_with_insured\":null,\"age\":null,\"sex\":\"Male\",\"section\":null,\"sum_insured\":null,\"additional_covers\":null}', '{\"name\":null,\"occupation\":null,\"pre_existing_disabilities\":null,\"risk_group\":null,\"assignee_name\":null,\"ad_share_percent\":null,\"assignee_relationship\":null}', 'N', NULL, NULL, '8', NULL),
(31, '000031', 'Sachin', 'Singh', NULL, 'uploads/employees/1767618407.png', '9711487312', 'sachin@makemybiz.in', '$2y$12$7QWaNuquTwZAivNrCDUs9ulzReqAEhaj0YEf3EGsDIV3eGjZMXl12', 'Y', '2026-01-05 13:06:47', '2026-02-03 05:09:22', NULL, 'India', 'Uttar Pradesh', 'Ghaziabad', '201010', 'General Timing(10:00 - 18:30)', '6', '43407100663', 'State Bank of India', 'SBIN0013238', 'Sector 3, Vaishali, Ghaziabad', 'Sachin Singh', 'Savings', 'permanent', '2025-06-15', '2025-09-15', '2025-06-15', NULL, NULL, NULL, NULL, NULL, '34', '34', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '52', '39', NULL, '2025-06-15', '2025-06-15', NULL, 'N/A', NULL, NULL, NULL, '34', 'No', NULL, NULL, NULL, NULL, NULL, '2003-11-04', 'Male', 'Single', NULL, 'Sachin Singh', 'OWSPS1972P', 'Saching Singh', '9112 8776 9659', '3F/422, Second Floor, Sector 3, Vaishali, Ghaziabad', '3F/422, Second Floor, Sector 3, Vaishali, Ghaziabad', NULL, NULL, 'Hindu', 'Yes', 'Ram Babu SIngh', 'Father', '+91 9654189456', '{\"policy_no\":null,\"policy_name\":null,\"cover_note_no\":null,\"cover_note_date\":null,\"insured_code\":null,\"insured_name\":null,\"insured_address\":null,\"issue_office_name\":null,\"issue_office_address\":null,\"issue_office_code\":null}', '{\"dev_office_code\":null,\"agent_broker_name\":null,\"agent_broker_mobile\":null,\"agent_broker_address\":null,\"agent_broker_email\":null,\"policy_start_date\":null,\"policy_end_date\":null,\"sum_insured\":null,\"additional_covers\":null,\"gross_premium\":null,\"co_insurance_details\":null}', '{\"name\":null,\"relationship_with_insured\":null,\"age\":null,\"sex\":\"Male\",\"section\":null,\"sum_insured\":null,\"additional_covers\":null}', '{\"name\":null,\"occupation\":null,\"pre_existing_disabilities\":null,\"risk_group\":null,\"assignee_name\":null,\"ad_share_percent\":null,\"assignee_relationship\":null}', 'N', NULL, '34', '8', '35'),
(32, '000032', 'Harsh', 'Gupta', NULL, 'uploads/employees/1767618494.jpg', '8076127248', 'harsh@makemybiz.in', '$2y$12$wTTpj8wCJ2WbDGGBS6LeTeJpL0zejs.dlLjrq/rBedCeSkkl1TNbW', 'Y', '2026-01-05 13:08:14', '2026-01-12 05:15:43', NULL, 'India', 'Delhi', 'Shahdara', '110053', 'General Timing(10:00 - 18:30)', '6', NULL, NULL, NULL, NULL, NULL, 'Savings', 'permanent', '2025-12-01', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '29', '34', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '52', '48', NULL, '2025-11-28', '2025-12-01', NULL, 'N/A', NULL, NULL, NULL, '29', 'No', NULL, NULL, NULL, NULL, NULL, '2002-10-28', 'Male', 'Single', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Hindu', 'No', NULL, NULL, NULL, '{\"policy_no\":null,\"policy_name\":null,\"cover_note_no\":null,\"cover_note_date\":null,\"insured_code\":null,\"insured_name\":null,\"insured_address\":null,\"issue_office_name\":null,\"issue_office_address\":null,\"issue_office_code\":null}', '{\"dev_office_code\":null,\"agent_broker_name\":null,\"agent_broker_mobile\":null,\"agent_broker_address\":null,\"agent_broker_email\":null,\"policy_start_date\":null,\"policy_end_date\":null,\"sum_insured\":null,\"additional_covers\":null,\"gross_premium\":null,\"co_insurance_details\":null}', '{\"name\":null,\"relationship_with_insured\":null,\"age\":null,\"sex\":\"Male\",\"section\":null,\"sum_insured\":null,\"additional_covers\":null}', '{\"name\":null,\"occupation\":null,\"pre_existing_disabilities\":null,\"risk_group\":null,\"assignee_name\":null,\"ad_share_percent\":null,\"assignee_relationship\":null}', 'N', NULL, '34', '8', '35'),
(33, '000033', 'Test', 'Kumar', NULL, NULL, '9865321470', 'test@makemybiz.in', '$2y$12$ZmmVpjfjmUpKyZ3PwNzmMuKsCe7P3KRH9h0BnZZrZO7ZX8vShcFA.', 'Y', '2026-01-06 12:00:20', '2026-02-02 12:37:23', NULL, 'India', 'Uttar Pradesh', 'Ghaziabad', '201010', 'General Timing(10:00 - 18:30)', '6', NULL, NULL, NULL, NULL, NULL, 'Savings', 'permanent', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '52', '39', NULL, NULL, NULL, NULL, 'N/A', NULL, NULL, NULL, '31', 'No', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Single', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Yes', NULL, NULL, NULL, '{\"policy_no\":null,\"policy_name\":null,\"cover_note_no\":null,\"cover_note_date\":null,\"insured_code\":null,\"insured_name\":null,\"insured_address\":null,\"issue_office_name\":null,\"issue_office_address\":null,\"issue_office_code\":null}', '{\"dev_office_code\":null,\"agent_broker_name\":null,\"agent_broker_mobile\":null,\"agent_broker_address\":null,\"agent_broker_email\":null,\"policy_start_date\":null,\"policy_end_date\":null,\"sum_insured\":null,\"additional_covers\":null,\"gross_premium\":null,\"co_insurance_details\":null}', '{\"name\":null,\"relationship_with_insured\":null,\"age\":null,\"sex\":\"Male\",\"section\":null,\"sum_insured\":null,\"additional_covers\":null}', '{\"name\":null,\"occupation\":null,\"pre_existing_disabilities\":null,\"risk_group\":null,\"assignee_name\":null,\"ad_share_percent\":null,\"assignee_relationship\":null}', 'N', NULL, '34', '8', NULL),
(34, '000034', 'Nikhil', 'Agarwal', NULL, 'uploads/employees/1767943311.jpg', '9354060780', 'nikhil@makemybiz.in', '$2y$12$beUZV7bTnT0ZxogEY23s5O7OFT6k2Gl.F6ufXoqX/bQlu0VNBx50K', 'Y', '2026-01-09 07:17:32', '2026-01-09 07:22:19', NULL, NULL, NULL, NULL, NULL, 'Support office', '13', NULL, NULL, NULL, NULL, NULL, 'Savings', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '58', '58', NULL, NULL, NULL, NULL, 'N/A', NULL, NULL, NULL, NULL, 'No', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Single', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Yes', NULL, NULL, NULL, '{\"policy_no\":null,\"policy_name\":null,\"cover_note_no\":null,\"cover_note_date\":null,\"insured_code\":null,\"insured_name\":null,\"insured_address\":null,\"issue_office_name\":null,\"issue_office_address\":null,\"issue_office_code\":null}', '{\"dev_office_code\":null,\"agent_broker_name\":null,\"agent_broker_mobile\":null,\"agent_broker_address\":null,\"agent_broker_email\":null,\"policy_start_date\":null,\"policy_end_date\":null,\"sum_insured\":null,\"additional_covers\":null,\"gross_premium\":null,\"co_insurance_details\":null}', '{\"name\":null,\"relationship_with_insured\":null,\"age\":null,\"sex\":\"Male\",\"section\":null,\"sum_insured\":null,\"additional_covers\":null}', '{\"name\":null,\"occupation\":null,\"pre_existing_disabilities\":null,\"risk_group\":null,\"assignee_name\":null,\"ad_share_percent\":null,\"assignee_relationship\":null}', 'N', NULL, NULL, NULL, NULL),
(35, '000035', 'Kavita', 'Agarwal', NULL, 'uploads/employees/1767943182.png', '9990099471', 'kavita@makemybiz.in', '$2y$12$Zq.KS0XZuhFX1hNBkk7bdeyyo2enFlN2FtwV81860T3i1XQO8cKFK', 'Y', '2026-01-09 07:19:42', '2026-01-09 07:22:41', NULL, NULL, NULL, NULL, NULL, 'Support office', '13', NULL, NULL, NULL, NULL, NULL, 'Savings', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '58', '58', NULL, NULL, NULL, NULL, 'N/A', NULL, NULL, NULL, NULL, 'No', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Single', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Yes', NULL, NULL, NULL, '{\"policy_no\":null,\"policy_name\":null,\"cover_note_no\":null,\"cover_note_date\":null,\"insured_code\":null,\"insured_name\":null,\"insured_address\":null,\"issue_office_name\":null,\"issue_office_address\":null,\"issue_office_code\":null}', '{\"dev_office_code\":null,\"agent_broker_name\":null,\"agent_broker_mobile\":null,\"agent_broker_address\":null,\"agent_broker_email\":null,\"policy_start_date\":null,\"policy_end_date\":null,\"sum_insured\":null,\"additional_covers\":null,\"gross_premium\":null,\"co_insurance_details\":null}', '{\"name\":null,\"relationship_with_insured\":null,\"age\":null,\"sex\":\"Male\",\"section\":null,\"sum_insured\":null,\"additional_covers\":null}', '{\"name\":null,\"occupation\":null,\"pre_existing_disabilities\":null,\"risk_group\":null,\"assignee_name\":null,\"ad_share_percent\":null,\"assignee_relationship\":null}', 'N', NULL, NULL, NULL, NULL),
(36, '000036', 'Vipin', 'Yadav', 'Kumar', NULL, '9580596928', 'vipin@makemybiz.in', '$2y$12$RrEq5gFvuYXLyK9nR9B7muDPYaratvFuSRzT56lOdN/FmX/Tcjnt.', 'Y', '2026-01-27 07:43:22', '2026-01-27 07:47:14', NULL, 'India', NULL, NULL, NULL, 'General Timing(10:00 - 18:30)', '6', NULL, NULL, NULL, NULL, NULL, 'Savings', 'permanent', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '31', '34', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '52', '48', NULL, '2026-01-27', NULL, NULL, 'N/A', NULL, NULL, NULL, '31', 'No', NULL, NULL, NULL, NULL, NULL, NULL, 'Male', 'Single', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'No', NULL, NULL, NULL, '{\"policy_no\":null,\"policy_name\":null,\"cover_note_no\":null,\"cover_note_date\":null,\"insured_code\":null,\"insured_name\":null,\"insured_address\":null,\"issue_office_name\":null,\"issue_office_address\":null,\"issue_office_code\":null}', '{\"dev_office_code\":null,\"agent_broker_name\":null,\"agent_broker_mobile\":null,\"agent_broker_address\":null,\"agent_broker_email\":null,\"policy_start_date\":null,\"policy_end_date\":null,\"sum_insured\":null,\"additional_covers\":null,\"gross_premium\":null,\"co_insurance_details\":null}', '{\"name\":null,\"relationship_with_insured\":null,\"age\":null,\"sex\":\"Male\",\"section\":null,\"sum_insured\":null,\"additional_covers\":null}', '{\"name\":null,\"occupation\":null,\"pre_existing_disabilities\":null,\"risk_group\":null,\"assignee_name\":null,\"ad_share_percent\":null,\"assignee_relationship\":null}', 'N', NULL, '34', '8', '35'),
(37, '000037', 'Swikriti', 'Singh', NULL, 'uploads/employees/1770123292.jpg', '7091057432', 'swikriti@makemybiz.in', '$2y$12$KwpjuzEJv242jYLLIl3P/OVfTTy/4ZUmg0o46tQj68g4s4mAjeTWW', 'Y', '2026-01-27 08:00:01', '2026-02-03 12:56:33', '9942606692', 'India', 'Bihar', 'Madhepura', '852122', 'General Timing(10:00 - 18:30)', '6', NULL, NULL, NULL, NULL, NULL, 'Savings', 'permanent', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '29', '34', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '52', '48', NULL, '2026-01-27', NULL, NULL, 'N/A', NULL, NULL, NULL, '29', 'No', NULL, '0', '0', 'Dr. APJ ABDUL KALAM TECHNICAL UNIVERSITY\r\nPerusing bachelor\'s degree in computer science engineering.\r\n2022-2026', 'computer science', '2003-10-31', 'Female', 'Single', NULL, 'SWIKRITI SINGH', 'QLSPS9564N', 'SWIKRITI SINGH', '497343613565', 'D/o Bambam Singh, Dighi, Madhepura, Murliganj, Bihar', 'Laxminagar, nearby rom’s pizza, Ganesh Chowk, New Delhi', 'uploads/employees/documents/1769843490.jpg', NULL, 'Hindu', 'No', 'Múmmá', 'Mother', '+91 99426 06692', '{\"policy_no\":null,\"policy_name\":null,\"cover_note_no\":null,\"cover_note_date\":null,\"insured_code\":null,\"insured_name\":null,\"insured_address\":null,\"issue_office_name\":null,\"issue_office_address\":null,\"issue_office_code\":null}', '{\"dev_office_code\":null,\"agent_broker_name\":null,\"agent_broker_mobile\":null,\"agent_broker_address\":null,\"agent_broker_email\":null,\"policy_start_date\":null,\"policy_end_date\":null,\"sum_insured\":null,\"additional_covers\":null,\"gross_premium\":null,\"co_insurance_details\":null}', '{\"name\":null,\"relationship_with_insured\":null,\"age\":null,\"sex\":\"Male\",\"section\":null,\"sum_insured\":null,\"additional_covers\":null}', '{\"name\":null,\"occupation\":null,\"pre_existing_disabilities\":null,\"risk_group\":null,\"assignee_name\":null,\"ad_share_percent\":null,\"assignee_relationship\":null}', 'N', NULL, '34', '8', '35');

-- --------------------------------------------------------

--
-- Table structure for table `employee_asset_requests`
--

CREATE TABLE `employee_asset_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED DEFAULT NULL,
  `asset_type_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `remark` text COLLATE utf8mb4_unicode_ci,
  `quantity` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('requested','under_review','hr_approved','hr_rejected','admin_confirmed','admin_rejected','Modified','Assigned','final_returned','return_request') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'requested',
  `modified_by` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employee_asset_request_modifications`
--

CREATE TABLE `employee_asset_request_modifications` (
  `id` int(11) NOT NULL,
  `emp_request_id` int(11) DEFAULT NULL,
  `employee_id` bigint(20) UNSIGNED DEFAULT NULL,
  `asset_type_ids` json DEFAULT NULL,
  `quantity` json DEFAULT NULL,
  `remark` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `modified_by` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employee_branch`
--

CREATE TABLE `employee_branch` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `branch` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `employee_branch`
--

INSERT INTO `employee_branch` (`id`, `branch`, `created_at`, `updated_at`) VALUES
(8, 'GDC - Ghaziabad Development Center', '2025-12-16 10:27:10', '2025-12-16 10:27:10');

-- --------------------------------------------------------

--
-- Table structure for table `employee_designation`
--

CREATE TABLE `employee_designation` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `designation` tinytext COLLATE utf8mb4_unicode_ci,
  `status` enum('Y','N') COLLATE utf8mb4_unicode_ci NOT NULL,
  `band` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `employee_designation`
--

INSERT INTO `employee_designation` (`id`, `designation`, `status`, `band`, `created_at`, `updated_at`) VALUES
(8, 'Managing Director (MD)', 'Y', 'A', '2025-12-16 10:50:25', '2025-12-16 10:50:25'),
(9, 'Chief Executive Officer (CEO)', 'Y', 'A', '2025-12-16 10:50:37', '2025-12-16 10:50:37'),
(10, 'Chief Technology Officer (CTO)', 'Y', 'A', '2025-12-16 10:50:46', '2025-12-16 10:50:46'),
(11, 'Chief Operating Officer (COO)', 'Y', 'A', '2025-12-16 10:50:58', '2025-12-16 10:50:58'),
(12, 'Chief Financial Officer (CFO)', 'Y', 'A', '2025-12-16 10:51:08', '2025-12-16 10:51:08'),
(13, 'Chief Information Officer (CIO)', 'Y', 'A', '2025-12-16 10:51:16', '2025-12-16 10:51:16'),
(14, 'Vice President (VP)', 'Y', 'B', '2025-12-16 10:51:42', '2025-12-16 10:51:42'),
(15, 'Associate Vice President (AVP)', 'Y', 'B', '2025-12-16 10:51:52', '2025-12-16 10:51:52'),
(16, 'General Manager (GM)', 'Y', 'B', '2025-12-16 10:52:00', '2025-12-16 10:52:00'),
(17, 'Senior Director', 'Y', 'B', '2025-12-16 10:52:09', '2025-12-16 10:52:09'),
(18, 'Director – Engineering / Product / Operations', 'Y', 'B', '2025-12-16 10:52:21', '2025-12-16 10:52:21'),
(19, 'Senior Manager', 'Y', 'C', '2025-12-16 10:52:37', '2025-12-16 10:52:37'),
(20, 'Manager', 'Y', 'C', '2025-12-16 10:52:46', '2025-12-16 10:52:46'),
(21, 'Delivery Manager', 'Y', 'C', '2025-12-16 10:52:54', '2025-12-16 10:52:54'),
(22, 'Program Manager', 'Y', 'C', '2025-12-16 10:53:02', '2025-12-16 10:53:02'),
(23, 'Product Manager', 'Y', 'C', '2025-12-16 10:53:09', '2025-12-16 10:53:09'),
(24, 'HR Manager', 'Y', 'C', '2025-12-16 10:53:27', '2025-12-16 10:53:27'),
(25, 'Finance Manager', 'Y', 'C', '2025-12-16 10:53:37', '2025-12-16 10:53:37'),
(26, 'Technical Lead', 'Y', 'D', '2025-12-16 10:53:52', '2025-12-16 10:53:52'),
(27, 'Team Lead', 'Y', 'D', '2025-12-16 10:54:08', '2025-12-16 10:54:08'),
(28, 'Module Lead', 'Y', 'D', '2025-12-16 10:54:15', '2025-12-16 10:54:15'),
(29, 'Solution Architect', 'Y', 'D', '2025-12-16 10:54:24', '2025-12-16 10:54:24'),
(30, 'Project Lead', 'Y', 'D', '2025-12-16 10:54:32', '2025-12-16 10:54:32'),
(31, 'UX Lead', 'Y', 'D', '2025-12-16 10:54:41', '2025-12-16 10:54:41'),
(32, 'DevOps Lead', 'Y', 'D', '2025-12-16 10:54:49', '2025-12-16 10:54:49'),
(33, 'Senior Software Engineer', 'Y', 'E', '2025-12-16 10:55:09', '2025-12-16 10:55:09'),
(34, 'Senior Developer', 'Y', 'E', '2025-12-16 10:55:18', '2025-12-16 10:55:18'),
(35, 'Senior QA Engineer', 'Y', 'E', '2025-12-16 10:55:30', '2025-12-16 10:55:30'),
(36, 'Senior Data Analyst', 'Y', 'E', '2025-12-16 10:55:38', '2025-12-16 10:55:38'),
(37, 'Senior DevOps Engineer', 'Y', 'E', '2025-12-16 10:55:46', '2025-12-16 10:55:46'),
(38, 'Senior UI/UX Designer', 'Y', 'E', '2025-12-16 10:55:54', '2025-12-16 10:55:54'),
(39, 'Software Engineer', 'Y', 'F', '2025-12-16 10:56:07', '2025-12-16 10:56:07'),
(40, 'Developer', 'Y', 'F', '2025-12-16 10:56:14', '2025-12-16 10:56:14'),
(41, 'QA Engineer', 'Y', 'F', '2025-12-16 10:56:40', '2025-12-16 10:56:40'),
(42, 'Data Analyst', 'Y', 'F', '2025-12-16 10:56:58', '2025-12-16 10:56:58'),
(43, 'System Engineer', 'Y', 'F', '2025-12-16 10:57:06', '2025-12-16 10:57:06'),
(44, 'UI/UX Designer', 'Y', 'F', '2025-12-16 10:57:15', '2025-12-16 10:57:15'),
(45, 'SEO Specialist', 'Y', 'F', '2025-12-16 10:57:21', '2025-12-16 10:57:21'),
(46, 'Digital Marketing Executive', 'Y', 'F', '2025-12-16 10:57:29', '2025-12-16 10:57:29'),
(47, 'Associate Software Engineer', 'Y', 'G', '2025-12-16 10:58:04', '2025-12-16 10:58:04'),
(48, 'Junior Developer', 'Y', 'G', '2025-12-16 10:58:13', '2025-12-16 10:58:13'),
(49, 'Trainee Engineer', 'Y', 'G', '2025-12-16 10:58:23', '2025-12-16 10:58:23'),
(50, 'Graduate Engineer Trainee (GET)', 'Y', 'G', '2025-12-16 10:58:36', '2025-12-16 10:58:36'),
(51, 'Management Trainee (MT)', 'Y', 'G', '2025-12-16 10:58:44', '2025-12-16 10:58:44'),
(52, 'Junior QA Engineer', 'Y', 'G', '2025-12-16 10:58:52', '2025-12-16 10:58:52'),
(53, 'IT Support Executive', 'Y', 'H', '2025-12-16 10:59:06', '2025-12-16 10:59:06'),
(54, 'HR Executive', 'Y', 'H', '2025-12-16 10:59:14', '2025-12-16 10:59:14'),
(55, 'Accounts Executive', 'Y', 'H', '2025-12-16 10:59:22', '2025-12-16 10:59:22'),
(56, 'Admin Executive', 'Y', 'H', '2025-12-16 10:59:30', '2025-12-16 10:59:30'),
(57, 'Customer Support Executive', 'Y', 'H', '2025-12-16 10:59:38', '2025-12-16 10:59:38'),
(58, 'Office Assistant', 'Y', 'H', '2025-12-16 10:59:46', '2025-12-16 10:59:46');

-- --------------------------------------------------------

--
-- Table structure for table `employee_permissions`
--

CREATE TABLE `employee_permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `resource` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `permission` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employee_type`
--

CREATE TABLE `employee_type` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` text COLLATE utf8mb4_unicode_ci,
  `details` text COLLATE utf8mb4_unicode_ci,
  `status` enum('Y','N') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `employee_type`
--

INSERT INTO `employee_type` (`id`, `name`, `details`, `status`, `created_at`, `updated_at`) VALUES
(6, 'Permanent Employee', 'Full-Time Employee (FTE) / On-Roll Employee', 'Y', '2025-12-16 11:01:18', '2025-12-16 11:01:18'),
(7, 'Contractual Employee', 'Fixed-Term Contract Employee / Third-Party Payroll Employee', 'Y', '2025-12-16 11:01:43', '2025-12-16 11:01:43'),
(8, 'Consultant', 'Technical Consultant / Business Consultant / Freelance Consultant', 'Y', '2025-12-16 11:02:06', '2025-12-16 11:02:06'),
(9, 'Intern / Trainee', 'Intern / Graduate Engineer Trainee (GET) / Management Trainee (MT) / Apprentice', 'Y', '2025-12-16 11:02:38', '2025-12-16 11:02:38'),
(10, 'Part-Time Employee', 'Part-Time Developer / Part-Time Support Staff', 'Y', '2025-12-16 11:03:03', '2025-12-16 11:03:03'),
(11, 'Freelance / Gig Worker', 'Freelancer / Independent Contractor / Project-Based Resource', 'Y', '2025-12-16 11:03:25', '2025-12-16 11:03:25'),
(12, 'Remote Employee', 'Full Remote Employee / Hybrid Employee / Work-From-Home (WFH)', 'Y', '2025-12-16 11:03:49', '2025-12-16 11:03:49'),
(13, 'Support / Non-Technical Staff', 'Admin Staff / Office Assistant / Facility Staff / Security / Housekeeping (Outsourced)', 'Y', '2025-12-16 11:13:09', '2025-12-16 11:13:09');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `holidays`
--

CREATE TABLE `holidays` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date` date NOT NULL,
  `type` enum('Public','Optional') COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `year` year(4) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `holidays`
--

INSERT INTO `holidays` (`id`, `name`, `date`, `type`, `description`, `year`, `created_at`, `updated_at`) VALUES
(63, 'New Year’s Day', '2026-01-01', 'Public', 'New Year’s Day', 2026, '2025-12-16 09:50:07', '2025-12-16 09:50:07'),
(64, 'Republic Day', '2026-01-26', 'Public', 'Republic Day', 2026, '2025-12-16 09:50:35', '2025-12-16 09:50:35'),
(65, 'Holi', '2026-03-04', 'Public', 'Holi', 2026, '2025-12-16 09:52:31', '2025-12-16 09:52:31'),
(66, 'Independence Day', '2026-08-15', 'Public', 'Independence Day', 2026, '2025-12-16 09:53:01', '2025-12-16 09:53:01'),
(67, 'Raksha Bandhan', '2026-08-28', 'Public', 'Raksha Bandhan', 2026, '2025-12-16 09:53:32', '2025-12-16 09:53:32'),
(68, 'Janmashtami', '2026-09-04', 'Public', 'Janmashtami', 2026, '2025-12-16 09:54:04', '2025-12-16 09:54:04'),
(69, 'Mahatma Gandhi’s Birthday', '2026-10-02', 'Public', 'Mahatma Gandhi’s Birthday', 2026, '2025-12-16 09:54:40', '2025-12-16 09:54:40'),
(70, 'Dusshera', '2026-10-20', 'Public', 'Dusshera', 2026, '2025-12-16 09:55:07', '2025-12-16 09:55:07'),
(71, 'Govardhan Puja', '2026-11-09', 'Public', 'Govardhan Puja', 2026, '2025-12-16 09:55:34', '2025-12-16 09:55:34'),
(72, 'Christmas Day', '2026-12-25', 'Public', 'Christmas Day', 2026, '2025-12-16 09:55:55', '2025-12-16 09:55:55');

-- --------------------------------------------------------

--
-- Table structure for table `inventory`
--

CREATE TABLE `inventory` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `asset_id` text COLLATE utf8mb4_unicode_ci,
  `asset_name` text COLLATE utf8mb4_unicode_ci,
  `asset_details` text COLLATE utf8mb4_unicode_ci,
  `purchase_date` date DEFAULT NULL,
  `puchase_cost` text COLLATE utf8mb4_unicode_ci,
  `vendor` text COLLATE utf8mb4_unicode_ci,
  `project_name` text COLLATE utf8mb4_unicode_ci,
  `project_code` text COLLATE utf8mb4_unicode_ci,
  `project_activity` text COLLATE utf8mb4_unicode_ci,
  `voucher_number` text COLLATE utf8mb4_unicode_ci,
  `voucher_date` text COLLATE utf8mb4_unicode_ci,
  `status` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `assigned_user` text COLLATE utf8mb4_unicode_ci,
  `assigned_date` date DEFAULT NULL,
  `depreciation_rate` text COLLATE utf8mb4_unicode_ci,
  `current_value` text COLLATE utf8mb4_unicode_ci,
  `office_location` text COLLATE utf8mb4_unicode_ci,
  `remarks` text COLLATE utf8mb4_unicode_ci,
  `reason_for_disposal` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `supporting_documents` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `condition_before_disposal` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `disposal_date` date DEFAULT NULL,
  `disposal_method` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `recipient_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `recipient_contact` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mode_of_transfer` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `final_remarks` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `final_action` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `amount_received` int(11) DEFAULT NULL,
  `disposal_requested_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `leave_applications`
--

CREATE TABLE `leave_applications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `leave_type_id` bigint(20) UNSIGNED NOT NULL,
  `day_type` enum('full','half') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'full',
  `half_day_type` enum('first_half','second_half') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `days_requested` decimal(5,1) NOT NULL,
  `reason` text COLLATE utf8mb4_unicode_ci,
  `status` enum('Rejected','Approved','Pending') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pending',
  `approval_details` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `leave_applications`
--

INSERT INTO `leave_applications` (`id`, `employee_id`, `leave_type_id`, `day_type`, `half_day_type`, `start_date`, `end_date`, `days_requested`, `reason`, `status`, `approval_details`, `created_at`, `updated_at`) VALUES
(56, 29, 45, 'half', 'first_half', '2026-01-12', '2026-01-12', '0.5', 'Some Urgent Work.', 'Approved', 'Approved by HR()', '2026-01-12 11:59:30', '2026-01-12 12:00:01'),
(57, 32, 45, 'full', NULL, '2026-01-15', '2026-01-15', '1.0', 'For celebrating makar sakranti with sister', 'Approved', 'Approved by HR()', '2026-01-14 13:03:26', '2026-01-16 13:28:33'),
(58, 31, 45, 'full', NULL, '2026-01-27', '2026-01-27', '1.0', 'Not sick well', 'Approved', 'Approved by HR()', '2026-01-26 17:20:24', '2026-01-27 07:41:03'),
(59, 31, 45, 'full', NULL, '2026-01-31', '2026-01-31', '1.0', 'Unwell today', 'Approved', 'Approved by Supervisor (34)', '2026-02-02 05:18:57', '2026-02-03 06:58:28'),
(60, 33, 45, 'full', NULL, '2026-02-18', '2026-02-19', '2.0', 'hello', 'Approved', 'Approved by Supervisor (31)', '2026-02-02 12:38:26', '2026-02-03 06:51:44');

-- --------------------------------------------------------

--
-- Table structure for table `leave_entitlements`
--

CREATE TABLE `leave_entitlements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `leave_type_id` bigint(20) UNSIGNED NOT NULL,
  `employee_category` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tenure_band` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `annual_entitlement` int(11) NOT NULL,
  `max_carry_forward_days` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `leave_entitlements`
--

INSERT INTO `leave_entitlements` (`id`, `leave_type_id`, `employee_category`, `tenure_band`, `annual_entitlement`, `max_carry_forward_days`, `created_at`, `updated_at`) VALUES
(46, 45, '6', '<3 years', 18, NULL, '2025-12-16 11:21:25', '2025-12-16 11:21:25'),
(47, 45, '6', '≥3 years', 18, NULL, '2025-12-16 11:21:39', '2025-12-16 11:21:39');

-- --------------------------------------------------------

--
-- Table structure for table `leave_types`
--

CREATE TABLE `leave_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `leave_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `short_code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expires_annually` tinyint(1) NOT NULL DEFAULT '0',
  `carry_forward_allowed` tinyint(1) DEFAULT NULL,
  `applicable_categories` longtext COLLATE utf8mb4_unicode_ci,
  `gender_applicability` enum('All','Male','Female','Others') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'All',
  `sandwich_rule_applicable` tinyint(1) NOT NULL DEFAULT '0',
  `usable_during_notice_period` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `leave_types`
--

INSERT INTO `leave_types` (`id`, `leave_name`, `short_code`, `expires_annually`, `carry_forward_allowed`, `applicable_categories`, `gender_applicability`, `sandwich_rule_applicable`, `usable_during_notice_period`, `created_at`, `updated_at`) VALUES
(45, 'Annual Leave', 'AL', 1, 0, '6,13', 'All', 0, 0, '2025-12-16 11:17:48', '2025-12-17 06:53:29');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2025_03_01_211455_eployees_destinations', 2),
(3, '2025_03_01_224236_employee_types', 3),
(4, '2025_03_02_114915_employees', 4),
(5, '2025_03_04_185930_department', 5),
(6, '2025_03_04_191420_portfolio', 6),
(7, '2014_10_12_100000_create_password_reset_tokens_table', 7),
(8, '2019_08_19_000000_create_failed_jobs_table', 7),
(9, '2019_12_14_000001_create_personal_access_tokens_table', 7),
(10, '2025_03_06_124432_assettype', 8),
(11, '2025_03_06_162052_inventory', 9),
(12, '2025_03_07_175022_assignment', 10),
(13, '2025_03_07_223021_return_record', 11),
(14, '2025_03_12_225502_create_attendances_table', 12),
(15, '2025_03_14_215037_attendances', 13),
(16, '2025_03_20_144901_employee_permissions', 14),
(17, '2025_03_26_194316_employee_asset_request', 15),
(18, '2025_03_29_213246_asset_category', 16),
(19, '2025_04_19_155744_create_disposal_table', 17),
(20, '2025_04_19_153602_admin_assetdisposal', 17),
(21, '2014_10_12_000000_create_users_table', 23),
(22, '2014_10_12_100000_create_password_reset_tokens_table', 23),
(23, '2019_08_19_000000_create_failed_jobs_table', 23),
(24, '2019_12_14_000001_create_personal_access_tokens_table', 23),
(25, '2025_05_07_124059_create_holidays_table', 23),
(26, '2025_05_07_125939_update_holidays_table_year_field', 24),
(28, '2025_05_20_121732_add_disposal_requested_at_to_inventories_table', 26),
(29, '2025_05_20_123559_add_disposal_requested_at_to_inventory_table', 27),
(31, '2025_05_21_134054_create_compensatory_leave_requests_table', 28),
(32, '2025_05_21_154243_create_compensatory_leave_requests_table', 29),
(33, '2025_05_21_154729_create_compensatory_leave_requests_table', 30),
(34, '2025_05_22_112011_create_compensatory_leaves_table', 31),
(35, '2025_05_22_161037_create_compensatory_leave_requests_table', 32),
(36, '2025_06_02_125129_create_employee_branch_table', 33),
(37, '2025_06_04_105009_create_table_aiman_table', 34),
(38, '2025_06_30_130722_create_employee_asset_request_modifications_table', 35),
(39, '2025_07_05_150836_create_assign_asset_table', 36),
(40, '2025_07_19_114843_create_assets_maintenances_table', 37),
(41, '2025_07_25_132131_create_leave_types_table', 38),
(42, '2025_07_28_145911_create_leave_entitlements_table', 39),
(0, '2025_07_31_114211_create_policy_sop_libraries_table', 40),
(0, '2025_07_31_162339_create_policies_categories_table', 41),
(0, '2025_08_05_125304_create_leave_balances_table', 0),
(0, '2025_08_05_141534_create_leave_applications_table', 42);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `policies_categories`
--

CREATE TABLE `policies_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `policy_sop_libraries`
--

CREATE TABLE `policy_sop_libraries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `document_title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `document_language` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `version` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `upload_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `uploaded_by` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `policy_sop_suggestions`
--

CREATE TABLE `policy_sop_suggestions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `document_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `suggestion` varchar(300) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `portfolio`
--

CREATE TABLE `portfolio` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` text COLLATE utf8mb4_unicode_ci,
  `department` text COLLATE utf8mb4_unicode_ci,
  `status` enum('Y','N') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `portfolio`
--

INSERT INTO `portfolio` (`id`, `name`, `department`, `status`, `created_at`, `updated_at`) VALUES
(11, 'CEO / Managing Director', '8', 'Y', '2025-12-16 10:36:48', '2025-12-16 10:36:48'),
(12, 'CTO / CIO', '8', 'Y', '2025-12-16 10:36:57', '2025-12-16 10:36:57'),
(13, 'COO', '8', 'Y', '2025-12-16 10:37:04', '2025-12-16 10:37:04'),
(14, 'CFO', '8', 'Y', '2025-12-16 10:37:10', '2025-12-16 10:37:10'),
(15, 'Department Heads', '8', 'Y', '2025-12-16 10:37:22', '2025-12-16 10:37:22'),
(16, 'Office Administration', '9', 'Y', '2025-12-16 10:37:42', '2025-12-16 10:37:42'),
(17, 'Facilities Management', '9', 'Y', '2025-12-16 10:37:48', '2025-12-16 10:37:48'),
(18, 'Asset Management', '9', 'Y', '2025-12-16 10:37:59', '2025-12-16 10:37:59'),
(19, 'Travel & Procurement', '9', 'Y', '2025-12-16 10:38:10', '2025-12-16 10:38:10'),
(20, 'Contracts & Agreements', '10', 'Y', '2025-12-16 10:38:21', '2025-12-16 10:38:35'),
(21, 'Data Protection & Privacy', '10', 'Y', '2025-12-16 10:38:44', '2025-12-16 10:38:44'),
(22, 'Company Law Compliance', '10', 'Y', '2025-12-16 10:38:54', '2025-12-16 10:38:54'),
(23, 'IP Management', '10', 'Y', '2025-12-16 10:39:05', '2025-12-16 10:39:05'),
(24, 'Process Management', '11', 'Y', '2025-12-16 10:39:22', '2025-12-16 10:39:22'),
(25, 'Vendor Management', '11', 'Y', '2025-12-16 10:39:33', '2025-12-16 10:39:33'),
(26, 'Service Delivery', '11', 'Y', '2025-12-16 10:39:42', '2025-12-16 10:39:42'),
(27, 'Quality Assurance (Process)', '11', 'Y', '2025-12-16 10:39:59', '2025-12-16 10:39:59'),
(28, 'Accounting', '12', 'Y', '2025-12-16 10:40:12', '2025-12-16 10:40:12'),
(29, 'Billing & Invoicing', '12', 'Y', '2025-12-16 10:40:21', '2025-12-16 10:40:21'),
(30, 'Taxation & GST', '12', 'Y', '2025-12-16 10:40:30', '2025-12-16 10:40:30'),
(31, 'Budgeting & Forecasting', '12', 'Y', '2025-12-16 10:40:48', '2025-12-16 10:40:48'),
(32, 'Payroll Finance', '12', 'Y', '2025-12-16 10:40:58', '2025-12-16 10:40:58'),
(33, 'Talent Acquisition (Recruitment)', '13', 'Y', '2025-12-16 10:41:09', '2025-12-16 10:41:09'),
(34, 'HR Operations', '13', 'Y', '2025-12-16 10:41:21', '2025-12-16 10:41:21'),
(35, 'Learning & Development (L&D)', '13', 'Y', '2025-12-16 10:41:36', '2025-12-16 10:41:36'),
(36, 'Performance Management', '13', 'Y', '2025-12-16 10:41:45', '2025-12-16 10:41:45'),
(37, 'Payroll & Compliance', '13', 'Y', '2025-12-16 10:41:54', '2025-12-16 10:41:54'),
(38, 'Technical Support', '14', 'Y', '2025-12-16 10:42:07', '2025-12-16 10:42:07'),
(39, 'Customer Success Management', '14', 'Y', '2025-12-16 10:42:34', '2025-12-16 10:42:34'),
(40, 'Helpdesk / Ticketing', '14', 'Y', '2025-12-16 10:42:51', '2025-12-16 10:42:51'),
(41, 'Implementation & Onboarding', '14', 'Y', '2025-12-16 10:43:03', '2025-12-16 10:43:03'),
(42, 'Sales / Business Development', '15', 'Y', '2025-12-16 10:43:17', '2025-12-16 10:43:17'),
(43, 'Digital Marketing', '15', 'Y', '2025-12-16 10:43:28', '2025-12-16 10:43:28'),
(44, 'SEO / SEM', '15', 'Y', '2025-12-16 10:43:39', '2025-12-16 10:43:39'),
(45, 'Content & Branding', '15', 'Y', '2025-12-16 10:43:49', '2025-12-16 10:43:49'),
(46, 'Pre-Sales / Solution Consulting', '15', 'Y', '2025-12-16 10:44:01', '2025-12-16 10:44:01'),
(47, 'Customer Acquisition', '15', 'Y', '2025-12-16 10:44:15', '2025-12-16 10:44:15'),
(48, 'Product Management', '16', 'Y', '2025-12-16 10:44:33', '2025-12-16 10:44:33'),
(49, 'Project Management (PMO)', '16', 'Y', '2025-12-16 10:44:42', '2025-12-16 10:44:42'),
(50, 'Business Analysis', '16', 'Y', '2025-12-16 10:44:51', '2025-12-16 10:44:51'),
(51, 'UI / UX Design', '16', 'Y', '2025-12-16 10:45:02', '2025-12-16 10:45:02'),
(52, 'Software Development (Frontend, Backend, Full Stack)', '17', 'Y', '2025-12-16 10:45:16', '2025-12-16 10:45:16'),
(53, 'Mobile App Development', '17', 'Y', '2025-12-16 10:45:26', '2025-12-16 10:45:26'),
(54, 'QA / Testing', '17', 'Y', '2025-12-16 10:45:34', '2025-12-16 10:45:34'),
(55, 'DevOps / Cloud', '17', 'Y', '2025-12-16 10:45:44', '2025-12-16 10:45:44'),
(56, 'Data Science / AI / ML', '17', 'Y', '2025-12-16 10:45:53', '2025-12-16 10:45:53'),
(57, 'Cybersecurity', '17', 'Y', '2025-12-16 10:46:01', '2025-12-16 10:46:01'),
(58, 'IT Infrastructure & Network', '17', 'Y', '2025-12-16 10:46:11', '2025-12-16 10:46:11');

-- --------------------------------------------------------

--
-- Table structure for table `return_record`
--

CREATE TABLE `return_record` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` text COLLATE utf8mb4_unicode_ci,
  `asset_name` text COLLATE utf8mb4_unicode_ci,
  `department` text COLLATE utf8mb4_unicode_ci,
  `assign_id` text COLLATE utf8mb4_unicode_ci,
  `name` text COLLATE utf8mb4_unicode_ci,
  `date` date DEFAULT NULL,
  `quantity` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` text COLLATE utf8mb4_unicode_ci,
  `email` text COLLATE utf8mb4_unicode_ci,
  `phone` text COLLATE utf8mb4_unicode_ci,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('user','employee','superadmin') COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'superadmin@gmail.com', NULL, NULL, '$2y$12$DdOdvcVqn0fd1atHWTRaC.Oo.HGluAaPMx4hBr3RBWFHOT6dvObvW', 'superadmin', NULL, NULL, '2025-04-24 05:04:54');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `asset_category`
--
ALTER TABLE `asset_category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `asset_type`
--
ALTER TABLE `asset_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `assignment`
--
ALTER TABLE `assignment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `assign_asset`
--
ALTER TABLE `assign_asset`
  ADD PRIMARY KEY (`id`),
  ADD KEY `assign_asset_employee_id_foreign` (`employee_id`),
  ADD KEY `assign_asset_request_id_foreign` (`request_id`);

--
-- Indexes for table `attendances`
--
ALTER TABLE `attendances`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `compensatory_leave_requests`
--
ALTER TABLE `compensatory_leave_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `compensatory_leave_requests_employee_id_foreign` (`employee_id`);

--
-- Indexes for table `department`
--
ALTER TABLE `department`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `disposal`
--
ALTER TABLE `disposal`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `employee_asset_requests`
--
ALTER TABLE `employee_asset_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `employee_asset_requests_employee_id_foreign` (`employee_id`);

--
-- Indexes for table `employee_asset_request_modifications`
--
ALTER TABLE `employee_asset_request_modifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `employee_asset_request_modifications_original_request_id_foreign` (`employee_id`);

--
-- Indexes for table `employee_branch`
--
ALTER TABLE `employee_branch`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `employee_designation`
--
ALTER TABLE `employee_designation`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `employee_permissions`
--
ALTER TABLE `employee_permissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `employee_permissions_employee_id_foreign` (`employee_id`);

--
-- Indexes for table `employee_type`
--
ALTER TABLE `employee_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `holidays`
--
ALTER TABLE `holidays`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inventory`
--
ALTER TABLE `inventory`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `leave_applications`
--
ALTER TABLE `leave_applications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `leave_applications_employee_id_foreign` (`employee_id`),
  ADD KEY `leave_applications_leave_type_id_foreign` (`leave_type_id`);

--
-- Indexes for table `leave_entitlements`
--
ALTER TABLE `leave_entitlements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `leave_entitlements_leave_type_id_foreign` (`leave_type_id`);

--
-- Indexes for table `leave_types`
--
ALTER TABLE `leave_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `leave_types_short_code_unique` (`short_code`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `policies_categories`
--
ALTER TABLE `policies_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `policies_categories_name_unique` (`name`);

--
-- Indexes for table `policy_sop_libraries`
--
ALTER TABLE `policy_sop_libraries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `policy_sop_libraries_uploaded_by_foreign` (`uploaded_by`);

--
-- Indexes for table `policy_sop_suggestions`
--
ALTER TABLE `policy_sop_suggestions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `policy_sop_suggestions_document_id_foreign` (`document_id`),
  ADD KEY `policy_sop_suggestions_user_id_foreign` (`user_id`);

--
-- Indexes for table `portfolio`
--
ALTER TABLE `portfolio`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `return_record`
--
ALTER TABLE `return_record`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `asset_category`
--
ALTER TABLE `asset_category`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `asset_type`
--
ALTER TABLE `asset_type`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=85;

--
-- AUTO_INCREMENT for table `assignment`
--
ALTER TABLE `assignment`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `assign_asset`
--
ALTER TABLE `assign_asset`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `attendances`
--
ALTER TABLE `attendances`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=360;

--
-- AUTO_INCREMENT for table `compensatory_leave_requests`
--
ALTER TABLE `compensatory_leave_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `department`
--
ALTER TABLE `department`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `disposal`
--
ALTER TABLE `disposal`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `employee_asset_requests`
--
ALTER TABLE `employee_asset_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `employee_asset_request_modifications`
--
ALTER TABLE `employee_asset_request_modifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `employee_branch`
--
ALTER TABLE `employee_branch`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `employee_designation`
--
ALTER TABLE `employee_designation`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `employee_permissions`
--
ALTER TABLE `employee_permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `employee_type`
--
ALTER TABLE `employee_type`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `holidays`
--
ALTER TABLE `holidays`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=73;

--
-- AUTO_INCREMENT for table `inventory`
--
ALTER TABLE `inventory`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `leave_applications`
--
ALTER TABLE `leave_applications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `leave_entitlements`
--
ALTER TABLE `leave_entitlements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `leave_types`
--
ALTER TABLE `leave_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `policies_categories`
--
ALTER TABLE `policies_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `policy_sop_libraries`
--
ALTER TABLE `policy_sop_libraries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `policy_sop_suggestions`
--
ALTER TABLE `policy_sop_suggestions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `portfolio`
--
ALTER TABLE `portfolio`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `return_record`
--
ALTER TABLE `return_record`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `assign_asset`
--
ALTER TABLE `assign_asset`
  ADD CONSTRAINT `assign_asset_employee_id_foreign` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `assign_asset_request_id_foreign` FOREIGN KEY (`request_id`) REFERENCES `employee_asset_requests` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `compensatory_leave_requests`
--
ALTER TABLE `compensatory_leave_requests`
  ADD CONSTRAINT `compensatory_leave_requests_employee_id_foreign` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `employee_asset_requests`
--
ALTER TABLE `employee_asset_requests`
  ADD CONSTRAINT `employee_asset_requests_employee_id_foreign` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `employee_permissions`
--
ALTER TABLE `employee_permissions`
  ADD CONSTRAINT `employee_permissions_employee_id_foreign` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`);

--
-- Constraints for table `leave_applications`
--
ALTER TABLE `leave_applications`
  ADD CONSTRAINT `leave_applications_employee_id_foreign` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `leave_applications_leave_type_id_foreign` FOREIGN KEY (`leave_type_id`) REFERENCES `leave_types` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `leave_entitlements`
--
ALTER TABLE `leave_entitlements`
  ADD CONSTRAINT `leave_entitlements_leave_type_id_foreign` FOREIGN KEY (`leave_type_id`) REFERENCES `leave_types` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `policy_sop_libraries`
--
ALTER TABLE `policy_sop_libraries`
  ADD CONSTRAINT `policy_sop_libraries_uploaded_by_foreign` FOREIGN KEY (`uploaded_by`) REFERENCES `employees` (`id`);

--
-- Constraints for table `policy_sop_suggestions`
--
ALTER TABLE `policy_sop_suggestions`
  ADD CONSTRAINT `policy_sop_suggestions_document_id_foreign` FOREIGN KEY (`document_id`) REFERENCES `policy_sop_libraries` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `policy_sop_suggestions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
