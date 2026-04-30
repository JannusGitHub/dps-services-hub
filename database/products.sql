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
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` bigint(20) NOT NULL,
  `product_uuid` char(36) DEFAULT NULL,
  `product_name` varchar(255) NOT NULL,
  `logo` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `product_uuid`, `product_name`, `logo`) VALUES
(1, '386dbd0e-20b7-49ab-8037-4af53eb95ba2', 'Ajera', '681213383a4a5_ajera.png'),
(2, 'faf4cb04-2830-4c80-a49b-727883595d00', 'Costpoint', '68121342edf7f_costpoint.png'),
(3, '956a9b4e-5f1f-4783-9812-fb6606ae0ba0', 'Maconomy', '6812134d1ad75_maconomy.png'),
(4, 'cfdfdcb1-a748-4647-a569-ae478524c8cb', 'PIM', '68121355cf6ec_pim.png'),
(5, 'f48f9685-fdc5-4e64-88a1-2c1a22e7adcc', 'Talent', '6812135eee13a_talent.png'),
(6, 'ae61a440-e76a-4175-9a3c-ac1aad384580', 'Vantagepoint', '681213689d99d_vantagepoint.png'),
(7, '3c7ee8e9-97c5-400c-8a09-5c6603b75fcf', 'WorkBook', '68121372716a7_workbook.png');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`),
  ADD UNIQUE KEY `product_uuid` (`product_uuid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
