<?= $this->extend('layouts/main') ?>

<?= $this->section('isi') ?>
<?php $galat = session('errors') ?? []; ?>
<h1 class="h4 mb-3"><?= esc($judul) ?></h1>

<form method="post" action="<?= $aksi ?>" enctype="multipart/form-data" class="card card-body" style="max-width: 720px">
    <?= csrf_field() ?>

    <div class="mb-3">
        <label class="form-label" for="judul">Judul</label>
        <input class="form-control <?= isset($galat['judul']) ? 'is-invalid' : '' ?>" id="judul" name="judul" maxlength="200" required value="<?= esc(old('judul', $data['judul'] ?? '')) ?>">
        <div class="invalid-feedback"><?= esc($galat['judul'] ?? '') ?></div>
    </div>

    <div class="mb-3">
        <label class="form-label" for="jenis">Jenis</label>
        <select class="form-select <?= isset($galat['jenis']) ? 'is-invalid' : '' ?>" id="jenis" name="jenis" required>
            <option value="">Pilih jenis</option>
            <?php foreach (\App\Domain\Jenis::DAFTAR as $j): ?>
                <option value="<?= esc($j) ?>" <?= old('jenis', $data['jenis'] ?? '') === $j ? 'selected' : '' ?>><?= esc(ucfirst(str_replace('_', ' ', $j))) ?></option>
            <?php endforeach ?>
        </select>
        <div class="invalid-feedback"><?= esc($galat['jenis'] ?? '') ?></div>
    </div>

    <div class="mb-3">
        <label class="form-label" for="deskripsi">Deskripsi kebutuhan</label>
        <textarea class="form-control <?= isset($galat['deskripsi']) ? 'is-invalid' : '' ?>" id="deskripsi" name="deskripsi" rows="5" required><?= esc(old('deskripsi', $data['deskripsi'] ?? '')) ?></textarea>
        <div class="invalid-feedback"><?= esc($galat['deskripsi'] ?? '') ?></div>
    </div>

    <div class="mb-3">
        <label class="form-label" for="target_tanggal">Target tanggal</label>
        <input type="date" class="form-control <?= isset($galat['target_tanggal']) ? 'is-invalid' : '' ?>" id="target_tanggal" name="target_tanggal" required value="<?= esc(old('target_tanggal', $data['target_tanggal'] ?? '')) ?>">
        <div class="invalid-feedback"><?= esc($galat['target_tanggal'] ?? '') ?></div>
    </div>

    <?php if (empty($data)): ?>
    <div class="mb-3">
        <label class="form-label" for="berkas">Lampiran pendukung (opsional)</label>
        <input type="file" class="form-control <?= isset($galat['berkas']) ? 'is-invalid' : '' ?>" id="berkas" name="berkas" accept=".pdf,.jpg,.jpeg,.png">
        <div class="form-text">PDF, JPG, atau PNG, maksimal 2 MB.</div>
        <div class="invalid-feedback"><?= esc($galat['berkas'] ?? '') ?></div>
    </div>
    <?php endif ?>

    <div class="d-flex gap-2">
        <button class="btn btn-primary">Simpan</button>
        <a class="btn btn-outline-secondary" href="<?= site_url('permintaan') ?>">Batal</a>
    </div>
</form>
<?= $this->endSection() ?>