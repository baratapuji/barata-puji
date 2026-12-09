<?= $this->extend('layouts/main') ?>

<?= $this->section('css') ?>
<link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<?= $this->endSection() ?>

<?= $this->section('isi') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h1 class="h4 mb-0">Daftar Permintaan</h1>
    <?php if (session('peran') === 'operator'): ?>
        <a class="btn btn-primary" href="<?= site_url('permintaan/baru') ?>">Ajukan Permintaan</a>
    <?php endif ?>
</div>

<div class="mb-3" style="max-width: 260px">
    <label class="form-label" for="filterStatus">Filter status</label>
    <select id="filterStatus" class="form-select">
        <option value="">Semua status</option>
        <?php foreach (\App\Domain\Status::SEMUA as $s): ?>
            <option value="<?= esc($s) ?>"><?= esc(ucfirst($s)) ?></option>
        <?php endforeach ?>
    </select>
</div>

<div class="card"><div class="card-body">
    <div class="table-responsive">
        <table id="tabel" class="table table-striped table-bordered w-100">
            <thead>
                <tr>
                    <th>Nomor</th><th>Judul</th><th>Jenis</th><th>Perangkat Daerah</th>
                    <th>Prioritas</th><th>Status</th><th>Target</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($rows as $r): ?>
                <tr>
                    <td><a href="<?= site_url('permintaan/' . $r['id']) ?>"><?= esc($r['nomor']) ?></a></td>
                    <td><?= esc($r['judul']) ?></td>
                    <td><?= esc(str_replace('_', ' ', $r['jenis'])) ?></td>
                    <td><?= esc($pd[$r['perangkat_daerah_id']] ?? '-') ?></td>
                    <td><?= $r['prioritas'] ? esc(ucfirst($r['prioritas'])) : '-' ?></td>
                    <td><?= badge_status($r['status']) ?></td>
                    <td data-order="<?= esc($r['target_tanggal']) ?>"><?= fmt_tgl($r['target_tanggal']) ?></td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </div>
</div></div>
<?= $this->endSection() ?>

<?= $this->section('js') ?>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>
<script>
    const tabel = new DataTable('#tabel', {
        order: [[0, 'desc']],
        language: {
            search: 'Cari:',
            lengthMenu: 'Tampilkan _MENU_ data',
            info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
            infoEmpty: 'Tidak ada data',
            infoFiltered: '(disaring dari _MAX_ data)',
            zeroRecords: 'Data tidak ditemukan',
            emptyTable: 'Belum ada permintaan',
            paginate: { first: 'Awal', last: 'Akhir', next: '›', previous: '‹' }
        }
    });

    document.getElementById('filterStatus').addEventListener('change', function () {
        tabel.column(5).search(this.value ? '^' + this.value + '$' : '', { regex: true, smart: false }).draw();
    });
</script>
<?= $this->endSection() ?>