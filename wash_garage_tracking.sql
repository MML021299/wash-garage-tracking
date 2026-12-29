-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 29, 2026 at 09:16 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.35

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `wash_garage_tracking`
--

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `status` enum('Full Day','Half Day','Absent') NOT NULL DEFAULT 'Absent',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`id`, `employee_id`, `date`, `status`, `created_at`, `updated_at`) VALUES
(13, 2, '2026-08-03', 'Absent', '2026-08-06 08:59:14', '2026-08-06 08:59:19'),
(14, 1, '2026-08-03', 'Full Day', '2026-08-06 08:59:24', '2026-08-06 08:59:24'),
(15, 3, '2026-08-03', 'Full Day', '2026-08-06 08:59:37', '2026-08-06 08:59:37'),
(16, 4, '2026-08-03', 'Half Day', '2026-08-06 09:00:00', '2026-08-06 09:00:00'),
(17, 5, '2026-08-03', 'Absent', '2026-08-07 02:36:20', '2026-08-07 02:36:20'),
(18, 6, '2026-08-03', 'Full Day', '2026-08-07 02:36:25', '2026-08-07 02:36:28'),
(19, 7, '2026-08-03', 'Half Day', '2026-08-07 02:36:32', '2026-08-07 02:36:32'),
(20, 8, '2026-08-03', 'Full Day', '2026-08-07 02:36:36', '2026-08-07 02:36:36'),
(21, 9, '2026-08-03', 'Full Day', '2026-08-07 02:36:39', '2026-08-07 02:36:39'),
(22, 10, '2026-08-03', 'Full Day', '2026-08-07 02:36:42', '2026-08-07 02:36:42'),
(23, 2, '2026-07-28', 'Absent', '2026-08-07 03:48:53', '2026-08-07 03:48:53'),
(24, 3, '2026-07-28', 'Full Day', '2026-08-07 03:49:03', '2026-08-07 03:49:03'),
(25, 1, '2026-07-28', 'Full Day', '2026-08-07 03:49:11', '2026-08-07 03:49:11'),
(26, 4, '2026-07-28', 'Half Day', '2026-08-07 03:49:16', '2026-08-07 03:49:16'),
(27, 2, '2026-07-27', 'Full Day', '2026-08-07 07:51:28', '2026-08-07 07:51:28'),
(28, 3, '2026-07-27', 'Full Day', '2026-08-07 07:51:41', '2026-08-07 07:51:41'),
(29, 1, '2026-07-27', 'Half Day', '2026-08-07 07:51:47', '2026-08-07 07:51:47'),
(30, 4, '2026-07-27', 'Absent', '2026-08-07 07:51:53', '2026-08-07 07:51:53'),
(31, 2, '2026-08-07', 'Absent', '2026-08-07 09:13:06', '2026-08-10 01:54:38'),
(32, 11, '2026-06-01', 'Half Day', '2026-08-10 02:27:56', '2026-08-10 02:27:56'),
(33, 2, '2026-08-11', 'Full Day', '2026-08-13 07:16:06', '2026-08-13 07:16:06'),
(34, 2, '2026-08-01', 'Half Day', '2026-08-13 07:26:49', '2026-08-13 07:26:49'),
(35, 2, '2026-08-05', 'Full Day', '2026-08-13 08:20:04', '2026-08-13 08:20:04'),
(36, 2, '2026-08-04', 'Half Day', '2026-08-13 08:20:11', '2026-08-13 08:20:11'),
(37, 2, '2026-08-13', 'Absent', '2026-08-14 01:59:24', '2026-08-14 01:59:24'),
(38, 2, '2026-08-06', 'Half Day', '2026-08-14 02:05:24', '2026-08-14 02:05:24'),
(39, 2, '2026-08-02', 'Absent', '2026-08-14 02:07:17', '2026-08-14 02:07:17'),
(40, 2, '2026-08-14', 'Half Day', '2026-08-14 02:13:51', '2026-08-14 02:13:51');

-- --------------------------------------------------------

--
-- Table structure for table `car_models`
--

CREATE TABLE `car_models` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `car_models`
--

