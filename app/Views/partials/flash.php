<?php if (session()->getFlashdata('success')): ?>
    <div class="alert-box alert-success" role="status">
        <span><?= esc(session()->getFlashdata('success')) ?></span>
        <button type="button" class="alert-close" aria-label="Tutup">&times;</button>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert-box alert-error" role="alert">
        <span><?= esc(session()->getFlashdata('error')) ?></span>
        <button type="button" class="alert-close" aria-label="Tutup">&times;</button>
    </div>
<?php endif; ?>
