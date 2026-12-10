<?php
/**
 * Template Header Bersama
 */
$baseUrl = defined("BASE_URL") ? BASE_URL : "/lab10_php_oop";
$judulHalaman = $pageTitle ?? "Aplikasi Inventaris Barang (PHP OOP)";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judulHalaman) ?> - Praktikum 11</title>
    <link rel="stylesheet" href="<?= e($baseUrl) ?>/assets/css/style.css?v=11">
</head>
<body>
<header class="app-header">
    <div class="header-inner">
        <div>
            <h1>Aplikasi Modular PHP OOP</h1>
            <p class="header-subtitle">Praktikum 11 — Autentikasi &amp; Manajemen Sesi PHP (IFE306)</p>
        </div>
        <div class="header-badge">
            <?php if (class_exists("Auth") && Auth::check()): ?>
                <?php $authUser = Auth::user(); ?>
                <?= htmlspecialchars($authUser["nama"], ENT_QUOTES, "UTF-8") ?> (<?= htmlspecialchars($authUser["role"], ENT_QUOTES, "UTF-8") ?>)
            <?php else: ?>
                Kartika Juliana Sasongko (312310267) • TI.25.1D
            <?php endif; ?>
        </div>
    </div>
</header>
<div class="layout">
    <?php include __DIR__ . "/sidebar.php"; ?>
    <main class="main-content">
