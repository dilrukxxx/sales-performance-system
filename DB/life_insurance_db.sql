-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 20, 2025 at 09:33 PM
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
-- Database: `life_insurance_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `branches`
--

CREATE TABLE `branches` (
  `BranchCode` varchar(10) NOT NULL,
  `BranchName` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `branches`
--

INSERT INTO `branches` (`BranchCode`, `BranchName`) VALUES
('KB-01', 'Kesbewa First Banch');

-- --------------------------------------------------------

--
-- Table structure for table `policies`
--

CREATE TABLE `policies` (
  `PolicyNumber` varchar(20) NOT NULL,
  `FirstSaleAgentCode` int(5) DEFAULT NULL,
  `CreateDate` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `policies`
--

INSERT INTO `policies` (`PolicyNumber`, `FirstSaleAgentCode`, `CreateDate`) VALUES
('PQL-100', 40001, '2025-11-20'),
('TL-SALE-001', 30001, '2025-11-20'),
('TL-SALE-002', 30001, '2025-11-20');

-- --------------------------------------------------------

--
-- Table structure for table `salesforce`
--

CREATE TABLE `salesforce` (
  `AgentCode` int(5) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `Role` enum('Branch Manager','Sales Supervisor','Team Leader','Sales Agent','LIA','Cashier') NOT NULL,
  `BranchCode` varchar(10) DEFAULT NULL,
  `ReportsToAgentCode` int(5) DEFAULT NULL,
  `Name` varchar(100) DEFAULT NULL,
  `Status` enum('Active','Resigned') NOT NULL DEFAULT 'Active',
  `JoinedDate` date DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `salesforce`
--

INSERT INTO `salesforce` (`AgentCode`, `Password`, `Role`, `BranchCode`, `ReportsToAgentCode`, `Name`, `Status`, `JoinedDate`) VALUES
(10001, 'pass123', 'Branch Manager', 'KB-01', NULL, 'Manager Mary', 'Active', '2025-11-21'),
(20001, 'pass123', 'Sales Supervisor', 'KB-01', 10001, 'Supervisor Sam', 'Active', '2025-11-21'),
(20002, 'pass123', 'Sales Supervisor', 'KB-01', 10001, 'Supervisor Sarah', 'Active', '2025-11-21'),
(30001, 'pass123', 'Team Leader', 'KB-01', 20001, 'Leader Leon', 'Active', '2025-11-21'),
(30002, 'pass123', 'Team Leader', 'KB-01', 20002, 'Leader Luke', 'Active', '2025-11-21'),
(40001, 'pass123', 'Sales Agent', 'KB-01', 30001, 'Agent Alice', 'Active', '2025-11-21'),
(40002, 'pass123', 'Sales Agent', 'KB-01', 30002, 'Agent Bob', 'Active', '2025-11-21'),
(50001, 'pass123', 'LIA', 'KB-01', 10001, 'Advisor Adam', 'Active', '2025-11-21'),
(90001, 'pass123', 'Cashier', 'KB-01', 10001, 'Cashier Chris', 'Active', '2025-11-21');

-- --------------------------------------------------------

--
-- Table structure for table `sales_invoices`
--

CREATE TABLE `sales_invoices` (
  `InvoiceID` int(11) NOT NULL,
  `InvoiceDate` date NOT NULL,
  `PolicyNumber` varchar(20) NOT NULL,
  `PremiumAmount` decimal(10,2) NOT NULL,
  `PaymentFrequent` enum('Monthly','Quarter','By Annual','Annual') DEFAULT NULL,
  `CashHandedOverDate` date DEFAULT NULL,
  `AgentSignature` tinyint(1) DEFAULT 0,
  `SalesAgentCode` int(5) DEFAULT NULL,
  `TeamLeaderCode` int(5) DEFAULT NULL,
  `SupervisorCode` int(5) DEFAULT NULL,
  `BranchCode` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sales_invoices`
--

INSERT INTO `sales_invoices` (`InvoiceID`, `InvoiceDate`, `PolicyNumber`, `PremiumAmount`, `PaymentFrequent`, `CashHandedOverDate`, `AgentSignature`, `SalesAgentCode`, `TeamLeaderCode`, `SupervisorCode`, `BranchCode`) VALUES
(1, '2025-11-20', 'PQL-100', 10000.00, 'Monthly', '2025-11-20', 1, 40001, 30001, 20001, 'KB-01'),
(2, '2025-11-20', 'TL-SALE-001', 25000.00, 'Monthly', '2025-11-20', 1, NULL, 30001, 20001, 'KB-01'),
(3, '2025-11-20', 'TL-SALE-002', 20000.00, 'Monthly', '2025-11-20', 1, NULL, 30001, 20001, 'KB-01');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `branches`
--
ALTER TABLE `branches`
  ADD PRIMARY KEY (`BranchCode`);

--
-- Indexes for table `policies`
--
ALTER TABLE `policies`
  ADD PRIMARY KEY (`PolicyNumber`),
  ADD KEY `FirstSaleAgentCode` (`FirstSaleAgentCode`);

--
-- Indexes for table `salesforce`
--
ALTER TABLE `salesforce`
  ADD PRIMARY KEY (`AgentCode`),
  ADD KEY `BranchCode` (`BranchCode`),
  ADD KEY `ReportsToAgentCode` (`ReportsToAgentCode`);

--
-- Indexes for table `sales_invoices`
--
ALTER TABLE `sales_invoices`
  ADD PRIMARY KEY (`InvoiceID`),
  ADD KEY `PolicyNumber` (`PolicyNumber`),
  ADD KEY `SalesAgentCode` (`SalesAgentCode`),
  ADD KEY `TeamLeaderCode` (`TeamLeaderCode`),
  ADD KEY `SupervisorCode` (`SupervisorCode`),
  ADD KEY `BranchCode` (`BranchCode`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `sales_invoices`
--
ALTER TABLE `sales_invoices`
  MODIFY `InvoiceID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `policies`
--
ALTER TABLE `policies`
  ADD CONSTRAINT `policies_ibfk_1` FOREIGN KEY (`FirstSaleAgentCode`) REFERENCES `salesforce` (`AgentCode`);

--
-- Constraints for table `salesforce`
--
ALTER TABLE `salesforce`
  ADD CONSTRAINT `salesforce_ibfk_1` FOREIGN KEY (`BranchCode`) REFERENCES `branches` (`BranchCode`),
  ADD CONSTRAINT `salesforce_ibfk_2` FOREIGN KEY (`ReportsToAgentCode`) REFERENCES `salesforce` (`AgentCode`);

--
-- Constraints for table `sales_invoices`
--
ALTER TABLE `sales_invoices`
  ADD CONSTRAINT `sales_invoices_ibfk_1` FOREIGN KEY (`PolicyNumber`) REFERENCES `policies` (`PolicyNumber`),
  ADD CONSTRAINT `sales_invoices_ibfk_2` FOREIGN KEY (`SalesAgentCode`) REFERENCES `salesforce` (`AgentCode`),
  ADD CONSTRAINT `sales_invoices_ibfk_3` FOREIGN KEY (`TeamLeaderCode`) REFERENCES `salesforce` (`AgentCode`),
  ADD CONSTRAINT `sales_invoices_ibfk_4` FOREIGN KEY (`SupervisorCode`) REFERENCES `salesforce` (`AgentCode`),
  ADD CONSTRAINT `sales_invoices_ibfk_5` FOREIGN KEY (`BranchCode`) REFERENCES `branches` (`BranchCode`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
