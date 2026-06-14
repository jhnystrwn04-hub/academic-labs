<?php

namespace App\Models;

use CodeIgniter\Model;

class HistoryPerhitunganModel extends Model
{
    protected $table            = 'history_perhitungan';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    
    protected $allowedFields    = [
        'tanggal_hitung', 'jumlah_alternatif', 
        'jumlah_kriteria', 'keterangan'
    ];

    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    // Karena tabel ini hanya log (insert-only), updated_at dikosongkan
    protected $updatedField     = ''; 
}