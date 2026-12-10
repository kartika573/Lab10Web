<?php
/**
 * Modul Autentikasi: Logout Pengguna
 * Menghapus data session, cookie session, dan menghancurkan sesi aktif.
 * Catatan produksi: operasi logout sebaiknya menggunakan POST + token CSRF.
 */
$baseUrl = defined("BASE_URL") ? BASE_URL : "/lab10_php_oop";

$_SESSION = [];
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        "",
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}
session_destroy();

header("Location: " . $baseUrl . "/auth/login");
exit;
