<?php
/**
 * Bagian 6 & Latihan 3: Integrasi Class Form dan Class Database (Tabel users)
 * Mendukung tambah data (insert), tampil daftar, dan hapus data via POST.
 */
require_once __DIR__ . '/../class/Form.php';
require_once __DIR__ . '/../class/Database.php';

function e($val)
{
    return htmlspecialchars((string) $val, ENT_QUOTES, "UTF-8");
}

$pesan = "";
$tipePesan = "";
$namaInput = "";
$emailInput = "";
$users = [];

try {
    $db = new Database();

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $aksi = $_POST["aksi"] ?? "tambah";

        if ($aksi === "hapus") {
            $id = $_POST["id"] ?? "";
            if (!ctype_digit((string) $id) || (int) $id <= 0) {
                $pesan = "ID pengguna tidak valid.";
                $tipePesan = "error";
            } else {
                $deleted = $db->deleteUser((int) $id);
                if ($deleted) {
                    $pesan = "Data pengguna berhasil dihapus.";
                    $tipePesan = "sukses";
                } else {
                    $pesan = "Data pengguna gagal dihapus atau tidak ditemukan.";
                    $tipePesan = "error";
                }
            }
        } else {
            $namaInput  = trim($_POST["nama"] ?? "");
            $emailInput = trim($_POST["email"] ?? "");

            if ($namaInput === "" || !filter_var($emailInput, FILTER_VALIDATE_EMAIL)) {
                $pesan = "Nama wajib diisi dan email harus valid.";
                $tipePesan = "error";
            } else {
                try {
                    if ($db->insertUser($namaInput, $emailInput)) {
                        $pesan = "Data berhasil disimpan.";
                        $tipePesan = "sukses";
                        $namaInput = "";
                        $emailInput = "";
                    } else {
                        $pesan = "Data gagal disimpan.";
                        $tipePesan = "error";
                    }
                } catch (mysqli_sql_exception $e) {
                    if ((int) $e->getCode() === 1062) {
                        $pesan = "Email sudah terdaftar. Gunakan email lain.";
                    } else {
                        error_log("[Latihan User Insert] " . $e->getMessage());
                        $pesan = "Terjadi kesalahan saat menyimpan data.";
                    }
                    $tipePesan = "error";
                }
            }
        }
    }

    $users = $db->getAllUsers();
    $db->close();
} catch (Throwable $e) {
    error_log("[Latihan User Error] " . $e->getMessage());
    $pesan = "Terjadi kesalahan koneksi database.";
    $tipePesan = "error";
}

$form = new Form("", "Simpan Pengguna");
$form->addHidden("aksi", "tambah");
$form->addField("nama", "Nama Lengkap", "text", [], $namaInput, true, ["placeholder" => "Masukkan nama lengkap"]);
$form->addField("email", "Email", "text", [], $emailInput, true, ["placeholder" => "contoh@email.com"]);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Integrasi Form &amp; Database (Users)</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #f8fafc; color: #1e293b; margin: 30px; line-height: 1.6; }
        .card { max-width: 820px; margin: 0 auto; background: #fff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 24px 28px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
        h2 { color: #1e3a8a; margin-top: 0; border-bottom: 2px solid #e2e8f0; padding-bottom: 10px; }
        .alert { padding: 12px 16px; border-radius: 6px; margin-bottom: 16px; font-weight: 500; }
        .alert-sukses { background: #dcfce7; color: #166534; border-left: 4px solid #22c55e; }
        .alert-error { background: #fee2e2; color: #991b1b; border-left: 4px solid #ef4444; }
        .form-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .form-table td { padding: 8px 6px; }
        .form-label-cell { width: 160px; font-weight: 600; }
        .required-mark { color: #dc2626; }
        input[type="text"] { width: 100%; max-width: 380px; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; }
        .btn { padding: 7px 14px; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 13px; }
        .btn-primary { background: #2563eb; color: #fff; }
        .btn-danger { background: #ef4444; color: #fff; padding: 5px 10px; }
        table.data { width: 100%; border-collapse: collapse; margin-top: 12px; }
        table.data th, table.data td { border: 1px solid #e2e8f0; padding: 10px 12px; text-align: left; }
        table.data th { background: #f1f5f9; color: #334155; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Form Input User (Integrasi Form + Database OOP)</h2>

        <?php if ($pesan !== ""): ?>
            <div class="alert <?= $tipePesan === "sukses" ? "alert-sukses" : "alert-error" ?>">
                <?= e($pesan) ?>
            </div>
        <?php endif; ?>

        <?php $form->displayForm(); ?>

        <h3>Daftar Pengguna Terdaftar</h3>
        <table class="data">
            <thead>
                <tr>
                    <th style="width: 60px;">ID</th>
                    <th>Nama Lengkap</th>
                    <th>Email</th>
                    <th style="width: 100px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($users)): ?>
                    <?php foreach ($users as $u): ?>
                        <tr>
                            <td><?= (int) $u["id"] ?></td>
                            <td><?= e($u["nama"]) ?></td>
                            <td><?= e($u["email"]) ?></td>
                            <td>
                                <form method="POST" style="margin:0;" onsubmit="return confirm('Yakin ingin menghapus pengguna ini?');">
                                    <input type="hidden" name="aksi" value="hapus">
                                    <input type="hidden" name="id" value="<?= (int) $u["id"] ?>">
                                    <button type="submit" class="btn btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" style="text-align: center; color: #64748b;">Belum ada data pengguna.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
