<?php
$navLink = static function (string $pola, string $url, string $teks): string {
    $aktif = url_is($pola) ? 'active' : '';
    return '<a class="nav-link ' . $aktif . '" href="' . site_url($url) . '">' . esc($teks) . '</a>';
};
$inisial = strtoupper(substr(nama_user(), 0, 2));
?>
<nav class="navbar navbar-expand-md sticky-top spa-navbar">
    <div class="container">
        <a class="navbar-brand spa-brand" href="<?= site_url('dashboard') ?>">
            <span class="spa-brand-mark"><i class="bi bi-grid-1x2-fill"></i></span>
            <span>Permintaan<span style="color:var(--spa-primary)">Aplikasi</span></span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse"
                data-bs-target="#navMain" aria-controls="navMain" aria-label="Menu">
            <i class="bi bi-list fs-4"></i>
        </button>

        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav me-auto ms-md-4 mt-2 mt-md-0">
                <li class="nav-item"><?= $navLink('dashboard*', 'dashboard', 'Dashboard') ?></li>
                <li class="nav-item"><?= $navLink('permintaan', 'permintaan', 'Permintaan') ?></li>
                <?php if (peran() === 'operator'): ?>
                    <li class="nav-item"><?= $navLink('permintaan/baru', 'permintaan/baru', 'Ajukan Baru') ?></li>
                <?php endif ?>
                <?php if (peran() === 'admin'): ?>
                    <li class="nav-item"><?= $navLink('pengguna*', 'pengguna', 'Pengguna') ?></li>
                    <li class="nav-item"><?= $navLink('perangkat-daerah*', 'perangkat-daerah', 'Perangkat Daerah') ?></li>
                <?php endif ?>
            </ul>

            <div class="dropdown mt-3 mt-md-0">
                <button class="user-pill dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="avatar"><?= esc($inisial) ?></span>
                    <span class="d-flex flex-column text-start">
                        <span class="user-name"><?= esc(nama_user()) ?></span>
                        <span class="user-role"><?= esc(ucfirst(peran())) ?></span>
                    </span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2" style="border-radius:.75rem;min-width:12rem">
                    <li class="px-3 py-2">
                        <div class="fw-semibold" style="font-size:.85rem"><?= esc(nama_user()) ?></div>
                        <div class="text-muted-spa" style="font-size:.72rem"><?= esc(peran()) ?></div>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="post" action="<?= site_url('logout') ?>">
                            <?= csrf_field() ?>
                            <button class="dropdown-item d-flex align-items-center gap-2 text-danger">
                                <i class="bi bi-box-arrow-right"></i> Keluar
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>