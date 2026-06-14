<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\HistoryPerhitunganModel;
use App\Models\HasilRankingModel;
use App\Models\BerasModel;
use Dompdf\Dompdf;
use Dompdf\Options;

class HistoryController extends BaseController
{
    protected $historyModel;
    protected $hasilModel;
    protected $berasModel;

    public function __construct()
    {
        $this->historyModel = new HistoryPerhitunganModel();
        $this->hasilModel   = new HasilRankingModel();
        $this->berasModel   = new BerasModel();
    }

    /**
     * Menampilkan daftar riwayat perhitungan dengan paginasi
     */
    public function index()
    {
        // Ambil data history dengan paginasi
        $histories = $this->historyModel->orderBy('tanggal_hitung', 'DESC')->paginate(10, 'history');
        $pager     = $this->historyModel->pager;

        // Ambil data alternatif terbaik (Rank 1) untuk setiap history
        foreach ($histories as &$h) {
            $bestRank = $this->hasilModel->where('history_id', $h['id'])
                                         ->where('ranking', 1)
                                         ->first();
            
            if ($bestRank) {
                $beras = $this->berasModel->find($bestRank['beras_id']);
                $h['best_nama']  = $beras ? $beras['nama_beras'] : 'Data Terhapus';
                $h['best_kode']  = $beras ? $beras['kode_beras'] : '-';
                $h['best_nilai'] = $bestRank['nilai_preferensi'];
            } else {
                $h['best_nama']  = '-';
                $h['best_kode']  = '-';
                $h['best_nilai'] = 0;
            }
        }

        $data = [
            'title'     => 'Riwayat Perhitungan SAW',
            'histories' => $histories,
            'pager'     => $pager
        ];

        return view('history/index', $data);
    }

    /**
     * Menampilkan detail dari satu histori perhitungan spesifik
     */
    public function detail($id)
    {
        $history = $this->historyModel->find($id);
        
        if (!$history) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Riwayat perhitungan tidak ditemukan.');
        }

        $ranking = $this->hasilModel->getRankingByHistory($id);

        $data = [
            'title'   => 'Detail Riwayat Perhitungan',
            'history' => $history,
            'ranking' => $ranking
        ];

        return view('history/detail', $data);
    }

    /**
     * Menghapus satu riwayat perhitungan beserta data ranking-nya (Cascade)
     */
    public function delete($id)
    {
        $history = $this->historyModel->find($id);
        
        if (!$history) {
            return redirect()->to('/history')->with('error', 'Data riwayat tidak ditemukan.');
        }

        $this->historyModel->delete($id);
        
        return redirect()->to('/history')->with('success', 'Data riwayat perhitungan berhasil dihapus.');
    }

    /**
     * Mengosongkan seluruh tabel riwayat dan hasil ranking
     */
    public function deleteAll()
    {
        // Truncate atau delete semua data
        // Catatan: Model CI4 delete() tanpa parameter tidak diizinkan tanpa purge/where.
        $this->historyModel->emptyTable('history_perhitungan');
        $this->hasilModel->emptyTable('hasil_ranking');

        return redirect()->to('/history')->with('success', 'Seluruh riwayat perhitungan telah dibersihkan.');
    }

    /**
     * Mengekspor detail riwayat menjadi dokumen PDF menggunakan Dompdf
     */
    public function exportDetailPdf($id)
    {
        $history = $this->historyModel->find($id);
        
        if (!$history) {
            return redirect()->to('/history')->with('error', 'Data riwayat tidak ditemukan.');
        }

        $ranking = $this->hasilModel->getRankingByHistory($id);

        $html = '
        <!DOCTYPE html>
        <html lang="id">
        <head>
            <meta charset="UTF-8">
            <title>Detail History SPK</title>
            <style>
                body { font-family: sans-serif; font-size: 12px; color: #333; }
                .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #4f46e5; padding-bottom: 10px; }
                .header h2 { margin: 0; color: #4f46e5; font-size: 20px; text-transform: uppercase; }
                .info-table { width: 100%; margin-bottom: 20px; font-size: 11px; }
                .info-table td { padding: 4px 0; }
                .data-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
                .data-table th, .data-table td { border: 1px solid #ddd; padding: 8px; text-align: center; }
                .data-table th { background-color: #4f46e5; color: #ffffff; font-weight: bold; }
                .data-table .text-left { text-align: left; }
                .rank-1 { background-color: #fef3c7; font-weight: bold; }
            </style>
        </head>
        <body>
            <div class="header">
                <h2>Laporan Detail Histori SPK (SAW)</h2>
                <p>Sistem Pemilihan Merek Beras Terbaik</p>
            </div>
            
            <table class="info-table">
                <tr>
                    <td width="20%"><strong>ID Riwayat</strong></td>
                    <td width="30%">: #' . $history['id'] . '</td>
                    <td width="20%"><strong>Tgl Eksekusi</strong></td>
                    <td width="30%">: ' . date('d M Y, H:i', strtotime($history['tanggal_hitung'])) . '</td>
                </tr>
                <tr>
                    <td><strong>Jumlah Alternatif</strong></td>
                    <td>: ' . $history['jumlah_alternatif'] . ' Entitas</td>
                    <td><strong>Jumlah Kriteria</strong></td>
                    <td>: ' . $history['jumlah_kriteria'] . ' Kriteria</td>
                </tr>
            </table>

            <table class="data-table">
                <thead>
                    <tr>
                        <th width="10%">Ranking</th>
                        <th width="15%">Kode Beras</th>
                        <th width="50%" class="text-left">Nama Merek Beras</th>
                        <th width="25%">Nilai Preferensi</th>
                    </tr>
                </thead>
                <tbody>';

        foreach ($ranking as $rank) {
            $bgClass = ($rank['ranking'] == 1) ? 'class="rank-1"' : '';
            $html .= '<tr ' . $bgClass . '>
                        <td>' . $rank['ranking'] . '</td>
                        <td>' . esc($rank['kode_beras']) . '</td>
                        <td class="text-left">' . esc($rank['nama_beras']) . '</td>
                        <td>' . number_format($rank['nilai_preferensi'], 4) . '</td>
                      </tr>';
        }

        $html .= '
                </tbody>
            </table>
            
            <div style="font-size: 10px; text-align: right; color: #777; margin-top: 30px;">
                Dicetak oleh sistem pada ' . date('Y-m-d H:i:s') . '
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

        $filename = 'History_SAW_' . $history['id'] . '_' . date('Ymd', strtotime($history['tanggal_hitung'])) . '.pdf';
        
        $dompdf->stream($filename, ["Attachment" => true]);
        exit;
    }
}
