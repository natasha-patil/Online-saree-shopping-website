-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 26, 2024 at 10:17 PM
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
-- Database: `food_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(100) NOT NULL,
  `name` varchar(20) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `name`, `password`) VALUES
(1, 'Sakharam', '40bd001563085fc35165329ea1ff5c5ecbdbbeef');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(100) NOT NULL,
  `user_id` int(100) NOT NULL,
  `pid` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` int(10) NOT NULL,
  `quantity` int(10) NOT NULL,
  `image` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(100) NOT NULL,
  `user_id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `number` varchar(12) NOT NULL,
  `message` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(100) NOT NULL,
  `user_id` int(100) NOT NULL,
  `name` varchar(20) NOT NULL,
  `number` varchar(10) NOT NULL,
  `email` varchar(50) NOT NULL,
  `method` varchar(50) NOT NULL,
  `address` varchar(500) NOT NULL,
  `total_products` varchar(1000) NOT NULL,
  `total_price` int(100) NOT NULL,
  `placed_on` date NOT NULL DEFAULT current_timestamp(),
  `payment_status` varchar(20) NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `name`, `number`, `email`, `method`, `address`, `total_products`, `total_price`, `placed_on`, `payment_status`) VALUES
(3, 1, 'Natasha', '8642317271', 'patilnatasha766@gmail.com', 'cash on delivery', '20, 20, Shankar Mandir, Bhiwandi, Bhiwandi, Maharashtra, India - 20014', 'red saree (2000 x 1) - Midnight Blue Banarasi (2000 x 1) - ', 4000, '2024-02-26', 'pending');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `category` varchar(100) NOT NULL,
  `price` int(10) NOT NULL,
  `image` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `category`, `price`, `image`) VALUES
(4, 'Midnight Blue Banarasi', 'banarasi saree', 2000, 'prod1b.jpg'),
(5, 'rose pink Banarasi saree ', 'banarasi saree', 3850, 'prod2b.jpg'),
(6, 'Violet with golden design Banarasi saree', 'banarasi saree', 4850, 'prod3b.jpg'),
(7, 'violet with golden broad design Banarasi saree', 'banarasi saree', 3050, 'prod4b.jpg'),
(8, 'violet with red flowers Banarasi saree', 'banarasi saree', 3000, 'prod5b.jpg'),
(9, 'violet with blue border Banarasi saree ', 'banarasi saree', 4030, 'prod6b.jpg'),
(10, '>light violet with silver border Banarasi saree', 'banarasi saree', 3400, 'prod7b.jpg'),
(11, 'light blue with silver border Banarasi saree', 'banarasi saree', 4200, 'prod8b.jpg'),
(12, 'light rose pink with silver border Banarasi saree', 'banarasi saree', 3850, 'prod9b.jpg'),
(13, 'green Banarasi saree', 'banarasi saree', 3850, 'prod10b.jpg'),
(14, 'violet simple Banarasi saree ', 'banarasi saree', 3850, 'prod11b.jpg'),
(15, 'pink with golden border Banarasi saree', 'banarasi saree', 3850, 'prod12b.jpg'),
(16, 'violet with golden border Banarasi saree', 'banarasi saree', 3850, 'prod13b.jpg'),
(17, 'purple with golden border Banarasi saree', 'banarasi saree', 3600, 'prod14b.jpg'),
(18, 'blue Banarasi saree', 'banarasi saree', 3950, 'prod15b.jpg'),
(19, 'Dark violet with silver border Banarasi saree', 'banarasi saree', 5000, 'prod16b.jpg'),
(20, 'Violet with silver design Banarasi saree', 'banarasi saree', 5200, 'prod17b.jpg'),
(21, 'Light violet with silver design Banarasi saree', 'banarasi saree', 2000, 'prod18b.jpg'),
(22, 'Morpankhi with golden design Banarasi saree', 'banarasi saree', 6300, 'prod19b.jpg'),
(23, 'Mehandi with golden design Banarasi saree', 'banarasi saree', 6023, 'prod20b.jpg'),
(24, 'Pink Patola saree', 'patola saree', 2000, 'prod1p.jpg'),
(25, 'Orange Patola saree', 'patola saree', 3850, 'prod2p.jpg'),
(26, 'White and Pink Patola saree', 'patola saree', 4850, 'prod3p.jpg'),
(27, 'full Pink Patola saree', 'patola saree', 710, 'prod5p.jpg'),
(28, 'violet Patola saree ', 'patola saree', 554, 'prod6p.jpg'),
(29, 'blue Patola saree', 'patola saree', 850, 'prod7p.jpg'),
(30, 'Purple Patola saree', 'patola saree', 440, 'prod8p.jpg'),
(31, 'dark purple Patola saree', 'patola saree', 794, 'prod9p.jpg'),
(32, 'white Patola saree', 'patola saree', 530, 'prod11p.jpg'),
(33, 'mixed Pink Patola', 'patola saree', 854, 'prod12p.jpg'),
(34, 'mixed violet Patola saree', 'patola saree', 597, 'prod13p.jpg'),
(35, 'mixed violet and pink Patola saree', 'patola saree', 746, 'prod14p.jpg'),
(36, 'green and yellow Patola saree ', 'patola saree', 765, 'prod15p.jpg'),
(37, 'pink and orange Patola saree', 'patola saree', 968, 'prod16p.jpg'),
(38, 'Full red Patola saree', 'patola saree', 576, 'prod17p.jpg'),
(39, 'mixed red Patola saree ', 'patola saree', 856, 'prod18p.jpg'),
(40, 'mixed yellow and pink Patola saree', 'patola saree', 757, 'prod19p.jpg'),
(41, 'French Violet Paithani Saree', 'paithani saree', 4000, 'prod1pai.jpg'),
(42, 'white Paithani Saree', 'paithani saree', 6037, 'prod2pai.jpg'),
(43, 'French white Paithani Saree', 'paithani saree', 4500, 'prod3pai.jpg'),
(44, 'White and pink Paithani Saree', 'paithani saree', 5045, 'prod4pai.jpg'),
(45, 'Morpisi Paithani Saree', 'paithani saree', 3678, 'prod5pai.jpg'),
(46, 'Peacock green Paithani Saree', 'paithani saree', 7865, 'prod6pai.jpg'),
(47, 'orange Paithani Saree', 'paithani saree', 7646, 'prod7pai.jpg'),
(48, 'red Paithani Saree', 'paithani saree', 5376, 'prod8pai.jpg'),
(49, 'Violet Paithani Saree', 'paithani saree', 5678, 'prod9pai.jpg'),
(50, 'Shine green Paithani Saree', 'paithani saree', 6438, 'prod10pai.jpg'),
(51, 'Morpisi green Paithani Saree ', 'paithani saree', 7546, 'prod11pai.jpg'),
(52, 'peacock piece Paithani Saree', 'paithani saree', 6574, 'prod12pai.jpg'),
(53, 'shine morpisi Paithani Saree', 'paithani saree', 6754, 'prod13pai.jpg'),
(54, 'morpisi saree Paithani Saree', 'paithani saree', 7653, 'prod14pai.jpg'),
(55, 'Purple Paithani Saree', 'paithani saree', 5746, 'prod15pai.jpg'),
(56, 'shine red Paithani Saree', 'paithani saree', 6467, 'prod16pai.jpg'),
(57, 'Black and golden border pure silk saree', 'pure silk saree', 4675, 'prod1s.jpg'),
(58, 'yellow and black border pure silk saree', 'pure silk saree', 2637, 'prod2s.jpg'),
(59, 'white saree with yellow border pure silk saree', 'pure silk saree', 3565, 'prod3s.jpg'),
(60, 'green saree with pink border pure silk saree', 'pure silk saree', 5643, 'prod4s.jpg'),
(61, 'yellow saree with violet border pure silk saree', 'pure silk saree', 654, 'prod5s.jpg'),
(62, 'light orange pure silk saree', 'pure silk saree', 765, 'prod6s.jpg'),
(63, 'dark blue saree with green border pure silk saree', 'pure silk saree', 898, 'prod7s.jpg'),
(64, 'green saree with violet and golden border pure silk saree', 'pure silk saree', 986, 'prod9s.jpg'),
(65, 'green pure silk saree', 'pure silk saree', 689, 'prod11s.jpg'),
(66, 'Cream saree with red border pure silk saree ', 'pure silk saree', 978, 'prod12s.jpg'),
(67, 'light pink saree with pink border pure silk saree', 'pure silk saree', 1028, 'prod13s.jpg'),
(68, 'light pink pure silk saree', 'pure silk saree', 765, 'prod10s.jpg'),
(69, 'Red blouse with golden design ', 'ready made blouse', 986, 'Blouse1.jpeg'),
(70, 'simple plain red blouse', 'ready made blouse', 987, 'Blouse2.jpeg'),
(71, 'rose pink blouse with golden design', 'ready made blouse', 234, 'Blouse3.jpeg'),
(72, 'plain red blouse with golden golden border', 'ready made blouse', 300, 'Blouse4.jpeg'),
(73, 'yellow blouse with white border', 'ready made blouse', 432, 'Blouse5.jpeg'),
(74, 'violet blouse with white and golden design ', 'ready made blouse', 340, 'Blouse6.jpeg'),
(75, 'strip red blouse', 'ready made blouse', 278, 'Blouse7.jpeg'),
(76, 'sleeveles plain red blouse', 'ready made blouse', 320, 'Blouse8.jpeg'),
(77, 'sleeveless maroon blouse eith golden design', 'ready made blouse', 432, 'Blouse9.jpeg'),
(78, 'white sleeveless blouse with beautiful design', 'ready made blouse', 370, 'Blouse10.jpeg'),
(79, 'Dark blue blouse with golden leaf design', 'ready made blouse', 345, 'Blouse11.jpeg'),
(80, 'Plain black blouse', 'ready made blouse', 456, 'Blouse12.jpeg'),
(81, 'full designed blouse with golden design', 'ready made blouse', 342, 'Blouse13.jpeg'),
(82, 'white blouse with golden design', 'ready made blouse', 435, 'Blouse14.jpeg'),
(83, 'gray sleeveless blouse with flower design', 'ready made blouse', 452, 'Blouse15.jpeg'),
(84, 'black sleeveless beautiful blouse', 'ready made blouse', 498, 'Blouse16.jpeg'),
(85, 'black full sleeves blouse', 'ready made blouse', 345, 'Blouse17.jpeg'),
(86, 'Floral green kanjivaram saree', 'kanjiwaram saree', 7690, 'prod1k.jpg'),
(87, 'Floral Blue Kanjivaram saree', 'kanjiwaram saree', 5078, 'prod2k.jpg'),
(88, 'cream saree with golden border Kanjivaram saree ', 'kanjiwaram saree', 3558, 'prod3k.jpg'),
(89, 'floral pink Kanjivaram saree', 'kanjiwaram saree', 6865, 'prod5k.jpg'),
(90, 'floral pista green Kanjivaram saree', 'kanjiwaram saree', 7545, 'prod6k.jpg'),
(91, 'red saree with golden design Kanjivaram saree ', 'kanjiwaram saree', 8654, 'prod7k.jpg'),
(92, 'white saree with black and golden border Kanjivaram saree', 'kanjiwaram saree', 8564, 'prod8k.jpg'),
(93, 'pink saree with violet border Kanjivaram saree', 'kanjiwaram saree', 8745, 'prod9k.jpg'),
(94, 'violet saree with golden border Kanjivaram saree', 'kanjiwaram saree', 4973, 'prod10k.jpg'),
(95, 'cream saree with blue border Kanjivaram saree', 'kanjiwaram saree', 8754, 'prod11k.jpg'),
(96, 'pink saree with golden border Kanjivaram saree', 'kanjiwaram saree', 5786, 'prod15k.jpg'),
(97, 'yellow saree with green border Kanjivaram saree', 'kanjiwaram saree', 7565, 'prod16k.jpg'),
(98, 'coral gray silk handloom ikkat saree', 'ikkat saree', 787, 'ikkat1.jpg'),
(99, 'coral pink silk handloom ikkat saree', 'ikkat saree', 986, 'ikkat2.jpg'),
(100, 'coral black silk handloom ikkat saree', 'ikkat saree', 876, 'ikkat3.jpg'),
(101, 'coral black silk handloom ikkat saree with golden border', 'ikkat saree', 985, 'ikkat4.jpg'),
(102, 'coral black block silk handloom ikkat saree', 'ikkat saree', 765, 'ikkat5.jpg'),
(103, 'coral pink silk handloom ikkat saree with blue design', 'ikkat saree', 867, 'ikkat6.jpg'),
(104, 'coral yellow silk handloom ikkat saree with brown border', 'ikkat saree', 874, 'ikkat7.jpg'),
(105, 'coral cream silk handloom ikkat saree', 'ikkat saree', 974, 'ikkat8.jpg'),
(106, 'coral violet silk handloom ikkat saree', 'ikkat saree', 875, 'ikkat9.jpg'),
(107, 'coral dark blue silk handloom ikkat saree', 'ikkat saree', 687, 'ikkat10.jpg'),
(108, 'coral black silk handloom ikkat saree with silver border', 'ikkat saree', 864, 'ikkatn.webp'),
(109, 'coral orange silk handloom ikkat saree', 'ikkat saree', 567, 'ikkat12.jpg'),
(110, 'coral maroon silk handloom ikkat saree ', 'ikkat saree', 756, 'ikkat13.jpg'),
(111, 'coral red silk handloom ikkat saree', 'ikkat saree', 765, 'ikkat14.jpg'),
(112, 'coral violet silk handloom ikkat saree with golden border ', 'ikkat saree', 467, 'ikkat15.jpg'),
(113, 'coral red silk handloom ikkat saree with golden border', 'ikkat saree', 876, 'ikkat16.jpg'),
(114, 'coral green silk handloom ikkat saree', 'ikkat saree', 678, 'ikkat17.jpg'),
(115, 'coral brown silk handloom ikkat saree ', 'ikkat saree', 643, 'ikkat19.jpg'),
(116, 'Cream saree with red and golden border maheshwari saree ', 'maheshwari saree', 876, 'Maheshwari1.jpeg'),
(117, 'Red saree with golden border maheshwari saree', 'maheshwari saree', 1238, 'Maheshwari2.jpeg'),
(118, 'red saree with blue border maheshwari saree', 'maheshwari saree', 1568, 'Maheshwari3.jpeg'),
(119, 'blue saree with red and golden border maheshwari saree ', 'maheshwari saree', 1678, 'Maheshwari4.jpeg'),
(120, 'dark blue saree with pink and golden border maheshwari saree', 'maheshwari saree', 874, 'Maheshwari5.jpeg'),
(121, 'dark blue saree with golden border maheshwari saree', 'maheshwari saree', 638, 'Maheshwari6.jpeg'),
(122, 'white saree with dark blue border maheshwari saree', 'maheshwari saree', 988, 'Maheshwari7.jpeg'),
(123, 'black saree with gray and white border maheshwari saree', 'maheshwari saree', 987, 'Maheshwari8.jpeg'),
(124, 'gray saree with golden border maheshwari saree', 'maheshwari saree', 876, 'Maheshwari9.jpeg'),
(125, 'gray saree with red border maheshwari saree', 'maheshwari saree', 877, 'Maheshwari10.jpeg'),
(126, 'black and green maheshwari saree', 'maheshwari saree', 646, 'Maheshwari11.jpeg'),
(127, 'black saree with golden border maheshwari saree', 'maheshwari saree', 875, 'Maheshwari12.jpeg'),
(128, 'orange saree with yellow border maheshwari saree', 'maheshwari saree', 947, 'Maheshwari13.jpeg'),
(129, 'white saree with red border maheshwari saree', 'maheshwari saree', 1456, 'Maheshwari14.jpeg'),
(130, 'white saree with white and black border maheshwari saree', 'maheshwari saree', 1367, 'Maheshwari15.jpeg'),
(131, 'black saree with white and red border maheshwari saree', 'maheshwari saree', 986, 'Maheshwari16.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(100) NOT NULL,
  `name` varchar(20) NOT NULL,
  `email` varchar(50) NOT NULL,
  `number` varchar(10) NOT NULL,
  `password` varchar(50) NOT NULL,
  `address` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `number`, `password`, `address`) VALUES
(1, 'Natasha', 'patilnatasha766@gmail.com', '8736524231', 'd1cf94abad752f1cff5ca32a6c30d040bfc83a3d', '20, 20, Shankar Mandir, Bhiwandi, Bhiwandi, Maharashtra, India - 20014'),
(2, 'abc', 'abc123@gmail.com', '4632895982', 'ddac418a1be76098d01107464026f65d2a3192bf', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=132;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
