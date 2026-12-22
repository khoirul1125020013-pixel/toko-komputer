<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Transaksi - Toko Komputer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container my-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold mb-0"><i class="bi bi-cart-plus text-primary me-2"></i>Tambah Transaksi Baru</h3>
        <a href="<?= base_url('transaksi') ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>

    <?php if (session()->getFlashdata('error')) : ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-triangle-fill me-2"></i><?= esc(session()->getFlashdata('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <form action="<?= base_url('transaksi/store') ?>" method="post">
        <?= csrf_field() ?>

        <div class="card shadow-sm border-0 mb-3">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">No Faktur</label>
                        <input type="text" name="no_faktur" class="form-control bg-light fw-bold" value="<?= esc($no_faktur) ?>" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Pelanggan</label>
                        <select name="pelanggan_id" class="form-select">
                            <option value="">-- Pelanggan Umum --</option>
                            <?php foreach ($pelanggan as $p) : ?>
                                <option value="<?= $p['id'] ?>"><?= esc($p['nama']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0 mb-3">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-box-seam me-2 text-primary"></i>Daftar Barang</h6>
                <button type="button" class="btn btn-sm btn-primary" id="btnTambahBaris">
                    <i class="bi bi-plus-circle me-1"></i>Tambah Barang
                </button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0" id="tabelBarang">
                        <thead class="table-light text-center">
                            <tr>
                                <th style="width: 40%;">Barang</th>
                                <th style="width: 18%;">Harga Satuan</th>
                                <th style="width: 12%;">Qty</th>
                                <th style="width: 20%;">Subtotal</th>
                                <th style="width: 10%;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="baris-barang">
                                <td>
                                    <select name="barang_id[]" class="form-select select-barang" required>
                                        <option value="" data-harga="0">-- Pilih Barang --</option>
                                        <?php foreach ($barang as $b) : ?>
                                            <option value="<?= $b['id'] ?>" data-harga="<?= $b['harga'] ?>" data-stok="<?= $b['stok'] ?>">
                                                <?= esc($b['kode']) ?> - <?= esc($b['nama']) ?> (Stok: <?= $b['stok'] ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>
                                <td class="text-end harga-text">Rp 0</td>
                                <td>
                                    <input type="number" name="qty[]" class="form-control text-center input-qty" value="1" min="1" required>
                                </td>
                                <td class="text-end fw-bold subtotal-text" data-subtotal="0">Rp 0</td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-outline-danger btn-hapus-baris">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Total Belanja</label>
                        <input type="text" id="displayTotal" class="form-control form-control-lg fw-bold text-primary bg-light" value="Rp 0" readonly>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Jumlah Bayar (Rp)</label>
                        <input type="number" name="bayar" id="inputBayar" class="form-control form-control-lg fw-bold text-success" placeholder="0" min="0" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Kembalian</label>
                        <input type="text" id="displayKembali" class="form-control form-control-lg fw-bold bg-light" value="Rp 0" readonly>
                    </div>
                </div>
                <div class="text-end mt-4">
                    <button type="submit" class="btn btn-primary btn-lg px-4">
                        <i class="bi bi-save me-1"></i>Simpan Transaksi
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    function formatRupiah(angka) {
        return 'Rp ' + Number(angka).toLocaleString('id-ID');
    }

    function hitungSemua() {
        let total = 0;
        document.querySelectorAll('#tabelBarang tbody tr').forEach(function (row) {
            const select = row.querySelector('.select-barang');
            const option = select.options[select.selectedIndex];
            const harga = Number(option.getAttribute('data-harga') || 0);
            const qty = Number(row.querySelector('.input-qty').value || 0);
            const subtotal = harga * qty;

            row.querySelector('.harga-text').innerText = formatRupiah(harga);
            row.querySelector('.subtotal-text').innerText = formatRupiah(subtotal);
            total += subtotal;
        });

        document.getElementById('displayTotal').value = formatRupiah(total);

        const bayar = Number(document.getElementById('inputBayar').value || 0);
        const kembali = bayar - total;
        const displayKembali = document.getElementById('displayKembali');
        displayKembali.value = formatRupiah(kembali >= 0 ? kembali : 0);
    }

    document.getElementById('btnTambahBaris').addEventListener('click', function () {
        const tbody = document.querySelector('#tabelBarang tbody');
        const barisPertama = tbody.querySelector('.baris-barang').cloneNode(true);
        barisPertama.querySelector('.select-barang').value = '';
        barisPertama.querySelector('.input-qty').value = 1;
        barisPertama.querySelector('.harga-text').innerText = 'Rp 0';
        barisPertama.querySelector('.subtotal-text').innerText = 'Rp 0';
        tbody.appendChild(barisPertama);
    });

    document.querySelector('#tabelBarang tbody').addEventListener('change', hitungSemua);
    document.querySelector('#tabelBarang tbody').addEventListener('input', hitungSemua);
    document.getElementById('inputBayar').addEventListener('input', hitungSemua);

    document.querySelector('#tabelBarang tbody').addEventListener('click', function (e) {
        if (e.target.closest('.btn-hapus-baris')) {
            const rows = document.querySelectorAll('#tabelBarang tbody tr');
            if (rows.length > 1) {
                e.target.closest('tr').remove();
                hitungSemua();
            }
        }
    });
</script>
</body>
</html>