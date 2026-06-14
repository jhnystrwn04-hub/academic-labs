<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\KriteriaModel;
use App\Models\TokoSembakoModel;
use App\Models\PenilaianModel;
use App\Models\HistoryPerhitunganModel;
use App\Models\HasilRankingModel;
use App\Services\MooraService;

class PerhitunganController extends BaseController
{
    protected $kriteriaModel;
    protected $tokoModel;
    protected $penilaianModel;
    protected $historyModel;
    protected $rankingModel;

    public function __construct()
    {
        $this->kriteriaModel  = new KriteriaModel();
        $this->tokoModel      = new TokoSembakoModel();
        $this->penilaianModel = new PenilaianModel();
        $this->historyModel   = new HistoryPerhitunganModel();
        $this->rankingModel   = new HasilRankingModel();
    }

    public function index()
    {
        // 1. Cek Data Toko Sembako
        $jumlahToko = $this->tokoModel->countAllResults();
        
        // 2. Cek Total Bobot Kriteria
        $totalBobot = $this->kriteriaModel->getTotalBobot();
        $isBobotValid = abs($totalBobot - 1.0) < 0.0001;

        // 3. Cek Status Penilaian Lengkap
        $jumlahKriteria = $this->kriteriaModel->countAllResults();
        $tokoAll = $this->tokoModel->findAll();
        $tokoDinilaiLengkap = 0;

        foreach ($tokoAll as $toko) {
            $jmlPenilaian = $this->penilaianModel->getJumlahPenilaian($toko['id']);
            if ($jumlahKriteria > 0 && $jmlPenilaian >= $jumlahKriteria) {
                $tokoDinilaiLengkap++;
            }
        }

        $isPenilaianLengkap = ($jumlahToko > 0 && $tokoDinilaiLengkap === $jumlahToko);

        $data = [
            'jumlahToko'         => $jumlahToko,
            'totalBobot'         => $totalBobot,
            'isBobotValid'       => $isBobotValid,
            'jumlahKriteria'     => $jumlahKriteria,
            'tokoDinilaiLengkap' => $tokoDinilaiLengkap,
            'isPenilaianLengkap' => $isPenilaianLengkap,
            'isSiap'             => ($jumlahToko > 0 && $isBobotValid && $isPenilaianLengkap)
        ];

        return view('perhitungan/index', $data);
    }

    public function hitung()
    {
        $mooraService = new MooraService();
        $hasil = $mooraService->hitungMoora();

        // Simpan history_id ke session flashdata untuk ditampilkan di halaman hasil
        session()->setFlashdata('history_id', $hasil['history_id']);
        
        return redirect()->to('/perhitungan/hasil?history_id=' . $hasil['history_id']);
    }

    public function hasil()
    {
        $history_id = $this->request->getGet('history_id') ?? session()->getFlashdata('history_id');

        if (!$history_id) {
            return redirect()->to('/perhitungan')->with('error', 'Data hasil perhitungan tidak ditemukan.');
        }

        $mooraService = new MooraService();
        $detailDB = $mooraService->getDetailPerhitungan($history_id);

        if (!$detailDB) {
            return redirect()->to('/perhitungan')->with('error', 'History perhitungan tidak valid.');
        }

        // Untuk menampilkan langkah-langkah intermediate di view, 
        // kita kalkulasi ulang matriks berdasarkan data saat ini 
        // (asumsi: data referensi belum berubah sejak perhitungan terakhir).
        $kriteria = $this->kriteriaModel->orderBy('urutan', 'ASC')->findAll();
        $tokoSembako = $this->tokoModel->findAll();
        
        $matriksAwal = $this->penilaianModel->getMatriksKeputusan();
        
        // Kalkulasi MAX, MIN, dan Akar Sum Kuadrat (Spesifik MOORA) per kolom
        $max_per_kriteria = [];
        $min_per_kriteria = [];
        $akar_sum_kuadrat = [];

        foreach ($kriteria as $k) {
            $k_id = $k['id'];
            $kolomValues = [];
            $sumKuadrat = 0.0;
            
            foreach ($tokoSembako as $toko) {
                $val = isset($matriksAwal[$toko['id']][$k_id]) ? (float)$matriksAwal[$toko['id']][$k_id] : 0.0;
                $kolomValues[] = $val;
                $sumKuadrat += ($val * $val);
            }
            
            $max_per_kriteria[$k_id] = !empty($kolomValues) ? max($kolomValues) : 0;
            $min_per_kriteria[$k_id] = !empty($kolomValues) ? min($kolomValues) : 0;
            $akar_sum_kuadrat[$k_id] = sqrt($sumKuadrat);
        }

        // Kalkulasi Matriks Normalisasi, Matriks Terbobot & Nilai Yi
        $matriksNormalisasi = [];
        $matriksTerbobot = [];
        $nilaiYiDetail = []; // Menyimpan [Benefit, Cost, Yi]
        
        foreach ($tokoSembako as $toko) {
            $t_id = $toko['id'];
            $totBenefit = 0.0;
            $totCost = 0.0;

            foreach ($kriteria as $k) {
                $k_id = $k['id'];
                $val = isset($matriksAwal[$t_id][$k_id]) ? (float)$matriksAwal[$t_id][$k_id] : 0.0;
                $pembagi = $akar_sum_kuadrat[$k_id];
                
                $normVal = ($pembagi > 0) ? ($val / $pembagi) : 0.0;
                $matriksNormalisasi[$t_id][$k_id] = $normVal;

                $terbobot = $normVal * (float)$k['bobot'];
                $matriksTerbobot[$t_id][$k_id] = $terbobot;
                
                if (strtolower($k['jenis']) === 'benefit') {
                    $totBenefit += $terbobot;
                } else {
                    $totCost += $terbobot;
                }
            }
            
            $nilaiYiDetail[$t_id] = [
                'sum_benefit' => $totBenefit,
                'sum_cost'    => $totCost,
                'yi'          => $totBenefit - $totCost
            ];
        }

        // Indeks data entitas untuk mempermudah akses di view
        $entitas_data = [];
        foreach ($tokoSembako as $t) {
            $entitas_data[$t['id']] = $t;
        }

        $data = [
            'history'             => $detailDB['history'],
            'ranking'             => $detailDB['ranking'],
            'kriteria'            => $kriteria,
            'entitas_data'        => $entitas_data,
            'matriks_awal'        => $matriksAwal,
            'max_per_kriteria'    => $max_per_kriteria,
            'min_per_kriteria'    => $min_per_kriteria,
            'akar_sum_kuadrat'    => $akar_sum_kuadrat,
            'matriks_normalisasi' => $matriksNormalisasi,
            'matriks_terbobot'    => $matriksTerbobot,
            'nilai_yi_detail'     => $nilaiYiDetail,
        ];

        return view('perhitungan/hasil', $data);
    }
}
