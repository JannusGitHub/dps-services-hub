-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 09, 2025 at 10:56 AM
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
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `brand_id` bigint(20) NOT NULL,
  `brand_uuid` char(36) DEFAULT NULL,
  `brand_name` varchar(255) NOT NULL,
  `brand_description` text NOT NULL,
  `brand_added` timestamp NULL DEFAULT NULL,
  `brand_updated` timestamp NOT NULL DEFAULT current_timestamp(),
  `added_by` int(11) NOT NULL DEFAULT 0,
  `brand_status` enum('active','inactive','deleted') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`brand_id`, `brand_uuid`, `brand_name`, `brand_description`, `brand_added`, `brand_updated`, `added_by`, `brand_status`) VALUES
(1, '056524ce-8357-4d39-9866-a3d7509e996c', 'Packaged Optimization', '', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(2, '5101e21a-2e44-46b3-9002-138c18f1544a', 'Quick Launch', '', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(3, 'b2d2fd50-e6db-47f5-ad3e-2b07863af525', 'Services Advisory Credits', '', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(4, '18b26afe-c287-41c6-8bd4-4aa411f9ee29', 'Maintenance Subscriptions Services', '', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(5, 'ab7a9035-3e61-4eb6-a400-bd7c44686a6b', 'Managed Services', '', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(6, 'b5d0bace-0b9e-4e72-a763-72b6d98f3f8c', 'Packaged Extension', '', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(7, 'ef7e0636-c186-44b6-9346-02547e38ad52', 'Packaged TIA', '', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(8, 'fa7f0100-561a-43e7-8a7f-87a9897f2121', 'Packaged Training', '', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(9, 'd466b96f-a703-4ddb-850b-9438ef25c638', 'Power Launch', '', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(10, '0160222c-742e-41f7-b3e3-49b362d15d46', 'Release Management Services', '', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(11, '21f89651-d9cc-4c6d-aa6d-66e6a526f4d1', 'Packaged Integration', '', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(12, '0049924e-5c66-45da-a523-9a7f424e3ade', 'Packaged Product Migration', '', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(13, 'bda7c28e-e6c1-4709-bedd-ceb4f40aeaef', 'Packaged Data Migration', '', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(14, '319c2cca-6ec8-45bf-9ff1-da0605046fa1', 'Proven', '', '2025-09-30 17:07:30', '2025-09-30 13:07:30', 8, 'active'),
(15, '88bf51d7-bdad-49b8-82d1-00bddd7906c2', 'Packaged Ground to Cloud', '', '2025-09-30 17:08:09', '2025-09-30 13:08:09', 8, 'active'),
(16, '7fe1cbe4-35df-47cb-8f9e-b57dacb5fda3', 'Re-Implementation', '', '2025-09-30 17:08:38', '2025-09-30 13:08:38', 8, 'active');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`brand_id`),
  ADD UNIQUE KEY `type_uuid` (`brand_uuid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `brand_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
