<?php
/**
 * Modul Dashboard Terproteksi
 * Menampilkan informasi pengguna aktif dari session dengan escaping XSS.
 */
$baseUrl = defined("BASE_URL") ? BASE_URL : "/lab10_php_oop";
$user = Auth::user();
?>

<div class="page-header">
    <div>
        <h2>Dashboard</h2>
        <p class="page-meta">Halaman terproteksi untuk pengguna yang sudah login.</p>
    </div>
    <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, "UTF-8") ?>/auth/logout" class="btn btn-danger">Logout</a>
</div>

<div class="alert alert-success">
    Selamat datang, <strong><?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?></strong>.
</div>

<div class="info-card">
    <h3>Informasi Sesi Pengguna</h3>
    <table class="data-table">
        <tbody>
            <tr>
                <th style="width: 180px;">ID Pengguna</th>
                <td><?= htmlspecialchars((string) $user["id"], ENT_QUOTES, "UTF-8") ?></td>
            </tr>
            <tr>
                <th>Nama Lengkap</th>
                <td><?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?></td>
            </tr>
            <tr>
                <th>Email</th>
                <td><?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?></td>
            </tr>
            <tr>
                <th>Role Hak Akses</th>
                <td>
                    <span class="badge <?= ($user["role"] === "admin") ? "badge-admin" : "badge-user" ?>">
                        <?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?>
                    </span>
                </td>
            </tr>
        </tbody>
    </table>
</div>

<div class="quick-actions">
    <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, "UTF-8") ?>/barang/index" class="btn btn-primary">Kelola Data Barang</a>
    <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, "UTF-8") ?>/kategori/index" class="btn btn-secondary">Kelola Kategori</a>
    <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, "UTF-8") ?>/profil/index" class="btn btn-secondary">Lihat Profil</a>
    <?php if (($user["role"] ?? "") === "admin"): ?>
        <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, "UTF-8") ?>/admin/kelola" class="btn btn-warning">Kelola Admin</a>
    <?php endif; ?>
</div>
