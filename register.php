<?= $this->extend('layouts/base') ?>
<?= $this->section('body') ?>
<div class="phone">
    <div class="hero">
        <?= view('partials/orbit_art') ?>
        <div class="brand text-white"><span class="brand-mark light">✦</span> orbit nails.</div>
        <h1>Mulai orbitmu.</h1>
        <p>Buat akun untuk booking nail art.</p>
    </div>
    <main class="content">
        <h2 class="page-title">Daftar akun</h2>
        <p class="muted">Isi data di bawah untuk mulai booking.</p>
        <?= view('partials/flash') ?>
        <form method="post" action="<?= site_url('daftar') ?>">
            <?= csrf_field() ?>
            <?php foreach ([['name', 'Nama lengkap', 'text', 'Nadia Putri', 'name'], ['email', 'Email', 'email', 'nama@email.com', 'email'], ['phone', 'Nomor HP', 'tel', '0812 3456 7890', 'tel'], ['password', 'Kata sandi', 'password', 'Minimal 8 karakter', 'new-password']] as [$n, $label, $type, $ph, $ac]): ?>
                <label class="form-label" for="<?= $n ?>"><?= $label ?></label>
                <input class="form-control mb-3" type="<?= $type ?>" id="<?= $n ?>" name="<?= $n ?>" placeholder="<?= $ph ?>" autocomplete="<?= $ac ?>" required <?= $type === 'password' ? 'minlength="8"' : 'value="' . esc(old($n) ?? '', 'attr') . '"' ?>>
            <?php endforeach ?>
            <button class="btn btn-rose btn-lg w-100">Buat akun</button>
        </form>
        <p class="text-center mt-3 small muted">Sudah punya akun? <a class="fw-semibold ms-1" href="<?= site_url('login') ?>">Masuk</a></p>
    </main>
</div>
<?= $this->endSection() ?>
