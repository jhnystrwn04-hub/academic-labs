<?php

namespace App\Models;

use CodeIgniter\Model;

class KriteriaModel extends Model
{
    protected $table            = 'kriteria';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    
    // Semua kolom kecuali id dan timestamps
    protected $allowedFields    = [
        'kode_kriteria', 
        'nama_kriteria', 
        'bobot', 
        'jenis', 
        'satuan', 
        'keterangan', 
        'urutan'
    ];

    protected $useTimestamps = true;

    /**
     * Menghitung total bobot semua kriteria
     */
    public function getTotalBobot()
    {
        $result = $this->selectSum('bobot')->first();
        return (float) ($result['bobot'] ?? 0);
    }

    /**
     * Mengambil semua kriteria beserta array konversinya
     */
    public function getKriteriaWithKonversi()
    {
        $kriteriaList = $this->orderBy('urutan', 'ASC')->findAll();
        $konversiModel = new \App\Models\KonversiKriteriaModel();

        foreach ($kriteriaList as &$kriteria) {
            $kriteria['konversi'] = $konversiModel->getByKriteriaId($kriteria['id']);
        }

        return $kriteriaList;
    }
}
