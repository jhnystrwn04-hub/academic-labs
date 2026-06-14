<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BerasModel;
use App\Models\KriteriaModel;
use App\Models\PenilaianModel;
use App\Services\SawService;

class PerhitunganController extends BaseController
{
    protected $berasModel;
    protected $kriteriaModel;
    protected $penilaianModel;
    protected $sawService;

    public function __construct()
    {
        $this->berasModel     = new BerasModel();
        $this->kriteriaModel  = new KriteriaModel();
        $this->penilaianModel = new PenilaianModel();
        $this->sawService     = new SawService();
    }

    /**
     * Menampilkan halaman persiapan perhitungan
     */
    public function index()
    {
        $totalBeras    = $this->berasModel->countAllResults();
        $totalKriteria = $this->kriteriaModel->countAllResults();
        $totalBobot    = $this->kriteriaModel->getTotalBobot();
        
        // Mengecek jumlah beras yang sudah dinilai lengkap
        $semuaBeras = $this->berasModel->findAll();
        $jumlahDinilaiLengkap = 0;
        foreach ($semuaBeras as $beras) {
            if ($this->penilaianModel->isBerasSudahDinilai($beras['id'])) {
                $jumlahDinilaiLengkap++;
            }
        }

        // Cek Status Kesiapan
        $isDataEntitasSiap = $totalBeras > 0;
        $isPenilaianSiap   = ($totalBeras > 0 && $jumlahDinilaiLengkap === $totalBeras);
        $isBobotValid      = (abs($totalBobot - 1.0) < 0.0001);

        $isSemuaSiap = $isDataEntitasSiap && $isPenilaianSiap && $isBobotValid;

        $data = [
            'title'                => 'Persiapan Perhitungan SPK (SAW)',
            'totalBeras'           => $totalBeras,
            'jumlahDinilaiLengkap' => $jumlahDinilaiLengkap,
            'totalKriteria'        => $totalKriteria,
            'totalBobot'           => $totalBobot,
            'isDataEntitasSiap'    => $isDataEntitasSiap,
            'isPenilaianSiap'      => $isPenilaianSiap,
            'isBobotValid'         => $isBobotValid,
            'isSemuaSiap'          => $isSemuaSiap
        ];

        return view('perhitungan/index', $data);
    }

    /**
     * Memproses perhitungan matriks SPK dan menyimpan histori
     */
    public function hitung()
    {
        // Panggil service untuk eksekusi langkah matematis
        $hasil = $this->sawService->hitungSAW();

        if (!$hasil) {
            return redirect()->to('/perhitungan')->with('error', 'Gagal memproses perhitungan. Pastikan data matriks sudah terisi penuh.');
        }

        // Simpan seluruh data intermediate ke flashdata agar bisa dirender di halaman detail
        // (Ini menghindari pemanggilan ulang/duplikasi proses di halaman hasil)
        session()->setFlashdata('hasil_spk', $hasil);

        // Redirect ke halaman hasil dengan query parameter ID histori
        return redirect()->to('/perhitungan/hasil?history_id=' . $hasil['history_id'])->with('success', 'Perhitungan SPK metode SAW berhasil diselesaikan.');
    }

    /**
     * Menampilkan detail hasil matriks dan perangkingan akhir
     */
    public function hasil()
    {
        $history_id = $this->request->getGet('history_id');
        
        // Ambil data intermediate dari session (jika baru saja dihitung)
        $hasilSPK = session()->getFlashdata('hasil_spk');

        // Jika user me-refresh halaman hasil dan session hilang, hitung ulang secara *on-the-fly* // hanya untuk display view, TANPA memanggil $this->sawService->hitungSAW() yang akan menyimpan duplikat DB.
        if (!$hasilSPK) {
            // Reconstruct data untuk view (Read-Only Mode)
            $kriteria = $this->kriteriaModel->orderBy('id', 'ASC')->findAll();
            $beras = $this->berasModel->findAll();
            $matriksAwal = $this->penilaianModel->getMatriksKeputusan();
            
            // Re-invoke the private normalisasi logic manually for display (simulated)
            $reflector = new \ReflectionClass($this->sawService);
            $methodNorm = $reflector->getMethod('normalisasiMatriks');
            $methodNorm->setAccessible(true);
            $normData = $methodNorm->invoke($this->sawService, $matriksAwal, $kriteria);
            
            $methodPref = $reflector->getMethod('hitungPreferensi');
            $methodPref->setAccessible(true);
            $preferensi = $methodPref->invoke($this->sawService, $normData['matriks_normalisasi'], $kriteria);

            $methodRank = $reflector->getMethod('rankingAlternatif');
            $methodRank->setAccessible(true);
            $ranking = $methodRank->invoke($this->sawService, $preferensi);

            $hasilSPK = [
                'history_id'          => $history_id,
                'matriks_awal'        => $matriksAwal,
                'matriks_normalisasi' => $normData['matriks_normalisasi'],
                'max_per_kriteria'    => $normData['max_per_kriteria'],
                'min_per_kriteria'    => $normData['min_per_kriteria'],
                'nilai_preferensi'    => $preferensi,
                'ranking'             => $ranking,
                'kriteria'            => $kriteria,
                'beras'               => $beras,
            ];
        } else {
            // Keep flashdata alive for another refresh
            session()->keepFlashdata('hasil_spk');
        }

        // Ambil informasi detail history
        $detailHistori = $this->sawService->getDetailPerhitungan($history_id);
        if (!$detailHistori) {
            return redirect()->to('/perhitungan')->with('error', 'Histori perhitungan tidak ditemukan.');
        }

        // Mempersiapkan array lookup nama entitas agar mudah dipanggil di view
        $entitasLookup = [];
        foreach ($hasilSPK['beras'] as $b) {
            $entitasLookup[$b['id']] = $b;
        }

        $data = [
            'title'     => 'Hasil Perhitungan SPK (SAW)',
            'history'   => $detailHistori['history'],
            'hasil'     => $hasilSPK,
            'entitas'   => $entitasLookup
        ];

        return view('perhitungan/hasil', $data);
    }
}