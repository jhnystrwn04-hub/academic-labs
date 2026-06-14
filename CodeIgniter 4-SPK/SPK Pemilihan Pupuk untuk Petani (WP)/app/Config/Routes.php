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

    // Rute CRUD Manajemen Pupuk
    $routes->get('pupuk', 'PupukController::index');
    $routes->get('pupuk/create', 'PupukController::create');
    $routes->post('pupuk/store', 'PupukController::store');
    $routes->get('pupuk/detail/(:num)', 'PupukController::show/$1');
    $routes->get('pupuk/edit/(:num)', 'PupukController::edit/$1');
    $routes->post('pupuk/update/(:num)', 'PupukController::update/$1');
    $routes->post('pupuk/delete/(:num)', 'PupukController::delete/$1');
    
    // Rute Manajemen Penilaian SPK
    $routes->post('pupuk/reset-nilai/(:num)', 'PupukController::resetNilai/$1');
    $routes->get('pupuk/penilaian/(:num)', 'PupukController::penilaian/$1');
    $routes->post('pupuk/penilaian/save/(:num)', 'PupukController::savePenilaian/$1');

    // Rute Manajemen Kriteria
    $routes->get('kriteria', 'KriteriaController::index');
    $routes->get('kriteria/create', 'KriteriaController::create');
    $routes->post('kriteria/store', 'KriteriaController::store');
    $routes->get('kriteria/edit/(:num)', 'KriteriaController::edit/$1');
    $routes->post('kriteria/update/(:num)', 'KriteriaController::update/$1');
    $routes->post('kriteria/delete/(:num)', 'KriteriaController::delete/$1');
    $routes->post('kriteria/update-bobot-batch', 'KriteriaController::updateBobotBatch');
    
    // Rute Konversi Kriteria
    $routes->get('kriteria/konversi/(:num)', 'KriteriaController::konversi/$1');
    $routes->post('kriteria/konversi/store/(:num)', 'KriteriaController::storeKonversi/$1');
    $routes->post('kriteria/konversi/delete/(:num)', 'KriteriaController::deleteKonversi/$1');

    // Rute Perhitungan
    $routes->get('perhitungan', 'PerhitunganController::index');
    $routes->post('perhitungan/hitung', 'PerhitunganController::hitung');
    $routes->get('perhitungan/hasil', 'PerhitunganController::hasil');

    // Rute Ranking & Laporan
    $routes->get('ranking', 'RankingController::index');
    $routes->get('ranking/detail/(:num)', 'RankingController::detail/$1');
    $routes->get('ranking/export-excel', 'RankingController::exportExcel');
    $routes->get('ranking/export-pdf', 'RankingController::exportPdf');

    // Rute History Perhitungan
    $routes->get('history', 'HistoryController::index');
    $routes->get('history/detail/(:num)', 'HistoryController::detail/$1');
    $routes->post('history/delete/(:num)', 'HistoryController::delete/$1');
    $routes->post('history/delete-all', 'HistoryController::deleteAll');
    $routes->get('history/export/(:num)', 'HistoryController::exportDetailPdf/$1');

    // Rute Tentang Metode
    $routes->get('about', 'AboutController::index');

    // Rute Profil User
    $routes->get('profile', 'ProfileController::index');
    $routes->post('profile/update', 'ProfileController::update');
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