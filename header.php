<?php
include_once 'protect.php';
include_once 'fungsi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Lectorium - Manajemen Perpustakaan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="style.css?v=tanpa-petal-final">
</head>
<body>
<div class="app">
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-logo"><img src="assets/logo_l_white.png" alt="Lectorium Logo" class="brand-logo-img"></div>
            <div>
                <div class="brand-title">Lectorium</div>
                <div class="brand-subtitle">Manajemen Perpustakaan</div>
            </div>
        </div>

        <div class="menu-label">Menu Utama</div>
        <nav class="menu">
            <a href="index.php" class="<?= aktif('index.php') ?>">
                <span class="menu-icon"><i data-lucide="layout-dashboard"></i></span>
                Dashboard
            </a>
            <a href="buku.php" class="<?= aktifGrup(['buku.php', 'buku_tambah.php', 'buku_edit.php']) ?>">
                <span class="menu-icon"><i data-lucide="book-open"></i></span>
                Data Buku
            </a>
            <a href="anggota.php" class="<?= aktifGrup(['anggota.php', 'anggota_tambah.php', 'anggota_edit.php']) ?>">
                <span class="menu-icon"><i data-lucide="users"></i></span>
                Data Anggota
            </a>
            <a href="peminjaman.php" class="<?= aktifGrup(['peminjaman.php', 'peminjaman_tambah.php', 'peminjaman_edit.php']) ?>">
                <span class="menu-icon"><i data-lucide="clipboard-list"></i></span>
                Peminjaman
            </a>
            <a href="tentang.php" class="<?= aktif('tentang.php') ?>">
                <span class="menu-icon"><i data-lucide="info"></i></span>
                Tentang Sistem
            </a>
        </nav>

        
        <nav class="menu">
<a href="logout.php">
                <span class="menu-icon"><i data-lucide="log-out"></i></span>
                Keluar
            </a>
        </nav>
    </aside>

    <main class="main">
        <div class="topbar">
            <div class="datetime-pill">
                <span class="datetime-item">
                    <i data-lucide="calendar-days"></i>
                    <span id="current-date">Memuat tanggal...</span>
                </span>
                <span class="datetime-separator">•</span>
                <span class="datetime-item">
                    <i data-lucide="clock-3"></i>
                    <span id="current-time">00:00:00</span>
                </span>
            </div>
            <div class="admin-chip">
                <div>
                    <strong>Admin Lectorium</strong>
                    <small>Pengelola Perpustakaan</small>
                </div>
                <div class="admin-avatar" aria-label="Admin">
                    <i data-lucide="user"></i>
                </div>
            </div>
        </div>
