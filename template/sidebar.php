<?php
/**
 * Template Sidebar Navigasi Dinamis
 * Menampilkan menu berdasarkan status login (Auth::check()) dan role pengguna.
 * Catatan keamanan: menyembunyikan menu BUKAN pengganti pemeriksaan akses di router.
 */
$baseUrl = defined("BASE_URL") ? BASE_URL : "/lab10_php_oop";
$currentRoute = $routeKey ?? "barang/index";
$loggedInUser = Auth::user();
?>
<aside class="sidebar">
<?php if (Auth::check()): ?>
    <div class="sidebar-title">Menu Akun</div>
    <nav>
        <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, "UTF-8") ?>/dashboard/index" class="<?= $currentRoute === 'dashboard/index' ? 'active' : '' ?>">
            Dashboard
        </a>
        <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, "UTF-8") ?>/profil/index" class="<?= $currentRoute === 'profil/index' ? 'active' : '' ?>">
            Profil
        </a>
        <?php if (($loggedInUser["role"] ?? "") === "admin"): ?>
            <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, "UTF-8") ?>/admin/kelola" class="<?= $currentRoute === 'admin/kelola' ? 'active' : '' ?>">
                Kelola Admin
            </a>
        <?php endif; ?>
        <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, "UTF-8") ?>/auth/logout">
            Logout
        </a>
    </nav>

    <div class="sidebar-title">Menu Barang</div>
    <nav>
        <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, "UTF-8") ?>/barang/index" class="<?= $currentRoute === 'barang/index' ? 'active' : '' ?>">
            Daftar Barang
        </a>
        <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, "UTF-8") ?>/barang/tambah" class="<?= $currentRoute === 'barang/tambah' ? 'active' : '' ?>">
            Tambah Barang
        </a>
    </nav>

    <div class="sidebar-title">Menu Kategori</div>
    <nav>
        <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, "UTF-8") ?>/kategori/index" class="<?= $currentRoute === 'kategori/index' ? 'active' : '' ?>">
            Daftar Kategori
        </a>
        <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, "UTF-8") ?>/kategori/tambah" class="<?= $currentRoute === 'kategori/tambah' ? 'active' : '' ?>">
            Tambah Kategori
        </a>
    </nav>
<?php else: ?>
    <div class="sidebar-title">Autentikasi</div>
    <nav>
        <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, "UTF-8") ?>/auth/login" class="<?= $currentRoute === 'auth/login' ? 'active' : '' ?>">
            Login
        </a>
        <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, "UTF-8") ?>/auth/register" class="<?= $currentRoute === 'auth/register' ? 'active' : '' ?>">
            Registrasi
        </a>
    </nav>
<?php endif; ?>

    <div class="sidebar-title">Menu Artikel (API)</div>
    <nav>
        <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, "UTF-8") ?>/artikel/index" class="<?= $currentRoute === 'artikel/index' ? 'active' : '' ?>">
            Daftar Artikel
        </a>
        <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, "UTF-8") ?>/artikel/api-demo" class="<?= $currentRoute === 'artikel/api-demo' ? 'active' : '' ?>">
            Artikel (API)
        </a>
    </nav>
</aside>
