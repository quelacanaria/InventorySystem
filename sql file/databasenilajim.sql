-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 31, 2025 at 08:22 AM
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
(1107, 87, 'ADD- NAME: ff, QUANTITY: 2, UNIT: DASDAS, IMAGES: user-1761889927.png, MFG: 2025-10-09, EXP: 2025-10-22, DESCRIPTION: dasdad, created_by: 87, created_at: 2025-10-31 13:52:07, updated_at: 2025-10-31 13:52:07, ARCHIVED:', '2025-10-31 13:52:07'),
(1108, 87, 'ADD- user_pic: user-1761892271.png, first_name: QUEKENETH S., last_name: LACANARIA, email: QueCode, password: 12345678, position: Admin, created_at: 2025-10-31 14:31:11, update_at: 2025-10-31 14:31:11, ARCHIVED:', '2025-10-31 14:31:11'),
(1109, 87, 'UPDATED User Name \"\" at \"2025-10-31 14:36:28\". OLD DATA: {\"id\":397,\"name\":\"DADASDDASDASD\",\"quantity\":12,\"unit\":\"DASDAS\",\"MFG\":\"2024-08-22\",\"EXP\":\"2025-05-22\",\"IMAGES\":\"DASDAS\",\"created_by\":87,\"created_at\":\"2024-08-22 16:54:25\",\"updated_at\":\"2024-08-22 16:54:25\",\"DESCRIPTION\":\"DASDAS\",\"ARCHIVED\":0} NEW DATA: {\"name\":\"Soy Sauce\",\"DESCRIPTION\":\"Seasoning\",\"quantity\":\"12\",\"unit\":\"pcs\",\"MFG\":\"2024-08-22\",\"EXP\":\"2026-10-22\"}', '2025-10-31 14:36:28'),
(1110, 87, 'UPDATED User Name \"\" at \"2025-10-31 14:36:46\". OLD DATA: {\"id\":397,\"name\":\"Soy Sauce\",\"quantity\":12,\"unit\":\"pcs\",\"MFG\":\"2024-08-22\",\"EXP\":\"2026-10-22\",\"IMAGES\":\"DASDAS\",\"created_by\":87,\"created_at\":\"2024-08-22 16:54:25\",\"updated_at\":\"2025-10-31 14:36:28\",\"DESCRIPTION\":\"DASDAS\",\"ARCHIVED\":0} NEW DATA: {\"name\":\"Soy Sauce\",\"DESCRIPTION\":\"Seasoning\",\"quantity\":\"12\",\"unit\":\"pcs\",\"MFG\":\"2024-08-22\",\"EXP\":\"2026-10-22\"}', '2025-10-31 14:36:46'),
(1111, 87, 'UPDATED PRODUCT IMAGE \"\" at \"2025-10-31 14:37:09\". OLD DATA: \"DASDAS\" NEW DATA: \"product-1761892629.jpg\"', '2025-10-31 14:37:09'),
(1112, 87, 'UPDATED User Name \"\" at \"2025-10-31 14:45:33\". OLD DATA: {\"id\":397,\"name\":\"Soy Sauce\",\"quantity\":12,\"unit\":\"pcs\",\"MFG\":\"2024-08-22\",\"EXP\":\"2026-10-22\",\"IMAGES\":\"product-1761892629.jpg\",\"created_by\":87,\"created_at\":\"2024-08-22 16:54:25\",\"updated_at\":\"2025-10-31 14:37:09\",\"DESCRIPTION\":\"DASDAS\",\"ARCHIVED\":0} NEW DATA: {\"name\":\"Soy Sauce\",\"DESCRIPTION\":\"Seasonings\",\"quantity\":\"12\",\"unit\":\"pcs\",\"MFG\":\"2024-08-22\",\"EXP\":\"2026-10-22\"}', '2025-10-31 14:45:33'),
(1113, 87, 'UPDATED User Name \"\" at \"2025-10-31 14:47:27\". OLD DATA: {\"id\":397,\"name\":\"Soy Sauce\",\"quantity\":12,\"unit\":\"pcs\",\"MFG\":\"2024-08-22\",\"EXP\":\"2026-10-22\",\"IMAGES\":\"product-1761892629.jpg\",\"created_by\":87,\"created_at\":\"2024-08-22 16:54:25\",\"updated_at\":\"2025-10-31 14:45:33\",\"DESCRIPTION\":\"DASDAS\",\"ARCHIVED\":0} NEW DATA: {\"name\":\"Soy Sauce\",\"DESCRIPTION\":\"s\\r\\n\",\"quantity\":\"12\",\"unit\":\"pcs\",\"MFG\":\"2024-08-22\",\"EXP\":\"2026-10-22\"}', '2025-10-31 14:47:27'),
(1114, 87, 'UPDATED User Name \"\" at \"2025-10-31 14:56:01\". OLD DATA: {\"id\":397,\"name\":\"Soy Sauce\",\"quantity\":12,\"unit\":\"pcs\",\"MFG\":\"2024-08-22\",\"EXP\":\"2026-10-22\",\"IMAGES\":\"product-1761892629.jpg\",\"created_by\":87,\"created_at\":\"2024-08-22 16:54:25\",\"updated_at\":\"2025-10-31 14:47:27\",\"DESCRIPTION\":\"DASDAS\",\"ARCHIVED\":0} NEW DATA: {\"name\":\"Soy Sauce\",\"DESCRIPTION\":\"d\",\"quantity\":\"12\",\"unit\":\"pcs\",\"MFG\":\"2024-08-22\",\"EXP\":\"2026-10-22\"}', '2025-10-31 14:56:01'),
(1115, 87, 'UPDATED User Name \"\" at \"2025-10-31 14:59:29\". OLD DATA: {\"id\":397,\"name\":\"Soy Sauce\",\"quantity\":12,\"unit\":\"pcs\",\"MFG\":\"2024-08-22\",\"EXP\":\"2026-10-22\",\"IMAGES\":\"product-1761892629.jpg\",\"created_by\":87,\"created_at\":\"2024-08-22 16:54:25\",\"updated_at\":\"2025-10-31 14:56:01\",\"DESCRIPTION\":\"DASDAS\",\"ARCHIVED\":0} NEW DATA: {\"name\":\"Soy Sauce\",\"DESCRIPTION\":\"Seasoning\",\"quantity\":\"12\",\"unit\":\"pcs\",\"MFG\":\"2024-08-22\",\"EXP\":\"2026-10-22\"}', '2025-10-31 14:59:29'),
(1116, 87, 'UPDATED User Name \"\" at \"2025-10-31 15:00:14\". OLD DATA: {\"id\":398,\"name\":\"ff\",\"quantity\":2,\"unit\":\"DASDAS\",\"MFG\":\"2025-10-09\",\"EXP\":\"2025-10-22\",\"IMAGES\":\"user-1761889927.png\",\"created_by\":87,\"created_at\":\"2025-10-31 13:52:07\",\"updated_at\":\"2025-10-31 13:52:07\",\"DESCRIPTION\":\"dasdad\",\"ARCHIVED\":0} NEW DATA: {\"name\":\"Ketchup\",\"DESCRIPTION\":\"Seasoning\",\"quantity\":\"14\",\"unit\":\"DASDAS\",\"MFG\":\"2025-10-09\",\"EXP\":\"2027-12-22\"}', '2025-10-31 15:00:14'),
(1117, 87, 'UPDATED User Name \"\" at \"2025-10-31 15:00:28\". OLD DATA: {\"id\":398,\"name\":\"Ketchup\",\"quantity\":14,\"unit\":\"DASDAS\",\"MFG\":\"2025-10-09\",\"EXP\":\"2027-12-22\",\"IMAGES\":\"user-1761889927.png\",\"created_by\":87,\"created_at\":\"2025-10-31 13:52:07\",\"updated_at\":\"2025-10-31 15:00:14\",\"DESCRIPTION\":\"Seasoning\",\"ARCHIVED\":0} NEW DATA: {\"name\":\"Ketchup\",\"DESCRIPTION\":\"Seasoning\",\"quantity\":\"14\",\"unit\":\" pcs\",\"MFG\":\"2025-10-09\",\"EXP\":\"2027-12-22\"}', '2025-10-31 15:00:28'),
(1118, 87, 'UPDATED User Name \"\" at \"2025-10-31 15:00:37\". OLD DATA: {\"id\":397,\"name\":\"Soy Sauce\",\"quantity\":12,\"unit\":\"pcs\",\"MFG\":\"2024-08-22\",\"EXP\":\"2026-10-22\",\"IMAGES\":\"product-1761892629.jpg\",\"created_by\":87,\"created_at\":\"2024-08-22 16:54:25\",\"updated_at\":\"2025-10-31 14:59:29\",\"DESCRIPTION\":\"Seasoning\",\"ARCHIVED\":0} NEW DATA: {\"name\":\"Soy Sauce\",\"DESCRIPTION\":\"Seasoning\",\"quantity\":\"12\",\"unit\":\" pcs\",\"MFG\":\"2024-08-22\",\"EXP\":\"2026-10-22\"}', '2025-10-31 15:00:37'),
(1119, 87, 'UPDATED PRODUCT IMAGE \"\" at \"2025-10-31 15:00:51\". OLD DATA: \"user-1761889927.png\" NEW DATA: \"product-1761894051.jpg\"', '2025-10-31 15:00:51'),
(1120, 87, 'ADD- user_pic: user-1761894116.jpg, first_name: ELON, last_name: MUSK, email: Elonmusk123, password: 12345678, position: User, created_at: 2025-10-31 15:01:56, update_at: 2025-10-31 15:01:56, ARCHIVED:', '2025-10-31 15:01:56'),
(1121, 87, '{\"DELETED row\":{\"NAME\":null,\"QUANTITY\":null,\"UNIT\":null}}', '2025-10-31 15:02:30'),
(1122, 194, 'UPDATED USER IMAGE\"\" at \"2025-10-31 15:15:52\".OLD DATA:\"user-1686613890.jpg\"NEW DATA:\"user-1761894952.png\"', '2025-10-31 15:15:52'),
(1123, 194, 'UPDATED User Name \"QUEKENETH S.\" at \"2025-10-31 15:16:19\". OLD DATA: {\"id\":87,\"User Name\":\"HOMMAR\",\"\":\"BORRES\",\"password\":\"hatdog123\",\"\":\"hommarborres123\",\"\":\"Admin\",\"user_pic\":\"user-1761894952.png\",\"created_at\":\"2023-05-16 08:50:45\",\"update_at\":\"2025-10-31 15:15:52\",\"ARCHIVED\":0} NEW DATA: {\"\":\"Admin\",\"User Name\":\"QUEKENETH S.\",\"\":\"LACANARIA\",\"\":\"QueCode\",\"password\":\"12345678\"}', '2025-10-31 15:16:19'),
(1124, 194, 'UPDATED User Name \"ADMIN\" at \"2025-10-31 15:18:27\". OLD DATA: {\"id\":194,\"User Name\":\"QUEKENETH S.\",\"\":\"LACANARIA\",\"password\":\"12345678\",\"\":\"QueCode\",\"\":\"Admin\",\"user_pic\":\"user-1761892271.png\",\"created_at\":\"2025-10-31 14:31:11\",\"update_at\":\"2025-10-31 14:31:11\",\"ARCHIVED\":0} NEW DATA: {\"\":\"Admin\",\"User Name\":\"ADMIN\",\"\":\"2\",\"\":\"ADMIN2\",\"password\":\"12345678\"}', '2025-10-31 15:18:27'),
(1125, 194, 'UPDATED USER IMAGE\"\" at \"2025-10-31 15:19:43\".OLD DATA:\"user-1761892271.png\"NEW DATA:\"user-1761895183.png\"', '2025-10-31 15:19:43');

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
(188, 87, 'User \"hommarborres123\" logged in at \"2025-10-31 13:50:44\"', '2025-10-31 13:50:44'),
(189, 87, 'User \"hommarborres123\" logged out at \"2025-10-31 14:25:53\"', '2025-10-31 14:25:53'),
(190, 87, 'User \"hommarborres123\" logged in at \"2025-10-31 14:29:23\"', '2025-10-31 14:29:23'),
(191, 87, 'User \"hommarborres123\" logged out at \"2025-10-31 15:14:06\"', '2025-10-31 15:14:06'),
(192, 194, 'User \"QueCode\" logged in at \"2025-10-31 15:14:31\"', '2025-10-31 15:14:31'),
(193, 194, 'User \"QueCode\" logged out at \"2025-10-31 15:21:00\"', '2025-10-31 15:21:00');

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
(397, 'Soy Sauce', 12, ' pcs', '2024-08-22', '2026-10-22', 'product-1761892629.jpg', 87, '2024-08-22 16:54:25', '2025-10-31 15:00:37', 'Seasoning', 0),
(398, 'Ketchup', 14, ' pcs', '2025-10-09', '2027-12-22', 'product-1761894051.jpg', 87, '2025-10-31 13:52:07', '2025-10-31 15:00:51', 'Seasoning', 0);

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
(87, 'QUEKENETH S.', 'LACANARIA', '12345678', 'QueCode', 'Admin', 'user-1761894952.png', '2023-05-16 08:50:45', '2025-10-31 15:16:19', 0),
(194, 'ADMIN', '2', '12345678', 'ADMIN2', 'Admin', 'user-1761895183.png', '2025-10-31 14:31:11', '2025-10-31 15:19:43', 0);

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1126;

--
-- AUTO_INCREMENT for table `loginlogs`
--
ALTER TABLE `loginlogs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=194;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=399;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=196;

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
