<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'AuthController::login');
$routes->post('login', 'AuthController::attemptLogin');
$routes->get('logout', 'AuthController::logout');

$routes->group('admin', ['filter' => 'auth:admin'], static function ($routes) {
    $routes->get('dashboard', 'AdminController::dashboard');

    $routes->get('menu', 'AdminController::menus');
    $routes->post('menu/store', 'AdminController::storeMenu');
    $routes->post('menu/update/(:num)', 'AdminController::updateMenu/$1');
    $routes->post('menu/delete/(:num)', 'AdminController::deleteMenu/$1');

    $routes->get('kategori', 'AdminController::categories');
    $routes->post('kategori/store', 'AdminController::storeCategory');
    $routes->post('kategori/update/(:num)', 'AdminController::updateCategory/$1');
    $routes->post('kategori/delete/(:num)', 'AdminController::deleteCategory/$1');

    $routes->get('stok', 'AdminController::stock');
    $routes->post('stok/update/(:num)', 'AdminController::updateStock/$1');

    $routes->get('users', 'AdminController::users');
    $routes->post('users/store', 'AdminController::storeUser');
    $routes->post('users/update/(:num)', 'AdminController::updateUser/$1');
    $routes->post('users/delete/(:num)', 'AdminController::deleteUser/$1');

    $routes->get('laporan', 'AdminController::reports');
});

$routes->group('kasir', ['filter' => 'auth:kasir'], static function ($routes) {
    $routes->get('dashboard', 'KasirController::dashboard');
    $routes->get('katalog', 'KasirController::catalog');
    $routes->post('cart/add', 'KasirController::addToCart');
    $routes->post('cart/update', 'KasirController::updateCartItem');
    $routes->post('cart/remove', 'KasirController::removeCartItem');
    $routes->get('transaksi', 'KasirController::transaction');
    $routes->post('transaksi/checkout', 'KasirController::checkout');
    $routes->get('riwayat', 'KasirController::history');
});

$routes->group('owner', ['filter' => 'auth:owner'], static function ($routes) {
    $routes->get('dashboard', 'OwnerController::dashboard');
    $routes->get('laporan', 'OwnerController::reports');
});
