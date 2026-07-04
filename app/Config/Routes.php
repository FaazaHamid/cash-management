<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ==================================================
// 1. HALAMAN UTAMA (ROOT)
// ==================================================
// Kalau buka localhost:8080, langsung arahkan ke Login
$routes->get('/', 'AuthController::login'); 


// ==================================================
// 2. OTENTIKASI (Login, Register, Logout)
// ==================================================
$routes->get('/login', 'AuthController::login');
$routes->post('/login', 'AuthController::processLogin');

$routes->get('/register', 'AuthController::register');
$routes->post('/register', 'AuthController::processRegister');

$routes->get('/logout', 'AuthController::logout');


// ==================================================
// 3. DASHBOARD (Wajib Login)
// ==================================================
$routes->get('/dashboard', 'DashboardController::index', ['filter' => 'auth']);


// ==================================================
// 4. TRANSAKSI (Catat, Edit, Hapus, Riwayat)
// ==================================================
// Simpan Data Baru
$routes->post('/transaction/income', 'TransactionController::saveIncome', ['filter' => 'auth']);
$routes->post('/transaction/expense', 'TransactionController::saveExpense', ['filter' => 'auth']);

// Halaman Riwayat & Filter
$routes->get('/history', 'TransactionController::history', ['filter' => 'auth']);

// Fitur Edit & Hapus
$routes->get('/transaction/get/(:segment)/(:num)', 'TransactionController::getData/$1/$2', ['filter' => 'auth']); // Ambil data lama
$routes->post('/transaction/update', 'TransactionController::update', ['filter' => 'auth']); // Simpan perubahan
$routes->post('/transaction/delete/(:segment)/(:num)', 'TransactionController::delete/$1/$2', ['filter' => 'auth']); // Hapus


// ==================================================
// 5. MANAJEMEN KATEGORI (Modal Pop-up)
// ==================================================
$routes->post('/category/save', 'CategoryController::save', ['filter' => 'auth']);
$routes->get('/category/get/(:num)', 'CategoryController::get/$1', ['filter' => 'auth']);
$routes->post('/category/update', 'CategoryController::update', ['filter' => 'auth']);
$routes->post('/category/delete/(:num)', 'CategoryController::delete/$1', ['filter' => 'auth']);


// ==================================================
// 6. PROFIL USER
// ==================================================
$routes->get('/profile', 'ProfileController::index', ['filter' => 'auth']);
$routes->post('/profile/update', 'ProfileController::update', ['filter' => 'auth']);
$routes->post('/profile/password', 'ProfileController::changePassword', ['filter' => 'auth']);