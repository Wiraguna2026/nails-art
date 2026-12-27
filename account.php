<?php $this->setVar('heading', 'Akun saya'); ?>
<?= $this->extend('layouts/customer') ?>
<?= $this->section('content') ?>
<div class="box tinted mb-3"><strong class="fs-5">✦ <?= esc($user['name']) ?></strong><div class="small muted">Pelanggan Orbit Nails</div></div>
<form method="post" action="<?= site_url('akun') ?>">
    <?= csrf_field() ?>
    <div class="box mb-3">
        <h2 class="section-title">Profil</h2>
        <?php foreach ([['name', 'Nama lengkap', 'text'], ['email', 'Email', 'email'], ['phone', 'Nomor HP', 'tel']] as [$n, $label, $type]): ?>
            <label class="form-label" for="<?= $n ?>"><?= $label ?></label>
            <input class="form-control mb-2" type="<?= $type ?>" id="<?= $n ?>" name="<?= $n ?>" value="<?= esc(old($n) ?? $user[$n] ?? '', 'attr') ?>" required>
        <?php endforeach ?>
    </div>
    <div class="box mb-3">
        <h2 class="section-title">Alamat tersimpan</h2>
        <label class="form-label" for="address">Rumah</label>
        <input class="form-control" id="address" name="address" maxlength="255" value="<?= esc(old('address') ?? $user['address'] ?? '', 'attr') ?>">
    </div>
    <button class="btn btn-rose w-100 mb-3">Simpan profil</button>
</form>
<div class="box mb-3">
    <h2 class="section-title">Keamanan</h2>
    <button class="btn btn-ghost w-100" data-bs-toggle="modal" data-bs-target="#passwordModal">Ubah kata sandi</button>
</div>
<button class="btn btn-ghost w-100" data-bs-toggle="modal" data-bs-target="#logoutModal">Keluar dari akun</button>
<?= $this->endSection() ?>
<?= $this->section('modals') ?>
<div class="modal fade" id="passwordModal" tabindex="-1" aria-labelledby="pwTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <form class="modal-content" method="post" action="<?= site_url('akun/sandi') ?>">
            <?= csrf_field() ?>
            <div class="modal-header"><h2 class="modal-title" id="pwTitle">Ubah kata sandi</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
            <div class="modal-body">
                <label class="form-label" for="old_password">Kata sandi lama</label>
                <input class="form-control mb-2" type="password" id="old_password" name="old_password" required autocomplete="current-password">
                <label class="form-label" for="password">Kata sandi baru</label>
                <input class="form-control" type="password" id="password" name="password" required minlength="8" autocomplete="new-password">
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Batal</button><button class="btn btn-rose">Simpan</button></div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
