# Praktikum 13: Testing, Debugging, Evaluasi Performa, dan Usability

**Mata Kuliah:** Pemrograman Web (IFE306)  
**Nama:** Kartika Juliana Sasongko  
**NIM / Kelas:** 312310267 / TI.25.1D  
**Program Studi:** Teknik Informatika, Universitas Pelita Bangsa  
**Branch:** `praktikum-13`, digabung ke `main`

Praktikum ini menguji aplikasi Lab10Web, memperbaiki masalah yang terbukti, dan menambah daftar artikel dengan pagination serta pencarian tanpa reload.

![Halaman daftar artikel](screenshots/praktikum13/aj01-halaman-1.png)

## Fitur baru

- Alamat halaman: `/lab10_php_oop/artikel/index`
- Endpoint: `GET /lab10_php_oop/api/artikel-list.php?q=kata&page=1`
- 10 artikel per halaman dengan `LIMIT` dan `OFFSET`
- Pencarian judul dengan `LIKE`, prepared statement, dan debounce 350 ms
- Nomor halaman, sorotan kata kunci, skeleton, serta pesan saat kosong atau gagal
- Semua teks masuk ke DOM lewat `textContent`, tanpa `innerHTML`

| Kondisi | Status |
| :--- | :---: |
| Berhasil, termasuk hasil kosong | `200` |
| Kata kunci berupa array atau lebih dari 200 karakter | `400` |
| Method selain GET | `405` |
| Gangguan server atau database | `500` |

Halaman di luar rentang diarahkan ke halaman terakhir. Nilai `page` yang tidak valid dianggap halaman 1.

## File yang ditambah dan diubah

| File | Keterangan |
| :--- | :--- |
| `api/artikel-list.php` | Baru, endpoint pagination dan pencarian |
| `module/artikel/index.php` | Baru, halaman daftar artikel |
| `assets/js/artikel-list.js` | Baru, Fetch, debounce, dan pagination |
| `assets/css/artikel-list.css` | Baru, hanya dimuat di halaman daftar artikel |
| `assets/favicon.svg` | Baru, ikon aplikasi |
| `database/seed_uji_p13.sql`, `database/cleanup_uji_p13.sql` | Baru, membuat dan menghapus data uji |
| `class/Database.php` | Method `countArticles()` dan `searchArticles()` |
| `index.php` | Route `artikel/index` dan fungsi `assetUrl()` |
| `template/`, `module/artikel/api-demo.php` | Menu, identitas praktikum, dan versi aset |
| `.htaccess` | Kompresi gzip dan cache aset |

## Hasil pengujian

Pengujian dijalankan pada 24 Desember 2026 di Windows 11 menggunakan XAMPP (`C:\xampp2`, Apache 2.4.58 Win64, PHP 8.2.12, MariaDB 10.4.32) dan Google Chrome 131 pada alamat `http://localhost/lab10_php_oop`.

| Kelompok | Jumlah | Hasil akhir |
| :--- | :---: | :---: |
| Fungsional (TC) | 14 | PASS |
| Pagination dan pencarian (AJ) | 8 | PASS |
| Kasus khusus (KT) | 16 | PASS |
| Regresi Praktikum 10 sampai 12 (RG) | 8 | PASS |

Lima kasus khusus sempat berstatus FAIL pada versi awal, lalu lulus setelah diperbaiki.

## Masalah yang diperbaiki

1. Kata kunci `%` dan `_` menampilkan semua artikel.
2. Halaman di luar rentang mengembalikan data kosong.
3. Hasil pencarian lama dapat menimpa hasil terbaru.
4. Parameter `q[]` menyebabkan status 500.
5. Isi halaman bergeser saat data tiba (CLS).
6. Ikon aplikasi menghasilkan status 404.

## Performa

| Halaman | Transfer sebelum gzip | Transfer sesudah gzip | Penurunan | Skor Performance |
| :--- | :---: | :---: | :---: | :---: |
| Login (`/auth/login`) | 14,31 kB | 6,38 kB | -55,4% | 98 → 100 |
| Daftar artikel (`/artikel/index`) | 38,59 kB | 16,05 kB | -58,4% | 82 → 95 (median) |

Nilai diambil dari audit Lighthouse 13.9.1 mode seluler di localhost (tanpa menghitung favicon; skor Accessibility 100 dan CLS 0 pada kedua halaman). Modul `deflate_module` dan `filter_module` di `C:\xampp2\apache\conf\httpd.conf` sudah diaktifkan sehingga kompresi gzip dan `Cache-Control` 7 hari berjalan langsung di Apache XAMPP.

## Usability

Lima responden menyelesaikan semua tugas (25 dari 25) dengan rata-rata waktu total 113,8 detik. Rata-rata kuesioner 5,00 dari skala 5 dan tidak ada kendala yang dilaporkan. Responden adalah teman saya sendiri, jadi hasilnya tidak mewakili semua pengguna. Datanya ada di `laporan/Lembar_Usability_Lab13.xlsx`.

## Dokumen

- [Laporan DOCX](laporan/Laporan_Lab13Web.docx) dan [PDF](laporan/Laporan_Lab13Web.pdf)
- [Daftar screenshot](screenshots/praktikum13/MANIFEST.md)

---

# Praktikum 12: Integrasi API dan Web Dinamis (`Lab10Web` / `lab10_php_oop`)

**Mata Kuliah:** Pemrograman Web (IFE306) — Praktikum 12  
**Program Studi:** Teknik Informatika, Universitas Pelita Bangsa (2026)

