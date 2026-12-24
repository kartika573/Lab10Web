-- Menghapus artikel dan akun uji Praktikum 13.
USE `lab10_oop`;

DELETE FROM `artikel` WHERE `judul` LIKE '[UJI]%';
DELETE FROM `data_barang` WHERE `nama` LIKE '[UJI]%';
DELETE FROM `users` WHERE `nama` LIKE '[UJI]%';
