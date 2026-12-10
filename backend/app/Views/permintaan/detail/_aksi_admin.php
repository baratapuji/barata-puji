<?php if (peran() === 'admin' && $p['status'] === 'diajukan'): ?>
<section class="card">
    <div class="card-head"><i class="bi bi-clipboard-check"></i> Periksa Permintaan</div>
    <div class="card-body">

        <div class="action-block action-block--success">
            <div class="d-flex align-items-start gap-3">
                <span class="action-block-icon action-block-icon--success"><i class="bi bi-check2-circle"></i></span>
                <div class="flex-grow-1">
                    <h3>Verifikasi permintaan</h3>
                    <p class="hint mb-2">Permintaan akan lanjut ke tahap penugasan developer.</p>
                    <form method="post" action="<?= site_url("permintaan/{$p['id']}/status") ?>">
                        <?= csrf_field() ?>
                        <input type="hidden" name="ke" value="diverifikasi">
                        <button class="btn btn-primary btn-icon">
                            <i class="bi bi-check-lg"></i> Verifikasi
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="action-block action-block--danger">
            <div class="d-flex align-items-start gap-3">
                <span class="action-block-icon action-block-icon--danger"><i class="bi bi-x-circle"></i></span>
                <div class="flex-grow-1">
                    <h3>Tolak permintaan</h3>
                    <p class="hint mb-2">Alasan penolakan wajib diisi agar pemohon mendapat kejelasan.</p>
                    <form method="post" action="<?= site_url("permintaan/{$p['id']}/status") ?>">
                        <?= csrf_field() ?>
                        <input type="hidden" name="ke" value="ditolak">
                        <label class="form-label" for="alasan">Alasan penolakan <span class="text-danger">*</span></label>
                        <textarea id="alasan" name="catatan" rows="2" required
                                  class="<?= kelas_input('catatan') ?>"
                                  placeholder="Contoh: kebutuhan belum jelas, mohon lengkapi deskripsi."><?= esc(old('catatan')) ?></textarea>
                        <?= galat_field('catatan') ?>
                        <button class="btn btn-danger mt-2 btn-icon">
                            <i class="bi bi-x-lg"></i> Tolak Permintaan
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>
</section>
<?php endif ?>

<?php if (peran() === 'admin' && $p['status'] === 'diverifikasi'): ?>
<section class="card">
    <div class="card-head"><i class="bi bi-send-check"></i> Setujui dan Tugaskan</div>
    <form method="post" action="<?= site_url("permintaan/{$p['id']}/status") ?>" class="card-body">
        <?= csrf_field() ?>
        <input type="hidden" name="ke" value="disetujui">

        <p class="hint mb-3">
            Tentukan prioritas dan pilih developer yang bertanggung jawab sebelum menyetujui.
        </p>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="prioritas">Prioritas <span class="text-danger">*</span></label>
                <select id="prioritas" name="prioritas" required class="form-select <?= session('errors.prioritas') ? 'is-invalid' : '' ?>">
                    <option value="">Pilih prioritas</option>
                    <?php foreach (\App\Domain\Status::PRIORITAS as $pr): ?>
                        <option value="<?= esc($pr) ?>" <?= old('prioritas') === $pr ? 'selected' : '' ?>>
                            <?= esc(ucfirst($pr)) ?>
                        </option>
                    <?php endforeach ?>
                </select>
                <?= galat_field('prioritas') ?>
            </div>

            <div class="col-md-6">
                <label class="form-label" for="developer_id">Developer <span class="text-danger">*</span></label>
                <select id="developer_id" name="developer_id" required class="form-select <?= session('errors.developer_id') ? 'is-invalid' : '' ?>">
                    <option value="">Pilih developer</option>
                    <?php foreach ($developers as $d): ?>
                        <option value="<?= esc($d['id']) ?>" <?= (string) old('developer_id') === (string) $d['id'] ? 'selected' : '' ?>>
                            <?= esc($d['nama']) ?>
                        </option>
                    <?php endforeach ?>
                </select>
                <?= galat_field('developer_id') ?>
            </div>
        </div>

        <button class="btn btn-primary mt-4 btn-icon">
            <i class="bi bi-check2-all"></i> Setujui dan Tugaskan
        </button>
    </form>
</section>
<?php endif ?>