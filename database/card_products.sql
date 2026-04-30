-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 29, 2026 at 05:11 PM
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
-- Table structure for table `card_products`
--

CREATE TABLE `card_products` (
  `id` bigint(20) NOT NULL,
  `card_id` bigint(20) NOT NULL,
  `product_id` bigint(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `card_products`
--

INSERT INTO `card_products` (`id`, `card_id`, `product_id`, `created_at`) VALUES
(2, 55, 1, '2026-04-29 04:29:42'),
(3, 56, 2, '2026-04-29 04:29:42'),
(5, 57, 3, '2026-04-29 06:15:02'),
(6, 58, 1, '2026-04-29 06:16:45'),
(7, 58, 2, '2026-04-29 06:16:45'),
(8, 58, 3, '2026-04-29 06:16:45'),
(23, 59, 5, '2026-04-29 08:08:02'),
(32, 60, 4, '2026-04-29 08:34:59'),
(33, 60, 5, '2026-04-29 08:34:59');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `card_products`
--
ALTER TABLE `card_products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_card_product` (`card_id`,`product_id`),
  ADD KEY `idx_card_id` (`card_id`),
  ADD KEY `idx_product_id` (`product_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `card_products`
--
ALTER TABLE `card_products`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `card_products`
--
ALTER TABLE `card_products`
  ADD CONSTRAINT `card_products_ibfk_1` FOREIGN KEY (`card_id`) REFERENCES `cards` (`card_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `card_products_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
