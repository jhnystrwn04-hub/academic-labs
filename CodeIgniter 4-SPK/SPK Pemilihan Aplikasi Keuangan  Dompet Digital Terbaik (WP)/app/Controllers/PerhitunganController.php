<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\EcommerceModel;
use App\Models\KriteriaModel;
use App\Models\PenilaianModel;
use App\Services\WeightedProductService;

class PerhitunganController extends BaseController
{
    protected $ecommerceModel;
    protected $kriteriaModel;
    protected $penilaianModel;
    protected $wpService;

    public function __construct()
    {
        $this->ecommerceModel = new EcommerceModel();
        $this->kriteriaModel  = new KriteriaModel();
        $this->penilaianModel = new PenilaianModel();
        $this->wpService      = new WeightedProductService();
    }

    public function index()
    {
        $allEcommerce = $this->ecommerceModel->findAll();
        $totalEcommerce = count($allEcommerce);
        
        $jumlahLengkap = 0;
        foreach ($allEcommerce as $ec) {
            if ($this->penilaianModel->isEcommerceSudahDinilai($ec['id'])) {
                $jumlahLengkap++;
            }
        }

        $totalBobot = $this->kriteriaModel->getTotalBobot();
        $isBobotValid = (abs($totalBobot - 1.0) <= 0.0001);

        $isReady = ($totalEcommerce > 0) && ($jumlahLengkap === $totalEcommerce) && $isBobotValid;

        $data = [
            'title'          => 'Persiapan Perhitungan SPK (WP)',
            'totalEcommerce' => $totalEcommerce,
            'jumlahLengkap'  => $jumlahLengkap,
            'totalBobot'     => $totalBobot,
            'isBobotValid'   => $isBobotValid,
            'isReady'        => $isReady
        ];

        return view('perhitungan/index', $data);
    }

    public function hitung()
    {
        $hasil = $this->wpService->hitungWP();

        if (isset($hasil['error'])) {
            return redirect()->to('/perhitungan')->with('error', $hasil['error']);
        }

        return redirect()->to('/perhitungan/hasil?history_id=' . $hasil['history_id'])->with('success', 'Perhitungan berhasil dijalankan!');
    }

    public function hasil()
    {
        $history_id = $this->request->getGet('history_id');
        if (!$history_id) {
            return redirect()->to('/perhitungan')->with('error', 'ID History tidak ditemukan.');
        }

        $detail = $this->wpService->getDetailPerhitungan($history_id);
        if (!$detail) {
            return redirect()->to('/perhitungan')->with('error', 'Data history perhitungan tidak ditemukan.');
        }

        // Re-calculate intermediate data for view presentation
        $kriteriaList  = $this->kriteriaModel->orderBy('urutan', 'ASC')->findAll();
        $matriksAwal   = $this->penilaianModel->getMatriksKeputusan();
        
        // WP Intermediate steps manual build for view
        $totalBobot = 0;
        foreach($kriteriaList as $k) { $totalBobot += (float)$k['bobot']; }
        $bobotDiperbaiki = [];
        foreach($kriteriaList as $k) { $bobotDiperbaiki[$k['id']] = (float)$k['bobot'] / ($totalBobot ?: 1); }

        $vektorS = [];
        $totalS = 0;
        foreach ($matriksAwal as $ecommerceId => $nilaiKriteria) {
            $s_i = 1.0;
            foreach ($kriteriaList as $k) {
                $x_ij = isset($nilaiKriteria[$k['id']]) ? (float) $nilaiKriteria[$k['id']] : 1.0;
                $w_j  = $bobotDiperbaiki[$k['id']];
                if ($x_ij <= 0) $x_ij = 0.0001;
                $s_i *= (strtolower($k['jenis']) === 'benefit') ? pow($x_ij, $w_j) : pow($x_ij, -$w_j);
            }
            $vektorS[$ecommerceId] = $s_i;
            $totalS += $s_i;
        }

        $data = [
            'title'           => 'Hasil Perhitungan SPK (WP)',
            'history'         => $detail['history'],
            'ranking'         => $detail['ranking'],
            'kriteria'        => $kriteriaList,
            'matriksAwal'     => $matriksAwal,
            'bobotDiperbaiki' => $bobotDiperbaiki,
            'vektorS'         => $vektorS,
            'totalS'          => $totalS,
            'ecommerceList'   => $this->ecommerceModel->findAll()
        ];

        return view('perhitungan/hasil', $data);
    }
}
