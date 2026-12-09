<?= $this->extend('layouts/main') ?>

<?= $this->section('isi') ?>
<?php
$peran = session('peran');
$status = $p['status'];
$galat = session('errors') ?? [];
$aksiStatus = site_url("permintaan/{$p['id']}/status");
$milikDev = $peran === 'developer' && (int) $p['developer_id'] === (int) session('user_id');
$bolehUbah = $peran === 'operator' && (int) $p['pemohon_id'] === (int) session('user_id') && $status === 'diajukan';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h1 class="h4 mb-0"><?= esc($p['nomor']) ?> <?= badge_status($status) ?></h1>
    <a class="btn btn-outline-secondary btn-sm" href="<?= site_url('permintaan') ?>">&larr; Kembali</a>
</div>

<div class="card mb-3"><div class="card-body">
    <h2 class="h5"><?= esc($p['judul']) ?></h2>
    <dl class="row mb-0">
        <dt class="col-sm-3">Jenis</dt><dd class="col-sm-9"><?= esc(ucfirst(str_replace('_', ' ', $p['jenis']))) ?></dd>
        <dt class="col-sm-3">Perangkat daerah</dt><dd class="col-sm-9"><?= esc($pd) ?></dd>
        <dt class="col-sm-3">Pemohon</dt><dd class="col-sm-9"><?= esc($pemohon) ?></dd>
        <dt class="col-sm-3">Developer</dt><dd class="col-sm-9"><?= esc($developer) ?></dd>
        <dt class="col-sm-3">Prioritas</dt><dd class="col-sm-9"><?= $p['prioritas'] ? esc(ucfirst($p['prioritas'])) : '-' ?></dd>
        <dt class="col-sm-3">Target</dt><dd class="col-sm-9"><?= fmt_tgl($p['target_tanggal']) ?></dd>
        <dt class="col-sm-3">Deskripsi</dt><dd class="col-sm-9"><?= nl2br(esc($p['deskripsi'])) ?></dd>
    </dl>
    <?php if ($bolehUbah): ?>
        <div class="d-flex gap-2 mt-3">
            <a class="btn btn-warning btn-sm" href="<?= site_url("permintaan/{$p['id']}/ubah") ?>">Ubah</a>
            <form method="post" action="<?= site_url("permintaan/{$p['id']}/hapus") ?>" onsubmit="return confirm('Hapus permintaan ini?')">
                <?= csrf_field() ?>
                <button class="btn btn-danger btn-sm">Hapus</button>
            </form>
        </div>
    <?php endif ?>
</div></div>

<?php if ($peran === 'admin' && $status === 'diajukan'): ?>
<div class="card mb-3"><div class="card-header">Periksa permintaan</div><div class="card-body">
    <form method="post" action="<?= $aksiStatus ?>" class="mb-4">
        <?= csrf_field() ?><input type="hidden" name="ke" value="diverifikasi">
        <button class="btn btn-info">Verifikasi</button>
    </form>
    <form method="post" action="<?= $aksiStatus ?>">
        <?= csrf_field() ?><input type="hidden" name="ke" value="ditolak">
        <label class="form-label" for="alasan">Alasan penolakan</label>
        <textarea id="alasan" name="catatan" rows="2" required class="form-control <?= isset($galat['catatan']) ? 'is-invalid' : '' ?>"><?= esc(old('catatan')) ?></textarea>
        <div class="invalid-feedback"><?= esc($galat['catatan'] ?? '') ?></div>
        <button class="btn btn-danger mt-2">Tolak</button>
    </form>
</div></div>
<?php endif ?>

<?php if ($peran === 'admin' && $status === 'diverifikasi'): ?>
<div class="card mb-3"><div class="card-header">Setujui dan tugaskan</div><div class="card-body">
    <form method="post" action="<?= $aksiStatus ?>">
        <?= csrf_field() ?><input type="hidden" name="ke" value="disetujui">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="prioritas">Prioritas</label>
                <select id="prioritas" name="prioritas" required class="form-select <?= isset($galat['prioritas']) ? 'is-invalid' : '' ?>">
                    <option value="">Pilih prioritas</option>
                    <?php foreach (\App\Domain\Status::PRIORITAS as $pr): ?>
                        <option value="<?= esc($pr) ?>" <?= old('prioritas') === $pr ? 'selected' : '' ?>><?= esc(ucfirst($pr)) ?></option>
                    <?php endforeach ?>
                </select>
                <div class="invalid-feedback"><?= esc($galat['prioritas'] ?? '') ?></div>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="developer_id">Developer</label>
                <select id="developer_id" name="developer_id" required class="form-select <?= isset($galat['developer_id']) ? 'is-invalid' : '' ?>">
                    <option value="">Pilih developer</option>
                    <?php foreach ($developers as $d): ?>
                        <option value="<?= esc($d['id']) ?>" <?= (string) old('developer_id') === (string) $d['id'] ? 'selected' : '' ?>><?= esc($d['nama']) ?></option>
                    <?php endforeach ?>
                </select>
                <div class="invalid-feedback"><?= esc($galat['developer_id'] ?? '') ?></div>
            </div>
        </div>
        <button class="btn btn-primary mt-3">Setujui</button>
    </form>
