-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 07, 2024 at 04:19 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `mydb`
--

-- --------------------------------------------------------

--
-- Table structure for table `installment_data`
--

CREATE TABLE `installment_data` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `phone` varchar(20) NOT NULL,
  `cow_id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `payment_option` varchar(20) NOT NULL,
  `installment_years` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `amt` decimal(10,2) NOT NULL DEFAULT 0.00,
  `remaining_balance` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `installment_data`
--

INSERT INTO `installment_data` (`id`, `name`, `address`, `phone`, `cow_id`, `seller_id`, `payment_option`, `installment_years`, `created_at`, `amt`, `remaining_balance`) VALUES
(148, 'SANMUGA', 'KK NAGAR, CHENNAI.', '9876545465', 23, 31, 'installment', 3, '2024-03-05 04:59:40', 1861.11, 65138.89),
(149, 'PRIYA VARSHINI', 'KK NAGAR, MADURAI.', '9876545434', 25, 31, 'installment', 2, '2024-03-05 05:01:01', 3625.00, 83375.00),
(150, 'VARSHA', 'MEENAKSHI NAGAR, SALEM.', '9836545434', 27, 17, 'installment', 1, '2024-03-05 05:02:26', 7250.00, 79750.00),
(170, 'milk', 'LOIH', '098', 28, 17, 'installment', 1, '2024-03-07 14:32:53', 5000.00, 55000.00);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `installment_data`
--
ALTER TABLE `installment_data`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cow_id` (`cow_id`),
  ADD KEY `seller_id` (`seller_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `installment_data`
--
ALTER TABLE `installment_data`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=171;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `installment_data`
--
ALTER TABLE `installment_data`
  ADD CONSTRAINT `installment_data_ibfk_1` FOREIGN KEY (`cow_id`) REFERENCES `cows` (`id`),
  ADD CONSTRAINT `installment_data_ibfk_2` FOREIGN KEY (`seller_id`) REFERENCES `cows` (`seller_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
