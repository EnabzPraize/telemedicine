-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 02, 2026 at 12:38 AM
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
-- Database: `telemedicine_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `department` varchar(50) DEFAULT NULL,
  `symptoms` text DEFAULT NULL,
  `status` varchar(20) DEFAULT 'waiting',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `queue_no` int(11) DEFAULT 0,
  `consult_status` varchar(30) DEFAULT 'waiting'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `user_id`, `department`, `symptoms`, `status`, `created_at`, `queue_no`, `consult_status`) VALUES
(9, 5, 'Cardiologist', 'Feeling Feverish', 'pending', '2026-05-26 22:11:00', 1, 'waiting'),
(12, 6, 'General Physician', 'Feeling Heat', 'pending', '2026-05-26 22:56:38', 2, 'waiting'),
(13, 5, 'General Physician', 'shit blood', 'pending', '2026-06-01 20:56:56', 3, 'waiting'),
(14, 7, 'Cardiologist', 'Fever, Headache', 'in_consult', '2026-06-01 21:14:19', 4, 'active');

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `id` int(11) NOT NULL,
  `fullname` varchar(200) NOT NULL,
  `email` varchar(191) NOT NULL,
  `password` varchar(255) NOT NULL,
  `specialty` varchar(100) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`id`, `fullname`, `email`, `password`, `specialty`, `phone`, `created_at`) VALUES
(1, 'Dr. James Obi', 'james@hospital.com', 'doctor123', 'Cardiologist', '08012345678', '2026-06-01 22:13:38'),
(2, 'Dr. Amaka Nwosu', 'amaka@hospital.com', 'doctor123', 'General Physician', '08087654321', '2026-06-01 22:13:38');

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `id` int(11) NOT NULL,
  `fullname` varchar(200) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `email` varchar(191) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `gender` varchar(20) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `marital_status` varchar(50) DEFAULT NULL,
  `blood_group` varchar(10) DEFAULT NULL,
  `genotype` varchar(10) DEFAULT NULL,
  `height` varchar(50) DEFAULT NULL,
  `weight` varchar(50) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `allergies` text DEFAULT NULL,
  `medical_condition` text DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`id`, `fullname`, `phone`, `email`, `password`, `created_at`, `gender`, `dob`, `marital_status`, `blood_group`, `genotype`, `height`, `weight`, `address`, `allergies`, `medical_condition`, `photo`) VALUES
(1, 'Administrator', '08030511988', 'admin@sparklyn.com.ng', '02-06-2026', '2026-05-26 05:42:09', 'Male', '1996-06-07', 'Married', 'O+', 'AA', '6.1', '3.6', 'Imo State, Nigeria', 'Nil', 'Nil', NULL),
(5, 'Samuel Mirabel', '08030511988', 'support@sparklyn.com.ng', 'mimi', '2026-05-26 13:06:34', 'Male', '2000-02-01', 'Single', 'O+', 'AA', '5.6cm', '50kg', 'Delta State', 'None', 'None', '1779800794_3.jpg'),
(6, 'Samuel Adaobi', '08030511988', 'ada@sparklyn.com.ng', 'mimi', '2026-05-26 13:06:34', 'Male', '2000-02-01', 'Single', 'O+', 'AA', '5.6cm', '50kg', 'Delta State', 'None', 'None', '1779800794_3.jpg'),
(7, 'Ajah Christian', '08104488119', 'ajahchristian@gmail.com', 'ajah', '2026-06-01 21:13:34', 'Male', '2002-06-13', 'Married', 'A+', 'AA', '169', '65', 'abuja', 'In love', 'Heart condition', '');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `age`, `created_at`) VALUES
(1, 'Samuel Chinemere', 24, '2026-05-24 17:46:17'),
(2, 'Samuel Chinemere', 23, '2026-05-24 17:47:04'),
(3, 'Miracle', 29, '2026-05-24 19:21:44');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
