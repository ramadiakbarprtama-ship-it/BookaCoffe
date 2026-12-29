<?php
$this->setData(['topbarTitle' => 'Riwayat Transaksi']);
?>
<?= $this->extend('layouts/kasir') ?>

<?= $this->section('content') ?>
<section class="page-intro">
    <h1>Riwayat Transaksi</h1>
    <p>Daftar transaksi yang pernah dilakukan.</p>
</section>

<section class="dashboard-card section-gap">
    <div class="card-header">
        <div>
            <h3>Riwayat Penjualan</h3>
            <p>Data transaksi kasir</p>
        </div>
    </div>

    <form method="get" action="<?= site_url('kasir/riwayat') ?>" class="toolbar">
        <input type="search" name="q" placeholder="Cari ID transaksi..." value="<?= esc($filters['q']) ?>">
        <input type="date" name="date" value="<?= esc($filters['date']) ?>" aria-label="Filter tanggal">
        <button type="submit" class="btn-primary">Filter</button>
        <?php if ($filters['q'] !== '' || $filters['date'] !== ''): ?>
            <a href="<?= site_url('kasir/riwayat') ?>" class="btn-secondary">Reset</a>
        <?php endif; ?>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID Transaksi</th>
                    <th>Tanggal</th>
                    <th>Item</th>
                    <th>Total</th>
                    <th>Pembayaran</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($transactions)): ?>
                    <tr>
                        <td colspan="6" class="empty-state">Belum ada transaksi.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($transactions as $tx): ?>
                        <tr>
                            <td><?= esc($tx['transaction_code']) ?></td>
                            <td><?= esc(format_datetime_id($tx['created_at'])) ?></td>
                            <td><?= esc($tx['items_summary'] ?: '-') ?></td>
                            <td><?= esc(format_rupiah($tx['total_amount'])) ?></td>
                            <td><?= esc($tx['payment_method']) ?></td>
                            <td><span class="badge-success"><?= esc($tx['status']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?= $this->endSection() ?>
