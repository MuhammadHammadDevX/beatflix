-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 07, 2024 at 06:03 AM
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
-- Database: `beatflix`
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

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('annie@gmail.com|127.0.0.1', 'i:1;', 1717623764),
('annie@gmail.com|127.0.0.1:timer', 'i:1717623764;', 1717623764);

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
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) NOT NULL,
  `prod_id` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `musicname` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `rating` int(11) NOT NULL,
  `comment` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`id`, `musicname`, `name`, `rating`, `comment`, `created_at`, `updated_at`) VALUES
(15, 'Animals', 'Andy', 10, 'This song speaks to my soul in ways words can\'t express.', '2024-06-06 01:37:09', '2024-06-06 01:37:09'),
(16, 'Can\'t Hold Us', 'max', 8, 'Listening to this feels like a journey through emotions.', '2024-06-06 01:38:59', '2024-06-06 01:38:59'),
(17, 'Royalty', 'Ahmed', 9, 'The melody is like a warm embrace on a cold day.', '2024-06-06 01:40:27', '2024-06-06 01:40:27'),
(18, 'Hall of Fame', 'wahab', 7, 'Incredible talent and passion poured into every beat.', '2024-06-06 01:43:31', '2024-06-06 01:43:31'),
(19, 'lovely', 'Tayyab', 10, 'I\'m completely lost in the beauty of this music.', '2024-06-06 01:45:55', '2024-06-06 01:45:55'),
(20, 'MIDDLE OF THE NIGHT', 'Hammad', 9, 'I\'m completely lost in the beauty of this music.', '2024-06-06 01:47:14', '2024-06-06 01:47:14'),
(21, 'champions', 'Usama', 8, 'This is the soundtrack to my life right now.', '2024-06-06 01:49:09', '2024-06-06 01:49:09'),
(22, 'Animals', 'Usama', 10, 'This song has an incredible retro vibe that transports you straight to the \'80s while still feeling fresh and modern. The Weeknd\'s vocals are hauntingly beautiful!', '2024-06-06 03:59:38', '2024-06-06 03:59:38'),
(23, 'Royalty', 'Usama', 10, 'hammad is not a good boy', '2024-06-06 04:17:42', '2024-06-06 04:17:42');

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
(22, '0001_01_01_000000_create_users_table', 1),
(23, '0001_01_01_000001_create_cache_table', 1),
(24, '0001_01_01_000002_create_jobs_table', 1),
(25, '2024_04_19_162330_create_products_table', 1),
(26, '2024_05_06_151125_create_carts_table', 1),
(27, '2024_05_31_114704_create_videos_table', 1),
(28, '2024_06_01_120503_create_comments_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES
('admin@gmail.com', '$2y$12$KroGui2T4VAXlb08yST4vuSbr0VtAO/g/F0NJepIJncI7YHxX8GVe', '2024-06-03 02:12:35'),
('wahab.boss1357@gmail.com', '$2y$12$KAAVFimP5N5e9R111OsdAulmoevz9bXQAM6fBs39ZI.rYwWjUSG5G', '2024-06-03 02:18:00');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `Genre` varchar(255) NOT NULL,
  `Album` varchar(255) NOT NULL,
  `Artist` varchar(255) NOT NULL,
  `Year` int(11) NOT NULL,
  `language` varchar(255) NOT NULL,
  `Music` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `Genre`, `Album`, `Artist`, `Year`, `language`, `Music`, `image`, `status`, `created_at`, `updated_at`) VALUES
(4, 'Royalty', 'Dance/Electronic', 'Royalty', 'Egzod', 2021, 'English', '1717654421.mp3', '1717654421.jpg', 1, '2024-06-02 07:32:57', '2024-06-06 01:16:56'),
(5, 'Hall of Fame', 'Pop rock, Hip hop, Pop', '#3', 'will.i.am', 2012, 'English', '1717654590.mp3', '1717654590.jpg', 1, '2024-06-02 21:26:30', '2024-06-06 01:16:30'),
(6, 'lovely', 'Pop, German Pop, Rock', '13 Reasons Why (Season 2)', 'Billie Eilish, Khalid', 2018, 'English', '1717654733.mp3', '1717654733.jpg', 1, '2024-06-05 17:00:38', '2024-06-06 01:18:53'),
(7, 'MIDDLE OF THE NIGHT', 'Dance/Electronic, Pop, UK R&B', 'Bravo Hits 116', 'Elley Duhé', 2022, 'English', '1717654849.mp3', '1717654849.jpg', 1, '2024-06-05 17:02:05', '2024-06-06 01:20:49'),
(10, 'champions tta', 'Alternative/Indie', 'Mania', 'Fall Out Boy', 2018, 'English', '1717654965.mp3', '1717654965.jpg', 1, '2024-06-06 01:22:45', '2024-06-06 04:14:16'),
(16, 'hello', 'gener', 'vv', 'hammad', 2002, 'English', '1717665169.mp3', '1717665169.png', 0, '2024-06-06 04:12:49', '2024-06-06 04:13:18');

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
  `is_admin` tinyint(1) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `is_admin`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin@gmail.com', NULL, '$2y$12$oC1eossxuDQCx.yvct2qhe4kzWION3YW1b2aaRhOyjUj/cjT1iuiu', 1, NULL, '2024-06-02 02:01:39', '2024-06-02 02:01:39'),
