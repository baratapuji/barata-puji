<?= $this->extend('layouts/auth') ?>

<?= $this->section('isi') ?>
<div class="auth-card">
    <h2>Masuk</h2>
    <p class="subtitle">Sistem Pengelolaan Permintaan Pengembangan Aplikasi</p>

    <?php if (session('error')): ?>
        <div class="alert alert-danger d-flex align-items-start gap-2 mb-4">
            <i class="bi bi-exclamation-triangle-fill mt-1"></i>
            <div><?= esc(session('error')) ?></div>
        </div>
    <?php endif ?>

    <form method="post" action="<?= site_url('login') ?>" class="vstack gap-3">
        <?= csrf_field() ?>

        <div>
            <label class="form-label" for="username">Username</label>
            <div class="input-group-spa">
                <i class="bi bi-person"></i>
                <input class="form-control" id="username" name="username"
                       value="<?= esc(old('username')) ?>"
                       autocomplete="username" placeholder="Masukkan username" required autofocus>
            </div>
        </div>

        <div>
            <div class="d-flex justify-content-between align-items-center mb-1">
                <label class="form-label mb-0" for="password">Password</label>
            </div>
            <div class="input-group-spa">
                <i class="bi bi-lock"></i>
                <input class="form-control" type="password" id="password" name="password"
                       autocomplete="current-password" placeholder="Masukkan password" required>
            </div>
        </div>

        <button class="btn btn-primary w-100 mt-1 btn-icon justify-content-center">
            Masuk <i class="bi bi-arrow-right"></i>
        </button>
    </form>

    <p class="text-center mt-4 mb-0" style="font-size:.75rem;color:var(--spa-muted)">
        Khusus pegawai Diskominfo &amp; perangkat daerah Kab. Lampung Utara
    </p>
</div>
<?= $this->endSection() ?>