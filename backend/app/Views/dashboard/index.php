<?= $this->extend('layouts/main') ?>

<?= $this->section('isi') ?>
<h1 class="h4 mb-1">Halo, <?= esc(session('nama')) ?></h1>
<p class="text-muted">
    <?php if (session('peran') === 'admin'): ?>
        Ringkasan seluruh permintaan.
    <?php elseif (session('peran') === 'developer'): ?>
        Ringkasan permintaan yang ditugaskan kepada Anda.
    <?php else: ?>
        Ringkasan permintaan perangkat daerah Anda.
    <?php endif ?>
    Total: <strong><?= esc($total) ?></strong>
</p>

<div class="row g-3 mb-4">
    <?php foreach ($perStatus as $status => $jumlah): ?>
        <div class="col-6 col-md-4 col-lg-2">
            <a class="text-decoration-none" href="<?= site_url('permintaan') ?>">
                <div class="card h-100 text-center">
                    <div class="card-body">
                        <div class="display-6"><?= esc($jumlah) ?></div>
                        <?= badge_status($status) ?>
                    </div>
                </div>
            </a>
        </div>
    <?php endforeach ?>
</div>

<?php if (session('peran') === 'admin'): ?>
<div class="row g-3">
    <div class="col-md-7">
        <div class="card h-100">
            <div class="card-header">Per perangkat daerah</div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Perangkat daerah</th><th class="text-end">Jumlah</th></tr></thead>
                    <tbody>
                    <?php foreach ($perPd as $r): ?>
                        <tr><td><?= esc($r['nama']) ?></td><td class="text-end"><?= esc($r['jumlah']) ?></td></tr>
                    <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card h-100">
            <div class="card-header">Per prioritas</div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Prioritas</th><th class="text-end">Jumlah</th></tr></thead>
                    <tbody>
                    <?php foreach ($perPrioritas as $nama => $jumlah): ?>
                        <tr><td><?= esc($nama) ?></td><td class="text-end"><?= esc($jumlah) ?></td></tr>
                    <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php endif ?>
<?= $this->endSection() ?>