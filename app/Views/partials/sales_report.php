<section class="page-intro">
    <h1>Laporan Penjualan</h1>
    <p><?= esc($introText) ?></p>
</section>

<div class="stats-container">
    <div class="stat-card">
        <div class="stat-icon blue">▥</div>
        <div>
            <p>Total Transaksi</p>
            <h2><?= esc(count($transactions)) ?></h2>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green">Rp</div>
        <div>
            <p>Total Pendapatan</p>
            <h2><?= esc(format_rupiah($totalRevenue)) ?></h2>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon purple">☕</div>
        <div>
            <p>Menu Terjual</p>
            <h2><?= esc($totalQty) ?></h2>
        </div>
    </div>
</div>

<section class="dashboard-card section-gap">
    <div class="card-header">
        <div>
            <h3>Riwayat Penjualan</h3>
            <p>Data transaksi penjualan</p>
        </div>
        <button class="btn-primary" type="button" onclick="window.print()">Cetak Laporan</button>
    </div>

    <form method="get" action="<?= esc($actionUrl) ?>" class="toolbar">
        <input type="date" name="start_date" value="<?= esc($filters['start_date']) ?>" aria-label="Tanggal awal">
        <input type="date" name="end_date" value="<?= esc($filters['end_date']) ?>" aria-label="Tanggal akhir">
        <select name="cashier" aria-label="Filter kasir">
            <option value="">Semua Kasir</option>
            <?php foreach ($cashiers as $c): ?>
                <option value="<?= esc($c['name']) ?>" <?= $filters['cashier'] === $c['name'] ? 'selected' : '' ?>>
                    <?= esc($c['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn-primary">Filter</button>
        <?php if ($filters['start_date'] !== '' || $filters['end_date'] !== '' || $filters['cashier'] !== ''): ?>
            <a href="<?= esc($actionUrl) ?>" class="btn-secondary">Reset</a>
        <?php endif; ?>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID Transaksi</th>
                    <th>Kasir</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Metode Bayar</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($transactions)): ?>
                    <tr>
                        <td colspan="6" class="empty-state">Belum ada transaksi sesuai filter.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($transactions as $tx): ?>
                        <tr>
                            <td><?= esc($tx['transaction_code']) ?></td>
                            <td><?= esc($tx['cashier_name'] ?: 'Tidak tercatat') ?></td>
                            <td><?= esc(format_datetime_id($tx['created_at'])) ?></td>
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
