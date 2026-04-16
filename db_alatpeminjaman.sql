-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Apr 16, 2026 at 08:55 AM
-- Server version: 8.0.30
-- PHP Version: 8.3.24

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_alatpeminjaman`
--

-- --------------------------------------------------------

--
-- Table structure for table `alat`
--

CREATE TABLE `alat` (
  `id` int NOT NULL,
  `nama_alat` varchar(100) DEFAULT NULL,
  `kode_alat` varchar(50) DEFAULT NULL,
  `kategori_id` int DEFAULT NULL,
  `kondisi` enum('baik','rusakringan','rusakberat','dalamperbaikan') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `lokasi` varchar(100) DEFAULT NULL,
  `stok` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `harga` int NOT NULL DEFAULT '0',
  `gambar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `alat`
--

INSERT INTO `alat` (`id`, `nama_alat`, `kode_alat`, `kategori_id`, `kondisi`, `lokasi`, `stok`, `created_at`, `harga`, `gambar`) VALUES
(39, 'ompreng', 'ALT-0001', 10, 'baik', 'bogor', 100, '2026-04-14 01:56:52', 12000, '95d00c081a6d05776132a95cc42add1d.jpeg'),
(40, 'buku', 'ALT-0002', 10, 'baik', 'bogor', 100, '2026-04-14 02:47:51', 15000, 'a762dff04edadeaf33c70be5bf39f034.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `denda`
--

CREATE TABLE `denda` (
  `id` int NOT NULL,
  `peminjaman_id` int NOT NULL,
  `jenis` enum('telat','rusak','hilang') NOT NULL,
  `nominal` int NOT NULL,
  `keterangan` text,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id` int NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id`, `nama_kategori`, `created_at`) VALUES
(10, 'keceran', '2026-04-14 01:55:55');

-- --------------------------------------------------------

--
-- Table structure for table `log_aktivitas`
--

CREATE TABLE `log_aktivitas` (
  `id` int NOT NULL,
  `level` varchar(20) DEFAULT NULL,
  `module` varchar(50) DEFAULT NULL,
  `action` varchar(50) DEFAULT NULL,
  `message` text,
  `ref_id` int DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `is_read` tinyint(1) DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `log_aktivitas`
--

INSERT INTO `log_aktivitas` (`id`, `level`, `module`, `action`, `message`, `ref_id`, `user_id`, `ip_address`, `created_at`, `is_read`) VALUES
(434, 'info', 'auth', 'login_success', 'User berhasil login', NULL, 65, '127.0.0.1', '2026-04-13 08:14:23', 0),
(435, 'info', 'auth', 'login_success', 'User berhasil login', NULL, 65, '127.0.0.1', '2026-04-13 13:48:13', 0),
(436, 'info', 'auth', 'login_success', 'User berhasil login', NULL, 63, '127.0.0.1', '2026-04-13 13:49:44', 0),
(437, 'info', 'auth', 'login_success', 'User berhasil login', NULL, 63, '127.0.0.1', '2026-04-14 01:49:53', 0),
(438, 'info', 'auth', 'login_success', 'User berhasil login', NULL, 64, '127.0.0.1', '2026-04-14 01:50:13', 0),
(439, 'info', 'auth', 'login_success', 'User berhasil login', NULL, 65, '127.0.0.1', '2026-04-14 01:50:30', 0),
(440, 'info', 'auth', 'login_success', 'User berhasil login', NULL, 64, '127.0.0.1', '2026-04-14 01:51:47', 0),
(441, 'info', 'auth', 'login_success', 'User berhasil login', NULL, 63, '127.0.0.1', '2026-04-14 01:54:13', 0),
(442, 'info', 'auth', 'login_success', 'User berhasil login', NULL, 65, '127.0.0.1', '2026-04-14 01:57:30', 0),
(443, 'warning', 'peminjaman', 'create', 'Gagal meminjam ompreng (stok tidak cukup)', 39, 65, '127.0.0.1', '2026-04-14 01:58:05', 0),
(444, 'info', 'peminjaman', 'create', 'User mengajukan peminjaman ompreng (50 unit)', 1, 65, '127.0.0.1', '2026-04-14 01:58:24', 0),
(445, 'info', 'auth', 'login_success', 'User berhasil login', NULL, 63, '127.0.0.1', '2026-04-14 01:58:58', 0),
(446, 'info', 'auth', 'login_success', 'User berhasil login', NULL, 65, '127.0.0.1', '2026-04-14 01:59:38', 0),
(447, 'info', 'peminjaman', 'create', 'User mengajukan peminjaman ompreng (20 unit)', 1, 65, '127.0.0.1', '2026-04-14 02:00:02', 0),
(448, 'info', 'auth', 'login_success', 'User berhasil login', NULL, 63, '127.0.0.1', '2026-04-14 02:00:12', 0),
(449, 'info', 'auth', 'login_success', 'User berhasil login', NULL, 65, '127.0.0.1', '2026-04-14 02:26:11', 0),
(450, 'info', 'auth', 'login_success', 'User berhasil login', NULL, 63, '127.0.0.1', '2026-04-14 02:26:40', 0),
(451, 'info', 'peminjaman', 'create', 'User mengajukan peminjaman ompreng (11 unit)', 1, 65, '127.0.0.1', '2026-04-14 02:27:03', 0),
(452, 'info', 'peminjaman', 'create', 'User mengajukan peminjaman ompreng (21 unit)', 1, 65, '127.0.0.1', '2026-04-14 02:31:14', 0),
(453, 'info', 'peminjaman', 'create', 'User mengajukan peminjaman ompreng (21 unit)', 1, 65, '127.0.0.1', '2026-04-14 02:32:52', 0),
(454, 'info', 'peminjaman', 'create', 'User mengajukan peminjaman ompreng (21 unit)', 1, 65, '127.0.0.1', '2026-04-14 02:36:59', 0),
(455, 'info', 'peminjaman', 'create', 'User mengajukan peminjaman ompreng (20 unit)', 1, 65, '127.0.0.1', '2026-04-14 02:38:20', 0),
(456, 'info', 'auth', 'login_success', 'User berhasil login', NULL, 63, '127.0.0.1', '2026-04-14 02:46:57', 0),
(457, 'info', 'auth', 'login_success', 'User berhasil login', NULL, 65, '127.0.0.1', '2026-04-14 02:48:06', 0),
(458, 'info', 'peminjaman', 'create', 'User mengajukan peminjaman buku (50 unit)', 1, 65, '127.0.0.1', '2026-04-14 02:48:30', 0),
(459, 'info', 'auth', 'login_success', 'User berhasil login', NULL, 63, '127.0.0.1', '2026-04-14 02:48:48', 0),
(460, 'info', 'auth', 'login_success', 'User berhasil login', NULL, 64, '127.0.0.1', '2026-04-14 02:50:11', 0),
(461, 'info', 'peminjaman', 'return', 'User mengembalikan buku (50 unit)', 191, 64, '127.0.0.1', '2026-04-14 02:51:05', 0);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `sender_id` int DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `message` text,
  `link` varchar(255) DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `sender_id`, `title`, `message`, `link`, `is_read`, `created_at`) VALUES
(13, 58, 54, 'Permintaan Peminjaman', 'Ada pengajuan peminjaman LEMARI PONDOK', 'http://alatpeminjaman.test/peminjaman?detail=1', 0, '2026-02-14 21:53:11'),
(15, 58, 54, 'Permintaan Peminjaman', 'Ada pengajuan peminjaman LEMARI PONDOK', 'http://alatpeminjaman.test/peminjaman?detail=1', 0, '2026-02-26 21:25:06'),
(18, 58, 54, 'Permintaan Peminjaman', 'Ada pengajuan peminjaman BarangDapur', 'http://alatpeminjaman.test/peminjaman?detail=1', 0, '2026-02-26 21:45:59'),
(20, 58, 59, 'Permintaan Peminjaman', 'Ada pengajuan peminjaman BarangDapur', 'http://alatpeminjaman.test/peminjaman?detail=1', 0, '2026-02-26 21:47:28'),
(21, 51, 59, 'Permintaan Peminjaman', 'Ada pengajuan peminjaman BarangDapur', 'http://alatpeminjaman.test/peminjaman?detail=1', 0, '2026-02-26 21:51:41'),
(22, 58, 59, 'Permintaan Peminjaman', 'Ada pengajuan peminjaman BarangDapur', 'http://alatpeminjaman.test/peminjaman?detail=1', 0, '2026-02-26 21:51:41'),
(23, 51, 59, 'Permintaan Peminjaman', 'Ada pengajuan peminjaman KUNCI MOTOR', 'http://alatpeminjaman.test/peminjaman?detail=1', 0, '2026-02-26 21:51:50'),
(24, 58, 59, 'Permintaan Peminjaman', 'Ada pengajuan peminjaman KUNCI MOTOR', 'http://alatpeminjaman.test/peminjaman?detail=1', 0, '2026-02-26 21:51:50'),
(28, 54, 51, 'Permintaan Disetujui', 'Permintaan kamu telah disetujui', 'http://alatpeminjaman.test/peminjaman?detail=159', 0, '2026-02-27 21:47:52'),
(29, 51, 54, 'Permintaan Peminjaman', 'Ada pengajuan peminjaman LEMARI PONDOK', 'http://alatpeminjaman.test/peminjaman?detail=1', 0, '2026-03-01 14:20:32'),
(31, 54, 51, 'Permintaan Disetujui', 'Permintaan kamu telah disetujui', 'http://alatpeminjaman.test/peminjaman?detail=160', 0, '2026-03-02 10:57:17'),
(32, 51, 54, 'Permintaan Peminjaman', 'Ada pengajuan peminjaman tes', 'http://alatpeminjaman.test/peminjaman?detail=1', 0, '2026-03-10 00:24:59'),
(33, 62, 54, 'Permintaan Peminjaman', 'Ada pengajuan peminjaman tes', 'http://alatpeminjaman.test/peminjaman?detail=1', 0, '2026-03-10 00:24:59'),
(35, 62, 54, 'Permintaan Peminjaman', 'Ada pengajuan peminjaman tes', 'http://alatpeminjaman.test/peminjaman?detail=1', 0, '2026-03-10 00:49:32'),
(36, 51, 54, 'Permintaan Peminjaman', 'Ada pengajuan peminjaman LEMARI PONDOK', 'http://alatpeminjaman.test/peminjaman?detail=1', 0, '2026-03-10 00:58:56'),
(37, 62, 54, 'Permintaan Peminjaman', 'Ada pengajuan peminjaman LEMARI PONDOK', 'http://alatpeminjaman.test/peminjaman?detail=1', 0, '2026-03-10 00:58:56'),
(72, 67, 63, 'Permintaan Disetujui', 'Permintaan peminjaman alat Anda telah disetujui. Silakan ambil alat sesuai jadwal.', 'http://alatpeminjaman.test/peminjaman?detail=182', 0, '2026-04-09 21:58:32'),
(84, 63, 65, 'Permintaan Peminjaman', 'Ada pengajuan peminjaman ompreng', 'http://alatpeminjaman.test/peminjaman?detail=1', 0, '2026-04-14 09:38:20');

-- --------------------------------------------------------

--
-- Table structure for table `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id` int NOT NULL,
  `kode_peminjaman` varchar(20) DEFAULT NULL,
  `barcode` varchar(255) DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `alat_id` int NOT NULL,
  `jumlah` int NOT NULL,
  `tanggal_pinjam` date DEFAULT NULL,
  `tanggal_kembali` date DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `approved_by` int DEFAULT NULL,
  `taken_at` datetime DEFAULT NULL,
  `handled_by` int DEFAULT NULL,
  `returned_at` datetime DEFAULT NULL,
  `tanggal_kembali_real` date DEFAULT NULL,
  `status` enum('pending','approved','on_loan','returned','rejected') DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `alasan` text,
  `denda` int DEFAULT '0',
  `hari_telat` int DEFAULT '0',
  `kondisi_awal` enum('baik','ringan','sedang','berat') NOT NULL DEFAULT 'baik',
  `kondisi_akhir` enum('baik','ringan','sedang','berat','hilang') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `peminjaman`
--

INSERT INTO `peminjaman` (`id`, `kode_peminjaman`, `barcode`, `user_id`, `alat_id`, `jumlah`, `tanggal_pinjam`, `tanggal_kembali`, `approved_at`, `approved_by`, `taken_at`, `handled_by`, `returned_at`, `tanggal_kembali_real`, `status`, `created_at`, `alasan`, `denda`, `hari_telat`, `kondisi_awal`, `kondisi_akhir`) VALUES
(178, 'PJM-20260407154517', 'PJM-20260407154517.png', 65, 38, 10, '2026-04-07', '2026-05-07', '2026-04-07 15:51:43', 63, '2026-04-07 15:53:00', 64, NULL, '2026-04-07', 'returned', '2026-04-07 15:45:17', NULL, 0, 0, 'baik', 'ringan'),
(179, 'PJM-20260408042019', 'PJM-20260408042019.png', 65, 36, 16, '2026-04-08', '2026-04-10', '2026-04-08 04:24:54', 63, '2026-04-08 04:38:01', 64, NULL, NULL, 'on_loan', '2026-04-08 04:20:19', NULL, 0, 0, 'baik', NULL),
(180, 'PJM-20260408050611', 'PJM-20260408050611.png', 66, 36, 2, '2026-04-08', '2026-04-08', '2026-04-08 05:06:55', 63, '2026-04-08 05:08:16', 64, NULL, '2026-04-08', 'returned', '2026-04-08 05:06:11', NULL, 0, 0, 'baik', 'sedang'),
(181, 'PJM-20260409144256', 'PJM-20260409144256.png', 67, 36, 21, '2026-04-09', '2026-04-10', '2026-04-09 14:47:35', 63, NULL, NULL, NULL, NULL, 'approved', '2026-04-09 14:42:56', NULL, 0, 0, 'baik', NULL),
(182, 'PJM-20260409145812', 'PJM-20260409145812.png', 67, 33, 12, '2026-04-09', '2121-12-12', '2026-04-09 14:58:32', 63, '2026-04-09 15:00:27', 64, NULL, '2026-04-13', 'returned', '2026-04-09 14:58:12', NULL, 0, 0, 'baik', 'ringan'),
(183, 'PJM-20260410145501', NULL, 68, 36, 12, '2026-04-10', '2026-04-11', NULL, NULL, NULL, NULL, NULL, NULL, 'pending', '2026-04-10 14:55:01', NULL, 0, 0, 'baik', NULL),
(190, 'PJM-20260414023820', NULL, 65, 39, 20, '2026-04-14', '2026-04-15', NULL, NULL, NULL, NULL, NULL, NULL, 'rejected', '2026-04-14 02:38:20', NULL, 0, 0, 'baik', NULL),
(191, 'PJM-20260414024830', 'PJM-20260414024830.png', 65, 40, 50, '2026-04-14', '2026-04-15', '2026-04-14 02:49:08', 63, '2026-04-14 02:50:25', 64, NULL, '2026-04-14', 'returned', '2026-04-14 02:48:30', NULL, 0, 0, 'baik', 'sedang');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL,
  `role` enum('admin','petugas','user') DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `username`, `email`, `password`, `role`, `created_at`, `foto`) VALUES
