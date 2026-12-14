-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 14, 2026 at 10:28 AM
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
-- Database: `db_kopi_senja`
--

-- --------------------------------------------------------

--
-- Table structure for table `detail_transaksis`
--

CREATE TABLE `detail_transaksis` (
  `id` int(11) NOT NULL,
  `transaksi_id` int(11) NOT NULL,
  `menu_id` int(11) NOT NULL,
  `harga_satuan` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `subtotal` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detail_transaksis`
--

INSERT INTO `detail_transaksis` (`id`, `transaksi_id`, `menu_id`, `harga_satuan`, `jumlah`, `subtotal`) VALUES
(3, 2, 1, 18000, 1, 18000),
(4, 2, 4, 20000, 1, 20000),
(5, 3, 5, 16000, 2, 32000),
(6, 3, 2, 15000, 1, 15000),
(7, 3, 6, 14000, 1, 14000),
(8, 4, 5, 16000, 5, 80000),
(9, 5, 3, 22000, 1, 22000),
(10, 5, 1, 18000, 2, 36000),
(11, 6, 4, 20000, 1, 20000),
(12, 7, 2, 15000, 1, 15000),
(13, 7, 5, 16000, 1, 16000),
(14, 7, 6, 14000, 1, 14000),
(15, 8, 8, 32000, 1, 32000),
(16, 8, 9, 18000, 1, 18000),
(17, 8, 1, 18000, 1, 18000),
(18, 9, 6, 14000, 1, 14000),
(19, 9, 2, 15000, 1, 15000),
(20, 9, 3, 22000, 1, 22000),
(21, 9, 14, 32000, 1, 32000),
(22, 9, 10, 15000, 1, 15000),
(23, 9, 9, 18000, 1, 18000);

-- --------------------------------------------------------

--
-- Table structure for table `menus`
--

CREATE TABLE `menus` (
  `id` int(11) NOT NULL,
  `nama_menu` varchar(100) NOT NULL,
  `kategori` enum('Kopi','Non-Kopi','Makanan') NOT NULL,
  `harga` int(11) NOT NULL,
  `stok` int(11) NOT NULL,
  `gambar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menus`
--

INSERT INTO `menus` (`id`, `nama_menu`, `kategori`, `harga`, `stok`, `gambar`) VALUES
(1, 'Kopi Susu Senja', 'Kopi', 18000, 21, 'menu_1797238421_0cbba16d.jpg'),
(2, 'Americano', 'Kopi', 15000, 16, 'menu_1797238412_8a226b35.jpg'),
(3, 'Matcha Latte', 'Non-Kopi', 22000, 13, 'menu_1797239147_1fffa8fe.jpg'),
(4, 'Red Velvet', 'Non-Kopi', 20000, 12, 'menu_1797238374_117866f1.jpg'),
(5, 'Croissant Butter', 'Makanan', 16000, 9, 'menu_1797238363_c04c8601.jpg'),
(6, 'Kentang Goreng', 'Makanan', 14000, 15, 'menu_1797238352_f60fc241.jpg'),
(7, 'Chocolate Cake', 'Makanan', 24000, 16, 'menu_1797238576_dfacaf3a.jpg'),
(8, 'Dimsum', 'Makanan', 32000, 19, 'menu_1797238811_10d84b88.jpg'),
(9, 'Tteokbokki', 'Makanan', 18000, 24, 'menu_1797238993_961aa6b1.jpg'),
(10, 'Pangsit', 'Makanan', 15000, 14, 'menu_1797239020_fadb0a06.jpg'),
(11, 'Lemon Ice', 'Non-Kopi', 12000, 20, 'menu_1797239089_05ce6d8f.jpg'),
(12, 'Strawberry Matcha', 'Non-Kopi', 24000, 12, 'menu_1797239201_eae10526.jpg'),
(13, 'Kopi Hitam', 'Kopi', 10000, 30, 'menu_1797239316_b69c9eb5.jpg'),
(14, 'Chocolate Tiramisu Cake', 'Makanan', 32000, 14, 'menu_1797239401_54841242.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

CREATE TABLE `transaksi` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `kode_transaksi` varchar(20) NOT NULL,
  `nama_pelanggan` varchar(100) NOT NULL,
  `total_bayar` int(11) NOT NULL,
  `tanggal_transaksi` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaksi`
--

INSERT INTO `transaksi` (`id`, `user_id`, `kode_transaksi`, `nama_pelanggan`, `total_bayar`, `tanggal_transaksi`) VALUES
(2, NULL, 'KKS-20261207-001', 'Fathiyah Rahmah', 38000, '2026-12-07 18:52:06'),
(3, NULL, 'KKS-20261207-002', 'Kageyama Tobio', 61000, '2026-12-07 19:05:14'),
(4, NULL, 'KKS-20261207-003', 'Naruto Uzumaki', 80000, '2026-12-07 19:07:11'),
(5, NULL, 'KKS-20261207-004', 'Naruto', 58000, '2026-12-07 19:24:47'),
(6, 3, 'KKS-20261214-001', 'Lily', 20000, '2026-12-14 15:46:22'),
(7, 2, 'KKS-20261214-002', 'Zoro', 45000, '2026-12-14 16:11:42'),
(8, 3, 'KKS-20261214-003', 'Zhafier', 68000, '2026-12-14 16:12:44'),
(9, 1, 'KKS-20261214-004', 'Chibi Chan', 116000, '2026-12-14 16:14:11');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('owner','admin','kasir') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama_lengkap`, `username`, `password`, `role`, `created_at`) VALUES
(1, 'Owner Kopi Senja', 'owner', '$2y$10$tPCRnHYox1ZEd5nYVzcMXOFk0M9TZj/d8ms1Yc4yaotwCLeiYFVZG', 'owner', '2026-12-14 08:15:33'),
(2, 'Admin Operasional', 'admin', '$2y$10$S/raXAcqorG6hjEhE1d5OuG4r/y26ZNntotq0uwMSR6k6wcpBXRr2', 'admin', '2026-12-14 08:15:33'),
(3, 'Kasir Senja', 'kasir', '$2y$10$BgjYYY9fI4CeIlsc5qRfIuInp2nVX/RwtUAsF6QEvfDbk0aX1gkGe', 'kasir', '2026-12-14 08:15:33');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `detail_transaksis`
--
ALTER TABLE `detail_transaksis`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transaksi_id` (`transaksi_id`),
  ADD KEY `menu_id` (`menu_id`);

--
-- Indexes for table `menus`
--
ALTER TABLE `menus`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_transaksi` (`kode_transaksi`),
  ADD KEY `fk_transaksi_user` (`user_id`);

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
-- AUTO_INCREMENT for table `detail_transaksis`
--
ALTER TABLE `detail_transaksis`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `menus`
--
ALTER TABLE `menus`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_transaksis`
--
ALTER TABLE `detail_transaksis`
  ADD CONSTRAINT `detail_transaksis_ibfk_1` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `detail_transaksis_ibfk_2` FOREIGN KEY (`menu_id`) REFERENCES `menus` (`id`);

--
-- Constraints for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `fk_transaksi_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
