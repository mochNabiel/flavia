-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jan 10, 2026 at 07:03 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `flavia1`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'admin', '$2y$10$BTn.qTrJ3rwguENoKh3pfOjROH4mX7yJhCaMx39qRUF/xIMsh3L22');

-- --------------------------------------------------------

--
-- Table structure for table `bahan_options`
--

CREATE TABLE `bahan_options` (
  `id` int(11) NOT NULL,
  `nama` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bahan_options`
--

INSERT INTO `bahan_options` (`id`, `nama`) VALUES
(1, 'Milano'),
(2, 'Drifit'),
(3, 'Jacquard'),
(7, 'Embos');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `nohp` varchar(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `nama`, `email`, `nohp`, `created_at`) VALUES
(1, 'Nabiel', 'nabiel@gmail.com', '+6278358938979', '2026-01-02 03:37:06'),
(2, 'Nabiel', 'nabiel@gmail.com', '+62872390823', '2026-01-02 03:45:32'),
(3, 'Nabiel', 'nabiel.2@smaasbsolo.sch.id', '+62872390823', '2026-01-02 03:49:04'),
(4, 'Fendra', 'fendra@gmail.com', '+6287878230980', '2026-01-03 02:25:49'),
(5, 'Eko Patrio', 'persis@gmail.com', '+6287878230980', '2026-01-03 02:35:41'),
(6, 'Hamid', 'hamid@gmail.com', '+6282223110678', '2026-01-03 07:02:43');

-- --------------------------------------------------------

--
-- Table structure for table `kerah_options`
--

CREATE TABLE `kerah_options` (
  `id` int(11) NOT NULL,
  `nama` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kerah_options`
--

INSERT INTO `kerah_options` (`id`, `nama`) VALUES
(1, 'O-Neck'),
(2, 'V-Neck'),
(3, 'Kerah Shanghai');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `invoice` varchar(20) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `nama_tim` varchar(100) NOT NULL,
  `jumlah_jersey` int(11) NOT NULL,
  `bahan_id` int(11) NOT NULL,
  `pola_id` int(11) NOT NULL,
  `kerah_id` int(11) NOT NULL,
  `catatan` text DEFAULT NULL,
  `total_harga` decimal(12,2) DEFAULT 0.00,
  `dp` decimal(12,2) DEFAULT 0.00,
  `sisa` decimal(12,2) GENERATED ALWAYS AS (`total_harga` - `dp`) STORED,
  `status_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_completed` tinyint(1) DEFAULT 0,
  `completed_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `invoice`, `customer_id`, `nama_tim`, `jumlah_jersey`, `bahan_id`, `pola_id`, `kerah_id`, `catatan`, `total_harga`, `dp`, `status_id`, `created_at`, `is_completed`, `completed_at`) VALUES
(3, 'FLV-20260102-001', 3, 'jkosdjfokdjmg', 12, 1, 2, 2, '', 2000000.00, 0.00, 5, '2026-01-02 03:50:50', 0, NULL),
(4, 'FLV-20260102-002', 2, 'Joko', 25, 2, 1, 1, '', 3000000.00, 3000000.00, 10, '2026-01-02 03:56:34', 1, '2026-01-02 13:58:45'),
(5, 'FLV-20260103-001', 4, 'GabutFC', 35, 2, 1, 3, '', 0.00, 0.00, 3, '2026-01-03 02:25:49', 0, NULL),
(6, 'FLV-20260103-002', 5, 'Persis Solo', 52, 1, 2, 2, '', 0.00, 0.00, 1, '2026-01-03 02:35:41', 0, NULL),
(7, 'FLV-20260103-003', 6, 'Hamid FC', 11, 2, 1, 1, '', 3200000.00, 3200000.00, 10, '2026-01-03 07:02:43', 1, '2026-01-03 14:04:11');

-- --------------------------------------------------------

--
-- Table structure for table `order_status_log`
--

CREATE TABLE `order_status_log` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `status_id` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_status_log`
--

INSERT INTO `order_status_log` (`id`, `order_id`, `status_id`, `created_at`) VALUES
(1, 3, 2, '2026-01-02 13:11:34'),
(2, 3, 4, '2026-01-02 13:11:47'),
(3, 4, 4, '2026-01-02 13:14:52'),
(4, 4, 10, '2026-01-02 13:22:21'),
(5, 3, 5, '2026-01-03 09:23:40'),
(6, 5, 1, '2026-01-03 09:25:49'),
(7, 5, 2, '2026-01-03 09:26:19'),
(8, 5, 3, '2026-01-03 09:32:50'),
(9, 6, 1, '2026-01-03 09:35:41'),
(10, 7, 1, '2026-01-03 14:02:43'),
(11, 7, 2, '2026-01-03 14:03:30'),
(12, 7, 10, '2026-01-03 14:04:05');

-- --------------------------------------------------------

--
-- Table structure for table `order_status_options`
--

CREATE TABLE `order_status_options` (
  `id` int(11) NOT NULL,
  `nama` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_status_options`
--

INSERT INTO `order_status_options` (`id`, `nama`) VALUES
(1, 'Menunggu Konfirmasi'),
(2, 'Desain'),
(3, 'Layout'),
(4, 'Printing'),
(5, 'Press'),
(6, 'Potong Pola'),
(7, 'Quality Control'),
(8, 'Jahit'),
(9, 'Packing'),
(10, 'Jersey Siap');

-- --------------------------------------------------------

--
-- Table structure for table `pola_options`
--

CREATE TABLE `pola_options` (
  `id` int(11) NOT NULL,
  `nama` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pola_options`
--

INSERT INTO `pola_options` (`id`, `nama`) VALUES
(1, 'Basic Cut'),
(2, 'Raglan Cut'),
(5, 'Wolf Cut'),
(6, 'Coba coba');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `bahan_options`
--
ALTER TABLE `bahan_options`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`,`nohp`);

--
-- Indexes for table `kerah_options`
--
ALTER TABLE `kerah_options`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `invoice` (`invoice`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `bahan_id` (`bahan_id`),
  ADD KEY `pola_id` (`pola_id`),
  ADD KEY `kerah_id` (`kerah_id`),
  ADD KEY `status_id` (`status_id`);

--
-- Indexes for table `order_status_log`
--
ALTER TABLE `order_status_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `status_id` (`status_id`);

--
-- Indexes for table `order_status_options`
--
ALTER TABLE `order_status_options`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pola_options`
--
ALTER TABLE `pola_options`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `bahan_options`
--
ALTER TABLE `bahan_options`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `kerah_options`
--
ALTER TABLE `kerah_options`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `order_status_log`
--
ALTER TABLE `order_status_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `order_status_options`
--
ALTER TABLE `order_status_options`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `pola_options`
--
ALTER TABLE `pola_options`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`),
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`bahan_id`) REFERENCES `bahan_options` (`id`),
  ADD CONSTRAINT `orders_ibfk_3` FOREIGN KEY (`pola_id`) REFERENCES `pola_options` (`id`),
  ADD CONSTRAINT `orders_ibfk_4` FOREIGN KEY (`kerah_id`) REFERENCES `kerah_options` (`id`),
  ADD CONSTRAINT `orders_ibfk_5` FOREIGN KEY (`status_id`) REFERENCES `order_status_options` (`id`);

--
-- Constraints for table `order_status_log`
--
ALTER TABLE `order_status_log`
  ADD CONSTRAINT `order_status_log_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_status_log_ibfk_2` FOREIGN KEY (`status_id`) REFERENCES `order_status_options` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
