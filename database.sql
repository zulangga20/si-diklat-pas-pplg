-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 07, 2026 at 01:13 PM
-- Server version: 8.0.30
-- PHP Version: 8.3.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sidiklat`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` int NOT NULL,
  `nama_admin` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id_admin`, `nama_admin`, `username`, `password`) VALUES
(1, 'Panitia Diklat', 'admin@diklat.go.id', '$2y$10$ZWOEIKpF390Zeqnm08Bl0OCkFTAg6qK8QZm4.iwvXJU5n65gLIguG');

-- --------------------------------------------------------

--
-- Table structure for table `pelatihan`
--

CREATE TABLE `pelatihan` (
  `id_pelatihan` int NOT NULL,
  `nama_pelatihan` varchar(150) NOT NULL,
  `deskripsi` text NOT NULL,
  `jadwal_mulai` date NOT NULL,
  `jadwal_selesai` date NOT NULL,
  `kuota` int NOT NULL,
  `status_buka` enum('Buka','Tutup') DEFAULT 'Buka'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pelatihan`
--

INSERT INTO `pelatihan` (`id_pelatihan`, `nama_pelatihan`, `deskripsi`, `jadwal_mulai`, `jadwal_selesai`, `kuota`, `status_buka`) VALUES
(1, 'Desain Grafis Percetakan', 'Mempelajari dasar tata letak, tipografi, dan pengoperasian perangkat lunak desain vektor & bitmap untuk kebutuhan industri kreatif.', '2026-05-04', '2026-05-22', 20, 'Buka'),
(2, 'Digital Marketing & Sosial Media', 'Strategi pemasaran digital, optimasi konten media sosial, pengelolaan iklan daring, dan analisis performa kampanye produk.', '2026-05-11', '2026-05-29', 25, 'Buka'),
(3, 'Administrasi Perkantoran Modern', 'Pengelolaan arsip digital, korespondensi surat dinas, serta penguasaan aplikasi pengolah kata dan lembar kerja perkantoran.', '2026-06-01', '2026-06-19', 20, 'Buka');

-- --------------------------------------------------------

--
-- Table structure for table `pendaftaran`
--

CREATE TABLE `pendaftaran` (
  `id_pendaftaran` int NOT NULL,
  `no_registrasi` varchar(20) NOT NULL,
  `id_peserta` int NOT NULL,
  `id_pelatihan` int NOT NULL,
  `id_admin` int DEFAULT NULL,
  `file_ktp` varchar(255) NOT NULL,
  `file_foto` varchar(255) NOT NULL,
  `tanggal_daftar` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `status_verifikasi` enum('Menunggu','Diterima','Ditolak') DEFAULT 'Menunggu',
  `catatan_admin` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pendaftaran`
--

INSERT INTO `pendaftaran` (`id_pendaftaran`, `no_registrasi`, `id_peserta`, `id_pelatihan`, `id_admin`, `file_ktp`, `file_foto`, `tanggal_daftar`, `status_verifikasi`, `catatan_admin`) VALUES
(1, 'REG-2026-001', 1, 3, NULL, 'ktp_1234567890987654_1796647592.png', 'foto_1234567890987654_1796647592.png', '2026-12-07 12:46:32', 'Diterima', ''),
(2, 'REG-2026-002', 2, 1, NULL, 'ktp_1232213242434342_1796648633.jpg', 'foto_1232213242434342_1796648633.jpg', '2026-12-07 13:03:53', 'Menunggu', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `peserta`
--

CREATE TABLE `peserta` (
  `id_peserta` int NOT NULL,
  `nik` varchar(16) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') NOT NULL,
  `tempat_lahir` varchar(50) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `no_wa` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `alamat` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `peserta`
--

INSERT INTO `peserta` (`id_peserta`, `nik`, `nama_lengkap`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `no_wa`, `email`, `alamat`) VALUES
(1, '1234567890987654', 'budiono', 'Laki-laki', 'Depok', '2026-12-07', '083243567897', 'budi@gmail.com', 'balik papan timur'),
(2, '1232213242434342', 'isnin kamis', 'Laki-laki', 'bali', '2026-12-07', '084567534123', 'isninkam@gmail.com', 'sulawesi selatan');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `pelatihan`
--
ALTER TABLE `pelatihan`
  ADD PRIMARY KEY (`id_pelatihan`);

--
-- Indexes for table `pendaftaran`
--
ALTER TABLE `pendaftaran`
  ADD PRIMARY KEY (`id_pendaftaran`),
  ADD UNIQUE KEY `no_registrasi` (`no_registrasi`),
  ADD KEY `id_peserta` (`id_peserta`),
  ADD KEY `id_pelatihan` (`id_pelatihan`),
  ADD KEY `id_admin` (`id_admin`);

--
-- Indexes for table `peserta`
--
ALTER TABLE `peserta`
  ADD PRIMARY KEY (`id_peserta`),
  ADD UNIQUE KEY `nik` (`nik`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pelatihan`
--
ALTER TABLE `pelatihan`
  MODIFY `id_pelatihan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pendaftaran`
--
ALTER TABLE `pendaftaran`
  MODIFY `id_pendaftaran` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `peserta`
--
ALTER TABLE `peserta`
  MODIFY `id_peserta` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pendaftaran`
--
ALTER TABLE `pendaftaran`
  ADD CONSTRAINT `pendaftaran_ibfk_1` FOREIGN KEY (`id_peserta`) REFERENCES `peserta` (`id_peserta`) ON DELETE CASCADE,
  ADD CONSTRAINT `pendaftaran_ibfk_2` FOREIGN KEY (`id_pelatihan`) REFERENCES `pelatihan` (`id_pelatihan`) ON DELETE RESTRICT,
  ADD CONSTRAINT `pendaftaran_ibfk_3` FOREIGN KEY (`id_admin`) REFERENCES `admin` (`id_admin`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
