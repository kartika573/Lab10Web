<?php
/**
 * Template Header Bersama
 */
$judulHalaman = $pageTitle ?? "Aplikasi Inventaris Barang (PHP OOP)";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judulHalaman) ?> - Praktikum 10</title>
    <link rel="stylesheet" href="/lab10_php_oop/assets/css/style.css">
</head>
<body>
<header class="app-header">
    <div class="header-inner">
        <div>
            <h1>Aplikasi Modular PHP OOP</h1>
            <p class="header-subtitle">Praktikum 10 — Pemrograman Web (IFE306)</p>
        </div>
        <div class="header-badge">
            Kartika Juliana Sasongko (312310267) • TI.25.1D
        </div>
    </div>
</header>
<div class="layout">
    <?php include __DIR__ . "/sidebar.php"; ?>
    <main class="main-content">
