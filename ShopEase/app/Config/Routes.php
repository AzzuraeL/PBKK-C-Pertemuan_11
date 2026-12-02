<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Homepage & Storefront
$routes->get('/', 'HomeController::index');
$routes->get('katalog', 'HomeController::catalog');
$routes->get('kategori/(:segment)', 'HomeController::category/$1');
$routes->get('produk/(:segment)', 'HomeController::detail/$1');
$routes->get('keranjang', 'HomeController::cart');
$routes->post('keranjang/tambah', 'HomeController::addToCart');
$routes->post('keranjang/hapus', 'HomeController::removeFromCart');

// Authentication
$routes->get('register', 'AuthController::register');
$routes->post('register', 'AuthController::store');

$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::authenticate');

$routes->post('logout', 'AuthController::logout');

// Protected Account Profile (semua role yang terautentikasi)
$routes->get('akun', 'AccountController::profile', ['filter' => 'auth:customer,admin,operator']);

// Protected Role-Based Areas
$routes->group('admin', ['filter' => 'auth:admin'], static function (RouteCollection $routes): void {
    $routes->get('/', 'Admin\DashboardController::index');
});

$routes->group('operator', ['filter' => 'auth:operator'], static function (RouteCollection $routes): void {
    $routes->get('/', 'Operator\DashboardController::index');
});
