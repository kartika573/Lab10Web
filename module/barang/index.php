<?php
/**
 * Modul Barang: Daftar Data Barang
 */
$db = new Database();
$barangList = $db->getAllBarang();
$totalData = count($barangList);
$flash = getFlash();
?>

<div class="page-header">
    <div>
        <h2>Daftar Data Barang</h2>
        <p class="page-meta">Total barang terdaftar: <strong><?= (int) $totalData ?></strong> item</p>
    </div>
    <a href="/lab10_php_oop/barang/tambah" class="btn btn-primary">+ Tambah Barang</a>
</div>

<?php if ($flash): ?>
    <div class="alert <?= $flash["tipe"] === "success" ? "alert-success" : "alert-danger" ?>">
        <?= e($flash["pesan"]) ?>
    </div>
<?php endif; ?>

<div class="table-responsive">
    <table class="data-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 50px;">No</th>
                <th class="text-center" style="width: 78px;">Gambar</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th class="text-right">Harga Beli</th>
                <th class="text-right">Harga Jual</th>
                <th class="text-center" style="width: 70px;">Stok</th>
                <th class="text-center" style="width: 145px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($totalData > 0): ?>
                <?php $no = 1; ?>
                <?php foreach ($barangList as $row): ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td class="text-center">
                            <?php if (!empty($row["gambar"]) && file_exists(__DIR__ . "/../../gambar/" . $row["gambar"])): ?>
                                <img src="/lab10_php_oop/gambar/<?= e($row["gambar"]) ?>" alt="<?= e($row["nama"]) ?>" class="img-thumb">
                            <?php else: ?>
                                <span style="font-size: 12px; color: #94a3b8;">-</span>
                            <?php endif; ?>
                        </td>
                        <td><strong><?= e($row["nama"]) ?></strong></td>
                        <td><?= e($row["kategori"]) ?></td>
                        <td class="text-right"><?= e(formatRupiah($row["harga_beli"])) ?></td>
                        <td class="text-right"><?= e(formatRupiah($row["harga_jual"])) ?></td>
                        <td class="text-center">
                            <span class="badge <?= (int) $row["stok"] > 0 ? "badge-success" : "badge-danger" ?>">
                                <?= (int) $row["stok"] ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="/lab10_php_oop/barang/ubah?id=<?= (int) $row["id_barang"] ?>" class="btn btn-warning btn-sm">Ubah</a>
                            <form action="/lab10_php_oop/barang/hapus" method="POST" style="display: inline-block;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data barang ini?');">
                                <input type="hidden" name="id" value="<?= (int) $row["id_barang"] ?>">
                                <input type="hidden" name="csrf_token" value="<?= e(getCsrfToken()) ?>">
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" class="text-center" style="padding: 24px; color: #64748b;">
                        Belum ada data barang di database.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php $db->close(); ?>
