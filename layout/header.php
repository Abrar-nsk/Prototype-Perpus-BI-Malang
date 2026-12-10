<?php require_once __DIR__ . '/../lib/fungsi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($judul_halaman ?? 'Perpustakaan BI Malang') ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Perpustakaan Bank Indonesia (BI) Malang</h1>
        <nav>
            <a href="index.php">Beranda</a> |
            <a href="katalog-literatur.php">Katalog Literatur</a> |
            <a href="Koleksi_mata_uang.php">Mata Uang Bersejarah</a> |
            <a href="informasi-layanan.php">Informasi Layanan</a> |
            <?php if (sudah_login()): ?>
    <a href="favorit.php">Favorit</a> |

    <?php if (($_SESSION['pengguna']['role'] ?? '') === 'admin'): ?>
        <a href="kelola-koleksi.php">Kelola Koleksi</a> |
    <?php endif; ?>

    <a href="logout.php">Logout (<?= e(strtok($_SESSION['pengguna']['nama'], ' ')) ?>)</a>
            <?php else: ?>
                <a href="login.php">Login</a>
            <?php endif; ?>
        </nav>
    </header>
