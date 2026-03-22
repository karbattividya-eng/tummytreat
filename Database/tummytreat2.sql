-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 22, 2026 at 08:20 AM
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
-- Database: `tummytreat2`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_login` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `email`, `password`, `created_at`, `last_login`) VALUES
(2, 'admin', 'admin@tummytreat.com', '$2y$10$ntTByhFp8.XMgWuaPI1XTOJUlj6QX7GuTFon.rORjMbZsKzQb63Ky', '2025-04-07 09:58:17', '2025-04-15 06:55:01');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `image`, `created_at`) VALUES
(1, 'Breakfast', 'Start your day with our delicious breakfast options', 'breakfast.jpg', '2025-04-07 10:01:16'),
(2, 'Lunch', 'Delicious lunch options for the perfect midday meal', 'lunch.jpg', '2025-04-07 10:01:16'),
(3, 'Dinner', 'End your day with our exquisite dinner dishes', 'dinner.jpg', '2025-04-07 10:01:16'),
(4, 'Desserts', 'Sweet treats to satisfy your cravings', 'desserts.jpg', '2025-04-07 10:01:16'),
(5, 'dal chawal', 'none', 'uploads/categories/1744020393_i.png', '2025-04-07 10:06:33');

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
  `time` time NOT NULL DEFAULT current_timestamp(),
  `is_read` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_us`
--

INSERT INTO `contact_us` (`id`, `full_name`, `mobile_no`, `address`, `msg`, `date`, `time`, `is_read`) VALUES
(1, 'bhakti ytygeq iurqwu', 865283779, 'solapur', 'cNCJnns', '2025-03-24', '17:59:15', 1),
(2, 'bhakti ytygeq iurqwu', 2147483647, '125 Laxmi Temple Near ,Kumathe Solapur', 'good', '2025-03-25', '09:22:14', 1);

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
-- Table structure for table `menu_items`
--

CREATE TABLE `menu_items` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_available` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu_items`
--

INSERT INTO `menu_items` (`id`, `category_id`, `name`, `description`, `price`, `image`, `is_available`, `created_at`) VALUES
(1, 1, 'Eggs Benedict', 'Poached eggs on English muffin with hollandaise sauce', 12.99, 'eggs_benedict.jpg', 1, '2025-04-07 10:01:16'),
(2, 1, 'Pancakes', 'Fluffy pancakes with maple syrup', 9.99, '0', 1, '2025-04-07 10:01:16'),
(3, 2, 'Caesar Salad', 'Fresh romaine lettuce with Caesar dressing', 10.99, 'caesar_salad.jpg', 1, '2025-04-07 10:01:16'),
(4, 2, 'Club Sandwich', 'Triple-decker sandwich with chicken, bacon, and veggies', 14.99, 'club_sandwich.jpg', 1, '2025-04-07 10:01:16'),
(5, 3, 'Grilled Salmon', 'Fresh salmon with lemon butter sauce', 24.99, 'grilled_salmon.jpg', 1, '2025-04-07 10:01:16'),
(6, 3, 'Ribeye Steak', '12oz ribeye cooked to perfection', 29.99, 'ribeye_steak.jpg', 1, '2025-04-07 10:01:16'),
(7, 4, 'Chocolate Cake', 'Rich chocolate cake with ganache', 8.99, 'chocolate_cake.jpg', 1, '2025-04-07 10:01:16'),
(8, 4, 'Cheesecake', 'New York style cheesecake', 9.99, 'cheesecake.jpg', 1, '2025-04-07 10:01:16'),
(10, 1, 'xyz', 'none', 120.00, 'uploads/menu/1744032056_upma.jpeg', 1, '2025-04-07 13:20:56');

-- --------------------------------------------------------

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
  `payment_id` varchar(100) DEFAULT NULL,
  `payment_status` varchar(50) DEFAULT 'Pending',
  `total_amount` decimal(10,2) NOT NULL,
  `order_status` varchar(50) DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `first_name`, `last_name`, `email`, `phone`, `address`, `city`, `state`, `postcode`, `notes`, `payment_method`, `payment_id`, `payment_status`, `total_amount`, `order_status`, `created_at`) VALUES
