<?php

namespace App\Models;

use CodeIgniter\Model;

class KonversiKriteriaModel extends Model
{
    protected $table            = 'konversi_kriteria';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    
    protected $allowedFields    = ['kriteria_id', 'label', 'nilai_min', 'nilai_max', 'nilai_konversi', 'keterangan'];

    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    /**
     * Ambil data konversi untuk kriteria spesifik, diurutkan dari range terkecil
     */
    public function getByKriteriaId($kriteria_id)
    {
        return $this->where('kriteria_id', $kriteria_id)
                    ->orderBy('nilai_min', 'ASC')
                    ->findAll();
    }

    /**
     * Fungsi inti pencarian nilai konversi secara dinamis (Angka atau Label)
     */
    public function getNilaiKonversi($kriteria_id, $nilai_asli)
    {
        $konversiList = $this->getByKriteriaId($kriteria_id);

        // Jika tidak ada aturan konversi (Misal: input angka murni tanpa rentang)
        if (empty($konversiList)) {
            return is_numeric($nilai_asli) ? (float) $nilai_asli : 0;
        }

        foreach ($konversiList as $row) {
            // Skenario 1: Cek Range Numerik (jika nilai_min dan nilai_max ada)
            if ($row['nilai_min'] !== null && $row['nilai_max'] !== null && is_numeric($nilai_asli)) {
                if ($nilai_asli >= $row['nilai_min'] && $nilai_asli <= $row['nilai_max']) {
                    return (float) $row['nilai_konversi'];
                }
            }

            // Skenario 2: Fallback Cek Kesamaan Label (Case Insensitive)
            if (strtolower(trim($nilai_asli)) === strtolower(trim($row['label']))) {
                return (float) $row['nilai_konversi'];
            }
        }

        // Fallback akhir jika tidak ada yang cocok
        return 0;
    }
}