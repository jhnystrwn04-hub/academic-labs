<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelLokasi extends Model
{
    protected $table         = 'tbl_lokasi';
    protected $primaryKey    = 'id_lokasi';
    protected $useTimestamps = true; // Otomatis mengisi created_at dan updated_at saat insert/update via Model
    protected $allowedFields = [
        'nama_lokasi', 
        'alamat_lokasi', 
        'latitude', 
        'longitude', 
        'foto_lokasi', 
        'deskripsi' // Ini adalah [KOLOM_TAMBAHAN] yang kita buat di migration
    ];

    public function getAllData()
    {
        return $this->orderBy('id_lokasi', 'DESC')->findAll();
    }

    public function getDataById($id)
    {
        return $this->find($id);
    }

    public function searchData($keyword = '', $perPage = 10)
    {
        if ($keyword) {
            $this->like('nama_lokasi', $keyword)->orLike('alamat_lokasi', $keyword);
        }
        return $this->orderBy('id_lokasi', 'DESC')->paginate($perPage);
    }

    public function countByWilayah($minLat, $maxLat)
    {
        return $this->where('latitude >=', $minLat)
                    ->where('latitude <=', $maxLat)
                    ->countAllResults();
    }
}