<?php

namespace App\Models;

use CodeIgniter\Model;

class TransaksiModel extends Model
{
    protected $table            = 'penjualan';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'no_faktur',
        'tanggal',
        'user_id',
        'pelanggan_id',
        'total',
        'bayar',
    ];

    /**
     * Mengambil semua data transaksi beserta nama kasir dan nama pelanggan
     */
    public function getTransaksiLengkap()
    {
        return $this->select('penjualan.*, users.nama AS nama_kasir, pelanggan.nama AS nama_pelanggan')
            ->join('users', 'users.id = penjualan.user_id')
            ->join('pelanggan', 'pelanggan.id = penjualan.pelanggan_id', 'left')
            ->orderBy('penjualan.id', 'DESC')
            ->findAll();
    }
}