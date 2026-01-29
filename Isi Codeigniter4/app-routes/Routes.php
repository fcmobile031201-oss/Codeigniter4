<?php

namespace Config;

use CodeIgniter\Config\Services;

$routes = Services::routes();

/*
|--------------------------------------------------------------------------
| Router Setup
|--------------------------------------------------------------------------
*/
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(false);

/*
|--------------------------------------------------------------------------
| Default Home
|--------------------------------------------------------------------------
*/
$routes->get('/', 'Home::index');

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
$routes->get('/login', 'Auth::login');
$routes->post('/login', 'Auth::attemptLogin');

$routes->get('/register', 'Auth::register');
$routes->post('/register', 'Auth::attemptRegister');

$routes->get('/logout', 'Auth::logout');
$routes->get('/ceksesi', 'Home::cekSesi');


/*
|--------------------------------------------------------------------------
| USER DASHBOARD
|--------------------------------------------------------------------------
*/
$routes->get('/user/dashboard', 'User::dashboard', ['filter' => 'userCheck']);

// FIX: Rute untuk fitur Beli Langsung (directBuy)
$routes->get('/user/directBuy/(:num)', 'User::directBuy/$1', ['filter' => 'userCheck']);
$routes->post('/user/processDirectBuy', 'User::processDirectBuy', ['filter' => 'userCheck']);


/*
|--------------------------------------------------------------------------
| USER CART
|--------------------------------------------------------------------------
*/
$routes->get('/user/cart', 'User::cart', ['filter' => 'userCheck']);
$routes->post('/user/cart/add', 'User::addToCart', ['filter' => 'userCheck']);
$routes->post('/user/cart/update/(:num)', 'User::updateCart/$1', ['filter' => 'userCheck']);
$routes->get('/user/cart/remove/(:num)', 'User::removeCart/$1', ['filter' => 'userCheck']);

# ⚠ ROUTE INI DIHAPUS (PENYEBAB ERROR STOCK 2x)
# $routes->post('/user/cart/checkout', 'User::checkout', ['filter' => 'userCheck']);


/*
|--------------------------------------------------------------------------
| USER CHECKOUT (FORM + PROSES)
|--------------------------------------------------------------------------
*/
$routes->get('/user/checkout/form', 'User::checkoutForm', ['filter' => 'userCheck']);
// FIX BARU: Menambahkan rute POST yang diminta formulir
$routes->post('/user/processCheckout', 'User::processCheckout', ['filter' => 'userCheck']);


/*
|--------------------------------------------------------------------------
| USER ORDER TRACKING
|--------------------------------------------------------------------------
*/
$routes->get('/user/orders', 'User::orders', ['filter' => 'userCheck']);
$routes->get('/user/order/(:num)', 'User::orderDetail/$1', ['filter' => 'userCheck']);
$routes->post('/user/order/upload-proof/(:num)', 'User::uploadProof/$1', ['filter' => 'userCheck']);


/*
|--------------------------------------------------------------------------
| ADMIN DASHBOARD (HANYA ADMIN)
|--------------------------------------------------------------------------
*/
$routes->get('/dashboard', 'Dashboard::index', ['filter' => 'adminCheck']);


/*
|--------------------------------------------------------------------------
| ADMIN AREA
|--------------------------------------------------------------------------
*/
$routes->group('admin', ['filter' => 'adminCheck'], function($routes) {

    // Dashboard
    $routes->get('dashboard', 'Admin::dashboard');

    // Logout admin
    $routes->get('logout', 'Admin::logout');

    /*
    |--------------------------------------------------------------------------
    | ADMIN: KONFIRMASI PESANAN
    |--------------------------------------------------------------------------
    */
    $routes->get('konfirmasi', 'Konfirmasi::index');

    $routes->post('konfirmasi/confirm/(:num)', 'Konfirmasi::confirm/$1');
    $routes->post('konfirmasi/reject/(:num)', 'Konfirmasi::reject/$1');

    $routes->get('konfirmasi/invoice/(:num)', 'Konfirmasi::invoice/$1');

    /*
    |--------------------------------------------------------------------------
    | ADMIN: CRUD BARANG
    |--------------------------------------------------------------------------
    */
    $routes->get('barang', 'Barang::index');
    $routes->post('barang/save', 'Barang::save');
    $routes->post('barang/update/(:num)', 'Barang::update/$1');
    $routes->get('barang/delete/(:num)', 'Barang::delete/$1');

    /*
    |--------------------------------------------------------------------------
    | ADMIN: MANAJEMEN AKUN (CRUD USER)
    |--------------------------------------------------------------------------
    */
    $routes->get('akun', 'Akun::index');          
    $routes->get('akun/add', 'Akun::add');        
    $routes->post('akun/save', 'Akun::save');     
    $routes->get('akun/delete/(:num)', 'Akun::delete/$1'); 
    
    // FIX TERAKHIR: Menambahkan rute GET untuk /akun/save agar tidak 404 saat redirect error
    $routes->get('akun/save', 'Akun::add'); 
});
/*
|--------------------------------------------------------------------------
| PUBLIC PRODUCT (Tambahan Baru)
|--------------------------------------------------------------------------
*/
// Ini yang mengatasi Error 404 saat klik produk di halaman depan
$routes->get('product/(:num)', 'Barang::detail/$1');
