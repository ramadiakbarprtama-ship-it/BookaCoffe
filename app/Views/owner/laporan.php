<?php
$this->setData([
    'topbarTitle'    => 'Laporan Penjualan',
    'topbarSubtitle' => 'Pemantauan laporan penjualan BookaCoffe',
]);
?>
<?= $this->extend('layouts/owner') ?>

<?= $this->section('content') ?>
    <?= view('partials/sales_report', [
        'introText'    => 'Laporan hanya untuk dilihat. Data berasal dari transaksi kasir yang benar-benar tersimpan.',
        'actionUrl'    => site_url('owner/laporan'),
        'transactions' => $transactions,
        'cashiers'     => $cashiers,
        'totalRevenue' => $totalRevenue,
        'totalQty'     => $totalQty,
        'filters'      => $filters,
    ]) ?>
<?= $this->endSection() ?>
