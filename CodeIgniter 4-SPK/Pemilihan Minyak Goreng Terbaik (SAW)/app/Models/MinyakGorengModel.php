<?php

namespace App\Models;

use CodeIgniter\Model;

class MinyakGorengModel extends Model
{
    protected $table            = 'minyak_goreng';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    
    protected $allowedFields    = [
        'kode_minyak', 
        'nama_minyak', 
        'gambar',
        'deskripsi'
    ];

    /**
     * Mendapatkan data 1 alternatif beserta seluruh penilaiannya
     */
    public function getMinyakGorengWithPenilaian($id)
    {
        return $this->db->table('penilaian')
            ->select('penilaian.*, kriteria.nama_kriteria, kriteria.kode_kriteria, kriteria.bobot, kriteria.jenis')
            ->join('kriteria', 'kriteria.id = penilaian.kriteria_id')
            ->where('penilaian.minyak_goreng_id', $id)
            ->get()
            ->getResultArray();
    }

    /**
     * Pencarian alternatif berdasarkan keyword
     */
    public function searchMinyakGoreng($keyword)
    {
        return $this->like('nama_minyak', $keyword)
                    ->orLike('kode_minyak', $keyword)
                    ->orLike('deskripsi', $keyword)
                    ->findAll();
    }
}