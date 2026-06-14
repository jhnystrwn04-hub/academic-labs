<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\EcommerceModel;
use App\Models\KriteriaModel;
use App\Models\HasilRankingModel;
use App\Models\HistoryPerhitunganModel;

class DashboardController extends BaseController
{
    protected $ecommerceModel;
    protected $kriteriaModel;
    protected $hasilRankingModel;
    protected $historyModel;

    public function __construct()
    {
        $this->ecommerceModel    = new EcommerceModel();
        $this->kriteriaModel     = new KriteriaModel();
        $this->hasilRankingModel = new HasilRankingModel();
        $this->historyModel      = new HistoryPerhitunganModel();
    }

    public function index()
    {
        // 1. Hitung Data Master
        $jumlahEcommerce = $this->ecommerceModel->countAllResults();
        $jumlahKriteria  = $this->kriteriaModel->countAllResults();
        $totalBobot      = $this->kriteriaModel->getTotalBobot();
        $isBobotValid    = (abs($totalBobot - 1.0) <= 0.0001);

        // 2. Inisialisasi Default Nilai Ranking
        $ecommerceTerbaik = 'Belum Ada Data';
        $rankingTerakhir  = [];
        $isRankingEmpty   = true;
        
        $rankAllLabels = [];
        $rankAllValues = [];
        
        $brandLabels = [];
        $brandValues = [];

        // 3. Ambil Data History Terakhir
        $lastHistory = $this->historyModel->orderBy('id', 'DESC')->first();

        if ($lastHistory) {
            $isRankingEmpty = false;
            
            // Ambil semua ranking dari history terakhir (sudah ter-join dengan tabel ecommerce)
            $allRankings = $this->hasilRankingModel->getRankingByHistory($lastHistory['id']);

            if (!empty($allRankings)) {
                // Set Dompet Digital Terbaik (Rank 1)
                $ecommerceTerbaik = $allRankings[0]['nama_ecommerce'];

                // Set Top 5 Ranking
                $rankingTerakhir = array_slice($allRankings, 0, 5);

                // Siapkan Data untuk Horizontal Bar Chart (Semua Data)
                foreach ($allRankings as $r) {
                    $rankAllLabels[] = $r['nama_ecommerce'];
                    $rankAllValues[] = (float) $r['nilai_preferensi'];
                }

                // Siapkan Data untuk Pie/Donut Chart (Distribusi Share Preferensi Top 5 vs Lainnya)
                $othersSum = 0;
                foreach ($allRankings as $index => $r) {
                    if ($index < 5) {
                        $brandLabels[] = $r['nama_ecommerce'];
                        $brandValues[] = (float) $r['nilai_preferensi'];
                    } else {
                        $othersSum += (float) $r['nilai_preferensi'];
                    }
                }
                
                if ($othersSum > 0) {
                    $brandLabels[] = 'Lainnya';
                    $brandValues[] = $othersSum;
                }
            }
        }

        $data = [
            'title'            => 'Dashboard SPK (WP)',
            'jumlahEcommerce'  => $jumlahEcommerce,
            'jumlahKriteria'   => $jumlahKriteria,
            'totalBobot'       => $totalBobot,
            'isBobotValid'     => $isBobotValid,
            'ecommerceTerbaik' => $ecommerceTerbaik,
            'rankingTerakhir'  => $rankingTerakhir,
            'isRankingEmpty'   => $isRankingEmpty,
            'brandLabels'      => json_encode($brandLabels),
            'brandValues'      => json_encode($brandValues),
            'rankAllLabels'    => json_encode($rankAllLabels),
            'rankAllValues'    => json_encode($rankAllValues)
        ];

        return view('dashboard/index', $data);
    }
}
