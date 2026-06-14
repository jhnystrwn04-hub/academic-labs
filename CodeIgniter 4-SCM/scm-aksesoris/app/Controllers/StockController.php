<?php

namespace App\Controllers;

use App\Models\StockMovementModel;
use App\Models\ProductModel;
use Config\Database;

class StockController extends BaseController
{
    protected $stockMovementModel;
    protected $productModel;
    protected $db;

    public function __construct()
    {
        $this->stockMovementModel = new StockMovementModel();
        $this->productModel       = new ProductModel();
        
        // Memanggil instance database untuk kebutuhan transaction
        $this->db = Database::connect();
    }

    /**
     * Menampilkan seluruh log pergerakan stok
     */
    public function index()
    {
        // Mengambil data pergerakan stok beserta nama produk
        $movements = $this->stockMovementModel
            ->select('stock_movements.*, products.nama_produk')
            ->join('products', 'products.id = stock_movements.produk_id', 'left')
            ->orderBy('stock_movements.created_at', 'DESC')
            ->findAll();

        $data = [
            'title'     => 'Log Pergerakan Stok',
            'movements' => $movements
        ];
        
        return view('stock/index', $data);
    }

    /**
     * Menampilkan form untuk Stock Opname / Adjustment
     */
    public function createAdjustment()
    {
        $data = [
            'title'    => 'Penyesuaian Stok (Stock Opname)',
            'products' => $this->productModel->findAll()
        ];
        
        return view('stock/adjustment', $data);
    }

    /**
     * Memproses data Stock Opname / Adjustment
     */
    public function storeAdjustment()
    {
        // Menangkap input
        $produk_id  = $this->request->getPost('produk_id');
        $qty        = (int) $this->request->getPost('qty'); // Bisa bernilai minus (misal: -2) atau plus (misal: 5)
        $keterangan = $this->request->getPost('keterangan');
        $tanggal    = date('Y-m-d');
        $created_at = date('Y-m-d H:i:s');

        // Validasi input dasar
        if (empty($produk_id) || $qty === 0) {
            return redirect()->back()->withInput()->with('error', 'Produk harus dipilih dan Qty penyesuaian tidak boleh 0.');
        }

        // Memulai transaksi database
        $this->db->transStart();

        try {
            $produk = $this->productModel->find($produk_id);

            if (!$produk) {
                $this->db->transRollback();
                return redirect()->back()->withInput()->with('error', 'Data produk tidak ditemukan.');
            }

            // Hitung stok akhir setelah disesuaikan
            $stok_akhir = $produk['stok'] + $qty;

            // Mencegah stok menjadi minus di bawah 0 akibat adjustment
            if ($stok_akhir < 0) {
                $this->db->transRollback();
                return redirect()->back()->withInput()->with('error', 'Gagal! Penyesuaian ini akan membuat stok minus (Stok saat ini: ' . $produk['stok'] . ').');
            }

            // 1. Catat ke tabel stock_movements dengan tipe 'ADJUSTMENT'
            $this->stockMovementModel->save([
                'produk_id'  => $produk_id,
                'tipe'       => 'ADJUSTMENT',
                'qty'        => $qty,
                'keterangan' => $keterangan ?: 'Stock Opname / Penyesuaian Manual',
                'tanggal'    => $tanggal,
                'created_at' => $created_at
            ]);

            // 2. Update stok di tabel products
            $this->productModel->update($produk_id, [
                'stok' => $stok_akhir
            ]);

            // Selesaikan transaksi
            $this->db->transComplete();

            if ($this->db->transStatus() === false) {
                return redirect()->back()->withInput()->with('error', 'Gagal memproses penyesuaian stok. Database di-rollback otomatis.');
            }

            return redirect()->to('/stocks')->with('success', 'Penyesuaian stok (Stock Opname) berhasil dicatat.');

        } catch (\Exception $e) {
            $this->db->transRollback();
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }
}