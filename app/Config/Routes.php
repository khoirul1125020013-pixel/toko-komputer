<?php

use App\Filters\AuthFilter;
use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('login', 'Auth::index');
$routes->post('login', 'Auth::login', ['filter' => 'csrf']);
$routes->post('logout', 'Auth::logout', ['filter' => 'csrf']);

$routes->group('', ['filter' => AuthFilter::class], static function ($routes) {
    // Dashboard
    $routes->get('/', 'Dashboard::index');

    // Barang
    $routes->get('barang', 'Barang::index');
    $routes->get('barang/tambah', 'Barang::create');
    $routes->post('barang/simpan', 'Barang::simpan');
    $routes->get('barang/edit/(:num)', 'Barang::edit/$1');
    $routes->post('barang/update/(:num)', 'Barang::update/$1');
    $routes->post('barang/hapus/(:num)', 'Barang::hapus/$1');

    // Laporan
    $routes->get('laporan', 'Laporan::index');

    // Transaksi (tambahkan route dari anggota D di sini)
});