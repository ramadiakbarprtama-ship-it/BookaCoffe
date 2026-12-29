<?php
$this->setData([
    'topbarTitle'    => 'Manajemen Stok',
    'topbarSubtitle' => 'Pantau dan perbarui ketersediaan stok menu BookaCoffe',
]);
?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<section class="welcome-section">
    <h2>Data Stok Menu</h2>
    <p>Atur jumlah stok setiap menu. Stok yang belum memiliki data akan ditandai “Belum diatur”.</p>
</section>

<section class="stats-container">
    <div class="stat-card">
        <div class="stat-icon blue">☕</div>
        <div>
            <p>Total Menu</p>
            <h2><?= esc($stats['total']) ?></h2>
            <span>Seluruh menu terdaftar</span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green">✓</div>
        <div>
            <p>Stok Tersedia</p>
            <h2><?= esc($stats['active']) ?></h2>
            <span>Menu dengan stok lebih dari 0</span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange">!</div>
        <div>
            <p>Stok Habis</p>
            <h2><?= esc($stats['sold_out']) ?></h2>
            <span>Menu dengan stok 0</span>
        </div>
    </div>
</section>

<section class="dashboard-card menu-management">
    <div class="menu-toolbar">
        <div>
            <h3>Daftar Stok Menu</h3>
            <p>Perbarui jumlah stok melalui tombol Perbarui</p>
        </div>
    </div>

    <form method="get" action="<?= site_url('admin/stok') ?>" class="toolbar">
        <input type="search" name="q" placeholder="Cari nama menu..." value="<?= esc($filters['q']) ?>" aria-label="Cari nama menu">
        <select name="status" aria-label="Filter status stok">
            <option value="">Semua Status</option>
            <option value="Tersedia" <?= $filters['status'] === 'Tersedia' ? 'selected' : '' ?>>Tersedia</option>
            <option value="Habis" <?= $filters['status'] === 'Habis' ? 'selected' : '' ?>>Habis</option>
            <option value="Belum diatur" <?= $filters['status'] === 'Belum diatur' ? 'selected' : '' ?>>Belum diatur</option>
        </select>
        <button type="submit" class="btn-primary">Filter</button>
        <?php if ($filters['q'] !== '' || $filters['status'] !== ''): ?>
            <a href="<?= site_url('admin/stok') ?>" class="btn-secondary">Reset</a>
        <?php endif; ?>
    </form>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Menu</th>
                    <th>Kategori</th>
                    <th>Jumlah Stok</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($menus)): ?>
                    <tr>
                        <td colspan="6" class="empty-state">Menu tidak ditemukan.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($menus as $idx => $m): ?>
                        <tr>
                            <td><?= $idx + 1 ?></td>
                            <td><?= esc($m['name']) ?></td>
                            <td><?= esc($m['category_name'] ?? '-') ?></td>
                            <td><?= $m['stock'] === null ? 'Belum diatur' : esc($m['stock']) . ' unit' ?></td>
                            <td>
                                <?php if ($m['stock'] === null): ?>
                                    <span class="badge-warning">Belum diatur</span>
                                <?php elseif ((int) $m['stock'] > 0): ?>
                                    <span class="badge-success">Tersedia</span>
                                <?php else: ?>
                                    <span class="badge-danger">Habis</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <button
                                    type="button"
                                    class="btn-edit"
                                    data-edit-stock
                                    data-action="<?= site_url('admin/stok/update/' . $m['id']) ?>"
                                    data-name="<?= esc($m['name']) ?>"
                                    data-stock="<?= $m['stock'] === null ? '' : esc($m['stock']) ?>"
                                >Perbarui</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<!-- Modal Update Stok -->
<div class="bc-modal" id="modal-edit-stock">
    <form class="bc-modal-card" method="post" action="">
        <?= csrf_field() ?>
        <h3 data-stock-title>Atur Stok</h3>
        <label>
            Jumlah stok awal (unit)
            <input type="number" name="stock" min="0" step="1" required>
        </label>
        <div class="bc-actions">
            <button type="submit" name="reset" value="1" class="bc-cancel" formnovalidate>Reset Belum Diatur</button>
            <button type="button" class="bc-cancel" data-modal-close>Batal</button>
            <button type="submit" class="btn-primary">Simpan</button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
