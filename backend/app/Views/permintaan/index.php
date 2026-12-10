<?= $this->extend('layouts/main') ?>

<?= $this->section('css') ?>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
<style>
    .row-action {
        display: inline-flex; align-items: center; justify-content: center;
        width: 30px; height: 30px; border-radius: 8px;
        color: var(--spa-muted); border: 1px solid transparent;
        transition: background .15s, color .15s, border-color .15s;
    }
    .row-action:hover { background: var(--spa-primary-soft); color: var(--spa-primary); border-color: #c7d2fe; }
    .row-action .bi { font-size: 1rem; }
    .hint-bar {
        display: flex; align-items: center; gap: .5rem;
        background: #f8fafc; border: 1px solid var(--spa-border);
        border-radius: .5rem; padding: .5rem .75rem;
        font-size: .78rem; color: var(--spa-muted);
    }
    .hint-bar .bi { color: var(--spa-primary); }
</style>
<?= $this->endSection() ?>

<?= $this->section('isi') ?>
<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-4">
    <div>
        <h1 class="spa-page-title">Daftar Permintaan</h1>
        <p class="spa-page-sub">Seluruh permintaan pengembangan aplikasi</p>
    </div>
    <?php if (peran() === 'operator'): ?>
        <a class="btn btn-primary btn-icon" href="<?= site_url('permintaan/baru') ?>">
            <i class="bi bi-plus-lg"></i> Ajukan Permintaan
        </a>
    <?php endif ?>
</div>

<div class="card">
    <div class="card-body pb-2">
        <div class="filter-pills mb-3" id="filterPills">
            <button type="button" class="filter-pill active" data-status="">Semua</button>
            <?php foreach (\App\Domain\Status::SEMUA as $s): ?>
                <button type="button" class="filter-pill" data-status="<?= esc($s) ?>">
                    <?= esc(ucfirst($s)) ?>
                </button>
            <?php endforeach ?>
        </div>

        <div class="hint-bar mb-3">
            <i class="bi bi-info-circle"></i>
            <span>Klik <strong>nomor permintaan</strong> pada tabel, atau ikon <i class="bi bi-arrow-up-right-circle"></i> di kolom aksi, untuk membuka detail.</span>
        </div>
    </div>

    <div class="table-responsive px-3 pb-2">
        <table id="tabel" class="tbl w-100">
            <thead>
                <tr>
                    <th>Nomor</th>
                    <th>Judul</th>
                    <th class="d-none d-md-table-cell">Jenis</th>
                    <th class="d-none d-lg-table-cell">Perangkat Daerah</th>
                    <th>Prioritas</th>
                    <th>Status</th>
                    <th class="d-none d-sm-table-cell">Target</th>
                    <th class="text-center" style="width:3.5rem">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($rows as $r): ?>
                <tr>
                    <td>
                        <a class="cell-link" href="<?= site_url('permintaan/' . $r['id']) ?>"
                           title="Klik untuk melihat detail permintaan">
                            <?= esc($r['nomor']) ?>
                        </a>
                    </td>
                    <td class="fw-semibold"><?= esc($r['judul']) ?></td>
                    <td class="d-none d-md-table-cell"><?= esc(label_jenis($r['jenis'])) ?></td>
                    <td class="d-none d-lg-table-cell text-muted-spa"><?= esc($pd[$r['perangkat_daerah_id']] ?? '-') ?></td>
                    <td>
                        <?php if ($r['prioritas']): ?>
                            <span class="priority priority--<?= esc($r['prioritas']) ?>"><?= esc(ucfirst($r['prioritas'])) ?></span>
                        <?php else: ?><span class="text-muted-spa">—</span><?php endif ?>
                    </td>
                    <td><?= badge_status($r['status']) ?></td>
                    <td class="d-none d-sm-table-cell" data-order="<?= esc($r['target_tanggal']) ?>">
                        <?= fmt_tgl($r['target_tanggal']) ?>
                    </td>
                    <td class="text-center">
                        <a class="row-action"
                           href="<?= site_url('permintaan/' . $r['id']) ?>"
                           title="Lihat detail"
                           aria-label="Lihat detail permintaan <?= esc($r['nomor']) ?>">
                            <i class="bi bi-arrow-up-right-circle"></i>
                        </a>
                    </td>
                </tr>
            <?php endforeach ?>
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
(() => {
    const tabel = new DataTable('#tabel', {
        order: [[0, 'desc']],
        pageLength: 10,
        columnDefs: [
            // kolom aksi tidak ikut di-sort
            { targets: [7], orderable: false, searchable: false }
        ],
        language: {
            search: 'Cari:',
            lengthMenu: 'Tampilkan _MENU_ data',
            info: 'Menampilkan _START_–_END_ dari _TOTAL_ data',
            infoEmpty: 'Tidak ada data',
            infoFiltered: '(disaring dari _MAX_ total)',
            zeroRecords: 'Data tidak ditemukan',
            emptyTable: 'Belum ada permintaan',
            paginate: { first: 'Awal', last: 'Akhir', next: '›', previous: '‹' }
        }
    });

    // Filter status — pill + DataTables column search (kolom 5 = status)
    const pills = document.querySelectorAll('#filterPills .filter-pill');
    function apply(status) {
        tabel.column(5).search(status ? '^' + status + '$' : '', { regex: true, smart: false }).draw();
    }
    pills.forEach(p => p.addEventListener('click', () => {
        pills.forEach(x => x.classList.remove('active'));
        p.classList.add('active');
        apply(p.dataset.status);
    }));

    // Sinkron dari ?status=... (kartu dashboard)
    const awal = new URLSearchParams(location.search).get('status');
    if (awal) {
        const match = [...pills].find(p => p.dataset.status === awal);
        if (match) match.click();
    }
})();
</script>
<?= $this->endSection() ?>