<?php

namespace App\Models;

use CodeIgniter\Model;

class PupukModel extends Model
{
    protected $table            = 'pupuk';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = ['kode_pupuk', 'nama_pupuk', 'jenis_pupuk', 'deskripsi', 'gambar'];

    /**
     * Mengambil detail satu pupuk beserta seluruh riwayat penilaiannya
     * di-join dengan tabel kriteria untuk menampilkan nama kriteria.
     */
    public function getPupukWithPenilaian($id)
    {
        $pupuk = $this->find($id);
        if (!$pupuk) return null;

        $db = \Config\Database::connect();
        $builder = $db->table('penilaian p');
        $builder->select('p.*, k.nama_kriteria, k.kode_kriteria, k.jenis');
        $builder->join('kriteria k', 'k.id = p.kriteria_id');
        $builder->where('p.pupuk_id', $id);
        
        $pupuk['penilaian'] = $builder->get()->getResultArray();
        return $pupuk;
    }

    /**
     * Melakukan pencarian data pupuk berdasarkan keyword.
     */
    public function searchPupuk($keyword)
    {
        return $this->groupStart()
                    ->like('nama_pupuk', $keyword)
                    ->orLike('kode_pupuk', $keyword)
                    ->orLike('jenis_pupuk', $keyword)
                    ->groupEnd()
                    ->findAll();
    }
}