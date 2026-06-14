<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table            = 'products';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    
    protected $allowedFields    = ['nama_produk', 'kategori_id', 'harga_beli', 'harga_jual', 'stok', 'min_stok'];

    /**
     * Mengambil data produk beserta nama kategorinya
     */
    public function getProductsWithCategory()
    {
        return $this->select('products.*, categories.nama_kategori')
                    ->join('categories', 'categories.id = products.kategori_id', 'left')
                    ->findAll();
    }
}