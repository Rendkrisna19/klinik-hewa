-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 04, 2025 at 02:26 PM
-- Server version: 10.4.28-MariaDB-log
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `klinik_hewan`
--

-- --------------------------------------------------------

--
-- Table structure for table `animals`
--

CREATE TABLE `animals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `species` varchar(255) NOT NULL,
  `age` int(11) NOT NULL,
  `owner_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `dokter` varchar(255) DEFAULT NULL,
  `hewan` varchar(255) DEFAULT NULL,
  `service_type` enum('Konsultasi','Pemeriksaan','Vaksinasi') DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `jam` varchar(255) DEFAULT NULL,
  `queue_number` int(11) NOT NULL DEFAULT 1,
  `status` varchar(255) NOT NULL DEFAULT 'Menunggu',
  `nama` varchar(255) NOT NULL,
  `alamat` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `telepon` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `keluhan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `user_id`, `dokter`, `hewan`, `service_type`, `tanggal`, `jam`, `queue_number`, `status`, `nama`, `alamat`, `email`, `telepon`, `created_at`, `updated_at`, `keluhan`) VALUES
(18, 7, 'drh. Dewi Naike Nainggolan,MSi', 'anjing', NULL, '2025-12-04', '10:51', 1, 'Selesai', 'alya', 'jln mataram', 'alya@gmail.com', '081255672311', '2025-12-03 03:51:32', '2025-12-04 05:02:33', NULL),
(19, 7, 'drh. Dewi Naike Nainggolan,MSi', 'kucing', NULL, '2025-12-04', '09:44', 2, 'Selesai', 'Filia Febrina Br Sinuraya', 'jln helvetia', 'filiafebrina@gmail.com', '082281310000', '2025-12-04 02:29:51', '2025-12-04 04:53:59', NULL),
(20, 7, 'drh. Sarah Minarni, MP', 'kucing', NULL, '2025-12-04', '13:00', 1, 'Selesai', 'Clarita Pinem', 'jln helvetia', 'clarita@gmail.com', '082281310000', '2025-12-04 03:25:41', '2025-12-04 04:59:36', NULL),
(21, 7, 'drh. Sarah Minarni, MP', 'kucing', NULL, '2025-12-04', '13:15', 2, 'Selesai', 'Lola', 'tembung', 'lola@gmail.com', '085299903', '2025-12-04 03:26:44', '2025-12-04 04:59:41', NULL),
(22, 7, 'drh. Bella Angela', 'anjing', NULL, '2025-12-04', '17:00', 1, 'Selesai', 'nani', 'berastagi', 'nani@gmail.com', '08417892', '2025-12-04 03:27:53', '2025-12-04 04:59:24', NULL),
(23, 4, 'drh. Bella Angela', 'kucing', NULL, '2025-12-04', '17:15', 2, 'Selesai', 'semoga', 'medan', 'semoga@gmail.com', '085267289', '2025-12-04 04:11:23', '2025-12-04 04:59:58', NULL),
(24, 2, 'drh. Sarah Minarni, MP', 'kucing', NULL, '2025-12-04', '13:30', 3, 'Selesai', 'Filia', 'medan', 'semoga@gmail.com', '0837839928729', '2025-12-04 04:49:32', '2025-12-04 04:59:44', NULL),
(25, 4, 'drh. Bella Angela', 'kucing', NULL, '2025-12-04', '17:30', 3, 'Selesai', 'rara', 'medan', 'semoga@gmail.com', '0837839928729', '2025-12-04 05:02:08', '2025-12-04 05:02:28', NULL),
(26, 7, 'drh. Dewi Naike Nainggolan,MSi', 'kucing', NULL, '2025-12-05', '09:00', 1, 'Selesai', 'budi', 'jln ringroad', 'budi@gmail.com', '081264553400', '2025-12-04 05:05:38', '2025-12-04 05:13:09', NULL),
(27, 7, 'drh. Dewi Naike Nainggolan,MSi', 'kelinci', NULL, '2025-12-05', '09:15', 2, 'Selesai', 'max', 'jln ringroad', 'rachelsagita@gmail.com', '081264553400', '2025-12-04 05:06:16', '2025-12-04 06:21:37', NULL),
(28, 7, 'drh. Dewi Naike Nainggolan,MSi', 'kucing', NULL, '2025-12-05', '09:30', 3, 'Selesai', 'cantik', 'medan', 'semoga@gmail.com', '0837839928729', '2025-12-04 05:07:41', '2025-12-04 06:21:42', NULL),
(29, 4, 'drh. Sarah Minarni, MP', 'kura kura', NULL, '2025-12-05', '13:00', 1, 'Selesai', 'lili', 'abadi', 'lili@gmail.com', '09875537289', '2025-12-04 05:14:11', '2025-12-04 06:21:49', NULL),
(30, 7, 'drh. Sarah Minarni, MP', 'anjing', NULL, '2025-12-05', '13:15', 2, 'Menunggu', 'changbin', 'jln tj anom', 'changbin@gmail.com', '081322568212', '2025-12-04 06:24:07', '2025-12-04 06:24:07', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_dokter` varchar(255) NOT NULL,
  `shift` varchar(255) DEFAULT NULL,
  `nama` varchar(255) NOT NULL,
  `spesialis` varchar(255) NOT NULL,
  `jadwal` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`id`, `nama_dokter`, `shift`, `nama`, `spesialis`, `jadwal`, `created_at`, `updated_at`) VALUES
