<?php

namespace Config;

$routes = Services::routes();

$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(false);

$routes->get('/', 'Home::index', ['filter' => 'auth']);
$routes->get('produk', 'ProdukController::index', ['filter' => 'auth']);
$routes->get('produk/create', 'ProdukController::create', ['filter' => 'auth']);
$routes->post('produk/store', 'ProdukController::store', ['filter' => 'auth']);
$routes->get('produk/edit/(:num)', 'ProdukController::edit/$1', ['filter' => 'auth']);
$routes->post('produk/update/(:num)', 'ProdukController::update/$1', ['filter' => 'auth']);
$routes->post('produk/delete/(:num)', 'ProdukController::delete/$1', ['filter' => 'auth']);
$routes->get('keranjang', 'TransaksiController::index', ['filter' => 'auth']);
$routes->get('profile', 'ProfileController::index', ['filter' => 'auth']);

$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::login');
$routes->get('logout', 'AuthController::logout');
