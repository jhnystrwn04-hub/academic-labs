<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\MinyakGorengModel;
use App\Models\KriteriaModel;
use App\Models\HasilRankingModel;
use App\Models\HistoryPerhitunganModel;

class Dashboard extends BaseController
{
    protected $minyakModel;
    protected $kriteriaModel;
    protected $rankingModel;
    protected $historyModel;

    public function __construct()
    {
        $this->minyakModel   = new MinyakGorengModel();
        $this->kriteriaModel = new KriteriaModel();
        $this->rankingModel  = new HasilRankingModel();
        $this->historyModel  = new HistoryPerhitunganModel();
    }

    public function index()
    {
        // 1. Ambil agregat dasar
        $jumlahMinyak   = $this->minyakModel->countAllResults();
        $jumlahKriteria = $this->kriteriaModel->countAllResults();
        $totalBobot     = $this->kriteriaModel->getTotalBobot();
        $isBobotValid   = abs($totalBobot - 1.0) < 0.0001;

        // 2. Ambil data history terakhir untuk ranking
        $lastHistory    = $this->historyModel->orderBy('id', 'DESC')->first();
        
        $isRankingEmpty  = true;
        $minyakTerbaik   = 'Belum Ada Data';
        $rankingTerakhir = [];
        
        $rankAllLabels   = [];
        $rankAllValues   = [];

        if ($lastHistory) {
            $isRankingEmpty = false;
            $rankings = $this->rankingModel->getRankingByHistory($lastHistory['id']);
            
            if (!empty($rankings)) {
                $minyakTerbaik   = $rankings[0]['nama_minyak'];
                // Ambil Top 5
                $rankingTerakhir = array_slice($rankings, 0, 5);
                
                // Ekstraksi data untuk bar chart horizontal (seluruh data ranking)
                foreach ($rankings as $r) {
                    $rankAllLabels[] = $r['nama_minyak'];
                    $rankAllValues[] = (float) $r['nilai_preferensi'];
                }
            }
        }

        // 3. Ekstraksi Distribusi Brand / Kategori Merek (Berdasarkan kata pertama nama_minyak)
        $allMinyak = $this->minyakModel->findAll();
        $brandDist = [];
        foreach ($allMinyak as $m) {
            $brandName = explode(' ', trim($m['nama_minyak']))[0]; // Ambil kata pertama
            $brandDist[$brandName] = ($brandDist[$brandName] ?? 0) + 1;
        }
        arsort($brandDist); // Urutkan dari yang terbanyak

        $data = [
            'title'           => 'Dashboard SPK SAW',
            'jumlahMinyak'    => $jumlahMinyak,
            'jumlahKriteria'  => $jumlahKriteria,
            'totalBobot'      => $totalBobot,
            'isBobotValid'    => $isBobotValid,
            'minyakTerbaik'   => $minyakTerbaik,
            'rankingTerakhir' => $rankingTerakhir,
            'isRankingEmpty'  => $isRankingEmpty,
            'rankAllLabels'   => json_encode($rankAllLabels),
            'rankAllValues'   => json_encode($rankAllValues),
            'brandLabels'     => json_encode(array_keys($brandDist)),
            'brandValues'     => json_encode(array_values($brandDist)),
        ];

        return view('dashboard/index', $data);
    }
}