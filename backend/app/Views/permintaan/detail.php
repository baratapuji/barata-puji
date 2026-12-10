<?= $this->extend('layouts/main') ?>

<?= $this->section('isi') ?>
<div class="mb-4 flex flex-wrap items-center justify-between gap-2">
    <h1 class="flex items-center gap-2 text-xl font-semibold text-slate-900"><?= esc($p['nomor']) ?> <?= badge_status($p['status']) ?></h1>
    <a class="btn-light" href="<?= site_url('permintaan') ?>">&larr; Kembali</a>
</div>

<div class="space-y-4">
    <?= $this->include('permintaan/detail/_info') ?>
    <?= $this->include('permintaan/detail/_aksi_admin') ?>
    <?= $this->include('permintaan/detail/_aksi_developer') ?>
    <?= $this->include('permintaan/detail/_lampiran') ?>
    <?= $this->include('permintaan/detail/_riwayat') ?>
    <?= $this->include('permintaan/detail/_progres') ?>
</div>
<?= $this->endSection() ?>
