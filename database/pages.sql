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
-- Table structure for table `pages`
--

CREATE TABLE `pages` (
  `page_id` bigint(20) NOT NULL,
  `page_uuid` char(36) DEFAULT NULL,
  `page_title` varchar(255) NOT NULL,
  `page_leadtext` text DEFAULT NULL,
  `page_description` text NOT NULL,
  `page_banner` text DEFAULT NULL,
  `page_iframe` text DEFAULT NULL,
  `page_added` timestamp NULL DEFAULT NULL,
  `page_updated` timestamp NOT NULL DEFAULT current_timestamp(),
  `added_by` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pages`
--

INSERT INTO `pages` (`page_id`, `page_uuid`, `page_title`, `page_leadtext`, `page_description`, `page_banner`, `page_iframe`, `page_added`, `page_updated`, `added_by`) VALUES
(1, '4d107107-dcff-4f', 'DPS Services Hub', NULL, '<p>Welcome to the Services Hub - your one-stop shop for all things DPS. Whether you\'re part of our team or another business unit within Deltek, you\'ll find everything you need to know right here.</p>', '67f765fd2e5ef_media.png', '', '2025-04-08 01:54:37', '2025-04-08 07:54:37', 1),
(2, '45cea26f-82be-48b6-b14d-a780072395b8', 'Overview', NULL, '<p>Compare the artefacts available for each of our product offerings - by stage and by deliverable. Our goal is to rationalize our packages, to reduce the number of unique documents and to create global tools and artefacts.</p>', '', 'https://services-hub.deltek.com/iframe/overview.html', '2025-04-28 05:20:33', '2025-04-28 11:20:33', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`page_id`),
  ADD UNIQUE KEY `type_uuid` (`page_uuid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `pages`
--
ALTER TABLE `pages`
  MODIFY `page_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
