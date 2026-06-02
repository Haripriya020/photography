-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 02, 2026 at 09:24 AM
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
-- Database: `photography_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'admin', 'admin123');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `event_type` varchar(100) DEFAULT NULL,
  `event_date` date DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `viewed` varchar(10) DEFAULT 'No'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `name`, `phone`, `email`, `event_type`, `event_date`, `location`, `message`, `created_at`, `viewed`) VALUES
(2, 'priys', '9751739751', 'haripriya02122003@gmail.com', 'Model Shoot', '2026-06-03', 'delhi', 'urgent', '2026-05-31 16:10:45', 'Yes'),
(4, 'test', '9751739751', 'priya230230ram@gmail.com', '👗 Model Shoot', '2026-06-03', 'erode', 'mmm', '2026-06-02 03:27:43', 'No'),
(6, 'CSE23 Haripriya RB', '9751739751', 'priya230230ram@gmail.com', '👗 Model Shoot', '2026-04-05', 'erode', 'nh', '2026-06-02 03:30:50', 'No'),
(7, 'buvaan', '7010781264', 'bhuvanaramachnadran8@gmail.com', '💍 Wedding Photography', '2003-08-08', 'delhi', 'trrt', '2026-06-02 03:38:07', 'No'),
(8, 'HARI HARAN RB', '09787189614', 'hariharan26062002@gmail.com', '🎥 Short Film Shoot', '0535-06-09', 'nb', 'hb', '2026-06-02 03:40:04', 'No'),
(9, 'test1', '9787189612', 'priya230230ram@gmail.com', '🎭 Portfolio Shoot', '2026-06-26', 'erode', 'hi', '2026-06-02 03:55:37', 'No'),
(10, 'HARI HARAN RB', '09787189614', 'hariharan26062002@gmail.com', '🎂 Birthday Photography', '2026-12-02', 'erod', 'hi', '2026-06-02 03:57:27', 'No'),
(11, 'HARIPRIYA R B', '09787189614', 'priya230230ram@gmail.com', '🎭 Portfolio Shoot', '2026-06-29', 'salem', 'mm', '2026-06-02 04:03:02', 'No'),
(12, 'HARIPRIYA R B', '09787189614', 'hariharan26062002@gmail.com', '🎭 Portfolio Shoot', '2026-06-26', 'erode', 'hi', '2026-06-02 04:09:04', 'No'),
(13, 'hari', '09751739751', 'haripriya02122003@gmail.com', '🎥 Short Film Shoot', '2026-06-20', 'kashmirmmkk', 'kk', '2026-06-02 07:23:19', 'No');

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `rating` int(11) DEFAULT NULL,
  `review` text DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `name`, `rating`, `review`, `status`) VALUES
(2, 'hari', 3, '    good', 'Approved');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
