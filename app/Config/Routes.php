<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('barang', 'Barang::index');
$routes->get('barang/tambah', 'Barang::create');
$routes->post('barang/simpan', 'Barang::simpan');
$routes->get('barang/edit/(:num)', 'Barang::edit/$1');
$routes->post('barang/update/(:num)', 'Barang::update/$1');
$routes->post('barang/hapus/(:num)', 'Barang::hapus/$1');