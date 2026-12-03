<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Gunakan route yang didefinisikan di file ini.
$routes->setAutoRoute(false);

// Halaman login: boleh dibuka tanpa login.
$routes->get('login', 'AuthController::loginForm', ['as' => 'login.form',]);
$routes->post('login', 'AuthController::login', ['as' => 'login.attempt',]);
$routes->post('logout', 'AuthController::logout', ['as' => 'logout',]);

// Dashboard admin
$routes->get('/', 'Dashboard::index', ['as'     => 'dashboard','filter' => 'role:admin',]);

// CRUD buku: khusus admin
$routes->get('books', 'BooksController::index', ['as'     => 'books.index','filter' => 'role:admin',]);
$routes->get('books/new', 'BooksController::createForm', ['as'     => 'books.new','filter' => 'role:admin',]);
$routes->post('books', 'BooksController::create', ['as'     => 'books.create','filter' => 'role:admin',]);
$routes->get('books/(:num)/edit', 'BooksController::editForm/$1', ['as'     => 'books.edit','filter' => 'role:admin',]);
$routes->post('books/update/(:num)', 'BooksController::update/$1', ['as'     => 'books.update','filter' => 'role:admin',]);
$routes->post('books/delete/(:num)', 'BooksController::delete/$1', ['as'     => 'books.delete','filter' => 'role:admin',]);

// CRUD anggota: khusus admin
$routes->get('member', 'MemberController::index', ['as'     => 'member.index','filter' => 'role:admin',]);
$routes->get('member/new', 'MemberController::createForm', ['as'     => 'member.new','filter' => 'role:admin',]);
$routes->post('member', 'MemberController::store', ['as'     => 'member.store','filter' => 'role:admin',]);
$routes->get('member/(:num)/edit', 'MemberController::editForm/$1', ['as'     => 'member.edit','filter' => 'role:admin',]);
$routes->post('member/update/(:num)', 'MemberController::update/$1', ['as'     => 'member.update','filter' => 'role:admin',]);
$routes->post('member/delete/(:num)', 'MemberController::delete/$1', ['as'     => 'member.delete','filter' => 'role:admin',]);

// CRUD peminjaman admin: khusus admin
$routes->get('loans', 'PeminjamanController::index', ['as'     => 'loans.index','filter' => 'role:admin',]);
$routes->get('loans/new', 'PeminjamanController::createForm', ['as'     => 'loans.new','filter' => 'role:admin',]);
$routes->post('loans', 'PeminjamanController::store', ['as'     => 'loans.store','filter' => 'role:admin',]);
$routes->get('loans/(:num)/edit', 'PeminjamanController::editForm/$1', ['as'     => 'loans.edit','filter' => 'role:admin',]);
$routes->post('loans/update/(:num)', 'PeminjamanController::update/$1', ['as'     => 'loans.update','filter' => 'role:admin',]);
$routes->post('loans/delete/(:num)', 'PeminjamanController::delete/$1', ['as'     => 'loans.delete','filter' => 'role:admin',]);

// Halaman peminjaman mahasiswa: khusus mahasiswa
// Route ini menggunakan controller StudentLoans yang perlu dibuat.
// Halaman koleksi buku untuk mahasiswa
$routes->get('mahasiswa/buku', 'StudentLoans::books', ['as'     => 'student.books.index','filter' => 'role:mahasiswa',]);
// Halaman peminjaman mahasiswa
$routes->get('mahasiswa/peminjaman', 'StudentLoans::index', ['as'     => 'student.loans.index','filter' => 'role:mahasiswa',]);
// Pengajuan peminjaman buku
$routes->post('mahasiswa/peminjaman', 'StudentLoans::store', ['as'     => 'student.loans.store','filter' => 'role:mahasiswa',]);