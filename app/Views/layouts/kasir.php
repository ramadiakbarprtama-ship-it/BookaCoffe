<?php
$currentUser = session()->get('user') ?? ['name' => 'Kasir', 'role' => 'kasir'];
$initial     = strtoupper(substr($currentUser['name'] ?? 'K', 0, 1));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($pageTitle ?? 'Kasir - BookaCoffe') ?></title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/kasir.css') ?>">
</head>
<body>
<div class="role-layout">
    <aside class="role-sidebar">
        <div class="sidebar-brand">
            <h2>BOOKA<span>COFFE</span></h2>
            <p>Kasir Panel</p>
        </div>

        <div class="sidebar-profile">
            <div class="profile-icon"><?= esc($initial) ?></div>
            <div>
                <h4><?= esc($currentUser['name']) ?></h4>
                <p>Kasir</p>
            </div>
        </div>

        <nav class="sidebar-menu">
            <p class="menu-title">MENU UTAMA</p>
            <a href="<?= site_url('kasir/dashboard') ?>" class="<?= ($activeNav ?? '') === 'dashboard' ? 'active' : '' ?>">
                <span>▦</span> Dashboard
            </a>
            <a href="<?= site_url('kasir/katalog') ?>" class="<?= ($activeNav ?? '') === 'katalog' ? 'active' : '' ?>">
                <span>☕</span> Katalog Menu
            </a>
            <a href="<?= site_url('kasir/transaksi') ?>" class="<?= ($activeNav ?? '') === 'transaksi' ? 'active' : '' ?>">
                <span>▣</span> Transaksi
            </a>
            <a href="<?= site_url('kasir/riwayat') ?>" class="<?= ($activeNav ?? '') === 'riwayat' ? 'active' : '' ?>">
                <span>▥</span> Riwayat Transaksi
            </a>
        </nav>

        <div class="sidebar-bottom">
            <a class="logout" href="<?= site_url('logout') ?>">↪ Keluar</a>
        </div>
    </aside>

    <main class="role-main">
        <header class="role-topbar">
            <div>
                <p class="eyebrow">KASIR PANEL</p>
                <h2><?= esc($topbarTitle ?? 'Dashboard Kasir') ?></h2>
            </div>
            <div class="admin-info">
                <span class="admin-avatar"><?= esc($initial) ?></span>
                <div>
                    <b><?= esc($currentUser['name']) ?></b>
                    <small>BookaCoffe</small>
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
