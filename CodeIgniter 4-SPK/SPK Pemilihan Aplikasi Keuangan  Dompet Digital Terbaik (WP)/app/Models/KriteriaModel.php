<?php

namespace App\Models;

use CodeIgniter\Model;

class KriteriaModel extends Model
{
    protected $table            = 'kriteria';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    
    protected $allowedFields    = ['kode_kriteria', 'nama_kriteria', 'bobot', 'jenis', 'satuan', 'keterangan', 'urutan'];

    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    /**
     * Menghitung total seluruh bobot kriteria untuk keperluan normalisasi
     */
    public function getTotalBobot(): float
    {
        $result = $this->selectSum('bobot')->first();
        return (float) ($result['bobot'] ?? 0);
    }

    /**
     * Mengambil semua kriteria beserta array aturan konversinya
     */
    public function getKriteriaWithKonversi()
    {
        $kriteriaList = $this->orderBy('urutan', 'ASC')->findAll();
        $konversiModel = new \App\Models\KonversiKriteriaModel();

        foreach ($kriteriaList as $key => $kriteria) {
            $kriteriaList[$key]['konversi'] = $konversiModel->getByKriteriaId($kriteria['id']);
        }

        return $kriteriaList;
    }
}