<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($judul ?? 'Masuk') ?> — Permintaan Aplikasi</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
    <link rel="icon" type="image/svg+xml" href="<?= base_url('favicon.svg') ?>">
</head>
<body>
<div class="auth-shell">
    <aside class="auth-hero">
        <div class="brand-hero">
            <span class="spa-brand-mark"><i class="bi bi-grid-1x2-fill"></i></span>
            <span>Permintaan&nbsp;Aplikasi</span>
        </div>

        <div style="max-width:34rem;">
            <span class="spa-eyebrow" style="color:#a5b4fc;">Diskominfo Lampung Utara</span>
            <h1 class="mt-2">Kelola permintaan pengembangan aplikasi perangkat daerah — dari satu tempat.</h1>
            <p class="lead-hero mt-2">
                Verifikasi, prioritaskan, dan pantau setiap permintaan sampai tuntas.
                Transparan untuk operator, terukur untuk admin, terarah untuk developer.
            </p>
            <ul class="auth-features">
                <li><i class="bi bi-check2"></i> Nomor permintaan otomatis & riwayat status terlacak</li>
                <li><i class="bi bi-check2"></i> Alur verifikasi berjenjang dengan penugasan developer</li>
                <li><i class="bi bi-check2"></i> Pantau progres real-time dari web & mobile</li>
            </ul>
        </div>

        <p class="auth-foot mb-0">&copy; <?= date('Y') ?> Dinas Komunikasi dan Informatika Kabupaten Lampung Utara</p>
    </aside>

    <main class="auth-form-side">
        <?= $this->renderSection('isi') ?>
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>