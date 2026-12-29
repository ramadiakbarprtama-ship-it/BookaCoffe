<?php
$this->setData(['topbarTitle' => 'Transaksi Kasir']);
?>
<?= $this->extend('layouts/kasir') ?>

<?= $this->section('content') ?>
<section class="page-intro">
    <h1>Transaksi Kasir</h1>
    <p>Buat transaksi penjualan pelanggan.</p>
</section>

<div class="two-column">
    <section class="dashboard-card">
        <h3>Detail Pesanan</h3>
        <form method="post" action="<?= site_url('kasir/cart/add') ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="redirect_to" value="/kasir/transaksi">

            <div class="form-row">
                <label for="menu_id">Nama Menu</label>
                <select id="menu_id" name="menu_id" required>
                    <option value="">Pilih menu</option>
                    <?php foreach ($menus as $m): ?>
                        <option value="<?= esc($m['id']) ?>">
                            <?= esc($m['name']) ?> - <?= esc(format_rupiah($m['price'])) ?>
                            <?= $m['stock'] !== null ? ' (Stok: ' . esc($m['stock']) . ')' : '' ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-row">
                <label for="qty">Jumlah</label>
                <input id="qty" type="number" name="qty" min="1" value="1" required>
            </div>

            <button type="submit" class="btn-primary">+ Tambahkan ke Pesanan</button>
        </form>

        <div class="cart-box">
            <h4>Daftar Pesanan</h4>
            <?php if (empty($cart)): ?>
                <p>Belum ada menu dalam pesanan.</p>
            <?php else: ?>
                <?php foreach ($cart as $item): ?>
                    <div class="cart-item">
                        <div>
                            <strong><?= esc($item['name']) ?></strong><br>
                            <small><?= esc(format_rupiah($item['price'])) ?> × <?= esc($item['qty']) ?> = <?= esc(format_rupiah($item['price'] * $item['qty'])) ?></small>
                        </div>
                        <div class="cart-controls">
                            <form method="post" action="<?= site_url('kasir/cart/update') ?>" class="inline-form">
                                <?= csrf_field() ?>
                                <input type="hidden" name="menu_id" value="<?= esc($item['menu_id']) ?>">
                                <input type="hidden" name="action" value="dec">
                                <button type="submit" class="btn-edit">-</button>
                            </form>
                            <span><?= esc($item['qty']) ?></span>
                            <form method="post" action="<?= site_url('kasir/cart/update') ?>" class="inline-form">
                                <?= csrf_field() ?>
                                <input type="hidden" name="menu_id" value="<?= esc($item['menu_id']) ?>">
                                <input type="hidden" name="action" value="inc">
                                <button type="submit" class="btn-edit">+</button>
                            </form>
                            <form method="post" action="<?= site_url('kasir/cart/remove') ?>" class="inline-form">
                                <?= csrf_field() ?>
                                <input type="hidden" name="menu_id" value="<?= esc($item['menu_id']) ?>">
                                <button type="submit" class="btn-delete">Hapus</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>

    <section class="dashboard-card">
        <h3>Pembayaran</h3>
        <form method="post" action="<?= site_url('kasir/transaksi/checkout') ?>">
            <?= csrf_field() ?>

            <div class="form-row">
                <label for="total_amount_value">Total</label>
                <input id="total_amount_value" data-total="<?= esc($total) ?>" value="<?= esc(format_rupiah($total)) ?>" readonly>
            </div>

            <div class="form-row">
                <label for="paid_amount">Uang Dibayar</label>
                <input id="paid_amount" type="number" name="paid_amount" min="0" value="<?= esc(old('paid_amount') ?? '') ?>" placeholder="Masukkan nominal" required>
            </div>

            <div class="form-row">
                <label for="change_display">Kembalian</label>
                <input id="change_display" value="Rp0" readonly>
            </div>

            <div class="form-row">
                <label for="payment_method">Metode Pembayaran</label>
                <select id="payment_method" name="payment_method">
                    <option value="Tunai" <?= old('payment_method') === 'Tunai' ? 'selected' : '' ?>>Tunai</option>
                    <option value="QRIS" <?= old('payment_method') === 'QRIS' ? 'selected' : '' ?>>QRIS</option>
                </select>
            </div>

            <button type="submit" class="btn-primary" <?= empty($cart) ? 'disabled' : '' ?>>Selesaikan Transaksi</button>
        </form>
    </section>
</div>
<?= $this->endSection() ?>
