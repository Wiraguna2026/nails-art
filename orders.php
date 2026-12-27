<?php $this->setVar('title', 'Update status'); ?>
<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="eyebrow">PESANAN KLIEN</div>
<h1 class="display-title mb-1">Update status</h1>
<p class="muted">Pantau seluruh pesanan dan perbarui progres layanan.</p>
<div class="box">
    <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
        <div><h2 class="section-title m-0">Daftar pesanan</h2><small class="muted">Catatan pesanan studio dan home service</small></div>
        <form class="d-flex flex-wrap gap-2 align-self-center" action="<?= site_url('admin/pesanan') ?>">
            <input class="form-control form-control-sm w-auto" type="search" name="q" value="<?= esc($q, 'attr') ?>" placeholder="Cari nama, desain, ID" aria-label="Cari pesanan">
            <select class="form-select form-select-sm w-auto" name="status" aria-label="Filter status">
                <option value="">Semua pesanan</option>
                <?php foreach (STATUSES as $k => $v): ?><option value="<?= $k ?>" <?= $status === $k ? 'selected' : '' ?>><?= $v ?></option><?php endforeach ?>
            </select>
            <button class="btn btn-blush btn-sm"><i class="bi bi-search"></i> Cari</button>
        </form>
    </div>
    <?= view('partials/order_table', ['orders' => $orders, 'mode' => 'list']) ?>
    <?= $pager->only(['q', 'status'])->links('default', 'orbit') ?>
</div>
<?= $this->endSection() ?>
<?= $this->section('modals') ?><?= view('partials/order_modals', ['mode' => 'list']) ?><?= $this->endSection() ?>
