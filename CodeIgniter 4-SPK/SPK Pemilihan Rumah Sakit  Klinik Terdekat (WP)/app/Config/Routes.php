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
    $routes->get('/dashboard', 'Dashboard::index');

    // Rute Manajemen Data Faskes (CRUD Utama)
    $routes->get('faskes', 'FaskesController::index');
    $routes->get('faskes/create', 'FaskesController::create');
    $routes->post('faskes/store', 'FaskesController::store');
    $routes->get('faskes/detail/(:num)', 'FaskesController::show/$1');
    $routes->get('faskes/edit/(:num)', 'FaskesController::edit/$1');
    $routes->post('faskes/update/(:num)', 'FaskesController::update/$1');
    $routes->post('faskes/delete/(:num)', 'FaskesController::delete/$1');
    
    // Rute Spesifik Penilaian Kriteria
    $routes->post('faskes/reset-nilai/(:num)', 'FaskesController::resetNilai/$1');
    $routes->get('faskes/penilaian/(:num)', 'FaskesController::penilaian/$1');
    $routes->post('faskes/penilaian/save/(:num)', 'FaskesController::savePenilaian/$1');

    // Manajemen Kriteria
    $routes->get('kriteria', 'KriteriaController::index');
    $routes->get('kriteria/create', 'KriteriaController::create');
    $routes->post('kriteria/store', 'KriteriaController::store');
    $routes->get('kriteria/edit/(:num)', 'KriteriaController::edit/$1');
    $routes->post('kriteria/update/(:num)', 'KriteriaController::update/$1');
    $routes->post('kriteria/delete/(:num)', 'KriteriaController::delete/$1');
    $routes->post('kriteria/update-bobot-batch', 'KriteriaController::updateBobotBatch');
    
    // Konversi Kriteria
    $routes->get('kriteria/konversi/(:num)', 'KriteriaController::konversi/$1');
    $routes->post('kriteria/konversi/store/(:num)', 'KriteriaController::storeKonversi/$1');
    $routes->post('kriteria/konversi/delete/(:num)', 'KriteriaController::deleteKonversi/$1');

    // Modul Perhitungan SPK
    $routes->get('perhitungan', 'PerhitunganController::index');
    $routes->post('perhitungan/hitung', 'PerhitunganController::hitung');
    $routes->get('perhitungan/hasil', 'PerhitunganController::hasil');

    // Modul Ranking & Export
    $routes->get('ranking', 'RankingController::index');
    $routes->get('ranking/detail/(:num)', 'RankingController::detail/$1');
    $routes->get('ranking/export-pdf', 'RankingController::exportPdf');
    $routes->get('ranking/export-excel', 'RankingController::exportExcel');

    // Modul History Perhitungan
    $routes->get('history', 'HistoryController::index');
    $routes->get('history/detail/(:num)', 'HistoryController::detail/$1');
    $routes->post('history/delete/(:num)', 'HistoryController::delete/$1');
    $routes->post('history/delete-all', 'HistoryController::deleteAll');
    $routes->get('history/export/(:num)', 'HistoryController::exportDetailPdf/$1');
    
    // Tentang Metode
    $routes->get('about', 'AboutController::index');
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