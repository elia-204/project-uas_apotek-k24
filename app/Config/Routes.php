<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ---------------------------------------------------------------
// Rute publik (login)
// ---------------------------------------------------------------
$routes->get('login', 'Auth::index');
$routes->post('login/process', 'Auth::process');
$routes->get('logout', 'Auth::logout');

// ---------------------------------------------------------------
// Rute yang wajib login (semua role)
// ---------------------------------------------------------------
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('/', 'Dashboard::index');
    $routes->get('dashboard', 'Dashboard::index');

    // Penjualan (kasir) - hanya admin dan kasir
    $routes->group('', ['filter' => 'auth:admin|kasir'], static function ($routes) {
        $routes->get('penjualan', 'Penjualan::index');
        $routes->get('penjualan/create', 'Penjualan::create');
        $routes->post('penjualan/store', 'Penjualan::store');
        $routes->get('penjualan/struk/(:num)', 'Penjualan::struk/$1');
    });

    // Data master, pembelian, dan laporan - hanya admin dan apoteker
    $routes->group('', ['filter' => 'auth:admin|apoteker'], static function ($routes) {
        // Kategori
        $routes->get('kategori', 'Kategori::index');
        $routes->get('kategori/create', 'Kategori::create');
        $routes->post('kategori/store', 'Kategori::store');
        $routes->get('kategori/edit/(:num)', 'Kategori::edit/$1');
        $routes->post('kategori/update/(:num)', 'Kategori::update/$1');
        $routes->post('kategori/delete/(:num)', 'Kategori::delete/$1');

        // Supplier
        $routes->get('supplier', 'Supplier::index');
        $routes->get('supplier/create', 'Supplier::create');
        $routes->post('supplier/store', 'Supplier::store');
        $routes->get('supplier/edit/(:num)', 'Supplier::edit/$1');
        $routes->post('supplier/update/(:num)', 'Supplier::update/$1');
        $routes->post('supplier/delete/(:num)', 'Supplier::delete/$1');

        // Obat
        $routes->get('obat', 'Obat::index');
        $routes->get('obat/create', 'Obat::create');
        $routes->post('obat/store', 'Obat::store');
        $routes->get('obat/edit/(:num)', 'Obat::edit/$1');
        $routes->post('obat/update/(:num)', 'Obat::update/$1');
        $routes->post('obat/delete/(:num)', 'Obat::delete/$1');

        // Pembelian (stok masuk)
        $routes->get('pembelian', 'Pembelian::index');
        $routes->get('pembelian/create', 'Pembelian::create');
        $routes->post('pembelian/store', 'Pembelian::store');
        $routes->get('pembelian/detail/(:num)', 'Pembelian::detail/$1');

        // Laporan
        $routes->get('laporan', 'Laporan::index');
        $routes->get('laporan/penjualan', 'Laporan::penjualan');
        $routes->get('laporan/stok', 'Laporan::stok');
    });

    // Pengaturan pengguna - hanya admin
    $routes->group('', ['filter' => 'auth:admin'], static function ($routes) {
        $routes->get('users', 'Users::index');
        $routes->get('users/create', 'Users::create');
        $routes->post('users/store', 'Users::store');
        $routes->get('users/edit/(:num)', 'Users::edit/$1');
        $routes->post('users/update/(:num)', 'Users::update/$1');
        $routes->post('users/delete/(:num)', 'Users::delete/$1');
    });
});
