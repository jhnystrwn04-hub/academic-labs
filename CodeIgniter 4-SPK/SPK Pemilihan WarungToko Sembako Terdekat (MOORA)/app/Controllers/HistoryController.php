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
        // Pagination 10 per halaman, order by tanggal terbaru
        $historyData = $this->historyModel->orderBy('tanggal_hitung', 'DESC')->paginate(10);
        $pager = $this->historyModel->pager;

        // Looping untuk mencari entitas terbaik (Rank 1) di setiap history
        foreach ($historyData as &$h) {
            $best = $this->rankingModel->select('hasil_ranking.*, toko_sembako.nama_toko')
                        ->join('toko_sembako', 'toko_sembako.id = hasil_ranking.toko_id', 'inner')
                        ->where('history_id', $h['id'])
                        ->orderBy('ranking', 'ASC')
                        ->first();
            
            $h['terbaik']      = $best ? $best['nama_toko'] : '-';
            $h['skor_terbaik'] = $best ? $best['nilai_preferensi'] : '-';
        }

        $data = [
            'historyData' => $historyData,
            'pager'       => $pager
        ];

        return view('history/index', $data);
    }

    public function detail($id)
    {
        $history = $this->historyModel->find($id);

        if (!$history) {
            return redirect()->to('/history')->with('error', 'Data riwayat tidak ditemukan.');
        }

        // Ambil ranking lengkap untuk history_id ini
        $ranking = $this->rankingModel->getRankingByHistory($id);

        $data = [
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

        // Hapus history (Data di tabel hasil_ranking otomatis terhapus karena FK CASCADE)
        $this->historyModel->delete($id);

        return redirect()->to('/history')->with('success', 'Riwayat perhitungan berhasil dihapus.');
    }

    public function deleteAll()
    {
        // Menghapus semua data history beserta ranking-nya
        $this->historyModel->emptyTable();
        $this->rankingModel->emptyTable(); 
        
        // Reset Auto Increment (opsional, untuk MySQL)
        $db = \Config\Database::connect();
        $db->query("ALTER TABLE history_perhitungan AUTO_INCREMENT = 1");
        $db->query("ALTER TABLE hasil_ranking AUTO_INCREMENT = 1");

        return redirect()->to('/history')->with('success', 'Semua riwayat perhitungan berhasil dikosongkan.');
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
            'ranking' => $ranking
        ];

        // Me-load view khusus untuk PDF
        $html = view('history/pdf', $data);

        // Konfigurasi Dompdf
        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'Helvetica');
        
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $filename = 'History_MOORA_' . $id . '_' . date('Ymd_His', strtotime($history['tanggal_hitung'])) . '.pdf';
        
        // Output file PDF ke browser (force download)
        $dompdf->stream($filename, ['Attachment' => true]);
    }
}
