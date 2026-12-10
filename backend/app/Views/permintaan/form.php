<?= $this->extend('layouts/main') ?>

<?= $this->section('isi') ?>
<h1 class="mb-4 text-xl font-semibold text-slate-900"><?= esc($judul) ?></h1>

<form method="post" action="<?= esc($aksi) ?>" enctype="multipart/form-data" class="card card-body max-w-2xl space-y-4">
    <?= csrf_field() ?>

    <div>
        <label class="label" for="judul">Judul</label>
        <input class="<?= kelas_input('judul') ?>" id="judul" name="judul" maxlength="200" required value="<?= esc(old('judul', $data['judul'] ?? '')) ?>">
        <?= galat_field('judul') ?>
    </div>

    <div>
        <label class="label" for="jenis">Jenis</label>
        <select class="<?= kelas_input('jenis') ?>" id="jenis" name="jenis" required>
            <option value="">Pilih jenis</option>
            <?php foreach (\App\Domain\Jenis::DAFTAR as $j): ?>
                <option value="<?= esc($j) ?>" <?= old('jenis', $data['jenis'] ?? '') === $j ? 'selected' : '' ?>><?= esc(label_jenis($j)) ?></option>
            <?php endforeach ?>
        </select>
        <?= galat_field('jenis') ?>
    </div>

    <div>
        <label class="label" for="deskripsi">Deskripsi kebutuhan</label>
        <textarea class="<?= kelas_input('deskripsi') ?>" id="deskripsi" name="deskripsi" rows="5" required><?= esc(old('deskripsi', $data['deskripsi'] ?? '')) ?></textarea>
        <?= galat_field('deskripsi') ?>
    </div>

    <div>
        <label class="label" for="target_tanggal">Target tanggal</label>
        <input type="date" class="<?= kelas_input('target_tanggal') ?>" id="target_tanggal" name="target_tanggal" required value="<?= esc(old('target_tanggal', $data['target_tanggal'] ?? '')) ?>">
        <?= galat_field('target_tanggal') ?>
    </div>

    <?php if (empty($data)): ?>
    <div>
        <label class="label" for="berkas">Lampiran pendukung (opsional)</label>
        <input type="file" class="<?= kelas_input('berkas') ?>" id="berkas" name="berkas" accept=".pdf,.jpg,.jpeg,.png">
        <p class="hint">PDF, JPG, atau PNG, maksimal 2 MB.</p>
        <?= galat_field('berkas') ?>
    </div>
    <?php endif ?>

    <div class="flex gap-2">
        <button class="btn-primary">Simpan</button>
        <a class="btn-light" href="<?= site_url('permintaan') ?>">Batal</a>
    </div>
</form>
<?= $this->endSection() ?>
