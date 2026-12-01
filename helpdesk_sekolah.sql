-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 01, 2026 at 11:13 AM
-- Server version: 13.1.2-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `helpdesk_sekolah`
--

-- --------------------------------------------------------

--
-- Table structure for table `kategori_fasilitas`
--

CREATE TABLE `kategori_fasilitas` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `kategori_fasilitas`
--

INSERT INTO `kategori_fasilitas` (`id_kategori`, `nama_kategori`, `deskripsi`) VALUES
(1, 'Komputer', 'Kerusakan komputer dan perangkatnya'),
(2, 'Proyektor', 'Kerusakan proyektor kelas'),
(3, 'AC', 'Kerusakan pendingin ruangan'),
(4, 'Jaringan', 'Gangguan jaringan internet'),
(5, 'Fasilitas Kelas', 'Kerusakan meja, kursi, dan fasilitas kelas'),
(6, 'Tes Kategori', 'Tess'),
(7, 'Tambah Kategori', 'Tes');

-- --------------------------------------------------------

--
-- Table structure for table `riwayat_tiket`
--

CREATE TABLE `riwayat_tiket` (
  `id_riwayat` int(11) NOT NULL,
  `id_tiket` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `status_sebelumnya` varchar(30) DEFAULT NULL,
  `status_baru` varchar(30) NOT NULL,
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `riwayat_tiket`
--

INSERT INTO `riwayat_tiket` (`id_riwayat`, `id_tiket`, `id_user`, `status_sebelumnya`, `status_baru`, `catatan`, `created_at`) VALUES
(1, 1, 1, NULL, 'Menunggu', 'Tiket dibuat oleh pelapor', '2026-11-09 15:42:31'),
(2, 1, 3, 'Menunggu', 'Diproses', 'Teknisi ditugaskan oleh Kepala Sarpras', '2026-11-09 15:43:43'),
(3, 1, 2, 'Diproses', 'Diproses', 'Saat ini sedang ada perbaikan listrik dikarenakan adanya arus pendek atau konslet', '2026-11-09 15:45:02'),
(4, 1, 2, 'Diproses', 'Selesai', 'Pengerjaan telah selesai dan listrik sudah bisa di gunakan seperti semula.', '2026-11-09 15:46:08'),
(5, 2, 4, NULL, 'Menunggu', 'Tiket dibuat oleh pelapor', '2026-11-09 17:13:40'),
(6, 2, 3, 'Menunggu', 'Diproses', 'Teknisi ditugaskan oleh Kepala Sarpras', '2026-11-09 17:17:22'),
(7, 2, 2, 'Diproses', 'Diproses', 'Sedang dalam perbaikan. Estimasi 10-20 Menit.', '2026-11-09 17:20:15'),
(8, 2, 2, 'Diproses', 'Selesai', 'Pengerjaan telah selesai, WiFi sudah dapat digunakan kemabli. Terimakasih.', '2026-11-09 17:22:43'),
(9, 3, 5, NULL, 'Menunggu', 'Tiket dibuat oleh pelapor', '2026-11-30 17:16:38'),
(10, 4, 5, NULL, 'Menunggu', 'Tiket dibuat oleh pelapor', '2026-11-30 17:23:31'),
(11, 3, 3, 'Menunggu', 'Diproses', 'Teknisi ditugaskan atau diperbarui oleh Kepala Sarpras', '2026-11-30 17:25:17'),
(12, 3, 2, 'Diproses', 'Diproses', 'sedang dalam pengerjaan', '2026-11-30 17:26:20'),
(13, 3, 2, 'Diproses', 'Selesai', 'sudah selesai diperbaiki', '2026-11-30 17:27:43');

-- --------------------------------------------------------

--
-- Table structure for table `tiket`
--

CREATE TABLE `tiket` (
  `id_tiket` int(11) NOT NULL,
  `pelapor_id` int(11) NOT NULL,
  `teknisi_id` int(11) DEFAULT NULL,
  `id_kategori` int(11) NOT NULL,
  `judul` varchar(150) NOT NULL,
  `deskripsi` text NOT NULL,
  `lokasi` varchar(150) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `status` enum('Menunggu','Diproses','Selesai','Ditolak') NOT NULL DEFAULT 'Menunggu',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `tiket`
--

INSERT INTO `tiket` (`id_tiket`, `pelapor_id`, `teknisi_id`, `id_kategori`, `judul`, `deskripsi`, `lokasi`, `foto`, `status`, `created_at`) VALUES
(1, 1, 2, 5, 'Listrik mati', 'Listrik tidak menyala', 'XI PPLG 2', NULL, 'Selesai', '2026-11-09 15:42:31'),
(2, 4, 2, 4, 'WiFI mati', 'WiFI tidak bisa terhubung ke perangkat', 'XI PPLG 2', NULL, 'Selesai', '2026-11-09 17:13:40'),
(3, 5, 2, 5, 'Bangku patah', 'Ada 1 buah bangku patah di kelas 11 PPLG 2', 'XI PPLG 2', NULL, 'Selesai', '2026-11-30 17:16:38'),
(4, 5, NULL, 1, 'gangguan', 'tes', 'XI PPLG 2', '14636be7f20678787e24041ba95e3e31.png', 'Menunggu', '2026-11-30 17:23:31');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('pelapor','teknisi','kepala_sarpras') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `nama`, `username`, `password`, `role`) VALUES
(1, 'Pelapor Contoh', 'pelapor1', '$2y$12$8YinvsOInBJi4xgyhxSKiOU4Epdyah8ERI5/m8oIoR0e.bnSgo.2W', 'pelapor'),
(2, 'Teknisi Contoh', 'teknisi1', '$2y$12$dR2yfrRlBXX1XDdV.bNobO43UbRM39KbIgdFubFfRa57p1JIV58ri', 'teknisi'),
(3, 'Kepala Sarpras Contoh', 'sarpras1', '$2y$12$WrOA7sk5nEWY55wpCJRh7.DZlXpoH7N05y0dkqiNGqb6kEOo7vIIu', 'kepala_sarpras'),
(4, 'Messi Siuuu', 'Messi', '$2y$10$R6iZDqLunOmMe/lEucHd4eEnSk9U0Swmo9..Cgg9g13caeGIgV5ka', 'pelapor'),
(5, 'Thanos', 'thanos', '$2y$12$MeEjkpd1dNuYX0GxnB0EQez6cJSFz4e.pTvDArG45fUHFPz5WBPBu', 'pelapor');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kategori_fasilitas`
--
ALTER TABLE `kategori_fasilitas`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `riwayat_tiket`
--
ALTER TABLE `riwayat_tiket`
  ADD PRIMARY KEY (`id_riwayat`),
  ADD KEY `fk_riwayat_tiket` (`id_tiket`),
  ADD KEY `fk_riwayat_user` (`id_user`);

--
-- Indexes for table `tiket`
--
ALTER TABLE `tiket`
  ADD PRIMARY KEY (`id_tiket`),
  ADD KEY `fk_tiket_pelapor` (`pelapor_id`),
  ADD KEY `fk_tiket_teknisi` (`teknisi_id`),
  ADD KEY `fk_tiket_kategori` (`id_kategori`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kategori_fasilitas`
--
ALTER TABLE `kategori_fasilitas`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `riwayat_tiket`
--
ALTER TABLE `riwayat_tiket`
  MODIFY `id_riwayat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `tiket`
--
ALTER TABLE `tiket`
  MODIFY `id_tiket` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `riwayat_tiket`
--
ALTER TABLE `riwayat_tiket`
  ADD CONSTRAINT `fk_riwayat_tiket` FOREIGN KEY (`id_tiket`) REFERENCES `tiket` (`id_tiket`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_riwayat_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`);

--
-- Constraints for table `tiket`
--
ALTER TABLE `tiket`
  ADD CONSTRAINT `fk_tiket_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori_fasilitas` (`id_kategori`),
  ADD CONSTRAINT `fk_tiket_pelapor` FOREIGN KEY (`pelapor_id`) REFERENCES `users` (`id_user`),
  ADD CONSTRAINT `fk_tiket_teknisi` FOREIGN KEY (`teknisi_id`) REFERENCES `users` (`id_user`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
