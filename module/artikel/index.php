<?php
/**
 * Modul Artikel: Daftar dengan pagination dan pencarian AJAX
 * Praktikum 13
 *
 * Kerangka kartu (skeleton) dicetak dari server supaya tinggi halaman
 * sudah tersedia sebelum data dari API tiba.
 */
$baseUrl = defined("BASE_URL") ? BASE_URL : "/lab10_php_oop";
?>
<section class="katalog" aria-labelledby="katalog-judul">
    <div class="katalog-kepala">
        <h2 id="katalog-judul">Daftar Artikel</h2>
        <p>Cari berdasarkan judul, lalu buka halaman yang kamu perlukan.</p>
    </div>

    <form class="katalog-cari" id="form-cari" role="search">
        <label for="keyword">Cari judul artikel</label>
        <div class="katalog-cari-kotak">
            <svg class="katalog-ikon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                <circle cx="11" cy="11" r="7"></circle>
                <path d="M16.5 16.5 21 21"></path>
            </svg>
            <input
                type="text"
                id="keyword"
                inputmode="search"
                enterkeyhint="search"
                maxlength="200"
                placeholder="Misalnya: Fetch"
                autocomplete="off"
                aria-describedby="status"
            >
            <button type="button" id="btn-hapus-kata" class="katalog-hapus" aria-label="Hapus kata kunci" hidden>
                <svg class="katalog-ikon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                    <path d="M6 6 18 18M18 6 6 18"></path>
                </svg>
            </button>
        </div>
    </form>

    <p id="status" class="katalog-status" role="status">Memuat artikel...</p>

    <div
        id="article-list"
        class="katalog-laci"
        data-api="<?= e($baseUrl) ?>/api/artikel-list.php"
        aria-busy="true"
    >
        <?php for ($i = 0; $i < 10; $i++): ?>
            <div class="katalog-kartu katalog-kerangka" aria-hidden="true"><span></span><span></span><span></span><span></span></div>
        <?php endfor; ?>
    </div>

    <nav id="pagination" class="katalog-halaman" aria-label="Navigasi halaman artikel"></nav>
    <noscript><p class="alert alert-info">Aktifkan JavaScript untuk memuat daftar artikel.</p></noscript>
</section>

<script src="<?= e($baseUrl) ?>/assets/js/artikel-list.js?v=13" defer></script>
