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
        'history_id', 
        'toko_id', 
        'nilai_preferensi', 
        'ranking'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = ''; // Hanya menggunakan created_at

    /**
     * Ambil data perankingan dari history perhitungan paling akhir
     */
    public function getRankingTerakhir()
    {
        $db = \Config\Database::connect();
        $builder = $db->table('history_perhitungan');
        $maxHistory = $builder->selectMax('id')->get()->getRowArray();
        
        if (empty($maxHistory) || empty($maxHistory['id'])) {
            return [];
        }

        return $this->getRankingByHistory($maxHistory['id']);
    }

    /**
     * Ambil data perankingan berdasarkan history_id tertentu, dijoin dengan data toko
     */
    public function getRankingByHistory($history_id)
    {
        return $this->db->table($this->table)
            ->select('hasil_ranking.*, toko_sembako.kode_toko, toko_sembako.nama_toko')
            ->join('toko_sembako', 'toko_sembako.id = hasil_ranking.toko_id', 'inner')
            ->where('hasil_ranking.history_id', $history_id)
            ->orderBy('hasil_ranking.ranking', 'ASC')
            ->get()
            ->getResultArray();
    }
}
