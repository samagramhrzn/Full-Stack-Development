-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 11, 2026 at 01:30 AM
-- Server version: 11.8.6-MariaDB-5ubuntu0.1 from Ubuntu
-- PHP Version: 8.5.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `np03cs4a250102`
--

-- --------------------------------------------------------

--
-- Table structure for table `LearningResources`
--

CREATE TABLE `LearningResources` (
  `ResourceID` int(11) NOT NULL,
  `ResourceName` varchar(255) NOT NULL,
  `ResourceURL` varchar(255) NOT NULL,
  `Description` text NOT NULL,
  `CourseID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `LearningResources`
--

INSERT INTO `LearningResources` (`ResourceID`, `ResourceName`, `ResourceURL`, `Description`, `CourseID`) VALUES
(1, 'Codecademy', 'https://www.codecademy.com/', 'Web development tutorials.', 1),
(2, 'W3Schools', 'https://www.w3schools.com/', 'Learn HTML, CSS and JavaScript.', 1),
(3, 'MDN Web Docs', 'https://developer.mozilla.org/', 'Documentation for web development.', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `LearningResources`
--
ALTER TABLE `LearningResources`
  ADD PRIMARY KEY (`ResourceID`),
  ADD KEY `CourseID` (`CourseID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `LearningResources`
--
ALTER TABLE `LearningResources`
  MODIFY `ResourceID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `LearningResources`
--
ALTER TABLE `LearningResources`
  ADD CONSTRAINT `LearningResources_ibfk_1` FOREIGN KEY (`CourseID`) REFERENCES `Courses` (`CourseID`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
