<?php
/** @var array $barang */
/** @var array $penjualan */
/** @var array $barang_terjual */
/** @var array $rekap_terlaris */
/** @var array $supplier */
/** @var array $pelanggan */
/** @var int $total_jenis */
/** @var int $total_stok */
/** @var int $total_nilai_aset */
/** @var int $total_transaksi */
/** @var int $total_pendapatan */
/** @var int $total_unit_terjual */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Toko Komputer</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .card-stat {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            transition: transform 0.2s;
        }
        .card-stat:hover {
            transform: translateY(-3px);
        }
        .icon-box {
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
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            overflow: hidden;
        }
        .nav-pills .nav-link {
            color: #495057;
            background-color: #fff;
            border: 1px solid #dee2e6;
            margin-right: 6px;
            margin-bottom: 6px;
            border-radius: 8px;
        }
        .nav-pills .nav-link.active {
            background-color: #0d6efd;
            color: #fff;
            border-color: #0d6efd;
        }
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background-color: #fff;
            }
            .card-stat, .table-card {
                box-shadow: none;
                border: 1px solid #ddd;
            }
            .tab-pane {
                display: block !important;
                opacity: 1 !important;
                margin-bottom: 24px;
            }
        }
    </style>
</head>
<body>

<div class="container py-4">
    <!-- Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1 text-dark">
                <i class="bi bi-pc-display text-primary me-2"></i>Laporan Lengkap Toko Komputer
            </h2>
            <p class="text-muted mb-0">
                Dicetak pada: <?= date('d M Y, H:i'); ?> WIB
            </p>
        </div>
        <div class="no-print mt-2 mt-md-0 d-flex gap-2">
            <!-- Tombol Kembali ke Dashboard -->
            <a href="<?= base_url('/'); ?>" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
            <!-- Tombol Cetak -->
            <button onclick="window.print()" class="btn btn-primary">
                <i class="bi bi-printer me-1"></i> Cetak Laporan
            </button>
        </div>
    </div>

    <!-- Kartu Statistik -->
    <div class="row g-3 mb-4">
        <div class="col-lg-3 col-sm-6">
            <div class="card card-stat p-3 bg-white">
                <div class="d-flex align-items-center">
                    <div class="icon-box bg-primary bg-opacity-10 text-primary me-3">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block">Jenis Barang / Stok</small>
                        <h5 class="fw-bold mb-0"><?= number_format($total_jenis, 0, ',', '.'); ?> <small class="fw-normal text-muted">(<?= number_format($total_stok, 0, ',', '.'); ?> unit)</small></h5>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-sm-6">
            <div class="card card-stat p-3 bg-white">
                <div class="d-flex align-items-center">
                    <div class="icon-box bg-danger bg-opacity-10 text-danger me-3">
                        <i class="bi bi-bag-check"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block">Total Unit Terjual</small>
                        <h5 class="fw-bold mb-0"><?= number_format($total_unit_terjual, 0, ',', '.'); ?> unit</h5>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-sm-6">
            <div class="card card-stat p-3 bg-white">
                <div class="d-flex align-items-center">
                    <div class="icon-box bg-warning bg-opacity-10 text-warning me-3">
                        <i class="bi bi-receipt"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block">Total Transaksi</small>
                        <h5 class="fw-bold mb-0"><?= number_format($total_transaksi, 0, ',', '.'); ?> faktur</h5>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-sm-6">
            <div class="card card-stat p-3 bg-white">
                <div class="d-flex align-items-center">
                    <div class="icon-box bg-success bg-opacity-10 text-success me-3">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block">Total Pendapatan</small>
                        <h5 class="fw-bold mb-0">Rp <?= number_format($total_pendapatan, 0, ',', '.'); ?></h5>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigasi Tab -->
    <ul class="nav nav-pills mb-3 no-print" id="laporanTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active fw-semibold" id="barang-tab" data-bs-toggle="pill" data-bs-target="#tab-barang" type="button" role="tab">
                <i class="bi bi-laptop me-1"></i> Data Barang (<?= $total_jenis; ?>)
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-semibold" id="terjual-tab" data-bs-toggle="pill" data-bs-target="#tab-terjual" type="button" role="tab">
                <i class="bi bi-bag-check me-1"></i> Barang Terjual (<?= count($barang_terjual); ?>)
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-semibold" id="terlaris-tab" data-bs-toggle="pill" data-bs-target="#tab-terlaris" type="button" role="tab">
                <i class="bi bi-trophy me-1"></i> Barang Terlaris
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-semibold" id="penjualan-tab" data-bs-toggle="pill" data-bs-target="#tab-penjualan" type="button" role="tab">
                <i class="bi bi-cart-check me-1"></i> Riwayat Penjualan (<?= $total_transaksi; ?>)
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-semibold" id="mitra-tab" data-bs-toggle="pill" data-bs-target="#tab-mitra" type="button" role="tab">
                <i class="bi bi-people me-1"></i> Supplier & Pelanggan
            </button>
        </li>
    </ul>

    <!-- Isi Tab -->
    <div class="tab-content" id="laporanTabContent">
        <!-- TAB 1: DATA BARANG -->
        <div class="tab-pane fade show active" id="tab-barang" role="tabpanel">
            <div class="card table-card bg-white">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">Daftar Inventaris Barang</h5>
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">
                        Nilai Aset: Rp <?= number_format($total_nilai_aset, 0, ',', '.'); ?>
                    </span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">No</th>
                                <th>Kode</th>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th>Supplier</th>
                                <th class="text-end">Harga</th>
                                <th class="text-center">Stok</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($barang)) : ?>
                                <tr>
                                    <td colspan="8" class="text-center py-4 text-muted">Belum ada data barang.</td>
                                </tr>
                            <?php else : ?>
                                <?php $no = 1; foreach ($barang as $row) : ?>
                                    <?php
                                        $stok = (int) ($row['stok'] ?? 0);
                                        if ($stok <= 0) {
                                            $badge = '<span class="badge bg-danger">Habis</span>';
                                        } elseif ($stok <= 5) {
                                            $badge = '<span class="badge bg-warning text-dark">Menipis</span>';
                                        } else {
                                            $badge = '<span class="badge bg-success">Tersedia</span>';
                                        }
                                    ?>
                                    <tr>
                                        <td class="ps-3"><?= $no++; ?></td>
                                        <td><span class="badge bg-secondary bg-opacity-10 text-dark font-monospace"><?= esc($row['kode'] ?? '-'); ?></span></td>
                                        <td class="fw-semibold"><?= esc($row['nama'] ?? '-'); ?></td>
                                        <td><?= esc($row['nama_kategori'] ?? '-'); ?></td>
                                        <td><?= esc($row['nama_supplier'] ?? '-'); ?></td>
                                        <td class="text-end">Rp <?= number_format((int) ($row['harga'] ?? 0), 0, ',', '.'); ?></td>
                                        <td class="text-center fw-bold"><?= $stok; ?></td>
                                        <td class="text-center"><?= $badge; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- TAB 2: DAFTAR BARANG YANG TERJUAL -->
        <div class="tab-pane fade" id="tab-terjual" role="tabpanel">
            <div class="card table-card bg-white">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">Daftar Rincian Barang yang Terjual</h5>
                    <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2">
                        Total Terjual: <?= number_format($total_unit_terjual, 0, ',', '.'); ?> unit
                    </span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">No</th>
                                <th>No. Faktur</th>
                                <th>Tanggal</th>
                                <th>Kode</th>
                                <th>Nama Barang</th>
                                <th>Pelanggan</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Harga Satuan</th>
                                <th class="text-end pe-3">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($barang_terjual)) : ?>
                                <tr>
                                    <td colspan="9" class="text-center py-4 text-muted">Belum ada barang yang terjual.</td>
                                </tr>
                            <?php else : ?>
                                <?php $no = 1; foreach ($barang_terjual as $row) : ?>
                                    <tr>
                                        <td class="ps-3"><?= $no++; ?></td>
                                        <td><span class="badge bg-info bg-opacity-10 text-dark font-monospace"><?= esc($row['no_faktur'] ?? '-'); ?></span></td>
                                        <td><?= date('d/m/Y H:i', strtotime($row['tanggal'])); ?></td>
                                        <td><span class="badge bg-secondary bg-opacity-10 text-dark font-monospace"><?= esc($row['kode'] ?? '-'); ?></span></td>
                                        <td class="fw-semibold"><?= esc($row['nama_barang'] ?? '-'); ?></td>
                                        <td><?= esc($row['nama_pelanggan'] ?? 'Umum'); ?></td>
                                        <td class="text-center fw-bold"><?= (int) ($row['qty'] ?? 0); ?></td>
                                        <td class="text-end">Rp <?= number_format((int) ($row['harga'] ?? 0), 0, ',', '.'); ?></td>
                                        <td class="text-end pe-3 fw-semibold text-primary">Rp <?= number_format((int) ($row['subtotal'] ?? 0), 0, ',', '.'); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- TAB 3: REKAP BARANG TERLARIS -->
        <div class="tab-pane fade" id="tab-terlaris" role="tabpanel">
            <div class="card table-card bg-white">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">Rekap Barang Paling Laris</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Peringkat</th>
                                <th>Kode</th>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th class="text-center">Total Terjual (Qty)</th>
                                <th class="text-end pe-3">Total Omzet</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($rekap_terlaris)) : ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">Belum ada data rekap penjualan barang.</td>
                                </tr>
                            <?php else : ?>
                                <?php $rank = 1; foreach ($rekap_terlaris as $row) : ?>
                                    <tr>
                                        <td class="ps-3">
                                            <?php if ($rank == 1) : ?>
                                                <span class="badge bg-warning text-dark"><i class="bi bi-trophy-fill me-1"></i> #1</span>
                                            <?php elseif ($rank == 2) : ?>
                                                <span class="badge bg-secondary">#2</span>
                                            <?php elseif ($rank == 3) : ?>
                                                <span class="badge bg-danger bg-opacity-75">#3</span>
                                            <?php else : ?>
                                                <span class="text-muted fw-semibold">#<?= $rank; ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td><span class="badge bg-secondary bg-opacity-10 text-dark font-monospace"><?= esc($row['kode'] ?? '-'); ?></span></td>
                                        <td class="fw-semibold"><?= esc($row['nama_barang'] ?? '-'); ?></td>
                                        <td><?= esc($row['nama_kategori'] ?? '-'); ?></td>
                                        <td class="text-center fw-bold"><?= (int) ($row['total_qty'] ?? 0); ?> unit</td>
                                        <td class="text-end pe-3 fw-bold text-success">Rp <?= number_format((int) ($row['total_omzet'] ?? 0), 0, ',', '.'); ?></td>
                                    </tr>
                                <?php $rank++; endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- TAB 4: RIWAYAT PENJUALAN -->
        <div class="tab-pane fade" id="tab-penjualan" role="tabpanel">
            <div class="card table-card bg-white">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">Riwayat Transaksi Penjualan (Per Faktur)</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">No</th>
                                <th>No. Faktur</th>
                                <th>Tanggal</th>
                                <th>Kasir</th>
                                <th>Pelanggan</th>
                                <th class="text-end">Total</th>
                                <th class="text-end">Bayar</th>
                                <th class="text-end pe-3">Kembalian</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($penjualan)) : ?>
                                <tr>
                                    <td colspan="8" class="text-center py-4 text-muted">Belum ada transaksi penjualan.</td>
                                </tr>
                            <?php else : ?>
                                <?php $no = 1; foreach ($penjualan as $row) : ?>
                                    <?php
                                        $total = (int) ($row['total'] ?? 0);
                                        $bayar = (int) ($row['bayar'] ?? 0);
                                        $kembalian = $bayar - $total;
                                    ?>
                                    <tr>
                                        <td class="ps-3"><?= $no++; ?></td>
                                        <td><span class="badge bg-info bg-opacity-10 text-dark font-monospace"><?= esc($row['no_faktur'] ?? '-'); ?></span></td>
                                        <td><?= date('d/m/Y H:i', strtotime($row['tanggal'])); ?></td>
                                        <td><?= esc($row['nama_kasir'] ?? '-'); ?></td>
                                        <td><?= esc($row['nama_pelanggan'] ?? 'Umum'); ?></td>
                                        <td class="text-end fw-semibold">Rp <?= number_format($total, 0, ',', '.'); ?></td>
                                        <td class="text-end">Rp <?= number_format($bayar, 0, ',', '.'); ?></td>
                                        <td class="text-end pe-3 text-success">Rp <?= number_format($kembalian, 0, ',', '.'); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- TAB 5: SUPPLIER & PELANGGAN -->
        <div class="tab-pane fade" id="tab-mitra" role="tabpanel">
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="card table-card bg-white">
                        <div class="card-header bg-white py-3">
                            <h6 class="mb-0 fw-bold"><i class="bi bi-truck me-1 text-primary"></i> Daftar Supplier (<?= count($supplier); ?>)</h6>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-3">Nama</th>
                                        <th>Telepon</th>
                                        <th>Alamat</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($supplier)) : ?>
                                        <tr><td colspan="3" class="text-center py-3 text-muted">Belum ada data supplier.</td></tr>
                                    <?php else : foreach ($supplier as $s) : ?>
                                        <tr>
                                            <td class="ps-3 fw-semibold"><?= esc($s['nama'] ?? '-'); ?></td>
                                            <td><?= esc($s['telepon'] ?? '-'); ?></td>
                                            <td><?= esc($s['alamat'] ?? '-'); ?></td>
                                        </tr>
                                    <?php endforeach; endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card table-card bg-white">
                        <div class="card-header bg-white py-3">
                            <h6 class="mb-0 fw-bold"><i class="bi bi-person-badge me-1 text-success"></i> Daftar Pelanggan (<?= count($pelanggan); ?>)</h6>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-3">Nama</th>
                                        <th>Telepon</th>
                                        <th>Alamat</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($pelanggan)) : ?>
                                        <tr><td colspan="3" class="text-center py-3 text-muted">Belum ada data pelanggan.</td></tr>
                                    <?php else : foreach ($pelanggan as $pl) : ?>
                                        <tr>
                                            <td class="ps-3 fw-semibold"><?= esc($pl['nama'] ?? '-'); ?></td>
                                            <td><?= esc($pl['telepon'] ?? '-'); ?></td>
                                            <td><?= esc($pl['alamat'] ?? '-'); ?></td>
                                        </tr>
                                    <?php endforeach; endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>