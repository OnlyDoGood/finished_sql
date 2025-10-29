-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 29, 2025 at 02:07 PM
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
-- Database: `work_it_out`
--

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `user_id`, `username`, `email`, `message`, `created_at`) VALUES
(1, 32, 'bedsheet', 'bed@gmail.com', 'bdbdbdbbdb', '2025-10-29 01:15:49'),
(2, 32, 'bedsheet', 'bed@gmail.com', 'good job bro', '2025-10-29 01:17:01'),
(3, 32, 'bedsheet', 'bed@gmail.com', 'heyyy', '2025-10-29 01:23:45');

-- --------------------------------------------------------

--
-- Table structure for table `memberships`
--

CREATE TABLE `memberships` (
  `id` int(11) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `plan` enum('Basic','Premium','Ultimate') NOT NULL,
  `duration` varchar(50) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `stripe_session_id` varchar(255) NOT NULL,
  `payment_status` enum('pending','succeeded','failed') DEFAULT 'pending',
  `created_at` datetime DEFAULT current_timestamp(),
  `stripe_payment_id` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `memberships`
--

INSERT INTO `memberships` (`id`, `full_name`, `email`, `phone`, `plan`, `duration`, `amount`, `stripe_session_id`, `payment_status`, `created_at`, `stripe_payment_id`) VALUES
(1, 'bedside', 'bedside@gmail.com', '123456789112', 'Ultimate', '12 months', 1548.00, '', 'pending', '2025-10-25 03:55:52', 'pi_3SLxZtLVR2toEZjC1yO2mGwW'),
(2, 'cunt', 'cunt@gmail.com', '09099999999', 'Premium', '1 month', 79.00, '', 'pending', '2025-10-26 02:03:24', 'pi_3SMIMdLVR2toEZjC0QxOd73V'),
(3, 'new user', 'newuser@gmail.com', '12234456789', 'Ultimate', '1 month', 129.00, '', 'pending', '2025-10-26 02:30:15', 'pi_3SMImcLVR2toEZjC1TrpWRDa'),
(4, 'new user', 'newuser@gmail.com', '12234456789', 'Ultimate', '1 month', 129.00, '', 'pending', '2025-10-26 02:30:49', 'pi_3SMImcLVR2toEZjC1TrpWRDa'),
(5, 'new user', 'newuser@gmail.com', '12234456789', 'Ultimate', '1 month', 129.00, '', 'pending', '2025-10-26 02:36:33', 'pi_3SMImcLVR2toEZjC1TrpWRDa'),
(6, 'newer user', 'neweruser@gmail.com', '09087564234', 'Premium', '1 month', 79.00, '', 'pending', '2025-10-27 23:53:05', 'pi_3SMzHcLVR2toEZjC0Bcsmfh3'),
(7, 'last user', 'test@gmail.com', '09043929283', 'Basic', '1 month', 49.00, '', 'pending', '2025-10-28 01:27:11', 'pi_3SN0kgLVR2toEZjC03btlh9b'),
(8, 'black jean', 'black@gmail.com', '09404333212', 'Premium', '3 months', 237.00, '', 'pending', '2025-10-28 01:50:16', 'pi_3SN171LVR2toEZjC0lfitUmG'),
(9, 'bed sheet', 'bed@gmail.com', '09043337377', 'Ultimate', '3 months', 387.00, '', 'succeeded', '2025-10-28 01:56:27', 'pi_3SN1D0LVR2toEZjC0d24L0RF'),
(10, 'kareva', 'karev@gmail.com', '09373765326', 'Basic', '6 months', 294.00, '', 'pending', '2025-10-29 09:12:56', 'pi_3SNUUxLVR2toEZjC0HTJriXv'),
(11, 'viktor   gykores', 'viktor@gmail.com', '09207226626', 'Premium', '3 months', 237.00, '', 'failed', '2025-10-29 09:32:49', 'pi_3SNUoALVR2toEZjC0V6Vazho');

-- --------------------------------------------------------

--
-- Table structure for table `memberships_temp`
--

CREATE TABLE `memberships_temp` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `plan` varchar(50) DEFAULT NULL,
  `duration` varchar(50) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `stripe_payment_id` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `memberships_temp`
--

INSERT INTO `memberships_temp` (`id`, `full_name`, `email`, `phone`, `plan`, `duration`, `amount`, `stripe_payment_id`, `created_at`) VALUES
(1, 'Curtain Falls', 'admins@gmail.com', '12345678911', 'Basic', '3 months', 147.00, NULL, '2025-10-25 03:27:48'),
(2, 'Curtain Falls', 'admins@gmail.com', '12345678911', 'Basic', '3 months', 147.00, NULL, '2025-10-25 03:28:21'),
(3, 'bedside', 'bedside@gmail.com', '123456789112', 'Ultimate', '12 months', 1548.00, NULL, '2025-10-25 03:50:51'),
(4, 'cunt', 'cunt@gmail.com', '09099999999', 'Premium', '1 month', 79.00, NULL, '2025-10-26 02:02:06'),
(5, 'new user', 'newuser@gmail.com', '12234456789', 'Ultimate', '1 month', 129.00, NULL, '2025-10-26 02:29:30'),
(6, 'karevb', 'karev@gmail.com', '08098879678', 'Premium', '3 months', 237.00, NULL, '2025-10-27 03:19:03'),
(7, 'karevb', 'karev@gmail.com', '08098879678', 'Premium', '3 months', 237.00, NULL, '2025-10-27 03:20:41'),
(8, 'karevb', 'karev@gmail.com', '09086775445', 'Basic', '12 months', 588.00, NULL, '2025-10-27 03:25:15'),
(9, 'newer user', 'neweruser@gmail.com', '09087564234', 'Premium', '1 month', 79.00, NULL, '2025-10-27 23:52:31'),
(10, 'last user', 'test@gmail.com', '09043929283', 'Basic', '1 month', 49.00, NULL, '2025-10-28 01:00:31'),
(11, 'last user', 'test@gmail.com', '09043929283', 'Basic', '1 month', 49.00, NULL, '2025-10-28 01:26:35'),
(12, 'black jean', 'black@gmail.com', '09404333212', 'Premium', '3 months', 237.00, NULL, '2025-10-28 01:49:46'),
(13, 'bed sheet', 'bed@gmail.com', '09043337377', 'Ultimate', '3 months', 387.00, NULL, '2025-10-28 01:55:58');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(199) NOT NULL,
  `firstname` varchar(255) NOT NULL,
  `lastname` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `is_ban` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0=unban, 1=banned',
  `role` varchar(100) NOT NULL COMMENT 'admin,user',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `firstname`, `lastname`, `username`, `email`, `password`, `is_ban`, `role`, `created_at`) VALUES
