<?php

namespace App\Models;

use CodeIgniter\Model;

class HistoryPerhitunganModel extends Model
{
    protected $table            = 'history_perhitungan';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    
    protected $allowedFields    = ['tanggal_hitung', 'jumlah_alternatif', 'jumlah_kriteria', 'keterangan'];

    // Hanya menggunakan created_at
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = ''; 
}