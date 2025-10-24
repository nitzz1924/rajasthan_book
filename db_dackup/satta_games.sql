-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 24, 2025 at 03:34 PM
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
-- Database: `satta_games`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `games`
--

CREATE TABLE `games` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `time` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'Active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `games`
--

INSERT INTO `games` (`id`, `name`, `image`, `icon`, `time`, `status`, `created_at`, `updated_at`) VALUES
(4, 'Kalyan', '1759733611_Rectangle 25 (3).png', 'kalyan.svg', '15:00', 'Active', '2025-10-06 01:23:31', '2025-10-09 05:30:21'),
(6, 'Main Game', '1759733802_Rectangle 25 (1).png', 'main_game.svg', '15:05', 'Active', '2025-10-06 01:26:42', '2025-10-08 02:06:47'),
(7, 'Milan Day', '1759744402_Rectangle 25 (5).png', 'milanday.svg', '20:20', 'Active', '2025-10-06 04:23:22', '2025-10-08 02:07:02'),
(8, 'Rajdhani Day', '1759909153_Rectangle 25.png', 'rajdhani_day.svg', '15:10', 'Active', '2025-10-08 02:09:13', '2025-10-08 02:13:06');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(6, '2025_10_03_092134_create_register_users_table', 1),
(15, '0001_01_01_000000_create_users_table', 2),
(16, '0001_01_01_000001_create_cache_table', 2),
(17, '0001_01_01_000002_create_jobs_table', 2),
(18, '2025_09_01_073745_add_two_factor_columns_to_users_table', 2),
(19, '2025_09_01_074009_create_personal_access_tokens_table', 2),
(20, '2025_10_03_092134_create_registerusers_table', 2),
(21, '2025_10_03_104303_create_otps_table', 2),
(22, '2025_10_06_060726_create_games_table', 2),
(23, '2025_10_08_070157_create_predictresults_table', 3),
(24, '2025_10_08_185257_add_api_token_to_registerusers_table', 4),
(25, '2025_10_23_153744_create_number_table', 5);

-- --------------------------------------------------------

--
-- Table structure for table `numbers`
--

CREATE TABLE `numbers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `number` varchar(255) DEFAULT NULL,
  `one_digit` varchar(255) DEFAULT NULL,
  `two_digit` varchar(255) DEFAULT NULL,
  `three_digit_count` varchar(255) DEFAULT NULL,
  `three_digit_total` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `numbers`
--

INSERT INTO `numbers` (`id`, `number`, `one_digit`, `two_digit`, `three_digit_count`, `three_digit_total`, `status`, `created_at`, `updated_at`) VALUES
(1, '0', '2,3,5,9 ', '00', '000', '118,127,136,145,190,226,235,244,280,334,370,460,550,299,389,479,488,569,578,668,677', 'Active', '2025-10-23 10:12:11', '2025-10-23 10:12:11'),
(2, '1', '4,5,7,9', '01,02,03,04,05,06,07,08,09,10,11', '118,127,136,145,190,226,235,244,280,334,370,460,550,100,777,199,289,379,388,469,478,559,568,577,667', '100,119,128,137,146,155,227,236,245,290,335,344,380,470,560,399,489,579,588,669,678', 'Active', '2025-10-23 10:12:11', '2025-10-23 10:12:11'),
(3, '2', '0,2,6,8', '02,11,20,29,38,47,56,65,74,83,92', '299,389,479,488,569,578,668,677,119,128,137,146,155,227,236,245,290,335,344,380,470,560,110,200,444', '110,200,129,138,147,156,228,237,246,255,336,345,390,480,570,660,499,589,679,688,778', 'Active', '2025-10-23 10:12:11', '2025-10-23 10:12:11'),
(4, '3', '0,1,8,9', '03,12,21,30,39,48,57,66,75,84,93', '399,489,579,588,669,678,129,138,147,156,228,237,246,255,336,345,390,480,570,660,120,300,111', '777,444,120,300,111,139,148,157,166,229,238,247,256,337,346,355,445,490,580,670,599,689,779,788', 'Active', '2025-10-23 10:12:11', '2025-10-23 10:12:11'),
(5, '4', '1,3,6,7', '04,13,22,31,40,49,58,67,76,85,94', '499,589,679,688,778,139,148,157,166,229,238,247,256,337,346,355,445,490,580,670,112,130,220,400,888', '112,130,220,400,149,158,167,239,248,257,266,338,347,356,446,455,590,680,770,699,789', 'Active', '2025-10-23 10:12:11', '2025-10-23 10:12:11'),
(6, '5', '2,4,6,7', '06,15,24,33,42,51,60,69,78,87,96', '599,689,779,788,149,158,167,239,248,257,266,338,347,356,446,455,590,680,770,113,122,140,230,500,555', '113,122,140,230,500,159,168,177,249,258,267,339,348,357,366,447,456,690,780,799,889', 'Active', '2025-10-23 10:12:11', '2025-10-23 10:12:11'),
(7, '6', '0,3,6,8', '07,16,25,34,43,52,61,70,79,88,97', '699,789,159,168,177,249,258,267,339,348,357,366,447,456,690,780,114,123,150,240,330,600,222', '888,555,114,123,150,240,330,600,222,169,178,259,268,277,349,358,367,448,457,466,556,790,880,899', 'Active', '2025-10-23 10:12:11', '2025-10-23 10:12:11'),
(8, '7', '1,2,4,7', '07,16,25,34,43,52,61,70,79,88,97', '799,889,169,178,259,268,277,349,358,367,448,457,466,556,790,880,115,124,133,160,223,250,340,700,999', '115,124,133,160,223,250,340,700,179,188,269,278,359,368,377,449,458,467,557,566,890', 'Active', '2025-10-23 10:12:11', '2025-10-23 10:12:11'),
(9, '8', '2,5,6,8', '08,17,26,35,44,53,62,71,80,87,98', '899,179,188,269,278,359,368,377,449,458,467,557,566,890,116,125,134,170,224,233,260,350,440,800,666', '116,125,134,170,224,233,260,350,440,800,189,279,288,369,378,459,468,477,558,567,990', 'Active', '2025-10-23 10:12:11', '2025-10-23 10:12:11'),
(10, '9', '1,4,7,8', '09,18,27,36,45,54,63,72,81,88,99', '189,279,288,369,378,459,468,477,558,567,990,117,126,135,144,180,225,234,270,360,450,900,333', '199,289,379,388,469,478,559,568,577,667,999,666,117,126,135,144,180,225,234,270,360,450,900,333', 'Active', '2025-10-23 10:12:11', '2025-10-23 10:12:11');

-- --------------------------------------------------------

--
-- Table structure for table `otps`
--

CREATE TABLE `otps` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `otp` varchar(255) NOT NULL,
  `expires_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` text NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `predictresults`
--

CREATE TABLE `predictresults` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `gameid` varchar(255) DEFAULT NULL,
  `openpanna` varchar(255) DEFAULT NULL,
  `panna` varchar(255) DEFAULT NULL,
  `pair` varchar(255) DEFAULT NULL,
  `single` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `predictresults`
--

INSERT INTO `predictresults` (`id`, `gameid`, `openpanna`, `panna`, `pair`, `single`, `created_at`, `updated_at`) VALUES
(22, '4', '123', '356', '64', '4', '2025-10-09 06:14:12', '2025-10-09 09:19:29'),
(23, '7', '478', '568', '99', '9', '2025-10-09 06:14:22', '2025-10-09 06:55:30');

-- --------------------------------------------------------

--
-- Table structure for table `registerusers`
--

CREATE TABLE `registerusers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `number` varchar(255) DEFAULT NULL,
  `otp` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `registerusers`
