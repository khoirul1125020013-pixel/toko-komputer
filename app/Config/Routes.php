<?php

use App\Filters\AuthFilter;
use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('login', 'Auth::index');
$routes->post('login', 'Auth::login', ['filter' => 'csrf']);
$routes->post('logout', 'Auth::logout', ['filter' => 'csrf']);

$routes->group('', ['filter' => AuthFilter::class], static function ($routes) {
    $routes->get('/', 'Dashboard::index');
    // Route fitur barang, transaksi, dan laporan ditambahkan di sini
});
