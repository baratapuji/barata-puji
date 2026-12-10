<?= $this->extend('layouts/main') ?>

<?= $this->section('isi') ?>
<div class="py-16 text-center">
    <p class="text-5xl font-semibold text-slate-300"><?= esc($kode) ?></p>
    <p class="mt-3 text-slate-700"><?= esc($pesan) ?></p>
    <a class="btn-primary mt-5" href="<?= site_url('permintaan') ?>">Kembali ke daftar</a>
</div>
<?= $this->endSection() ?>
