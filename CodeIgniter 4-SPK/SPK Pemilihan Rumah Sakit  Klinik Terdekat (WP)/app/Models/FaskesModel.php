<?php

namespace App\Models;

use CodeIgniter\Model;

class FaskesModel extends Model
{
    protected $table            = 'faskes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;

    protected $allowedFields = [
        'kode_faskes', 
        'nama_faskes', 
        'alamat', 
        'latitude', 
        'longitude', 
        'telepon', 
        'status_bpjs',
        'gambar'
    ];

    /**
     * Mengambil data faskes beserta nilai untuk setiap kriterianya
     */
    public function getFaskesWithPenilaian($id)
    {
        return $this->db->table($this->table)
            ->select('faskes.*, penilaian.nilai_asli, penilaian.nilai_konversi, kriteria.nama_kriteria, kriteria.kode_kriteria')
            ->join('penilaian', 'penilaian.faskes_id = faskes.id', 'left')
            ->join('kriteria', 'kriteria.id = penilaian.kriteria_id', 'left')
            ->where('faskes.id', $id)
            ->get()
            ->getResultArray();
    }

    /**
     * Pencarian faskes berdasarkan keyword
     */
    public function searchFaskes($keyword)
    {
        return $this->like('nama_faskes', $keyword)
                    ->orLike('kode_faskes', $keyword)
                    ->orLike('alamat', $keyword)
                    ->findAll();
    }
}