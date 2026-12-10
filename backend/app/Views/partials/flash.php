<?php if (session('sukses')): ?>
    <div class="mb-4 rounded border border-green-200 bg-green-50 px-4 py-2.5 text-sm text-green-800"><?= esc(session('sukses')) ?></div>
<?php endif ?>
<?php if (session('error')): ?>
    <div class="mb-4 rounded border border-red-200 bg-red-50 px-4 py-2.5 text-sm text-red-800"><?= esc(session('error')) ?></div>
<?php endif ?>
