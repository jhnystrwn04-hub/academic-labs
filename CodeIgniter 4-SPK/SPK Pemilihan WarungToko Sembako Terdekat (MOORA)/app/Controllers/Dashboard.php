<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\TokoSembakoModel;
use App\Models\KriteriaModel;
use App\Models\HasilRankingModel;
use App\Models\HistoryPerhitunganModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $userModel = new UserModel();
        $tokoModel = new TokoSembakoModel();
        $kriteriaModel = new KriteriaModel();
        $hasilRankingModel = new HasilRankingModel();
        $historyModel = new HistoryPerhitunganModel();
        
        // Menghitung jumlah data
        $jumlahToko = $tokoModel->countAllResults();
        $jumlahKriteria = $kriteriaModel->countAllResults();
        
        // Total bobot dan validitas (Untuk WP, biasanya jumlah bobot = 1)
        $totalBobot = $kriteriaModel->getTotalBobot();
        $isBobotValid = abs($totalBobot - 1.0) < 0.0001 || abs($totalBobot - 100) < 0.0001; 
        
        // Mengambil ranking terakhir
        $rankingTerakhir = $hasilRankingModel->getRankingTerakhir();
        $isRankingEmpty = empty($rankingTerakhir);
        
        $tokoTerbaik = 'Belum Ada Data';
        if (!$isRankingEmpty) {
            $tokoTerbaik = $rankingTerakhir[0]['nama_toko'];
        }
        
        // Top 5 ranking
        $top5 = array_slice($rankingTerakhir, 0, 5);
        
        // Data untuk Horizontal Bar Chart
        $rankAllLabels = [];
        $rankAllValues = [];
        foreach ($rankingTerakhir as $rank) {
            $rankAllLabels[] = $rank['nama_toko'];
            $rankAllValues[] = (float) $rank['nilai_preferensi'];
        }
        
        // Data untuk Pie Chart (Distribusi berdasarkan kata pertama dari nama toko)
        $tokoAll = $tokoModel->findAll();
        $kategoriCount = [];
        foreach ($tokoAll as $toko) {
            $nama = strtoupper(trim($toko['nama_toko']));
            $firstWord = explode(' ', $nama)[0];
            $kategori = 'LAINNYA';
            if (in_array($firstWord, ['TOKO', 'WARUNG', 'AGEN', 'KIOS', 'GROSIR', 'MINIMARKET', 'UD', 'CV'])) {
                $kategori = $firstWord;
            }
            if (!isset($kategoriCount[$kategori])) {
                $kategoriCount[$kategori] = 0;
            }
            $kategoriCount[$kategori]++;
        }
        
        $brandLabels = array_keys($kategoriCount);
        $brandValues = array_values($kategoriCount);

        $data = [
            'title'                => 'Dashboard — SPK Pemilihan Warung/Toko Sembako (WP)',
            'nama_sistem'          => 'SPK Pemilihan Warung/Toko Sembako Terdekat',
            'user_login'           => session('user_nama'),
            'jumlahToko'           => $jumlahToko,
            'jumlahKriteria'       => $jumlahKriteria,
            'totalBobot'           => $totalBobot,
            'isBobotValid'         => $isBobotValid,
            'tokoTerbaik'          => $tokoTerbaik,
            'rankingTerakhir'      => $top5,
            'isRankingEmpty'       => $isRankingEmpty,
            'brandLabels'          => json_encode($brandLabels),
            'brandValues'          => json_encode($brandValues),
            'rankAllLabels'        => json_encode($rankAllLabels),
            'rankAllValues'        => json_encode($rankAllValues),
        ];

        return view('layout/main', ['content' => view('dashboard/index', $data)] + $data);
    }
}
