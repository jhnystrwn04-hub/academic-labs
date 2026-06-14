<?php

namespace App\Models;

use CodeIgniter\Model;

class StockMovementModel extends Model
{
    protected $table            = 'stock_movements';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = false; 
    
    // created_at dimasukkan ke allowedFields agar bisa diisi manual jika dibutuhkan
    protected $allowedFields    = ['produk_id', 'tipe', 'qty', 'keterangan', 'tanggal', 'created_at'];
}