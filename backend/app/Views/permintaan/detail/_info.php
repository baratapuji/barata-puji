<section class="card">
    <div class="card-head d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span><i class="bi bi-file-earmark-text"></i> Informasi Permintaan</span>
        <?php if (pemohon_boleh_ubah($p)): ?>
            <div class="d-flex gap-2">
                <a class="btn btn-light btn-sm btn-icon" href="<?= site_url("permintaan/{$p['id']}/ubah") ?>">
                    <i class="bi bi-pencil-square"></i> Ubah
                </a>
                <form method="post" action="<?= site_url("permintaan/{$p['id']}/hapus") ?>"
                      onsubmit="return confirm('Hapus permintaan ini? Tindakan tidak dapat dibatalkan.')"
                      class="d-inline">
                    <?= csrf_field() ?>
                    <button class="btn btn-danger btn-sm btn-icon">
                        <i class="bi bi-trash"></i> Hapus
                    </button>
                </form>
            </div>
        <?php endif ?>
    </div>

    <div class="card-body">
        <h2 class="h5 fw-bold mb-3" style="color:var(--spa-text);letter-spacing:-.02em">
            <?= esc($p['judul']) ?>
        </h2>

        <dl class="info-dl row g-0">
            <dt class="col-sm-4 col-md-3">Jenis</dt>
            <dd class="col-sm-8 col-md-9">
                <i class="bi bi-tag me-1 text-muted-spa"></i><?= esc(label_jenis($p['jenis'])) ?>
            </dd>

            <dt class="col-sm-4 col-md-3">Perangkat Daerah</dt>
            <dd class="col-sm-8 col-md-9">
                <i class="bi bi-building me-1 text-muted-spa"></i><?= esc($pd) ?>
            </dd>

            <dt class="col-sm-4 col-md-3">Pemohon</dt>
            <dd class="col-sm-8 col-md-9">
                <i class="bi bi-person me-1 text-muted-spa"></i><?= esc($pemohon) ?>
            </dd>

            <dt class="col-sm-4 col-md-3">Developer</dt>
            <dd class="col-sm-8 col-md-9">
                <?php if ($developer && $developer !== '-'): ?>
                    <i class="bi bi-code-slash me-1 text-muted-spa"></i><?= esc($developer) ?>
                <?php else: ?>
                    <span class="text-muted-spa fst-italic">Belum ditugaskan</span>
                <?php endif ?>
            </dd>

            <dt class="col-sm-4 col-md-3">Prioritas</dt>
            <dd class="col-sm-8 col-md-9">
                <?php if ($p['prioritas']): ?>
                    <span class="priority priority--<?= esc($p['prioritas']) ?>"><?= esc(ucfirst($p['prioritas'])) ?></span>
                <?php else: ?>
                    <span class="text-muted-spa fst-italic">Belum ditentukan</span>
                <?php endif ?>
            </dd>

            <dt class="col-sm-4 col-md-3">Target</dt>
            <dd class="col-sm-8 col-md-9">
                <i class="bi bi-calendar-event me-1 text-muted-spa"></i><?= fmt_tgl($p['target_tanggal']) ?>
            </dd>

            <dt class="col-sm-4 col-md-3">Deskripsi</dt>
            <dd class="col-sm-8 col-md-9" style="white-space:pre-wrap"><?= esc($p['deskripsi']) ?></dd>
        </dl>
    </div>
</section>