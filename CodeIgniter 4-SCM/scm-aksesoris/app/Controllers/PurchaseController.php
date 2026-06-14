<?php

namespace App\Controllers;

use App\Models\PurchaseModel;
use App\Models\PurchaseDetailModel;
use App\Models\StockMovementModel;
use App\Models\ProductModel;
use App\Models\SupplierModel;
use Config\Database;

class PurchaseController extends BaseController
{
    protected $purchaseModel;
    protected $purchaseDetailModel;
    protected $stockMovementModel;
    protected $productModel;
    protected $supplierModel;
    protected $db;

    public function __construct()
    {
        $this->purchaseModel       = new PurchaseModel();
        $this->purchaseDetailModel = new PurchaseDetailModel();
        $this->stockMovementModel  = new StockMovementModel();
        $this->productModel        = new ProductModel();
        $this->supplierModel       = new SupplierModel();
        
        // Memanggil instance database untuk kebutuhan transaction
        $this->db = Database::connect();
    }

    public function index()
    {
        // Mengambil data PO dan relasi nama supplier
        $purchases = $this->purchaseModel
            ->select('purchases.*, suppliers.nama as nama_supplier')
            ->join('suppliers', 'suppliers.id = purchases.supplier_id', 'left')
            ->orderBy('purchases.id', 'DESC')
            ->findAll();

        $data = [
            'title'     => 'Data Pembelian (PO)',
            'purchases' => $purchases
        ];
        return view('purchase/index', $data);
    }

    public function create()
    {
        $data = [
            'title'     => 'Buat PO Baru',
            'suppliers' => $this->supplierModel->findAll(),
            'products'  => $this->productModel->findAll()
        ];
        return view('purchase/create', $data);
    }

    public function store()
    {
        // Memulai transaksi database
        $this->db->transStart();

        try {
            // 1. Simpan ke tabel purchases (Header) dengan status default 'pending'
            $this->purchaseModel->save([
                'supplier_id' => $this->request->getPost('supplier_id'),
                'tanggal'     => $this->request->getPost('tanggal'),
                'status'      => 'pending' 
            ]);

            // Ambil ID PO yang baru saja terbuat
            $purchase_id = $this->purchaseModel->getInsertID();

            // 2. Siapkan data untuk tabel purchase_details
            // Asumsi input dari view berupa array: produk_id[], qty[], harga[]
            $produk_ids = $this->request->getPost('produk_id');
            $qtys       = $this->request->getPost('qty');
            $hargas     = $this->request->getPost('harga');

            $details = [];
            for ($i = 0; $i < count($produk_ids); $i++) {
                $details[] = [
                    'purchase_id' => $purchase_id,
                    'produk_id'   => $produk_ids[$i],
                    'qty'         => $qtys[$i],
                    'harga'       => $hargas[$i]
                ];
            }

            // Insert data secara batch
            if (!empty($details)) {
                $this->purchaseDetailModel->insertBatch($details);
            }

            // Menyelesaikan transaksi
            $this->db->transComplete();

            if ($this->db->transStatus() === false) {
                // Jika ada query yang gagal, kembalikan error
                return redirect()->back()->withInput()->with('error', 'Gagal membuat PO. Terjadi kesalahan pada database.');
            }

            return redirect()->to('/purchases')->with('success', 'PO Berhasil dibuat dengan status Pending.');

        } catch (\Exception $e) {
            // Jika terjadi error dari eksekusi kode, rollback dan tampilkan pesan
            $this->db->transRollback();
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    /**
     * Method untuk memproses penerimaan barang
     * Memicu update status, log stock_movements, dan update stok produk
     */
    public function terimaBarang($purchase_id)
    {
        $purchase = $this->purchaseModel->find($purchase_id);

        // Validasi apakah PO ada dan masih pending
        if (!$purchase || $purchase['status'] === 'diterima') {
            return redirect()->to('/purchases')->with('error', 'Data PO tidak valid atau barang sudah diterima sebelumnya.');
        }

        // Memulai transaksi database
        $this->db->transStart();

        try {
            // 1. Ubah status PO menjadi 'diterima'
            $this->purchaseModel->update($purchase_id, ['status' => 'diterima']);

            // 2. Ambil semua detail barang yang ada di PO ini
            $details = $this->purchaseDetailModel->where('purchase_id', $purchase_id)->findAll();

            $tanggal_sekarang = date('Y-m-d');
            $waktu_sekarang   = date('Y-m-d H:i:s');

            foreach ($details as $item) {
                // 3. Insert ke stock_movements (Log Pergerakan Barang)
                $this->stockMovementModel->save([
                    'produk_id'  => $item['produk_id'],
                    'tipe'       => 'IN',
                    'qty'        => $item['qty'],
                    'keterangan' => 'Penerimaan barang dari PO #' . $purchase_id,
                    'tanggal'    => $tanggal_sekarang,
                    'created_at' => $waktu_sekarang
                ]);

                // 4. Update stok di tabel products
                $product = $this->productModel->find($item['produk_id']);
                if ($product) {
                    $stokBaru = $product['stok'] + $item['qty'];
                    $this->productModel->update($product['id'], [
                        'stok' => $stokBaru
                    ]);
                }
            }

            // Menyelesaikan transaksi
            $this->db->transComplete();

            if ($this->db->transStatus() === false) {
                return redirect()->to('/purchases')->with('error', 'Gagal memproses penerimaan barang. Database di-rollback.');
            }

            return redirect()->to('/purchases')->with('success', 'Barang berhasil diterima. Log pergerakan tercatat dan stok produk telah bertambah.');

        } catch (\Exception $e) {
            // Menangkap semua bentuk error dan membatalkan transaksi
            $this->db->transRollback();
            return redirect()->to('/purchases')->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }
}