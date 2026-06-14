<?php

namespace App\Controllers;

use App\Models\SalesModel;
use App\Models\SalesDetailModel;
use App\Models\StockMovementModel;
use App\Models\ProductModel;
use App\Models\CustomerModel;
use Config\Database;

class SalesController extends BaseController
{
    protected $salesModel;
    protected $salesDetailModel;
    protected $stockMovementModel;
    protected $productModel;
    protected $customerModel;
    protected $db;

    public function __construct()
    {
        $this->salesModel         = new SalesModel();
        $this->salesDetailModel   = new SalesDetailModel();
        $this->stockMovementModel = new StockMovementModel();
        $this->productModel       = new ProductModel();
        $this->customerModel      = new CustomerModel();
        
        // Memanggil instance database untuk kebutuhan transaction
        $this->db = Database::connect();
    }

    public function index()
    {
        // Mengambil data Penjualan dan relasi nama customer
        $sales = $this->salesModel
            ->select('sales.*, customers.nama as nama_customer')
            ->join('customers', 'customers.id = sales.customer_id', 'left')
            ->orderBy('sales.id', 'DESC')
            ->findAll();

        $data = [
            'title' => 'Data Penjualan (Sales)',
            'sales' => $sales
        ];
        return view('sales/index', $data);
    }

    public function create()
    {
        $data = [
            'title'     => 'Buat Transaksi Penjualan',
            'customers' => $this->customerModel->findAll(),
            // Mengambil semua produk. (Di view nanti, sebaiknya produk dengan stok 0 didisable/disembunyikan)
            'products'  => $this->productModel->findAll() 
        ];
        return view('sales/create', $data);
    }

    public function store()
    {
        // Menangkap data array dari form (misal menggunakan multiple row input)
        $produk_ids  = $this->request->getPost('produk_id');
        $qtys        = $this->request->getPost('qty');
        $hargas      = $this->request->getPost('harga');
        $tanggal     = $this->request->getPost('tanggal');
        $customer_id = $this->request->getPost('customer_id');

        // Validasi jika keranjang kosong
        if (empty($produk_ids) || count($produk_ids) === 0) {
            return redirect()->back()->withInput()->with('error', 'Tidak ada produk yang dipilih.');
        }

        // Memulai transaksi database
        $this->db->transStart();

        try {
            // ==========================================
            // FASE 1: VALIDASI STOK KETAT
            // ==========================================
            for ($i = 0; $i < count($produk_ids); $i++) {
                $produk = $this->productModel->find($produk_ids[$i]);

                if (!$produk) {
                    $this->db->transRollback(); // Batalkan transaksi
                    return redirect()->back()->withInput()->with('error', 'Ada data produk yang tidak ditemukan di sistem.');
                }

                // CEK STOK: Jika stok saat ini di database lebih kecil dari qty yang mau dibeli
                if ($produk['stok'] < $qtys[$i]) {
                    $this->db->transRollback(); // Batalkan transaksi secara paksa
                    return redirect()->back()->withInput()->with('error', 'Transaksi Dibatalkan! Stok tidak cukup untuk produk: ' . $produk['nama_produk'] . ' (Stok saat ini: ' . $produk['stok'] . ', Permintaan: ' . $qtys[$i] . ')');
                }
            }

            // ==========================================
            // FASE 2: EKSEKUSI DATA (Jika validasi lolos)
            // ==========================================

            // 1. Simpan Header Penjualan
            $this->salesModel->save([
                'customer_id' => $customer_id,
                'tanggal'     => $tanggal,
                'status'      => 'selesai' // Transaksi penjualan langsung dianggap selesai
            ]);

            $sales_id = $this->salesModel->getInsertID();
            $waktu_sekarang = date('Y-m-d H:i:s');
            $details = [];

            // 2. Looping untuk Insert Details, Stock Movements, dan Potong Stok
            for ($i = 0; $i < count($produk_ids); $i++) {
                $pid = $produk_ids[$i];
                $qty = $qtys[$i];
                $hrg = $hargas[$i];

                // Siapkan data detail untuk di-insert batch
                $details[] = [
                    'sales_id'  => $sales_id,
                    'produk_id' => $pid,
                    'qty'       => $qty,
                    'harga'     => $hrg
                ];

                // Insert ke stock_movements (Tipe: OUT)
                $this->stockMovementModel->save([
                    'produk_id'  => $pid,
                    'tipe'       => 'OUT',
                    'qty'        => $qty,
                    'keterangan' => 'Penjualan ke Customer ID ' . $customer_id . ' (Sales ID: #' . $sales_id . ')',
                    'tanggal'    => $tanggal,
                    'created_at' => $waktu_sekarang
                ]);

                // Update pengurangan stok di tabel produk
                $produk = $this->productModel->find($pid); // Ambil ulang data ter-update
                $this->productModel->update($pid, [
                    'stok' => $produk['stok'] - $qty
                ]);
            }

            // 3. Insert Batch ke sales_details
            if (!empty($details)) {
                $this->salesDetailModel->insertBatch($details);
            }

            // Selesaikan transaksi
            $this->db->transComplete();

            if ($this->db->transStatus() === false) {
                // Jika ada gagal sistem DB, rollback
                return redirect()->back()->withInput()->with('error', 'Gagal memproses transaksi penjualan. Database di-rollback secara otomatis.');
            }

            return redirect()->to('/sales')->with('success', 'Transaksi penjualan berhasil disimpan, stok barang telah dikurangi.');

        } catch (\Exception $e) {
            // Tangkap fatal error
            $this->db->transRollback();
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }
}