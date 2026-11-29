-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 29, 2026 at 05:15 AM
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
-- Database: `school_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `school_applications`
--

CREATE TABLE `school_applications` (
  `id` int(11) NOT NULL,
  `scl_name` varchar(200) DEFAULT NULL,
  `ref_no` varchar(100) DEFAULT NULL,
  `grade` varchar(50) DEFAULT NULL,
  `year_of_addmi` varchar(20) DEFAULT NULL,
  `appli_date` varchar(20) DEFAULT NULL,
  `admission_type` varchar(30) DEFAULT NULL,
  `full_name` varchar(200) DEFAULT NULL,
  `name_w_initials` varchar(200) DEFAULT NULL,
  `b_day` varchar(20) DEFAULT NULL,
  `b_cert_no` varchar(100) DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `nationality` varchar(100) DEFAULT NULL,
  `m_tongue` varchar(100) DEFAULT NULL,
  `st_id` varchar(100) DEFAULT NULL,
  `res_addr` text DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `district` varchar(100) DEFAULT NULL,
  `post_c` varchar(20) DEFAULT NULL,
  `prev_scl_name` varchar(200) DEFAULT NULL,
  `lst_grade` varchar(50) DEFAULT NULL,
  `reason_tr` text DEFAULT NULL,
  `p1_name` varchar(200) DEFAULT NULL,
  `p1_rel` varchar(100) DEFAULT NULL,
  `p2_number` varchar(30) DEFAULT NULL,
  `p2_email` varchar(200) DEFAULT NULL,
  `em_name` varchar(200) DEFAULT NULL,
  `em_rel` varchar(100) DEFAULT NULL,
  `em_num` varchar(30) DEFAULT NULL,
  `doc_birth_cert` tinyint(1) NOT NULL DEFAULT 0,
  `doc_leaving_cert` tinyint(1) NOT NULL DEFAULT 0,
  `doc_proof_residence` tinyint(1) NOT NULL DEFAULT 0,
  `doc_parent_id` tinyint(1) NOT NULL DEFAULT 0,
  `doc_photo` tinyint(1) NOT NULL DEFAULT 0,
  `doc_other` tinyint(1) NOT NULL DEFAULT 0,
  `doc_other_text` varchar(200) DEFAULT NULL,
  `legal_gur_name` varchar(200) DEFAULT NULL,
  `sign` varchar(200) DEFAULT NULL,
  `f_date` varchar(20) DEFAULT NULL,
  `received_by` varchar(200) DEFAULT NULL,
  `received_date` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `application_status` varchar(20) NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `school_applications`
--

INSERT INTO `school_applications` (`id`, `scl_name`, `ref_no`, `grade`, `year_of_addmi`, `appli_date`, `admission_type`, `full_name`, `name_w_initials`, `b_day`, `b_cert_no`, `gender`, `nationality`, `m_tongue`, `st_id`, `res_addr`, `city`, `district`, `post_c`, `prev_scl_name`, `lst_grade`, `reason_tr`, `p1_name`, `p1_rel`, `p2_number`, `p2_email`, `em_name`, `em_rel`, `em_num`, `doc_birth_cert`, `doc_leaving_cert`, `doc_proof_residence`, `doc_parent_id`, `doc_photo`, `doc_other`, `doc_other_text`, `legal_gur_name`, `sign`, `f_date`, `received_by`, `received_date`, `created_at`, `application_status`) VALUES
(1, 'ABC School', 'APP 001', 'Grade 1', '2027', '2026/Nov/28', 'Transfer', 'Test User 1', '', '', '', 'Male', '', '', '', '', 'Colombo', 'Colombo', '', '', '', '', '', '', '', '', '', '', '', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '2026-11-29 04:02:14', 'approved'),
(2, 'ABC School', 'APP 002', 'Grade 6', '2027', '2026/Nov/28', 'Transfer', 'Test User 2', '', '', '', 'Male', '', '', '', '', 'Colombo', 'Colombo', '', '', '', '', '', '', '', '', '', '', '', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '2026-11-29 04:02:35', 'returned'),
(3, 'ABC School', 'APP 003', 'Grade 1', '2027', '2026/Nov/28', 'Transfer', 'Test User 3', '', '', '', 'Male', '', '', '', '', 'Kandy', 'Kandy', '', '', '', '', '', '', '', '', '', '', '', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '2026-11-29 04:03:05', 'approved'),
(4, 'ABC School', 'APP 004', 'Grade 1', '2027', '2026/Nov/28', 'Transfer', 'Test User 4', '', '', '', 'Male', '', '', '', '', 'Kandy', 'Kandy', '', '', '', '', '', '', '', '', '', '', '', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '2026-11-29 04:03:23', 'approved'),
(5, 'ABC School', 'APP 005', 'Grade 1', '2027', '2026/Nov/28', 'Transfer', 'Test User 5', '', '', '', 'Male', '', '', '', '', 'Mathara', 'Mathara', '', '', '', '', '', '', '', '', '', '', '', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '2026-11-29 04:03:42', 'returned'),
(6, 'ABC School', 'APP 006', 'Grade 6', '2027', '2026/Nov/28', 'Transfer', 'Test User 6', '', '', '', 'Male', '', '', '', '', 'Colombo', 'Colombo', '', '', '', '', '', '', '', '', '', '', '', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '2026-11-29 04:04:10', 'pending'),
(7, 'ABC School', 'APP 007', 'Grade 6', '2027', '2026/Nov/28', 'Transfer', 'Test User 7', '', '', '', 'Male', '', '', '', '', 'Colombo', 'Colombo', '', '', '', '', '', '', '', '', '', '', '', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '2026-11-29 04:04:19', 'pending'),
(8, 'ABC School', 'APP 008', 'Grade 6', '2027', '2026/Nov/28', 'Transfer', 'Test User 8', '', '', '', 'Male', '', '', '', '', 'Rathnapura', 'Rathnapura', '', '', '', '', '', '', '', '', '', '', '', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '2026-11-29 04:04:41', 'pending'),
(9, 'ABC School', 'APP 009', 'Grade 1', '2027', '2026/Nov/28', 'Transfer', 'Test User 9', '', '', '', 'Male', '', '', '', '', 'Rathnapura', 'Rathnapura', '', '', '', '', '', '', '', '', '', '', '', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '2026-11-29 04:04:54', 'approved'),
(10, 'ABC School', 'APP 010', 'Grade 1', '2027', '2026/Nov/28', 'Transfer', 'Test User 10', '', '', '', 'Male', '', '', '', '', 'Gampaha', 'Gampaha', '', '', '', '', '', '', '', '', '', '', '', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '2026-11-29 04:06:20', 'pending'),
(11, 'ABC School', 'APP 011', 'Grade 6', '2027', '2026/Nov/28', 'Transfer', 'Test User 11', '', '', '', 'Male', '', '', '', '', 'Gampaha', 'Gampaha', '', '', '', '', '', '', '', '', '', '', '', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '2026-11-29 04:07:25', 'pending'),
(12, 'ABC School', 'APP 012', 'Grade 6', '2027', '2026/Nov/28', 'Transfer', 'Test User 12', '', '', '', 'Male', '', '', '', '', 'Kurunegala', 'Kurunegala', '', '', '', '', '', '', '', '', '', '', '', 0, 0, 0, 0, 0, 0, '', '', '', '', '', '', '2026-11-29 04:07:44', 'pending');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `school_applications`
--
ALTER TABLE `school_applications`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `school_applications`
--
ALTER TABLE `school_applications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
