<?php
$this->setData(['topbarTitle' => 'Katalog Menu']);
?>
<?= $this->extend('layouts/kasir') ?>

<?= $this->section('content') ?>
<section class="page-intro">
    <h1>Katalog Menu</h1>
    <p>Pilih menu yang dipesan pelanggan.</p>
</section>

<section class="dashboard-card section-gap">
    <div class="card-header">
        <div>
            <h3>Daftar Menu</h3>
            <p>Menu tersedia untuk transaksi</p>
        </div>
        <a href="<?= site_url('kasir/transaksi') ?>" class="btn-primary">
            Lanjut ke Transaksi (<?= esc($cartCount) ?>)
        </a>
    </div>

    <form method="get" action="<?= site_url('kasir/katalog') ?>" class="toolbar">
        <input type="search" name="q" placeholder="Cari menu..." value="<?= esc($filters['q']) ?>">
        <select name="category" aria-label="Filter kategori">
            <option value="">Semua Kategori</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= esc($cat['id']) ?>" <?= $filters['category'] === (string) $cat['id'] ? 'selected' : '' ?>>
                    <?= esc($cat['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn-primary">Filter</button>
        <?php if ($filters['q'] !== '' || $filters['category'] !== ''): ?>
            <a href="<?= site_url('kasir/katalog') ?>" class="btn-secondary">Reset</a>
        <?php endif; ?>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nama Menu</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($menus)): ?>
                    <tr>
                        <td colspan="5" class="empty-state">Menu tidak ditemukan.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($menus as $m): ?>
                        <?php $isSoldOut = $m['stock'] !== null && (int) $m['stock'] <= 0; ?>
                        <tr>
                            <td><?= esc($m['name']) ?></td>
                            <td><?= esc($m['category_name'] ?? '-') ?></td>
                            <td><?= esc(format_rupiah($m['price'])) ?></td>
                            <td>
                                <?php if ($m['stock'] === null): ?>
                                    <span class="badge-warning">Stok belum diatur</span>
                                <?php elseif ((int) $m['stock'] > 0): ?>
                                    <span class="badge-success"><?= esc($m['stock']) ?> tersedia</span>
                                <?php else: ?>
                                    <span class="badge-danger">Habis</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <form method="post" action="<?= site_url('kasir/cart/add') ?>" class="inline-form">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="menu_id" value="<?= esc($m['id']) ?>">
                                    <input type="hidden" name="qty" value="1">
                                    <input type="hidden" name="redirect_to" value="/kasir/katalog">
                                    <button type="submit" class="btn-primary btn-small" <?= $isSoldOut ? 'disabled' : '' ?>>Pilih</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?= $this->endSection() ?>
