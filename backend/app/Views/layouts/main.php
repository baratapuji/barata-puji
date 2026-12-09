<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($judul ?? 'Sistem Permintaan') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <?= $this->renderSection('css') ?>
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-md navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="<?= site_url('dashboard') ?>">Permintaan Aplikasi</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="<?= site_url('dashboard') ?>">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= site_url('permintaan') ?>">Permintaan</a></li>
                <?php if (session('peran') === 'operator'): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('permintaan/baru') ?>">Ajukan Baru</a></li>
                <?php endif ?>
            </ul>
            <span class="navbar-text me-md-3"><?= esc(session('nama')) ?> (<?= esc(session('peran')) ?>)</span>
            <form method="post" action="<?= site_url('logout') ?>" class="mt-2 mt-md-0">
                <?= csrf_field() ?>
                <button class="btn btn-outline-light btn-sm">Keluar</button>
            </form>
        </div>
    </div>
</nav>

<main class="container py-4">
    <?php if (session('sukses')): ?>
        <div class="alert alert-success"><?= esc(session('sukses')) ?></div>
    <?php endif ?>
    <?php if (session('error')): ?>
        <div class="alert alert-danger"><?= esc(session('error')) ?></div>
    <?php endif ?>

    <?= $this->renderSection('isi') ?>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?= $this->renderSection('js') ?>
</body>
</html>