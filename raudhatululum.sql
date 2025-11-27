-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 27 Nov 2025 pada 12.36
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `raudhatululum`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `attendances`
--

CREATE TABLE `attendances` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_id` int(10) UNSIGNED NOT NULL,
  `class_id` int(10) UNSIGNED DEFAULT NULL,
  `tanggal` date NOT NULL,
  `status` enum('Hadir','Izin','Sakit','Alpha') NOT NULL DEFAULT 'Hadir',
  `keterangan` varchar(255) DEFAULT NULL,
  `recorded_by` int(10) UNSIGNED DEFAULT NULL,
  `recorded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `attendances`
--

INSERT INTO `attendances` (`id`, `student_id`, `class_id`, `tanggal`, `status`, `keterangan`, `recorded_by`, `recorded_at`) VALUES
(1, 1, 1, '2025-08-01', 'Hadir', '-', NULL, '2025-11-26 05:37:33'),
(2, 2, 1, '2025-08-01', 'Izin', 'Izin keluarga', NULL, '2025-11-26 05:37:33'),
(3, 5, 1, '2025-11-01', 'Sakit', '', NULL, '2025-11-26 07:43:41'),
(4, 1, 1, '2025-11-01', 'Hadir', '', NULL, '2025-11-26 07:43:41'),
(5, 4, 1, '2025-11-01', 'Sakit', '', NULL, '2025-11-26 07:43:41'),
(6, 3, 1, '2025-11-01', 'Hadir', '', NULL, '2025-11-26 07:43:41'),
(7, 2, 1, '2025-11-01', 'Sakit', '', NULL, '2025-11-26 07:43:41'),
(8, 12, 2, '2025-11-01', 'Alpha', '', 2, '2025-11-26 17:54:58'),
(9, 13, 2, '2025-11-01', 'Hadir', '', 2, '2025-11-26 17:54:58'),
(10, 14, 2, '2025-11-01', 'Hadir', '', 2, '2025-11-26 17:54:58'),
(11, 11, 2, '2025-11-01', 'Alpha', '', 2, '2025-11-26 17:54:58'),
(12, 17, 3, '2025-11-01', 'Hadir', '', NULL, '2025-11-26 08:13:26'),
(13, 15, 3, '2025-11-01', 'Izin', '', NULL, '2025-11-26 08:13:26'),
(14, 16, 3, '2025-11-01', 'Sakit', '', NULL, '2025-11-26 08:13:26'),
(15, 18, 3, '2025-11-01', 'Alpha', '', NULL, '2025-11-26 08:13:26'),
(16, 5, 1, '2025-11-26', 'Alpha', '', 2, '2025-11-26 16:47:38'),
(17, 1, 1, '2025-11-26', 'Izin', '', 2, '2025-11-26 16:47:38'),
(18, 4, 1, '2025-11-26', 'Alpha', '', 2, '2025-11-26 16:47:38'),
(19, 3, 1, '2025-11-26', 'Izin', '', 2, '2025-11-26 16:47:38'),
(20, 2, 1, '2025-11-26', 'Alpha', '', 2, '2025-11-26 16:47:38'),
(34, 27, 2, '2025-11-01', 'Hadir', '', 2, '2025-11-26 17:54:58'),
(36, 5, 1, '2025-11-27', 'Izin', '', 2, '2025-11-27 10:10:44'),
(37, 1, 1, '2025-11-27', 'Hadir', '', 2, '2025-11-27 10:10:44'),
(38, 26, 1, '2025-11-27', 'Izin', '', 2, '2025-11-27 10:10:44'),
(39, 4, 1, '2025-11-27', 'Hadir', '', 2, '2025-11-27 10:10:44'),
(40, 3, 1, '2025-11-27', 'Izin', '', 2, '2025-11-27 10:10:44'),
(41, 28, 1, '2025-11-27', 'Hadir', '', 2, '2025-11-27 10:10:44'),
(42, 2, 1, '2025-11-27', 'Izin', '', 2, '2025-11-27 10:10:44'),
(43, 12, 2, '2025-11-27', 'Hadir', '', 2, '2025-11-27 10:11:26'),
(44, 13, 2, '2025-11-27', 'Sakit', '', 2, '2025-11-27 10:11:26'),
(45, 14, 2, '2025-11-27', 'Hadir', '', 2, '2025-11-27 10:11:26'),
(46, 27, 2, '2025-11-27', 'Sakit', '', 2, '2025-11-27 10:11:26'),
(47, 11, 2, '2025-11-27', 'Hadir', '', 2, '2025-11-27 10:11:26'),
(48, 17, 3, '2025-11-27', 'Alpha', '', 2, '2025-11-27 11:22:35'),
(49, 15, 3, '2025-11-27', 'Hadir', '', 2, '2025-11-27 11:22:35'),
(50, 16, 3, '2025-11-27', 'Alpha', '', 2, '2025-11-27 11:22:35'),
(51, 18, 3, '2025-11-27', 'Hadir', '', 2, '2025-11-27 11:22:35'),
(56, 29, 3, '2025-11-27', 'Alpha', '', 2, '2025-11-27 11:22:35');

