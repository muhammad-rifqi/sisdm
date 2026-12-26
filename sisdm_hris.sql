-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 26, 2026 at 04:03 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sisdm_hris`
--

-- --------------------------------------------------------

--
-- Table structure for table `karyawan`
--

CREATE TABLE `karyawan` (
  `id` int(10) UNSIGNED NOT NULL,
  `nip` varchar(30) NOT NULL COMMENT 'Nomor Induk Pegawai',
  `nama` varchar(120) NOT NULL,
  `email` varchar(150) NOT NULL,
  `telepon` varchar(30) DEFAULT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL DEFAULT 'L',
  `tempat_lahir` varchar(80) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `perusahaan` varchar(120) NOT NULL DEFAULT 'Daya Medika',
  `departemen` varchar(80) DEFAULT NULL,
  `jabatan` varchar(100) DEFAULT NULL,
  `kota` varchar(80) DEFAULT NULL,
  `tanggal_masuk` date DEFAULT NULL,
  `status` enum('Aktif','Kontrak','Probation','Nonaktif') NOT NULL DEFAULT 'Aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `karyawan`
--

INSERT INTO `karyawan` (`id`, `nip`, `nama`, `email`, `telepon`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `alamat`, `perusahaan`, `departemen`, `jabatan`, `kota`, `tanggal_masuk`, `status`, `created_at`, `updated_at`) VALUES
(1, 'DM-2022-001', 'Andi Pratama', 'andi.pratama@dayamedika.com', '0812-3456-7801', 'L', 'Manado', '1990-04-12', NULL, 'Daya Medika', 'HRD', 'Manager HRD', 'Manado', '2022-01-10', 'Aktif', '2026-12-26 14:38:03', '2026-12-26 14:38:03'),
(2, 'DM-2022-002', 'Siti Rahmawati', 'siti.rahmawati@dayamedika.com', '0812-3456-7802', 'P', 'Tomohon', '1992-08-23', NULL, 'Daya Medika', 'Klinik', 'Dokter Umum', 'Manado', '2022-03-15', 'Aktif', '2026-12-26 14:38:03', '2026-12-26 14:38:03'),
(3, 'DM-2023-003', 'Budi Santoso', 'budi.santoso@dayamedika.com', '0812-3456-7803', 'L', 'Bitung', '1988-11-05', NULL, 'Daya Medika', 'Keperawatan', 'Perawat Senior', 'Bitung', '2023-02-01', 'Aktif', '2026-12-26 14:38:03', '2026-12-26 14:38:03'),
(4, 'DM-2023-004', 'Dewi Anggraini', 'dewi.anggraini@dayamedika.com', '0812-3456-7804', 'P', 'Tondano', '1994-02-17', NULL, 'Daya Medika', 'Farmasi', 'Apoteker', 'Manado', '2023-05-20', 'Kontrak', '2026-12-26 14:38:03', '2026-12-26 14:38:03'),
(5, 'DM-2023-005', 'Rizky Kurniawan', 'rizky.kurniawan@dayamedika.com', '0812-3456-7805', 'L', 'Manado', '1991-07-30', NULL, 'Daya Medika', 'IT', 'IT Support', 'Manado', '2023-07-03', 'Aktif', '2026-12-26 14:38:03', '2026-12-26 14:38:03'),
(6, 'DM-2024-006', 'Nurul Hidayah', 'nurul.hidayah@dayamedika.com', '0812-3456-7806', 'P', 'Manado', '1996-09-14', NULL, 'Daya Medika', 'Administrasi', 'Staf Administrasi', 'Manado', '2024-01-08', 'Aktif', '2026-12-26 14:38:03', '2026-12-26 14:38:03'),
(7, 'DM-2024-007', 'Fajar Nugroho', 'fajar.nugroho@dayamedika.com', '0812-3456-7807', 'L', 'Tomohon', '1993-03-21', NULL, 'Daya Medika', 'Laboratorium', 'Analis Lab', 'Tomohon', '2024-03-11', 'Probation', '2026-12-26 14:38:03', '2026-12-26 14:38:03'),
(8, 'DM-2024-008', 'Maya Wijaya', 'maya.wijaya@dayamedika.com', '0812-3456-7808', 'P', 'Manado', '1995-12-02', NULL, 'Daya Medika', 'Keuangan', 'Staf Keuangan', 'Manado', '2024-06-17', 'Aktif', '2026-12-26 14:38:03', '2026-12-26 14:38:03'),
(9, 'DM-2025-009', 'Hendra Wijaya', 'hendra.wijaya@dayamedika.com', '0812-3456-7809', 'L', 'Bitung', '1997-05-19', NULL, 'Daya Medika', 'Keperawatan', 'Perawat', 'Bitung', '2025-01-13', 'Kontrak', '2026-12-26 14:38:03', '2026-12-26 14:38:03'),
(10, 'DM-2025-010', 'Putri Maharani', 'putri.maharani@dayamedika.com', '0812-3456-7810', 'P', 'Manado', '1998-10-08', NULL, 'Daya Medika', 'Klinik', 'Resepsionis', 'Manado', '2025-04-01', 'Probation', '2026-12-26 14:38:03', '2026-12-26 14:38:03');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL COMMENT 'bcrypt hash (password_hash)',
  `role` varchar(50) NOT NULL DEFAULT 'HRD',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Admin HR', 'admin@dayamedika.com', '$2y$10$SB24nlyZofUfV29RWWobEuogPNRGLxrIKDo/L4ewMcWut8BDkXV7a', 'HRD Daya Medika', 1, '2026-12-26 13:41:20', '2026-12-26 13:41:20');

-- --------------------------------------------------------

--
-- Table structure for table `user_sessions`
--

CREATE TABLE `user_sessions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `token_id` char(36) NOT NULL COMMENT 'jti, UUID',
  `token_hash` char(64) NOT NULL COMMENT 'SHA-256 dari token',
  `issued_at` datetime NOT NULL,
  `expires_at` datetime NOT NULL,
  `revoked_at` datetime DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_sessions`
--

INSERT INTO `user_sessions` (`id`, `user_id`, `token_id`, `token_hash`, `issued_at`, `expires_at`, `revoked_at`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 1, '6a32f8f4-7542-4164-984f-01e8c45c2123', 'f5a1a6e51cf79048aa6e8d589fa93aa9650f00f4a36e2405ed5ab8579a8def8c', '2026-12-26 14:42:52', '2026-12-26 15:12:52', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.10248', '2026-12-26 13:42:52'),
(2, 1, 'b1d7a7d1-81ff-45d4-ade5-c69400437fef', '0f143adbf307f843adbe693e8de34e2e3531f0e9d2708c494e66c7dba527f2a4', '2026-12-26 14:43:09', '2026-12-26 15:13:09', '2026-12-26 20:43:09', '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.10248', '2026-12-26 13:43:09'),
(3, 1, 'f0e179d2-74b4-49fa-af94-1089a54c2f91', '9fa541d6d1b9bba98c77e956b71e652085fd6a8dd81e2efe6effd9b77ad2574f', '2026-12-26 14:43:09', '2026-12-26 15:13:09', '2026-12-26 20:43:09', '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.10248', '2026-12-26 13:43:09'),
(4, 1, '1786ce49-73a4-45f6-bfcb-b4400bfbba82', 'aba349ea165e51f5b5bf7c0383709807390c95a904b8fceb470681539ca91032', '2026-12-26 14:43:16', '2026-12-26 15:13:16', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.10248', '2026-12-26 13:43:16'),
(5, 1, 'f6fadcd3-0b8e-4686-a58e-c72e1943dcdb', '9ad3081c8fd5d23e533ab1f56d72418a9ed0d6118eeac503ef8c2e05d173a363', '2026-12-26 14:43:23', '2026-12-26 15:13:23', NULL, '127.0.0.1', NULL, '2026-12-26 13:43:23'),
(6, 1, '233a1e72-a85b-4adf-b336-1239070f1e16', '84843d881f0820a8c62914174fdf39f70da259f6a68a979114e3357b5a21f274', '2026-12-26 14:43:29', '2026-12-26 15:13:29', NULL, '127.0.0.1', NULL, '2026-12-26 13:43:29'),
(7, 1, '19cc01ae-7d5a-4dbe-8249-d450bc2d796c', '833f2dabef6539b81fed0b5d13e34b4d715a3b60cc2a7d08ec1487c04079b4fe', '2026-12-26 12:43:38', '2026-12-26 14:43:28', '2026-12-26 20:43:39', NULL, NULL, '2026-12-26 13:43:38'),
(8, 1, '89015e52-eb49-44a1-86b2-b72fc37b7580', 'c230e28fe6054a8d7e4c67c64308bcb71fbb53072eba47f93969f0d38d2c72dd', '2026-12-26 14:43:39', '2026-12-26 15:13:39', NULL, '127.0.0.1', NULL, '2026-12-26 13:43:39'),
(9, 1, '7204ba4e-902c-4a7b-84a7-759af77247b6', '58b04296ae43e1fcc98c371633cdeee265a1acf81ba30182a492816e7d8ada67', '2026-12-26 12:43:52', '2026-12-26 14:43:42', '2026-12-26 20:43:53', NULL, NULL, '2026-12-26 13:43:52'),
(10, 1, '279a53b6-6f87-4ea9-a8e4-6ed40879e8b8', '07132b2089f548ff6236730a00d99215d11d2f8ba64aa50001cd1074938117df', '2026-12-26 14:43:53', '2026-12-26 15:13:53', NULL, '127.0.0.1', NULL, '2026-12-26 13:43:53'),
(11, 1, '36da6cd2-eaf4-4c47-95a1-293ee502e311', '9c74a16aecdc0f4b87715df1c49e3f1f9ead0558b1049c30ba091cd4229ce737', '2026-12-26 14:49:00', '2026-12-26 15:19:00', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-26 13:49:00'),
(12, 1, '3e1218f0-5acb-4f79-a612-b66a5eaf9da2', '9e7c67d1d9ba0abb4ba7223c941a47e901d4b96cdac4b0cabcfcae909ed48696', '2026-12-26 14:58:12', '2026-12-26 15:28:12', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-26 13:58:12'),
(13, 1, 'd0d2077a-bd10-4346-b63b-c2d49962cf82', 'bca3f0c6f8bb0bbd26ce4e12299058c72f8d1af38924080bca8bf1c3b1460076', '2026-12-26 14:58:52', '2026-12-26 15:28:52', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-26 13:58:52'),
(14, 1, '2e2a2305-ef0f-459b-bea2-48f9b0ab7c79', 'fe70f38628b92d77d919656c49f23250e718c2c6e6f0ec8cf22f9431246263c5', '2026-12-26 14:59:22', '2026-12-26 15:29:22', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-26 13:59:22'),
(15, 1, 'e59ece10-ded6-4b1a-b3ef-c2e09dc5549a', '703f8210d0e3beab2a33011f02e3250f595853ac994b8c3e78433cceb2c71f30', '2026-12-26 15:00:08', '2026-12-26 15:30:08', NULL, NULL, NULL, '2026-12-26 14:00:08'),
(16, 1, '787ffba3-82ef-4e84-96df-e370636f2faa', 'ab04a27204f2999cc71d176ab851860d2cb27978ef5c2b7f8fc34baa7fcc2a3a', '2026-12-26 15:00:35', '2026-12-26 15:30:35', NULL, NULL, NULL, '2026-12-26 14:00:35'),
(17, 1, 'b77a183b-bcdf-4caf-95e0-99fa268b2f2a', 'd5fd4e8d316e33781899faa96dc69cffe4c81c393169815953706ca4a58cf104', '2026-12-26 15:01:12', '2026-12-26 15:31:12', NULL, NULL, NULL, '2026-12-26 14:01:12'),
(18, 1, '28272d9c-7227-4d46-bf18-98325c801988', 'e3d2333baed32374a74aa6f0704d7c0e4b911d03b4788fbe99b88a51fa909f01', '2026-12-26 15:01:19', '2026-12-26 15:31:19', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-26 14:01:19'),
(19, 1, '5fc10c74-bb29-4253-833a-b802cfbed5d2', 'a0253442e5f0f47520e89b014f2746e347063e1c668529532c1119da7b77f827', '2026-12-26 15:05:46', '2026-12-26 15:35:46', '2026-12-26 21:05:46', '127.0.0.1', NULL, '2026-12-26 14:05:46'),
(20, 1, 'fcbc58af-c055-445f-a909-8e5d8cc7c73f', '79cb58dea04480e7923a37bf90434bde56223d97e320d37f1df5d429afc669aa', '2026-12-26 15:06:48', '2026-12-26 15:36:48', NULL, NULL, NULL, '2026-12-26 14:06:48'),
(21, 1, '31073bac-f2af-4124-8948-b2b1b6424555', 'ae155c01a9321c607e5e0bf75f65e2b31e94c1e9d74670a389dc7c0997e1be44', '2026-12-26 15:07:51', '2026-12-26 15:37:51', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-26 14:07:51'),
(22, 1, '93533bbe-5370-40ff-8bee-eef45204da52', 'c26e56c9c54b957e2aa3f65a497e52a162b24cc85ef0ed854ea6fcd88afea0d6', '2026-12-26 15:09:44', '2026-12-26 15:39:44', '2026-12-26 21:20:43', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-26 14:09:44'),
(23, 1, 'e1d5ef29-8abf-4cd2-a203-9523651cf1be', '73fcf3fd6a6aa98e97e98f55f428fd72d84de1c2f12698c5588713dca3b3bf7d', '2026-12-26 15:17:36', '2026-12-26 15:47:36', '2026-12-26 21:17:50', '::1', 'curl/8.23.0', '2026-12-26 14:17:36'),
(24, 1, 'cdeaf3e9-69f0-4791-a81a-368801ed0dae', '31e9bf61634c0ad649d6754fb9a5474c0937c6865ebbc21a7bf6fa26957816e8', '2026-12-26 15:20:56', '2026-12-26 15:50:56', '2026-12-26 21:21:03', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-26 14:20:56'),
(25, 1, '231e9178-e786-4a06-8024-e3414fe4cfeb', '59f251ce2053016d32d2f589c9a9c572dbcb7730f37725309b1f2530ca83a7bc', '2026-12-26 15:41:13', '2026-12-26 16:11:13', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-26 14:41:13'),
(26, 1, 'e977de2f-f794-485a-aaf6-e4b65282a189', '05a44d0ccbeb5da8e54c7b1dfb7a20846ce2b385de02b13886c9fe4ca5b16663', '2026-12-26 16:01:06', '2026-12-26 16:31:06', NULL, '127.0.0.1', 'cli', '2026-12-26 15:01:06'),
(27, 1, '2381d3b5-b380-41ac-9d86-d0f2956690bf', '01375816f8f386bd86949b3818b2808cdbc3da9cf924154eede7dc309557c779', '2026-12-26 16:01:51', '2026-12-26 16:31:51', NULL, '127.0.0.1', 'cli', '2026-12-26 15:01:51'),
(28, 1, 'bb94611f-eedd-413c-bd1d-857f7ab9c505', 'a6f7d1715097ea5f6b56e517a467e866d844767713be29bd8ea3f753fd06bb91', '2026-12-26 16:02:15', '2026-12-26 16:32:15', NULL, '127.0.0.1', 'cli', '2026-12-26 15:02:15');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `karyawan`
--
ALTER TABLE `karyawan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_karyawan_nip` (`nip`),
  ADD UNIQUE KEY `uq_karyawan_email` (`email`),
  ADD KEY `idx_karyawan_nama` (`nama`),
  ADD KEY `idx_karyawan_status` (`status`),
  ADD KEY `idx_karyawan_departemen` (`departemen`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_users_email` (`email`);

--
-- Indexes for table `user_sessions`
--
ALTER TABLE `user_sessions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_user_sessions_token_id` (`token_id`),
  ADD KEY `idx_user_sessions_user_id` (`user_id`),
  ADD KEY `idx_user_sessions_token_hash` (`token_hash`),
  ADD KEY `idx_user_sessions_expires_at` (`expires_at`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `karyawan`
--
ALTER TABLE `karyawan`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `user_sessions`
--
ALTER TABLE `user_sessions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `user_sessions`
--
ALTER TABLE `user_sessions`
  ADD CONSTRAINT `fk_user_sessions_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
