<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Data Barang') ?></title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background: #f4f6f9;
            color: #334155;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 25px 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        h1 {
            color: #1e3a8a;
            margin: 0 0 20px 0;
        }

        .header-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 15px;
        }

        .btn-kembali,
        .btn-tambah,
        .btn-edit,
        .btn-hapus {
            display: inline-block;
            padding: 10px 16px;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            border: none;
            cursor: pointer;
        }

        .btn-kembali {
            background: #64748b;
        }

        .btn-kembali:hover {
            background: #475569;
        }

        .btn-tambah {
            background: #2563eb;
        }

        .btn-tambah:hover {
            background: #1d4ed8;
        }

        .btn-edit {
            background: #f59e0b;
            padding: 6px 10px;
            font-size: 13px;
        }

        .btn-edit:hover {
            background: #d97706;
        }

        .btn-hapus {
            background: #dc2626;
            padding: 6px 10px;
            font-size: 13px;
        }

        .btn-hapus:hover {
            background: #b91c1c;
        }

        .alert {
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #e2e8f0;
            padding: 12px;
            text-align: left;
            font-size: 14px;
        }

        th {
            background: #2563eb;
            color: white;
        }

        tr:nth-child(even) {
            background: #f8fafc;
        }

        .aksi {
            display: flex;
            gap: 6px;
            align-items: center;
        }
    </style>
</head>

<body>

    <div class="container">
        <h1>Data Barang Toko Komputer</h1>

        <!-- Alert Notifikasi -->
        <?php if (session('success')): ?>
            <div class="alert alert-success">
                <?= esc(session('success')) ?>
            </div>
        <?php endif; ?>

        <?php if (session('error')): ?>
            <div class="alert alert-error">
                <?= esc(session('error')) ?>
            </div>
        <?php endif; ?>

        <!-- Tombol Navigasi -->
        <div class="header-actions">
            <a href="<?= site_url('/') ?>" class="btn-kembali">← Kembali ke Dashboard</a>
            <a href="<?= site_url('barang/tambah') ?>" class="btn-tambah">+ Tambah Barang</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Supplier</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!empty($barang)): ?>
                    <?php $no = 1; ?>

                    <?php foreach ($barang as $item): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= esc($item['kode']) ?></td>
                            <td><?= esc($item['nama']) ?></td>
                            <td><?= esc($item['nama_kategori']) ?></td>
                            <td><?= esc($item['nama_supplier']) ?></td>
                            <td>Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
                            <td><?= esc($item['stok']) ?></td>

                            <td>
                                <div class="aksi">
                                    <a href="<?= site_url('barang/edit/' . $item['id']) ?>" class="btn-edit">
                                        Edit
                                    </a>

                                    <form action="<?= site_url('barang/hapus/' . $item['id']) ?>"
                                        method="post"
                                        style="margin:0;"
                                        onsubmit="return confirm('Yakin ingin menghapus barang ini?')">

                                        <?= csrf_field() ?>

                                        <button type="submit" class="btn-hapus">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                <?php else: ?>
                    <tr>
                        <td colspan="8" style="text-align:center;">
                            Belum ada data barang.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</body>

</html>