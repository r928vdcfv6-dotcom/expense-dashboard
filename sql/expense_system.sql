-- phpMyAdmin SQL Dump
-- Expense Management System Database
-- Updated: January 13, 2026

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `expense_system`
--
CREATE DATABASE IF NOT EXISTS `expense_system` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `expense_system`;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','finance') DEFAULT 'admin',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
-- Password: admin123 (MD5 hashed)
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `created_at`) VALUES
(1, 'admin', '0192023a7bbd73250516f069df18b500', 'admin', NOW());

-- --------------------------------------------------------

--
-- Table structure for table `expense_claims`
--

DROP TABLE IF EXISTS `expense_claims`;
CREATE TABLE `expense_claims` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `employee_name` varchar(100) NOT NULL,
  `employee_email` varchar(150) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `category` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('Pending','Approved','Rejected') DEFAULT 'Pending',
  `submitted_date` datetime NOT NULL,
  `approved_date` datetime DEFAULT NULL,
  `source` varchar(50) DEFAULT 'Web Form',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_status` (`status`),
  KEY `idx_submitted_date` (`submitted_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `expense_claims`
--

INSERT INTO `expense_claims` (`id`, `employee_name`, `employee_email`, `amount`, `category`, `description`, `status`, `submitted_date`, `approved_date`, `source`, `created_at`) VALUES
(1, 'James Wilson', 'james.wilson@company.co.uk', 120.50, 'Travel', 'Train tickets from London to Manchester for client meeting', 'Approved', '2025-01-05 09:15:00', '2025-01-06 11:30:00', 'Teams Email', NOW()),
(2, 'Emily Carter', 'emily.carter@company.co.uk', 45.00, 'Meals', 'Lunch with client during project discussion', 'Approved', '2025-01-07 13:40:00', '2025-01-07 17:10:00', 'Teams Email', NOW()),
(3, 'Oliver Brown', 'oliver.brown@company.co.uk', 310.75, 'Accommodation', 'Hotel stay for 2 nights during conference in Birmingham', 'Approved', '2025-01-10 08:20:00', '2025-01-12 10:05:00', 'Teams Email', NOW()),
(4, 'Sophie Taylor', 'sophie.taylor@company.co.uk', 89.99, 'Office Supplies', 'Printer cartridges and office stationery', 'Pending', '2025-01-15 14:55:00', NULL, 'Teams Email', NOW()),
(5, 'Liam Johnson', 'liam.johnson@company.co.uk', 150.00, 'Training', 'Online course registration fee for AWS certification', 'Rejected', '2025-01-18 10:10:00', '2025-01-18 16:45:00', 'Teams Email', NOW()),
(6, 'Charlotte Evans', 'charlotte.evans@company.co.uk', 62.30, 'Meals', 'Team dinner after successful project completion', 'Approved', '2025-02-02 12:00:00', '2025-02-02 15:25:00', 'Teams Email', NOW()),
(7, 'Noah Thompson', 'noah.thompson@company.co.uk', 220.00, 'Travel', 'Flight tickets for business trip to Edinburgh', 'Approved', '2025-02-05 07:50:00', '2025-02-06 09:30:00', 'Teams Email', NOW()),
(8, 'Amelia Green', 'amelia.green@company.co.uk', 480.00, 'Accommodation', 'Hotel accommodation for 3 nights during training workshop', 'Pending', '2025-02-10 18:20:00', NULL, 'Teams Email', NOW()),
(9, 'William Harris', 'william.harris@company.co.uk', 35.60, 'Office Supplies', 'USB drives and cables for presentation equipment', 'Approved', '2025-02-14 11:10:00', '2025-02-14 13:00:00', 'Teams Email', NOW()),
(10, 'Isla Martin', 'isla.martin@company.co.uk', 95.00, 'Training', 'Workshop attendance fee for project management seminar', 'Approved', '2025-02-20 09:00:00', '2025-02-21 10:15:00', 'Teams Email', NOW()),
(11, 'George White', 'george.white@company.co.uk', 175.25, 'Travel', 'Taxi fares for multiple client site visits', 'Pending', '2025-03-01 10:30:00', NULL, 'Web Form', NOW()),
(12, 'Olivia Clark', 'olivia.clark@company.co.uk', 52.80, 'Meals', 'Working lunch during extended meeting', 'Pending', '2025-03-05 14:20:00', NULL, 'Web Form', NOW());

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `expense_claims`
--
ALTER TABLE `expense_claims`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