(2, 'user', 'user@gmail.com', NULL, '$2y$12$/G3z4pRxHZ/E8GuVFqqjw.GuIT0UKUmH0W4cQ53Xmlg6kkgGaMLuG', 0, 'kwiFSrijSRmyTU5583G0nS9R6Jk9nQCCln8iEU9UUdHUGf3tlwYk7Gwjq0IO', '2024-06-02 02:42:01', '2024-06-02 02:42:01'),
(3, 'wahab', 'wahab.boss1357@gmail.com', NULL, '$2y$12$75Ywmy45lyLmqcNKG327LeYwUI41r3hxfQxcyeZYqNf1ZS.FkGjuu', 0, NULL, '2024-06-03 02:14:13', '2024-06-03 02:14:13'),
(5, 'Ahmed', 'ahmed@gmail.com', NULL, '$2y$12$O.WmtKsqn2iPUhKcbhgGT.hUWrnFK1j9Mf8QcwJT7vSpJvDi7GoyO', 0, NULL, '2024-06-05 16:34:48', '2024-06-05 16:34:48'),
(6, 'max', 'max@gmail.com', NULL, '$2y$12$5bjTl2vcM/jlcrQp.wETPOmvvtjrS1yJBumLN2lHv.SpVL8XQmjS6', 0, NULL, '2024-06-05 16:37:55', '2024-06-05 16:37:55'),
(7, 'Andy', 'andy@gmail.com', NULL, '$2y$12$yWliQtB2FSLkBYZELMWQMe1l3eMXbUIEg/MQIvqMO.Sg58dZHn2hm', 0, NULL, '2024-06-05 16:44:13', '2024-06-05 16:44:13'),
(8, 'Tayyab', 'tayyab@gmail.com', NULL, '$2y$12$6YWlChHyF5h31HbrD6qFKOEEDU7xwDuZ/u0DqNaX1tvfDnREIQxp.', 0, NULL, '2024-06-06 01:45:20', '2024-06-06 01:45:20'),
(9, 'Hammad', 'hammad@gmail.com', NULL, '$2y$12$XVQLhANzIv6X8i0bML1f7emiYC9YjNkROzhKHrJG/hyiNKuLFtTje', 0, NULL, '2024-06-06 01:46:46', '2024-06-06 01:46:46'),
(10, 'Usama', 'usama@gmail.com', NULL, '$2y$12$fSqOpkDC2Nz7LVp4Yz.Dn.1.Ky5BCyyNAZ/TVa3vpJeUvfch2MGii', 0, NULL, '2024-06-06 01:48:24', '2024-06-06 01:48:24');

-- --------------------------------------------------------

--
-- Table structure for table `videos`
--

CREATE TABLE `videos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `Genre` varchar(255) NOT NULL,
  `Album` varchar(255) NOT NULL,
  `Artist` varchar(255) NOT NULL,
  `Year` int(11) NOT NULL,
  `language` varchar(255) NOT NULL,
  `Music` varchar(255) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `videos`
--

INSERT INTO `videos` (`id`, `name`, `Genre`, `Album`, `Artist`, `Year`, `language`, `Music`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Animals', 'Rock', 'V', 'Maroon 5', 2014, 'English', '1717657061.mp4', 1, '2024-06-02 21:59:37', '2024-06-06 01:57:42'),
(2, 'Can\'t Hold Us', 'pop rap', 'feat. Ray Dalton', 'Macklemore & Ryan Lewis', 2013, 'English', '1717657269.mp4', 1, '2024-06-02 23:00:06', '2024-06-06 02:01:09'),
(3, 'Royalty', 'Dance/Electronic', 'Royalty', 'Egzod', 2021, 'English', '1717657693.mp4', 1, '2024-06-04 02:21:30', '2024-06-06 02:08:13'),
(4, 'Hall of Fame', 'Pop rock, Hip hop, Pop', '#3', 'will.i.am', 2012, 'English', '1717658009.mp4', 1, '2024-06-05 17:11:28', '2024-06-06 02:13:29'),
(5, 'lovely', 'Pop, German Pop, Rock', '13 Reasons Why (Season 2)', 'Billie Eilish, Khalid', 2018, 'English', '1717658179.mp4', 1, '2024-06-06 02:16:19', '2024-06-06 02:16:19'),
(6, 'wahabsds', 'fre', 'fgh', 'ef43f43', 2314, 'wetew', '1717665333.mp4', 1, '2024-06-06 04:15:33', '2024-06-06 04:15:33');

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
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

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
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `videos`
--
ALTER TABLE `videos`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `videos`
--
ALTER TABLE `videos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
