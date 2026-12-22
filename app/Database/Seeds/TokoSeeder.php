<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TokoSeeder extends Seeder
{
    public function run()
    {
        // 1. Seed Users (hanya jika belum ada)
        $users = [
            [
                'nama'     => 'Administrator',
                'username' => 'admin',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'role'     => 'admin',
            ],
            [
                'nama'     => 'Kasir',
                'username' => 'kasir',
                'password' => password_hash('kasir123', PASSWORD_DEFAULT),
                'role'     => 'kasir',
            ],
        ];
        foreach ($users as $user) {
            if ($this->db->table('users')->where('username', $user['username'])->countAllResults() === 0) {
                $this->db->table('users')->insert($user);
            }
        }

        // 2. Seed Kategori (banyak pilihan, aman dari duplikat)
        $daftarKategori = [
            'Laptop',
            'PC Rakitan',
            'Monitor',
            'Keyboard & Mouse',
            'Penyimpanan (SSD/HDD)',
            'RAM & Motherboard',
            'Printer & Scanner',
            'Aksesoris & Jaringan',
        ];
        foreach ($daftarKategori as $nama) {
            if ($this->db->table('kategori')->where('nama', $nama)->countAllResults() === 0) {
                $this->db->table('kategori')->insert(['nama' => $nama]);
            }
        }

        // 3. Seed Supplier (banyak pilihan, aman dari duplikat)
        $daftarSupplier = [
            'CV Sumber Komputer',
            'PT Distribusi Teknologi Nusantara',
            'CV Komputer Jaya Mandiri',
            'PT Sinar Hardware Indonesia',
            'Toko Grosir IT Surabaya',
        ];
        foreach ($daftarSupplier as $nama) {
            if ($this->db->table('supplier')->where('nama', $nama)->countAllResults() === 0) {
                $this->db->table('supplier')->insert(['nama' => $nama]);
            }
        }

        // 4. Seed Pelanggan Umum (hanya jika belum ada)
        if ($this->db->table('pelanggan')->where('nama', 'Umum')->countAllResults() === 0) {
            $this->db->table('pelanggan')->insert(['nama' => 'Umum']);
        }

        // 5. Seed Barang Contoh (hanya jika kode BRG001 belum ada)
        if ($this->db->table('barang')->where('kode', 'BRG001')->countAllResults() === 0) {
            $kategori = $this->db->table('kategori')->where('nama', 'Laptop')->get()->getRowArray();
            $supplier = $this->db->table('supplier')->where('nama', 'CV Sumber Komputer')->get()->getRowArray();

            $this->db->table('barang')->insert([
                'kategori_id' => $kategori['id'],
                'supplier_id' => $supplier['id'],
                'kode'        => 'BRG001',
                'nama'        => 'Laptop Contoh',
                'harga'       => 7000000,
                'stok'        => 10,
            ]);
        }
    }
}