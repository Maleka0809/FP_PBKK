-- ============================================================================
-- SISWAQU - Sistem Informasi Akademik Sekolah (Laravel 12 & MySQL)
-- Skema Database Relasional (6 Tabel Utama + Tabel Sistem Laravel) & Data Awal
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `siswaqu` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `siswaqu`;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `nilai`;
DROP TABLE IF EXISTS `mapel`;
DROP TABLE IF EXISTS `siswa`;
DROP TABLE IF EXISTS `guru`;
DROP TABLE IF EXISTS `kelas`;
DROP TABLE IF EXISTS `sessions`;
DROP TABLE IF EXISTS `password_reset_tokens`;
DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `email_verified_at` TIMESTAMP NULL DEFAULT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin', 'guru', 'siswa') NOT NULL DEFAULT 'siswa',
  `remember_token` VARCHAR(100) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `password_reset_tokens` (
  `email` VARCHAR(255) NOT NULL,
  `token` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `sessions` (
  `id` VARCHAR(255) NOT NULL,
  `user_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `ip_address` VARCHAR(45) NULL DEFAULT NULL,
  `user_agent` TEXT NULL,
  `payload` LONGTEXT NOT NULL,
  `last_activity` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `kelas` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_kelas` VARCHAR(50) NOT NULL,
  `tahun_ajaran` VARCHAR(20) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `guru` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `nip` VARCHAR(30) NOT NULL,
  `nama` VARCHAR(100) NOT NULL,
  `jenis_kelamin` ENUM('L', 'P') NOT NULL,
  `telepon` VARCHAR(25) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `guru_user_id_unique` (`user_id`),
  UNIQUE KEY `guru_nip_unique` (`nip`),
  CONSTRAINT `guru_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `siswa` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `kelas_id` BIGINT UNSIGNED NOT NULL,
  `nis` VARCHAR(30) NOT NULL,
  `nama` VARCHAR(100) NOT NULL,
  `jenis_kelamin` ENUM('L', 'P') NOT NULL,
  `tanggal_lahir` DATE NOT NULL,
  `alamat` TEXT NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `siswa_user_id_unique` (`user_id`),
  UNIQUE KEY `siswa_nis_unique` (`nis`),
  CONSTRAINT `siswa_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `siswa_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `mapel` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `guru_id` BIGINT UNSIGNED NOT NULL,
  `kode_mapel` VARCHAR(20) NOT NULL,
  `nama_mapel` VARCHAR(100) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `mapel_kode_mapel_unique` (`kode_mapel`),
  CONSTRAINT `mapel_guru_id_foreign` FOREIGN KEY (`guru_id`) REFERENCES `guru` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `nilai` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `siswa_id` BIGINT UNSIGNED NOT NULL,
  `mapel_id` BIGINT UNSIGNED NOT NULL,
  `nilai` DECIMAL(5,2) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nilai_siswa_id_mapel_id_unique` (`siswa_id`, `mapel_id`),
  CONSTRAINT `nilai_siswa_id_foreign` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE,
  CONSTRAINT `nilai_mapel_id_foreign` FOREIGN KEY (`mapel_id`) REFERENCES `mapel` (`id`) ON DELETE CASCADE,
  CONSTRAINT `nilai_range_check` CHECK (`nilai` >= 0 AND `nilai` <= 100)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`) VALUES (1, 'Administrator SISWAQU', 'admin@siswaqu.sch.id', '$2y$12$Aemi6fTejEAETx2SFU1V..IGc7iFH5gjL1JCCxk9.p5WfoTRLlylK', 'admin');
INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`) VALUES (2, 'Budi Santoso, S.Pd.', 'budi.santoso@siswaqu.sch.id', '$2y$12$Aemi6fTejEAETx2SFU1V..IGc7iFH5gjL1JCCxk9.p5WfoTRLlylK', 'guru');
INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`) VALUES (3, 'Siti Aminah, M.Pd.', 'siti.aminah@siswaqu.sch.id', '$2y$12$Aemi6fTejEAETx2SFU1V..IGc7iFH5gjL1JCCxk9.p5WfoTRLlylK', 'guru');
INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`) VALUES (4, 'Ahmad Fauzi, S.Kom.', 'ahmad.fauzi@siswaqu.sch.id', '$2y$12$Aemi6fTejEAETx2SFU1V..IGc7iFH5gjL1JCCxk9.p5WfoTRLlylK', 'guru');
INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`) VALUES (5, 'Andi Pratama', 'andi.pratama@siswaqu.sch.id', '$2y$12$Aemi6fTejEAETx2SFU1V..IGc7iFH5gjL1JCCxk9.p5WfoTRLlylK', 'siswa');
INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`) VALUES (6, 'Dewi Lestari', 'dewi.lestari@siswaqu.sch.id', '$2y$12$Aemi6fTejEAETx2SFU1V..IGc7iFH5gjL1JCCxk9.p5WfoTRLlylK', 'siswa');
INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`) VALUES (7, 'Rizky Ramadhan', 'rizky.ramadhan@siswaqu.sch.id', '$2y$12$Aemi6fTejEAETx2SFU1V..IGc7iFH5gjL1JCCxk9.p5WfoTRLlylK', 'siswa');
INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`) VALUES (8, 'Putri Ayuningtyas', 'putri.ayuningtyas@siswaqu.sch.id', '$2y$12$Aemi6fTejEAETx2SFU1V..IGc7iFH5gjL1JCCxk9.p5WfoTRLlylK', 'siswa');
INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`) VALUES (9, 'Fajar Nugroho', 'fajar.nugroho@siswaqu.sch.id', '$2y$12$Aemi6fTejEAETx2SFU1V..IGc7iFH5gjL1JCCxk9.p5WfoTRLlylK', 'siswa');
INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`) VALUES (10, 'Nadia Safitri', 'nadia.safitri@siswaqu.sch.id', '$2y$12$Aemi6fTejEAETx2SFU1V..IGc7iFH5gjL1JCCxk9.p5WfoTRLlylK', 'siswa');

