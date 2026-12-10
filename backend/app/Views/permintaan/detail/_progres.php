<?php if ($progres): ?>
<section class="card">
    <div class="card-head">
        <i class="bi bi-activity"></i> Catatan Progres
        <span class="ms-auto badge rounded-pill fw-semibold"
              style="background:var(--spa-primary-soft);color:var(--spa-primary);font-size:.7rem">
            <?= count($progres) ?>
        </span>
    </div>

    <ul class="list-unstyled mb-0">
        <?php foreach ($progres as $c):
            $inisial = strtoupper(substr($c['user_nama'], 0, 2));
        ?>
            <li class="progress-item">
                <div class="d-flex align-items-center gap-2">
                    <span class="avatar-sm"><?= esc($inisial) ?></span>
                    <div>
                        <div class="fw-semibold" style="font-size:.82rem;color:var(--spa-text)">
                            <?= esc($c['user_nama']) ?>
                        </div>
                        <div class="hint" style="margin:0;font-size:.7rem">
                            <?= fmt_tgl($c['created_at'], true) ?>
                        </div>
                    </div>
                </div>
                <div class="progress-body"><?= esc($c['isi']) ?></div>
            </li>
        <?php endforeach ?>
    </ul>
</section>
<?php endif ?>