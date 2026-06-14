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
        $this->historyModel      = new HistoryPerhitunganModel();
        $this->hasilRankingModel = new HasilRankingModel();
    }

    public function index()
    {
        // Ambil data history dengan pagination
        $histories = $this->historyModel->orderBy('tanggal_hitung', 'DESC')->paginate(10, 'history');
        
        // Ambil entitas terbaik (Rank 1) untuk setiap history
        foreach ($histories as &$h) {
            $rank1 = $this->hasilRankingModel->select('hasil_ranking.nilai_preferensi, pupuk.nama_pupuk')
                                             ->join('pupuk', 'pupuk.id = hasil_ranking.pupuk_id')
                                             ->where('history_id', $h['id'])
                                             ->where('ranking', 1)
                                             ->first();
            
            $h['terbaik'] = $rank1 ? $rank1['nama_pupuk'] : '-';
            $h['skor_terbaik'] = $rank1 ? $rank1['nilai_preferensi'] : 0;
        }

        $data = [
            'title'   => 'Riwayat Perhitungan WP',
            'history' => $histories,
            'pager'   => $this->historyModel->pager
        ];

        return view('history/index', $data);
    }

    public function detail($id)
    {
        $history = $this->historyModel->find($id);
        if (!$history) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Data history tidak ditemukan');
        }

        $ranking = $this->hasilRankingModel->select('hasil_ranking.*, pupuk.nama_pupuk, pupuk.kode_pupuk, pupuk.jenis_pupuk')
                                           ->join('pupuk', 'pupuk.id = hasil_ranking.pupuk_id')
                                           ->where('history_id', $id)
                                           ->orderBy('ranking', 'ASC')
                                           ->findAll();

        $data = [
            'title'   => 'Detail Riwayat WP #' . $id,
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

        // Cascade delete akan menghapus data di hasil_ranking secara otomatis jika DB diset cascade
        $this->historyModel->delete($id);
        return redirect()->to('/history')->with('success', 'Satu data riwayat berhasil dihapus.');
    }

    public function deleteAll()
    {
        // Hapus semua isi tabel history
        $this->historyModel->emptyTable('history_perhitungan');
        // Kosongkan juga tabel hasil ranking untuk kebersihan data
        $this->hasilRankingModel->emptyTable('hasil_ranking');

        return redirect()->to('/history')->with('success', 'Semua data riwayat perhitungan berhasil dihapus bersih.');
    }

    public function exportDetailPdf($id)
    {
        $history = $this->historyModel->find($id);
        if (!$history) {
            return redirect()->back()->with('error', 'Data riwayat tidak ditemukan.');
        }

        $ranking = $this->hasilRankingModel->select('hasil_ranking.*, pupuk.nama_pupuk, pupuk.kode_pupuk, pupuk.jenis_pupuk')
                                           ->join('pupuk', 'pupuk.id = hasil_ranking.pupuk_id')
                                           ->where('history_id', $id)
                                           ->orderBy('ranking', 'ASC')
                                           ->findAll();

        $html = '<!DOCTYPE html>
        <html lang="id">
        <head>
            <meta charset="UTF-8">
            <style>
                body { font-family: sans-serif; font-size: 12px; color: #333; }
                .text-center { text-align: center; }
                .title { color: #16a34a; margin-bottom: 5px; font-size: 18px;}
                .info-box { width: 100%; margin-bottom: 20px; }
                .info-box td { padding: 5px; }
                table.data { width: 100%; border-collapse: collapse; margin-top: 10px;}
                table.data th, table.data td { border: 1px solid #ddd; padding: 8px; text-align: center; }
                table.data th { background-color: #16a34a; color: #ffffff; }
                .text-left { text-align: left !important; }
                .rank-1 { background-color: #dcfce7; font-weight: bold; }
                .rank-2 { background-color: #f8fafc; font-weight: bold; }
                .rank-3 { background-color: #ffedd5; font-weight: bold; }
            </style>
        </head>
        <body>
            <div class="text-center" style="border-bottom: 2px solid #16a34a; margin-bottom: 20px; padding-bottom: 10px;">
                <h2 class="title">LAPORAN DETAIL RIWAYAT KEPUTUSAN</h2>
                <p style="margin: 0;">Metode: Weighted Product (WP)</p>
            </div>

            <table class="info-box">
                <tr>
                    <td width="20%"><strong>ID Riwayat</strong></td>
                    <td width="30%">: #' . $history['id'] . '</td>
                    <td width="20%"><strong>Jumlah Alternatif</strong></td>
                    <td width="30%">: ' . $history['jumlah_alternatif'] . ' Entitas</td>
                </tr>
                <tr>
                    <td><strong>Waktu Kalkulasi</strong></td>
                    <td>: ' . date('d F Y, H:i:s', strtotime($history['tanggal_hitung'])) . '</td>
                    <td><strong>Jumlah Kriteria</strong></td>
                    <td>: ' . $history['jumlah_kriteria'] . ' Kriteria</td>
                </tr>
            </table>

            <table class="data">
                <thead>
                    <tr>
                        <th width="10%">Rank</th>
                        <th width="20%">Kode Pupuk</th>
                        <th width="45%" class="text-left">Nama Pupuk</th>
                        <th width="25%">Nilai Preferensi (V)</th>
                    </tr>
                </thead>
                <tbody>';
        
        foreach ($ranking as $r) {
            $class = '';
            if ($r['ranking'] == 1) $class = 'rank-1';
            if ($r['ranking'] == 2) $class = 'rank-2';
            if ($r['ranking'] == 3) $class = 'rank-3';
            
            $html .= '<tr class="'.$class.'">
                <td>'.$r['ranking'].'</td>
                <td>'.$r['kode_pupuk'].'</td>
                <td class="text-left">'.$r['nama_pupuk'].'</td>
                <td>'.number_format($r['nilai_preferensi'], 6).'</td>
            </tr>';
        }

        $html .= '</tbody></table>
            <div style="margin-top: 40px; text-align: right;">
                <p>Tanjung Balai, ' . date('d F Y') . '</p><br><br><br>
                <p>_______________________</p>
            </div>
        </body>
        </html>';

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $filename = 'History_WP_' . $id . '_' . date('Ymd_His', strtotime($history['tanggal_hitung'])) . '.pdf';
        $dompdf->stream($filename, ["Attachment" => true]);
    }
}