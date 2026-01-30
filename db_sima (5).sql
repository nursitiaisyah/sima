-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 30, 2026 at 01:50 AM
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
-- Database: `db_sima`
--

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
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_01_21_160000_create_tb_fakultas_table', 1),
(5, '2026_01_21_160500_create_tb_jurusan_table', 1),
(6, '2026_01_21_161000_create_tb_mahasiswa_table', 1),
(7, '2026_01_22_153043_create_tb_dosen_table', 1),
(8, '2026_01_24_152338_create_tb_dosen_table', 2),
(9, '2026_01_25_061127_create_matakuliahs_table', 3),
(10, '2026_01_26_084050_create_tb_nilai_table', 4),
(12, '2026_01_27_061004_add_angkatan_status_to_tb_mahasiswa_table', 5),
(13, '2026_01_27_084145_create_tb_tahun_akademik_table', 6),
(14, '2026_01_27_123300_create_tb_pengampu_table', 7),
(16, '2026_01_29_061029_create_tb_krs_table', 8);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('JNofbsRMV8w6eqMsKdSw0UaRxetXjCahsmk8p3XH', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTElrWmtscUxnQzNzSDMwc0ZyZkJvZ295djNzOU04MXRpUWhRc0lUUCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7Tjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1769737749),
('r7tHbiOJixzXs9l5sPpJ0cjqeqSisVzfofcfZjkb', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicTZpc05VSXFPNkJlZ3huc2F3Z1lzRXFIQWdLQ2hHUVdxUXJxb25pRCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjU6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9rcnMiO3M6NToicm91dGUiO3M6OToia3JzLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1769671398);

-- --------------------------------------------------------

--
-- Table structure for table `tb_dosen`
--