--

INSERT INTO `registerusers` (`id`, `name`, `email`, `password`, `number`, `otp`, `status`, `created_at`, `updated_at`) VALUES
(1, 'satta genius', 'deepaknogia2000@gmail.com', '$2y$12$8dSLdz2cX.aOp4wWjtz1MOjkpgeTeh8QD6Qa4wghm66Kw360LtCKu', '7688927161', '489530', NULL, '2025-10-06 03:51:13', '2025-10-06 03:51:13');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('eSRkJ8dHg3VM3VOSryg9zqjFL6R7zGGuxNdSZTv7', NULL, '192.168.1.32', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoia3d2WWNvcFBpNzNlam1IamN4d2drOXBnQ0lsV040TzV0dEVhYmFFbSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly8xOTIuMTY4LjEuNzk6ODAwMC9yZWdpc3RlciI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1761308215),
('wjQl3tDCrDsra9D7dKOsyQALrFnR0vv9uU5Oe5Jf', NULL, '192.168.1.79', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoibTFBQzd4WFBVQWJrN3RPUmFCT0dGMkxPSUcyMDRWZ0tVcEgwemlqZSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjQ6Imh0dHA6Ly8xOTIuMTY4LjEuNzk6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTU6ImxvZ2luX2N1c3RvbWVyXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1761308299);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `two_factor_secret` text DEFAULT NULL,
  `two_factor_recovery_codes` text DEFAULT NULL,
  `two_factor_confirmed_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `current_team_id` bigint(20) UNSIGNED DEFAULT NULL,
  `profile_photo_path` varchar(2048) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `two_factor_secret`, `two_factor_recovery_codes`, `two_factor_confirmed_at`, `remember_token`, `current_team_id`, `profile_photo_path`, `created_at`, `updated_at`) VALUES
(1, 'Satta Genius', 'sattagenius@gmail.com', NULL, '$2y$12$vSpRWHLj3xBLSUrsfGtYW.WbgJHCSjvrsWGOvCs.QF..TxCSNt3.W', NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-06 00:55:54', '2025-10-06 00:55:54');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `games`
--
ALTER TABLE `games`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `numbers`
--
ALTER TABLE `numbers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `otps`
--
ALTER TABLE `otps`
  ADD PRIMARY KEY (`id`),
  ADD KEY `otps_user_id_foreign` (`user_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

--
-- Indexes for table `predictresults`
--
ALTER TABLE `predictresults`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `registerusers`
--
ALTER TABLE `registerusers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `registerusers_email_unique` (`email`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `games`
--
ALTER TABLE `games`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `numbers`
--
ALTER TABLE `numbers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `otps`
--
ALTER TABLE `otps`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `predictresults`
--
ALTER TABLE `predictresults`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `registerusers`
--
ALTER TABLE `registerusers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `otps`
--
ALTER TABLE `otps`
  ADD CONSTRAINT `otps_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `registerusers` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
