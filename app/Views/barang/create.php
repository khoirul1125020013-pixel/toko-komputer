
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 40px 20px;
            background: #eff6ff;
        }

        .container {
            background: white;
            padding: 30px;
            max-width: 500px;
            margin: auto;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        h2 {
            color: #1e3a8a;
            text-align: center;
            margin-bottom: 25px;
        }

        label {
            display: block;
            font-weight: bold;
            color: #334155;
            margin-top: 12px;
        }

        input, select {
            width: 100%;
            padding: 12px;
            margin: 8px 0 15px;
            box-sizing: border-box;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #2563eb;
        }

        .tombol {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }

        button, .btn-kembali {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 6px;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        button {
            background: #2563eb;
            color: white;
        }

        button:hover {
            background: #1d4ed8;
        }

        .btn-kembali {
            background: #64748b;
            color: white;
        }

        .btn-kembali:hover {
            background: #475569;
        }
    </style>
</head>

<body>

    <div class="container">

        <h2>Tambah Barang</h2>

        <form action="<?= site_url('barang/simpan') ?>" method="post">
            <?= csrf_field() ?>

            <label>Kode Barang</label>
            <input type="text" name="kode" placeholder="Masukkan kode barang" required>

            <label>Nama Barang</label>
            <input type="text" name="nama" placeholder="Masukkan nama barang" required>

            <label>Kategori</label>
            <select name="kategori_id" required>
                <option value="">-- Pilih Kategori --</option>
                <?php foreach ($kategori as $item): ?>
                    <option value="<?= $item['id'] ?>">
                        <?= esc($item['nama']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Supplier</label>
            <select name="supplier_id" required>
                <option value="">-- Pilih Supplier --</option>
                <?php foreach ($supplier as $item): ?>
                    <option value="<?= $item['id'] ?>">
                        <?= esc($item['nama']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Harga</label>
            <input type="number" name="harga" min="0" placeholder="Masukkan harga" required>

            <label>Stok</label>
            <input type="number" name="stok" min="0" placeholder="Masukkan jumlah stok" required>

            <div class="tombol">
                <button type="submit">Simpan Barang</button>
                <a href="<?= site_url('barang') ?>" class="btn-kembali">Kembali</a>
            </div>

        </form>

    </div>

</body>
</html>
