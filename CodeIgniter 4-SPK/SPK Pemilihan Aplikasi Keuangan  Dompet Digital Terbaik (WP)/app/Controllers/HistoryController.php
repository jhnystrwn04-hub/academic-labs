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
    protected $hasilRankingModel;

    public function __construct()
    {
        $this->historyModel = new HistoryPerhitunganModel();
        $this->hasilRankingModel = new HasilRankingModel();
    }

    public function index()
    {
        $historyList = $this->historyModel->orderBy('tanggal_hitung', 'DESC')->paginate(10, 'history');

        // Ambil data entitas terbaik (Rank 1) untuk setiap history
        foreach ($historyList as &$h) {
            $rank1 = $this->hasilRankingModel
                ->select('hasil_ranking.nilai_preferensi, ecommerce.nama_ecommerce')
                ->join('ecommerce', 'ecommerce.id = hasil_ranking.ecommerce_id')
                ->where('history_id', $h['id'])
                ->where('ranking', 1)
                ->first();

            $h['terbaik_nama'] = $rank1 ? $rank1['nama_ecommerce'] : '-';
            $h['terbaik_skor'] = $rank1 ? $rank1['nilai_preferensi'] : '-';
        }

        $data = [
            'title'       => 'Riwayat Perhitungan WP',
            'historyList' => $historyList,
            'pager'       => $this->historyModel->pager
        ];

        return view('history/index', $data);
    }

    public function detail($id)
    {
        $history = $this->historyModel->find($id);
        if (!$history) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

        $ranking = $this->hasilRankingModel->getRankingByHistory($id);

        $data = [
            'title'   => 'Detail History Perhitungan',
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

        // Cascade delete otomatis menghapus data di tabel hasil_ranking
        $this->historyModel->delete($id);

        return redirect()->to('/history')->with('success', 'Data riwayat perhitungan berhasil dihapus.');
    }

    public function deleteAll()
    {
        // Mengosongkan tabel history_perhitungan (dan hasil_ranking via cascade)
        $this->historyModel->emptyTable('history_perhitungan');
        
        return redirect()->to('/history')->with('success', 'Semua riwayat perhitungan berhasil dihapus.');
    }

    public function exportDetailPdf($id)
    {
        $history = $this->historyModel->find($id);
        if (!$history) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $ranking = $this->hasilRankingModel->getRankingByHistory($id);

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $dompdf = new Dompdf($options);

        $html = '
        <!DOCTYPE html>
        <html lang="id">
        <head>
            <meta charset="UTF-8">
            <title>Detail History SPK - WP</title>
            <style>
                body { font-family: "Helvetica Neue", Helvetica, Arial, sans-serif; font-size: 12px; color: #333; }
                .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #4f46e5; padding-bottom: 10px; }
                .header h2 { margin: 0; color: #4f46e5; text-transform: uppercase; }
                .header p { margin: 5px 0 0 0; color: #666; }
                .info-table { width: 100%; margin-bottom: 20px; }
                .info-table td { padding: 5px; }
                .data-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
                .data-table th, .data-table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                .data-table th { background-color: #4f46e5; color: #ffffff; text-align: center; }
                .text-center { text-align: center; }
                .font-bold { font-weight: bold; }
                .footer { margin-top: 30px; font-size: 10px; color: #999; text-align: right; font-style: italic; }
            </style>
        </head>
        <body>
            <div class="header">
                <h2>Laporan Riwayat SPK Dompet Digital</h2>
                <p>Metode: Weighted Product (WP)</p>
            </div>
            
            <table class="info-table">
                <tr>
                    <td width="20%" class="font-bold">Tanggal Hitung</td>
                    <td width="30%">: ' . date('d M Y H:i:s', strtotime($history['tanggal_hitung'])) . '</td>
                    <td width="20%" class="font-bold">ID History</td>
                    <td width="30%">: #' . str_pad($history['id'], 4, '0', STR_PAD_LEFT) . '</td>
                </tr>
                <tr>
                    <td class="font-bold">Total Alternatif</td>
                    <td>: ' . $history['jumlah_alternatif'] . ' Dompet Digital</td>
                    <td class="font-bold">Total Kriteria</td>
                    <td>: ' . $history['jumlah_kriteria'] . ' Kriteria</td>
                </tr>
            </table>

            <table class="data-table">
                <thead>
                    <tr>
                        <th width="10%">Rank</th>
                        <th width="15%">Kode</th>
                        <th width="50%">Nama Dompet Digital</th>
                        <th width="25%">Skor Preferensi (V)</th>
                    </tr>
                </thead>
                <tbody>';
        
        foreach ($ranking as $r) {
            $html .= '
                    <tr>
                        <td class="text-center font-bold">' . $r['ranking'] . '</td>
                        <td class="text-center">' . $r['kode_ecommerce'] . '</td>
                        <td>' . $r['nama_ecommerce'] . '</td>
                        <td class="text-center font-bold">' . number_format($r['nilai_preferensi'], 4) . '</td>
                    </tr>';
        }

        $html .= '
                </tbody>
            </table>
            
            <div class="footer">
                Diunduh pada: ' . date('d/m/Y H:i:s') . ' oleh Administrator
            </div>
        </body>
        </html>';

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        
        $filename = 'history_WP_' . $history['id'] . '_' . date('Ymd_His', strtotime($history['tanggal_hitung'])) . '.pdf';
        $dompdf->stream($filename, ["Attachment" => true]);
    }
}
