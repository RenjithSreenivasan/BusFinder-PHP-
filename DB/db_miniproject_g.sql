-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 25, 2026 at 05:03 AM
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
-- Database: `db_miniproject_g`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_admin`
--

CREATE TABLE `tbl_admin` (
  `admin_id` int(11) NOT NULL,
  `admin_name` varchar(100) NOT NULL,
  `admin_email` varchar(100) NOT NULL,
  `admin_contact` varchar(100) NOT NULL,
  `admin_password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_admin`
--

INSERT INTO `tbl_admin` (`admin_id`, `admin_name`, `admin_email`, `admin_contact`, `admin_password`) VALUES
(1, 'George', 'george@gmail.com', '8921281819', 'George@123');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_bus`
--

CREATE TABLE `tbl_bus` (
  `bus_id` int(11) NOT NULL,
  `bus_name` varchar(100) NOT NULL,
  `bus_number` varchar(100) NOT NULL,
  `bus_photo` varchar(500) NOT NULL,
  `busowner_id` int(11) NOT NULL,
  `bustime_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_bus`
--

INSERT INTO `tbl_bus` (`bus_id`, `bus_name`, `bus_number`, `bus_photo`, `busowner_id`, `bustime_id`) VALUES
(1, 'NMS', 'KL44D9475', 'Screenshot 2025-09-20 190017.png', 1, 0),
(2, 'BavaSons', 'KL40L5241', 'Screenshot 2025-09-20 190034.png', 1, 0),
(5, 'SILMA', 'KL40Y5391', 'Screenshot 2025-09-20 190137.png', 2, 0),
(6, 'ST MARY', 'KL40M1026', 'Screenshot 2025-09-20 190154.png', 2, 0),
(7, 'Earvady', 'KL05AM5193', 'perumbavoor-private-bus-stand-perumbavoor-ernakulam-esqeaa119p.avif', 1, 0),
(8, 'Vinayaka', 'KL40BL1237', 'perumbavoor-private-bus-stand-perumbavoor-ernakulam-esqeaa119p.avif', 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_busowner`
--

CREATE TABLE `tbl_busowner` (
  `busowner_id` int(11) NOT NULL,
  `busowner_name` varchar(100) NOT NULL,
  `busowner_photo` varchar(100) NOT NULL,
  `busowner_email` varchar(100) NOT NULL,
  `busowner_contact` varchar(100) NOT NULL,
  `busowner_address` varchar(100) NOT NULL,
  `busowner_password` varchar(100) NOT NULL,
  `busowner_aadhaar` varchar(100) NOT NULL,
  `busowner_status` varchar(100) NOT NULL DEFAULT '0',
  `busowner_gender` varchar(100) NOT NULL,
  `busowner_dob` varchar(100) NOT NULL,
  `place_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_busowner`
--

INSERT INTO `tbl_busowner` (`busowner_id`, `busowner_name`, `busowner_photo`, `busowner_email`, `busowner_contact`, `busowner_address`, `busowner_password`, `busowner_aadhaar`, `busowner_status`, `busowner_gender`, `busowner_dob`, `place_id`) VALUES
(1, 'Renjith sreenivasan', 'IMG-20250410-WA0003.jpg', 'renjirenjith750@gmail.com', '8606217184', 'thandekkad,perumbavoor', 'Renjith@123', '567812349012', '1', 'Male', '2004-12-14', 5),
(2, 'Boby Chemmanur', 'boby-chemmanur.jpeg', 'boby@gmail.com', '7902829246', 'chemmanur,Idukki', 'Boby@123', '123456789012', '1', 'Male', '1962-09-09', 8),
(3, 'Georgekutty', 'images.jpg', 'georgekutty5@gmail.com', '8281869735', 'kottapady p.o kottappady', 'Seban@123', '120035552531', '0', 'Male', '2025-10-05', 9);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_bustime`
--

CREATE TABLE `tbl_bustime` (
  `bustime_id` int(11) NOT NULL,
  `bustime_time` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_bustime`
--

INSERT INTO `tbl_bustime` (`bustime_id`, `bustime_time`) VALUES
(1, '01:00'),
(2, '02:00'),
(3, '03:00'),
(4, '04:00'),
(5, '05:00'),
(6, '06:00'),
(7, '07:00'),
(8, '08:00'),
(9, '09:00'),
(10, '10:00'),
(11, '11:00'),
(12, '12:00'),
(13, '13:00'),
(14, '14:00'),
(15, '15:00'),
(16, '16:00'),
(17, '17:00'),
(18, '18:00'),
(19, '19:00'),
(20, '20:00'),
(21, '21:00'),
(22, '22:00'),
(23, '23:00'),
(24, '12:00'),
(25, '17:30'),
(26, '06:30'),
(27, '05:30'),
(28, '07:30'),
(29, '08:30'),
(30, '09:30'),
(31, '10:30'),
(32, '11:30'),
(33, '12:30'),
(34, '13:30'),
(35, '14:30'),
(36, '15:30'),
(37, '16:30'),
(39, '18:30');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_complaint`
--

CREATE TABLE `tbl_complaint` (
  `complaint_id` int(11) NOT NULL,
  `complaint_title` varchar(100) NOT NULL,
  `complaint_content` varchar(100) NOT NULL,
  `complaint_reply` varchar(100) NOT NULL,
  `busowner_id` int(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_complaint`
--

INSERT INTO `tbl_complaint` (`complaint_id`, `complaint_title`, `complaint_content`, `complaint_reply`, `busowner_id`) VALUES
(1, 'BUS', 'Need More Bus Details', '', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_district`
--

CREATE TABLE `tbl_district` (
  `district_id` int(11) NOT NULL,
  `district_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_district`
--

INSERT INTO `tbl_district` (`district_id`, `district_name`) VALUES
(1, 'Thiruvananthapuram'),
(2, 'Kollam'),
(3, 'Pathanamthitta'),
(4, 'Alappuzha'),
(5, 'Kottayam'),
(6, 'Idukki'),
(7, 'Ernakulam'),
(8, 'Thrissur'),
(9, 'Palakkad'),
(10, 'Malappuram'),
(11, 'Kozhikode'),
(12, 'Wayanad'),
(13, 'Kannur'),
(14, 'Kasaragod');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_drop`
--

CREATE TABLE `tbl_drop` (
  `drop_id` int(11) NOT NULL,
  `bus_id` int(11) NOT NULL,
  `place_id` int(11) NOT NULL,
  `bustime_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_drop`
--

INSERT INTO `tbl_drop` (`drop_id`, `bus_id`, `place_id`, `bustime_id`) VALUES
(1, 1, 11, 13),
(2, 1, 5, 15),
(3, 2, 8, 13),
(4, 2, 9, 14),
(5, 7, 12, 12),
(6, 7, 1, 14),
(10, 6, 13, 7),
(11, 5, 13, 8),
(12, 4, 5, 6),
(13, 4, 5, 18),
(14, 8, 12, 2);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_feedback`
--

CREATE TABLE `tbl_feedback` (
  `feedback_id` int(11) NOT NULL,
  `feedback_content` varchar(100) NOT NULL,
  `busowner_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_feedback`
--

INSERT INTO `tbl_feedback` (`feedback_id`, `feedback_content`, `busowner_id`) VALUES
(1, 'Good website ', 1),
(2, 'good experience', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_pickup`
--

CREATE TABLE `tbl_pickup` (
  `pickup_id` int(11) NOT NULL,
  `bus_id` int(11) NOT NULL,
  `place_id` int(11) NOT NULL,
  `bustime_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_pickup`
--

INSERT INTO `tbl_pickup` (`pickup_id`, `bus_id`, `place_id`, `bustime_id`) VALUES
(1, 1, 5, 12),
(2, 1, 11, 14),
(3, 2, 4, 10),
(4, 2, 8, 13),
(5, 7, 5, 10),
(6, 7, 12, 12),
(7, 4, 6, 5),
(8, 4, 6, 17),
(9, 6, 6, 6),
(10, 5, 6, 7),
(11, 8, 6, 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_place`
--

CREATE TABLE `tbl_place` (
  `place_id` int(11) NOT NULL,
  `place_name` varchar(100) NOT NULL,
  `district_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_place`
--

INSERT INTO `tbl_place` (`place_id`, `place_name`, `district_id`) VALUES
(1, 'Kovalam', 1),
(2, 'Ponmudi', 1),
(3, 'Ashtamudi', 2),
(4, 'Kochi', 7),
(5, 'Perumbavoor', 7),
(6, 'Kottapaddy', 7),
(7, 'Aluva', 7),
(8, 'Kattappana', 6),
(9, 'Munnar', 6),
(10, 'Vagamon', 6),
(11, 'Eranakulam', 7),
(12, 'Muvattupuzha', 7),
(13, 'Kothamangalam', 7);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `tbl_bus`
--
ALTER TABLE `tbl_bus`
  ADD PRIMARY KEY (`bus_id`);

--
-- Indexes for table `tbl_busowner`
--
ALTER TABLE `tbl_busowner`
  ADD PRIMARY KEY (`busowner_id`);

--
-- Indexes for table `tbl_bustime`
--
ALTER TABLE `tbl_bustime`
  ADD PRIMARY KEY (`bustime_id`);

--
-- Indexes for table `tbl_complaint`
--
ALTER TABLE `tbl_complaint`
  ADD PRIMARY KEY (`complaint_id`);

--
-- Indexes for table `tbl_district`
--
ALTER TABLE `tbl_district`
  ADD PRIMARY KEY (`district_id`);

--
-- Indexes for table `tbl_drop`
--
ALTER TABLE `tbl_drop`
  ADD PRIMARY KEY (`drop_id`);

--
-- Indexes for table `tbl_feedback`
--
ALTER TABLE `tbl_feedback`
  ADD PRIMARY KEY (`feedback_id`);

--
-- Indexes for table `tbl_pickup`
--
ALTER TABLE `tbl_pickup`
  ADD PRIMARY KEY (`pickup_id`);

--
-- Indexes for table `tbl_place`
--
ALTER TABLE `tbl_place`
  ADD PRIMARY KEY (`place_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_bus`
--
ALTER TABLE `tbl_bus`
  MODIFY `bus_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tbl_busowner`
--
ALTER TABLE `tbl_busowner`
  MODIFY `busowner_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_bustime`
--
ALTER TABLE `tbl_bustime`
  MODIFY `bustime_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `tbl_complaint`
--
ALTER TABLE `tbl_complaint`
  MODIFY `complaint_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_district`
--
ALTER TABLE `tbl_district`
  MODIFY `district_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `tbl_drop`
--
ALTER TABLE `tbl_drop`
  MODIFY `drop_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `tbl_feedback`
--
ALTER TABLE `tbl_feedback`
  MODIFY `feedback_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_pickup`
--
ALTER TABLE `tbl_pickup`
  MODIFY `pickup_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `tbl_place`
--
ALTER TABLE `tbl_place`
  MODIFY `place_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
