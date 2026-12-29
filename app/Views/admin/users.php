<?php
$this->setData([
    'topbarTitle'    => 'Data Pengguna',
    'topbarSubtitle' => 'Kelola akun Admin, Kasir, dan Owner',
]);
$currentUserId = (int) (session()->get('user')['id'] ?? 0);
?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<section class="page-intro">
    <h1>Data Pengguna</h1>
    <p>Data akun untuk tiga peran website: Admin, Kasir, dan Owner.</p>
</section>

<div class="stats-container">
    <div class="stat-card">
        <div class="stat-icon blue">♙</div>
        <div>
            <p>Total Pengguna</p>
            <h2><?= esc($totalUsers) ?></h2>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green">✓</div>
        <div>
            <p>Akun Aktif</p>
            <h2><?= esc($activeUsers) ?></h2>
        </div>
    </div>
</div>

<section class="dashboard-card section-gap">
    <div class="card-header">
        <div>
            <h3>Daftar Pengguna</h3>
            <p>Informasi akun yang terdaftar</p>
        </div>
        <button class="btn-primary" type="button" data-modal-open="modal-add-user">+ Tambah Pengguna</button>
    </div>

    <form method="get" action="<?= site_url('admin/users') ?>" class="toolbar">
        <input type="search" name="q" placeholder="Cari nama pengguna..." value="<?= esc($filters['q']) ?>">
        <select name="role" aria-label="Filter peran">
            <option value="">Semua Peran</option>
            <option value="admin" <?= strtolower($filters['role']) === 'admin' ? 'selected' : '' ?>>Admin</option>
            <option value="kasir" <?= strtolower($filters['role']) === 'kasir' ? 'selected' : '' ?>>Kasir</option>
            <option value="owner" <?= strtolower($filters['role']) === 'owner' ? 'selected' : '' ?>>Owner</option>
        </select>
        <button type="submit" class="btn-primary">Filter</button>
        <?php if ($filters['q'] !== '' || $filters['role'] !== ''): ?>
            <a href="<?= site_url('admin/users') ?>" class="btn-secondary">Reset</a>
        <?php endif; ?>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Peran</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($users)): ?>
                    <tr>
                        <td colspan="6" class="empty-state">Pengguna tidak ditemukan.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($users as $idx => $u): ?>
                        <tr>
                            <td><?= $idx + 1 ?></td>
                            <td><?= esc($u['name']) ?></td>
                            <td><?= esc($u['username']) ?></td>
                            <td><?= esc(ucfirst($u['role'])) ?></td>
                            <td>
                                <?php if ((int) $u['is_active'] === 1): ?>
                                    <span class="badge-success">Aktif</span>
                                <?php else: ?>
                                    <span class="badge-danger">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <button
                                    type="button"
                                    class="btn-edit"
                                    data-edit-user
                                    data-action="<?= site_url('admin/users/update/' . $u['id']) ?>"
                                    data-name="<?= esc($u['name']) ?>"
                                    data-username="<?= esc($u['username']) ?>"
                                    data-role="<?= esc($u['role']) ?>"
                                >Edit</button>
                                <?php if ((int) $u['id'] !== $currentUserId): ?>
                                    <form class="inline-form" method="post" action="<?= site_url('admin/users/delete/' . $u['id']) ?>" onsubmit="return confirm('Hapus pengguna ini?')">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn-delete">Hapus</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<!-- Modal Tambah Pengguna -->
<div class="bc-modal" id="modal-add-user">
    <form class="bc-modal-card" method="post" action="<?= site_url('admin/users/store') ?>">
        <?= csrf_field() ?>
        <h3>Tambah Pengguna</h3>
        <label>
            Nama
            <input type="text" name="name" required>
        </label>
        <label>
            Username
            <input type="text" name="username" required>
        </label>
        <label>
            Password
            <input type="password" name="password" required>
        </label>
        <label>
            Peran
            <select name="role" required>
                <option value="admin">Admin</option>
                <option value="kasir">Kasir</option>
                <option value="owner">Owner</option>
            </select>
        </label>
        <div class="bc-actions">
            <button type="button" class="bc-cancel" data-modal-close>Batal</button>
            <button type="submit" class="btn-primary">Simpan</button>
        </div>
    </form>
</div>

<!-- Modal Edit Pengguna -->
<div class="bc-modal" id="modal-edit-user">
    <form class="bc-modal-card" method="post" action="">
        <?= csrf_field() ?>
        <h3>Edit Pengguna</h3>
        <label>
            Nama
            <input type="text" name="name" required>
        </label>
        <label>
            Username
            <input type="text" name="username" required>
        </label>
        <label>
            Password baru (kosongkan jika tidak diubah)
            <input type="password" name="password">
        </label>
        <label>
            Peran
            <select name="role" required>
                <option value="admin">Admin</option>
                <option value="kasir">Kasir</option>
                <option value="owner">Owner</option>
            </select>
        </label>
        <div class="bc-actions">
            <button type="button" class="bc-cancel" data-modal-close>Batal</button>
            <button type="submit" class="btn-primary">Simpan</button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
