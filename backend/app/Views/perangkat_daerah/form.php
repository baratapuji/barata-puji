<?= $this->extend('layouts/main') ?>

<?= $this->section('isi') ?>
<div class="mb-4">
    <h1 class="spa-page-title"><?= esc($judul) ?></h1>
</div>

<form method="post" action="<?= esc($aksi) ?>" class="card card-body d-flex flex-column gap-3" style="max-width: 42rem;">
    <?= csrf_field() ?>

    <div>
        <label class="form-label" for="nama">Nama Perangkat Daerah <span class="text-danger">*</span></label>
        <input class="form-control <?= session('errors.nama') ? 'is-invalid' : '' ?>" id="nama" name="nama" required value="<?= esc(old('nama', $data['nama'] ?? '')) ?>" placeholder="Contoh: Dinas Komunikasi dan Informatika">
        <?php if (session('errors.nama')): ?><div class="invalid-feedback"><?= esc(session('errors.nama')) ?></div><?php endif ?>
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label" for="kode">Singkatan / Kode <span class="text-danger">*</span></label>
            <input class="form-control <?= session('errors.kode') ? 'is-invalid' : '' ?>" id="kode" name="kode" required value="<?= esc(old('kode', $data['kode'] ?? '')) ?>" placeholder="Contoh: DISKOMINFO">
            <?php if (session('errors.kode')): ?><div class="invalid-feedback"><?= esc(session('errors.kode')) ?></div><?php endif ?>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="jenis">Jenis <span class="text-danger">*</span></label>
            <select class="form-select <?= session('errors.jenis') ? 'is-invalid' : '' ?>" id="jenis" name="jenis" required>
                <option value="">Pilih jenis</option>
                <option value="dinas" <?= old('jenis', $data['jenis'] ?? '') === 'dinas' ? 'selected' : '' ?>>Dinas</option>
                <option value="badan" <?= old('jenis', $data['jenis'] ?? '') === 'badan' ? 'selected' : '' ?>>Badan</option>
                <option value="kecamatan" <?= old('jenis', $data['jenis'] ?? '') === 'kecamatan' ? 'selected' : '' ?>>Kecamatan</option>
            </select>
            <?php if (session('errors.jenis')): ?><div class="invalid-feedback"><?= esc(session('errors.jenis')) ?></div><?php endif ?>
        </div>
    </div>

    <?php if (!empty($data)): ?>
    <div class="mt-2">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" <?= old('is_active', $data['is_active'] ?? 1) ? 'checked' : '' ?>>
            <label class="form-check-label" for="is_active">Perangkat Daerah Aktif</label>
        </div>
    </div>
    <?php endif ?>

    <div class="d-flex gap-2 mt-4">
        <button class="btn btn-primary">Simpan Data</button>
        <a class="btn btn-light" href="<?= site_url('perangkat-daerah') ?>">Batal</a>
    </div>
</form>
<?= $this->endSection() ?>