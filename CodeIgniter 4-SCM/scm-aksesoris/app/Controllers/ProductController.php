<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\CategoryModel;
use CodeIgniter\Database\Exceptions\DatabaseException;
use Config\Database;

class ProductController extends BaseController
{
    protected $productModel;
    protected $categoryModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
        $this->categoryModel = new CategoryModel(); 
    }

    public function index()
    {
        $data = [
            'title'    => 'Data Produk',
            'products' => $this->productModel->getProductsWithCategory()
        ];
        return view('product/index', $data);
    }

    public function create()
    {
        $data = [
            'title'      => 'Tambah Produk',
            'categories' => $this->categoryModel->findAll()
        ];
        return view('product/create', $data);
    }

    public function store()
    {
        $this->productModel->save([
            'nama_produk' => $this->request->getPost('nama_produk'),
            'kategori_id' => $this->request->getPost('kategori_id'),
            'harga_beli'  => $this->request->getPost('harga_beli'),
            'harga_jual'  => $this->request->getPost('harga_jual'),
            'min_stok'    => $this->request->getPost('min_stok'),
            'stok'        => 0 
        ]);

        return redirect()->to('/products')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data = [
            'title'      => 'Edit Produk',
            'product'    => $this->productModel->find($id),
            'categories' => $this->categoryModel->findAll()
        ];
        return view('product/edit', $data);
    }

    public function update($id)
    {
        $this->productModel->update($id, [
            'nama_produk' => $this->request->getPost('nama_produk'),
            'kategori_id' => $this->request->getPost('kategori_id'),
            'harga_beli'  => $this->request->getPost('harga_beli'),
            'harga_jual'  => $this->request->getPost('harga_jual'),
            'min_stok'    => $this->request->getPost('min_stok')
        ]);

        return redirect()->to('/products')->with('success', 'Data produk berhasil diubah.');
    }

    public function delete($id)
    {
        try {
            $this->productModel->delete($id);
            return redirect()->to('/products')->with('success', 'Produk berhasil dihapus.');
        } catch (DatabaseException $e) {
            return redirect()->to('/products')->with('error', 'Gagal! Produk ini sudah punya riwayat transaksi.');
        }
    }

    // ==========================================
    // FITUR BARU: UPDATE HARGA MASSAL
    // ==========================================

    public function priceUpdate()
    {
        $data = [
            'title'      => 'Update Harga Massal',
            'categories' => $this->categoryModel->findAll()
        ];
        return view('product/price_update', $data);
    }

    public function updatePriceBulk()
    {
        $kategori_id = $this->request->getPost('kategori_id');
        $persentase  = (float) $this->request->getPost('persentase');
        $tipe_harga  = $this->request->getPost('tipe_harga');

        // Validasi dasar
        if ($persentase == 0 || !in_array($tipe_harga, ['harga_beli', 'harga_jual'])) {
            return redirect()->back()->withInput()->with('error', 'Input tidak valid. Pastikan persentase dan tipe harga diisi dengan benar.');
        }

        $db = Database::connect();
        $db->transStart();

        try {
            $builder = $db->table('products');
            
            // Jika kategori_id diisi, filter berdasarkan kategori. Jika kosong, eksekusi semua produk.
            if (!empty($kategori_id)) {
                $builder->where('kategori_id', $kategori_id);
            }

            // Eksekusi update matematis langsung di level database engine
            // Parameter ketiga 'false' wajib ada agar CI4 tidak memberikan escape/backticks pada query matematika
            $builder->set($tipe_harga, "$tipe_harga + ($tipe_harga * ($persentase / 100))", false);
            $builder->update();

            $db->transComplete();

            if ($db->transStatus() === false) {
                return redirect()->back()->withInput()->with('error', 'Gagal memproses update harga massal. Database di-rollback secara otomatis.');
            }

            $info = ($persentase > 0) ? 'dinaikkan' : 'diturunkan';
            return redirect()->to('/products')->with('success', "Harga massal berhasil $info sebesar " . abs($persentase) . "%.");

        } catch (\Exception $e) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }
}