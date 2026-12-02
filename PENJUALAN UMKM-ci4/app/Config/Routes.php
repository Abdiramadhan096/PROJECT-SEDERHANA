<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Halaman utama
$routes->get('/', 'Penjualan::index');

// READ
$routes->get('penjualan', 'Penjualan::index');

// CREATE
$routes->get('penjualan/tambah', 'Penjualan::tambah');
$routes->post('penjualan/simpan', 'Penjualan::simpan');

// UPDATE
$routes->get('penjualan/edit/(:num)', 'Penjualan::edit/$1');
$routes->post('penjualan/update/(:num)', 'Penjualan::update/$1');

// DELETE
$routes->post('penjualan/hapus/(:num)', 'Penjualan::hapus/$1');