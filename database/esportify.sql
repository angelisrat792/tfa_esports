-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 28, 2025 at 05:56 AM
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
-- Database: `esportify`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `details` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES
(2, NULL, 'logout', 'User logged out', NULL, NULL, '2025-09-28 01:44:19'),
(3, 2, 'signup', 'User registered', NULL, NULL, '2025-09-28 01:48:08'),
(4, 2, 'logout', 'User logged out', NULL, NULL, '2025-09-28 01:48:57'),
(5, 2, 'login', 'User logged in', NULL, NULL, '2025-09-28 01:49:01'),
(6, 2, 'logout', 'User logged out', NULL, NULL, '2025-09-28 01:52:23'),
(7, 2, 'login', 'User logged in', NULL, NULL, '2025-09-28 01:52:29'),
(8, 2, 'logout', 'User logged out', NULL, NULL, '2025-09-28 01:52:55'),
(9, 2, 'login', 'User logged in', NULL, NULL, '2025-09-28 01:57:04'),
(10, 2, 'logout', 'User logged out', NULL, NULL, '2025-09-28 01:57:35'),
(11, 2, 'login', 'User logged in', NULL, NULL, '2025-09-28 01:57:39'),
(12, 2, 'logout', 'User logged out', NULL, NULL, '2025-09-28 02:26:07'),
(13, 2, 'login', 'User logged in', NULL, NULL, '2025-09-28 02:26:11'),
(14, 2, 'logout', 'User logged out', NULL, NULL, '2025-09-28 02:26:35'),
(15, 5, 'signup', 'User registered', NULL, NULL, '2025-09-28 02:27:03'),
(16, 5, 'logout', 'User logged out', NULL, NULL, '2025-09-28 02:27:14'),
(17, 2, 'login', 'User logged in', NULL, NULL, '2025-09-28 02:27:18'),
(18, 2, 'logout', 'User logged out', NULL, NULL, '2025-09-28 02:29:17'),
(19, 5, 'login', 'User logged in', NULL, NULL, '2025-09-28 02:29:21'),
(20, 5, 'tournament_registration', 'Registered for tournament: FIFA World Series', NULL, NULL, '2025-09-28 02:29:31'),
(21, 5, 'logout', 'User logged out', NULL, NULL, '2025-09-28 02:32:20'),
(22, 2, 'login', 'User logged in', NULL, NULL, '2025-09-28 02:32:25'),
(23, 2, 'payment_update', 'Updated payment status for registration 1 to paid', NULL, NULL, '2025-09-28 02:32:54'),
(24, 2, 'payment_update', 'Updated payment status for registration 1 to paid', NULL, NULL, '2025-09-28 02:32:58'),
(25, 2, 'user_role_update', 'Updated user 5 to verified_user', NULL, NULL, '2025-09-28 02:33:45'),
(26, 2, 'logout', 'User logged out', NULL, NULL, '2025-09-28 02:34:05'),
(27, NULL, 'signup', 'User registered', NULL, NULL, '2025-09-28 02:34:32'),
(28, NULL, 'logout', 'User logged out', NULL, NULL, '2025-09-28 02:34:49'),
(29, 2, 'login', 'User logged in', NULL, NULL, '2025-09-28 02:34:51'),
(30, 2, 'user_role_update', 'Updated user 6 to user', NULL, NULL, '2025-09-28 02:35:07'),
(31, 2, 'logout', 'User logged out', NULL, NULL, '2025-09-28 02:35:19'),
(32, 7, 'signup', 'User registered', NULL, NULL, '2025-09-28 02:37:07'),
(33, 7, 'logout', 'User logged out', NULL, NULL, '2025-09-28 02:37:21'),
(34, 2, 'login', 'User logged in', NULL, NULL, '2025-09-28 02:37:25'),
(35, 2, 'user_delete', 'Deleted user 6', NULL, NULL, '2025-09-28 02:37:38'),
(36, 2, 'user_role_update', 'Updated user 7 to user', NULL, NULL, '2025-09-28 02:37:46'),
(37, 2, 'logout', 'User logged out', NULL, NULL, '2025-09-28 02:37:49'),
(38, 5, 'login', 'User logged in', NULL, NULL, '2025-09-28 02:39:37'),
(39, 5, 'logout', 'User logged out', NULL, NULL, '2025-09-28 02:41:39'),
(40, 2, 'login', 'User logged in', NULL, NULL, '2025-09-28 02:41:43'),
(41, 2, 'settings_update', 'Updated system settings', NULL, NULL, '2025-09-28 03:13:18'),
(42, 2, 'logout', 'User logged out', NULL, NULL, '2025-09-28 03:13:22'),
(43, 2, 'login', 'User logged in', NULL, NULL, '2025-09-28 03:13:24'),
(44, 2, 'wallet_topup', 'Added $1,000.00 to wallet via paypal', NULL, NULL, '2025-09-28 03:29:23'),
(45, 2, 'tournament_registration', 'Registered for tournament: FIFA World Series using wallet', NULL, NULL, '2025-09-28 03:34:04'),
(46, 2, 'registration_update', 'Updated registration 1 to approved', NULL, NULL, '2025-09-28 03:34:49'),
(47, 2, 'logout', 'User logged out', NULL, NULL, '2025-09-28 03:35:03'),
(48, 2, 'login', 'User logged in', NULL, NULL, '2025-09-28 03:35:07'),
(49, 2, 'admin_wallet_credit', 'Added $500.00 to user ID 5 wallet', NULL, NULL, '2025-09-28 03:36:11'),
(50, 2, 'logout', 'User logged out', NULL, NULL, '2025-09-28 03:36:17'),
(51, 5, 'login', 'User logged in', NULL, NULL, '2025-09-28 03:36:22');

