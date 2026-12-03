<?php
/**
 * Modul Kategori (Pengayaan D): Daftar Kategori Barang
 */
$db = new Database();
$kategoriList = $db->getAllKategori();
$totalData = count($kategoriList);
$flash = getFlash();
?>

<div class="page-header">
    <div>
        <h2>Daftar Kategori Barang</h2>
        <p class="page-meta">Total kategori terdaftar: <strong><?= (int) $totalData ?></strong> kategori</p>
    </div>
    <a href="/lab10_php_oop/kategori/tambah" class="btn btn-primary">+ Tambah Kategori</a>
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
                <th class="text-center" style="width: 55px;">No</th>
                <th>Nama Kategori</th>
                <th>Keterangan</th>
                <th class="text-center" style="width: 100px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($totalData > 0): ?>
                <?php $no = 1; ?>
                <?php foreach ($kategoriList as $row): ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td><strong><?= e($row["nama_kategori"]) ?></strong></td>
                        <td><?= e($row["keterangan"] !== "" && $row["keterangan"] !== null ? $row["keterangan"] : "-") ?></td>
                        <td class="text-center">
                            <a href="/lab10_php_oop/kategori/ubah?id=<?= (int) $row["id_kategori"] ?>" class="btn btn-warning btn-sm">Ubah</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" class="text-center" style="padding: 24px; color: #64748b;">
                        Belum ada data kategori.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php $db->close(); ?>
