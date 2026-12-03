<?php
/**
 * Modul Barang: Hapus Data Barang (POST Only)
 */
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    setFlash("danger", "Metode tidak diizinkan. Penghapusan data wajib menggunakan POST.");
    header("Location: /lab10_php_oop/barang/index");
    exit;
}

if (!verifyCsrfToken($_POST["csrf_token"] ?? "")) {
    setFlash("danger", "Token keamanan CSRF tidak valid.");
    header("Location: /lab10_php_oop/barang/index");
    exit;
}

$id = $_POST["id"] ?? "";
if ($id === "" || !ctype_digit((string) $id) || (int) $id <= 0) {
    setFlash("danger", "ID barang tidak valid.");
    header("Location: /lab10_php_oop/barang/index");
    exit;
}

$db = new Database();
try {
    $item = $db->getBarangById((int) $id);
    if ($item) {
        $deleted = $db->deleteBarang((int) $id);
        if ($deleted) {
            if (!empty($item["gambar"]) && !str_starts_with($item["gambar"], "hp_") && file_exists(__DIR__ . "/../../gambar/" . $item["gambar"])) {
                @unlink(__DIR__ . "/../../gambar/" . $item["gambar"]);
            }
            setFlash("success", "Data barang '" . $item["nama"] . "' berhasil dihapus.");
        } else {
            setFlash("danger", "Data barang gagal dihapus.");
        }
    } else {
        setFlash("danger", "Data barang tidak ditemukan di database.");
    }
} catch (Throwable $e) {
    error_log("[Delete Barang Error] " . $e->getMessage());
    setFlash("danger", "Terjadi kesalahan saat menghapus data barang.");
}
$db->close();

header("Location: /lab10_php_oop/barang/index");
exit;
