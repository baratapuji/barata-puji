<?= $this->extend('layouts/main') ?>

<?= $this->section('isi') ?>
<div class="mb-4">
    <h1 class="spa-page-title"><?= esc($judul) ?></h1>
</div>

<form method="post" action="<?= esc($aksi) ?>" class="card card-body d-flex flex-column gap-3" style="max-width: 42rem;">
    <?= csrf_field() ?>

    <div>
        <label class="form-label" for="nama">Nama Lengkap <span class="text-danger">*</span></label>
        <input class="form-control <?= session('errors.nama') ? 'is-invalid' : '' ?>" id="nama" name="nama" required value="<?= esc(old('nama', $data['nama'] ?? '')) ?>">
        <?php if (session('errors.nama')): ?><div class="invalid-feedback"><?= esc(session('errors.nama')) ?></div><?php endif ?>
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label" for="username">Username <span class="text-danger">*</span></label>
            <input class="form-control <?= session('errors.username') ? 'is-invalid' : '' ?>" id="username" name="username" required value="<?= esc(old('username', $data['username'] ?? '')) ?>">
            <?php if (session('errors.username')): ?><div class="invalid-feedback"><?= esc(session('errors.username')) ?></div><?php endif ?>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="email">Email (opsional)</label>
            <input type="email" class="form-control <?= session('errors.email') ? 'is-invalid' : '' ?>" id="email" name="email" value="<?= esc(old('email', $data['email'] ?? '')) ?>">
            <?php if (session('errors.email')): ?><div class="invalid-feedback"><?= esc(session('errors.email')) ?></div><?php endif ?>
        </div>
    </div>

    <div>
        <label class="form-label" for="password">Password <?= empty($data) ? '<span class="text-danger">*</span>' : '<span class="text-muted">(kosongkan jika tidak diubah)</span>' ?></label>
        <input type="password" class="form-control <?= session('errors.password') ? 'is-invalid' : '' ?>" id="password" name="password" <?= empty($data) ? 'required' : '' ?>>
        <?php if (session('errors.password')): ?><div class="invalid-feedback"><?= esc(session('errors.password')) ?></div><?php endif ?>
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label" for="peran">Peran <span class="text-danger">*</span></label>
            <select class="form-select <?= session('errors.peran') ? 'is-invalid' : '' ?>" id="peran" name="peran" required>
                <option value="">Pilih peran</option>
                <option value="admin" <?= old('peran', $data['peran'] ?? '') === 'admin' ? 'selected' : '' ?>>Admin</option>
                <option value="developer" <?= old('peran', $data['peran'] ?? '') === 'developer' ? 'selected' : '' ?>>Developer</option>
                <option value="operator" <?= old('peran', $data['peran'] ?? '') === 'operator' ? 'selected' : '' ?>>Operator</option>
            </select>
            <?php if (session('errors.peran')): ?><div class="invalid-feedback"><?= esc(session('errors.peran')) ?></div><?php endif ?>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="perangkat_daerah_id">Perangkat Daerah <span class="text-danger">*</span></label>
            <select class="form-select <?= session('errors.perangkat_daerah_id') ? 'is-invalid' : '' ?>" id="perangkat_daerah_id" name="perangkat_daerah_id" required>
                <option value="">Pilih Perangkat Daerah</option>
                <?php foreach ($daftar_pd as $pd): ?>
                    <option value="<?= $pd['id'] ?>" <?= old('perangkat_daerah_id', $data['perangkat_daerah_id'] ?? '') == $pd['id'] ? 'selected' : '' ?>><?= esc($pd['nama']) ?></option>
                <?php endforeach ?>
            </select>
            <?php if (session('errors.perangkat_daerah_id')): ?><div class="invalid-feedback"><?= esc(session('errors.perangkat_daerah_id')) ?></div><?php endif ?>
        </div>
    </div>

    <?php if (!empty($data)): ?>
    <div class="mt-2">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" <?= old('is_active', $data['is_active'] ?? 1) ? 'checked' : '' ?>>
            <label class="form-check-label" for="is_active">Akun Aktif (bisa login)</label>
        </div>
    </div>
    <?php endif ?>

    <div class="d-flex gap-2 mt-4">
        <button class="btn btn-primary">Simpan Data</button>
        <a class="btn btn-light" href="<?= site_url('pengguna') ?>">Batal</a>
    </div>
</form>
<?= $this->endSection() ?>