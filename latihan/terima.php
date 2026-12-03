<?php
/**
 * Latihan 2: Halaman Penerima POST Form Mahasiswa
 * Menampilkan kembali data dengan htmlspecialchars termasuk checkbox multi nilai.
 */
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

$isPost = ($_SERVER["REQUEST_METHOD"] === "POST");
$nama         = trim($_POST["nama"] ?? "");
$email        = trim($_POST["email"] ?? "");
$pass         = $_POST["pass"] ?? "";
$tanggalLahir = trim($_POST["tanggal_lahir"] ?? "");
$jenisKelamin = trim($_POST["jenis_kelamin"] ?? "");
$agama        = trim($_POST["agama"] ?? "");
$hobiList     = $_POST["hobi"] ?? [];
if (!is_array($hobiList)) {
    $hobiList = [$hobiList];
}
$alamat       = trim($_POST["alamat"] ?? "");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hasil Kiriman Form Mahasiswa</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #f8fafc; color: #1e293b; margin: 30px; line-height: 1.6; }
        .card { max-width: 760px; margin: 0 auto; background: #fff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 24px 28px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
        h2 { color: #1e3a8a; margin-top: 0; border-bottom: 2px solid #e2e8f0; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #e2e8f0; padding: 10px 12px; text-align: left; }
        th { background: #f1f5f9; width: 200px; color: #334155; }
        .badge { display: inline-block; background: #dbeafe; color: #1e40af; padding: 2px 10px; border-radius: 999px; font-size: 13px; margin-right: 6px; margin-bottom: 4px; }
        .btn { display: inline-block; margin-top: 18px; background: #2563eb; color: #fff; text-decoration: none; padding: 8px 16px; border-radius: 6px; font-size: 14px; font-weight: 600; }
        .alert { background: #fee2e2; color: #991b1b; padding: 12px 16px; border-radius: 6px; border-left: 4px solid #ef4444; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Data Hasil Pengiriman Form (POST)</h2>
        <?php if (!$isPost): ?>
            <div class="alert">Halaman ini harus diakses melalui pengiriman form (metode POST).</div>
        <?php else: ?>
            <table>
                <tr>
                    <th>Nama Lengkap</th>
                    <td><?= e($nama) ?></td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td><?= e($email) ?></td>
                </tr>
                <tr>
                    <th>Password</th>
                    <td><?= $pass !== "" ? e(str_repeat("*", strlen($pass))) . " (" . strlen($pass) . " karakter, disamarkan)" : "-" ?></td>
                </tr>
                <tr>
                    <th>Tanggal Lahir</th>
                    <td><?= e($tanggalLahir) ?></td>
                </tr>
                <tr>
                    <th>Jenis Kelamin</th>
                    <td><?= $jenisKelamin === "L" ? "Laki-laki (L)" : ($jenisKelamin === "P" ? "Perempuan (P)" : e($jenisKelamin)) ?></td>
                </tr>
                <tr>
                    <th>Agama</th>
                    <td><?= e($agama) ?></td>
                </tr>
                <tr>
                    <th>Hobi (Multi Nilai)</th>
                    <td>
                        <?php if (!empty($hobiList)): ?>
                            <?php foreach ($hobiList as $hobi): ?>
                                <span class="badge"><?= e($hobi) ?></span>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <span>Tidak ada hobi dipilih</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <tr>
                    <th>Alamat Lengkap</th>
                    <td><?= nl2br(e($alamat)) ?></td>
                </tr>
            </table>
        <?php endif; ?>
        <a href="form_input.php" class="btn">&larr; Kembali ke Form Input</a>
    </div>
</body>
</html>
