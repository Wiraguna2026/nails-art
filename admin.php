<?= $this->extend('layouts/base') ?>
<?= $this->section('body') ?>
<?php $path = uri_string();
$menu = [['admin', 'grid', 'Dashboard'], ['admin/pesanan', 'file-earmark-text', 'Update status'], ['admin/desain', 'stars', 'Desain nails'], ['admin/laporan', 'bar-chart', 'Laporan'], ['admin/usaha', 'shop', 'Akun usaha']]; ?>
<div class="admin d-lg-flex">
    <aside class="offcanvas-lg offcanvas-start sidebar admin-side" tabindex="-1" id="adminMenu" aria-label="Menu admin">
        <div class="offcanvas-header d-lg-none"><button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="offcanvas" data-bs-target="#adminMenu" aria-label="Tutup"></button></div>
        <div class="offcanvas-body d-flex flex-column gap-2 p-3 h-100">
            <div class="d-flex align-items-center gap-2 mb-3 text-white">
                <span class="brand-mark light">✦</span>
                <div class="lh-sm"><div class="fw-bold fs-5">orbit nails.</div><small class="tiny">STUDIO CONSOLE</small></div>
            </div>
            <small class="side-label">RUANG KERJA</small>
            <?php foreach ($menu as [$url, $icon, $label]): ?>
                <a class="side-link plain <?= trim($path, '/') === $url ? 'active' : '' ?>" href="<?= site_url($url) ?>"><i class="bi bi-<?= $icon ?>"></i> <?= $label ?></a>
            <?php endforeach ?>
            <a class="side-card text-center mt-auto text-decoration-none" href="<?= site_url('katalog') ?>">↗ Lihat sisi pelanggan</a>
            <button class="side-link plain border-0 bg-transparent text-start" data-bs-toggle="modal" data-bs-target="#logoutModal"><i class="bi bi-box-arrow-right"></i> Keluar</button>
        </div>
    </aside>
    <div class="flex-grow-1 min-w-0">
        <header class="admin-top">
            <button class="icon-btn soft d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#adminMenu" aria-label="Menu"><i class="bi bi-list"></i></button>
            <div class="small"><span class="muted d-none d-sm-inline">Ruang admin <span class="mx-2">/</span></span><strong><?= esc($title) ?></strong></div>
            <div class="owner ms-auto"><strong><?= esc(studio()['name']) ?></strong><small>Owner / Admin</small></div>
        </header>
        <main class="p-3 p-lg-4">
            <?= view('partials/flash') ?>
            <?= $this->renderSection('content') ?>
        </main>
    </div>
</div>
<?= view('partials/logout') ?>
<?= $this->renderSection('modals') ?>
<?= $this->endSection() ?>
