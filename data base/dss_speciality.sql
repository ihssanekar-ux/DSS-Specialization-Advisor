-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 05, 2026 at 09:08 PM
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
-- Database: `dss_speciality`
--

-- --------------------------------------------------------

--
-- Table structure for table `criteria`
--

CREATE TABLE `criteria` (
  `id` int(11) NOT NULL,
  `name` varchar(120) NOT NULL,
  `criterion_type` enum('max','min') NOT NULL,
  `weight` decimal(5,2) NOT NULL CHECK (`weight` > 0 and `weight` <= 1)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `criteria`
--

INSERT INTO `criteria` (`id`, `name`, `criterion_type`, `weight`) VALUES
(1, 'Programming', 'max', 0.20),
(2, 'Mathematics', 'max', 0.15),
(3, 'Alignment with student\'s competencies', 'max', 0.20),
(4, 'Career opportunities', 'max', 0.20),
(5, 'Difficulty', 'min', 0.10),
(6, 'Personal interest', 'max', 0.15);

-- --------------------------------------------------------

--
-- Table structure for table `evaluations`
--

CREATE TABLE `evaluations` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `speciality_id` int(11) NOT NULL,
  `criterion_id` int(11) NOT NULL,
  `value` decimal(4,2) NOT NULL
) ;

--
-- Dumping data for table `evaluations`
--

INSERT INTO `evaluations` (`id`, `student_id`, `speciality_id`, `criterion_id`, `value`) VALUES
(1, 1, 1, 1, 9.00),
(2, 1, 1, 2, 9.00),
(3, 1, 1, 3, 8.50),
(4, 1, 1, 4, 9.00),
(5, 1, 1, 5, 8.00),
(6, 1, 1, 6, 9.50),
(7, 1, 2, 1, 7.00),
(8, 1, 2, 2, 6.00),
(9, 1, 2, 3, 6.50),
(10, 1, 2, 4, 8.50),
(11, 1, 2, 5, 7.50),
(12, 1, 2, 6, 6.00),
(13, 1, 3, 1, 8.00),
(14, 1, 3, 2, 8.50),
(15, 1, 3, 3, 8.00),
(16, 1, 3, 4, 8.50),
(17, 1, 3, 5, 7.00),
(18, 1, 3, 6, 8.50),
(19, 1, 4, 1, 8.50),
(20, 1, 4, 2, 5.50),
(21, 1, 4, 3, 7.50),
(22, 1, 4, 4, 8.00),
(23, 1, 4, 5, 5.50),
(24, 1, 4, 6, 7.00),
(25, 2, 1, 1, 7.00),
(26, 2, 1, 2, 6.50),
(27, 2, 1, 3, 6.00),
(28, 2, 1, 4, 8.50),
(29, 2, 1, 5, 8.50),
(30, 2, 1, 6, 6.50),
(31, 2, 2, 1, 9.00),
(32, 2, 2, 2, 7.50),
(33, 2, 2, 3, 9.50),
(34, 2, 2, 4, 9.50),
(35, 2, 2, 5, 6.50),
(36, 2, 2, 6, 9.50),
(37, 2, 3, 1, 6.50),
(38, 2, 3, 2, 7.00),
(39, 2, 3, 3, 6.00),
(40, 2, 3, 4, 8.00),
(41, 2, 3, 5, 7.50),
(42, 2, 3, 6, 6.00),
(43, 2, 4, 1, 8.00),
(44, 2, 4, 2, 5.50),
(45, 2, 4, 3, 7.50),
(46, 2, 4, 4, 8.00),
(47, 2, 4, 5, 5.00),
(48, 2, 4, 6, 7.00),
(49, 3, 1, 1, 7.50),
(50, 3, 1, 2, 8.00),
(51, 3, 1, 3, 7.50),
(52, 3, 1, 4, 8.50),
(53, 3, 1, 5, 8.00),
(54, 3, 1, 6, 7.50),
(55, 3, 2, 1, 6.00),
(56, 3, 2, 2, 5.50),
(57, 3, 2, 3, 5.50),
(58, 3, 2, 4, 8.00),
(59, 3, 2, 5, 7.50),
(60, 3, 2, 6, 5.50),
(61, 3, 3, 1, 8.50),
(62, 3, 3, 2, 9.50),
(63, 3, 3, 3, 9.00),
(64, 3, 3, 4, 9.00),
(65, 3, 3, 5, 6.50),
(66, 3, 3, 6, 9.50),
(67, 3, 4, 1, 7.50),
(68, 3, 4, 2, 6.00),
(69, 3, 4, 3, 7.00),
(70, 3, 4, 4, 8.00),
(71, 3, 4, 5, 5.50),
(72, 3, 4, 6, 6.50),
(73, 4, 1, 1, 7.50),
(74, 4, 1, 2, 7.00),
(75, 4, 1, 3, 7.00),
(76, 4, 1, 4, 8.50),
(77, 4, 1, 5, 8.00),
(78, 4, 1, 6, 7.00),
(79, 4, 2, 1, 9.00),
(80, 4, 2, 2, 8.00),
(81, 4, 2, 3, 9.50),
(82, 4, 2, 4, 9.00),
(83, 4, 2, 5, 7.00),
(84, 4, 2, 6, 9.50),
(85, 4, 3, 1, 7.00),
(86, 4, 3, 2, 8.50),
(87, 4, 3, 3, 7.50),
(88, 4, 3, 4, 8.00),
(89, 4, 3, 5, 7.50),
(90, 4, 3, 6, 7.00),
(91, 4, 4, 1, 8.50),
(92, 4, 4, 2, 6.50),
(93, 4, 4, 3, 8.00),
(94, 4, 4, 4, 8.50),
(95, 4, 4, 5, 6.00),
(96, 4, 4, 6, 8.00),
(97, 5, 1, 1, 9.50),
(98, 5, 1, 2, 9.00),
(99, 5, 1, 3, 9.00),
(100, 5, 1, 4, 9.00),
(101, 5, 1, 5, 7.50),
(102, 5, 1, 6, 9.50),
(103, 5, 2, 1, 6.50),
(104, 5, 2, 2, 6.00),
(105, 5, 2, 3, 6.50),
(106, 5, 2, 4, 8.00),
(107, 5, 2, 5, 8.00),
(108, 5, 2, 6, 6.00),
(109, 5, 3, 1, 8.50),
(110, 5, 3, 2, 9.50),
(111, 5, 3, 3, 9.00),
(112, 5, 3, 4, 9.00),
(113, 5, 3, 5, 6.50),
(114, 5, 3, 6, 9.00),
(115, 5, 4, 1, 8.00),
(116, 5, 4, 2, 7.00),
(117, 5, 4, 3, 8.00),
(118, 5, 4, 4, 8.50),
(119, 5, 4, 5, 5.50),
(120, 5, 4, 6, 7.50);

