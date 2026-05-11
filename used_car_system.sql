-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 10, 2026 at 05:12 AM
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
-- Database: `used_car_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `car`
--

CREATE TABLE `car` (
  `Car_ID` int(11) NOT NULL,
  `Make` varchar(100) NOT NULL,
  `Model` varchar(100) NOT NULL,
  `Year` year(4) NOT NULL,
  `Status` varchar(20) DEFAULT 'Available',
  `Price` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `car`
--

INSERT INTO `car` (`Car_ID`, `Make`, `Model`, `Year`, `Status`, `Price`) VALUES
(1, 'Toyota', 'Camry', '2020', 'Available', 0.00),
(2, 'Honda', 'Civic', '2019', 'Available', 898767.00),
(3, 'Ford', 'Mustang', '2021', 'Sold', 0.00),
(4, 'ferari', 'f40', '0000', '', 7435456.00),
(5, 'nissan', 'gtr', '1994', 'Sold', 56000.00);

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `Customer_ID` int(11) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `Phone` varchar(20) NOT NULL,
  `Address` text NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`Customer_ID`, `Name`, `Email`, `Phone`, `Address`, `username`, `password`) VALUES
(1, 'John Doe', 'john@example.com', '1234567890', '123 Elm Street', 'customer1', 'temporary'),
(2, 'Jane Smith', 'jane@example.com', '0987654321', '456 Oak Avenue', 'customer2', 'temporary'),
(3, 'Md. Israfil Joardar', 'joarderisrafil11@gmail.com', '019176726373', 'uttara', 'isra', '$2y$10$7es0iEO8tWiypaGdJL4QW.xT.2aR8Z908BvITak5R9m030oHtiV3O'),
(4, 'parvin', 'skhsugsuush2@gmail.com', '009764355665', 'chuadanga', 'paru', '$2y$10$XtLDywSAs9gJ7IZwMjt8h.4H3320Ixfu4oq09kbzyco2szX46Jxnm');

-- --------------------------------------------------------

--
-- Table structure for table `dealer`
--

CREATE TABLE `dealer` (
  `Dealer_ID` int(11) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `Contact_Number` varchar(20) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `Address` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dealer`
--

INSERT INTO `dealer` (`Dealer_ID`, `Name`, `Contact_Number`, `Email`, `Address`) VALUES
(1, 'Best Cars Dealer', '1112223333', 'dealer1@example.com', '789 Pine Road'),
(2, 'AutoHub', '4445556666', 'dealer2@example.com', '101 Maple Blvd');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(4) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `customer_id`, `message`, `is_read`, `created_at`) VALUES
(1, 3, '❌ Your purchase request for Honda Civic (2019) has been REJECTED. Please contact us for more information.', 1, '2026-03-31 06:41:59'),
(2, 3, 'Your purchase request for Ford Mustang (2021) has been APPROVED! The car is now yours. Price: $0.00', 1, '2026-03-31 06:43:30'),
(3, 3, 'Your purchase request for nissan gtr (1994) has been APPROVED! The car is now yours. Price: $56,000.00', 1, '2026-03-31 06:45:22'),
(4, 4, '❌ Your purchase request for Honda Civic (2019) has been REJECTED. Please contact us for more information.', 0, '2026-03-31 06:54:16');

-- --------------------------------------------------------

--
-- Table structure for table `purchase_requests`
--

