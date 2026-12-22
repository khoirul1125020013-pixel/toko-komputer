<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<h3>Dashboard</h3>
<div class="row g-3">
    <?php foreach (['Barang' => $barang, 'Pelanggan' => $pelanggan, 'Penjualan' => $penjualan] as $label => $jumlah): ?>
        <div class="col-md-4">
            <div class="card card-body">
                <div><?= $label ?></div>
                <h2><?= $jumlah ?></h2>
            </div>
        </div>
    <?php endforeach ?>
</div>
<?= $this->endSection() ?>
