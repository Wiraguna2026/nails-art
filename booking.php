<?php $isHome = $service === 'home'; $this->setVar('heading', $isHome ? 'Booking Home Service' : 'Booking Nail Art'); $this->setVar('back', 'dashboard'); ?>
<?= $this->extend('layouts/customer') ?>
<?= $this->section('content') ?>
<div class="box tinted mb-3">
    <?php if ($isHome): ?>
        <strong><i class="bi bi-house"></i> Orbit ke rumahmu</strong>
        <div class="small muted">Nail art di rumah · <?= esc($studio['city']) ?> (<?= esc($studio['areas']) ?>)</div>
    <?php else: ?>
        <strong>✦ <?= esc($studio['name']) ?></strong>
        <div class="small muted"><?= esc($studio['address']) ?><br>Sen–Jum <?= jam($studio['weekday_open']) ?>–<?= jam($studio['weekday_close']) ?> · Sab–Min <?= jam($studio['weekend_open']) ?>–<?= jam($studio['weekend_close']) ?></div>
    <?php endif ?>
</div>
<form id="bookingForm" method="post" action="<?= site_url('booking/' . $service) ?>" data-transport="<?= $isHome ? (int) $studio['transport'] : 0 ?>" data-slots="<?= site_url('jadwal') ?>">
    <?= csrf_field() ?>
    <div class="box mb-3">
        <label class="form-label" for="design_id">Desain yang dipilih</label>
        <select class="form-select mb-3" id="design_id" name="design_id">
            <?php foreach ($designs as $d): ?>
                <option value="<?= $d['id'] ?>" data-price="<?= $d['price'] ?>" data-name="<?= esc($d['name'], 'attr') ?>" <?= $selected === (int) $d['id'] ? 'selected' : '' ?>><?= esc($d['name']) ?> — <?= rupiah($d['price']) ?></option>
            <?php endforeach ?>
        </select>
        <div class="row g-2 mb-3">
            <div class="col-7"><label class="form-label" for="date">Tanggal</label><input class="form-control" type="date" id="date" name="date" value="<?= esc($date, 'attr') ?>" min="<?= $min ?>" max="<?= $max ?>" required></div>
            <div class="col-5"><label class="form-label" for="time">Jam (WIB)</label><select class="form-select" id="time" name="time" data-old="<?= esc(old('time') ?? '13:00', 'attr') ?>" required></select></div>
        </div>
        <label class="form-label" for="note">Catatan (opsional)</label>
        <textarea class="form-control" id="note" name="note" rows="2" maxlength="300" placeholder="Contoh: kuku pendek, bentuk almond"><?= esc(old('note') ?? '') ?></textarea>
    </div>
    <?php if ($isHome): ?>
        <div class="box mb-3">
            <label class="form-label" for="address">Alamat</label>
            <input class="form-control mb-2" id="address" name="address" maxlength="255" value="<?= esc(old('address') ?? $user['address'] ?? '', 'attr') ?>" required>
            <div class="map" aria-hidden="true"><i class="bi bi-geo-alt-fill"></i></div>
            <label class="form-label mt-2" for="phone">Nomor HP</label>
            <input class="form-control" type="tel" id="phone" name="phone" value="<?= esc(old('phone') ?? $user['phone'] ?? '', 'attr') ?>" required>
        </div>
    <?php endif ?>
    <div class="box tinted mb-2 small">
        <strong>Ringkasan booking</strong>
        <div class="line"><span>Nail art</span><strong id="sumPrice"></strong></div>
        <?php if ($isHome): ?><div class="line"><span>Biaya transport</span><strong><?= rupiah($studio['transport']) ?></strong></div><?php endif ?>
        <div class="line"><span>Estimasi total</span><strong id="sumTotal"></strong></div>
    </div>
    <p class="small muted">Pembayaran <?= $isHome ? 'di rumah' : 'di studio' ?> setelah layanan selesai.</p>
    <button type="button" class="btn btn-rose btn-lg w-100" id="review">Tinjau &amp; konfirmasi</button>
</form>
<?= $this->endSection() ?>
<?= $this->section('modals') ?>
<div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-header"><h2 class="modal-title" id="confirmTitle">Konfirmasi booking</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
            <div class="modal-body">
                <p>Periksa pesanan sebelum dikirim ke studio.</p>
                <div class="box tinted">
                    <div class="line"><span>Desain</span><strong id="cDesign"></strong></div>
                    <div class="line"><span>Jadwal</span><strong id="cWhen"></strong></div>
                    <div class="line"><span>Layanan</span><strong><?= $isHome ? 'Home service' : 'Di studio' ?></strong></div>
                    <div class="line"><span>Estimasi total</span><strong id="cTotal"></strong></div>
                </div>
            </div>
            <div class="modal-footer flex-column">
                <button class="btn btn-rose w-100" form="bookingForm">Ya, kirim booking</button>
                <button type="button" class="btn btn-ghost w-100" data-bs-dismiss="modal">Kembali periksa</button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
