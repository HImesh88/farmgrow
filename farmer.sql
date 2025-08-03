-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 06, 2025 at 08:55 PM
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
-- Database: `farmer`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `local_government` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `local_government`) VALUES
(1, 'JhapaAdmin', '$2y$10$/VTZwV2Mvl74qhMBOF5a..BrhcVK2ntW3M4cWGFnolbmAIgbUMAX2', '');

-- --------------------------------------------------------

--
-- Table structure for table `farmer_farmer`
--

CREATE TABLE `farmer_farmer` (
  `id` bigint(20) NOT NULL,
  `password` varchar(128) NOT NULL,
  `last_login` datetime(6) DEFAULT NULL,
  `is_superuser` tinyint(1) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `phone_number` varchar(20) NOT NULL,
  `province` varchar(100) NOT NULL,
  `district` varchar(100) NOT NULL,
  `local_government` varchar(100) NOT NULL,
  `ward` varchar(10) NOT NULL,
  `tole` varchar(100) NOT NULL,
  `email` varchar(254) DEFAULT NULL,
  `profile_pic` varchar(100) DEFAULT NULL,
  `otp_code` varchar(6) DEFAULT NULL,
  `is_phone_verified` tinyint(1) NOT NULL,
  `is_active` tinyint(1) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `farmer_farmer`
--

INSERT INTO `farmer_farmer` (`id`, `password`, `last_login`, `is_superuser`, `first_name`, `last_name`, `phone_number`, `province`, `district`, `local_government`, `ward`, `tole`, `email`, `profile_pic`, `otp_code`, `is_phone_verified`, `is_active`, `created_at`, `updated_at`) VALUES
(20, '$2y$10$jwa5DSrOB.vXu6i96RlwZeoscLICqKn2sVI7X8iqAdSXaNBHNHa5a', NULL, 0, 'Himesh', 'Neupane', '9807974130', 'Province No. 1', 'Jhapa', 'Haldibari Rural Municipality', '', '', NULL, 'uploads/profile_pics/6841a47d25b6b.jpg', NULL, 0, 1, '2025-06-05 14:06:53', '2025-06-05 14:06:53'),
(21, '$2y$10$1r3tWYmsj0adk/oojcNnZO7gg0bnnf3ai.q6WXlTqSvJEAJYbRlxm', NULL, 0, 'Bishwas', 'Niroula', '9844651107', 'Province No. 1', 'Jhapa', 'Birtamod Municipality', '', '', NULL, 'uploads/profile_pics/6841ed9a81eff.jpg', NULL, 0, 1, '2025-06-05 19:18:50', '2025-06-05 19:18:50'),
(22, '$2y$10$XR8JhBrIzx3R.Hv56OFOEu3F3G6kqsQLIvAGD5Zw6Lk7PlxLLMFRy', NULL, 0, 'Nishchal', 'Acharya', '9801927183', 'Province No. 1', 'Jhapa', 'Barhadashi Rural Municipality', '', '', NULL, 'uploads/profile_pics/6842fc689cac9.png', NULL, 0, 1, '2025-06-06 14:34:16', '2025-06-06 14:34:16'),
(23, '$2y$10$bWY9..i2Wj412.wMGW0mjuZTcKBrrO2iHVlLExSGtdW6XxeCfLPNu', NULL, 0, 'Sushan', 'Mandal', '9816955030', 'Province No. 1', 'Jhapa', 'Barhadashi Rural Municipality', '', '', NULL, 'uploads/profile_pics/68430c3dc2d13.jpeg', NULL, 0, 1, '2025-06-06 15:41:49', '2025-06-06 15:41:49'),
(24, '$2y$10$GCji/dwEQloUQGUY0cMw9.LHfUO/pC9vOVknIRoRi2gbLkYqS88wi', NULL, 0, 'Pradipty', 'Sapkota', '9709235941', 'Province No. 1', 'Jhapa', 'Haldibari Rural Municipality', '', '', NULL, 'uploads/profile_pics/68430d58117d3.png', NULL, 0, 1, '2025-06-06 15:46:32', '2025-06-06 15:46:32'),
(25, '$2y$10$/inF9vLOGZ7K7I6433G93uJfHQSIqdKTua8EuHgVJIsM/ih.kDpsK', NULL, 0, 'Salup', 'Ghimire', '9803030303', 'Province No. 1', 'Jhapa', 'Gauradaha Municipality', '', '', NULL, 'uploads/profile_pics/68430ece1217f.jpg', NULL, 0, 1, '2025-06-06 15:52:46', '2025-06-06 15:52:46');

-- --------------------------------------------------------

--
-- Table structure for table `governmentportal`
--

CREATE TABLE `governmentportal` (
  `postid` int(11) NOT NULL,
  `post_admin_name` varchar(100) NOT NULL,
  `post_title` varchar(100) NOT NULL,
  `message` varchar(300) NOT NULL,
  `post_image_path` varchar(300) NOT NULL,
  `post_date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `governmentportal`
--

INSERT INTO `governmentportal` (`postid`, `post_admin_name`, `post_title`, `message`, `post_image_path`, `post_date`) VALUES
(9, 'JhapaAdmin', 'बेल्चा बितरन ', 'हामी हरेक गौपलिका तथा नगरपालिकामा बेल्चा बितरन गर्दैछौं । इच्छुक किसानहरूले आ-आफ्नो गौपलिका तथा नगरपालिकामा सम्पर्क गर्नुहोला ।', 'uploads/post_img/684307327f920_shovel.png', '2025-06-06 21:05:18');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_name` varchar(255) NOT NULL,
  `product_desc` text NOT NULL,
  `product_price` decimal(10,2) NOT NULL,
  `product_quantity` int(11) NOT NULL,
  `unit` varchar(5) NOT NULL,
  `product_expire` date NOT NULL,
  `created_at` date NOT NULL DEFAULT current_timestamp(),
  `image_path` varchar(255) DEFAULT NULL,
  `farmer_id` int(11) DEFAULT NULL,
  `product_address` varchar(255) DEFAULT NULL,
  `product_owner` varchar(100) NOT NULL,
  `product_owner_number` varchar(20) NOT NULL,
  `district` int(50) NOT NULL,
  `added_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_name`, `product_desc`, `product_price`, `product_quantity`, `unit`, `product_expire`, `created_at`, `image_path`, `farmer_id`, `product_address`, `product_owner`, `product_owner_number`, `district`, `added_at`) VALUES
('भैसी', 'मलाई मेरो भैसी किन्नु छ । ', 50000.00, 1, 'piece', '2025-06-07', '2025-06-06', 'uploads/product_img/1749182051_Copilot_20250606_011046.png', NULL, 'Birtamod Municipality', 'Bishwas Niroula', '9844651107', 0, '2025-06-07 00:09:17'),
('Tomato', 'Malai yo tamatar bechnu xa\r\nkinne manxe contact garnu hola\r\nfresh fresh tamator ho', 500.00, 5, 'kg', '2025-06-05', '2025-06-06', 'uploads/product_img/1749220598_tomat.webp', NULL, 'Barhadashi Rural Municipality', 'Nishchal Acharya', '9801927183', 0, '2025-06-07 00:09:17');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `farmer_farmer`
--
ALTER TABLE `farmer_farmer`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `phone_number` (`phone_number`);

--
-- Indexes for table `governmentportal`
--
ALTER TABLE `governmentportal`
  ADD PRIMARY KEY (`postid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `farmer_farmer`
--
ALTER TABLE `farmer_farmer`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `governmentportal`
--
ALTER TABLE `governmentportal`
  MODIFY `postid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
