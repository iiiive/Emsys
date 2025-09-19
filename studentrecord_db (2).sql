-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 13, 2025 at 06:18 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `studentrecord_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `studentrecord_tbl`
--

CREATE TABLE `studentrecord_tbl` (
  `studid` int(11) NOT NULL,
  `lastname` varchar(100) NOT NULL,
  `firstname` varchar(100) NOT NULL,
  `prelim` decimal(5,2) NOT NULL,
  `midterm` decimal(5,2) NOT NULL,
  `finals` decimal(5,2) NOT NULL,
  `final_grade` decimal(5,2) GENERATED ALWAYS AS ((`prelim` + `midterm` + `finals`) / 3) STORED,
  `GPA` decimal(5,2) GENERATED ALWAYS AS (case when `final_grade` between 98 and 100 then 1.00 when `final_grade` between 94 and 97 then 1.25 when `final_grade` between 92 and 94 then 1.50 when `final_grade` between 89 and 91 then 1.75 when `final_grade` between 86 and 89 then 2.00 when `final_grade` between 83 and 85 then 2.25 when `final_grade` between 80 and 82 then 2.50 when `final_grade` between 77 and 79 then 2.75 when `final_grade` between 75 and 76 then 3.00 when `final_grade` between 65 and 74 then 5.00 else NULL end) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `studentrecord_tbl`
--

INSERT INTO `studentrecord_tbl` (`studid`, `lastname`, `firstname`, `prelim`, `midterm`, `finals`) VALUES
(0, 'Timbol', 'Laurenz', '99.00', '43.00', '89.00'),
(1, 'Gueco', 'Katleen', '97.00', '92.21', '95.00'),
(2, 'Ople', 'Bea', '92.32', '95.00', '73.00'),
(3, 'Pama', 'Kevin', '90.00', '90.22', '85.00'),
(4, 'Bituin', 'Patrick', '88.25', '89.00', '86.00'),
(5, 'Saglac', 'Renato', '89.00', '92.56', '98.00'),
(6, 'Bondoc', 'Andrew', '76.00', '74.00', '96.00'),
(7, 'Yco', 'Justin', '73.00', '72.00', '90.00'),
(8, 'Decoy2', 'Theworst', '90.00', '97.00', '91.00'),
(10, 'Thebest', 'Letsgo', '85.00', '91.00', '31.00'),
(0, 'Cordera', 'Estha', '100.00', '100.00', '100.00'),
(0, 'Dalisay', 'Charliun Iverson', '66.00', '66.00', '66.00');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
