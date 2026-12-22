# Sistem Penjualan Toko Komputer
CodeIgniter 4 + PostgreSQL

## Anggota
1. Khoirul - setup, database, login, dashboard
2. Nofra - barang
3. (nama) - laporan
4. (nama) - transaksi

## Cara Menjalankan
1. composer install
2. Buat database toko_komputer
3. copy env .env, lalu isi konfigurasi database (charset = utf8)
4. php spark migrate
5. php spark db:seed TokoSeeder
6. php spark serve

## Akun
- admin / admin123
- kasir / kasir123
