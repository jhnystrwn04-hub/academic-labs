<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PupukModel;
use App\Models\KriteriaModel;
use App\Models\PenilaianModel;
use App\Models\HistoryPerhitunganModel;
use App\Services\WpService;

class PerhitunganController extends BaseController
{
    protected $pupukModel;
    protected $kriteriaModel;
    protected $penilaianModel;
    protected $historyModel;

    public function __construct()
    {
        $this->pupukModel     = new PupukModel();
        $this->kriteriaModel  = new KriteriaModel();
        $this->penilaianModel = new PenilaianModel();
        $this->historyModel   = new HistoryPerhitunganModel();
    }

    public function index()
    {
        // 1. Cek Data Alternatif (Pupuk)
        $totalPupuk = $this->pupukModel->countAllResults();
        
        // 2. Cek Total Kriteria & Bobot
        $totalKriteria = $this->kriteriaModel->countAllResults();
        $totalBobot = $this->kriteriaModel->getTotalBobot();
        $isBobotValid = (abs($totalBobot - 1.0) < 0.00005);

        // 3. Cek Kelengkapan Penilaian
        $pupukList = $this->pupukModel->findAll();
        $jumlahSiap = 0;
        foreach ($pupukList as $p) {
            $jumlahPenilaian = $this->penilaianModel->where('pupuk_id', $p['id'])->countAllResults();
            if ($jumlahPenilaian >= $totalKriteria && $totalKriteria > 0) {
                $jumlahSiap++;
            }
        }
        $isPenilaianLengkap = ($jumlahSiap === $totalPupuk && $totalPupuk > 0);

        // 4. Finalisasi Status Kesiapan
        $isReady = ($totalPupuk > 0 && $isBobotValid && $isPenilaianLengkap);

        $data = [
            'title'               => 'Persiapan Perhitungan WP',
            'total_pupuk'         => $totalPupuk,
            'total_kriteria'      => $totalKriteria,
            'total_bobot'         => $totalBobot,
            'is_bobot_valid'      => $isBobotValid,
            'jumlah_siap'         => $jumlahSiap,
            'is_penilaian_lengkap'=> $isPenilaianLengkap,
            'is_ready'            => $isReady
        ];

        return view('perhitungan/index', $data);
    }

    public function hitung()
    {
        $wpService = new WpService();
        
        // Eksekusi keseluruhan algoritma WP dan simpan hasilnya
        $hasil = $wpService->hitungWp();

        // Simpan history_id di session untuk ditarik di halaman hasil
        return redirect()->to('/perhitungan/hasil?history_id=' . $hasil['history_id'])
                         ->with('success', 'Perhitungan Weighted Product berhasil dijalankan!');
    }

    public function hasil()
    {
        $historyId = $this->request->getGet('history_id');
        if (!$historyId) {
            return redirect()->to('/perhitungan')->with('error', 'Tidak ada data hasil perhitungan yang dipilih.');
        }

        $history = $this->historyModel->find($historyId);
        if (!$history) {
            return redirect()->to('/perhitungan')->with('error', 'History perhitungan tidak ditemukan.');
        }

        // --- MENGAMBIL ULANG DATA INTERMEDIATE UNTUK DISPLAY ---
        // Karena Service menyimpan data secara internal, kita load ulang data 
        // matriks untuk ditampilkan di View agar edukatif.
        $kriteria = $this->kriteriaModel->orderBy('id', 'ASC')->findAll();
        $pupuk    = $this->pupukModel->findAll();
        $matriks  = $this->penilaianModel->getMatriksKeputusan();
        
        // Hitung Normalisasi Bobot W
        $kriteriaNormalisasi = [];
        foreach ($kriteria as $k) {
            $bobotNormal = (float) $k['bobot'];
            if (strtolower($k['jenis']) === 'cost') {
                $bobotNormal = $bobotNormal * -1;
            }
            $kriteriaNormalisasi[$k['id']] = $bobotNormal;
        }

        // Hitung Vektor S
        $vektorS = [];
        $totalS = 0;
        foreach ($matriks as $pupukId => $kriteriaPenilaian) {
            $nilaiS = 1.0;
            foreach ($kriteriaPenilaian as $kriteriaId => $nilaiX) {
                if (isset($kriteriaNormalisasi[$kriteriaId])) {
                    $nilaiS *= pow((float) $nilaiX, $kriteriaNormalisasi[$kriteriaId]);
                }
            }
            $vektorS[$pupukId] = $nilaiS;
            $totalS += $nilaiS;
        }

        // Ambil Data Ranking dari Database (Hasil Akhir)
        $hasilRankingModel = new \App\Models\HasilRankingModel();
        $ranking = $hasilRankingModel->getRankingByHistory($historyId);

        $data = [
            'title'                => 'Detail Hasil Perhitungan WP',
            'history'              => $history,
            'kriteria'             => $kriteria,
            'pupuk'                => $pupuk,
            'matriks_awal'         => $matriks,
            'kriteria_normalisasi' => $kriteriaNormalisasi,
            'vektor_s'             => $vektorS,
            'total_s'              => $totalS,
            'ranking'              => $ranking
        ];

        return view('perhitungan/hasil', $data);
    }
}