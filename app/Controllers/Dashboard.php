<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        $db = db_connect();

        return view('dashboard', [
            'barang'    => $db->table('barang')->countAllResults(),
            'pelanggan' => $db->table('pelanggan')->countAllResults(),
            'penjualan' => $db->table('penjualan')->countAllResults(),
            'pendapatan' => (int) ($db->table('penjualan')->selectSum('total')->get()->getRow()->total ?? 0),
            'menipis'    => $db->table('barang')->where('stok <=', 5)->orderBy('stok')->get()->getResultArray(),
        ]);
    }
}
