<?php

namespace App\Controllers;

use App\Models\TransaksiModel;

class Transaksi extends BaseController
{
    protected $transaksiModel;

    public function __construct()
    {
        $this->transaksiModel = new TransaksiModel();
    }

    public function index()
    {
        $data['transaksi'] = $this->transaksiModel->getTransaksiLengkap();

        return view('transaksi/index', $data);
    }
}