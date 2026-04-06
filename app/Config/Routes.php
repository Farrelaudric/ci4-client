<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// 🔹 Default route
$routes->get('/', 'Home::index');

// 🔥 ROUTE BOOKS (KONSUMSI API LARAVEL)
$routes->get('/books', 'BookController::index');          // tampil semua buku
$routes->get('/books/(:num)', 'BookController::show/$1'); // detail buku
$routes->get('/books/create', 'BookController::create');  // form tambah buku
$routes->post('/books/store', 'BookController::store');   // simpan buku