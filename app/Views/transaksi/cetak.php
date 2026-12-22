<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk <?= esc($transaksi['no_faktur']) ?></title>
    <style>
        body { font-family: monospace; font-size: 13px; width: 300px; margin: 20px auto; color: #000; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        hr { border: none; border-top: 1px dashed #000; margin: 8px 0; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 3px 0; vertical-align: top; }
    </style>
</head>
<body onload="window.print()">
    <div class="text-center">
        <h3 style="margin: 0;">TOKO KOMPUTER</h3>
        <div>Struk Pembayaran</div>
    </div>
    <hr>
    <table>
        <tr><td>No Faktur</td><td class="text-right"><?= esc($transaksi['no_faktur']) ?></td></tr>
        <tr><td>Tanggal</td><td class="text-right"><?= date('d/m/Y H:i', strtotime($transaksi['tanggal'])) ?></td></tr>
        <tr><td>Kasir</td><td class="text-right"><?= esc($transaksi['nama_kasir']) ?></td></tr>
        <tr><td>Pelanggan</td><td class="text-right"><?= esc($transaksi['nama_pelanggan'] ?? 'Umum') ?></td></tr>
    </table>
    <hr>
    <table>
        <?php foreach ($details as $d) : ?>
            <tr>
                <td colspan="2"><?= esc($d['nama_barang']) ?></td>
            </tr>
            <tr>
                <td><?= $d['qty'] ?> x Rp <?= number_format($d['harga'], 0, ',', '.') ?></td>
                <td class="text-right">Rp <?= number_format($d['subtotal'], 0, ',', '.') ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
    <hr>
    <table>
        <tr><td><strong>Total</strong></td><td class="text-right"><strong>Rp <?= number_format($transaksi['total'], 0, ',', '.') ?></strong></td></tr>
        <tr><td>Bayar</td><td class="text-right">Rp <?= number_format($transaksi['bayar'], 0, ',', '.') ?></td></tr>
        <tr><td>Kembali</td><td class="text-right">Rp <?= number_format($transaksi['bayar'] - $transaksi['total'], 0, ',', '.') ?></td></tr>
    </table>
    <hr>
    <div class="text-center">
        Terima kasih telah berbelanja!
    </div>
</body>
</html>