<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TokoSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('users')->insertBatch([
            ['nama' => 'Administrator', 'username' => 'admin', 'password' => password_hash('admin123', PASSWORD_DEFAULT), 'role' => 'admin'],
            ['nama' => 'Kasir', 'username' => 'kasir', 'password' => password_hash('kasir123', PASSWORD_DEFAULT), 'role' => 'kasir'],
        ]);
        $this->db->table('kategori')->insert(['nama' => 'Laptop']);
        $kategori = $this->db->insertID();
        $this->db->table('supplier')->insert(['nama' => 'CV Sumber Komputer']);
        $supplier = $this->db->insertID();
        $this->db->table('pelanggan')->insert(['nama' => 'Umum']);
        $this->db->table('barang')->insert([
            'kategori_id' => $kategori, 'supplier_id' => $supplier,
            'kode' => 'BRG001', 'nama' => 'Laptop Contoh', 'harga' => 7000000, 'stok' => 10,
        ]);
    }
}
