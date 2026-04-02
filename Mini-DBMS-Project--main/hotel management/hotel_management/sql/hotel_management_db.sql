-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 16, 2025 at 07:16 AM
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
-- Database: `hotel_management_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` int(11) NOT NULL,
  `name` varchar(120) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `budget` decimal(15,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `name`, `description`, `budget`) VALUES
(1, 'System Administration', 'Handles all system and network-related activities in the hotel.', 200000.00),
(2, 'Hotel Administration', 'Responsible for overall hotel management and operations.', 150000.00),
(3, 'Restaurant', 'Manages food services and dining experience for guests.', 30000.00),
(4, 'Sport', 'Takes care of sports facilities and fitness programs.', 10000.00),
(5, 'Medical', 'Provides health and medical assistance to guests and staff.', 5000.00),
(6, 'Massage', 'Offers relaxation and wellness massage services.', 2500.00),
(7, 'Laundry', 'Handles washing and cleaning of guest and hotel linens.', 8000.00),
(8, 'Room Service', 'Provides in-room dining and guest assistance services.', 4000.00);

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `id` int(11) NOT NULL,
  `name` varchar(140) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `department_id` int(11) DEFAULT NULL,
  `phone` varchar(40) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `employee_type` varchar(120) DEFAULT NULL,
  `salary` decimal(10,2) DEFAULT 0.00,
  `hiring_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`id`, `name`, `email`, `department_id`, `phone`, `created_at`, `employee_type`, `salary`, `hiring_date`) VALUES
(1, 'John Doe', 'john.doe@example.com', 1, '9876543210', '2025-10-16 04:27:06', 'Full-Time', 55000.00, '2022-06-15'),
(2, 'Jane Smith', 'jane.smith@example.com', 2, '9988776655', '2025-10-16 04:27:06', 'Part-Time', 32000.00, '2023-01-10'),
(4, 'Priya Mehta', 'priya.mehta@example.com', 4, '9123456789', '2025-10-16 04:27:06', 'Full-Time', 60000.00, '2023-10-05'),
(6, 'Neha Patil', 'neha.patil@example.com', 1, '9823456789', '2025-10-16 04:27:06', 'Full-Time', 58000.00, '2022-09-12'),
(7, 'Sanjay Rao', 'sanjay.rao@example.com', 5, '9701234567', '2025-10-16 04:27:06', 'Part-Time', 30000.00, '2023-08-01'),
(8, 'Kavita Joshi', 'kavita.joshi@example.com', 3, '9845612370', '2025-10-16 04:27:06', 'Full-Time', 52000.00, '2023-02-25'),
(9, 'Vikram Nair', 'vikram.nair@example.com', 4, '9988123456', '2025-10-16 04:27:06', 'Full-Time', 61000.00, '2022-12-18'),
(10, 'Pooja Deshmukh', 'pooja.deshmukh@example.com', 2, '9123987654', '2025-10-16 04:27:06', 'Intern', 16000.00, '2024-05-12'),
(11, 'Rohan Kulkarni', 'rohan.kulkarni@example.com', 5, '9356712345', '2025-10-16 04:27:06', 'Contract', 42000.00, '2023-07-09'),
(12, 'Sneha Gupta', 'sneha.gupta@example.com', 1, '9812376543', '2025-10-16 04:27:06', 'Full-Time', 59000.00, '2022-11-30'),
(13, 'Manish Tiwari', 'manish.tiwari@example.com', 3, '9874563210', '2025-10-16 04:27:06', 'Part-Time', 28000.00, '2024-02-01'),
(14, 'Divya Rane', 'divya.rane@example.com', 4, '9965432187', '2025-10-16 04:27:06', 'Full-Time', 57000.00, '2023-09-22'),
(15, 'Nitesh Borkar', 'nitesh.borkar@example.com', 2, '9754321890', '2025-10-16 04:27:06', 'Intern', 15500.00, '2024-06-01'),
(16, 'Rutuja Kale', 'rutuja.kale@example.com', 5, '9934567812', '2025-10-16 04:27:06', 'Full-Time', 62000.00, '2023-04-16'),
(17, 'Aditya More', 'aditya.more@example.com', 1, '9823456712', '2025-10-16 04:27:06', 'Full-Time', 56000.00, '2022-10-05'),
(18, 'Komal Pawar', 'komal.pawar@example.com', 3, '9789012345', '2025-10-16 04:27:06', 'Part-Time', 35000.00, '2024-01-25'),
(19, 'Harshad Nikam', 'harshad.nikam@example.com', 4, '9890123456', '2025-10-16 04:27:06', 'Full-Time', 64000.00, '2023-05-20'),
(20, 'Meena Ghosh', 'meena.ghosh@example.com', 2, '9712345678', '2025-10-16 04:27:06', 'Contract', 48000.00, '2023-12-03');

-- --------------------------------------------------------

--
-- Table structure for table `reservations`
--

CREATE TABLE `reservations` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `room_id` int(11) DEFAULT NULL,
  `checkin` date DEFAULT NULL,
  `checkout` date DEFAULT NULL,
  `status` enum('booked','checked_in','checked_out','cancelled') DEFAULT 'booked',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `payment_method` varchar(60) DEFAULT NULL,
  `payment_amount` decimal(10,2) DEFAULT 0.00,
  `payment_status` enum('pending','paid','failed','partially_paid','refunded') DEFAULT 'pending',
  `refund_amount` decimal(10,2) DEFAULT 0.00,
  `notes` text DEFAULT NULL,
  `customer_tc` varchar(120) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reservations`
