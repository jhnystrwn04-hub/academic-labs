<?php

namespace App\Models;

use CodeIgniter\Model;

class KonversiKriteriaModel extends Model
{
    protected $table            = 'konversi_kriteria';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    
    protected $allowedFields    = [
        'kriteria_id', 
        'label', 
        'nilai_min', 
        'nilai_max', 
        'nilai_konversi', 
        'keterangan'
    ];

    /**
     * Ambil konversi berdasarkan ID Kriteria, urut dari yang terkecil
     */
    public function getByKriteriaId($kriteria_id)
    {
        return $this->where('kriteria_id', $kriteria_id)
                    ->orderBy('nilai_min', 'ASC')
                    ->findAll();
    }

    /**
     * Mendapatkan nilai konversi desimal berdasarkan nilai asli (fuzzifikasi)
     */
    public function getNilaiKonversi($kriteria_id, $nilai_asli)
    {
        $aturan = $this->getByKriteriaId($kriteria_id);
        
        foreach ($aturan as $row) {
            // Cek range numeric jika nilai_min dan nilai_max tidak null
            if ($row['nilai_min'] !== null && $row['nilai_max'] !== null) {
                if (is_numeric($nilai_asli)) {
                    if ($nilai_asli >= $row['nilai_min'] && $nilai_asli <= $row['nilai_max']) {
                        return (float) $row['nilai_konversi'];
                    }
                }
            } 
            // Fallback cek string matching pada label
            else {
                if (strtolower(trim($nilai_asli)) === strtolower(trim($row['label']))) {
                    return (float) $row['nilai_konversi'];
                }
            }
        }
        
        // Jika kriteria bersifat "Nilai Numerik Langsung" (tidak punya range/label spesifik)
        if (is_numeric($nilai_asli)) {
            return (float) $nilai_asli;
        }

        // Fallback akhir
        return 0;
    }
}