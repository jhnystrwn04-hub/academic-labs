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
$routes->get('/about', 'AboutController::index');
    
    $routes->get('minyak-goreng', 'MinyakGorengController::index');
    $routes->get('minyak-goreng/create', 'MinyakGorengController::create');
    $routes->post('minyak-goreng/store', 'MinyakGorengController::store');
    $routes->get('minyak-goreng/detail/(:num)', 'MinyakGorengController::show/$1');
    $routes->get('minyak-goreng/edit/(:num)', 'MinyakGorengController::edit/$1');
    $routes->post('minyak-goreng/update/(:num)', 'MinyakGorengController::update/$1');
    $routes->post('minyak-goreng/delete/(:num)', 'MinyakGorengController::delete/$1');
    
    // Manajemen Penilaian Kriteria
    $routes->post('minyak-goreng/reset-nilai/(:num)', 'MinyakGorengController::resetNilai/$1');
    $routes->get('minyak-goreng/penilaian/(:num)', 'MinyakGorengController::penilaian/$1');
    $routes->post('minyak-goreng/penilaian/save/(:num)', 'MinyakGorengController::savePenilaian/$1');

    // CRUD Kriteria & Konversi (Di dalam grup filter 'auth' atau setara)
$routes->get('kriteria', 'KriteriaController::index');
$routes->get('kriteria/create', 'KriteriaController::create');
$routes->post('kriteria/store', 'KriteriaController::store');
$routes->get('kriteria/edit/(:num)', 'KriteriaController::edit/$1');
$routes->post('kriteria/update/(:num)', 'KriteriaController::update/$1');
$routes->post('kriteria/delete/(:num)', 'KriteriaController::delete/$1');
$routes->post('kriteria/update-bobot-batch', 'KriteriaController::updateBobotBatch');

// Manajemen Aturan Konversi Fuzzifikasi
$routes->get('kriteria/konversi/(:num)', 'KriteriaController::konversi/$1');
$routes->post('kriteria/konversi/store/(:num)', 'KriteriaController::storeKonversi/$1');
$routes->post('kriteria/konversi/delete/(:num)', 'KriteriaController::deleteKonversi/$1');

// Modul Perhitungan Algoritma SPK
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