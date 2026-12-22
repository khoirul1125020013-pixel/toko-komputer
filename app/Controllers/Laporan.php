<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Laporan extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        // 1. Data Barang lengkap dengan Kategori & Supplier
        $barang = $db->table('barang b')
            ->select('b.*, k.nama as nama_kategori, s.nama as nama_supplier')
            ->join('kategori k', 'k.id = b.kategori_id', 'left')
            ->join('supplier s', 's.id = b.supplier_id', 'left')
            ->orderBy('b.id', 'ASC')
            ->get()
            ->getResultArray();

        // 2. Data Penjualan lengkap dengan Kasir (users) & Pelanggan
        $penjualan = $db->table('penjualan p')
            ->select('p.*, u.nama as nama_kasir, pl.nama as nama_pelanggan')
            ->join('users u', 'u.id = p.user_id', 'left')
            ->join('pelanggan pl', 'pl.id = p.pelanggan_id', 'left')
            ->orderBy('p.tanggal', 'DESC')
            ->get()
            ->getResultArray();

        // 3. Daftar Barang yang Terjual (Detail Penjualan)
        $barangTerjual = $db->table('detail_penjualan dp')
            ->select('dp.*, p.no_faktur, p.tanggal, b.kode, b.nama as nama_barang, k.nama as nama_kategori, pl.nama as nama_pelanggan')
            ->join('penjualan p', 'p.id = dp.penjualan_id', 'inner')
            ->join('barang b', 'b.id = dp.barang_id', 'left')
            ->join('kategori k', 'k.id = b.kategori_id', 'left')
            ->join('pelanggan pl', 'pl.id = p.pelanggan_id', 'left')
            ->orderBy('p.tanggal', 'DESC')
            ->get()
            ->getResultArray();

        // 4. Rekap Barang Terlaris (Grouping berdasarkan barang)
        $rekapTerlaris = $db->table('detail_penjualan dp')
            ->select('b.kode, b.nama as nama_barang, k.nama as nama_kategori, SUM(dp.qty) as total_qty, SUM(dp.subtotal) as total_omzet')
            ->join('barang b', 'b.id = dp.barang_id', 'left')
            ->join('kategori k', 'k.id = b.kategori_id', 'left')
            ->groupBy('b.id, b.kode, b.nama, k.nama')
            ->orderBy('total_qty', 'DESC')
            ->get()
            ->getResultArray();

        // 5. Data Supplier & Pelanggan
        $supplier = $db->table('supplier')->orderBy('nama', 'ASC')->get()->getResultArray();
        $pelanggan = $db->table('pelanggan')->orderBy('nama', 'ASC')->get()->getResultArray();

        // 6. Hitung Ringkasan Statistik
        $totalStok = 0;
        $totalNilaiAset = 0;
        foreach ($barang as $b) {
            $totalStok += (int) ($b['stok'] ?? 0);
            $totalNilaiAset += ((int) ($b['harga'] ?? 0) * (int) ($b['stok'] ?? 0));
        }

        $totalPendapatan = 0;
        foreach ($penjualan as $p) {
            $totalPendapatan += (int) ($p['total'] ?? 0);
        }

        $totalUnitTerjual = 0;
        foreach ($barangTerjual as $bt) {
            $totalUnitTerjual += (int) ($bt['qty'] ?? 0);
        }

        $data = [
            'barang'             => $barang,
            'penjualan'          => $penjualan,
            'barang_terjual'     => $barangTerjual,
            'rekap_terlaris'     => $rekapTerlaris,
            'supplier'           => $supplier,
            'pelanggan'          => $pelanggan,
            'total_jenis'        => count($barang),
            'total_stok'         => $totalStok,
            'total_nilai_aset'   => $totalNilaiAset,
            'total_transaksi'    => count($penjualan),
            'total_pendapatan'   => $totalPendapatan,
            'total_unit_terjual' => $totalUnitTerjual,
        ];

        return view('laporan/index', $data);
    }
}