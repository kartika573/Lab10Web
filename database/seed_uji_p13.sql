-- Data uji sementara Praktikum 13 (23 artikel berlabel [UJI]).
-- Bersama 2 artikel awal, total menjadi 25. Hapus dengan cleanup_uji_p13.sql.
USE `lab10_oop`;

INSERT INTO `artikel` (`judul`, `isi`) VALUES
('[UJI] Belajar HTML Semantik untuk Pemula', 'Elemen header, main, dan article membantu browser serta pembaca layar memahami susunan halaman.'),
('[UJI] Mengenal Selector CSS', 'Selector menentukan elemen mana yang menerima gaya. Selector class paling sering dipakai karena mudah digunakan ulang.'),
('[UJI] Layout Dua Kolom dengan CSS Grid', 'Grid membagi halaman menjadi baris dan kolom sehingga kartu dapat tersusun rapi tanpa float.'),
('[UJI] Dasar Variabel JavaScript', 'Gunakan const untuk nilai yang tetap dan let untuk nilai yang berubah selama program berjalan.'),
('[UJI] Memahami Event pada DOM', 'Event listener menjalankan fungsi ketika pengguna mengeklik tombol, mengetik, atau mengirim form.'),
('[UJI] Debounce pada Kolom Pencarian', 'Debounce menunggu pengguna berhenti mengetik sebelum request dikirim. Server jadi tidak menerima request untuk setiap huruf.'),
('[UJI] Pagination dengan LIMIT dan OFFSET', 'LIMIT membatasi jumlah baris, sedangkan OFFSET melewati baris milik halaman sebelumnya. Untuk halaman ketiga dengan sepuluh data per halaman, OFFSET bernilai dua puluh. Urutan data harus tetap supaya artikel tidak muncul dua kali atau terlewat saat berpindah halaman. Karena itu query pada halaman ini selalu memakai ORDER BY id DESC.'),
('[UJI] Prepared Statement di MySQLi', 'Nilai dari pengguna dikirim terpisah dari perintah SQL sehingga tidak dibaca sebagai bagian query.'),
('[UJI] Class dan Object di PHP', 'Class adalah rancangan, sedangkan object adalah wujud nyata yang dibuat dari rancangan tersebut.'),
('[UJI] Session untuk Menyimpan Status Login', 'Server menyimpan data sesi dan browser hanya membawa pengenalnya melalui cookie.'),
('[UJI] Hash Password dengan password_hash', 'Password tidak disimpan dalam bentuk asli. Server hanya menyimpan hasil hash lalu memeriksanya dengan password_verify.'),
('[UJI] Diskon 50% Buku Pemrograman', 'Judul ini memuat tanda persen untuk menguji pencarian karakter khusus.'),
('[UJI] Format Nama File data_barang', 'Judul ini memuat garis bawah untuk menguji pencarian karakter khusus.'),
('[UJI] Jum''at Belajar Web Bersama', 'Judul ini memuat tanda petik tunggal untuk menguji pencarian karakter khusus.'),
('[UJI] <script>alert(''xss'')</script> Judul dengan Tag', '<b>Isi ini</b> memuat tag HTML dan harus tampil sebagai teks biasa. <img src=x onerror=alert(1)>'),
('[UJI] Kode Status HTTP yang Sering Muncul', 'Status 200 berarti berhasil, 404 berarti alamat tidak ditemukan, dan 500 berarti ada masalah di server.'),
('[UJI] Membaca Tab Network di Browser', 'Tab Network memperlihatkan alamat, method, status, ukuran, dan durasi setiap request.'),
('[UJI] Cache untuk Aset Statis', 'Browser menyimpan CSS dan JavaScript agar kunjungan berikutnya tidak perlu mengunduh ulang.'),
('[UJI] Kontras Warna dan Keterbacaan', 'Teks yang terlalu pucat sulit dibaca. Rasio kontras minimal untuk teks biasa adalah 4,5 banding 1.'),
('[UJI] Navigasi dengan Keyboard', 'Semua tombol harus dapat dijangkau dengan Tab dan memiliki penanda fokus yang terlihat.'),
('[UJI] Branch dan Merge di Git', 'Branch memisahkan pekerjaan baru dari kode utama sampai perubahan siap digabungkan.'),
('[UJI] Regression Test Setelah Perbaikan', 'Pengujian ulang memastikan perbaikan pada satu fitur tidak merusak fitur lain.'),
('[UJI] Menulis Test Case yang Jelas', 'Test case memuat langkah, data uji, hasil yang diharapkan, dan hasil aktual.');