--

INSERT INTO `reservations` (`id`, `user_id`, `room_id`, `checkin`, `checkout`, `status`, `created_at`, `payment_method`, `payment_amount`, `payment_status`, `refund_amount`, `notes`, `customer_tc`) VALUES
(105, 2, 1, '2025-02-01', '2025-02-03', 'booked', '2025-10-16 05:02:17', 'Credit Card', 1000.00, 'paid', 0.00, '', 'TC001'),
(106, NULL, 2, '2025-02-02', '2025-02-04', 'checked_in', '2025-10-16 05:02:17', 'UPI', 1200.00, 'paid', 0.00, '', 'TC002'),
(107, 4, 3, '2025-02-03', '2025-02-05', 'booked', '2025-10-16 05:02:17', 'Cash', 1500.00, 'pending', 0.00, '', 'TC003'),
(108, NULL, 4, '2025-02-04', '2025-02-06', 'checked_out', '2025-10-16 05:02:17', 'Credit Card', 1000.00, 'paid', 0.00, '', 'TC004'),
(109, 6, 5, '2025-02-05', '2025-02-07', 'booked', '2025-10-16 05:02:17', 'UPI', 1200.00, 'paid', 0.00, '', 'TC005'),
(110, 7, 6, '2025-02-06', '2025-02-08', 'booked', '2025-10-16 05:02:17', 'Cash', 1500.00, 'paid', 0.00, '', 'TC006'),
(111, 8, 7, '2025-02-07', '2025-02-09', 'checked_in', '2025-10-16 05:02:17', 'Credit Card', 1000.00, 'paid', 0.00, '', 'TC007'),
(112, 9, 8, '2025-02-08', '2025-02-10', 'booked', '2025-10-16 05:02:17', 'UPI', 1200.00, 'paid', 0.00, '', 'TC008'),
(113, 10, 9, '2025-02-09', '2025-02-11', 'checked_out', '2025-10-16 05:02:17', 'Cash', 1500.00, 'paid', 0.00, '', 'TC009'),
(114, 11, 10, '2025-02-10', '2025-02-12', 'booked', '2025-10-16 05:02:17', 'Credit Card', 1000.00, 'paid', 0.00, '', 'TC010'),
(115, 12, 11, '2025-02-11', '2025-02-13', 'booked', '2025-10-16 05:02:17', 'UPI', 1200.00, 'paid', 0.00, '', 'TC011'),
(116, 2, 12, '2025-02-12', '2025-02-14', 'checked_in', '2025-10-16 05:02:17', 'Cash', 1500.00, 'paid', 0.00, '', 'TC012'),
(117, NULL, 13, '2025-02-13', '2025-02-15', 'booked', '2025-10-16 05:02:17', 'Credit Card', 1000.00, 'paid', 0.00, '', 'TC013'),
(118, 4, 14, '2025-02-14', '2025-02-16', 'booked', '2025-10-16 05:02:17', 'UPI', 1200.00, 'pending', 0.00, '', 'TC014'),
(119, NULL, 15, '2025-02-15', '2025-02-17', 'checked_out', '2025-10-16 05:02:17', 'Cash', 1500.00, 'paid', 0.00, '', 'TC015'),
(120, 6, 16, '2025-02-16', '2025-02-18', 'booked', '2025-10-16 05:02:17', 'Credit Card', 1000.00, 'paid', 0.00, '', 'TC016'),
(121, 7, 17, '2025-02-17', '2025-02-19', 'booked', '2025-10-16 05:02:17', 'UPI', 1200.00, 'paid', 0.00, '', 'TC017'),
(122, 8, 18, '2025-02-18', '2025-02-20', 'checked_in', '2025-10-16 05:02:17', 'Cash', 1500.00, 'paid', 0.00, '', 'TC018'),
(123, 9, 19, '2025-02-19', '2025-02-21', 'booked', '2025-10-16 05:02:17', 'Credit Card', 1000.00, 'paid', 0.00, '', 'TC019'),
(124, 10, 20, '2025-02-20', '2025-02-22', 'checked_out', '2025-10-16 05:02:17', 'UPI', 1200.00, 'paid', 0.00, '', 'TC020'),
(125, 2, 1, '2025-02-01', '2025-02-03', 'booked', '2025-10-16 05:02:59', 'Credit Card', 1000.00, 'paid', 0.00, '', 'TC001'),
(126, NULL, 2, '2025-02-03', '2025-02-05', 'checked_in', '2025-10-16 05:02:59', 'UPI', 1000.00, 'paid', 0.00, '', 'TC002'),
(127, 4, 3, '2025-02-05', '2025-02-07', 'booked', '2025-10-16 05:02:59', 'Cash', 1000.00, 'pending', 0.00, '', 'TC003'),
(128, NULL, 4, '2025-02-07', '2025-02-09', 'booked', '2025-10-16 05:02:59', 'Credit Card', 1000.00, 'paid', 0.00, '', 'TC004'),
(129, 6, 5, '2025-02-09', '2025-02-11', 'checked_out', '2025-10-16 05:02:59', 'UPI', 1000.00, 'paid', 0.00, '', 'TC005'),
(130, 7, 6, '2025-02-11', '2025-02-13', 'booked', '2025-10-16 05:02:59', 'Cash', 1500.00, 'paid', 0.00, '', 'TC006'),
(131, 8, 7, '2025-02-13', '2025-02-15', 'booked', '2025-10-16 05:02:59', 'Credit Card', 1500.00, 'paid', 0.00, '', 'TC007'),
(132, 9, 8, '2025-02-15', '2025-02-17', 'checked_in', '2025-10-16 05:02:59', 'UPI', 1500.00, 'paid', 0.00, '', 'TC008'),
(133, 10, 9, '2025-03-01', '2025-03-03', 'booked', '2025-10-16 05:02:59', 'Cash', 1000.00, 'paid', 0.00, '', 'TC009'),
(134, 11, 10, '2025-03-03', '2025-03-05', 'booked', '2025-10-16 05:02:59', 'Credit Card', 1000.00, 'paid', 0.00, '', 'TC010'),
(135, 12, 11, '2025-03-05', '2025-03-07', 'checked_in', '2025-10-16 05:02:59', 'UPI', 1000.00, 'paid', 0.00, '', 'TC011'),
(136, 2, 12, '2025-03-07', '2025-03-09', 'booked', '2025-10-16 05:02:59', 'Cash', 1500.00, 'pending', 0.00, '', 'TC012'),
(137, NULL, 13, '2025-03-09', '2025-03-11', 'checked_out', '2025-10-16 05:02:59', 'Credit Card', 1500.00, 'paid', 0.00, '', 'TC013'),
(138, 4, 14, '2025-03-11', '2025-03-13', 'booked', '2025-10-16 05:02:59', 'UPI', 1500.00, 'paid', 0.00, '', 'TC014'),
(139, NULL, 15, '2025-03-13', '2025-03-15', 'booked', '2025-10-16 05:02:59', 'Cash', 2000.00, 'paid', 0.00, '', 'TC015'),
(140, 6, 16, '2025-03-15', '2025-03-17', 'checked_in', '2025-10-16 05:02:59', 'Credit Card', 2000.00, 'paid', 0.00, '', 'TC016'),
(141, 7, 17, '2025-03-17', '2025-03-19', 'booked', '2025-10-16 05:02:59', 'UPI', 2000.00, 'pending', 0.00, '', 'TC017'),
(142, 8, 18, '2025-03-19', '2025-03-21', 'booked', '2025-10-16 05:02:59', 'Cash', 2000.00, 'paid', 0.00, '', 'TC018'),
(143, 9, 19, '2025-04-01', '2025-04-03', 'booked', '2025-10-16 05:02:59', 'Credit Card', 1000.00, 'paid', 0.00, '', 'TC019'),
(144, 10, 20, '2025-04-03', '2025-04-05', 'checked_in', '2025-10-16 05:02:59', 'UPI', 1000.00, 'paid', 0.00, '', 'TC020'),
(145, 11, 1, '2025-04-05', '2025-04-07', 'booked', '2025-10-16 05:02:59', 'Cash', 1500.00, 'pending', 0.00, '', 'TC021'),
(146, 12, 2, '2025-04-07', '2025-04-09', 'booked', '2025-10-16 05:02:59', 'Credit Card', 1500.00, 'paid', 0.00, '', 'TC022'),
(147, 2, 3, '2025-04-09', '2025-04-11', 'checked_out', '2025-10-16 05:02:59', 'UPI', 1500.00, 'paid', 0.00, '', 'TC023'),
(148, NULL, 4, '2025-04-11', '2025-04-13', 'booked', '2025-10-16 05:02:59', 'Cash', 2000.00, 'paid', 0.00, '', 'TC024'),
(149, 4, 5, '2025-04-13', '2025-04-15', 'checked_in', '2025-10-16 05:02:59', 'Credit Card', 2000.00, 'paid', 0.00, '', 'TC025'),
(150, NULL, 6, '2025-05-01', '2025-05-03', 'booked', '2025-10-16 05:02:59', 'UPI', 1000.00, 'paid', 0.00, '', 'TC026'),
(151, 6, 7, '2025-05-03', '2025-05-05', 'booked', '2025-10-16 05:02:59', 'Credit Card', 1000.00, 'paid', 0.00, '', 'TC027'),
(152, 7, 8, '2025-05-05', '2025-05-07', 'checked_in', '2025-10-16 05:02:59', 'Cash', 1500.00, 'paid', 0.00, '', 'TC028'),
(153, 8, 9, '2025-05-07', '2025-05-09', 'booked', '2025-10-16 05:02:59', 'UPI', 1500.00, 'pending', 0.00, '', 'TC029'),
(154, 9, 10, '2025-05-09', '2025-05-11', 'checked_out', '2025-10-16 05:02:59', 'Credit Card', 1500.00, 'paid', 0.00, '', 'TC030'),
(155, 10, 11, '2025-05-11', '2025-05-13', 'booked', '2025-10-16 05:02:59', 'Cash', 2000.00, 'paid', 0.00, '', 'TC031'),
(156, 11, 12, '2025-05-13', '2025-05-15', 'booked', '2025-10-16 05:02:59', 'UPI', 2000.00, 'paid', 0.00, '', 'TC032'),
(157, 12, 13, '2025-05-15', '2025-05-17', 'checked_in', '2025-10-16 05:02:59', 'Credit Card', 2000.00, 'paid', 0.00, '', 'TC033'),
(158, 2, 14, '2025-05-17', '2025-05-19', 'booked', '2025-10-16 05:02:59', 'Cash', 2000.00, 'paid', 0.00, '', 'TC034'),
(159, NULL, 15, '2025-05-19', '2025-05-21', 'booked', '2025-10-16 05:02:59', 'UPI', 2000.00, 'paid', 0.00, '', 'TC035'),
(160, 4, 16, '2025-06-01', '2025-06-03', 'booked', '2025-10-16 05:02:59', 'Credit Card', 1000.00, 'paid', 0.00, '', 'TC036'),
(161, NULL, 17, '2025-06-03', '2025-06-05', 'checked_in', '2025-10-16 05:02:59', 'UPI', 1000.00, 'paid', 0.00, '', 'TC037'),
(162, 6, 18, '2025-06-05', '2025-06-07', 'booked', '2025-10-16 05:02:59', 'Cash', 1500.00, 'pending', 0.00, '', 'TC038'),
(163, 7, 19, '2025-06-07', '2025-06-09', 'booked', '2025-10-16 05:02:59', 'Credit Card', 1500.00, 'paid', 0.00, '', 'TC039'),
(164, 8, 20, '2025-06-09', '2025-06-11', 'checked_out', '2025-10-16 05:02:59', 'UPI', 1500.00, 'paid', 0.00, '', 'TC040'),
(165, 9, 1, '2025-06-11', '2025-06-13', 'booked', '2025-10-16 05:02:59', 'Cash', 2000.00, 'paid', 0.00, '', 'TC041'),
(166, 10, 2, '2025-06-13', '2025-06-15', 'checked_in', '2025-10-16 05:02:59', 'Credit Card', 2000.00, 'paid', 0.00, '', 'TC042'),
(167, 11, 3, '2025-06-15', '2025-06-17', 'booked', '2025-10-16 05:02:59', 'UPI', 2000.00, 'paid', 0.00, '', 'TC043'),
(168, 2, 4, '2025-07-01', '2025-07-03', 'booked', '2025-10-16 05:03:16', 'Credit Card', 1000.00, 'paid', 0.00, '', 'TC044'),
(169, NULL, 5, '2025-07-03', '2025-07-05', 'checked_in', '2025-10-16 05:03:16', 'UPI', 1000.00, 'paid', 0.00, '', 'TC045'),
(170, 4, 6, '2025-07-05', '2025-07-07', 'booked', '2025-10-16 05:03:16', 'Cash', 1500.00, 'pending', 0.00, '', 'TC046'),
(171, NULL, 7, '2025-07-07', '2025-07-09', 'checked_out', '2025-10-16 05:03:16', 'Credit Card', 1500.00, 'paid', 0.00, '', 'TC047'),
(172, 6, 8, '2025-07-09', '2025-07-11', 'booked', '2025-10-16 05:03:16', 'UPI', 1500.00, 'paid', 0.00, '', 'TC048'),
(173, 7, 9, '2025-08-01', '2025-08-03', 'booked', '2025-10-16 05:03:16', 'Credit Card', 1000.00, 'paid', 0.00, '', 'TC049'),
(174, 8, 10, '2025-08-03', '2025-08-05', 'checked_in', '2025-10-16 05:03:16', 'UPI', 1000.00, 'paid', 0.00, '', 'TC050'),
(175, 9, 11, '2025-08-05', '2025-08-07', 'booked', '2025-10-16 05:03:16', 'Cash', 1500.00, 'pending', 0.00, '', 'TC051'),
(176, 10, 12, '2025-08-07', '2025-08-09', 'checked_out', '2025-10-16 05:03:16', 'Credit Card', 1500.00, 'paid', 0.00, '', 'TC052'),
(177, 11, 13, '2025-08-09', '2025-08-11', 'booked', '2025-10-16 05:03:16', 'UPI', 1500.00, 'paid', 0.00, '', 'TC053'),
(178, 12, 14, '2025-08-11', '2025-08-13', 'booked', '2025-10-16 05:03:16', 'Cash', 2000.00, 'paid', 0.00, '', 'TC054'),
(179, 2, 15, '2025-08-13', '2025-08-15', 'checked_in', '2025-10-16 05:03:16', 'Credit Card', 2000.00, 'paid', 0.00, '', 'TC055'),
(180, NULL, 16, '2025-08-15', '2025-08-17', 'booked', '2025-10-16 05:03:16', 'UPI', 2000.00, 'paid', 0.00, '', 'TC056'),
(181, 4, 17, '2025-08-17', '2025-08-19', 'booked', '2025-10-16 05:03:16', 'Cash', 2000.00, 'paid', 0.00, '', 'TC057'),
(182, NULL, 18, '2025-08-19', '2025-08-21', 'checked_out', '2025-10-16 05:03:16', 'Credit Card', 2000.00, 'paid', 0.00, '', 'TC058'),
(183, 6, 19, '2025-09-01', '2025-09-03', 'booked', '2025-10-16 05:03:16', 'UPI', 1000.00, 'paid', 0.00, '', 'TC059'),
(184, 7, 20, '2025-09-03', '2025-09-05', 'checked_in', '2025-10-16 05:03:16', 'Credit Card', 1000.00, 'paid', 0.00, '', 'TC060'),
(185, 8, 1, '2025-09-05', '2025-09-07', 'booked', '2025-10-16 05:03:16', 'Cash', 1500.00, 'pending', 0.00, '', 'TC061'),
(186, 9, 2, '2025-09-07', '2025-09-09', 'checked_out', '2025-10-16 05:03:16', 'UPI', 1500.00, 'paid', 0.00, '', 'TC062'),
(187, 10, 3, '2025-09-09', '2025-09-11', 'booked', '2025-10-16 05:03:16', 'Credit Card', 1500.00, 'paid', 0.00, '', 'TC063'),
(188, 11, 4, '2025-09-11', '2025-09-13', 'booked', '2025-10-16 05:03:16', 'Cash', 2000.00, 'paid', 0.00, '', 'TC064'),
(189, 12, 5, '2025-09-13', '2025-09-15', 'checked_in', '2025-10-16 05:03:16', 'UPI', 2000.00, 'paid', 0.00, '', 'TC065'),
(190, 2, 6, '2025-10-01', '2025-10-03', 'booked', '2025-10-16 05:03:16', 'Credit Card', 1000.00, 'paid', 0.00, '', 'TC066'),
(191, NULL, 7, '2025-10-03', '2025-10-05', 'checked_in', '2025-10-16 05:03:16', 'UPI', 1000.00, 'paid', 0.00, '', 'TC067'),
(192, 4, 8, '2025-10-05', '2025-10-07', 'booked', '2025-10-16 05:03:16', 'Cash', 1500.00, 'pending', 0.00, '', 'TC068'),
(193, NULL, 9, '2025-10-07', '2025-10-09', 'booked', '2025-10-16 05:03:16', 'Credit Card', 1500.00, 'paid', 0.00, '', 'TC069'),
(194, 6, 10, '2025-10-09', '2025-10-11', 'checked_out', '2025-10-16 05:03:16', 'UPI', 1500.00, 'paid', 0.00, '', 'TC070');

