<?php $this->setVar('heading', 'Riwayat aktivitas'); ?>
<?= $this->extend('layouts/customer') ?>
<?= $this->section('content') ?>
<h2 class="display-title">Setiap set punya cerita.</h2>
<p class="muted small">Lihat kunjungan sebelumnya dan booking ulang.</p>
<?php if (! $orders): ?><div class="box muted small text-center">Belum ada riwayat.</div><?php endif ?>
<?php foreach ($orders as $o): ?>
    <div class="box mb-3">
        <div class="d-flex gap-3 mb-2">
            <img class="thumb lg" src="<?= design_image($o['image']) ?>" alt="">
            <div>
                <div class="fw-semibold"><?= esc($o['design_name']) ?></div>
                <small class="muted d-block"><?= tanggal($o['schedule_date']) ?> · <?= service_name($o['service']) ?></small>
                <div class="price small"><?= rupiah($o['total']) ?></div>
            </div>
        </div>
        <?= status_badge($o['status']) ?>
        <?php if ($o['status'] === 'ditolak' && $o['reject_reason']): ?><div class="small muted mt-1">Alasan: <?= esc($o['reject_reason']) ?></div><?php endif ?>
        <?php if (in_array($o['design_id'], $active)): ?>
            <a class="btn btn-ghost w-100 mt-2" href="<?= site_url('booking/' . $o['service']) . '?desain=' . $o['design_id'] ?>">Pesan lagi</a>
        <?php endif ?>
    </div>
<?php endforeach ?>
<?= $this->endSection() ?>
