<?php

namespace App\Models;

use CodeIgniter\Model;

class TransaksiModel extends Model
{
    protected $table            = 'penjualan';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['no_faktur', 'tanggal', 'user_id', 'pelanggan_id', 'total', 'bayar'];

    public function getTransaksiLengkap()
    {
        return $this->select('penjualan.*, users.nama AS nama_kasir, pelanggan.nama AS nama_pelanggan')
            ->join('users', 'users.id = penjualan.user_id')
            ->join('pelanggan', 'pelanggan.id = penjualan.pelanggan_id', 'left')
            ->orderBy('penjualan.id', 'DESC')
            ->findAll();
    }
}