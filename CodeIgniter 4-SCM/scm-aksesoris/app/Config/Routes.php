<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Default route diarahkan ke login
$routes->get('/', 'AuthController::login');

// ==========================================
// 🔐 AUTHENTICATION ROUTES (Tanpa Filter)
// ==========================================
$routes->get('/auth/login', 'AuthController::login');
$routes->post('/auth/process', 'AuthController::process');
$routes->get('/auth/logout', 'AuthController::logout');

// ==========================================
// 🟢 GROUP 1: ADMIN & STAFF GUDANG
// Hak Akses: Products, Suppliers, Purchases (PO), dan Stocks
// ==========================================
$routes->group('', ['filter' => 'role:admin,staff_gudang'], function($routes) {
    
    // Master Data: Suppliers
    $routes->get('suppliers', 'SupplierController::index');
    $routes->get('suppliers/create', 'SupplierController::create');
    $routes->post('suppliers/store', 'SupplierController::store');
    $routes->get('suppliers/edit/(:num)', 'SupplierController::edit/$1');
    $routes->post('suppliers/update/(:num)', 'SupplierController::update/$1');
    $routes->get('suppliers/delete/(:num)', 'SupplierController::delete/$1');

    // Master Data: Products
    $routes->get('products', 'ProductController::index');
    $routes->get('products/create', 'ProductController::create');
    $routes->post('products/store', 'ProductController::store');
    $routes->get('products/edit/(:num)', 'ProductController::edit/$1');
    $routes->post('products/update/(:num)', 'ProductController::update/$1');
    $routes->get('products/delete/(:num)', 'ProductController::delete/$1');
    // Routes untuk Bulk Price Update (letakkan bersama kumpulan routing Products)
    $routes->get('products/price-update', 'ProductController::priceUpdate');
    $routes->post('products/update-price-bulk', 'ProductController::updatePriceBulk');

    // Transaksi: Purchases (Barang Masuk)
    $routes->get('purchases', 'PurchaseController::index');
    $routes->get('purchases/create', 'PurchaseController::create');
    $routes->post('purchases/store', 'PurchaseController::store');
    $routes->post('purchases/terima/(:num)', 'PurchaseController::terimaBarang/$1');

    // Inventory: Stock Movements & Adjustments
    $routes->get('stocks', 'StockController::index');
    $routes->get('stocks/adjustment', 'StockController::createAdjustment');
    $routes->post('stocks/store-adjustment', 'StockController::storeAdjustment');

});

// ==========================================
// 🔴 GROUP 2: EKSKLUSIF HANYA ADMIN
// Hak Akses: Categories, Customers, dan Sales (Penjualan)
// ==========================================
$routes->group('', ['filter' => 'role:admin'], function($routes) {
    
    // Master Data: Categories
    $routes->get('categories', 'CategoryController::index');
    $routes->get('categories/create', 'CategoryController::create');
    $routes->post('categories/store', 'CategoryController::store');
    $routes->get('categories/edit/(:num)', 'CategoryController::edit/$1');
    $routes->post('categories/update/(:num)', 'CategoryController::update/$1');
    $routes->get('categories/delete/(:num)', 'CategoryController::delete/$1');

    // Master Data: Customers
    $routes->get('customers', 'CustomerController::index');
    $routes->get('customers/create', 'CustomerController::create');
    $routes->post('customers/store', 'CustomerController::store');
    $routes->get('customers/edit/(:num)', 'CustomerController::edit/$1');
    $routes->post('customers/update/(:num)', 'CustomerController::update/$1');
    $routes->get('customers/delete/(:num)', 'CustomerController::delete/$1');

    // Transaksi: Sales (Barang Keluar)
    $routes->get('sales', 'SalesController::index');
    $routes->get('sales/create', 'SalesController::create');
    $routes->post('sales/store', 'SalesController::store');

    // Manajemen User (Khusus Admin)
    $routes->get('users', 'UserController::index');
    $routes->post('users/store', 'UserController::store');
    $routes->post('users/update/(:num)', 'UserController::update/$1');
    $routes->post('users/reset-password/(:num)', 'UserController::resetPassword/$1');
    $routes->get('users/delete/(:num)', 'UserController::delete/$1');

});

// ==========================================
// 🔵 GROUP 3: ADMIN & OWNER
// Hak Akses: Semua jenis Laporan (Reports)
// ==========================================
$routes->group('reports', ['filter' => 'role:admin,owner'], function($routes) {
    
    // Analytics & Reports
    $routes->get('stock-alert', 'ReportController::stockAlert');
    $routes->get('top-products', 'ReportController::topProducts');
    $routes->get('revenue', 'ReportController::revenueReport');

});

// ==========================================
// 🟡 GROUP 4: UMUM (Wajib Login)
// Hak Akses: Admin, Gudang, Owner (Semua yang punya akun)
// ==========================================
$routes->group('', ['filter' => 'auth'], function($routes) {
    $routes->get('dashboard', 'DashboardController::index');

    // Route untuk Profile Settings
    $routes->get('profile', 'ProfileController::index');
    $routes->post('profile/update', 'ProfileController::update');
    // Route ke Dashboard Utama setelah login
    // $routes->get('dashboard', 'DashboardController::index');

});