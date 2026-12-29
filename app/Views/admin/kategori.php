<?php
$this->setData([
    'topbarTitle'    => 'Manajemen Kategori',
    'topbarSubtitle' => 'Kelola kategori produk BookaCoffe',
]);
?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<section class="page-intro">
    <h1>Manajemen Kategori</h1>
    <p>Kelola kategori menu yang tersedia di BookaCoffe.</p>
</section>

<div class="stats-container">
    <div class="stat-card">
        <div class="stat-icon blue">▤</div>
        <div>
            <p>Total Kategori</p>
            <h2><?= esc(count($categories)) ?></h2>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green">☕</div>
        <div>
            <p>Total Menu</p>
            <h2><?= esc($totalMenus) ?></h2>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon purple">✓</div>
        <div>
            <p>Kategori Aktif</p>
            <h2><?= esc($activeCount) ?></h2>
        </div>
    </div>
</div>

<section class="dashboard-card section-gap">
    <div class="card-header">
        <div>
            <h3>Daftar Kategori</h3>
            <p>Daftar kategori produk saat ini</p>
        </div>
        <button class="btn-primary" type="button" data-modal-open="modal-add-category">+ Tambah Kategori</button>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th>Jumlah Menu</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($categories)): ?>
                    <tr>
                        <td colspan="6" class="empty-state">Belum ada kategori.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($categories as $idx => $cat): ?>
                        <tr>
                            <td><?= $idx + 1 ?></td>
                            <td><?= esc($cat['name']) ?></td>
                            <td><?= esc($cat['description'] ?: '-') ?></td>
                            <td><?= esc($cat['menu_count']) ?></td>
                            <td>
                                <?php if ($cat['menu_count'] > 0): ?>
                                    <span class="badge-success">Aktif</span>
                                <?php else: ?>
                                    <span class="badge-warning">Kosong</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <button
                                    type="button"
                                    class="btn-edit"
                                    data-edit-category
                                    data-action="<?= site_url('admin/kategori/update/' . $cat['id']) ?>"
                                    data-name="<?= esc($cat['name']) ?>"
                                    data-description="<?= esc($cat['description'] ?? '') ?>"
                                >Edit</button>
                                <form class="inline-form" method="post" action="<?= site_url('admin/kategori/delete/' . $cat['id']) ?>" onsubmit="return confirm('Hapus kategori ini?')">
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

<!-- Modal Tambah Kategori -->
<div class="bc-modal" id="modal-add-category">
    <form class="bc-modal-card" method="post" action="<?= site_url('admin/kategori/store') ?>">
        <?= csrf_field() ?>
        <h3>Tambah Kategori</h3>
        <label>
            Nama Kategori
            <input type="text" name="name" required>
        </label>
        <label>
            Deskripsi
            <input type="text" name="description" placeholder="Deskripsi singkat kategori">
        </label>
        <div class="bc-actions">
            <button type="button" class="bc-cancel" data-modal-close>Batal</button>
            <button type="submit" class="btn-primary">Simpan</button>
        </div>
    </form>
</div>

<!-- Modal Edit Kategori -->
<div class="bc-modal" id="modal-edit-category">
    <form class="bc-modal-card" method="post" action="">
        <?= csrf_field() ?>
        <h3>Edit Kategori</h3>
        <label>
            Nama Kategori
            <input type="text" name="name" required>
        </label>
        <label>
            Deskripsi
            <input type="text" name="description">
        </label>
        <div class="bc-actions">
            <button type="button" class="bc-cancel" data-modal-close>Batal</button>
            <button type="submit" class="btn-primary">Simpan</button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
