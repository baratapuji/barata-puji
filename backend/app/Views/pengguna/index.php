<?= $this->extend('layouts/main') ?>

<?= $this->section('css') ?>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
<style>
    .row-action { display: inline-flex; align-items: center; justify-content: center; width: 30px; height: 30px; border-radius: 8px; color: var(--spa-muted); border: 1px solid transparent; transition: all .15s; }
    .row-action:hover { background: var(--spa-primary-soft); color: var(--spa-primary); border-color: #c7d2fe; }
</style>
<?= $this->endSection() ?>

<?= $this->section('isi') ?>
<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-4">
    <div>
        <h1 class="spa-page-title">Kelola Pengguna</h1>
        <p class="spa-page-sub">Daftar akun administrator, developer, dan operator</p>
    </div>
    <a class="btn btn-primary btn-icon" href="<?= site_url('pengguna/baru') ?>">
        <i class="bi bi-person-plus"></i> Tambah Pengguna
    </a>
</div>

<div class="card">
    <div class="table-responsive px-3 pb-2">
        <table id="tabel" class="tbl w-100">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Peran</th>
                    <th>Perangkat Daerah</th>
                    <th>Status</th>
                    <th class="text-center" style="width:8rem">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($rows as $r): ?>
                <tr>
                    <td class="fw-semibold"><?= esc($r['nama']) ?></td>
                    <td><?= esc($r['username']) ?></td>
                    <td><span class="badge rounded-pill text-bg-light border"><?= esc(ucfirst($r['peran'])) ?></span></td>
                    <td class="text-muted-spa"><?= esc($pd[$r['perangkat_daerah_id']] ?? '-') ?></td>
                    <td>
                        <?php if ($r['is_active']): ?>
                            <span class="status-pill status-pill--selesai"><span class="dot"></span>Aktif</span>
                        <?php else: ?>
                            <span class="status-pill status-pill--ditolak"><span class="dot"></span>Nonaktif</span>
                        <?php endif ?>
                    </td>
                    <td class="text-center">
                        <a class="row-action" href="<?= site_url('pengguna/'.$r['id'].'/ubah') ?>" title="Ubah"><i class="bi bi-pencil-square"></i></a>
                        <form method="post" action="<?= site_url('pengguna/'.$r['id'].'/hapus') ?>" class="d-inline" onsubmit="return confirm('Hapus pengguna ini?')">
                            <?= csrf_field() ?>
                            <button class="row-action text-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('js') ?>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script>
new DataTable('#tabel', {
    order: [[0, 'asc']],
    language: { search: 'Cari:', lengthMenu: 'Tampilkan _MENU_ data', info: 'Menampilkan _START_–_END_ dari _TOTAL_ data', infoEmpty: 'Tidak ada data', zeroRecords: 'Data tidak ditemukan', emptyTable: 'Belum ada pengguna', paginate: { first: 'Awal', last: 'Akhir', next: '›', previous: '‹' } }
});
</script>
<?= $this->endSection() ?>