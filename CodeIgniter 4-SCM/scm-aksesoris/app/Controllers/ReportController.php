<?php

namespace App\Controllers;

use Config\Database;

class ReportController extends BaseController
{
    protected $db;

    public function __construct()
    {
        // Memanggil instance database untuk mengeksekusi Query Builder
        $this->db = Database::connect();
    }

    /**
     * 1. Stock Alert
     * Menampilkan produk yang stoknya sudah mencapai batas minimum atau di bawahnya.
     */
    public function stockAlert()
    {
        // Query: SELECT * FROM products WHERE stok <= min_stok
        $alerts = $this->db->table('products')
            ->where('stok <= min_stok') // CI4 otomatis membaca ini sebagai raw SQL condition jika tidak ada parameter ketiga
            ->orderBy('stok', 'ASC')
            ->get()
            ->getResultArray();

        $data = [
            'title'   => 'Laporan Peringatan Stok (Stock Alert)',
            'alerts'  => $alerts
        ];

        return view('report/stock_alert', $data);
    }

    /**
     * 2. Top Products
     * Menampilkan produk paling laku berdasarkan total qty yang terjual.
     */
    public function topProducts()
    {
        // Query: Join sales_details & products, SUM(qty), GROUP BY produk_id
        $topProducts = $this->db->table('sales_details')
            ->select('products.nama_produk, SUM(sales_details.qty) as total_terjual, SUM(sales_details.qty * sales_details.harga) as total_nominal')
            ->join('products', 'products.id = sales_details.produk_id', 'left')
            ->join('sales', 'sales.id = sales_details.sales_id', 'inner')
            // Opsional: Pastikan hanya menghitung transaksi penjualan yang 'selesai'
            ->where('sales.status', 'selesai') 
            ->groupBy('sales_details.produk_id')
            ->orderBy('total_terjual', 'DESC')
            ->limit(10) // Membatasi hanya 10 produk teratas
            ->get()
            ->getResultArray();

        $data = [
            'title'       => 'Laporan Produk Terlaris',
            'topProducts' => $topProducts
        ];

        return view('report/top_products', $data);
    }

    /**
     * 3. Revenue Report
     * Menghitung total pendapatan (Sales) dan pengeluaran (Purchases) per bulan & tahun.
     */
    public function revenueReport()
    {
        // Mengambil parameter bulan dan tahun dari request (GET). 
        // Jika kosong, default ke bulan dan tahun saat ini.
        $bulan = $this->request->getGet('bulan') ?? date('m');
        $tahun = $this->request->getGet('tahun') ?? date('Y');

        // A. Hitung Pendapatan (Revenue) dari tabel Sales & Sales_Details
        // SUM(qty * harga)
        $revenueBuilder = $this->db->table('sales')
            ->select('COALESCE(SUM(sales_details.qty * sales_details.harga), 0) as total_pendapatan')
            ->join('sales_details', 'sales_details.sales_id = sales.id', 'left')
            ->where('MONTH(sales.tanggal)', $bulan)
            ->where('YEAR(sales.tanggal)', $tahun)
            ->where('sales.status', 'selesai')
            ->get()
            ->getRowArray();

        // B. Hitung Pengeluaran (Expenditure) dari tabel Purchases & Purchase_Details
        // SUM(qty * harga)
        $expenseBuilder = $this->db->table('purchases')
            ->select('COALESCE(SUM(purchase_details.qty * purchase_details.harga), 0) as total_pengeluaran')
            ->join('purchase_details', 'purchase_details.purchase_id = purchases.id', 'left')
            ->where('MONTH(purchases.tanggal)', $bulan)
            ->where('YEAR(purchases.tanggal)', $tahun)
            ->where('purchases.status', 'diterima') // Hanya menghitung barang yang sudah diterima/dibayar
            ->get()
            ->getRowArray();

        $totalPendapatan  = $revenueBuilder['total_pendapatan'] ?? 0;
        $totalPengeluaran = $expenseBuilder['total_pengeluaran'] ?? 0;
        $labaKotor        = $totalPendapatan - $totalPengeluaran;

        $data = [
            'title'            => "Laporan Keuangan ($bulan/$tahun)",
            'bulan'            => $bulan,
            'tahun'            => $tahun,
            'totalPendapatan'  => $totalPendapatan,
            'totalPengeluaran' => $totalPengeluaran,
            'labaKotor'        => $labaKotor
        ];

        return view('report/revenue', $data);
    }
}