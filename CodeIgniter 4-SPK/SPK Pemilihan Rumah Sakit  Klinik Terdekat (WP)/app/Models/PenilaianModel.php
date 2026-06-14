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

    protected $allowedFields = [
        'faskes_id', 
        'kriteria_id', 
        'nilai_asli', 
        'nilai_konversi'
    ];

    /**
     * Mengambil semua data penilaian milik satu entitas
     */
    public function getPenilaianByFaskes($id)
    {
        return $this->where('faskes_id', $id)->findAll();
    }

    /**
     * Membentuk matriks keputusan untuk kalkulasi WP
     * Output: $array[faskes_id][kriteria_id] = nilai_konversi
     */
    public function getMatriksKeputusan()
    {
        $penilaian = $this->findAll();
        $matriks = [];

        foreach ($penilaian as $p) {
            $matriks[$p['faskes_id']][$p['kriteria_id']] = (float) $p['nilai_konversi'];
        }

        return $matriks;
    }

    /**
     * Menghitung jumlah kriteria yang telah dinilai pada satu entitas
     */
    public function getJumlahPenilaian($id)
    {
        return $this->where('faskes_id', $id)->countAllResults();
    }

    /**
     * Memeriksa apakah suatu entitas sudah dinilai untuk seluruh kriteria
     */
    public function isFaskesSudahDinilai($id)
    {
        $jumlahPenilaian = $this->getJumlahPenilaian($id);
        
        $kriteriaModel = new KriteriaModel();
        $jumlahKriteria = $kriteriaModel->countAllResults();

        return $jumlahPenilaian >= $jumlahKriteria;
    }
}