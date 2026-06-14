<?php

namespace App\Models;

use CodeIgniter\Model;

class EcommerceModel extends Model
{
    protected $table            = 'ecommerce';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    
    // Kolom yang boleh diisi (tanpa id, created_at, updated_at)
    protected $allowedFields    = ['kode_ecommerce', 'nama_ecommerce', 'url_website', 'gambar', 'deskripsi'];

    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    /**
     * Mengambil detail E-Commerce beserta data penilaian dan nama kriterianya
     */
    public function getEcommerceWithPenilaian($id)
    {
        return $this->db->table('penilaian')
            ->select('penilaian.*, kriteria.nama_kriteria, kriteria.kode_kriteria, kriteria.bobot, kriteria.jenis')
            ->join('kriteria', 'kriteria.id = penilaian.kriteria_id')
            ->where('penilaian.ecommerce_id', $id)
            ->get()
            ->getResultArray();
    }

    /**
     * Mencari E-Commerce berdasarkan keyword pada nama, kode, atau deskripsi
     */
    public function searchEcommerce($keyword)
    {
        return $this->like('nama_ecommerce', $keyword)
                    ->orLike('kode_ecommerce', $keyword)
                    ->orLike('deskripsi', $keyword)
                    ->findAll();
    }
}