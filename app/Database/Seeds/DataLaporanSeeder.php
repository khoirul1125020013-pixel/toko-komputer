<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DataLaporanSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();

        // 1. Ambil atau tambah Kategori
        $kategoriList = ['Laptop', 'Aksesoris', 'Monitor', 'Penyimpanan', 'Printer'];
        $kategoriIds = [];
        foreach ($kategoriList as $nama) {
            $row = $db->table('kategori')->where('nama', $nama)->get()->getRowArray();
            if ($row) {
                $kategoriIds[$nama] = $row['id'];
            } else {
                $db->table('kategori')->insert(['nama' => $nama]);
                $kategoriIds[$nama] = $db->insertID();
            }
        }

        // 2. Ambil atau tambah Supplier (otomatis update jika telepon/alamat masih kosong)
        $supplierData = [
            ['nama' => 'CV Sumber Komputer', 'telepon' => '081234567890', 'alamat' => 'Jl. Sudirman No. 10, Pacitan'],
            ['nama' => 'PT Tech Nusantara', 'telepon' => '081298765432', 'alamat' => 'Jl. Malioboro No. 45, Yogyakarta'],
            ['nama' => 'UD Jaya Hardware', 'telepon' => '085611223344', 'alamat' => 'Jl. Pemuda No. 88, Surabaya'],
        ];
        $supplierIds = [];
        foreach ($supplierData as $s) {
            $row = $db->table('supplier')->where('nama', $s['nama'])->get()->getRowArray();
            if ($row) {
                $supplierIds[$s['nama']] = $row['id'];
                if (empty($row['telepon']) || empty($row['alamat'])) {
                    $db->table('supplier')->where('id', $row['id'])->update([
                        'telepon' => $s['telepon'],
                        'alamat'  => $s['alamat'],
                    ]);
                }
            } else {
                $db->table('supplier')->insert($s);
                $supplierIds[$s['nama']] = $db->insertID();
            }
        }

        // 3. Tambah Data Inventaris Barang (8 barang tambahan)
        $barangData = [
            [
                'kategori_id' => $kategoriIds['Laptop'],
                'supplier_id' => $supplierIds['CV Sumber Komputer'],
                'kode'        => 'BRG002',
                'nama'        => 'Laptop ASUS VivoBook 14',
                'harga'       => 8500000,
                'stok'        => 8,
            ],
            [
                'kategori_id' => $kategoriIds['Laptop'],
                'supplier_id' => $supplierIds['PT Tech Nusantara'],
                'kode'        => 'BRG003',
                'nama'        => 'Laptop Lenovo IdeaPad Slim 3',
                'harga'       => 7200000,
                'stok'        => 4, // Status: Menipis
            ],
            [
                'kategori_id' => $kategoriIds['Aksesoris'],
                'supplier_id' => $supplierIds['UD Jaya Hardware'],
                'kode'        => 'BRG004',
                'nama'        => 'Mouse Logitech M185 Wireless',
                'harga'       => 165000,
                'stok'        => 25,
            ],
            [
                'kategori_id' => $kategoriIds['Aksesoris'],
                'supplier_id' => $supplierIds['UD Jaya Hardware'],
                'kode'        => 'BRG005',
                'nama'        => 'Keyboard Mechanical Redragon',
                'harga'       => 450000,
                'stok'        => 12,
            ],
            [
                'kategori_id' => $kategoriIds['Monitor'],
                'supplier_id' => $supplierIds['PT Tech Nusantara'],
                'kode'        => 'BRG006',
                'nama'        => 'Monitor LG 24 Inch IPS 75Hz',
                'harga'       => 1850000,
                'stok'        => 6,
            ],
            [
                'kategori_id' => $kategoriIds['Penyimpanan'],
                'supplier_id' => $supplierIds['UD Jaya Hardware'],
                'kode'        => 'BRG007',
                'nama'        => 'SSD NVMe Samsung 980 500GB',
                'harga'       => 920000,
                'stok'        => 3, // Status: Menipis
            ],
            [
                'kategori_id' => $kategoriIds['Penyimpanan'],
                'supplier_id' => $supplierIds['CV Sumber Komputer'],
                'kode'        => 'BRG008',
                'nama'        => 'Flashdisk SanDisk Ultra 64GB',
                'harga'       => 95000,
                'stok'        => 0, // Status: Habis
            ],
            [
                'kategori_id' => $kategoriIds['Printer'],
                'supplier_id' => $supplierIds['PT Tech Nusantara'],
                'kode'        => 'BRG009',
                'nama'        => 'Printer Epson EcoTank L3210',
                'harga'       => 2350000,
                'stok'        => 5, // Status: Menipis
            ],
        ];

        foreach ($barangData as $b) {
            $exists = $db->table('barang')->where('kode', $b['kode'])->countAllResults();
            if ($exists === 0) {
                $db->table('barang')->insert($b);
            }
        }
    }
}