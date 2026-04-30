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
-- Table structure for table `members`
--

CREATE TABLE `members` (
  `member_id` bigint(20) NOT NULL,
  `member_name` varchar(255) NOT NULL,
  `member_type` enum('accountable leader','pm','pmo owner','consulting owner') DEFAULT NULL,
  `member_added` timestamp NULL DEFAULT NULL,
  `member_updated` timestamp NOT NULL DEFAULT current_timestamp(),
  `added_by` int(11) NOT NULL DEFAULT 0,
  `member_status` enum('active','inactive','deleted') NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `members`
--

INSERT INTO `members` (`member_id`, `member_name`, `member_type`, `member_added`, `member_updated`, `added_by`, `member_status`) VALUES
(1, 'Cha Ogalino', 'pmo owner', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(2, 'Irene Dragoo', 'consulting owner', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(3, 'Kirsten Herd', 'accountable leader', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(4, 'Cha Ogalino', 'pm', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(5, 'Chris Tully', 'pmo owner', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(6, 'Chris Tully', 'consulting owner', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(7, 'Chris Tully', 'accountable leader', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(8, 'Chris Tully', 'pm', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(10, 'Lars Ostergaard Jensen', 'consulting owner', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(11, 'Russell Clark', 'accountable leader', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(13, 'Jan Soeberg', 'consulting owner', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(14, 'Jan Soeberg', 'accountable leader', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(15, 'Jens Wandler', 'consulting owner', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(17, 'James Lawrence', 'consulting owner', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(18, 'James Lawrence', 'accountable leader', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(20, 'Derek Wilson', 'consulting owner', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(21, 'Derek Wilson', 'accountable leader', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(22, 'Harry Koudijs', 'pmo owner', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(23, 'Morten Nielsen', 'consulting owner', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(24, 'Trond Leganger', 'accountable leader', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(25, 'Harry Koudijs', 'pm', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(26, 'Borge Nordhei', 'consulting owner', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(27, 'Jacco Rietveld', 'consulting owner', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(28, 'Matthan De Boom', 'accountable leader', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(29, 'Robert Glimmerud', 'consulting owner', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(30, 'Brad Clearly', 'consulting owner', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(31, 'Brad Clearly', 'accountable leader', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(32, 'Xanthe Poole Garcia', 'pmo owner', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(33, 'Rune Kristensen', 'consulting owner', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(34, 'Xanthe Poole Garcia', 'pm', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(35, 'Andrea Young', 'pmo owner', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(36, 'Sonny Parungao', 'consulting owner', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(37, 'Matt Glover', 'accountable leader', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(38, 'Andrea Young', 'pm', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(39, 'Andrea Young', 'consulting owner', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(40, 'Treb Cabrera', 'pmo owner', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(41, 'Oliver Guilliatt', 'consulting owner', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(42, 'Oliver Guilliatt', 'accountable leader', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(43, 'Maria Rehnvall', 'pm', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(44, 'James Weiner', 'consulting owner', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(45, 'Treb Cabrera', 'pm', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(46, 'Roza Kryzhanovska', 'pmo owner', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(47, 'Roza Kryzhanovska', 'consulting owner', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(48, 'Roza Kryzhanovska', 'accountable leader', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(49, 'Roza Kryzhanovska', 'pm', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(50, 'Jay Humarang', 'pmo owner', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(51, 'Zora Wong', 'consulting owner', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(52, 'Patrick Robey', 'consulting owner', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(53, 'Steve Hood', 'consulting owner', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(54, 'Matthew Brown', 'consulting owner', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(55, 'Scarlet Faith Toledo', 'pmo owner', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(56, 'Andrew Sam', 'consulting owner', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(57, 'Scarlet Faith Toledo', 'pm', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(58, 'Maria Rehvall', 'pmo owner', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(59, 'Brian Boejden', 'consulting owner', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(60, 'Rune Kristensen', 'accountable leader', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(61, 'Maria Rehvall', 'pm', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(62, 'Natalie Hart', 'pmo owner', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(63, 'Kalina Goff', 'consulting owner', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(64, 'Matt James\r\n', 'consulting owner', '2025-05-01 20:39:28', '2025-05-01 16:39:28', 1, 'active'),
(65, 'Lars Ostergaard Jensen', 'accountable leader', '2025-05-02 12:14:49', '2025-05-02 08:14:49', 1, 'active'),
(66, 'Carsten Elvers', 'accountable leader', '2025-05-02 12:15:50', '2025-05-02 08:15:50', 1, 'active'),
(67, 'Carsten Elvers', 'consulting owner', '2025-05-02 12:15:50', '2025-05-02 08:15:50', 1, 'active'),
(68, 'James Weiner', 'accountable leader', '2025-05-03 13:54:58', '2025-05-03 09:54:58', 1, 'active'),
(69, 'Maria Rehnvall', 'pmo owner', '2025-05-10 14:14:27', '2025-05-10 10:14:27', 9, 'active'),
(74, 'Carsten Elvers', 'pmo owner', '2025-05-14 16:49:28', '2025-05-14 12:49:28', 9, 'active'),
(75, 'Brad Clearly', 'pmo owner', '2025-05-27 12:15:20', '2025-05-27 08:15:20', 6, 'active'),
(76, 'Bernie Hall\r\n', 'accountable leader', '2025-06-03 13:01:33', '2025-06-03 09:01:33', 9, 'active'),
(77, 'Jay Humarang\r\n', 'pmo owner', '2025-06-03 13:01:33', '2025-06-03 09:01:33', 9, 'active'),
(78, 'Kimberley Clarson', 'pmo owner', '2025-06-13 15:47:46', '2025-06-13 11:47:46', 8, 'active'),
(79, 'Joy Lowe', 'pmo owner', '2025-09-30 17:11:07', '2025-09-30 13:11:07', 8, 'active'),
(80, 'TBC', 'consulting owner', '2025-09-30 17:11:07', '2025-09-30 13:11:07', 8, 'active'),
(81, 'TBC', 'accountable leader', '2025-09-30 17:12:25', '2025-09-30 13:12:25', 8, 'active'),
(82, 'Tracy Peets', 'consulting owner', '2025-11-06 21:47:03', '2025-11-06 16:47:03', 8, 'active');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`member_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `members`
--
ALTER TABLE `members`
  MODIFY `member_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=83;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
