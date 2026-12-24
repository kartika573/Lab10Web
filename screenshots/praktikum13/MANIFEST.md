# Manifest Screenshot Praktikum 13

- **Waktu:** 24 Desember 2026 — sesi awal **12.20–12.40 WIB** di lingkungan uji terpisah (screenshot `aj*`, `kt*`, `tc*`, `rg*`, `perf-network*`, `temuan*`, `sebelum-*`; sebagian respons JSON menampilkan `created_at` `12:20–12:21 WIB`) dan sesi verifikasi/audit XAMPP **13.09–13.29 WIB** (`lighthouse-*.png` dan `phpmyadmin-25-artikel.png` dengan `created_at` `13:09:16 WIB`).
- **Lingkungan:** Windows 11 Home Single Language (Build 26300), XAMPP (`C:\xampp2`, Apache 2.4.58 Win64, PHP 8.2.12, MariaDB 10.4.32), Google Chrome 131.0.6778.70
- **Ukuran:** jendela Chrome 1366 x 768 dengan zoom 100%, kecuali `kt16-*` yang memakai lebar 390 px dan 768 px
- **Data uji:** 23 artikel dan 2 akun berlabel `[UJI]`, sudah dihapus setelah pengujian
- **Keaslian:** semua gambar diambil dari aplikasi yang berjalan dan tidak diedit

| No | File | Isi |
| :---: | :--- | :--- |
| 01 | `aj01-halaman-1.png` | Halaman pertama daftar artikel |
| 02 | `aj02-halaman-2.png` | Halaman kedua |
| 03 | `aj04-pencarian-cocok.png` | Pencarian yang cocok |
| 04 | `aj05-tidak-ditemukan.png` | Pencarian tanpa hasil |
| 05 | `aj08-server-berhenti.png` | Apache dihentikan |
| 06 | `aj09-network-headers.png` | Request Fetch pada tab Network |
| 07 | `aj09-network-response.png` | Respons JSON pada tab Network |
| 08 | `kt01-tabel-kosong.png` | Tabel artikel kosong |
| 09 | `kt02-cari-persen.png` | Kata kunci % setelah perbaikan |
| 10 | `kt05-tag-html.png` | Tag HTML tampil sebagai teks |
| 11 | `kt06-halaman-99.png` | page=99 setelah perbaikan |
| 12 | `kt09-balapan-respons.png` | Pencarian berurutan setelah perbaikan |
| 13 | `kt10-fokus-keyboard.png` | Fokus keyboard pada nomor halaman |
| 14 | `kt11-skeleton.png` | Skeleton saat jaringan diperlambat |
| 15 | `kt12-database-mati-500.png` | Database dihentikan, status 500 |
| 16 | `kt14-kata-kunci-bertahan.png` | Kata kunci bertahan saat pindah halaman |
| 17 | `kt16-responsif-390-bawah.png` | Lebar 390 px, bagian bawah |
| 18 | `kt16-responsif-390.png` | Lebar 390 px |
| 19 | `kt16-responsif-768.png` | Lebar 768 px |
| 20 | `lighthouse-artikel-sebelum.png` | Lighthouse artikel sebelum gzip di XAMPP (Performance 82, Accessibility 100) |
| 21 | `lighthouse-artikel-sesudah.png` | Lighthouse artikel sesudah gzip di XAMPP (Performance 95, Accessibility 100) |
| 22 | `lighthouse-login-sebelum.png` | Lighthouse login sebelum gzip di XAMPP (Performance 98, Accessibility 100) |
| 23 | `lighthouse-login-sesudah.png` | Lighthouse login sesudah gzip di XAMPP (Performance 100, Accessibility 100) |
| 24 | `perf-network-artikel-sebelum.png` | Network artikel sebelum optimasi |
| 25 | `perf-network-artikel-sesudah.png` | Network artikel sesudah optimasi |
| 26 | `perf-network-login-sebelum.png` | Network login sebelum optimasi |
| 27 | `perf-network-login-sesudah.png` | Network login sesudah optimasi |
| 28 | `rg07-api-demo-admin.png` | API demo Praktikum 12 setelah perubahan |
| 29 | `sebelum-daftar-artikel.png` | Halaman artikel versi modul, sebelum dirancang ulang |
| 30 | `tc01-login-berhasil.png` | Login valid |
| 31 | `tc02-login-password-salah.png` | Login dengan password salah |
| 32 | `tc03-dashboard-tanpa-login.png` | Dashboard tanpa login diarahkan ke login |
| 33 | `tc04-back-setelah-logout.png` | Tombol Back setelah logout |
| 34 | `tc05-form-kosong.png` | Validasi form kosong di server |
| 35 | `tc06-tambah-barang.png` | Tambah barang uji |
| 36 | `tc07-ubah-barang.png` | Ubah barang uji |
| 37 | `tc08-hapus-barang.png` | Barang uji terhapus |
| 38 | `tc08-konfirmasi-hapus.png` | Dialog konfirmasi hapus |
| 39 | `tc09-api-berhasil.png` | GET artikel id=1, status 200 |
| 40 | `tc10-api-gagal.png` | GET artikel id=999999, status 404 |
| 41 | `tc11-user-buka-admin-403.png` | Halaman admin dibuka oleh user, status 403 |
| 42 | `temuan1-sebelum.png` | Sebelum perbaikan: kata kunci % menampilkan 25 data |
| 43 | `temuan2-sebelum.png` | Sebelum perbaikan: page=99 mengembalikan data kosong |
| 44 | `temuan3-sebelum.png` | Sebelum perbaikan: input git, daftar berisi hasil css |
| 45 | `phpmyadmin-25-artikel.png` | Tabel `artikel` di phpMyAdmin berisi 25 data (2 awal + 23 `[UJI]`) |

## Perlu diambil manual

| Isi | Tempat |
| :--- | :--- |
| Apache dan MySQL berstatus Running | XAMPP Control Panel |
| Struktur folder proyek | VS Code |
| Branch `praktikum-13` dan `main` | GitHub, setelah push |
