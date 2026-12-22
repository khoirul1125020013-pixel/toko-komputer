
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Barang</title>
    <style>
        body {
            font-family: Arial;
            margin: 30px;
            background: #f4f6f9;
        }
        form {
            background: white;
            padding: 25px;
            max-width: 500px;
            border-radius: 8px;
        }
        input, select {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px;
            box-sizing: border-box;
        }
        button {
            background: #2563eb;
            color: white;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
        }
    </style>
</head>
<body>

<h2>Tambah Barang</h2>

<form action="<?= site_url('barang/simpan') ?>" method="post">
    <?= csrf_field() ?>

    <label>Kode Barang</label>
    <input type="text" name="kode" required>

    <label>Nama Barang</label>
    <input type="text" name="nama" required>

    <label>Kategori</label>
    <select name="kategori_id" required>
        <?php foreach ($kategori as $item): ?>
            <option value="<?= $item['id'] ?>">
                <?= esc($item['nama']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Supplier</label>
    <select name="supplier_id" required>
        <?php foreach ($supplier as $item): ?>
            <option value="<?= $item['id'] ?>">
                <?= esc($item['nama']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Harga</label>
    <input type="number" name="harga" min="0" required>

    <label>Stok</label>
    <input type="number" name="stok" min="0" required>

    <button type="submit">Simpan Barang</button>
    <a href="<?= site_url('barang') ?>">Kembali</a>
</form>

</body>
</html>
