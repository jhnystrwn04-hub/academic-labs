<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// GROUP public (tanpa filter)
$routes->get('/', 'Auth::index');
$routes->get('/login', 'Auth::login');
$routes->post('/login/proses', 'Auth::proses');
$routes->get('/logout', 'Auth::logout');

// GROUP protected (filter: auth)
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('/dashboard', 'DashboardController::index');
    $routes->get('about', 'AboutController::index');
    
    // Profile
    $routes->get('profile', 'ProfileController::index');
    $routes->post('profile/update', 'ProfileController::update');

    // Tambahkan di dalam group auth jika kamu menggunakan filter login
// $routes->group('', ['filter' => 'auth'], function($routes) {

    $routes->get('ecommerce', 'EcommerceController::index');
    $routes->get('ecommerce/create', 'EcommerceController::create');
    $routes->post('ecommerce/store', 'EcommerceController::store');
    $routes->get('ecommerce/detail/(:num)', 'EcommerceController::show/$1');
    $routes->get('ecommerce/edit/(:num)', 'EcommerceController::edit/$1');
    $routes->post('ecommerce/update/(:num)', 'EcommerceController::update/$1');
    $routes->post('ecommerce/delete/(:num)', 'EcommerceController::delete/$1');
    $routes->post('ecommerce/reset-nilai/(:num)', 'EcommerceController::resetNilai/$1');
    $routes->get('ecommerce/penilaian/(:num)', 'EcommerceController::penilaian/$1');
    $routes->post('ecommerce/penilaian/save/(:num)', 'EcommerceController::savePenilaian/$1');

    // Routes Kriteria
    $routes->get('kriteria', 'KriteriaController::index');
    $routes->get('kriteria/create', 'KriteriaController::create');
    $routes->post('kriteria/store', 'KriteriaController::store');
    $routes->get('kriteria/edit/(:num)', 'KriteriaController::edit/$1');
    $routes->post('kriteria/update/(:num)', 'KriteriaController::update/$1');
    $routes->post('kriteria/delete/(:num)', 'KriteriaController::delete/$1');
    $routes->post('kriteria/update-bobot-batch', 'KriteriaController::updateBobotBatch');
    $routes->get('kriteria/konversi/(:num)', 'KriteriaController::konversi/$1');
    $routes->post('kriteria/konversi/store/(:num)', 'KriteriaController::storeKonversi/$1');
    $routes->post('kriteria/konversi/delete/(:num)', 'KriteriaController::deleteKonversi/$1');

    // Routes Perhitungan
    $routes->get('perhitungan', 'PerhitunganController::index');
    $routes->post('perhitungan/hitung', 'PerhitunganController::hitung');
    $routes->get('perhitungan/hasil', 'PerhitunganController::hasil');

    // Routes Ranking
    $routes->get('ranking', 'RankingController::index');
    $routes->get('ranking/detail/(:num)', 'RankingController::detail/$1');
    $routes->get('ranking/export-pdf', 'RankingController::exportPdf');
    $routes->get('ranking/export-excel', 'RankingController::exportExcel');

    // Routes History Perhitungan
    $routes->get('history', 'HistoryController::index');
    $routes->get('history/detail/(:num)', 'HistoryController::detail/$1');
    $routes->post('history/delete/(:num)', 'HistoryController::delete/$1');
    $routes->post('history/delete-all', 'HistoryController::deleteAll');
    $routes->get('history/export/(:num)', 'HistoryController::exportDetailPdf/$1');

    
});

// GROUP admin only (filter: auth + role_admin)
$routes->group('', ['filter' => ['auth', 'role_admin']], static function ($routes) {
    $routes->get('/user', 'UserManagement::index');
    $routes->get('/user/tambah', 'UserManagement::tambah');
    $routes->post('/user/simpan', 'UserManagement::simpan');
    $routes->get('/user/edit/(:num)', 'UserManagement::edit/$1');
    $routes->post('/user/update/(:num)', 'UserManagement::update/$1');
    $routes->get('/user/hapus/(:num)', 'UserManagement::hapus/$1');
});