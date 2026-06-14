<?php

namespace App\Models;

use CodeIgniter\Model;

class TokoSembakoModel extends Model
{
    protected $table            = 'toko_sembako';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    
    // Semua kolom kecuali id, created_at, updated_at
    protected $allowedFields    = [
        'kode_toko', 
        'nama_toko', 
        'alamat', 
        'kontak', 
        'jam_operasional', 
        'deskripsi',
        'foto'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Join penilaian dan kriteria untuk 1 entitas spesifik
     */
    public function getTokoSembakoWithPenilaian($id)
    {
        return $this->db->table($this->table)
            ->select('toko_sembako.*, penilaian.nilai_asli, penilaian.nilai_konversi, kriteria.kode_kriteria, kriteria.nama_kriteria, kriteria.jenis, kriteria.bobot')
            ->join('penilaian', 'penilaian.toko_id = toko_sembako.id', 'left')
            ->join('kriteria', 'kriteria.id = penilaian.kriteria_id', 'left')
            ->where('toko_sembako.id', $id)
            ->get()
            ->getResultArray();
    }

    /**
     * Pencarian like pada kolom nama dan kolom penting lainnya
     */
    public function searchTokoSembako($keyword)
    {
        return $this->like('nama_toko', $keyword)
                    ->orLike('kode_toko', $keyword)
                    ->orLike('alamat', $keyword)
                    ->findAll();
    }
}
