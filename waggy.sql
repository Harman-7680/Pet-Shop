-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 10, 2025 at 06:10 PM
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
-- Database: `waggy`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(5) NOT NULL,
  `user_id` int(5) NOT NULL,
  `product_id` int(5) NOT NULL,
  `added_on` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `product_id`, `added_on`) VALUES
(25, 24, 20, '2025-04-10 09:03:27');

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `id` int(5) NOT NULL,
  `name` varchar(30) DEFAULT NULL,
  `action` int(5) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`id`, `name`, `action`) VALUES
(1, 'NORMAL USER', 0),
(2, 'PET SELL', 0),
(3, 'PET FOOD', 0),
(4, 'PET CLOTH', 0);

-- --------------------------------------------------------

--
-- Table structure for table `registrations`
--

CREATE TABLE `registrations` (
  `id` int(5) NOT NULL,
  `category_id` int(5) NOT NULL,
  `name` varchar(30) DEFAULT NULL,
  `email` varchar(30) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `registrations`
--

INSERT INTO `registrations` (`id`, `category_id`, `name`, `email`, `password`) VALUES
(16, 2, 'jaggi', 'hsingh75084@gmail.com', '$2y$10$uQUKVNVqgBCzT9uB9oYU5eBL8dfXT0zr29QeNbvGTz2ERAtFm/XTW'),
(19, 3, 'Harman', 'harman57680@gmail.com', '$2y$10$1BlZOkxQv7qQueY5oA9R3uUV.jKn0IsrCpOHi7gog6dllUPBDWsCC'),
(20, 4, 'Harman Dhiman', 'jaggi4414@gmail.com', '$2y$10$.fT1uLYYUN6ms0jyeHEYK.YX6PRvm4yLuclL5bcrkl9JMWjbRE29G'),
(22, 1, 'Harman Singh Dhiman', 'harman7680@gmail.com', '$2y$10$fTbktDYC50maFlxqXIUYq.UjuT5bktiKysMUm3a6nLrGNgeAl0KAi'),
(24, 3, 'madhur ', 'madhurtyagi618@gmail.com', '$2y$10$r5Z2Y/nt5w9Ki2HJkJ/PW.avaAjiG6Vlrw1Sq8ZFn0OBYGR1XUF6C');

-- --------------------------------------------------------

--
-- Table structure for table `uploads`
--

CREATE TABLE `uploads` (
  `id` int(5) NOT NULL,
  `user_id` int(5) NOT NULL,
  `category_id` int(5) NOT NULL,
  `image` varchar(255) NOT NULL,
  `price` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `uploads`
--

INSERT INTO `uploads` (`id`, `user_id`, `category_id`, `image`, `price`) VALUES
(15, 16, 2, 'johannes-plenio-hvrpOmuMrAI-unsplash.jpg', '10000'),
(16, 16, 2, 'johannes-plenio-hvrpOmuMrAI-unsplash.jpg', '5858'),
(17, 16, 2, 'martin-martz-OR8DEvVhym0-unsplash.jpg', '88888'),
(20, 19, 3, 'matthew-feeney-WeR4O6zoedA-unsplash.jpg', '5555'),
(21, 19, 3, 'johannes-plenio-hvrpOmuMrAI-unsplash.jpg', '5858'),
(22, 19, 3, 'ben-den-engelsen-OQv1mrCWy4w-unsplash.jpg', '5858'),
(23, 19, 3, 'matthew-feeney-WeR4O6zoedA-unsplash.jpg', '999'),
(24, 20, 4, 'johannes-plenio-hvrpOmuMrAI-unsplash.jpg', '500'),
(25, 20, 4, 'martin-martz-OR8DEvVhym0-unsplash.jpg', '8800'),
(26, 19, 3, 'johannes-plenio-hvrpOmuMrAI-unsplash.jpg', '555'),
(27, 16, 2, 'martin-martz-OR8DEvVhym0-unsplash.jpg', '44'),
(28, 16, 2, 'matthew-feeney-WeR4O6zoedA-unsplash.jpg', '888');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `registrations`
--
ALTER TABLE `registrations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `uploads`
--
ALTER TABLE `uploads`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `registrations`
--
ALTER TABLE `registrations`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `uploads`
--
ALTER TABLE `uploads`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `registrations` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `uploads` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `registrations`
--
ALTER TABLE `registrations`
  ADD CONSTRAINT `registrations_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `category` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `uploads`
--
ALTER TABLE `uploads`
  ADD CONSTRAINT `uploads_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `registrations` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
