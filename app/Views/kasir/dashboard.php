<?php
$this->setData(['topbarTitle' => 'Dashboard Kasir']);
?>
<?= $this->extend('layouts/kasir') ?>

<?= $this->section('content') ?>
<section class="page-intro">
    <h1>Dashboard Kasir</h1>
    <p>Selamat datang. Berikut ringkasan aktivitas kasir hari ini.</p>
</section>

<div class="stats-container">
    <div class="stat-card">
        <div class="stat-icon">▥</div>
        <div>
            <p>Transaksi Hari Ini</p>
            <h2><?= esc($today['tx_count']) ?></h2>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">Rp</div>
        <div>
            <p>Pendapatan Hari Ini</p>
            <h2><?= esc(format_rupiah($today['revenue'])) ?></h2>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">☕</div>
        <div>
            <p>Menu Terjual</p>
            <h2><?= esc($today['items_sold']) ?></h2>
        </div>
    </div>
</div>

<section class="dashboard-card section-gap">
    <div class="card-header">
        <div>
            <h3>Aktivitas Terbaru</h3>
            <p>Ringkasan transaksi terakhir hari ini</p>
        </div>
        <a href="<?= site_url('kasir/transaksi') ?>" class="btn-primary btn-small">+ Buat Transaksi</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID Transaksi</th>
                    <th>Waktu</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($today['recent'])): ?>
                    <tr>
                        <td colspan="4" class="empty-state">Belum ada transaksi hari ini. Ringkasan akan terisi setelah transaksi berhasil diselesaikan.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($today['recent'] as $tx): ?>
                        <tr>
                            <td><?= esc($tx['transaction_code']) ?></td>
                            <td><?= esc(date('H:i', strtotime($tx['created_at']))) ?></td>
                            <td><?= esc(format_rupiah($tx['total_amount'])) ?></td>
                            <td><span class="badge-success"><?= esc($tx['status']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?= $this->endSection() ?>
