# Praktikum 10: PHP OOP dan Framework Modular (`Lab10Web`)

**Mata Kuliah:** Pemrograman Web (IFE306)  
**Dosen Pengampu:** Agung Nugroho, S.Kom., M.Kom.  
**Program Studi:** S1 Teknik Informatika, Fakultas Teknik, Universitas Pelita Bangsa, Bekasi (2026)

---

### Identitas Mahasiswa
- **Nama:** Kartika Juliana Sasongko
- **NIM:** 312310267
- **Kelas:** TI.25.1D
- **GitHub:** [https://github.com/kartika573](https://github.com/kartika573)
- **Repository Project:** [https://github.com/kartika573/Lab10Web](https://github.com/kartika573/Lab10Web)

---

## 1. Deskripsi Project

Proyek ini merupakan implementasi **Praktikum 10 — PHP OOP dan Framework Modular** yang menerapkan konsep *Object-Oriented Programming* (OOP), *class library* (`Form` dan `Database` berbasis MySQLi *prepared statement*), *template* bersama, *front controller*, *routing whitelist*, serta *URL rewrite* `.htaccess` pada aplikasi CRUD `data_barang` dari Praktikum 9 (`Lab9Web`) dan modul pengayaan `kategori`.

Cakupan fitur utama:
1. **Latihan Dasar OOP (`latihan/`):**
   - `mobil.php`: Implementasi `class Mobil`, properti `private`, *constructor*, serta *method* `gantiWarna()` dan `tampilkanInfo()`.
   - `mahasiswa.php`: `class Mahasiswa` dengan tiga *object* independen yang membuktikan perubahan properti pada satu *object* tidak memengaruhi *object* lainnya.
   - `produk.php`: `class Produk` dengan properti `private`, *constructor*, `ubahHarga()`, `tambahStok()`, dan `tampilkanInfo()`.
   - `form_input.php` & `terima.php`: Penerapan `class Form` untuk tipe `text`, `password`, `date`, `radio`, `select`, `checkbox` multi nilai, dan `textarea` lengkap dengan atribut `required`, nilai *default*, serta *escaping* `htmlspecialchars` pada penerima `POST`.
   - `tes_db.php` & `user.php`: Uji koneksi `class Database` dan integrasi `Form` + `Database` untuk tabel `users` (tambah, tampil daftar, dan hapus via `POST`).
2. **Aplikasi Modular Utama (`index.php`, `class/`, `module/`, `template/`):**
   - `class/Form.php`: Pembangun form dinamis dengan *escaping* `htmlspecialchars`, atribut `required`, nilai *default*, serta pengisian ulang (*re-population*) saat validasi *server-side* gagal.
   - `class/Database.php`: Pengelola koneksi MySQLi (`utf8mb4`) menggunakan **prepared statement** untuk seluruh operasi berinput pada tabel `users`, `data_barang`, dan `kategori`.
   - `index.php` & `.htaccess`: *Front controller* berbasis `PATH_INFO` dengan *whitelist route* dan halaman `404` untuk *route* tidak terdaftar.
   - `module/barang/`: CRUD lengkap tabel `data_barang` (`index`, `tambah`, `ubah`, dan `hapus` wajib `POST` + validasi ID & token CSRF).
   - `module/kategori/`: Modul pengayaan (`index`, `tambah`, `ubah`) yang terhubung ke *sidebar* dan *whitelist router*.

---

## 2. Kebutuhan Perangkat

- **Sistem Operasi:** Windows 10/11 (64-bit)
- **Web Server:** Apache HTTP Server (XAMPP di `C:\xampp2`) dengan `mod_rewrite` aktif dan `AllowOverride All` pada direktori `htdocs`
- **PHP:** PHP 8.2.12 dengan ekstensi `mysqli` dan `mbstring` aktif
- **Database:** MySQL / MariaDB (XAMPP)
- **Browser & Editor:** Google Chrome / Mozilla Firefox / Microsoft Edge dan Visual Studio Code

---

## 3. Instalasi dan Konfigurasi Database

1. **Aktifkan Apache dan MySQL** melalui XAMPP Control Panel (`C:\xampp2\xampp-control.exe`).
2. **Pastikan `mod_rewrite` aktif dan `AllowOverride All`** pada `C:\xampp2\apache\conf\httpd.conf`:
   - Baris `LoadModule rewrite_module modules/mod_rewrite.so` aktif (tanpa tanda `#`).
   - Di dalam `<Directory "C:/xampp2/htdocs">`, tertulis `AllowOverride All`.
3. **Clone atau letakkan proyek** di `C:\xampp2\htdocs\lab10_php_oop`:
   ```bash
   git clone https://github.com/kartika573/Lab10Web.git C:\xampp2\htdocs\lab10_php_oop
   ```
4. **Salin dan sesuaikan file konfigurasi database:**
   ```powershell
   Copy-Item config.example.php config.php
   ```
   Isi `config.php`:
   ```php
   <?php
   $config = [
       "host"     => "localhost",
       "username" => "root",
       "password" => "",
       "db_name"  => "lab10_oop"
   ];
   ```
   *(File `config.php` dikecualikan melalui `.gitignore` agar kredensial lokal tidak ikut terunggah ke repository.)*
5. **Buat dan impor database `lab10_oop`:**
   ```powershell
   Get-Content "C:\xampp2\htdocs\lab10_php_oop\database\lab10_oop.sql" -Raw | C:\xampp2\mysql\bin\mysql.exe -u root
   ```
6. **Buka aplikasi di browser:**
   `http://localhost/lab10_php_oop/`

---

## 4. Struktur Folder

```text
lab10_php_oop/
├── .htaccess
├── .gitignore
├── config.example.php
├── config.php                  (lokal, diabaikan oleh .gitignore)
├── index.php                   (front controller & whitelist router)
├── README.md
├── assets/
│   └── css/
│       └── style.css
├── class/
│   ├── Database.php
│   └── Form.php
├── database/
│   └── lab10_oop.sql
├── gambar/
│   ├── hp_oppo.jpg
│   ├── hp_samsung.jpg
│   └── hp_xiaomi.jpg
├── laporan/
│   └── Laporan_Praktikum10.docx
├── latihan/
│   ├── form_input.php
│   ├── mahasiswa.php
│   ├── mobil.php
│   ├── produk.php
│   ├── terima.php
│   ├── tes_db.php
│   └── user.php
├── module/
│   ├── barang/
│   │   ├── hapus.php
│   │   ├── index.php
│   │   ├── tambah.php
│   │   └── ubah.php
│   └── kategori/
│       ├── index.php
│       ├── tambah.php
│       └── ubah.php
├── screenshots/
│   └── *.png
└── template/
    ├── footer.php
    ├── header.php
    └── sidebar.php
```

---

## 5. Daftar Route Aplikasi

### Route Aplikasi Modular (Whitelist pada `index.php`)

| Route URL | File Modul | Metode HTTP | Keterangan |
| :--- | :--- | :---: | :--- |
| `/lab10_php_oop/` | `module/barang/index.php` | `GET` | Halaman default aplikasi (daftar barang) |
| `/lab10_php_oop/barang/index` | `module/barang/index.php` | `GET` | Daftar seluruh data barang |
| `/lab10_php_oop/barang/tambah` | `module/barang/tambah.php` | `GET`, `POST` | Form dan proses tambah data barang |
| `/lab10_php_oop/barang/ubah?id={id}` | `module/barang/ubah.php` | `GET`, `POST` | Form dan proses ubah data barang |
| `/lab10_php_oop/barang/hapus` | `module/barang/hapus.php` | `POST` | Proses hapus barang (validasi ID & CSRF) |
| `/lab10_php_oop/kategori/index` | `module/kategori/index.php` | `GET` | Daftar seluruh kategori barang |
| `/lab10_php_oop/kategori/tambah` | `module/kategori/tambah.php` | `GET`, `POST` | Form dan proses tambah kategori |
| `/lab10_php_oop/kategori/ubah?id={id}` | `module/kategori/ubah.php` | `GET`, `POST` | Form dan proses ubah kategori |
| *Route tidak terdaftar* (contoh: `/lab10_php_oop/admin/rahasia`) | Halaman 404 | `ALL` | Mengembalikan HTTP status `404 Not Found` |

### Halaman Latihan Dasar

- `http://localhost/lab10_php_oop/latihan/mobil.php`
- `http://localhost/lab10_php_oop/latihan/mahasiswa.php`
- `http://localhost/lab10_php_oop/latihan/produk.php`
- `http://localhost/lab10_php_oop/latihan/form_input.php`
- `http://localhost/lab10_php_oop/latihan/tes_db.php`
- `http://localhost/lab10_php_oop/latihan/user.php`

---

## 6. Langkah Pengujian

1. **Pengujian Latihan Dasar OOP:**
   - Akses seluruh halaman pada folder `latihan/` secara berurutan.
   - Pada `mahasiswa.php`, pastikan perubahan properti pada `$mhs2` tidak mengubah `$mhs1` dan `$mhs3`.
   - Pada `form_input.php`, isi semua jenis field termasuk lebih dari satu *checkbox* hobi, kirim ke `terima.php`, lalu verifikasi hasilnya tampil dengan *escaping* `htmlspecialchars`.
   - Pada `tes_db.php`, pastikan tampil `"Koneksi database berhasil."`, lalu uji tambah dan hapus pengguna di `user.php`.
2. **Pengujian Template, Sidebar, dan Routing:**
   - Buka `http://localhost/lab10_php_oop/barang/index` dan pastikan *header*, *sidebar*, konten, *footer*, serta CSS dan gambar termuat rapi.
   - Uji seluruh tautan menu *sidebar* (`Daftar Barang`, `Tambah Barang`, `Daftar Kategori`, `Tambah Kategori`).
   - Buka `http://localhost/lab10_php_oop/admin/rahasia` dan pastikan muncul halaman 404 dengan status HTTP `404`.
3. **Pengujian CRUD, Validasi Server-Side, dan Karakter Khusus:**
   - Uji validasi gagal pada `/barang/tambah` dengan memasukkan harga beli/stok negatif (misalnya `-5000` dan `-3`), pastikan pesan error tampil dan seluruh input yang sudah diisi tidak hilang.
   - Uji input dengan tanda kutip tunggal/ganda dan karakter khusus (`Mouse 'Gaming' "Pro" & <USB>`), pastikan tersimpan aman lewat *prepared statement* dan tampil ter-*escape* aman di tabel.
   - Uji ubah data melalui `/barang/ubah?id=...` dan hapus data melalui tombol **Hapus** (`POST`).
   - Uji daftar, tambah, dan ubah pada modul pengayaan `kategori`.

---

## 7. Dokumentasi Hasil Pengujian (Screenshot)

### A. Latihan Dasar OOP & Integrasi Form + Database

**1. Class Mobil (`latihan/mobil.php`)**  
![01_class_mobil](screenshots/01_class_mobil.png)

**2. Class Mahasiswa — 3 Object Independen (`latihan/mahasiswa.php`)**  
![02_class_mahasiswa](screenshots/02_class_mahasiswa.png)

**3. Class Produk (`latihan/produk.php`)**  
![03_class_produk](screenshots/03_class_produk.png)

**4. Kode Class Form (`class/Form.php`)**  
![04_class_form_kode](screenshots/04_class_form_kode.png)

**5. Penggunaan Class Form Dinamis (`latihan/form_input.php`)**  
![05_penggunaan_form](screenshots/05_penggunaan_form.png)

**6. Hasil Penerima POST Form (`latihan/terima.php`)**  
![06_hasil_post_form](screenshots/06_hasil_post_form.png)

**7. Uji Koneksi Database (`latihan/tes_db.php`)**  
![07_koneksi_database](screenshots/07_koneksi_database.png)

**8. Integrasi Form + Database Tabel `users` (`latihan/user.php`)**  
![08_integrasi_form_db](screenshots/08_integrasi_form_db.png)

---

### B. Struktur Proyek, Template, dan Routing

**9. Struktur Direktori Proyek `lab10_php_oop`**  
![09_struktur_direktori](screenshots/09_struktur_direktori.png)

**10. Tampilan Template Bersama (Header, Sidebar, Konten, Footer)**  
![10_template](screenshots/10_template.png)

**11. Route `/lab10_php_oop/barang/index`**  
![11_route_barang_index](screenshots/11_route_barang_index.png)

**12. Route `/lab10_php_oop/barang/tambah`**  
![12_route_barang_tambah](screenshots/12_route_barang_tambah.png)

**13. Route `/lab10_php_oop/barang/ubah?id=1`**  
![13_route_barang_ubah](screenshots/13_route_barang_ubah.png)

**14. Penanganan Route Tidak Terdaftar (`/lab10_php_oop/admin/rahasia` -> HTTP 404)**  
![14_route_404](screenshots/14_route_404.png)

---

### C. Pengujian CRUD Barang, Validasi Server-Side, dan Karakter Khusus

**15. Hasil Tambah Data Barang Berhasil**  
![15_crud_tambah_berhasil](screenshots/15_crud_tambah_berhasil.png)

**16. Hasil Ubah Data Barang Berhasil**  
![16_crud_ubah_berhasil](screenshots/16_crud_ubah_berhasil.png)

**17. Hasil Hapus Data Barang Berhasil (Metode POST)**  
![17_crud_hapus_berhasil](screenshots/17_crud_hapus_berhasil.png)

**18. Validasi Server-Side Gagal (Pesan Error Tampil & Input Tidak Hilang)**  
![18_validasi_gagal](screenshots/18_validasi_gagal.png)

**19. Pengujian Input Tanda Kutip & Karakter Khusus (`Mouse 'Gaming' "Pro" & <USB>`)**  
![19_input_karakter_khusus](screenshots/19_input_karakter_khusus.png)

---

### D. Modul Pengayaan Kategori & Repository GitHub

**20. Halaman Repository GitHub `Lab10Web`**  
![20_github_repo](screenshots/20_github_repo.png)

**21. Route `/lab10_php_oop/kategori/index`**  
![21_kategori_index](screenshots/21_kategori_index.png)

**22. Route `/lab10_php_oop/kategori/tambah`**  
![22_kategori_tambah](screenshots/22_kategori_tambah.png)

**23. Route `/lab10_php_oop/kategori/ubah?id=1`**  
![23_kategori_ubah](screenshots/23_kategori_ubah.png)
