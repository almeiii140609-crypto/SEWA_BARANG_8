-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 24, 2025 at 02:18 PM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sewa_barang`
--

-- --------------------------------------------------------

--
-- Table structure for table `tb_barang`
--

CREATE TABLE `tb_barang` (
  `id_barang` int NOT NULL,
  `nama_barang` varchar(50) NOT NULL,
  `jenis_barang` varchar(50) NOT NULL,
  `stok` int NOT NULL,
  `harga_sewa` int NOT NULL,
  `status_barang` enum('tersedia','disewa') NOT NULL,
  `deskripsi` text NOT NULL,
  `gambar` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_barang`
--

INSERT INTO `tb_barang` (`id_barang`, `nama_barang`, `jenis_barang`, `stok`, `harga_sewa`, `status_barang`, `deskripsi`, `gambar`) VALUES
(1, 'Laptop Asus A14', 'laptop', 5, 7500000, 'tersedia', 'laptop RAM 8GB, SSD 512GB', 'WhatsApp Image 2025-11-24 at 15.02.212.jpeg'),
(2, 'kamera canon EOS M50', 'kamera', 3, 8500000, 'tersedia', 'kamera mirrorles kualitas tinggi', 'WhatsApp Image 2025-11-24 at 15.02.211.jpeg'),
(3, 'proyektor epson X500', 'proyektor', 4, 6000000, 'tersedia', 'proyektor dengan resolusi tinggi', 'WhatsApp Image 2025-11-24 at 15.02.26.jpeg'),
(4, 'kursi gaming rexus', 'kursi', 6, 1200000, 'tersedia', 'kursi gaming ergonomis', 'WhatsApp Image 2025-11-24 at 15.02.29.jpeg'),
(5, 'meja belajar minimalis', 'meja', 10, 850000, 'tersedia', 'meja kayu jati minimalis', 'WhatsApp Image 2025-11-24 at 15.02.28.jpeg'),
(6, 'hp samsung A15', 'hp', 8, 3200000, 'tersedia', 'hp RAM 8GB, kamera 64MP', 'WhatsApp Image 2025-11-24 at 15.02.27.jpeg'),
(7, 'sepeda lipat polygon', 'sepeda', 5, 2500000, 'tersedia', 'sepeda lipat ringan dan kuat', 'WhatsApp Image 2025-11-24 at 15.02.24.jpeg'),
(8, 'printer canon G3020', 'printer', 3, 2100000, 'tersedia', 'printer infus cepat dan hemat', 'WhatsApp Image 2025-11-24 at 15.02.26.jpeg'),
(9, 'speaker bluetooth jbl', 'speaker', 9, 900000, 'tersedia', 'speaker portable suara jernih', 'WhatsApp Image 2025-11-24 at 15.02.23.jpeg'),
(10, ' samsung a06', 'handphone', 5, 2500000, 'tersedia', 'handphone ', 'WhatsApp Image 2025-11-24 at 14.42.48.jpeg'),
(11, 'turbofan', 'kipas portable', 3, 60000, 'tersedia', 'kipas untuk mengipasi kalo panas', 'WhatsApp Image 2025-11-24 at 17.06.08.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `tb_penyewaan`
--

CREATE TABLE `tb_penyewaan` (
  `id_sewa` int NOT NULL,
  `tanggal_sewa` date NOT NULL,
  `lama_sewa` int NOT NULL,
  `tanggal_kembali` date NOT NULL,
  `metode_pembayaran` enum('tunai','transfer','e-wallet','') NOT NULL,
  `total_bayar` int NOT NULL,
  `status_sewa` enum('disewa','selesai','terlambat','') NOT NULL,
  `denda` int NOT NULL,
  `id_user` int NOT NULL,
  `id_barang` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_penyewaan`
--

INSERT INTO `tb_penyewaan` (`id_sewa`, `tanggal_sewa`, `lama_sewa`, `tanggal_kembali`, `metode_pembayaran`, `total_bayar`, `status_sewa`, `denda`, `id_user`, `id_barang`) VALUES
(1, '2025-11-04', 3, '2025-11-07', 'transfer', 2500000, 'selesai', 0, 7, 2),
(2, '2025-11-04', 4, '2025-11-08', 'transfer', 3500000, 'disewa', 0, 6, 6),
(3, '2025-10-05', 3, '2025-10-10', 'e-wallet', 2000000, 'terlambat', 500000, 8, 7),
(4, '2025-10-27', 2, '2025-10-29', 'e-wallet', 3600000, 'disewa', 0, 5, 1),
(6, '2025-11-10', 4, '2025-11-14', 'transfer', 3600000, 'selesai', 0, 3, 8),
(7, '2025-11-01', 3, '2025-11-03', 'transfer', 3500000, 'disewa', 0, 3, 3);

-- --------------------------------------------------------

--
-- Table structure for table `tb_user`
--

CREATE TABLE `tb_user` (
  `id_user` int NOT NULL,
  `nama` varchar(25) NOT NULL,
  `username` varchar(25) NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `email` varchar(30) NOT NULL,
  `no_hp` varchar(15) NOT NULL,
  `alamat` text NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `jenis_kelamin` enum('laki-laki','perempuan') NOT NULL,
  `role` enum('admin','user') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_user`
--

INSERT INTO `tb_user` (`id_user`, `nama`, `username`, `password`, `email`, `no_hp`, `alamat`, `tanggal_lahir`, `jenis_kelamin`, `role`) VALUES
(1, 'vara', 'varaa', '$2y$10$6ulTwQU.D3OoXhaRKdpr1uP.bGevF2IyTI7QqoRJ3quz7Fnp53RGe', 'vara@gmail.com', '08123', 'jakarta', '2025-11-01', 'perempuan', 'admin'),
(2, 'zahra', 'zahra', '$2y$10$uGz4pz3q0/lS/jAisRdMPesouIYHBB4CEk1JxDxGwS3qpb2O1qufi', 'zahra@gmail.com', '0987654321', 'jakarta', '2025-11-20', 'perempuan', 'user'),
(3, 'fitri febriani ', 'fitriii', '$2y$10$O/mmWN8lGoB25zGhDr5GOOwCC8UQGVJuuhDk7KOtiQ/F5tiNip3Mi', 'fitrifeb@gmail.com', '08555', 'bandung', '2025-11-13', 'laki-laki', 'user'),
(4, 'zahra', 'zahra', '12345', 'zahra@gmail.com', '0987654321', 'jakarta', '2025-11-20', 'perempuan', 'user'),
(5, 'sahsya', 'sasya', '12345', 'sasa@gmail.com', '0823456789', 'Banten', '2017-09-05', 'laki-laki', 'user'),
(6, 'feri septian', 'feri', '$2y$10$owiYoMplegCpPdUvRrpA/eUhrSTsJHCZhigiboFTM3UHZnkX70Itq', 'pepei@gmail.com', '0812345', 'sukabumi', '2015-09-04', 'laki-laki', 'user'),
(7, 'asher', 'asher', '12345', 'asher@gmail.com', '0812345', 'bali', '2021-11-18', 'laki-laki', 'user'),
(8, 'nicky nadiefa', 'nicky', '12345', 'nicky@gmail.com', '0812345', 'bandung', '2025-11-10', 'laki-laki', 'user'),
(9, 'arkan', 'arkan', '12345', 'ar@gmail.com', '08555', 'jakata', '2017-01-24', 'laki-laki', 'user'),
(10, 'rendi', 'rohendi', '12345', 'rendi@gmail.com', '08123', 'cimahi', '2025-11-24', 'laki-laki', 'user'),
(11, 'rara', 'al', '1234', 'rraa@gmail.com', '012345', 'cimahi', '2025-11-27', 'perempuan', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tb_barang`
--
ALTER TABLE `tb_barang`
  ADD PRIMARY KEY (`id_barang`);

--
-- Indexes for table `tb_penyewaan`
--
ALTER TABLE `tb_penyewaan`
  ADD PRIMARY KEY (`id_sewa`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_user_2` (`id_user`),
  ADD KEY `id_barang_2` (`id_barang`);

--
-- Indexes for table `tb_user`
--
ALTER TABLE `tb_user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tb_barang`
--
ALTER TABLE `tb_barang`
  MODIFY `id_barang` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `tb_penyewaan`
--
ALTER TABLE `tb_penyewaan`
  MODIFY `id_sewa` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tb_user`
--
ALTER TABLE `tb_user`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tb_penyewaan`
--
ALTER TABLE `tb_penyewaan`
  ADD CONSTRAINT `tb_penyewaan_ibfk_2` FOREIGN KEY (`id_user`) REFERENCES `tb_user` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tb_penyewaan_ibfk_3` FOREIGN KEY (`id_barang`) REFERENCES `tb_barang` (`id_barang`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
