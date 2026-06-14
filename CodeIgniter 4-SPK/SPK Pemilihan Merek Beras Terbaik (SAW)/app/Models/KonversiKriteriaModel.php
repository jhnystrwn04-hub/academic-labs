<?php

namespace App\Models;

use CodeIgniter\Model;

class KonversiKriteriaModel extends Model
{
    protected $table            = 'konversi_kriteria';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    
    // Semua kolom kecuali id dan timestamps
    protected $allowedFields    = [
        'kriteria_id', 'label', 'nilai_min', 
        'nilai_max', 'nilai_konversi', 'keterangan'
    ];

    protected $useTimestamps    = true;

    /**
     * Ambil data konversi berdasarkan kriteria_id
     */
    public function getByKriteriaId($kriteria_id)
    {
        return $this->where('kriteria_id', $kriteria_id)
                    ->orderBy('nilai_min', 'ASC')
                    ->findAll();
    }

    /**
     * Mencari nilai konversi secara otomatis berdasarkan angka / string
     */
    public function getNilaiKonversi($kriteria_id, $nilai_asli)
    {
        $konversiList = $this->getByKriteriaId($kriteria_id);

        foreach ($konversiList as $konversi) {
            // Cek jika tipe datanya numerik dengan range (nilai_min & nilai_max tidak null)
            if ($konversi['nilai_min'] !== null && $konversi['nilai_max'] !== null) {
                if (is_numeric($nilai_asli)) {
                    if ($nilai_asli >= $konversi['nilai_min'] && $nilai_asli <= $konversi['nilai_max']) {
                        return $konversi['nilai_konversi'];
                    }
                }
            } else {
                // Fallback: Cek kemiripan label (case-insensitive) untuk tipe kategorial
                if (strtolower(trim((string)$nilai_asli)) === strtolower(trim($konversi['label']))) {
                    return $konversi['nilai_konversi'];
                }
            }
        }

        // Fallback akhir jika tidak ada kriteria yang cocok
        return 0;
    }
}