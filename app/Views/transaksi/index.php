<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Transaksi - Toko Komputer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container my-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Data Transaksi Penjualan</h3>
            <p class="text-muted mb-0">Kelola riwayat penjualan dan cek pembayaran.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= base_url('/') ?>" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
            <a href="<?= base_url('transaksi/create') ?>" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i>Tambah Transaksi
            </a>
        </div>
    </div>

    <?php if (session()->getFlashdata('pesan')) : ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= esc(session()->getFlashdata('pesan')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>No</th>
                            <th>No Faktur</th>
                            <th>Tanggal</th>
                            <th>Kasir</th>
                            <th>Pelanggan</th>
                            <th class="text-end">Total</th>
                            <th class="text-end">Bayar</th>
                            <th class="text-end">Kembali</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($transaksi)) : ?>
                            <?php $no = 1; foreach ($transaksi as $row) : ?>
                                <?php $kembali = ($row['bayar'] ?? 0) - ($row['total'] ?? 0); ?>
                                <tr>
                                    <td class="text-center"><?= $no++ ?></td>
                                    <td class="text-center fw-bold text-primary"><?= esc($row['no_faktur']) ?></td>
                                    <td class="text-center"><?= date('d/m/Y H:i', strtotime($row['tanggal'])) ?></td>
                                    <td><?= esc($row['nama_kasir'] ?? '-') ?></td>
                                    <td><?= esc($row['nama_pelanggan'] ?? 'Umum') ?></td>
                                    <td class="text-end fw-bold">Rp <?= number_format($row['total'], 0, ',', '.') ?></td>
                                    <td class="text-end text-success">Rp <?= number_format($row['bayar'], 0, ',', '.') ?></td>
                                    <td class="text-end">Rp <?= number_format($kembali, 0, ',', '.') ?></td>
                                    <td class="text-center">
                                        <a href="<?= base_url('transaksi/detail/' . $row['id']) ?>" class="btn btn-sm btn-outline-info">Detail</a>
                                        <a href="<?= base_url('transaksi/cetak/' . $row['id']) ?>" class="btn btn-sm btn-outline-secondary" target="_blank">Cetak</a>
                                        <a href="<?= base_url('transaksi/delete/' . $row['id']) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin ingin menghapus transaksi ini?')">Hapus</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="9" class="text-center py-4 text-muted">Belum ada data transaksi.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>