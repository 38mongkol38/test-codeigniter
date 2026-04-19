-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Apr 19, 2026 at 05:29 PM
-- Server version: 8.4.4
-- PHP Version: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ci4_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `electricity_records`
--

CREATE TABLE `electricity_records` (
  `id` int NOT NULL,
  `month_name` varchar(50) NOT NULL,
  `electricity_unit` int NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `electricity_records`
--

INSERT INTO `electricity_records` (`id`, `month_name`, `electricity_unit`, `created_at`) VALUES
(1, 'jan', 33, '2026-04-19 23:17:41'),
(2, 'jjj', 43, '2026-04-19 23:19:40'),
(3, 'หห', 44, '2026-04-19 23:26:54'),
(4, 'r', 22, '2026-04-19 23:34:14'),
(5, 'ttttt', 1234, '2026-04-19 23:34:25'),
(6, 'tt', 34, '2026-04-19 23:34:42'),
(7, '44', 44, '2026-04-19 23:34:48'),
(9, '44', 44, '2026-04-19 23:34:57'),
(10, '55', 55, '2026-04-19 23:35:01'),
(11, 'าา', 44, '2026-04-19 23:40:53'),
(12, 'jj', 77, '2026-04-19 23:41:00'),
(14, '8867', 8677, '2026-04-19 23:43:04'),
(16, 'yyyyy', 88888, '2026-04-20 00:13:24');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `electricity_records`
--
ALTER TABLE `electricity_records`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `electricity_records`
--
ALTER TABLE `electricity_records`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
