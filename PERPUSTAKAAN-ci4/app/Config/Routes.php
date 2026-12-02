<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('/', 'Home::index');

$routes->get('/', 'BukuController::index');
$routes->get('/', 'BukuController::index');

$routes->get('/', 'BukuController::index');
$routes->get('buku', 'BukuController::index');
$routes->get('buku', 'BukuController::index');
$routes->get('buku/tambah', 'BukuController::create');
$routes->post('buku/simpan', 'BukuController::store');

$routes->get('buku/edit/(:num)', 'BukuController::edit/$1');
$routes->post('buku/update/(:num)', 'BukuController::update/$1');
$routes->post('buku/hapus/(:num)', 'BukuController::delete/$1');