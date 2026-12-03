<?php
/**
 * Modul Kategori (Pengayaan D): Tambah Kategori Barang
 */
$db = new Database();
$errors = [];
$namaKategori = "";
$keterangan   = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!verifyCsrfToken($_POST["csrf_token"] ?? "")) {
        $errors[] = "Token keamanan CSRF tidak valid.";
    }

    $namaKategori = trim($_POST["nama_kategori"] ?? "");
    $keterangan   = trim($_POST["keterangan"] ?? "");

    if ($namaKategori === "") {
        $errors[] = "Nama kategori wajib diisi.";
    } elseif (mb_strlen($namaKategori) > 50) {
        $errors[] = "Nama kategori maksimal 50 karakter.";
    }

    if (empty($errors)) {
        try {
            $db->insertKategori($namaKategori, $keterangan);
            $db->close();
            setFlash("success", "Kategori '" . $namaKategori . "' berhasil ditambahkan.");
            header("Location: /lab10_php_oop/kategori/index");
            exit;
        } catch (mysqli_sql_exception $e) {
            if ((int) $e->getCode() === 1062) {
                $errors[] = "Nama kategori '" . $namaKategori . "' sudah ada.";
            } else {
                error_log("[Insert Kategori Error] " . $e->getMessage());
                $errors[] = "Terjadi kesalahan saat menyimpan kategori.";
            }
        }
    }
}

$form = new Form("/lab10_php_oop/kategori/tambah", "Simpan Kategori");
$form->addHidden("csrf_token", getCsrfToken());
$form->addField("nama_kategori", "Nama Kategori", "text", [], $namaKategori, true, ["placeholder" => "Contoh: Perangkat Jaringan"]);
$form->addField("keterangan", "Keterangan", "textarea", [], $keterangan, false, ["placeholder" => "Deskripsi singkat kategori"]);
?>

<div class="page-header">
    <div>
        <h2>Tambah Kategori Barang</h2>
        <p class="page-meta">Tambahkan kategori baru untuk pengelompokan data barang.</p>
    </div>
    <a href="/lab10_php_oop/kategori/index" class="btn btn-secondary">&larr; Kembali ke Daftar</a>
</div>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <strong>Validasi Gagal:</strong>
        <ul>
            <?php foreach ($errors as $err): ?>
                <li><?= e($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<?php $form->displayForm(); ?>
<?php $db->close(); ?>
