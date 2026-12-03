<?php
/**
 * Modul Barang: Ubah Data Barang
 */
$id = $_GET["id"] ?? "";
if ($id === "" || !ctype_digit((string) $id) || (int) $id <= 0) {
    setFlash("danger", "Parameter ID barang tidak valid.");
    header("Location: /lab10_php_oop/barang/index");
    exit;
}

$db = new Database();
$barang = $db->getBarangById((int) $id);
if (!$barang) {
    $db->close();
    setFlash("danger", "Data barang yang akan diubah tidak ditemukan.");
    header("Location: /lab10_php_oop/barang/index");
    exit;
}

$kategoriRows = $db->getAllKategori();
$kategoriOptions = [];
foreach ($kategoriRows as $k) {
    $kategoriOptions[$k["nama_kategori"]] = $k["nama_kategori"];
}
if (!array_key_exists($barang["kategori"], $kategoriOptions)) {
    $kategoriOptions[$barang["kategori"]] = $barang["kategori"];
}

$errors     = [];
$nama       = $barang["nama"];
$kategori   = $barang["kategori"];
$harga_beli = $barang["harga_beli"];
$harga_jual = $barang["harga_jual"];
$stok       = (string) $barang["stok"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!verifyCsrfToken($_POST["csrf_token"] ?? "")) {
        $errors[] = "Token keamanan CSRF tidak valid.";
    }

    $nama       = trim($_POST["nama"] ?? "");
    $kategori   = trim($_POST["kategori"] ?? "");
    $harga_beli = trim($_POST["harga_beli"] ?? "");
    $harga_jual = trim($_POST["harga_jual"] ?? "");
    $stok       = trim($_POST["stok"] ?? "");

    if ($nama === "") {
        $errors[] = "Nama barang wajib diisi (tidak boleh kosong atau spasi saja).";
    }
    if ($kategori === "" || !array_key_exists($kategori, $kategoriOptions)) {
        $errors[] = "Kategori barang wajib dipilih.";
    }
    if ($harga_beli === "" || !is_numeric($harga_beli) || (float) $harga_beli < 0) {
        $errors[] = "Harga beli harus berupa angka yang valid (minimal 0).";
    }
    if ($harga_jual === "" || !is_numeric($harga_jual) || (float) $harga_jual < 0) {
        $errors[] = "Harga jual harus berupa angka yang valid (minimal 0).";
    }
    if ($stok === "" || !ctype_digit($stok) || (int) $stok < 0) {
        $errors[] = "Stok barang harus berupa bilangan bulat non-negatif.";
    }

    $namaFileGambar = $barang["gambar"];
    if (isset($_FILES["gambar"]) && $_FILES["gambar"]["error"] !== UPLOAD_ERR_NO_FILE) {
        $file = $_FILES["gambar"];
        if ($file["error"] !== UPLOAD_ERR_OK) {
            $errors[] = "Terjadi kesalahan saat mengunggah gambar baru.";
        } else {
            $allowedExt = ["jpg", "jpeg", "png", "webp"];
            $ext = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
            if (!in_array($ext, $allowedExt, true)) {
                $errors[] = "Format gambar harus JPG, JPEG, PNG, atau WEBP.";
            } else {
                $namaFileGambar = "barang_" . time() . "_" . bin2hex(random_bytes(4)) . "." . $ext;
                $targetPath = __DIR__ . "/../../gambar/" . $namaFileGambar;
                if (!move_uploaded_file($file["tmp_name"], $targetPath)) {
                    $errors[] = "Gagal menyimpan file gambar baru ke server.";
                    $namaFileGambar = $barang["gambar"];
                } else {
                    if (!empty($barang["gambar"]) && !str_starts_with($barang["gambar"], "hp_") && file_exists(__DIR__ . "/../../gambar/" . $barang["gambar"])) {
                        @unlink(__DIR__ . "/../../gambar/" . $barang["gambar"]);
                    }
                }
            }
        }
    }

    if (empty($errors)) {
        try {
            $db->updateBarang((int) $id, $nama, $kategori, $harga_beli, $harga_jual, $stok, $namaFileGambar);
            $db->close();
            setFlash("success", "Data barang '" . $nama . "' berhasil diperbarui.");
            header("Location: /lab10_php_oop/barang/index");
            exit;
        } catch (Throwable $e) {
            error_log("[Update Barang Error] " . $e->getMessage());
            $errors[] = "Terjadi kesalahan saat memperbarui data di database.";
        }
    }
}

$form = new Form("/lab10_php_oop/barang/ubah?id=" . (int) $id, "Simpan Perubahan", "multipart/form-data");
$form->addHidden("csrf_token", getCsrfToken());
$form->addField("nama", "Nama Barang", "text", [], $nama, true);
$form->addField("kategori", "Kategori", "select", $kategoriOptions, $kategori, true);
$form->addField("harga_beli", "Harga Beli (Rp)", "number", [], $harga_beli, true);
$form->addField("harga_jual", "Harga Jual (Rp)", "number", [], $harga_jual, true);
$form->addField("stok", "Stok", "number", [], $stok, true);
$form->addField("gambar", "Ganti Gambar (Opsional)", "file", [], "", false, ["accept" => ".jpg,.jpeg,.png,.webp"]);
?>

<div class="page-header">
    <div>
        <h2>Ubah Data Barang (ID: <?= (int) $barang["id_barang"] ?>)</h2>
        <p class="page-meta">Perbarui informasi barang lalu klik Simpan Perubahan.</p>
    </div>
    <a href="/lab10_php_oop/barang/index" class="btn btn-secondary">&larr; Kembali ke Daftar</a>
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

<?php if (!empty($barang["gambar"]) && file_exists(__DIR__ . "/../../gambar/" . $barang["gambar"])): ?>
    <div class="preview-box">
        <img src="/lab10_php_oop/gambar/<?= e($barang["gambar"]) ?>" alt="<?= e($barang["nama"]) ?>" class="img-thumb">
        <div>
            <strong>Gambar saat ini:</strong> <?= e($barang["gambar"]) ?><br>
            <span>Biarkan input file kosong jika tidak ingin mengganti gambar.</span>
        </div>
    </div>
<?php endif; ?>

<?php $form->displayForm(); ?>
<?php $db->close(); ?>
