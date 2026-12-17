-- ============================================================================
-- Migrasi Tabel artikel — Praktikum 12: Integrasi API dan Web Dinamis
-- Database : lab10_oop
-- Catatan  : Menambahkan tabel artikel (id, judul, isi) beserta data awal
--            untuk pengujian REST API, JSON, dan Fetch/AJAX.
-- ============================================================================

USE `lab10_oop`;

CREATE TABLE IF NOT EXISTS `artikel` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `judul` VARCHAR(200) NOT NULL,
  `isi` TEXT NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `artikel` (`judul`, `isi`) VALUES
('Pengenalan REST API dengan PHP', 'REST API memungkinkan pertukaran data antara frontend dan backend menggunakan protokol HTTP dan format JSON yang ringan.'),
('Mengakses Endpoint Secara Asinkron dengan Fetch', 'Fetch API pada JavaScript modern mempermudah pengambilan dan pengiriman data JSON tanpa memuat ulang seluruh halaman web.');
