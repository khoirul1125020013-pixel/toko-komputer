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
    $admin = ['filter' => \App\Filters\AdminFilter::class];

    $routes->get('barang/tambah', 'Barang::create', $admin);
    $routes->post('barang/simpan', 'Barang::simpan', $admin);
    $routes->get('barang/edit/(:num)', 'Barang::edit/$1', $admin);
    $routes->post('barang/update/(:num)', 'Barang::update/$1', $admin);
    $routes->post('barang/hapus/(:num)', 'Barang::hapus/$1', $admin);

    // Laporan
    $routes->get('laporan', 'Laporan::index');

    // Transaksi (tambahkan route dari anggota D di sini)
});
