<?php

namespace App\Models;

use CodeIgniter\Model;

class PenilaianModel extends Model
{
    protected $table            = 'penilaian';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    
    protected $allowedFields    = [
        'beras_id', 'kriteria_id', 'nilai_asli', 'nilai_konversi'
    ];

    protected $useTimestamps    = true;

    /**
     * Ambil penilaian spesifik satu alternatif
     */
    public function getPenilaianByBeras($id)
    {
        return $this->where('beras_id', $id)->findAll();
    }

    /**
     * Generate matriks keputusan dalam format array multidimensi
     * Format: [beras_id][kriteria_id] = nilai_konversi
     */
    public function getMatriksKeputusan()
    {
        $semuaPenilaian = $this->findAll();
        $matriks = [];

        foreach ($semuaPenilaian as $p) {
            $matriks[$p['beras_id']][$p['kriteria_id']] = (float) $p['nilai_konversi'];
        }

        return $matriks;
    }

    /**
     * Menghitung total baris penilaian untuk suatu beras
     */
    public function getJumlahPenilaian($id)
    {
        return $this->where('beras_id', $id)->countAllResults();
    }

    /**
     * Mengecek apakah semua kriteria sudah diisi untuk alternatif ini
     */
    public function isBerasSudahDinilai($id)
    {
        $kriteriaModel = new KriteriaModel();
        $totalKriteria = $kriteriaModel->countAllResults();
        $penilaianBeras = $this->getJumlahPenilaian($id);

        // Jika jumlah penilaian >= total kriteria, berarti sudah selesai dinilai
        return $penilaianBeras >= $totalKriteria;
    }
}