(15, 'devtes', '', '', 'devtested', 'admin2@gmail.com1', '$2y$10$oaZEpsXMHum/TzRCZKB53ufYYPo90PGocuaymFDm1zujkNcmIKEti', 0, 'user', '2025-10-16 12:21:08'),
(18, 'Liasu Habeeb', '', '', 'karenb', 'karen@gmail.com', '$2y$10$HHcLlQnyk2VKzzizetT30OcI.XaoiNMWIvakV8R23HQe/EEuQlUA6', 0, 'user', '2025-10-17 01:17:55'),
(19, 'brainy', 'brain', 'niac', 'brainiac', 'brainiac@gmail.com', '1234', 0, 'user', '2025-10-18 01:30:21'),
(20, 'insomniac', '', '', 'insom', 'insomniac@gmail.com', '$2y$10$2VPlpYVCIrM7Xowgkw.EJ.MAKJNV22bwXZiXB2ZG0tF39FVSLfica', 0, 'admin', '2025-10-18 02:16:39'),
(21, '', 'liasu', 'habeeb', 'hshshhshs', 'hshshs@gmail.com', '$2y$10$FmT/0.SqrQWASQNuo3rHhuU04GNlDwned5p.YO6zWgGj7VJxrby/e', 0, 'user', '2025-10-18 02:23:29'),
(22, '', 'user', 'new', 'newuser', 'newuser@gmail.com', '$2y$10$M26xX7DQ5DBsGaVDD0J9YOL0JhvXfm2pYmBsT/1ZZyG59T/z8REzq', 0, 'user', '2025-10-19 13:06:43'),
(23, '', 'newest', 'user', 'newestuser', 'newest@gmail.com', '$2y$10$Cve7BNxI0UCaQQVCQST6zOHsJELpH14foGYkiJdAqoHGtrnviK.qe', 0, 'user', '2025-10-26 01:55:21'),
(24, '', 'gyokores', 'viktor', 'bane', 'viktor@gmail.com', '$2y$10$VTCm2Ux7hIWOc0EB9bSt1evjztPYRInSmEniwFa6VdKBr8EuBjJ3u', 0, 'user', '2025-10-26 11:01:35'),
(25, 'kara', 'testedd', 'ted', 'tedd', 'tedd@gmail.com', '$2y$10$dV4AUtSLeQxsMaPczrUYuexRObYVzvvJP/VZs1fHRUMR3m/yi/0/i', 0, 'admin', '2025-10-26 11:10:39'),
(26, '', 'karev', 'kareva', 'kareven', 'karev@gmail.com', '$2y$10$0TNzU.PMAmvslOTdBzMINe7oiR8Bbe1V3JscvJSVw1hOOHzQjtt2m', 0, 'user', '2025-10-26 11:51:53'),
(27, '', 'newer', 'user', 'neweruser', 'neweruser@gmail.com', '$2y$10$XN.rOirPVI2N7y4bouKOP.4FcK/4oGwO9.RZtsCVNw/tFZo7sC/1e', 0, 'user', '2025-10-27 22:50:19'),
(28, '', 'last', 'user', 'test', 'test@gmail.com', '$2y$10$I.mG5wkKIRni.lmuE7zzhevkVIF0A.IjLzQCLsYYVQC3UQ1GViTBa', 0, 'user', '2025-10-27 23:59:37'),
(29, '', 'first', 'test', 'usering', 'usering@gmail.com', '$2y$10$erqs5y4k7a.F0dWxD4lqhOPv/ot4KpGrz0G8V2l7aPW7t2BwDbCCq', 0, 'user', '2025-10-28 00:29:48'),
(30, '', 'jean', 'blue', 'bluejean', 'blue@gmail.com', '$2y$10$Fn15XWQjUFkbvt75OrhX8OX.otk9.roqRfzXvr1omQpTnD.oWY4F.', 0, 'user', '2025-10-28 00:33:09'),
(31, '', 'black', 'jean', 'blackjean', 'black@gmail.com', '$2y$10$7O0z6VmDGP5Ga1t5dI8CLuf.tq4ktWmezGVcxTfVmBvalB0AHcUAC', 0, 'user', '2025-10-28 00:48:24'),
(32, '', 'bed', 'sheet', 'bedsheet', 'bed@gmail.com', '$2y$10$tAfAsjbOSFduuBTkXsJpOOq5nl7FQmTrYHjpUu9Prh6dz82lpKu0G', 0, 'user', '2025-10-28 00:54:05');