-- --------------------------------------------------------

--
-- Table structure for table `specialities`
--

CREATE TABLE `specialities` (
  `id` int(11) NOT NULL,
  `name` varchar(120) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `specialities`
--

INSERT INTO `specialities` (`id`, `name`, `description`) VALUES
(1, 'Artificial Intelligence', 'Machine learning, deep learning, and intelligent systems.'),
(2, 'Cybersecurity', 'Network protection, cryptography, and threat analysis.'),
(3, 'Data Science', 'Statistical analysis, data mining, and predictive modeling.'),
(4, 'Information Systems and Software Engineering', 'Software architecture, databases, and information systems.');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `student_number` varchar(40) NOT NULL,
  `full_name` varchar(120) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `student_number`, `full_name`, `email`, `created_at`) VALUES
(1, '20261001', 'Amina Benali', 'amina.benali@univ-guelma.dz', '2026-11-27 15:33:59'),
(2, '20261002', 'Yacine Mansouri', 'yacine.mansouri@univ-guelma.dz', '2026-11-27 15:33:59'),
(3, '20261003', 'Sara Boudiaf', 'sara.boudiaf@univ-guelma.dz', '2026-11-27 15:33:59'),
(4, '20261004', 'Riadh Khelifi', 'riadh.khelifi@univ-guelma.dz', '2026-11-27 15:33:59'),
(5, '20261005', 'Meriem Zidane', 'meriem.zidane@univ-guelma.dz', '2026-11-27 15:33:59');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `criteria`
--
ALTER TABLE `criteria`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `evaluations`
--
ALTER TABLE `evaluations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_student_speciality_criterion` (`student_id`,`speciality_id`,`criterion_id`),
  ADD KEY `fk_eval_speciality` (`speciality_id`),
  ADD KEY `fk_eval_criterion` (`criterion_id`);

--
-- Indexes for table `specialities`
--
ALTER TABLE `specialities`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_number` (`student_number`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `criteria`
--
ALTER TABLE `criteria`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `evaluations`
--
ALTER TABLE `evaluations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `specialities`
--
ALTER TABLE `specialities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `evaluations`
--
ALTER TABLE `evaluations`
  ADD CONSTRAINT `fk_eval_criterion` FOREIGN KEY (`criterion_id`) REFERENCES `criteria` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_eval_speciality` FOREIGN KEY (`speciality_id`) REFERENCES `specialities` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_eval_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
