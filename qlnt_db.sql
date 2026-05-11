-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 11, 2026 at 05:57 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `qlnt_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `log_id` int(11) NOT NULL,
  `pharmacy_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `table_name` varchar(50) DEFAULT NULL,
  `record_id` int(11) DEFAULT NULL,
  `old_values` text DEFAULT NULL,
  `new_values` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`log_id`, `pharmacy_id`, `user_id`, `action`, `table_name`, `record_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, NULL, 1, 'CREATE', 'invoices', 2, NULL, '{\"invoice_number\":\"INV20260504223217806\",\"user_id\":1,\"total_amount\":10000,\"items_count\":1,\"qr_code\":\"INV_1777908737_3489\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-04 15:32:17'),
(2, NULL, 1, 'CREATE_ORDER_WITH_ITEMS', 'invoices', 2, NULL, '{\"invoice_number\":\"INV20260504223217806\",\"total_amount\":10000,\"final_amount\":null,\"discount\":0,\"items_count\":1,\"items\":[{\"name\":\"Paracetamol 500mg\",\"quantity\":4,\"price\":2500}]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-04 15:32:17'),
(3, NULL, 1, 'CREATE', 'invoices', 2, NULL, '{\"invoice_number\":\"INV20260504223217806\",\"user_id\":1,\"total_amount\":10000,\"final_amount\":null,\"items_count\":1,\"discount\":0}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-04 15:32:17'),
(4, NULL, 1, 'UPDATE', 'invoices', 2, '{\"payment_method\":null,\"amount_paid\":0}', '{\"payment_method\":\"bank_transfer\",\"amount_paid\":\"0.00\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-04 15:33:15'),
(5, NULL, 1, 'UPDATE', 'invoices', 2, '{\"invoice_id\":2,\"pharmacy_id\":1,\"invoice_number\":\"INV20260504223217806\",\"user_id\":1,\"customer_name\":null,\"customer_phone\":null,\"total_amount\":\"10000.00\",\"discount\":\"0.00\",\"final_amount\":\"0.00\",\"payment_method\":null,\"amount_paid\":\"0.00\",\"status\":\"pending\",\"qr_code\":\"INV_1777908737_3489\",\"created_at\":\"2026-05-04 22:32:17\",\"staff_name\":\"\\u0110\\u1ed7 Ch\\u00ed T\\u00f9ng\"}', '{\"payment_method\":\"bank_transfer\",\"amount_paid\":\"0.00\",\"status\":\"completed\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-04 15:33:16'),
(6, NULL, 1, 'COMPLETE_ORDER', 'invoices', 2, NULL, '{\"invoice_number\":\"INV20260504223217806\",\"payment_method\":\"bank_transfer\",\"amount_paid\":\"0.00\",\"final_amount\":\"0.00\",\"change\":0}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-04 15:33:16'),
(7, NULL, 1, 'LOGIN_SUCCESS', 'users', NULL, NULL, '{\"username\":\"admin\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 08:08:01'),
(8, NULL, 1, 'CREATE', 'invoices', 3, NULL, '{\"invoice_number\":\"INV20260511152320679\",\"user_id\":1,\"total_amount\":12500,\"items_count\":1,\"qr_code\":\"INV_1778487800_7530\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 08:23:20'),
(9, NULL, 1, 'CREATE_ORDER_WITH_ITEMS', 'invoices', 3, NULL, '{\"invoice_number\":\"INV20260511152320679\",\"total_amount\":12500,\"final_amount\":12500,\"discount\":0,\"items_count\":1,\"items\":[{\"name\":\"Paracetamol 500mg\",\"quantity\":5,\"price\":2500}]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 08:23:20'),
(10, NULL, 1, 'CREATE', 'invoices', 3, NULL, '{\"invoice_number\":\"INV20260511152320679\",\"user_id\":1,\"total_amount\":12500,\"final_amount\":12500,\"items_count\":1,\"discount\":0}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 08:23:20'),
(11, NULL, 1, 'UPDATE', 'invoices', 3, '{\"payment_method\":null,\"amount_paid\":0}', '{\"payment_method\":\"cash\",\"amount_paid\":20000}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 08:23:35'),
(12, NULL, 1, 'UPDATE', 'invoices', 3, '{\"invoice_id\":3,\"pharmacy_id\":1,\"invoice_number\":\"INV20260511152320679\",\"user_id\":1,\"customer_name\":null,\"customer_phone\":null,\"total_amount\":\"12500.00\",\"discount\":\"0.00\",\"final_amount\":\"12500.00\",\"payment_method\":null,\"amount_paid\":\"0.00\",\"status\":\"pending\",\"qr_code\":\"INV_1778487800_7530\",\"created_at\":\"2026-05-11 15:23:20\",\"staff_name\":\"\\u0110\\u1ed7 Ch\\u00ed T\\u00f9ng\"}', '{\"payment_method\":\"cash\",\"amount_paid\":20000,\"status\":\"completed\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 08:23:35'),
(13, NULL, 1, 'COMPLETE_ORDER', 'invoices', 3, NULL, '{\"invoice_number\":\"INV20260511152320679\",\"payment_method\":\"cash\",\"amount_paid\":20000,\"final_amount\":\"12500.00\",\"change\":7500}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 08:23:35'),
(14, NULL, 1, 'CREATE', 'invoices', 4, NULL, '{\"invoice_number\":\"INV20260511170925745\",\"user_id\":1,\"total_amount\":12000,\"items_count\":1,\"qr_code\":\"INV_1778494165_2172\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 10:09:25'),
(15, NULL, 1, 'CREATE_ORDER_WITH_ITEMS', 'invoices', 4, NULL, '{\"invoice_number\":\"INV20260511170925745\",\"total_amount\":12000,\"final_amount\":12000,\"discount\":0,\"items_count\":1,\"items\":[{\"name\":\"Aspirin 100mg\",\"quantity\":6,\"price\":2000}]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 10:09:25'),
(16, NULL, 1, 'CREATE', 'invoices', 4, NULL, '{\"invoice_number\":\"INV20260511170925745\",\"user_id\":1,\"total_amount\":12000,\"final_amount\":12000,\"items_count\":1,\"discount\":0}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 10:09:25'),
(17, NULL, 1, 'UPDATE', 'invoices', 4, '{\"payment_method\":null,\"amount_paid\":0}', '{\"payment_method\":\"bank_transfer\",\"amount_paid\":\"12000.00\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 10:12:07'),
(18, NULL, 1, 'UPDATE', 'invoices', 4, '{\"invoice_id\":4,\"pharmacy_id\":1,\"invoice_number\":\"INV20260511170925745\",\"user_id\":1,\"customer_name\":null,\"customer_phone\":null,\"total_amount\":\"12000.00\",\"discount\":\"0.00\",\"final_amount\":\"12000.00\",\"payment_method\":null,\"amount_paid\":\"0.00\",\"status\":\"pending\",\"qr_code\":\"INV_1778494165_2172\",\"created_at\":\"2026-05-11 17:09:25\",\"staff_name\":\"\\u0110\\u1ed7 Ch\\u00ed T\\u00f9ng\"}', '{\"payment_method\":\"bank_transfer\",\"amount_paid\":\"12000.00\",\"status\":\"completed\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 10:12:08'),
(19, NULL, 1, 'COMPLETE_ORDER', 'invoices', 4, NULL, '{\"invoice_number\":\"INV20260511170925745\",\"payment_method\":\"bank_transfer\",\"amount_paid\":\"12000.00\",\"final_amount\":\"12000.00\",\"change\":0}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 10:12:08'),
(20, NULL, 1, 'CREATE', 'invoices', 5, NULL, '{\"invoice_number\":\"INV20260511171445879\",\"user_id\":1,\"total_amount\":2500,\"items_count\":1,\"qr_code\":\"INV_1778494485_8641\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 10:14:45'),
(21, NULL, 1, 'CREATE_ORDER_WITH_ITEMS', 'invoices', 5, NULL, '{\"invoice_number\":\"INV20260511171445879\",\"total_amount\":2500,\"final_amount\":2500,\"discount\":0,\"items_count\":1,\"items\":[{\"name\":\"Paracetamol 500mg\",\"quantity\":1,\"price\":2500}]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 10:14:45'),
(22, NULL, 1, 'CREATE', 'invoices', 5, NULL, '{\"invoice_number\":\"INV20260511171445879\",\"user_id\":1,\"total_amount\":2500,\"final_amount\":2500,\"items_count\":1,\"discount\":0}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 10:14:45'),
(23, NULL, 1, 'VIEW', 'medicines', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 10:22:34'),
(24, NULL, 1, 'VIEW', 'medicines', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 10:22:44'),
(25, NULL, 1, 'UPDATE', 'invoices', 5, '{\"payment_method\":null,\"amount_paid\":0}', '{\"payment_method\":\"cash\",\"amount_paid\":20000}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 10:53:14'),
(26, NULL, 1, 'UPDATE', 'invoices', 5, '{\"invoice_id\":5,\"pharmacy_id\":1,\"invoice_number\":\"INV20260511171445879\",\"user_id\":1,\"customer_name\":null,\"customer_phone\":null,\"total_amount\":\"2500.00\",\"discount\":\"0.00\",\"final_amount\":\"2500.00\",\"payment_method\":null,\"payment_status\":\"pending\",\"payment_time\":null,\"amount_paid\":\"0.00\",\"status\":\"pending\",\"qr_code\":\"INV_1778494485_8641\",\"payos_order_code\":null,\"created_at\":\"2026-05-11 17:14:45\",\"staff_name\":\"\\u0110\\u1ed7 Ch\\u00ed T\\u00f9ng\"}', '{\"payment_method\":\"cash\",\"amount_paid\":20000,\"status\":\"completed\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 10:53:14'),
(27, NULL, 1, 'COMPLETE_ORDER', 'invoices', 5, NULL, '{\"invoice_number\":\"INV20260511171445879\",\"payment_method\":\"cash\",\"amount_paid\":20000,\"final_amount\":\"2500.00\",\"change\":17500}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 10:53:14'),
(28, NULL, 1, 'CREATE', 'invoices', 6, NULL, '{\"invoice_number\":\"INV20260511175324248\",\"user_id\":1,\"total_amount\":2000,\"items_count\":1,\"qr_code\":\"INV_1778496804_9736\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 10:53:24'),
(29, NULL, 1, 'CREATE_ORDER_WITH_ITEMS', 'invoices', 6, NULL, '{\"invoice_number\":\"INV20260511175324248\",\"total_amount\":2000,\"final_amount\":2000,\"discount\":0,\"items_count\":1,\"items\":[{\"name\":\"Aspirin 100mg\",\"quantity\":1,\"price\":2000}]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 10:53:24'),
(30, NULL, 1, 'CREATE', 'invoices', 6, NULL, '{\"invoice_number\":\"INV20260511175324248\",\"user_id\":1,\"total_amount\":2000,\"final_amount\":2000,\"items_count\":1,\"discount\":0}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 10:53:24'),
(31, NULL, 1, 'LOGOUT', 'users', NULL, NULL, '{\"username\":\"admin\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 11:04:45'),
(32, NULL, 2, 'LOGIN_SUCCESS', 'users', NULL, NULL, '{\"username\":\"nhanvien1\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 11:04:50'),
(33, NULL, 2, 'CREATE', 'invoices', 7, NULL, '{\"invoice_number\":\"INV20260511180459485\",\"user_id\":2,\"total_amount\":3500,\"items_count\":1,\"qr_code\":\"INV_1778497499_2861\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 11:04:59'),
(34, NULL, 2, 'CREATE_ORDER_WITH_ITEMS', 'invoices', 7, NULL, '{\"invoice_number\":\"INV20260511180459485\",\"total_amount\":3500,\"final_amount\":3500,\"discount\":0,\"items_count\":1,\"items\":[{\"name\":\"Ibuprofen 400mg\",\"quantity\":1,\"price\":3500}]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 11:04:59'),
(35, NULL, 2, 'CREATE', 'invoices', 7, NULL, '{\"invoice_number\":\"INV20260511180459485\",\"user_id\":2,\"total_amount\":3500,\"final_amount\":3500,\"items_count\":1,\"discount\":0}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 11:04:59'),
(36, NULL, 2, 'LOGOUT', 'users', NULL, NULL, '{\"username\":\"nhanvien1\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 11:10:29'),
(37, NULL, 3, 'LOGIN_SUCCESS', 'users', NULL, NULL, '{\"username\":\"nhanvien2\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 11:10:36'),
(38, NULL, 3, 'CREATE', 'invoices', 8, NULL, '{\"invoice_number\":\"INV20260511181043224\",\"user_id\":3,\"total_amount\":2500,\"items_count\":1,\"qr_code\":\"INV_1778497843_4566\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 11:10:43'),
(39, NULL, 3, 'CREATE_ORDER_WITH_ITEMS', 'invoices', 8, NULL, '{\"invoice_number\":\"INV20260511181043224\",\"total_amount\":2500,\"final_amount\":2500,\"discount\":0,\"items_count\":1,\"items\":[{\"name\":\"Paracetamol 500mg\",\"quantity\":1,\"price\":2500}]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 11:10:43'),
(40, NULL, 3, 'CREATE', 'invoices', 8, NULL, '{\"invoice_number\":\"INV20260511181043224\",\"user_id\":3,\"total_amount\":2500,\"final_amount\":2500,\"items_count\":1,\"discount\":0}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 11:10:44'),
(41, NULL, 1, 'LOGIN_SUCCESS', 'users', NULL, NULL, '{\"username\":\"admin\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:150.0) Gecko/20100101 Firefox/150.0', '2026-05-11 11:25:55'),
(42, NULL, 3, 'UPDATE', 'invoices', 8, '{\"payment_method\":null,\"amount_paid\":0}', '{\"payment_method\":\"cash\",\"amount_paid\":10000}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 11:36:38'),
(43, NULL, 3, 'UPDATE', 'invoices', 8, '{\"invoice_id\":8,\"pharmacy_id\":1,\"invoice_number\":\"INV20260511181043224\",\"user_id\":3,\"customer_name\":null,\"customer_phone\":null,\"total_amount\":\"2500.00\",\"discount\":\"0.00\",\"final_amount\":\"2500.00\",\"payment_method\":null,\"payment_status\":\"pending\",\"payment_time\":null,\"amount_paid\":\"0.00\",\"status\":\"pending\",\"qr_code\":\"INV_1778497843_4566\",\"payos_order_code\":null,\"created_at\":\"2026-05-11 18:10:43\",\"staff_name\":\"Nh\\u00e2n vi\\u00ean 2\"}', '{\"payment_method\":\"cash\",\"amount_paid\":10000,\"status\":\"completed\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 11:36:38'),
(44, NULL, 3, 'COMPLETE_ORDER', 'invoices', 8, NULL, '{\"invoice_number\":\"INV20260511181043224\",\"payment_method\":\"cash\",\"amount_paid\":10000,\"final_amount\":\"2500.00\",\"change\":7500}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 11:36:38'),
(45, NULL, 3, 'CREATE', 'invoices', 9, NULL, '{\"invoice_number\":\"INV20260511183656637\",\"user_id\":3,\"total_amount\":3500,\"items_count\":1,\"qr_code\":\"INV_1778499416_7206\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 11:36:56'),
(46, NULL, 3, 'CREATE_ORDER_WITH_ITEMS', 'invoices', 9, NULL, '{\"invoice_number\":\"INV20260511183656637\",\"total_amount\":3500,\"final_amount\":3500,\"discount\":0,\"items_count\":1,\"items\":[{\"name\":\"Ibuprofen 400mg\",\"quantity\":1,\"price\":3500}]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 11:36:56'),
(47, NULL, 3, 'CREATE', 'invoices', 9, NULL, '{\"invoice_number\":\"INV20260511183656637\",\"user_id\":3,\"total_amount\":3500,\"final_amount\":3500,\"items_count\":1,\"discount\":0}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 11:36:56'),
(48, NULL, 1, 'CREATE', 'invoices', 10, NULL, '{\"invoice_number\":\"INV20260511183952763\",\"user_id\":1,\"total_amount\":2000,\"items_count\":1,\"qr_code\":\"INV_1778499592_1023\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:150.0) Gecko/20100101 Firefox/150.0', '2026-05-11 11:39:52'),
(49, NULL, 1, 'CREATE_ORDER_WITH_ITEMS', 'invoices', 10, NULL, '{\"invoice_number\":\"INV20260511183952763\",\"total_amount\":2000,\"final_amount\":2000,\"discount\":0,\"items_count\":1,\"items\":[{\"name\":\"Aspirin 100mg\",\"quantity\":1,\"price\":2000}]}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:150.0) Gecko/20100101 Firefox/150.0', '2026-05-11 11:39:52'),
(50, NULL, 1, 'CREATE', 'invoices', 10, NULL, '{\"invoice_number\":\"INV20260511183952763\",\"user_id\":1,\"total_amount\":2000,\"final_amount\":2000,\"items_count\":1,\"discount\":0}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:150.0) Gecko/20100101 Firefox/150.0', '2026-05-11 11:39:52'),
(51, NULL, 1, 'VIEW', 'medicines', 1, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:150.0) Gecko/20100101 Firefox/150.0', '2026-05-11 11:41:01'),
(52, NULL, 1, 'VIEW', 'medicines', 1, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:150.0) Gecko/20100101 Firefox/150.0', '2026-05-11 11:43:00'),
(53, NULL, 1, 'VIEW', 'medicines', 1, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:150.0) Gecko/20100101 Firefox/150.0', '2026-05-11 11:45:42'),
(54, NULL, 1, 'UPDATE', 'medicines', 1, '{\"medicine_id\":1,\"pharmacy_id\":1,\"medicine_name\":\"Paracetamol 500mg\",\"category_id\":2,\"unit_id\":1,\"price\":\"2500.00\",\"description\":null,\"qr_code\":\"MED_1735000001_1001\",\"created_at\":\"2026-05-04 21:35:40\",\"updated_at\":\"2026-05-04 21:35:40\",\"category_name\":\"Thu\\u1ed1c gi\\u1ea3m \\u0111au\",\"unit_name\":\"Vi\\u00ean\"}', '{\"medicine_name\":\"Paracetamol 500mg\",\"category_id\":\"2\",\"unit_id\":\"1\",\"price\":\"3000\",\"description\":\"\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:150.0) Gecko/20100101 Firefox/150.0', '2026-05-11 11:47:22'),
(55, NULL, 1, 'VIEW', 'medicines', 1, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:150.0) Gecko/20100101 Firefox/150.0', '2026-05-11 11:50:28'),
(56, NULL, 3, 'LOGOUT', 'users', NULL, NULL, '{\"username\":\"nhanvien2\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 11:50:42'),
(57, NULL, 1, 'LOGIN_SUCCESS', 'users', NULL, NULL, '{\"username\":\"admin\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 11:50:47'),
(58, NULL, 1, 'VIEW', 'medicines', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 11:54:31'),
(59, NULL, 1, 'VIEW', 'medicines', 1, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:150.0) Gecko/20100101 Firefox/150.0', '2026-05-11 11:55:14'),
(60, NULL, 1, 'VIEW', 'medicines', 1, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:150.0) Gecko/20100101 Firefox/150.0', '2026-05-11 12:02:07'),
(61, NULL, 1, 'VIEW', 'medicines', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 12:05:02'),
(62, NULL, 1, 'LOGOUT', 'users', NULL, NULL, '{\"username\":\"admin\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 14:02:03'),
(63, NULL, 1, 'LOGIN_SUCCESS', 'users', NULL, NULL, '{\"username\":\"admin\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 14:06:52'),
(64, NULL, 1, 'CREATE', 'invoices', 11, NULL, '{\"invoice_number\":\"INV20260511210820593\",\"user_id\":1,\"total_amount\":9500,\"items_count\":2,\"qr_code\":\"INV_1778508500_7194\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 14:08:20'),
(65, NULL, 1, 'CREATE_ORDER_WITH_ITEMS', 'invoices', 11, NULL, '{\"invoice_number\":\"INV20260511210820593\",\"total_amount\":9500,\"final_amount\":9500,\"discount\":0,\"items_count\":2,\"items\":[{\"name\":\"Paracetamol 500mg\",\"quantity\":2,\"price\":3000},{\"name\":\"Ibuprofen 400mg\",\"quantity\":1,\"price\":3500}]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 14:08:20'),
(66, NULL, 1, 'CREATE', 'invoices', 11, NULL, '{\"invoice_number\":\"INV20260511210820593\",\"user_id\":1,\"total_amount\":9500,\"final_amount\":9500,\"items_count\":2,\"discount\":0}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 14:08:20'),
(67, NULL, 1, 'VIEW', 'medicines', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 14:13:23'),
(68, NULL, 1, 'CANCEL_ORDER', 'invoices', 11, NULL, '{\"invoice_number\":\"INV20260511210820593\",\"total_amount\":\"9500.00\",\"items_count\":2,\"reason\":\"T\\u1ea1o \\u0111\\u01a1n h\\u00e0ng m\\u1edbi\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 14:13:55'),
(69, NULL, 1, 'LOGOUT', 'users', NULL, NULL, '{\"username\":\"admin\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 14:17:59'),
(70, NULL, 1, 'LOGIN_SUCCESS', 'users', NULL, NULL, '{\"username\":\"admin\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 14:18:51'),
(71, NULL, 1, 'VIEW', 'medicines', 45, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 14:23:09'),
(72, NULL, 1, 'CREATE', 'medicines', 72, NULL, '{\"medicine_name\":\"penicilin\",\"category_id\":2,\"unit_id\":4,\"price\":120000,\"description\":\"\\u0111au\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 14:32:11'),
(73, NULL, 1, 'DELETE', 'medicines', 71, '{\"medicine_id\":71,\"pharmacy_id\":1,\"medicine_name\":\"penicilin\",\"category_id\":2,\"unit_id\":4,\"price\":\"120000.00\",\"description\":\"\\u0111au\",\"qr_code\":\"MED_1778509545_6846\",\"created_at\":\"2026-05-11 21:25:45\",\"updated_at\":\"2026-05-11 21:25:45\",\"category_name\":\"Thu\\u1ed1c gi\\u1ea3m \\u0111au\",\"unit_name\":\"Chai\"}', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 14:33:12'),
(74, NULL, 1, 'CREATE', 'invoices', 12, NULL, '{\"invoice_number\":\"INV20260511213940943\",\"user_id\":1,\"total_amount\":11000,\"items_count\":1,\"qr_code\":\"INV_1778510380_2563\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 14:39:41'),
(75, NULL, 1, 'CREATE_ORDER_WITH_ITEMS', 'invoices', 12, NULL, '{\"invoice_number\":\"INV20260511213940943\",\"total_amount\":11000,\"final_amount\":11000,\"discount\":0,\"items_count\":1,\"items\":[{\"name\":\"Meloxicam 7.5mg\",\"quantity\":2,\"price\":5500}]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 14:39:41'),
(76, NULL, 1, 'CREATE', 'invoices', 12, NULL, '{\"invoice_number\":\"INV20260511213940943\",\"user_id\":1,\"total_amount\":11000,\"final_amount\":11000,\"items_count\":1,\"discount\":0}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 14:39:41'),
(77, NULL, 1, 'UPDATE', 'invoices', 12, '{\"payment_method\":null,\"amount_paid\":0}', '{\"payment_method\":\"cash\",\"amount_paid\":40000}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 14:39:51'),
(78, NULL, 1, 'UPDATE', 'invoices', 12, '{\"invoice_id\":12,\"pharmacy_id\":1,\"invoice_number\":\"INV20260511213940943\",\"user_id\":1,\"customer_name\":null,\"customer_phone\":null,\"total_amount\":\"11000.00\",\"discount\":\"0.00\",\"final_amount\":\"11000.00\",\"payment_method\":null,\"payment_status\":\"pending\",\"payment_time\":null,\"amount_paid\":\"0.00\",\"status\":\"pending\",\"qr_code\":\"INV_1778510380_2563\",\"payos_order_code\":null,\"created_at\":\"2026-05-11 21:39:40\",\"staff_name\":\"\\u0110\\u1ed7 Ch\\u00ed T\\u00f9ng\"}', '{\"payment_method\":\"cash\",\"amount_paid\":40000,\"status\":\"completed\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 14:39:51'),
(79, NULL, 1, 'COMPLETE_ORDER', 'invoices', 12, NULL, '{\"invoice_number\":\"INV20260511213940943\",\"payment_method\":\"cash\",\"amount_paid\":40000,\"final_amount\":\"11000.00\",\"change\":29000}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 14:39:51'),
(80, NULL, 1, 'CREATE', 'invoices', 13, NULL, '{\"invoice_number\":\"INV20260511214126720\",\"user_id\":1,\"total_amount\":18000,\"items_count\":1,\"qr_code\":\"INV_1778510486_5428\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 14:41:26'),
(81, NULL, 1, 'CREATE_ORDER_WITH_ITEMS', 'invoices', 13, NULL, '{\"invoice_number\":\"INV20260511214126720\",\"total_amount\":18000,\"final_amount\":18000,\"discount\":0,\"items_count\":1,\"items\":[{\"name\":\"Paracetamol 500mg\",\"quantity\":6,\"price\":3000}]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 14:41:26'),
(82, NULL, 1, 'CREATE', 'invoices', 13, NULL, '{\"invoice_number\":\"INV20260511214126720\",\"user_id\":1,\"total_amount\":18000,\"final_amount\":18000,\"items_count\":1,\"discount\":0}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 14:41:26'),
(83, NULL, 1, 'VIEW', 'medicines', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 14:43:57'),
(84, NULL, 1, 'LOGOUT', 'users', NULL, NULL, '{\"username\":\"admin\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 15:11:36'),
(85, NULL, 2, 'LOGIN_SUCCESS', 'users', NULL, NULL, '{\"username\":\"nhanvien1\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 15:11:42'),
(86, NULL, 2, 'LOGOUT', 'users', NULL, NULL, '{\"username\":\"nhanvien1\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 15:11:51'),
(87, NULL, 1, 'LOGIN_SUCCESS', 'users', NULL, NULL, '{\"username\":\"admin\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 15:11:56'),
(88, NULL, 1, 'CREATE', 'invoices', 14, NULL, '{\"invoice_number\":\"INV20260511223426864\",\"user_id\":1,\"total_amount\":6000,\"items_count\":1,\"qr_code\":\"INV_1778513666_2298\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 15:34:27'),
(89, NULL, 1, 'CREATE_ORDER_WITH_ITEMS', 'invoices', 14, NULL, '{\"invoice_number\":\"INV20260511223426864\",\"total_amount\":6000,\"final_amount\":6000,\"discount\":0,\"items_count\":1,\"items\":[{\"name\":\"Paracetamol 500mg\",\"quantity\":2,\"price\":3000}]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 15:34:27'),
(90, NULL, 1, 'CREATE', 'invoices', 14, NULL, '{\"invoice_number\":\"INV20260511223426864\",\"user_id\":1,\"total_amount\":6000,\"final_amount\":6000,\"items_count\":1,\"discount\":0}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 15:34:27'),
(91, NULL, 1, 'CANCEL_ORDER', 'invoices', 14, NULL, '{\"invoice_number\":\"INV20260511223426864\",\"total_amount\":\"6000.00\",\"items_count\":1,\"reason\":\"T\\u1ea1o \\u0111\\u01a1n h\\u00e0ng m\\u1edbi\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 15:54:53'),
(92, NULL, 1, 'CREATE', 'invoices', 15, NULL, '{\"invoice_number\":\"INV20260511225506896\",\"user_id\":1,\"total_amount\":468000,\"items_count\":1,\"qr_code\":\"INV_1778514906_4542\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 15:55:06'),
(93, NULL, 1, 'CREATE_ORDER_WITH_ITEMS', 'invoices', 15, NULL, '{\"invoice_number\":\"INV20260511225506896\",\"total_amount\":468000,\"final_amount\":468000,\"discount\":0,\"items_count\":1,\"items\":[{\"name\":\"Timolol Eye Drops\",\"quantity\":9,\"price\":52000}]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 15:55:06'),
(94, NULL, 1, 'CREATE', 'invoices', 15, NULL, '{\"invoice_number\":\"INV20260511225506896\",\"user_id\":1,\"total_amount\":468000,\"final_amount\":468000,\"items_count\":1,\"discount\":0}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 15:55:06');

-- --------------------------------------------------------

--
-- Table structure for table `batches`
--

CREATE TABLE `batches` (
  `batch_id` int(11) NOT NULL,
  `pharmacy_id` int(11) NOT NULL,
  `medicine_id` int(11) NOT NULL,
  `batch_number` varchar(100) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `import_date` date DEFAULT NULL,
  `expiry_date` date DEFAULT NULL,
  `supplier_id` int(11) DEFAULT NULL,
  `status` enum('active','expired','sold_out') DEFAULT 'active',
  `qr_code` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `batches`
--

INSERT INTO `batches` (`batch_id`, `pharmacy_id`, `medicine_id`, `batch_number`, `quantity`, `import_date`, `expiry_date`, `supplier_id`, `status`, `qr_code`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'LOT20260505001', 67, '2026-01-01', '2026-06-03', NULL, 'active', 'BATCH_1735000101_2001', '2026-05-04 14:35:40', '2026-05-11 15:54:53'),
(2, 1, 1, 'LOT20260505002', 25, '2026-01-01', '2026-10-31', NULL, 'active', 'BATCH_1735000102_2002', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(3, 1, 2, 'LOT20260505003', 73, '2026-01-01', '2026-05-29', NULL, 'active', 'BATCH_1735000103_2003', '2026-05-04 14:35:40', '2026-05-11 11:36:56'),
(4, 1, 2, 'LOT20260505004', 30, '2026-01-01', '2026-10-31', NULL, 'active', 'BATCH_1735000104_2004', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(5, 1, 3, 'LOT20260505005', 82, '2026-01-01', '2026-06-08', NULL, 'active', 'BATCH_1735000105_2005', '2026-05-04 14:35:40', '2026-05-11 11:39:52'),
(6, 1, 3, 'LOT20260505006', 20, '2026-01-01', '2026-10-31', NULL, 'active', 'BATCH_1735000106_2006', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(7, 1, 4, 'LOT20260505007', 85, '2026-01-01', '2026-06-13', NULL, 'active', 'BATCH_1735000107_2007', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(8, 1, 4, 'LOT20260505008', 35, '2026-01-01', '2026-10-31', NULL, 'active', 'BATCH_1735000108_2008', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(9, 1, 5, 'LOT20260505009', 68, '2026-01-01', '2026-06-18', NULL, 'active', 'BATCH_1735000109_2009', '2026-05-04 14:35:40', '2026-05-11 14:39:40'),
(10, 1, 5, 'LOT20260505010', 40, '2026-01-01', '2026-10-31', NULL, 'active', 'BATCH_1735000110_2010', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(11, 1, 6, 'LOT20260505011', 100, '2026-01-01', '2026-05-24', NULL, 'active', 'BATCH_1735000111_2011', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(12, 1, 6, 'LOT20260505012', 15, '2026-01-01', '2026-10-31', NULL, 'active', 'BATCH_1735000112_2012', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(13, 1, 7, 'LOT20260505013', 95, '2026-01-01', '2026-06-23', NULL, 'active', 'BATCH_1735000113_2013', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(14, 1, 7, 'LOT20260505014', 45, '2026-01-01', '2026-10-31', NULL, 'active', 'BATCH_1735000114_2014', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(15, 1, 8, 'LOT20260505015', 65, '2026-01-01', '2026-06-28', NULL, 'active', 'BATCH_1735000115_2015', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(16, 1, 8, 'LOT20260505016', 48, '2026-01-01', '2026-10-31', NULL, 'active', 'BATCH_1735000116_2016', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(17, 1, 9, 'LOT20260505017', 88, '2026-01-01', '2026-06-01', NULL, 'active', 'BATCH_1735000117_2017', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(18, 1, 9, 'LOT20260505018', 22, '2026-01-01', '2026-10-31', NULL, 'active', 'BATCH_1735000118_2018', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(19, 1, 10, 'LOT20260505019', 92, '2026-01-01', '2026-06-05', NULL, 'active', 'BATCH_1735000119_2019', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(20, 1, 10, 'LOT20260505020', 28, '2026-01-01', '2026-10-31', NULL, 'active', 'BATCH_1735000120_2020', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(21, 1, 11, 'LOT20260505021', 78, '2026-01-01', '2026-06-11', NULL, 'active', 'BATCH_1735000121_2021', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(22, 1, 11, 'LOT20260505022', 32, '2026-01-01', '2026-10-31', NULL, 'active', 'BATCH_1735000122_2022', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(23, 1, 12, 'LOT20260505023', 95, '2026-01-01', '2026-06-18', NULL, 'active', 'BATCH_1735000123_2023', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(24, 1, 12, 'LOT20260505024', 40, '2026-01-01', '2026-10-31', NULL, 'active', 'BATCH_1735000124_2024', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(25, 1, 13, 'LOT20260505025', 90, '2026-01-01', '2026-05-29', NULL, 'active', 'BATCH_1735000125_2025', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(26, 1, 13, 'LOT20260505026', 20, '2026-01-01', '2026-10-31', NULL, 'active', 'BATCH_1735000126_2026', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(27, 1, 14, 'LOT20260505027', 82, '2026-01-01', '2026-06-15', NULL, 'active', 'BATCH_1735000127_2027', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(28, 1, 14, 'LOT20260505028', 38, '2026-01-01', '2026-10-31', NULL, 'active', 'BATCH_1735000128_2028', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(29, 1, 15, 'LOT20260505029', 75, '2026-01-01', '2026-06-21', NULL, 'active', 'BATCH_1735000129_2029', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(30, 1, 15, 'LOT20260505030', 35, '2026-01-01', '2026-10-31', NULL, 'active', 'BATCH_1735000130_2030', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(31, 1, 16, 'LOT20260505031', 68, '2026-01-01', '2026-06-25', NULL, 'active', 'BATCH_1735000131_2031', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(32, 1, 16, 'LOT20260505032', 42, '2026-01-01', '2026-10-31', NULL, 'active', 'BATCH_1735000132_2032', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(33, 1, 17, 'LOT20260505033', 85, '2026-01-01', '2026-06-08', NULL, 'active', 'BATCH_1735000133_2033', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(34, 1, 17, 'LOT20260505034', 30, '2026-01-01', '2026-10-31', NULL, 'active', 'BATCH_1735000134_2034', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(35, 1, 18, 'LOT20260505035', 72, '2026-01-01', '2026-07-01', NULL, 'active', 'BATCH_1735000135_2035', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(36, 1, 18, 'LOT20260505036', 46, '2026-01-01', '2026-10-31', NULL, 'active', 'BATCH_1735000136_2036', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(37, 1, 19, 'LOT20260505037', 88, '2026-01-01', '2026-05-26', NULL, 'active', 'BATCH_1735000137_2037', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(38, 1, 19, 'LOT20260505038', 18, '2026-01-01', '2026-10-31', NULL, 'active', 'BATCH_1735000138_2038', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(39, 1, 20, 'LOT20260505039', 65, '2026-01-01', '2026-07-03', NULL, 'active', 'BATCH_1735000139_2039', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(40, 1, 20, 'LOT20260505040', 48, '2026-01-01', '2026-10-31', NULL, 'active', 'BATCH_1735000140_2040', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(41, 1, 21, 'LOT20260505041', 78, '2026-01-01', '2026-06-11', NULL, 'active', 'BATCH_1735000141_2041', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(42, 1, 21, 'LOT20260505042', 32, '2026-01-01', '2026-10-31', NULL, 'active', 'BATCH_1735000142_2042', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(43, 1, 22, 'LOT20260505043', 92, '2026-01-01', '2026-06-17', NULL, 'active', 'BATCH_1735000143_2043', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(44, 1, 22, 'LOT20260505044', 26, '2026-01-01', '2026-10-31', NULL, 'active', 'BATCH_1735000144_2044', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(45, 1, 23, 'LOT20260505045', 70, '2026-01-01', '2026-06-23', NULL, 'active', 'BATCH_1735000145_2045', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(46, 1, 23, 'LOT20260505046', 45, '2026-01-01', '2026-10-31', NULL, 'active', 'BATCH_1735000146_2046', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(47, 1, 24, 'LOT20260505047', 85, '2026-01-01', '2026-06-01', NULL, 'active', 'BATCH_1735000147_2047', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(48, 1, 24, 'LOT20260505048', 24, '2026-01-01', '2026-10-31', NULL, 'active', 'BATCH_1735000148_2048', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(49, 1, 25, 'LOT20260505049', 95, '2026-01-01', '2026-06-09', NULL, 'active', 'BATCH_1735000149_2049', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(50, 1, 25, 'LOT20260505050', 38, '2026-01-01', '2026-10-31', NULL, 'active', 'BATCH_1735000150_2050', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(51, 1, 26, 'LOT20260505051', 75, '2026-01-01', '2026-06-13', NULL, 'active', 'BATCH_1735000151_2051', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(52, 1, 26, 'LOT20260505052', 35, '2026-01-01', '2026-10-31', NULL, 'active', 'BATCH_1735000152_2052', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(53, 1, 27, 'LOT20260505053', 68, '2026-01-01', '2026-06-27', NULL, 'active', 'BATCH_1735000153_2053', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(54, 1, 27, 'LOT20260505054', 42, '2026-01-01', '2026-10-31', NULL, 'active', 'BATCH_1735000154_2054', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(55, 1, 28, 'LOT20260505055', 82, '2026-01-01', '2026-05-30', NULL, 'active', 'BATCH_1735000155_2055', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(56, 1, 28, 'LOT20260505056', 22, '2026-01-01', '2026-10-31', NULL, 'active', 'BATCH_1735000156_2056', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(57, 1, 29, 'LOT20260505057', 90, '2026-01-01', '2026-06-21', NULL, 'active', 'BATCH_1735000157_2057', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(58, 1, 29, 'LOT20260505058', 28, '2026-01-01', '2026-10-31', NULL, 'active', 'BATCH_1735000158_2058', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(59, 1, 30, 'LOT20260505059', 78, '2026-01-01', '2026-06-29', NULL, 'active', 'BATCH_1735000159_2059', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(60, 1, 30, 'LOT20260505060', 44, '2026-01-01', '2026-10-31', NULL, 'active', 'BATCH_1735000160_2060', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(61, 1, 31, 'EXP15_20260504_001', 100, '2026-01-01', '2026-05-19', NULL, 'active', 'BATCH_1777905905_9615', '2026-05-04 14:45:05', '2026-05-04 14:45:05'),
(62, 1, 32, 'EXP15_20260504_002', 95, '2026-01-01', '2026-05-19', NULL, 'active', 'BATCH_1777905906_4126', '2026-05-04 14:45:05', '2026-05-04 14:45:05'),
(63, 1, 33, 'EXP15_20260504_003', 79, '2026-01-01', '2026-05-19', NULL, 'active', 'BATCH_1777905907_8785', '2026-05-04 14:45:05', '2026-05-11 15:55:06'),
(64, 1, 34, 'EXP15_20260504_004', 92, '2026-01-01', '2026-05-19', NULL, 'active', 'BATCH_1777905908_3546', '2026-05-04 14:45:05', '2026-05-04 14:45:05'),
(65, 1, 35, 'EXP15_20260504_005', 78, '2026-01-01', '2026-05-19', NULL, 'active', 'BATCH_1777905909_8378', '2026-05-04 14:45:05', '2026-05-04 14:45:05'),
(66, 1, 36, 'EXP15_20260504_006', 85, '2026-01-01', '2026-05-19', NULL, 'active', 'BATCH_1777905910_3250', '2026-05-04 14:45:05', '2026-05-04 14:45:05'),
(67, 1, 37, 'EXP15_20260504_007', 90, '2026-01-01', '2026-05-19', NULL, 'active', 'BATCH_1777905911_8116', '2026-05-04 14:45:05', '2026-05-04 14:45:05'),
(68, 1, 38, 'EXP15_20260504_008', 82, '2026-01-01', '2026-05-19', NULL, 'active', 'BATCH_1777905912_2830', '2026-05-04 14:45:05', '2026-05-04 14:45:05'),
(69, 1, 39, 'EXP15_20260504_009', 75, '2026-01-01', '2026-05-19', NULL, 'active', 'BATCH_1777905913_6805', '2026-05-04 14:45:05', '2026-05-04 14:45:05'),
(70, 1, 40, 'EXP15_20260504_010', 88, '2026-01-01', '2026-05-19', NULL, 'active', 'BATCH_1777905914_6536', '2026-05-04 14:45:05', '2026-05-04 14:45:05'),
(71, 1, 41, 'EXP30_20260504_001', 95, '2026-01-01', '2026-06-03', NULL, 'active', 'BATCH_1777905915_2263', '2026-05-04 14:45:05', '2026-05-04 14:45:05'),
(72, 1, 42, 'EXP30_20260504_002', 100, '2026-01-01', '2026-06-03', NULL, 'active', 'BATCH_1777905916_8710', '2026-05-04 14:45:05', '2026-05-04 14:45:05'),
(73, 1, 43, 'EXP30_20260504_003', 85, '2026-01-01', '2026-06-03', NULL, 'active', 'BATCH_1777905917_8762', '2026-05-04 14:45:05', '2026-05-04 14:45:05'),
(74, 1, 44, 'EXP30_20260504_004', 92, '2026-01-01', '2026-06-03', NULL, 'active', 'BATCH_1777905918_7678', '2026-05-04 14:45:05', '2026-05-04 14:45:05'),
(75, 1, 45, 'EXP30_20260504_005', 78, '2026-01-01', '2026-06-03', NULL, 'active', 'BATCH_1777905919_2105', '2026-05-04 14:45:05', '2026-05-04 14:45:05'),
(76, 1, 46, 'EXP30_20260504_006', 88, '2026-01-01', '2026-06-03', NULL, 'active', 'BATCH_1777905920_4491', '2026-05-04 14:45:05', '2026-05-04 14:45:05'),
(77, 1, 47, 'EXP30_20260504_007', 95, '2026-01-01', '2026-06-03', NULL, 'active', 'BATCH_1777905921_6140', '2026-05-04 14:45:05', '2026-05-04 14:45:05'),
(78, 1, 48, 'EXP30_20260504_008', 82, '2026-01-01', '2026-06-03', NULL, 'active', 'BATCH_1777905922_7230', '2026-05-04 14:45:05', '2026-05-04 14:45:05'),
(79, 1, 49, 'EXP30_20260504_009', 90, '2026-01-01', '2026-06-03', NULL, 'active', 'BATCH_1777905923_7727', '2026-05-04 14:45:05', '2026-05-04 14:45:05'),
(80, 1, 50, 'EXP30_20260504_010', 75, '2026-01-01', '2026-06-03', NULL, 'active', 'BATCH_1777905924_6948', '2026-05-04 14:45:05', '2026-05-04 14:45:05'),
(81, 1, 31, 'EXP45_20260504_001', 88, '2026-01-01', '2026-06-18', NULL, 'active', 'BATCH_1777905925_1558', '2026-05-04 14:45:05', '2026-05-04 14:45:05'),
(82, 1, 32, 'EXP45_20260504_002', 92, '2026-01-01', '2026-06-18', NULL, 'active', 'BATCH_1777905926_3949', '2026-05-04 14:45:05', '2026-05-04 14:45:05'),
(83, 1, 33, 'EXP45_20260504_003', 78, '2026-01-01', '2026-06-18', NULL, 'active', 'BATCH_1777905927_5071', '2026-05-04 14:45:05', '2026-05-04 14:45:05'),
(84, 1, 34, 'EXP45_20260504_004', 85, '2026-01-01', '2026-06-18', NULL, 'active', 'BATCH_1777905928_3507', '2026-05-04 14:45:05', '2026-05-04 14:45:05'),
(85, 1, 35, 'EXP45_20260504_005', 95, '2026-01-01', '2026-06-18', NULL, 'active', 'BATCH_1777905929_1323', '2026-05-04 14:45:05', '2026-05-04 14:45:05'),
(86, 1, 36, 'EXP45_20260504_006', 82, '2026-01-01', '2026-06-18', NULL, 'active', 'BATCH_1777905930_4095', '2026-05-04 14:45:05', '2026-05-04 14:45:05'),
(87, 1, 37, 'EXP45_20260504_007', 90, '2026-01-01', '2026-06-18', NULL, 'active', 'BATCH_1777905931_6505', '2026-05-04 14:45:05', '2026-05-04 14:45:05'),
(88, 1, 38, 'EXP45_20260504_008', 75, '2026-01-01', '2026-06-18', NULL, 'active', 'BATCH_1777905932_1243', '2026-05-04 14:45:05', '2026-05-04 14:45:05'),
(89, 1, 39, 'EXP45_20260504_009', 88, '2026-01-01', '2026-06-18', NULL, 'active', 'BATCH_1777905933_3700', '2026-05-04 14:45:05', '2026-05-04 14:45:05'),
(90, 1, 40, 'EXP45_20260504_010', 92, '2026-01-01', '2026-06-18', NULL, 'active', 'BATCH_1777905934_4770', '2026-05-04 14:45:05', '2026-05-04 14:45:05'),
(91, 1, 41, 'LOW_20260504_001', 15, '2026-01-01', '2026-10-31', NULL, 'active', 'BATCH_1777905917_5164', '2026-05-04 14:45:17', '2026-05-04 14:45:17'),
(92, 1, 42, 'LOW_20260504_002', 20, '2026-01-01', '2026-10-31', NULL, 'active', 'BATCH_1777905918_5285', '2026-05-04 14:45:17', '2026-05-04 14:45:17'),
(93, 1, 43, 'LOW_20260504_003', 25, '2026-01-01', '2026-10-31', NULL, 'active', 'BATCH_1777905919_9932', '2026-05-04 14:45:17', '2026-05-04 14:45:17'),
(94, 1, 44, 'LOW_20260504_004', 18, '2026-01-01', '2026-10-31', NULL, 'active', 'BATCH_1777905920_5807', '2026-05-04 14:45:17', '2026-05-04 14:45:17'),
(95, 1, 45, 'LOW_20260504_005', 22, '2026-01-01', '2026-10-31', NULL, 'active', 'BATCH_1777905921_7241', '2026-05-04 14:45:17', '2026-05-04 14:45:17'),
(96, 1, 46, 'LOW_20260504_006', 30, '2026-01-01', '2026-10-31', NULL, 'active', 'BATCH_1777905922_8784', '2026-05-04 14:45:17', '2026-05-04 14:45:17'),
(97, 1, 47, 'LOW_20260504_007', 28, '2026-01-01', '2026-10-31', NULL, 'active', 'BATCH_1777905923_3199', '2026-05-04 14:45:17', '2026-05-04 14:45:17'),
(98, 1, 48, 'LOW_20260504_008', 35, '2026-01-01', '2026-10-31', NULL, 'active', 'BATCH_1777905924_6640', '2026-05-04 14:45:17', '2026-05-04 14:45:17'),
(99, 1, 49, 'LOW_20260504_009', 32, '2026-01-01', '2026-10-31', NULL, 'active', 'BATCH_1777905925_4606', '2026-05-04 14:45:17', '2026-05-04 14:45:17'),
(100, 1, 50, 'LOW_20260504_010', 38, '2026-01-01', '2026-10-31', NULL, 'active', 'BATCH_1777905926_2108', '2026-05-04 14:45:17', '2026-05-04 14:45:17'),
(101, 1, 31, 'LOW_20260504_011', 42, '2026-01-01', '2026-10-31', NULL, 'active', 'BATCH_1777905927_4723', '2026-05-04 14:45:17', '2026-05-04 14:45:17'),
(102, 1, 32, 'LOW_20260504_012', 45, '2026-01-01', '2026-10-31', NULL, 'active', 'BATCH_1777905928_7292', '2026-05-04 14:45:17', '2026-05-04 14:45:17'),
(103, 1, 33, 'LOW_20260504_013', 48, '2026-01-01', '2026-10-31', NULL, 'active', 'BATCH_1777905929_3290', '2026-05-04 14:45:17', '2026-05-04 14:45:17'),
(104, 1, 34, 'LOW_20260504_014', 40, '2026-01-01', '2026-10-31', NULL, 'active', 'BATCH_1777905930_2575', '2026-05-04 14:45:17', '2026-05-04 14:45:17'),
(105, 1, 35, 'LOW_20260504_015', 38, '2026-01-01', '2026-10-31', NULL, 'active', 'BATCH_1777905931_2008', '2026-05-04 14:45:17', '2026-05-04 14:45:17'),
(106, 1, 36, 'LOW_20260504_016', 35, '2026-01-01', '2026-10-31', NULL, 'active', 'BATCH_1777905932_1314', '2026-05-04 14:45:17', '2026-05-04 14:45:17'),
(107, 1, 37, 'LOW_20260504_017', 32, '2026-01-01', '2026-10-31', NULL, 'active', 'BATCH_1777905933_8546', '2026-05-04 14:45:17', '2026-05-04 14:45:17'),
(108, 1, 38, 'LOW_20260504_018', 28, '2026-01-01', '2026-10-31', NULL, 'active', 'BATCH_1777905934_1789', '2026-05-04 14:45:17', '2026-05-04 14:45:17'),
(109, 1, 39, 'LOW_20260504_019', 25, '2026-01-01', '2026-10-31', NULL, 'active', 'BATCH_1777905935_9307', '2026-05-04 14:45:17', '2026-05-04 14:45:17'),
(110, 1, 40, 'LOW_20260504_020', 22, '2026-01-01', '2026-10-31', NULL, 'active', 'BATCH_1777905936_4170', '2026-05-04 14:45:17', '2026-05-04 14:45:17'),
(111, 1, 1, 'EXPIRED_20260504_001', 50, '2025-01-01', '2026-04-24', NULL, 'expired', 'BATCH_1777905974_3674', '2026-05-04 14:46:14', '2026-05-04 14:46:14'),
(112, 1, 2, 'EXPIRED_20260504_002', 45, '2025-01-01', '2026-04-19', NULL, 'expired', 'BATCH_1777905975_3294', '2026-05-04 14:46:14', '2026-05-04 14:46:14'),
(113, 1, 3, 'EXPIRED_20260504_003', 60, '2025-01-01', '2026-04-14', NULL, 'expired', 'BATCH_1777905976_4448', '2026-05-04 14:46:14', '2026-05-04 14:46:14'),
(114, 1, 4, 'EXPIRED_20260504_004', 55, '2025-01-01', '2026-04-09', NULL, 'expired', 'BATCH_1777905977_2361', '2026-05-04 14:46:14', '2026-05-04 14:46:14'),
(115, 1, 5, 'EXPIRED_20260504_005', 48, '2025-01-01', '2026-04-04', NULL, 'expired', 'BATCH_1777905978_6460', '2026-05-04 14:46:14', '2026-05-04 14:46:14'),
(116, 1, 6, 'EXPIRED_20260504_006', 52, '2025-01-01', '2026-03-30', NULL, 'expired', 'BATCH_1777905979_6219', '2026-05-04 14:46:14', '2026-05-04 14:46:14'),
(117, 1, 7, 'EXPIRED_20260504_007', 58, '2025-01-01', '2026-03-25', NULL, 'expired', 'BATCH_1777905980_1717', '2026-05-04 14:46:14', '2026-05-04 14:46:14'),
(118, 1, 8, 'EXPIRED_20260504_008', 42, '2025-01-01', '2026-03-20', NULL, 'expired', 'BATCH_1777905981_6925', '2026-05-04 14:46:14', '2026-05-04 14:46:14'),
(119, 1, 9, 'EXPIRED_20260504_009', 65, '2025-01-01', '2026-03-15', NULL, 'expired', 'BATCH_1777905982_1477', '2026-05-04 14:46:14', '2026-05-04 14:46:14'),
(120, 1, 10, 'EXPIRED_20260504_010', 38, '2025-01-01', '2026-03-05', NULL, 'expired', 'BATCH_1777905983_3607', '2026-05-04 14:46:14', '2026-05-04 14:46:14'),
(121, 1, 2, '', 11, '2026-05-11', '2026-05-20', 6, 'active', 'BATCH_1778499873_3836', '2026-05-11 11:44:33', '2026-05-11 14:13:55');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `pharmacy_id` int(11) NOT NULL,
  `category_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `pharmacy_id`, `category_name`, `description`, `created_at`) VALUES
