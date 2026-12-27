<?php $this->setVar('title', 'Laporan'); ?>
<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="eyebrow">PERFORMA STUDIO</div>
<h1 class="display-title mb-1">Laporan usaha</h1>
<p class="muted">Pantau pendapatan dan desain favorit berdasarkan periode.</p>
<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <form class="d-flex align-items-center gap-2" action="<?= site_url('admin/laporan') ?>">
        <label class="fw-semibold small" for="periode">Periode:</label>
        <select class="form-select w-auto" id="periode" name="periode" data-autosubmit>
            <?php foreach ($months as $m): ?><option value="<?= $m ?>" <?= $m === $period ? 'selected' : '' ?>><?= month_name($m) ?></option><?php endforeach ?>
        </select>
    </form>
    <button class="btn btn-rose" data-bs-toggle="modal" data-bs-target="#exportModal">↓ Ekspor laporan</button>
</div>
<div class="row g-3 mb-3">
    <div class="col-md-4"><div class="box tinted stat"><small class="fw-semibold">Pendapatan</small><div class="stat-value"><?= rupiah($now['total']) ?></div><small class="muted"><?= $growth === null ? 'Belum ada data pembanding' : ($growth >= 0 ? '+' : '') . $growth . '% dibanding periode sebelumnya' ?></small></div></div>
    <div class="col-md-4"><div class="box stat"><small class="fw-semibold">Jumlah pesanan</small><div class="stat-value"><?= $now['count'] ?></div><small class="muted">Selesai · studio &amp; home service</small></div></div>
    <div class="col-md-4"><div class="box stat"><small class="fw-semibold">Desain terlaris</small><div class="stat-value"><?= esc($top[0]['design_name'] ?? '-') ?></div><small class="muted"><?= (int) ($top[0]['jumlah'] ?? 0) ?> pesanan</small></div></div>
</div>
<div class="row g-3">
    <div class="col-xl-8"><div class="box h-100">
        <h2 class="section-title m-0">Pendapatan mingguan</h2><small class="muted"><?= month_name($period) ?> · Dalam rupiah</small>
        <?php $max = max(1, max($weeks)); ?>
        <div class="bars tall">
            <?php foreach ($weeks as $w => $v): ?>
                <div class="bar-col"><small><?= rupiah($v) ?></small><div class="bar <?= $v === $max ? 'peak' : '' ?>" style="height:<?= round($v / $max * 150) ?>px"></div><small class="muted">Pekan <?= $w ?></small></div>
            <?php endforeach ?>
        </div>
    </div></div>
    <div class="col-xl-4"><div class="box h-100">
        <h2 class="section-title m-0">Desain terlaris</h2><small class="muted">Peringkat berdasarkan jumlah pesanan · <?= month_name($period) ?></small>
        <?php foreach ($top as $i => $t): ?>
            <div class="design-row"><strong class="link-rose small"><?= sprintf('%02d', $i + 1) ?></strong><img class="thumb sm" src="<?= design_image($t['image']) ?>" alt=""><strong class="small flex-grow-1"><?= esc($t['design_name']) ?></strong><span class="status status-menunggu-soft"><?= $t['jumlah'] ?> pesanan</span></div>
        <?php endforeach ?>
    </div></div>
</div>
<?= $this->endSection() ?>
<?= $this->section('modals') ?>
<div class="modal fade" id="exportModal" tabindex="-1" aria-label="Ekspor laporan" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm"><div class="modal-content">
        <div class="modal-header"><h2 class="modal-title">Ekspor laporan</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
        <div class="modal-body"><p>Simpan salinan laporan untuk periode yang dipilih.</p><div class="box tinted"><div class="line"><span>Periode</span><strong><?= month_name($period) ?></strong></div><div class="line"><span>Format</span><strong>CSV</strong></div></div></div>
        <div class="modal-footer"><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Batal</button><a class="btn btn-rose" href="<?= site_url('admin/laporan/ekspor') . '?periode=' . $period ?>">Ekspor CSV</a></div>
    </div></div>
</div>
<?= $this->endSection() ?>
