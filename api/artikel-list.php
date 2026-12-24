<?php
/**
 * Endpoint daftar artikel dengan pagination dan pencarian (JSON, publik)
 * Praktikum 13 - GET /api/artikel-list.php?q=kata&page=N
 */
require_once __DIR__ . "/../class/Database.php";

header("Content-Type: application/json; charset=utf-8");

$db = null;
try {
    $db = new Database();

    $keyword = trim($_GET["q"] ?? "");
    $page = filter_input(INPUT_GET, "page", FILTER_VALIDATE_INT);
    $perPage = 10;

    $page = ($page && $page > 0) ? $page : 1;
    $offset = ($page - 1) * $perPage;

    $total = $db->countArticles($keyword);
    $items = $db->searchArticles($keyword, $perPage, $offset);

    echo json_encode([
        "success" => true,
        "data" => $items,
        "pagination" => [
            "current_page" => $page,
            "per_page" => $perPage,
            "total" => $total,
            "total_pages" => (int) ceil($total / $perPage)
        ]
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    error_log("[API Artikel List Error] " . $e->getMessage());
    echo json_encode([
        "success" => false,
        "message" => "Terjadi kesalahan saat mengambil data."
    ]);
} finally {
    if ($db instanceof Database) {
        $db->close();
    }
}
