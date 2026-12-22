<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Barang</title>
</head>
<body>

<h2>Edit Barang</h2>

<form action="<?= site_url('barang/update/' . $barang['id']) ?>" method="post">
    <?= csrf_field() ?>

    <label>Kode Barang</label><br>
    <input type="text" name="kode" value="<?= esc(old('kode', $barang['kode'])) ?>" required><br><br>

    <label>Nama Barang</label><br>
    <input type="text" name="nama" value="<?= esc(old('nama', $barang['nama'])) ?>" required><br><br>

    <label>Kategori</label><br>
    <select name="kategori_id" required>
        <?php foreach ($kategori as $item): ?>
            <option value="<?= $item['id'] ?>"
                <?= old('kategori_id', $barang['kategori_id']) == $item['id'] ? 'selected' : '' ?>>
                <?= esc($item['nama']) ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Supplier</label><br>
    <select name="supplier_id" required>
        <?php foreach ($supplier as $item): ?>
            <option value="<?= $item['id'] ?>"
                <?= old('supplier_id', $barang['supplier_id']) == $item['id'] ? 'selected' : '' ?>>
                <?= esc($item['nama']) ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Harga</label><br>
    <input type="number" name="harga" value="<?= esc(old('harga', $barang['harga'])) ?>" required><br><br>

    <label>Stok</label><br>
    <input type="number" name="stok" value="<?= esc(old('stok', $barang['stok'])) ?>" required><br><br>

    <button type="submit">Update Barang</button>
    <a href="<?= site_url('barang') ?>">Kembali</a>
</form>

</body>
</html>
