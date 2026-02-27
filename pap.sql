-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 25, 2026 at 05:18 AM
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
-- Database: `pap`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_02_25_000010_create_tb_user_table', 1),
(5, '2026_02_25_000020_create_tb_kendaraan_table', 1),
(6, '2026_02_25_000030_create_tb_tarif_table', 1),
(7, '2026_02_25_000040_create_tb_area_parkir_table', 1),
(8, '2026_02_25_000050_create_tb_transaksi_table', 1),
(9, '2026_02_25_000060_create_tb_log_aktivitas_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('q6Lxsp9SliPlF59bKbDNMiY0UsQ02GzrKvuvwDfk', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTHdYcVB4d1BhMmI5S0psSTNxVFZ0Z29RQ2JsZUtrZTZIYXFaRFZ0RSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1771991491);

-- --------------------------------------------------------

--
-- Table structure for table `tb_area_parkir`
--

CREATE TABLE `tb_area_parkir` (
  `id_area` bigint(20) UNSIGNED NOT NULL,
  `nama_area` varchar(100) NOT NULL,
  `kapasitas` int(10) UNSIGNED NOT NULL,
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tb_area_parkir`
--

INSERT INTO `tb_area_parkir` (`id_area`, `nama_area`, `kapasitas`, `status`, `created_at`, `updated_at`) VALUES
(1, 'BUJANGINAM', 10, 'aktif', '2026-02-24 20:03:41', '2026-02-24 20:03:41'),
(2, 'WOI BUJANG', 5, 'aktif', '2026-02-24 20:03:53', '2026-02-24 20:03:53');

-- --------------------------------------------------------

--
-- Table structure for table `tb_kendaraan`
--

CREATE TABLE `tb_kendaraan` (
  `id_kendaraan` bigint(20) UNSIGNED NOT NULL,
  `jenis_kendaraan` enum('motor','mobil') NOT NULL,
  `plat_kendaraan` varchar(20) NOT NULL,
  `warna` varchar(50) DEFAULT NULL,
  `pemilik_kendaraan` varchar(100) DEFAULT NULL,
  `id_user` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tb_kendaraan`
--

INSERT INTO `tb_kendaraan` (`id_kendaraan`, `jenis_kendaraan`, `plat_kendaraan`, `warna`, `pemilik_kendaraan`, `id_user`, `created_at`, `updated_at`) VALUES
(1, 'motor', 'BP 6019 IC', 'putih', 'hangnadim', NULL, '2026-02-24 20:04:34', '2026-02-24 20:04:34'),
(2, 'motor', 'BP 6119 IC', 'merah', 'c', NULL, '2026-02-24 20:05:48', '2026-02-24 20:05:48'),
(3, 'mobil', 'BP6019IC', 'MERAH', 'hangnadim', NULL, '2026-02-24 20:12:37', '2026-02-24 20:12:37'),
(4, 'motor', 'asd', 'asd', 'asd', NULL, '2026-02-24 20:15:28', '2026-02-24 20:15:28'),
(5, 'mobil', 'BP1828IC', 'merah', 'HANGKEPON', NULL, '2026-02-24 20:19:21', '2026-02-24 20:19:21'),
(6, 'mobil', 'BP1928KO', 'UNGU JANDA', 'HANGNADONG', NULL, '2026-02-24 20:24:48', '2026-02-24 20:24:48'),
(7, 'mobil', 'BP1111II', 'putih', 'HANGOPET', NULL, '2026-02-24 20:25:55', '2026-02-24 20:25:55'),
(8, 'mobil', 'BP10IC', 'HITAM', 'SITI', NULL, '2026-02-24 20:33:58', '2026-02-24 20:33:58');

-- --------------------------------------------------------

--
-- Table structure for table `tb_log_aktivitas`
--

CREATE TABLE `tb_log_aktivitas` (
  `id_log` bigint(20) UNSIGNED NOT NULL,
  `id_user` bigint(20) UNSIGNED NOT NULL,
  `aktivitas` varchar(255) NOT NULL,
  `waktu_aktivitas` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tb_log_aktivitas`
--

INSERT INTO `tb_log_aktivitas` (`id_log`, `id_user`, `aktivitas`, `waktu_aktivitas`, `created_at`, `updated_at`) VALUES
(1, 1, 'Membuat admin pertama kali', '2026-02-25 02:45:32', '2026-02-24 19:45:32', '2026-02-24 19:45:32'),
(2, 1, 'Login ke sistem', '2026-02-25 02:51:07', '2026-02-24 19:51:07', '2026-02-24 19:51:07'),
(3, 1, 'Membuat user baru: admin2', '2026-02-25 02:51:37', '2026-02-24 19:51:37', '2026-02-24 19:51:37'),
(4, 1, 'Logout dari sistem', '2026-02-25 02:51:42', '2026-02-24 19:51:42', '2026-02-24 19:51:42'),
(5, 1, 'Login ke sistem', '2026-02-25 02:51:48', '2026-02-24 19:51:48', '2026-02-24 19:51:48'),
(6, 1, 'Mengubah user: admin2', '2026-02-25 02:52:02', '2026-02-24 19:52:02', '2026-02-24 19:52:02'),
(7, 1, 'Logout dari sistem', '2026-02-25 02:52:05', '2026-02-24 19:52:05', '2026-02-24 19:52:05'),
(10, 1, 'Login ke sistem', '2026-02-25 02:52:19', '2026-02-24 19:52:19', '2026-02-24 19:52:19'),
(11, 1, 'Menghapus user: admin2', '2026-02-25 02:52:26', '2026-02-24 19:52:26', '2026-02-24 19:52:26'),
(12, 1, 'Logout dari sistem', '2026-02-25 02:58:22', '2026-02-24 19:58:22', '2026-02-24 19:58:22'),
(13, 2, 'Login ke sistem', '2026-02-25 02:58:26', '2026-02-24 19:58:26', '2026-02-24 19:58:26'),
(14, 2, 'Logout dari sistem', '2026-02-25 02:58:50', '2026-02-24 19:58:50', '2026-02-24 19:58:50'),
(15, 3, 'Login ke sistem', '2026-02-25 02:58:57', '2026-02-24 19:58:57', '2026-02-24 19:58:57'),
(16, 3, 'Logout dari sistem', '2026-02-25 02:59:21', '2026-02-24 19:59:21', '2026-02-24 19:59:21'),
(17, 2, 'Login ke sistem', '2026-02-25 02:59:26', '2026-02-24 19:59:26', '2026-02-24 19:59:26'),
(18, 2, 'Logout dari sistem', '2026-02-25 03:03:13', '2026-02-24 20:03:13', '2026-02-24 20:03:13'),
(19, 1, 'Login ke sistem', '2026-02-25 03:03:16', '2026-02-24 20:03:16', '2026-02-24 20:03:16'),
(20, 1, 'Menambah area parkir: BUJANGINAM', '2026-02-25 03:03:41', '2026-02-24 20:03:41', '2026-02-24 20:03:41'),
(21, 1, 'Menambah area parkir: WOI BUJANG', '2026-02-25 03:03:53', '2026-02-24 20:03:53', '2026-02-24 20:03:53'),
(22, 1, 'Logout dari sistem', '2026-02-25 03:03:55', '2026-02-24 20:03:55', '2026-02-24 20:03:55'),
(23, 2, 'Login ke sistem', '2026-02-25 03:04:00', '2026-02-24 20:04:00', '2026-02-24 20:04:00'),
(24, 2, 'Transaksi masuk untuk kendaraan BP 6019 IC', '2026-02-25 03:04:34', '2026-02-24 20:04:34', '2026-02-24 20:04:34'),
(25, 2, 'Transaksi keluar untuk kendaraan BP 6019 IC', '2026-02-25 03:04:45', '2026-02-24 20:04:45', '2026-02-24 20:04:45'),
(26, 2, 'Transaksi masuk untuk kendaraan BP 6019 IC', '2026-02-25 03:05:14', '2026-02-24 20:05:14', '2026-02-24 20:05:14'),
(27, 2, 'Transaksi masuk untuk kendaraan BP 6119 IC', '2026-02-25 03:05:48', '2026-02-24 20:05:48', '2026-02-24 20:05:48'),
(28, 2, 'Logout dari sistem', '2026-02-25 03:05:56', '2026-02-24 20:05:56', '2026-02-24 20:05:56'),
(29, 1, 'Login ke sistem', '2026-02-25 03:06:00', '2026-02-24 20:06:00', '2026-02-24 20:06:00'),
(30, 1, 'Logout dari sistem', '2026-02-25 03:06:18', '2026-02-24 20:06:18', '2026-02-24 20:06:18'),
(31, 1, 'Login ke sistem', '2026-02-25 03:07:31', '2026-02-24 20:07:31', '2026-02-24 20:07:31'),
(32, 1, 'Logout dari sistem', '2026-02-25 03:08:39', '2026-02-24 20:08:39', '2026-02-24 20:08:39'),
(33, 2, 'Login ke sistem', '2026-02-25 03:08:46', '2026-02-24 20:08:46', '2026-02-24 20:08:46'),
(34, 2, 'Logout dari sistem', '2026-02-25 03:09:08', '2026-02-24 20:09:08', '2026-02-24 20:09:08'),
(35, 1, 'Login ke sistem', '2026-02-25 03:09:13', '2026-02-24 20:09:13', '2026-02-24 20:09:13'),
(36, 1, 'Menambah tarif untuk motor', '2026-02-25 03:09:27', '2026-02-24 20:09:27', '2026-02-24 20:09:27'),
(37, 1, 'Menambah tarif untuk mobil', '2026-02-25 03:09:44', '2026-02-24 20:09:44', '2026-02-24 20:09:44'),
(38, 1, 'Logout dari sistem', '2026-02-25 03:09:59', '2026-02-24 20:09:59', '2026-02-24 20:09:59'),
(39, 2, 'Login ke sistem', '2026-02-25 03:10:03', '2026-02-24 20:10:03', '2026-02-24 20:10:03'),
(40, 2, 'Transaksi keluar untuk kendaraan BP 6019 IC', '2026-02-25 03:10:09', '2026-02-24 20:10:09', '2026-02-24 20:10:09'),
(41, 2, 'Transaksi keluar untuk kendaraan BP 6119 IC', '2026-02-25 03:10:31', '2026-02-24 20:10:31', '2026-02-24 20:10:31'),
(42, 2, 'Logout dari sistem', '2026-02-25 03:10:47', '2026-02-24 20:10:47', '2026-02-24 20:10:47'),
(43, 1, 'Login ke sistem', '2026-02-25 03:10:50', '2026-02-24 20:10:50', '2026-02-24 20:10:50'),
(44, 1, 'Logout dari sistem', '2026-02-25 03:10:51', '2026-02-24 20:10:51', '2026-02-24 20:10:51'),
(45, 3, 'Login ke sistem', '2026-02-25 03:10:54', '2026-02-24 20:10:54', '2026-02-24 20:10:54'),
(46, 3, 'Logout dari sistem', '2026-02-25 03:12:03', '2026-02-24 20:12:03', '2026-02-24 20:12:03'),
(47, 2, 'Login ke sistem', '2026-02-25 03:12:07', '2026-02-24 20:12:07', '2026-02-24 20:12:07'),
(48, 2, 'Transaksi masuk untuk kendaraan BP6019IC', '2026-02-25 03:12:37', '2026-02-24 20:12:37', '2026-02-24 20:12:37'),
(49, 2, 'Transaksi keluar untuk kendaraan BP6019IC', '2026-02-25 03:14:38', '2026-02-24 20:14:38', '2026-02-24 20:14:38'),
(50, 2, 'Transaksi masuk untuk kendaraan asd', '2026-02-25 03:15:28', '2026-02-24 20:15:28', '2026-02-24 20:15:28'),
(51, 2, 'Transaksi keluar untuk kendaraan asd', '2026-02-25 03:15:33', '2026-02-24 20:15:33', '2026-02-24 20:15:33'),
(52, 2, 'Logout dari sistem', '2026-02-25 03:15:50', '2026-02-24 20:15:50', '2026-02-24 20:15:50'),
(53, 3, 'Login ke sistem', '2026-02-25 03:15:55', '2026-02-24 20:15:55', '2026-02-24 20:15:55'),
(54, 3, 'Logout dari sistem', '2026-02-25 03:16:30', '2026-02-24 20:16:30', '2026-02-24 20:16:30'),
(55, 1, 'Login ke sistem', '2026-02-25 03:16:32', '2026-02-24 20:16:32', '2026-02-24 20:16:32'),
(56, 1, 'Logout dari sistem', '2026-02-25 03:18:38', '2026-02-24 20:18:38', '2026-02-24 20:18:38'),
(57, 2, 'Login ke sistem', '2026-02-25 03:18:41', '2026-02-24 20:18:41', '2026-02-24 20:18:41'),
(58, 2, 'Transaksi masuk untuk kendaraan BP1828IC', '2026-02-25 03:19:21', '2026-02-24 20:19:21', '2026-02-24 20:19:21'),
(59, 2, 'Transaksi keluar untuk kendaraan BP1828IC', '2026-02-25 03:20:06', '2026-02-24 20:20:06', '2026-02-24 20:20:06'),
(60, 2, 'Logout dari sistem', '2026-02-25 03:23:28', '2026-02-24 20:23:28', '2026-02-24 20:23:28'),
(61, 2, 'Login ke sistem', '2026-02-25 03:23:29', '2026-02-24 20:23:29', '2026-02-24 20:23:29'),
(62, 2, 'Transaksi masuk untuk kendaraan BP 6019 IC', '2026-02-25 03:23:39', '2026-02-24 20:23:39', '2026-02-24 20:23:39'),
(63, 2, 'Transaksi keluar untuk kendaraan BP 6019 IC', '2026-02-25 03:23:45', '2026-02-24 20:23:45', '2026-02-24 20:23:45'),
(64, 2, 'Transaksi masuk untuk kendaraan asd', '2026-02-25 03:24:02', '2026-02-24 20:24:02', '2026-02-24 20:24:02'),
(65, 2, 'Transaksi masuk untuk kendaraan BP1928KO', '2026-02-25 03:24:48', '2026-02-24 20:24:48', '2026-02-24 20:24:48'),
(66, 2, 'Transaksi masuk untuk kendaraan BP1111II', '2026-02-25 03:25:55', '2026-02-24 20:25:55', '2026-02-24 20:25:55'),
(67, 2, 'Transaksi masuk untuk kendaraan BP10IC', '2026-02-25 03:33:58', '2026-02-24 20:33:58', '2026-02-24 20:33:58'),
(68, 2, 'Logout dari sistem', '2026-02-25 03:38:59', '2026-02-24 20:38:59', '2026-02-24 20:38:59'),
(69, 3, 'Login ke sistem', '2026-02-25 03:39:13', '2026-02-24 20:39:13', '2026-02-24 20:39:13'),
(70, 3, 'Logout dari sistem', '2026-02-25 03:39:42', '2026-02-24 20:39:42', '2026-02-24 20:39:42'),
(71, 1, 'Login ke sistem', '2026-02-25 03:40:06', '2026-02-24 20:40:06', '2026-02-24 20:40:06'),
(72, 1, 'Logout dari sistem', '2026-02-25 03:40:40', '2026-02-24 20:40:40', '2026-02-24 20:40:40'),
(73, 1, 'Login ke sistem', '2026-02-25 03:41:19', '2026-02-24 20:41:19', '2026-02-24 20:41:19'),
(74, 1, 'Logout dari sistem', '2026-02-25 03:42:15', '2026-02-24 20:42:15', '2026-02-24 20:42:15'),
(75, 1, 'Login ke sistem', '2026-02-25 03:45:56', '2026-02-24 20:45:56', '2026-02-24 20:45:56'),
(76, 1, 'Logout dari sistem', '2026-02-25 03:46:32', '2026-02-24 20:46:32', '2026-02-24 20:46:32'),
(77, 1, 'Login ke sistem', '2026-02-25 03:46:38', '2026-02-24 20:46:38', '2026-02-24 20:46:38'),
(78, 1, 'Logout dari sistem', '2026-02-25 03:46:43', '2026-02-24 20:46:43', '2026-02-24 20:46:43'),
(79, 1, 'Login ke sistem', '2026-02-25 03:48:12', '2026-02-24 20:48:12', '2026-02-24 20:48:12'),
(80, 1, 'Logout dari sistem', '2026-02-25 03:48:48', '2026-02-24 20:48:48', '2026-02-24 20:48:48'),
(81, 1, 'Login ke sistem', '2026-02-25 03:51:24', '2026-02-24 20:51:24', '2026-02-24 20:51:24'),
(82, 1, 'Logout dari sistem', '2026-02-25 03:51:31', '2026-02-24 20:51:31', '2026-02-24 20:51:31');

-- --------------------------------------------------------

--
-- Table structure for table `tb_tarif`
--

CREATE TABLE `tb_tarif` (
  `id_tarif` bigint(20) UNSIGNED NOT NULL,
  `jenis_kendaraan` enum('motor','mobil') NOT NULL,
  `tarif_per_jam` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tb_tarif`
--

INSERT INTO `tb_tarif` (`id_tarif`, `jenis_kendaraan`, `tarif_per_jam`, `created_at`, `updated_at`) VALUES
(1, 'motor', 1000.00, '2026-02-24 20:09:27', '2026-02-24 20:09:27'),
(2, 'mobil', 5000.00, '2026-02-24 20:09:44', '2026-02-24 20:09:44');

-- --------------------------------------------------------

--
-- Table structure for table `tb_transaksi`
--

CREATE TABLE `tb_transaksi` (
  `id_transaksi` bigint(20) UNSIGNED NOT NULL,
  `id_kendaraan` bigint(20) UNSIGNED NOT NULL,
  `waktu_masuk` datetime NOT NULL,
  `waktu_keluar` datetime DEFAULT NULL,
  `durasi` int(10) UNSIGNED DEFAULT NULL,
  `biaya_total` decimal(10,2) DEFAULT NULL,
  `status` enum('masuk','keluar') NOT NULL DEFAULT 'masuk',
  `id_user` bigint(20) UNSIGNED NOT NULL,
  `id_area` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tb_transaksi`
--

INSERT INTO `tb_transaksi` (`id_transaksi`, `id_kendaraan`, `waktu_masuk`, `waktu_keluar`, `durasi`, `biaya_total`, `status`, `id_user`, `id_area`, `created_at`, `updated_at`) VALUES
(1, 1, '2026-02-25 03:04:34', '2026-02-25 03:04:45', 1, 0.00, 'keluar', 2, 2, '2026-02-24 20:04:34', '2026-02-24 20:04:45'),
(2, 1, '2026-02-25 03:05:14', '2026-02-25 03:10:09', 1, 1000.00, 'keluar', 2, 2, '2026-02-24 20:05:14', '2026-02-24 20:10:09'),
(3, 2, '2026-02-25 03:05:48', '2026-02-25 03:10:31', 1, 1000.00, 'keluar', 2, 1, '2026-02-24 20:05:48', '2026-02-24 20:10:31'),
(4, 3, '2026-02-25 03:12:37', '2026-02-25 03:14:38', 1, 5000.00, 'keluar', 2, 1, '2026-02-24 20:12:37', '2026-02-24 20:14:38'),
(5, 4, '2026-02-25 03:15:28', '2026-02-25 03:15:33', 1, 1000.00, 'keluar', 2, 1, '2026-02-24 20:15:28', '2026-02-24 20:15:33'),
(6, 5, '2026-02-25 03:19:21', '2026-02-25 03:20:06', 1, 5000.00, 'keluar', 2, 1, '2026-02-24 20:19:21', '2026-02-24 20:20:06'),
(7, 1, '2026-02-25 03:23:39', '2026-02-25 03:23:45', 1, 1000.00, 'keluar', 2, 1, '2026-02-24 20:23:39', '2026-02-24 20:23:45'),
(8, 4, '2026-02-25 03:24:02', NULL, NULL, NULL, 'masuk', 2, 2, '2026-02-24 20:24:02', '2026-02-24 20:24:02'),
(9, 6, '2026-02-25 03:24:48', NULL, NULL, NULL, 'masuk', 2, 2, '2026-02-24 20:24:48', '2026-02-24 20:24:48'),
(10, 7, '2026-02-25 03:25:55', NULL, NULL, NULL, 'masuk', 2, 1, '2026-02-24 20:25:55', '2026-02-24 20:25:55'),
(11, 8, '2026-02-25 03:33:58', NULL, NULL, NULL, 'masuk', 2, 1, '2026-02-24 20:33:58', '2026-02-24 20:33:58');

-- --------------------------------------------------------

--
-- Table structure for table `tb_user`
--

CREATE TABLE `tb_user` (
  `id_user` bigint(20) UNSIGNED NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','petugas','owner') NOT NULL DEFAULT 'petugas',
  `status_aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tb_user`
--

INSERT INTO `tb_user` (`id_user`, `nama_lengkap`, `username`, `password`, `role`, `status_aktif`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin', '$2y$12$Vl6Ednx.8gomxaXcgxdUWOV6ZBUg/cF0Wiv9YkMrSLDvwR7gO7J8u', 'admin', 1, '2026-02-24 19:45:32', '2026-02-24 19:45:32'),
(2, 'petugas', 'petugas', '$2y$12$JYZgVnuHW5NkfKiXJ7t5Ke743PHwUxnR0ckL11/fdL35PGO4BSuEG', 'petugas', 1, NULL, '2026-02-24 19:58:26'),
(3, 'owner', 'owner', '$2y$12$SBa9Nh0q4CgLeNyMuA3Bu.VKHY90QdRMt3Cypkv58gQF9Ku3CdPfW', 'owner', 1, NULL, '2026-02-24 19:58:57');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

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
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `tb_area_parkir`
--
ALTER TABLE `tb_area_parkir`
  ADD PRIMARY KEY (`id_area`);

--
-- Indexes for table `tb_kendaraan`
--
ALTER TABLE `tb_kendaraan`
  ADD PRIMARY KEY (`id_kendaraan`),
  ADD KEY `tb_kendaraan_id_user_foreign` (`id_user`),
  ADD KEY `tb_kendaraan_plat_kendaraan_index` (`plat_kendaraan`);

--
-- Indexes for table `tb_log_aktivitas`
--
ALTER TABLE `tb_log_aktivitas`
  ADD PRIMARY KEY (`id_log`),
  ADD KEY `tb_log_aktivitas_id_user_foreign` (`id_user`);

--
-- Indexes for table `tb_tarif`
--
ALTER TABLE `tb_tarif`
  ADD PRIMARY KEY (`id_tarif`),
  ADD UNIQUE KEY `tb_tarif_jenis_kendaraan_unique` (`jenis_kendaraan`);

--
-- Indexes for table `tb_transaksi`
--
ALTER TABLE `tb_transaksi`
  ADD PRIMARY KEY (`id_transaksi`),
  ADD KEY `tb_transaksi_id_kendaraan_foreign` (`id_kendaraan`),
  ADD KEY `tb_transaksi_id_user_foreign` (`id_user`),
  ADD KEY `tb_transaksi_id_area_foreign` (`id_area`),
  ADD KEY `tb_transaksi_status_index` (`status`),
  ADD KEY `tb_transaksi_waktu_masuk_index` (`waktu_masuk`);

--
-- Indexes for table `tb_user`
--
ALTER TABLE `tb_user`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `tb_user_username_unique` (`username`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tb_area_parkir`
--
ALTER TABLE `tb_area_parkir`
  MODIFY `id_area` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tb_kendaraan`
--
ALTER TABLE `tb_kendaraan`
  MODIFY `id_kendaraan` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tb_log_aktivitas`
--
ALTER TABLE `tb_log_aktivitas`
  MODIFY `id_log` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=83;

--
-- AUTO_INCREMENT for table `tb_tarif`
--
ALTER TABLE `tb_tarif`
  MODIFY `id_tarif` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tb_transaksi`
--
ALTER TABLE `tb_transaksi`
  MODIFY `id_transaksi` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `tb_user`
--
ALTER TABLE `tb_user`
  MODIFY `id_user` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tb_kendaraan`
--
ALTER TABLE `tb_kendaraan`
  ADD CONSTRAINT `tb_kendaraan_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `tb_user` (`id_user`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `tb_log_aktivitas`
--
ALTER TABLE `tb_log_aktivitas`
  ADD CONSTRAINT `tb_log_aktivitas_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `tb_user` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tb_transaksi`
--
ALTER TABLE `tb_transaksi`
  ADD CONSTRAINT `tb_transaksi_id_area_foreign` FOREIGN KEY (`id_area`) REFERENCES `tb_area_parkir` (`id_area`) ON UPDATE CASCADE,
  ADD CONSTRAINT `tb_transaksi_id_kendaraan_foreign` FOREIGN KEY (`id_kendaraan`) REFERENCES `tb_kendaraan` (`id_kendaraan`) ON UPDATE CASCADE,
  ADD CONSTRAINT `tb_transaksi_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `tb_user` (`id_user`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
