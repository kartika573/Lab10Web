-- Database: lab10_oop
-- Praktikum 10: PHP OOP dan Framework Modular
-- Mahasiswa: Kartika Juliana Sasongko (312310267) - TI.25.1D

CREATE DATABASE IF NOT EXISTS `lab10_oop`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE `lab10_oop`;

-- Tabel users sesuai modul Praktikum 10
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(100) NOT NULL,
  `email` VARCHAR(120) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `users` (`nama`, `email`) VALUES
('Kartika Juliana Sasongko', 'kartika.sasongko@pelitabangsa.ac.id'),
('Andi Pratama', 'andi.pratama@example.com');

-- Tabel kategori untuk pengayaan modul kategori
DROP TABLE IF EXISTS `kategori`;
CREATE TABLE `kategori` (
  `id_kategori` INT NOT NULL AUTO_INCREMENT,
  `nama_kategori` VARCHAR(50) NOT NULL,
  `keterangan` VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (`id_kategori`),
  UNIQUE KEY `uq_nama_kategori` (`nama_kategori`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `kategori` (`nama_kategori`, `keterangan`) VALUES
('Elektronik', 'Perangkat elektronik rumah tangga dan gawai'),
('Komputer', 'Laptop, PC, dan komponen komputer'),
('Telekomunikasi', 'Perangkat jaringan dan komunikasi'),
('Aksesoris', 'Pelengkap gawai dan perangkat komputer');

-- Tabel data_barang mengikuti skema Lab9Web
DROP TABLE IF EXISTS `data_barang`;
CREATE TABLE `data_barang` (
  `id_barang` INT(10) NOT NULL AUTO_INCREMENT,
  `kategori` VARCHAR(50) NOT NULL,
  `nama` VARCHAR(100) NOT NULL,
  `gambar` VARCHAR(100) DEFAULT NULL,
  `harga_beli` DECIMAL(10,0) NOT NULL,
  `harga_jual` DECIMAL(10,0) NOT NULL,
  `stok` INT(4) NOT NULL,
  PRIMARY KEY (`id_barang`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `data_barang` (`id_barang`, `kategori`, `nama`, `gambar`, `harga_beli`, `harga_jual`, `stok`) VALUES
(1, 'Elektronik', 'HP Samsung Android', 'hp_samsung.jpg', 2000000, 2400000, 5),
(2, 'Elektronik', 'HP Xiaomi Android', 'hp_xiaomi.jpg', 1000000, 1400000, 5),
(3, 'Elektronik', 'HP OPPO Android', 'hp_oppo.jpg', 1800000, 2300000, 5);
