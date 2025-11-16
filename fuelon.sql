-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 16, 2025 at 06:33 AM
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
-- Database: `fuelon`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `password`, `created_at`) VALUES
(1, 'Admin', 'admin@fuelon.com', '$2y$10$A9fNpcfGs2kc7WcxVzEHO.ahqgWuM4HdgrUf9YwpTjCGN.ocvCLc6', '2025-11-13 07:41:15');

-- --------------------------------------------------------

--
-- Table structure for table `drivers`
--

CREATE TABLE `drivers` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `drivers`
--

INSERT INTO `drivers` (`id`, `name`, `email`, `phone`, `password`, `created_at`) VALUES
(2, 'amal', 'amal@fuelon.com', '9400528500', '$2y$10$sWV9Ey4JKsdQnOomBCeInO6.Tqy8DVixCVB3EjIQrtK0v2iM3.IZO', '2025-11-13 07:18:53'),
(3, 'jacob', 'jacob@fuelon.com', '9400528500', '$2y$10$c0WelcWhMEZJufLnkipuK.V/jqT826MFTOlyOyrdVY70i7DDNqeya', '2025-11-13 11:26:45');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `fuel_type` varchar(50) NOT NULL,
  `quantity` decimal(10,2) NOT NULL,
  `house_no` varchar(100) DEFAULT NULL,
  `street` varchar(100) DEFAULT NULL,
  `landmark` varchar(100) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `pincode` varchar(10) DEFAULT NULL,
  `mobile` varchar(15) DEFAULT NULL,
  `latitude` varchar(50) DEFAULT NULL,
  `longitude` varchar(50) DEFAULT NULL,
  `delivery_date` date DEFAULT NULL,
  `delivery_time` time DEFAULT NULL,
  `total_price` decimal(10,2) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `payment_method` varchar(50) DEFAULT 'Not Selected',
  `driver_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `fuel_type`, `quantity`, `house_no`, `street`, `landmark`, `city`, `state`, `pincode`, `mobile`, `latitude`, `longitude`, `delivery_date`, `delivery_time`, `total_price`, `status`, `created_at`, `payment_method`, `driver_id`) VALUES
(1, 1, 'petrol', 2.00, '', '', '', '', '', '', '', '9.014797', '76.918137', '0000-00-00', '19:56:00', 200.00, 'On the Way', '2025-10-29 09:16:39', 'UPI', NULL),
(2, 1, 'petrol', 2.00, '', '', '', '', '', '', '', '9.014797', '76.918137', '0000-00-00', '00:00:00', 200.00, 'On the Way', '2025-10-29 09:24:43', '', NULL),
(3, 1, 'petrol', 2.00, '', '', '', '', '', '', '', '9.014797', '76.918137', '0000-00-00', '00:00:00', 200.00, 'Delivered', '2025-10-29 09:29:07', 'Cash on Delivery', 2),
(4, 1, 'petrol', 2.00, '', '', '', '', '', '', '', '9.014797', '76.918137', '0000-00-00', '00:00:00', 200.00, 'Delivered', '2025-10-29 09:29:13', 'UPI', 2),
(5, 1, 'diesel', 10.00, '', '', '', '', '', '', '', '9.014797', '76.918137', '0000-00-00', '00:00:00', 900.00, 'Delivered', '2025-11-13 09:17:33', 'Cash on Delivery', 2),
(6, 1, 'petrol', 8.00, 'vazhavillaveedu', 'komllam', 'anugorege', 'punalur', 'Kerala', '691305', '0475222850', '9.014797', '76.918137', '2025-11-13', '10:10:00', 800.00, 'Cancelled', '2025-11-13 09:34:04', 'UPI', NULL),
(7, 1, 'petrol', 8.00, 'vazhavillaveedu', 'komllam', 'anugorege', 'punalur', 'Kerala', '691305', '0475222850', '9.014797', '76.918137', '2025-11-13', '10:10:00', 800.00, 'Cancelled', '2025-11-13 09:34:16', 'UPI', 2),
(8, 1, 'petrol', 20.00, 'vazhavillaveedu', 'komllam', 'anugorege', 'punalur', 'Kerala', '691305', '0475222850', '9.014797', '76.918137', '2025-11-19', '11:42:00', 2000.00, 'Delivered', '2025-11-13 11:06:25', 'UPI', 2);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `created_at`) VALUES
(1, 'sivan', 'sivana152@gmail.com', '9400528500', '$2y$10$4l0OU.hq4MWZgwEWbOZUHOzyzCx4Fh8/jS3MMe8tUojNJp.Am.YQC', '2025-10-26 14:38:19'),
(2, 'jacob', 'jacob152@gmail.com', '8606944586', '$2y$10$20OHTXKhOa3jR7pgB3mlTuTkeLLl6B0ZTZzvDx.KaSLkb/tY8xncC', '2025-10-26 16:36:58');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `drivers`
--
ALTER TABLE `drivers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `drivers`
--
ALTER TABLE `drivers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
