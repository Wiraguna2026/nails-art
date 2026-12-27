<?php $this->setVar('title', 'Desain nails'); ?>
<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="eyebrow">KOLEKSI ORBIT</div>
<h1 class="display-title mb-1">Kelola desain nails</h1>
<p class="muted">Tambahkan desain baru dan kelola koleksi yang ditampilkan kepada pelanggan.</p>
<div class="row g-3">
    <div class="col-xl-6"><form class="box" id="addForm" method="post" action="<?= site_url('admin/desain') ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <h2 class="section-title m-0">Tambah desain nails</h2>
        <p class="small muted">Lengkapi informasi desain sebelum dipublikasikan.</p>
        <label class="form-label" for="photo">Foto desain (JPG atau PNG, maks. 5 MB)</label>
        <input class="form-control mb-2" type="file" id="photo" name="photo" accept="image/jpeg,image/png" required>
        <label class="form-label" for="name">Nama desain</label>
        <input class="form-control mb-2" id="name" name="name" maxlength="80" placeholder="Starlight Glaze" value="<?= esc(old('name') ?? '', 'attr') ?>" required>
        <div class="row g-2 mb-2">
            <div class="col-6"><label class="form-label" for="category">Kategori</label><select class="form-select" id="category" name="category"><?php foreach (CATEGORIES as $c): ?><option <?= old('category') === $c ? 'selected' : '' ?>><?= $c ?></option><?php endforeach ?></select></div>
            <div class="col-6"><label class="form-label" for="price">Harga (Rp)</label><input class="form-control" type="number" min="1" id="price" name="price" placeholder="190000" value="<?= esc(old('price') ?? '', 'attr') ?>" required></div>
        </div>
        <label class="form-label" for="duration">Durasi (menit)</label>
        <input class="form-control mb-2" type="number" min="1" max="599" id="duration" name="duration" placeholder="90" value="<?= esc(old('duration') ?? '', 'attr') ?>" required>
        <label class="form-label" for="description">Deskripsi</label>
        <textarea class="form-control mb-3" id="description" name="description" maxlength="500" rows="2" placeholder="Gel warna lilac dengan aksen kilau bintang."><?= esc(old('description') ?? '') ?></textarea>
        <button type="button" class="btn btn-rose" id="publish">Tambahkan desain</button>
        <button type="reset" class="btn btn-ghost">Reset</button>
    </form></div>
    <div class="col-xl-6"><div class="box">
        <div class="d-flex justify-content-between"><h2 class="section-title">Daftar desain</h2><span class="status status-menunggu">Koleksi Orbit</span></div>
        <?php foreach ($designs as $d): ?>
            <div class="design-row">
                <img class="thumb" src="<?= design_image($d['image']) ?>" alt="">
                <div class="flex-grow-1 min-w-0"><div class="fw-semibold"><?= esc($d['name']) ?></div><small class="muted"><?= esc($d['category']) ?> · <?= $d['duration'] ?> menit</small></div>
                <strong class="small"><?= rupiah($d['price']) ?></strong>
                <button class="btn btn-ghost btn-sm" data-bs-toggle="modal" data-bs-target="#editModal" data-design="<?= esc(json_encode(array_intersect_key($d, array_flip(['id', 'name', 'category', 'price', 'duration', 'description']))), 'attr') ?>">Edit</button>
                <button class="btn btn-blush btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal" data-design="<?= esc(json_encode(['id' => $d['id'], 'name' => $d['name']]), 'attr') ?>">Hapus</button>
            </div>
        <?php endforeach ?>
    </div></div>
</div>
<?= $this->endSection() ?>
<?= $this->section('modals') ?>
<?php $close = '<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>'; ?>
<div class="modal fade" id="publishModal" tabindex="-1" aria-label="Publikasikan desain" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm"><div class="modal-content">
        <div class="modal-header"><h2 class="modal-title">Publikasikan desain?</h2><?= $close ?></div>
        <div class="modal-body"><strong id="publishName"></strong> akan ditambahkan ke katalog.</div>
        <div class="modal-footer"><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Batal</button><button class="btn btn-rose" form="addForm">Publikasikan</button></div>
    </div></div>
</div>
<div class="modal fade" id="editModal" tabindex="-1" aria-label="Edit desain" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><form class="modal-content" method="post" enctype="multipart/form-data" data-action="<?= site_url('admin/desain') ?>">
        <?= csrf_field() ?>
        <div class="modal-header"><h2 class="modal-title">Edit desain</h2><?= $close ?></div>
        <div class="modal-body">
            <label class="form-label" for="e_name">Nama desain</label><input class="form-control mb-2" id="e_name" name="name" maxlength="80" required>
            <label class="form-label" for="e_category">Kategori</label><select class="form-select mb-2" id="e_category" name="category"><?php foreach (CATEGORIES as $c): ?><option><?= $c ?></option><?php endforeach ?></select>
            <label class="form-label" for="e_price">Harga (Rp)</label><input class="form-control mb-2" type="number" min="1" id="e_price" name="price" required>
            <label class="form-label" for="e_duration">Durasi (menit)</label><input class="form-control mb-2" type="number" min="1" max="599" id="e_duration" name="duration" required>
            <label class="form-label" for="e_description">Deskripsi</label><textarea class="form-control mb-2" id="e_description" name="description" maxlength="500" rows="2"></textarea>
            <label class="form-label" for="e_photo">Ganti foto (opsional)</label><input class="form-control" type="file" id="e_photo" name="photo" accept="image/jpeg,image/png">
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Batal</button><button class="btn btn-rose">Simpan desain</button></div>
    </form></div>
</div>
<div class="modal fade" id="deleteModal" tabindex="-1" aria-label="Hapus desain" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm"><form class="modal-content" method="post" data-action="<?= site_url('admin/desain') ?>" data-suffix="hapus">
        <?= csrf_field() ?>
        <div class="modal-header"><h2 class="modal-title">Hapus <span data-f="name"></span>?</h2><?= $close ?></div>
        <div class="modal-body">Desain akan dihapus dari katalog. Riwayat pesanan tetap tersimpan.</div>
        <div class="modal-footer"><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Batal</button><button class="btn btn-rose">Hapus desain</button></div>
    </form></div>
</div>
<?= $this->endSection() ?>
