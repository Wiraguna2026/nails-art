<?php foreach (['success' => 'success', 'error' => 'danger'] as $key => $type): ?>
    <?php if (session($key)): ?>
        <div class="alert alert-<?= $type ?> alert-dismissible fade show small" role="alert">
            <?= esc(session($key)) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    <?php endif ?>
<?php endforeach ?>
<?php if (session('errors')): ?>
    <div class="alert alert-danger small" role="alert">
        <?php foreach (session('errors') as $e): ?><div><?= esc($e) ?></div><?php endforeach ?>
    </div>
<?php endif ?>
