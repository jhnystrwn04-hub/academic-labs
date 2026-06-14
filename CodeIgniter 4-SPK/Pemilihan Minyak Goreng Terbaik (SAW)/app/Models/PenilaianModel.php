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
    
    protected $allowedFields    = [
        'minyak_goreng_id', 
        'kriteria_id', 
        'nilai_asli', 
        'nilai_konversi'
    ];

    /**
     * Ambil semua data penilaian untuk 1 alternatif
     */
    public function getPenilaianByMinyakGoreng($id)
    {
        return $this->where('minyak_goreng_id', $id)->findAll();
    }

    /**
     * Membentuk matriks keputusan 2 dimensi: [minyak_goreng_id][kriteria_id] = nilai_konversi
     */
    public function getMatriksKeputusan()
    {
        $data = $this->findAll();
        $matriks = [];
        
        foreach ($data as $row) {
            $matriks[$row['minyak_goreng_id']][$row['kriteria_id']] = (float) $row['nilai_konversi'];
        }
        
        return $matriks;
    }

    /**
     * Hitung jumlah baris penilaian untuk alternatif ini
     */
    public function getJumlahPenilaian($id)
    {
        return $this->where('minyak_goreng_id', $id)->countAllResults();
    }

    /**
     * Cek apakah sebuah alternatif sudah dinilai lengkap di semua kriteria
     */
    public function isMinyakGorengSudahDinilai($id)
    {
        $kriteriaModel = new KriteriaModel();
        $totalKriteria = $kriteriaModel->countAllResults();
        
        $jumlahPenilaian = $this->getJumlahPenilaian($id);
        
        return $jumlahPenilaian >= $totalKriteria;
    }
}