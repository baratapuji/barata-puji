<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5" style="max-width: 400px">
    <h1 class="h4 mb-3">Masuk</h1>
    <?php if (session('error')): ?>
        <div class="alert alert-danger"><?= esc(session('error')) ?></div>
    <?php endif ?>
    <form method="post" action="<?= site_url('login') ?>">
        <?= csrf_field() ?>
        <label class="form-label" for="username">Username</label>
        <input class="form-control mb-3" id="username" name="username" value="<?= esc(old('username')) ?>" required>
        <label class="form-label" for="password">Password</label>
        <input class="form-control mb-3" type="password" id="password" name="password" required>
        <button class="btn btn-primary w-100">Masuk</button>
    </form>
</div>
</body>
</html>