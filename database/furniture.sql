-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 27, 2025 at 03:39 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `furniture`
--

-- --------------------------------------------------------

--
-- Table structure for table `address`
--

CREATE TABLE `address` (
  `id` int(10) NOT NULL,
  `userid` int(10) NOT NULL,
  `name` text NOT NULL,
  `country` text NOT NULL,
  `company_name` text DEFAULT NULL,
  `address` text NOT NULL,
  `state` text NOT NULL,
  `zip_code` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `address`
--

INSERT INTO `address` (`id`, `userid`, `name`, `country`, `company_name`, `address`, `state`, `zip_code`, `email`, `phone`, `timestamp`) VALUES
(1, 2, 'Ronan Bowman', 'UK', 'Farley and Tate Associates', 'Amet illo et beatae', 'Quod velit expedita ', '88986', 'macedajeda@mailinator.com', '+1 (968) 354-1237', '2025-12-25 04:49:35'),
(2, 2, 'Germane Mccarthy', 'Select a country', 'Larsen and Merrill Associates', 'Est aut voluptatem q', 'Sint quo explicabo ', '83843', 'wedogaqy@mailinator.com', '+1 (243) 871-6867', '2025-12-25 05:09:23'),
(3, 2, 'Britanney Drake', 'UK', 'Ramos Stanley LLC', 'Elit modi consequat', 'Nostrud veniam anim', '91098', 'jyxigyvuk@mailinator.com', '+1 (978) 483-1219', '2025-12-25 05:27:29'),
(4, 3, 'HIMANSHU TIWARI', 'India', 'dsfee', 'wrwetertre', 'Uttar Pradesh', '273407', 'ht@gmail.com', '7729038218', '2025-12-27 09:59:36');

-- --------------------------------------------------------

--
-- Table structure for table `blog`
--

CREATE TABLE `blog` (
  `id` int(20) NOT NULL,
  `title` text NOT NULL,
  `main_image` text NOT NULL,
  `blog_data` longtext NOT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blog`
--

INSERT INTO `blog` (`id`, `title`, `main_image`, `blog_data`, `timestamp`) VALUES
(1, 'My first blog', '1765514115324.jpg', '&lt;p&gt;&lt;strong&gt;&lt;span style=&quot;font-size: 18pt;&quot;&gt;This is my first blog&lt;/span&gt;&lt;/strong&gt;&lt;/p&gt;\n&lt;p&gt;&lt;img style=&quot;width: min(2048px, 100%); aspect-ratio: 2048 / 1434;&quot; src=&quot;https://ucarecdn.com/36b3f6f0-86ec-4447-9809-34340745ae8f/-/preview/&quot; sizes=&quot;(min-width: 2048px) 2048px, 100vw&quot; srcset=&quot;https://ucarecdn.com/36b3f6f0-86ec-4447-9809-34340745ae8f/-/resize/100x/ 100w,https://ucarecdn.com/36b3f6f0-86ec-4447-9809-34340745ae8f/-/resize/200x/ 200w,https://ucarecdn.com/36b3f6f0-86ec-4447-9809-34340745ae8f/-/resize/300x/ 300w,https://ucarecdn.com/36b3f6f0-86ec-4447-9809-34340745ae8f/-/resize/500x/ 500w,https://ucarecdn.com/36b3f6f0-86ec-4447-9809-34340745ae8f/-/resize/750x/ 750w,https://ucarecdn.com/36b3f6f0-86ec-4447-9809-34340745ae8f/-/resize/1000x/ 1000w,https://ucarecdn.com/36b3f6f0-86ec-4447-9809-34340745ae8f/-/resize/1250x/ 1250w,https://ucarecdn.com/36b3f6f0-86ec-4447-9809-34340745ae8f/-/resize/1500x/ 1500w,https://ucarecdn.com/36b3f6f0-86ec-4447-9809-34340745ae8f/-/resize/2000x/ 2000w,https://ucarecdn.com/36b3f6f0-86ec-4447-9809-34340745ae8f/-/preview/ 2048w&quot;&gt;&lt;/p&gt;\n&lt;p&gt;this is the first blog for furniture advertising app my own shop.&lt;/p&gt;', '2025-12-12 04:35:15'),
(2, 'In distinctio Est a', '17655158551.jpg', '&lt;p&gt;hfbajfbhuagjfjabfjf&lt;/p&gt;\r\n&lt;p&gt;fkjahfkjahfkajfakf&lt;/p&gt;\r\n&lt;p&gt;&lt;img style=&quot;width: 483px; aspect-ratio: 483 / 322;&quot; src=&quot;https://ucarecdn.com/a7dbce67-1169-45fa-b3d8-5b0cf26d225b/-/preview/&quot; sizes=&quot;483px&quot; srcset=&quot;https://ucarecdn.com/a7dbce67-1169-45fa-b3d8-5b0cf26d225b/-/resize/100x/ 100w,https://ucarecdn.com/a7dbce67-1169-45fa-b3d8-5b0cf26d225b/-/resize/200x/ 200w,https://ucarecdn.com/a7dbce67-1169-45fa-b3d8-5b0cf26d225b/-/resize/300x/ 300w,https://ucarecdn.com/a7dbce67-1169-45fa-b3d8-5b0cf26d225b/-/resize/500x/ 500w,https://ucarecdn.com/a7dbce67-1169-45fa-b3d8-5b0cf26d225b/-/resize/750x/ 750w,https://ucarecdn.com/a7dbce67-1169-45fa-b3d8-5b0cf26d225b/-/resize/1000x/ 1000w,https://ucarecdn.com/a7dbce67-1169-45fa-b3d8-5b0cf26d225b/-/resize/1250x/ 1250w,https://ucarecdn.com/a7dbce67-1169-45fa-b3d8-5b0cf26d225b/-/resize/1500x/ 1500w,https://ucarecdn.com/a7dbce67-1169-45fa-b3d8-5b0cf26d225b/-/preview/ 2000w&quot; height=&quot;322&quot;&gt;&lt;/p&gt;', '2025-12-12 05:04:15');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(20) NOT NULL,
  `userid` int(20) NOT NULL,
  `productid` int(20) NOT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `userid`, `productid`, `timestamp`) VALUES
(1, 1, 5, '2025-12-22 05:05:43'),
(2, 1, 6, '2025-12-22 05:09:10'),
(7, 2, 3, '2025-12-27 10:02:22');

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `id` int(11) NOT NULL,
  `category_name` varchar(200) NOT NULL,
  `image` text NOT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`id`, `category_name`, `image`, `timestamp`) VALUES
(2, 'Chair', '1765170571furniture.png', '2025-12-08 05:09:31'),
(3, 'Table', '1765253780Table tennis-rafiki.png', '2025-12-09 04:16:20');

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `id` int(10) NOT NULL,
  `firstname` varchar(100) NOT NULL,
  `lastname` varchar(100) NOT NULL,
  `email` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `response` text DEFAULT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`id`, `firstname`, `lastname`, `email`, `message`, `response`, `timestamp`) VALUES
(1, 'Sudhakar', 'Mourya', '8090995797@gmail.com', 'this is testing', NULL, '2025-12-03 03:24:03'),
(2, 'Sudhakar', 'Mourya', '8090995797@gmail.com', 'this is testing', NULL, '2025-12-03 03:25:12'),
(3, 'Sudhakar', 'Mourya', '8090995797@gmail.com', 'this is testing', NULL, '2025-12-03 03:31:01'),
(4, 'Sudhakar', 'Mourya', '8090995797@gmail.com', 'this is testing', NULL, '2025-12-03 03:31:03'),
(5, 'Cheryl', 'Huff', 'byzej@mailinator.com', 'Officia fuga Quia p', NULL, '2025-12-03 03:33:16'),
(6, 'Cheryl', 'Huff', 'byzej@mailinator.com', 'Officia fuga Quia p', NULL, '2025-12-03 03:35:43'),
(7, 'Cheryl', 'Huff', 'byzej@mailinator.com', 'Officia fuga Quia p', NULL, '2025-12-03 03:56:02'),
(8, 'Cheryl', 'Huff', 'byzej@mailinator.com', 'Officia fuga Quia p', NULL, '2025-12-03 03:56:22'),
(9, 'Cheryl', 'Huff', 'byzej@mailinator.com', 'Officia fuga Quia p', NULL, '2025-12-03 03:56:29');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(20) NOT NULL,
  `userid` int(20) NOT NULL,
  `productid` int(20) NOT NULL,
  `qty` int(20) NOT NULL,
  `status` varchar(100) NOT NULL DEFAULT 'pending',
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `userid`, `productid`, `qty`, `status`, `timestamp`) VALUES
(1, 2, 5, 1, 'pending', '2025-12-26 05:16:45'),
(2, 2, 6, 1, 'pending', '2025-12-26 05:16:45'),
(3, 3, 3, 1, 'pending', '2025-12-27 09:59:52');

-- --------------------------------------------------------

--
-- Table structure for table `pages`
--

CREATE TABLE `pages` (
  `id` int(20) NOT NULL,
  `title` varchar(200) NOT NULL,
  `page_key` varchar(200) NOT NULL,
  `banner` text NOT NULL,
  `description` text NOT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pages`
--

INSERT INTO `pages` (`id`, `title`, `page_key`, `banner`, `description`, `timestamp`) VALUES
(3, 'Product are best', 'home-page', '17654288061.jpg', 'this is best plateform for purchasing furniture products.', '2025-12-11 04:53:26'),
(5, 'Ab est ad ut debitis', 'service-page', '17654301541.jpg', 'Amet ut facere sed ', '2025-12-11 05:15:54');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(20) NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `sku` varchar(100) NOT NULL,
  `price` varchar(100) NOT NULL,
  `category` int(20) NOT NULL,
  `short_desc` text NOT NULL,
  `long_desc` text NOT NULL,
  `images` text NOT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `product_name`, `sku`, `price`, `category`, `short_desc`, `long_desc`, `images`, `timestamp`) VALUES
(3, 'Trevor Fowler', 'Qui enim alias minim', '699', 3, 'Velit incididunt sed', 'Et minima excepturi ', '1765253939paint.png,1765253939musical-notes.png', '2025-12-09 04:18:59'),
(4, 'Leandra Benton', 'Incidunt non non of', '876', 3, 'Exercitationem moles', 'Illo impedit fugiat', '1765359195Table tennis-rafiki.png', '2025-12-10 09:33:15'),
(5, 'Nicholas Clark', 'Dolore ratione ad re', '868', 2, 'Enim porro ipsum su', 'Excepteur consequatu', '1765359239dice.png', '2025-12-10 09:33:59'),
(6, 'Yuli Black', 'Voluptate et volupta', '984', 2, 'Necessitatibus nulla', 'Distinctio Eveniet', '1765359264fast-food.png', '2025-12-10 09:34:24'),
(7, 'Swivel Lounge Chair', 'SwivelLoungeChair1', '999', 2, 'A modern swivel lounge chair with a smooth 360° rotating base and soft, cushioned upholstery. Designed for comfort and style, it features an ergonomic curved seat and a sturdy wooden base, making it perfect for living rooms, lounges, or reading spaces.', 'The Swivel Lounge Chair is designed to bring modern comfort and effortless style to your living space. Featuring a smooth 360° swivel mechanism, this chair allows easy movement while maintaining stability and balance. The ergonomically curved seat and backrest provide excellent support, making it ideal for long hours of sitting, relaxing, or reading.\r\n\r\nUpholstered in premium soft-touch fabric, the chair offers a cozy and refined feel that complements contemporary and Scandinavian interiors. Its strong wooden swivel base adds natural elegance while ensuring durability and strength. Perfect for living rooms, bedrooms, offices, or lounge areas, this swivel lounge chair blends functionality, comfort, and modern design into one stylish seating solution.', '1766830796chair.avif', '2025-12-27 10:19:56');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) NOT NULL,
  `name` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL,
  `phone` varchar(200) NOT NULL,
  `password` varchar(200) NOT NULL,
  `role` varchar(200) NOT NULL DEFAULT 'user',
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `role`, `timestamp`) VALUES
(1, 'Cassandra Russo', 'dihuzigely@mailinator.com', '40564366346', 'Pa$$w0rd!', 'admin', '2025-12-04 04:05:12'),
(2, 'Vishal Gond', 'vishalgond235@gmail.com', '08090903285', '12345', 'user', '2025-12-23 09:35:53'),
(3, 'HIMANSHU TIWARI', 'ht@gmail.com', '7729038218', '1234567', 'admin', '2025-12-27 09:38:40');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `address`
--
ALTER TABLE `address`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `blog`
--
ALTER TABLE `blog`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `page_key` (`page_key`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sku` (`sku`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `address`
--
ALTER TABLE `address`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `blog`
--
ALTER TABLE `blog`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pages`
--
ALTER TABLE `pages`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