-- --------------------------------------------------------

--
-- Table structure for table `restaurants`
--

CREATE TABLE `restaurants` (
  `id` int(11) NOT NULL,
  `name` varchar(200) DEFAULT NULL,
  `open_time` varchar(10) DEFAULT NULL,
  `close_time` varchar(10) DEFAULT NULL,
  `details` text DEFAULT NULL,
  `table_count` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `restaurants`
--

INSERT INTO `restaurants` (`id`, `name`, `open_time`, `close_time`, `details`, `table_count`) VALUES
(1, 'Main Dining', '09:00', '22:00', 'Spacious main dining area with AC and comfortable seating.', 20),
(2, 'Rooftop Lounge', '10:00', '23:00', 'Open-air rooftop lounge with city view and live music.', 10),
(3, 'Private Room 1', '09:00', '22:00', 'Private dining room suitable for meetings or small gatherings.', 5),
(4, 'Private Room 2', '09:00', '22:00', 'Private dining room with elegant decor and ambient lighting.', 5),
(5, 'Outdoor Garden', '08:00', '21:00', 'Beautiful garden seating surrounded by greenery.', 15);

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `id` int(11) NOT NULL,
  `number` varchar(30) DEFAULT NULL,
  `type` varchar(80) DEFAULT NULL,
  `status` enum('available','occupied','maintenance') DEFAULT 'available',
  `price` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`id`, `number`, `type`, `status`, `price`) VALUES
