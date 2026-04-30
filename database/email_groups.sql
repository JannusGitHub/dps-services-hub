-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 05, 2026 at 04:52 PM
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
-- Table structure for table `email_groups`
--

CREATE TABLE `email_groups` (
  `id` int(11) NOT NULL,
  `uuid` varchar(36) NOT NULL,
  `group_name` varchar(255) NOT NULL,
  `email_addresses` mediumtext NOT NULL,
  `status` enum('active','deleted') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `email_groups`
--

INSERT INTO `email_groups` (`id`, `uuid`, `group_name`, `email_addresses`, `status`, `created_at`, `updated_at`, `created_by`) VALUES
(1, 'cae4b367-b48e-426c-9c2a-be8faf5254e6', 'DPS ALL', 'dps-all@deltek.com', 'active', '2025-07-15 14:12:42', '2025-07-22 10:46:53', 6),
(2, '1bc1816a-7890-4ef5-83e9-e2bb69447688', 'DPS PS ALL', 'dpspsall@deltek.com', 'active', '2025-07-22 14:41:55', '2025-07-22 10:41:55', 8),
(3, '27799729-c7e3-4018-89cc-3e4b64ce2942', 'DPS GOVCON ALL', 'dps-govcon@deltek.com', 'active', '2025-07-22 14:42:55', '2025-07-22 10:43:11', 8),
(4, '8b0c77df-52c1-4877-8e5f-f675e912c1cb', 'DPS ALL - Individual Emails', 'AadelAli@deltek.com, AdarshKumar@deltek.com, AdrianChylinski@deltek.com, AlanPollard@deltek.com, AlexNg@deltek.com, AlexSisay@deltek.com, AllwynMendes@deltek.com, AlokTiwari@deltek.com, AmanSingh@deltek.com, AmandaDeJong@deltek.com, AmandaSzott@deltek.com, AmbraMainardi@deltek.com, AmiKaurSaini@deltek.com, AnchalTomar@deltek.com, AndersHaraldsson@deltek.com, AndreaYoung@deltek.com, AndreeaMaris@deltek.com, AndrewJacobs@deltek.com, AndrewSam@deltek.com, AndyUnwin@deltek.com, anirudhanvasudevan@deltek.com, AnishHiralikar@deltek.com, AnjaliMer@deltek.com, AnnaBainton@deltek.com, AnnaMarieHorneman@deltek.com, AntaraDas@deltek.com, AnushikaNayek@deltek.com, AravindGalipalli@deltek.com, AravindJagarlamudi@deltek.com, ArendJanBarneveld@deltek.com, ArideepSengupta@deltek.com, AritraBiswas@deltek.com, AritraMaiti@deltek.com, ArthurHofelman@deltek.com, AsbjornBrandlistuen@deltek.com, AshaShingte@deltek.com, AshishTiwari@deltek.com, AshwiniNagaraj@deltek.com, AudieJohn@deltek.com, AvnishKhurana@deltek.com, AyushGupta@deltek.com, BaibeColes@deltek.com, BarbaraBill@deltek.com, BenjaminCrossen@deltek.com, BenjaminVergez@deltek.com, BernieLafreniere@deltek.com, BernadineHall@deltek.com, RobertMeyer@deltek.com, BoeMylin@deltek.com, borgenordhei@deltek.com, BradleyCleary@deltek.com, BrianBoejden@deltek.com, BrianDanielsen@deltek.com, BrianRobinson@deltek.com, BrianRousseau@deltek.com, BryanPerry@deltek.com, CameronParker@deltek.com, CarolineFahlstad@deltek.com, CarolineMeissner@deltek.com, CarstenElvers@deltek.com, CharissmaOgalino@deltek.com, ChandanRai@deltek.com, CharisseManalo@deltek.com, ChrisCruikshank@deltek.com, ChrisTully@deltek.com, ChristaWegner@deltek.com, ChristianHaastrup@deltek.com, ClaireMyers@deltek.com, ClausFrederiksen@deltek.com, ClausLarsen@deltek.com, ColemanYoung@deltek.com, ColinTisdale@deltek.com, CraigFredericks@deltek.com, CraigHazell@deltek.com, CraigStoll@deltek.com, CristianGhioc@deltek.com, DanicaMaeLacuesta@deltek.com, DanielVanSciver@deltek.com, DavidChristiansen@deltek.com, DavidFunk@deltek.com, DavidEmerson@deltek.com, DavidMcClelland@deltek.com, DeepShah@deltek.com, DelaneyGoetz@deltek.com, DennisBlough@deltek.com, DerekWilson@deltek.com, DhavalShah@deltek.com, DheerajChandran@deltek.com, DishaBhatia@deltek.com, DonMcneil@deltek.com, DyutipriyaGhosh@deltek.com, EdwardSeverichs@deltek.com, EhXiong@deltek.com, EirenePapavassiliou@deltek.com, ElizabethJohnson@deltek.com, EmmaBest@deltek.com, EmmaGiordano@deltek.com, EricLee@deltek.com, EricYoutz@deltek.com, ErikMoen@deltek.com, EsbenWaaben@deltek.com, EshwarKataiah@deltek.com, EswaramoorthyMS@deltek.com, EvanSpivak@deltek.com, FawadShaikh@deltek.com, FedericoAmendola@deltek.com, FloraMayePalecpec@deltek.com, FranciscoLopez@deltek.com, FranklinHutto@deltek.com, FredSchouten@deltek.com, FredrikSwahn@deltek.com, GabrielaCalhoun@deltek.com, GabriellaCaulfield@deltek.com, GaddamChand@deltek.com, GayatriBadiger@deltek.com, GeraldPalombi@deltek.com, GinaCicerone@deltek.com, GinaRoth@deltek.com, GrafBishop@deltek.com, GregLuczyk@deltek.com, GrennySanchez@deltek.com, HahnemannLenka@deltek.com, HamzaNiaz@deltek.com, HarryKoudijs@deltek.com, HarshithN@deltek.com, HebaAsaad@deltek.com, HeenaTabasum@deltek.com, HelenaKarlsson@deltek.com, HemanthSS@deltek.com, HenryNeethling@deltek.com, HimanshuGupta@deltek.com, JenesisIanSantiago@deltek.com, IdaAsterBambo@deltek.com, IgnatiousJovith@deltek.com, IreneDragoo@deltek.com, IshaAgrawal@deltek.com, JaccoRietveld@deltek.com, JaimeHenry@deltek.com, JesseMeadows@deltek.com, JamesCastromayor@deltek.com, JamesLawrence@deltek.com, JamesWeiner@deltek.com, JanSoeberg@deltek.com, JanapatiPushpa@deltek.com, JanardhanSharma@deltek.com, JaneHill@deltek.com, JaneWilliamson@deltek.com, JanieceWinston@deltek.com, JasonGoldsmith@deltek.com, JasonLeMaire@deltek.com, JasonOlson@deltek.com, JavedElahiMazumdar@deltek.com, JayraldHumarang@deltek.com, JayneOxley@deltek.com, JeffersonGonzaga@deltek.com, JensWandler@deltek.com, JeriMilo@deltek.com, JeroenLammers@deltek.com, JeromeSevilla@deltek.com, JerroldSherrod@deltek.com, JessicaMartinez@deltek.com, JessicaLanderos@deltek.com, SarahJaneLiutongco@deltek.com, JitendraKumar@deltek.com, JoannaBartolini@deltek.com, JoaquinAvila@deltek.com, JodiWeyrauch@deltek.com, GeorgeFountain@deltek.com, JohnLarmond@deltek.com, JohnFrancisTabangay@deltek.com, JonasGestlof@deltek.com, JonathanAbrena@deltek.com, JonathanHall@deltek.com, JohnJordanIsrael@deltek.com, JoshuaJenkins@deltek.com, JoshuaDada@deltek.com, JosianeOuokam@deltek.com, JovyDiaz@deltek.com, JoyLowe@deltek.com, KalinaGoff@deltek.com, KamilHaddad@deltek.com, VishnuReddy@deltek.com, KarthikAcharya@deltek.com, KathleenBlank@deltek.com, KaraBethMisiunas@deltek.com, KedarLele@deltek.com, KeesBisschop@deltek.com, KeeshiaMarieCabral@deltek.com, KeithLukshin@deltek.com, KennethKeily@deltek.com, KennethMatthews@deltek.com, KetulParikh@deltek.com, KevinTrietley@deltek.com, KevinWoodbridge@deltek.com, KimberlyHarlan@deltek.com, KimikoSlimak@deltek.com, KimberleyClarson@deltek.com, KiraFredenburgh@deltek.com, KirstenHerd@deltek.com, KishoreKrishnamurthy@deltek.com, KjetilNamork@deltek.com, KrisseldaMarieCanto@deltek.com, KristenCrane@deltek.com, KristenWhite@deltek.com, KushagraGupta@deltek.com, KyleBriegel@deltek.com, KyleWong@deltek.com, LaramieEricson@deltek.com, ClarellethGalvezManlulo@deltek.com, LarsJensen@deltek.com, LarsPeterHansen@deltek.com, LauraHan@deltek.com, LaurieBosley@deltek.com, JerryNicholson@deltek.com, LisaBoerschinger@deltek.com, LizaMaieManuel@deltek.com, LogeswariL@deltek.com, LouayNaaman@deltek.com, LucasHesling@deltek.com, LucasSmith@deltek.com, LuzellOcampo@deltek.com, LynnBryant@deltek.com, ManiKant@deltek.com, MarekWilczynski@deltek.com, MariaPokora@deltek.com, MariaRehnvall@deltek.com, MarieVetti@deltek.com, MarkMazurets@deltek.com, MarkSpence@deltek.com, MarkZmijewski@deltek.com, MartijnVanBunge@deltek.com, MartinErhamre@deltek.com, MaryEllenFeszchak@deltek.com, MateenNabizadah@deltek.com, MatsJonsson@deltek.com, MatthewBrown@deltek.com, MatthewCoffin@deltek.com, MattDenyer@deltek.com, MatthewGlover@deltek.com, MattJames@deltek.com, MatthewLewis@deltek.com, MatthewTonelson@deltek.com, MattWiater@deltek.com, MatthandeBoom@deltek.com, MatthewGough@deltek.com, MaureenHorner@deltek.com, MellamputiNikhitha@deltek.com, MerielleMaranan@deltek.com, MariaPretorius@deltek.com, MichaelGirard@deltek.com, MichaelVanDalen@deltek.com, MichaelZarwanitzer@deltek.com, MicheleJohnson@deltek.com, MichaelElwood@deltek.com, MithilBR@deltek.com, MithileshKharche@deltek.com, JosephAbas@deltek.com, MogensDragheim@deltek.com, MortenNielsen@deltek.com, NabeelIslam@deltek.com, NandiniSanadhya@deltek.com, NatalieHart@deltek.com, JohnMintier@deltek.com, NaveenKotteda@deltek.com, NiharikaSoni@deltek.com, NikiaSmith@deltek.com, NikkoAngeloGuansing@deltek.com, NinoJesusPante@deltek.com, NishantKumar@deltek.com, KrishnaNistala@deltek.com, NiteshK@deltek.com, NitinBhat@deltek.com, NoemiDeMesa@deltek.com, NoorulRizwan@deltek.com, NorwynnDoctolero@deltek.com, OlasumboFajuyitan@deltek.com, OliverGuilliatt@deltek.com, PallaviMishra@deltek.com, PamelaLockhart@deltek.com, PankajSingha@deltek.com, PankajMohite@deltek.com, PanyaChua@deltek.com, PastusEvangelista@deltek.com, PaulFlaherty@deltek.com, PaulHunt@deltek.com, PaulWestgarthTaylor@deltek.com, PeterKarlsson@deltek.com, PhillipLee@deltek.com, PhyllisThompson@deltek.com, PierreDerouiche@deltek.com, PiyushGarg@deltek.com, PradipKumar@deltek.com, PrakashSamal@deltek.com, PrakharAgrawal@deltek.com, PrasannaKumar@deltek.com, PreesleyCharles@deltek.com, PuleshShah@deltek.com, RaghuKandaswamy@deltek.com, RahulGajeli@deltek.com, RajarshiBanerjee@deltek.com, RandiHickman@deltek.com, RaymondWilson@deltek.com, RemigioWeslyMenor@deltek.com, RheaRugas@deltek.com, RichaGupta@deltek.com, RioBethMacapanpan@deltek.com, RitikaPahuja@deltek.com, RiyaYeratha@deltek.com, RobbieMartin@deltek.com, RobertBulai@deltek.com, RobertEisenberg@deltek.com, RobertEngland@deltek.com, RobertGlimmerud@deltek.com, RobertRoye@deltek.com, RocherieBonzon@deltek.com, RogerHansen@deltek.com, RolfHeupink@deltek.com, RonaldTrevarthen@deltek.com, RossWoodcock@deltek.com, RozaKryzhanovska@deltek.com, RuneKristensen@deltek.com, RuneLarsen@deltek.com, RupaIyer@deltek.com, RussellClark@deltek.com, RustomGuzdar@deltek.com, RyanScott@deltek.com, SaiSantosh@deltek.com, SakshiBhumkar@deltek.com, SammedKawade@deltek.com, SathishkumarM@deltek.com, SatyamBal@deltek.com, ScarletToledo@deltek.com, SeanCassidy@deltek.com, ShakeelAhmed@deltek.com, ShanweiHuang@deltek.com, ShariqueAhmed@deltek.com, SharonShepherd@deltek.com, ShivamMishra@deltek.com, ShivanshMalasi@deltek.com, ShreshtaUS@deltek.com, ShreyasKS@deltek.com, SigmundAustigard@deltek.com, SomeshSingh@deltek.com, SonnyParungao@deltek.com, SophieEldred@deltek.com, SowmyaKS@deltek.com, VenkataSaishree@deltek.com, StephenMuller@deltek.com, StephenStanly@deltek.com, StephenHood@deltek.com, StevenLupanoff@deltek.com, StephenUnderwood@deltek.com, SukumarPalo@deltek.com, SumanPaul@deltek.com, SumanaVikraman@deltek.com, SumitTomar@deltek.com, SunilMaru@deltek.com, SusanLong@deltek.com, SomeshSutraye@deltek.com, SuvasreeSantra@deltek.com, SuzanneKing@deltek.com, SVC_DGCMasterBot@deltek.com, SwetaShukla@deltek.com, SyedSalik@deltek.com, TaraRobertson@deltek.com, TejashwiniTR@deltek.com, TerriCianca@deltek.com, TerriTrickel@deltek.com, TiaStanford@deltek.com, KristineCorrea@deltek.com, TobiasOhrstrom@deltek.com, TomasNilsson@deltek.com, TonyEberle@deltek.com, TorAndreBru@deltek.com, TorbenSoeemod@deltek.com, TracyPeets@deltek.com, GilbertCabrera@deltek.com, TrondLeganger@deltek.com, TwinkleVarghese@deltek.com, TylerBurr@deltek.com, UmeshKumarDaksh@deltek.com, VaibhaviOza@deltek.com, VenkatArun@deltek.com, VicDabao@deltek.com, VidyaDagani@deltek.com, VinayakMehta@deltek.com, WahajKhan@deltek.com, WarrenMinshull@deltek.com, WesleyHartpence@deltek.com, WilliamRose@deltek.com, XanthePooleGarcia@deltek.com, YamunaG@deltek.com, ZehraSajan@deltek.com, ZoraWong@deltek.com', 'deleted', '2025-07-22 14:58:39', '2025-07-29 10:41:34', 8),
(5, '78cd13e5-10ef-443f-9d03-ba0634d9d4c0', 'test', 'mitchbernadas@deltek.com', 'deleted', '2025-11-19 16:49:53', '2025-11-19 11:50:54', 6);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `email_groups`
--
ALTER TABLE `email_groups`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uuid` (`uuid`),
  ADD KEY `idx_uuid` (`uuid`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_group_name` (`group_name`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `email_groups`
--
ALTER TABLE `email_groups`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
