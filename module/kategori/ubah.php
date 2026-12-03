<?php
/**
 * Modul Kategori (Pengayaan D): Ubah Kategori Barang
 */
$id = $_GET["id"] ?? "";
if ($id === "" || !ctype_digit((string) $id) || (int) $id <= 0) {
    setFlash("danger", "Parameter ID kategori tidak valid.");
    header("Location: /lab10_php_oop/kategori/index");
    exit;
}

$db = new Database();
$kategoriData = $db->getKategoriById((int) $id);
if (!$kategoriData) {
    $db->close();
    setFlash("danger", "Data kategori tidak ditemukan.");
    header("Location: /lab10_php_oop/kategori/index");
    exit;
}

$errors       = [];
$namaKategori = $kategoriData["nama_kategori"];
$keterangan   = $kategoriData["keterangan"] ?? "";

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
            $db->updateKategori((int) $id, $namaKategori, $keterangan);
            $db->close();
            setFlash("success", "Kategori '" . $namaKategori . "' berhasil diperbarui.");
            header("Location: /lab10_php_oop/kategori/index");
            exit;
        } catch (mysqli_sql_exception $e) {
            if ((int) $e->getCode() === 1062) {
                $errors[] = "Nama kategori '" . $namaKategori . "' sudah digunakan.";
            } else {
                error_log("[Update Kategori Error] " . $e->getMessage());
                $errors[] = "Terjadi kesalahan saat memperbarui kategori.";
            }
        }
    }
}

$form = new Form("/lab10_php_oop/kategori/ubah?id=" . (int) $id, "Simpan Perubahan");
$form->addHidden("csrf_token", getCsrfToken());
$form->addField("nama_kategori", "Nama Kategori", "text", [], $namaKategori, true);
$form->addField("keterangan", "Keterangan", "textarea", [], $keterangan, false);
?>

<div class="page-header">
    <div>
        <h2>Ubah Kategori (ID: <?= (int) $kategoriData["id_kategori"] ?>)</h2>
        <p class="page-meta">Perbarui nama atau keterangan kategori.</p>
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
