<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Transaksi - Toko Komputer</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar-brand {
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        .stat-card {
            border: none;
            border-radius: 12px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08) !important;
        }
        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }
        .table-card {
            border: none;
            border-radius: 12px;
            overflow: hidden;
        }
        .table thead th {
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 14px 12px;
            border-bottom: none;
        }
        .table tbody td {
            padding: 13px 12px;
            vertical-align: middle;
        }
        .badge-faktur {
            background-color: #e7f1ff;
            color: #0d6efd;
            font-weight: 600;
            padding: 6px 10px;
            border-radius: 6px;
        }
        .empty-state {
            padding: 50px 20px;
        }
    </style>
</head>
<body>

<?php
    // Hitung statistik ringkasan langsung dari data $transaksi
    $totalTransaksi = is_array($transaksi) ? count($transaksi) : 0;
    $totalOmzet     = 0;
    $trxHariIni     = 0;
    $hariIni        = date('Y-m-d');

    if (!empty($transaksi)) {
        foreach ($transaksi as $t) {
            $totalOmzet += (int) ($t['total'] ?? 0);
            if (!empty($t['tanggal']) && date('Y-m-d', strtotime($t['tanggal'])) === $hariIni) {
                $trxHariIni++;
            }
        }
    }
    $rataRata = $totalTransaksi > 0 ? ($totalOmzet / $totalTransaksi) : 0;
