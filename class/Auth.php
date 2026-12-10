<?php
/**
 * Class Auth
 * Memusatkan pemeriksaan status autentikasi (session) dan otorisasi role.
 * Class ini mengasumsikan session_start() sudah dipanggil oleh front controller.
 */
class Auth
{
    /**
     * Memeriksa apakah pengguna sudah login.
     */
    public static function check()
    {
        return isset($_SESSION["user"]);
    }

    /**
     * Mengembalikan data pengguna aktif dari session atau null jika belum login.
     */
    public static function user()
    {
        return $_SESSION["user"] ?? null;
    }

    /**
     * Mewajibkan pengguna login sebelum mengakses halaman/route terproteksi.
     */
    public static function requireLogin()
    {
        if (!self::check()) {
            $baseUrl = defined("BASE_URL") ? BASE_URL : "/lab10_php_oop";
            header("Location: " . $baseUrl . "/auth/login");
            exit;
        }
    }

    /**
     * Mewajibkan pengguna memiliki role tertentu; menolak dengan HTTP 403 jika berbeda.
     */
    public static function requireRole($role)
    {
        self::requireLogin();
        if (($_SESSION["user"]["role"] ?? "") !== $role) {
            http_response_code(403);
            exit("403 - Anda tidak memiliki hak akses.");
        }
    }
}
