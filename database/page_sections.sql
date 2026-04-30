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
-- Table structure for table `page_sections`
--

CREATE TABLE `page_sections` (
  `section_id` bigint(20) NOT NULL,
  `section_uuid` char(36) DEFAULT NULL,
  `page_id` int(11) NOT NULL DEFAULT 0,
  `section_title` varchar(255) NOT NULL,
  `section_image` text DEFAULT NULL,
  `section_description` text NOT NULL,
  `section_added` timestamp NULL DEFAULT NULL,
  `section_updated` timestamp NOT NULL DEFAULT current_timestamp(),
  `added_by` int(2) NOT NULL DEFAULT 0,
  `status` enum('active','inactive','deleted') NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `page_sections`
--

INSERT INTO `page_sections` (`section_id`, `section_uuid`, `page_id`, `section_title`, `section_image`, `section_description`, `section_added`, `section_updated`, `added_by`, `status`) VALUES
(18, '6fa8da67-70fd-47', 1, 'Services Catalog', '', '<p>This catalog is a key component of our joint \'Go-To-Market\' strategy, bridging the gap between Product, Sales and Services to ensure consistent alignment and messaging. By providing a detailed overview of our service offerings, the Services Catalog enhances visibility and effectiveness in customer-facing initiatives. It serves as a valuable resource for both our team and our clients, streamlining the process of discovering and utilizing our innovative solutions.</p>', '2025-04-10 00:56:10', '2025-04-10 06:56:10', 1, 'active'),
(19, '0a4da381-324f-4c', 1, 'News and Announcements', '', '', '2025-04-10 01:40:16', '2025-04-10 07:40:16', 1, 'active'),
(20, '997539f5-147a-4a', 1, 'Explore More', '', '', '2025-04-10 07:12:18', '2025-04-10 13:12:18', 1, 'active');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `page_sections`
--
ALTER TABLE `page_sections`
  ADD PRIMARY KEY (`section_id`),
  ADD UNIQUE KEY `product_uuid` (`section_uuid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `page_sections`
--
ALTER TABLE `page_sections`
  MODIFY `section_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