INSERT INTO `car_models` (`id`, `name`, `created_at`) VALUES
(1, 'Toyota Innova', '2026-07-28 08:16:53'),
(2, 'Hyundai Accent', '2026-07-28 08:17:02'),
(4, 'Canter', '2026-07-28 13:41:35'),
(5, 'Honda Beat', '2026-07-28 13:42:09');

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `id` int(11) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`id`, `first_name`, `last_name`, `created_at`, `updated_at`) VALUES
(1, 'Sample', 'Employee', '2026-08-06 03:15:00', '2026-08-06 03:15:00'),
(2, 'Alfe', 'Mercado', '2026-08-06 08:35:07', '2026-08-06 08:35:07'),
(3, 'John', 'Doe', '2026-08-06 08:59:31', '2026-08-06 08:59:31'),
(4, 'Test', 'Emp', '2026-08-06 08:59:57', '2026-08-06 08:59:57'),
(5, 'Test1', 'Emp1', '2026-08-07 02:35:12', '2026-08-07 02:35:12'),
(6, 'Test2', 'Emp2', '2026-08-07 02:35:19', '2026-08-07 02:35:19'),
(7, 'Test3', 'Emp3', '2026-08-07 02:35:24', '2026-08-07 02:35:24'),
(8, 'Test4', 'Emp4', '2026-08-07 02:35:31', '2026-08-07 02:35:31'),
(9, 'Test5', 'Emp5', '2026-08-07 02:35:36', '2026-08-07 02:35:36'),
(10, 'Test6', 'Emp6', '2026-08-07 02:35:43', '2026-08-07 02:35:43'),
(11, 'Directory', 'Test', '2026-08-10 02:23:22', '2026-08-10 02:23:22');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `name`, `created_at`) VALUES
(2, 'Basic Wash', '2026-07-28 08:16:16'),
(3, 'Car Waxing', '2026-07-28 08:16:37'),
(5, 'Engine Wash', '2026-07-28 09:13:09'),
(6, 'Vacuum Cleaning', '2026-07-28 13:41:17');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` int(11) NOT NULL,
  `service_code` varchar(20) NOT NULL,
  `service_id` int(11) NOT NULL,
  `car_model_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `bay` varchar(20) NOT NULL,
  `date` date NOT NULL,
  `time_in` time NOT NULL,
  `time_completed` time DEFAULT NULL,
  `date_completed` date DEFAULT NULL,
  `status` enum('In Progress','Completed') NOT NULL DEFAULT 'In Progress',
  `paid` enum('Yes','No') NOT NULL DEFAULT 'No',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `service_code`, `service_id`, `car_model_id`, `amount`, `bay`, `date`, `time_in`, `time_completed`, `date_completed`, `status`, `paid`, `created_at`, `updated_at`) VALUES
(1, 'FCDK-2611', 2, 1, 3000.00, 'Bay 2', '2026-07-27', '16:15:00', '16:17:00', '2026-07-28', 'Completed', 'Yes', '2026-07-28 08:17:44', '2026-07-28 08:19:14'),
(2, 'SDWS-6636', 2, 2, 1000.00, 'Bay 3', '2026-07-28', '17:12:00', '17:13:00', '2026-07-28', 'Completed', 'Yes', '2026-07-28 09:12:36', '2026-07-28 09:13:39'),
(3, 'YMPR-6966', 5, 1, 2000.00, 'Bay 1', '2026-07-28', '17:12:00', '17:13:00', '2026-07-28', 'Completed', 'No', '2026-07-28 09:13:25', '2026-07-28 09:13:25'),
(4, 'XOYZ-5386', 6, 4, 4500.00, 'Bay 2', '2026-07-28', '21:40:00', NULL, NULL, 'In Progress', 'No', '2026-07-28 13:41:51', '2026-07-28 13:41:51'),
(5, 'AZHF-8505', 2, 5, 300.00, 'Bay 2', '2026-07-28', '21:41:00', NULL, NULL, 'In Progress', 'Yes', '2026-07-28 13:42:15', '2026-07-28 13:42:15'),
(6, 'LVKN-8231', 3, 2, 0.00, 'Bay 2', '2026-07-28', '21:42:00', '21:42:00', '2026-07-28', 'Completed', 'Yes', '2026-07-28 13:42:41', '2026-07-28 13:42:41'),
(7, 'DLWY-9687', 5, 1, 3500.00, 'Bay 1', '2026-07-22', '21:42:00', '21:43:00', '2026-07-28', 'Completed', 'Yes', '2026-07-28 13:43:11', '2026-07-28 13:43:11'),
(9, 'BEZJ-4358', 5, 2, 800.00, 'Bay 1', '2026-07-28', '21:43:00', NULL, NULL, 'In Progress', 'Yes', '2026-07-28 13:44:24', '2026-07-28 13:44:24'),
(11, 'FIIY-9917', 2, 2, 350.00, 'Bay 1', '2026-08-03', '16:57:00', '16:57:00', '2026-08-06', 'Completed', 'Yes', '2026-08-06 08:57:45', '2026-08-06 08:57:45'),
(12, 'TUZA-8925', 2, 1, 500.00, 'Bay 2', '2026-08-03', '16:57:00', '16:58:00', '2026-08-06', 'Completed', 'Yes', '2026-08-06 08:58:14', '2026-08-06 08:58:14'),
(13, 'STFS-1289', 5, 4, 1000.00, 'Bay 3', '2026-08-03', '16:58:00', '16:58:00', '2026-08-06', 'Completed', 'Yes', '2026-08-06 08:58:49', '2026-08-06 08:58:49'),
(14, 'HCHI-2938', 2, 5, 150.00, 'Bay 1', '2026-08-03', '10:33:00', '10:33:00', '2026-08-07', 'Completed', 'Yes', '2026-08-07 02:33:27', '2026-08-07 02:33:27'),
(15, 'VZAR-2116', 2, 4, 2000.00, 'Bay 2', '2026-08-03', '10:33:00', '10:34:00', '2026-08-07', 'Completed', 'Yes', '2026-08-07 02:34:14', '2026-08-07 02:34:14'),
(16, 'ZTCY-9197', 5, 1, 3000.00, 'Bay 3', '2026-08-03', '10:46:00', '10:46:00', '2026-08-07', 'Completed', 'Yes', '2026-08-07 02:46:53', '2026-08-07 02:46:53'),
(17, 'LVDI-5858', 5, 4, 3000.00, 'Bay 1', '2026-08-03', '10:47:00', '10:47:00', '2026-08-07', 'Completed', 'Yes', '2026-08-07 02:47:20', '2026-08-07 02:47:20');

