<?php

namespace App\Models;

use CodeIgniter\Model;

class KonversiKriteriaModel extends Model
{
    protected $table            = 'konversi_kriteria';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    
    // Semua kolom kecuali id dan timestamps
    protected $allowedFields    = [
        'kriteria_id', 
        'label', 
        'nilai_min', 
        'nilai_max', 
        'nilai_konversi', 
        'keterangan'
    ];

    protected $useTimestamps = true;

    /**
     * Ambil data konversi berdasarkan id kriteria (ORDER BY nilai_min ASC)
     */
    public function getByKriteriaId($kriteria_id)
    {
        return $this->where('kriteria_id', $kriteria_id)
                    ->orderBy('nilai_min', 'ASC')
                    ->findAll();
    }

    /**
     * Logika untuk mendapatkan nilai konversi berdasarkan nilai asli
     */
    public function getNilaiKonversi($kriteria_id, $nilai_asli)
    {
        $konversiData = $this->where('kriteria_id', $kriteria_id)->findAll();

        // 1. Cek range numeric jika input berupa angka
        if (is_numeric($nilai_asli)) {
            $nilai_asli_num = (float) $nilai_asli;
            foreach ($konversiData as $konv) {
                if ($konv['nilai_min'] !== null && $konv['nilai_max'] !== null) {
                    if ($nilai_asli_num >= (float) $konv['nilai_min'] && $nilai_asli_num <= (float) $konv['nilai_max']) {
                        return $konv['nilai_konversi'];
                    }
                }
            }
            
            // Penanganan khusus untuk angka murni yang tidak perlu dikonversi dari range
            foreach ($konversiData as $konv) {
                if ($konv['label'] === 'Nilai Numerik Langsung') {
                    return $nilai_asli_num; // Kembalikan nilai angkanya langsung
                }
            }
        }

        // 2. Fallback: Cek kemiripan label (case insensitive)
        foreach ($konversiData as $konv) {
            if (strcasecmp(trim($konv['label']), trim($nilai_asli)) === 0) {
                return $konv['nilai_konversi'];
            }
        }

        // 3. Fallback Akhir
        return 0;
    }
}
