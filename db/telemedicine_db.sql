-- phpMyAdmin SQL Dump
-- version 4.0.4
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: May 26, 2026 at 11:19 PM
-- Server version: 5.6.12-log
-- PHP Version: 5.4.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `telemedicine_db`
--
CREATE DATABASE IF NOT EXISTS `telemedicine_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `telemedicine_db`;

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE IF NOT EXISTS `appointments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `department` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `symptoms` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'waiting',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `queue_no` int(11) DEFAULT '0',
  `consult_status` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT 'waiting',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=13 ;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `user_id`, `department`, `symptoms`, `status`, `created_at`, `queue_no`, `consult_status`) VALUES
(9, 5, 'Cardiologist', 'Feeling Feverish', 'pending', '2026-05-26 22:11:00', 1, 'waiting'),
(12, 6, 'General Physician', 'Feeling Heat', 'pending', '2026-05-26 22:56:38', 2, 'waiting');

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE IF NOT EXISTS `patients` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fullname` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `gender` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `marital_status` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `blood_group` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `genotype` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `height` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `weight` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `allergies` text COLLATE utf8mb4_unicode_ci,
  `medical_condition` text COLLATE utf8mb4_unicode_ci,
  `photo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=7 ;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`id`, `fullname`, `phone`, `email`, `password`, `created_at`, `gender`, `dob`, `marital_status`, `blood_group`, `genotype`, `height`, `weight`, `address`, `allergies`, `medical_condition`, `photo`) VALUES
(1, 'Administrator', '08030511988', 'admin@sparklyn.com.ng', '26-05-2026', '2026-05-26 05:42:09', 'Male', '1996-06-07', 'Married', 'O+', 'AA', '6.1', '3.6', 'Imo State, Nigeria', 'Nil', 'Nil', NULL),
(5, 'Samuel Mirabel', '08030511988', 'support@sparklyn.com.ng', 'mimi', '2026-05-26 13:06:34', 'Male', '2000-02-01', 'Single', 'O+', 'AA', '5.6cm', '50kg', 'Delta State', 'None', 'None', '1779800794_3.jpg'),
(6, 'Samuel Adaobi', '08030511988', 'ada@sparklyn.com.ng', 'mimi', '2026-05-26 13:06:34', 'Male', '2000-02-01', 'Single', 'O+', 'AA', '5.6cm', '50kg', 'Delta State', 'None', 'None', '1779800794_3.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fullname` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=4 ;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `age`, `created_at`) VALUES
(1, 'Samuel Chinemere', 24, '2026-05-24 17:46:17'),
(2, 'Samuel Chinemere', 23, '2026-05-24 17:47:04'),
(3, 'Miracle', 29, '2026-05-24 19:21:44');

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
