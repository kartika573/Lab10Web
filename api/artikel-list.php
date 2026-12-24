<?php
/**
 * Endpoint daftar artikel dengan pagination dan pencarian (JSON, publik)
 * Praktikum 13 - GET /api/artikel-list.php?q=kata&page=N
 */
require_once __DIR__ . "/../class/Database.php";

header("Content-Type: application/json; charset=utf-8");
header("Cache-Control: no-store");

const ARTIKEL_PER_PAGE = 10;
const KEYWORD_MAX = 200;

function sendListError($statusCode, $message)
{
    http_response_code($statusCode);
    echo json_encode(["success" => false, "message" => $message], JSON_UNESCAPED_UNICODE);
}

if (($_SERVER["REQUEST_METHOD"] ?? "GET") !== "GET") {
    header("Allow: GET");
    sendListError(405, "Method tidak diizinkan. Gunakan GET.");
    exit;
}

$rawKeyword = $_GET["q"] ?? "";
if (!is_string($rawKeyword)) {
    sendListError(400, "Kata kunci tidak valid.");
    exit;
}

$keyword = trim($rawKeyword);
if (mb_strlen($keyword, "UTF-8") > KEYWORD_MAX) {
    sendListError(400, "Kata kunci maksimal " . KEYWORD_MAX . " karakter.");
    exit;
}

// Nilai page yang bukan bilangan bulat positif dianggap halaman 1.
$page = filter_input(INPUT_GET, "page", FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]) ?: 1;

$db = null;
try {
    $db = new Database();

    $total = $db->countArticles($keyword);
    $totalPages = (int) ceil($total / ARTIKEL_PER_PAGE);

    // Halaman di luar rentang diarahkan ke halaman terakhir yang tersedia.
    $page = min($page, max(1, $totalPages));
    $offset = ($page - 1) * ARTIKEL_PER_PAGE;

    $items = $db->searchArticles($keyword, ARTIKEL_PER_PAGE, $offset);

    echo json_encode([
        "success" => true,
        "data" => $items,
        "pagination" => [
            "current_page" => $page,
            "per_page" => ARTIKEL_PER_PAGE,
            "total" => $total,
            "total_pages" => $totalPages
        ]
    ], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
} catch (Throwable $e) {
    error_log("[API Artikel List Error] " . $e->getMessage());
    sendListError(500, "Terjadi kesalahan saat mengambil data.");
} finally {
    if ($db instanceof Database) {
        $db->close();
    }
}
