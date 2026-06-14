<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\SalesModel;
use App\Models\PurchaseModel;
use App\Models\StockMovementModel;
use Config\Database;

class DashboardController extends BaseController
{
    public function index()
    {
        $productModel = new ProductModel();
        $salesModel   = new SalesModel();
        $purchaseModel = new PurchaseModel();
        $stockModel    = new StockMovementModel();
        $db = Database::connect();

        // 1. Hitung Total Produk
        $totalProduk = $productModel->countAll();

        // 2. Hitung Produk dengan Stok Rendah (Stok <= Min Stok)
        $stokRendah = $productModel->where('stok <= min_stok')->countAllResults();

        // 3. Hitung Total Nominal Penjualan Hari Ini (FIXED)
        $penjualanHariIni = $db->table('sales')
            ->select('SUM(sales_details.qty * sales_details.harga) as total', false)
            ->join('sales_details', 'sales_details.sales_id = sales.id')
            ->where('sales.tanggal', date('Y-m-d'))
            ->where('sales.status', 'selesai')
            ->get()->getRowArray();

        // 4. Hitung Jumlah Transaksi Pembelian (PO) Hari Ini
        $pembelianHariIni = $purchaseModel->where('tanggal', date('Y-m-d'))->countAllResults();

        // 5. Ambil 5 Aktivitas Terakhir dari Log Pergerakan Stok
        $aktivitasTerakhir = $stockModel
            ->select('stock_movements.*, products.nama_produk')
            ->join('products', 'products.id = stock_movements.produk_id')
            ->orderBy('stock_movements.created_at', 'DESC')
            ->limit(5)
            ->findAll();

        $data = [
            'title'             => 'Dashboard SCM',
            'totalProduk'       => $totalProduk,
            'stokRendah'        => $stokRendah,
            'nominalSales'      => $penjualanHariIni['total'] ?? 0,
            'countPurchases'    => $pembelianHariIni,
            'recentActivities'  => $aktivitasTerakhir
        ];

        return view('dashboard', $data);
    }
}