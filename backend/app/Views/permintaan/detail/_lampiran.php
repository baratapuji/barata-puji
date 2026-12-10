<section class="card">
    <div class="card-head"><i class="bi bi-paperclip"></i> Lampiran</div>

    <?php if ($lampiran): ?>
        <ul class="list-unstyled mb-0">
            <?php foreach ($lampiran as $l):
                $ext = strtolower(pathinfo($l['nama_file'], PATHINFO_EXTENSION));
                $ico = match ($ext) {
                    'pdf'          => ['bi-file-earmark-pdf', 'file-icon--pdf'],
                    'jpg','jpeg','png' => ['bi-file-earmark-image', 'file-icon--img'],
                    default        => ['bi-file-earmark', 'file-icon--doc'],
                };
            ?>
                <li class="file-item">
                    <span class="file-icon <?= $ico[1] ?>"><i class="bi <?= $ico[0] ?>"></i></span>

                    <div class="flex-grow-1 min-w-0">
                        <a class="d-block text-truncate fw-semibold text-decoration-none"
                           style="color:var(--spa-primary);font-size:.875rem"
                           href="<?= site_url('permintaan/lampiran/' . $l['id']) ?>"
                           title="<?= esc($l['nama_file']) ?>">
                            <?= esc($l['nama_file']) ?>
                        </a>
                        <div class="hint mt-1">
                            <?= esc(number_format($l['ukuran'] / 1024, 1)) ?> KB
                            &middot; <?= esc($l['pengunggah']) ?>
                            &middot; <?= fmt_tgl($l['created_at'], true) ?>
                        </div>
                    </div>

                    <?php if (pemohon_boleh_ubah($p)): ?>
                        <form method="post"
                              action="<?= site_url('permintaan/lampiran/' . $l['id'] . '/hapus') ?>"
                              onsubmit="return confirm('Hapus lampiran ini?')"
                              class="flex-shrink-0">
                            <?= csrf_field() ?>
                            <button class="btn btn-light btn-sm btn-icon" title="Hapus lampiran">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    <?php endif ?>
                </li>
            <?php endforeach ?>
        </ul>
    <?php else: ?>
        <div class="spa-empty">
            <i class="bi bi-paperclip"></i>
            <p>Belum ada lampiran pada permintaan ini.</p>
        </div>
    <?php endif ?>

    <?php if (pemohon_boleh_ubah($p)): ?>
    <form method="post" action="<?= site_url("permintaan/{$p['id']}/lampiran") ?>"
          enctype="multipart/form-data"
          class="card-body border-top">
        <?= csrf_field() ?>
        <label class="form-label" for="berkas">Tambah lampiran</label>
        <div class="d-flex flex-column flex-sm-row gap-2">
            <input type="file" id="berkas" name="berkas" required
                   accept=".pdf,.jpg,.jpeg,.png"
                   class="<?= kelas_input('berkas') ?> flex-grow-1">
            <button class="btn btn-primary btn-icon">
                <i class="bi bi-cloud-arrow-up"></i> Unggah
            </button>
        </div>
        <p class="hint mb-0">Format yang didukung: PDF, JPG, atau PNG. Maksimal 2 MB.</p>
        <?= galat_field('berkas') ?>
    </form>
    <?php endif ?>
</section>