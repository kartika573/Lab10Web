-- ============================================================================
-- Migrasi Tabel users — Praktikum 11: Autentikasi dan Manajemen Sesi PHP
-- Database : lab10_oop
-- Catatan  : Tabel users sudah berisi 2 data awal dari Praktikum 10 sehingga
--            migrasi dilakukan secara bertahap (nullable -> isi hash -> NOT NULL).
--            Indeks UNIQUE (uq_users_email) pada kolom email sudah tersedia.
-- ============================================================================

USE `lab10_oop`;

-- 0. (Opsional verifikasi awal) Pastikan tidak ada email duplikat sebelum migrasi:
-- SELECT email, COUNT(*) AS jumlah FROM users GROUP BY email HAVING COUNT(*) > 1;

-- 1. Tambahkan kolom password_hash (sementara NULL) dan role (NOT NULL DEFAULT 'user')
ALTER TABLE `users`
    ADD COLUMN `password_hash` VARCHAR(255) NULL AFTER `email`,
    ADD COLUMN `role` VARCHAR(20) NOT NULL DEFAULT 'user' AFTER `password_hash`;

-- 2. Isi password_hash untuk akun lama memakai hasil password_hash() PHP
--    (Bukan password teks biasa)
UPDATE `users`
SET `password_hash` = '$2y$10$7ynb6ARV59s0KNmeLMRp7.ZxfX8BJsVDxVBz55rlkv5VvR7UgXPRy'
WHERE `password_hash` IS NULL;

-- 3. Ubah kolom password_hash menjadi NOT NULL setelah semua baris terisi hash
ALTER TABLE `users`
    MODIFY COLUMN `password_hash` VARCHAR(255) NOT NULL;

-- 4. Catatan indeks UNIQUE pada email:
--    Pada skema lab10_oop.sql, indeks `uq_users_email` (UNIQUE) sudah ada pada kolom `email`.
--    Jika dijalankan pada tabel yang belum memiliki indeks UNIQUE pada email, jalankan:
--    ALTER TABLE `users` ADD UNIQUE KEY `uq_users_email` (`email`);
