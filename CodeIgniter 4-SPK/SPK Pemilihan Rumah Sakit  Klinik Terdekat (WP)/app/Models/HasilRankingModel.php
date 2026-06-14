<?php

namespace App\Models;

use CodeIgniter\Model;

class HasilRankingModel extends Model
{
    protected $table            = 'hasil_ranking';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    
    // Hanya menggunakan created_at
    protected $updatedField     = '';

    protected $allowedFields = [
        'history_id', 
        'faskes_id', 
        'nilai_preferensi', 
        'ranking'
    ];

    /**
     * Mengambil hasil ranking dari history yang paling terakhir dijalankan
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
        return $this->select('hasil_ranking.*, faskes.nama_faskes, faskes.kode_faskes')
                    ->join('faskes', 'faskes.id = hasil_ranking.faskes_id')
                    ->where('history_id', $history_id)
                    ->orderBy('ranking', 'ASC')
                    ->findAll();
    }
}