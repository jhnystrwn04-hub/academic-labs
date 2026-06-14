<?php

namespace App\Models;

use CodeIgniter\Model;

class HistoryPerhitunganModel extends Model
{
    protected $table            = 'history_perhitungan';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    
    // Nonaktifkan updated_at karena history bersifat immutable (tidak diupdate)
    protected $updatedField     = ''; 
    
    protected $allowedFields    = ['tanggal_hitung', 'jumlah_alternatif', 'jumlah_kriteria', 'keterangan'];
}