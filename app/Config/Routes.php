<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// 🔹 Landing Page — tampil pertama kali saat buka website
$routes->get('/', 'Home::index');

// 🔐 Auth Routes
$routes->get('/login', 'Auth::login');
$routes->post('/login', 'Auth::loginProcess');
$routes->get('/logout', 'Auth::logout');

// 🔐 Halaman Admin (hanya bisa diakses admin)
$routes->group('admin', ['filter' => 'admin'], function ($routes) {
    $routes->get('dashboard', 'Admin\Dashboard::index');
    $routes->get('users', 'Admin\UserController::index');
    $routes->get('users/create', 'Admin\UserController::create');
    $routes->post('users/store', 'Admin\UserController::store');
    $routes->get('users/edit/(:num)', 'Admin\UserController::edit/$1');
    $routes->post('users/update/(:num)', 'Admin\UserController::update/$1');
    $routes->get('users/delete/(:num)', 'Admin\UserController::delete/$1');
});

// 🎓 Halaman Mahasiswa (user)
$routes->group('user', ['filter' => 'user'], function ($routes) {
    $routes->get('dashboard', 'User\Dashboard::index');
    $routes->get('surat-skak', 'User\SuratSkakController::index');
    $routes->get('surat-skak/create', 'User\SuratSkakController::create');
    $routes->post('surat-skak/store', 'User\SuratSkakController::store');
    $routes->get('surat-skak/edit/(:num)', 'User\SuratSkakController::edit/$1');
    $routes->post('surat-skak/update/(:num)', 'User\SuratSkakController::update/$1');
    $routes->get('surat-skak/delete/(:num)', 'User\SuratSkakController::delete/$1');
});
