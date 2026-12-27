<?= $this->extend('layouts/customer') ?>
<?= $this->section('content') ?>
<div class="eyebrow">THE ORBIT COLLECTION</div>
<h1 class="display-title">Temukan gayamu.</h1>
<form class="d-flex gap-2 mb-3" action="<?= site_url('katalog') ?>" role="search">
    <input class="form-control" type="search" name="q" value="<?= esc($q, 'attr') ?>" placeholder="Cari nama atau gaya desain" aria-label="Cari desain">
    <button type="button" class="btn btn-wine" data-bs-toggle="modal" data-bs-target="#filterModal" aria-label="Filter"><i class="bi bi-filter"></i></button>
</form>
<div class="d-flex gap-2 mb-3 flex-wrap">
    <a class="chip <?= $category === '' ? 'active' : '' ?>" href="<?= site_url('katalog') ?>">Semua</a>
    <?php foreach (CATEGORIES as $c): ?>
        <a class="chip <?= $category === $c ? 'active' : '' ?>" href="<?= site_url('katalog') . '?kategori=' . $c ?>"><?= $c ?></a>
    <?php endforeach ?>
</div>
<div class="d-flex justify-content-between mb-2 small"><strong><?= count($designs) ?> desain</strong><span class="muted">Pilihan studio</span></div>
<div class="row g-3">
    <?php foreach ($designs as $d): ?>
        <div class="col-6">
            <a class="design-card" href="<?= site_url('desain/' . $d['id']) ?>">
                <img src="<?= design_image($d['image']) ?>" alt="<?= esc($d['name'], 'attr') ?>">
                <div class="p-2">
                    <div class="fw-semibold small"><?= esc($d['name']) ?></div>
                    <div class="tiny muted"><?= esc($d['category']) ?> · <?= $d['duration'] ?> mnt</div>
                    <div class="price small"><?= rupiah($d['price']) ?></div>
                </div>
            </a>
        </div>
    <?php endforeach ?>
</div>
<?php if ($q !== '' || $category !== ''): ?>
    <p class="muted small mt-3">Filter aktif: <?= esc(trim($category . ' ' . ($q !== '' ? '"' . $q . '"' : ''))) ?></p>
    <a class="btn btn-ghost w-100" href="<?= site_url('katalog') ?>">Reset filter</a>
<?php endif ?>
<?= $this->endSection() ?>
<?= $this->section('modals') ?>
<div class="modal fade" id="filterModal" tabindex="-1" aria-labelledby="filterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <form class="modal-content" action="<?= site_url('katalog') ?>">
            <div class="modal-header"><h2 class="modal-title" id="filterTitle">Filter katalog</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
            <div class="modal-body">
                <p>Cari atau pilih kategori desain.</p>
                <label class="form-label" for="fq">Kata kunci</label>
                <input class="form-control mb-3" id="fq" name="q" placeholder="French" value="<?= esc($q, 'attr') ?>">
                <label class="form-label" for="fk">Kategori</label>
                <select class="form-select" id="fk" name="kategori">
                    <option value="">Semua desain</option>
                    <?php foreach (CATEGORIES as $c): ?><option <?= $category === $c ? 'selected' : '' ?>><?= $c ?></option><?php endforeach ?>
                </select>
            </div>
            <div class="modal-footer"><a class="btn btn-ghost" href="<?= site_url('katalog') ?>">Semua desain</a><button class="btn btn-rose">Tampilkan</button></div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
