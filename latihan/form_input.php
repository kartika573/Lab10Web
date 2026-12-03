<?php
/**
 * Latihan 2: Penggunaan Class Form Dinamis (Semua Tipe Field)
 * Mahasiswa: Kartika Juliana Sasongko (312310267) - TI.25.1D
 */
require_once __DIR__ . '/../class/Form.php';

$form = new Form("terima.php", "Simpan Data");
$form->addField("nama", "Nama Lengkap", "text", [], "", true, ["placeholder" => "Masukkan nama lengkap"]);
$form->addField("email", "Email", "text", [], "", true, ["placeholder" => "contoh@pelitabangsa.ac.id"]);
$form->addField("pass", "Password", "password", [], "", true, ["placeholder" => "Minimal 6 karakter"]);
$form->addField("tanggal_lahir", "Tanggal Lahir", "date", [], "2005-07-15", true);
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", [
    "L" => "Laki-laki",
    "P" => "Perempuan"
], "P", true);
$form->addField("agama", "Agama", "select", [
    "Islam"   => "Islam",
    "Kristen" => "Kristen",
    "Katolik" => "Katolik",
    "Hindu"   => "Hindu",
    "Budha"   => "Budha"
], "Islam", true);
$form->addField("hobi", "Hobi", "checkbox", [
    "Membaca"   => "Membaca",
    "Coding"    => "Coding",
    "Traveling" => "Traveling",
    "Desain"    => "Desain"
], ["Membaca", "Coding"]);
$form->addField("alamat", "Alamat Lengkap", "textarea", [], "Cikarang Selatan, Bekasi", true);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Latihan 2: Form Mahasiswa (Class Form)</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #f8fafc; color: #1e293b; margin: 30px; line-height: 1.6; }
        .card { max-width: 760px; margin: 0 auto; background: #fff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 24px 28px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
        h2 { color: #1e3a8a; margin-top: 0; border-bottom: 2px solid #e2e8f0; padding-bottom: 10px; }
        .form-table { width: 100%; border-collapse: collapse; }
        .form-table td { padding: 10px 8px; vertical-align: top; border-bottom: 1px solid #f1f5f9; }
        .form-label-cell { width: 190px; font-weight: 600; color: #334155; }
        .required-mark { color: #dc2626; }
        input[type="text"], input[type="password"], input[type="date"], select, textarea {
            width: 100%; max-width: 440px; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-family: inherit; font-size: 14px; box-sizing: border-box;
        }
        .option-group { display: flex; flex-wrap: wrap; gap: 14px; padding-top: 4px; }
        .option-item { font-weight: normal; cursor: pointer; }
        .form-submit-cell { padding-top: 16px; border-bottom: none !important; }
        .btn-primary { background: #2563eb; color: #fff; border: none; padding: 10px 20px; border-radius: 6px; font-size: 14px; font-weight: 600; cursor: pointer; }
        .btn-primary:hover { background: #1d4ed8; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Form Input Mahasiswa (Class Form OOP)</h2>
        <?php $form->displayForm(); ?>
    </div>
</body>
</html>
