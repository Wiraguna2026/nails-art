<?= $this->extend('layouts/base') ?>
<?= $this->section('body') ?>
<?php $user = current_user(); $isAdmin = $user['role'] === 'admin'; $path = uri_string();
$menu = [['dashboard', 'grid', 'Dashboard'], ['katalog', 'heart', 'Katalog nail art']];
if (! $isAdmin) {
    array_push($menu, ['booking/studio', 'calendar3', 'Booking Nail Art'], ['booking/home', 'house', 'Booking Home Service'], ['riwayat', 'clock-history', 'Riwayat aktivitas'], ['akun', 'person', 'Akun saya']);
} ?>
<div class="phone">
    <header class="topbar">
        <?php if (isset($back)): ?>
            <a class="icon-btn" href="<?= site_url($back) ?>" aria-label="Kembali"><i class="bi bi-chevron-left"></i></a>
        <?php else: ?>
            <button class="icon-btn" data-bs-toggle="offcanvas" data-bs-target="#menu" aria-label="Menu"><i class="bi bi-list"></i></button>
        <?php endif ?>
        <?php if (isset($heading)): ?>
            <h1 class="topbar-title"><?= esc($heading) ?></h1>
        <?php else: ?>
            <span class="brand"><span class="brand-mark">✦</span> orbit nails.</span>
            <a class="icon-btn soft ms-auto" href="<?= site_url('katalog') ?>" aria-label="Katalog"><i class="bi bi-heart"></i></a>
        <?php endif ?>
    </header>
    <main class="content">
        <?= view('partials/flash') ?>
        <?= $this->renderSection('content') ?>
    </main>
</div>

<div class="offcanvas offcanvas-start sidebar" tabindex="-1" id="menu" aria-label="Menu">
    <div class="offcanvas-header">
        <span class="brand text-white">✦ orbit nails.</span>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column gap-2">
        <div class="side-card"><strong><?= esc($user['name']) ?></strong><small><?= $isAdmin ? 'Pratinjau admin' : 'Akun pelanggan' ?></small></div>
        <small class="side-label">JELAJAHI ORBIT</small>
        <?php foreach ($menu as [$url, $icon, $label]): ?>
            <a class="side-link <?= $path === $url ? 'active' : '' ?>" href="<?= site_url($url) ?>"><i class="bi bi-<?= $icon ?>"></i> <?= $label ?></a>
        <?php endforeach ?>
        <a class="btn btn-blush mt-3" href="<?= site_url($isAdmin ? 'admin' : 'admin/login') ?>">Buka ruang admin ↗</a>
        <button class="btn btn-light" data-bs-toggle="modal" data-bs-target="#logoutModal">Keluar</button>
    </div>
</div>
<?= view('partials/logout') ?>
<?= $this->renderSection('modals') ?>
<?= $this->endSection() ?>
