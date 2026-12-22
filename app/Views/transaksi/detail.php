<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Transaksi - <?= esc($transaksi['no_faktur']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container my-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold mb-0"><i class="bi bi-receipt text-primary me-2"></i>Detail Transaksi</h3>
        <div class="d-flex gap-2">
            <a href="<?= base_url('transaksi/cetak/' . $transaksi['id']) ?>" target="_blank" class="btn btn-secondary">
                <i class="bi bi-printer me-1"></i>Cetak Struk
            </a>
            <a href="<?= base_url('transaksi') ?>" class="btn btn-outline-primary">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="row mb-4">
                <div class="col-md-6">
                    <p class="mb-1"><strong>No Faktur:</strong> <?= esc($transaksi['no_faktur']) ?></p>
                    <p class="mb-1"><strong>Tanggal:</strong> <?= date('d/m/Y H:i', strtotime($transaksi['tanggal'])) ?> WIB</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="mb-1"><strong>Kasir:</strong> <?= esc($transaksi['nama_kasir']) ?></p>
                    <p class="mb-1"><strong>Pelanggan:</strong> <?= esc($transaksi['nama_pelanggan'] ?? 'Umum') ?></p>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th class="text-end">Harga</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($details as $d) : ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>
                                <td class="text-center"><?= esc($d['kode']) ?></td>
                                <td><?= esc($d['nama_barang']) ?></td>
                                <td class="text-end">Rp <?= number_format($d['harga'], 0, ',', '.') ?></td>
                                <td class="text-center"><?= $d['qty'] ?></td>
                                <td class="text-end fw-semibold">Rp <?= number_format($d['subtotal'], 0, ',', '.') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="5" class="text-end">Total</th>
                            <th class="text-end text-primary">Rp <?= number_format($transaksi['total'], 0, ',', '.') ?></th>
                        </tr>
                        <tr>
                            <th colspan="5" class="text-end">Bayar</th>
                            <th class="text-end text-success">Rp <?= number_format($transaksi['bayar'], 0, ',', '.') ?></th>
                        </tr>
                        <tr>
                            <th colspan="5" class="text-end">Kembali</th>
                            <th class="text-end">Rp <?= number_format($transaksi['bayar'] - $transaksi['total'], 0, ',', '.') ?></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>