<?php
/**
 * Modul Kelola Admin (Terproteksi + Role 'admin')
 * Menampilkan daftar pengguna terdaftar tanpa kolom password_hash.
 */
Auth::requireRole("admin");

$baseUrl = defined("BASE_URL") ? BASE_URL : "/lab10_php_oop";
$db = new Database();
$users = $db->getAllUsersForAdmin();
$db->close();
?>

<div class="page-header">
    <div>
        <h2>Kelola Pengguna (Admin)</h2>
        <p class="page-meta">Halaman khusus administrator — total pengguna terdaftar: <strong><?= count($users) ?></strong> akun.</p>
    </div>
    <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, "UTF-8") ?>/dashboard/index" class="btn btn-secondary">&larr; Kembali ke Dashboard</a>
</div>

<div class="table-responsive">
    <table class="data-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 70px;">ID</th>
                <th>Nama</th>
                <th>Email</th>
                <th class="text-center" style="width: 120px;">Role</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($users) > 0): ?>
                <?php foreach ($users as $row): ?>
                    <tr>
                        <td class="text-center"><?= htmlspecialchars((string) $row["id"], ENT_QUOTES, "UTF-8") ?></td>
                        <td><strong><?= htmlspecialchars($row["nama"], ENT_QUOTES, "UTF-8") ?></strong></td>
                        <td><?= htmlspecialchars($row["email"], ENT_QUOTES, "UTF-8") ?></td>
                        <td class="text-center">
                            <span class="badge <?= ($row["role"] === "admin") ? "badge-admin" : "badge-user" ?>">
                                <?= htmlspecialchars($row["role"], ENT_QUOTES, "UTF-8") ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" class="text-center" style="padding: 24px; color: #64748b;">
                        Belum ada data pengguna.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
