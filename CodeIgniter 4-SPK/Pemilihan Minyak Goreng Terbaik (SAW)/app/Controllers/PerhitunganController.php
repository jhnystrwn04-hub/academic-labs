<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\MinyakGorengModel;
use App\Models\KriteriaModel;
use App\Models\PenilaianModel;
use App\Services\SawService;

class PerhitunganController extends BaseController
{
    protected $minyakModel;
    protected $kriteriaModel;
    protected $penilaianModel;
    protected $sawService;

    public function __construct()
    {
        $this->minyakModel    = new MinyakGorengModel();
        $this->kriteriaModel  = new KriteriaModel();
        $this->penilaianModel = new PenilaianModel();
        $this->sawService     = new SawService();
    }

    public function index()
    {
        $totalMinyak   = $this->minyakModel->countAllResults();
        $totalKriteria = $this->kriteriaModel->countAllResults();
        $totalBobot    = $this->kriteriaModel->getTotalBobot();

        // Cek berapa alternatif yang sudah dinilai LENGKAP
        $minyakList = $this->minyakModel->findAll();
        $jumlahLengkap = 0;

        foreach ($minyakList as $m) {
            if ($this->penilaianModel->isMinyakGorengSudahDinilai($m['id'])) {
                $jumlahLengkap++;
            }
        }

        // Penentuan Status Validasi
        $isMinyakAda   = $totalMinyak > 0;
        $isDinilaiFull = ($totalMinyak > 0) && ($jumlahLengkap === $totalMinyak);
        $isBobotValid  = abs($totalBobot - 1.0) < 0.0001;

        $isReady = $isMinyakAda && $isDinilaiFull && $isBobotValid;

        $data = [
            'title'         => 'Persiapan Perhitungan SAW',
            'totalMinyak'   => $totalMinyak,
            'jumlahLengkap' => $jumlahLengkap,
            'totalKriteria' => $totalKriteria,
            'totalBobot'    => $totalBobot,
            'isMinyakAda'   => $isMinyakAda,
            'isDinilaiFull' => $isDinilaiFull,
            'isBobotValid'  => $isBobotValid,
            'isReady'       => $isReady
        ];

        return view('perhitungan/index', $data);
    }

    public function hitung()
    {
        // Panggil service untuk menjalankan algoritma
        $hasil = $this->sawService->hitungSaw();

        if (!$hasil) {
            return redirect()->back()->with('error', 'Gagal menjalankan perhitungan. Pastikan data master telah lengkap.');
        }

        // Simpan seluruh data intermediate (matriks dll) ke dalam session
        session()->setFlashdata('spk_hasil', $hasil);

        return redirect()->to('/perhitungan/hasil?history_id=' . $hasil['history_id']);
    }

    public function hasil()
    {
        $history_id = $this->request->getGet('history_id');
        $hasil_spk  = session()->getFlashdata('spk_hasil');

        if (!$hasil_spk || !$history_id) {
            return redirect()->to('/perhitungan')->with('error', 'Sesi perhitungan tidak ditemukan atau telah kedaluwarsa. Silakan jalankan ulang.');
        }

        $detailDB = $this->sawService->getDetailPerhitungan($history_id);

        if (!$detailDB) {
            return redirect()->to('/perhitungan')->with('error', 'Data riwayat perhitungan tidak ditemukan di database.');
        }

        // Membuat dictionary alternatif untuk kemudahan mapping nama di View
        $mapMinyak = [];
        foreach ($hasil_spk['minyak_goreng'] as $m) {
            $mapMinyak[$m['id']] = $m;
        }

        $data = [
            'title'               => 'Hasil Detail Perhitungan SAW',
            'history'             => $detailDB['history'],
            'rankingDB'           => $detailDB['ranking'],
            'matriks_awal'        => $hasil_spk['matriks_awal'],
            'matriks_normalisasi' => $hasil_spk['matriks_normalisasi'],
            'max_per_kriteria'    => $hasil_spk['max_per_kriteria'],
            'min_per_kriteria'    => $hasil_spk['min_per_kriteria'],
            'kriteria'            => $hasil_spk['kriteria'],
            'mapMinyak'           => $mapMinyak
        ];

        return view('perhitungan/hasil', $data);
    }
}