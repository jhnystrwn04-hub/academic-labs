<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\FaskesModel;
use App\Models\KriteriaModel;
use App\Models\HistoryPerhitunganModel;
use App\Models\HasilRankingModel;

class Dashboard extends BaseController
{
    protected $faskesModel;
    protected $kriteriaModel;
    protected $historyModel;
    protected $rankingModel;

    public function __construct()
    {
        $this->faskesModel = new FaskesModel();
        $this->kriteriaModel = new KriteriaModel();
        $this->historyModel = new HistoryPerhitunganModel();
        $this->rankingModel = new HasilRankingModel();
    }

    public function index()
    {
        // 1. Data Statistik Dasar
        $jumlahFaskes = $this->faskesModel->countAllResults();
        $jumlahKriteria = $this->kriteriaModel->countAllResults();
        
        $totalBobot = $this->kriteriaModel->getTotalBobot();
        $isBobotValid = (abs($totalBobot - 1.0) < 0.0001);

        // 2. Data Distribusi (Kategori BPJS untuk Pie Chart)
        $distribusiFaskes = $this->faskesModel->select('status_bpjs, COUNT(id) as total')
                                              ->groupBy('status_bpjs')
                                              ->findAll();
        
        $kategoriLabels = [];
        $kategoriValues = [];
        foreach ($distribusiFaskes as $dist) {
            $kategoriLabels[] = $dist['status_bpjs'] ? $dist['status_bpjs'] : 'Tidak Diketahui';
            $kategoriValues[] = $dist['total'];
        }

        // 3. Data Hasil Perhitungan Terakhir
        $lastHistory = $this->historyModel->orderBy('id', 'DESC')->first();
        
        $faskesTerbaik = 'Belum Ada Data';
        $rankingTerakhir = [];
        $isRankingEmpty = true;
        
        $rankAllLabels = [];
        $rankAllValues = [];

        if ($lastHistory) {
            $rawRanking = $this->rankingModel->getRankingByHistory($lastHistory['id']);
            
            if (!empty($rawRanking)) {
                $isRankingEmpty = false;
                
                // Ambil yang peringkat 1
                $faskesTerbaik = $rawRanking[0]['nama_faskes'];
                
                // Ambil Top 5
                $rankingTerakhir = array_slice($rawRanking, 0, 5);

                // Ekstrak data untuk Horizontal Bar Chart
                foreach ($rawRanking as $rank) {
                    $rankAllLabels[] = $rank['nama_faskes'];
                    $rankAllValues[] = floatval($rank['nilai_preferensi']);
                }
            }
        }

        // Pass ke view
        $data = [
            'title'           => 'Dashboard Utama',
            'jumlahFaskes'    => $jumlahFaskes,
            'jumlahKriteria'  => $jumlahKriteria,
            'totalBobot'      => $totalBobot,
            'isBobotValid'    => $isBobotValid,
            'faskesTerbaik'   => $faskesTerbaik,
            'rankingTerakhir' => $rankingTerakhir,
            'isRankingEmpty'  => $isRankingEmpty,
            'kategoriLabels'  => json_encode($kategoriLabels),
            'kategoriValues'  => json_encode($kategoriValues),
            'rankAllLabels'   => json_encode($rankAllLabels),
            'rankAllValues'   => json_encode($rankAllValues)
        ];

        return view('dashboard/index', $data);
    }
}