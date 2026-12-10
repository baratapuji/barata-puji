<?= $this->extend('layouts/main') ?>

<?= $this->section('isi') ?>
<div class="mb-4 mx-auto w-100" style="max-width: 42rem;">
    <h1 class="spa-page-title"><?= esc($judul) ?></h1>
    <p class="spa-page-sub">Lengkapi detail kebutuhan aplikasi di bawah ini.</p>
</div>

<form method="post" action="<?= esc($aksi) ?>" enctype="multipart/form-data" class="card card-body mx-auto w-100 d-flex flex-column gap-3" style="max-width: 42rem;">
    <?= csrf_field() ?>

    <div>
        <label class="form-label" for="judul">Judul Permintaan <span class="text-danger">*</span></label>
        <input class="form-control <?= session('errors.judul') ? 'is-invalid' : '' ?>" id="judul" name="judul" maxlength="200" required value="<?= esc(old('judul', $data['judul'] ?? '')) ?>" placeholder="Contoh: Aplikasi Antrean Layanan Kecamatan">
        <?php if (session('errors.judul')): ?><div class="invalid-feedback"><?= esc(session('errors.judul')) ?></div><?php endif ?>
    </div>

    <div>
        <label class="form-label" for="jenis">Jenis Permintaan <span class="text-danger">*</span></label>
        <select class="form-select <?= session('errors.jenis') ? 'is-invalid' : '' ?>" id="jenis" name="jenis" required>
            <option value="">Pilih jenis</option>
            <?php foreach (\App\Domain\Jenis::DAFTAR as $j): ?>
                <option value="<?= esc($j) ?>" <?= old('jenis', $data['jenis'] ?? '') === $j ? 'selected' : '' ?>><?= esc(label_jenis($j)) ?></option>
            <?php endforeach ?>
        </select>
        <?php if (session('errors.jenis')): ?><div class="invalid-feedback"><?= esc(session('errors.jenis')) ?></div><?php endif ?>
    </div>

    <div>
        <label class="form-label" for="deskripsi">Deskripsi Kebutuhan <span class="text-danger">*</span></label>
        <textarea class="form-control <?= session('errors.deskripsi') ? 'is-invalid' : '' ?>" id="deskripsi" name="deskripsi" rows="5" required placeholder="Jelaskan masalah yang dihadapi dan fitur yang dibutuhkan..."><?= esc(old('deskripsi', $data['deskripsi'] ?? '')) ?></textarea>
        <?php if (session('errors.deskripsi')): ?><div class="invalid-feedback"><?= esc(session('errors.deskripsi')) ?></div><?php endif ?>
    </div>

    <div>
        <label class="form-label" for="target_tanggal">Target Tanggal Selesai <span class="text-danger">*</span></label>
        <input type="date" class="form-control <?= session('errors.target_tanggal') ? 'is-invalid' : '' ?>" id="target_tanggal" name="target_tanggal" required value="<?= esc(old('target_tanggal', $data['target_tanggal'] ?? '')) ?>">
        <?php if (session('errors.target_tanggal')): ?><div class="invalid-feedback"><?= esc(session('errors.target_tanggal')) ?></div><?php endif ?>
    </div>

    <?php if (empty($data)): ?>
    <div>
        <label class="form-label" for="berkas">Lampiran Pendukung <span class="text-muted">(Opsional)</span></label>
        <input type="file" class="form-control <?= session('errors.berkas') ? 'is-invalid' : '' ?>" id="berkas" name="berkas" accept=".pdf,.jpg,.jpeg,.png">
        <p class="hint mt-1" style="font-size: 0.75rem; color: var(--spa-muted);">Format: PDF, JPG, atau PNG. Maksimal 2 MB.</p>
        <?php if (session('errors.berkas')): ?><div class="invalid-feedback"><?= esc(session('errors.berkas')) ?></div><?php endif ?>
    </div>
    <?php endif ?>

    <div class="d-flex gap-2 mt-3">
        <button type="submit" class="btn btn-primary">Simpan Permintaan</button>
        <a class="btn btn-light" href="<?= site_url('permintaan') ?>">Batal</a>
    </div>
</form>
<?= $this->endSection() ?>