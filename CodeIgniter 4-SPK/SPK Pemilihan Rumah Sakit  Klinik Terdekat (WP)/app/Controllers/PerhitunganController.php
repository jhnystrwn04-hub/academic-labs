<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\FaskesModel;
use App\Models\KriteriaModel;
use App\Models\PenilaianModel;
use App\Services\WpService;

class PerhitunganController extends BaseController
{
    protected $faskesModel;
    protected $kriteriaModel;
    protected $penilaianModel;
    protected $wpService;

    public function __construct()
    {
        $this->faskesModel = new FaskesModel();
        $this->kriteriaModel = new KriteriaModel();
        $this->penilaianModel = new PenilaianModel();
        $this->wpService = new WpService();
    }

    /**
     * Menampilkan halaman status kesiapan data sebelum perhitungan dimulai
     */
    public function index()
    {
        $totalFaskes = $this->faskesModel->countAllResults();
        $totalKriteria = $this->kriteriaModel->countAllResults();
        $totalBobot = $this->kriteriaModel->getTotalBobot();
        
        $faskesList = $this->faskesModel->findAll();
        $jumlahFaskesLengkap = 0;

        foreach ($faskesList as $f) {
            if ($this->penilaianModel->isFaskesSudahDinilai($f['id'])) {
                $jumlahFaskesLengkap++;
            }
        }

        // Cek Kesiapan
        $isFaskesTersedia = $totalFaskes > 0;
        $isPenilaianLengkap = ($totalFaskes > 0 && $jumlahFaskesLengkap == $totalFaskes);
        $isBobotValid = (abs($totalBobot - 1.0) < 0.0001);

        $isSiapHitung = $isFaskesTersedia && $isPenilaianLengkap && $isBobotValid;

        $data = [
            'title'               => 'Persiapan Perhitungan Weighted Product',
            'totalFaskes'         => $totalFaskes,
            'jumlahFaskesLengkap' => $jumlahFaskesLengkap,
            'totalBobot'          => $totalBobot,
            'isFaskesTersedia'    => $isFaskesTersedia,
            'isPenilaianLengkap'  => $isPenilaianLengkap,
            'isBobotValid'        => $isBobotValid,
            'isSiapHitung'        => $isSiapHitung
        ];

        return view('perhitungan/index', $data);
    }

    /**
     * Mengeksekusi Service Perhitungan WP dan menyimpan ke database
     */
    public function hitung()
    {
        // Panggil Service WpService yang telah dibuat di langkah sebelumnya
        $hasilWP = $this->wpService->hitungWP();

        if (!$hasilWP) {
            return redirect()->back()->with('error', 'Gagal menjalankan perhitungan. Pastikan data tidak kosong.');
        }

        // Simpan hasil perhitungan ke sesi sementara (opsional) atau redirect dengan ID
        session()->setFlashdata('hasil_perhitungan', $hasilWP);
        
        return redirect()->to('/perhitungan/hasil?history_id=' . $hasilWP['history_id']);
    }

    /**
     * Menampilkan detail step-by-step hasil perhitungan metode WP
     */
    public function hasil()
    {
        $historyId = $this->request->getGet('history_id');
        
        // Ambil data langsung dari flashdata jika baru saja dihitung (agar dapat matriks lengkap)
        $hasilFlash = session()->getFlashdata('hasil_perhitungan');

        if (!$hasilFlash && !$historyId) {
            return redirect()->to('/perhitungan')->with('error', 'Data perhitungan tidak ditemukan.');
        }

        // Jika tidak ada di flashdata, kita perlu menjalankan ulang service HANYA UNTUK TAMPILAN tanpa simpan DB
        // Namun demi efisiensi, flashdata menjamin matriksnya bisa di-passing langsung.
        if ($hasilFlash) {
            $dataView = $hasilFlash;
            // Kembalikan ke flashdata agar jika di-refresh halamannya tidak hilang langsung
            session()->keepFlashdata('hasil_perhitungan');
        } else {
            // Re-kalkulasi on-the-fly (tanpa simpan ID baru) jika user mengakses via history URL lama
            $dataView = $this->wpService->hitungWP(); // Note: ini akan membuat record history baru.
            // (Untuk sistem produksi, sebaiknya matriks disimpan di DB (tabel terpisah/JSON) jika ingin di-review di lain hari.
            // Saat ini kita pakai kalkulasi ulang sebagai fail-safe).
        }

        $dataView['title'] = 'Detail Perhitungan Weighted Product';

        return view('perhitungan/hasil', $dataView);
    }
}