-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 30, 2026 at 10:07 AM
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
-- Database: `users`
--

-- --------------------------------------------------------

--
-- Table structure for table `leave_balance`
--

CREATE TABLE `leave_balance` (
  `user_id` varchar(255) NOT NULL,
  `total_leave` int(11) NOT NULL DEFAULT 12,
  `approve_leave` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `leave_balance`
--

INSERT INTO `leave_balance` (`user_id`, `total_leave`, `approve_leave`) VALUES
('1', 12, 11),
('5', 12, 4);

-- --------------------------------------------------------

--
-- Table structure for table `leave_request`
--

CREATE TABLE `leave_request` (
  `id` int(11) NOT NULL,
  `user_id` varchar(250) NOT NULL,
  `name` varchar(250) NOT NULL,
  `leave_type` varchar(50) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `reason` varchar(250) NOT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `leave_request`
--

INSERT INTO `leave_request` (`id`, `user_id`, `name`, `leave_type`, `start_date`, `end_date`, `reason`, `status`) VALUES
(1, '4', 'subha', 'Vacation', '2026-01-08', '2026-01-30', ' m', 'approved'),
(2, '4', 'subha', 'Vacation', '2026-01-08', '2026-01-30', ' m', 'rejected'),
(3, '4', 'abc', 'Vacation', '2026-01-01', '2026-01-07', 'vvv', 'rejected'),
(4, '1', 'subha', 'Vacation', '2026-01-29', '2026-01-31', 'fdasch', 'approved'),
(5, '1', 'dsjn', 'Vacation', '2026-01-21', '2026-01-30', 'sdv', 'approved'),
(6, '5', 'ram', 'Sick Leave', '2026-01-29', '2026-01-30', 'fever', 'approved'),
(7, '5', 'ram', 'Vacation', '2026-01-31', '2026-02-01', 'nmsd', 'rejected'),
(8, '5', 'ram', 'Vacation', '2026-01-31', '2026-02-03', 'vvvvv', 'rejected'),
(9, '5', 'ram', 'Vacation', '2026-02-06', '2026-02-07', 'kmk', 'approved');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(50) NOT NULL,
  `Name` text NOT NULL,
  `email` varchar(250) NOT NULL,
  `phone` int(10) NOT NULL,
  `password` varchar(50) NOT NULL,
  `role` varchar(250) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `Name`, `email`, `phone`, `password`, `role`) VALUES
(1, 'ram', 'panda@gmail.com', 826058116, 'subha123', 'user'),
(2, 'subha', 'admin@gmail.com', 0, 'subha123', 'admin'),
(4, '', 'panda2023@gmail.com', 0, 'subha123', 'user'),
(5, 'ram', 'ram3@gmail.com', 2147483647, 'Ram@123', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `leave_balance`
--
ALTER TABLE `leave_balance`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `leave_request`
--
ALTER TABLE `leave_request`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `leave_request`
--
ALTER TABLE `leave_request`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
