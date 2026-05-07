-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Host: sql107.infinityfree.com
-- Generation Time: Feb 03, 2026 at 03:28 AM
-- Server version: 11.4.9-MariaDB
-- PHP Version: 7.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `if0_40969297_hms`
--

-- --------------------------------------------------------

--
-- Table structure for table `Admissions`
--

CREATE TABLE `Admissions` (
  `admission_id` int(11) NOT NULL,
  `patient_id` int(11) DEFAULT NULL,
  `room_id` int(11) DEFAULT NULL,
  `admission_date` datetime DEFAULT current_timestamp(),
  `discharge_date` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `Ambulances`
--

CREATE TABLE `Ambulances` (
  `amb_id` int(11) NOT NULL,
  `vehicle_number` varchar(20) DEFAULT NULL,
  `driver_name` varchar(100) DEFAULT NULL,
  `driver_phone` varchar(20) DEFAULT NULL,
  `type` enum('Basic','ICU Support','Cardiac') DEFAULT 'Basic',
  `status` enum('Available','On Call','Maintenance') DEFAULT 'Available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Ambulances`
--

INSERT INTO `Ambulances` (`amb_id`, `vehicle_number`, `driver_name`, `driver_phone`, `type`, `status`) VALUES
(1, 'AMB-001', 'Robert Smith', '555-0101', 'Basic', 'Available'),
(2, 'AMB-002', 'Maria Garcia', '555-0102', 'ICU Support', 'Available'),
(3, 'AMB-003', 'James Wilson', '555-0103', 'Cardiac', 'Available');

-- --------------------------------------------------------

--
-- Table structure for table `Ambulance_requests`
--

CREATE TABLE `Ambulance_requests` (
  `request_id` int(11) NOT NULL,
  `patient_id` int(11) DEFAULT NULL,
  `pickup_location` text DEFAULT NULL,
  `request_time` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('Pending','Dispatched','Completed','Cancelled') DEFAULT 'Pending',
  `amb_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `Appointments`
--

CREATE TABLE `Appointments` (
  `app_id` int(11) NOT NULL,
  `patient_id` int(11) DEFAULT NULL,
  `doctor_id` int(11) DEFAULT NULL,
  `app_date` date DEFAULT NULL,
  `app_time` time DEFAULT NULL,
  `status` enum('Pending','Confirmed','Completed','Cancelled') DEFAULT 'Pending',
  `fee` decimal(10,2) DEFAULT 50.00,
  `reschedule_status` enum('None','Pending','Approved') DEFAULT 'None',
  `requested_time` time DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Appointments`
--

INSERT INTO `Appointments` (`app_id`, `patient_id`, `doctor_id`, `app_date`, `app_time`, `status`, `fee`, `reschedule_status`, `requested_time`) VALUES
(13, 4, 10, '2026-01-23', '12:30:00', 'Pending', '50.00', 'Approved', NULL),
(19, 32, 12, '2026-01-24', '11:15:00', 'Pending', '50.00', 'Approved', NULL),
(21, 32, 10, '2026-01-23', '12:45:00', 'Pending', '50.00', 'None', NULL),
(23, 32, 12, '2026-01-24', '00:00:00', 'Pending', '50.00', 'Approved', NULL),
(24, 8, 10, '2026-01-25', '09:00:00', 'Pending', '50.00', 'None', NULL),
(25, 32, 12, '2026-01-24', '12:45:00', 'Pending', '50.00', 'None', NULL),
(26, 35, 31, '2026-01-28', '09:00:00', 'Pending', '50.00', 'None', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `Beds`
--

CREATE TABLE `Beds` (
  `bed_id` int(11) NOT NULL,
  `room_id` int(11) DEFAULT NULL,
  `bed_number` varchar(10) DEFAULT NULL,
  `is_occupied` tinyint(1) DEFAULT 0,
  `current_patient_id` int(11) DEFAULT NULL,
  `check_in_date` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Beds`
--

INSERT INTO `Beds` (`bed_id`, `room_id`, `bed_number`, `is_occupied`, `current_patient_id`, `check_in_date`) VALUES
(1, 1, '101-A', 1, 6, '2026-01-23 07:47:42'),
(2, 1, '101-B', 1, 8, '2026-01-23 08:01:13'),
(4, 5, '102-A', 0, NULL, NULL),
(5, 5, '102-B', 0, NULL, NULL),
(6, 1, '101-C', 0, NULL, NULL),
(7, 1, '101-D', 0, NULL, NULL),
(8, 1, '101-E', 0, NULL, NULL),
(9, 1, '101-F', 0, NULL, NULL),
(10, 1, '101-G', 0, NULL, NULL),
(11, 1, '101-H', 0, NULL, NULL),
(12, 1, '101-I', 0, NULL, NULL),
(13, 1, '101-J', 0, NULL, NULL),
(14, 1, '101-K', 0, NULL, NULL),
(15, 1, '101-L', 0, NULL, NULL),
(16, 1, '101-M', 0, NULL, NULL),
(17, 1, '101-N', 0, NULL, NULL),
(18, 1, '101-O', 0, NULL, NULL),
(19, 1, '101-P', 0, NULL, NULL),
(20, 1, '101-Q', 0, NULL, NULL),
(21, 1, '101-R', 0, NULL, NULL),
(22, 1, '101-S', 0, NULL, NULL),
(23, 1, '101-T', 0, NULL, NULL),
(24, 1, '101-U', 0, NULL, NULL),
(25, 1, '101-V', 0, NULL, NULL),
(26, 1, '101-W', 0, NULL, NULL),
(27, 1, '101-X', 0, NULL, NULL),
(28, 1, '101-Y', 0, NULL, NULL),
(29, 1, '101-Z', 0, NULL, NULL),
(30, 1, '101-AA', 0, NULL, NULL),
(31, 1, '101-AB', 0, NULL, NULL),
(32, 1, '101-AC', 0, NULL, NULL),
(33, 1, '101-AD', 0, NULL, NULL),
(34, 1, '101-AE', 0, NULL, NULL),
(35, 1, '101-AF', 0, NULL, NULL),
(36, 1, '101-AG', 0, NULL, NULL),
(37, 1, '101-AH', 0, NULL, NULL),
(38, 1, '101-AI', 0, NULL, NULL),
(39, 1, '101-AJ', 0, NULL, NULL),
(40, 1, '101-AK', 0, NULL, NULL),
(41, 1, '101-AL', 0, NULL, NULL),
(42, 1, '101-AM', 0, NULL, NULL),
(43, 1, '101-AN', 0, NULL, NULL),
(44, 1, '101-AO', 0, NULL, NULL),
(45, 1, '101-AP', 0, NULL, NULL),
(46, 1, '101-AQ', 0, NULL, NULL),
(47, 1, '101-AR', 0, NULL, NULL),
(48, 1, '101-AS', 0, NULL, NULL),
(49, 1, '101-AT', 0, NULL, NULL),
(50, 1, '101-AU', 0, NULL, NULL),
(51, 1, '101-AV', 0, NULL, NULL),
(52, 1, '101-AW', 0, NULL, NULL),
(53, 1, '101-AX', 0, NULL, NULL),
(54, 1, '101-AY', 0, NULL, NULL),
(56, 5, '102-C', 0, NULL, NULL),
(57, 5, '102-D', 0, NULL, NULL),
(58, 5, '102-E', 0, NULL, NULL),
(59, 5, '102-F', 0, NULL, NULL),
(60, 5, '102-G', 0, NULL, NULL),
(61, 5, '102-H', 0, NULL, NULL),
(62, 5, '102-I', 0, NULL, NULL),
(63, 5, '102-J', 0, NULL, NULL),
(64, 5, '102-K', 0, NULL, NULL),
(65, 5, '102-L', 0, NULL, NULL),
(66, 5, '102-M', 0, NULL, NULL),
(67, 5, '102-N', 0, NULL, NULL),
(68, 5, '102-O', 0, NULL, NULL),
(69, 5, '102-P', 0, NULL, NULL),
(70, 5, '102-Q', 0, NULL, NULL),
(71, 5, '102-R', 0, NULL, NULL),
(72, 5, '102-S', 0, NULL, NULL),
(73, 5, '102-T', 0, NULL, NULL),
(74, 5, '102-U', 0, NULL, NULL),
(75, 5, '102-V', 0, NULL, NULL),
(76, 5, '102-W', 0, NULL, NULL),
(77, 5, '102-X', 0, NULL, NULL),
(78, 5, '102-Y', 0, NULL, NULL),
(79, 5, '102-Z', 0, NULL, NULL),
(80, 5, '102-AA', 0, NULL, NULL),
(81, 5, '102-AB', 0, NULL, NULL),
(82, 5, '102-AC', 0, NULL, NULL),
(83, 5, '102-AD', 0, NULL, NULL),
(84, 5, '102-AE', 0, NULL, NULL),
(85, 5, '102-AF', 0, NULL, NULL),
(86, 5, '102-AG', 0, NULL, NULL),
(87, 5, '102-AH', 0, NULL, NULL),
(88, 5, '102-AI', 0, NULL, NULL),
(89, 5, '102-AJ', 0, NULL, NULL),
(90, 5, '102-AK', 0, NULL, NULL),
(91, 5, '102-AL', 0, NULL, NULL),
(93, 5, '102-AM', 0, NULL, NULL),
(94, 5, '102-AN', 0, NULL, NULL),
(105, 5, '102-AO', 0, NULL, NULL),
(106, 5, '102-AP', 0, NULL, NULL),
(107, 5, '102-AQ', 0, NULL, NULL),
(108, 5, '102-AR', 0, NULL, NULL),
(109, 5, '102-AS', 0, NULL, NULL),
(110, 5, '102-AT', 0, NULL, NULL),
(111, 5, '102-AU', 0, NULL, NULL),
(112, 5, '102-AV', 0, NULL, NULL),
(113, 5, '102-AW', 0, NULL, NULL),
(114, 5, '102-AX', 0, NULL, NULL),
(115, 5, '102-AY', 0, NULL, NULL),
(116, 5, '102-AZ', 0, NULL, NULL),
(117, 6, '103-A', 0, NULL, NULL),
(118, 6, '103-B', 0, NULL, NULL),
(119, 6, '103-C', 0, NULL, NULL),
(120, 6, '103-D', 0, NULL, NULL),
(121, 7, '104-A', 0, NULL, NULL),
(122, 7, '104-B', 0, NULL, NULL),
(123, 7, '104-C', 0, NULL, NULL),
(124, 7, '104-D', 0, NULL, NULL),
(125, 8, '105-A', 0, NULL, NULL),
(126, 8, '105-B', 0, NULL, NULL),
(127, 8, '105-C', 0, NULL, NULL),
(128, 8, '105-D', 0, NULL, NULL),
(129, 9, '106-A', 0, NULL, NULL),
(130, 9, '106-B', 0, NULL, NULL),
(131, 9, '106-C', 0, NULL, NULL),
(132, 9, '106-D', 0, NULL, NULL),
(135, 11, '107 {Pvt}', 0, NULL, NULL),
(136, 12, '108 {Pvt}', 0, NULL, NULL),
(137, 13, '109 {Pvt}', 0, NULL, NULL),
(138, 14, '110 {Pvt}', 0, NULL, NULL),
(139, 15, '201-A', 0, NULL, NULL),
(140, 15, '201-B', 0, NULL, NULL),
(141, 15, '201-C', 0, NULL, NULL),
(142, 15, '201-D', 0, NULL, NULL),
(143, 15, '201-E', 0, NULL, NULL),
(144, 15, '201-F', 0, NULL, NULL),
(145, 15, '201-G', 0, NULL, NULL),
(146, 15, '201-H', 0, NULL, NULL),
(147, 15, '201-I', 0, NULL, NULL),
(148, 15, '201-J', 0, NULL, NULL),
(149, 15, '201-K', 0, NULL, NULL),
(150, 15, '201-L', 0, NULL, NULL),
(151, 15, '201-M', 0, NULL, NULL),
(152, 15, '201-N', 0, NULL, NULL),
(153, 15, '201-O', 0, NULL, NULL),
(154, 15, '201-P', 0, NULL, NULL),
(155, 15, '201-Q', 0, NULL, NULL),
(156, 15, '201-R', 0, NULL, NULL),
(157, 15, '201-S', 0, NULL, NULL),
(158, 15, '201-T', 0, NULL, NULL),
(159, 15, '201-U', 0, NULL, NULL),
(161, 15, '201-V', 0, NULL, NULL),
(162, 15, '201-W', 0, NULL, NULL),
(163, 15, '201-X', 0, NULL, NULL),
(164, 15, '201-Y', 0, NULL, NULL),
(165, 15, '201-Z', 0, NULL, NULL),
(166, 15, '201-AA', 0, NULL, NULL),
(167, 15, '201-AB', 0, NULL, NULL),
(168, 15, '201-AC', 0, NULL, NULL),
(169, 15, '201-AD', 0, NULL, NULL),
(170, 15, '201-AE', 0, NULL, NULL),
(171, 15, '201-AF', 0, NULL, NULL),
(172, 15, '201-AG', 0, NULL, NULL),
(173, 15, '201-AH', 0, NULL, NULL),
(174, 15, '201-AI', 0, NULL, NULL),
(175, 15, '201-AJ', 0, NULL, NULL),
(176, 15, '201-AK', 0, NULL, NULL),
(177, 15, '201-AL', 0, NULL, NULL),
(178, 15, '201-AM', 0, NULL, NULL),
(179, 15, '201-AN', 0, NULL, NULL),
(180, 15, '201-AO', 0, NULL, NULL),
(181, 15, '201-AP', 0, NULL, NULL),
(182, 15, '201-AQ', 0, NULL, NULL),
(183, 15, '201-AR', 0, NULL, NULL),
(184, 15, '201-AS', 0, NULL, NULL),
(185, 15, '201-AT', 0, NULL, NULL),
(186, 15, '201-AU', 0, NULL, NULL),
(187, 15, '201-AV', 0, NULL, NULL),
(188, 15, '201-AW', 0, NULL, NULL),
(189, 15, '201-AX', 0, NULL, NULL),
(190, 15, '201-AY', 0, NULL, NULL),
(191, 15, '201-AZ', 0, NULL, NULL),
(192, 16, '202-A', 0, NULL, NULL),
(193, 16, '202-B', 0, NULL, NULL),
(194, 16, '202-C', 0, NULL, NULL),
(195, 16, '202-D', 0, NULL, NULL),
(196, 16, '202-E', 0, NULL, NULL),
(197, 16, '202-F', 0, NULL, NULL),
(198, 16, '202-G', 0, NULL, NULL),
(199, 16, '202-H', 0, NULL, NULL),
(200, 16, '202-I', 0, NULL, NULL),
(201, 16, '202-J', 0, NULL, NULL),
(202, 16, '202-K', 0, NULL, NULL),
(203, 16, '202-L', 0, NULL, NULL),
(204, 16, '202-M', 0, NULL, NULL),
(205, 16, '202-N', 0, NULL, NULL),
(206, 16, '202-O', 0, NULL, NULL),
(207, 16, '202-P', 0, NULL, NULL),
(208, 16, '202-Q', 0, NULL, NULL),
(209, 16, '202-R', 0, NULL, NULL),
(210, 16, '202-S', 0, NULL, NULL),
(211, 16, '202-T', 0, NULL, NULL),
(212, 16, '202-U', 0, NULL, NULL),
(213, 16, '202-V', 0, NULL, NULL),
(214, 16, '202-W', 0, NULL, NULL),
(215, 16, '202-X', 0, NULL, NULL),
(216, 16, '202-Y', 0, NULL, NULL),
(217, 16, '202-Z', 0, NULL, NULL),
(218, 16, '202-AA', 0, NULL, NULL),
(219, 16, '202-AB', 0, NULL, NULL),
(220, 16, '202-AC', 0, NULL, NULL),
(221, 16, '202-AD', 0, NULL, NULL),
(222, 16, '202-AE', 0, NULL, NULL),
(223, 16, '202-AF', 0, NULL, NULL),
(224, 16, '202-AG', 0, NULL, NULL),
(225, 16, '202-AH', 0, NULL, NULL),
(226, 16, '202-AI', 0, NULL, NULL),
(227, 16, '202-AJ', 0, NULL, NULL),
(228, 16, '202-AK', 0, NULL, NULL),
(229, 16, '202-AL', 0, NULL, NULL),
(230, 16, '202-AM', 0, NULL, NULL),
(231, 16, '202-AN', 0, NULL, NULL),
(232, 16, '202-AO', 0, NULL, NULL),
(233, 16, '202-AP', 0, NULL, NULL),
(234, 16, '202-AQ', 0, NULL, NULL),
(235, 16, '202-AR', 0, NULL, NULL),
(236, 16, '202-AS', 0, NULL, NULL),
(237, 16, '202-AT', 0, NULL, NULL),
(238, 16, '202-AU', 0, NULL, NULL),
(239, 16, '202-AV', 0, NULL, NULL),
(240, 16, '202-AW', 0, NULL, NULL),
(241, 16, '202-AX', 0, NULL, NULL),
(242, 16, '202-AY', 0, NULL, NULL),
(243, 16, '202-AZ', 0, NULL, NULL),
(244, 17, '203-A', 0, NULL, NULL),
(245, 17, '203-B', 0, NULL, NULL),
(246, 17, '203-C', 0, NULL, NULL),
(247, 17, '203-D', 0, NULL, NULL),
(248, 18, '204-A', 0, NULL, NULL),
(249, 18, '204-B', 0, NULL, NULL),
(250, 18, '204-C', 0, NULL, NULL),
(251, 18, '204-D', 0, NULL, NULL),
(252, 19, '205-A', 0, NULL, NULL),
(253, 19, '205-B', 0, NULL, NULL),
(254, 19, '205-C', 0, NULL, NULL),
(255, 19, '205-D', 0, NULL, NULL),
(256, 20, '206-A', 0, NULL, NULL),
(257, 20, '206-B', 0, NULL, NULL),
(258, 20, '206-C', 0, NULL, NULL),
(259, 20, '206-D', 0, NULL, NULL),
(260, 21, '207 {Pvt}', 0, NULL, NULL),
(261, 22, '208 {Pvt}', 0, NULL, NULL),
(262, 23, '209 {Pvt}', 0, NULL, NULL),
(263, 24, '210 {Pvt}', 0, NULL, NULL),
(264, 3, '301-A', 0, NULL, NULL),
(265, 3, '301-B', 0, NULL, NULL),
(266, 3, '301-C', 0, NULL, NULL),
(267, 3, '301-D', 0, NULL, NULL),
(268, 25, '302-A', 0, NULL, NULL),
(269, 25, '302-B', 0, NULL, NULL),
(270, 25, '302-C', 0, NULL, NULL),
(271, 25, '302-D', 0, NULL, NULL),
(272, 26, '303-A', 0, NULL, NULL),
(273, 26, '303-B', 0, NULL, NULL),
(274, 27, '304-A', 0, NULL, NULL),
(275, 27, '304-B', 0, NULL, NULL),
(276, 28, '305-A', 0, NULL, NULL),
(277, 28, '305-B', 0, NULL, NULL),
(278, 29, '306-A', 0, NULL, NULL),
(279, 29, '306-B', 0, NULL, NULL),
(280, 30, '307 {Pvt}', 0, NULL, NULL),
(281, 31, '308 {Pvt}', 0, NULL, NULL),
(282, 32, '309 {Pvt}', 0, NULL, NULL),
(283, 33, '310 {Pvt}', 0, NULL, NULL),
(284, 34, '401-A', 0, NULL, NULL),
(285, 34, '401-B', 0, NULL, NULL),
(286, 34, '401-C', 0, NULL, NULL),
(287, 34, '401-D', 0, NULL, NULL),
(288, 35, '402-A', 0, NULL, NULL),
(289, 35, '402-B', 0, NULL, NULL),
(290, 35, '402-C', 0, NULL, NULL),
(291, 35, '402-D', 0, NULL, NULL),
(292, 36, '403-A', 0, NULL, NULL),
(293, 36, '403-B', 0, NULL, NULL),
(294, 37, '404-A', 0, NULL, NULL),
(295, 37, '404-B', 0, NULL, NULL),
(296, 38, '405-A', 0, NULL, NULL),
(297, 38, '405-B', 0, NULL, NULL),
(298, 39, '406-A', 0, NULL, NULL),
(299, 39, '406-B', 0, NULL, NULL),
(300, 43, '410 {Pvt}', 0, NULL, NULL),
(301, 42, '409 {Pvt}', 0, NULL, NULL),
(302, 41, '408 {Pvt}', 0, NULL, NULL),
(303, 40, '407 {Pvt}', 0, NULL, NULL),
(304, 44, '103-A', 1, 18, '2026-01-23 11:27:23'),
(305, 45, 'B-2', 1, 18, '2026-01-23 13:43:58'),
(306, 46, '805A', 1, 32, '2026-01-23 20:27:20');

-- --------------------------------------------------------

--
-- Table structure for table `Departments`
--

CREATE TABLE `Departments` (
  `dept_id` int(11) NOT NULL,
  `dept_name` varchar(100) NOT NULL,
  `floor_no` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `Doctors`
--

CREATE TABLE `Doctors` (
  `doctor_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `dept_id` int(11) DEFAULT NULL,
  `specialization` varchar(100) DEFAULT NULL,
  `consultation_fee` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Doctors`
--

INSERT INTO `Doctors` (`doctor_id`, `user_id`, `dept_id`, `specialization`, `consultation_fee`) VALUES
(1, 2, NULL, 'Cardiology', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `Invoices`
--

CREATE TABLE `Invoices` (
  `invoice_id` int(11) NOT NULL,
  `patient_id` int(11) DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `tax` decimal(10,2) DEFAULT NULL,
  `discount` decimal(10,2) DEFAULT NULL,
  `final_amount` decimal(10,2) DEFAULT NULL,
  `payment_status` enum('Paid','Unpaid','Pending') DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `discount_amount` decimal(10,2) DEFAULT 0.00,
  `tax_amount` decimal(10,2) DEFAULT 0.00,
  `room_charges` decimal(10,2) DEFAULT 0.00,
  `final_total` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `Invoice_items`
--

CREATE TABLE `Invoice_items` (
  `item_id` int(11) NOT NULL,
  `invoice_id` int(11) DEFAULT NULL,
  `item_description` varchar(255) DEFAULT NULL,
  `item_cost` decimal(10,2) DEFAULT NULL,
  `quantity` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `Lab_bookings`
--

CREATE TABLE `Lab_bookings` (
  `lab_id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `test_id` int(11) NOT NULL,
  `booking_date` date NOT NULL,
  `app_time` time NOT NULL,
  `total_fee` decimal(10,2) DEFAULT 0.00,
  `status` enum('Pending','Done') DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Lab_bookings`
--

INSERT INTO `Lab_bookings` (`lab_id`, `patient_id`, `test_id`, `booking_date`, `app_time`, `total_fee`, `status`) VALUES
(1, 1, 1, '2026-01-20', '10:00:00', '0.00', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `Lab_reports`
--

CREATE TABLE `Lab_reports` (
  `report_id` int(11) NOT NULL,
  `patient_id` int(11) DEFAULT NULL,
  `test_name` varchar(100) DEFAULT NULL,
  `result_summary` text DEFAULT NULL,
  `report_file_path` varchar(255) DEFAULT NULL,
  `test_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `Lab_tests_catalog`
--

CREATE TABLE `Lab_tests_catalog` (
  `test_catalog_id` int(11) NOT NULL,
  `test_name` varchar(100) NOT NULL,
  `test_description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Lab_tests_catalog`
--

INSERT INTO `Lab_tests_catalog` (`test_catalog_id`, `test_name`, `test_description`, `price`) VALUES
(1, 'Blood Test', 'Full blood count and glucose level.', '30.00'),
(2, 'X-Ray Chest', 'Standard chest imaging.', '80.00'),
(3, 'MRI Scan', 'Full body magnetic resonance imaging.', '450.00');

-- --------------------------------------------------------

--
-- Table structure for table `Medical_records`
--

CREATE TABLE `Medical_records` (
  `record_id` int(11) NOT NULL,
  `patient_id` int(11) DEFAULT NULL,
  `doctor_id` int(11) DEFAULT NULL,
  `diagnosis` text DEFAULT NULL,
  `prescription` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `Medicines`
--

CREATE TABLE `Medicines` (
  `medicine_id` int(11) NOT NULL,
  `medicine_name` varchar(100) NOT NULL,
  `category` varchar(50) DEFAULT NULL,
  `price_per_unit` decimal(10,2) DEFAULT NULL,
  `stock_quantity` int(11) DEFAULT 0,
  `expiry_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Medicines`
--

INSERT INTO `Medicines` (`medicine_id`, `medicine_name`, `category`, `price_per_unit`, `stock_quantity`, `expiry_date`) VALUES
(1, 'Paracetamol', NULL, '5.00', 200, NULL),
(2, 'Amoxicillin', NULL, '15.00', 50, NULL),
(3, 'Insulin', NULL, '60.00', 30, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `Nurses`
--

CREATE TABLE `Nurses` (
  `nurse_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `dept_id` int(11) DEFAULT NULL,
  `shift_type` enum('Morning','Evening','Night') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Nurses`
--

INSERT INTO `Nurses` (`nurse_id`, `user_id`, `dept_id`, `shift_type`) VALUES
(1, 3, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `Nurse_assignments`
--

CREATE TABLE `Nurse_assignments` (
  `assignment_id` int(11) NOT NULL,
  `nurse_id` int(11) DEFAULT NULL,
  `admission_id` int(11) DEFAULT NULL,
  `assignment_date` date DEFAULT NULL,
  `task_description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `Patients`
--

CREATE TABLE `Patients` (
  `patient_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `full_name` varchar(100) NOT NULL,
  `dob` date NOT NULL,
  `gender` enum('Male','Female','Other') DEFAULT NULL,
  `blood_group` varchar(5) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `emergency_contact` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `weight` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Patients`
--

INSERT INTO `Patients` (`patient_id`, `user_id`, `full_name`, `dob`, `gender`, `blood_group`, `address`, `phone`, `emergency_contact`, `created_at`, `weight`) VALUES
(1, 4, 'John Doe', '1990-05-15', NULL, NULL, NULL, NULL, NULL, '2026-01-19 17:52:35', NULL),
(2, 6, 'zesan', '2002-08-11', 'Male', NULL, 'dhaka', '01234567', NULL, '2026-01-19 19:19:50', NULL),
(3, 8, 'shafi sharar', '1999-01-23', 'Male', NULL, 'Dhaka, Bangladesh ', '+8801575545387', NULL, '2026-01-22 18:38:25', NULL),
(4, 16, 'Jisan', '2001-10-13', 'Male', NULL, 'Dhaka', '0184444444', NULL, '2026-01-23 11:34:32', NULL),
(5, 17, 'Jisan', '2026-01-13', 'Male', NULL, 'Dhaka', '0184444444', NULL, '2026-01-23 11:35:26', NULL),
(6, 18, 'Aliful Islam', '1990-01-02', 'Male', NULL, 'Aftabnagar, Dhaka', '+8801116830023', NULL, '2026-01-23 15:57:10', NULL),
(7, 32, 'prova hossain', '2004-08-19', 'Female', NULL, 'House:164, Block: B', '+8801784083010', NULL, '2026-01-23 19:37:47', NULL),
(8, 35, 'Abdullah Hasan', '2000-06-13', 'Male', NULL, 'dhaka', '12345667', NULL, '2026-01-24 04:16:59', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `Prescriptions`
--

CREATE TABLE `Prescriptions` (
  `prescription_id` int(11) NOT NULL,
  `app_id` int(11) DEFAULT NULL,
  `patient_id` int(11) DEFAULT NULL,
  `doctor_id` int(11) DEFAULT NULL,
  `prescription_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `notes` text DEFAULT NULL,
  `diagnosis` text DEFAULT NULL,
  `medications` text DEFAULT NULL,
  `advice` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `Prescription_items`
--

CREATE TABLE `Prescription_items` (
  `item_id` int(11) NOT NULL,
  `prescription_id` int(11) DEFAULT NULL,
  `medicine_id` int(11) DEFAULT NULL,
  `dosage` varchar(50) DEFAULT NULL,
  `duration` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `Rooms`
--

CREATE TABLE `Rooms` (
  `room_id` int(11) NOT NULL,
  `room_number` varchar(10) DEFAULT NULL,
  `room_type` enum('General','Private','ICU') DEFAULT NULL,
  `price_per_day` decimal(10,2) DEFAULT NULL,
  `status` enum('Available','Occupied') DEFAULT 'Available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Rooms`
--

INSERT INTO `Rooms` (`room_id`, `room_number`, `room_type`, `price_per_day`, `status`) VALUES
(1, '101', 'General', '100.00', 'Available'),
(3, '301', 'ICU', '500.00', 'Available'),
(5, '102', 'General', '100.00', 'Available'),
(6, '103', '', '200.00', 'Available'),
(7, '104', '', '200.00', 'Available'),
(8, '105', '', '200.00', 'Available'),
(9, '106', '', '200.00', 'Available'),
(11, '107', 'Private', '250.00', 'Available'),
(12, '108', 'Private', '250.00', 'Available'),
(13, '109', 'Private', '250.00', 'Available'),
(14, '110', 'Private', '250.00', 'Available'),
(15, '201', 'General', '100.00', 'Available'),
(16, '202', 'General', '100.00', 'Available'),
(17, '203', '', '150.00', 'Available'),
(18, '204', '', '150.00', 'Available'),
(19, '205', '', '150.00', 'Available'),
(20, '206', '', '150.00', 'Available'),
(21, '207', 'Private', '250.00', 'Available'),
(22, '208', 'Private', '250.00', 'Available'),
(23, '209', 'Private', '250.00', 'Available'),
(24, '210', 'Private', '250.00', 'Available'),
(25, '302', 'ICU', '500.00', 'Available'),
(26, '303', 'ICU', '500.00', 'Available'),
(27, '304', 'ICU', '500.00', 'Available'),
(28, '305', 'ICU', '500.00', 'Available'),
(29, '306', 'ICU', '500.00', 'Available'),
(30, '307', 'Private', '250.00', 'Available'),
(31, '308', 'Private', '250.00', 'Available'),
(32, '309', 'Private', '250.00', 'Available'),
(33, '310', 'Private', '250.00', 'Available'),
(34, '401', 'ICU', '500.00', 'Available'),
(35, '402', 'ICU', '500.00', 'Available'),
(36, '403', 'ICU', '500.00', 'Available'),
(37, '404', 'ICU', '500.00', 'Available'),
(38, '405', 'ICU', '500.00', 'Available'),
(39, '406', 'ICU', '500.00', 'Available'),
(40, '407', 'Private', '250.00', 'Available'),
(41, '408', 'Private', '250.00', 'Available'),
(42, '409', 'Private', '250.00', 'Available'),
(43, '410', 'Private', '250.00', 'Available'),
(44, '103', '', '40.00', 'Available'),
(45, '303-D', '', '75.00', 'Available'),
(46, '805', 'Private', '400.00', 'Available');

-- --------------------------------------------------------

--
-- Table structure for table `Staff`
--

CREATE TABLE `Staff` (
  `staff_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `job_title` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `Users`
--

CREATE TABLE `Users` (
  `user_id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','doctor','nurse','staff','patient') NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `full_name` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `shift_start` time DEFAULT '09:00:00',
  `shift_end` time DEFAULT '17:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Users`
--

INSERT INTO `Users` (`user_id`, `email`, `password`, `role`, `is_active`, `full_name`, `phone`, `shift_start`, `shift_end`) VALUES
(2, 'doctor1@hms.com', 'doctor123', 'doctor', 1, 'Doctor', '27271718', '09:00:00', '17:00:00'),
(3, 'nurse1@hms.com', 'nurse123', 'nurse', 1, NULL, NULL, '09:00:00', '17:00:00'),
(4, 'patient1@hms.com', 'patient123', 'patient', 1, 'zesan', '', '09:00:00', '17:00:00'),
(6, 'zesan@hms.com', 'zesan123', 'patient', 1, 'zesan', '01234567', '09:00:00', '17:00:00'),
(7, 'admin@hms.com', 'admin123', 'admin', 1, 'System Admin', NULL, '09:00:00', '17:00:00'),
(8, 'shafisharar48@gmail.com', 'ss123456', 'patient', 1, 'shafi sharar', '+8801575545387', '09:00:00', '17:00:00'),
(10, 'arif.doctor@hms.com', 'arif123', 'doctor', 1, 'Dr Arif Khan', '01145098762', '09:00:00', '17:00:00'),
(12, 'saiful.doctor@hms.com', 'saiful123', 'doctor', 1, 'Dr Saiful Islam', '01179250912', '09:00:00', '17:00:00'),
(13, 'nazrul.doctor@hms.com', 'nazrul123', 'doctor', 1, 'Dr Nazrul Islam ', '01193610370', '09:00:00', '17:00:00'),
(16, 'j@j.com', 'J123', 'patient', 1, 'Jisan', '0184444444', '09:00:00', '17:00:00'),
(17, 'jisan@j.com', 'jisan123', 'patient', 1, 'Jisan', '0184444444', '09:00:00', '17:00:00'),
(18, 'alif@xyz.com', 'alif123', 'patient', 1, 'Aliful Islam', '+8801116830023', '09:00:00', '17:00:00'),
(19, 'naima.doctor@hms.com', 'naima123', 'doctor', 1, 'Dr Naima Akter', '01168032789', '09:00:00', '17:00:00'),
(20, 'nahida.doctor@hms.com', 'nahida1234', 'doctor', 1, 'Dr Nahida Hasan', '01148098123', '09:00:00', '17:00:00'),
(21, 'jara.nurse@hms.com', 'jara1234', 'nurse', 1, 'Jara Begum', '01100790234', '09:00:00', '17:00:00'),
(22, 'sara.nurse@hms.com', 'sara123', 'nurse', 1, 'Sara Aktar', '01179035670', '09:00:00', '17:00:00'),
(23, 'tara.nurse@hms.com', 'tara1234', 'nurse', 1, 'Tara Begum', '011789321567', '09:00:00', '17:00:00'),
(31, 'atika@hms.com', 'abcdef', 'doctor', 1, 'Ms. Atika', '01783010', '09:00:00', '17:00:00'),
(32, 'provaa.hossain@gmail.com', 'abcdef', 'patient', 1, 'prova hossain', '+8801784083010', '09:00:00', '17:00:00'),
(34, 'amber@hms.com', '123456', 'doctor', 1, 'Dr. Amber ', '91282828', '09:00:00', '17:00:00'),
(35, 'abdullah@hms.com', 'abdullah123', 'patient', 1, 'Abdullah Hasan', '12345667', '09:00:00', '17:00:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Admissions`
--
ALTER TABLE `Admissions`
  ADD PRIMARY KEY (`admission_id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `room_id` (`room_id`);

--
-- Indexes for table `Ambulances`
--
ALTER TABLE `Ambulances`
  ADD PRIMARY KEY (`amb_id`);

--
-- Indexes for table `Ambulance_requests`
--
ALTER TABLE `Ambulance_requests`
  ADD PRIMARY KEY (`request_id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `amb_id` (`amb_id`);

--
-- Indexes for table `Appointments`
--
ALTER TABLE `Appointments`
  ADD PRIMARY KEY (`app_id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- Indexes for table `Beds`
--
ALTER TABLE `Beds`
  ADD PRIMARY KEY (`bed_id`),
  ADD KEY `room_id` (`room_id`),
  ADD KEY `fk_bed_patient` (`current_patient_id`);

--
-- Indexes for table `Departments`
--
ALTER TABLE `Departments`
  ADD PRIMARY KEY (`dept_id`);

--
-- Indexes for table `Doctors`
--
ALTER TABLE `Doctors`
  ADD PRIMARY KEY (`doctor_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `dept_id` (`dept_id`);

--
-- Indexes for table `Invoices`
--
ALTER TABLE `Invoices`
  ADD PRIMARY KEY (`invoice_id`),
  ADD KEY `patient_id` (`patient_id`);

--
-- Indexes for table `Invoice_items`
--
ALTER TABLE `Invoice_items`
  ADD PRIMARY KEY (`item_id`),
  ADD KEY `invoice_id` (`invoice_id`);

--
-- Indexes for table `Lab_bookings`
--
ALTER TABLE `Lab_bookings`
  ADD PRIMARY KEY (`lab_id`);

--
-- Indexes for table `Lab_reports`
--
ALTER TABLE `Lab_reports`
  ADD PRIMARY KEY (`report_id`),
  ADD KEY `patient_id` (`patient_id`);

--
-- Indexes for table `Lab_tests_catalog`
--
ALTER TABLE `Lab_tests_catalog`
  ADD PRIMARY KEY (`test_catalog_id`);

--
-- Indexes for table `Medical_records`
--
ALTER TABLE `Medical_records`
  ADD PRIMARY KEY (`record_id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- Indexes for table `Medicines`
--
ALTER TABLE `Medicines`
  ADD PRIMARY KEY (`medicine_id`);

--
-- Indexes for table `Nurses`
--
ALTER TABLE `Nurses`
  ADD PRIMARY KEY (`nurse_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `dept_id` (`dept_id`);

--
-- Indexes for table `Nurse_assignments`
--
ALTER TABLE `Nurse_assignments`
  ADD PRIMARY KEY (`assignment_id`),
  ADD KEY `nurse_id` (`nurse_id`),
  ADD KEY `admission_id` (`admission_id`);

--
-- Indexes for table `Patients`
--
ALTER TABLE `Patients`
  ADD PRIMARY KEY (`patient_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `Prescriptions`
--
ALTER TABLE `Prescriptions`
  ADD PRIMARY KEY (`prescription_id`),
  ADD KEY `app_id` (`app_id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- Indexes for table `Prescription_items`
--
ALTER TABLE `Prescription_items`
  ADD PRIMARY KEY (`item_id`),
  ADD KEY `prescription_id` (`prescription_id`),
  ADD KEY `medicine_id` (`medicine_id`);

--
-- Indexes for table `Rooms`
--
ALTER TABLE `Rooms`
  ADD PRIMARY KEY (`room_id`);

--
-- Indexes for table `Staff`
--
ALTER TABLE `Staff`
  ADD PRIMARY KEY (`staff_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `Users`
--
ALTER TABLE `Users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Admissions`
--
ALTER TABLE `Admissions`
  MODIFY `admission_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `Ambulances`
--
ALTER TABLE `Ambulances`
  MODIFY `amb_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `Ambulance_requests`
--
ALTER TABLE `Ambulance_requests`
  MODIFY `request_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `Appointments`
--
ALTER TABLE `Appointments`
  MODIFY `app_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `Beds`
--
ALTER TABLE `Beds`
  MODIFY `bed_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=307;

--
-- AUTO_INCREMENT for table `Departments`
--
ALTER TABLE `Departments`
  MODIFY `dept_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `Doctors`
--
ALTER TABLE `Doctors`
  MODIFY `doctor_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `Invoices`
--
ALTER TABLE `Invoices`
  MODIFY `invoice_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `Invoice_items`
--
ALTER TABLE `Invoice_items`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `Lab_bookings`
--
ALTER TABLE `Lab_bookings`
  MODIFY `lab_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `Lab_reports`
--
ALTER TABLE `Lab_reports`
  MODIFY `report_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `Lab_tests_catalog`
--
ALTER TABLE `Lab_tests_catalog`
  MODIFY `test_catalog_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `Medical_records`
--
ALTER TABLE `Medical_records`
  MODIFY `record_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `Medicines`
--
ALTER TABLE `Medicines`
  MODIFY `medicine_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `Nurses`
--
ALTER TABLE `Nurses`
  MODIFY `nurse_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `Nurse_assignments`
--
ALTER TABLE `Nurse_assignments`
  MODIFY `assignment_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `Patients`
--
ALTER TABLE `Patients`
  MODIFY `patient_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `Prescriptions`
--
ALTER TABLE `Prescriptions`
  MODIFY `prescription_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `Prescription_items`
--
ALTER TABLE `Prescription_items`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `Rooms`
--
ALTER TABLE `Rooms`
  MODIFY `room_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `Staff`
--
ALTER TABLE `Staff`
  MODIFY `staff_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `Users`
--
ALTER TABLE `Users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `Admissions`
--
ALTER TABLE `Admissions`
  ADD CONSTRAINT `Admissions_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `Patients` (`patient_id`),
  ADD CONSTRAINT `Admissions_ibfk_2` FOREIGN KEY (`room_id`) REFERENCES `Rooms` (`room_id`);

--
-- Constraints for table `Ambulance_requests`
--
ALTER TABLE `Ambulance_requests`
  ADD CONSTRAINT `Ambulance_requests_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `Patients` (`patient_id`),
  ADD CONSTRAINT `Ambulance_requests_ibfk_2` FOREIGN KEY (`amb_id`) REFERENCES `Ambulances` (`amb_id`);

--
-- Constraints for table `Appointments`
--
ALTER TABLE `Appointments`
  ADD CONSTRAINT `fk_appointment_patient` FOREIGN KEY (`patient_id`) REFERENCES `Users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_d_new` FOREIGN KEY (`doctor_id`) REFERENCES `Users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_p_new` FOREIGN KEY (`patient_id`) REFERENCES `Users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `Beds`
--
ALTER TABLE `Beds`
  ADD CONSTRAINT `Beds_ibfk_1` FOREIGN KEY (`room_id`) REFERENCES `Rooms` (`room_id`),
  ADD CONSTRAINT `fk_bed_patient` FOREIGN KEY (`current_patient_id`) REFERENCES `Users` (`user_id`) ON DELETE SET NULL;

--
-- Constraints for table `Doctors`
--
ALTER TABLE `Doctors`
  ADD CONSTRAINT `Doctors_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `Users` (`user_id`),
  ADD CONSTRAINT `Doctors_ibfk_2` FOREIGN KEY (`dept_id`) REFERENCES `Departments` (`dept_id`);

--
-- Constraints for table `Invoices`
--
ALTER TABLE `Invoices`
  ADD CONSTRAINT `Invoices_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `Patients` (`patient_id`);

--
-- Constraints for table `Invoice_items`
--
ALTER TABLE `Invoice_items`
  ADD CONSTRAINT `Invoice_items_ibfk_1` FOREIGN KEY (`invoice_id`) REFERENCES `Invoices` (`invoice_id`);

--
-- Constraints for table `Lab_reports`
--
ALTER TABLE `Lab_reports`
  ADD CONSTRAINT `Lab_reports_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `Patients` (`patient_id`);

--
-- Constraints for table `Medical_records`
--
ALTER TABLE `Medical_records`
  ADD CONSTRAINT `Medical_records_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `Patients` (`patient_id`),
  ADD CONSTRAINT `Medical_records_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `Doctors` (`doctor_id`);

--
-- Constraints for table `Nurses`
--
ALTER TABLE `Nurses`
  ADD CONSTRAINT `Nurses_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `Users` (`user_id`),
  ADD CONSTRAINT `Nurses_ibfk_2` FOREIGN KEY (`dept_id`) REFERENCES `Departments` (`dept_id`);

--
-- Constraints for table `Nurse_assignments`
--
ALTER TABLE `Nurse_assignments`
  ADD CONSTRAINT `Nurse_assignments_ibfk_1` FOREIGN KEY (`nurse_id`) REFERENCES `Nurses` (`nurse_id`),
  ADD CONSTRAINT `Nurse_assignments_ibfk_2` FOREIGN KEY (`admission_id`) REFERENCES `Admissions` (`admission_id`);

--
-- Constraints for table `Patients`
--
ALTER TABLE `Patients`
  ADD CONSTRAINT `Patients_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `Users` (`user_id`) ON DELETE SET NULL;

--
-- Constraints for table `Prescriptions`
--
ALTER TABLE `Prescriptions`
  ADD CONSTRAINT `Prescriptions_ibfk_1` FOREIGN KEY (`app_id`) REFERENCES `Appointments` (`app_id`),
  ADD CONSTRAINT `Prescriptions_ibfk_2` FOREIGN KEY (`patient_id`) REFERENCES `Patients` (`patient_id`),
  ADD CONSTRAINT `Prescriptions_ibfk_3` FOREIGN KEY (`doctor_id`) REFERENCES `Doctors` (`doctor_id`);

--
-- Constraints for table `Prescription_items`
--
ALTER TABLE `Prescription_items`
  ADD CONSTRAINT `Prescription_items_ibfk_1` FOREIGN KEY (`prescription_id`) REFERENCES `Prescriptions` (`prescription_id`),
  ADD CONSTRAINT `Prescription_items_ibfk_2` FOREIGN KEY (`medicine_id`) REFERENCES `Medicines` (`medicine_id`);

--
-- Constraints for table `Staff`
--
ALTER TABLE `Staff`
  ADD CONSTRAINT `Staff_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `Users` (`user_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
