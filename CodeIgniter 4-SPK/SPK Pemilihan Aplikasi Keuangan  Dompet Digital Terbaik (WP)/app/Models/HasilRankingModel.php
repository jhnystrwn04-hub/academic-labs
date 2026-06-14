<?php

namespace App\Models;

use CodeIgniter\Model;

class HasilRankingModel extends Model
{
    protected $table            = 'hasil_ranking';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    
    protected $allowedFields    = ['history_id', 'ecommerce_id', 'nilai_preferensi', 'ranking'];

    // Hanya menggunakan created_at
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = '';

    /**
     * Mengambil hasil ranking dari perhitungan yang paling terakhir dilakukan
     */
    public function getRankingTerakhir()
    {
        $historyModel = new \App\Models\HistoryPerhitunganModel();
        $lastHistory = $historyModel->orderBy('id', 'DESC')->first();

        if (!$lastHistory) {
            return [];
        }

        return $this->getRankingByHistory($lastHistory['id']);
    }

    /**
     * Mengambil hasil ranking spesifik berdasarkan ID History, di-join dengan tabel E-commerce
     */
    public function getRankingByHistory($history_id)
    {
        return $this->select('hasil_ranking.*, ecommerce.nama_ecommerce, ecommerce.kode_ecommerce, ecommerce.url_website')
                    ->join('ecommerce', 'ecommerce.id = hasil_ranking.ecommerce_id')
                    ->where('hasil_ranking.history_id', $history_id)
                    ->orderBy('hasil_ranking.ranking', 'ASC')
                    ->findAll();
    }
}