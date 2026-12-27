<?= $this->extend('layouts/customer') ?>
<?= $this->section('content') ?>
<div class="eyebrow">SELAMAT DATANG KEMBALI</div>
<h1 class="display-title">Halo, <?= esc(explode(' ', $user['name'])[0]) ?>! ✦</h1>

<div class="promo">
    <?= view('partials/orbit_art') ?>
    <small>✦ KOLEKSI ORBIT</small>
    <h2>Pink Galaxy</h2>
    <p>Sentuhan bintang di ujung jari.</p>
    <a class="btn btn-light btn-sm rounded-pill px-3" href="<?= site_url('katalog') ?>">Jelajahi katalog →</a>
</div>

<div class="d-flex justify-content-between align-items-center my-3">
    <h2 class="section-title m-0">Pesanan aktif</h2>
    <?php if ($user['role'] === 'customer'): ?><a class="small fw-semibold link-rose" href="<?= site_url('riwayat') ?>">Lihat riwayat ›</a><?php endif ?>
</div>
<?php if (! $orders): ?>
    <div class="box text-center muted small">Belum ada pesanan aktif. Yuk pilih desain favoritmu.</div>
<?php endif ?>
<?php $steps = ['menunggu' => 'Diajukan', 'dikonfirmasi' => 'Dikonfirmasi', 'diproses' => 'Diproses', 'selesai' => 'Selesai'];
$hint = ['menunggu' => 'Studio akan meninjau permintaanmu.', 'dikonfirmasi' => 'Jadwalmu sudah dikunci. Sampai jumpa!', 'diproses' => 'Kukumu sedang dikerjakan.'];
foreach ($orders as $o): ?>
    <div class="box mb-3">
        <div class="d-flex gap-3 mb-2">
            <img class="thumb" src="<?= design_image($o['image']) ?>" alt="">
            <div>
                <small class="muted"><?= order_code($o['id']) ?></small>
                <div class="fw-semibold"><?= esc($o['design_name']) ?></div>
                <small class="muted"><?= tanggal($o['schedule_date'], true) ?> · <?= jam($o['schedule_time']) ?> WIB · <?= service_name($o['service']) ?></small>
            </div>
        </div>
        <?= status_badge($o['status']) ?>
        <ol class="stepper">
            <?php $now = array_search($o['status'], array_keys($steps), true);
            foreach (array_values($steps) as $i => $label): ?>
                <li class="<?= $i <= $now ? 'done' : '' ?>"><span><?= $i <= $now ? '✓' : '' ?></span><?= $label ?></li>
            <?php endforeach ?>
        </ol>
        <small class="muted"><?= $hint[$o['status']] ?></small>
    </div>
<?php endforeach ?>
<?php if ($user['role'] === 'customer'): ?>
    <div class="row g-2">
        <div class="col-6"><a class="btn btn-blush w-100 py-3" href="<?= site_url('booking/studio') ?>"><i class="bi bi-calendar3 me-1"></i> Booking studio</a></div>
        <div class="col-6"><a class="btn btn-blush w-100 py-3" href="<?= site_url('booking/home') ?>"><i class="bi bi-house me-1"></i> Home service</a></div>
    </div>
<?php endif ?>
<?= $this->endSection() ?>
