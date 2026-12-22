<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class BuatTabelToko extends Migration
{
    public function up()
    {
        $this->buat('users', [
            'nama'     => $this->teks(100),
            'username' => $this->teks(50) + ['unique' => true],
            'password' => $this->teks(255),
            'role'     => $this->teks(20),
        ]);
        $this->buat('kategori', ['nama' => $this->teks(100)]);
        foreach (['supplier', 'pelanggan'] as $tabel) {
            $this->buat($tabel, [
                'nama'    => $this->teks(100),
                'telepon' => $this->teks(20) + ['null' => true],
                'alamat'  => ['type' => 'TEXT', 'null' => true],
            ]);
        }
        $this->buat('barang', [
            'kategori_id' => ['type' => 'INT'],
            'supplier_id' => ['type' => 'INT'],
            'kode'        => $this->teks(20) + ['unique' => true],
            'nama'        => $this->teks(150),
            'harga'       => ['type' => 'BIGINT'],
            'stok'        => ['type' => 'INT', 'default' => 0],
            'gambar'      => $this->teks(255) + ['null' => true],
        ], ['kategori_id' => 'kategori', 'supplier_id' => 'supplier']);
        $this->buat('penjualan', [
            'no_faktur'    => $this->teks(30) + ['unique' => true],
            'tanggal'      => ['type' => 'TIMESTAMP'],
            'user_id'      => ['type' => 'INT'],
            'pelanggan_id' => ['type' => 'INT', 'null' => true],
            'total'        => ['type' => 'BIGINT'],
            'bayar'        => ['type' => 'BIGINT'],
        ], ['user_id' => 'users', 'pelanggan_id' => 'pelanggan']);
        $this->buat('detail_penjualan', [
            'penjualan_id' => ['type' => 'INT'],
            'barang_id'    => ['type' => 'INT'],
            'qty'          => ['type' => 'INT'],
            'harga'        => ['type' => 'BIGINT'],
            'subtotal'     => ['type' => 'BIGINT'],
        ], ['penjualan_id' => 'penjualan', 'barang_id' => 'barang']);
    }

    public function down()
    {
        foreach (['detail_penjualan', 'penjualan', 'barang', 'pelanggan', 'supplier', 'kategori', 'users'] as $tabel) {
            $this->forge->dropTable($tabel, true);
        }
    }

    private function teks(int $panjang): array
    {
        return ['type' => 'VARCHAR', 'constraint' => $panjang];
    }

    private function buat(string $tabel, array $kolom, array $relasi = []): void
    {
        $this->forge->addField(['id' => ['type' => 'INT', 'auto_increment' => true]] + $kolom);
        $this->forge->addKey('id', true);
        foreach ($relasi as $fk => $induk) {
            $this->forge->addForeignKey($fk, $induk, 'id');
        }
        $this->forge->createTable($tabel);
    }
}
