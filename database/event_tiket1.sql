-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 01, 2026 at 03:07 PM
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
-- Database: `event_tiket1`
--

-- --------------------------------------------------------

--
-- Table structure for table `attendee`
--

CREATE TABLE `attendee` (
  `id_attendee` int(11) NOT NULL,
  `id_detail` int(11) NOT NULL,
  `kode_tiket` varchar(50) NOT NULL,
  `status_checkin` enum('belum','sudah') DEFAULT 'belum',
  `waktu_checkin` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendee`
--

INSERT INTO `attendee` (`id_attendee`, `id_detail`, `kode_tiket`, `status_checkin`, `waktu_checkin`) VALUES
(1, 1, 'TIK-D05680', 'sudah', '2026-05-30 21:35:21'),
(2, 1, 'TIK-D07047', 'sudah', '2026-05-28 21:45:56'),
(3, 2, 'TIK-89B838', 'sudah', '2026-05-30 21:46:20'),
(4, 2, 'TIK-89C2C4', 'sudah', '2026-05-30 21:29:29'),
(5, 3, 'TIK-B1BA64', 'sudah', '2026-05-30 21:54:35'),
(6, 3, 'TIK-B1C603', 'belum', NULL),
(7, 4, 'TIK-342A6A', 'belum', NULL),
(8, 4, 'TIK-34382B', 'belum', NULL),
(9, 25, 'TIK-6520AB', 'sudah', '2026-06-01 17:14:00'),
(10, 25, 'TIK-48A2C8', 'sudah', '2026-06-01 17:14:41');

-- --------------------------------------------------------

--
-- Table structure for table `event`
--

CREATE TABLE `event` (
  `id_event` int(11) NOT NULL,
  `nama_event` varchar(150) NOT NULL,
  `tanggal` date NOT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `gambar_event` varchar(255) DEFAULT NULL,
  `id_venue` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `event`
--

INSERT INTO `event` (`id_event`, `nama_event`, `tanggal`, `tanggal_selesai`, `jam_mulai`, `jam_selesai`, `deskripsi`, `gambar_event`, `id_venue`) VALUES
(8, 'tenxi', '2026-05-07', NULL, '16:55:00', '13:59:00', 'konserrrrrrr eaaaa', '1779864758_pic5.jpg', 5),
(9, 'The Milo Konser', '2026-05-25', NULL, '19:01:00', '21:20:00', 'rorr', '1779866229_pic8.jpg', 3),
(10, 'The Milo Konser', '2026-05-25', NULL, '20:22:00', '14:26:00', 'asikkk the milo', '1779866579_pic2.jpg', 3),
(11, 'Teletubies', '2026-05-30', NULL, '00:53:00', '00:54:00', 'a', '1780152633_teletubies.jpg', 8);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id_order` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `tanggal_order` datetime NOT NULL,
  `total` int(11) NOT NULL,
  `status` enum('pending','paid','cancel') DEFAULT 'pending',
  `id_voucher` int(11) DEFAULT NULL,
  `bukti_bayar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id_order`, `id_user`, `tanggal_order`, `total`, `status`, `id_voucher`, `bukti_bayar`) VALUES
