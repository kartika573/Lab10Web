<?php
/**
 * Modul Artikel: Halaman Demo Integrasi REST API & Fetch/AJAX
 * Praktikum 12 - Integrasi API dan Web Dinamis
 */
$baseUrl = defined("BASE_URL") ? BASE_URL : "/lab10_php_oop";
$isLoggedIn = Auth::check();
$authUser = Auth::user();
$userRole = $authUser["role"] ?? "";
?>

<div class="page-header">
    <div>
        <h2>Daftar Artikel dari API</h2>
        <p class="page-meta">
            Pengambilan dan pengelolaan data artikel secara asinkron via <code>Fetch API</code> &amp; <code>JSON</code>
            (<code><?= e($baseUrl) ?>/api/artikel.php</code>).
        </p>
    </div>
    <button type="button" id="btn-refresh-artikel" class="btn btn-secondary">Muat Ulang</button>
</div>

<div id="pesan-api" class="api-feedback" aria-live="polite"></div>

<?php if ($isLoggedIn): ?>
    <section class="api-form-section">
        <h3 id="form-artikel-title">Tambah Artikel Baru</h3>
        <form id="form-artikel" class="oop-form api-form">
            <input type="hidden" id="artikel-id" value="">
            <table class="form-table">
                <tr>
                    <td class="form-label-cell">
                        <label for="judul">Judul Artikel <span class="required-mark">*</span></label>
                    </td>
                    <td class="form-input-cell">
                        <input type="text" id="judul" name="judul" maxlength="200" placeholder="Masukkan judul artikel" required>
                    </td>
                </tr>
                <tr>
                    <td class="form-label-cell">
                        <label for="isi">Isi Artikel <span class="required-mark">*</span></label>
                    </td>
                    <td class="form-input-cell">
                        <textarea id="isi" name="isi" rows="4" maxlength="5000" placeholder="Masukkan isi artikel" required></textarea>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" class="form-submit-cell">
                        <button type="submit" id="btn-simpan-artikel" class="btn btn-primary">Simpan Artikel</button>
                        <button type="button" id="btn-batal-edit" class="btn btn-secondary" hidden>Batal Ubah</button>
                    </td>
                </tr>
            </table>
        </form>
        <p class="api-auth-note">
            Masuk sebagai <strong><?= e($authUser["nama"] ?? "") ?></strong>
            (role: <code><?= e($userRole) ?></code>).
            <?php if ($userRole !== "admin"): ?>
                Operasi <code>DELETE</code> hanya diizinkan untuk role <code>admin</code>.
            <?php endif; ?>
        </p>
    </section>
<?php else: ?>
    <div class="alert alert-info">
        Anda belum login. Pengunjung tetap dapat membaca daftar artikel (<code>GET</code>),
        namun untuk menambah, mengubah, atau menghapus artikel silakan login terlebih dahulu.
        <div style="margin-top: 10px;">
            <a href="<?= e($baseUrl) ?>/auth/login" class="btn btn-primary btn-sm">Login Sekarang</a>
        </div>
    </div>
<?php endif; ?>

<div
    id="daftar-artikel"
    class="artikel-list"
    data-api="<?= e($baseUrl) ?>/api/artikel.php"
    data-logged-in="<?= $isLoggedIn ? "1" : "0" ?>"
    data-user-role="<?= e($userRole) ?>"
    aria-live="polite"
>
    Memuat data...
</div>

<script src="<?= e($baseUrl) ?>/assets/js/artikel-api.js?v=12" defer></script>
