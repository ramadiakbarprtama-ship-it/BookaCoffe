<?php
$currentUser = session()->get('user') ?? ['name' => 'Administrator', 'role' => 'admin'];
$initial     = strtoupper(substr($currentUser['name'] ?? 'A', 0, 1));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($pageTitle ?? 'Admin - BookaCoffe') ?></title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/admin.css') ?>">
</head>
<body>
<div class="admin-container">
    <aside class="sidebar">
        <div class="sidebar-brand">
            <h2>BOOKA<span>COFFE</span></h2>
            <p>Management System</p>
        </div>

        <div class="sidebar-profile">
            <div class="profile-icon"><?= esc($initial) ?></div>
            <div>
                <h4><?= esc($currentUser['name']) ?></h4>
                <p>Admin</p>
            </div>
        </div>

        <nav class="sidebar-menu">
            <p class="menu-title">MENU UTAMA</p>
            <a href="<?= site_url('admin/dashboard') ?>" class="<?= ($activeNav ?? '') === 'dashboard' ? 'active' : '' ?>">
                <span>▦</span> Dashboard
            </a>
            <a href="<?= site_url('admin/menu') ?>" class="<?= ($activeNav ?? '') === 'menu' ? 'active' : '' ?>">
                <span>☕</span> Manajemen Menu
            </a>
            <a href="<?= site_url('admin/kategori') ?>" class="<?= ($activeNav ?? '') === 'kategori' ? 'active' : '' ?>">
                <span>▤</span> Kategori
            </a>
            <a href="<?= site_url('admin/stok') ?>" class="<?= ($activeNav ?? '') === 'stok' ? 'active' : '' ?>">
                <span>▣</span> Manajemen Stok
            </a>

            <p class="menu-title">MANAJEMEN</p>
            <a href="<?= site_url('admin/users') ?>" class="<?= ($activeNav ?? '') === 'users' ? 'active' : '' ?>">
                <span>♙</span> Data Pengguna
            </a>
            <a href="<?= site_url('admin/laporan') ?>" class="<?= ($activeNav ?? '') === 'laporan' ? 'active' : '' ?>">
                <span>▥</span> Laporan Penjualan
            </a>
        </nav>

        <div class="sidebar-bottom">
            <a href="<?= site_url('logout') ?>" class="logout">
                <span>↪</span> Keluar
            </a>
        </div>
    </aside>

    <main class="main-content">
        <header class="topbar">
            <div>
                <h2><?= esc($topbarTitle ?? 'Dashboard') ?></h2>
                <p><?= esc($topbarSubtitle ?? 'Selamat datang kembali, ' . $currentUser['name'] . '!') ?></p>
            </div>
            <div class="admin-info">
                <div class="admin-avatar"><?= esc($initial) ?></div>
                <div>
                    <h4><?= esc($currentUser['name']) ?></h4>
                    <p>Admin</p>
                </div>
            </div>
        </header>

        <?= view('partials/flash') ?>
        <?= $this->renderSection('content') ?>

        <footer class="dashboard-footer">
            © 2026 BookaCoffe. All Rights Reserved.
        </footer>
    </main>
</div>

<script src="<?= base_url('js/ui.js') ?>"></script>
</body>
</html>
