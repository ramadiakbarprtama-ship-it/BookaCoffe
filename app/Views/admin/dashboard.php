<?php
$this->setData([
    'topbarTitle'    => 'Dashboard',
    'topbarSubtitle' => 'Selamat datang kembali, ' . (session()->get('user')['name'] ?? 'Administrator') . '!',
]);
?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
    <?= view('partials/dashboard_overview', [
        'summary'   => $summary,
        'reportUrl' => site_url('admin/laporan'),
    ]) ?>
<?= $this->endSection() ?>
