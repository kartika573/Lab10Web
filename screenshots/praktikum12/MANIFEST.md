# Manifest Pengujian dan Screenshot Praktikum 12

**Project:** `Lab10Web` (`lab10_php_oop`)  
**Waktu Pengujian:** 17 Desember 2026 (11:22 – 11:47 WIB)  
**Kondisi Awal Database (`artikel`):** 2 baris awal (`id=1` dan `id=2`)  
**Kondisi Akhir Database (`artikel` & `users`):** Kembali ke 2 baris awal `artikel` dan 5 akun asli `users` (seluruh data & akun `[UJI]` telah dibersihkan).

| No | Nama File | Status | URL / Target | Skenario & Hasil Nyata |
| :---: | :--- | :---: | :--- | :--- |
| 01 | `01-struktur-direktori.png` | **PERLU DIAMBIL MANUAL** | Explorer VS Code | Menampilkan struktur direktori `api/`, `assets/js/`, `module/artikel/`, `database/` |
| 02 | `02-xampp-control.png` | **PERLU DIAMBIL MANUAL** | XAMPP Control Panel (`C:\xampp2`) | Menampilkan Apache dan MySQL berstatus *Running* |
| 03 | `03-db-awal.png` | ASLI | `http://localhost/phpmyadmin/index.php?route=/sql&db=lab10_oop&table=artikel` | Tabel `artikel` berisi 2 data awal sebelum pengujian |
| 04 | `04-get-endpoint-json.png` | ASLI | `http://localhost/lab10_php_oop/api/artikel.php` | Respons JSON murni HTTP `200 OK` (`success: true`, 2 artikel urut `id DESC`) |
| 05 | `05-get-network-tab.png` | **PERLU DIAMBIL MANUAL** | DevTools -> Network (`artikel/api-demo`) | Menampilkan status `200` dan header `Content-Type: application/json; charset=utf-8` |
| 06 | `06-api-demo-daftar.png` | ASLI | `http://localhost/lab10_php_oop/artikel/api-demo` | Halaman demo memuat daftar 2 artikel via Fetch + info login |
| 07 | `07-state-memuat.png` | ASLI | `http://localhost/lab10_php_oop/artikel/api-demo` (CDP Slow 3G) | Menampilkan state `"Memuat data..."` saat *throttling* jaringan Chrome aktif |
| 08 | `08-state-kosong.png` | ASLI | `http://localhost/lab10_php_oop/artikel/api-demo` | Menampilkan `"Belum ada artikel."` saat tabel `artikel` dikosongkan sementara (`curl`: `200`, `"data":[]`) |
| 09 | `09-state-error.png` | ASLI | `http://localhost/lab10_php_oop/artikel/api-demo` (CDP Offline) | Menampilkan `"Gagal memuat data artikel: Failed to fetch"` saat jaringan Chrome Offline |
| 10 | `10-post-tanpa-login-401.png` | **PERLU DIAMBIL MANUAL** | `POST /lab10_php_oop/api/artikel.php` | Uji `curl` asli menghasilkan HTTP `401 Unauthorized` JSON (`"Silakan login terlebih dahulu."`); screenshot GUI DevTools/Postman diambil manual |
| 11 | `11-post-data-kosong-400.png` | ASLI | `http://localhost/lab10_php_oop/artikel/api-demo` | Input spasi `"   "` ditolak server HTTP `400`: `"Gagal: Judul dan isi artikel wajib diisi."` |
| 12 | `12-post-valid-201.png` | ASLI | `http://localhost/lab10_php_oop/artikel/api-demo` | `POST` valid setelah login menghasilkan HTTP `201`: `"Artikel berhasil ditambahkan."` |
| 13 | `13-artikel-baru-tanpa-reload.png` | ASLI | `http://localhost/lab10_php_oop/artikel/api-demo` | Kartu artikel `#3` tampil di `#daftar-artikel` tanpa reload halaman |
| 14 | `14-db-setelah-post.png` | ASLI | `http://localhost/phpmyadmin/index.php?route=/sql&db=lab10_oop&table=artikel` | Tabel `artikel` bertambah menjadi 3 baris (`id` 1, 2, 3) |
| 15 | `15-put-patch-sukses.png` | ASLI | `http://localhost/lab10_php_oop/artikel/api-demo` | Ubah artikel `#3` (`PUT`) berhasil HTTP `200`: `"Artikel berhasil diperbarui."` (`PATCH` juga lulus via `curl`) |
| 16 | `16-delete-konfirmasi.png` | **PERLU DIAMBIL MANUAL** | `http://localhost/lab10_php_oop/artikel/api-demo` | Dialog `confirm()` browser sebelum menghapus artikel |
| 17 | `17-delete-sukses.png` | ASLI | `http://localhost/lab10_php_oop/artikel/api-demo` | Hapus artikel `#3` oleh role `admin` berhasil HTTP `200`: `"Artikel berhasil dihapus."` |
| 18 | `18-delete-user-403.png` | ASLI | `http://localhost/lab10_php_oop/artikel/api-demo` | Percobaan `DELETE` oleh role `user` ditolak HTTP `403`: `"Gagal menghapus: Akses ditolak..."` |
| 19 | `19-csrf-salah-403.png` | ASLI | `http://localhost/lab10_php_oop/artikel/api-demo` | Token `<meta name="csrf-token">` diubah menjadi palsu di Chrome -> HTTP `403`: `"Gagal: Token CSRF tidak valid atau tidak ditemukan."` |
| 20 | `20-method-tidak-didukung-405.png` | **PERLU DIAMBIL MANUAL** | `OPTIONS /lab10_php_oop/api/artikel.php` | Uji `curl` asli menghasilkan HTTP `405 Method Not Allowed` + header `Allow`; screenshot Postman/DevTools diambil manual |
| 21 | `21-database-mati-500.png` | ASLI | `http://localhost/lab10_php_oop/api/artikel.php` | MySQL dimatikan sementara via `mysqladmin shutdown` -> Chrome menerima HTTP `500` JSON `"Terjadi kesalahan pada server"` (lalu MySQL dinyalakan kembali) |
| 22 | `22-xss-aman.png` | ASLI | `http://localhost/lab10_php_oop/artikel/api-demo` | Payload `<script>alert(1)</script>` & `<img src=x onerror=alert(2)>` tampil sebagai teks biasa (`0` alert) |
| 23 | `23-sql-injection-aman.png` | ASLI | `http://localhost/lab10_php_oop/artikel/api-demo` | Payload `' OR '1'='1; DROP TABLE artikel; --` tersimpan dan tampil sebagai teks biasa |
| 24 | `24-crud-p10-tetap-jalan.png` | ASLI | `http://localhost/lab10_php_oop/barang/index` | Modul CRUD Praktikum 10 (`data_barang`) tetap tampil dan berfungsi normal |
| 25 | `25-dashboard-p11-tetap-jalan.png` | ASLI | `http://localhost/lab10_php_oop/dashboard/index` | Modul Autentikasi/Dashboard Praktikum 11 tetap berjalan normal |
| 26 | `26-db-akhir.png` | ASLI | `http://localhost/phpmyadmin/index.php?route=/sql&db=lab10_oop&table=artikel` | Tabel `artikel` kembali berisi 2 baris awal setelah pembersihan data uji |
| 27 | `27-tampilan-mobile-390px.png` | ASLI | `http://localhost/lab10_php_oop/artikel/api-demo` (390x844) | Tata letak responsif satu kolom rapi tanpa *horizontal overflow* |
