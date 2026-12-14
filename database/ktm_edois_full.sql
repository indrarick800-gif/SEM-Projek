-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 24, 2026 at 10:27 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ktm_edois`
--

-- --------------------------------------------------------

--
-- Table structure for table `apilog`
--

CREATE TABLE `apilog` (
  `logID` int(10) UNSIGNED NOT NULL,
  `supplierID` int(11) DEFAULT NULL,
  `apiAction` varchar(255) NOT NULL,
  `apiStatus` varchar(50) NOT NULL,
  `errorMessage` text DEFAULT NULL,
  `apiDetails` text DEFAULT NULL,
  `timestamp` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `apilog`
--

INSERT INTO `apilog` (`logID`, `supplierID`, `apiAction`, `apiStatus`, `errorMessage`, `apiDetails`, `timestamp`) VALUES
(1, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor status confirmed as Active via KTM Vendor Master Database.', '2026-06-18 13:26:23'),
(2, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor status confirmed as Active via KTM Vendor Master Database.', '2026-06-18 13:26:23'),
(3, 1, 'GET_VENDOR_DETAILS', 'Success', NULL, 'Vendor details retrieved. Status: Active.', '2026-06-18 13:27:04'),
(4, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor status confirmed as Active via KTM Vendor Master Database.', '2026-06-18 13:27:24'),
(5, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor status confirmed as Active via KTM Vendor Master Database.', '2026-06-18 13:27:49'),
(6, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor status confirmed as Active via KTM Vendor Master Database.', '2026-06-18 13:28:21'),
(7, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor status confirmed as Active via KTM Vendor Master Database.', '2026-06-18 13:30:34'),
(8, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor status confirmed as Active via KTM Vendor Master Database.', '2026-06-18 13:30:35'),
(9, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor status confirmed as Active via KTM Vendor Master Database.', '2026-06-18 13:30:55'),
(10, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor status confirmed as Active via KTM Vendor Master Database.', '2026-06-18 13:31:55'),
(11, 1, 'GET_VENDOR_DETAILS', 'Success', NULL, 'Vendor details retrieved. Status: Active.', '2026-06-18 13:32:06'),
(12, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor status confirmed as Active via KTM Vendor Master Database.', '2026-06-18 13:32:11'),
(13, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor status confirmed as Active via KTM Vendor Master Database.', '2026-06-18 13:32:23'),
(14, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor status confirmed as Active via KTM Vendor Master Database.', '2026-06-18 13:32:40'),
(15, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor status confirmed as Active via KTM Vendor Master Database.', '2026-06-18 13:32:40'),
(16, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor status confirmed as Active via KTM Vendor Master Database.', '2026-06-18 13:32:49'),
(17, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor status confirmed as Active via KTM Vendor Master Database.', '2026-06-18 13:32:49'),
(18, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor status confirmed as Active via KTM Vendor Master Database.', '2026-06-18 13:33:06'),
(19, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor status confirmed as Active via KTM Vendor Master Database.', '2026-06-18 13:33:06'),
(20, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor status confirmed as Active via KTM Vendor Master Database.', '2026-06-18 13:33:09'),
(21, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor status confirmed as Active via KTM Vendor Master Database.', '2026-06-18 13:33:11'),
(22, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor status confirmed as Active via KTM Vendor Master Database.', '2026-06-18 13:33:19'),
(23, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor status confirmed as Active via KTM Vendor Master Database.', '2026-06-18 13:33:31'),
(24, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor status confirmed as Active via KTM Vendor Master Database.', '2026-06-18 14:03:50'),
(25, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor status confirmed as Active via KTM Vendor Master Database.', '2026-06-18 14:41:26'),
(26, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor status confirmed as Active via KTM Vendor Master Database.', '2026-06-18 14:41:26'),
(27, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor status confirmed as Active via KTM Vendor Master Database.', '2026-06-18 15:00:42'),
(28, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor status confirmed as Active via KTM Vendor Master Database.', '2026-06-18 15:00:42'),
(29, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor status confirmed as Active via KTM Vendor Master Database.', '2026-06-18 15:00:47'),
(30, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor status confirmed as Active via KTM Vendor Master Database.', '2026-06-18 15:00:57'),
(31, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor status confirmed as Active via KTM Vendor Master Database.', '2026-06-18 15:01:10'),
(32, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor status confirmed as Active via KTM Vendor Master Database.', '2026-06-18 15:01:10'),
(33, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor status confirmed as Active via KTM Vendor Master Database.', '2026-06-18 15:01:14'),
(34, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor status confirmed as Active via KTM Vendor Master Database.', '2026-06-18 15:01:24'),
(35, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor status confirmed as Active via KTM Vendor Master Database.', '2026-06-18 15:01:24'),
(36, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor status confirmed as Active via KTM Vendor Master Database.', '2026-06-18 15:01:28'),
(37, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor status confirmed as Active via KTM Vendor Master Database.', '2026-06-18 15:01:41'),
(38, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor status confirmed as Active via KTM Vendor Master Database.', '2026-06-18 15:01:41'),
(39, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor status confirmed as Active via KTM Vendor Master Database.', '2026-06-18 15:01:45'),
(40, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor status confirmed as Active via KTM Vendor Master Database.', '2026-06-18 15:01:56'),
(41, 1, 'GET_VENDOR_DETAILS', 'Success', NULL, 'Vendor details retrieved. Status: Active.', '2026-06-18 15:01:57'),
(42, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor status confirmed as Active via KTM Vendor Master Database.', '2026-06-18 15:25:15'),
(43, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor status confirmed as Active via KTM Vendor Master Database.', '2026-06-18 15:25:15'),
(44, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor status confirmed as Active via KTM Vendor Master Database.', '2026-06-18 16:26:50'),
(45, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor status confirmed as Active via KTM Vendor Master Database.', '2026-06-18 16:26:50'),
(46, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor VS-123 status confirmed as Active using the separate KTM Vendor Master database.', '2026-06-18 16:38:23'),
(47, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor VS-123 status confirmed as Active using the separate KTM Vendor Master database.', '2026-06-18 16:38:26'),
(48, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor VS-123 status confirmed as Active using the separate KTM Vendor Master database.', '2026-06-18 16:39:23'),
(49, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor VS-123 status confirmed as Active using the separate KTM Vendor Master database.', '2026-06-18 16:39:23'),
(50, 1, 'GET_VENDOR_DETAILS', 'Success', NULL, 'Vendor VS-123 was matched to the local eDOIS supplier account. Status: Active.', '2026-06-18 16:39:39'),
(51, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor VS-123 status confirmed as Active using the separate KTM Vendor Master database.', '2026-06-18 16:39:44'),
(52, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor VS-123 status confirmed as Inactive using the separate KTM Vendor Master database.', '2026-06-18 16:41:10'),
(53, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor VS-123 status confirmed as Verified using the separate KTM Vendor Master database.', '2026-06-18 16:41:34'),
(54, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor VS-123 status confirmed as Verified using the separate KTM Vendor Master database.', '2026-06-18 16:41:34'),
(55, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor VS-123 status confirmed as Verified using the separate KTM Vendor Master database.', '2026-06-18 16:41:38'),
(56, 1, 'GET_VENDOR_DETAILS', 'Success', NULL, 'Vendor VS-123 was matched to the local eDOIS supplier account. Status: Verified.', '2026-06-18 16:41:38'),
(57, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor VS-123 status confirmed as Verified using the separate KTM Vendor Master database.', '2026-06-18 16:42:06'),
(58, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor VS-123 status confirmed as Verified using the separate KTM Vendor Master database.', '2026-06-18 16:42:06'),
(59, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor VS-123 status confirmed as Verified using the separate KTM Vendor Master database.', '2026-06-18 16:42:06'),
(60, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor VS-123 status confirmed as Verified using the separate KTM Vendor Master database.', '2026-06-18 16:42:09'),
(61, 1, 'GET_VENDOR_DETAILS', 'Success', NULL, 'Vendor VS-123 was matched to the local eDOIS supplier account. Status: Verified.', '2026-06-18 16:42:09'),
(62, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor VS-123 status confirmed as Verified using the separate KTM Vendor Master database.', '2026-06-18 16:42:10'),
(63, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor VS-123 status confirmed as Verified using the separate KTM Vendor Master database.', '2026-06-18 16:42:10'),
(64, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor VS-123 status confirmed as Verified using the separate KTM Vendor Master database.', '2026-06-18 16:42:11'),
(65, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor VS-123 status confirmed as Active using the separate KTM Vendor Master database.', '2026-06-18 16:42:46'),
(66, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor VS-123 status confirmed as Active using the separate KTM Vendor Master database.', '2026-06-18 16:42:47'),
(67, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor VS-123 status confirmed as Active using the separate KTM Vendor Master database.', '2026-06-18 16:42:49'),
(68, 1, 'GET_VENDOR_DETAILS', 'Success', NULL, 'Vendor VS-123 was matched to the local eDOIS supplier account. Status: Active.', '2026-06-18 16:42:49'),
(69, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor VS-123 status confirmed as Active using the separate KTM Vendor Master database.', '2026-06-18 16:42:55'),
(70, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor VS-123 status confirmed as Active using the separate KTM Vendor Master database.', '2026-06-18 16:43:06'),
(71, 1, 'GET_VENDOR_DETAILS', 'Success', NULL, 'Vendor VS-123 was matched to the local eDOIS supplier account. Status: Active.', '2026-06-18 16:43:06'),
(72, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor VS-123 status confirmed as Active using the separate KTM Vendor Master database.', '2026-06-18 16:43:24'),
(73, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor VS-123 status confirmed as Active using the separate KTM Vendor Master database.', '2026-06-18 16:43:24'),
(74, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor VS-123 status confirmed as Active using the separate KTM Vendor Master database.', '2026-06-18 16:43:24'),
(75, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor VS-123 status confirmed as Active using the separate KTM Vendor Master database.', '2026-06-18 19:59:12'),
(76, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor VS-123 status confirmed as Active using the separate KTM Vendor Master database.', '2026-06-18 19:59:13'),
(77, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor VS-123 status confirmed as Active using the separate KTM Vendor Master database.', '2026-06-18 19:59:16'),
(78, 1, 'CHECK_VENDOR_STATUS', 'Success', NULL, 'Vendor VS-123 status confirmed as Active using the separate KTM Vendor Master database.', '2026-06-18 19:59:20');

-- --------------------------------------------------------

--
-- Table structure for table `auditlog`
--

CREATE TABLE `auditlog` (
  `logID` int(11) NOT NULL,
  `userID` int(11) NOT NULL,
  `action` text NOT NULL,
  `affectedRecord` varchar(80) NOT NULL,
  `timeStamp` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `userID` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phoneNum` varchar(20) DEFAULT NULL,
  `role` varchar(50) NOT NULL,
  `status` varchar(50) NOT NULL,
  `lastLogin` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`userID`, `name`, `username`, `password`, `email`, `phoneNum`, `role`, `status`, `lastLogin`) VALUES
