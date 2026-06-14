<?php

namespace App\Models;

use CodeIgniter\Model;

class PenilaianModel extends Model
{
    protected $table            = 'penilaian';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    
    protected $allowedFields    = ['ecommerce_id', 'kriteria_id', 'nilai_asli', 'nilai_konversi'];

    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    /**
     * Ambil semua baris penilaian milik satu E-commerce
     */
    public function getPenilaianByEcommerce($id)
    {
        return $this->where('ecommerce_id', $id)->findAll();
    }

    /**
     * Format output menjadi: matriks[ecommerce_id][kriteria_id] = nilai_konversi
     * Sangat berguna untuk di-looping di algoritma WP
     */
    public function getMatriksKeputusan()
    {
        $data = $this->findAll();
        $matriks = [];

        foreach ($data as $row) {
            $matriks[$row['ecommerce_id']][$row['kriteria_id']] = (float) $row['nilai_konversi'];
        }

        return $matriks;
    }

    /**
     * Menghitung berapa kriteria yang sudah dinilai pada E-commerce ini
     */
    public function getJumlahPenilaian($id)
    {
        return $this->where('ecommerce_id', $id)->countAllResults();
    }

    /**
     * Mengecek apakah E-commerce sudah diisi nilainya secara lengkap (>= jumlah total kriteria di DB)
     */
    public function isEcommerceSudahDinilai($id)
    {
        $kriteriaModel = new \App\Models\KriteriaModel();
        $totalKriteria = $kriteriaModel->countAllResults();
        
        $jumlahDinilai = $this->getJumlahPenilaian($id);

        return $jumlahDinilai >= $totalKriteria;
    }
}