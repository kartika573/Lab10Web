<?php
/**
 * Template Sidebar Navigasi
 */
$currentRoute = $routeKey ?? "barang/index";
?>
<aside class="sidebar">
    <div class="sidebar-title">Menu Barang</div>
    <nav>
        <a href="/lab10_php_oop/barang/index" class="<?= $currentRoute === 'barang/index' ? 'active' : '' ?>">
            Daftar Barang
        </a>
        <a href="/lab10_php_oop/barang/tambah" class="<?= $currentRoute === 'barang/tambah' ? 'active' : '' ?>">
            Tambah Barang
        </a>
    </nav>

    <div class="sidebar-title">Menu Kategori</div>
    <nav>
        <a href="/lab10_php_oop/kategori/index" class="<?= $currentRoute === 'kategori/index' ? 'active' : '' ?>">
            Daftar Kategori
        </a>
        <a href="/lab10_php_oop/kategori/tambah" class="<?= $currentRoute === 'kategori/tambah' ? 'active' : '' ?>">
            Tambah Kategori
        </a>
    </nav>

    <div class="sidebar-title">Latihan Dasar</div>
    <nav>
        <a href="/lab10_php_oop/latihan/mobil.php">Class Mobil</a>
        <a href="/lab10_php_oop/latihan/mahasiswa.php">Class Mahasiswa</a>
        <a href="/lab10_php_oop/latihan/produk.php">Class Produk</a>
        <a href="/lab10_php_oop/latihan/form_input.php">Form Dinamis</a>
        <a href="/lab10_php_oop/latihan/tes_db.php">Uji Database</a>
        <a href="/lab10_php_oop/latihan/user.php">Form + DB Users</a>
    </nav>
</aside>
