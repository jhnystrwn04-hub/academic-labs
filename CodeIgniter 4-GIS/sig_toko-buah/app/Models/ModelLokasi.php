<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelLokasi extends Model
{
    protected $table            = 'tbl_lokasi';
    protected $primaryKey       = 'id_lokasi';
    protected $useAutoIncrement = true;
    protected $allowedFields    = [
        'nama_lokasi', 
        'alamat_lokasi', 
        'latitude', 
        'longitude', 
        'foto_lokasi', 
        'jam_buka', 
        'no_telepon'
    ];
    
    // Aktifkan auto timestamps dari CI4 jika field created_at & updated_at sudah ada di tabel
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getAllData()
    {
        return $this->orderBy('id_lokasi', 'DESC')->get()->getResultArray();
    }

    public function getDataById($id)
    {
        return $this->where('id_lokasi', $id)->get()->getRowArray();
    }

    public function searchData($q = '', $n = 10)
    {
        if ($q) {
            $this->like('nama_lokasi', $q)
                 ->orLike('alamat_lokasi', $q);
        }
        return $this->paginate($n);
    }

    public function countByWilayah($minLat, $maxLat)
    {
        return $this->where("latitude BETWEEN $minLat AND $maxLat")->countAllResults();
    }
}