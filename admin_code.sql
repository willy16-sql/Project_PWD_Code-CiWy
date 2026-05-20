-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 12, 2026 at 07:10 PM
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
-- Database: `admin_code`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(0, 'admin_code', 'CiWy123'),
(1, 'william', 'nobo321');

-- --------------------------------------------------------

--
-- Table structure for table `member`
--

CREATE TABLE `member` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `streak` int(11) NOT NULL DEFAULT 0,
  `last_streak_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `member`
--

INSERT INTO `member` (`id`, `username`, `password`, `streak`, `last_streak_date`) VALUES
(4, 'willy', '$2y$10$E8CQdiRAKZ0J.oTEDqLRBu2jI1.0Gf/DAr92rf6h68NYLzYf388LW', 15, '2026-05-12'),
(5, 'cila', 'cila304', 0, NULL),
(6, 'abe', 'abe123', 0, NULL),
(7, 'bisma', '123', 0, NULL),
(8, 'asep', '$2y$10$xPyFWJRbnzP3NmHywP0M0ODlrEibQLp1IVBEUyM/bs24GGsz0JxIq', 0, NULL),
(9, 'batu', '$2y$10$LBgLJILdVHMti4Dr7YP1TOgeQPlZ2RcRQBzgFK8nOVIxG/dQruW/C', 0, NULL),
(10, 'bowo', '$2y$10$oNXnvuwC6TZllQYMhuzhhuDxziKeAV2W5ceOhwHWcPoNxLrKTfJfe', 1, '2026-05-12'),
(11, 'mamat', '$2y$10$JpEhi3BvJTriVg.0eDdGN.mtUThKDFvakiBES1hRJMsnuqkwvffAy', 0, NULL),
(12, 'faiz', '$2y$10$nJgCKjILaXCdJDLKjEdey.0oKn8XwfeHYNqA.mWpN9N0UK53yGhYm', 0, NULL),
(13, 'epan', '$2y$10$othr4uFAPYoGl3nosVZyAucuaURaQiNuF0lYgJlMLw8OoAvlmElOC', 0, NULL),
(14, 'pacak', '$2y$10$FREISCqN9rd6D2hpyjy5wu6Po1TPn90YwOLnmWL4NspjkSFVxJNey', 1, '2026-05-12');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `member`
--
ALTER TABLE `member`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `member`
--
ALTER TABLE `member`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
