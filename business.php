<?php $this->setVar('title', 'Akun usaha'); ?>
<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php $field = static fn (string $n, string $label, string $type = 'text') => '<label class="form-label" for="' . $n . '">' . $label . '</label><input class="form-control mb-2" type="' . $type . '" id="' . $n . '" name="' . $n . '" value="' . esc(old($n) ?? $s[$n] ?? '', 'attr') . '" required>'; ?>
<div class="eyebrow">PENGATURAN STUDIO</div>
<h1 class="display-title mb-1">Akun usaha</h1>
<p class="muted">Atur profil studio, jam operasional, dan cakupan home service.</p>
<form method="post" action="<?= site_url('admin/usaha') ?>">
    <?= csrf_field() ?>
    <div class="row g-3">
        <div class="col-xl-6"><div class="box h-100">
            <h2 class="section-title">Profil usaha</h2>
            <div class="box tinted mb-3"><strong>✦ <?= esc($s['name']) ?></strong></div>
            <?= $field('name', 'Nama usaha') . $field('email', 'Email usaha', 'email') . $field('whatsapp', 'Nomor WhatsApp', 'tel') . $field('address', 'Alamat studio') ?>
        </div></div>
        <div class="col-xl-6"><div class="box">
            <h2 class="section-title">Jam operasional</h2>
            <div class="row g-2">
                <div class="col-6"><?= $field('weekday_open', 'Buka Senin–Jumat', 'time') ?></div><div class="col-6"><?= $field('weekday_close', 'Jam tutup', 'time') ?></div>
                <div class="col-6"><?= $field('weekend_open', 'Buka Sabtu–Minggu', 'time') ?></div><div class="col-6"><?= $field('weekend_close', 'Jam tutup', 'time') ?></div>
            </div>
        </div></div>
        <div class="col-12"><div class="box">
            <h2 class="section-title">Area layanan</h2>
            <div class="d-flex gap-2 flex-wrap mb-2"><?php foreach (array_filter(array_map('trim', explode(',', $s['areas']))) as $a): ?><span class="chip"><?= esc($a) ?></span><?php endforeach ?></div>
            <?= $field('areas', 'Daftar area (pisahkan dengan koma)') ?>
            <div class="row g-2"><div class="col-md-6"><?= $field('city', 'Kota layanan') ?></div><div class="col-md-6"><?= $field('transport', 'Transport flat (Rp)', 'number') ?></div></div>
        </div></div>
    </div>
    <button class="btn btn-rose mt-3">Simpan pengaturan</button>
    <button type="button" class="btn btn-ghost mt-3" data-bs-toggle="modal" data-bs-target="#logoutModal">Keluar dari akun</button>
</form>
<?= $this->endSection() ?>