(1, NULL, 'vaishnavi', 'karbatti', 'vaishnavikarbatti7@gmail.com', '9307850301', '279,asha nagar', 'Solapur', 'solapur', '413006', 'Good....', 'COD', NULL, 'Pending', 1020.00, 'Processing', '2025-04-07 10:03:42'),
(2, NULL, 'divya', 'karbatti', 'bhakti@gmail.com', '09589525874', 'kumathe', 'Solapur', 'solapur', '413006', 'none', 'COD', NULL, 'Pending', 610.00, 'Pending', '2025-04-07 12:40:25'),
(3, NULL, 'divya', 'karbatti', 'bhakti@gmail.com', '09589525874', 'kumathe', 'Solapur', 'solapur', '413006', 'none', 'COD', NULL, 'Pending', 50.00, 'Processing', '2025-04-07 12:41:19'),
(4, NULL, 'divya', 'karbatti', 'bhakti@gmail.com', '09589525874', 'kumathe', 'Solapur', 'solapur', '413006', 'none', 'COD', NULL, 'Pending', 850.00, 'Cancelled', '2025-04-08 08:30:15'),
(5, NULL, 'vidya', 'karbatti', 'vidya@123gmail.com', '05748548678', 'xyz', 'Nagpur', 'india', '1234', 'none', 'COD', NULL, 'Pending', 730.00, 'Pending', '2025-04-08 08:40:44'),
(6, NULL, 'vidya', 'karbatti', 'vidya@gmail.com', '05748548678', 'xyz', 'Solapur', 'india', '123414785', 'none', 'COD', NULL, 'Pending', 980.00, 'Pending', '2025-04-11 11:03:44'),
(7, NULL, 'vidya', 'karbatt', 'vidya@123gmail.com', '05748548678', 'xyz', 'Nagpur', 'india', '1234', 'none', 'COD', NULL, 'Pending', 50.00, 'Pending', '2025-04-11 11:06:46'),
(8, NULL, 'vidya', 'karbatti', 'vidya@123gmail.com', '9587645812', 'xyz', 'Solapur', 'india', '12341478', 'none', 'COD', NULL, 'Pending', 980.00, 'Completed', '2025-04-11 11:11:43'),
(9, NULL, 'vidya', 'karbatti', 'vidya@123gmail.com', '9587645812', 'xyz', 'Solapur', 'india', '12341478', 'none', 'COD', NULL, 'Pending', 50.00, 'Processing', '2025-04-11 11:12:34'),
(10, NULL, 'vidya', 'karbatti', 'vidya@123gmail.com', '9587645812', 'xyz', 'Solapur', 'india', '12341478', 'none', 'COD', NULL, 'Pending', 50.00, 'Pending', '2025-04-11 11:13:05'),
(11, NULL, 'Vaishnavi', 'Karbatti', 'vaishnavikarbatti.comp@gmail.com', '09307850301', '279,Asha nagar midc solapur', 'solapur', 'Maharashtra', '413006', 'bb', 'COD', NULL, 'Pending', 355.00, 'Pending', '2026-03-22 07:11:41');

-- --------------------------------------------------------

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
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `item_name`, `price`, `quantity`) VALUES
(1, 1, 'Vegetarian Wraps', 70.00, 11),
(2, 1, 'Beef Sliders', 100.00, 2),
(3, 2, 'Vermicelli Upama', 80.00, 7),
(4, 4, 'Falafel', 100.00, 8),
(5, 5, 'Sandwich', 70.00, 4),
(6, 5, 'Upama', 100.00, 4),
(7, 6, 'Chow Mein', 100.00, 2),
(8, 6, 'Matar Paneer', 150.00, 3),
(9, 6, 'Aloo Chapati', 180.00, 1),
(10, 6, 'Pav Bhaji', 100.00, 1),
(11, 8, 'Chow Mein', 100.00, 2),
(12, 8, 'Pav Bhaji', 100.00, 1),
(13, 8, 'Matar Paneer', 150.00, 3),
(14, 8, 'Aloo Chapati', 180.00, 1),
(15, 11, 'Vermicelli Upama', 80.00, 1),
(16, 11, 'Upama', 100.00, 1),
(17, 11, 'Peanut Sadheko', 125.00, 1);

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

-- --------------------------------------------------------

--
-- Table structure for table `subscribers`
--

CREATE TABLE `subscribers` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subscribed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subscribers`
--

INSERT INTO `subscribers` (`id`, `email`, `subscribed_at`) VALUES
(1, 'karbattividya@gmail.com', '2026-03-22 07:09:21'),
(2, 'vaishnavikarbatti.comp@gmail.com', '2026-03-22 07:09:26'),
(3, 'StyleBloom@gmail.com', '2026-03-22 07:09:29');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `menu_items`
--
ALTER TABLE `menu_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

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
-- Indexes for table `registration`
--
ALTER TABLE `registration`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subscribers`
--
ALTER TABLE `subscribers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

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
-- AUTO_INCREMENT for table `menu_items`
--
ALTER TABLE `menu_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `registration`
--
ALTER TABLE `registration`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=88;

--
-- AUTO_INCREMENT for table `subscribers`
--
ALTER TABLE `subscribers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `menu_items`
--
ALTER TABLE `menu_items`
  ADD CONSTRAINT `menu_items_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `registration` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
