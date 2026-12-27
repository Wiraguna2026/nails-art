<div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <form class="modal-content" method="post" action="<?= site_url('logout') ?>">
            <?= csrf_field() ?>
            <div class="modal-header"><h2 class="modal-title" id="logoutTitle">Keluar dari akun?</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
            <div class="modal-body">Kamu akan kembali ke halaman masuk Orbit Nails.</div>
            <div class="modal-footer"><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Batal</button><button class="btn btn-rose">Ya, keluar</button></div>
        </form>
    </div>
</div>
