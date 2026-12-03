<?php
/**
 * Latihan 3: Pengujian Koneksi Class Database
 * Mahasiswa: Kartika Juliana Sasongko (312310267) - TI.25.1D
 */
require_once __DIR__ . '/../class/Database.php';

$statusOk = false;
$pesan = "";

try {
    $db = new Database();
    $statusOk = true;
    $pesan = "Koneksi database berhasil.";
    $db->close();
} catch (RuntimeException $e) {
    $pesan = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Latihan 3: Uji Koneksi Database</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #f8fafc; color: #1e293b; margin: 30px; line-height: 1.6; }
        .card { max-width: 680px; margin: 0 auto; background: #fff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 24px 28px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
        h2 { color: #1e3a8a; margin-top: 0; border-bottom: 2px solid #e2e8f0; padding-bottom: 10px; }
        .alert { padding: 14px 16px; border-radius: 6px; font-weight: 600; }
        .ok { background: #dcfce7; color: #166534; border-left: 4px solid #22c55e; }
        .err { background: #fee2e2; color: #991b1b; border-left: 4px solid #ef4444; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Latihan 3 — Uji Koneksi Class Database</h2>
        <div class="alert <?= $statusOk ? 'ok' : 'err' ?>">
            <?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?>
        </div>
        <p style="margin-top: 14px; font-size: 14px; color: #475569;">
            Database aktif: <code>lab10_oop</code> (driver MySQLi dengan charset <code>utf8mb4</code>).
        </p>
    </div>
</body>
</html>
