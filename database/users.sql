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
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` bigint(20) NOT NULL,
  `uuid` char(36) DEFAULT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `usertype` enum('admin','editor','user') NOT NULL DEFAULT 'user',
  `user_status` enum('active','inactive','deleted') NOT NULL DEFAULT 'active',
  `added_by` int(11) NOT NULL DEFAULT 0,
  `user_added` timestamp NULL DEFAULT NULL,
  `user_updated` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_login` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `uuid`, `username`, `password`, `usertype`, `user_status`, `added_by`, `user_added`, `user_updated`, `last_login`) VALUES
(1, 'd013e89c-8b61-416f-86a1-0daa4a6a256f', 'Admin', '$2y$10$AICBkt91CTErSwVitJ5T.uUAV2zv8xpKBcNzaAeM8X4DWaLAqTuzK', 'admin', 'active', 0, NULL, '2025-04-28 08:40:30', '2025-12-04 23:57:06'),
(4, '72030692-3f65-4ed7-a921-6ee4dacc17d2', 'testadmin', '$2y$10$o.nbVnYSoIHFjo0cGoQZduavvV3kjXelEvzeQdKE4UDxpd.CjhqBy', 'admin', 'deleted', 1, '2025-04-29 02:05:54', '2025-04-28 22:05:54', NULL),
(5, '56ab6a9f-3450-4d98-8276-35af83ad9885', 'testeditor', '$2y$10$590.klRaKW0rET4p7lDdouI9xcT4Rrq2fkkmsWvWqLfEqugIMoMoW', 'editor', 'deleted', 4, '2025-04-29 02:06:48', '2025-04-28 22:06:48', NULL),
(6, 'd5742ca8-495d-46d3-b2b9-ee26da582ee6', 'Mitch', '$2y$10$aLB2AXfzaj/PsLO/Mg90a.HymFDl65bU5pvMmbP45TTclFz1rQvum', 'admin', 'active', 3, '2025-04-29 10:18:33', '2025-04-29 06:18:33', '2025-11-19 06:27:42'),
(7, 'f434c012-4a41-4451-b935-210bfc6e9825', 'matstest', '$2y$10$OeOdabau57GXdeFXP3si2uVA8dPybRmnYcfhSiBxIpotQgLSLY7mu', 'editor', 'deleted', 1, '2025-04-30 09:45:34', '2025-04-30 05:45:34', '2025-04-30 03:57:45'),
(8, '089ff525-9c9e-47bd-b0b3-e23fc12519ac', 'Xanthe', '$2y$10$R2KNDo14xFxOW69ymqgGdO.7V6RgvZK30VRGbMyjEBg.whEFrWVSK', 'admin', 'active', 1, '2025-05-10 13:08:04', '2025-05-10 09:08:04', '2025-11-28 06:40:49'),
(9, 'fea508e4-0437-4b04-8736-dd52901dbd85', 'Mats', '$2y$10$w9fKIgnD.c4EN0WMNTB23eFHngN6EzpB.Q.bj3u5FyHkcQT/UXyia', 'admin', 'deleted', 1, '2025-05-10 13:08:29', '2025-05-10 09:08:29', '2025-07-29 06:16:35'),
(10, 'fc3469cb-a572-4848-b78a-5413283bfdbf', 'Graf', '$2y$10$WNnS7nVWQhLIt367IonFHOEhdejfM5/4zWnWyrDE2cMASM2S6sfAa', 'admin', 'active', 1, '2025-05-10 13:09:05', '2025-05-10 09:09:05', NULL),
(11, '954bc912-6159-4288-837d-6c4a73243691', 'Chris', '$2y$10$uYTYo.LU8t4KHW16gqz8uuKF6uwMWJW2MkrFvGqnkzGe4.NtKo6Ke', 'admin', 'active', 1, '2025-05-10 13:09:19', '2025-05-10 09:09:19', '2025-09-12 05:47:55'),
(12, 'fe6e19b6-ab5d-4b4c-b79b-aa994fc2bc07', 'JamesC', '$2y$10$FKapGdqMhUNk24myBWB0jONHmK8RbrdQzA/hxKI8Ks9x.Xhlzjx/a', 'admin', 'active', 8, '2025-09-15 17:32:11', '2025-09-15 13:32:11', '2025-11-25 12:43:38');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `uuid` (`uuid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
