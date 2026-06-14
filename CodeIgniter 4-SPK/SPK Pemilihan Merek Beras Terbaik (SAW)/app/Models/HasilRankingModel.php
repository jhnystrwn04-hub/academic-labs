<?php

namespace App\Models;

use CodeIgniter\Model;

class HasilRankingModel extends Model
{
    protected $table            = 'hasil_ranking';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    
    protected $allowedFields    = [
        'history_id', 'beras_id', 'nilai_preferensi', 'ranking'
    ];

    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = '';

    /**
     * Mengambil hasil perhitungan SPK paling terakhir
     */
    public function getRankingTerakhir()
    {
        $historyModel = new HistoryPerhitunganModel();
        $lastHistory = $historyModel->orderBy('id', 'DESC')->first();

        if (!$lastHistory) {
            return [];
        }

        return $this->getRankingByHistory($lastHistory['id']);
    }

    /**
     * Mengambil hasil ranking berdasarkan ID history tertentu
     */
    public function getRankingByHistory($history_id)
    {
        return $this->select('hasil_ranking.*, beras.nama_beras, beras.kode_beras, beras.gambar')
                    ->join('beras', 'beras.id = hasil_ranking.beras_id', 'inner')
                    ->where('history_id', $history_id)
                    ->orderBy('ranking', 'ASC')
                    ->findAll();
    }
}