INSERT INTO `kelas` (`id`, `nama_kelas`, `tahun_ajaran`) VALUES (1, 'X IPA 1', '2026/2027');
INSERT INTO `kelas` (`id`, `nama_kelas`, `tahun_ajaran`) VALUES (2, 'X IPA 2', '2026/2027');
INSERT INTO `kelas` (`id`, `nama_kelas`, `tahun_ajaran`) VALUES (3, 'XI IPA 1', '2026/2027');
INSERT INTO `kelas` (`id`, `nama_kelas`, `tahun_ajaran`) VALUES (4, 'XII IPA 1', '2026/2027');

INSERT INTO `guru` (`id`, `user_id`, `nip`, `nama`, `jenis_kelamin`, `telepon`) VALUES (1, '2', '198504122010011001', 'Budi Santoso, S.Pd.', 'L', '081234567801');
INSERT INTO `guru` (`id`, `user_id`, `nip`, `nama`, `jenis_kelamin`, `telepon`) VALUES (2, '3', '198809232012012002', 'Siti Aminah, M.Pd.', 'P', '081234567802');
INSERT INTO `guru` (`id`, `user_id`, `nip`, `nama`, `jenis_kelamin`, `telepon`) VALUES (3, '4', '199103152015011003', 'Ahmad Fauzi, S.Kom.', 'L', '081234567803');

INSERT INTO `siswa` (`id`, `user_id`, `kelas_id`, `nis`, `nama`, `jenis_kelamin`, `tanggal_lahir`, `alamat`) VALUES (1, '5', 1, '20261001', 'Andi Pratama', 'L', '2010-05-14', 'Jl. Merdeka No. 12, Surabaya');
INSERT INTO `siswa` (`id`, `user_id`, `kelas_id`, `nis`, `nama`, `jenis_kelamin`, `tanggal_lahir`, `alamat`) VALUES (2, '6', 1, '20261002', 'Dewi Lestari', 'P', '2010-08-21', 'Jl. Diponegoro No. 45, Surabaya');
INSERT INTO `siswa` (`id`, `user_id`, `kelas_id`, `nis`, `nama`, `jenis_kelamin`, `tanggal_lahir`, `alamat`) VALUES (3, '7', 1, '20261003', 'Rizky Ramadhan', 'L', '2010-11-03', 'Jl. Ahmad Yani No. 88, Sidoarjo');
INSERT INTO `siswa` (`id`, `user_id`, `kelas_id`, `nis`, `nama`, `jenis_kelamin`, `tanggal_lahir`, `alamat`) VALUES (4, '8', 2, '20261004', 'Putri Ayuningtyas', 'P', '2010-02-19', 'Jl. Pahlawan No. 7, Surabaya');
INSERT INTO `siswa` (`id`, `user_id`, `kelas_id`, `nis`, `nama`, `jenis_kelamin`, `tanggal_lahir`, `alamat`) VALUES (5, '9', 2, '20261005', 'Fajar Nugroho', 'L', '2010-07-30', 'Jl. Raya Darmo No. 102, Surabaya');
INSERT INTO `siswa` (`id`, `user_id`, `kelas_id`, `nis`, `nama`, `jenis_kelamin`, `tanggal_lahir`, `alamat`) VALUES (6, '10', 3, '20251001', 'Nadia Safitri', 'P', '2009-09-12', 'Jl. Manyar Kertoarjo No. 31, Surabaya');

