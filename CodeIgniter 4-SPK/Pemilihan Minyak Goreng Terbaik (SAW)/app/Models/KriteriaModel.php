<?php

namespace App\Models;

use CodeIgniter\Model;

class KriteriaModel extends Model
{
    protected $table            = 'kriteria';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    
    protected $allowedFields    = [
        'kode_kriteria', 
        'nama_kriteria', 
        'bobot', 
        'jenis', 
        'satuan', 
        'keterangan', 
        'urutan'
    ];

    /**
     * Mendapatkan total seluruh bobot (harus 1.0000 untuk SAW yang ideal)
     */
    public function getTotalBobot()
    {
        $query = $this->selectSum('bobot')->get()->getRowArray();
        return (float) $query['bobot'];
    }

    /**
     * Mendapatkan daftar kriteria beserta array aturan konversinya
     */
    public function getKriteriaWithKonversi()
    {
        $kriteria = $this->orderBy('urutan', 'ASC')->findAll();
        $konversiModel = new KonversiKriteriaModel();
        
        foreach ($kriteria as &$k) {
            $k['konversi'] = $konversiModel->getByKriteriaId($k['id']);
        }
        
        return $kriteria;
    }
}