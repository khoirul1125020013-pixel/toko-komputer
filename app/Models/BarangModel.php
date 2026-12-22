<?php

namespace App\Models;

use CodeIgniter\Model;

class BarangModel extends Model
{
    protected $table = 'barang';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'kategori_id',
        'supplier_id',
        'kode',
        'nama',
        'harga',
        'stok',
        'gambar'
    ];

    protected $useTimestamps = false;

    public function getBarang()
    {
        return $this->select('barang.*, kategori.nama AS nama_kategori, supplier.nama AS nama_supplier')
            ->join('kategori', 'kategori.id = barang.kategori_id')
            ->join('supplier', 'supplier.id = barang.supplier_id')
            ->findAll();
    }
}