-- --------------------------------------------------------

--
-- Table structure for table `user_profile`
--

CREATE TABLE `user_profile` (
  `id` int(11) NOT NULL,
  `user_id` int(11) UNSIGNED NOT NULL,
  `goal` varchar(50) NOT NULL,
  `gender` varchar(20) NOT NULL,
  `age` int(11) NOT NULL,
  `weight` decimal(5,2) NOT NULL,
  `height` decimal(5,2) NOT NULL,
  `activity_level` varchar(30) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_profile`
--

INSERT INTO `user_profile` (`id`, `user_id`, `goal`, `gender`, `age`, `weight`, `height`, `activity_level`, `created_at`) VALUES
(6, 19, 'Gain Weight', 'Female', 22, 22.00, 22.00, 'Moderately active', '2025-10-18 01:30:49'),
(7, 21, 'Maintain Weight', 'Female', 34, 34.00, 34.00, 'Lightly active', '2025-10-18 02:23:48'),
(8, 22, 'Maintain Weight', 'Male', 66, 666.00, 99.00, 'Sedentary', '2025-10-19 13:07:11'),
(9, 24, 'Lose Weight', 'Other', 22, 344.00, 555.00, 'Lightly active', '2025-10-26 11:10:01'),
(10, 25, 'Gain Weight', 'Male', 21, 34.00, 666.00, 'Sedentary', '2025-10-26 11:33:56'),
(11, 26, 'Maintain Weight', 'Female', 34, 78.00, 76.00, 'Lightly active', '2025-10-26 12:05:10'),
(12, 27, 'Lose Weight', 'Male', 34, 78.00, 145.00, 'Sedentary', '2025-10-27 22:50:46'),
(13, 27, 'Lose Weight', 'Male', 34, 78.00, 145.00, 'Sedentary', '2025-10-27 22:51:28'),
(14, 28, 'Maintain Weight', 'Male', 14, 222.00, 123.00, 'Moderately active', '2025-10-27 23:59:59'),
(15, 29, 'Maintain Weight', 'Male', 55, 56.00, 123.00, 'Lightly active', '2025-10-28 00:30:21'),
(16, 30, 'Gain Weight', 'Male', 44, 56.00, 78.00, 'Lightly active', '2025-10-28 00:47:38'),
(17, 30, 'Maintain Weight', 'Female', 87, 98.00, 97.00, 'Sedentary', '2025-10-28 00:48:42'),
(18, 32, 'Lose Weight', 'Male', 15, 333.00, 455.00, 'Sedentary', '2025-10-28 00:54:32');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `memberships`
--
ALTER TABLE `memberships`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `memberships_temp`
--
ALTER TABLE `memberships_temp`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_profile`
--
ALTER TABLE `user_profile`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_userprofile_user` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `memberships`
--
ALTER TABLE `memberships`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `memberships_temp`
--
ALTER TABLE `memberships_temp`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `user_profile`
--
ALTER TABLE `user_profile`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD CONSTRAINT `contact_messages_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_profile`
--
ALTER TABLE `user_profile`
  ADD CONSTRAINT `fk_userprofile_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