### Identitas Mahasiswa
- **Nama:** Kartika Juliana Sasongko
- **NIM:** 312310267
- **Kelas:** TI.25.1D
- **Repository Project:** [https://github.com/kartika573/Lab10Web](https://github.com/kartika573/Lab10Web) (Branch: `praktikum-12` &rarr; `main`)

---

## 1. Tujuan Praktikum 12

Praktikum 12 melanjutkan base project **Praktikum 10 dan 11 (`lab10_php_oop`)** tanpa merusak modul CRUD barang/kategori maupun autentikasi/role yang sudah ada. Tujuan praktikum meliputi:
1. Memahami konsep API, REST API, *endpoint*, *request/response* HTTP, dan pertukaran data berformat JSON.
2. Membangun *endpoint* REST API mandiri (`api/artikel.php`) yang mengembalikan JSON murni dengan status HTTP yang tepat (`200`, `201`, `400`, `401`, `403`, `404`, `405`, `500`).
3. Mempertahankan enkapsulasi `class Database` menggunakan method publik berbasis MySQLi *prepared statement*.
4. Mengambil dan mengirim data secara asinkron dari frontend menggunakan **Fetch API** (`assets/js/artikel-api.js`) tanpa memuat ulang halaman (*state* memuat, kosong, error, tambah, ubah, dan hapus).
5. Menerapkan keamanan API: autentikasi session (`401` JSON), otorisasi role `admin` untuk `DELETE` (`403`), validasi input *server-side*, proteksi `X-CSRF-Token` (`hash_equals`), dan render DOM aman tanpa `innerHTML` (`createElement` + `textContent`).

---

## 2. Struktur File Baru & Diubah (Praktikum 12)

```text
lab10_php_oop/
├── api/
│   └── artikel.php                       [BARU] Endpoint REST API JSON murni (GET/POST/PUT/PATCH/DELETE)
├── assets/
│   ├── css/
│   │   └── style.css                     [DIUBAH] Gaya kartu artikel, alert-info, responsif 390px, [hidden]
│   └── js/
│       └── artikel-api.js                [BARU] Fetch API asinkron & DOM aman (tanpa innerHTML)
├── class/
│   └── Database.php                      [DIUBAH] Method publik getAllArticles, getArticleById, createArticle, updateArticle, deleteArticle
├── database/
│   └── migration_artikel_p12.sql         [BARU] Migrasi tabel artikel & 2 data awal
├── module/
│   └── artikel/
│       └── api-demo.php                  [BARU] Halaman demo Daftar Artikel dari API
├── screenshots/
│   └── praktikum12/                      [BARU] Dokumentasi screenshot asli & MANIFEST.md
├── template/
│   ├── footer.php                        [DIUBAH] Identitas footer Praktikum 12
│   ├── header.php                        [DIUBAH] Tambah <meta name="csrf-token"> & cache-busting CSS v=12
│   └── sidebar.php                       [DIUBAH] Menu navigasi "Artikel (API)"
├── index.php                             [DIUBAH] Whitelist route artikel/api-demo
└── README.md                             [DIUBAH] Dokumentasi Praktikum 12
```

---

## 3. Spesifikasi Endpoint REST API (`api/artikel.php`)

Seluruh respons memakai `Content-Type: application/json; charset=utf-8` dan format seragam:
```json
{
  "success": true,
  "message": "...",
  "data": ...
}
```

| Method | URL | Auth & CSRF | Request Body (JSON) | Respons Utama | Status HTTP |
| :--- | :--- | :--- | :--- | :--- | :---: |
| `GET` | `/api/artikel.php` | Publik | - | Daftar artikel (`id, judul, isi` urut `id DESC`) atau `[]` jika kosong | `200` |
| `GET` | `/api/artikel.php?id=N` | Publik | - | Satu objek artikel (`400` jika ID invalid, `404` jika tidak ada) | `200`, `400`, `404` |
| `POST` | `/api/artikel.php` | Login + `X-CSRF-Token` | `{"judul":"...","isi":"..."}` | Artikel baru tersimpan + `id` baru | `201`, `400`, `401`, `403`, `500` |
| `PUT` | `/api/artikel.php?id=N` | Login + `X-CSRF-Token` | `{"judul":"...","isi":"..."}` | Seluruh field artikel diperbarui | `200`, `400`, `401`, `403`, `404`, `500` |
| `PATCH` | `/api/artikel.php?id=N` | Login + `X-CSRF-Token` | `{"judul":"..."}` / `{"isi":"..."}` | Sebagian field artikel diperbarui | `200`, `400`, `401`, `403`, `404`, `500` |
| `DELETE` | `/api/artikel.php?id=N` | Login (`admin`) + `X-CSRF-Token` | - | Artikel terhapus (`403` jika role bukan `admin`) | `200`, `400`, `401`, `403`, `404`, `500` |
| Lainnya | `/api/artikel.php` | - | - | Header `Allow: GET, POST, PUT, PATCH, DELETE` + pesan error JSON | `405` |

### Contoh Request & Response JSON

**`GET /lab10_php_oop/api/artikel.php` (`200 OK`):**
```json
{
  "success": true,
  "message": "Daftar artikel berhasil diambil.",
  "data": [
    {
      "id": 2,
      "judul": "Mengakses Endpoint Secara Asinkron dengan Fetch",
      "isi": "Fetch API pada JavaScript modern mempermudah pengambilan dan pengiriman data JSON tanpa memuat ulang seluruh halaman web."
    },
    {
      "id": 1,
      "judul": "Pengenalan REST API dengan PHP",
      "isi": "REST API memungkinkan pertukaran data antara frontend dan backend menggunakan protokol HTTP dan format JSON yang ringan."
    }
  ]
}
```

**`POST /lab10_php_oop/api/artikel.php` tanpa login (`401 Unauthorized`):**
```json
{
  "success": false,
  "message": "Silakan login terlebih dahulu.",
  "data": null
}
```

**`POST /lab10_php_oop/api/artikel.php` data valid (`201 Created`):**
- Request Header: `Content-Type: application/json`, `X-CSRF-Token: <token_session>`
- Request Body:
```json
{
  "judul": "[UJI] Integrasi REST API Praktikum 12",
  "isi": "Artikel ini dikirim menggunakan Fetch API metode POST dalam format JSON dan tersimpan ke MySQL tanpa memuat ulang halaman."
}
```
- Response:
```json
{
  "success": true,
  "message": "Artikel berhasil ditambahkan.",
  "data": {
    "id": 3,
    "judul": "[UJI] Integrasi REST API Praktikum 12",
    "isi": "Artikel ini dikirim menggunakan Fetch API metode POST dalam format JSON dan tersimpan ke MySQL tanpa memuat ulang halaman."
  }
}
```

---

## 4. Aturan Autentikasi, Otorisasi, dan Perlindungan CSRF

1. **Autentikasi Berbasis Session (`401` JSON):** Endpoint `POST`, `PUT`, `PATCH`, dan `DELETE` memanggil `session_start()` dan memeriksa `Auth::check()` (`$_SESSION['user']`). Jika belum login, endpoint langsung membalas JSON status `401` (*bukan* redirect HTML ke halaman login).
2. **Otorisasi Role:**
   - `GET`: terbuka untuk publik (pengunjung maupun pengguna login).
   - `POST`, `PUT`, `PATCH`: dapat dijalankan oleh pengguna terautentikasi (`user` maupun `admin`).
   - `DELETE`: dibatasi **hanya untuk role `admin`**. Pengguna dengan role `user` yang mengirim `DELETE` akan ditolak dengan HTTP `403 Forbidden`.
3. **Perlindungan CSRF:** Halaman `template/header.php` menyisipkan `<meta name="csrf-token" content="...">` dari `getCsrfToken()`. Seluruh request tulis (`POST`, `PUT`, `PATCH`, `DELETE`) dari `assets/js/artikel-api.js` wajib mengirim header `X-CSRF-Token`, yang diverifikasi di `api/artikel.php` menggunakan `hash_equals()`. Token hilang atau tidak cocok ditolak dengan HTTP `403`.
4. **Enkapsulasi & Keamanan Query/DOM:** Properti `$conn` pada `class/Database.php` tetap `protected`. Seluruh query memakai MySQLi *prepared statement*, exception database ditangkap dengan `try/catch (Throwable)` (`error_log()` internal dan HTTP `500` pesan umum), serta tampilan frontend memakai `document.createElement` + `textContent` + `replaceChildren` (bebas `innerHTML`).

---

## 5. Cara Menjalankan Praktikum 12

1. Aktifkan **Apache** dan **MySQL** melalui XAMPP Control Panel (`C:\xampp2`).
2. Pastikan `config.php` mendefinisikan `BASE_URL` (`/lab10_php_oop`) dan koneksi ke database `lab10_oop`.
3. Jalankan skrip migrasi `database/migration_artikel_p12.sql` di **phpMyAdmin** atau CLI MySQL untuk membuat tabel `artikel` dan 2 data awal.
4. Uji endpoint API secara langsung di `http://localhost/lab10_php_oop/api/artikel.php`.
5. Buka halaman frontend dinamis melalui menu **Artikel (API)** atau `http://localhost/lab10_php_oop/artikel/api-demo`.

---

## 6. Akun Uji (Email Saja, Tanpa Password)

| Email | Role | Kegunaan Pengujian |
| :--- | :---: | :--- |
| `admin.kartika@pelitabangsa.ac.id` | `admin` | Akun admin utama Praktikum 11 (tersimpan permanen) |
| `budi.santoso@example.com` | `user` | Akun user standar Praktikum 11 (tersimpan permanen) |
| `uji.admin.p12@example.com` | `admin` | Akun uji sementara Praktikum 12 (dihapus setelah pengujian selesai) |
| `uji.user.p12@example.com` | `user` | Akun uji sementara Praktikum 12 untuk uji `403 DELETE` (dihapus setelah pengujian selesai) |

*(Tidak ada password atau kredensial yang disimpan pada README maupun kode sumber.)*

---

## 7. Dokumentasi Screenshot Praktikum 12 (`screenshots/praktikum12/`)

Daftar lengkap beserta catatan URL, waktu, dan status tiap screenshot tersedia di [screenshots/praktikum12/MANIFEST.md](screenshots/praktikum12/MANIFEST.md).

### Kondisi Awal & Endpoint GET
![XAMPP Control Panel dengan Apache dan MySQL aktif](screenshots/praktikum12/02-xampp-control.png)
![Tabel artikel awal di phpMyAdmin](screenshots/praktikum12/03-db-awal.png)
![Respons JSON endpoint GET api/artikel.php](screenshots/praktikum12/04-get-endpoint-json.png)

### Halaman Demo & State Fetch (Memuat, Daftar, Kosong, Error)
![Halaman artikel/api-demo memuat daftar artikel](screenshots/praktikum12/06-api-demo-daftar.png)
![State memuat data](screenshots/praktikum12/07-state-memuat.png)
![State tabel artikel kosong](screenshots/praktikum12/08-state-kosong.png)
![State error saat offline](screenshots/praktikum12/09-state-error.png)

### Operasi Tulis (POST, PUT, DELETE) & Validasi
![Penolakan POST data spasi kosong 400](screenshots/praktikum12/11-post-data-kosong-400.png)
![POST artikel baru valid 201 Created](screenshots/praktikum12/12-post-valid-201.png)
![Artikel baru tampil tanpa reload halaman](screenshots/praktikum12/13-artikel-baru-tanpa-reload.png)
![Verifikasi penambahan data di phpMyAdmin](screenshots/praktikum12/14-db-setelah-post.png)
![Pembaruan artikel PUT berhasil 200](screenshots/praktikum12/15-put-patch-sukses.png)
![Penghapusan artikel oleh admin berhasil 200](screenshots/praktikum12/17-delete-sukses.png)

### Otorisasi Role, CSRF, Error 500, Keamanan, Regresi, & Responsif
![Penolakan DELETE oleh user biasa 403](screenshots/praktikum12/18-delete-user-403.png)
![Penolakan token CSRF tidak valid 403](screenshots/praktikum12/19-csrf-salah-403.png)
![Penanganan koneksi database mati 500](screenshots/praktikum12/21-database-mati-500.png)
![Uji keamanan XSS tampil sebagai teks biasa](screenshots/praktikum12/22-xss-aman.png)
![Uji keamanan SQL Injection tersimpan sebagai teks murni](screenshots/praktikum12/23-sql-injection-aman.png)
![Verifikasi CRUD Praktikum 10 tetap berjalan](screenshots/praktikum12/24-crud-p10-tetap-jalan.png)
![Verifikasi Dashboard Praktikum 11 tetap berjalan](screenshots/praktikum12/25-dashboard-p11-tetap-jalan.png)
![Kondisi akhir tabel artikel di phpMyAdmin](screenshots/praktikum12/26-db-akhir.png)
![Tampilan responsif mobile 390px](screenshots/praktikum12/27-tampilan-mobile-390px.png)

### Screenshot yang Perlu Diambil Manual (UI Lokal / DevTools / Postman / Dialog OS)
| No | Nama File | Keterangan |
| :---: | :--- | :--- |
| 01 | `01-struktur-direktori.png` | Tampilan struktur direktori pada Explorer VS Code |
| 05 | `05-get-network-tab.png` | DevTools tab Network (Status `200` dan `Content-Type: application/json`) |
| 10 | `10-post-tanpa-login-401.png` | Pengujian GUI Postman/DevTools untuk `POST` tanpa login (`401` JSON) |
| 16 | `16-delete-konfirmasi.png` | Dialog `confirm()` browser sebelum menghapus artikel |
| 20 | `20-method-tidak-didukung-405.png` | Pengujian GUI Postman/DevTools untuk method `OPTIONS`/`HEAD` (`405` + header `Allow`) |

---

## 8. Kendala dan Solusi Selama Pengerjaan

1. **Tombol `Batal Ubah` tetap tampil meski memiliki atribut `hidden`:**
   - *Kendala:* Pada `assets/css/style.css`, aturan `.btn { display: inline-block; }` menimpa style bawaan browser untuk atribut HTML `[hidden]`, sehingga tombol `Batal Ubah` muncul ketika mode form masih tambah artikel baru.
   - *Solusi:* Menambahkan aturan `.btn[hidden], [hidden] { display: none !important; }` pada `assets/css/style.css`.
2. **PowerShell `Set-Content -Encoding UTF8` menambahkan BOM pada JSON uji `curl`:**
   - *Kendala:* Saat menguji `PATCH` melalui `curl --data-binary`, file JSON yang ditulis PowerShell 5 memakai UTF-8 BOM sehingga `json_decode()` mengembalikan `400 Format body JSON tidak valid`.
   - *Solusi:* Menulis file JSON uji tanpa BOM (`[System.Text.UTF8Encoding]::new($false)`) saat pengujian CLI dan memvalidasi `json_last_error()` di server.
3. **Pengujian token CSRF tidak valid langsung dari browser & simulasi jaringan via Selenium CDP:**
   - *Kendala:* Lingkungan browser terisolasi awal tidak mengizinkan eksekusi skrip inline untuk memanipulasi `<meta name="csrf-token">`, maupun simulasi *throttling*/*offline*.
   - *Solusi:* Pengujian diotomasi ulang pada Google Chrome asli via Selenium + *Chrome DevTools Protocol* (CDP) untuk menyimulasikan Slow 3G (`07-state-memuat.png`), Offline (`09-state-error.png`), dan perubahan `<meta name="csrf-token">` (`19-csrf-salah-403.png`, terbukti menghasilkan HTTP `403`).

---

# Praktikum 11: Autentikasi dan Manajemen Sesi PHP (`Lab10Web` / `lab10_php_oop`)

**Mata Kuliah:** Pemrograman Web (IFE306) — Praktikum 11  
**Program Studi:** Teknik Informatika, Universitas Pelita Bangsa (2026)

### Identitas Mahasiswa
- **Nama:** Kartika Juliana Sasongko
- **NIM:** 312310267
- **Kelas:** TI.25.1D
- **Repository Project:** [https://github.com/kartika573/Lab10Web](https://github.com/kartika573/Lab10Web) (Branch: `praktikum-11`)

---

## 1. Tujuan Praktikum 11

Praktikum 11 melanjutkan kerangka aplikasi **Praktikum 10 (`lab10_php_oop`)** tanpa membuat aplikasi baru dari awal dan tetap mempertahankan `class Form`, `class Database`, `config.php`, *front controller* `index.php`, *routing whitelist*, modul CRUD Praktikum 10 (`barang` dan `kategori`), template, serta `.htaccess`.

Tujuan praktikum ini meliputi:
1. Memahami konsep autentikasi, otorisasi, *session*, dan *cookie* dalam PHP.
2. Mengembangkan fitur registrasi pengguna dengan *password hashing* (`password_hash()`) dan validasi *server-side*.
3. Mengimplementasikan fitur login (`password_verify()`), regenerasi ID sesi (`session_regenerate_id(true)`), dan logout (penghapusan session serta cookie sesi).
4. Mengelola sesi PHP secara terpusat melalui `class Auth` dan membatasi akses *route* pada *front controller* berdasarkan status login dan *role*.
5. Mengintegrasikan autentikasi dan otorisasi penuh ke modul CRUD Praktikum 10, halaman profil pengguna, serta halaman pengelolaan admin.

---

## 2. Kondisi Awal Praktikum 10

Sebelum menambahkan fitur autentikasi, aplikasi Praktikum 10 (`http://localhost/lab10_php_oop/`) telah diverifikasi berjalan normal meliputi tampilan Daftar Data Barang, Tambah Barang, Ubah Barang, Hapus Barang (`POST`), dan *URL rewriting* `.htaccess`.

![Kondisi Awal Praktikum 10](screenshots/01-kondisi-awal-praktikum10.png)

---

## 3. Kebutuhan Perangkat & Lingkungan Pengujian

- **Sistem Operasi:** Windows (64-bit)
- **Web Server:** Apache/2.4.58 (Win64) (`C:\xampp2\apache`, `mod_rewrite` aktif dan `AllowOverride All`)
- **PHP:** PHP 8.2.12 (ekstensi `mysqli` dan `mysqlnd` aktif)
- **Database:** MariaDB 10.4.32 (`mysql Ver 15.1 Distrib 10.4.32-MariaDB`)
- **Browser Pengujian:** Google Chrome 131.0.6778.70 (Microsoft Edge 158.0.4370.61 dan Mozilla Firefox 157.0.1 juga terpasang)

---

## 4. Konfigurasi Database, `BASE_URL`, dan Cara Menjalankan

1. **Jalankan Apache dan MariaDB/MySQL** dari instalasi XAMPP (`C:\xampp2`).
2. **Konfigurasi `.htaccess` (URL Rewrite):**
   Nilai `RewriteBase` disesuaikan dengan nama folder project sebenarnya:
   ```apache
   <IfModule mod_rewrite.c>
       RewriteEngine On
       RewriteBase /lab10_php_oop/

       RewriteCond %{REQUEST_FILENAME} !-f
       RewriteCond %{REQUEST_FILENAME} !-d
       RewriteRule ^(.*)$ index.php/$1 [QSA,L]
   </IfModule>
   ```
3. **Konfigurasi `config.php` (mengacu ke `config.example.php`):**
   Satu konstanta `BASE_URL` didefinisikan di `config.php` dan dipakai di seluruh redirect serta tautan navigasi:
   ```php
   <?php
   if (!defined("BASE_URL")) {
       define("BASE_URL", "/lab10_php_oop");
   }

   $config = [
       "host"     => "localhost",
       "username" => "root",
       "password" => "",
       "db_name"  => "lab10_oop"
   ];
   ```
   *(File `config.php` tetap diabaikan oleh `.gitignore`.)*
4. **Database & Migrasi:**
   - Untuk instalasi baru, impor `database/lab10_oop.sql` terlebih dahulu, kemudian jalankan `database/migration_users_p11.sql`.
   - Untuk database Praktikum 10 yang sudah berisi data, jalankan `database/migration_users_p11.sql` melalui **phpMyAdmin**.
5. **Akses Aplikasi:**
   Buka `http://localhost/lab10_php_oop/` atau `http://localhost/lab10_php_oop/auth/login`.

---

## 5. Struktur Direktori Terbaru

```text
lab10_php_oop/
├── .htaccess
├── .gitignore
├── config.example.php
├── config.php                  (lokal, diabaikan oleh .gitignore)
├── index.php                   (front controller, session_start, whitelist & proteksi route)
├── README.md
├── assets/
│   └── css/
│       └── style.css
├── class/
│   ├── Auth.php                [BARU]
│   ├── Database.php            (diperluas: findUserByEmail, registerUser, getAllUsersForAdmin)
│   └── Form.php
├── database/
│   ├── lab10_oop.sql
│   └── migration_users_p11.sql [BARU]
├── gambar/
├── laporan/
├── latihan/
├── module/
│   ├── admin/                  [BARU]
│   │   └── kelola.php
│   ├── auth/                   [BARU]
│   │   ├── login.php
│   │   ├── logout.php
│   │   └── register.php
│   ├── barang/                 (dari Praktikum 10)
│   ├── dashboard/              [BARU]
│   │   └── index.php
│   ├── kategori/               (dari Praktikum 10)
│   └── profil/                 [BARU]
│       └── index.php
├── screenshots/
└── template/
    ├── footer.php
    ├── header.php
    └── sidebar.php             (navigasi dinamis sesuai Auth::check() dan role)
```

![Struktur Direktori Terbaru](screenshots/02-struktur-direktori.png)

---

## 6. Perubahan Skema Tabel `users` & Skrip Migrasi

### Kondisi Sebelum Migrasi
Pada Praktikum 10, tabel `users` sudah memiliki kolom `id`, `nama`, `email` (dengan indeks `PRIMARY KEY` pada `id` dan `UNIQUE KEY uq_users_email` pada `email`) serta sudah berisi **2 baris akun awal**.

![Struktur Tabel users Sebelum Migrasi](screenshots/03-struktur-tabel-users-sebelum.png)

### Skrip Migrasi Bertahap (`database/migration_users_p11.sql`)
Karena tabel `users` sudah berisi 2 baris data dan indeks `uq_users_email` sudah ada, migrasi dilakukan secara bertahap: menambahkan kolom `password_hash` sebagai `NULL` dan `role` dengan nilai default `'user'`, mengisi seluruh baris lama dengan hasil `password_hash()` PHP (bukan teks biasa), lalu mengubah `password_hash` menjadi `NOT NULL`:

```sql
USE `lab10_oop`;

ALTER TABLE `users`
    ADD COLUMN `password_hash` VARCHAR(255) NULL AFTER `email`,
    ADD COLUMN `role` VARCHAR(20) NOT NULL DEFAULT 'user' AFTER `password_hash`;

UPDATE `users`
SET `password_hash` = '$2y$10$7ynb6ARV59s0KNmeLMRp7.ZxfX8BJsVDxVBz55rlkv5VvR7UgXPRy'
WHERE `password_hash` IS NULL;

ALTER TABLE `users`
    MODIFY COLUMN `password_hash` VARCHAR(255) NOT NULL;
```

### Kondisi Sesudah Migrasi
Struktur akhir minimum terpenuhi: `id` (`INT`, `PRIMARY KEY`, `AUTO_INCREMENT`), `nama` (`VARCHAR(100)`), `email` (`VARCHAR(120)`, `UNIQUE`), `password_hash` (`VARCHAR(255) NOT NULL`), dan `role` (`VARCHAR(20) NOT NULL DEFAULT 'user'`).

![Struktur Tabel users Sesudah Migrasi](screenshots/04-migrasi-tabel-users-sesudah.png)

---

## 7. Daftar Route Aplikasi

| Route | File Modul | Terproteksi | Role Dibutuhkan | Keterangan |
| :--- | :--- | :---: | :---: | :--- |
| `/` atau `barang/index` | `module/barang/index.php` | Tidak | - | Daftar data barang (CRUD Praktikum 10) |
| `barang/tambah` | `module/barang/tambah.php` | Ya | `user` / `admin` | Tambah data barang (wajib login) |
| `barang/ubah` | `module/barang/ubah.php` | Ya | `user` / `admin` | Ubah data barang (wajib login) |
| `barang/hapus` | `module/barang/hapus.php` | Ya | `user` / `admin` | Hapus data barang via `POST` + CSRF (wajib login) |
| `kategori/index` | `module/kategori/index.php` | Tidak | - | Daftar kategori barang |
| `kategori/tambah` | `module/kategori/tambah.php` | Ya | `user` / `admin` | Tambah kategori barang (wajib login) |
| `kategori/ubah` | `module/kategori/ubah.php` | Ya | `user` / `admin` | Ubah kategori barang (wajib login) |
| `auth/register` | `module/auth/register.php` | Tidak | - | Form dan proses registrasi akun baru (`role = 'user'`) |
| `auth/login` | `module/auth/login.php` | Tidak | - | Form dan proses login pengguna |
| `auth/logout` | `module/auth/logout.php` | Tidak | - | Menghapus session, cookie sesi, dan redirect ke login |
| `dashboard/index` | `module/dashboard/index.php` | Ya | `user` / `admin` | Dashboard pengguna terproteksi |
| `profil/index` | `module/profil/index.php` | Ya | `user` / `admin` | Halaman profil dari data session aktif |
| `admin/kelola` | `module/admin/kelola.php` | Ya | `admin` | Daftar seluruh pengguna tanpa kolom `password_hash` |
| *Route tidak terdaftar* | Halaman `404` | Tidak | - | Mengembalikan HTTP status `404 Not Found` |

---

## 8. Akun Uji (Tanpa Password Asli)

| ID | Nama | Email | Role | Keterangan |
| :---: | :--- | :--- | :---: | :--- |
| 1 | Kartika Juliana Sasongko | `kartika.sasongko@pelitabangsa.ac.id` | `user` | Akun lama Praktikum 10 (migrasi bertahap) |
| 2 | Andi Pratama | `andi.pratama@example.com` | `user` | Akun lama Praktikum 10 (migrasi bertahap) |
| 3 | Admin Kartika | `admin.kartika@pelitabangsa.ac.id` | `admin` | Akun uji registrasi publik -> diubah ke `admin` via phpMyAdmin |
| 4 | Budi Santoso | `budi.santoso@example.com` | `user` | Akun uji registrasi publik (role standar `user`) |
| 5 | `<script>alert('XSS')</script> Sari` | `sari.xss@example.com` | `user` | Akun uji ketahanan XSS pada tampilan dashboard & admin |

*(Catatan: password asli/sementara tidak dicantumkan di README maupun repository.)*

---

## 9. Implementasi Langkah Praktikum & Dokumentasi Hasil

### 9.1 Perluasan `class/Database.php`
Method lama Praktikum 10 tetap dipertahankan utuh, lalu ditambahkan `findUserByEmail($email)`, `registerUser($nama, $email, $passwordHash)`, dan `getAllUsersForAdmin()` menggunakan *prepared statement*:

```php
public function findUserByEmail($email)
{
    $stmt = $this->conn->prepare(
        "SELECT id, nama, email, password_hash, role
         FROM users WHERE email = ? LIMIT 1"
    );
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
    return $user ?: null;
}

public function registerUser($nama, $email, $passwordHash)
{
    $role = "user";
    $stmt = $this->conn->prepare(
        "INSERT INTO users (nama, email, password_hash, role)
         VALUES (?, ?, ?, ?)"
    );
    $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
}
```

### 9.2 Class `Auth` (`class/Auth.php`)
```php
class Auth
{
    public static function check()
    {
        return isset($_SESSION["user"]);
    }

    public static function user()
    {
        return $_SESSION["user"] ?? null;
    }

    public static function requireLogin()
    {
        if (!self::check()) {
            $baseUrl = defined("BASE_URL") ? BASE_URL : "/lab10_php_oop";
            header("Location: " . $baseUrl . "/auth/login");
            exit;
        }
    }

    public static function requireRole($role)
    {
        self::requireLogin();
        if (($_SESSION["user"]["role"] ?? "") !== $role) {
            http_response_code(403);
            exit("403 - Anda tidak memiliki hak akses.");
        }
    }
}
```

### 9.3 Front Controller & Whitelist Routing (`index.php`)
`session_start()` ditempatkan pada baris eksekusi paling awal, diikuti pemuatan `config.php`, `Database.php`, `Form.php`, dan `Auth.php`. Sebelum `template/header.php` di-*include*, router memeriksa `$protectedRoutes` serta otorisasi `admin/kelola`:

```php
session_start();
ob_start();
// ... require config.php, Database.php, Form.php, Auth.php ...

if (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}
if ($routeKey === "admin/kelola") {
    Auth::requireRole("admin");
}
```

### 9.4 Modul Registrasi (`module/auth/register.php`)
Validasi *server-side* memastikan nama tidak kosong, format email valid (`filter_var`), panjang password minimal 8 karakter, konfirmasi password cocok, serta email belum terdaftar. Password di-hash dengan `password_hash($password, PASSWORD_DEFAULT)` dan blok `try/catch` mencatat error via `error_log()`.

```php
if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $pesan = "Nama dan email yang valid wajib diisi.";
} elseif (strlen($password) < 8) {
    $pesan = "Password minimal 8 karakter.";
} elseif ($password !== $konfirmasi) {
    $pesan = "Konfirmasi password tidak sama.";
} else {
    $db = new Database();
    if ($db->findUserByEmail($email)) {
        $pesan = "Email sudah terdaftar.";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $db->registerUser($nama, $email, $hash);
    }
}
```

![Form Registrasi](screenshots/05-form-registrasi.png)
![Registrasi Gagal Validasi Server](screenshots/06-registrasi-gagal-validasi.png)
![Registrasi Password Pendek](screenshots/07-registrasi-password-pendek.png)
![Registrasi Email Duplikat](screenshots/08-registrasi-email-duplikat.png)
![Registrasi Berhasil](screenshots/09-registrasi-berhasil.png)
![Hash Password di phpMyAdmin](screenshots/10-hash-password-di-phpmyadmin.png)

### 9.5 Modul Login, Dashboard, dan Logout
Pada `module/auth/login.php`, kredensial diverifikasi menggunakan `password_verify($password, $user["password_hash"])`. Bila cocok, `session_regenerate_id(true)` dijalankan untuk mencegah *session fixation* sebelum menyimpan `id`, `nama`, `email`, dan `role` ke `$_SESSION["user"]`. Pada `module/auth/logout.php`, array `$_SESSION` dikosongkan, cookie sesi dihapus menggunakan `setcookie()`, dan `session_destroy()` dipanggil.

![Login Gagal Pesan Umum](screenshots/11-login-gagal-pesan-umum.png)
![Login Berhasil dan Dashboard](screenshots/12-login-berhasil-dashboard.png)
![Refresh Dashboard Tetap Login](screenshots/13-refresh-dashboard-tetap-login.png)
![Akses Dashboard Tanpa Login Dialihkan](screenshots/14-dashboard-tanpa-login-redirect.png)
![Logout Lalu Akses Dashboard Ditolak](screenshots/15-logout-lalu-akses-ditolak.png)

### 9.6 Proteksi Route CRUD, Sidebar Dinamis, Halaman Profil, dan Role Admin
Menu sidebar (`template/sidebar.php`) menyesuaikan status `Auth::check()` dan role pengguna. Route perubahan data (`barang/tambah`, `barang/ubah`, `barang/hapus`, `kategori/tambah`, `kategori/ubah`), `dashboard/index`, `profil/index`, dan `admin/kelola` seluruhnya diperiksa di sisi server.

![Akses Tambah Barang Tanpa Login Redirect](screenshots/16-artikel-tambah-tanpa-login-redirect.png)
![Menu Sidebar Sebelum Login](screenshots/17-menu-sebelum-login.png)
![Menu Sidebar Sesudah Login](screenshots/18-menu-sesudah-login.png)
![Halaman Profil Pengguna](screenshots/19-halaman-profil.png)
![Set Role Admin via phpMyAdmin](screenshots/20-admin-set-role-phpmyadmin.png)
![Halaman Kelola Admin Berhasil](screenshots/21-admin-kelola-berhasil.png)
![Akses Kelola Admin oleh User Ditolak 403](screenshots/22-admin-kelola-user-403.png)
![CRUD Lama Tetap Berjalan Setelah Login](screenshots/27-crud-lama-masih-berjalan.png)

### 9.7 Pengujian Keamanan & Penanganan 404
Route yang tidak ada di whitelist dikembalikan sebagai HTTP `404`. Input `' OR '1'='1` tidak berhasil membobol login karena memakai *prepared statement* + `password_verify()`, dan input `<script>alert('XSS')</script> Sari` tampil sebagai teks biasa berkat `htmlspecialchars(..., ENT_QUOTES, "UTF-8")`.

![Route Tidak Terdaftar 404](screenshots/23-route-tidak-terdaftar-404.png)
![Uji SQL Injection Login Gagal](screenshots/24-uji-sql-injection-login.png)
![Uji XSS Dashboard Aman](screenshots/25-uji-xss-dashboard.png)

> **Catatan Pemeriksaan Cookie Sesi (`PHPSESSID`):**  
> Pengujian via Chrome WebDriver membuktikan ID cookie `PHPSESSID` berubah setelah login (`meqkc0tif1j7vjqp1rbpmkpjq1` &rarr; `6s651ondot9ldom84m1af4q3su` dan `3dkjtv1if3u2un2f8vo6d27lsf` &rarr; `h1j6aoaps4hkf86ujaljv542g0`), dan setelah logout pengiriman ulang cookie sesi lama ke `/dashboard/index` tetap ditolak dan dialihkan ke `/auth/login`. *(Screenshot GUI DevTools tidak diambil karena pengujian dijalankan pada lingkungan non-interaktif/headless.)*

---

## 10. Tabel Hasil Pengujian (12 Skenario Modul + Tambahan)

| No. | Skenario | Hasil Diharapkan | Hasil Aktual |
| :---: | :--- | :--- | :--- |
| 1 | Akses `/auth/register` | Form registrasi tampil | Form tampil lengkap (Nama, Email, Password, Konfirmasi Password) |
| 2 | Registrasi data kosong / email tidak valid | Validasi server menolak data | Ditolak server dengan pesan `"Nama dan email yang valid wajib diisi."` |
| 3 | Password kurang dari 8 karakter | Registrasi ditolak | Ditolak server dengan pesan `"Password minimal 8 karakter."` |
| 4 | Email sudah digunakan | Pesan `"Email sudah terdaftar."` | Tampil pesan `"Email sudah terdaftar."` |
| 5 | Registrasi valid | Data tersimpan; `password_hash` berisi hash | Berhasil tersimpan; kolom `password_hash` di phpMyAdmin diawali `$2y$10$...` |
| 6 | Login password salah | Login ditolak dengan pesan umum | Ditolak dengan pesan `"Email atau password tidak sesuai."` |
| 7 | Login benar | Session dibuat dan dashboard terbuka | Redirect ke `/dashboard/index`; data sesi pengguna tampil |
| 8 | Akses dashboard tanpa login | Dialihkan ke halaman login | Redirect ke `/lab10_php_oop/auth/login` |
| 9 | Refresh dashboard | Status login tetap aktif | Setelah reload, sesi tetap aktif dan data dashboard masih tampil |
| 10 | Logout lalu akses dashboard | Session berakhir; akses ditolak | Redirect ke `/auth/login`; akses ulang `/dashboard/index` ditolak |
| 11 | Akses route tak terdaftar | Router menampilkan 404 | Status HTTP `404` dengan pesan `"404 - Modul atau halaman tidak ditemukan"` |
| 12 | Role `user` vs `admin` pada `admin/kelola` | `user` ditolak 403; `admin` terbuka | Role `user` mendapat HTTP `403`; role `admin` menampilkan tabel 5 pengguna tanpa hash |
| T1 | Akses `/barang/tambah` & `/barang/ubah?id=1` tanpa login | Dialihkan ke halaman login | Keduanya otomatis dialihkan ke `/lab10_php_oop/auth/login` |
| T2 | Isi kolom `password_hash` di DB | Bukan password asli | Seluruh baris berisi hash bcrypt `$2y$10$...` |
| T3 | Input `' OR '1'='1` pada login | Login tidak berhasil | Ditolak dengan pesan `"Email atau password tidak sesuai."` |
| T4 | Input `<script>alert('XSS')</script>` pada nama | Tampil sebagai teks biasa | Ditampilkan literal di dashboard & kelola admin tanpa eksekusi JS |
| T5 | Perubahan ID cookie `PHPSESSID` saat login | ID sesi berubah (`session_regenerate_id`) | Terbukti berubah (`meqkc0tif1j7vjqp1rbpmkpjq1` &rarr; `6s651ondot9ldom84m1af4q3su`) |
| T6 | Pakai ulang cookie sesi setelah logout | Tidak lagi memberi akses | Akses `/dashboard/index` dengan cookie lama diarahkan ke `/auth/login` |

---

## 11. Kendala dan Solusi Selama Pengerjaan

1. **Tabel `users` sudah terisi data lama dari Praktikum 10**  
   - *Kendala:* Penambahan kolom `password_hash VARCHAR(255) NOT NULL` secara langsung pada tabel yang sudah memiliki 2 baris data tidak sesuai untuk migrasi aman dan indeks `UNIQUE` pada `email` (`uq_users_email`) juga sudah ada.  
   - *Solusi:* Melakukan migrasi bertahap di `database/migration_users_p11.sql`: menambah `password_hash` sebagai `NULL` terlebih dahulu, mengisi baris lama dengan hasil `password_hash()` PHP (bukan teks biasa), lalu mengubah kolom menjadi `NOT NULL`.
2. **Input `type="email"` tampil lebih sempit karena cache CSS browser**  
   - *Kendala:* Pada pengujian awal form login dan registrasi, elemen `<input type="email">` tidak selebar input lainnya karena browser memuat cache `assets/css/style.css` versi Praktikum 10 yang belum mencantumkan selektor `input[type="email"]`.  
   - *Solusi:* Menambahkan `.oop-form input[type="email"]` pada `assets/css/style.css` dan menambahkan parameter *cache-busting* `?v=11` pada `template/header.php` sehingga tampilan form kembali sejajar.
3. **Atribut HTML5 memblokir pengujian validasi server-side langsung di browser**  
   - *Kendala:* Atribut `required`, `type="email"`, dan `minlength="8"` mencegah form dikirim saat diuji dengan input kosong atau password pendek pada klik normal.  
   - *Solusi:* Menguji validasi nama/email di server dengan input yang lolos HTML5 namun ditolak PHP (`"   "` dan `"a@b"`), serta menguji panjang password `< 8` karakter dengan menghapus atribut `minlength` pada DOM via Selenium WebDriver agar permintaan `POST` benar-benar mencapai server.

---

## 12. Catatan Koreksi Slide vs Modul

Selama implementasi, seluruh kode mengacu pada **Modul Praktikum 11** karena terdapat beberapa perbedaan/kekeliruan pada slide:
1. **`Auth::requireRole($role)`:** Slide menulis `$_SESSION['user']['role'] === $role` (keliru karena justru menolak role yang sesuai). Implementasi mengikuti modul memakai `!==`.
2. **`Database::registerUser()`:** Slide memanggil `password_hash()` lagi di dalam `registerUser()`, yang akan menyebabkan *double hashing* bila pemanggil sudah melakukan hash. Implementasi mengikuti modul: `register.php` melakukan `password_hash()` sekali, lalu `registerUser($nama, $email, $passwordHash)` langsung menyimpannya.
3. **Nama kolom & struktur session:** Slide memakai `$user['hash']` dan `$_SESSION['id']` terpisah; implementasi mengikuti modul memakai kolom `password_hash` dan array terstruktur `$_SESSION["user"] = ["id", "nama", "email", "role"]`.
4. **URL redirect:** Slide menulis redirect statis `login.php` dan `/dashboard`; implementasi memakai konstanta `BASE_URL` (`/lab10_php_oop`).

### Catatan Keamanan Produksi
- Pada latihan praktikum ini, route `auth/logout` dipanggil lewat tautan `GET` sesuai modul. Untuk lingkungan **produksi**, proses logout dan setiap aksi pengubah state sebaiknya menggunakan **metode `POST` disertai token CSRF** guna mencegah serangan *Logout CSRF*.

---

## 13. Jawaban 10 Pertanyaan Pemahaman Modul

1. **Apa perbedaan autentikasi dan otorisasi?**  
   *Autentikasi* adalah proses memverifikasi identitas pengguna (siapa Anda?), misalnya mencocokkan email dan password saat login. *Otorisasi* adalah proses menentukan hak akses atau izin pengguna setelah terverifikasi (apa yang boleh Anda lakukan?), misalnya membatasi `admin/kelola` hanya untuk role `admin`.
2. **Mengapa password tidak boleh disimpan sebagai teks biasa?**  
   Jika basis data bocor atau dilihat pihak lain, seluruh password pengguna akan langsung terbaca dan dapat disalahgunakan (termasuk untuk serangan *credential stuffing* pada layanan lain).
3. **Apa perbedaan `password_hash()` dan `password_verify()`?**  
   `password_hash()` membuat hash satu arah yang aman lengkap dengan *salt* acak (misalnya algoritma bcrypt `$2y$`) untuk disimpan di database. `password_verify()` memeriksa apakah password teks input pengguna cocok dengan string hash yang tersimpan di database tanpa melakukan dekripsi.
4. **Apa fungsi `session_start()` dan mengapa dipanggil sebelum output?**  
   `session_start()` memulai atau melanjutkan sesi PHP di server serta membaca/mengirim header cookie `PHPSESSID`. Ia harus dipanggil sebelum output HTML karena pengiriman header HTTP (`Set-Cookie`) tidak dapat dilakukan setelah isi respons mulai dikirim ke browser.
5. **Mengapa `session_regenerate_id(true)` dipanggil setelah login?**  
   Untuk mengganti ID sesi lama dengan ID sesi baru yang aman tepat saat status autentikasi berubah, serta menghapus file sesi lama, sehingga mencegah serangan *session fixation*.
6. **Data apa yang layak disimpan ke session?**  
   Data identitas minimum yang dibutuhkan selama sesi aktif dan aman bila dipakai di server, seperti `id`, `nama`, `email`, dan `role`. Password maupun `password_hash` tidak boleh disimpan di session.
7. **Mengapa route dashboard harus diperiksa di sisi server?**  
   Karena pengguna dapat langsung mengetik URL `/dashboard/index` di browser atau mengirim permintaan HTTP langsung tanpa melalui menu antarmuka; pemeriksaan di sisi server memastikan akses tetap ditolak jika belum login.
8. **Apa perbedaan menyembunyikan menu dan membatasi akses route?**  
   Menyembunyikan menu di `sidebar.php` hanya bersifat kenyamanan antarmuka (*UI/UX*) dan tidak melindungi halaman dari akses URL langsung. Membatasi akses di router/server (`Auth::requireLogin()` dan `Auth::requireRole()`) adalah kontrol keamanan sebenarnya.
9. **Mengapa role tidak boleh dipilih bebas saat registrasi publik?**  
   Agar pengguna publik tidak dapat mendaftarkan dirinya sendiri sebagai `admin` dan memperoleh hak akses penuh (*privilege escalation*). Penetapan role khusus harus dikontrol di sisi server atau administrator melalui database.
10. **Jelaskan alur login hingga dashboard ditampilkan.**  
    Pengguna mengirim email dan password via `POST` ke `auth/login` &rarr; server mencari pengguna berdasarkan email lewat *prepared statement* `findUserByEmail()` &rarr; server memverifikasi kecocokan password dengan `password_verify()` &rarr; jika valid, `session_regenerate_id(true)` dipanggil dan data user (`id`, `nama`, `email`, `role`) disimpan ke `$_SESSION["user"]` &rarr; server melakukan redirect ke `/dashboard/index` &rarr; front controller mengecek `Auth::requireLogin()` (lolos karena `Auth::check()` bernilai `true`) dan merender `module/dashboard/index.php` dengan *escaping* `htmlspecialchars()`.