INSERT INTO `mapel` (`id`, `guru_id`, `kode_mapel`, `nama_mapel`) VALUES (1, 1, 'MTK-10', 'Matematika Wajib');
INSERT INTO `mapel` (`id`, `guru_id`, `kode_mapel`, `nama_mapel`) VALUES (2, 1, 'FIS-10', 'Fisika Dasar');
INSERT INTO `mapel` (`id`, `guru_id`, `kode_mapel`, `nama_mapel`) VALUES (3, 2, 'BIN-10', 'Bahasa Indonesia');
INSERT INTO `mapel` (`id`, `guru_id`, `kode_mapel`, `nama_mapel`) VALUES (4, 2, 'BIG-10', 'Bahasa Inggris');
INSERT INTO `mapel` (`id`, `guru_id`, `kode_mapel`, `nama_mapel`) VALUES (5, 3, 'INF-10', 'Informatika & Pemrograman');

INSERT INTO `nilai` (`id`, `siswa_id`, `mapel_id`, `nilai`) VALUES (1, 1, 1, 88);
INSERT INTO `nilai` (`id`, `siswa_id`, `mapel_id`, `nilai`) VALUES (2, 1, 2, 84);
INSERT INTO `nilai` (`id`, `siswa_id`, `mapel_id`, `nilai`) VALUES (3, 1, 3, 90);
INSERT INTO `nilai` (`id`, `siswa_id`, `mapel_id`, `nilai`) VALUES (4, 1, 4, 86);
INSERT INTO `nilai` (`id`, `siswa_id`, `mapel_id`, `nilai`) VALUES (5, 1, 5, 94);
INSERT INTO `nilai` (`id`, `siswa_id`, `mapel_id`, `nilai`) VALUES (6, 2, 1, 92);
INSERT INTO `nilai` (`id`, `siswa_id`, `mapel_id`, `nilai`) VALUES (7, 2, 2, 89);
INSERT INTO `nilai` (`id`, `siswa_id`, `mapel_id`, `nilai`) VALUES (8, 2, 3, 95);
INSERT INTO `nilai` (`id`, `siswa_id`, `mapel_id`, `nilai`) VALUES (9, 2, 4, 91);
INSERT INTO `nilai` (`id`, `siswa_id`, `mapel_id`, `nilai`) VALUES (10, 2, 5, 88);
INSERT INTO `nilai` (`id`, `siswa_id`, `mapel_id`, `nilai`) VALUES (11, 3, 1, 76);
INSERT INTO `nilai` (`id`, `siswa_id`, `mapel_id`, `nilai`) VALUES (12, 3, 3, 82);
INSERT INTO `nilai` (`id`, `siswa_id`, `mapel_id`, `nilai`) VALUES (13, 3, 5, 85);
INSERT INTO `nilai` (`id`, `siswa_id`, `mapel_id`, `nilai`) VALUES (14, 4, 1, 85);
INSERT INTO `nilai` (`id`, `siswa_id`, `mapel_id`, `nilai`) VALUES (15, 4, 4, 93);
INSERT INTO `nilai` (`id`, `siswa_id`, `mapel_id`, `nilai`) VALUES (16, 4, 5, 89);
INSERT INTO `nilai` (`id`, `siswa_id`, `mapel_id`, `nilai`) VALUES (17, 5, 1, 79);
INSERT INTO `nilai` (`id`, `siswa_id`, `mapel_id`, `nilai`) VALUES (18, 5, 2, 81);
INSERT INTO `nilai` (`id`, `siswa_id`, `mapel_id`, `nilai`) VALUES (19, 6, 3, 87);
INSERT INTO `nilai` (`id`, `siswa_id`, `mapel_id`, `nilai`) VALUES (20, 6, 5, 91);

SET FOREIGN_KEY_CHECKS = 1;
