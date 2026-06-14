<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\HistoryPerhitunganModel;
use App\Models\HasilRankingModel;
use Dompdf\Dompdf;
use Dompdf\Options;

class HistoryController extends BaseController
{
    protected $historyModel;
    protected $rankingModel;

    public function __construct()
    {
        $this->historyModel = new HistoryPerhitunganModel();
        $this->rankingModel = new HasilRankingModel();
    }

    public function index()
    {
        // Mengambil data history dengan pagination
        $historyData = $this->historyModel->orderBy('tanggal_hitung', 'DESC')->paginate(10, 'default');
        
        // Looping untuk mencari alternatif terbaik (Rank 1) pada setiap history
        foreach ($historyData as &$h) {
            $best = $this->rankingModel->select('hasil_ranking.nilai_preferensi, minyak_goreng.nama_minyak')
                ->join('minyak_goreng', 'minyak_goreng.id = hasil_ranking.minyak_goreng_id')
                ->where('hasil_ranking.history_id', $h['id'])
                ->where('hasil_ranking.ranking', 1)
                ->first();
                
            $h['best_nama'] = $best ? $best['nama_minyak'] : '-';
            $h['best_skor'] = $best ? $best['nilai_preferensi'] : 0;
        }

        $data = [
            'title'   => 'Riwayat Perhitungan SAW',
            'history' => $historyData,
            'pager'   => $this->historyModel->pager
        ];

        return view('history/index', $data);
    }

    public function detail($id)
    {
        $history = $this->historyModel->find($id);

        if (!$history) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Data riwayat tidak ditemukan.");
        }

        $ranking = $this->rankingModel->getRankingByHistory($id);

        $data = [
            'title'   => 'Detail Riwayat Perhitungan',
            'history' => $history,
            'ranking' => $ranking
        ];

        return view('history/detail', $data);
    }

    public function delete($id)
    {
        $history = $this->historyModel->find($id);
        
        if (!$history) {
            return redirect()->to('/history')->with('error', 'Data riwayat tidak ditemukan.');
        }

        // Penghapusan tabel history akan cascade otomatis menghapus hasil_ranking terkait 
        // berdasarkan rancangan migration sebelumnya
        $this->historyModel->delete($id);

        return redirect()->to('/history')->with('success', 'Data riwayat perhitungan berhasil dihapus.');
    }

    public function deleteAll()
    {
        // Menghapus semua data (mengosongkan tabel)
        $this->historyModel->emptyTable();
        // Tabel hasil_ranking akan kosong otomatis karena relasi foreign key ON DELETE CASCADE (jika didukung DB engine)
        // atau kita bisa kosongkan manual untuk memastikan:
        $this->rankingModel->emptyTable();

        return redirect()->to('/history')->with('success', 'Seluruh data riwayat perhitungan berhasil dibersihkan.');
    }

    public function exportDetailPdf($id)
    {
        $history = $this->historyModel->find($id);

        if (!$history) {
            return redirect()->to('/history')->with('error', 'Data riwayat tidak ditemukan.');
        }

        $ranking = $this->rankingModel->getRankingByHistory($id);

        $data = [
            'history' => $history,
            'ranking' => $ranking,
            'metode'  => 'SAW (Simple Additive Weighting)'
        ];

        // Kita gunakan view yang sama dengan export ranking utama untuk efisiensi
        $html = view('ranking/pdf', $data);

        $options = new \Dompdf\Options();
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'Helvetica');
        
        $dompdf = new \Dompdf\Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $tanggalFormat = date('Ymd_Hi', strtotime($history['tanggal_hitung']));
        $filename = "history_SAW_{$id}_{$tanggalFormat}.pdf";

        $dompdf->stream($filename, ["Attachment" => true]);
        exit();
    }
}