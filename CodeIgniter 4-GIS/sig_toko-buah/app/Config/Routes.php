<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ==============================================================================
// 1. ROUTE PUBLIK (Tanpa Filter)
// ==============================================================================
$routes->get('/', 'Home::index');

// Route Auth lengkap
$routes->get('auth/login', 'Auth::login');
$routes->post('auth/prosesLogin', 'Auth::prosesLogin');
$routes->get('auth/register', 'Auth::register');
$routes->post('auth/prosesRegister', 'Auth::prosesRegister');
$routes->get('auth/logout', 'Auth::logout');

// Alias agar url /login, /register, /logout juga bisa diakses langsung
$routes->get('login', 'Auth::login');
$routes->get('register', 'Auth::register');
$routes->get('logout', 'Auth::logout');


// ==============================================================================
// 2. ROUTE AUTH (Harus Login - Semua Role)
// ==============================================================================
$routes->group('', ['filter' => 'auth'], static function($routes) {
    $routes->get('dashboard', 'Home::dashboard');
    
    // Fitur Pembelajaran Web GIS (Home Controller)
    $routes->get('Home/viewMap', 'Home::viewMap');
    $routes->get('Home/baseMap', 'Home::baseMap');
    $routes->get('Home/marker', 'Home::marker');
    $routes->get('Home/circle', 'Home::circle');
    $routes->get('Home/polyline', 'Home::polyline');
    $routes->get('Home/polygon', 'Home::polygon');
    $routes->get('Home/geojson', 'Home::geojson');
    $routes->get('Home/getcoordinate', 'Home::getcoordinate');
    $routes->get('Home/geolocation', 'Home::geolocation');
    $routes->get('Home/pemetaan', 'Home::pemetaan'); // Peta dari DB (Home)
    
    // Fitur Modul Lokasi (Lokasi Controller)
    $routes->get('Lokasi', 'Lokasi::index');
    $routes->get('Lokasi/pemetaan', 'Lokasi::pemetaan'); // Peta dari DB (Lokasi)
    $routes->get('Lokasi/detail/(:num)', 'Lokasi::detail/$1'); // Detail Toko
    
    // Live Search API
    $routes->get('api/search', 'Lokasi::searchApi');

    // Manajemen Profil
    $routes->get('Profil', 'Profil::index');
    $routes->post('Profil/update', 'Profil::updateData');
});


// ==============================================================================
// 3. ROUTE ADMIN (Hanya Role Admin)
// ==============================================================================
$routes->group('', ['filter' => 'admin'], static function($routes) {
    // Manajemen CRUD Lokasi
    $routes->get('Lokasi/input', 'Lokasi::inputLokasi');
    $routes->post('Lokasi/simpan', 'Lokasi::insertData');
    $routes->get('Lokasi/edit/(:num)', 'Lokasi::editLokasi/$1');
    $routes->post('Lokasi/update/(:num)', 'Lokasi::updateData/$1');
    $routes->delete('Lokasi/hapus/(:num)', 'Lokasi::deleteLokasi/$1');
    $routes->get('Lokasi/hapus/(:num)', 'Lokasi::deleteLokasi/$1');
    
    // Pelaporan Data
    $routes->get('Lokasi/laporan', 'Lokasi::laporan');
    $routes->get('Lokasi/cetak', 'Lokasi::cetakLaporan');
    $routes->get('Lokasi/exportPDF', 'Lokasi::exportPDF');
    $routes->get('Lokasi/exportExcel', 'Lokasi::exportExcel');
});