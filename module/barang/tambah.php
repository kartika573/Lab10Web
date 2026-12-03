<?php
/**
 * Modul Barang: Tambah Data Barang
 */
$db = new Database();
$kategoriRows = $db->getAllKategori();
$kategoriOptions = [];
foreach ($kategoriRows as $k) {
    $kategoriOptions[$k["nama_kategori"]] = $k["nama_kategori"];
}
if (empty($kategoriOptions)) {
    $kategoriOptions = [
        "Elektronik"     => "Elektronik",
        "Komputer"       => "Komputer",
        "Telekomunikasi" => "Telekomunikasi",
        "Aksesoris"      => "Aksesoris",
    ];
}

$errors = [];
$nama       = "";
$kategori   = array_key_first($kategoriOptions);
$harga_beli = "";
$harga_jual = "";
$stok       = "";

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
        $errors[] = "Kategori barang wajib dipilih dari daftar yang tersedia.";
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

    $namaFileGambar = null;
    if (isset($_FILES["gambar"]) && $_FILES["gambar"]["error"] !== UPLOAD_ERR_NO_FILE) {
        $file = $_FILES["gambar"];
        if ($file["error"] !== UPLOAD_ERR_OK) {
            $errors[] = "Terjadi kesalahan saat mengunggah gambar.";
        } else {
            $allowedExt = ["jpg", "jpeg", "png", "webp"];
            $ext = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
            if (!in_array($ext, $allowedExt, true)) {
                $errors[] = "Format gambar harus JPG, JPEG, PNG, atau WEBP.";
            } else {
                $namaFileGambar = "barang_" . time() . "_" . bin2hex(random_bytes(4)) . "." . $ext;
                $targetPath = __DIR__ . "/../../gambar/" . $namaFileGambar;
                if (!move_uploaded_file($file["tmp_name"], $targetPath)) {
                    $errors[] = "Gagal menyimpan file gambar ke server.";
                    $namaFileGambar = null;
                }
            }
        }
    }

    if (empty($errors)) {
        try {
            $db->insertBarang($nama, $kategori, $harga_beli, $harga_jual, $stok, $namaFileGambar);
            $db->close();
            setFlash("success", "Data barang '" . $nama . "' berhasil ditambahkan.");
            header("Location: /lab10_php_oop/barang/index");
            exit;
        } catch (Throwable $e) {
            error_log("[Insert Barang Error] " . $e->getMessage());
            $errors[] = "Terjadi kesalahan saat menyimpan data ke database.";
        }
    }
}

$form = new Form("/lab10_php_oop/barang/tambah", "Simpan Data Barang", "multipart/form-data");
$form->addHidden("csrf_token", getCsrfToken());
$form->addField("nama", "Nama Barang", "text", [], $nama, true, ["placeholder" => "Contoh: Laptop Asus ROG"]);
$form->addField("kategori", "Kategori", "select", $kategoriOptions, $kategori, true);
$form->addField("harga_beli", "Harga Beli (Rp)", "number", [], $harga_beli, true, ["placeholder" => "Contoh: 2500000"]);
$form->addField("harga_jual", "Harga Jual (Rp)", "number", [], $harga_jual, true, ["placeholder" => "Contoh: 3000000"]);
$form->addField("stok", "Stok", "number", [], $stok, true, ["placeholder" => "Contoh: 10"]);
$form->addField("gambar", "Gambar Barang (Opsional)", "file", [], "", false, ["accept" => ".jpg,.jpeg,.png,.webp"]);
?>

<div class="page-header">
    <div>
        <h2>Tambah Data Barang</h2>
        <p class="page-meta">Isi formulir berikut untuk menambahkan data barang baru.</p>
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

<?php $form->displayForm(); ?>
<?php $db->close(); ?>
