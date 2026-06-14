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
    
    // Hanya menggunakan created_at untuk pencatatan
    protected $createdField     = 'created_at';
    protected $updatedField     = '';
    
    protected $allowedFields    = [
        'history_id', 
        'minyak_goreng_id', 
        'nilai_preferensi', 
        'ranking'
    ];

    /**
     * Ambil data perankingan dari perhitungan yang paling terakhir dijalankan
     */
    public function getRankingTerakhir()
    {
        // Cari ID history paling terakhir
        $historyModel = new HistoryPerhitunganModel();
        $lastHistory = $historyModel->orderBy('id', 'DESC')->first();
        
        if (!$lastHistory) {
            return [];
        }

        return $this->getRankingByHistory($lastHistory['id']);
    }

    /**
     * Ambil data perankingan berdasarkan ID history tertentu
     */
    public function getRankingByHistory($history_id)
    {
        return $this->select('hasil_ranking.*, minyak_goreng.nama_minyak, minyak_goreng.kode_minyak')
                    ->join('minyak_goreng', 'minyak_goreng.id = hasil_ranking.minyak_goreng_id')
                    ->where('hasil_ranking.history_id', $history_id)
                    ->orderBy('hasil_ranking.ranking', 'ASC')
                    ->findAll();
    }
}