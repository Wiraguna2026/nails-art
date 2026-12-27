<?php $this->setVar('heading', 'Detail desain'); $this->setVar('back', 'katalog'); ?>
<?= $this->extend('layouts/customer') ?>
<?= $this->section('content') ?>
<img class="detail-img" src="<?= design_image($design['image']) ?>" alt="<?= esc($design['name'], 'attr') ?>">
<div class="d-flex justify-content-between align-items-center my-3">
    <span class="chip active"><?= esc($design['category']) ?></span><small class="muted"><?= $design['duration'] ?> menit</small>
</div>
<h1 class="display-title"><?= esc($design['name']) ?></h1>
<div class="price fs-5 mb-3"><?= rupiah($design['price']) ?></div>
<p class="muted small"><?= esc($design['description']) ?></p>
<div class="box tinted mb-3"><strong class="small">Yang termasuk</strong><div class="small muted">Manikur dasar, gel polish, nail art &amp; top coat.</div></div>
<?php if (current_user()['role'] === 'customer'): ?>
    <a class="btn btn-ghost w-100 mb-3" href="<?= site_url('booking/home') . '?desain=' . $design['id'] ?>">Pilih home service</a>
    <a class="btn btn-rose btn-lg w-100" href="<?= site_url('booking/studio') . '?desain=' . $design['id'] ?>">Booking desain ini</a>
<?php endif ?>
<?= $this->endSection() ?>
