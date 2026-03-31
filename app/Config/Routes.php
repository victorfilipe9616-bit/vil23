<?php

use CodeIgniter\Router\RouteCollection;
use Config\Services;

/**
 * @var RouteCollection $routes
 */
$routes = Services::routes();

// LOGIN
$routes->get('login', 'Auth::index');
$routes->post('login', 'Auth::login');
$routes->get('logout', 'Auth::logout');

// ROUTE YANG WAJIB LOGIN
$routes->group('', ['filter' => 'auth'], function ($routes) {

    $routes->get('/', 'Home::index');
    $routes->get('home', 'Home::index');

    // MODULE BUKU
    $routes->get('buku', 'Buku::index');
    $routes->get('buku/addbuku', 'Buku::addbuku');
    $routes->post('buku/save', 'Buku::save');
    $routes->get('buku/detail/(:num)', 'Buku::detail/$1');
    $routes->get('buku/edit/(:num)', 'Buku::edit/$1');
    $routes->post('buku/update/(:num)', 'Buku::update/$1');
    $routes->post('buku/delete', 'Buku::delete');

    // MODULE PEMINJAMAN
    $routes->get('peminjaman', 'Peminjaman::index');
    $routes->get('peminjaman/create', 'Peminjaman::create');
    $routes->post('peminjaman/store', 'Peminjaman::store');
    $routes->post('peminjaman/return', 'Peminjaman::returnBook');
});