-- --------------------------------------------------------

--
-- Struktur dari tabel `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `action` varchar(200) NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `meta` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`meta`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `classes`
--

CREATE TABLE `classes` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(50) NOT NULL,
  `tahun_ajaran` varchar(20) DEFAULT NULL,
  `wali_user_id` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `classes`
--

INSERT INTO `classes` (`id`, `name`, `tahun_ajaran`, `wali_user_id`, `created_at`, `updated_at`) VALUES
(1, '7A', '2025/2026', NULL, '2025-11-26 05:36:23', '2025-11-26 05:36:23'),
(2, '7B', '2025/2026', NULL, '2025-11-26 05:36:23', '2025-11-26 05:36:23'),
(3, '8A', '2025/2026', NULL, '2025-11-26 05:36:23', '2025-11-26 05:36:23');

-- --------------------------------------------------------

--
-- Struktur dari tabel `class_students`
--

CREATE TABLE `class_students` (
  `id` int(10) UNSIGNED NOT NULL,
  `student_id` int(10) UNSIGNED NOT NULL,
  `class_id` int(10) UNSIGNED NOT NULL,
  `nisn` varchar(30) DEFAULT NULL,
  `enrolled_at` date DEFAULT NULL,
  `left_at` date DEFAULT NULL,
  `note` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `class_students`
--

INSERT INTO `class_students` (`id`, `student_id`, `class_id`, `nisn`, `enrolled_at`, `left_at`, `note`, `created_at`) VALUES
(1, 1, 1, '007101', '2025-11-26', NULL, NULL, '2025-11-26 05:37:11'),
(2, 2, 1, '007102', '2025-11-26', NULL, NULL, '2025-11-26 05:37:11'),
(3, 3, 1, '007103', '2025-11-26', NULL, NULL, '2025-11-26 05:37:11'),
(4, 4, 1, '007104', '2025-11-26', NULL, NULL, '2025-11-26 05:37:11'),
(5, 5, 1, '007105', '2025-11-26', NULL, NULL, '2025-11-26 05:37:11'),
(10, 11, 2, '007201', '2025-11-26', NULL, NULL, '2025-11-26 07:00:02'),
(11, 12, 2, '007202', '2025-11-26', NULL, NULL, '2025-11-26 07:00:02'),
(12, 13, 2, '007203', '2025-11-26', NULL, NULL, '2025-11-26 07:00:02'),
(13, 14, 2, '007204', '2025-11-26', NULL, NULL, '2025-11-26 07:00:02'),
(14, 15, 3, '008101', '2025-11-26', NULL, NULL, '2025-11-26 07:00:29'),
(15, 16, 3, '008102', '2025-11-26', NULL, NULL, '2025-11-26 07:00:29'),
(16, 17, 3, '008103', '2025-11-26', NULL, NULL, '2025-11-26 07:00:29'),
(17, 18, 3, '008104', '2025-11-26', NULL, NULL, '2025-11-26 07:00:29'),
(22, 27, 2, '321123', '2025-11-27', NULL, NULL, '2025-11-26 17:53:11'),
(25, 26, 1, '123123', '2025-11-27', NULL, NULL, '2025-11-27 07:26:12'),
(26, 28, 1, '321321', '2025-11-27', NULL, NULL, '2025-11-27 07:28:21'),
(28, 29, 3, '111222', '2025-11-27', NULL, NULL, '2025-11-27 11:21:42');

-- --------------------------------------------------------

--
-- Struktur dari tabel `facilities`
--

CREATE TABLE `facilities` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `icon` varchar(80) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `grades`
--

CREATE TABLE `grades` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_id` int(10) UNSIGNED NOT NULL,
  `class_id` int(10) UNSIGNED DEFAULT NULL,
  `jenis` enum('UH1','UH2','UTS','UAS','Tugas','Praktik','UTS Remedial') NOT NULL,
  `mapel` varchar(100) NOT NULL,
  `nilai` decimal(5,2) NOT NULL,
  `predikat` varchar(2) DEFAULT NULL,
  `recorded_by` int(10) UNSIGNED DEFAULT NULL,
  `recorded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `grades`
--

INSERT INTO `grades` (`id`, `student_id`, `class_id`, `jenis`, `mapel`, `nilai`, `predikat`, `recorded_by`, `recorded_at`) VALUES
(3, 5, 1, 'UH1', 'bahasa indonesia', 90.00, 'A', 2, '2025-11-27 10:12:23'),
(4, 1, 1, 'UH1', 'bahasa indonesia', 85.00, 'A', 2, '2025-11-27 10:12:23'),
(5, 4, 1, 'UH1', 'bahasa indonesia', 90.00, 'A', 2, '2025-11-27 10:12:23'),
(6, 3, 1, 'UH1', 'bahasa indonesia', 85.00, 'A', 2, '2025-11-27 10:12:23'),
(7, 2, 1, 'UH1', 'bahasa indonesia', 90.00, 'A', 2, '2025-11-27 10:12:23'),
(8, 12, 2, 'UH1', 'bahasa indonesia', 75.00, 'B', 2, '2025-11-26 09:44:49'),
(9, 13, 2, 'UH1', 'bahasa indonesia', 75.00, 'B', 2, '2025-11-26 09:44:49'),
(10, 14, 2, 'UH1', 'bahasa indonesia', 75.00, 'B', 2, '2025-11-26 09:44:49'),
(11, 11, 2, 'UH1', 'bahasa indonesia', 75.00, 'B', 2, '2025-11-26 09:44:49'),
(12, 12, 2, 'UH2', 'bahasa indonesia', 85.00, 'A', 2, '2025-11-26 09:45:36'),
(13, 13, 2, 'UH2', 'bahasa indonesia', 85.00, 'A', 2, '2025-11-26 09:45:36'),
(14, 14, 2, 'UH2', 'bahasa indonesia', 85.00, 'A', 2, '2025-11-26 09:45:36'),
(15, 11, 2, 'UH2', 'bahasa indonesia', 85.00, 'A', 2, '2025-11-26 09:45:36'),
(16, 5, 1, 'UH2', 'bahasa indonesia', 80.00, 'B', 2, '2025-11-27 10:12:38'),
(17, 1, 1, 'UH2', 'bahasa indonesia', 85.00, 'A', 2, '2025-11-27 10:12:38'),
(18, 4, 1, 'UH2', 'bahasa indonesia', 90.00, 'A', 2, '2025-11-27 10:12:38'),
(19, 3, 1, 'UH2', 'bahasa indonesia', 80.00, 'B', 2, '2025-11-27 10:12:38'),
(20, 2, 1, 'UH2', 'bahasa indonesia', 80.00, 'B', 2, '2025-11-27 10:12:38'),
(21, 26, 1, 'UH1', 'bahasa indonesia', 90.00, 'A', 2, '2025-11-27 10:12:23'),
(22, 28, 1, 'UH1', 'bahasa indonesia', 85.00, 'A', 2, '2025-11-27 10:12:23'),
(23, 26, 1, 'UH2', 'bahasa indonesia', 80.00, 'B', 2, '2025-11-27 10:12:38'),
(24, 28, 1, 'UH2', 'bahasa indonesia', 85.00, 'A', 2, '2025-11-27 10:12:38'),
(25, 17, 3, 'UH1', 'bahasa indonesia', 60.00, 'C', 2, '2025-11-27 11:22:46'),
(26, 15, 3, 'UH1', 'bahasa indonesia', 85.00, 'A', 2, '2025-11-27 11:22:46'),
(27, 16, 3, 'UH1', 'bahasa indonesia', 60.00, 'C', 2, '2025-11-27 11:22:46'),
(28, 18, 3, 'UH1', 'bahasa indonesia', 85.00, 'A', 2, '2025-11-27 11:22:46'),
(29, 17, 3, 'UH2', 'bahasa indonesia', 75.00, 'B', 2, '2025-11-27 10:13:26'),
(30, 15, 3, 'UH2', 'bahasa indonesia', 40.00, 'D', 2, '2025-11-27 10:13:26'),
(31, 16, 3, 'UH2', 'bahasa indonesia', 75.00, 'B', 2, '2025-11-27 10:13:26'),
(32, 18, 3, 'UH2', 'bahasa indonesia', 40.00, 'D', 2, '2025-11-27 10:13:26'),
(33, 29, 3, 'UH1', 'bahasa indonesia', 50.00, 'D', 2, '2025-11-27 11:22:46');

-- --------------------------------------------------------

--
-- Struktur dari tabel `news`
--

CREATE TABLE `news` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `excerpt` text DEFAULT NULL,
  `content` longtext DEFAULT NULL,
  `author_id` int(10) UNSIGNED DEFAULT NULL,
  `published_date` date DEFAULT NULL,
  `status` enum('draft','published') DEFAULT 'draft',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `registrations`
--

CREATE TABLE `registrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `nisn` varchar(50) DEFAULT NULL,
  `tempat_lahir` varchar(100) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` enum('L','P') DEFAULT NULL,
  `agama` enum('Islam') DEFAULT 'Islam',
  `alamat` text DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `asal_sekolah` varchar(255) DEFAULT NULL,
  `tahun_lulus` year(4) DEFAULT NULL,
  `nama_ayah` varchar(255) DEFAULT NULL,
  `pekerjaan_ayah` varchar(255) DEFAULT NULL,
  `nama_ibu` varchar(255) DEFAULT NULL,
  `pekerjaan_ibu` varchar(255) DEFAULT NULL,
  `penghasilan_orang_tua` enum('1','2','3','4') DEFAULT NULL,
  `status` enum('baru','diproses','diterima','ditolak') DEFAULT 'baru',
  `note` text DEFAULT NULL,
  `processed_by` int(11) DEFAULT NULL,
  `processed_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `registrations`
