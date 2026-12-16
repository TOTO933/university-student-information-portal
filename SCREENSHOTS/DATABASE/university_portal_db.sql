-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 16, 2026 at 05:22 AM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `university_portal_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `student_number` varchar(50) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `programme` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `gender` varchar(20) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `phone_number` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `faculty` varchar(150) DEFAULT NULL,
  `year_admitted` smallint(6) DEFAULT NULL,
  `year_of_study` tinyint(4) DEFAULT NULL,
  `role` enum('student','admin') NOT NULL DEFAULT 'student'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `student_number`, `full_name`, `email`, `programme`, `password`, `created_at`, `gender`, `date_of_birth`, `phone_number`, `address`, `faculty`, `year_admitted`, `year_of_study`, `role`) VALUES
(1, 'C026-01-2032/2025', 'Copter Panuwat Kerdthongtavee', 'kaanisabiz@gmail.com', 'Bachelor of Science in Computer Science', '$2y$12$RukNZPt08EaiNZfy.cVFjuFZMejLYf3XhIJ0WGqCHndTBsCpE.kT6', '2026-12-15 07:40:28', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'admin'),
(3, 'C027-01-2056/2025', 'Bank Artit', 'bank@gmail.com', 'Bachelor of Science in Statistics', '$2y$12$U5dNy8SW7PZfsJ0Xft3zAuJgBoceBSOpqU5LstrFcS10FDVT5sN9W', '2026-12-15 07:51:29', 'Male', '2026-12-01', '0768594039', 'Pattaya \r\nPO BOX 36', 'Faculty of Engineering', 2025, 2, 'student'),
(4, 'C027-01-7896/2023', 'Itt Third', 'itt@gmail.com', 'Bachelor of Science in Mathematics', '$2y$12$4kcEEaWrKqZn1AZb7Qhm6u7r9NBremVWUWUD/8aYUTNG7UFJEYkca', '2026-12-15 07:55:38', 'Male', '2006-01-02', '0765432178', 'Koh Kood\r\nPO BOX56', 'Faculty of Science', 2024, 3, 'student'),
(7, '12A', 'Mary Lee', 'marylee@gmail.com', 'Administration', '$2y$12$UrnpXRQnqXiMhYtTGI9RBu7Y1DsIrYEkdnB25/fnCkZUnScREI2MW', '2026-12-16 03:38:43', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_number` (`student_number`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