?>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="<?= base_url('/') ?>">
            <i class="bi bi-pc-display-horizontal me-2"></i>Toko Komputer
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('/') ?>">
                        <i class="bi bi-speedometer2 me-1"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active fw-semibold" href="<?= base_url('transaksi') ?>">
                        <i class="bi bi-receipt me-1"></i>Transaksi
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container my-4">
    <!-- Header Halaman -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h3 class="fw-bold mb-1 text-dark">
                <i class="bi bi-cart-check-fill text-primary me-2"></i>Data Transaksi Penjualan
            </h3>
            <p class="text-muted mb-0">Kelola riwayat penjualan, cek pembayaran, dan pantau omzet toko secara real-time.</p>
        </div>
        <div class="d-flex gap-2">
            <button onclick="window.print()" class="btn btn-outline-secondary">
                <i class="bi bi-printer me-1"></i>Cetak Laporan
            </button>
            <a href="<?= base_url('transaksi/create') ?>" class="btn btn-primary shadow-sm">
                <i class="bi bi-plus-circle me-1"></i>Tambah Transaksi
            </a>
        </div>
    </div>

    <!-- Flash Message -->
    <?php if (session()->getFlashdata('pesan')) : ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i><?= esc(session()->getFlashdata('pesan')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Kartu Statistik Ringkasan -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card stat-card shadow-sm h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted small mb-1 fw-semibold">TOTAL TRANSAKSI</p>
                        <h4 class="fw-bold mb-0"><?= number_format($totalTransaksi, 0, ',', '.') ?></h4>
                    </div>
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-receipt-cutoff"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card stat-card shadow-sm h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted small mb-1 fw-semibold">TOTAL PENDAPATAN</p>
                        <h4 class="fw-bold mb-0 text-success">Rp <?= number_format($totalOmzet, 0, ',', '.') ?></h4>
                    </div>
                    <div class="stat-icon bg-success bg-opacity-10 text-success">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card stat-card shadow-sm h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted small mb-1 fw-semibold">TRANSAKSI HARI INI</p>
                        <h4 class="fw-bold mb-0 text-warning"><?= number_format($trxHariIni, 0, ',', '.') ?></h4>
                    </div>
                    <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card stat-card shadow-sm h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted small mb-1 fw-semibold">RATA-RATA TRANSAKSI</p>
                        <h4 class="fw-bold mb-0 text-info">Rp <?= number_format($rataRata, 0, ',', '.') ?></h4>
                    </div>
                    <div class="stat-icon bg-info bg-opacity-10 text-info">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Tabel Transaksi -->
    <div class="card table-card shadow-sm">
        <div class="card-header bg-white py-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 border-bottom">
            <h5 class="mb-0 fw-bold text-dark">
                <i class="bi bi-table me-2 text-primary"></i>Daftar Riwayat Transaksi
            </h5>
            <div class="input-group" style="max-width: 320px;">
                <span class="input-group-text bg-light border-end-0">
                    <i class="bi bi-search text-muted"></i>
                </span>
                <input type="text" id="searchInput" class="form-control bg-light border-start-0" placeholder="Cari faktur, kasir, pelanggan...">
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="tabelTransaksi">
                    <thead class="table-dark text-center">
                        <tr>
                            <th style="width: 5%;">No</th>
                            <th>No Faktur</th>
                            <th>Tanggal</th>
                            <th>Kasir</th>
                            <th>Pelanggan</th>
                            <th class="text-end">Total</th>
                            <th class="text-end">Bayar</th>
                            <th class="text-end">Kembali</th>
                            <th style="width: 16%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($transaksi)) : ?>
                            <?php $no = 1; ?>
                            <?php foreach ($transaksi as $row) : ?>
                                <?php $kembali = ($row['bayar'] ?? 0) - ($row['total'] ?? 0); ?>
                                <tr>
                                    <td class="text-center text-muted fw-semibold"><?= $no++ ?></td>
                                    <td class="text-center">
                                        <span class="badge-faktur">
                                            <i class="bi bi-hash"></i><?= esc($row['no_faktur']) ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="small fw-semibold"><?= date('d/m/Y', strtotime($row['tanggal'])) ?></div>
                                        <div class="text-muted" style="font-size: 0.78rem;">
                                            <i class="bi bi-clock me-1"></i><?= date('H:i', strtotime($row['tanggal'])) ?> WIB
                                        </div>
                                    </td>
                                    <td>
                                        <i class="bi bi-person-badge text-primary me-1"></i>
                                        <?= esc($row['nama_kasir'] ?? '-') ?>
                                    </td>
                                    <td>
                                        <?php if (!empty($row['nama_pelanggan'])) : ?>
                                            <span class="badge bg-light text-dark border">
                                                <i class="bi bi-person me-1"></i><?= esc($row['nama_pelanggan']) ?>
                                            </span>
                                        <?php else : ?>
                                            <span class="badge bg-secondary bg-opacity-10 text-secondary">
                                                <i class="bi bi-people me-1"></i>Umum
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end fw-bold text-dark">
                                        Rp <?= number_format($row['total'], 0, ',', '.') ?>
                                    </td>
                                    <td class="text-end text-success fw-semibold">
                                        Rp <?= number_format($row['bayar'], 0, ',', '.') ?>
                                    </td>
                                    <td class="text-end">
                                        <span class="badge bg-success bg-opacity-10 text-success fw-semibold px-2 py-1">
                                            Rp <?= number_format($kembali, 0, ',', '.') ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="<?= base_url('transaksi/detail/' . $row['id']) ?>" class="btn btn-outline-info" title="Lihat Detail">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="<?= base_url('transaksi/cetak/' . $row['id']) ?>" class="btn btn-outline-secondary" title="Cetak Struk" target="_blank">
                                                <i class="bi bi-printer"></i>
                                            </a>
                                            <a href="<?= base_url('transaksi/delete/' . $row['id']) ?>" class="btn btn-outline-danger" title="Hapus Transaksi" onclick="return confirm('Yakin ingin menghapus transaksi <?= esc($row['no_faktur']) ?>?')">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="9" class="text-center empty-state">
                                    <i class="bi bi-inbox text-muted" style="font-size: 3.5rem;"></i>
                                    <h5 class="fw-bold text-secondary mt-3 mb-1">Belum ada data transaksi</h5>
                                    <p class="text-muted small mb-3">Data penjualan yang kamu buat akan muncul secara otomatis di tabel ini.</p>
                                    <a href="<?= base_url('transaksi/create') ?>" class="btn btn-primary btn-sm px-3">
                                        <i class="bi bi-plus-circle me-1"></i>Buat Transaksi Pertama
                                    </a>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white py-3 text-muted small d-flex justify-content-between align-items-center">
            <span>Menampilkan <strong><?= $totalTransaksi ?></strong> data transaksi</span>
            <span>Toko Komputer &copy; <?= date('Y') ?></span>
        </div>
    </div>
</div>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Script Pencarian Langsung (Live Search) -->
<script>
    document.getElementById('searchInput').addEventListener('keyup', function () {
        const keyword = this.value.toLowerCase();
        const rows = document.querySelectorAll('#tabelTransaksi tbody tr');

        rows.forEach(function (row) {
            const text = row.innerText.toLowerCase();
            row.style.display = text.includes(keyword) ? '' : 'none';
        });
    });
</script>

</body>
</html>