</div></div>
<?php endif ?>

<?php if ($milikDev && $status === 'disetujui'): ?>
<div class="card mb-3"><div class="card-body">
    <form method="post" action="<?= $aksiStatus ?>">
        <?= csrf_field() ?><input type="hidden" name="ke" value="dikerjakan">
        <button class="btn btn-warning">Mulai dikerjakan</button>
    </form>
</div></div>
<?php endif ?>

<?php if ($milikDev && $status === 'dikerjakan'): ?>
<div class="card mb-3"><div class="card-header">Tambah catatan progres</div><div class="card-body">
    <form method="post" action="<?= site_url("permintaan/{$p['id']}/catatan") ?>">
        <?= csrf_field() ?>
        <label class="form-label" for="isi">Catatan</label>
        <textarea id="isi" name="isi" rows="2" maxlength="2000" required class="form-control <?= isset($galat['isi']) ? 'is-invalid' : '' ?>"><?= esc(old('isi')) ?></textarea>
        <div class="invalid-feedback"><?= esc($galat['isi'] ?? '') ?></div>
        <button class="btn btn-outline-primary mt-2">Simpan catatan</button>
    </form>
</div></div>

<div class="card mb-3"><div class="card-header">Selesaikan pekerjaan</div><div class="card-body">
    <form method="post" action="<?= $aksiStatus ?>">
        <?= csrf_field() ?><input type="hidden" name="ke" value="selesai">
        <label class="form-label" for="catatan">Catatan penyelesaian</label>
        <textarea id="catatan" name="catatan" rows="3" required class="form-control <?= isset($galat['catatan']) ? 'is-invalid' : '' ?>"><?= esc(old('catatan')) ?></textarea>
        <div class="invalid-feedback"><?= esc($galat['catatan'] ?? '') ?></div>
        <button class="btn btn-success mt-2">Tandai selesai</button>
    </form>
</div></div>
<?php endif ?>

<div class="card mb-3"><div class="card-header">Lampiran</div>
    <?php if ($lampiran): ?>
    <ul class="list-group list-group-flush">
        <?php foreach ($lampiran as $l): ?>
            <li class="list-group-item d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <a href="<?= site_url('permintaan/lampiran/' . $l['id']) ?>"><?= esc($l['nama_file']) ?></a>
                    <small class="text-muted d-block"><?= esc(number_format($l['ukuran'] / 1024, 1)) ?> KB &middot; <?= esc($l['pengunggah']) ?> &middot; <?= fmt_tgl($l['created_at'], true) ?></small>
                </div>
                <?php if ($bolehUbah): ?>
                    <form method="post" action="<?= site_url('permintaan/lampiran/' . $l['id'] . '/hapus') ?>" onsubmit="return confirm('Hapus lampiran ini?')">
                        <?= csrf_field() ?>
                        <button class="btn btn-outline-danger btn-sm">Hapus</button>
                    </form>
                <?php endif ?>
            </li>
        <?php endforeach ?>
    </ul>
    <?php else: ?>
        <div class="card-body text-muted">Belum ada lampiran.</div>
    <?php endif ?>
    <?php if ($bolehUbah): ?>
    <div class="card-body border-top">
        <form method="post" action="<?= site_url("permintaan/{$p['id']}/lampiran") ?>" enctype="multipart/form-data" class="row g-2 align-items-end">
            <?= csrf_field() ?>
            <div class="col-md-8">
                <label class="form-label" for="berkas">Tambah lampiran</label>
                <input type="file" id="berkas" name="berkas" required accept=".pdf,.jpg,.jpeg,.png" class="form-control <?= isset($galat['berkas']) ? 'is-invalid' : '' ?>">
                <div class="form-text">PDF, JPG, atau PNG, maksimal 2 MB.</div>
            </div>
            <div class="col-md-4"><button class="btn btn-primary">Unggah</button></div>
        </form>
    </div>
    <?php endif ?>
</div>

<div class="card mb-3"><div class="card-header">Riwayat status</div>
    <div class="table-responsive">
        <table class="table table-sm mb-0">
            <thead><tr><th>Waktu</th><th>Perubahan</th><th>Oleh</th><th>Catatan</th></tr></thead>
            <tbody>
            <?php foreach ($riwayat as $r): ?>
                <tr>
                    <td><?= fmt_tgl($r['waktu'], true) ?></td>
                    <td><?= $r['status_dari'] ? badge_status($r['status_dari']) . ' &rarr; ' : '' ?><?= badge_status($r['status_ke']) ?></td>
                    <td><?= esc($r['user_nama']) ?></td>
                    <td><?= esc($r['catatan'] ?? '') ?></td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </div>
</div>

<?php if ($progres): ?>
<div class="card mb-3"><div class="card-header">Catatan progres</div>
    <ul class="list-group list-group-flush">
        <?php foreach ($progres as $c): ?>
            <li class="list-group-item">
                <div><?= nl2br(esc($c['isi'])) ?></div>
                <small class="text-muted"><?= esc($c['user_nama']) ?> &middot; <?= fmt_tgl($c['created_at'], true) ?></small>
            </li>
        <?php endforeach ?>
    </ul>
</div>
<?php endif ?>
<?= $this->endSection() ?>