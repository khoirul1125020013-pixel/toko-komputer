<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<form action="<?= site_url('login') ?>" method="post" class="card card-body mx-auto" style="max-width: 360px">
    <?= csrf_field() ?>
    <h4>Login</h4>
    <input name="username" class="form-control mb-2" placeholder="Username" required>
    <input name="password" type="password" class="form-control mb-3" placeholder="Password" required>
    <button class="btn btn-primary">Masuk</button>
</form>
<?= $this->endSection() ?>
