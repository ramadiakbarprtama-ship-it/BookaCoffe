<?php
$this->setData([
    'topbarTitle'    => 'Manajemen Menu',
    'topbarSubtitle' => 'Kelola daftar menu BookaCoffe',
]);
?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<section class="welcome-section">
    <h2>Daftar Menu Minuman</h2>
    <p>Tambah, ubah, dan kelola menu minuman coffee shop.</p>
</section>

<section class="stats-container">
    <div class="stat-card">
        <div class="stat-icon blue">☕</div>
        <div>
            <p>Total Menu</p>
            <h2><?= esc($stats['total']) ?></h2>
            <span>Seluruh menu</span>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon green">✓</div>
        <div>
            <p>Menu Aktif</p>
            <h2><?= esc($stats['active']) ?></h2>
            <span>Stok lebih dari 0</span>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon orange">!</div>
        <div>
            <p>Menu Habis</p>
            <h2><?= esc($stats['sold_out']) ?></h2>
            <span>Tidak tersedia</span>
        </div>
    </div>
</section>

<section class="dashboard-card menu-management">
    <div class="menu-toolbar">
        <div>
            <h3>Data Menu</h3>
            <p>Daftar seluruh produk BookaCoffe</p>
        </div>
        <button class="btn-primary" type="button" data-modal-open="modal-add-menu">+ Tambah Menu</button>
    </div>

    <form method="get" action="<?= site_url('admin/menu') ?>" class="menu-filter">
        <input type="text" name="q" placeholder="Cari nama menu..." value="<?= esc($filters['q']) ?>">

        <select name="category" aria-label="Filter kategori">
            <option value="">Semua Kategori</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= esc($cat['id']) ?>" <?= $filters['category'] === (string) $cat['id'] ? 'selected' : '' ?>>
                    <?= esc($cat['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <select name="status" aria-label="Filter status">
            <option value="">Semua Status</option>
            <option value="Aktif" <?= $filters['status'] === 'Aktif' ? 'selected' : '' ?>>Aktif</option>
            <option value="Habis" <?= $filters['status'] === 'Habis' ? 'selected' : '' ?>>Habis</option>
            <option value="Belum diatur" <?= $filters['status'] === 'Belum diatur' ? 'selected' : '' ?>>Belum diatur</option>
        </select>

        <button type="submit" class="btn-primary">Filter</button>
        <?php if ($filters['q'] !== '' || $filters['category'] !== '' || $filters['status'] !== ''): ?>
            <a href="<?= site_url('admin/menu') ?>" class="btn-secondary">Reset</a>
        <?php endif; ?>
    </form>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Menu</th>
                    <th>Kategori</th>
                    <th>Harga</th>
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
                            <td><?= esc(format_rupiah($m['price'])) ?></td>
                            <td>
                                <?php if ($m['stock'] === null): ?>
                                    <span class="badge-warning">Belum diatur</span>
                                <?php elseif ((int) $m['stock'] > 0): ?>
                                    <span class="badge-success">Aktif</span>
                                <?php else: ?>
                                    <span class="badge-danger">Habis</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <button
                                    type="button"
                                    class="btn-edit"
                                    data-edit-menu
                                    data-action="<?= site_url('admin/menu/update/' . $m['id']) ?>"
                                    data-name="<?= esc($m['name']) ?>"
                                    data-category-id="<?= esc($m['category_id']) ?>"
                                    data-price="<?= esc($m['price']) ?>"
                                >Edit</button>
                                <form class="inline-form" method="post" action="<?= site_url('admin/menu/delete/' . $m['id']) ?>" onsubmit="return confirm('Hapus menu ini?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn-delete">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<!-- Modal Tambah Menu -->
<div class="bc-modal" id="modal-add-menu">
    <form class="bc-modal-card" method="post" action="<?= site_url('admin/menu/store') ?>">
        <?= csrf_field() ?>
        <h3>Tambah Menu</h3>
        <label>
            Nama Menu
            <input type="text" name="name" required>
        </label>
        <label>
            Kategori
            <select name="category_id" required>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= esc($cat['id']) ?>"><?= esc($cat['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>
            Harga
            <input type="number" name="price" min="0" required>
        </label>
        <div class="bc-actions">
            <button type="button" class="bc-cancel" data-modal-close>Batal</button>
            <button type="submit" class="btn-primary">Simpan</button>
        </div>
    </form>
</div>

<!-- Modal Edit Menu -->
<div class="bc-modal" id="modal-edit-menu">
    <form class="bc-modal-card" method="post" action="">
        <?= csrf_field() ?>
        <h3>Edit Menu</h3>
        <label>
            Nama Menu
            <input type="text" name="name" required>
        </label>
        <label>
            Kategori
            <select name="category_id" required>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= esc($cat['id']) ?>"><?= esc($cat['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>
            Harga
            <input type="number" name="price" min="0" required>
        </label>
        <div class="bc-actions">
            <button type="button" class="bc-cancel" data-modal-close>Batal</button>
            <button type="submit" class="btn-primary">Simpan</button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
