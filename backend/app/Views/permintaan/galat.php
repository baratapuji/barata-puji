<?= $this->extend('layouts/main') ?>

<?= $this->section('isi') ?>
<div class="text-center py-5">
    <h1 class="display-4"><?= esc($kode) ?></h1>
    <p class="lead"><?= esc($pesan) ?></p>
    <a class="btn btn-primary" href="<?= site_url('permintaan') ?>">Kembali ke daftar</a>
</div>
<?= $this->endSection() ?>