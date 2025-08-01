-- database/inventory_db.sql

-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 05, 2024 at 10:00 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.2.0

SET SQL_MODE
= "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone
= "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `inventory_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users`
(
  `u_id` int
(11) NOT NULL,
  `u_name` varchar
(255) NOT NULL,
  `u_password` varchar
(255) NOT NULL,
  `add_date` date DEFAULT NULL,
  `add_time` time DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`
u_id`,
`u_name
`, `u_password`, `add_date`, `add_time`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2024-04-05', '10:00:00');
-- Password: password

-- --------------------------------------------------------

--
-- Table structure for table `user_roles`
--

CREATE TABLE `user_roles`
(
  `ur_id` int
(11) NOT NULL,
  `u_id` int
(11) NOT NULL,
  `u_role` varchar
(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_roles`
--

INSERT INTO `user_roles` (`
ur_id`,
`u_id
`, `u_role`) VALUES
(1, 1, 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `vendor`
--

CREATE TABLE `vendor`
(
  `v_id` int
(11) NOT NULL,
  `v_name` varchar
(255) NOT NULL,
  `v_NTN` varchar
(100) DEFAULT NULL,
  `v_cp` varchar
(255) DEFAULT NULL,
  `v_cn` varchar
(50) DEFAULT NULL,
  `v_email` varchar
(255) DEFAULT NULL,
  `v_address` text DEFAULT NULL,
  `add_date` date DEFAULT NULL,
  `add_time` time DEFAULT NULL,
  `add_userid` int
(11) DEFAULT NULL,
  `update_date` date DEFAULT NULL,
  `update_time` time DEFAULT NULL,
  `edit_userid` int
(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `purchaser`
--

CREATE TABLE `purchaser`
(
  `pur_id` int
(11) NOT NULL,
  `u_id` int
(11) NOT NULL,
  `pur_name` varchar
(255) DEFAULT NULL,
  `pur_desing` varchar
(255) DEFAULT NULL,
  `add_date` date DEFAULT NULL,
  `add_time` time DEFAULT NULL,
  `update_date` date DEFAULT NULL,
  `update_time` time DEFAULT NULL,
  `add_userid` int
(11) DEFAULT NULL,
  `uodate_userId` int
(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_main`
--

CREATE TABLE `order_main`
(
  `o_id` int
(11) NOT NULL,
  `pur_id` int
(11) NOT NULL,
  `v_id` int
(11) NOT NULL,
  `o_date` date DEFAULT NULL,
  `d_challan` varchar
(255) DEFAULT NULL,
  `o_pdf` varchar
(255) DEFAULT NULL,
  `add_date` date DEFAULT NULL,
  `add_time` time DEFAULT NULL,
  `add_userid` int
(11) DEFAULT NULL,
  `update_date` date DEFAULT NULL,
  `update_time` time DEFAULT NULL,
  `edit_userid` int
(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items`
(
  `oi_id` int
(11) NOT NULL,
  `o_id` int
(11) NOT NULL,
  `pro_id` int
(11) NOT NULL,
  `pro_qty` int
(11) DEFAULT NULL,
  `add_date` date DEFAULT NULL,
  `add_time` time DEFAULT NULL,
  `add_userid` int
(11) DEFAULT NULL,
  `update_date` date DEFAULT NULL,
  `update_time` time DEFAULT NULL,
  `edit_userid` int
(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product`
(
  `pro_id` int
(11) NOT NULL,
  `pro_name` varchar
(255) NOT NULL,
  `pro_desc` text DEFAULT NULL,
  `pro_storage` varchar
(255) DEFAULT NULL,
  `pro_type` varchar
(100) DEFAULT NULL,
  `pro_model` varchar
(100) DEFAULT NULL,
  `pro_company` varchar
(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `inventory`
--

CREATE TABLE `inventory`
(
  `in_id` int
(11) NOT NULL,
  `pro_id` int
(11) NOT NULL,
  `pro_qty` int
(11) DEFAULT 0,
  `in_stLoc` varchar
(255) DEFAULT NULL,
  `rorder_qt` int
(11) DEFAULT 0,
  `rminorder_qt` int
(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `department`
--

CREATE TABLE `department`
(
  `d_id` int
(11) NOT NULL,
  `d_name` varchar
(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employee`
--

CREATE TABLE `employee`
(
  `e_id` int
(11) NOT NULL,
  `u_id` int
(11) NOT NULL,
  `e_desing` varchar
(255) DEFAULT NULL,
  `e_name` varchar
(255) DEFAULT NULL,
  `d_id` int
(11) DEFAULT NULL,
  `add_date` date DEFAULT NULL,
  `add_time` time DEFAULT NULL,
  `update_date` date DEFAULT NULL,
  `update_time` time DEFAULT NULL,
  `add_userid` int
(11) DEFAULT NULL,
  `edit_userid` int
(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `issuer`
--

CREATE TABLE `issuer`
(
  `isu_id` int
(11) NOT NULL,
  `isu_name` varchar
(255) DEFAULT NULL,
  `isu_desing` varchar
(255) DEFAULT NULL,
  `add_date` date DEFAULT NULL,
  `add_time` time DEFAULT NULL,
  `update_date` date DEFAULT NULL,
  `update_time` time DEFAULT NULL,
  `add_userid` int
(11) DEFAULT NULL,
  `edit_userid` int
(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `inventory_issue`
--

CREATE TABLE `inventory_issue`
(
  `ii_id` int
(11) NOT NULL,
  `e_id` int
(11) NOT NULL,
  `d_id` int
(11) NOT NULL,
  `isu_id` int
(11) NOT NULL,
  `issue_date` date DEFAULT NULL,
  `ii_pdf` varchar
(255) DEFAULT NULL,
  `add_date` date DEFAULT NULL,
  `add_time` time DEFAULT NULL,
  `add_userid` int
(11) DEFAULT NULL,
  `update_date` date DEFAULT NULL,
  `update_time` time DEFAULT NULL,
  `edit_userid` int
(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `inventory_issue_products`
--

CREATE TABLE `inventory_issue_products`
(
  `iip_id` int
(11) NOT NULL,
  `ii_id` int
(11) NOT NULL,
  `pro_id` int
(11) NOT NULL,
  `pro_qty` int
(11) DEFAULT NULL,
  `add_date` date DEFAULT NULL,
  `add_time` time DEFAULT NULL,
  `add_userId` int
(11) DEFAULT NULL,
  `update_date` date DEFAULT NULL,
  `update_time` time DEFAULT NULL,
  `edit_userid` int
(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `used_inventory`
--

CREATE TABLE `used_inventory`
(
  `uin_id` int
(11) NOT NULL,
  `pro_id` int
(11) NOT NULL,
  `pro_qty` int
(11) DEFAULT NULL,
  `uin_stLoc` varchar
(255) DEFAULT NULL,
  `LI_eId` int
(11) DEFAULT NULL,
  `LI_date` date DEFAULT NULL,
  `LI_dId` int
(11) DEFAULT NULL,
  `add_date` date DEFAULT NULL,
  `add_time` time DEFAULT NULL,
  `update_date` date DEFAULT NULL,
  `update_time` time DEFAULT NULL,
  `add_userid` int
(11) DEFAULT NULL,
  `edit_userid` int
(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `users`
--
ALTER TABLE `users`
ADD PRIMARY KEY
(`u_id`),
ADD UNIQUE KEY `u_name`
(`u_name`);

--
-- Indexes for table `user_roles`
--
ALTER TABLE `user_roles`
ADD PRIMARY KEY
(`ur_id`),
ADD KEY `u_id`
(`u_id`);

--
-- Indexes for table `vendor`
--
ALTER TABLE `vendor`
ADD PRIMARY KEY
(`v_id`);

--
-- Indexes for table `purchaser`
--
ALTER TABLE `purchaser`
ADD PRIMARY KEY
(`pur_id`),
ADD UNIQUE KEY `u_id`
(`u_id`);

--
-- Indexes for table `order_main`
--
ALTER TABLE `order_main`
ADD PRIMARY KEY
(`o_id`),
ADD KEY `pur_id`
(`pur_id`),
ADD KEY `v_id`
(`v_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
ADD PRIMARY KEY
(`oi_id`),
ADD KEY `o_id`
(`o_id`),
ADD KEY `pro_id`
(`pro_id`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
ADD PRIMARY KEY
(`pro_id`);

--
-- Indexes for table `inventory`
--
ALTER TABLE `inventory`
ADD PRIMARY KEY
(`in_id`),
ADD UNIQUE KEY `pro_id`
(`pro_id`);

--
-- Indexes for table `department`
--
ALTER TABLE `department`
ADD PRIMARY KEY
(`d_id`);

--
-- Indexes for table `employee`
--
ALTER TABLE `employee`
ADD PRIMARY KEY
(`e_id`),
ADD UNIQUE KEY `u_id`
(`u_id`),
ADD KEY `d_id`
(`d_id`);

--
-- Indexes for table `issuer`
--
ALTER TABLE `issuer`
ADD PRIMARY KEY
(`isu_id`);

--
-- Indexes for table `inventory_issue`
--
ALTER TABLE `inventory_issue`
ADD PRIMARY KEY
(`ii_id`),
ADD KEY `e_id`
(`e_id`),
ADD KEY `d_id`
(`d_id`),
ADD KEY `isu_id`
(`isu_id`);

--
-- Indexes for table `inventory_issue_products`
--
ALTER TABLE `inventory_issue_products`
ADD PRIMARY KEY
(`iip_id`),
ADD KEY `ii_id`
(`ii_id`),
ADD KEY `pro_id`
(`pro_id`);

--
-- Indexes for table `used_inventory`
--
ALTER TABLE `used_inventory`
ADD PRIMARY KEY
(`uin_id`),
ADD KEY `pro_id`
(`pro_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `u_id` int
(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `user_roles`
--
ALTER TABLE `user_roles`
  MODIFY `ur_id` int
(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `vendor`
--
ALTER TABLE `vendor`
  MODIFY `v_id` int
(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `purchaser`
--
ALTER TABLE `purchaser`
  MODIFY `pur_id` int
(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_main`
--
ALTER TABLE `order_main`
  MODIFY `o_id` int
(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `oi_id` int
(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `pro_id` int
(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `inventory`
--
ALTER TABLE `inventory`
  MODIFY `in_id` int
(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `department`
--
ALTER TABLE `department`
  MODIFY `d_id` int
(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `employee`
--
ALTER TABLE `employee`
  MODIFY `e_id` int
(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `issuer`
--
ALTER TABLE `issuer`
  MODIFY `isu_id` int
(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `inventory_issue`
--
ALTER TABLE `inventory_issue`
  MODIFY `ii_id` int
(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `inventory_issue_products`
--
ALTER TABLE `inventory_issue_products`
  MODIFY `iip_id` int
(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `used_inventory`
--
ALTER TABLE `used_inventory`
  MODIFY `uin_id` int
(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `user_roles`
--
ALTER TABLE `user_roles`
ADD CONSTRAINT `user_roles_ibfk_1` FOREIGN KEY
(`u_id`) REFERENCES `users`
(`u_id`) ON
DELETE CASCADE;

--
-- Constraints for table `purchaser`
--
ALTER TABLE `purchaser`
ADD CONSTRAINT `purchaser_ibfk_1` FOREIGN KEY
(`u_id`) REFERENCES `users`
(`u_id`) ON
DELETE CASCADE;

--
-- Constraints for table `order_main`
--
ALTER TABLE `order_main`
ADD CONSTRAINT `order_main_ibfk_1` FOREIGN KEY
(`pur_id`) REFERENCES `purchaser`
(`pur_id`),
ADD CONSTRAINT `order_main_ibfk_2` FOREIGN KEY
(`v_id`) REFERENCES `vendor`
(`v_id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY
(`o_id`) REFERENCES `order_main`
(`o_id`) ON
DELETE CASCADE,
ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY
(`pro_id`) REFERENCES `product`
(`pro_id`);

--
-- Constraints for table `inventory`
--
ALTER TABLE `inventory`
ADD CONSTRAINT `inventory_ibfk_1` FOREIGN KEY
(`pro_id`) REFERENCES `product`
(`pro_id`) ON
DELETE CASCADE;

--
-- Constraints for table `employee`
--
ALTER TABLE `employee`
ADD CONSTRAINT `employee_ibfk_1` FOREIGN KEY
(`u_id`) REFERENCES `users`
(`u_id`) ON
DELETE CASCADE,
ADD CONSTRAINT `employee_ibfk_2` FOREIGN KEY
(`d_id`) REFERENCES `department`
(`d_id`);

--
-- Constraints for table `inventory_issue`
--
ALTER TABLE `inventory_issue`
ADD CONSTRAINT `inventory_issue_ibfk_1` FOREIGN KEY
(`e_id`) REFERENCES `employee`
(`e_id`),
ADD CONSTRAINT `inventory_issue_ibfk_2` FOREIGN KEY
(`d_id`) REFERENCES `department`
(`d_id`),
ADD CONSTRAINT `inventory_issue_ibfk_3` FOREIGN KEY
(`isu_id`) REFERENCES `issuer`
(`isu_id`);

--
-- Constraints for table `inventory_issue_products`
--
ALTER TABLE `inventory_issue_products`
ADD CONSTRAINT `inventory_issue_products_ibfk_1` FOREIGN KEY
(`ii_id`) REFERENCES `inventory_issue`
(`ii_id`) ON
DELETE CASCADE,
ADD CONSTRAINT `inventory_issue_products_ibfk_2` FOREIGN KEY
(`pro_id`) REFERENCES `product`
(`pro_id`);

--
-- Constraints for table `used_inventory`
--
ALTER TABLE `used_inventory`
ADD CONSTRAINT `used_inventory_ibfk_1` FOREIGN KEY
(`pro_id`) REFERENCES `product`
(`pro_id`);
-- ... (all your existing CREATE TABLE statements) ...

-- Add system settings table
CREATE TABLE
IF NOT EXISTS system_settings
(
    setting_id INT PRIMARY KEY AUTO_INCREMENT,
    setting_key VARCHAR
(100) NOT NULL UNIQUE,
    setting_value TEXT,
    setting_type ENUM
('string', 'number', 'boolean', 'json') DEFAULT 'string',
    description TEXT,
    updated_by INT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON
UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY
(updated_by) REFERENCES users
(u_id) ON
DELETE
SET NULL
);

-- Add approval tracking to inventory_issue table
ALTER TABLE inventory_issue
ADD COLUMN
IF NOT EXISTS status ENUM
('pending', 'approved', 'rejected') DEFAULT 'pending',
ADD COLUMN
IF NOT EXISTS approved_by INT NULL,
ADD COLUMN
IF NOT EXISTS approved_at TIMESTAMP NULL,
ADD COLUMN
IF NOT EXISTS approval_comments TEXT,
ADD FOREIGN KEY
IF NOT EXISTS (approved_by) REFERENCES users
(u_id) ON
DELETE
SET NULL;

-- ... (keep the COMMIT and /*!40101 SET ... */ lines that were already there) ...
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
