<?php
/**
 * Endpoint REST API Artikel (JSON Murni)
 * Praktikum 12 - Integrasi API dan Web Dinamis
 *
 * Mendukung:
 * - GET    /api/artikel.php          : Mengambil daftar artikel (publik)
 * - GET    /api/artikel.php?id=N     : Mengambil satu artikel berdasarkan ID (publik)
 * - POST   /api/artikel.php          : Menambahkan artikel baru (wajib login + CSRF)
 * - PUT    /api/artikel.php?id=N     : Mengganti seluruh data artikel (wajib login + CSRF)
 * - PATCH  /api/artikel.php?id=N     : Memperbarui sebagian data artikel (wajib login + CSRF)
 * - DELETE /api/artikel.php?id=N     : Menghapus artikel (wajib login + CSRF + role admin)
 */

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

header("Content-Type: application/json; charset=utf-8");

require_once __DIR__ . "/../config.php";
require_once __DIR__ . "/../class/Database.php";
require_once __DIR__ . "/../class/Auth.php";

const ARTIKEL_JUDUL_MAX = 200;
const ARTIKEL_ISI_MAX   = 5000;

/**
 * Mengirim respons JSON terstandar lalu menghentikan eksekusi skrip.
 */
function sendJsonResponse($statusCode, $success, $message, $data = null)
{
    http_response_code($statusCode);
    echo json_encode([
        "success" => (bool) $success,
        "message" => $message,
        "data"    => $data
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

/**
 * Memastikan request berasal dari sesi pengguna yang sudah login.
 */
function requireAuthenticatedUser()
{
    if (!Auth::check()) {
        sendJsonResponse(401, false, "Silakan login terlebih dahulu.");
    }
    return Auth::user();
}

/**
 * Memvalidasi header X-CSRF-Token terhadap token CSRF pada session aktif.
 */
function requireValidCsrfToken()
{
    $headerToken  = $_SERVER["HTTP_X_CSRF_TOKEN"] ?? "";
    $sessionToken = $_SESSION["csrf_token"] ?? "";

    if ($sessionToken === "" || $headerToken === "" || !hash_equals($sessionToken, (string) $headerToken)) {
        sendJsonResponse(403, false, "Token CSRF tidak valid atau tidak ditemukan.");
    }
}

/**
 * Membaca dan mengurai body request JSON dari php://input.
 */
function parseJsonBody()
{
    $rawBody = file_get_contents("php://input");
    $decoded = json_decode($rawBody, true);
    if (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded)) {
        sendJsonResponse(400, false, "Format body JSON tidak valid.");
    }
    return $decoded;
}

/**
 * Menghitung panjang string UTF-8 secara aman.
 */
function utf8Length($text)
{
    return function_exists("mb_strlen") ? mb_strlen($text, "UTF-8") : strlen($text);
}

/**
 * Memvalidasi judul dan isi artikel (wajib terisi dan sesuai batas panjang).
 */
function validateArticlePayload($judul, $isi)
{
    if ($judul === "" || $isi === "") {
        return "Judul dan isi artikel wajib diisi.";
    }
    if (utf8Length($judul) > ARTIKEL_JUDUL_MAX) {
        return "Judul artikel maksimal " . ARTIKEL_JUDUL_MAX . " karakter.";
    }
    if (utf8Length($isi) > ARTIKEL_ISI_MAX) {
        return "Isi artikel maksimal " . ARTIKEL_ISI_MAX . " karakter.";
    }
    return null;
}

/**
 * Memvalidasi parameter query string ?id=N sebagai bilangan bulat positif.
 */
function parseValidatedId()
{
    $id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
    if (!$id || $id < 1) {
        sendJsonResponse(400, false, "Parameter ID artikel tidak valid.");
    }
    return (int) $id;
}

$method = strtoupper($_SERVER["REQUEST_METHOD"] ?? "GET");
$allowedMethods = ["GET", "POST", "PUT", "PATCH", "DELETE"];

if (!in_array($method, $allowedMethods, true)) {
    header("Allow: " . implode(", ", $allowedMethods));
    sendJsonResponse(405, false, "Method " . $method . " tidak diizinkan.");
}

$db = null;
try {
    if ($method === "GET") {
        $db = new Database();
        if (isset($_GET["id"])) {
            $id = parseValidatedId();
            $artikel = $db->getArticleById($id);
            if (!$artikel) {
                sendJsonResponse(404, false, "Artikel tidak ditemukan.");
            }
            sendJsonResponse(200, true, "Detail artikel berhasil diambil.", $artikel);
        }

        $articles = $db->getAllArticles();
        $message = count($articles) === 0
            ? "Belum ada artikel."
            : "Daftar artikel berhasil diambil.";
        sendJsonResponse(200, true, $message, $articles);
    }

    if ($method === "POST") {
        requireAuthenticatedUser();
        requireValidCsrfToken();

        $input = parseJsonBody();
        $judul = trim((string) ($input["judul"] ?? ""));
        $isi   = trim((string) ($input["isi"] ?? ""));

        $validationError = validateArticlePayload($judul, $isi);
        if ($validationError !== null) {
            sendJsonResponse(400, false, $validationError);
        }

        $db = new Database();
        $newId = $db->createArticle($judul, $isi);
        if ($newId <= 0) {
            sendJsonResponse(500, false, "Gagal menyimpan artikel.");
        }

        sendJsonResponse(201, true, "Artikel berhasil ditambahkan.", [
            "id"    => $newId,
            "judul" => $judul,
            "isi"   => $isi
        ]);
    }

    if ($method === "PUT" || $method === "PATCH") {
        requireAuthenticatedUser();
        requireValidCsrfToken();

        $id = parseValidatedId();
        $input = parseJsonBody();

        $db = new Database();
        $existing = $db->getArticleById($id);
        if (!$existing) {
            sendJsonResponse(404, false, "Artikel tidak ditemukan.");
        }

        if ($method === "PUT") {
            $judul = trim((string) ($input["judul"] ?? ""));
            $isi   = trim((string) ($input["isi"] ?? ""));
        } else {
            $hasJudul = array_key_exists("judul", $input);
            $hasIsi   = array_key_exists("isi", $input);
            if (!$hasJudul && !$hasIsi) {
                sendJsonResponse(400, false, "Minimal satu field (judul atau isi) harus dikirim.");
            }
            $judul = $hasJudul ? trim((string) $input["judul"]) : $existing["judul"];
            $isi   = $hasIsi ? trim((string) $input["isi"]) : $existing["isi"];
        }

        $validationError = validateArticlePayload($judul, $isi);
        if ($validationError !== null) {
            sendJsonResponse(400, false, $validationError);
        }

        $updated = $db->updateArticle($id, $judul, $isi);
        if (!$updated) {
            sendJsonResponse(500, false, "Gagal memperbarui artikel.");
        }

        sendJsonResponse(200, true, "Artikel berhasil diperbarui.", [
            "id"    => $id,
            "judul" => $judul,
            "isi"   => $isi
        ]);
    }

    if ($method === "DELETE") {
        $user = requireAuthenticatedUser();
        requireValidCsrfToken();

        // Otorisasi: hanya role admin yang diizinkan menghapus artikel melalui API.
        if (($user["role"] ?? "") !== "admin") {
            sendJsonResponse(403, false, "Akses ditolak. Hanya admin yang diizinkan menghapus artikel.");
        }

        $id = parseValidatedId();

        $db = new Database();
        $existing = $db->getArticleById($id);
        if (!$existing) {
            sendJsonResponse(404, false, "Artikel tidak ditemukan.");
        }

        $deleted = $db->deleteArticle($id);
        if (!$deleted) {
            sendJsonResponse(404, false, "Artikel tidak ditemukan.");
        }

        sendJsonResponse(200, true, "Artikel berhasil dihapus.", [
            "id" => $id
        ]);
    }
} catch (Throwable $e) {
    error_log("[API Artikel Error] " . $e->getMessage());
    sendJsonResponse(500, false, "Terjadi kesalahan pada server");
} finally {
    if ($db instanceof Database) {
        $db->close();
    }
}
