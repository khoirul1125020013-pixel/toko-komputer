```php
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background: #f4f6f9;
        }

        h1 {
            color: #1e3a8a;
        }

        .btn-kembali {
            display: inline-block;
            padding: 10px 16px;
            background: #64748b;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        .btn-kembali:hover {
            background: #475569;
        }

        .btn-tambah {
            display: inline-block;
            padding: 10px 16px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

        .btn-tambah:hover {
            background: #1d4ed8;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        th {
            background: #2563eb;
            color: white;
        }

        tr:nth-child(even) {
            background: #f2f2f2;
        }

        a {
            text-decoration: none;
        }
    </style>
</head>

<body>

    <!-- Tombol Kembali ke Dashboard -->
    <br>
    <a href="<?= site_url('dashboard') ?>" class="btn-kembali">
        ← Kembali ke Dashboard
    </a>

    <h1>Data Barang Toko Komputer</h1>

    <!-- Tombol Tambah Barang -->
    <a href="<?= site_url('barang/tambah') ?>" class="btn-tambah">
        + Tambah Barang
    </a>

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
                            <a href="<?= site_url('barang/edit/' . $item['id']) ?>">
                                Edit
                            </a>

                            <form action="<?= site_url('barang/hapus/' . $item['id']) ?>"
                                method="post"
                                style="display:inline;"
                                onsubmit="return confirm('Yakin ingin menghapus barang ini?')">

                                <?= csrf_field() ?>

                                <button type="submit"
                                    style="background:#dc2626;color:white;border:0;padding:6px 10px;cursor:pointer;">
                                    Hapus
                                </button>
                            </form>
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

</body>

</html>
```