-- --------------------------------------------------------

--
-- Table structure for table `coupons`
--

CREATE TABLE `coupons` (
  `id` int(11) NOT NULL,
  `code` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `discount_type` enum('percentage','fixed') NOT NULL,
  `discount_value` decimal(10,2) NOT NULL,
  `min_amount` decimal(10,2) DEFAULT 0.00,
  `max_discount` decimal(10,2) DEFAULT NULL,
  `usage_limit` int(11) DEFAULT NULL,
  `used_count` int(11) DEFAULT 0,
  `valid_from` datetime NOT NULL,
  `valid_until` datetime NOT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `coupon_usage`
--

CREATE TABLE `coupon_usage` (
  `id` int(11) NOT NULL,
  `coupon_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `registration_id` int(11) NOT NULL,
  `discount_amount` decimal(10,2) NOT NULL,
  `used_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `games`
--

CREATE TABLE `games` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `category` enum('esports','sports') DEFAULT 'esports',
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `games`
--

INSERT INTO `games` (`id`, `name`, `description`, `image`, `category`, `status`, `created_at`) VALUES
(1, 'Counter-Strike 2', 'Tactical first-person shooter', NULL, 'esports', 'active', '2025-09-28 01:39:39'),
(2, 'Valorant', 'Tactical hero shooter', NULL, 'esports', 'active', '2025-09-28 01:39:39'),
(3, 'League of Legends', 'Multiplayer online battle arena', NULL, 'esports', 'active', '2025-09-28 01:39:39'),
(4, 'Dota 2', 'Multiplayer online battle arena', NULL, 'esports', 'active', '2025-09-28 01:39:39'),
(5, 'Fortnite', 'Battle royale game', NULL, 'esports', 'active', '2025-09-28 01:39:39'),
(6, 'Rocket League', 'Vehicular soccer video game', NULL, 'esports', 'active', '2025-09-28 01:39:39'),
(7, 'FIFA 24', 'Football simulation game', NULL, 'esports', 'active', '2025-09-28 01:39:39'),
(8, 'Call of Duty', 'First-person shooter', NULL, 'esports', 'active', '2025-09-28 01:39:39'),
(9, 'Apex Legends', 'Battle royale hero shooter', NULL, 'esports', 'active', '2025-09-28 01:39:39'),
(10, 'Overwatch 2', 'Hero-based first-person shooter', NULL, 'esports', 'active', '2025-09-28 01:39:39');

-- --------------------------------------------------------

--
-- Table structure for table `payment_gateways`
--

CREATE TABLE `payment_gateways` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `display_name` varchar(100) NOT NULL,
  `is_active` tinyint(1) DEFAULT 0,
  `config` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`config`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payment_gateways`
--

INSERT INTO `payment_gateways` (`id`, `name`, `display_name`, `is_active`, `config`, `created_at`) VALUES
(1, 'razorpay', 'Razorpay', 0, NULL, '2025-09-28 01:39:39'),
(2, 'stripe', 'Stripe', 0, NULL, '2025-09-28 01:39:39'),
(3, 'paypal', 'PayPal', 1, NULL, '2025-09-28 01:39:39');

-- --------------------------------------------------------

--
-- Table structure for table `registrations`
--

CREATE TABLE `registrations` (
  `id` int(11) NOT NULL,
  `tournament_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `team_id` int(11) DEFAULT NULL,
  `registration_type` enum('solo','team') NOT NULL,
  `status` enum('pending','approved','rejected','cancelled') DEFAULT 'pending',
  `payment_status` enum('pending','paid','failed','refunded') DEFAULT 'pending',
  `payment_id` varchar(255) DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `amount_paid` decimal(10,2) DEFAULT 0.00,
  `registration_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `registrations`
--

INSERT INTO `registrations` (`id`, `tournament_id`, `user_id`, `team_id`, `registration_type`, `status`, `payment_status`, `payment_id`, `payment_method`, `amount_paid`, `registration_date`) VALUES
(1, 1, 5, NULL, 'solo', 'approved', 'paid', NULL, NULL, 500.00, '2025-09-28 02:29:31'),
(3, 1, 2, NULL, 'solo', 'approved', 'paid', 'WALLET_1759030444_2', 'wallet', 525.00, '2025-09-28 03:34:04');

-- --------------------------------------------------------

--
-- Table structure for table `results`
--

CREATE TABLE `results` (
  `id` int(11) NOT NULL,
  `tournament_id` int(11) NOT NULL,
  `registration_id` int(11) NOT NULL,
  `match_number` int(11) NOT NULL,
  `opponent_registration_id` int(11) DEFAULT NULL,
  `score` varchar(50) DEFAULT NULL,
  `winner` tinyint(1) DEFAULT NULL,
  `match_date` datetime DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `setting_key`, `setting_value`, `description`, `updated_at`) VALUES
(1, 'site_name', 'Esports Hub', 'Website name', '2025-09-28 03:13:18'),
(2, 'site_description', 'Premier Tournament Management Platform', 'Website description', '2025-09-28 03:13:18'),
(3, 'currency', 'USD', 'Default currency', '2025-09-28 03:13:18'),
(4, 'tax_rate', '2', 'Tax rate percentage', '2025-09-28 03:13:18'),
(5, 'email_notifications', '1', 'Enable email notifications', '2025-09-28 03:13:18'),
(6, 'registration_fee_percentage', '5', 'Platform fee percentage', '2025-09-28 03:13:18'),
(7, 'max_team_size', '5', 'Maximum team size', '2025-09-28 03:13:18'),
(8, 'min_team_size', '2', 'Minimum team size', '2025-09-28 03:13:18');

-- --------------------------------------------------------

--
-- Table structure for table `support_tickets`
--

CREATE TABLE `support_tickets` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `subject` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `status` enum('open','in_progress','resolved','closed') DEFAULT 'open',
  `priority` enum('low','medium','high','urgent') DEFAULT 'medium',
  `assigned_to` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `support_ticket_replies`
--

CREATE TABLE `support_ticket_replies` (
  `id` int(11) NOT NULL,
  `ticket_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `is_admin_reply` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `teams`
--

CREATE TABLE `teams` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `captain_id` int(11) NOT NULL,
  `max_members` int(11) DEFAULT 5,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `team_members`
--

CREATE TABLE `team_members` (
  `id` int(11) NOT NULL,
  `team_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `role` enum('captain','member') DEFAULT 'member',
  `joined_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tournaments`
--

CREATE TABLE `tournaments` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `game_id` int(11) NOT NULL,
  `tournament_type` enum('solo','team') NOT NULL,
  `max_participants` int(11) DEFAULT NULL,
  `entry_fee` decimal(10,2) DEFAULT 0.00,
  `prize_pool` decimal(12,2) NOT NULL,
  `start_date` datetime NOT NULL,
  `end_date` datetime NOT NULL,
  `registration_deadline` datetime NOT NULL,
  `rules` text DEFAULT NULL,
  `schedule` text DEFAULT NULL,
  `banner_image` varchar(255) DEFAULT NULL,
  `status` enum('upcoming','ongoing','completed','cancelled') DEFAULT 'upcoming',
  `featured` tinyint(1) DEFAULT 0,
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tournaments`
--

INSERT INTO `tournaments` (`id`, `title`, `description`, `game_id`, `tournament_type`, `max_participants`, `entry_fee`, `prize_pool`, `start_date`, `end_date`, `registration_deadline`, `rules`, `schedule`, `banner_image`, `status`, `featured`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'FIFA World Series', 'FIFA 2024', 7, 'solo', 22, 500.00, 20000.00, '2025-10-07 03:30:00', '2025-10-11 03:30:00', '2025-10-06 03:30:00', 'No Mod is allowed', '', NULL, 'upcoming', 1, 2, '2025-09-28 02:29:15', '2025-09-28 02:29:15');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `profile_picture` varchar(255) DEFAULT NULL,
  `role` enum('user','admin','moderator') DEFAULT 'user',
  `status` enum('active','inactive','banned') DEFAULT 'active',
  `email_verified` tinyint(1) DEFAULT 0,
  `verification_token` varchar(255) DEFAULT NULL,
  `reset_token` varchar(255) DEFAULT NULL,
  `reset_token_expires` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `profile_picture`, `role`, `status`, `email_verified`, `verification_token`, `reset_token`, `reset_token_expires`, `created_at`, `updated_at`) VALUES
(2, 'Israt Jahan Anisha', 'angelisrat792@gmail.com', '$2y$10$EQ9G/e1ysAy9bv4jTdkooOncQ3cn5JyvZOMkugIvgXGQwDbbiNbR.', NULL, 'admin', 'active', 0, '53a76dc3a6663c9abd1e31db2cb1f0a3a426282cff362a9e9fb39c1f57f01759', NULL, NULL, '2025-09-28 01:48:08', '2025-09-28 01:57:29'),
(5, 'Sakib Hasan', 'sakibhasan123@gmail.com', '$2y$10$nkGZg/gy7M8fFeRNGvyUR.wFMH/XXyxDpaY/NfYrraLa8Ffzv6KYu', NULL, '', 'active', 0, '75dd30b4563df0a5eedfa7210e00ccb841d5899f5bd35d8fe0b0a15703e0ccc1', NULL, NULL, '2025-09-28 02:27:03', '2025-09-28 02:33:45'),
(7, 'temp user2', 'wegacil733@bitmens.com', '$2y$10$nrMuAkfEmHd3UJqvTh9vx.nYNOh/2S7LuNVvfQvSRrxKeSmzN2dcO', NULL, 'user', 'banned', 0, 'b9ef4843f50f71d0dd38d5ef25d0b1d79ea97fa0ce98d8e0f79d96296ac0cc65', NULL, NULL, '2025-09-28 02:37:07', '2025-09-28 02:37:46');

-- --------------------------------------------------------

--
-- Table structure for table `wallets`
--

CREATE TABLE `wallets` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `balance` decimal(12,2) DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wallets`
--

INSERT INTO `wallets` (`id`, `user_id`, `balance`, `created_at`, `updated_at`) VALUES
(1, 2, 475.00, '2025-09-28 03:27:39', '2025-09-28 03:34:04'),
(2, 5, 500.00, '2025-09-28 03:36:11', '2025-09-28 03:36:11');

-- --------------------------------------------------------

--
-- Table structure for table `wallet_transactions`
--

CREATE TABLE `wallet_transactions` (
  `id` int(11) NOT NULL,
  `wallet_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `type` enum('credit','debit') NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `balance_after` decimal(12,2) NOT NULL,
  `description` varchar(255) NOT NULL,
  `reference_type` enum('topup','tournament_payment','prize_money','admin_credit','refund') NOT NULL,
  `reference_id` int(11) DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `payment_id` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wallet_transactions`
--

INSERT INTO `wallet_transactions` (`id`, `wallet_id`, `user_id`, `type`, `amount`, `balance_after`, `description`, `reference_type`, `reference_id`, `payment_method`, `payment_id`, `created_at`) VALUES
(1, 1, 2, 'credit', 1000.00, 1000.00, 'Wallet top-up via Paypal', 'topup', NULL, 'paypal', 'PP17590301633671', '2025-09-28 03:29:23'),
(2, 1, 2, 'debit', 525.00, 475.00, 'Tournament registration: FIFA World Series', 'tournament_payment', 3, 'wallet', 'WALLET_1759030444_2', '2025-09-28 03:34:04'),
(3, 2, 5, 'credit', 500.00, 500.00, 'Prize Money of FFWS', 'admin_credit', NULL, 'admin', 'ADMIN_1759030571', '2025-09-28 03:36:11');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_activity_logs_user_id` (`user_id`),
  ADD KEY `idx_activity_logs_created_at` (`created_at`);

--
-- Indexes for table `coupons`
--
ALTER TABLE `coupons`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Indexes for table `coupon_usage`
--
ALTER TABLE `coupon_usage`
  ADD PRIMARY KEY (`id`),
  ADD KEY `coupon_id` (`coupon_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `registration_id` (`registration_id`);

--
-- Indexes for table `games`
--
ALTER TABLE `games`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payment_gateways`
--
ALTER TABLE `payment_gateways`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `registrations`
--
ALTER TABLE `registrations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_tournament_user` (`tournament_id`,`user_id`),
  ADD KEY `team_id` (`team_id`),
  ADD KEY `idx_registrations_user_id` (`user_id`),
  ADD KEY `idx_registrations_tournament_id` (`tournament_id`),
  ADD KEY `idx_registrations_status` (`status`);

--
-- Indexes for table `results`
--
ALTER TABLE `results`
  ADD PRIMARY KEY (`id`),
  ADD KEY `registration_id` (`registration_id`),
  ADD KEY `opponent_registration_id` (`opponent_registration_id`),
  ADD KEY `idx_results_tournament_id` (`tournament_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indexes for table `support_tickets`
--
ALTER TABLE `support_tickets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `assigned_to` (`assigned_to`);

--
-- Indexes for table `support_ticket_replies`
--
ALTER TABLE `support_ticket_replies`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ticket_id` (`ticket_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `teams`
--
ALTER TABLE `teams`
  ADD PRIMARY KEY (`id`),
  ADD KEY `captain_id` (`captain_id`);

--
-- Indexes for table `team_members`
--
ALTER TABLE `team_members`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_team_member` (`team_id`,`user_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `tournaments`
--
ALTER TABLE `tournaments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `idx_tournaments_status` (`status`),
  ADD KEY `idx_tournaments_start_date` (`start_date`),
  ADD KEY `idx_tournaments_game_id` (`game_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `wallets`
--
ALTER TABLE `wallets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_user_wallet` (`user_id`);

--
-- Indexes for table `wallet_transactions`
--
ALTER TABLE `wallet_transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `wallet_id` (`wallet_id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `coupons`
--
ALTER TABLE `coupons`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `coupon_usage`
--
ALTER TABLE `coupon_usage`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `games`
--
ALTER TABLE `games`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `payment_gateways`
--
ALTER TABLE `payment_gateways`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `registrations`
--
ALTER TABLE `registrations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `results`
--
ALTER TABLE `results`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `support_tickets`
--
ALTER TABLE `support_tickets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `support_ticket_replies`
--
ALTER TABLE `support_ticket_replies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `teams`
--
ALTER TABLE `teams`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `team_members`
--
ALTER TABLE `team_members`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tournaments`
--
ALTER TABLE `tournaments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `wallets`
--
ALTER TABLE `wallets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `wallet_transactions`
--
ALTER TABLE `wallet_transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `coupon_usage`
--
ALTER TABLE `coupon_usage`
  ADD CONSTRAINT `coupon_usage_ibfk_1` FOREIGN KEY (`coupon_id`) REFERENCES `coupons` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `coupon_usage_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `coupon_usage_ibfk_3` FOREIGN KEY (`registration_id`) REFERENCES `registrations` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `registrations`
--
ALTER TABLE `registrations`
  ADD CONSTRAINT `registrations_ibfk_1` FOREIGN KEY (`tournament_id`) REFERENCES `tournaments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `registrations_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `registrations_ibfk_3` FOREIGN KEY (`team_id`) REFERENCES `teams` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `results`
--
ALTER TABLE `results`
  ADD CONSTRAINT `results_ibfk_1` FOREIGN KEY (`tournament_id`) REFERENCES `tournaments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `results_ibfk_2` FOREIGN KEY (`registration_id`) REFERENCES `registrations` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `results_ibfk_3` FOREIGN KEY (`opponent_registration_id`) REFERENCES `registrations` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `support_tickets`
--
ALTER TABLE `support_tickets`
  ADD CONSTRAINT `support_tickets_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `support_tickets_ibfk_2` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `support_ticket_replies`
--
ALTER TABLE `support_ticket_replies`
  ADD CONSTRAINT `support_ticket_replies_ibfk_1` FOREIGN KEY (`ticket_id`) REFERENCES `support_tickets` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `support_ticket_replies_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `teams`
--
ALTER TABLE `teams`
  ADD CONSTRAINT `teams_ibfk_1` FOREIGN KEY (`captain_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `team_members`
--
ALTER TABLE `team_members`
  ADD CONSTRAINT `team_members_ibfk_1` FOREIGN KEY (`team_id`) REFERENCES `teams` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `team_members_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tournaments`
--
ALTER TABLE `tournaments`
  ADD CONSTRAINT `tournaments_ibfk_1` FOREIGN KEY (`game_id`) REFERENCES `games` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tournaments_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `wallets`
--
ALTER TABLE `wallets`
  ADD CONSTRAINT `wallets_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `wallet_transactions`
--
ALTER TABLE `wallet_transactions`
  ADD CONSTRAINT `wallet_transactions_ibfk_1` FOREIGN KEY (`wallet_id`) REFERENCES `wallets` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `wallet_transactions_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
