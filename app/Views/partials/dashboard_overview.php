<section class="welcome-section">
    <h2>Ringkasan Bisnis</h2>
    <p>Berikut informasi aktivitas BookaCoffe hari ini.</p>
</section>

<section class="stats-container">
    <div class="stat-card">
        <div class="stat-icon blue">☕</div>
        <div>
            <p>Total Menu</p>
            <h2><?= esc($summary['total_menus']) ?></h2>
            <span>Menu tersedia</span>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon green">▤</div>
        <div>
            <p>Total Transaksi</p>
            <h2><?= esc($summary['total_transactions']) ?></h2>
            <span>Transaksi tercatat</span>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon orange">Rp</div>
        <div>
            <p>Total Pendapatan</p>
            <h2><?= esc(format_rupiah($summary['total_revenue'])) ?></h2>
            <span>Total penjualan</span>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon purple">♙</div>
        <div>
            <p>Total Pengguna</p>
            <h2><?= esc($summary['total_users']) ?></h2>
            <span>Pengguna terdaftar</span>
        </div>
    </div>
</section>

<section class="dashboard-grid">
    <div class="dashboard-card">
        <div class="card-header">
            <div>
                <h3>Informasi Penjualan</h3>
                <p>Ringkasan penjualan mingguan</p>
            </div>
            <span class="card-label">7 Hari</span>
        </div>

        <div class="sales-chart">
            <?php if (! $summary['has_transactions']): ?>
                <p class="empty-state" style="width:100%">Belum ada transaksi. Grafik akan muncul setelah kasir menyelesaikan transaksi pertama.</p>
            <?php else: ?>
                <?php foreach ($summary['chart_days'] as $day): ?>
                    <div class="chart-item">
                        <div class="chart-bar" style="height: <?= esc($day['height']) ?>%" title="<?= esc(format_rupiah($day['total'])) ?>"></div>
                        <span><?= esc($day['label']) ?></span>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="dashboard-card quick-info">
        <h3>Informasi Sistem</h3>
        <p>Status operasional BookaCoffe</p>

        <div class="info-row">
            <span>Status Sistem</span>
            <strong class="status-active">Aktif</strong>
        </div>

        <div class="info-row">
            <span>Jumlah Kategori</span>
            <strong><?= esc($summary['total_categories']) ?></strong>
        </div>

        <div class="info-row">
            <span>Menu Aktif</span>
            <strong><?= esc($summary['active_menus']) ?></strong>
        </div>

        <div class="info-row">
            <span>Menu Habis</span>
            <strong><?= esc($summary['sold_out_menus']) ?></strong>
        </div>
    </div>
</section>

<section class="dashboard-card transaction-card">
    <div class="card-header">
        <div>
            <h3>Transaksi Terbaru</h3>
            <p>Daftar transaksi penjualan terbaru</p>
        </div>
        <a href="<?= esc($reportUrl) ?>" class="view-all">Lihat Laporan</a>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID Transaksi</th>
                    <th>Nama Kasir</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($summary['recent'])): ?>
                    <tr>
                        <td colspan="5" class="empty-state">Belum ada transaksi penjualan.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($summary['recent'] as $tx): ?>
                        <tr>
                            <td><?= esc($tx['transaction_code']) ?></td>
                            <td><?= esc($tx['cashier_name']) ?></td>
                            <td><?= esc(format_datetime_id($tx['created_at'])) ?></td>
                            <td><?= esc(format_rupiah($tx['total_amount'])) ?></td>
                            <td><span class="badge-success"><?= esc($tx['status']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
