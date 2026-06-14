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
    
    // Nonaktifkan updated_at
    protected $updatedField     = '';
    
    protected $allowedFields    = ['history_id', 'pupuk_id', 'nilai_preferensi', 'ranking'];

    /**
     * Mengambil ranking berdasarkan history_id tertentu.
     */
    public function getRankingByHistory($historyId)
    {
        return $this->select('hasil_ranking.*, p.nama_pupuk, p.kode_pupuk')
                    ->join('pupuk p', 'p.id = hasil_ranking.pupuk_id')
                    ->where('history_id', $historyId)
                    ->orderBy('ranking', 'ASC')
                    ->findAll();
    }

    /**
     * Mengambil hasil kalkulasi WP dari ID history terbaru.
     */
    public function getRankingTerakhir()
    {
        $historyModel = new HistoryPerhitunganModel();
        $latestHistory = $historyModel->orderBy('id', 'DESC')->first();

        if (!$latestHistory) return [];

        return $this->getRankingByHistory($latestHistory['id']);
    }
}