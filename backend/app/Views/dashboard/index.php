<h1>Halo, <?= esc(session('nama')) ?> (<?= esc(session('peran')) ?>)</h1>
<form method="post" action="<?= site_url('logout') ?>">
    <?= csrf_field() ?>
    <button>Keluar</button>
</form>