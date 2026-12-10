<?= $this->extend('layouts/main') ?>
<?= $this->section('isi') ?>

<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-4">
    <div>
        <span class="spa-eyebrow"><?= fmt_tgl(date('Y-m-d')) ?></span>
        <h1 class="spa-page-title mt-1">Halo, <?= esc(nama_user()) ?></h1>
        <p class="spa-page-sub">
            <?php if (peran() === 'admin'): ?>
                Ringkasan seluruh permintaan yang masuk ke Diskominfo.
            <?php elseif (peran() === 'developer'): ?>
                Ringkasan permintaan yang ditugaskan kepada Anda.
            <?php else: ?>
                Ringkasan permintaan perangkat daerah Anda.
            <?php endif ?>
        </p>
    </div>
    <div class="text-end">
        <div class="spa-eyebrow">Total Permintaan</div>
        <div class="fw-bold" style="font-size:1.75rem;letter-spacing:-.03em;line-height:1">
            <?= esc($total) ?>
        </div>
    </div>
</div>

<?php
$meta = [
    'diajukan'     => ['icon' => 'bi-inbox',        'color' => '#f59e0b'],
    'diverifikasi' => ['icon' => 'bi-patch-check',  'color' => '#0ea5e9'],
    'disetujui'    => ['icon' => 'bi-check-circle', 'color' => '#6366f1'],
    'dikerjakan'   => ['icon' => 'bi-tools',        'color' => '#8b5cf6'],
    'selesai'      => ['icon' => 'bi-check2-all',   'color' => '#10b981'],
    'ditolak'      => ['icon' => 'bi-x-circle',     'color' => '#f43f5e'],
];
?>
<div class="stat-grid mb-4">
    <?php foreach ($perStatus as $status => $jumlah): $m = $meta[$status] ?? $meta['diajukan']; ?>
        <a href="<?= site_url('permintaan?status=' . $status) ?>"
           class="stat-card" style="--stat-color: <?= $m['color'] ?>"
           title="Lihat permintaan berstatus <?= esc($status) ?>">
            <span class="stat-icon"><i class="bi <?= $m['icon'] ?>"></i></span>
            <div class="stat-value"><?= esc($jumlah) ?></div>
            <div class="stat-label"><?= esc(ucfirst($status)) ?></div>
        </a>
    <?php endforeach ?>
</div>

<?php if (peran() === 'admin'): ?>
<div class="row g-4">
    <div class="col-lg-7">
        <section class="card h-100">
            <div class="card-head"><i class="bi bi-building"></i> Permintaan per perangkat daerah</div>
            <div class="table-responsive">
                <table class="tbl">
                    <thead><tr><th>Perangkat Daerah</th><th class="text-end">Jumlah</th><th style="width:30%">Proporsi</th></tr></thead>
                    <tbody>
                    <?php $max = max(array_column($perPd ?: [['jumlah'=>1]], 'jumlah')) ?: 1; ?>
                    <?php foreach ($perPd as $r): ?>
                        <tr>
                            <td class="fw-semibold"><?= esc($r['nama']) ?></td>
                            <td class="text-end"><?= esc($r['jumlah']) ?></td>
                            <td>
                                <div class="progress" style="height:6px;border-radius:999px;background:#e2e8f0">
                                    <div class="progress-bar" style="width:<?= round(($r['jumlah']/$max)*100) ?>%;background:var(--spa-primary)"></div>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <div class="col-lg-5">
        <section class="card h-100">
            <div class="card-head"><i class="bi bi-flag"></i> Permintaan per prioritas</div>
            <div class="table-responsive">
                <table class="tbl">
                    <thead><tr><th>Prioritas</th><th class="text-end">Jumlah</th></tr></thead>
                    <tbody>
                    <?php foreach ($perPrioritas as $nama => $jumlah): ?>
                        <tr>
                            <td><span class="priority priority--<?= esc(strtolower($nama)) ?>"><?= esc(ucfirst($nama)) ?></span></td>
                            <td class="text-end fw-bold"><?= esc($jumlah) ?></td>
                        </tr>
                    <?php endforeach ?>
                    <?php if (empty($perPrioritas)): ?>
                        <tr><td colspan="2" class="text-center text-muted-spa py-4">Belum ada data prioritas.</td></tr>
                    <?php endif ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>
<?php endif ?>

<?= $this->endSection() ?>