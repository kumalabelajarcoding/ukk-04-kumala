-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Mar 13, 2026 at 12:27 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `paket4`
--

-- --------------------------------------------------------

--
-- Table structure for table `buku`
--

CREATE TABLE `buku` (
  `id` bigint UNSIGNED NOT NULL,
  `kode_buku` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pengarang` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `penerbit` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tahun_terbit` year NOT NULL,
  `kategori` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `stok` int NOT NULL DEFAULT '0',
  `stok_tersedia` int NOT NULL DEFAULT '0',
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `cover` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `buku`
--

INSERT INTO `buku` (`id`, `kode_buku`, `judul`, `pengarang`, `penerbit`, `tahun_terbit`, `kategori`, `stok`, `stok_tersedia`, `deskripsi`, `cover`, `created_at`, `updated_at`) VALUES
(1, 'BK-001', 'Pemrograman Web dengan PHP', 'Budi Raharjo', 'Informatika', '2022', 'Teknologi', 5, 5, 'Buku lengkap tentang pemrograman web menggunakan PHP.', 'images/covers/bk-001.png', '2026-02-24 06:38:06', '2026-03-03 21:16:38'),
(2, 'BK-002', 'Algoritma dan Pemrograman', 'Rinaldi Munir', 'Informatika', '2021', 'Teknologi', 3, 3, 'Buku teks algoritma dan pemrograman dasar.', 'images/covers/bk-002.png', '2026-02-24 06:38:06', '2026-03-05 19:44:22'),
(3, 'BK-003', 'Basis Data', 'Fathansyah', 'Informatika', '2020', 'Teknologi', 4, 4, 'Konsep dan implementasi basis data.', 'images/covers/bk-003.png', '2026-02-24 06:38:06', '2026-03-03 07:32:24'),
(4, 'BK-004', 'Matematika Diskrit', 'Kenneth Rosen', 'Erlangga', '2021', 'Matematika', 6, 6, 'Pengantar matematika diskrit untuk ilmu komputer.', 'images/covers/bk-004.png', '2026-02-24 06:38:06', '2026-03-03 07:37:44'),
(5, 'BK-005', 'Jaringan Komputer', 'Andrew Tanenbaum', 'Prenhallindo', '2022', 'Jaringan', 2, 2, 'Konsep dasar jaringan komputer modern.', 'images/covers/bk-005.png', '2026-02-24 06:38:06', '2026-02-26 17:42:14'),
(6, 'BK-006', 'Sistem Operasi', 'Silberschatz', 'Erlangga', '2020', 'Teknologi', 3, 3, 'Konsep sistem operasi modern.', 'images/covers/bk-006.png', '2026-02-24 06:38:06', '2026-02-24 06:38:06'),
(7, 'BK-007', 'Kecerdasan Buatan', 'Stuart Russell', 'Erlangga', '2023', 'AI', 4, 4, 'Pengantar kecerdasan buatan dan machine learning.', 'images/covers/bk-007.png', '2026-02-24 06:38:06', '2026-03-03 07:51:10'),
(8, 'BK-008', 'Laravel untuk Pemula', 'Reza Fauzi', 'Elex Media', '2023', 'Teknologi', 5, 5, 'Panduan belajar framework Laravel dari dasar.', 'images/covers/bk-008.png', '2026-02-24 06:38:06', '2026-03-03 21:29:51');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
(1, '0001_01_01_000001_create_cache_table', 1),
(2, '0001_01_01_000002_create_jobs_table', 1),
(3, '0001_01_01_000003_create_users_table', 1),
(4, '2024_01_01_000001_create_buku_table', 1),
(5, '2024_01_01_000002_create_peminjaman_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id` bigint UNSIGNED NOT NULL,
  `kode_pinjam` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `buku_id` bigint UNSIGNED NOT NULL,
  `tanggal_pinjam` date NOT NULL,
  `tanggal_kembali_rencana` date NOT NULL,
  `tanggal_kembali_aktual` date DEFAULT NULL,
  `durasi_hari` int NOT NULL DEFAULT '7',
  `status` enum('menunggu','dipinjam','ditolak','dikembalikan','terlambat') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'menunggu',
  `denda` int NOT NULL DEFAULT '0',
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `peminjaman`
--

INSERT INTO `peminjaman` (`id`, `kode_pinjam`, `user_id`, `buku_id`, `tanggal_pinjam`, `tanggal_kembali_rencana`, `tanggal_kembali_aktual`, `durasi_hari`, `status`, `denda`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 'TRX-20260227-0001', 2, 2, '2026-02-27', '2026-03-09', '2026-02-27', 10, 'dikembalikan', 0, NULL, '2026-02-26 17:38:10', '2026-02-26 17:38:41'),
(2, 'TRX-20260227-0002', 2, 5, '2026-02-27', '2026-03-12', '2026-02-27', 13, 'dikembalikan', 0, NULL, '2026-02-26 17:40:04', '2026-02-26 17:42:14'),
(3, 'TRX-20260303-0003', 2, 2, '2026-03-03', '2026-03-10', '2026-03-03', 7, 'dikembalikan', 0, NULL, '2026-03-03 07:01:59', '2026-03-03 07:21:56'),
(4, 'TRX-20260303-0004', 2, 1, '2026-03-03', '2026-03-05', '2026-03-03', 1, 'dikembalikan', 0, NULL, '2026-03-03 07:02:36', '2026-03-03 07:29:15'),
(5, 'TRX-20260303-0005', 2, 3, '2026-03-03', '2026-03-06', '2026-03-03', 1, 'dikembalikan', 0, NULL, '2026-03-03 07:31:01', '2026-03-03 07:32:24'),
(6, 'TRX-20260303-0006', 2, 4, '2026-03-03', '2026-03-05', '2026-03-03', 2, 'dikembalikan', 0, NULL, '2026-03-03 07:36:29', '2026-03-03 07:37:44'),
(7, 'TRX-20260303-0007', 2, 8, '2026-03-03', '2026-03-04', '2026-03-04', 1, 'dikembalikan', 0, NULL, '2026-03-03 07:46:54', '2026-03-03 21:29:51'),
(8, 'TRX-20260303-0008', 2, 7, '2026-03-03', '2026-03-04', '2026-03-06', 1, 'terlambat', 2000, NULL, '2026-03-03 07:47:11', '2026-03-03 07:51:10'),
(9, 'TRX-20260304-0009', 2, 2, '2026-03-04', '2026-03-08', '2026-03-04', 4, 'dikembalikan', 0, NULL, '2026-03-03 21:15:05', '2026-03-03 21:29:45'),
(10, 'TRX-20260304-0010', 2, 1, '2026-03-04', '2026-03-08', '2026-03-20', 4, 'terlambat', 12000, NULL, '2026-03-03 21:16:01', '2026-03-03 21:16:38'),
(11, 'TRX-20260306-0011', 2, 2, '2026-03-06', '2026-03-09', '2026-03-13', 3, 'terlambat', 4000, NULL, '2026-03-05 19:43:05', '2026-03-05 19:44:22');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','siswa') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'siswa',
  `no_anggota` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kelas` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_hp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('aktif','nonaktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `no_anggota`, `kelas`, `no_hp`, `status`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin@perpus.com', '$2y$12$t99Z831xOfN6rOWCWWO9MuAOJWu6t3xqYEAKWlmZcy4lVaY5HkPnK', 'admin', 'ADM-0001', NULL, NULL, 'aktif', NULL, '2026-02-24 06:38:05', '2026-02-24 06:38:05'),
(2, 'Budi Santoso', 'budi@siswa.com', '$2y$12$5JgmzWkfXUv2nhxyxEN6WO6EjqVMv9YqXZvnhTzoNn05WY.3q2Qa6', 'siswa', 'SIS-0001', 'XII RPL 1', '081234567890', 'aktif', NULL, '2026-02-24 06:38:06', '2026-02-24 06:38:06');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `buku_kode_buku_unique` (`kode_buku`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `peminjaman_kode_pinjam_unique` (`kode_pinjam`),
  ADD KEY `peminjaman_user_id_foreign` (`user_id`),
  ADD KEY `peminjaman_buku_id_foreign` (`buku_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_no_anggota_unique` (`no_anggota`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `buku`
--
ALTER TABLE `buku`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD CONSTRAINT `peminjaman_buku_id_foreign` FOREIGN KEY (`buku_id`) REFERENCES `buku` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `peminjaman_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
