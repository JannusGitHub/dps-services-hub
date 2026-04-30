-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 09, 2025 at 10:57 AM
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
-- Database: `dps-services`
--

-- --------------------------------------------------------

--
-- Table structure for table `service_group`
--

CREATE TABLE `service_group` (
  `service_id` bigint(30) NOT NULL,
  `service_uuid` char(36) NOT NULL,
  `service_name` varchar(255) NOT NULL,
  `service_description` varchar(255) DEFAULT NULL,
  `service_added` timestamp NULL DEFAULT NULL,
  `service_updated` timestamp NOT NULL DEFAULT current_timestamp(),
  `added_by` int(11) NOT NULL DEFAULT 0,
  `service_status` enum('active','inactive','deleted') NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `service_group`
--

INSERT INTO `service_group` (`service_id`, `service_uuid`, `service_name`, `service_description`, `service_added`, `service_updated`, `added_by`, `service_status`) VALUES
(1, '00c9f798-fdfb-497b-ab62-c5f6383f90f1', 'Implementation Services', '', '2025-04-20 23:45:15', '2025-04-21 05:45:15', 1, 'active'),
(2, '24bbbca1-6bc1-47d8-b112-a9d67607cb0b', 'Consulting and Advisory Services', '', '2025-04-20 23:45:28', '2025-04-21 05:45:28', 1, 'active'),
(3, '63af6405-38cd-45cf-84dd-7d8ef91c4cf2', 'Maintenance And Managed Services', '', '2025-04-20 23:45:36', '2025-04-21 05:45:36', 1, 'active'),
(4, 'c9b62ac3-d039-4664-b806-3a37721cd224', 'About', '', '2025-05-01 14:55:23', '2025-05-01 10:55:24', 1, 'deleted'),
(5, '5a7cbc21-a8db-476e-9c12-981c484e4f86', 'Test Group', '', '2025-05-04 19:02:59', '2025-05-04 15:02:59', 1, 'deleted');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `service_group`
--
ALTER TABLE `service_group`
  ADD PRIMARY KEY (`service_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `service_group`
--
ALTER TABLE `service_group`
  MODIFY `service_id` bigint(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
