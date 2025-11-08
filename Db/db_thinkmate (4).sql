-- phpMyAdmin SQL Dump
-- version 5.1.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 08, 2025 at 07:00 PM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 8.1.5

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_thinkmate`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_admin`
--

CREATE TABLE `tbl_admin` (
  `admin_id` int(11) NOT NULL,
  `admin_name` varchar(100) NOT NULL,
  `admin_email` varchar(100) NOT NULL,
  `admin_password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_admin`
--

INSERT INTO `tbl_admin` (`admin_id`, `admin_name`, `admin_email`, `admin_password`) VALUES
(1, 'althaf', 'mdalthaf@gmail.com', 'vargis');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_booking`
--

CREATE TABLE `tbl_booking` (
  `booking_id` int(11) NOT NULL,
  `booking_date` varchar(50) NOT NULL,
  `booking_amount` varchar(50) NOT NULL,
  `booking_content` varchar(200) NOT NULL,
  `booking_status` int(11) DEFAULT 0,
  `booking_todate` varchar(50) NOT NULL,
  `user_id` int(11) NOT NULL,
  `moderator_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_booking`
--

INSERT INTO `tbl_booking` (`booking_id`, `booking_date`, `booking_amount`, `booking_content`, `booking_status`, `booking_todate`, `user_id`, `moderator_id`) VALUES
(7, '2025-11-08', '', 'dsdf', 3, '2025-11-15', 1, 8);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_brand`
--

CREATE TABLE `tbl_brand` (
  `brand_id` int(11) NOT NULL,
  `brand_name` varchar(100) NOT NULL,
  `brand_photo` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_brand`
--

INSERT INTO `tbl_brand` (`brand_id`, `brand_name`, `brand_photo`) VALUES
(5, 'Samsung', 'Samsung_old_logo_before_year_2015.svg.png');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_category`
--

CREATE TABLE `tbl_category` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_category`
--

INSERT INTO `tbl_category` (`category_id`, `category_name`) VALUES
(1, 'Smartphone'),
(2, 'Tablet'),
(3, 'Laptop'),
(4, 'Wifi'),
(5, 'Router');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_chat`
--

CREATE TABLE `tbl_chat` (
  `chat_id` int(11) NOT NULL,
  `chat_content` varchar(500) NOT NULL,
  `chat_datetime` datetime NOT NULL DEFAULT current_timestamp(),
  `fromuser_id` int(11) DEFAULT NULL,
  `touser_id` int(11) DEFAULT NULL,
  `frommoderator_id` int(11) DEFAULT NULL,
  `to_moderator_id` int(11) DEFAULT NULL,
  `chat_file` varchar(300) DEFAULT NULL,
  `reply_to` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_chat`
--

INSERT INTO `tbl_chat` (`chat_id`, `chat_content`, `chat_datetime`, `fromuser_id`, `touser_id`, `frommoderator_id`, `to_moderator_id`, `chat_file`, `reply_to`) VALUES
(1, 'eawewewqee', '2025-10-30 23:19:40', NULL, 1, 6, NULL, '', NULL),
(2, 'daasdd', '2025-10-30 23:19:52', 1, NULL, NULL, 6, '', NULL),
(3, 'Local', '2025-11-08 21:59:26', 1, NULL, NULL, 8, '', NULL),
(4, '', '2025-11-08 21:59:39', 1, NULL, NULL, 8, '1762619379_71-d7XDbhIL.jpg', NULL),
(5, 'dasdasdas', '2025-11-08 22:06:30', 1, NULL, NULL, 8, '', NULL),
(6, '', '2025-11-08 22:06:46', 1, NULL, NULL, 8, '1762619806_Samsung_old_logo_before_year_2015.svg.png', NULL),
(7, 'sdffsf', '2025-11-08 22:15:08', NULL, 1, 8, NULL, '', NULL),
(8, 'ssrsre', '2025-11-08 22:17:28', NULL, 1, 8, NULL, '', NULL),
(9, 'ssaeaeda', '2025-11-08 22:18:17', NULL, 1, 8, NULL, '', NULL),
(10, '', '2025-11-08 22:18:32', NULL, 1, 8, NULL, '1762620512_Samsung_old_logo_before_year_2015.svg.png', NULL),
(11, '', '2025-11-08 22:40:03', NULL, 1, 8, NULL, '1762621803_71-d7XDbhIL.jpg', NULL),
(12, '', '2025-11-08 22:50:27', 1, NULL, NULL, 8, '1762622427_71-d7XDbhIL.jpg', NULL),
(13, '', '2025-11-08 22:56:54', 1, NULL, NULL, 8, '1762622814_71-d7XDbhIL.jpg', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_community`
--

CREATE TABLE `tbl_community` (
  `community_id` int(11) NOT NULL,
  `community_name` varchar(100) DEFAULT NULL,
  `brand_id` int(11) DEFAULT NULL,
  `community_status` int(11) DEFAULT 0,
  `community_logo` varchar(200) DEFAULT NULL,
  `community_description` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_community`
--

INSERT INTO `tbl_community` (`community_id`, `community_name`, `brand_id`, `community_status`, `community_logo`, `community_description`) VALUES
(1, 'samsonstweker', 1, 0, 'Screenshot (1).png', 'We got everything you need to know about the Samsung product'),
(3, 'Samsung Community ', 5, 0, '9d379d46133c2565f56c7dce009f747adf30cedf.png', 'Samsung Community with all products ');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_communitychat`
--

CREATE TABLE `tbl_communitychat` (
  `communitychat_id` int(11) NOT NULL,
  `communitychat_datetime` datetime NOT NULL,
  `communitychat_content` varchar(500) NOT NULL,
  `fromuser_id` int(11) DEFAULT NULL,
  `frommoderator_id` int(11) DEFAULT NULL,
  `community_id` int(11) NOT NULL,
  `communitychat_file` varchar(500) NOT NULL,
  `reply_to` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_communitychat`
--

INSERT INTO `tbl_communitychat` (`communitychat_id`, `communitychat_datetime`, `communitychat_content`, `fromuser_id`, `frommoderator_id`, `community_id`, `communitychat_file`, `reply_to`) VALUES
(1, '2025-09-13 08:14:45', 'ladies and gentilmen', 1, 1, 1, '', NULL),
(3, '2025-11-08 14:16:06', 'Joseph', 1, NULL, 1, '', NULL),
(4, '2025-11-08 14:37:42', 'sdsadad', 2, NULL, 1, '', NULL),
(5, '2025-11-08 14:39:38', '', 2, NULL, 1, '1762609178_WhatsApp Image 2025-11-04 at 15.05.05_6ceef5f7.jpg', NULL),
(6, '2025-11-08 18:48:02', 'daswda', 1, 8, 2, '', NULL),
(7, '2025-11-08 18:48:19', '', 1, 8, 2, '1762624099_71-d7XDbhIL.jpg', NULL),
(8, '2025-11-08 18:59:07', 'S24 ultraaaa', 1, 8, 3, '', NULL),
(9, '2025-11-08 18:59:13', '', 1, 8, 3, '1762624753_71-d7XDbhIL.jpg', NULL),
(10, '2025-11-08 18:59:48', 'fsdfssdfsfsdfsd', 1, 8, 3, '', NULL),
(11, '2025-11-08 19:00:00', '', 1, 8, 3, '1762624800_Samsung_old_logo_before_year_2015.svg.png', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_complaint`
--

CREATE TABLE `tbl_complaint` (
  `complaint_id` int(11) NOT NULL,
  `complaint_title` varchar(200) NOT NULL,
  `complaint_content` varchar(300) NOT NULL,
  `complaint_date` varchar(50) NOT NULL,
  `complaint_reply` varchar(200) NOT NULL,
  `complaint_status` int(11) DEFAULT 0,
  `user_id` int(11) NOT NULL,
  `moderator_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_complaint`
--

INSERT INTO `tbl_complaint` (`complaint_id`, `complaint_title`, `complaint_content`, `complaint_date`, `complaint_reply`, `complaint_status`, `user_id`, `moderator_id`) VALUES
(1, 'not help full', 'cant solve shit', '2025-09-13', 'thats very sad', 1, 1, 0),
(2, 'people ', 'behaviour in public chat', '2025-09-13', '', 0, 0, 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_district`
--

CREATE TABLE `tbl_district` (
  `district_id` int(11) NOT NULL,
  `district_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_district`
--

INSERT INTO `tbl_district` (`district_id`, `district_name`) VALUES
(1, 'ekm'),
(2, 'malappura'),
(3, 'kannur'),
(4, 'wayanad'),
(5, 'kozhikod'),
(6, 'idukki'),
(7, 'thrissur'),
(8, 'trivandrum');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_feedback`
--

CREATE TABLE `tbl_feedback` (
  `feedback_id` int(11) NOT NULL,
  `feedback_content` varchar(300) NOT NULL,
  `user_id` int(11) NOT NULL,
  `moderator_id` int(11) NOT NULL,
  `feedback_date` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_feedback`
--

INSERT INTO `tbl_feedback` (`feedback_id`, `feedback_content`, `user_id`, `moderator_id`, `feedback_date`) VALUES
(1, 'dadas', 1, 0, '2025-10-30'),
(2, 'fdsfsdf', 0, 1, '2025-10-30');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_moderator`
--

CREATE TABLE `tbl_moderator` (
  `moderator_id` int(11) NOT NULL,
  `moderator_name` varchar(100) NOT NULL,
  `moderator_email` varchar(100) NOT NULL,
  `moderator_password` varchar(100) NOT NULL,
  `moderator_status` int(11) DEFAULT 0,
  `moderator_photo` varchar(500) NOT NULL,
  `moderator_proof` varchar(500) NOT NULL,
  `moderator_qualification` varchar(100) NOT NULL,
  `brand_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_moderator`
--

INSERT INTO `tbl_moderator` (`moderator_id`, `moderator_name`, `moderator_email`, `moderator_password`, `moderator_status`, `moderator_photo`, `moderator_proof`, `moderator_qualification`, `brand_id`) VALUES
(8, 'Moderator ', 'mod@gmail.com', 'Mod@12345', 1, 'download (6).jpeg', 'Proof.jpg', 'MBA', 5);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_place`
--

CREATE TABLE `tbl_place` (
  `place_id` int(11) NOT NULL,
  `place_name` varchar(100) NOT NULL,
  `district_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_place`
--

INSERT INTO `tbl_place` (`place_id`, `place_name`, `district_id`) VALUES
(1, 'muvatupuzha', 1),
(2, 'Aluva', 1),
(3, 'kochi', 1),
(4, 'perumbavoor', 1),
(5, 'pukkatupady', 1),
(6, 'Nilambur', 2),
(7, 'Karuvarakundu', 2),
(8, 'Cannanore', 3),
(9, 'Tellicherry', 3),
(10, 'Koothuparamba', 3),
(11, 'Kalpetta', 4),
(12, 'Sultan Bathery', 4),
(13, 'Meppadi', 4),
(14, 'Koyilandy', 5),
(15, 'Vadakara', 5),
(16, 'Munnar', 6),
(17, 'Vadakara', 8),
(18, 'Varkala', 8),
(19, 'Mala', 7),
(20, 'Wadakkanchery', 7);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_problem`
--

CREATE TABLE `tbl_problem` (
  `problem_id` int(11) NOT NULL,
  `problem_description` varchar(200) NOT NULL,
  `product_id` int(11) NOT NULL,
  `problem_file` varchar(200) NOT NULL,
  `problem_solution` varchar(300) NOT NULL,
  `moderator_id` int(11) NOT NULL,
  `problem_title` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_problem`
--

INSERT INTO `tbl_problem` (`problem_id`, `problem_description`, `product_id`, `problem_file`, `problem_solution`, `moderator_id`, `problem_title`) VALUES
(1, 'fsdfs', 1, 'photo-1614200179396-2bdb77ebf81b.jpeg', 'fsfsdf', 1, 'title'),
(2, 'dfsadfasdf', 1, 'photo-1614200179396-2bdb77ebf81b.jpeg', 'asdasdd', 6, 'weff'),
(3, 'When uploading a file, the image path is not stored properly in the database.', 8, '71-d7XDbhIL.jpg', 'Check $_FILES handling in PHP and ensure the destination path exists before move_uploaded_file().', 8, 'Image Upload Not Working');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_product`
--

CREATE TABLE `tbl_product` (
  `product_id` int(11) NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `product_details` varchar(200) NOT NULL,
  `subcategory_id` int(11) NOT NULL,
  `brand_id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `product_photo` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_product`
--

INSERT INTO `tbl_product` (`product_id`, `product_name`, `product_details`, `subcategory_id`, `brand_id`, `admin_id`, `product_photo`) VALUES
(8, 'S25 Ultra', 'The Samsung Galaxy S25 Ultra features a 6.9-inch Dynamic AMOLED 2X display with a 120Hz refresh rate, powered by the Snapdragon 8 Elite processor.', 2, 5, 1, '71-d7XDbhIL.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_rating`
--

CREATE TABLE `tbl_rating` (
  `rating_id` int(11) NOT NULL,
  `rating_content` varchar(100) NOT NULL,
  `rating_data` int(11) NOT NULL,
  `rating_datetime` varchar(100) NOT NULL,
  `user_id` int(11) NOT NULL,
  `moderator_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_rating`
--

INSERT INTO `tbl_rating` (`rating_id`, `rating_content`, `rating_data`, `rating_datetime`, `user_id`, `moderator_id`) VALUES
(1, 'dasdasd', 5, '2025-10-30 23:20:18', 1, 6),
(2, 'sdfsfsdfsdfdsf', 5, '2025-11-08 22:58:06', 1, 8);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_subcategory`
--

CREATE TABLE `tbl_subcategory` (
  `subcategory_id` int(11) NOT NULL,
  `subcategory_name` varchar(100) NOT NULL,
  `category_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_subcategory`
--

INSERT INTO `tbl_subcategory` (`subcategory_id`, `subcategory_name`, `category_id`) VALUES
(1, 'budget', 1),
(2, 'Premium', 1),
(3, 'high end', 3),
(4, 'low end', 3);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user`
--

CREATE TABLE `tbl_user` (
  `user_id` int(11) NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `user_email` varchar(100) NOT NULL,
  `user_contact` varchar(50) NOT NULL,
  `user_address` varchar(200) NOT NULL,
  `user_password` varchar(100) NOT NULL,
  `user_photo` varchar(300) NOT NULL,
  `place_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_user`
--

INSERT INTO `tbl_user` (`user_id`, `user_name`, `user_email`, `user_contact`, `user_address`, `user_password`, `user_photo`, `place_id`) VALUES
(1, 'Vargis', 'nargis@gmail.com', '9987066954', 'at aluva-prbvr-pukatupady road', 'vargis', 'WIN_20250901_12_50_40_Pro (2).jpg', 2),
(2, 'sunaa', 'su@gmail.com', '9987066954', 'prbvr', '1As45678', 'Screenshot (1).png', 3),
(3, 'User', 'user@gmail.com', '9074567350', 'adsdadadasdasdas', 'User@123', 'photo-1614200179396-2bdb77ebf81b.jpeg', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `tbl_booking`
--
ALTER TABLE `tbl_booking`
  ADD PRIMARY KEY (`booking_id`);

--
-- Indexes for table `tbl_brand`
--
ALTER TABLE `tbl_brand`
  ADD PRIMARY KEY (`brand_id`);

--
-- Indexes for table `tbl_category`
--
ALTER TABLE `tbl_category`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `tbl_chat`
--
ALTER TABLE `tbl_chat`
  ADD PRIMARY KEY (`chat_id`);

--
-- Indexes for table `tbl_community`
--
ALTER TABLE `tbl_community`
  ADD PRIMARY KEY (`community_id`);

--
-- Indexes for table `tbl_communitychat`
--
ALTER TABLE `tbl_communitychat`
  ADD PRIMARY KEY (`communitychat_id`);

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
-- Indexes for table `tbl_feedback`
--
ALTER TABLE `tbl_feedback`
  ADD PRIMARY KEY (`feedback_id`);

--
-- Indexes for table `tbl_moderator`
--
ALTER TABLE `tbl_moderator`
  ADD PRIMARY KEY (`moderator_id`);

--
-- Indexes for table `tbl_place`
--
ALTER TABLE `tbl_place`
  ADD PRIMARY KEY (`place_id`);

--
-- Indexes for table `tbl_problem`
--
ALTER TABLE `tbl_problem`
  ADD PRIMARY KEY (`problem_id`);

--
-- Indexes for table `tbl_product`
--
ALTER TABLE `tbl_product`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `tbl_rating`
--
ALTER TABLE `tbl_rating`
  ADD PRIMARY KEY (`rating_id`);

--
-- Indexes for table `tbl_subcategory`
--
ALTER TABLE `tbl_subcategory`
  ADD PRIMARY KEY (`subcategory_id`);

--
-- Indexes for table `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_booking`
--
ALTER TABLE `tbl_booking`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_brand`
--
ALTER TABLE `tbl_brand`
  MODIFY `brand_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_category`
--
ALTER TABLE `tbl_category`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_chat`
--
ALTER TABLE `tbl_chat`
  MODIFY `chat_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `tbl_community`
--
ALTER TABLE `tbl_community`
  MODIFY `community_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_communitychat`
--
ALTER TABLE `tbl_communitychat`
  MODIFY `communitychat_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `tbl_complaint`
--
ALTER TABLE `tbl_complaint`
  MODIFY `complaint_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_district`
--
ALTER TABLE `tbl_district`
  MODIFY `district_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tbl_feedback`
--
ALTER TABLE `tbl_feedback`
  MODIFY `feedback_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_moderator`
--
ALTER TABLE `tbl_moderator`
  MODIFY `moderator_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tbl_place`
--
ALTER TABLE `tbl_place`
  MODIFY `place_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `tbl_problem`
--
ALTER TABLE `tbl_problem`
  MODIFY `problem_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_product`
--
ALTER TABLE `tbl_product`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tbl_rating`
--
ALTER TABLE `tbl_rating`
  MODIFY `rating_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_subcategory`
--
ALTER TABLE `tbl_subcategory`
  MODIFY `subcategory_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
