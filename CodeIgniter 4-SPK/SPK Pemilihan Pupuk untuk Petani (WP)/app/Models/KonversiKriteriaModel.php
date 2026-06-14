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
    protected $allowedFields    = ['kriteria_id', 'label', 'nilai_min', 'nilai_max', 'nilai_konversi', 'keterangan'];

    /**
     * Mengambil aturan konversi berdasarkan kriteria_id.
     */
    public function getByKriteriaId($kriteriaId)
    {
        return $this->where('kriteria_id', $kriteriaId)
                    ->orderBy('nilai_min', 'ASC')
                    ->findAll();
    }

    /**
     * Mendapatkan crisp value (nilai_konversi) dari input nilai_asli.
     */
    public function getNilaiKonversi($kriteriaId, $nilaiAsli)
    {
        $rules = $this->getByKriteriaId($kriteriaId);

        // Jika nilai_asli adalah angka numerik, cek range (nilai_min <= nilai <= nilai_max)
        if (is_numeric($nilaiAsli)) {
            foreach ($rules as $rule) {
                if ($rule['nilai_min'] !== null && $rule['nilai_max'] !== null) {
                    if ($nilaiAsli >= $rule['nilai_min'] && $nilaiAsli <= $rule['nilai_max']) {
                        return (float) $rule['nilai_konversi'];
                    }
                }
            }
        }

        // Fallback: pencarian berdasarkan label (string/teks)
        foreach ($rules as $rule) {
            if (strtolower(trim($rule['label'])) === strtolower(trim($nilaiAsli))) {
                return (float) $rule['nilai_konversi'];
            }
        }

        // Fallback akhir jika tidak ada yang match
        return 0;
    }
}