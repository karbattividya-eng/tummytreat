-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 27, 2025 at 01:47 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE DATABASE tummytreat2;
USE tummytreat2;
/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `food_delivery`
--

-- --------------------------------------------------------

--
-- Table structure for table `contact_us`
--

CREATE TABLE `contact_us` (
  `id` int(30) NOT NULL,
  `full_name` varchar(30) NOT NULL,
  `mobile_no` int(11) NOT NULL,
  `address` text NOT NULL,
  `msg` text NOT NULL,
  `date` date NOT NULL DEFAULT current_timestamp(),
  `time` time NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_us`
--

INSERT INTO `contact_us` (`id`, `full_name`, `mobile_no`, `address`, `msg`, `date`, `time`) VALUES
(1, 'bhakti ytygeq iurqwu', 865283779, 'solapur', 'cNCJnns', '2025-03-24', '17:59:15'),
(2, 'bhakti ytygeq iurqwu', 2147483647, '125 Laxmi Temple Near ,Kumathe Solapur', 'good', '2025-03-25', '09:22:14');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(20) NOT NULL,
  `name` varchar(30) NOT NULL,
  `message` text NOT NULL,
  `email` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `registration`
--

CREATE TABLE `registration` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `mob_no` varchar(10) NOT NULL,
  `email_id` varchar(100) NOT NULL,
  `pwd` varchar(255) NOT NULL,
  `city` varchar(25) NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `registration`
--

INSERT INTO `registration` (`id`, `full_name`, `mob_no`, `email_id`, `pwd`, `city`, `date`, `time`) VALUES
(1, '', '0', '', '', '0', '0000-00-00', '00:00:00'),
(2, 'bhakti ytygeq iurqwu', '87879898', '', '$2y$10$KTyv3jouMDpPYY2H3P5lCOIiKFX1J.rgwGbcOaAPQVQwHO4A.KCKq', '0', '0000-00-00', '00:00:00'),
(3, 'bhakti ytygeq iurqwu', '2147483647', '', '$2y$10$XEdZg8sPHABG5Bjg.FCyZuaSzKbJ/qRsydOE9jSEptvkCQJinvL5G', '0', '0000-00-00', '00:00:00'),
(4, 'bhakti ytygeq iurqwu', '2147483647', '', '$2y$10$dvgZN57AMyZykMU1l2gh/O3Yjtd2wZDS9uF5l5/TjBVLtnVypndTq', '0', '0000-00-00', '00:00:00'),
(74, 'vidya siddharam sutar', '1234567890', 'vidya22@gmail.com', '$2y$10$/AkS8XCz.P1wawohEzmJkeqwtRpGbTsMhW5sMWO15nabz.NtuzIu6', 'Pune', '0000-00-00', '00:00:00'),
(75, 'vidya siddharam sutar', '1234567890', 'vidya123@gmail.com', '$2y$10$0cPxhklQVQ1ky5WA6QfjiexnsWj8kWd0FyhQ2SGe6nzRln8zQ2dje', 'Solapur', '0000-00-00', '00:00:00'),
(76, 'vidya siddharam sutar', '1234567890', 'vidya22@gmail.com', '$2y$10$lfFaW4uprx/Tvq.yvcFsKO.IXZyxEmjodCxiDYjVYxCv9aq0sdy9m', 'Solapur', '0000-00-00', '00:00:00'),
(77, 'vidya siddharam sutar', '1234567890', 'vidya22@gmail.com', '$2y$10$7KeKFhs2DLEe7B8VHDmlueWdNH5ENiC2G4MMuQEHArjj7j4mvEvVe', 'Solapur', '0000-00-00', '00:00:00'),
(78, 'vidya siddharam sutar', '1234567890', 'abc@gmail.com', '$2y$10$pvgWJakDfBKU3ZwHQDN9LuCJBqG.GfAxM0MjCTVjRBOADeadt.qiW', 'Mumbai', '0000-00-00', '00:00:00'),
(79, 'Sakshi Nitin Jadhav', '9172345678', 'sakshi34@gmail.com', '$2y$10$ClygH3AM7ARC9DVOHxS8/OfanR/19XS/wQrz02/4fmLTyMrkH2R5y', 'Pune', '0000-00-00', '00:00:00'),
(80, 'Sakshi Nitin Jadhav', '9172345678', 'sakshi34@gmail.com', '$2y$10$rqkWFy90HZvI6Y56HYgjw.eIN4yNpMcs/L6qhtT0WD8czA9FRAVNm', 'Pune', '0000-00-00', '00:00:00'),
(81, 'Sakshi Nitin Jadhav', '9172345678', 'sakshi34@gmail.com', '$2y$10$Jt3lGKFc0kjYPDEmtgv5mezYw/7HxrkfjuejPu42ds7mcpruPZBiC', 'Pune', '0000-00-00', '00:00:00'),
(82, 'Sakshi Nitin Jadhav', '9172345678', 'sakshi34@gmail.com', '$2y$10$HU4MoANiHztJgq//T1vF0uFPtlsx9w3dyFmPo3Q6uP76RVfYM1IBq', 'Pune', '0000-00-00', '00:00:00'),
(83, 'Sakshi Nitin Jadhav', '9172345678', 'sakshi34@gmail.com', '$2y$10$n5LlaL2LQqGfduNaHMf8L.OBmmPgoMwFmj2cOpaZXC9nlLv2LZPgC', 'Pune', '0000-00-00', '00:00:00'),
(84, 'vidya', '0976655890', 'karbattividya@gamil.com', '$2y$10$bWlq9fWG/gwUvoAHjVkIfOsQRVNsQ7mAPyl339OHnjLf4hFnqQUGG', 'Pune', '0000-00-00', '00:00:00'),
(85, 'vidya', '0976655890', 'bhaktiavatade89@gmail.com', '$2y$10$duaJtrnozz92/pkxbSj80eMxeW8O0JxOLOTJTNjkX/b3AfuJ7nQpm', 'Pune', '0000-00-00', '00:00:00'),
(86, 'bhakti', '0976655890', 'bhaktiavatade89@gmail.com', '$2y$10$pVu4tCK3m1MhE.U3hHGp7eM0T6gZedQAckNZbwyXzeAe0cOTBs..6', 'Solapur', '0000-00-00', '00:00:00'),
(87, 'Pratisha Anil Kapase', '9876543210', 'pratiksha22@gmail.com', '$2y$10$kKN2ZLwXwwnNGZXW.ZAgtO1mdHUA.ZPSCTf.CovI59oehl7RNgEn6', 'Solapur', '0000-00-00', '00:00:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `contact_us`
--
ALTER TABLE `contact_us`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `registration`
--
ALTER TABLE `registration`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `contact_us`
--
ALTER TABLE `contact_us`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `registration`
--
ALTER TABLE `registration`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=88;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `city` varchar(100) NOT NULL,
  `state` varchar(100) NOT NULL,
  `postcode` varchar(20) NOT NULL,
  `notes` text DEFAULT NULL,
  `payment_method` varchar(50) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `order_status` varchar(50) DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `item_name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `registration` (`id`) ON DELETE SET NULL;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

INSERT INTO admin (username, email, password) 
VALUES ('admin', 'admin@tummytreat.com', '$2y$10$' || SHA2('your_password_here', 256));
