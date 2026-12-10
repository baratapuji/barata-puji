<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($judul ?? 'Sistem Permintaan') ?> — Permintaan Aplikasi</title>
    
    <!-- WAJIB ADA: Bootstrap 5 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <!-- WAJIB ADA: Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- WAJIB ADA: File Tema Kita -->
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
    <link rel="icon" type="image/svg+xml" href="<?= base_url('favicon.svg') ?>">
    
    <?= $this->renderSection('css') ?>
</head>
<body>
<?= $this->include('partials/navbar') ?>

<main class="spa-page">
    <?= $this->include('partials/flash') ?>
    <?= $this->renderSection('isi') ?>
</main>

<!-- WAJIB ADA: Bootstrap 5 JS (untuk Modal & Dropdown) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?= $this->renderSection('js') ?>
</body>
</html>