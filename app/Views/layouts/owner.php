<?php
$currentUser = session()->get('user') ?? ['name' => 'Owner BookaCoffe', 'role' => 'owner'];
$initial     = strtoupper(substr($currentUser['name'] ?? 'O', 0, 1));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($pageTitle ?? 'Owner - BookaCoffe') ?></title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/admin.css') ?>">
</head>
<body>
<div class="admin-container">
    <aside class="sidebar">
        <div class="sidebar-brand">
            <h2>BOOKA<span>COFFE</span></h2>
            <p>Owner Panel</p>
        </div>

        <div class="sidebar-profile">
            <div class="profile-icon"><?= esc($initial) ?></div>
            <div>
                <h4><?= esc($currentUser['name']) ?></h4>
                <p>Owner</p>
            </div>
        </div>

        <nav class="sidebar-menu">
            <p class="menu-title">MENU OWNER</p>
            <a href="<?= site_url('owner/dashboard') ?>" class="<?= ($activeNav ?? '') === 'dashboard' ? 'active' : '' ?>">
                <span>▦</span> Dashboard
            </a>
            <a href="<?= site_url('owner/laporan') ?>" class="<?= ($activeNav ?? '') === 'laporan' ? 'active' : '' ?>">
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
                <p><?= esc($topbarSubtitle ?? 'Selamat datang, ' . $currentUser['name'] . '!') ?></p>
            </div>
            <div class="admin-info">
                <div class="admin-avatar"><?= esc($initial) ?></div>
                <div>
                    <h4><?= esc($currentUser['name']) ?></h4>
                    <p>Owner</p>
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
