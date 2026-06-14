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

    protected $allowedFields = [
        'kriteria_id', 
        'label', 
        'nilai_min', 
        'nilai_max', 
        'nilai_konversi', 
        'keterangan'
    ];

    /**
     * Mengambil daftar konversi berdasarkan kriteria_id
     */
    public function getByKriteriaId($kriteria_id)
    {
        return $this->where('kriteria_id', $kriteria_id)
                    ->orderBy('nilai_min', 'ASC')
                    ->findAll();
    }

    /**
     * Mendapatkan nilai konversi dari suatu nilai asli
     */
    public function getNilaiKonversi($kriteria_id, $nilai_asli)
    {
        $rules = $this->getByKriteriaId($kriteria_id);

        foreach ($rules as $rule) {
            // Cek range numeric
            if ($rule['nilai_min'] !== null && $rule['nilai_max'] !== null) {
                if (is_numeric($nilai_asli) && $nilai_asli >= $rule['nilai_min'] && $nilai_asli <= $rule['nilai_max']) {
                    return (float) $rule['nilai_konversi'];
                }
            } 
            // Fallback: cek like label (case insensitive)
            else {
                if (strtolower(trim($nilai_asli)) == strtolower(trim($rule['label']))) {
                    return (float) $rule['nilai_konversi'];
                }
            }
        }

        // Fallback akhir
        return 0;
    }
}