-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 08, 2026 at 01:07 AM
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
-- Database: `db_evote`
--

-- --------------------------------------------------------

--
-- Table structure for table `blockchain_ledger`
--

CREATE TABLE `blockchain_ledger` (
  `id` int(11) NOT NULL,
  `block_index` int(11) NOT NULL,
  `timestamp` datetime NOT NULL,
  `vote_data` text NOT NULL,
  `previous_hash` varchar(64) NOT NULL,
  `current_hash` varchar(64) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blockchain_ledger`
--

INSERT INTO `blockchain_ledger` (`id`, `block_index`, `timestamp`, `vote_data`, `previous_hash`, `current_hash`) VALUES
(1, 0, '2026-03-08 00:07:21', 'Genesis Block - Election Started', '0', 'b09f4ce907b9b438f064d68e69aeb7d4e2788bf8faa374d530055811c2703b26'),
(2, 1, '2026-03-08 00:07:21', '{\"voter_id\":\"251611\",\"candidate\":\"Candidate A\"}', 'b09f4ce907b9b438f064d68e69aeb7d4e2788bf8faa374d530055811c2703b26', '4e4a8cc267ce9da80e1d04ff7b24a2d684d71d3b4ca42a078df9b3bef577c2c9'),
(3, 2, '2026-03-08 00:14:22', '{\"voter_id\":\"251610\",\"candidate\":\"Candidate C\"}', '4e4a8cc267ce9da80e1d04ff7b24a2d684d71d3b4ca42a078df9b3bef577c2c9', '55d745dc37827fdee1f6d1769fd9a7f0c10c5cb7fba97f1ff0876c8da0c1c3fb');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `blockchain_ledger`
--
ALTER TABLE `blockchain_ledger`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `blockchain_ledger`
--
ALTER TABLE `blockchain_ledger`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
