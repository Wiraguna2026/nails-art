<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Auth::home');
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attempt');
$routes->get('daftar', 'Auth::register');
$routes->post('daftar', 'Auth::store');
$routes->get('admin/login', 'Auth::adminLogin');
$routes->post('admin/login', 'Auth::adminAttempt');
$routes->post('logout', 'Auth::logout');

$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('dashboard', 'Customer::dashboard');
    $routes->get('katalog', 'Customer::catalog');
    $routes->get('desain/(:num)', 'Customer::design/$1');
});

$routes->group('', ['filter' => 'auth:customer'], static function ($routes) {
    $routes->get('booking/(studio|home)', 'Booking::form/$1');
    $routes->post('booking/(studio|home)', 'Booking::store/$1');
    $routes->get('jadwal', 'Booking::slots');
    $routes->get('riwayat', 'Customer::history');
    $routes->get('akun', 'Customer::account');
    $routes->post('akun', 'Customer::updateAccount');
    $routes->post('akun/sandi', 'Customer::updatePassword');
});

$routes->group('admin', ['filter' => 'auth:admin', 'namespace' => 'App\Controllers\Admin'], static function ($routes) {
    $routes->get('/', 'Dashboard::index');
    $routes->get('pesanan', 'Orders::index');
    $routes->post('pesanan/(:num)/status', 'Orders::status/$1');
    $routes->get('desain', 'Designs::index');
    $routes->post('desain', 'Designs::create');
    $routes->post('desain/(:num)', 'Designs::update/$1');
    $routes->post('desain/(:num)/hapus', 'Designs::delete/$1');
    $routes->get('laporan', 'Reports::index');
    $routes->get('laporan/ekspor', 'Reports::export');
    $routes->get('usaha', 'Business::index');
    $routes->post('usaha', 'Business::save');
});
