<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Toko Komputer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <?php if (session('user_id')): ?>
        <nav class="navbar navbar-dark bg-dark px-3">
            <a class="navbar-brand" href="<?= site_url('/') ?>">Toko Komputer</a>
            <div class="me-auto">
                <a class="btn btn-sm btn-dark" href="<?= site_url('/') ?>">Dashboard</a>
                <a class="btn btn-sm btn-dark" href="<?= site_url('barang') ?>">Barang</a>
                <a class="btn btn-sm btn-dark" href="<?= site_url('laporan') ?>">Laporan</a>
            </div>
            <form action="<?= site_url('logout') ?>" method="post" class="text-white">
                <?= csrf_field() ?>
                <?= esc(session('nama')) ?> (<?= esc(session('role')) ?>)
                <button class="btn btn-sm btn-outline-light ms-2">Logout</button>
            </form>
        </nav>
    <?php endif ?>
    <main class="container py-4">
        <?php if (session('error')): ?>
            <div class="alert alert-danger"><?= esc(session('error')) ?></div>
        <?php endif ?>
        <?= $this->renderSection('content') ?>
    </main>
</body>

</html>