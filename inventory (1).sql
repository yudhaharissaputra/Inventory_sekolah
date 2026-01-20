-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 20, 2026 at 12:16 AM
-- Server version: 8.0.30
-- PHP Version: 8.4.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `inventory`
--

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `id_category` bigint UNSIGNED NOT NULL,
  `nama_category` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deskripsi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`id_category`, `nama_category`, `deskripsi`, `created_at`, `updated_at`) VALUES
(1, 'elektronik', 'barang elektronik untuk kegiatan pembelajaran', '2025-12-19 23:42:03', '2026-01-06 21:18:11'),
(2, 'peralatan komputer', 'perangkat pendukung penggunaan komputer', '2025-12-19 23:42:03', '2026-01-06 21:17:35'),
(3, 'multimedia', 'peralatan presentasi dan audio visual', '2025-12-19 23:42:03', '2026-01-06 21:19:23');

-- --------------------------------------------------------

--
-- Table structure for table `data_peminjam`
--

CREATE TABLE `data_peminjam` (
  `id_peminjam` bigint UNSIGNED NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_induk` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kelas` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_telp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'peminjam'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `data_peminjam`
--

INSERT INTO `data_peminjam` (`id_peminjam`, `nama`, `no_induk`, `kelas`, `no_telp`, `password`, `remember_token`, `created_at`, `updated_at`, `role`) VALUES
(1, 'Admin', 'admin001@gmail.com', '-', '08123456789', '$2y$12$BLnpy.k5VawD/M.d9rocWOU8TXBnUbPiX2g4k9XqizrZuRM.BPD1y', NULL, '2025-12-19 23:42:02', '2025-12-19 23:42:02', 'admin'),
(5, 'yuda', '866', 'xii rpl 1', '0812345678', '$2y$12$tKatq3MhV/LAOVlAQdNpKem6AviH6AHGSlNGTnD2ZxNDPj3TlqddK', NULL, '2026-01-06 21:22:47', '2026-01-06 21:22:47', 'peminjam'),
(6, 'ripaldo', '456', 'x dkv 3', '0976543210', '$2y$12$zEFpWTBdXwUv1FRvJQb8Eeof0CO.diDkupyHa5Xb6eTECIYvmCr76', NULL, '2026-01-06 21:24:54', '2026-01-06 21:25:21', 'peminjam'),
(7, 'bahir', '257', 'xii kuliner 3', '0742559864', '$2y$12$/FAKwpzaNOUSjI7bFOlvZuNFU80g8yIaMePuib7ztf1PCKgl/LfEW', NULL, '2026-01-06 23:02:27', '2026-01-17 15:54:31', 'peminjam'),
(9, 'raihan', '765', 'x aphp 3', '0847584358', '$2y$12$RDH5a5TuL7.6VGD7qI6qmOXaHjiiCS5hI8UHG5HIPIYiwKEz1h2UO', NULL, '2026-01-17 01:18:55', '2026-01-17 15:54:38', 'peminjam');

-- --------------------------------------------------------

--
-- Table structure for table `detail_peminjaman`
--

CREATE TABLE `detail_peminjaman` (
  `id_detail` bigint UNSIGNED NOT NULL,
  `id_peminjaman` bigint UNSIGNED NOT NULL,
  `id_item` bigint UNSIGNED NOT NULL,
  `jumlah` int NOT NULL DEFAULT '1',
  `tanggal_kembali` datetime DEFAULT NULL,
  `tanggal_dikembalikan` datetime DEFAULT NULL,
  `kondisi_kembali` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `detail_peminjaman`
--

INSERT INTO `detail_peminjaman` (`id_detail`, `id_peminjaman`, `id_item`, `jumlah`, `tanggal_kembali`, `tanggal_dikembalikan`, `kondisi_kembali`, `created_at`, `updated_at`) VALUES
(17, 17, 6, 1, '2026-01-08 00:00:00', '2026-01-12 04:40:27', NULL, '2026-01-06 21:26:20', '2026-01-11 21:40:27'),
(18, 18, 4, 2, '2026-01-14 00:00:00', '2026-01-07 04:27:36', NULL, '2026-01-06 21:27:08', '2026-01-06 21:27:36'),
(19, 19, 5, 3, '2026-01-17 00:00:00', '2026-01-17 05:22:17', NULL, '2026-01-11 20:46:55', '2026-01-16 22:22:17'),
(20, 20, 6, 1, '2026-01-13 00:00:00', '2026-01-12 07:14:54', NULL, '2026-01-11 21:42:26', '2026-01-12 00:14:54'),
(21, 21, 4, 2, '2026-01-11 00:00:00', '2026-01-17 05:01:10', NULL, '2026-01-11 22:05:28', '2026-01-16 22:01:10'),
(22, 22, 8, 2, '2026-01-17 00:00:00', '2026-01-17 05:22:05', NULL, '2026-01-16 20:06:38', '2026-01-16 22:22:05'),
(24, 24, 12, 2, '2026-01-17 00:00:00', '2026-01-17 05:21:53', NULL, '2026-01-16 20:47:31', '2026-01-16 22:21:53'),
(25, 25, 9, 2, '2026-01-18 00:00:00', '2026-01-17 04:59:52', NULL, '2026-01-16 21:17:38', '2026-01-16 21:59:52'),
(26, 25, 11, 3, '2026-01-18 00:00:00', '2026-01-17 04:58:55', NULL, '2026-01-16 21:17:38', '2026-01-16 21:58:55'),
(27, 26, 4, 2, '2026-01-24 00:00:00', '2026-01-17 05:24:07', NULL, '2026-01-16 22:23:55', '2026-01-16 22:24:07'),
(32, 29, 8, 2, '2026-01-16 00:00:00', '2026-01-17 23:58:37', NULL, '2026-01-17 00:12:07', '2026-01-17 16:58:37'),
(33, 30, 9, 2, '2026-01-18 00:00:00', NULL, NULL, '2026-01-17 17:01:08', '2026-01-17 17:01:08'),
(34, 30, 10, 2, '2026-01-18 00:00:00', NULL, NULL, '2026-01-17 17:01:08', '2026-01-17 17:01:08');

-- --------------------------------------------------------

--
-- Table structure for table `item`
--

CREATE TABLE `item` (
  `id_item` bigint UNSIGNED NOT NULL,
  `id_category` bigint UNSIGNED DEFAULT NULL,
  `kode_item` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_item` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deskripsi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stok` int NOT NULL DEFAULT '0',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `item`
--

INSERT INTO `item` (`id_item`, `id_category`, `kode_item`, `nama_item`, `deskripsi`, `stok`, `status`, `created_at`, `updated_at`) VALUES
(4, 1, 'BRG-11', 'laptop', NULL, 10, 'Tersedia', '2026-01-06 21:20:19', '2026-01-17 16:02:45'),
(5, 2, 'BRG-22', 'keyboard', NULL, 10, 'Tersedia', '2026-01-06 21:20:46', '2026-01-17 16:02:38'),
(6, 3, 'BRG-33', 'proyektor', NULL, 10, 'Tersedia', '2026-01-06 21:21:17', '2026-01-17 16:02:28'),
(7, 1, 'BRG-44', 'stop kontak', NULL, 10, 'Tersedia', '2026-01-12 00:27:34', '2026-01-17 16:02:18'),
(8, 2, 'BRG-55', 'monitor', NULL, 10, 'Tersedia', '2026-01-12 00:28:30', '2026-01-17 16:58:37'),
(9, 3, 'BRG-66', 'kamera', NULL, 8, 'Tersedia', '2026-01-12 00:29:26', '2026-01-17 17:01:08'),
(10, 1, 'BRG-77', 'power bank', NULL, 8, 'Tersedia', '2026-01-12 00:33:04', '2026-01-17 17:01:08'),
(11, 2, 'BRG-88', 'mouse', NULL, 10, 'Tersedia', '2026-01-12 00:33:33', '2026-01-17 16:01:43'),
(12, 3, 'BRG-99', 'kabel hdmi', NULL, 10, 'Tersedia', '2026-01-12 00:34:09', '2026-01-17 16:01:20');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2025_01_01_000001_create_data_peminjam_table', 1),
(2, '2025_01_01_000002_create_category_table', 1),
(3, '2025_01_01_000003_create_item_table', 1),
(4, '2025_01_01_000004_create_peminjaman_table', 1),
(5, '2025_01_01_000005_create_detail_peminjaman_table', 1),
(6, '2025_12_11_000855_add_role_to_data_peminjam_table', 1),
(7, '2026_01_03_073121_add_tanggal_dikembalikan_to_detail_peminjaman_table', 2),
(8, '2026_01_06_001921_add_jumlah_to_detail_peminjaman_table', 3);

-- --------------------------------------------------------

--
-- Table structure for table `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id_peminjaman` bigint UNSIGNED NOT NULL,
  `id_peminjam` bigint UNSIGNED NOT NULL,
  `tanggal_pinjam` datetime DEFAULT NULL,
  `tanggal_kembali` date DEFAULT NULL,
  `status_peminjaman` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `peminjaman`
--

INSERT INTO `peminjaman` (`id_peminjaman`, `id_peminjam`, `tanggal_pinjam`, `tanggal_kembali`, `status_peminjaman`, `created_at`, `updated_at`) VALUES
(17, 6, '2026-01-07 00:00:00', NULL, 'Dikembalikan', '2026-01-06 21:26:20', '2026-01-11 21:40:27'),
(18, 5, '2026-01-07 00:00:00', NULL, 'Dikembalikan', '2026-01-06 21:27:08', '2026-01-06 21:27:36'),
(19, 7, '2026-01-12 00:00:00', NULL, 'Dikembalikan', '2026-01-11 20:46:55', '2026-01-16 22:31:08'),
(20, 5, '2026-01-12 00:00:00', NULL, 'Dikembalikan', '2026-01-11 21:42:26', '2026-01-12 00:14:54'),
(21, 5, '2026-01-10 00:00:00', NULL, 'Dikembalikan', '2026-01-11 22:05:28', '2026-01-16 22:01:29'),
(22, 6, '2026-01-17 00:00:00', NULL, 'Dikembalikan', '2026-01-16 20:06:38', '2026-01-16 22:22:05'),
(24, 7, '2026-01-17 00:00:00', NULL, 'Dikembalikan', '2026-01-16 20:47:31', '2026-01-16 22:21:53'),
(25, 5, '2026-01-17 00:00:00', NULL, 'Dikembalikan', '2026-01-16 21:17:38', '2026-01-16 21:59:52'),
(26, 6, '2026-01-17 00:00:00', NULL, 'Dikembalikan', '2026-01-16 22:23:55', '2026-01-16 22:30:57'),
(29, 7, '2026-01-15 00:00:00', NULL, 'Dikembalikan', '2026-01-17 00:12:07', '2026-01-17 16:58:37'),
(30, 9, '2026-01-18 00:00:00', '2026-01-18', 'Dipinjam', '2026-01-17 17:01:08', '2026-01-17 17:01:08');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`id_category`);

--
-- Indexes for table `data_peminjam`
--
ALTER TABLE `data_peminjam`
  ADD PRIMARY KEY (`id_peminjam`),
  ADD UNIQUE KEY `data_peminjam_no_induk_unique` (`no_induk`);

--
-- Indexes for table `detail_peminjaman`
--
ALTER TABLE `detail_peminjaman`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `detail_peminjaman_id_peminjaman_foreign` (`id_peminjaman`),
  ADD KEY `detail_peminjaman_id_item_foreign` (`id_item`);

--
-- Indexes for table `item`
--
ALTER TABLE `item`
  ADD PRIMARY KEY (`id_item`),
  ADD KEY `item_id_category_foreign` (`id_category`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id_peminjaman`),
  ADD KEY `peminjaman_id_peminjam_foreign` (`id_peminjam`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `id_category` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `data_peminjam`
--
ALTER TABLE `data_peminjam`
  MODIFY `id_peminjam` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `detail_peminjaman`
--
ALTER TABLE `detail_peminjaman`
  MODIFY `id_detail` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `item`
--
ALTER TABLE `item`
  MODIFY `id_item` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id_peminjaman` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_peminjaman`
--
ALTER TABLE `detail_peminjaman`
  ADD CONSTRAINT `detail_peminjaman_id_item_foreign` FOREIGN KEY (`id_item`) REFERENCES `item` (`id_item`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `detail_peminjaman_id_peminjaman_foreign` FOREIGN KEY (`id_peminjaman`) REFERENCES `peminjaman` (`id_peminjaman`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `item`
--
ALTER TABLE `item`
  ADD CONSTRAINT `item_id_category_foreign` FOREIGN KEY (`id_category`) REFERENCES `category` (`id_category`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD CONSTRAINT `peminjaman_id_peminjam_foreign` FOREIGN KEY (`id_peminjam`) REFERENCES `data_peminjam` (`id_peminjam`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