CREATE TABLE `purchase_requests` (
  `Request_ID` int(11) NOT NULL,
  `Customer_ID` int(11) NOT NULL,
  `Car_ID` int(11) NOT NULL,
  `Request_Date` date NOT NULL DEFAULT curdate(),
  `Status` enum('Pending','Approved','Rejected') NOT NULL DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `purchase_requests`
--

INSERT INTO `purchase_requests` (`Request_ID`, `Customer_ID`, `Car_ID`, `Request_Date`, `Status`) VALUES
(4, 3, 1, '2026-03-31', 'Rejected'),
(5, 3, 2, '2026-03-31', 'Approved'),
(6, 3, 3, '2026-03-31', 'Approved'),
(7, 3, 3, '2026-03-31', 'Approved'),
(8, 3, 2, '2026-03-31', 'Rejected'),
(9, 3, 5, '2026-03-31', 'Approved'),
(10, 4, 2, '2026-03-31', 'Rejected');

-- --------------------------------------------------------

--
-- Table structure for table `transaction`
--

CREATE TABLE `transaction` (
  `Transaction_ID` int(11) NOT NULL,
  `Car_ID` int(11) NOT NULL,
  `Customer_ID` int(11) NOT NULL,
  `Dealer_ID` int(11) NOT NULL,
  `Date_of_Sale` date NOT NULL,
  `Sale_Price` decimal(10,2) NOT NULL,
  `Payment_Method` enum('Cash','Loan','Credit') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaction`
--

INSERT INTO `transaction` (`Transaction_ID`, `Car_ID`, `Customer_ID`, `Dealer_ID`, `Date_of_Sale`, `Sale_Price`, `Payment_Method`) VALUES
(1, 1, 3, 1, '2026-03-31', 0.00, 'Cash'),
(2, 1, 3, 1, '2026-03-31', 0.00, 'Cash'),
(3, 1, 3, 1, '2026-03-31', 0.00, 'Cash'),
(4, 1, 3, 1, '2026-03-31', 0.00, 'Cash'),
(5, 1, 3, 1, '2026-03-31', 0.00, 'Cash'),
(6, 3, 3, 1, '2026-03-31', 0.00, 'Cash'),
(7, 2, 3, 1, '2026-03-31', 0.00, 'Cash'),
(8, 3, 3, 2, '2026-03-31', 67886524.00, 'Loan'),
(9, 3, 3, 1, '2026-03-31', 0.00, 'Cash'),
(10, 5, 3, 1, '2026-03-31', 56000.00, 'Cash');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','customer') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
(2, 'customer', '$2y$10$yJv1G0Q6G1XmYDiXykBNVOTQmUjqhmw9Zh7F1U1KZpXTcTQn2dD9e', 'customer'),
(3, 'admin1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
(4, 'customer1', '$2y$10$6kn3j/JG2wWAw/4vV1pyHeR2pNVh9DsbDpWn1tR0BzvXw7yFBdlB2', 'customer'),
(5, 'isra', '$2y$10$7es0iEO8tWiypaGdJL4QW.xT.2aR8Z908BvITak5R9m030oHtiV3O', 'customer'),
(6, 'paru', '$2y$10$XtLDywSAs9gJ7IZwMjt8h.4H3320Ixfu4oq09kbzyco2szX46Jxnm', 'customer');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `car`
--
ALTER TABLE `car`
  ADD PRIMARY KEY (`Car_ID`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`Customer_ID`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `dealer`
--
ALTER TABLE `dealer`
  ADD PRIMARY KEY (`Dealer_ID`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `purchase_requests`
--
ALTER TABLE `purchase_requests`
  ADD PRIMARY KEY (`Request_ID`),
  ADD KEY `Customer_ID` (`Customer_ID`),
  ADD KEY `Car_ID` (`Car_ID`);

--
-- Indexes for table `transaction`
--
ALTER TABLE `transaction`
  ADD PRIMARY KEY (`Transaction_ID`),
  ADD KEY `Car_ID` (`Car_ID`),
  ADD KEY `Customer_ID` (`Customer_ID`),
  ADD KEY `Dealer_ID` (`Dealer_ID`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `car`
--
ALTER TABLE `car`
  MODIFY `Car_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `Customer_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `dealer`
--
ALTER TABLE `dealer`
  MODIFY `Dealer_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `purchase_requests`
--
ALTER TABLE `purchase_requests`
  MODIFY `Request_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `transaction`
--
ALTER TABLE `transaction`
  MODIFY `Transaction_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customer` (`Customer_ID`);

--
-- Constraints for table `purchase_requests`
--
ALTER TABLE `purchase_requests`
  ADD CONSTRAINT `purchase_requests_ibfk_1` FOREIGN KEY (`Customer_ID`) REFERENCES `customer` (`Customer_ID`),
  ADD CONSTRAINT `purchase_requests_ibfk_2` FOREIGN KEY (`Car_ID`) REFERENCES `car` (`Car_ID`);

--
-- Constraints for table `transaction`
--
ALTER TABLE `transaction`
  ADD CONSTRAINT `transaction_ibfk_1` FOREIGN KEY (`Car_ID`) REFERENCES `car` (`Car_ID`),
  ADD CONSTRAINT `transaction_ibfk_2` FOREIGN KEY (`Customer_ID`) REFERENCES `customer` (`Customer_ID`),
  ADD CONSTRAINT `transaction_ibfk_3` FOREIGN KEY (`Dealer_ID`) REFERENCES `dealer` (`Dealer_ID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
