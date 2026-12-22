<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TransaksiSeeder extends Seeder
{
    public function run()
    {
        $users     = $this->db->table('users')->select('id')->get()->getResultArray();
        $pelanggan = $this->db->table('pelanggan')->select('id')->get()->getResultArray();
        $barang    = $this->db->table('barang')->get()->getResultArray();

        if (empty($users) || empty($barang)) {
            echo "GAGAL: Pastikan tabel 'users' dan 'barang' sudah memiliki data terlebih dahulu!\n";
            return;
        }

        // Buat 15 data transaksi penjualan
        for ($i = 1; $i <= 15; $i++) {
            $userId      = $users[array_rand($users)]['id'];
            // 70% pakai pelanggan terdaftar, 30% pelanggan umum (null)
            $pelangganId = (!empty($pelanggan) && rand(1, 10) <= 7)
                ? $pelanggan[array_rand($pelanggan)]['id']
                : null;

            // 4 transaksi pertama dibuat tanggal hari ini agar statistik "Transaksi Hari Ini" terisi
            if ($i <= 4) {
                $tanggal = date('Y-m-d') . ' ' . sprintf('%02d:%02d:%02d', rand(8, 16), rand(0, 59), rand(0, 59));
            } else {
                $hariLalu = rand(1, 14);
                $tanggal  = date('Y-m-d', strtotime("-{$hariLalu} days")) . ' ' . sprintf('%02d:%02d:%02d', rand(8, 20), rand(0, 59), rand(0, 59));
            }

            $noFaktur = 'INV-' . date('Ymd', strtotime($tanggal)) . '-' . str_pad($i, 3, '0', STR_PAD_LEFT);

            // Pilih 1 sampai 3 jenis barang secara acak untuk setiap transaksi
            $jumlahItem = rand(1, min(3, count($barang)));
            $indexAcak  = (array) array_rand($barang, $jumlahItem);

            $total   = 0;
            $details = [];

            foreach ($indexAcak as $idx) {
                $item     = $barang[$idx];
                $qty      = rand(1, 3);
                $harga    = (int) $item['harga'];
                $subtotal = $harga * $qty;
                $total   += $subtotal;

                $details[] = [
                    'barang_id' => $item['id'],
                    'qty'       => $qty,
                    'harga'     => $harga,
                    'subtotal'  => $subtotal,
                ];
            }

            // Simulasi uang bayar (pas atau lebih kelipatan Rp 50.000 / Rp 100.000)
            $lebih = [0, 10000, 20000, 50000, 100000];
            $bayar = $total + $lebih[array_rand($lebih)];

            // Simpan ke tabel penjualan
            $this->db->table('penjualan')->insert([
                'no_faktur'    => $noFaktur,
                'tanggal'      => $tanggal,
                'user_id'      => $userId,
                'pelanggan_id' => $pelangganId,
                'total'        => $total,
                'bayar'        => $bayar,
            ]);

            $penjualanId = $this->db->insertID();

            // Simpan rincian ke tabel detail_penjualan
            foreach ($details as $d) {
                $d['penjualan_id'] = $penjualanId;
                $this->db->table('detail_penjualan')->insert($d);
            }
        }

        echo "Berhasil menambahkan 15 data transaksi beserta detailnya!\n";
    }
}