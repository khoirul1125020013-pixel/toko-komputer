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
        ]);
    }
}