(1, 'drh. Dewi Naike Nainggolan,MSi', NULL, '', 'Umum', '09:00 - 13:00', '2025-11-08 07:22:24', '2025-11-08 07:22:24'),
(2, 'drh. Sarah Minarni, MP', NULL, '', 'Bedah', '13:00 - 17:00', '2025-11-08 07:22:24', '2025-11-08 07:22:24'),
(3, 'drh. Bella Angela', NULL, '', 'Vaksinasi', '17:00 - 20:00', '2025-11-08 07:22:24', '2025-11-08 07:22:24');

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
-- Table structure for table `jadwal_dokters`
--

CREATE TABLE `jadwal_dokters` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_dokter` varchar(255) NOT NULL,
  `hari` varchar(255) NOT NULL,
  `jam_praktek` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `medical_records`
--

CREATE TABLE `medical_records` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `appointment_id` bigint(20) UNSIGNED NOT NULL,
  `diagnosis` text NOT NULL,
  `treatment` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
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
(1, '2013_01_01_000000_create_roles_table', 1),
(2, '2014_10_12_000000_create_users_table', 1),
(3, '2014_10_12_100000_create_password_resets_table', 1),
(4, '2019_08_19_000000_create_failed_jobs_table', 1),
(5, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(6, '2025_10_04_040921_create_doctors_table', 1),
(7, '2025_10_04_040922_create_animals_table', 1),
(8, '2025_10_04_040923_create_appointments_table', 1),
(9, '2025_10_04_040924_create_medical_records_table', 1),
(10, '2025_10_17_033503_add_dokter_jam_to_appointments_table', 1),
(11, '2025_10_17_033839_add_fields_to_appointments_table', 1),
(12, '2025_10_17_035108_update_dokter_nullable_in_appointments_table', 1),
(13, '2025_10_17_035337_update_tanggal_nullable_in_appointments_table', 1),
(14, '2025_10_17_035558_update_jam_nullable_in_appointments_table', 1),
(15, '2025_10_17_035619_make_appointment_fields_nullable', 1),
(16, '2025_10_20_040032_create_jadwal_dokters_table', 1),
(17, '2025_10_27_181637_create_perawats_table', 1),
(18, '2025_10_27_184720_add_nama_dokter_shift_to_doctors_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `perawats`
--

CREATE TABLE `perawats` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_perawat` varchar(255) NOT NULL,
  `spesialisasi` varchar(255) DEFAULT NULL,
  `no_hp` varchar(255) DEFAULT NULL,
  `dokter_pendamping` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `perawats`
--

INSERT INTO `perawats` (`id`, `nama_perawat`, `spesialisasi`, `no_hp`, `dokter_pendamping`, `created_at`, `updated_at`) VALUES
(1, 'Perawat Sinta', 'Umum', '081234567890', 'Dr. Andi', NULL, NULL),
(2, 'Perawat Rini', 'Bedah', '082345678901', 'Dr. Budi', NULL, NULL),
(3, 'Perawat Nanda', 'Vaksinasi', '083456789012', 'Dr. Citra', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Admin', '2025-11-07 10:19:15', '2025-11-07 10:19:15'),
(2, 'Perawat', '2025-11-07 10:20:40', '2025-11-07 10:20:40'),
(3, 'Pasien', '2025-11-08 07:34:54', '2025-11-08 07:34:54');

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
  `role_id` bigint(20) UNSIGNED DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role_id`, `remember_token`, `created_at`, `updated_at`) VALUES
(2, 'Admin Klinik', 'admin@klinik.com', NULL, '$2y$12$mBj89MepurfemKgSgAKjgO7HnLtI5o9Q8Y1zagx4PYUOBk4SLitoC', 1, NULL, '2025-11-07 03:19:27', '2025-11-07 03:19:27'),
(4, 'Siti Perawat', 'perawat@klinik.com', NULL, '$2y$12$7vcHa/.XqYOGqi5Uca.D9OZo5idWm.sVskMih9loqd1IJM3Eo4lC2', 2, NULL, '2025-11-07 03:21:05', '2025-11-07 03:21:05'),
(6, 'shindy', 'shindy21@gmail.com', NULL, '$2y$12$bwte23saYS/ODaIU39duZ.zqOi08mcoR2uD4E9E8jHFS7dH1vwWoO', 3, NULL, '2025-11-08 00:35:06', '2025-11-08 00:35:06'),
(7, 'fachry sagala', 'fachrysagala@gmail.com', NULL, '$2y$12$8mnwMm2CsJoaejyHSvW1buIK3aLbh1NvVKOouUBsoJEdfkwkkKMx.', 3, NULL, '2025-11-21 02:57:24', '2025-11-21 02:57:24');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `animals`
--
ALTER TABLE `animals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `animals_owner_id_foreign` (`owner_id`);

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `appointments_user_id_foreign` (`user_id`);

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jadwal_dokters`
--
ALTER TABLE `jadwal_dokters`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `medical_records`
--
ALTER TABLE `medical_records`
  ADD PRIMARY KEY (`id`),
  ADD KEY `medical_records_appointment_id_foreign` (`appointment_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `perawats`
--
ALTER TABLE `perawats`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_role_id_foreign` (`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `animals`
--
ALTER TABLE `animals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jadwal_dokters`
--
ALTER TABLE `jadwal_dokters`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `medical_records`
--
ALTER TABLE `medical_records`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `perawats`
--
ALTER TABLE `perawats`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `animals`
--
ALTER TABLE `animals`
  ADD CONSTRAINT `animals_owner_id_foreign` FOREIGN KEY (`owner_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `medical_records`
--
ALTER TABLE `medical_records`
  ADD CONSTRAINT `medical_records_appointment_id_foreign` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`id`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
