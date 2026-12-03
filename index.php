<?php
/**
 * Front Controller & Router Aplikasi Modular PHP OOP
 * Praktikum 10 - Pemrograman Web (IFE306)
 */
ob_start();
session_start();

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";

/**
 * Escaping output HTML untuk mencegah XSS.
 */
function e($value)
{
    return htmlspecialchars((string) ($value ?? ""), ENT_QUOTES, "UTF-8");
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
    "barang/index"    => __DIR__ . "/module/barang/index.php",
    "barang/tambah"   => __DIR__ . "/module/barang/tambah.php",
    "barang/ubah"     => __DIR__ . "/module/barang/ubah.php",
    "barang/hapus"    => __DIR__ . "/module/barang/hapus.php",
    "kategori/index"  => __DIR__ . "/module/kategori/index.php",
    "kategori/tambah" => __DIR__ . "/module/kategori/tambah.php",
    "kategori/ubah"   => __DIR__ . "/module/kategori/ubah.php",
];

$routeKey = (count($segments) <= 2) ? ($module . "/" . $page) : "";

$pageTitleMap = [
    "barang/index"    => "Daftar Data Barang",
    "barang/tambah"   => "Tambah Data Barang",
    "barang/ubah"     => "Ubah Data Barang",
    "barang/hapus"    => "Hapus Data Barang",
    "kategori/index"  => "Daftar Kategori Barang",
    "kategori/tambah" => "Tambah Kategori Barang",
    "kategori/ubah"   => "Ubah Kategori Barang",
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
        <p>Alamat route <code>/lab10_php_oop/<?= e(trim($path, "/")) ?></code> tidak terdaftar di whitelist router.</p>
        <a href="/lab10_php_oop/barang/index" class="btn btn-primary">Kembali ke Daftar Barang</a>
    </div>
    <?php
}

include __DIR__ . "/template/footer.php";
ob_end_flush();
