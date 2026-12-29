<?php
$this->setData([
    'topbarTitle'    => 'Laporan Penjualan',
    'topbarSubtitle' => 'Ringkasan dan riwayat transaksi penjualan',
]);
?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
    <?= view('partials/sales_report', [
        'introText'    => 'Laporan diambil dari transaksi kasir yang benar-benar tersimpan.',
        'actionUrl'    => site_url('admin/laporan'),
        'transactions' => $transactions,
        'cashiers'     => $cashiers,
        'totalRevenue' => $totalRevenue,
        'totalQty'     => $totalQty,
        'filters'      => $filters,
    ]) ?>
<?= $this->endSection() ?>
