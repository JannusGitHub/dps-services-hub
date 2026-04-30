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
-- Table structure for table `packages`
--

CREATE TABLE `packages` (
  `package_id` bigint(20) NOT NULL,
  `package_uuid` char(36) DEFAULT NULL,
  `package_name` varchar(255) NOT NULL,
  `package_brand` int(11) NOT NULL,
  `package_product` int(11) NOT NULL DEFAULT 0,
  `package_flyer` text DEFAULT NULL,
  `package_artefact` text DEFAULT NULL,
  `package_added` timestamp NULL DEFAULT NULL,
  `package_updated` timestamp NOT NULL DEFAULT current_timestamp(),
  `added_by` int(11) NOT NULL DEFAULT 0,
  `package_status` enum('active','inactive','deleted') NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `packages`
--

INSERT INTO `packages` (`package_id`, `package_uuid`, `package_name`, `package_brand`, `package_product`, `package_flyer`, `package_artefact`, `package_added`, `package_updated`, `added_by`, `package_status`) VALUES
(1, '2892f48b-c908-475d-8f68-9d0cf67f5517', 'AJ Packaged Optimization', 1, 1, 'https://delteko365.sharepoint.com/:b:/s/DPSServicesCatalogue-MasterArtefacts-ServicesSalesMaterial/EWwxtpbHCPJJiL7e6zCvrqQBS8QJKsYcH505e3_C3XKCBw?e=8h0OOs', 'AJ-Packaged-Optimization.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(2, '0d4ddbaf-da23-47c9-9a4c-d343f75eafa7', 'AJ Quick Launch NA', 2, 1, 'https://delteko365.sharepoint.com/:b:/s/DPSServicesCatalogue-MasterArtefacts-ServicesSalesMaterial/EbsO6Brpr9BGmekh8St5lpgB87uRouthMN7EFU6oyQPLaw?e=XSAYOZ', 'AJ-Quick-Launch-NA.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(3, '7d7d51ba-f6dc-4e0c-9510-8b053cd09737', 'CP Services Advisory Credits', 3, 2, 'https://delteko365.sharepoint.com/:b:/s/DPSServicesCatalogue-MasterArtefacts-ServicesSalesMaterial/EcD9G9Qi3xJCiIn4ucwFZEkBVTtyz2sdCcMpqBFNxRynQg?e=lNqd36', 'CP-Services-Advisory-Credits.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(4, 'f4906178-b4d5-4b2a-b0c0-66c3f13296f3', 'MAC Maintenance Subscriptions Services', 4, 3, '', 'MAC-Maintenance-Subscriptions-Services.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(5, 'f6f6c1f9-03a7-44d2-b12d-a575d543e818', 'MAC Managed Services Non Deltek Cloud', 5, 3, '', 'MAC-Managed-Services-Non-Deltek-Cloud.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(6, '3098667a-30c2-4f02-ab75-7098c0a1beb9', 'MAC Packaged Extension CAMT.053', 6, 3, NULL, 'MAC-Packaged-Extension-CAMT.053.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(7, 'a6ab9957-a914-4152-b7e1-e13137f91e85', 'MAC Packaged Optimization', 1, 3, 'https://delteko365.sharepoint.com/:b:/s/DPSServicesCatalogue-MasterArtefacts-ServicesSalesMaterial/EZVI16T9EvhKghQtK-S-3KMB3UMBw_Q2msk_LOiGCZyjdA?e=53tpUS', 'MAC-Packaged-Optimization.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(8, 'a6cf21e0-6990-48ab-bb74-623c34d945c8', 'MAC Packaged TIA Upgrade', 7, 3, '', 'MAC-Packaged-TIA-Upgrade.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(9, 'd6d109dc-b3e6-42f1-bfad-941c890fc578', 'MAC Packaged Training Extender Training', 8, 3, '', 'MAC-Packaged-Training-Extender-Training.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(10, '89015cfc-3097-475e-b1e3-37aa5a02bb75', 'MAC Packaged Training Print Layout Training', 8, 3, '', 'MAC-Packaged-Training-Print-Layout-Training.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(11, '065c5e4c-177b-408d-97e4-b2a2b70dfb76', 'MAC Packaged Training Web Client Training', 8, 3, '', 'MAC-Packaged-Training-Web-Client-Training.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(12, '824eb999-b386-4c0a-8f85-57c1824c9f18', 'MAC Power Launch CPA', 9, 3, '', 'MAC-Power-Launch-CPA.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'deleted'),
(13, '245b4f08-a842-4125-854e-8b5d83fb59aa', 'MAC Power Launch Legal', 9, 3, '', 'MAC-Power-Launch-Legal.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(14, '0d0760cb-d6e6-48c7-9946-13522a479e1e', 'MAC Power Launch Professional Services', 9, 3, '', 'MAC-Power-Launch-Professional-Services.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(15, 'a61d5817-5dfb-4cc2-9024-3979db9069f6', 'MAC Quick Launch DFME', 2, 3, 'https://delteko365.sharepoint.com/:b:/s/ServicesCatalogue-MasterArtefacts-MacQuickLaunch/EXMN3zgk9WdAkIRJOL5D6TYBGHOEC3xOJKJAItIyXr8CZg?e=uqtuBO', 'MAC-Quick-Launch-DFME.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(16, '71e80e46-62b3-42ad-b8be-81230c2dbac1', 'MAC Quick Launch DFME GE', 2, 3, '', 'MAC-Quick-Launch-DFME-GE.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'deleted'),
(17, 'e6bd6340-d994-43e5-abdc-1bc602aefc39', 'MAC Release Management Services', 10, 3, '', 'MAC-Release-Management-Services.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(18, '1492b109-5cd4-4c74-9eb6-c67a5b050b44', 'MAC Services Advisory Credits', 3, 3, 'https://delteko365.sharepoint.com/:b:/s/DPSServicesCatalogue-MasterArtefacts-ServicesSalesMaterial/EcD9G9Qi3xJCiIn4ucwFZEkBVTtyz2sdCcMpqBFNxRynQg?e=lNqd36', 'MAC-Services-Advisory-Credits.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(19, '3d829b03-2914-4ac9-91b1-46cc9bde5e15', 'PIM Packaged Optimization', 1, 4, 'https://delteko365.sharepoint.com/:b:/s/DPSServicesCatalogue-MasterArtefacts-ServicesSalesMaterial/EUkXaXdA9OVEmgEZR8pOEKMBUPGcL6EGiMUm8taQr7JmAA?e=nT2BYy', 'PIM-Packaged-Optimization.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(20, 'df31d9de-9f3f-48a9-ba92-e8718e66e498', 'PIM Packaged TIA', 7, 4, '', '404-missing-content.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(21, 'f8406b1a-2445-4fdf-b56b-30e31b586877', 'PIM Quick Launch Email Only', 2, 4, 'https://delteko365.sharepoint.com/:b:/s/DPSServicesCatalogue-MasterArtefacts-ServicesSalesMaterial/EVuPPeQLFV9HqOkCJPI6-88Bu0ZboW7Cq2zHAW5vq1875g?e=qzFWPC', 'PIM-Quick-Launch-Email-Only.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(22, '87788c09-609e-4dec-a6ee-b017f06a0e88', 'PIM Quick Launch ERP Integrated', 2, 4, 'https://delteko365.sharepoint.com/:b:/s/DPSServicesCatalogue-MasterArtefacts-ServicesSalesMaterial/EVuPPeQLFV9HqOkCJPI6-88Bu0ZboW7Cq2zHAW5vq1875g?e=qzFWPC', 'PIM-Quick-Launch-ERP-Integrated.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(23, 'c8ae9527-0f99-4741-8e6e-4861f52e287f', 'PIM Quick Launch Standalone', 2, 4, 'https://delteko365.sharepoint.com/:p:/s/DPSServicesCatalogue-MasterArtefacts-ServicesSalesMaterial/EUkNE-5OgXNIkDm2pVVrV3QBPC0Y7doZdu9AnhdDehxE4g?e=Y7ls6p', 'PIM-Quick-Launch-Standalone.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(24, '038042bd-f26c-4ad4-b9a5-4f24e9dd8a78', 'TM Packaged Extension API Data Export', 6, 5, NULL, 'TM-Packaged-Extension-API-Data-Export.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(25, '7c376f81-e1a9-4d8e-be73-7e952224bc03', 'TM Packaged Extension API Data Import', 6, 5, NULL, 'TM-Packaged-Extension-API-Data-Import.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(26, '0acc4903-53fe-40cd-9659-2017c7e0263a', 'TM Packaged Extension API Job Feed in XML', 6, 5, NULL, 'TM-Packaged-Extension-API-Job-Feed-in-XML.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(27, '4728e637-2532-4533-8735-fc7020030454', 'TM Packaged Extension Data Export-Import', 6, 5, NULL, 'TM-Packaged-Extension-Data-Export-Import.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(28, '3f7a7c01-8409-4452-88ab-e9b2ede319c9', 'TM Packaged Optimization', 1, 5, 'https://delteko365.sharepoint.com/:b:/s/DPSServicesCatalogue-MasterArtefacts-ServicesSalesMaterial/EZ2Wm50xi0xBtxxcXwuuueUBe2WPHsf4ozxvNVq0Q73oEg?e=EDifZN', 'TM-Packaged-Optimization.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(29, 'cd19b3d6-8ae6-4ff6-a5f3-b74334a52939', 'TM Quick Launch ERP', 2, 5, 'https://delteko365.sharepoint.com/:b:/s/DPSServicesCatalogue-MasterArtefacts-ServicesSalesMaterial/EZW027GAhtJMnCuETIThxTkByDoe0nHpubd97wXNzTE4Cg?e=rMzNgw', 'TM-Quick-Launch-ERP.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(30, '2db48a78-e04f-4d9f-97c0-47c54a0d50d7', 'TM Quick Launch Self-Led', 2, 5, 'https://delteko365.sharepoint.com/sites/DPSServicesCatalogue-MasterArtefacts-ServicesSalesMaterial/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FDPSServicesCatalogue%2DMasterArtefacts%2DServicesSalesMaterial%2FShared%20Documents%2FCustomer%20Flyers%2FDeltekTalent%2DQuickLaunchOverview%2Epdf&parent=%2Fsites%2FDPSServicesCatalogue%2DMasterArtefacts%2DServicesSalesMaterial%2FShared%20Documents%2FCustomer%20Flyers&p=true&ga=1', 'TM-Quick-Launch-Self-Led.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'deleted'),
(31, '1cc74962-3b5a-45c2-8e44-bb716a2de292', 'VP Packaged Extension CABI', 6, 6, 'https://delteko365.sharepoint.com/:b:/s/DPSServicesCatalogue-MasterArtefacts-ServicesSalesMaterial/ET4kKMQ0UIdMpKWbd2VBq7EBx-Y6LLEkPUTuvMdfHDAdKg?e=Gf66Ho', 'VP-Packaged-Extension-CABI-Template.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(32, 'd25674bb-8e2b-4f49-96c6-0be205203b0c', 'VP Packaged Extension MSA', 6, 6, 'https://delteko365.sharepoint.com/:p:/s/DPSServicesCatalogue-MasterArtefacts-ServicesSalesMaterial/EVE4IeXVCSVGsMyjD4Fke_sBP1RJguv-lhPCjUpRFp6-nQ?e=lQtckp', 'VP-Packaged-Extension-MSA.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(33, '7373218f-5233-46ec-86e6-e5e0f771ddd3', 'VP Packaged Extension MSA &amp; CRM Add On', 6, 6, 'https://delteko365.sharepoint.com/:p:/s/DPSServicesCatalogue-MasterArtefacts-ServicesSalesMaterial/EVE4IeXVCSVGsMyjD4Fke_sBP1RJguv-lhPCjUpRFp6-nQ?e=lQtckp', 'VP-Packaged-Extension-MSA-&amp;-CRM-Add-On.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(34, '5ef8c0a3-940b-476b-9b36-40c8a50e00df', 'VP Packaged Extension MSA CRM Only', 6, 6, 'https://delteko365.sharepoint.com/:p:/s/DPSServicesCatalogue-MasterArtefacts-ServicesSalesMaterial/EVE4IeXVCSVGsMyjD4Fke_sBP1RJguv-lhPCjUpRFp6-nQ?e=lQtckp', 'VP-Packaged-Extension-MSA-CRM-Only.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(35, 'c6c3fe5c-1e6d-4cca-8ee2-97e6385dd36c', 'VP Packaged Integration E Invoicing with EY', 11, 6, 'https://delteko365.sharepoint.com/:b:/s/DPSServicesCatalogue-MasterArtefacts-ServicesSalesMaterial/ERRQ_4WNsx1GqNGkdbT4mFwBd9tZraecee7HiiG-FucJiA?e=Konrfh', 'VP-Packaged-Integration-E-Invoicing-with-EY.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(36, '48128eac-ce5a-49bf-a37a-475983d8494e', 'VP Packaged Optimization Full ', 1, 6, 'https://delteko365.sharepoint.com/:b:/s/DPSServicesCatalogue-MasterArtefacts-ServicesSalesMaterial/Echl9ToTJbFAjGbTIdBBCHgBo9yuAXcbER2c5kXmr9hx3g?e=z8c0I3', 'VP-Packaged-Optimization.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(37, '97e51eb3-9731-4c89-b074-9012cd64d76c', 'VP Packaged Product Migration Packaged Data Extract PIM to VP', 12, 6, 'https://delteko365.sharepoint.com/:b:/s/DPSServicesCatalogue-MasterArtefacts-ServicesSalesMaterial/EQCYPmOQoxBMm-Nb8UE-aBQBM_1ZtXPl3_nkh8uVRtF-IQ?e=XdJDRP', 'VP-Packaged-Product-Migration-PIM-to-VP.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(38, '450f941c-ba36-472c-92f4-7632a4999c65', 'VP Packaged Product Migration Packaged Data Extract PIM to VP&amp;PIM', 12, 6, 'https://delteko365.sharepoint.com/:b:/s/DPSServicesCatalogue-MasterArtefacts-ServicesSalesMaterial/EQCYPmOQoxBMm-Nb8UE-aBQBM_1ZtXPl3_nkh8uVRtF-IQ?e=XdJDRP', 'VP-Packaged-Product-Migration-PIM-to-VP&amp;PIM.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(39, 'df9546d5-0e08-42c8-ba5a-755ca79fe77b', 'VP Packaged Product Migration Vision to VP ViP Basic Upgrade', 12, 6, 'https://delteko365.sharepoint.com/:b:/s/DPSServicesCatalogue-MasterArtefacts-ServicesSalesMaterial/EdeSs6elKv1Pm_tYiIC6av0BvrepM8vARUg8xZExPlii6Q?e=uwMHek', 'VP-Packaged-Product-Migration-Vision-to-VP-ViP-Basic-Upgrade.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(40, 'b270d95b-5dd2-488d-8a3c-519a4a7341ab', 'VP Packaged Product Migration Vision to VP ViP Enterprise Upgrade', 12, 6, 'https://delteko365.sharepoint.com/:b:/s/DPSServicesCatalogue-MasterArtefacts-ServicesSalesMaterial/EdeSs6elKv1Pm_tYiIC6av0BvrepM8vARUg8xZExPlii6Q?e=uwMHek', 'VP-Packaged-Product-Migration-Vision-to-VP-ViP-Enterprise-Upgrade.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(41, '751a0b18-267f-4e1e-9dc2-9220da77e54c', 'VP Packaged Product Migration Vision to VP ViP Plus Upgrade', 12, 6, 'https://delteko365.sharepoint.com/:b:/s/DPSServicesCatalogue-MasterArtefacts-ServicesSalesMaterial/EdeSs6elKv1Pm_tYiIC6av0BvrepM8vARUg8xZExPlii6Q?e=uwMHek', 'VP-Packaged-Product-Migration-Vision-to-VP-ViP-Plus-Upgrade.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(42, '277328f2-e0f0-4fb7-9cc4-e685673e505e', 'VP Power Launch AUS PSA', 9, 6, 'https://delteko365.sharepoint.com/:p:/s/DPSServicesCatalogue-MasterArtefacts-ServicesSalesMaterial/EVu9jhblr95CjG2cZqy2xRQBeRgypwHSrqs8Tt9D-2Iz_g?e=uOQQlS', 'VP-Power-Launch-AUS-PSA.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(43, '87ad728f-b841-4a75-834a-e208254f4562', 'VP Power Launch NA Full Suite', 9, 6, 'https://delteko365.sharepoint.com/:b:/s/DPSServicesCatalogue-MasterArtefacts-ServicesSalesMaterial/EaQkH7ylETdEmLjMwTAhQFgBrIXraEviPDlTvPhoxZeTmg?e=Lr8eRl', 'VP-Power-Launch-NA-Full-Suite.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(44, '70f9a280-a350-4e5f-b141-fa2bdad15b04', 'VP Power Launch UK Full Suite', 9, 6, 'https://delteko365.sharepoint.com/:b:/s/DPSServicesCatalogue-MasterArtefacts-ServicesSalesMaterial/EaQkH7ylETdEmLjMwTAhQFgBrIXraEviPDlTvPhoxZeTmg?e=Lr8eRl', 'VP-Power-Launch-UK-Full-Suite.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(45, 'a75544f6-3c31-466f-bb6d-22e36a6ff963', 'VP Power Launch UK PSA', 9, 6, 'https://delteko365.sharepoint.com/:b:/s/DPSServicesCatalogue-MasterArtefacts-ServicesSalesMaterial/EaQkH7ylETdEmLjMwTAhQFgBrIXraEviPDlTvPhoxZeTmg?e=Lr8eRl', 'VP-Power-Launch-UK-PSA.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(46, '8ac925dc-698b-488d-905b-dfae4508eab3', 'VP Quick Launch NA', 2, 6, 'https://delteko365.sharepoint.com/:b:/s/DPSServicesCatalogue-MasterArtefacts-ServicesSalesMaterial/ETewXfPGhwpNq0QJ20Z6U0ABUa7DNJAvFMKgy32E436nsQ?e=UUobgc', 'VP-Quick-Launch-NA.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(47, '37a8842a-5514-4277-8e0c-da3e66d7e8ad', 'VP Services Advisory Credits', 3, 6, 'https://delteko365.sharepoint.com/:b:/s/DPSServicesCatalogue-MasterArtefacts-ServicesSalesMaterial/EcD9G9Qi3xJCiIn4ucwFZEkBVTtyz2sdCcMpqBFNxRynQg?e=lNqd36', 'VP-Services-Advisory-Credits.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(48, '4bae0642-2fa9-4a90-9584-85566e2cb504', 'WB Packaged Optimization', 1, 7, 'https://delteko365.sharepoint.com/:b:/s/DPSServicesCatalogue-MasterArtefacts-ServicesSalesMaterial/Eaump8fByulHsgwJoB4quTABkGYZMIhsiGtQCb5lCoIcPg?e=eSPnO2', 'WB-Packaged-Optimization.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(49, '93592695-ca11-412d-b441-43a2b6bb12c8', 'WB Power Launch APAC Front Office', 9, 7, 'https://delteko365.sharepoint.com/:b:/s/DPSServicesCatalogue-MasterArtefacts-ServicesSalesMaterial/ERsMdQBpus9LvQcNiqyKoo4BmOInOxzU6VhYzrkjVLFi4w?e=jqrcxX', 'WB-Power-Launch-APAC-Front-Office.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(50, '27b0647c-6cdd-4678-97fd-725c75582cd0', 'WB Power Launch APAC Full Suite', 9, 7, 'https://delteko365.sharepoint.com/:b:/s/DPSServicesCatalogue-MasterArtefacts-ServicesSalesMaterial/ERsMdQBpus9LvQcNiqyKoo4BmOInOxzU6VhYzrkjVLFi4w?e=jqrcxX', 'WB-Power-Launch-APAC-Full-Suite.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(51, 'b963664e-83e3-459b-82ce-f3900805960b', 'WB Power Launch EU Front Office', 9, 7, 'https://delteko365.sharepoint.com/:b:/s/DPSServicesCatalogue-MasterArtefacts-ServicesSalesMaterial/ERsMdQBpus9LvQcNiqyKoo4BmOInOxzU6VhYzrkjVLFi4w?e=jqrcxX', 'WB-Power-Launch-EU-Front-Office.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(52, 'a7fe8288-479b-4d05-b38f-e431375a52f4', 'WB Power Launch EU Full Suite', 9, 7, 'https://delteko365.sharepoint.com/:b:/s/DPSServicesCatalogue-MasterArtefacts-ServicesSalesMaterial/ERsMdQBpus9LvQcNiqyKoo4BmOInOxzU6VhYzrkjVLFi4w?e=jqrcxX', 'WB-Power-Launch-EU-Full-Suite.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(53, 'aaf601e1-7c64-42a8-8a31-ce6961856c96', 'WB Power Launch NA Front Office', 9, 7, 'https://delteko365.sharepoint.com/:b:/s/DPSServicesCatalogue-MasterArtefacts-ServicesSalesMaterial/ERsMdQBpus9LvQcNiqyKoo4BmOInOxzU6VhYzrkjVLFi4w?e=jqrcxX', 'WB-Power-Launch-NA-Front-Office.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(54, '25c77f59-bc06-496d-b28a-05bddf665739', 'WB Power Launch NA Full Suite', 9, 7, 'https://delteko365.sharepoint.com/:b:/s/DPSServicesCatalogue-MasterArtefacts-ServicesSalesMaterial/ERsMdQBpus9LvQcNiqyKoo4BmOInOxzU6VhYzrkjVLFi4w?e=jqrcxX', 'WB-Power-Launch-NA-Full-Suite.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(55, '1792687b-26aa-4643-b366-5df91acba5e0', 'AJ Packaged Data Migration 3rd Party Migration', 13, 1, 'https://delteko365.sharepoint.com/:b:/s/DPSServicesCatalogue-MasterArtefacts-ServicesSalesMaterial/EbD8N-ujr8ZGqnvwQSlkLgUBBjh15pPeBKoF071XXvlHgw?e=suFdYJ', 'AJ-Packaged-Data-Migration-3rd-Party-Migration.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(56, 'b1d78d0a-a115-4e39-a4bd-3260bb2d8868', 'AJ Packaged Data Migration CSV Import', 13, 1, 'https://delteko365.sharepoint.com/:b:/s/DPSServicesCatalogue-MasterArtefacts-ServicesSalesMaterial/EbD8N-ujr8ZGqnvwQSlkLgUBBjh15pPeBKoF071XXvlHgw?e=suFdYJ', 'AJ-Packaged-Data-Migration-CSV-Import.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(57, 'f3454138-2433-469b-99f3-812f9012ab04', 'AJ Packaged Data Migration Legacy Deltek Migration', 13, 1, 'https://delteko365.sharepoint.com/:b:/s/DPSServicesCatalogue-MasterArtefacts-ServicesSalesMaterial/EbD8N-ujr8ZGqnvwQSlkLgUBBjh15pPeBKoF071XXvlHgw?e=suFdYJ', 'AJ-Packaged-Data-Migration-Legacy-Deltek-Migration.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(58, '874af986-4ee9-40ad-9251-db738939ac9d', 'AJ Packaged Data Migration Mergers &amp; Acquisitions', 13, 1, 'https://delteko365.sharepoint.com/:b:/s/DPSServicesCatalogue-MasterArtefacts-ServicesSalesMaterial/EbD8N-ujr8ZGqnvwQSlkLgUBBjh15pPeBKoF071XXvlHgw?e=suFdYJ', '404-missing-content.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(59, '947d4be0-75b5-4237-adde-e74d1c899058', 'TM Packaged Data Migration CSV Import', 13, 5, NULL, 'TM-Packaged-Data-Migration-CSV-Import.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(60, '26d44a07-84e7-498d-84c3-70a155a24696', 'VP Packaged Data Migration 3rd Party Migration', 13, 6, 'https://delteko365.sharepoint.com/:b:/s/DPSServicesCatalogue-MasterArtefacts-ServicesSalesMaterial/EXeMYllKBe5Lqbfg8QaiCx8BQhodrsPNFM822_MmDrXXOg?e=TAT24w', 'VP-Packaged-Data-Migration-3rd-Party-Migration.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(61, '1d270c7f-c276-4a2d-8872-0546e10c35e6', 'VP Packaged Data Migration CSV Import', 13, 6, 'https://delteko365.sharepoint.com/:b:/s/DPSServicesCatalogue-MasterArtefacts-ServicesSalesMaterial/EXeMYllKBe5Lqbfg8QaiCx8BQhodrsPNFM822_MmDrXXOg?e=TAT24w', 'VP-Packaged-Data-Migration-CSV-Import.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(62, '42d6f620-b788-4b03-8dc6-cd34ebeccafa', 'VP Packaged Data Migration Legacy Deltek Migration', 13, 6, 'https://delteko365.sharepoint.com/:b:/s/DPSServicesCatalogue-MasterArtefacts-ServicesSalesMaterial/EXeMYllKBe5Lqbfg8QaiCx8BQhodrsPNFM822_MmDrXXOg?e=TAT24w', 'VP-Packaged-Data-Migration-Legacy-Deltek-Migration.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(63, 'e4681b26-5a5f-4ebb-918c-ba13f04eed92', 'VP Packaged Data Migration Mergers &amp; Acquisitions', 13, 6, 'https://delteko365.sharepoint.com/:b:/s/DPSServicesCatalogue-MasterArtefacts-ServicesSalesMaterial/EXeMYllKBe5Lqbfg8QaiCx8BQhodrsPNFM822_MmDrXXOg?e=TAT24w', 'VP-Packaged-Data-Migration-Mergers-&amp;-Acquisitions.html', '2025-04-29 04:50:43', '2025-04-29 10:50:43', 1, 'active'),
(65, 'cc14b78f-3760-448e-855c-e1cddb30e864', 'x', 5, 3, '', '', '2025-05-13 08:23:03', '2025-05-13 04:23:03', 9, 'deleted'),
(66, '96aa5793-aa00-4d0f-a5b1-8a32be746a31', 'MAC Packaged TIA Migration', 7, 3, '', 'MAC-Packaged-TIA-Migration.html', '2025-05-14 16:49:28', '2025-05-14 12:49:28', 9, 'active'),
(67, '3edd6bc5-60e2-42c9-a8d9-941e8bc3e59f', 'VP Packaged Extension Timesheet Validation', 6, 6, 'https://delteko365.sharepoint.com/:b:/s/DPSServicesCatalogue-MasterArtefacts-ServicesSalesMaterial/EbmIPl9pSzBOq5Y4fXugKBsBvHtcRPuMG8Puom-EqlJOSg?e=ByqFER', 'VP-Packaged-Extension-Timesheet-Validation', '2025-09-16 12:15:53', '2025-09-16 08:15:53', 8, 'deleted'),
(68, 'd32c59a8-713b-4a8d-9595-ec7331528e83', 'VP Packaged Extension Timesheet Validation', 6, 6, 'https://delteko365.sharepoint.com/:b:/s/DPSServicesCatalogue-MasterArtefacts-ServicesSalesMaterial/EbmIPl9pSzBOq5Y4fXugKBsBvHtcRPuMG8Puom-EqlJOSg?e=5orTEG', 'VP-Packaged-Extension-Timesheet-Validation.html', '2025-09-16 12:19:36', '2025-09-16 08:19:36', 8, 'active'),
(69, '3f1e978c-7f1e-40c7-83d4-f7dcc8f429a0', 'CP Proven', 14, 2, '', '', '2025-09-30 17:11:07', '2025-09-30 13:11:07', 8, 'active'),
(70, '825e9e04-82d8-494a-b9d0-5ef7198f24c3', 'CP Packaged Ground to Cloud GCC Essentials', 15, 2, '', '', '2025-09-30 17:12:25', '2025-09-30 13:12:25', 8, 'active'),
(71, 'b0457bfb-b397-4dfb-8644-e49c2e624383', 'CP Packaged Ground to Cloud GCC Enterprise', 15, 2, '', '', '2025-09-30 17:13:49', '2025-09-30 13:13:49', 8, 'active'),
(72, 'a18befa0-3873-4ded-9440-9278c613809a', 'CP Packaged Ground to Cloud GCCM Essentials', 15, 2, '', '', '2025-09-30 17:14:29', '2025-09-30 13:14:29', 8, 'active'),
(73, '83249172-1830-48f8-b850-54c5d2fd3629', 'CP Packaged Ground to Cloud GCCM Enterprise', 15, 2, '', '', '2025-09-30 17:15:48', '2025-09-30 13:15:48', 8, 'active'),
(74, '0b54add0-26e4-4fc3-8ea0-aaae4390c64c', 'VP Packaged Optimization Mini', 1, 6, 'https://delteko365.sharepoint.com/:b:/s/DPSServicesCatalogue-MasterArtefacts-ServicesSalesMaterial/Echl9ToTJbFAjGbTIdBBCHgBo9yuAXcbER2c5kXmr9hx3g?e=z8c0I3', 'VP-Packaged-Optimization.html', '2025-11-06 21:45:54', '2025-11-06 16:45:54', 8, 'active'),
(75, '133f2d4c-8382-471f-ba40-d23258fb77f5', 'VP Packaged Optimization CRM', 1, 6, 'https://delteko365.sharepoint.com/:b:/s/DPSServicesCatalogue-MasterArtefacts-ServicesSalesMaterial/Echl9ToTJbFAjGbTIdBBCHgBo9yuAXcbER2c5kXmr9hx3g?e=z8c0I3', 'VP-Packaged-Optimization.html', '2025-11-06 21:47:03', '2025-11-06 16:47:03', 8, 'active');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `packages`
--
ALTER TABLE `packages`
  ADD PRIMARY KEY (`package_id`),
  ADD UNIQUE KEY `package_uuid` (`package_uuid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `packages`
--
ALTER TABLE `packages`
  MODIFY `package_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=76;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
