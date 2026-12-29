<?php
$this->setData([
    'topbarTitle'    => 'Dashboard',
    'topbarSubtitle' => 'Selamat datang, ' . (session()->get('user')['name'] ?? 'Owner BookaCoffe') . '!',
]);
?>
<?= $this->extend('layouts/owner') ?>

<?= $this->section('content') ?>
    <?= view('partials/dashboard_overview', [
        'summary'   => $summary,
        'reportUrl' => site_url('owner/laporan'),
    ]) ?>
<?= $this->endSection() ?>
