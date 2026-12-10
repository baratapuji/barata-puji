<section class="card">
    <div class="card-head">
        <i class="bi bi-clock-history"></i> Riwayat Status
        <span class="ms-auto badge rounded-pill fw-semibold"
              style="background:#f1f5f9;color:var(--spa-muted);font-size:.7rem">
            <?= count($riwayat) ?> perubahan
        </span>
    </div>

    <?php if (empty($riwayat)): ?>
        <div class="spa-empty">
            <i class="bi bi-clock-history"></i>
            <p>Belum ada riwayat perubahan status.</p>
        </div>
    <?php else: ?>
        <div class="card-body py-3">
            <ul class="spa-timeline">
                <?php foreach ($riwayat as $r):
                    $cls = '';
                    if ($r['status_ke'] === 'ditolak') $cls = 'spa-timeline-item--rejected';
                    elseif ($r['status_ke'] === 'selesai') $cls = 'spa-timeline-item--done';
                ?>
                    <li class="spa-timeline-item <?= $cls ?>">
                        <div class="d-flex flex-wrap align-items-center gap-1">
                            <?php if ($r['status_dari']): ?>
                                <?= badge_status($r['status_dari']) ?>
                                <i class="bi bi-arrow-right text-muted-spa" style="font-size:.7rem"></i>
                            <?php else: ?>
                                <span class="text-muted-spa" style="font-size:.72rem">Dibuat dengan status</span>
                            <?php endif ?>
                            <?= badge_status($r['status_ke']) ?>
                        </div>

                        <p class="spa-timeline-meta">
                            <i class="bi bi-person me-1"></i><?= esc($r['user_nama']) ?>
                            &middot;
                            <i class="bi bi-clock me-1"></i><?= fmt_tgl($r['waktu'], true) ?>
                        </p>

                        <?php if (! empty($r['catatan'])): ?>
                            <p class="spa-timeline-note mb-0">
                                <i class="bi bi-chat-left-quote me-1 text-muted-spa"></i>
                                <?= esc($r['catatan']) ?>
                            </p>
                        <?php endif ?>
                    </li>
                <?php endforeach ?>
            </ul>
        </div>
    <?php endif ?>
</section>