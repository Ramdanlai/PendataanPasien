<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Route untuk URL utama (Root)
// Akan mengarahkan user ke halaman login. Jika sudah login, akan diarahkan ke dashboard.
$routes->get('/', 'Auth::index');

/*
 * --------------------------------------------------------------------
 * Route untuk Autentikasi
 * --------------------------------------------------------------------
 */
$routes->get('auth', 'Auth::index');
$routes->post('auth/login', 'Auth::login');
$routes->get('auth/logout', 'Auth::logout');

/*
 * --------------------------------------------------------------------
 * Route untuk Dashboard dan Fitur User Pendataan
 * --------------------------------------------------------------------
 * Semua route di grup ini diawali dengan '/dashboard' dan dilindungi
 * oleh filter 'auth' untuk memastikan user sudah login.
 */
$routes->group('dashboard', ['filter' => 'auth'], function($routes) {
    // Dashboard utama user pendataan
    $routes->get('/', 'Dashboard::index');
    
    // Route untuk input data pasien
    $routes->get('input-pasien', 'Dashboard::inputPasien');
    $routes->post('save-pasien', 'Dashboard::savePasien');
    
    // Route untuk pencarian pasien
    $routes->get('cari-pasien', 'Dashboard::cariPasien');
    $routes->get('detail-pasien/(:num)', 'Dashboard::detailPasien/$1');
    $routes->post('save-rekam-medis/(:num)', 'Dashboard::saveRekamMedis/$1');
    
    // Route untuk laporan
    $routes->get('laporan', 'Dashboard::laporan');
    $routes->get('laporan/pdf', 'Dashboard::exportLaporanPdf');

    $routes->get('laporan-bpjs', 'Dashboard::laporanBpjs');
$routes->get('laporan-bpjs/pdf', 'Dashboard::exportBpjsPdf');
});

/*
 * --------------------------------------------------------------------
 * Route khusus untuk Admin
 * --------------------------------------------------------------------
 * Semua route di grup ini diawali dengan '/admin' dan dilindungi
 * oleh filter 'auth'.
 */
$routes->group('admin', ['filter' => 'auth'], function($routes) {
    // Dashboard utama admin
    $routes->get('/', 'Admin::index');
    
    // Route untuk manajemen user
    $routes->get('manajemen-user', 'Admin::users');
    $routes->post('save-user', 'Admin::saveUser');
    $routes->get('edit-user/(:num)', 'Admin::editUser/$1');
    $routes->post('update-user', 'Admin::updateUser');
    $routes->get('delete-user/(:num)', 'Admin::deleteUser/$1');
    
    // Route untuk laporan sistem
    $routes->get('laporan-sistem', 'Admin::reports');
});