-- ============================================================
-- File        : db_perpustakaan.sql
-- Deskripsi   : Database Sistem Informasi Peminjaman Buku
--               Perpustakaan Daerah "Cakrawala"
-- Pembuat     : Rizky
-- Tanggal     : 2026-08-10
-- Versi       : 1.0
-- ============================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- Buat database jika belum ada
CREATE DATABASE IF NOT EXISTS `db_perpustakaan`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `db_perpustakaan`;

-- ------------------------------------------------------------
-- Tabel: users
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id`         INT(11)      NOT NULL AUTO_INCREMENT,
  `nama`       VARCHAR(100) NOT NULL,
  `username`   VARCHAR(50)  NOT NULL UNIQUE,
  `password`   VARCHAR(255) NOT NULL,
  `role`       VARCHAR(20)  NOT NULL DEFAULT 'admin',
  `created_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Tabel: buku
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `buku`;
CREATE TABLE `buku` (
  `id`         INT(11)      NOT NULL AUTO_INCREMENT,
  `kode_buku`  VARCHAR(10)  NOT NULL UNIQUE,
  `judul`      VARCHAR(200) NOT NULL,
  `pengarang`  VARCHAR(100) NOT NULL,
  `penerbit`   VARCHAR(100) NOT NULL,
  `tahun`      YEAR         NOT NULL,
  `kategori`   VARCHAR(50)  NOT NULL,
  `stok`       INT(11)      NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Tabel: anggota
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `anggota`;
CREATE TABLE `anggota` (
  `id`          INT(11)      NOT NULL AUTO_INCREMENT,
  `kode_anggota` VARCHAR(10) NOT NULL UNIQUE,
  `nama`        VARCHAR(100) NOT NULL,
  `jenis_kelamin` ENUM('L','P') NOT NULL,
  `alamat`      TEXT         NOT NULL,
  `telepon`     VARCHAR(20)  NOT NULL,
  `email`       VARCHAR(100) NOT NULL,
  `created_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Tabel: peminjaman
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `peminjaman`;
CREATE TABLE `peminjaman` (
  `id`               INT(11)      NOT NULL AUTO_INCREMENT,
  `kode_pinjam`      VARCHAR(20)  NOT NULL UNIQUE,
  `id_anggota`       INT(11)      NOT NULL,
  `id_buku`          INT(11)      NOT NULL,
  `tanggal_pinjam`   DATE         NOT NULL,
  `tanggal_jatuh_tempo` DATE      NOT NULL,
  `tanggal_kembali`  DATE         DEFAULT NULL,
  `denda`            INT(11)      NOT NULL DEFAULT 0,
  `status`           ENUM('Dipinjam','Kembali') NOT NULL DEFAULT 'Dipinjam',
  `id_user`          INT(11)      NOT NULL,
  `created_at`       TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_pinjam_anggota` FOREIGN KEY (`id_anggota`) REFERENCES `anggota` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_pinjam_buku`    FOREIGN KEY (`id_buku`)    REFERENCES `buku` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_pinjam_user`    FOREIGN KEY (`id_user`)    REFERENCES `users` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================
-- SEED DATA (Sesuai Lampiran 2 Gambar)
-- ============================================================

-- Users (password: admin123)
INSERT INTO `users` (`username`, `password`, `nama`, `role`) VALUES
('admin', '$2y$10$MYwV9Gb1FMtzr/5cH3xCleQfmhZ0JFg2aiqw.YL1MnVitv6ecFu.y', 'Petugas Perpustakaan', 'admin');

-- Buku
INSERT INTO `buku` (`kode_buku`, `judul`, `pengarang`, `penerbit`, `tahun`, `kategori`, `stok`) VALUES
('BK001', 'Algoritma dan Pemrograman',  'Rinaldi Munir',       'Informatika',  2016, 'Komputer',          5),
('BK002', 'Basis Data Relasional',      'Fathansyah',          'Informatika',  2018, 'Komputer',          3),
('BK003', 'Pemrograman Web Dasar',      'Abdul Kadir',         'Andi',         2019, 'Komputer',          4),
('BK004', 'Laskar Pelangi',             'Andrea Hirata',       'Bentang',      2005, 'Novel',             6),
('BK005', 'Bumi Manusia',               'Pramoedya A. T.',     'Hasta Mitra',  1980, 'Novel',             2),
('BK006', 'Fisika Dasar Jilid 1',       'Halliday & Resnick',  'Erlangga',     2010, 'Sains',             3),
('BK007', 'Sejarah Indonesia Modern',   'M. C. Ricklefs',      'Serambi',      2008, 'Sejarah',           2),
('BK008', 'Matematika Diskrit',         'Rinaldi Munir',       'Informatika',  2012, 'Komputer',          4),
('BK009', 'Filosofi Teras',             'Henry Manampiring',   'Kompas',       2018, 'Pengembangan Diri', 5),
('BK010', 'Atomic Habits',             'James Clear',          'Gramedia',     2019, 'Pengembangan Diri', 3);

-- Anggota
INSERT INTO `anggota` (`kode_anggota`, `nama`, `jenis_kelamin`, `alamat`, `telepon`, `email`) VALUES
('AG001', 'Ahmad Fauzi',    'L', 'Jl. Merdeka No. 12',      '081234567801', 'ahmad@mail.com'),
('AG002', 'Siti Nurhaliza', 'P', 'Jl. Sudirman No. 5',      '081234567802', 'siti@mail.com'),
('AG003', 'Budi Santoso',   'L', 'Jl. Diponegoro No. 8',    '081234567803', 'budi@mail.com'),
('AG004', 'Dewi Lestari',   'P', 'Jl. Ahmad Yani No. 21',   '081234567804', 'dewi@mail.com'),
('AG005', 'Rizky Pratama',  'L', 'Jl. Gatot Subroto No. 3', '081234567805', 'rizky@mail.com');

-- Peminjaman
INSERT INTO `peminjaman` (`kode_pinjam`, `id_anggota`, `id_buku`, `tanggal_pinjam`, `tanggal_jatuh_tempo`, `tanggal_kembali`, `denda`, `status`, `id_user`) VALUES
('PJ001', 1, 1, '2026-07-20', '2026-07-27', '2026-08-01', 5000, 'Kembali',  1),
('PJ002', 2, 4, '2026-07-25', '2026-08-01', '2026-08-01', 0,    'Kembali',  1),
('PJ003', 3, 2, '2026-08-01', '2026-08-08', NULL,         0,    'Dipinjam', 1),
('PJ004', 4, 9, '2026-07-28', '2026-08-04', NULL,         0,    'Dipinjam', 1), -- Dianggap terlambat secara logika sistem
('PJ005', 5, 10, '2026-08-08', '2026-08-15', NULL,         0,    'Dipinjam', 1);

-- Koreksi stok buku yang sedang dipinjam (PJ003, PJ004, PJ005)
UPDATE `buku` SET `stok` = 2 WHERE `kode_buku` = 'BK002'; -- Awal 3 -> 2
UPDATE `buku` SET `stok` = 4 WHERE `kode_buku` = 'BK009'; -- Awal 5 -> 4
UPDATE `buku` SET `stok` = 2 WHERE `kode_buku` = 'BK010'; -- Awal 3 -> 2
