<?= $this->extend('layouts/base') ?>
<?= $this->section('body') ?>
<div class="phone">
    <div class="hero">
        <?= view('partials/orbit_art') ?>
        <div class="brand text-white"><span class="brand-mark light">✦</span> orbit nails.</div>
        <h1><?= $admin ? 'Studio<br>console.' : 'Kuku cantik,<br>seluas galaksi.' ?></h1>
        <p><?= $admin ? 'Ruang kerja pemilik dan admin studio.' : 'Nail art studio &amp; home service.' ?></p>
    </div>
    <main class="content">
        <h2 class="page-title"><?= $admin ? 'Masuk sebagai admin' : 'Masuk ke akun' ?></h2>
        <p class="muted"><?= $admin ? 'Gunakan akun usaha untuk mengelola studio.' : 'Halo lagi! Siap untuk set kuku berikutnya?' ?></p>
        <?= view('partials/flash') ?>
        <form method="post" action="<?= site_url($admin ? 'admin/login' : 'login') ?>">
            <?= csrf_field() ?>
            <label class="form-label" for="email">Email</label>
            <input class="form-control mb-3" type="email" id="email" name="email" value="<?= esc(old('email') ?? '', 'attr') ?>" placeholder="nama@email.com" required autocomplete="username">
            <label class="form-label" for="password">Kata sandi</label>
            <input class="form-control mb-3" type="password" id="password" name="password" placeholder="••••••••" required autocomplete="current-password">
            <button class="btn btn-rose btn-lg w-100"><?= $admin ? 'Masuk sebagai admin' : 'Masuk sebagai pelanggan' ?></button>
        </form>
        <?php if ($admin): ?>
            <p class="text-center mt-3 small"><a href="<?= site_url('login') ?>">← Kembali ke halaman pelanggan</a></p>
        <?php else: ?>
            <p class="text-center mt-3 small muted">Belum punya akun? <a class="fw-semibold ms-1" href="<?= site_url('daftar') ?>">Daftar</a></p>
            <hr>
            <a class="btn btn-ghost w-100" href="<?= site_url('admin/login') ?>">Masuk sebagai admin ↗</a>
        <?php endif ?>
    </main>
</div>
<?= $this->endSection() ?>
