-- ============================================================
-- SISDM HRIS - Tabel users & user_sessions untuk Login API
-- Paste seluruh isi file ini ke phpMyAdmin > SQL > Go
-- ============================================================

CREATE DATABASE IF NOT EXISTS `sisdm_hris`
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `sisdm_hris`;

CREATE TABLE IF NOT EXISTS `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `password` VARCHAR(255) NOT NULL COMMENT 'bcrypt hash (password_hash)',
  `role` VARCHAR(50) NOT NULL DEFAULT 'HRD',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `user_sessions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `token_id` CHAR(36) NOT NULL COMMENT 'jti, UUID',
  `token_hash` CHAR(64) NOT NULL COMMENT 'SHA-256 dari token',
  `issued_at` DATETIME NOT NULL,
  `expires_at` DATETIME NOT NULL,
  `revoked_at` DATETIME DEFAULT NULL,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `user_agent` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_user_sessions_token_id` (`token_id`),
  KEY `idx_user_sessions_user_id` (`user_id`),
  KEY `idx_user_sessions_token_hash` (`token_hash`),
  KEY `idx_user_sessions_expires_at` (`expires_at`),
  CONSTRAINT `fk_user_sessions_user` FOREIGN KEY (`user_id`)
    REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Akun default:
-- Email    : admin@dayamedika.com
-- Password : admin123
-- Hash bcrypt di bawah dibuat dengan password_hash('admin123', PASSWORD_BCRYPT)
INSERT INTO `users` (`name`, `email`, `password`, `role`, `is_active`)
VALUES (
  'Admin HR',
  'admin@dayamedika.com',
  '$2y$10$SB24nlyZofUfV29RWWobEuogPNRGLxrIKDo/L4ewMcWut8BDkXV7a',
  'HRD Daya Medika',
  1
)
ON DUPLICATE KEY UPDATE
  `name` = VALUES(`name`),
  `role` = VALUES(`role`),
  `is_active` = 1;

-- ============================================================
-- Tabel karyawan (Data Karyawan + API /api/karyawan.php)
-- ============================================================

CREATE TABLE IF NOT EXISTS `karyawan` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nip` VARCHAR(30) NOT NULL COMMENT 'Nomor Induk Pegawai',
  `nama` VARCHAR(120) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `telepon` VARCHAR(30) DEFAULT NULL,
  `jenis_kelamin` ENUM('L', 'P') NOT NULL DEFAULT 'L',
  `tempat_lahir` VARCHAR(80) DEFAULT NULL,
  `tanggal_lahir` DATE DEFAULT NULL,
  `alamat` TEXT DEFAULT NULL,
  `perusahaan` VARCHAR(120) NOT NULL DEFAULT 'Daya Medika',
  `departemen` VARCHAR(80) DEFAULT NULL,
  `jabatan` VARCHAR(100) DEFAULT NULL,
  `kota` VARCHAR(80) DEFAULT NULL,
  `tanggal_masuk` DATE DEFAULT NULL,
  `status` ENUM('Aktif', 'Kontrak', 'Probation', 'Nonaktif') NOT NULL DEFAULT 'Aktif',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_karyawan_nip` (`nip`),
  UNIQUE KEY `uq_karyawan_email` (`email`),
  KEY `idx_karyawan_nama` (`nama`),
  KEY `idx_karyawan_status` (`status`),
  KEY `idx_karyawan_departemen` (`departemen`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `karyawan`
  (`nip`, `nama`, `email`, `telepon`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`,
   `perusahaan`, `departemen`, `jabatan`, `kota`, `tanggal_masuk`, `status`)
VALUES
  ('DM-2022-001', 'Andi Pratama',      'andi.pratama@dayamedika.com',      '0812-3456-7801', 'L', 'Manado',   '1990-04-12', 'Daya Medika', 'HRD',          'Manager HRD',        'Manado',   '2022-01-10', 'Aktif'),
  ('DM-2022-002', 'Siti Rahmawati',    'siti.rahmawati@dayamedika.com',    '0812-3456-7802', 'P', 'Tomohon',  '1992-08-23', 'Daya Medika', 'Klinik',       'Dokter Umum',       'Manado',   '2022-03-15', 'Aktif'),
  ('DM-2023-003', 'Budi Santoso',      'budi.santoso@dayamedika.com',      '0812-3456-7803', 'L', 'Bitung',   '1988-11-05', 'Daya Medika', 'Keperawatan',  'Perawat Senior',    'Bitung',   '2023-02-01', 'Aktif'),
  ('DM-2023-004', 'Dewi Anggraini',    'dewi.anggraini@dayamedika.com',    '0812-3456-7804', 'P', 'Tondano',  '1994-02-17', 'Daya Medika', 'Farmasi',      'Apoteker',          'Manado',   '2023-05-20', 'Kontrak'),
  ('DM-2023-005', 'Rizky Kurniawan',   'rizky.kurniawan@dayamedika.com',   '0812-3456-7805', 'L', 'Manado',   '1991-07-30', 'Daya Medika', 'IT',           'IT Support',        'Manado',   '2023-07-03', 'Aktif'),
  ('DM-2024-006', 'Nurul Hidayah',     'nurul.hidayah@dayamedika.com',     '0812-3456-7806', 'P', 'Manado',   '1996-09-14', 'Daya Medika', 'Administrasi', 'Staf Administrasi', 'Manado',   '2024-01-08', 'Aktif'),
  ('DM-2024-007', 'Fajar Nugroho',     'fajar.nugroho@dayamedika.com',     '0812-3456-7807', 'L', 'Tomohon',  '1993-03-21', 'Daya Medika', 'Laboratorium', 'Analis Lab',        'Tomohon',  '2024-03-11', 'Probation'),
  ('DM-2024-008', 'Maya Wijaya',       'maya.wijaya@dayamedika.com',       '0812-3456-7808', 'P', 'Manado',   '1995-12-02', 'Daya Medika', 'Keuangan',     'Staf Keuangan',     'Manado',   '2024-06-17', 'Aktif'),
  ('DM-2025-009', 'Hendra Wijaya',     'hendra.wijaya@dayamedika.com',     '0812-3456-7809', 'L', 'Bitung',   '1997-05-19', 'Daya Medika', 'Keperawatan',  'Perawat',           'Bitung',   '2025-01-13', 'Kontrak'),
  ('DM-2025-010', 'Putri Maharani',    'putri.maharani@dayamedika.com',    '0812-3456-7810', 'P', 'Manado',   '1998-10-08', 'Daya Medika', 'Klinik',       'Resepsionis',       'Manado',   '2025-04-01', 'Probation')
ON DUPLICATE KEY UPDATE `nama` = VALUES(`nama`);