(1, 'Ahmad Faiz', 'faiz_admin', '$2y$12$QTTUS6.oyUzJNynW5lpXUOvzi4B6lK6sHBPQvCx2QWdU9jAb0diwu', 'admin@ktmb.com.my', '0123456789', 'Admin', 'Active', '2026-06-18 05:09:11'),
(2, 'Nur Aisyah', 'aisyah_officer', '$2y$12$6nORfoL3/YrFSCy73X3D9.c841SiYI3.mp.DVoxSKzoB3UZaVEb/i', 'officer01@ktmb.com.my', '0134567890', 'Officer', 'Active', '2026-06-18 05:09:11'),
(3, 'Muhammad Hakim', 'hakim_finance', '$2y$12$AV5Mcfgwkv/CzrvN9Fg3YewGL6j75eobwuOg2oskVTWj/.ReT5DRO', 'finance01@ktmb.com.my', '0145678901', 'Finance', 'Active', '2026-06-18 05:09:11');

-- --------------------------------------------------------

--
-- Table structure for table `deliveryorder`
--

CREATE TABLE `deliveryorder` (
  `DOID` int(11) NOT NULL,
  `supplierID` int(11) NOT NULL,
  `PONumber` varchar(80) NOT NULL,
  `userID` int(11) DEFAULT NULL,
  `DONumber` varchar(10) NOT NULL,
  `DOLink` text NOT NULL,
  `proofLink` text DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Draft',
  `reason` varchar(255) DEFAULT NULL,
  `createdDate` datetime NOT NULL DEFAULT current_timestamp(),
  `projectReference` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `deliveryorder`
--

INSERT INTO `deliveryorder` (`DOID`, `supplierID`, `PONumber`, `userID`, `DONumber`, `DOLink`, `proofLink`, `status`, `reason`, `createdDate`, `projectReference`) VALUES
(1, 1, 'PO1', NULL, 'DO-101', 'storage/module2/do_documents/7EFyNs2g6orl3zmUwM2Fe1flCKnlxDYf7ZA0NX3F.pdf', 'storage/module2/proof_documents/1UN3vUqI82iYg1UMGHsiildSqiEYmkEPEfGWGmgT.png', 'Submitted', NULL, '2026-06-18 13:30:34', 'PRJ-Contoh_2026'),
(3, 1, 'PO1', NULL, 'DO-1011', 'storage/module2/do_documents/YHwN0VowymrifPbaTv8KR1CbGhPPQPi1xDZGNgER.pdf', 'storage/module2/proof_documents/M39LVfSfrmJdz7mRfXxhq5R7jBwm20W8a26lA1WA.jpg', 'Submitted', NULL, '2026-06-18 15:01:24', 'PRJ-Contoh_20262'),
(4, 1, 'PO1', NULL, 'DO-10111', 'storage/module2/do_documents/9ZiV5RfaNXLF4jDD0E39Kzxf5TIPCvQ2RHv74ri9.pdf', 'storage/module2/proof_documents/y1vfUmRK2DYTN0awMDQ2lW4fiYQrqmIMGo3bjwO5.jpg', 'Submitted', NULL, '2026-06-18 16:42:06', 'PRJ-Contoh_2026'),
(5, 1, 'PO1', NULL, 'DO-101111', 'storage/module2/do_documents/G7CpcSRrfkGwDj8j5fgiSOacxIk0nk1puCnxDo9P.pdf', 'storage/module2/proof_documents/3IwFCmeiSLU9ZlVp8o6lj5i39vF3eOIQoN6eYCpP.pdf', 'Submitted', NULL, '2026-06-18 16:43:24', 'PRJ-Contoh_2026');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `invoice`
--

CREATE TABLE `invoice` (
  `invoiceID` int(11) NOT NULL,
  `DOID` int(11) NOT NULL,
  `userID` int(11) NOT NULL,
  `supplierID` int(11) NOT NULL,
  `issueDate` date NOT NULL,
  `subTotal` decimal(10,2) NOT NULL,
  `tax` decimal(10,2) NOT NULL,
  `creditNote` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total` decimal(10,2) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Draft',
  `reason` varchar(255) DEFAULT NULL,
  `createdAt` date NOT NULL DEFAULT curdate(),
  `description` text DEFAULT NULL,
  `invoiceNumber` int(8) NOT NULL,
  `discount` decimal(10,2) DEFAULT 0.00,
  `penalties` decimal(10,2) DEFAULT 0.00,
  `proofofDelivery` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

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
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_05_17_144135_create_supplier_table', 1),
(5, '2026_05_17_144136_create_audit_logs_table', 1),
(6, '2026_05_17_144136_create_delivery_orders_table', 1),
(7, '2026_05_17_144136_create_invoices_table', 1),
(8, '2026_05_17_144136_create_notifications_table', 1),
(9, '2026_06_18_000000_create_customer_table', 2),
(10, '2026_06_18_000001_create_notification_table', 2),
(11, '2026_06_18_000002_create_apilog_table', 2),
(12, '2026_06_18_000003_make_vendor_submission_relations_nullable', 2);

-- --------------------------------------------------------

--
-- Table structure for table `notification`
--

CREATE TABLE `notification` (
  `notificationID` int(11) NOT NULL,
  `supplierID` int(11) NOT NULL,
  `userID` int(11) DEFAULT NULL,
  `type` varchar(30) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `status` varchar(30) DEFAULT NULL,
  `createdAt` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notification`
--

INSERT INTO `notification` (`notificationID`, `supplierID`, `userID`, `type`, `content`, `status`, `createdAt`) VALUES
(1, 1, NULL, 'Delivery Order', 'Delivery Order DO-101 has been submitted.', 'Unread', '2026-06-18 13:30:34'),
(2, 1, NULL, 'Delivery Order', 'Delivery Order DO-1011 has been submitted.', 'Unread', '2026-06-18 15:01:41'),
(3, 1, NULL, 'Delivery Order', 'Delivery Order DO-10111 has been submitted.', 'Unread', '2026-06-18 16:42:10'),
(4, 1, NULL, 'Delivery Order', 'Delivery Order DO-101111 has been submitted.', 'Unread', '2026-06-18 16:43:24');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `purchaseorder`
--

CREATE TABLE `purchaseorder` (
  `PONumber` varchar(80) NOT NULL,
  `details` text DEFAULT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp(),
  `supplierID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `purchaseorder`
--

INSERT INTO `purchaseorder` (`PONumber`, `details`, `date`, `supplierID`) VALUES
('PO1', 'Beli itu ini', '2026-06-18 05:09:11', 1);

-- --------------------------------------------------------

--
-- Table structure for table `supplier`
--

CREATE TABLE `supplier` (
  `supplierID` int(10) NOT NULL,
  `supplierName` varchar(255) NOT NULL,
  `billingAddress` text NOT NULL,
  `vendorNumber` varchar(255) NOT NULL,
  `contactPerson` varchar(255) NOT NULL,
  `phoneNum` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `inactiveDate` timestamp NULL DEFAULT NULL,
  `companyName` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `supplier`
--

INSERT INTO `supplier` (`supplierID`, `supplierName`, `billingAddress`, `vendorNumber`, `contactPerson`, `phoneNum`, `email`, `status`, `inactiveDate`, `companyName`, `username`, `password`) VALUES
(1, 'Armand', 'Lot 833, Kampung Indah Server', 'VS-123', 'Adam Kedah', '01111111111', 'armand@gmail.com', 'Active', '2026-06-17 13:14:51', 'McKinsey', 'armand1', '$2y$12$JR.fJK5xVy07lOUCxQopIu8de2UdKIQtnAO0va/ZxvCpsbHEthXE.');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `apilog`
--
ALTER TABLE `apilog`
  ADD PRIMARY KEY (`logID`),
  ADD KEY `apilog_supplierid_index` (`supplierID`);

--
-- Indexes for table `auditlog`
--
ALTER TABLE `auditlog`
  ADD PRIMARY KEY (`logID`),
  ADD KEY `userID` (`userID`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`userID`);

--
-- Indexes for table `deliveryorder`
--
ALTER TABLE `deliveryorder`
  ADD PRIMARY KEY (`DOID`),
  ADD UNIQUE KEY `DONumber` (`DONumber`),
  ADD KEY `supplierID` (`supplierID`),
  ADD KEY `PONumber` (`PONumber`),
  ADD KEY `userID` (`userID`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `invoice`
--
ALTER TABLE `invoice`
  ADD PRIMARY KEY (`invoiceID`),
  ADD UNIQUE KEY `invoiceNumber` (`invoiceNumber`),
  ADD KEY `DOID` (`DOID`),
  ADD KEY `userID` (`userID`),
  ADD KEY `supplierID` (`supplierID`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notification`
--
ALTER TABLE `notification`
  ADD PRIMARY KEY (`notificationID`),
  ADD KEY `supplierID` (`supplierID`),
  ADD KEY `userID` (`userID`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `purchaseorder`
--
ALTER TABLE `purchaseorder`
  ADD PRIMARY KEY (`PONumber`),
  ADD KEY `supplierID` (`supplierID`);

--
-- Indexes for table `supplier`
--
ALTER TABLE `supplier`
  ADD PRIMARY KEY (`supplierID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `apilog`
--
ALTER TABLE `apilog`
  MODIFY `logID` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=79;

--
-- AUTO_INCREMENT for table `auditlog`
--
ALTER TABLE `auditlog`
  MODIFY `logID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `userID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `deliveryorder`
--
ALTER TABLE `deliveryorder`
  MODIFY `DOID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `notification`
--
ALTER TABLE `notification`
  MODIFY `notificationID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `supplier`
--
ALTER TABLE `supplier`
  MODIFY `supplierID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `auditlog`
--
ALTER TABLE `auditlog`
  ADD CONSTRAINT `auditlog_ibfk_1` FOREIGN KEY (`userID`) REFERENCES `customer` (`userID`);

--
-- Constraints for table `deliveryorder`
--
ALTER TABLE `deliveryorder`
  ADD CONSTRAINT `deliveryorder_ibfk_1` FOREIGN KEY (`supplierID`) REFERENCES `supplier` (`supplierID`),
  ADD CONSTRAINT `deliveryorder_ibfk_2` FOREIGN KEY (`PONumber`) REFERENCES `purchaseorder` (`PONumber`),
  ADD CONSTRAINT `deliveryorder_ibfk_3` FOREIGN KEY (`userID`) REFERENCES `customer` (`userID`);

--
-- Constraints for table `invoice`
--
ALTER TABLE `invoice`
  ADD CONSTRAINT `invoice_ibfk_1` FOREIGN KEY (`DOID`) REFERENCES `deliveryorder` (`DOID`),
  ADD CONSTRAINT `invoice_ibfk_2` FOREIGN KEY (`userID`) REFERENCES `customer` (`userID`),
  ADD CONSTRAINT `invoice_ibfk_3` FOREIGN KEY (`supplierID`) REFERENCES `supplier` (`supplierID`);

--
-- Constraints for table `notification`
--
ALTER TABLE `notification`
  ADD CONSTRAINT `notification_ibfk_1` FOREIGN KEY (`supplierID`) REFERENCES `supplier` (`supplierID`),
  ADD CONSTRAINT `notification_ibfk_2` FOREIGN KEY (`userID`) REFERENCES `customer` (`userID`);

--
-- Constraints for table `purchaseorder`
--
ALTER TABLE `purchaseorder`
  ADD CONSTRAINT `purchaseorder_ibfk_1` FOREIGN KEY (`supplierID`) REFERENCES `supplier` (`supplierID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
