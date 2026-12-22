<?php

namespace App\Controllers;

use App\Models\BarangModel;
use App\Models\KategoriModel;
use App\Models\SupplierModel;
use CodeIgniter\Database\Exceptions\DatabaseException;

class Barang extends BaseController
{
    protected $barangModel;
    protected $kategoriModel;
    protected $supplierModel;

    public function __construct()
    {
        $this->barangModel = new BarangModel();
        $this->kategoriModel = new KategoriModel();
        $this->supplierModel = new SupplierModel();
    }

    public function index()
    {
        $data = [
            'title'  => 'Data Barang',
            'barang' => $this->barangModel->getBarang()
        ];

        return view('barang/index', $data);
    }

    public function create()
    {
        $data = [
            'title'    => 'Tambah Barang',
            'kategori' => $this->kategoriModel->findAll(),
            'supplier' => $this->supplierModel->findAll()
        ];

        return view('barang/create', $data);
    }

    public function simpan()
    {
        $aturan = [
            'kode'        => 'required|max_length[20]',
            'nama'        => 'required|max_length[150]',
            'kategori_id' => 'required|integer',
            'supplier_id' => 'required|integer',
            'harga'       => 'required|integer',
            'stok'        => 'required|integer'
        ];

        if (!$this->validate($aturan)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->barangModel->insert([
            'kode'        => $this->request->getPost('kode'),
            'nama'        => $this->request->getPost('nama'),
            'kategori_id' => $this->request->getPost('kategori_id'),
            'supplier_id' => $this->request->getPost('supplier_id'),
            'harga'       => $this->request->getPost('harga'),
            'stok'        => $this->request->getPost('stok')
        ]);

        return redirect()->to('/barang')
            ->with('success', 'Barang berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $barang = $this->barangModel->find($id);

        if (!$barang) {
            return redirect()->to('/barang')
                ->with('error', 'Barang tidak ditemukan.');
        }

        $data = [
            'title'    => 'Edit Barang',
            'barang'   => $barang,
            'kategori' => $this->kategoriModel->findAll(),
            'supplier' => $this->supplierModel->findAll()
        ];

        return view('barang/edit', $data);
    }

    public function update($id)
    {
        $barang = $this->barangModel->find($id);

        if (!$barang) {
            return redirect()->to('/barang');
        }

        $aturan = [
            'kode'        => 'required|max_length[20]',
            'nama'        => 'required|max_length[150]',
            'kategori_id' => 'required|integer',
            'supplier_id' => 'required|integer',
            'harga'       => 'required|integer',
            'stok'        => 'required|integer'
        ];

        if (!$this->validate($aturan)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->barangModel->update($id, [
            'kode'        => $this->request->getPost('kode'),
            'nama'        => $this->request->getPost('nama'),
            'kategori_id' => $this->request->getPost('kategori_id'),
            'supplier_id' => $this->request->getPost('supplier_id'),
            'harga'       => $this->request->getPost('harga'),
            'stok'        => $this->request->getPost('stok')
        ]);

        return redirect()->to('/barang')
            ->with('success', 'Barang berhasil diperbarui!');
    }

    public function hapus($id)
    {
        $barang = $this->barangModel->find($id);

        if (!$barang) {
            return redirect()->to('/barang')
                ->with('error', 'Barang tidak ditemukan.');
        }

        try {
            $this->barangModel->delete($id);
            return redirect()->to('/barang')
                ->with('success', 'Barang berhasil dihapus!');
        } catch (DatabaseException $e) {
            return redirect()->to('/barang')
                ->with('error', 'Barang tidak bisa dihapus karena sudah pernah digunakan dalam transaksi penjualan.');
        }
    }
}
