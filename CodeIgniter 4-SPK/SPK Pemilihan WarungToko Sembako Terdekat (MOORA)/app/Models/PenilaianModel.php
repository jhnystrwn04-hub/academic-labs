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
    
    // Unique key toko_id & kriteria_id ditangani di tingkat database
    protected $allowedFields    = [
        'toko_id', 
        'kriteria_id', 
        'nilai_asli', 
        'nilai_konversi'
    ];

    protected $useTimestamps = true;

    /**
     * Ambil semua penilaian berdasarkan id toko
     */
    public function getPenilaianByTokoSembako($id)
    {
        return $this->where('toko_id', $id)->findAll();
    }

    /**
     * Mendapatkan matriks keputusan format array dua dimensi
     * [toko_id][kriteria_id] = nilai_konversi
     */
    public function getMatriksKeputusan()
    {
        $penilaianAll = $this->findAll();
        $matriks = [];

        foreach ($penilaianAll as $p) {
            $matriks[$p['toko_id']][$p['kriteria_id']] = (float) $p['nilai_konversi'];
        }

        return $matriks;
    }

    /**
     * Hitung total baris penilaian untuk entitas spesifik
     */
    public function getJumlahPenilaian($id)
    {
        return $this->where('toko_id', $id)->countAllResults();
    }

    /**
     * Cek apakah entitas sudah memiliki nilai di seluruh kriteria
     */
    public function isTokoSembakoSudahDinilai($id)
    {
        $jumlahPenilaian = $this->getJumlahPenilaian($id);
        
        $db = \Config\Database::connect();
        $jumlahKriteria = $db->table('kriteria')->countAllResults();

        return ($jumlahKriteria > 0 && $jumlahPenilaian >= $jumlahKriteria);
    }
}
