<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PupukModel;
use App\Models\KriteriaModel;
use App\Models\HistoryPerhitunganModel;
use App\Models\HasilRankingModel;

class Dashboard extends BaseController
{
    protected $pupukModel;
    protected $kriteriaModel;
    protected $historyModel;
    protected $hasilRankingModel;

    public function __construct()
    {
        $this->pupukModel        = new PupukModel();
        $this->kriteriaModel     = new KriteriaModel();
        $this->historyModel      = new HistoryPerhitunganModel();
        $this->hasilRankingModel = new HasilRankingModel();
    }

    public function index()
    {
        // 1. Hitung Total Data Master
        $jumlahPupuk    = $this->pupukModel->countAllResults();
        $jumlahKriteria = $this->kriteriaModel->countAllResults();
        
        // 2. Hitung Validitas Bobot
        $totalBobot   = $this->kriteriaModel->getTotalBobot();
        $isBobotValid = (abs($totalBobot - 1.0) < 0.00005);

        // 3. Ambil Data History Terakhir untuk Ranking
        $latestHistory   = $this->historyModel->orderBy('id', 'DESC')->first();
        $pupukTerbaik    = 'Belum Ada Data';
        $rankingTerakhir = [];
        $isRankingEmpty  = true;
        
        $rankAllLabels = [];
        $rankAllValues = [];

        if ($latestHistory) {
            $isRankingEmpty = false;
            $rawRanking = $this->hasilRankingModel->select('hasil_ranking.*, pupuk.nama_pupuk, pupuk.kode_pupuk')
                                                  ->join('pupuk', 'pupuk.id = hasil_ranking.pupuk_id')
                                                  ->where('history_id', $latestHistory['id'])
                                                  ->orderBy('ranking', 'ASC')
                                                  ->findAll();
            
            if (!empty($rawRanking)) {
                $pupukTerbaik = $rawRanking[0]['nama_pupuk']; // Rank 1
                $rankingTerakhir = array_slice($rawRanking, 0, 5); // Ambil Top 5

                // Data untuk Horizontal Bar Chart
                foreach ($rawRanking as $r) {
                    $rankAllLabels[] = $r['nama_pupuk'];
                    $rankAllValues[] = (float) $r['nilai_preferensi'];
                }
            }
        }

        // 4. Hitung Distribusi Kategori / Jenis Pupuk untuk Pie Chart
        $db = \Config\Database::connect();
        $distribusiJenis = $db->table('pupuk')
                              ->select('jenis_pupuk, COUNT(id) as total')
                              ->groupBy('jenis_pupuk')
                              ->get()
                              ->getResultArray();
                              
        $brandLabels = [];
        $brandValues = [];
        foreach ($distribusiJenis as $dj) {
            $brandLabels[] = $dj['jenis_pupuk'] ?: 'Tidak Kategori';
            $brandValues[] = (int) $dj['total'];
        }

        // 5. Kirim Semua Data ke View
        $data = [
            'title'            => 'Dashboard SPK Pupuk',
            'jumlah_pupuk'     => $jumlahPupuk,
            'jumlah_kriteria'  => $jumlahKriteria,
            'total_bobot'      => $totalBobot,
            'is_bobot_valid'   => $isBobotValid,
            'pupuk_terbaik'    => $pupukTerbaik,
            'ranking_terakhir' => $rankingTerakhir,
            'is_ranking_empty' => $isRankingEmpty,
            
            // Encode JSON untuk dipakai di JavaScript Chart.js
            'brand_labels'     => json_encode($brandLabels),
            'brand_values'     => json_encode($brandValues),
            'rank_all_labels'  => json_encode($rankAllLabels),
            'rank_all_values'  => json_encode($rankAllValues)
        ];

        return view('dashboard/index', $data);
    }
}