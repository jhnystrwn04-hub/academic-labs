<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BerasModel;
use App\Models\KriteriaModel;
use App\Models\HistoryPerhitunganModel;
use App\Models\HasilRankingModel;

class DashboardController extends BaseController
{
    protected $berasModel;
    protected $kriteriaModel;
    protected $historyModel;
    protected $hasilModel;

    public function __construct()
    {
        $this->berasModel    = new BerasModel();
        $this->kriteriaModel = new KriteriaModel();
        $this->historyModel  = new HistoryPerhitunganModel();
        $this->hasilModel    = new HasilRankingModel();
    }

    public function index()
    {
        // 1. Hitung jumlah entitas & kriteria
        $jumlahBeras    = $this->berasModel->countAllResults();
        $jumlahKriteria = $this->kriteriaModel->countAllResults();
        
        // 2. Cek validitas total bobot kriteria
        $totalBobot   = $this->kriteriaModel->getTotalBobot();
        $isBobotValid = (abs($totalBobot - 1.0) < 0.0001);

        // 3. Ambil data history terakhir dan ranking-nya
        $latestHistory = $this->historyModel->orderBy('id', 'DESC')->first();
        
        $berasTerbaik    = 'Belum Ada Data';
        $rankingTerakhir = [];
        $isRankingEmpty  = true;
        
        $rankAllLabels = [];
        $rankAllValues = [];

        if ($latestHistory) {
            $rawRanking = $this->hasilModel->getRankingByHistory($latestHistory['id']);
            
            if (!empty($rawRanking)) {
                $isRankingEmpty = false;
                $berasTerbaik   = $rawRanking[0]['nama_beras'];
                
                // Ambil Top 5 untuk tabel mini
                $rankingTerakhir = array_slice($rawRanking, 0, 5);

                // Kumpulkan semua data untuk horizontal bar chart
                foreach ($rawRanking as $row) {
                    $rankAllLabels[] = $row['nama_beras'];
                    $rankAllValues[] = $row['nilai_preferensi'];
                }
            }
        }

        // 4. Hitung distribusi jenis beras untuk Pie Chart
        $distribusiJenis = $this->berasModel->select('jenis_beras, COUNT(id) as total')
                                            ->groupBy('jenis_beras')
                                            ->findAll();
        
        $brandLabels = [];
        $brandValues = [];
        foreach ($distribusiJenis as $dj) {
            $brandLabels[] = $dj['jenis_beras'] ?: 'Lainnya';
            $brandValues[] = $dj['total'];
        }

        // Siapkan data untuk dikirim ke view
        $data = [
            'title'           => 'Dashboard SPK Pemilihan Beras (SAW)',
            'jumlahBeras'     => $jumlahBeras,
            'jumlahKriteria'  => $jumlahKriteria,
            'totalBobot'      => $totalBobot,
            'isBobotValid'    => $isBobotValid,
            'berasTerbaik'    => $berasTerbaik,
            'rankingTerakhir' => $rankingTerakhir,
            'isRankingEmpty'  => $isRankingEmpty,
            'brandLabels'     => json_encode($brandLabels),
            'brandValues'     => json_encode($brandValues),
            'rankAllLabels'   => json_encode($rankAllLabels),
            'rankAllValues'   => json_encode($rankAllValues)
        ];

        return view('dashboard/index', $data);
    }
}