(1, 1, 'Thuốc kháng sinh', 'Các loại thuốc kháng sinh', '2026-05-04 14:35:40'),
(2, 1, 'Thuốc giảm đau', 'Thuốc giảm đau, hạ sốt', '2026-05-04 14:35:40'),
(3, 1, 'Thuốc tiêu hóa', 'Thuốc hỗ trợ tiêu hóa', '2026-05-04 14:35:40'),
(4, 1, 'Vitamin & Khoáng chất', 'Thực phẩm chức năng', '2026-05-04 14:35:40');

-- --------------------------------------------------------

--
-- Table structure for table `invoices`
--

CREATE TABLE `invoices` (
  `invoice_id` int(11) NOT NULL,
  `pharmacy_id` int(11) NOT NULL,
  `invoice_number` varchar(50) NOT NULL,
  `user_id` int(11) NOT NULL,
  `customer_name` varchar(255) DEFAULT NULL,
  `customer_phone` varchar(20) DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `discount` decimal(10,2) DEFAULT 0.00,
  `final_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `payment_method` enum('cash','card','transfer','bank_transfer') DEFAULT 'cash',
  `payment_status` varchar(20) DEFAULT 'pending',
  `payment_time` datetime DEFAULT NULL,
  `amount_paid` decimal(10,2) DEFAULT 0.00,
  `status` enum('pending','completed','cancelled') DEFAULT 'pending',
  `qr_code` varchar(100) DEFAULT NULL,
  `payos_order_code` bigint(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `invoices`
--

INSERT INTO `invoices` (`invoice_id`, `pharmacy_id`, `invoice_number`, `user_id`, `customer_name`, `customer_phone`, `total_amount`, `discount`, `final_amount`, `payment_method`, `payment_status`, `payment_time`, `amount_paid`, `status`, `qr_code`, `payos_order_code`, `created_at`) VALUES
(3, 1, 'INV20260511152320679', 1, NULL, NULL, 12500.00, 0.00, 12500.00, 'cash', 'pending', NULL, 20000.00, 'pending', 'INV_1778487800_7530', NULL, '2026-05-11 08:23:20'),
(4, 1, 'INV20260511170925745', 1, NULL, NULL, 12000.00, 0.00, 12000.00, 'bank_transfer', 'pending', NULL, 12000.00, 'pending', 'INV_1778494165_2172', NULL, '2026-05-11 10:09:25'),
(5, 1, 'INV20260511171445879', 1, NULL, NULL, 2500.00, 0.00, 2500.00, 'cash', 'pending', NULL, 20000.00, 'pending', 'INV_1778494485_8641', NULL, '2026-05-11 10:14:45'),
(6, 1, 'INV20260511175324248', 1, NULL, NULL, 2000.00, 0.00, 2000.00, 'bank_transfer', 'completed', '2026-05-11 18:39:28', 2000.00, 'pending', 'INV_1778496804_9736', NULL, '2026-05-11 10:53:24'),
(7, 1, 'INV20260511180459485', 2, NULL, NULL, 3500.00, 0.00, 3500.00, NULL, 'pending', NULL, 0.00, 'pending', 'INV_1778497499_2861', NULL, '2026-05-11 11:04:59'),
(8, 1, 'INV20260511181043224', 3, NULL, NULL, 2500.00, 0.00, 2500.00, 'cash', 'pending', NULL, 10000.00, 'pending', 'INV_1778497843_4566', NULL, '2026-05-11 11:10:43'),
(9, 1, 'INV20260511183656637', 3, NULL, NULL, 3500.00, 0.00, 3500.00, 'bank_transfer', 'completed', '2026-05-11 18:39:09', 3500.00, 'pending', 'INV_1778499416_7206', NULL, '2026-05-11 11:36:56'),
(10, 1, 'INV20260511183952763', 1, NULL, NULL, 2000.00, 0.00, 2000.00, 'bank_transfer', 'completed', '2026-05-11 18:40:01', 2000.00, 'pending', 'INV_1778499592_1023', NULL, '2026-05-11 11:39:52'),
(12, 1, 'INV20260511213940943', 1, NULL, NULL, 11000.00, 0.00, 11000.00, 'cash', 'pending', NULL, 40000.00, 'pending', 'INV_1778510380_2563', NULL, '2026-05-11 14:39:40'),
(13, 1, 'INV20260511214126720', 1, NULL, NULL, 18000.00, 0.00, 18000.00, 'bank_transfer', 'completed', '2026-05-11 22:32:58', 18000.00, 'pending', 'INV_1778510486_5428', NULL, '2026-05-11 14:41:26'),
(15, 1, 'INV20260511225506896', 1, NULL, NULL, 468000.00, 0.00, 468000.00, 'bank_transfer', 'completed', '2026-05-11 22:55:45', 468000.00, 'pending', 'INV_1778514906_4542', NULL, '2026-05-11 15:55:06');

-- --------------------------------------------------------

--
-- Table structure for table `invoice_details`
--

CREATE TABLE `invoice_details` (
  `detail_id` int(11) NOT NULL,
  `invoice_id` int(11) NOT NULL,
  `medicine_id` int(11) NOT NULL,
  `batch_id` int(11) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `invoice_details`
--

INSERT INTO `invoice_details` (`detail_id`, `invoice_id`, `medicine_id`, `batch_id`, `quantity`, `unit_price`, `subtotal`, `created_at`) VALUES
(2, 3, 1, 1, 5, 2500.00, 12500.00, '2026-05-11 08:23:20'),
(3, 4, 3, 5, 6, 2000.00, 12000.00, '2026-05-11 10:09:25'),
(4, 5, 1, 1, 1, 2500.00, 2500.00, '2026-05-11 10:14:45'),
(5, 6, 3, 5, 1, 2000.00, 2000.00, '2026-05-11 10:53:24'),
(6, 7, 2, 3, 1, 3500.00, 3500.00, '2026-05-11 11:04:59'),
(7, 8, 1, 1, 1, 2500.00, 2500.00, '2026-05-11 11:10:43'),
(8, 9, 2, 3, 1, 3500.00, 3500.00, '2026-05-11 11:36:56'),
(9, 10, 3, 5, 1, 2000.00, 2000.00, '2026-05-11 11:39:52'),
(12, 12, 5, 9, 2, 5500.00, 11000.00, '2026-05-11 14:39:40'),
(13, 13, 1, 1, 6, 3000.00, 18000.00, '2026-05-11 14:41:26'),
(15, 15, 33, 63, 9, 52000.00, 468000.00, '2026-05-11 15:55:06');

-- --------------------------------------------------------

--
-- Table structure for table `medicines`
--

CREATE TABLE `medicines` (
  `medicine_id` int(11) NOT NULL,
  `pharmacy_id` int(11) NOT NULL,
  `medicine_name` varchar(255) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `unit_id` int(11) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `description` text DEFAULT NULL,
  `qr_code` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `medicines`
--

INSERT INTO `medicines` (`medicine_id`, `pharmacy_id`, `medicine_name`, `category_id`, `unit_id`, `price`, `description`, `qr_code`, `created_at`, `updated_at`) VALUES
(1, 1, 'Paracetamol 500mg', 2, 1, 3000.00, '', 'MED_1735000001_1001', '2026-05-04 14:35:40', '2026-05-11 11:47:22'),
(2, 1, 'Ibuprofen 400mg', 2, 1, 3500.00, NULL, 'MED_1735000002_1002', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(3, 1, 'Aspirin 100mg', 2, 1, 2000.00, NULL, 'MED_1735000003_1003', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(4, 1, 'Diclofenac 50mg', 2, 1, 4500.00, NULL, 'MED_1735000004_1004', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(5, 1, 'Meloxicam 7.5mg', 2, 1, 5500.00, NULL, 'MED_1735000005_1005', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(6, 1, 'Amoxicillin 500mg', 1, 1, 3500.00, NULL, 'MED_1735000006_1006', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(7, 1, 'Cefixime 200mg', 1, 1, 8500.00, NULL, 'MED_1735000007_1007', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(8, 1, 'Azithromycin 250mg', 1, 1, 12000.00, NULL, 'MED_1735000008_1008', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(9, 1, 'Ciprofloxacin 500mg', 1, 1, 6500.00, NULL, 'MED_1735000009_1009', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(10, 1, 'Cephalexin 500mg', 1, 1, 5500.00, NULL, 'MED_1735000010_1010', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(11, 1, 'Metronidazole 250mg', 1, 1, 2500.00, NULL, 'MED_1735000011_1011', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(12, 1, 'Omeprazole 20mg', 3, 1, 4500.00, NULL, 'MED_1735000012_1012', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(13, 1, 'Buscopan 10mg', 3, 1, 3500.00, NULL, 'MED_1735000013_1013', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(14, 1, 'Motilium 10mg', 3, 1, 5500.00, NULL, 'MED_1735000014_1014', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(15, 1, 'Smecta', 3, 1, 3000.00, NULL, 'MED_1735000015_1015', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(16, 1, 'Esomeprazole 40mg', 3, 1, 8500.00, NULL, 'MED_1735000016_1016', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(17, 1, 'Vitamin C 1000mg', 4, 1, 2500.00, NULL, 'MED_1735000017_1017', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(18, 1, 'Vitamin B Complex', 4, 1, 4500.00, NULL, 'MED_1735000018_1018', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(19, 1, 'Calcium + D3', 4, 1, 6500.00, NULL, 'MED_1735000019_1019', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(20, 1, 'Omega 3 Fish Oil', 4, 1, 15000.00, NULL, 'MED_1735000020_1020', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(21, 1, 'Multivitamin', 4, 1, 8500.00, NULL, 'MED_1735000021_1021', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(22, 1, 'Zinc 50mg', 4, 1, 3500.00, NULL, 'MED_1735000022_1022', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(23, 1, 'Cetirizine 10mg', 2, 1, 3000.00, NULL, 'MED_1735000023_1023', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(24, 1, 'Loratadine 10mg', 2, 1, 3500.00, NULL, 'MED_1735000024_1024', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(25, 1, 'Chlorpheniramine 4mg', 2, 1, 2500.00, NULL, 'MED_1735000025_1025', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(26, 1, 'Strepsils Honey Lemon', 2, 3, 45000.00, NULL, 'MED_1735000026_1026', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(27, 1, 'Xịt mũi Otrivin', 2, 4, 42000.00, NULL, 'MED_1735000027_1027', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(28, 1, 'Thuốc nhỏ mắt Refresh', 2, 4, 35000.00, NULL, 'MED_1735000028_1028', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(29, 1, 'Dầu gió Siang Pure', 2, 4, 28000.00, NULL, 'MED_1735000029_1029', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(30, 1, 'Cao dán Salonpas', 2, 3, 32000.00, NULL, 'MED_1735000030_1030', '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(31, 1, 'Tobramycin Eye Drops', 2, 4, 48000.00, NULL, 'MED_1777905865_1326', '2026-05-04 14:44:25', '2026-05-04 14:44:25'),
(32, 1, 'Chloramphenicol Eye Drops', 2, 4, 35000.00, NULL, 'MED_1777905866_1249', '2026-05-04 14:44:25', '2026-05-04 14:44:25'),
(33, 1, 'Timolol Eye Drops', 2, 4, 52000.00, NULL, 'MED_1777905867_1267', '2026-05-04 14:44:25', '2026-05-04 14:44:25'),
(34, 1, 'Latanoprost Eye Drops', 2, 4, 85000.00, NULL, 'MED_1777905868_1586', '2026-05-04 14:44:25', '2026-05-04 14:44:25'),
(35, 1, 'Ofloxacin Ear Drops', 2, 4, 38000.00, NULL, 'MED_1777905869_3133', '2026-05-04 14:44:25', '2026-05-04 14:44:25'),
(36, 1, 'Ciprofloxacin Ear Drops', 2, 4, 42000.00, NULL, 'MED_1777905870_9905', '2026-05-04 14:44:25', '2026-05-04 14:44:25'),
(37, 1, 'Sodium Chloride Nasal Spray', 2, 4, 28000.00, NULL, 'MED_1777905871_3129', '2026-05-04 14:44:25', '2026-05-04 14:44:25'),
(38, 1, 'Xylometazoline Nasal Spray', 2, 4, 35000.00, NULL, 'MED_1777905872_2931', '2026-05-04 14:44:25', '2026-05-04 14:44:25'),
(39, 1, 'Fluticasone Nasal Spray', 2, 4, 125000.00, NULL, 'MED_1777905873_4267', '2026-05-04 14:44:25', '2026-05-04 14:44:25'),
(40, 1, 'Mometasone Nasal Spray', 2, 4, 145000.00, NULL, 'MED_1777905874_2542', '2026-05-04 14:44:25', '2026-05-04 14:44:25'),
(41, 1, 'Ranitidine 150mg', 3, 1, 3500.00, NULL, 'MED_1777905875_7911', '2026-05-04 14:44:25', '2026-05-04 14:44:25'),
(42, 1, 'Famotidine 20mg', 3, 1, 4500.00, NULL, 'MED_1777905876_3928', '2026-05-04 14:44:25', '2026-05-04 14:44:25'),
(43, 1, 'Lansoprazole 30mg', 3, 1, 6500.00, NULL, 'MED_1777905877_3907', '2026-05-04 14:44:25', '2026-05-04 14:44:25'),
(44, 1, 'Pantoprazole 40mg', 3, 1, 7500.00, NULL, 'MED_1777905878_6753', '2026-05-04 14:44:25', '2026-05-04 14:44:25'),
(45, 1, 'Domperidone 10mg', 3, 1, 3500.00, NULL, 'MED_1777905879_3045', '2026-05-04 14:44:25', '2026-05-04 14:44:25'),
(46, 1, 'Metoclopramide 10mg', 3, 1, 2500.00, NULL, 'MED_1777905880_2964', '2026-05-04 14:44:25', '2026-05-04 14:44:25'),
(47, 1, 'Loperamide 2mg', 3, 1, 3500.00, NULL, 'MED_1777905881_4686', '2026-05-04 14:44:25', '2026-05-04 14:44:25'),
(48, 1, 'Mebeverine 135mg', 3, 1, 5500.00, NULL, 'MED_1777905882_4539', '2026-05-04 14:44:25', '2026-05-04 14:44:25'),
(49, 1, 'Lactulose Syrup', 3, 4, 45000.00, NULL, 'MED_1777905883_7638', '2026-05-04 14:44:25', '2026-05-04 14:44:25'),
(50, 1, 'Bisacodyl 5mg', 3, 1, 2500.00, NULL, 'MED_1777905884_5574', '2026-05-04 14:44:25', '2026-05-04 14:44:25'),
(51, 1, 'Metformin 500mg', 1, 1, 3000.00, NULL, 'MED_1777905895_1202', '2026-05-04 14:44:55', '2026-05-04 14:44:55'),
(52, 1, 'Glibenclamide 5mg', 1, 1, 4500.00, NULL, 'MED_1777905896_4500', '2026-05-04 14:44:55', '2026-05-04 14:44:55'),
(53, 1, 'Atorvastatin 10mg', 1, 1, 8500.00, NULL, 'MED_1777905897_8895', '2026-05-04 14:44:55', '2026-05-04 14:44:55'),
(54, 1, 'Amlodipine 5mg', 1, 1, 5500.00, NULL, 'MED_1777905898_2974', '2026-05-04 14:44:55', '2026-05-04 14:44:55'),
(55, 1, 'Losartan 50mg', 1, 1, 7500.00, NULL, 'MED_1777905899_5188', '2026-05-04 14:44:55', '2026-05-04 14:44:55'),
(56, 1, 'Bisoprolol 5mg', 1, 1, 6500.00, NULL, 'MED_1777905900_7016', '2026-05-04 14:44:55', '2026-05-04 14:44:55'),
(57, 1, 'Furosemide 40mg', 1, 1, 2500.00, NULL, 'MED_1777905901_9518', '2026-05-04 14:44:55', '2026-05-04 14:44:55'),
(58, 1, 'Spironolactone 25mg', 1, 1, 4500.00, NULL, 'MED_1777905902_7541', '2026-05-04 14:44:55', '2026-05-04 14:44:55'),
(59, 1, 'Digoxin 0.25mg', 1, 1, 3500.00, NULL, 'MED_1777905903_8152', '2026-05-04 14:44:55', '2026-05-04 14:44:55'),
(60, 1, 'Warfarin 5mg', 1, 1, 5500.00, NULL, 'MED_1777905904_8136', '2026-05-04 14:44:55', '2026-05-04 14:44:55'),
(61, 1, 'Clopidogrel 75mg', 1, 1, 12000.00, NULL, 'MED_1777905905_6225', '2026-05-04 14:44:55', '2026-05-04 14:44:55'),
(62, 1, 'Salbutamol Inhaler', 2, 4, 45000.00, NULL, 'MED_1777905906_5718', '2026-05-04 14:44:55', '2026-05-04 14:44:55'),
(63, 1, 'Prednisolone 5mg', 2, 1, 3500.00, NULL, 'MED_1777905907_8914', '2026-05-04 14:44:55', '2026-05-04 14:44:55'),
(64, 1, 'Dexamethasone 0.5mg', 2, 1, 2500.00, NULL, 'MED_1777905908_8416', '2026-05-04 14:44:55', '2026-05-04 14:44:55'),
(65, 1, 'Hydrocortisone Cream', 2, 5, 25000.00, NULL, 'MED_1777905909_5339', '2026-05-04 14:44:55', '2026-05-04 14:44:55'),
(66, 1, 'Betamethasone Cream', 2, 5, 35000.00, NULL, 'MED_1777905910_9447', '2026-05-04 14:44:55', '2026-05-04 14:44:55'),
(67, 1, 'Clotrimazole Cream', 2, 5, 28000.00, NULL, 'MED_1777905911_3218', '2026-05-04 14:44:55', '2026-05-04 14:44:55'),
(68, 1, 'Miconazole Cream', 2, 5, 32000.00, NULL, 'MED_1777905912_4752', '2026-05-04 14:44:55', '2026-05-04 14:44:55'),
(69, 1, 'Acyclovir Cream', 2, 5, 38000.00, NULL, 'MED_1777905913_4103', '2026-05-04 14:44:55', '2026-05-04 14:44:55'),
(70, 1, 'Gentamicin Eye Drops', 2, 4, 42000.00, NULL, 'MED_1777905914_5263', '2026-05-04 14:44:55', '2026-05-04 14:44:55'),
(72, 1, 'penicilin', 2, 4, 120000.00, 'đau', 'MED_1778509930_9074', '2026-05-11 14:32:10', '2026-05-11 14:32:10');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `notification_id` int(11) NOT NULL,
  `pharmacy_id` int(11) NOT NULL,
  `type` enum('low_stock','expiry_warning','info') NOT NULL,
  `message` text NOT NULL,
  `reference_id` int(11) DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`notification_id`, `pharmacy_id`, `type`, `message`, `reference_id`, `is_read`, `created_at`) VALUES
(1, 1, 'expiry_warning', 'Lô thuốc Paracetamol 500mg (LOT20260505001) sắp hết hạn vào 03/06/2026', 1, 1, '2026-05-04 14:46:24'),
(2, 1, 'expiry_warning', 'Lô thuốc Ibuprofen 400mg (LOT20260505003) sắp hết hạn vào 29/05/2026', 3, 1, '2026-05-04 14:46:24'),
(3, 1, 'expiry_warning', 'Lô thuốc Aspirin 100mg (LOT20260505005) sắp hết hạn vào 08/06/2026', 5, 1, '2026-05-04 14:46:24'),
(4, 1, 'expiry_warning', 'Lô thuốc Diclofenac 50mg (LOT20260505007) sắp hết hạn vào 13/06/2026', 7, 1, '2026-05-04 14:46:24'),
(5, 1, 'expiry_warning', 'Lô thuốc Meloxicam 7.5mg (LOT20260505009) sắp hết hạn vào 18/06/2026', 9, 1, '2026-05-04 14:46:24'),
(6, 1, 'expiry_warning', 'Lô thuốc Amoxicillin 500mg (LOT20260505011) sắp hết hạn vào 24/05/2026', 11, 1, '2026-05-04 14:46:24'),
(7, 1, 'expiry_warning', 'Lô thuốc Cefixime 200mg (LOT20260505013) sắp hết hạn vào 23/06/2026', 13, 1, '2026-05-04 14:46:24'),
(8, 1, 'expiry_warning', 'Lô thuốc Azithromycin 250mg (LOT20260505015) sắp hết hạn vào 28/06/2026', 15, 1, '2026-05-04 14:46:24'),
(9, 1, 'expiry_warning', 'Lô thuốc Ciprofloxacin 500mg (LOT20260505017) sắp hết hạn vào 01/06/2026', 17, 1, '2026-05-04 14:46:24'),
(10, 1, 'expiry_warning', 'Lô thuốc Cephalexin 500mg (LOT20260505019) sắp hết hạn vào 05/06/2026', 19, 1, '2026-05-04 14:46:24'),
(11, 1, 'expiry_warning', 'Lô thuốc Metronidazole 250mg (LOT20260505021) sắp hết hạn vào 11/06/2026', 21, 1, '2026-05-04 14:46:24'),
(12, 1, 'expiry_warning', 'Lô thuốc Omeprazole 20mg (LOT20260505023) sắp hết hạn vào 18/06/2026', 23, 1, '2026-05-04 14:46:24'),
(13, 1, 'expiry_warning', 'Lô thuốc Buscopan 10mg (LOT20260505025) sắp hết hạn vào 29/05/2026', 25, 1, '2026-05-04 14:46:24'),
(14, 1, 'expiry_warning', 'Lô thuốc Motilium 10mg (LOT20260505027) sắp hết hạn vào 15/06/2026', 27, 1, '2026-05-04 14:46:24'),
(15, 1, 'expiry_warning', 'Lô thuốc Smecta (LOT20260505029) sắp hết hạn vào 21/06/2026', 29, 1, '2026-05-04 14:46:24'),
(16, 1, 'expiry_warning', 'Lô thuốc Esomeprazole 40mg (LOT20260505031) sắp hết hạn vào 25/06/2026', 31, 1, '2026-05-04 14:46:24'),
(17, 1, 'expiry_warning', 'Lô thuốc Vitamin C 1000mg (LOT20260505033) sắp hết hạn vào 08/06/2026', 33, 1, '2026-05-04 14:46:24'),
(18, 1, 'expiry_warning', 'Lô thuốc Vitamin B Complex (LOT20260505035) sắp hết hạn vào 01/07/2026', 35, 1, '2026-05-04 14:46:24'),
(19, 1, 'expiry_warning', 'Lô thuốc Calcium + D3 (LOT20260505037) sắp hết hạn vào 26/05/2026', 37, 1, '2026-05-04 14:46:24'),
(20, 1, 'expiry_warning', 'Lô thuốc Omega 3 Fish Oil (LOT20260505039) sắp hết hạn vào 03/07/2026', 39, 1, '2026-05-04 14:46:24'),
(21, 1, 'expiry_warning', 'Lô thuốc Multivitamin (LOT20260505041) sắp hết hạn vào 11/06/2026', 41, 1, '2026-05-04 14:46:24'),
(22, 1, 'expiry_warning', 'Lô thuốc Zinc 50mg (LOT20260505043) sắp hết hạn vào 17/06/2026', 43, 1, '2026-05-04 14:46:24'),
(23, 1, 'expiry_warning', 'Lô thuốc Cetirizine 10mg (LOT20260505045) sắp hết hạn vào 23/06/2026', 45, 1, '2026-05-04 14:46:24'),
(24, 1, 'expiry_warning', 'Lô thuốc Loratadine 10mg (LOT20260505047) sắp hết hạn vào 01/06/2026', 47, 1, '2026-05-04 14:46:24'),
(25, 1, 'expiry_warning', 'Lô thuốc Chlorpheniramine 4mg (LOT20260505049) sắp hết hạn vào 09/06/2026', 49, 1, '2026-05-04 14:46:24'),
(26, 1, 'expiry_warning', 'Lô thuốc Strepsils Honey Lemon (LOT20260505051) sắp hết hạn vào 13/06/2026', 51, 1, '2026-05-04 14:46:24'),
(27, 1, 'expiry_warning', 'Lô thuốc Xịt mũi Otrivin (LOT20260505053) sắp hết hạn vào 27/06/2026', 53, 1, '2026-05-04 14:46:24'),
(28, 1, 'expiry_warning', 'Lô thuốc Thuốc nhỏ mắt Refresh (LOT20260505055) sắp hết hạn vào 30/05/2026', 55, 1, '2026-05-04 14:46:24'),
(29, 1, 'expiry_warning', 'Lô thuốc Dầu gió Siang Pure (LOT20260505057) sắp hết hạn vào 21/06/2026', 57, 1, '2026-05-04 14:46:24'),
(30, 1, 'expiry_warning', 'Lô thuốc Cao dán Salonpas (LOT20260505059) sắp hết hạn vào 29/06/2026', 59, 1, '2026-05-04 14:46:24'),
(32, 1, 'low_stock', 'Thuốc Metformin 500mg sắp hết hàng (còn 0 Viên)', 51, 1, '2026-05-04 15:31:08'),
(33, 1, 'low_stock', 'Thuốc Glibenclamide 5mg sắp hết hàng (còn 0 Viên)', 52, 1, '2026-05-04 15:31:08'),
(34, 1, 'low_stock', 'Thuốc Atorvastatin 10mg sắp hết hàng (còn 0 Viên)', 53, 1, '2026-05-04 15:31:08'),
(35, 1, 'low_stock', 'Thuốc Amlodipine 5mg sắp hết hàng (còn 0 Viên)', 54, 1, '2026-05-04 15:31:08'),
(36, 1, 'low_stock', 'Thuốc Losartan 50mg sắp hết hàng (còn 0 Viên)', 55, 1, '2026-05-04 15:31:08'),
(37, 1, 'low_stock', 'Thuốc Bisoprolol 5mg sắp hết hàng (còn 0 Viên)', 56, 1, '2026-05-04 15:31:08'),
(38, 1, 'low_stock', 'Thuốc Furosemide 40mg sắp hết hàng (còn 0 Viên)', 57, 1, '2026-05-04 15:31:08'),
(39, 1, 'low_stock', 'Thuốc Spironolactone 25mg sắp hết hàng (còn 0 Viên)', 58, 1, '2026-05-04 15:31:08'),
(40, 1, 'low_stock', 'Thuốc Digoxin 0.25mg sắp hết hàng (còn 0 Viên)', 59, 1, '2026-05-04 15:31:08'),
(41, 1, 'low_stock', 'Thuốc Warfarin 5mg sắp hết hàng (còn 0 Viên)', 60, 1, '2026-05-04 15:31:08'),
(42, 1, 'low_stock', 'Thuốc Clopidogrel 75mg sắp hết hàng (còn 0 Viên)', 61, 1, '2026-05-04 15:31:08'),
(43, 1, 'low_stock', 'Thuốc Salbutamol Inhaler sắp hết hàng (còn 0 Chai)', 62, 1, '2026-05-04 15:31:08'),
(44, 1, 'low_stock', 'Thuốc Prednisolone 5mg sắp hết hàng (còn 0 Viên)', 63, 1, '2026-05-04 15:31:08'),
(45, 1, 'low_stock', 'Thuốc Dexamethasone 0.5mg sắp hết hàng (còn 0 Viên)', 64, 1, '2026-05-04 15:31:08'),
(46, 1, 'low_stock', 'Thuốc Hydrocortisone Cream sắp hết hàng (còn 0 Tuýp)', 65, 1, '2026-05-04 15:31:08'),
(47, 1, 'low_stock', 'Thuốc Betamethasone Cream sắp hết hàng (còn 0 Tuýp)', 66, 1, '2026-05-04 15:31:08'),
(48, 1, 'low_stock', 'Thuốc Clotrimazole Cream sắp hết hàng (còn 0 Tuýp)', 67, 1, '2026-05-04 15:31:08'),
(49, 1, 'low_stock', 'Thuốc Miconazole Cream sắp hết hàng (còn 0 Tuýp)', 68, 1, '2026-05-04 15:31:08'),
(50, 1, 'low_stock', 'Thuốc Acyclovir Cream sắp hết hàng (còn 0 Tuýp)', 69, 1, '2026-05-04 15:31:08'),
(51, 1, 'low_stock', 'Thuốc Gentamicin Eye Drops sắp hết hàng (còn 0 Chai)', 70, 1, '2026-05-04 15:31:08'),
(52, 1, 'expiry_warning', 'Lô thuốc Tobramycin Eye Drops (Lô: EXP15_20260504_001) sắp hết hạn (hết hạn: 19/05/2026)', 61, 1, '2026-05-04 15:31:08'),
(53, 1, 'expiry_warning', 'Lô thuốc Chloramphenicol Eye Drops (Lô: EXP15_20260504_002) sắp hết hạn (hết hạn: 19/05/2026)', 62, 1, '2026-05-04 15:31:08'),
(54, 1, 'expiry_warning', 'Lô thuốc Timolol Eye Drops (Lô: EXP15_20260504_003) sắp hết hạn (hết hạn: 19/05/2026)', 63, 1, '2026-05-04 15:31:08'),
(55, 1, 'expiry_warning', 'Lô thuốc Latanoprost Eye Drops (Lô: EXP15_20260504_004) sắp hết hạn (hết hạn: 19/05/2026)', 64, 1, '2026-05-04 15:31:08'),
(56, 1, 'expiry_warning', 'Lô thuốc Ofloxacin Ear Drops (Lô: EXP15_20260504_005) sắp hết hạn (hết hạn: 19/05/2026)', 65, 1, '2026-05-04 15:31:08'),
(57, 1, 'expiry_warning', 'Lô thuốc Ciprofloxacin Ear Drops (Lô: EXP15_20260504_006) sắp hết hạn (hết hạn: 19/05/2026)', 66, 1, '2026-05-04 15:31:08'),
(58, 1, 'expiry_warning', 'Lô thuốc Sodium Chloride Nasal Spray (Lô: EXP15_20260504_007) sắp hết hạn (hết hạn: 19/05/2026)', 67, 1, '2026-05-04 15:31:08'),
(59, 1, 'expiry_warning', 'Lô thuốc Xylometazoline Nasal Spray (Lô: EXP15_20260504_008) sắp hết hạn (hết hạn: 19/05/2026)', 68, 1, '2026-05-04 15:31:08'),
(60, 1, 'expiry_warning', 'Lô thuốc Fluticasone Nasal Spray (Lô: EXP15_20260504_009) sắp hết hạn (hết hạn: 19/05/2026)', 69, 1, '2026-05-04 15:31:08'),
(61, 1, 'expiry_warning', 'Lô thuốc Mometasone Nasal Spray (Lô: EXP15_20260504_010) sắp hết hạn (hết hạn: 19/05/2026)', 70, 1, '2026-05-04 15:31:08'),
(62, 1, 'expiry_warning', 'Lô thuốc Ranitidine 150mg (Lô: EXP30_20260504_001) sắp hết hạn (hết hạn: 03/06/2026)', 71, 1, '2026-05-04 15:31:08'),
(63, 1, 'expiry_warning', 'Lô thuốc Famotidine 20mg (Lô: EXP30_20260504_002) sắp hết hạn (hết hạn: 03/06/2026)', 72, 1, '2026-05-04 15:31:08'),
(64, 1, 'expiry_warning', 'Lô thuốc Lansoprazole 30mg (Lô: EXP30_20260504_003) sắp hết hạn (hết hạn: 03/06/2026)', 73, 1, '2026-05-04 15:31:08'),
(65, 1, 'expiry_warning', 'Lô thuốc Pantoprazole 40mg (Lô: EXP30_20260504_004) sắp hết hạn (hết hạn: 03/06/2026)', 74, 1, '2026-05-04 15:31:08'),
(66, 1, 'expiry_warning', 'Lô thuốc Domperidone 10mg (Lô: EXP30_20260504_005) sắp hết hạn (hết hạn: 03/06/2026)', 75, 1, '2026-05-04 15:31:08'),
(67, 1, 'expiry_warning', 'Lô thuốc Metoclopramide 10mg (Lô: EXP30_20260504_006) sắp hết hạn (hết hạn: 03/06/2026)', 76, 1, '2026-05-04 15:31:08'),
(68, 1, 'expiry_warning', 'Lô thuốc Loperamide 2mg (Lô: EXP30_20260504_007) sắp hết hạn (hết hạn: 03/06/2026)', 77, 1, '2026-05-04 15:31:08'),
(69, 1, 'expiry_warning', 'Lô thuốc Mebeverine 135mg (Lô: EXP30_20260504_008) sắp hết hạn (hết hạn: 03/06/2026)', 78, 1, '2026-05-04 15:31:08'),
(70, 1, 'expiry_warning', 'Lô thuốc Lactulose Syrup (Lô: EXP30_20260504_009) sắp hết hạn (hết hạn: 03/06/2026)', 79, 1, '2026-05-04 15:31:08'),
(71, 1, 'expiry_warning', 'Lô thuốc Bisacodyl 5mg (Lô: EXP30_20260504_010) sắp hết hạn (hết hạn: 03/06/2026)', 80, 1, '2026-05-04 15:31:08'),
(72, 1, 'expiry_warning', 'Lô thuốc Ibuprofen 400mg (Lô: ) sắp hết hạn (hết hạn: 20/05/2026)', 121, 1, '2026-05-11 11:44:35'),
(73, 1, 'low_stock', 'Thuốc penicilin sắp hết hàng (còn 0 Chai)', 71, 1, '2026-05-11 14:25:57'),
(74, 1, 'low_stock', 'Thuốc Metformin 500mg sắp hết hàng (còn 0 Viên)', 51, 1, '2026-05-11 14:26:18'),
(75, 1, 'low_stock', 'Thuốc Glibenclamide 5mg sắp hết hàng (còn 0 Viên)', 52, 0, '2026-05-11 14:26:18'),
(76, 1, 'low_stock', 'Thuốc Atorvastatin 10mg sắp hết hàng (còn 0 Viên)', 53, 1, '2026-05-11 14:26:18'),
(77, 1, 'low_stock', 'Thuốc Amlodipine 5mg sắp hết hàng (còn 0 Viên)', 54, 0, '2026-05-11 14:26:18'),
(78, 1, 'low_stock', 'Thuốc Losartan 50mg sắp hết hàng (còn 0 Viên)', 55, 0, '2026-05-11 14:26:18'),
(79, 1, 'low_stock', 'Thuốc Bisoprolol 5mg sắp hết hàng (còn 0 Viên)', 56, 0, '2026-05-11 14:26:18'),
(80, 1, 'low_stock', 'Thuốc Furosemide 40mg sắp hết hàng (còn 0 Viên)', 57, 0, '2026-05-11 14:26:18'),
(81, 1, 'low_stock', 'Thuốc Spironolactone 25mg sắp hết hàng (còn 0 Viên)', 58, 0, '2026-05-11 14:26:18'),
(82, 1, 'low_stock', 'Thuốc Digoxin 0.25mg sắp hết hàng (còn 0 Viên)', 59, 0, '2026-05-11 14:26:18'),
(83, 1, 'low_stock', 'Thuốc Warfarin 5mg sắp hết hàng (còn 0 Viên)', 60, 0, '2026-05-11 14:26:18'),
(84, 1, 'low_stock', 'Thuốc Clopidogrel 75mg sắp hết hàng (còn 0 Viên)', 61, 0, '2026-05-11 14:26:18'),
(85, 1, 'low_stock', 'Thuốc Salbutamol Inhaler sắp hết hàng (còn 0 Chai)', 62, 0, '2026-05-11 14:26:18'),
(86, 1, 'low_stock', 'Thuốc Prednisolone 5mg sắp hết hàng (còn 0 Viên)', 63, 0, '2026-05-11 14:26:18'),
(87, 1, 'low_stock', 'Thuốc Dexamethasone 0.5mg sắp hết hàng (còn 0 Viên)', 64, 0, '2026-05-11 14:26:18'),
(88, 1, 'low_stock', 'Thuốc Hydrocortisone Cream sắp hết hàng (còn 0 Tuýp)', 65, 0, '2026-05-11 14:26:18'),
(89, 1, 'low_stock', 'Thuốc Betamethasone Cream sắp hết hàng (còn 0 Tuýp)', 66, 0, '2026-05-11 14:26:18'),
(90, 1, 'low_stock', 'Thuốc Clotrimazole Cream sắp hết hàng (còn 0 Tuýp)', 67, 0, '2026-05-11 14:26:18'),
(91, 1, 'low_stock', 'Thuốc Miconazole Cream sắp hết hàng (còn 0 Tuýp)', 68, 0, '2026-05-11 14:26:18'),
(92, 1, 'low_stock', 'Thuốc Acyclovir Cream sắp hết hàng (còn 0 Tuýp)', 69, 0, '2026-05-11 14:26:18'),
(93, 1, 'low_stock', 'Thuốc Gentamicin Eye Drops sắp hết hàng (còn 0 Chai)', 70, 0, '2026-05-11 14:26:18'),
(94, 1, 'low_stock', 'Thuốc penicilin sắp hết hàng (còn 0 Chai)', 71, 0, '2026-05-11 14:26:18'),
(95, 1, 'expiry_warning', 'Lô thuốc Paracetamol 500mg (Lô: LOT20260505001) sắp hết hạn (hết hạn: 03/06/2026)', 1, 0, '2026-05-11 14:26:18'),
(96, 1, 'expiry_warning', 'Lô thuốc Ibuprofen 400mg (Lô: LOT20260505003) sắp hết hạn (hết hạn: 29/05/2026)', 3, 0, '2026-05-11 14:26:18'),
(97, 1, 'expiry_warning', 'Lô thuốc Aspirin 100mg (Lô: LOT20260505005) sắp hết hạn (hết hạn: 08/06/2026)', 5, 0, '2026-05-11 14:26:18'),
(98, 1, 'expiry_warning', 'Lô thuốc Amoxicillin 500mg (Lô: LOT20260505011) sắp hết hạn (hết hạn: 24/05/2026)', 11, 0, '2026-05-11 14:26:18'),
(99, 1, 'expiry_warning', 'Lô thuốc Ciprofloxacin 500mg (Lô: LOT20260505017) sắp hết hạn (hết hạn: 01/06/2026)', 17, 0, '2026-05-11 14:26:18'),
(100, 1, 'expiry_warning', 'Lô thuốc Cephalexin 500mg (Lô: LOT20260505019) sắp hết hạn (hết hạn: 05/06/2026)', 19, 0, '2026-05-11 14:26:18'),
(101, 1, 'expiry_warning', 'Lô thuốc Buscopan 10mg (Lô: LOT20260505025) sắp hết hạn (hết hạn: 29/05/2026)', 25, 0, '2026-05-11 14:26:18'),
(102, 1, 'expiry_warning', 'Lô thuốc Vitamin C 1000mg (Lô: LOT20260505033) sắp hết hạn (hết hạn: 08/06/2026)', 33, 0, '2026-05-11 14:26:18'),
(103, 1, 'expiry_warning', 'Lô thuốc Calcium + D3 (Lô: LOT20260505037) sắp hết hạn (hết hạn: 26/05/2026)', 37, 0, '2026-05-11 14:26:18'),
(104, 1, 'expiry_warning', 'Lô thuốc Loratadine 10mg (Lô: LOT20260505047) sắp hết hạn (hết hạn: 01/06/2026)', 47, 0, '2026-05-11 14:26:18'),
(105, 1, 'expiry_warning', 'Lô thuốc Chlorpheniramine 4mg (Lô: LOT20260505049) sắp hết hạn (hết hạn: 09/06/2026)', 49, 0, '2026-05-11 14:26:18'),
(106, 1, 'expiry_warning', 'Lô thuốc Thuốc nhỏ mắt Refresh (Lô: LOT20260505055) sắp hết hạn (hết hạn: 30/05/2026)', 55, 0, '2026-05-11 14:26:18'),
(107, 1, 'expiry_warning', 'Lô thuốc Tobramycin Eye Drops (Lô: EXP15_20260504_001) sắp hết hạn (hết hạn: 19/05/2026)', 61, 0, '2026-05-11 14:26:18'),
(108, 1, 'expiry_warning', 'Lô thuốc Chloramphenicol Eye Drops (Lô: EXP15_20260504_002) sắp hết hạn (hết hạn: 19/05/2026)', 62, 0, '2026-05-11 14:26:18'),
(109, 1, 'expiry_warning', 'Lô thuốc Timolol Eye Drops (Lô: EXP15_20260504_003) sắp hết hạn (hết hạn: 19/05/2026)', 63, 0, '2026-05-11 14:26:18'),
(110, 1, 'expiry_warning', 'Lô thuốc Latanoprost Eye Drops (Lô: EXP15_20260504_004) sắp hết hạn (hết hạn: 19/05/2026)', 64, 0, '2026-05-11 14:26:18'),
(111, 1, 'expiry_warning', 'Lô thuốc Ofloxacin Ear Drops (Lô: EXP15_20260504_005) sắp hết hạn (hết hạn: 19/05/2026)', 65, 0, '2026-05-11 14:26:18'),
(112, 1, 'expiry_warning', 'Lô thuốc Ciprofloxacin Ear Drops (Lô: EXP15_20260504_006) sắp hết hạn (hết hạn: 19/05/2026)', 66, 0, '2026-05-11 14:26:18'),
(113, 1, 'expiry_warning', 'Lô thuốc Sodium Chloride Nasal Spray (Lô: EXP15_20260504_007) sắp hết hạn (hết hạn: 19/05/2026)', 67, 0, '2026-05-11 14:26:18'),
(114, 1, 'expiry_warning', 'Lô thuốc Xylometazoline Nasal Spray (Lô: EXP15_20260504_008) sắp hết hạn (hết hạn: 19/05/2026)', 68, 0, '2026-05-11 14:26:18'),
(115, 1, 'expiry_warning', 'Lô thuốc Fluticasone Nasal Spray (Lô: EXP15_20260504_009) sắp hết hạn (hết hạn: 19/05/2026)', 69, 0, '2026-05-11 14:26:18'),
(116, 1, 'expiry_warning', 'Lô thuốc Mometasone Nasal Spray (Lô: EXP15_20260504_010) sắp hết hạn (hết hạn: 19/05/2026)', 70, 0, '2026-05-11 14:26:18'),
(117, 1, 'expiry_warning', 'Lô thuốc Ranitidine 150mg (Lô: EXP30_20260504_001) sắp hết hạn (hết hạn: 03/06/2026)', 71, 0, '2026-05-11 14:26:18'),
(118, 1, 'expiry_warning', 'Lô thuốc Famotidine 20mg (Lô: EXP30_20260504_002) sắp hết hạn (hết hạn: 03/06/2026)', 72, 0, '2026-05-11 14:26:18'),
(119, 1, 'expiry_warning', 'Lô thuốc Lansoprazole 30mg (Lô: EXP30_20260504_003) sắp hết hạn (hết hạn: 03/06/2026)', 73, 0, '2026-05-11 14:26:18'),
(120, 1, 'expiry_warning', 'Lô thuốc Pantoprazole 40mg (Lô: EXP30_20260504_004) sắp hết hạn (hết hạn: 03/06/2026)', 74, 0, '2026-05-11 14:26:18'),
(121, 1, 'expiry_warning', 'Lô thuốc Domperidone 10mg (Lô: EXP30_20260504_005) sắp hết hạn (hết hạn: 03/06/2026)', 75, 0, '2026-05-11 14:26:18'),
(122, 1, 'expiry_warning', 'Lô thuốc Metoclopramide 10mg (Lô: EXP30_20260504_006) sắp hết hạn (hết hạn: 03/06/2026)', 76, 0, '2026-05-11 14:26:18'),
(123, 1, 'expiry_warning', 'Lô thuốc Loperamide 2mg (Lô: EXP30_20260504_007) sắp hết hạn (hết hạn: 03/06/2026)', 77, 0, '2026-05-11 14:26:18'),
(124, 1, 'expiry_warning', 'Lô thuốc Mebeverine 135mg (Lô: EXP30_20260504_008) sắp hết hạn (hết hạn: 03/06/2026)', 78, 0, '2026-05-11 14:26:18'),
(125, 1, 'expiry_warning', 'Lô thuốc Lactulose Syrup (Lô: EXP30_20260504_009) sắp hết hạn (hết hạn: 03/06/2026)', 79, 0, '2026-05-11 14:26:18'),
(126, 1, 'expiry_warning', 'Lô thuốc Bisacodyl 5mg (Lô: EXP30_20260504_010) sắp hết hạn (hết hạn: 03/06/2026)', 80, 0, '2026-05-11 14:26:18'),
(127, 1, 'expiry_warning', 'Lô thuốc Ibuprofen 400mg (Lô: ) sắp hết hạn (hết hạn: 20/05/2026)', 121, 0, '2026-05-11 14:26:18'),
(128, 1, 'low_stock', 'Thuốc Metformin 500mg sắp hết hàng (còn 0 Viên)', 51, 0, '2026-05-11 14:28:09'),
(129, 1, 'low_stock', 'Thuốc Atorvastatin 10mg sắp hết hàng (còn 0 Viên)', 53, 0, '2026-05-11 14:28:12'),
(130, 1, 'low_stock', 'Thuốc penicilin sắp hết hàng (còn 0 Chai)', 72, 0, '2026-05-11 14:32:27');

-- --------------------------------------------------------

--
-- Table structure for table `payment_transactions`
--

CREATE TABLE `payment_transactions` (
  `id` int(11) NOT NULL,
  `invoice_id` int(11) NOT NULL,
  `transaction_id` varchar(255) NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `description` text DEFAULT NULL,
  `transaction_date` datetime NOT NULL,
  `payment_method` varchar(50) DEFAULT 'payos',
  `bank_sub_acc_id` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payment_transactions`
--

INSERT INTO `payment_transactions` (`id`, `invoice_id`, `transaction_id`, `amount`, `description`, `transaction_date`, `payment_method`, `bank_sub_acc_id`, `created_at`) VALUES
(1, 9, 'MANUAL_1778499549', 3500.00, 'Xac nhan chuyen khoan thu cong', '2026-05-11 18:39:09', 'bank_transfer_manual', NULL, '2026-05-11 11:39:09'),
(2, 6, 'MANUAL_1778499568', 2000.00, 'Xac nhan chuyen khoan thu cong', '2026-05-11 18:39:28', 'bank_transfer_manual', NULL, '2026-05-11 11:39:28'),
(3, 10, 'MANUAL_1778499601', 2000.00, 'Xac nhan chuyen khoan thu cong', '2026-05-11 18:40:01', 'bank_transfer_manual', NULL, '2026-05-11 11:40:01'),
(4, 13, 'MANUAL_1778513578', 18000.00, 'Xac nhan chuyen khoan thu cong', '2026-05-11 22:32:58', 'bank_transfer_manual', NULL, '2026-05-11 15:32:58'),
(5, 15, 'MANUAL_1778514945', 468000.00, 'Xac nhan chuyen khoan thu cong', '2026-05-11 22:55:45', 'bank_transfer_manual', NULL, '2026-05-11 15:55:45');

-- --------------------------------------------------------

--
-- Table structure for table `pharmacies`
--

CREATE TABLE `pharmacies` (
  `pharmacy_id` int(11) NOT NULL,
  `pharmacy_name` varchar(255) NOT NULL,
  `pharmacy_code` varchar(50) NOT NULL,
  `address` text DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `license_number` varchar(100) DEFAULT NULL,
  `status` enum('active','inactive','suspended') DEFAULT 'active',
  `subscription_plan` varchar(50) DEFAULT 'free',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pharmacies`
--

INSERT INTO `pharmacies` (`pharmacy_id`, `pharmacy_name`, `pharmacy_code`, `address`, `phone`, `email`, `license_number`, `status`, `subscription_plan`, `created_at`, `updated_at`) VALUES
(1, 'Nhà thuốc DUO PHARMA', 'DUO001', '123 Đường Lê Lợi, Quận 1, TP.HCM', '0123456789', 'duopharma@example.com', NULL, 'active', 'free', '2026-05-04 14:35:40', '2026-05-04 14:35:40');

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `supplier_id` int(11) NOT NULL,
  `pharmacy_id` int(11) NOT NULL,
  `supplier_name` varchar(255) NOT NULL,
  `address` text DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`supplier_id`, `pharmacy_id`, `supplier_name`, `address`, `phone`, `email`, `created_at`) VALUES
(3, 1, 'Công ty Dược Hậu Giang (DHG Pharma)', '288 Bis Nguyễn Văn Cừ, Cần Thơ', '02923891433', 'info@dhgpharma.com.vn', '2026-05-04 15:35:12'),
(4, 1, 'Công ty Dược phẩm Imexpharm', '10-12 Đường số 6, KCN Tân Bình, TP.HCM', '02838160853', 'imexpharm@imexpharm.com', '2026-05-04 15:35:12'),
(5, 1, 'Công ty Dược phẩm Traphaco', 'Số 75 Phố Phúc Diễn, Hà Nội', '02438581181', 'traphaco@traphaco.com.vn', '2026-05-04 15:35:12'),
(6, 1, 'Công ty Dược phẩm Domesco', 'Số 5 Pasteur, Q.1, TP.HCM', '02838222190', 'domesco@domesco.com', '2026-05-04 15:35:12'),
(7, 1, 'Công ty Zuellig Pharma Việt Nam', 'Tầng 6, Vincom Center, 72 Lê Thánh Tôn, Q.1, TP.HCM', '02838236894', 'vietnam@zuelligpharma.com', '2026-05-04 15:35:12');

-- --------------------------------------------------------

--
-- Table structure for table `units`
--

CREATE TABLE `units` (
  `unit_id` int(11) NOT NULL,
  `pharmacy_id` int(11) NOT NULL,
  `unit_name` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `units`
--

INSERT INTO `units` (`unit_id`, `pharmacy_id`, `unit_name`, `created_at`) VALUES
(1, 1, 'Viên', '2026-05-04 14:35:40'),
(2, 1, 'Vỉ', '2026-05-04 14:35:40'),
(3, 1, 'Hộp', '2026-05-04 14:35:40'),
(4, 1, 'Chai', '2026-05-04 14:35:40'),
(5, 1, 'Tuýp', '2026-05-04 14:35:40');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `pharmacy_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `role` enum('manager','staff') DEFAULT 'staff',
  `is_root_admin` tinyint(1) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `pharmacy_id`, `username`, `password`, `full_name`, `phone`, `email`, `role`, `is_root_admin`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Đỗ Chí Tùng', '0398266899', 'chitung568@gmail.com', 'manager', 0, 1, '2026-05-04 14:35:40', '2026-05-11 11:52:43'),
(2, 1, 'nhanvien1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Nhân viên 1', '0987654321', 'nv1@duopharma.com', 'staff', 0, 1, '2026-05-04 14:35:40', '2026-05-04 14:35:40'),
(3, 1, 'nhanvien2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Nhân viên 2', '0912345678', 'nv2@duopharma.com', 'staff', 0, 1, '2026-05-04 14:35:40', '2026-05-04 14:35:40');

--
-- Triggers `users`
--
DELIMITER $$
CREATE TRIGGER `before_user_insert_check_root_admin` BEFORE INSERT ON `users` FOR EACH ROW BEGIN
    DECLARE root_admin_count INT;
    
    -- Nếu user mới là root admin
    IF NEW.is_root_admin = 1 THEN
        -- Kiểm tra xem pharmacy đã có root admin chưa
        SELECT COUNT(*) INTO root_admin_count
        FROM users
        WHERE pharmacy_id = NEW.pharmacy_id 
        AND is_root_admin = 1;
        
        -- Nếu đã có root admin, báo lỗi
        IF root_admin_count > 0 THEN
            SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Nhà thuốc này đã có Admin gốc. Mỗi nhà thuốc chỉ được có 1 Admin gốc.';
        END IF;
    END IF;
END
$$
DELIMITER ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `idx_audit_pharmacy` (`pharmacy_id`),
  ADD KEY `idx_audit_user` (`user_id`),
  ADD KEY `idx_audit_table` (`table_name`,`record_id`),
  ADD KEY `idx_audit_created` (`created_at`);

--
-- Indexes for table `batches`
--
ALTER TABLE `batches`
  ADD PRIMARY KEY (`batch_id`),
  ADD UNIQUE KEY `unique_batch_pharmacy` (`pharmacy_id`,`batch_number`),
  ADD UNIQUE KEY `qr_code` (`qr_code`),
  ADD KEY `supplier_id` (`supplier_id`),
  ADD KEY `idx_batches_pharmacy` (`pharmacy_id`),
  ADD KEY `idx_batches_medicine` (`medicine_id`),
  ADD KEY `idx_batches_qr` (`qr_code`),
  ADD KEY `idx_batches_pharmacy_medicine` (`pharmacy_id`,`medicine_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`),
  ADD KEY `idx_categories_pharmacy` (`pharmacy_id`);

--
-- Indexes for table `invoices`
--
ALTER TABLE `invoices`
  ADD PRIMARY KEY (`invoice_id`),
  ADD UNIQUE KEY `invoice_number` (`invoice_number`),
  ADD UNIQUE KEY `qr_code` (`qr_code`),
  ADD KEY `idx_invoices_pharmacy` (`pharmacy_id`),
  ADD KEY `idx_invoices_user` (`user_id`),
  ADD KEY `idx_invoices_qr` (`qr_code`),
  ADD KEY `idx_invoices_pharmacy_date` (`pharmacy_id`,`created_at`);

--
-- Indexes for table `invoice_details`
--
ALTER TABLE `invoice_details`
  ADD PRIMARY KEY (`detail_id`),
  ADD KEY `idx_invoice_details_invoice` (`invoice_id`),
  ADD KEY `idx_invoice_details_medicine` (`medicine_id`),
  ADD KEY `idx_invoice_details_batch` (`batch_id`);

--
-- Indexes for table `medicines`
--
ALTER TABLE `medicines`
  ADD PRIMARY KEY (`medicine_id`),
  ADD UNIQUE KEY `qr_code` (`qr_code`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `unit_id` (`unit_id`),
  ADD KEY `idx_medicines_pharmacy` (`pharmacy_id`),
  ADD KEY `idx_medicines_qr` (`qr_code`),
  ADD KEY `idx_medicines_pharmacy_category` (`pharmacy_id`,`category_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`notification_id`),
  ADD KEY `idx_notifications_pharmacy` (`pharmacy_id`),
  ADD KEY `idx_notifications_read` (`is_read`);

--
-- Indexes for table `payment_transactions`
--
ALTER TABLE `payment_transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_transaction_id` (`transaction_id`),
  ADD KEY `idx_invoice_id` (`invoice_id`);

--
-- Indexes for table `pharmacies`
--
ALTER TABLE `pharmacies`
  ADD PRIMARY KEY (`pharmacy_id`),
  ADD UNIQUE KEY `pharmacy_code` (`pharmacy_code`),
  ADD KEY `idx_pharmacy_code` (`pharmacy_code`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`supplier_id`),
  ADD KEY `idx_suppliers_pharmacy` (`pharmacy_id`);

--
-- Indexes for table `units`
--
ALTER TABLE `units`
  ADD PRIMARY KEY (`unit_id`),
  ADD KEY `idx_units_pharmacy` (`pharmacy_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `idx_users_pharmacy` (`pharmacy_id`),
  ADD KEY `idx_users_username` (`username`),
  ADD KEY `idx_users_pharmacy_role` (`pharmacy_id`,`role`,`is_active`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=95;

--
-- AUTO_INCREMENT for table `batches`
--
ALTER TABLE `batches`
  MODIFY `batch_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=123;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `invoices`
--
ALTER TABLE `invoices`
  MODIFY `invoice_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `invoice_details`
--
ALTER TABLE `invoice_details`
  MODIFY `detail_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `medicines`
--
ALTER TABLE `medicines`
  MODIFY `medicine_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=73;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `notification_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=131;

--
-- AUTO_INCREMENT for table `payment_transactions`
--
ALTER TABLE `payment_transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `pharmacies`
--
ALTER TABLE `pharmacies`
  MODIFY `pharmacy_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `supplier_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `units`
--
ALTER TABLE `units`
  MODIFY `unit_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;

--
-- Constraints for table `batches`
--
ALTER TABLE `batches`
  ADD CONSTRAINT `batches_ibfk_1` FOREIGN KEY (`pharmacy_id`) REFERENCES `pharmacies` (`pharmacy_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `batches_ibfk_2` FOREIGN KEY (`medicine_id`) REFERENCES `medicines` (`medicine_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `batches_ibfk_3` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`supplier_id`) ON DELETE SET NULL;

--
-- Constraints for table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_ibfk_1` FOREIGN KEY (`pharmacy_id`) REFERENCES `pharmacies` (`pharmacy_id`) ON DELETE CASCADE;

--
-- Constraints for table `invoices`
--
ALTER TABLE `invoices`
  ADD CONSTRAINT `invoices_ibfk_1` FOREIGN KEY (`pharmacy_id`) REFERENCES `pharmacies` (`pharmacy_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `invoices_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `invoice_details`
--
ALTER TABLE `invoice_details`
  ADD CONSTRAINT `invoice_details_ibfk_1` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`invoice_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `invoice_details_ibfk_2` FOREIGN KEY (`medicine_id`) REFERENCES `medicines` (`medicine_id`),
  ADD CONSTRAINT `invoice_details_ibfk_3` FOREIGN KEY (`batch_id`) REFERENCES `batches` (`batch_id`) ON DELETE SET NULL;

--
-- Constraints for table `medicines`
--
ALTER TABLE `medicines`
  ADD CONSTRAINT `medicines_ibfk_1` FOREIGN KEY (`pharmacy_id`) REFERENCES `pharmacies` (`pharmacy_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `medicines_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `medicines_ibfk_3` FOREIGN KEY (`unit_id`) REFERENCES `units` (`unit_id`) ON DELETE SET NULL;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`pharmacy_id`) REFERENCES `pharmacies` (`pharmacy_id`) ON DELETE CASCADE;

--
-- Constraints for table `payment_transactions`
--
ALTER TABLE `payment_transactions`
  ADD CONSTRAINT `payment_transactions_ibfk_1` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`invoice_id`) ON DELETE CASCADE;

--
-- Constraints for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD CONSTRAINT `suppliers_ibfk_1` FOREIGN KEY (`pharmacy_id`) REFERENCES `pharmacies` (`pharmacy_id`) ON DELETE CASCADE;

--
-- Constraints for table `units`
--
ALTER TABLE `units`
  ADD CONSTRAINT `units_ibfk_1` FOREIGN KEY (`pharmacy_id`) REFERENCES `pharmacies` (`pharmacy_id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`pharmacy_id`) REFERENCES `pharmacies` (`pharmacy_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
