<?php

use CodeIgniter\Router\RouteCollection;
use App\Controllers\BerasController;
use App\Controllers\KriteriaController;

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

    // Manajemen CRUD Beras
    $routes->get('beras', [BerasController::class, 'index']);
    $routes->get('beras/create', [BerasController::class, 'create']);
    $routes->post('beras/store', [BerasController::class, 'store']);
    $routes->get('beras/detail/(:num)', [BerasController::class, 'show']);
    $routes->get('beras/edit/(:num)', [BerasController::class, 'edit']);
    $routes->post('beras/update/(:num)', [BerasController::class, 'update']);
    $routes->post('beras/delete/(:num)', [BerasController::class, 'delete']);
    
    // Manajemen Penilaian Kriteria Beras
    $routes->get('beras/penilaian/(:num)', [BerasController::class, 'penilaian']);
    $routes->post('beras/penilaian/save/(:num)', [BerasController::class, 'savePenilaian']);
    $routes->post('beras/reset-nilai/(:num)', [BerasController::class, 'resetNilai']);
    
    // Manajemen Kriteria & Bobot
    $routes->get('kriteria', [KriteriaController::class, 'index']);
    $routes->get('kriteria/create', [KriteriaController::class, 'create']);
    $routes->post('kriteria/store', [KriteriaController::class, 'store']);
    $routes->get('kriteria/edit/(:num)', [KriteriaController::class, 'edit']);
    $routes->post('kriteria/update/(:num)', [KriteriaController::class, 'update']);
    $routes->post('kriteria/delete/(:num)', [KriteriaController::class, 'delete']);
    $routes->post('kriteria/update-bobot-batch', [KriteriaController::class, 'updateBobotBatch']);
    
    // Manajemen Konversi Kriteria
    $routes->get('kriteria/konversi/(:num)', [KriteriaController::class, 'konversi']);
    $routes->post('kriteria/konversi/store/(:num)', [KriteriaController::class, 'storeKonversi']);
    $routes->post('kriteria/konversi/delete/(:num)', [KriteriaController::class, 'deleteKonversi']);

    // Manajemen Perhitungan SPK
    $routes->get('perhitungan', [\App\Controllers\PerhitunganController::class, 'index']);
    $routes->post('perhitungan/hitung', [\App\Controllers\PerhitunganController::class, 'hitung']);
    $routes->get('perhitungan/hasil', [\App\Controllers\PerhitunganController::class, 'hasil']);

    // Manajemen Ranking Akhir
    $routes->get('ranking', [\App\Controllers\RankingController::class, 'index']);
    $routes->get('ranking/detail/(:num)', [\App\Controllers\RankingController::class, 'detail']);
    $routes->get('ranking/export-pdf', [\App\Controllers\RankingController::class, 'exportPdf']);
    $routes->get('ranking/export-excel', [\App\Controllers\RankingController::class, 'exportExcel']);

    // Manajemen Riwayat Perhitungan
    $routes->get('history', [\App\Controllers\HistoryController::class, 'index']);
    $routes->get('history/detail/(:num)', [\App\Controllers\HistoryController::class, 'detail']);
    $routes->post('history/delete/(:num)', [\App\Controllers\HistoryController::class, 'delete']);
    $routes->post('history/delete-all', [\App\Controllers\HistoryController::class, 'deleteAll']);
    $routes->get('history/export/(:num)', [\App\Controllers\HistoryController::class, 'exportDetailPdf']);
    // Halaman About
    $routes->get('about', [\App\Controllers\AboutController::class, 'index']);

    // Halaman Profile & Settings
    $routes->get('profile', [\App\Controllers\ProfileController::class, 'index']);
    $routes->post('profile/update', [\App\Controllers\ProfileController::class, 'update']);
    $routes->get('settings', [\App\Controllers\SettingsController::class, 'index']);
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