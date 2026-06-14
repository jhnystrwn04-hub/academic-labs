<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelLokasi extends Model
{
    protected $table            = 'tbl_lokasi';
    protected $primaryKey       = 'id_lokasi';
    
    // Field yang diizinkan untuk proses insert/update (kecuali id dan timestamps)
    protected $allowedFields    = ['nama_lokasi', 'alamat_lokasi', 'latitude', 'longitude', 'foto_lokasi'];
    
    // Mengaktifkan fitur otomatis insert created_at & updated_at bawaan CI4
    protected $useTimestamps    = true;

    /**
     * Mengambil semua data lokasi diurutkan dari yang terbaru
     */
    public function getAllData()
    {
        return $this->orderBy('id_lokasi', 'DESC')->findAll();
    }

    /**
     * Mengambil satu data lokasi berdasarkan ID
     */
    public function getDataById($id)
    {
        return $this->find($id);
    }

    /**
     * Menyimpan data lokasi baru
     */
    public function insertData($data)
    {
        return $this->insert($data);
    }

    /**
     * Mengubah data lokasi yang sudah ada
     * Asumsi: array $data sudah memuat key 'id_lokasi'
     */
    public function updateData($data)
    {
        return $this->update($data['id_lokasi'], $data);
    }

    /**
     * Menghapus data lokasi berdasarkan ID
     */
    public function deleteData($id)
    {
        return $this->delete($id);
    }

    /**
     * Mencari data lokasi berdasarkan nama atau alamat
     * Menggunakan pagination bawaan CI4
     */
    public function searchData($keyword, $perPage)
    {
        return $this->like('nama_lokasi', $keyword)
                    ->orLike('alamat_lokasi', $keyword)
                    ->paginate($perPage);
    }

    /**
     * Mengembalikan objek pager untuk dirender pada view
     */
    public function getPager()
    {
        return $this->pager;
    }
}