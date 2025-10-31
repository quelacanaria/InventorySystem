-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 31, 2025 at 07:09 AM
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
-- Database: `databasenilajim`
--

-- --------------------------------------------------------

--
-- Table structure for table `activitylogs`
--

CREATE TABLE `activitylogs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `action_made` text NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activitylogs`
--

INSERT INTO `activitylogs` (`id`, `user_id`, `action_made`, `created_at`) VALUES
(1106, 87, 'ADD- NAME: DADASDDASDASD, QUANTITY: 12, UNIT: DASDAS, IMAGES: DASDAS, MFG: 2024-08-22, EXP: 2025-05-22, DESCRIPTION: DASDAS, created_by: 87, created_at: 2024-08-22 16:54:25, updated_at: 2024-08-22 16:54:25, ARCHIVED:', '2024-08-22 16:54:25'),
(1107, 87, 'ADD- NAME: ff, QUANTITY: 2, UNIT: DASDAS, IMAGES: user-1761889927.png, MFG: 2025-10-09, EXP: 2025-10-22, DESCRIPTION: dasdad, created_by: 87, created_at: 2025-10-31 13:52:07, updated_at: 2025-10-31 13:52:07, ARCHIVED:', '2025-10-31 13:52:07');

-- --------------------------------------------------------

--
-- Table structure for table `loginlogs`
--

CREATE TABLE `loginlogs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `login_logout` text NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `loginlogs`
--

INSERT INTO `loginlogs` (`id`, `user_id`, `login_logout`, `created_at`) VALUES
(184, 87, 'User \"hommarborres123\" logged in at \"2024-08-22 16:52:52\"', '2024-08-22 16:52:52'),
(185, 87, 'User \"hommarborres123\" logged out at \"2024-08-22 16:53:42\"', '2024-08-22 16:53:42'),
(186, 87, 'User \"hommarborres123\" logged in at \"2024-08-22 16:53:54\"', '2024-08-22 16:53:54'),
(187, 87, 'User \"hommarborres123\" logged out at \"2024-08-22 16:54:52\"', '2024-08-22 16:54:52'),
(188, 87, 'User \"hommarborres123\" logged in at \"2025-10-31 13:50:44\"', '2025-10-31 13:50:44');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `NAME` varchar(191) NOT NULL,
  `QUANTITY` int(100) NOT NULL,
  `UNIT` varchar(50) NOT NULL,
  `MFG` date NOT NULL,
  `EXP` date DEFAULT NULL,
  `IMAGES` varchar(100) DEFAULT NULL,
  `created_by` int(11) NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `DESCRIPTION` text NOT NULL,
  `ARCHIVED` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `NAME`, `QUANTITY`, `UNIT`, `MFG`, `EXP`, `IMAGES`, `created_by`, `created_at`, `updated_at`, `DESCRIPTION`, `ARCHIVED`) VALUES
(397, 'DADASDDASDASD', 12, 'DASDAS', '2024-08-22', '2025-05-22', 'DASDAS', 87, '2024-08-22 16:54:25', '2024-08-22 16:54:25', 'DASDAS', 0),
(398, 'ff', 2, 'DASDAS', '2025-10-09', '2025-10-22', 'user-1761889927.png', 87, '2025-10-31 13:52:07', '2025-10-31 13:52:07', 'dasdad', 0);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `password` varchar(300) NOT NULL,
  `email` varchar(50) NOT NULL,
  `position` varchar(100) NOT NULL DEFAULT 'User',
  `user_pic` varchar(100) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `update_at` datetime NOT NULL,
  `ARCHIVED` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `password`, `email`, `position`, `user_pic`, `created_at`, `update_at`, `ARCHIVED`) VALUES
(87, 'HOMMAR', 'BORRES', 'hatdog123', 'hommarborres123', 'Admin', 'user-1686613890.jpg', '2023-05-16 08:50:45', '2023-06-13 07:52:10', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activitylogs`
--
ALTER TABLE `activitylogs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `loginlogs`
--
ALTER TABLE `loginlogs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_user` (`created_by`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activitylogs`
--
ALTER TABLE `activitylogs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1108;

--
-- AUTO_INCREMENT for table `loginlogs`
--
ALTER TABLE `loginlogs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=189;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=399;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=194;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activitylogs`
--
ALTER TABLE `activitylogs`
  ADD CONSTRAINT `activitylogs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE NO ACTION;

--
-- Constraints for table `loginlogs`
--
ALTER TABLE `loginlogs`
  ADD CONSTRAINT `loginlogs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_user` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
