<?php if (developer_penanggung_jawab($p) && $p['status'] === 'disetujui'): ?>
<section class="card">
    <div class="card-head"><i class="bi bi-play-circle"></i> Mulai Pekerjaan</div>
    <div class="card-body">
        <div class="action-block action-block--info mb-0">
            <div class="d-flex align-items-start gap-3">
                <span class="action-block-icon action-block-icon--info"><i class="bi bi-wrench-adjustable"></i></span>
                <div class="flex-grow-1">
                    <h3>Permintaan siap dikerjakan</h3>
                    <p class="hint mb-2">
                        Tandai mulai untuk memberitahu admin dan operator bahwa Anda sudah mengerjakan permintaan ini.
                    </p>
                    <form method="post" action="<?= site_url("permintaan/{$p['id']}/status") ?>">
                        <?= csrf_field() ?>
                        <input type="hidden" name="ke" value="dikerjakan">
                        <button class="btn btn-primary btn-icon">
                            <i class="bi bi-play-fill"></i> Mulai Dikerjakan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif ?>

<?php if (developer_penanggung_jawab($p) && $p['status'] === 'dikerjakan'): ?>
<section class="card">
    <div class="card-head"><i class="bi bi-chat-left-text"></i> Tambah Catatan Progres</div>
    <form method="post" action="<?= site_url("permintaan/{$p['id']}/catatan") ?>" class="card-body">
        <?= csrf_field() ?>
        <label class="form-label" for="isi">Catatan <span class="text-danger">*</span></label>
        <textarea id="isi" name="isi" rows="2" maxlength="2000" required
                  class="<?= kelas_input('isi') ?>"
                  placeholder="Contoh: desain UI selesai, masuk tahap integrasi API."><?= esc(old('isi')) ?></textarea>
        <?= galat_field('isi') ?>
        <button class="btn btn-light mt-2 btn-icon">
            <i class="bi bi-save"></i> Simpan Catatan
        </button>
    </form>
</section>

<section class="card">
    <div class="card-head"><i class="bi bi-check2-all"></i> Selesaikan Pekerjaan</div>
    <div class="card-body">
        <div class="action-block action-block--success mb-0">
            <div class="d-flex align-items-start gap-3">
                <span class="action-block-icon action-block-icon--success"><i class="bi bi-trophy"></i></span>
                <div class="flex-grow-1">
                    <h3>Tandai permintaan selesai</h3>
                    <p class="hint mb-2">
                        Pastikan pekerjaan sudah diserahkan dan diuji sebelum menandai selesai.
                    </p>
                    <form method="post" action="<?= site_url("permintaan/{$p['id']}/status") ?>">
                        <?= csrf_field() ?>
                        <input type="hidden" name="ke" value="selesai">
                        <label class="form-label" for="catatan">Catatan penyelesaian <span class="text-danger">*</span></label>
                        <textarea id="catatan" name="catatan" rows="3" required
                                  class="<?= kelas_input('catatan') ?>"
                                  placeholder="Contoh: aplikasi sudah dideploy ke server staging, dokumentasi terlampir."><?= esc(old('catatan')) ?></textarea>
                        <?= galat_field('catatan') ?>
                        <button class="btn btn-success mt-2 btn-icon">
                            <i class="bi bi-check-lg"></i> Tandai Selesai
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif ?>