(63, 'pengguna damin', 'admin', NULL, '202cb962ac59075b964b07152d234b70', 'admin', '2026-03-11 23:28:44', 'fc64941397c399c45839f5e2c38b00c3.jpeg'),
(64, 'pengguna petugas', 'petugas', NULL, '202cb962ac59075b964b07152d234b70', 'petugas', '2026-03-11 23:29:23', 'd85179bc99d5bc88ffc71fd694d123f4.jpg'),
(65, 'pengguna peminjam', 'peminjam', NULL, '202cb962ac59075b964b07152d234b70', 'user', '2026-03-11 23:30:02', '6ac9f8ad101b1832be4fabd1355002c7.jpeg'),
(69, 'rian maulana', 'rian', NULL, '202cb962ac59075b964b07152d234b70', 'petugas', '2026-04-14 09:46:41', 'b27a32ce5896f30c11fccb880aad6f1d.jpeg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `alat`
--
ALTER TABLE `alat`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_alat` (`kode_alat`);

--
-- Indexes for table `denda`
--
ALTER TABLE `denda`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_peminjaman` (`kode_peminjaman`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `alat`
--
ALTER TABLE `alat`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `denda`
--
ALTER TABLE `denda`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=122;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=462;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=88;

--
-- AUTO_INCREMENT for table `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=192;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=70;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