(1, '101', 'Single', 'occupied', 1000.00),
(2, '102', 'Single', 'occupied', 1000.00),
(3, '103', 'Single', 'available', 1000.00),
(4, '104', 'Single', 'available', 1000.00),
(5, '105', 'Single', 'available', 1000.00),
(6, '201', 'Double', 'occupied', 1500.00),
(7, '202', 'Double', 'available', 1500.00),
(8, '203', 'Double', 'occupied', 1500.00),
(9, '204', 'Double', 'available', 1500.00),
(10, '205', 'Double', 'available', 1500.00),
(11, '301', 'Deluxe', 'available', 2000.00),
(12, '302', 'Deluxe', 'occupied', 2000.00),
(13, '303', 'Deluxe', 'occupied', 2000.00),
(14, '304', 'Deluxe', 'available', 2000.00),
(15, '305', 'Deluxe', 'occupied', 2000.00),
(16, '401', 'Suite', 'available', 3000.00),
(17, '402', 'Suite', 'occupied', 3000.00),
(18, '403', 'Suite', 'available', 3000.00),
(19, '404', 'Suite', 'occupied', 3000.00),
(20, '405', 'Suite', 'available', 3000.00);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(120) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `phone` varchar(40) DEFAULT NULL,
  `adhar` varchar(80) DEFAULT NULL,
  `gender` enum('male','female','other') DEFAULT NULL,
  `blood_group` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`, `phone`, `adhar`, `gender`, `blood_group`) VALUES
(1, 'Administrator', 'admin@example.com', '$2y$10$LFYEiUF8lJRwG4wq5CzILuOIYeU6Xs/oOqD2LrnfGbyUeb9d9PgjS', 'admin', '2025-10-16 01:45:48', NULL, NULL, NULL, NULL),
(2, 'Vinayak Rathi', 'Vinayakrathi156@gmail.com', '$2y$10$ykXVx5S38NPA7KtLZ3px7uik86gDk29h2wAyeipB.DqPJ95k8dCv.', 'user', '2025-10-16 01:46:52', '9156234785', '123564789582', 'male', 'A+'),
(4, 'Sneha Patel', 'sneha.patel@example.com', 'password2', 'user', '2025-10-16 04:55:08', '9000000002', '123456789013', 'female', 'B+'),
(6, 'Pooja Singh', 'pooja.singh@example.com', 'password4', 'user', '2025-10-16 04:55:08', '9000000004', '123456789015', 'female', 'AB+'),
(7, 'Rohit Kumar', 'rohit.kumar@example.com', 'password5', 'user', '2025-10-16 04:55:08', '9000000005', '123456789016', 'male', 'A-'),
(8, 'Anjali Deshmukh', 'anjali.deshmukh@example.com', 'password6', 'user', '2025-10-16 04:55:08', '9000000006', '123456789017', 'female', 'B-'),
(9, 'Vikram Joshi', 'vikram.joshi@example.com', 'password7', 'user', '2025-10-16 04:55:08', '9000000007', '123456789018', 'male', 'O+'),
(10, 'Divya Rathi', 'divya.rathi@example.com', 'password8', 'user', '2025-10-16 04:55:08', '9000000008', '123456789019', 'female', 'AB-'),
(11, 'Saurabh Mehta', 'saurabh.mehta@example.com', 'password9', 'user', '2025-10-16 04:55:08', '9000000009', '123456789020', 'male', 'A+'),
(12, 'Kavita Pawar', 'kavita.pawar@example.com', 'password10', 'user', '2025-10-16 04:55:08', '9000000010', '123456789021', 'female', 'B+');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`id`),
  ADD KEY `department_id` (`department_id`);

--
-- Indexes for table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `room_id` (`room_id`);

--
-- Indexes for table `restaurants`
--
ALTER TABLE `restaurants`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=195;

--
-- AUTO_INCREMENT for table `restaurants`
--
ALTER TABLE `restaurants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `employees`
--
ALTER TABLE `employees`
  ADD CONSTRAINT `employees_ibfk_1` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `reservations`
--
ALTER TABLE `reservations`
  ADD CONSTRAINT `reservations_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `reservations_ibfk_2` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
