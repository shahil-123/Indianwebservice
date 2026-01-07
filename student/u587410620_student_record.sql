-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jun 27, 2024 at 10:19 AM
-- Server version: 10.11.7-MariaDB-cll-lve
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u587410620_student_record`
--

-- --------------------------------------------------------

--
-- Table structure for table `student`
--

CREATE TABLE `student` (
  `id` int(11) NOT NULL,
  `Name` varchar(255) NOT NULL,
  `Mobile` varchar(255) NOT NULL,
  `Email` varchar(255) NOT NULL,
  `Password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `student`
--

INSERT INTO `student` (`id`, `Name`, `Mobile`, `Email`, `Password`) VALUES
(1, 'Indianwebservice', '548486464544464844', 'test@gmail.com', '123456'),
(2, 'Indianwebservice', '548486464544464844', 'vhfdvhfd@gmail.com', '123456789'),
(6, 'Indianwebservice', '', 'test@gmail.cc', '123456789'),
(7, 'Indianwebservice', '', 'esss@gmail.cc', '123456789'),
(8, '', '', 'fssew@ff.cc', '12345'),
(9, 'Indianwebservice', '', '', '123456789'),
(10, 'Saurabh', '9865329797', 'guptas0011@gmail.com', 'bssnsnnz'),
(11, 'Sahil', '9874563258', 'mukesh@gmail.com', '123456');

-- --------------------------------------------------------

--
-- Table structure for table `uploadfile`
--

CREATE TABLE `uploadfile` (
  `id` int(11) NOT NULL,
  `category` varchar(255) NOT NULL,
  `setnumber` varchar(255) NOT NULL,
  `examdate` varchar(255) NOT NULL,
  `pdf` varchar(255) NOT NULL,
  `link` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `uploadfile`
--

INSERT INTO `uploadfile` (`id`, `category`, `setnumber`, `examdate`, `pdf`, `link`) VALUES
(1, 'ALP', 'ALP01', '2018-08-09', 'alp2.pdf', 'https://youtu.be/RyZwZ-Rghc0?si=g2S9R_8beR0i6HrE'),
(2, 'GroupD', 'GroupD01', '2022-09-01', 'groupd-001.pdf', 'https://youtu.be/OjCJlfE39ug?si=WIj4jQmFI62E-4pM'),
(3, 'GroupD', 'GroupD02', '2022-09-05', 'groupd002.pdf', 'https://youtu.be/aV4F2RLaBmg?si=W1VNEtYA1T6lKPWS');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `student`
--
ALTER TABLE `student`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `uploadfile`
--
ALTER TABLE `uploadfile`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `student`
--
ALTER TABLE `student`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `uploadfile`
--
ALTER TABLE `uploadfile`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
