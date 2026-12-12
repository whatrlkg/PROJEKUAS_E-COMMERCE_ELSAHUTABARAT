<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Beranda & katalog
$routes->get('/', 'Home::index');
$routes->get('produk', 'Products::index');
$routes->get('produk/(:num)', 'Products::detail/$1');

// Keranjang
$routes->get('keranjang', 'Cart::index');
$routes->post('keranjang/tambah', 'Cart::add');
$routes->post('keranjang/ubah/(:segment)', 'Cart::update/$1');
$routes->post('keranjang/hapus/(:segment)', 'Cart::remove/$1');
$routes->post('keranjang/pilih', 'Cart::select');

// Wishlist
$routes->post('wishlist/toggle', 'Wishlist::toggle');
$routes->post('wishlist/pindah/(:num)', 'Wishlist::move/$1');
$routes->post('wishlist/hapus/(:num)', 'Wishlist::remove/$1');

// Custom cake
$routes->get('custom-cake', 'Custom::index');
$routes->post('custom-cake', 'Custom::add');

// Checkout (wajib login)
$routes->get('checkout', 'Checkout::index', ['filter' => 'member']);
$routes->post('checkout', 'Checkout::place', ['filter' => 'member']);
$routes->post('checkout/voucher', 'Checkout::voucher', ['filter' => 'member']);

// Alamat tersimpan
$routes->post('alamat/simpan', 'Address::save', ['filter' => 'member']);
$routes->post('alamat/simpan/(:num)', 'Address::save/$1', ['filter' => 'member']);
$routes->post('alamat/utama/(:num)', 'Address::makeDefault/$1', ['filter' => 'member']);
$routes->post('alamat/hapus/(:num)', 'Address::delete/$1', ['filter' => 'member']);

// Akun member
$routes->get('akun', 'Account::index', ['filter' => 'member']);
$routes->post('akun/profil', 'Account::updateProfile', ['filter' => 'member']);
$routes->post('akun/password', 'Account::updatePassword', ['filter' => 'member']);
$routes->post('akun/pesanan/(:segment)/batal', 'Account::cancel/$1', ['filter' => 'member']);

// Pembayaran manual & pelacakan
$routes->get('bayar/(:segment)', 'Checkout::pay/$1');
$routes->post('bayar/(:segment)', 'Checkout::uploadProof/$1', ['filter' => 'member']);
$routes->get('lacak/(:segment)', 'Checkout::track/$1', ['filter' => 'member']);
$routes->get('pesan-lagi/(:segment)', 'Checkout::reorder/$1', ['filter' => 'member']);

// Masuk & daftar
$routes->get('masuk', 'Auth::login');
$routes->post('masuk', 'Auth::attempt');
$routes->get('daftar', 'Auth::register');
$routes->post('daftar', 'Auth::store');
$routes->get('keluar', 'Auth::logout');

// Admin
$routes->group('admin', function ($routes) {
    $routes->get('login', 'AdminAuth::login');
    $routes->post('login', 'AdminAuth::attempt');
    $routes->get('logout', 'AdminAuth::logout');

    $routes->get('/', 'Admin::dashboard');
    $routes->get('produk', 'Admin::products');
    $routes->get('produk/baru', 'Admin::form');
    $routes->get('produk/(:num)', 'Admin::form/$1');
    $routes->post('produk/simpan', 'Admin::save');
    $routes->post('produk/simpan/(:num)', 'Admin::save/$1');
    $routes->post('produk/hapus/(:num)', 'Admin::delete/$1');
    $routes->get('pesanan', 'Admin::orders');
    $routes->post('pesanan/(:num)/verifikasi', 'Admin::verifyPayment/$1');
$routes->post('pesanan/(:num)/tolak', 'Admin::rejectPayment/$1');
    $routes->post('pesanan/(:num)', 'Admin::status/$1');
});

$routes->get('wilayah/(:segment)', 'Region::index/$1');
$routes->get('wilayah/(:segment)/(:segment)', 'Region::index/$1/$2');
