-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 27, 2023 at 06:54 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `online_clinic_profile`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `user_name` varchar(255) NOT NULL,
  `user_email` varchar(255) NOT NULL,
  `user_pass` varchar(255) NOT NULL,
  `user_short_bio` text NOT NULL,
  `user_img` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `appointment`
--

CREATE TABLE `appointment` (
  `appointment_id` int(11) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_email` varchar(255) NOT NULL,
  `customer_phone` varchar(15) NOT NULL,
  `customer_appointment_date` date NOT NULL,
  `appointment_time` varchar(255) NOT NULL,
  `appointment_service_id` varchar(255) NOT NULL,
  `doctor_id` varchar(255) NOT NULL,
  `appointment_status` tinyint(2) NOT NULL DEFAULT 0 COMMENT '0=painding, 1=approved, 2= done'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointment`
--

INSERT INTO `appointment` (`appointment_id`, `customer_name`, `customer_email`, `customer_phone`, `customer_appointment_date`, `appointment_time`, `appointment_service_id`, `doctor_id`, `appointment_status`) VALUES
(1, 'MH RONY', 'user@gmail.com', '0160800000', '2023-09-21', '13:30', '2', '9', 1),
(2, 'Code Camp BD', '', '123456789', '2023-09-26', '17:20', '2', '7', 0),
(3, 'AAAAAAA', '', '00000000', '2023-09-22', '00:05', '1', '2', 0),
(4, 'MH RANA', '', '123456', '2023-09-28', '10:30', '1', '2', 2);

-- --------------------------------------------------------

--
-- Table structure for table `contact_user`
--

CREATE TABLE `contact_user` (
  `ContactUser_id` int(11) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `contact_date` date NOT NULL,
  `customer_email` varchar(255) NOT NULL,
  `customer_phone` varchar(15) NOT NULL,
  `customer_message` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_user`
--

INSERT INTO `contact_user` (`ContactUser_id`, `customer_name`, `contact_date`, `customer_email`, `customer_phone`, `customer_message`) VALUES
(1, 'MH Rony', '2023-09-25', 'abc@gmail.com', '123456', 'Hi, Im a Patient for ......');

-- --------------------------------------------------------

--
-- Table structure for table `customer_review`
--

CREATE TABLE `customer_review` (
  `review_id` int(11) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_ocation` varchar(255) NOT NULL,
  `review` text NOT NULL,
  `review_date` date NOT NULL,
  `review_status` tinyint(2) NOT NULL DEFAULT 0 COMMENT '0=Pending, 1= Active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `doctor_id` int(11) NOT NULL,
  `doctor_name` varchar(255) NOT NULL,
  `service_id` varchar(255) NOT NULL,
  `doctor_contact_no` varchar(15) NOT NULL,
  `doctor_salary` varchar(255) NOT NULL,
  `join_date` date NOT NULL,
  `doctor_img` text NOT NULL DEFAULT 'default_doctor.png',
  `doctor_status` tinyint(2) NOT NULL DEFAULT 1 COMMENT '1=Active, 0=Deactive'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`doctor_id`, `doctor_name`, `service_id`, `doctor_contact_no`, `doctor_salary`, `join_date`, `doctor_img`, `doctor_status`) VALUES
(1, 'MH RONY', '2', '016000000000', '', '2023-09-19', 'default_doctor.png', 0),
(2, 'Rana', '1', '016000000001', '', '2023-09-18', 'default_doctor.png', 1),
(3, 'Rofik', '1', '016000000001', '', '2023-09-18', 'default_doctor.png', 1),
(4, 'Sumi', '6', '11111', '', '2021-01-04', 'default_doctor.png', 1),
(5, 'Akbor', '2', '01151455', '', '2018-01-09', 'default_doctor.png', 1);

-- --------------------------------------------------------

--
-- Table structure for table `faq`
--

CREATE TABLE `faq` (
  `faq_id` int(11) NOT NULL,
  `faq_title` varchar(255) NOT NULL,
  `faq_description` text NOT NULL,
  `faq_date` date NOT NULL,
  `faq_status` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `gallery_id` int(11) NOT NULL,
  `gallery_title` varchar(255) NOT NULL,
  `gallery_img` varchar(255) NOT NULL,
  `gallery_status` tinyint(2) NOT NULL DEFAULT 1 COMMENT '1=Active,0=Deactive'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `home_slider`
--

CREATE TABLE `home_slider` (
  `slider_id` int(11) NOT NULL,
  `slider_title` varchar(255) NOT NULL,
  `slider_short_bio` varchar(255) NOT NULL,
  `slider_img` varchar(255) NOT NULL,
  `slider_status` tinyint(2) NOT NULL DEFAULT 1 COMMENT '1=Active, 0= Deactive'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `our_news`
--

CREATE TABLE `our_news` (
  `news_id` int(11) NOT NULL,
  `news_title` varchar(255) NOT NULL,
  `news_category` varchar(255) NOT NULL,
  `publish_date` date NOT NULL,
  `short_bio` varchar(500) NOT NULL,
  `news_details` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `service_id` int(11) NOT NULL,
  `service_title` varchar(255) NOT NULL,
  `service_short_bio` varchar(255) NOT NULL,
  `service_bio` text NOT NULL,
  `service_icon` text NOT NULL,
  `doctor_id` varchar(255) NOT NULL,
  `service_status` tinyint(2) NOT NULL DEFAULT 1 COMMENT '1=Active, 0=Deactive'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`service_id`, `service_title`, `service_short_bio`, `service_bio`, `service_icon`, `doctor_id`, `service_status`) VALUES
(1, 'dental sergary', ' aaaaaa', '', 'aaaa', '', 1),
(2, 'orthopaedic', ' Code Camp BD', '', 'Please Subscribe Our Channel', '', 1),
(3, 'general surgery', ' sssdfsdfsfsdf', '', 'dfdfsdfsdfsdf', '', 1),
(4, 'Dhanvi', ' aaaaa', '', '#', '', 1);

-- --------------------------------------------------------

--
-- Table structure for table `social_link`
--

CREATE TABLE `social_link` (
  `social_id` int(11) NOT NULL,
  `social_title` varchar(255) NOT NULL,
  `social_bio` varchar(255) NOT NULL,
  `social_link` text NOT NULL,
  `social_status` tinyint(2) NOT NULL DEFAULT 1 COMMENT '1=Active, 0= Deactive'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `appointment`
--
ALTER TABLE `appointment`
  ADD PRIMARY KEY (`appointment_id`);

--
-- Indexes for table `contact_user`
--
ALTER TABLE `contact_user`
  ADD PRIMARY KEY (`ContactUser_id`);

--
-- Indexes for table `customer_review`
--
ALTER TABLE `customer_review`
  ADD PRIMARY KEY (`review_id`);

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`doctor_id`);

--
-- Indexes for table `faq`
--
ALTER TABLE `faq`
  ADD PRIMARY KEY (`faq_id`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`gallery_id`);

--
-- Indexes for table `home_slider`
--
ALTER TABLE `home_slider`
  ADD PRIMARY KEY (`slider_id`);

--
-- Indexes for table `our_news`
--
ALTER TABLE `our_news`
  ADD PRIMARY KEY (`news_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`service_id`);

--
-- Indexes for table `social_link`
--
ALTER TABLE `social_link`
  ADD PRIMARY KEY (`social_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `appointment`
--
ALTER TABLE `appointment`
  MODIFY `appointment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `contact_user`
--
ALTER TABLE `contact_user`
  MODIFY `ContactUser_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `customer_review`
--
ALTER TABLE `customer_review`
  MODIFY `review_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `doctor_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `faq`
--
ALTER TABLE `faq`
  MODIFY `faq_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `gallery_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `home_slider`
--
ALTER TABLE `home_slider`
  MODIFY `slider_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `our_news`
--
ALTER TABLE `our_news`
  MODIFY `news_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `service_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `social_link`
--
ALTER TABLE `social_link`
  MODIFY `social_id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
