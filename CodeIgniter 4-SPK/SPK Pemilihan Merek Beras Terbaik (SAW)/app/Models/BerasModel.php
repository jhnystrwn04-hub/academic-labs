<?php

namespace App\Models;

use CodeIgniter\Model;

class BerasModel extends Model
{
    protected $table            = 'beras';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    
    // Semua kolom kecuali id, created_at, updated_at
    protected $allowedFields    = [
        'kode_beras', 'nama_beras', 'jenis_beras', 
        'produsen', 'kemasan', 'harga_per_kg', 
        'gambar', 'deskripsi'
    ];

    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    /**
     * Join penilaian + kriteria untuk 1 entitas spesifik
     */
    public function getBerasWithPenilaian($id)
    {
        return $this->db->table($this->table)
            ->select('beras.*, penilaian.nilai_asli, penilaian.nilai_konversi, kriteria.nama_kriteria, kriteria.kode_kriteria, kriteria.jenis, kriteria.bobot')
            ->join('penilaian', 'penilaian.beras_id = beras.id', 'left')
            ->join('kriteria', 'kriteria.id = penilaian.kriteria_id', 'left')
            ->where('beras.id', $id)
            ->get()
            ->getResultArray();
    }

    /**
     * Search pada kolom nama dan kolom penting lainnya
     */
    public function searchBeras($keyword)
    {
        return $this->like('nama_beras', $keyword)
                    ->orLike('kode_beras', $keyword)
                    ->orLike('jenis_beras', $keyword)
                    ->orLike('produsen', $keyword)
                    ->findAll();
    }
}