-- --------------------------------------------------------

--
-- Table structure for table `transaction_services`
--

CREATE TABLE `transaction_services` (
  `transaction_id` int(11) NOT NULL,
  `service_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaction_services`
--

INSERT INTO `transaction_services` (`transaction_id`, `service_id`) VALUES
(1, 2),
(1, 3),
(2, 2),
(3, 2),
(3, 5),
(4, 3),
(4, 5),
(4, 6),
(5, 2),
(6, 2),
(6, 3),
(7, 2),
(7, 5),
(7, 6),
(9, 5),
(11, 2),
(12, 2),
(12, 3),
(13, 5),
(14, 2),
(15, 2),
(15, 3),
(15, 5),
(16, 2),
(16, 3),
(16, 5),
(16, 6),
(17, 2),
(17, 3),
(17, 5),
(17, 6);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_activity` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `username`, `password`, `is_admin`, `is_active`, `created_at`, `last_activity`) VALUES
(1, 'Test', 'Admin', 'testing', '$2y$10$r9.99fQXQJE/PagwZXJAF.3oeK6mgfvxbcVWr2d9ntq4v7lCbQsju', 1, 1, '2026-07-28 08:03:03', NULL),
(2, 'Sample', 'Cashier', 'sampCashier', '$2y$10$MpTMedmCQqWsdmZggcVJgOWpq1qlhgt.7pTxVde./CHyjQN0Xy5gS', 0, 1, '2026-07-28 08:57:15', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `employee_date` (`employee_id`,`date`),
  ADD KEY `employee_id` (`employee_id`);

--
-- Indexes for table `car_models`
--
ALTER TABLE `car_models`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `service_code` (`service_code`),
  ADD KEY `service_id` (`service_id`),
  ADD KEY `car_model_id` (`car_model_id`);

--
-- Indexes for table `transaction_services`
--
ALTER TABLE `transaction_services`
  ADD PRIMARY KEY (`transaction_id`,`service_id`),
  ADD KEY `service_id` (`service_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `car_models`
--
ALTER TABLE `car_models`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attendance`
--
ALTER TABLE `attendance`
  ADD CONSTRAINT `attendance_ibfk_1` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`),
  ADD CONSTRAINT `transactions_ibfk_2` FOREIGN KEY (`car_model_id`) REFERENCES `car_models` (`id`);

--
-- Constraints for table `transaction_services`
--
ALTER TABLE `transaction_services`
  ADD CONSTRAINT `transaction_services_ibfk_1` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `transaction_services_ibfk_2` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
