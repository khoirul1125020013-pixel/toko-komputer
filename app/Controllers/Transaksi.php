<?php

namespace App\Controllers;

use App\Models\TransaksiModel;

class Transaksi extends BaseController
{
    protected $transaksiModel;
    protected $db;

    public function __construct()
    {
        $this->transaksiModel = new TransaksiModel();
        $this->db             = \Config\Database::connect();
    }

    public function index()
    {
        $data['transaksi'] = $this->transaksiModel->getTransaksiLengkap();
        return view('transaksi/index', $data);
    }

    public function create()
    {
        $data = [
            'barang'    => $this->db->table('barang')->where('stok >', 0)->orderBy('nama', 'ASC')->get()->getResultArray(),
            'pelanggan' => $this->db->table('pelanggan')->orderBy('nama', 'ASC')->get()->getResultArray(),
            'no_faktur' => 'INV-' . date('YmdHis'),
        ];

        return view('transaksi/create', $data);
    }

    public function store()
    {
        $barangIds = $this->request->getPost('barang_id');
        $qtys      = $this->request->getPost('qty');
        $bayar     = (int) $this->request->getPost('bayar');
        $pelanggan = $this->request->getPost('pelanggan_id') ?: null;
        $noFaktur  = $this->request->getPost('no_faktur');

        // Ambil user_id dari session login (fallback ke user pertama jika belum diset)
        $userId = session()->get('user_id') ?? session()->get('id');
        if (!$userId) {
            $firstUser = $this->db->table('users')->select('id')->get()->getRowArray();
            $userId    = $firstUser['id'] ?? 1;
        }

        if (empty($barangIds)) {
            return redirect()->back()->with('error', 'Pilih minimal 1 barang untuk transaksi.');
        }

        $total   = 0;
        $details = [];

        foreach ($barangIds as $i => $barangId) {
            $qty = (int) ($qtys[$i] ?? 0);
            if ($qty <= 0 || empty($barangId)) {
                continue;
            }

            $barang = $this->db->table('barang')->where('id', $barangId)->get()->getRowArray();
            if (!$barang) {
                continue;
            }

            if ($barang['stok'] < $qty) {
                return redirect()->back()->with('error', 'Stok barang "' . $barang['nama'] . '" tidak mencukupi (sisa: ' . $barang['stok'] . ').');
            }

            $subtotal  = (int) $barang['harga'] * $qty;
            $total    += $subtotal;

            $details[] = [
                'barang_id' => $barangId,
                'qty'       => $qty,
                'harga'     => $barang['harga'],
                'subtotal'  => $subtotal,
            ];
        }

        if (empty($details)) {
            return redirect()->back()->with('error', 'Data barang transaksi tidak valid.');
        }

        if ($bayar < $total) {
            return redirect()->back()->with('error', 'Uang bayar kurang dari total belanja!');
        }

        // Simpan dengan transaksi database agar aman
        $this->db->transStart();

        $this->db->table('penjualan')->insert([
            'no_faktur'    => $noFaktur,
            'tanggal'      => date('Y-m-d H:i:s'),
            'user_id'      => $userId,
            'pelanggan_id' => $pelanggan,
            'total'        => $total,
            'bayar'        => $bayar,
        ]);

        $penjualanId = $this->db->insertID();

        foreach ($details as $d) {
            $d['penjualan_id'] = $penjualanId;
            $this->db->table('detail_penjualan')->insert($d);

            // Kurangi stok barang otomatis
            $this->db->table('barang')
                ->where('id', $d['barang_id'])
                ->set('stok', 'stok - ' . (int) $d['qty'], false)
                ->update();
        }

        $this->db->transComplete();

        if ($this->db->transStatus() === false) {
            return redirect()->back()->with('error', 'Gagal menyimpan transaksi. Silakan coba lagi.');
        }

        return redirect()->to(base_url('transaksi'))->with('pesan', 'Transaksi ' . $noFaktur . ' berhasil disimpan!');
    }

    public function detail($id)
    {
        $transaksi = $this->db->table('penjualan')
            ->select('penjualan.*, users.nama AS nama_kasir, pelanggan.nama AS nama_pelanggan')
            ->join('users', 'users.id = penjualan.user_id')
            ->join('pelanggan', 'pelanggan.id = penjualan.pelanggan_id', 'left')
            ->where('penjualan.id', $id)
            ->get()
            ->getRowArray();

        if (!$transaksi) {
            return redirect()->to(base_url('transaksi'))->with('error', 'Transaksi tidak ditemukan.');
        }

        $details = $this->db->table('detail_penjualan')
            ->select('detail_penjualan.*, barang.kode, barang.nama AS nama_barang')
            ->join('barang', 'barang.id = detail_penjualan.barang_id')
            ->where('detail_penjualan.penjualan_id', $id)
            ->get()
            ->getResultArray();

        return view('transaksi/detail', [
            'transaksi' => $transaksi,
            'details'   => $details,
        ]);
    }

    public function cetak($id)
    {
        $transaksi = $this->db->table('penjualan')
            ->select('penjualan.*, users.nama AS nama_kasir, pelanggan.nama AS nama_pelanggan')
            ->join('users', 'users.id = penjualan.user_id')
            ->join('pelanggan', 'pelanggan.id = penjualan.pelanggan_id', 'left')
            ->where('penjualan.id', $id)
            ->get()
            ->getRowArray();

        if (!$transaksi) {
            return redirect()->to(base_url('transaksi'))->with('error', 'Transaksi tidak ditemukan.');
        }

        $details = $this->db->table('detail_penjualan')
            ->select('detail_penjualan.*, barang.kode, barang.nama AS nama_barang')
            ->join('barang', 'barang.id = detail_penjualan.barang_id')
            ->where('detail_penjualan.penjualan_id', $id)
            ->get()
            ->getResultArray();

        return view('transaksi/cetak', [
            'transaksi' => $transaksi,
            'details'   => $details,
        ]);
    }

    public function delete($id)
    {
        $this->db->transStart();

        // Kembalikan stok barang sebelum dihapus
        $details = $this->db->table('detail_penjualan')->where('penjualan_id', $id)->get()->getResultArray();
        foreach ($details as $d) {
            $this->db->table('barang')
                ->where('id', $d['barang_id'])
                ->set('stok', 'stok + ' . (int) $d['qty'], false)
                ->update();
        }

        $this->db->table('detail_penjualan')->where('penjualan_id', $id)->delete();
        $this->db->table('penjualan')->where('id', $id)->delete();

        $this->db->transComplete();

        return redirect()->to(base_url('transaksi'))->with('pesan', 'Transaksi berhasil dihapus dan stok telah dikembalikan.');
    }
}