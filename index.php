<?php
/**
 * Front Controller & Router Aplikasi Modular PHP OOP
 * Praktikum 10 & 11 - Pemrograman Web (IFE306)
 */
session_start();
ob_start();

if (file_exists(__DIR__ . "/config.php")) {
    require_once __DIR__ . "/config.php";
}
if (!defined("BASE_URL")) {
    define("BASE_URL", "/lab10_php_oop");
}

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";

/**
 * Escaping output HTML untuk mencegah XSS.
 */
function e($value)
{
    return htmlspecialchars((string) ($value ?? ""), ENT_QUOTES, "UTF-8");
}

/**
 * Membuat alamat aset dengan versi dari waktu perubahan file.
 * Cache browser aman dipakai lama karena alamat ikut berubah saat file diubah.
 */
function assetUrl($path)
{
    $file = __DIR__ . "/assets/" . $path;
    $version = is_file($file) ? filemtime($file) : 0;
    return BASE_URL . "/assets/" . $path . "?v=" . $version;
}

/**
 * Format angka ke mata uang Rupiah.
 */
function formatRupiah($angka)
{
    return "Rp " . number_format((float) ($angka ?? 0), 0, ",", ".");
}

/**
 * Menyimpan pesan flash ke session.
 */
function setFlash($tipe, $pesan)
{
    $_SESSION["flash"] = [
        "tipe"  => $tipe,
        "pesan" => $pesan
    ];
}

/**
 * Mengambil dan menghapus pesan flash dari session.
 */
function getFlash()
{
    if (isset($_SESSION["flash"])) {
        $flash = $_SESSION["flash"];
        unset($_SESSION["flash"]);
        return $flash;
    }
    return null;
}

/**
 * Menghasilkan token CSRF per sesi.
 */
function getCsrfToken()
{
    if (empty($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf_token"];
}

/**
 * Memvalidasi token CSRF pada request POST.
 */
function verifyCsrfToken($token)
{
    if (empty($_SESSION["csrf_token"]) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION["csrf_token"], (string) $token);
}

// Parsing PATH_INFO untuk menentukan modul dan halaman
$path = $_SERVER["PATH_INFO"] ?? "/barang/index";
$segments = array_values(array_filter(explode("/", trim($path, "/")), static function ($seg) {
    return $seg !== "";
}));

$module = $segments[0] ?? "barang";
$page   = $segments[1] ?? "index";

// Whitelist route yang diizinkan (tidak membentuk path file langsung dari URL)
$routes = [
    "artikel/index"   => __DIR__ . "/module/artikel/index.php",
    "barang/index"    => __DIR__ . "/module/barang/index.php",
    "barang/tambah"   => __DIR__ . "/module/barang/tambah.php",
    "barang/ubah"     => __DIR__ . "/module/barang/ubah.php",
    "barang/hapus"    => __DIR__ . "/module/barang/hapus.php",
    "kategori/index"  => __DIR__ . "/module/kategori/index.php",
    "kategori/tambah" => __DIR__ . "/module/kategori/tambah.php",
    "kategori/ubah"   => __DIR__ . "/module/kategori/ubah.php",
    "auth/register"   => __DIR__ . "/module/auth/register.php",
    "auth/login"      => __DIR__ . "/module/auth/login.php",
    "auth/logout"     => __DIR__ . "/module/auth/logout.php",
    "dashboard/index" => __DIR__ . "/module/dashboard/index.php",
    "profil/index"    => __DIR__ . "/module/profil/index.php",
    "admin/kelola"    => __DIR__ . "/module/admin/kelola.php",
    "artikel/api-demo" => __DIR__ . "/module/artikel/api-demo.php",
];

// Daftar route terproteksi yang wajib login
$protectedRoutes = [
    "dashboard/index",
    "profil/index",
    "barang/tambah",
    "barang/ubah",
    "barang/hapus",
    "kategori/tambah",
    "kategori/ubah",
    "admin/kelola",
];

$routeKey = (count($segments) <= 2) ? ($module . "/" . $page) : "";

if (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}
if ($routeKey === "admin/kelola") {
    Auth::requireRole("admin");
}

$pageTitleMap = [
    "artikel/index"   => "Daftar Artikel",
    "barang/index"    => "Daftar Data Barang",
    "barang/tambah"   => "Tambah Data Barang",
    "barang/ubah"     => "Ubah Data Barang",
    "barang/hapus"    => "Hapus Data Barang",
    "kategori/index"  => "Daftar Kategori Barang",
    "kategori/tambah" => "Tambah Kategori Barang",
    "kategori/ubah"   => "Ubah Kategori Barang",
    "auth/register"   => "Registrasi Pengguna",
    "auth/login"      => "Login Pengguna",
    "auth/logout"     => "Logout",
    "dashboard/index" => "Dashboard Pengguna",
    "profil/index"    => "Profil Pengguna",
    "admin/kelola"    => "Kelola Pengguna (Admin)",
    "artikel/api-demo" => "Daftar Artikel dari API",
];
$pageTitle = $pageTitleMap[$routeKey] ?? "404 - Halaman Tidak Ditemukan";

include __DIR__ . "/template/header.php";

if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    ?>
    <div class="error-box">
        <div class="error-code">404</div>
        <h2>404 - Modul atau halaman tidak ditemukan</h2>
        <p>Alamat route <code><?= e(BASE_URL . "/" . trim($path, "/")) ?></code> tidak terdaftar di whitelist router.</p>
        <a href="<?= e(BASE_URL) ?>/barang/index" class="btn btn-primary">Kembali ke Daftar Barang</a>
    </div>
    <?php
}

include __DIR__ . "/template/footer.php";
ob_end_flush();