--

INSERT INTO `registrations` (`id`, `nama`, `nisn`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`, `agama`, `alamat`, `phone`, `email`, `asal_sekolah`, `tahun_lulus`, `nama_ayah`, `pekerjaan_ayah`, `nama_ibu`, `pekerjaan_ibu`, `penghasilan_orang_tua`, `status`, `note`, `processed_by`, `processed_at`, `created_at`, `updated_at`) VALUES
(1, 'papi', '123123', 'dada', '2025-10-30', 'P', 'Islam', 'adad', '081123123123', 'test@example.com', 'dwdw', '2023', 'fafa', 'fwfw', 'sasa', 'wfw', '3', 'diterima', NULL, NULL, NULL, '2025-11-25 13:08:39', '2025-11-27 11:24:28'),
(3, 'nina', '321123', 'ciamis', '2025-10-31', 'P', 'Islam', 'ciamis', '08123232323', 'bogor@test.yoru', 'ada', '2022', 'fafa', 'fwfw', 'sasa', 'ada', '1', 'diterima', NULL, NULL, NULL, '2025-11-26 17:51:34', '2025-11-26 17:53:11'),
(4, 'pepe', '333111', 'dada', '2025-11-09', 'L', 'Islam', 'adad', '08123232323', 'hacker@example.com', 'sesa', '2022', 'sasa', 'ada', 'sasa', 'wfw', '4', 'ditolak', NULL, NULL, NULL, '2025-11-26 17:52:40', '2025-11-26 17:53:29'),
(5, 'pepe', '321321', 'ciamis', '2025-11-01', 'L', 'Islam', 'adad', '081123123123', 'test@example.com', 'dwdw', '2022', 'fafa', 'ada', 'ada', 'ada', '3', 'diterima', NULL, NULL, NULL, '2025-11-27 07:01:38', '2025-11-27 10:10:08'),
(6, 'wiga', '111222', 'ciamis', '2025-11-13', 'L', 'Islam', 'ada', '08123232323', 'test@test1.com', 'ada', '2023', 'fafa', 'ada', 'sasa', 'ada', '2', 'diterima', NULL, NULL, NULL, '2025-11-27 11:21:07', '2025-11-27 11:22:09');

-- --------------------------------------------------------

--
-- Struktur dari tabel `schedules`
--

CREATE TABLE `schedules` (
  `id` int(10) UNSIGNED NOT NULL,
  `class_id` int(10) UNSIGNED NOT NULL,
  `guru_id` int(10) UNSIGNED NOT NULL,
  `hari` enum('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu') NOT NULL,
  `waktu_mulai` time NOT NULL,
  `waktu_selesai` time NOT NULL,
  `ruang` varchar(100) DEFAULT NULL,
  `mata_pelajaran` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `service_requests`
--

CREATE TABLE `service_requests` (
  `id` int(10) UNSIGNED NOT NULL,
  `layanan` varchar(150) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `processed` tinyint(1) DEFAULT 0,
  `processed_by` int(10) UNSIGNED DEFAULT NULL,
  `processed_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `students`
--

CREATE TABLE `students` (
  `id` int(10) UNSIGNED NOT NULL,
  `nisn` varchar(30) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `gender` enum('L','P') DEFAULT 'L',
  `agama` enum('Islam') DEFAULT 'Islam',
  `tempat_lahir` varchar(100) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `students`
--

INSERT INTO `students` (`id`, `nisn`, `name`, `gender`, `agama`, `tempat_lahir`, `tanggal_lahir`, `phone`, `email`, `alamat`, `created_at`, `updated_at`) VALUES
(1, '007101', 'Budi Santoso', 'L', 'Islam', 'Tasikmalaya', '2012-05-10', '081234567801', 'budi@example.com', 'Jl. Melati 1', '2025-11-26 05:36:46', '2025-11-26 05:36:46'),
(2, '007102', 'Siti Aminah', 'P', 'Islam', 'Tasikmalaya', '2012-06-12', '081234567802', 'siti@example.com', 'Jl. Melati 2', '2025-11-26 05:36:46', '2025-11-26 05:36:46'),
(3, '007103', 'Fahri Hidayat', 'L', 'Islam', 'Tasikmalaya', '2012-07-03', '081234567803', 'fahri@example.com', 'Jl. Melati 3', '2025-11-26 05:36:46', '2025-11-26 05:36:46'),
(4, '007104', 'Dewi Lestari', 'P', 'Islam', 'Tasikmalaya', '2012-08-15', '081234567804', 'dewi@example.com', 'Jl. Melati 4', '2025-11-26 05:36:46', '2025-11-26 05:36:46'),
(5, '007105', 'Ahmad Rizki', 'L', 'Islam', 'Tasikmalaya', '2012-09-20', '081234567805', 'ahmad@example.com', 'Jl. Melati 5', '2025-11-26 05:36:46', '2025-11-26 05:36:46'),
(11, '007201', 'Rizky Putra', 'L', 'Islam', 'Tasikmalaya', '2012-02-12', '081234567811', NULL, 'Tasikmalaya', '2025-11-26 06:41:30', '2025-11-26 06:41:30'),
(12, '007202', 'Ayu Kartika', 'P', 'Islam', 'Tasikmalaya', '2012-04-18', '081234567812', NULL, 'Tasikmalaya', '2025-11-26 06:41:30', '2025-11-26 06:41:30'),
(13, '007203', 'Dimas Prasetyo', 'L', 'Islam', 'Tasikmalaya', '2012-07-09', '081234567813', NULL, 'Tasikmalaya', '2025-11-26 06:41:30', '2025-11-26 06:41:30'),
(14, '007204', 'Fitri Handayani', 'P', 'Islam', 'Tasikmalaya', '2012-09-25', '081234567814', NULL, 'Tasikmalaya', '2025-11-26 06:41:30', '2025-11-26 06:41:30'),
(15, '008101', 'Joko Susilo', 'L', 'Islam', 'Tasikmalaya', '2011-01-08', '081234567821', NULL, 'Tasikmalaya', '2025-11-26 06:42:59', '2025-11-26 06:42:59'),
(16, '008102', 'Mega Wati', 'P', 'Islam', 'Tasikmalaya', '2011-03-14', '081234567822', NULL, 'Tasikmalaya', '2025-11-26 06:42:59', '2025-11-26 06:42:59'),
(17, '008103', 'Bayu Aji', 'L', 'Islam', 'Tasikmalaya', '2011-05-30', '081234567823', NULL, 'Tasikmalaya', '2025-11-26 06:42:59', '2025-11-26 06:42:59'),
(18, '008104', 'Rina Susanti', 'P', 'Islam', 'Tasikmalaya', '2011-09-02', '081234567824', NULL, 'Tasikmalaya', '2025-11-26 06:42:59', '2025-11-26 06:42:59'),
(26, '123123', 'papi', 'L', 'Islam', 'dada', '2025-10-30', '081123123123', 'test@example.com', 'adad', '2025-11-26 17:48:20', '2025-11-27 11:24:42'),
(27, '321123', 'nina', 'P', 'Islam', 'ciamis', '2025-10-31', '08123232323', 'bogor@test.yoru', 'ciamis', '2025-11-26 17:53:11', '2025-11-26 17:53:11'),
(28, '321321', 'pepe', 'L', 'Islam', 'ciamis', '2025-11-01', '081123123123', 'test@example.com', 'adad', '2025-11-27 07:28:21', '2025-11-27 07:28:21'),
(29, '111222', 'wiga', 'L', 'Islam', 'ciamis', '2025-11-13', '08123232323', 'test@test1.com', 'ada', '2025-11-27 11:21:42', '2025-11-27 11:21:42');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `username` varchar(60) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `role` enum('admin','staff','guru','siswa') NOT NULL DEFAULT 'guru',
  `nip` varchar(30) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `ttl` varchar(255) DEFAULT NULL,
  `pendidikan` varchar(100) DEFAULT NULL,
  `mata_pelajaran` varchar(100) DEFAULT NULL,
  `wali_kelas` varchar(50) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `name`, `role`, `nip`, `phone`, `ttl`, `pendidikan`, `mata_pelajaran`, `wali_kelas`, `alamat`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin@raudhatul.sch.id', '$2y$10$WoSrh1MbvltDbPfYyHgJvO6VHHrAE0IxW/slixSMpenbdZNNuvg3G', 'Admin Sekolah', 'admin', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-25 07:11:50', '2025-11-25 07:11:50'),
(2, 'dep1', 'dep1@test.com', '$2y$10$3i97Yy8C8OszuO0crmeOSuWllgMx3smUqz9Z7wJ4.7UzUlYO98Ek6', 'pipi depi11', 'guru', '121212121212121212', '987654321', 'tasik, 10 November 2025', 'SMA/SMK', 'bahasa indonesia', '7B', 'ada', '2025-11-25 09:47:41', '2025-11-25 09:47:41'),
(7, 'depi', 'depi@test.com', '$2y$10$wYjoEygbj20GA/kTlffBdu/sKQChJdwfkKUfl9sLjwAGFMTUPnE3S', 'pipi depi2', 'staff', '121212121212121212', '987654321', 'tasik, 21 November 2025', 'S3', '-', '-', 'ada', '2025-11-26 16:48:52', '2025-11-26 16:48:52');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `attendances`
--
ALTER TABLE `attendances`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ux_student_date` (`student_id`,`tanggal`),
  ADD KEY `class_id` (`class_id`),
  ADD KEY `recorded_by` (`recorded_by`),
  ADD KEY `idx_att_date` (`tanggal`);

--
-- Indeks untuk tabel `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `classes`
--
ALTER TABLE `classes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `wali_user_id` (`wali_user_id`);

--
-- Indeks untuk tabel `class_students`
--
ALTER TABLE `class_students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ux_student_class_period` (`student_id`,`class_id`),
  ADD UNIQUE KEY `uniq_student` (`student_id`),
  ADD KEY `class_id` (`class_id`);

--
-- Indeks untuk tabel `facilities`
--
ALTER TABLE `facilities`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `grades`
--
ALTER TABLE `grades`
  ADD PRIMARY KEY (`id`),
  ADD KEY `recorded_by` (`recorded_by`),
  ADD KEY `idx_grade_student` (`student_id`),
  ADD KEY `idx_grade_class` (`class_id`);

--
-- Indeks untuk tabel `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `author_id` (`author_id`);

--
-- Indeks untuk tabel `registrations`
--
ALTER TABLE `registrations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_reg_status` (`status`);

--
-- Indeks untuk tabel `schedules`
--
ALTER TABLE `schedules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `class_id` (`class_id`),
  ADD KEY `guru_id` (`guru_id`);

--
-- Indeks untuk tabel `service_requests`
--
ALTER TABLE `service_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `processed_by` (`processed_by`),
  ADD KEY `idx_service_layanan` (`layanan`);

--
-- Indeks untuk tabel `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nisn` (`nisn`),
  ADD KEY `idx_nisn` (`nisn`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_role` (`role`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `attendances`
--
ALTER TABLE `attendances`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT untuk tabel `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `classes`
--
ALTER TABLE `classes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `class_students`
--
ALTER TABLE `class_students`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT untuk tabel `facilities`
--
ALTER TABLE `facilities`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `grades`
--
ALTER TABLE `grades`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT untuk tabel `news`
--
ALTER TABLE `news`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `registrations`
--
ALTER TABLE `registrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `schedules`
--
ALTER TABLE `schedules`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `service_requests`
--
ALTER TABLE `service_requests`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `students`
--
ALTER TABLE `students`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `attendances`
--
ALTER TABLE `attendances`
  ADD CONSTRAINT `attendances_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendances_ibfk_2` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `attendances_ibfk_3` FOREIGN KEY (`recorded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `classes`
--
ALTER TABLE `classes`
  ADD CONSTRAINT `classes_ibfk_1` FOREIGN KEY (`wali_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `class_students`
--
ALTER TABLE `class_students`
  ADD CONSTRAINT `class_students_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `class_students_ibfk_2` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `grades`
--
ALTER TABLE `grades`
  ADD CONSTRAINT `grades_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `grades_ibfk_2` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `grades_ibfk_3` FOREIGN KEY (`recorded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `news`
--
ALTER TABLE `news`
  ADD CONSTRAINT `news_ibfk_1` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `schedules`
--
ALTER TABLE `schedules`
  ADD CONSTRAINT `schedules_ibfk_1` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `schedules_ibfk_2` FOREIGN KEY (`guru_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `service_requests`
--
ALTER TABLE `service_requests`
  ADD CONSTRAINT `service_requests_ibfk_1` FOREIGN KEY (`processed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
