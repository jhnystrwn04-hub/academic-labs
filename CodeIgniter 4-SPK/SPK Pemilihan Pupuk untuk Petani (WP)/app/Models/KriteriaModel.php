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
    protected $allowedFields    = ['kode_kriteria', 'nama_kriteria', 'bobot', 'jenis', 'satuan', 'keterangan', 'urutan'];

    /**
     * Menghitung total bobot semua kriteria. 
     * Validasi krusial untuk memastikan total = 1.0000.
     */
    public function getTotalBobot()
    {
        $result = $this->selectSum('bobot')->get()->getRow();
        return (float) ($result->bobot ?? 0);
    }

    /**
     * Mengambil semua kriteria beserta array konversinya.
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