-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 09, 2026 at 03:03 AM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `henalbagproject`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart_item_table`
--

CREATE TABLE `cart_item_table` (
  `cart_item_id` int(11) NOT NULL,
  `cart_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cart_table`
--

CREATE TABLE `cart_table` (
  `cart_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart_table`
--

INSERT INTO `cart_table` (`cart_id`, `user_id`, `created_at`) VALUES
(1, 2, '2026-12-07 19:58:10');

-- --------------------------------------------------------

--
-- Table structure for table `category_table`
--

CREATE TABLE `category_table` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(30) NOT NULL,
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `category_table`
--

INSERT INTO `category_table` (`category_id`, `category_name`, `is_deleted`) VALUES
(1, 'Tote Bag', 0),
(2, 'Sling Bag', 0),
(3, 'Hand Bag', 0),
(4, 'Backpacks', 0),
(5, 'Clutches', 0),
(6, 'Wallets', 0);

-- --------------------------------------------------------

--
-- Table structure for table `offer_table`
--

CREATE TABLE `offer_table` (
  `offer_id` int(11) NOT NULL,
  `offer_type` varchar(50) NOT NULL,
  `category_id` int(11) NOT NULL,
  `offer_details` text NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_item_table`
--

CREATE TABLE `order_item_table` (
  `order_item_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_item_table`
--

INSERT INTO `order_item_table` (`order_item_id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(1, 1, 15, 1, 65.00),
(2, 1, 16, 3, 45.00);

-- --------------------------------------------------------

--
-- Table structure for table `order_table`
--

CREATE TABLE `order_table` (
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `total_amt` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_table`
--

INSERT INTO `order_table` (`order_id`, `user_id`, `order_date`, `total_amt`) VALUES
(1, 2, '2026-12-07 21:58:11', 200.00);

-- --------------------------------------------------------

--
-- Table structure for table `payment_table`
--

CREATE TABLE `payment_table` (
  `payment_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `payment_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `payment_method` enum('Cash on Delivery') NOT NULL DEFAULT 'Cash on Delivery',
  `payment_status` enum('Pending','Paid','Cancelled') NOT NULL DEFAULT 'Pending',
  `order_status` enum('On Way','Delivered','Cancelled') NOT NULL DEFAULT 'On Way'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payment_table`
--

INSERT INTO `payment_table` (`payment_id`, `order_id`, `payment_date`, `payment_method`, `payment_status`, `order_status`) VALUES
(1, 1, '2026-12-08 21:58:11', 'Cash on Delivery', 'Pending', 'On Way');

-- --------------------------------------------------------

--
-- Table structure for table `product_table`
--

CREATE TABLE `product_table` (
  `product_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `product_name` varchar(50) NOT NULL,
  `product_price` decimal(10,2) NOT NULL,
  `product_quantity` int(11) NOT NULL,
  `image1` varchar(100) NOT NULL,
  `image2` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_table`
--

INSERT INTO `product_table` (`product_id`, `category_id`, `product_name`, `product_price`, `product_quantity`, `image1`, `image2`) VALUES
(1, 1, 'Classic Canvas Tote Bag', 150.00, 25, 'images/tbp11i1.jpg', 'images/tbp11i2.jpg'),
(2, 1, 'Floral Printed Tote Bag', 135.00, 20, 'images/hbp11i1.jpg', 'images/hbp11i2.jpg'),
(3, 1, 'Leather Office Tote Bag', 180.00, 15, 'images/tbp1i1.jpg', 'images/tbp1i2.jpg'),
(4, 1, 'Mini Casual Sling Bag', 80.00, 30, 'images/sbp5i1.jpg', 'images/sbp5i2.jpg'),
(5, 1, 'Elegant Crossbody Sling Bag', 90.00, 18, 'images/sbp9i1.jpg', 'images/sbp9i2.jpg'),
(6, 1, 'Leather Sling Bag', 75.00, 12, 'images/sbp3i2.jpg', 'images/sbp3i3.jpg'),
(7, 1, 'Classic Ladies Handbag', 110.00, 20, 'images/hbp3i3.jpg', 'images/hbp3i2.jpg'),
(8, 1, 'Premium Leather Handbag', 105.00, 10, 'images/hbp1i1.jpg', 'images/hbp1i2.jpg'),
(9, 1, 'Party Wear Handbag', 100.00, 15, 'images/hbp5i2.jpg', 'images/hbp5i3.jpg'),
(10, 1, 'College Backpack', 95.00, 25, 'images/bpp1i1.jpg', 'images/bpp1i3.jpg'),
(13, 1, 'Party Wear Clutch', 75.00, 20, 'images/cp2i1.jpg', 'images/cp2i3.jpg'),
(15, 1, 'Designer Embroidered Clutch', 65.00, 10, 'images/cp1i1.jpg', 'images/cp1i2.jpg'),
(16, 6, 'Kovil Blue Classic Zipper Wallet', 45.00, 14, 'images/wpp6i1.jpg', 'images/wpp6i2.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `user_master_table`
--

CREATE TABLE `user_master_table` (
  `user_id` int(11) NOT NULL,
  `user_type_id` int(11) NOT NULL,
  `user_fname` varchar(50) NOT NULL,
  `user_lname` varchar(60) NOT NULL,
  `user_gender` enum('Male','Female','Other') NOT NULL,
  `user_password` varchar(255) NOT NULL,
  `user_email_id` varchar(60) NOT NULL,
  `user_phone_no` varchar(12) NOT NULL,
  `user_address` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_master_table`
--

INSERT INTO `user_master_table` (`user_id`, `user_type_id`, `user_fname`, `user_lname`, `user_gender`, `user_password`, `user_email_id`, `user_phone_no`, `user_address`) VALUES
(1, 2, 'Heta Mahendrakumar', 'Patel', 'Female', 'Leicester123', 'hetpatelhigh01@gmail.com', '07818763181', 'Leicester, United Kingdom'),
(2, 1, 'Aarav', 'Shah', 'Male', 'Mumbai123', 'aarav.shah@example.com', '07123456781', 'Leicester, United Kingdom'),
(3, 1, 'Priya', 'Patel', 'Female', 'Priya142', 'priya.patel@example.com', '07123456782', 'Leicester, United Kingdom'),
(4, 1, 'Emily', 'Smith', 'Female', 'Smith666', 'emily.smith@example.com', '07123456783', 'London, United Kingdom'),
(5, 1, 'Olivia', 'Brown', 'Female', 'Brown7878', 'olivia.brown@example.com', '07123456784', 'Birmingham, United Kingdom'),
(6, 1, 'Noah', 'Wilson', 'Male', 'Noah789', 'noah.wilson@example.com', '07123456785', 'Manchester, United Kingdom'),
(7, 1, 'Sophia', 'Taylor', 'Female', 'Manchester123', 'sophia.taylor@example.com', '07123456786', 'Leicester, United Kingdom'),
(8, 1, 'Isabella', 'Thomas', 'Female', 'Isabella1212', 'isabella.thomas@example.com', '07123456787', 'Nottingham, United Kingdom'),
(9, 1, 'James', 'Walker', 'Male', 'James44', 'james.walker@example.com', '07123456788', 'Coventry, United Kingdom'),
(10, 1, 'Amelia', 'White', 'Female', 'Amelia889', 'amelia.white@example.com', '07123456789', 'Leicester, United Kingdom'),
(11, 1, 'Mia', 'Harris', 'Female', 'Mia3232', 'mia.harris@example.com', '07123456790', 'London, United Kingdom');

-- --------------------------------------------------------

--
-- Table structure for table `user_type_table`
--

CREATE TABLE `user_type_table` (
  `user_type_id` int(4) NOT NULL,
  `user_type_name` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_type_table`
--

INSERT INTO `user_type_table` (`user_type_id`, `user_type_name`) VALUES
(1, 'User'),
(2, 'Admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart_item_table`
--
ALTER TABLE `cart_item_table`
  ADD PRIMARY KEY (`cart_item_id`),
  ADD KEY `cart_id` (`cart_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `cart_table`
--
ALTER TABLE `cart_table`
  ADD PRIMARY KEY (`cart_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `category_table`
--
ALTER TABLE `category_table`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `offer_table`
--
ALTER TABLE `offer_table`
  ADD PRIMARY KEY (`offer_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `order_item_table`
--
ALTER TABLE `order_item_table`
  ADD PRIMARY KEY (`order_item_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `order_table`
--
ALTER TABLE `order_table`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `payment_table`
--
ALTER TABLE `payment_table`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `product_table`
--
ALTER TABLE `product_table`
  ADD PRIMARY KEY (`product_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `user_master_table`
--
ALTER TABLE `user_master_table`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `user_email_id` (`user_email_id`),
  ADD KEY `user_type_id` (`user_type_id`);

--
-- Indexes for table `user_type_table`
--
ALTER TABLE `user_type_table`
  ADD PRIMARY KEY (`user_type_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart_item_table`
--
ALTER TABLE `cart_item_table`
  MODIFY `cart_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `cart_table`
--
ALTER TABLE `cart_table`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `category_table`
--
ALTER TABLE `category_table`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `offer_table`
--
ALTER TABLE `offer_table`
  MODIFY `offer_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_item_table`
--
ALTER TABLE `order_item_table`
  MODIFY `order_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `order_table`
--
ALTER TABLE `order_table`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `payment_table`
--
ALTER TABLE `payment_table`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `product_table`
--
ALTER TABLE `product_table`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `user_master_table`
--
ALTER TABLE `user_master_table`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart_item_table`
--
ALTER TABLE `cart_item_table`
  ADD CONSTRAINT `cart_item_table_ibfk_1` FOREIGN KEY (`cart_id`) REFERENCES `cart_table` (`cart_id`),
  ADD CONSTRAINT `cart_item_table_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `product_table` (`product_id`);

--
-- Constraints for table `cart_table`
--
ALTER TABLE `cart_table`
  ADD CONSTRAINT `cart_table_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user_master_table` (`user_id`);

--
-- Constraints for table `offer_table`
--
ALTER TABLE `offer_table`
  ADD CONSTRAINT `offer_table_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `category_table` (`category_id`);

--
-- Constraints for table `order_item_table`
--
ALTER TABLE `order_item_table`
  ADD CONSTRAINT `order_item_table_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `order_table` (`order_id`),
  ADD CONSTRAINT `order_item_table_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `product_table` (`product_id`);

--
-- Constraints for table `order_table`
--
ALTER TABLE `order_table`
  ADD CONSTRAINT `order_table_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user_master_table` (`user_id`);

--
-- Constraints for table `payment_table`
--
ALTER TABLE `payment_table`
  ADD CONSTRAINT `payment_table_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `order_table` (`order_id`);

--
-- Constraints for table `product_table`
--
ALTER TABLE `product_table`
  ADD CONSTRAINT `product_table_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `category_table` (`category_id`);

--
-- Constraints for table `user_master_table`
--
ALTER TABLE `user_master_table`
  ADD CONSTRAINT `user_master_table_ibfk_1` FOREIGN KEY (`user_type_id`) REFERENCES `user_type_table` (`user_type_id`);

DELIMITER $$
--
-- Events
--
CREATE DEFINER=`root`@`localhost` EVENT `update_payment_status_event_1` ON SCHEDULE AT '2026-12-09 07:58:25' ON COMPLETION NOT PRESERVE ENABLE DO UPDATE payment_table
                                                    SET payment_status = 'Paid', order_status = 'Delivered'
                                                    WHERE order_id = '1' AND payment_status = 'Pending' AND order_status = 'On Way'$$

DELIMITER ;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