CREATE TABLE `tb_dosen` (
  `id_dosen` bigint UNSIGNED NOT NULL,
  `nidn` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_dosen` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kelamin` enum('L','P') COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_tlp` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_jurusan` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tb_dosen`
--

INSERT INTO `tb_dosen` (`id_dosen`, `nidn`, `nama_dosen`, `jenis_kelamin`, `no_tlp`, `email`, `id_jurusan`, `created_at`, `updated_at`) VALUES
(16, '0711018801', 'Dr. Ir. Kurniawan, M.T.', 'L', '081222333444', 'kurniawan@univ.ac.id', 22, '2026-01-26 08:16:12', '2026-01-26 08:16:12'),
(17, '0712058502', 'Siti Rahmawati, M.Si.', 'P', '081233344455', 'siti.rahma@univ.ac.id', 23, '2026-01-26 08:16:12', '2026-01-26 08:16:12'),
(18, '0715089003', 'Andi Wijaya, M.Kom.', 'L', '081244455566', 'andi.wijaya@univ.ac.id', 24, '2026-01-26 08:16:12', '2026-01-26 08:16:12'),
(19, '0720108204', 'Budi Hartono, Ph.D.', 'L', '081255566677', 'budi.hartono@univ.ac.id', 25, '2026-01-26 08:16:12', '2026-01-26 08:16:12'),
(20, '0705038705', 'Rina Lestari, M.Ak.', 'P', '081266677788', 'rina.lestari@univ.ac.id', 33, '2026-01-26 08:16:12', '2026-01-26 08:16:12'),
(21, '0718128406', 'Hendra Sucipto, M.E.', 'L', '081277788899', 'hendra.s@univ.ac.id', 34, '2026-01-26 08:16:12', '2026-01-26 08:16:12'),
(22, '0722098907', 'Dr. Maya Indah, M.Si.', 'P', '081288899900', 'maya.indah@univ.ac.id', 36, '2026-01-26 08:16:12', '2026-01-26 08:16:12'),
(23, '0730019108', 'Yusuf Mansur, M.Hum.', 'L', '081299900011', 'yusuf.m@univ.ac.id', 38, '2026-01-26 08:16:12', '2026-01-26 08:16:12'),
(24, '0714048609', 'Eka Putri, M.Sn.', 'P', '081311122233', 'eka.putri@univ.ac.id', 22, '2026-01-26 08:16:12', '2026-01-26 08:16:12'),
(25, '0725068310', 'Dr. Ahmad Fauzi, M.T.', 'L', '081322233344', 'ahmad.fauzi@univ.ac.id', 24, '2026-01-26 08:16:12', '2026-01-26 08:16:12');

-- --------------------------------------------------------

--
-- Table structure for table `tb_fakultas`
--

CREATE TABLE `tb_fakultas` (
  `id_fakultas` bigint UNSIGNED NOT NULL,
  `kode_fakultas` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_fakultas` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `dekan` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tb_fakultas`
--

INSERT INTO `tb_fakultas` (`id_fakultas`, `kode_fakultas`, `nama_fakultas`, `dekan`, `created_at`, `updated_at`) VALUES
(2, 'FE', 'Fakultas Ekonomi', 'Dr. Siti Aminah', '2026-01-22 16:28:49', '2026-01-22 16:28:49'),
(3, 'FH', 'Fakultas Hukum', 'Dr. Bambang Wijaya', '2026-01-22 16:28:49', '2026-01-22 16:28:49'),
(4, 'FISIP', 'Fakultas Ilmu Sosial dan Politik', 'Dr. Rina Kartika', '2026-01-22 16:28:49', '2026-01-22 16:28:49'),
(5, 'FMIPA', 'Fakultas Matematika dan Ilmu Pengetahuan Alam', 'Dr. Agus Prasetyo', '2026-01-22 16:28:49', '2026-01-22 16:28:49'),
(7, 'FT', 'Fakultas Teknik', 'Dr. Ir. Budi Santoso', '2026-01-24 13:17:11', '2026-01-24 13:17:11'),
(8, 'FK', 'Fakultas Kedokteran', 'Dr. Maya Sari', '2026-01-24 13:17:11', '2026-01-24 13:17:11'),
(9, 'FIKOM', 'Fakultas Ilmu Komunikasi', 'Dr. Dedi Pratama', '2026-01-24 13:17:11', '2026-01-24 13:17:11'),
(10, 'FIKTI', 'Fakultas Ilmu Komputer', 'Dr. Tech. Infor', '2026-01-26 08:08:14', '2026-01-26 08:08:14'),
(11, 'FAPERTA', 'Fakultas Pertanian', 'Dr. Ir. Tani Mulya', '2026-01-26 08:08:14', '2026-01-26 08:08:14'),
(12, 'FPIK', 'Fakultas Perikanan dan Ilmu Kelautan', 'Dr. Maritim', '2026-01-26 08:08:14', '2026-01-26 08:08:14'),
(13, 'FAPET', 'Fakultas Peternakan', 'Dr. Ir. Ternak Jaya', '2026-01-26 08:08:14', '2026-01-26 08:08:14'),
(14, 'FTP', 'Fakultas Teknologi Pertanian', 'Dr. Tekno Pangan', '2026-01-26 08:08:14', '2026-01-26 08:08:14'),
(15, 'FEB', 'Fakultas Ekonomi dan Bisnis', 'Dr. Ekon Akun', '2026-01-26 08:08:14', '2026-01-26 08:08:14'),
(16, 'FIB', 'Fakultas Ilmu Budaya', 'Dr. Sastra Dunia', '2026-01-26 08:08:14', '2026-01-26 08:08:14');

-- --------------------------------------------------------

--
-- Table structure for table `tb_jurusan`
--

CREATE TABLE `tb_jurusan` (
  `id_jurusan` bigint UNSIGNED NOT NULL,
  `kode_jurusan` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_jurusan` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_fakultas` bigint UNSIGNED DEFAULT NULL,
  `kaprodi` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tb_jurusan`
--

INSERT INTO `tb_jurusan` (`id_jurusan`, `kode_jurusan`, `nama_jurusan`, `id_fakultas`, `kaprodi`, `created_at`, `updated_at`) VALUES
(15, 'KD-PD', 'Pendidikan Dokter', 8, 'dr. Sehat, Sp.A', '2026-01-26 08:08:49', '2026-01-26 08:08:49'),
(16, 'KD-IK', 'Ilmu Keperawatan', 8, 'Ns. Rawat, M.Kep', '2026-01-26 08:08:49', '2026-01-26 08:08:49'),
(17, 'KD-FR', 'Farmasi', 8, 'apt. Obat, M.Si', '2026-01-26 08:08:49', '2026-01-26 08:08:49'),
(18, 'KD-IG', 'Ilmu Gizi', 8, 'Dr. Nutrisi, M.Gizi', '2026-01-26 08:08:49', '2026-01-26 08:08:49'),
(19, 'FT-TM', 'Teknik Mesin', 7, 'Ir. Mesin, M.T', '2026-01-26 08:08:49', '2026-01-26 08:08:49'),
(20, 'FT-TE', 'Teknik Elektro', 7, 'Ir. Listrik, M.T', '2026-01-26 08:08:49', '2026-01-26 08:08:49'),
(21, 'FT-TI', 'Teknik Industri', 7, 'Ir. Pabrik, M.T', '2026-01-26 08:08:49', '2026-01-26 08:08:49'),
(22, 'FT-AR', 'Arsitektur', 7, 'Ars. Bangun, M.T', '2026-01-26 08:08:49', '2026-01-26 08:08:49'),
(23, 'FT-PWK', 'Perencanaan Wilayah dan Kota', 7, 'Dr. Kota, M.T', '2026-01-26 08:08:49', '2026-01-26 08:08:49'),
(24, 'FK-SI', 'Sistem Informasi', 10, 'Dr. Info, M.Kom', '2026-01-26 08:08:49', '2026-01-26 08:08:49'),
(25, 'FK-TI', 'Teknologi Informasi', 10, 'Dr. Data, M.Kom', '2026-01-26 08:08:49', '2026-01-26 08:08:49'),
(26, 'FK-PTI', 'Pendidikan Teknologi Informasi', 10, 'Dr. Guru, M.Pd', '2026-01-26 08:08:49', '2026-01-26 08:08:49'),
(27, 'FP-AGR', 'Agroteknologi', 11, 'Dr. Tanam, M.P', '2026-01-26 08:08:49', '2026-01-26 08:08:49'),
(28, 'FP-AGB', 'Agribisnis', 11, 'Dr. Bisnis, M.P', '2026-01-26 08:08:49', '2026-01-26 08:08:49'),
(29, 'FP-KH', 'Kehutanan', 11, 'Dr. Rimba, M.P', '2026-01-26 08:08:49', '2026-01-26 08:08:49'),
(30, 'MP-FS', 'Fisika', 5, 'Dr. Atom, M.Si', '2026-01-26 08:08:49', '2026-01-26 08:08:49'),
(31, 'MP-KM', 'Kimia', 5, 'Dr. Reaksi, M.Si', '2026-01-26 08:08:49', '2026-01-26 08:08:49'),
(32, 'MP-ST', 'Statistika', 5, 'Dr. Hitung, M.Si', '2026-01-26 08:08:49', '2026-01-26 08:08:49'),
(33, 'EB-EP', 'Ekonomi Pembangunan', 15, 'Dr. Maju, M.E', '2026-01-26 08:08:49', '2026-01-26 08:08:49'),
(34, 'EB-EI', 'Ekonomi Islam', 15, 'Dr. Syariah, M.E', '2026-01-26 08:08:49', '2026-01-26 08:08:49'),
(35, 'IS-SO', 'Sosiologi', 4, 'Dr. Masyarakat, M.Si', '2026-01-26 08:08:49', '2026-01-26 08:08:49'),
(36, 'IS-PS', 'Psikologi', 4, 'Dr. Jiwa, M.Psi', '2026-01-26 08:08:49', '2026-01-26 08:08:49'),
(37, 'IS-HI', 'Hubungan Internasional', 4, 'Dr. Global, M.A', '2026-01-26 08:08:49', '2026-01-26 08:08:49'),
(38, 'IB-ING', 'Sastra Inggris', 16, 'Dr. English, M.Hum', '2026-01-26 08:08:49', '2026-01-26 08:08:49'),
(39, 'IB-JPN', 'Sastra Jepang', 16, 'Dr. Kanji, M.Hum', '2026-01-26 08:08:49', '2026-01-26 08:08:49');

-- --------------------------------------------------------

--
-- Table structure for table `tb_krs`
--

CREATE TABLE `tb_krs` (
  `id_krs` bigint UNSIGNED NOT NULL,
  `id_mhs` bigint UNSIGNED NOT NULL,
  `id_pengampu` bigint UNSIGNED NOT NULL,
  `status` enum('Aktif','Drop','Withdraw','Selesai') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tb_krs`
--

INSERT INTO `tb_krs` (`id_krs`, `id_mhs`, `id_pengampu`, `status`, `created_at`, `updated_at`) VALUES
(1, 14, 2, 'Selesai', NULL, '2026-01-29 00:20:51'),
(2, 6, 3, 'Aktif', NULL, NULL),
(7, 7, 3, 'Withdraw', '2026-01-29 00:19:40', '2026-01-29 00:19:40');

-- --------------------------------------------------------

--
-- Table structure for table `tb_mahasiswa`
--

CREATE TABLE `tb_mahasiswa` (
  `id_mhs` bigint UNSIGNED NOT NULL,
  `nim` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_mhs` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tgl_lahir` date NOT NULL,
  `jenis_kelamin` enum('L','P') COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_tlp` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `angkatan` year NOT NULL,
  `status_mhs` enum('Aktif','Cuti','Lulus','Drop Out') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Aktif',
  `id_jurusan` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tb_mahasiswa`
--

INSERT INTO `tb_mahasiswa` (`id_mhs`, `nim`, `nama_mhs`, `tgl_lahir`, `jenis_kelamin`, `no_tlp`, `alamat`, `angkatan`, `status_mhs`, `id_jurusan`, `created_at`, `updated_at`) VALUES
(5, '26510002', 'Siti Aminah', '2005-02-20', 'P', '081244556677', 'Jl. Mawar No. 5, Malang', 0000, 'Aktif', 24, '2026-01-26 08:14:46', '2026-01-26 08:14:46'),
(6, '26510003', 'Andi Wijaya', '2004-11-30', 'L', '081255667788', 'Jl. Melati No. 12, Sidoarjo', 0000, 'Aktif', 33, '2026-01-26 08:14:46', '2026-01-26 08:14:46'),
(7, '26510004', 'Rina Permata', '2005-08-15', 'P', '081266778899', 'Jl. Dahlia No. 8, Gresik', 0000, 'Aktif', 33, '2026-01-26 08:14:46', '2026-01-26 08:14:46'),
(8, '26510005', 'Fajar Ramadhan', '2004-01-10', 'L', '081277889900', 'Jl. Kenanga No. 3, Pasuruan', 0000, 'Aktif', 22, '2026-01-26 08:14:46', '2026-01-26 08:14:46'),
(9, '26510006', 'Lestari Putri', '2005-03-25', 'P', '081288990011', 'Jl. Anggrek No. 22, Mojokerto', 0000, 'Aktif', 36, '2026-01-26 08:14:46', '2026-01-26 08:14:46'),
(10, '26510007', 'Hendra Kusuma', '2004-07-07', 'L', '081299001122', 'Jl. Matahari No. 15, Jombang', 0000, 'Aktif', 30, '2026-01-26 08:14:46', '2026-01-26 08:14:46'),
(11, '26510008', 'Dewi Sartika', '2005-12-01', 'P', '081300112233', 'Jl. Teratai No. 9, Lamongan', 0000, 'Aktif', 38, '2026-01-26 08:14:46', '2026-01-26 08:14:46'),
(12, '26510009', 'Rizky Pratama', '2004-09-18', 'L', '081311223344', 'Jl. Sakura No. 4, Probolinggo', 0000, 'Aktif', 25, '2026-01-26 08:14:46', '2026-01-26 08:14:46'),
(13, '26510010', 'Eka Wahyuni', '2005-06-14', 'P', '081322334455', 'Jl. Tulip No. 11, Banyuwangi', 0000, 'Aktif', 27, '2026-01-26 08:14:46', '2026-01-26 08:14:46'),
(14, '2600453', 'Indra Wong', '2003-01-20', 'L', '081233445565', 'Jl Dip', 2025, 'Aktif', 30, '2026-01-27 01:20:14', '2026-01-27 01:39:04'),
(15, '215100202', 'Andika W', '1999-01-24', 'L', '089767856432', 'EWKNFKAF', 2024, 'Aktif', 30, '2026-01-27 01:35:49', '2026-01-27 01:38:27');

-- --------------------------------------------------------

--
-- Table structure for table `tb_matakuliah`
--

CREATE TABLE `tb_matakuliah` (
  `id_matakuliah` bigint UNSIGNED NOT NULL,
  `kode_mk` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_mk` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sks` int NOT NULL,
  `semester` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `id_jurusan` bigint UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tb_matakuliah`
--

INSERT INTO `tb_matakuliah` (`id_matakuliah`, `kode_mk`, `nama_mk`, `sks`, `semester`, `created_at`, `updated_at`, `id_jurusan`) VALUES
(23, 'ARS101', 'Pengantar Arsitektur', 3, 1, '2026-01-26 08:13:36', '2026-01-26 08:13:36', 22),
(24, 'ARS102', 'Studio Perancangan 1', 4, 2, '2026-01-26 08:13:36', '2026-01-26 08:13:36', 22),
(25, 'SI101', 'Dasar Sistem Informasi', 3, 1, '2026-01-26 08:13:36', '2026-01-26 08:13:36', 24),
(26, 'SI102', 'Analisis Bisnis', 3, 3, '2026-01-26 08:13:36', '2026-01-26 08:13:36', 24),
(27, 'TI101', 'Jaringan Komputer', 3, 2, '2026-01-26 08:13:36', '2026-01-26 08:13:36', 25),
(28, 'TI102', 'Keamanan Siber', 3, 4, '2026-01-26 08:13:36', '2026-01-26 08:13:36', 25),
(29, 'PSI101', 'Psikologi Umum', 3, 1, '2026-01-26 08:13:36', '2026-01-26 08:13:36', 36),
(30, 'PSI102', 'Psikologi Perkembangan', 3, 2, '2026-01-26 08:13:36', '2026-01-26 08:13:36', 36),
(31, 'ENG101', 'Basic Grammar', 2, 1, '2026-01-26 08:13:36', '2026-01-26 08:13:36', 38),
(32, 'ENG102', 'English Literature', 3, 3, '2026-01-26 08:13:36', '2026-01-26 08:13:36', 38);

-- --------------------------------------------------------

--
-- Table structure for table `tb_nilai`
--

CREATE TABLE `tb_nilai` (
  `id_nilai` bigint UNSIGNED NOT NULL,
  `id_mhs` bigint UNSIGNED NOT NULL,
  `id_dosen` bigint UNSIGNED NOT NULL,
  `id_matakuliah` bigint UNSIGNED NOT NULL,
  `nilai_tugas` decimal(5,2) NOT NULL DEFAULT '0.00',
  `nilai_uts` decimal(5,2) NOT NULL DEFAULT '0.00',
  `nilai_uas` decimal(5,2) NOT NULL DEFAULT '0.00',
  `nilai_akhir` decimal(5,2) NOT NULL DEFAULT '0.00',
  `grade` char(2) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tb_nilai`
--

INSERT INTO `tb_nilai` (`id_nilai`, `id_mhs`, `id_dosen`, `id_matakuliah`, `nilai_tugas`, `nilai_uts`, `nilai_uas`, `nilai_akhir`, `grade`, `created_at`, `updated_at`) VALUES
(2, 5, 20, 25, '45.00', '78.00', '80.00', '0.00', 'C', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tb_pengampu`
--

CREATE TABLE `tb_pengampu` (
  `id_pengampu` bigint UNSIGNED NOT NULL,
  `id_dosen` bigint UNSIGNED NOT NULL,
  `id_matakuliah` bigint UNSIGNED NOT NULL,
  `id_ta` bigint UNSIGNED NOT NULL,
  `kelas` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tb_pengampu`
--

INSERT INTO `tb_pengampu` (`id_pengampu`, `id_dosen`, `id_matakuliah`, `id_ta`, `kelas`, `created_at`, `updated_at`) VALUES
(2, 16, 25, 2, 'TA-2', '2026-01-28 18:08:05', '2026-01-28 19:11:01'),
(3, 17, 31, 2, 'TA-3', '2026-01-28 23:58:09', '2026-01-28 23:58:09');

-- --------------------------------------------------------

--
-- Table structure for table `tb_tahun_akademik`
--

CREATE TABLE `tb_tahun_akademik` (
  `id_ta` bigint UNSIGNED NOT NULL,
  `tahun` varchar(9) COLLATE utf8mb4_unicode_ci NOT NULL,
  `semester` enum('Ganjil','Genap') COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('Aktif','Nonaktif','Tutup') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Nonaktif',
  `tanggal_mulai` date DEFAULT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tb_tahun_akademik`
--

INSERT INTO `tb_tahun_akademik` (`id_ta`, `tahun`, `semester`, `status`, `tanggal_mulai`, `tanggal_selesai`, `created_at`, `updated_at`) VALUES
(2, '2026/2027', 'Ganjil', 'Aktif', '2026-01-01', '2026-01-06', '2026-01-27 04:40:43', '2026-01-27 04:40:43');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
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
-- Indexes for table `tb_dosen`
--
ALTER TABLE `tb_dosen`
  ADD PRIMARY KEY (`id_dosen`),
  ADD UNIQUE KEY `tb_dosen_nidn_unique` (`nidn`),
  ADD KEY `tb_dosen_id_jurusan_foreign` (`id_jurusan`);

--
-- Indexes for table `tb_fakultas`
--
ALTER TABLE `tb_fakultas`
  ADD PRIMARY KEY (`id_fakultas`),
  ADD UNIQUE KEY `tb_fakultas_kode_fakultas_unique` (`kode_fakultas`);

--
-- Indexes for table `tb_jurusan`
--
ALTER TABLE `tb_jurusan`
  ADD PRIMARY KEY (`id_jurusan`),
  ADD UNIQUE KEY `tb_jurusan_kode_jurusan_unique` (`kode_jurusan`),
  ADD KEY `tb_jurusan_id_fakultas_foreign` (`id_fakultas`);

--
-- Indexes for table `tb_krs`
--
ALTER TABLE `tb_krs`
  ADD PRIMARY KEY (`id_krs`),
  ADD KEY `tb_krs_id_mhs_foreign` (`id_mhs`),
  ADD KEY `tb_krs_id_pengampu_foreign` (`id_pengampu`);

--
-- Indexes for table `tb_mahasiswa`
--
ALTER TABLE `tb_mahasiswa`
  ADD PRIMARY KEY (`id_mhs`),
  ADD UNIQUE KEY `tb_mahasiswa_nim_unique` (`nim`),
  ADD KEY `tb_mahasiswa_id_jurusan_foreign` (`id_jurusan`);

--
-- Indexes for table `tb_matakuliah`
--
ALTER TABLE `tb_matakuliah`
  ADD PRIMARY KEY (`id_matakuliah`),
  ADD UNIQUE KEY `tb_matakuliah_kode_mk_unique` (`kode_mk`),
  ADD KEY `tb_matakuliah_id_jurusan_foreign` (`id_jurusan`);

--
-- Indexes for table `tb_nilai`
--
ALTER TABLE `tb_nilai`
  ADD PRIMARY KEY (`id_nilai`),
  ADD KEY `tb_nilai_id_mhs_foreign` (`id_mhs`),
  ADD KEY `tb_nilai_id_dosen_foreign` (`id_dosen`),
  ADD KEY `tb_nilai_id_matakuliah_foreign` (`id_matakuliah`);

--
-- Indexes for table `tb_pengampu`
--
ALTER TABLE `tb_pengampu`
  ADD PRIMARY KEY (`id_pengampu`),
  ADD KEY `tb_pengampu_id_dosen_foreign` (`id_dosen`),
  ADD KEY `tb_pengampu_id_matakuliah_foreign` (`id_matakuliah`),
  ADD KEY `tb_pengampu_id_ta_foreign` (`id_ta`);

--
-- Indexes for table `tb_tahun_akademik`
--
ALTER TABLE `tb_tahun_akademik`
  ADD PRIMARY KEY (`id_ta`);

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
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `tb_dosen`
--
ALTER TABLE `tb_dosen`
  MODIFY `id_dosen` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `tb_fakultas`
--
ALTER TABLE `tb_fakultas`
  MODIFY `id_fakultas` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `tb_jurusan`
--
ALTER TABLE `tb_jurusan`
  MODIFY `id_jurusan` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `tb_krs`
--
ALTER TABLE `tb_krs`
  MODIFY `id_krs` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tb_mahasiswa`
--
ALTER TABLE `tb_mahasiswa`
  MODIFY `id_mhs` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `tb_matakuliah`
--
ALTER TABLE `tb_matakuliah`
  MODIFY `id_matakuliah` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `tb_nilai`
--
ALTER TABLE `tb_nilai`
  MODIFY `id_nilai` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tb_pengampu`
--
ALTER TABLE `tb_pengampu`
  MODIFY `id_pengampu` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tb_tahun_akademik`
--
ALTER TABLE `tb_tahun_akademik`
  MODIFY `id_ta` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tb_dosen`
--
ALTER TABLE `tb_dosen`
  ADD CONSTRAINT `tb_dosen_id_jurusan_foreign` FOREIGN KEY (`id_jurusan`) REFERENCES `tb_jurusan` (`id_jurusan`) ON DELETE SET NULL;

--
-- Constraints for table `tb_jurusan`
--
ALTER TABLE `tb_jurusan`
  ADD CONSTRAINT `tb_jurusan_id_fakultas_foreign` FOREIGN KEY (`id_fakultas`) REFERENCES `tb_fakultas` (`id_fakultas`) ON DELETE SET NULL;

--
-- Constraints for table `tb_krs`
--
ALTER TABLE `tb_krs`
  ADD CONSTRAINT `tb_krs_id_mhs_foreign` FOREIGN KEY (`id_mhs`) REFERENCES `tb_mahasiswa` (`id_mhs`) ON DELETE CASCADE,
  ADD CONSTRAINT `tb_krs_id_pengampu_foreign` FOREIGN KEY (`id_pengampu`) REFERENCES `tb_pengampu` (`id_pengampu`);

--
-- Constraints for table `tb_mahasiswa`
--
ALTER TABLE `tb_mahasiswa`
  ADD CONSTRAINT `tb_mahasiswa_id_jurusan_foreign` FOREIGN KEY (`id_jurusan`) REFERENCES `tb_jurusan` (`id_jurusan`) ON DELETE SET NULL;

--
-- Constraints for table `tb_matakuliah`
--
ALTER TABLE `tb_matakuliah`
  ADD CONSTRAINT `tb_matakuliah_id_jurusan_foreign` FOREIGN KEY (`id_jurusan`) REFERENCES `tb_jurusan` (`id_jurusan`) ON DELETE SET NULL;

--
-- Constraints for table `tb_nilai`
--
ALTER TABLE `tb_nilai`
  ADD CONSTRAINT `tb_nilai_id_dosen_foreign` FOREIGN KEY (`id_dosen`) REFERENCES `tb_dosen` (`id_dosen`) ON DELETE CASCADE,
  ADD CONSTRAINT `tb_nilai_id_matakuliah_foreign` FOREIGN KEY (`id_matakuliah`) REFERENCES `tb_matakuliah` (`id_matakuliah`) ON DELETE CASCADE,
  ADD CONSTRAINT `tb_nilai_id_mhs_foreign` FOREIGN KEY (`id_mhs`) REFERENCES `tb_mahasiswa` (`id_mhs`) ON DELETE CASCADE;

--
-- Constraints for table `tb_pengampu`
--
ALTER TABLE `tb_pengampu`
  ADD CONSTRAINT `tb_pengampu_id_dosen_foreign` FOREIGN KEY (`id_dosen`) REFERENCES `tb_dosen` (`id_dosen`) ON DELETE CASCADE,
  ADD CONSTRAINT `tb_pengampu_id_matakuliah_foreign` FOREIGN KEY (`id_matakuliah`) REFERENCES `tb_matakuliah` (`id_matakuliah`) ON DELETE CASCADE,
  ADD CONSTRAINT `tb_pengampu_id_ta_foreign` FOREIGN KEY (`id_ta`) REFERENCES `tb_tahun_akademik` (`id_ta`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
