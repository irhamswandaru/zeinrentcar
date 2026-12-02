-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 02, 2026 at 07:11 PM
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
-- Database: `db_car_rental`
--

-- --------------------------------------------------------

--
-- Table structure for table `cars`
--

CREATE TABLE `cars` (
  `car_id` int(11) NOT NULL,
  `brand` varchar(50) NOT NULL,
  `model` varchar(100) NOT NULL,
  `plate_number` varchar(20) NOT NULL,
  `color` varchar(20) DEFAULT NULL,
  `year` int(11) DEFAULT NULL,
  `price_per_day` decimal(10,2) NOT NULL,
  `status` enum('available','rented','maintenance') DEFAULT 'available',
  `image` varchar(255) DEFAULT 'no-image.jpg',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cars`
--

INSERT INTO `cars` (`car_id`, `brand`, `model`, `plate_number`, `color`, `year`, `price_per_day`, `status`, `image`, `created_at`) VALUES
(7, 'Agya', 'New', 'BG 1237 XX', 'Red', 2024, 300000.00, 'available', '484_Black-White.png', '2026-06-08 15:01:34'),
(8, 'Brio', 'New', 'BG 1564 XX', 'White', 2024, 300000.00, 'available', '822_images (1).jpg', '2026-06-08 16:08:53'),
(15, 'Toyota', 'Innova Zenix', 'BE 1234 ZZ', 'Black', 2025, 500000.00, 'available', 'innova_zenix.jpg', '2026-12-02 16:59:39'),
(16, 'Toyota', 'Innova Zenix V', 'BE 1234 ZZ', 'Black', 2025, 600000.00, 'available', 'innova_zenix.jpg', '2026-12-02 17:05:57');

-- --------------------------------------------------------

--
-- Table structure for table `drivers`
--

CREATE TABLE `drivers` (
  `driver_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `price_per_day` decimal(10,2) NOT NULL,
  `status` enum('available','rented') DEFAULT 'available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `drivers`
--

INSERT INTO `drivers` (`driver_id`, `name`, `price_per_day`, `status`) VALUES
(1, 'Budi Santoso', 150000.00, 'rented'),
(2, 'Agus Setiawan', 150000.00, 'rented'),
(3, 'Dadang Subur', 150000.00, 'available');

-- --------------------------------------------------------

--
-- Table structure for table `payment_methods`
--

CREATE TABLE `payment_methods` (
  `id` int(11) NOT NULL,
  `bank_name` varchar(50) NOT NULL,
  `account_number` varchar(50) NOT NULL,
  `account_name` varchar(100) NOT NULL,
  `status` enum('active','inactive') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payment_methods`
--

INSERT INTO `payment_methods` (`id`, `bank_name`, `account_number`, `account_name`, `status`) VALUES
(1, 'BCA', '123-456-7890', 'ZeinRentCar', 'active'),
(2, 'Mandiri', '098-765-4321', 'ZeinRentCar', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `rentals`
--

CREATE TABLE `rentals` (
  `rental_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `car_id` int(11) NOT NULL,
  `driver_id` int(11) DEFAULT NULL,
  `pickup_method` enum('ambil_sendiri','diantar') NOT NULL DEFAULT 'ambil_sendiri',
  `rent_date` date NOT NULL,
  `return_date` date NOT NULL,
  `actual_return_date` date DEFAULT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `fine_amount` decimal(10,2) DEFAULT 0.00,
  `fine_multiplier` int(11) NOT NULL DEFAULT 3,
  `payment_proof` varchar(255) DEFAULT NULL,
  `status` enum('pending','active','completed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `phone_number` varchar(15) NOT NULL,
  `address` text NOT NULL,
  `foto_ktp` varchar(255) DEFAULT NULL,
  `foto_kk` varchar(255) DEFAULT NULL,
  `role` enum('admin','staff','customer') DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password`, `full_name`, `phone_number`, `address`, `foto_ktp`, `foto_kk`, `role`, `created_at`) VALUES
(1, 'admin', '$2y$10$AOcr4G3BUFXMWzNwV4J6ZuZsZXGjT8LZKGVXAChCaXd4kyAKvkUr6', 'Super Administrator', '0811111111', 'Kantor Utama Jakarta Pusat', NULL, NULL, 'admin', '2025-12-20 06:21:45'),
(2, 'staff', '$2y$10$8bNI3GjvXvFf2NJBjDX0SuF.Nu0QJfFq4STXsWNkX2zIcqfwOS54i', 'Budi', '0822222222', 'Jl. Jambu Kristal Enak', NULL, NULL, 'staff', '2025-12-20 06:21:45'),
(3, 'andi', '$2y$10$8bNI3GjvXvFf2NJBjDX0SuF.Nu0QJfFq4STXsWNkX2zIcqfwOS54i', 'Andi Pratama', '0833333333', 'Jl. Sudirman No. 10', NULL, NULL, 'customer', '2025-12-20 06:21:45'),
(4, 'jamal', '$2y$10$8bNI3GjvXvFf2NJBjDX0SuF.Nu0QJfFq4STXsWNkX2zIcqfwOS54i', 'jamaludin', '08444444444', 'Jl. Prancis Perempatan Ciamis ', NULL, NULL, 'customer', '2025-12-20 06:27:43'),
(5, 'tes', '$2y$10$YtBgKwesSbDBuBqAUA6/i..UeUuFC55wbjj8IiEGfQr9UAMZBHnIK', 'tes', '111111111111', 'tes', 'tes_ktp_1780399737.jpg', 'tes_kk_1780399737.jpg', 'customer', '2026-06-02 11:28:58'),
(6, 'tess', '$2y$10$3kXR3Zq3FhKtV3eNNQzZg.r26VOfuY/PuMMDWIEQuUu4c2ng8saQ6', 'tess', '082222222223', 'tes', 'tess_ktp_1780808119.jpg', 'tess_kk_1780808119.jpg', 'customer', '2026-06-07 04:55:19'),
(7, 'irhamswandaru', '$2y$10$fthFuaCF6R90F/9V3bwEm.aM3dL14vWWr3Im5lk5fTSyit71Soipi', 'M. Irham Swandaru', '087893735357', 'Lampung Utara', 'irhamswandaru_ktp_1780809523.jpg', 'irhamswandaru_kk_1780809523.webp', 'customer', '2026-06-07 05:18:43'),
(8, 'irham', '$2y$10$MkXEoI.qCbnDfXDKmqJD/.jaIJXnR0eolK7G5jpaH1xlboNwwtNEC', 'M. Irham Swandaru', '087893735357', 'Lampung Utara', 'irham_ktp_1780843946.jpg', 'irham_kk_1780843946.webp', 'customer', '2026-06-07 14:52:26');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cars`
--
ALTER TABLE `cars`
  ADD PRIMARY KEY (`car_id`);

--
-- Indexes for table `drivers`
--
ALTER TABLE `drivers`
  ADD PRIMARY KEY (`driver_id`);

--
-- Indexes for table `payment_methods`
--
ALTER TABLE `payment_methods`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rentals`
--
ALTER TABLE `rentals`
  ADD PRIMARY KEY (`rental_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `car_id` (`car_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cars`
--
ALTER TABLE `cars`
  MODIFY `car_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `drivers`
--
ALTER TABLE `drivers`
  MODIFY `driver_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `payment_methods`
--
ALTER TABLE `payment_methods`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `rentals`
--
ALTER TABLE `rentals`
  MODIFY `rental_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `rentals`
--
ALTER TABLE `rentals`
  ADD CONSTRAINT `rentals_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `rentals_ibfk_2` FOREIGN KEY (`car_id`) REFERENCES `cars` (`car_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
