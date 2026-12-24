<?php
/**
 * Modul Artikel: Daftar dengan pagination dan pencarian AJAX
 * Praktikum 13
 */
$baseUrl = defined("BASE_URL") ? BASE_URL : "/lab10_php_oop";
?>
<section class="container">
    <h2>Daftar Artikel</h2>

    <label for="keyword">Cari artikel</label>
    <input
        type="search"
        id="keyword"
        placeholder="Ketik judul artikel..."
        autocomplete="off"
    >

    <p id="status" aria-live="polite"></p>
    <div id="article-list" data-api="<?= e($baseUrl) ?>/api/artikel-list.php"></div>
    <nav id="pagination" aria-label="Navigasi halaman"></nav>
</section>

<script src="<?= e($baseUrl) ?>/assets/js/artikel-list.js?v=13"></script>
