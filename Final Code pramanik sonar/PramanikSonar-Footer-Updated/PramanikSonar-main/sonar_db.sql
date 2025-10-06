-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 03, 2025 at 03:19 PM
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
-- Database: `sonar_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `blog_posts`
--

CREATE TABLE `blog_posts` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `banner` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `content1` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blog_posts`
--

INSERT INTO `blog_posts` (`id`, `title`, `banner`, `content`, `content1`, `created_at`) VALUES
(8, '2', 'uploads/blog/1759493942_cring4.jpg', 'In Marathi, \"ring\" is translated as अंगठी (angthi). An अंगठी is a circular band, usually made of metal, that is worn on the finger as a piece of jewelry for ornamentation. It can also be called जडजवाहीर (jadjawāhīr), a general term for jewelry, or specifically for rings, you might see phrases like तुमचा भाग्यांक अंगठी (your lucky ring). ', 'Here\'s a more detailed description:\r\nDefinition: अंगठी हा एक गोल धातूचा पट्टा किंवा अंगठीचा आकार असतो, जो बोटात घालतात. \r\nUsage: हे एक अलंकारिक आभूषण आहे. \r\nMaterials: हे सोने, चांदी, रुपे, मोती आणि हिरे यांसारख्या विविध पदार्थांपासून बनवले जाऊ शकते. \r\nVariations: अंगठ्या विविध डिझाइनमध्ये येतात, ज्यात साध्या पट्ट्यांपासून ते हिरे आणि रत्नांनी जडवलेल्या जटिल डिझाइनपर्यंतचा समावेश आहे. \r\nPurpose: अंगठीचा वापर सजावटीसाठी किंवा काहीवेळा शुभ प्रसंगी (जसे की एंगेजमेंट किंवा विवाह) केला जातो. \r\n', '2025-10-03 12:19:02');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `contact` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `contact`, `address`, `message`, `created_at`) VALUES
(4, 'Vaishnavi Manikeri', 'vaishnavimanikeri21@gmail.com', '9999999999', 'Pune', 'Trying to connect you!!', '2025-09-18 14:48:42'),
(5, 'dsjhb', 'admin@gmail.com', '8830584479', 'bdhsgkuhj', 'bashgv', '2025-10-03 08:29:23'),
(6, 'dsjhb', 'admin@gmail.com', '8830584479', 'bdhsgkuhj', 'bashgv', '2025-10-03 08:30:23'),
(7, 'Vaishnavi manikeri', 'vaishnavimanikeri@gmail.com', '8830584479', 'Kothrud Pune', 'Hii this is demo', '2025-10-03 09:41:36');

-- --------------------------------------------------------

--
-- Table structure for table `featured_categories`
--

CREATE TABLE `featured_categories` (
  `id` int(11) NOT NULL,
  `jewellery_type` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `featured_categories`
--

INSERT INTO `featured_categories` (`id`, `jewellery_type`, `image`, `updated_at`, `status`) VALUES
(2, 'Bangles', 'uploads/featured_categories/1759323264_b3.jpg', '2025-10-01 13:07:40', 1),
(3, 'Ring', 'uploads/featured_categories/1759490548_ring1.jpg', '2025-10-03 11:22:28', 1);

-- --------------------------------------------------------

--
-- Table structure for table `jewellery`
--

CREATE TABLE `jewellery` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `type` varchar(100) NOT NULL,
  `huid` varchar(100) DEFAULT NULL,
  `jewellery_type` varchar(100) DEFAULT NULL,
  `weight` varchar(50) DEFAULT NULL,
  `purity` enum('1K','2K','3K','4K','5K','6K','7K','8K','9K','10K','11K','12K','13K','14K','15K','16K','17K','18K','19K','20K','21K','22K','23K','24K') NOT NULL DEFAULT '18K',
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `available` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jewellery`
--

INSERT INTO `jewellery` (`id`, `name`, `type`, `huid`, `jewellery_type`, `weight`, `purity`, `description`, `image`, `available`, `created_at`) VALUES
(12, 'Elegant Bangles', '', '4697', 'Bangals', '12', '23K', 'A traditionally rigid bracelet which is usually made of Gold', '1759485250_b5.jpg', 1, '2025-10-03 09:54:10'),
(13, 'Beautiful Ring', '', '7369', 'Ring', '45', '24K', 'A ring is a round band, usually made of metal, worn as ornamental jewelry. The term \"ring\" by itself denotes jewellery worn on the finger.', '1759490634_ring2.jpg', 1, '2025-10-03 11:23:54');

-- --------------------------------------------------------

--
-- Table structure for table `offers`
--

CREATE TABLE `offers` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `discount_percent` int(11) DEFAULT 0,
  `valid_until` date DEFAULT NULL,
  `status` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `offers`
--

INSERT INTO `offers` (`id`, `title`, `description`, `image`, `discount_percent`, `valid_until`, `status`) VALUES
(18, 'Gold Rings – 20% OFF', 'Elegant gold rings for your special occasions, now at 20% off.', '1758191370_cring4.jpg', 0, '2025-10-29', 1),
(19, 'Daily First Buyer', 'Every day, the first customer enjoys 0% making charges — hurry and be the one!', '1758191435_cring5.jpg', 0, '2025-09-30', 1),
(20, 'First 3 Customer - No Making Charges!', 'Exclusive for our early birds! The first 3 customers today get 0% making charges on all jewellery!', '1758191486_ring1.jpg', 0, '2025-11-04', 1);

-- --------------------------------------------------------

--
-- Table structure for table `slider_images`
--

CREATE TABLE `slider_images` (
  `id` int(11) NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `caption` varchar(255) DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0,
  `status` enum('active','inactive') DEFAULT 'inactive'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `slider_images`
--

INSERT INTO `slider_images` (`id`, `image_url`, `caption`, `sort_order`, `status`) VALUES
(2, 'uploads/1758186923_S11.jpg', 's', 0, 'inactive'),
(3, 'uploads/1758186936_S22.jpg', 'a', 0, 'inactive'),
(4, 'uploads/1758186948_slider-bg11.jpg', 'k', 0, 'active'),
(5, 'uploads/1758189038_Untitled design-Picsart-AiImageEnhancer.jpg', 'o', 0, 'active');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `featured_categories`
--
ALTER TABLE `featured_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `jewellery_type` (`jewellery_type`);

--
-- Indexes for table `jewellery`
--
ALTER TABLE `jewellery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `offers`
--
ALTER TABLE `offers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `slider_images`
--
ALTER TABLE `slider_images`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `blog_posts`
--
ALTER TABLE `blog_posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `featured_categories`
--
ALTER TABLE `featured_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `jewellery`
--
ALTER TABLE `jewellery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `offers`
--
ALTER TABLE `offers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `slider_images`
--
ALTER TABLE `slider_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
