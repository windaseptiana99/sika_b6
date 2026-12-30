-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 30, 2026 at 02:06 AM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sika_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `dosen`
--

CREATE TABLE `dosen` (
  `nidn` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `dosen`
--

INSERT INTO `dosen` (`nidn`, `nama`, `email`) VALUES
('0123456789', 'Basuki Rahmat', 'Bara@kampus.ac.id'),
('0987654321', 'Prof yohanes Surya', 'Yohanes123@kampus.ac.id');

-- --------------------------------------------------------

--
-- Table structure for table `krs`
--

CREATE TABLE `krs` (
  `id_krs` int(11) NOT NULL,
  `nim` varchar(20) NOT NULL,
  `kode_mk` varchar(15) NOT NULL,
  `tahun_akademik` varchar(9) NOT NULL,
  `semester_ambil` enum('Ganjil','Genap') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `krs`
--

INSERT INTO `krs` (`id_krs`, `nim`, `kode_mk`, `tahun_akademik`, `semester_ambil`) VALUES
(1, '24010001', 'ABP301', '2026/2027', 'Ganjil'),
(2, '24010002', 'ABP301', '2026/2027', 'Ganjil'),
(8, '24010002', 'BD202', '2026/2027', 'Ganjil'),
(9, '24010002', 'PWEB201', '2026/2027', 'Ganjil'),
(10, '24010002', 'TWS401', '2026/2027', 'Ganjil'),
(3, '24020001', 'BD202', '2026/2027', 'Ganjil'),
(4, 'SI20222345', 'ABP301', '2026/2027', 'Ganjil'),
(5, 'SI20222345', 'BD202', '2026/2027', 'Ganjil'),
(6, 'SI20222345', 'PWEB201', '2026/2027', 'Ganjil'),
(7, 'SI20222345', 'TWS401', '2026/2027', 'Ganjil');

-- --------------------------------------------------------

--
-- Table structure for table `mahasiswa`
--

CREATE TABLE `mahasiswa` (
  `nim` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(120) NOT NULL,
  `angkatan` year(4) NOT NULL,
  `id_prodi` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mahasiswa`
--

INSERT INTO `mahasiswa` (`nim`, `nama`, `email`, `angkatan`, `id_prodi`, `created_at`) VALUES
('24010001', 'Aruna Zuhruan', 'Arruans@sika', '2024', 2, '2026-12-16 09:08:22'),
('24010002', 'Asya bintang Merapi', 'Merapi.bintang@sika.test', '2024', 1, '2026-12-16 09:08:22'),
('24010003', 'Layela Kekasih Tjakrawijaya', 'Layel@sika.test', '2024', 1, '2026-12-16 09:08:22'),
('24020001', 'Buana nara jingga', 'Jingga1132@sika.test', '2024', 2, '2026-12-16 09:08:22'),
('SI20222345', 'Sang Bebinar nandinanti', 'Binar@sika', '0000', 1, '2026-12-29 20:28:26'),
('SI2324665', 'I Gusti Ayu Astungkare', 'Asti@sika.com', '2022', 2, '2026-12-16 10:45:17'),
('TI22250045', 'NONAWIEE', 'NONA@SIKA', '0000', 1, '2026-12-29 22:46:17'),
('TI22250997', 'SOKE BAHTERA', 'Esok997@sika', '0000', 1, '2026-12-29 20:26:31');

-- --------------------------------------------------------

--
-- Table structure for table `mata_kuliah`
--

CREATE TABLE `mata_kuliah` (
  `kode_mk` varchar(15) NOT NULL,
  `nama_mk` varchar(100) NOT NULL,
  `sks` tinyint(3) UNSIGNED NOT NULL,
  `semester` tinyint(3) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mata_kuliah`
--

INSERT INTO `mata_kuliah` (`kode_mk`, `nama_mk`, `sks`, `semester`) VALUES
('ABP301', 'Aplikasi Berbasis Platform', 3, 3),
('BD202', 'Basis Data', 3, 2),
('PWEB201', 'Pemrograman Web 1', 3, 2),
('TWS401', 'Teknologi Web Services', 3, 4);

-- --------------------------------------------------------

--
-- Table structure for table `prodi`
--

CREATE TABLE `prodi` (
  `id_prodi` int(11) NOT NULL,
  `kode_prodi` varchar(10) NOT NULL,
  `nama_prodi` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `prodi`
--

INSERT INTO `prodi` (`id_prodi`, `kode_prodi`, `nama_prodi`) VALUES
(1, 'TI', 'Teknik Informatika'),
(2, 'SI', 'Sistem Informasi');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','dosen','mahasiswa') NOT NULL,
  `nim` varchar(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `username`, `password`, `role`, `nim`, `created_at`) VALUES
(1, 'Administrator SIKA', 'admin', '$2y$12$cwsbaQZQ1SB1SMQkySCuYuQYhslAyHinonalSmPwvnmHg.sgfD3m2', 'admin', NULL, '2026-12-29 22:13:21'),
(3, 'Aruna Zuhruan', '24010001', '$2y$12$X8mLbVWeEZz09AR.2y1SVOVwB5DgQZNAYdjlwtIg9d/yPTIt/vDZq', 'mahasiswa', '24010001', '2026-12-29 22:39:58'),
(4, 'Asya bintang Merapi', '24010002', '$2y$12$X8mLbVWeEZz09AR.2y1SVOVwB5DgQZNAYdjlwtIg9d/yPTIt/vDZq', 'mahasiswa', '24010002', '2026-12-29 22:39:58'),
(5, 'Layela Kekasih Tjakrawijaya', '24010003', '$2y$12$X8mLbVWeEZz09AR.2y1SVOVwB5DgQZNAYdjlwtIg9d/yPTIt/vDZq', 'mahasiswa', '24010003', '2026-12-29 22:39:58'),
(6, 'Buana nara jingga', '24020001', '$2y$12$X8mLbVWeEZz09AR.2y1SVOVwB5DgQZNAYdjlwtIg9d/yPTIt/vDZq', 'mahasiswa', '24020001', '2026-12-29 22:39:58'),
(7, 'Sang Bebinar nandinanti', 'SI20222345', '$2y$12$X8mLbVWeEZz09AR.2y1SVOVwB5DgQZNAYdjlwtIg9d/yPTIt/vDZq', 'mahasiswa', 'SI20222345', '2026-12-29 22:39:58'),
(8, 'I Gusti Ayu Astungkare', 'SI2324665', '$2y$12$X8mLbVWeEZz09AR.2y1SVOVwB5DgQZNAYdjlwtIg9d/yPTIt/vDZq', 'mahasiswa', 'SI2324665', '2026-12-29 22:39:58'),
(9, 'SOKE BAHTERA', 'TI22250997', '$2y$12$X8mLbVWeEZz09AR.2y1SVOVwB5DgQZNAYdjlwtIg9d/yPTIt/vDZq', 'mahasiswa', 'TI22250997', '2026-12-29 22:39:58');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `dosen`
--
ALTER TABLE `dosen`
  ADD PRIMARY KEY (`nidn`);

--
-- Indexes for table `krs`
--
ALTER TABLE `krs`
  ADD PRIMARY KEY (`id_krs`),
  ADD UNIQUE KEY `uq_krs` (`nim`,`kode_mk`,`tahun_akademik`,`semester_ambil`),
  ADD KEY `fk_krs_mk` (`kode_mk`);

--
-- Indexes for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD PRIMARY KEY (`nim`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `fk_mahasiswa_prodi` (`id_prodi`);

--
-- Indexes for table `mata_kuliah`
--
ALTER TABLE `mata_kuliah`
  ADD PRIMARY KEY (`kode_mk`);

--
-- Indexes for table `prodi`
--
ALTER TABLE `prodi`
  ADD PRIMARY KEY (`id_prodi`),
  ADD UNIQUE KEY `kode_prodi` (`kode_prodi`);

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
-- AUTO_INCREMENT for table `krs`
--
ALTER TABLE `krs`
  MODIFY `id_krs` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `prodi`
--
ALTER TABLE `prodi`
  MODIFY `id_prodi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `krs`
--
ALTER TABLE `krs`
  ADD CONSTRAINT `fk_krs_mahasiswa` FOREIGN KEY (`nim`) REFERENCES `mahasiswa` (`nim`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_krs_mk` FOREIGN KEY (`kode_mk`) REFERENCES `mata_kuliah` (`kode_mk`) ON UPDATE CASCADE;

--
-- Constraints for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD CONSTRAINT `fk_mahasiswa_prodi` FOREIGN KEY (`id_prodi`) REFERENCES `prodi` (`id_prodi`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
