<?php
/**
 * Modul Profil Pengguna (Terproteksi)
 * Menampilkan nama, email, dan role dari session aktif.
 */
$baseUrl = defined("BASE_URL") ? BASE_URL : "/lab10_php_oop";
$user = Auth::user();
?>

<div class="page-header">
    <div>
        <h2>Profil Pengguna</h2>
        <p class="page-meta">Informasi akun yang sedang aktif berdasarkan data session server.</p>
    </div>
    <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, "UTF-8") ?>/dashboard/index" class="btn btn-secondary">&larr; Kembali ke Dashboard</a>
</div>

<div class="info-card">
    <table class="data-table">
        <tbody>
            <tr>
                <th style="width: 180px;">ID Pengguna</th>
                <td><?= htmlspecialchars((string) ($user["id"] ?? ""), ENT_QUOTES, "UTF-8") ?></td>
            </tr>
            <tr>
                <th>Nama</th>
                <td><?= htmlspecialchars($user["nama"] ?? "", ENT_QUOTES, "UTF-8") ?></td>
            </tr>
            <tr>
                <th>Email</th>
                <td><?= htmlspecialchars($user["email"] ?? "", ENT_QUOTES, "UTF-8") ?></td>
            </tr>
            <tr>
                <th>Role</th>
                <td>
                    <span class="badge <?= (($user["role"] ?? "") === "admin") ? "badge-admin" : "badge-user" ?>">
                        <?= htmlspecialchars($user["role"] ?? "", ENT_QUOTES, "UTF-8") ?>
                    </span>
                </td>
            </tr>
        </tbody>
    </table>
</div>