(1, 3, '2026-05-27 18:46:45', 300000, 'pending', NULL, NULL),
(2, 3, '2026-05-27 18:47:00', 260000, 'pending', NULL, NULL),
(3, 3, '2026-05-27 18:47:49', 150000, 'pending', NULL, NULL),
(4, 3, '2026-05-27 19:06:37', 298000, 'pending', 8, NULL),
(5, 3, '2026-05-27 19:08:56', 300000, 'pending', NULL, NULL),
(6, 3, '2026-05-27 19:10:51', 300000, 'pending', NULL, NULL),
(7, 3, '2026-05-27 19:13:55', 300000, '', NULL, '1779884046_richb.png'),
(8, 3, '2026-05-27 19:18:04', 450000, '', NULL, '1779884294_cheese-crackling-1.webp'),
(9, 5, '2026-05-27 19:28:54', 300000, '', NULL, '1779884946_pic9.jpg'),
(10, 5, '2026-05-27 19:29:50', 130000, 'pending', NULL, NULL),
(11, 5, '2026-05-28 20:56:08', 750000, '', NULL, '1779976576_teletubies.jpg'),
(12, 5, '2026-05-28 21:19:56', 300000, '', NULL, '1779978007_teletubies.jpg'),
(13, 5, '2026-05-28 21:21:55', 14850000, '', NULL, '1779978330_teletubies.jpg'),
(14, 5, '2026-05-28 21:33:00', 1050000, '', NULL, '1779978966_teletubies.jpg'),
(15, 5, '2026-05-28 21:36:58', 600000, '', NULL, '1779979024_teletubies.jpg'),
(16, 5, '2026-05-28 21:37:22', 150000, '', NULL, '1779979046_teletubies.jpg'),
(17, 5, '2026-05-28 21:54:54', 260000, 'pending', NULL, NULL),
(18, 5, '2026-05-28 21:54:59', 260000, 'pending', NULL, NULL),
(19, 5, '2026-05-28 22:04:46', 750000, 'pending', NULL, NULL),
(20, 5, '2026-05-30 21:36:59', 300000, '', NULL, '1780151830_teletubies.jpg'),
(21, 5, '2026-05-30 21:45:09', 450000, '', NULL, '1780152316_teletubies.jpg'),
(22, 5, '2026-05-30 21:52:23', 10000, '', NULL, '1780152781_teletubies.jpg'),
(23, 5, '2026-05-30 21:53:41', 20000, '', NULL, '1780152827_teletubies.jpg'),
(24, 5, '2026-05-30 21:56:02', 90000, '', NULL, '1780152971_teletubies.jpg'),
(25, 5, '2026-05-30 22:20:42', 1200000, '', NULL, '1780154448_teletubies.jpg'),
(27, 5, '2026-05-30 22:31:06', 900000, '', NULL, '1780155072_teletubies.jpg'),
(28, 5, '2026-05-30 22:41:31', 5010000, '', NULL, '1780155695_teletubies.jpg'),
(29, 5, '2026-06-01 17:11:21', 20000, 'paid', NULL, '1780308730_teletubies.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `order_detail`
--

CREATE TABLE `order_detail` (
  `id_detail` int(11) NOT NULL,
  `id_order` int(11) NOT NULL,
  `id_tiket` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `subtotal` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_detail`
--

INSERT INTO `order_detail` (`id_detail`, `id_order`, `id_tiket`, `qty`, `subtotal`) VALUES
(1, 4, 6, 2, 300000),
(2, 5, 6, 2, 300000),
(3, 6, 6, 2, 300000),
(4, 7, 6, 2, 300000),
(5, 8, 4, 3, 450000),
(6, 9, 6, 2, 300000),
(7, 10, 7, 1, 130000),
(8, 11, 6, 5, 750000),
(9, 12, 4, 2, 300000),
(10, 13, 6, 99, 14850000),
(11, 14, 6, 7, 1050000),
(12, 15, 6, 4, 600000),
(13, 16, 4, 1, 150000),
(14, 17, 7, 2, 260000),
(15, 18, 7, 2, 260000),
(16, 19, 4, 5, 750000),
(17, 20, 4, 2, 300000),
(18, 21, 6, 3, 450000),
(19, 22, 8, 1, 10000),
(20, 23, 8, 2, 20000),
(21, 24, 8, 9, 90000),
(22, 25, 6, 8, 1200000),
(23, 27, 6, 6, 900000),
(24, 28, 8, 501, 5010000),
(25, 29, 8, 2, 20000);

-- --------------------------------------------------------

--
-- Table structure for table `tiket`
--

CREATE TABLE `tiket` (
  `id_tiket` int(11) NOT NULL,
  `id_event` int(11) NOT NULL,
  `nama_tiket` varchar(50) NOT NULL,
  `harga` int(11) NOT NULL,
  `kuota` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tiket`
--

INSERT INTO `tiket` (`id_tiket`, `id_event`, `nama_tiket`, `harga`, `kuota`) VALUES
(4, 9, 'VVIP', 150000, 20),
(6, 8, 'Regular', 150000, 30),
(7, 9, 'VIP', 130000, 20),
(8, 11, 'VVIP', 10000, 498);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','petugas','admin') DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `nama`, `email`, `password`, `role`) VALUES
(1, 'Administrator Okta', 'admin@event.com', '$2y$10$WbEfejXU6XlyyW6YV1j/KeW7Gv16.1K7A5R6Hj7l7jFkFieA83wM.', 'admin'),
(2, 'User Reguler', 'user@event.com', '$2y$10$WbEfejXU6XlyyW6YV1j/KeW7Gv16.1K7A5R6Hj7l7jFkFieA83wM.', 'user'),
(3, 'oktaniaa', 'oktaniaa@gmail.com', '$2y$10$X06QGH3tRm7vkFczjvT8ne4k/AHPIb2IF/uYCy06qOD2Jb1/uriga', 'user'),
(4, 'admin', 'admin@gmail.com', '$2y$10$d9tT7FTgpId0kwUmVtayie.inzcPfQLOu82AlUiIPmfktr4END07C', 'admin'),
(5, 'zahra', 'zahra@gmail.com', '$2y$10$6fsc3ofdc0qFkTABPk8nwONGU4JBbFbxpG9WHtMjPWQnnS5muqV7.', 'user');

-- --------------------------------------------------------

--
-- Table structure for table `venue`
--

CREATE TABLE `venue` (
  `id_venue` int(11) NOT NULL,
  `nama_venue` varchar(100) NOT NULL,
  `alamat` text NOT NULL,
  `kapasitas` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `venue`
--

INSERT INTO `venue` (`id_venue`, `nama_venue`, `alamat`, `kapasitas`) VALUES
(3, 'Magelang Center Utara', 'Jl. Pegangsaan Timur', 600),
(5, 'Yogyakarta BallRoom', 'Gunung Kidul', 1000),
(6, 'Borobudur Ballroom', 'Jl. Mendhut', 400),
(8, 'bandung', 'bdg', 400);

-- --------------------------------------------------------

--
-- Table structure for table `voucher`
--

CREATE TABLE `voucher` (
  `id_voucher` int(11) NOT NULL,
  `kode_voucher` varchar(20) NOT NULL,
  `potongan` int(11) NOT NULL,
  `kuota` int(11) NOT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `voucher`
--

INSERT INTO `voucher` (`id_voucher`, `kode_voucher`, `potongan`, `kuota`, `status`) VALUES
(1, 'DISK0N1', 2000, 3, 'aktif'),
(8, 'KUO74', 2000, 3, 'aktif');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendee`
--
ALTER TABLE `attendee`
  ADD PRIMARY KEY (`id_attendee`),
  ADD UNIQUE KEY `kode_tiket` (`kode_tiket`),
  ADD KEY `id_detail` (`id_detail`);

--
-- Indexes for table `event`
--
ALTER TABLE `event`
  ADD PRIMARY KEY (`id_event`),
  ADD KEY `id_venue` (`id_venue`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id_order`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_voucher` (`id_voucher`);

--
-- Indexes for table `order_detail`
--
ALTER TABLE `order_detail`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `id_order` (`id_order`),
  ADD KEY `id_ticket` (`id_tiket`);

--
-- Indexes for table `tiket`
--
ALTER TABLE `tiket`
  ADD PRIMARY KEY (`id_tiket`),
  ADD KEY `id_event` (`id_event`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `venue`
--
ALTER TABLE `venue`
  ADD PRIMARY KEY (`id_venue`);

--
-- Indexes for table `voucher`
--
ALTER TABLE `voucher`
  ADD PRIMARY KEY (`id_voucher`),
  ADD UNIQUE KEY `kode_voucher` (`kode_voucher`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendee`
--
ALTER TABLE `attendee`
  MODIFY `id_attendee` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `event`
--
ALTER TABLE `event`
  MODIFY `id_event` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id_order` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `order_detail`
--
ALTER TABLE `order_detail`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `tiket`
--
ALTER TABLE `tiket`
  MODIFY `id_tiket` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `venue`
--
ALTER TABLE `venue`
  MODIFY `id_venue` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `voucher`
--
ALTER TABLE `voucher`
  MODIFY `id_voucher` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attendee`
--
ALTER TABLE `attendee`
  ADD CONSTRAINT `attendee_ibfk_1` FOREIGN KEY (`id_detail`) REFERENCES `order_detail` (`id_detail`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `event`
--
ALTER TABLE `event`
  ADD CONSTRAINT `event_ibfk_1` FOREIGN KEY (`id_venue`) REFERENCES `venue` (`id_venue`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`id_voucher`) REFERENCES `voucher` (`id_voucher`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `order_detail`
--
ALTER TABLE `order_detail`
  ADD CONSTRAINT `order_detail_ibfk_1` FOREIGN KEY (`id_order`) REFERENCES `orders` (`id_order`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `order_detail_ibfk_2` FOREIGN KEY (`id_tiket`) REFERENCES `tiket` (`id_tiket`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tiket`
--
ALTER TABLE `tiket`
  ADD CONSTRAINT `tiket_ibfk_1` FOREIGN KEY (`id_event`) REFERENCES `event` (`id_event`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
