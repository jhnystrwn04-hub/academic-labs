<?php

namespace App\Models;

use CodeIgniter\Model;

class PenilaianModel extends Model
{
    protected $table            = 'penilaian';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = ['pupuk_id', 'kriteria_id', 'nilai_asli', 'nilai_konversi'];

    /**
     * Mengambil semua nilai konversi milik satu entitas pupuk spesifik.
     */
    public function getPenilaianByPupuk($pupukId)
    {
        return $this->where('pupuk_id', $pupukId)->findAll();
    }

    /**
     * Format output: [pupuk_id][kriteria_id] = nilai_konversi
     * Sangat mempermudah komputasi Vektor S dan V di Controller.
     */
    public function getMatriksKeputusan()
    {
        $allData = $this->findAll();
        $matriks = [];
        
        foreach ($allData as $row) {
            $matriks[$row['pupuk_id']][$row['kriteria_id']] = (float) $row['nilai_konversi'];
        }
        
        return $matriks;
    }

    /**
     * Menghitung jumlah kriteria yang sudah dinilai pada satu entitas pupuk.
     */
    public function getJumlahPenilaian($pupukId)
    {
        return $this->where('pupuk_id', $pupukId)->countAllResults();
    }

    /**
     * Validasi apakah pupuk sudah melengkapi seluruh penilaian kriteria.
     */
    public function isPupukSudahDinilai($pupukId)
    {
        $jumlahDinilai = $this->getJumlahPenilaian($pupukId);
        
        $kriteriaModel = new KriteriaModel();
        $jumlahKriteria = $kriteriaModel->countAllResults();
        
        return $jumlahDinilai >= $jumlahKriteria;
    }
}