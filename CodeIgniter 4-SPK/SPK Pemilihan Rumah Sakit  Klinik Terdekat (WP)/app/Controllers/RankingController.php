<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\HasilRankingModel;
use App\Models\HistoryPerhitunganModel;
use App\Models\FaskesModel;

// Tambahkan namespace library export
use Dompdf\Dompdf;
use Dompdf\Options;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class RankingController extends BaseController
{
    protected $rankingModel;
    protected $historyModel;
    protected $faskesModel;

    public function __construct()
    {
        $this->rankingModel = new HasilRankingModel();
        $this->historyModel = new HistoryPerhitunganModel();
        $this->faskesModel = new FaskesModel();
    }

    public function index()
    {
        $lastHistory = $this->historyModel->orderBy('id', 'DESC')->first();
        if (!$lastHistory) {
            // Redirect ke halaman perhitungan jika belum ada riwayat
            return redirect()->to('/perhitungan')->with('info', 'Belum ada data perhitungan (Ranking). Silakan lakukan perhitungan terlebih dahulu.');
        }

        $rankingData = $this->rankingModel->getRankingByHistory($lastHistory['id']);
        
        // Mempersiapkan data relasi (faskes) ke array rankingData
        foreach ($rankingData as &$r) {
            $f = $this->faskesModel->find($r['faskes_id']);
            $r['faskes'] = $f;
            $r['kode_faskes'] = $f['kode_faskes'] ?? '-';
            $r['nama_faskes'] = $f['nama_faskes'] ?? '-';
            $r['status_bpjs'] = $f['status_bpjs'] ?? '-';
        }

        $totalAwal = count($rankingData);
        
        $q = $this->request->getGet('q');
        $statusBpjs = $this->request->getGet('status_bpjs');
        $sortBy = $this->request->getGet('sort_by') ?? 'ranking';

        if ($q) {
            $rankingData = array_filter($rankingData, function($item) use ($q) {
                return stripos($item['nama_faskes'], $q) !== false || stripos($item['kode_faskes'], $q) !== false;
            });
        }

        if ($statusBpjs && is_array($statusBpjs)) {
            $rankingData = array_filter($rankingData, function($item) use ($statusBpjs) {
                return in_array($item['status_bpjs'], $statusBpjs);
            });
        }

        if ($sortBy === 'nama_asc') {
            usort($rankingData, fn($a, $b) => strcmp($a['nama_faskes'], $b['nama_faskes']));
        } elseif ($sortBy === 'nama_desc') {
            usort($rankingData, fn($a, $b) => strcmp($b['nama_faskes'], $a['nama_faskes']));
        }

        $totalData = count($rankingData);

        $badgeFasilitasId = $rankingData[array_key_first($rankingData)]['faskes_id'] ?? null;
        $badgeNakesId = $rankingData[array_key_first($rankingData)]['faskes_id'] ?? null;
        $badgeJarakId = $rankingData[array_key_first($rankingData)]['faskes_id'] ?? null;

        $data = [
            'title'            => 'Hasil Rekomendasi Faskes',
            'history'          => $lastHistory,
            'rankingData'      => $rankingData,
            'totalAwal'        => $totalAwal,
            'totalData'        => $totalData,
            'badgeFasilitasId' => $badgeFasilitasId,
            'badgeNakesId'     => $badgeNakesId,
            'badgeJarakId'     => $badgeJarakId,
        ];

        return view('ranking/index', $data);
    }

    public function detail($id)
    {
        $faskes = $this->faskesModel->find($id);
        if (!$faskes) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        
        $data = [
            'title' => 'Detail Faskes: ' . $faskes['nama_faskes'],
            'faskes' => $faskes
        ];
        return view('ranking/detail', $data); // (atau view faskes/show jika detail ranking tak ada)
    }

    /**
     * Export hasil ranking terbaru ke format PDF
     */
    public function exportPdf()
    {
        $lastHistory = $this->historyModel->orderBy('id', 'DESC')->first();
        if (!$lastHistory) {
            return redirect()->to('/ranking')->with('error', 'Tidak ada data untuk diekspor.');
        }

        $ranking = $this->rankingModel->getRankingByHistory($lastHistory['id']);
        $tanggal = date('d M Y', strtotime($lastHistory['tanggal_hitung']));

        // Buat HTML Template
        $html = '
        <!DOCTYPE html>
        <html lang="id">
        <head>
            <meta charset="UTF-8">
            <title>Laporan Ranking SPK</title>
            <style>
                body { font-family: Helvetica, Arial, sans-serif; font-size: 12px; color: #333; }
                .header { text-align: center; margin-bottom: 20px; }
                .header h2 { margin: 0; color: #0ba360; font-size: 18px; text-transform: uppercase; }
                .header p { margin: 5px 0 0; color: #666; font-size: 12px; }
                table { width: 100%; border-collapse: collapse; margin-top: 15px; }
                th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                th { background-color: #0ba360; color: #ffffff; text-align: center; font-weight: bold; }
                .text-center { text-align: center; }
                .text-right { text-align: right; }
                .font-bold { font-weight: bold; }
            </style>
        </head>
        <body>
            <div class="header">
                <h2>Laporan Rekomendasi Fasilitas Kesehatan</h2>
                <p>Metode: Weighted Product (WP) | Tanggal Perhitungan: ' . $tanggal . '</p>
            </div>
            <table>
                <thead>
                    <tr>
                        <th width="10%">Ranking</th>
                        <th width="15%">Kode</th>
                        <th width="35%">Nama Fasilitas</th>
                        <th width="20%">Status Layanan</th>
                        <th width="20%">Nilai Preferensi (V)</th>
                    </tr>
                </thead>
                <tbody>';

        foreach ($ranking as $rank) {
            // Asumsi status BPJS digabung dari faskes_id jika join query di model sudah mengambilnya, 
            // atau menggunakan fallback string jika tidak di-load
            $statusBpjs = isset($rank['status_bpjs']) ? $rank['status_bpjs'] : 'Sesuai Data Master';
            
            $html .= '<tr>
                        <td class="text-center font-bold">#' . $rank['ranking'] . '</td>
                        <td class="text-center">' . esc($rank['kode_faskes']) . '</td>
                        <td class="font-bold">' . esc($rank['nama_faskes']) . '</td>
                        <td class="text-center">' . esc($statusBpjs) . '</td>
                        <td class="text-center font-bold">' . number_format($rank['nilai_preferensi'], 6) . '</td>
                      </tr>';
        }

        $html .= '
                </tbody>
            </table>
            <div style="margin-top: 30px; font-size: 10px; color: #999; text-align: right;">
                Dicetak pada: ' . date('d M Y H:i:s') . '
            </div>
        </body>
        </html>';

        // Inisialisasi Dompdf
        $options = new Options();
        $options->set('defaultFont', 'Helvetica');
        $dompdf = new Dompdf($options);
        
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $filename = "Ranking_WP_" . date('Ymd') . ".pdf";
        $dompdf->stream($filename, ["Attachment" => true]);
    }

    /**
     * Export hasil ranking terbaru ke format Excel (.xlsx)
     */
    public function exportExcel()
    {
        $lastHistory = $this->historyModel->orderBy('id', 'DESC')->first();
        if (!$lastHistory) {
            return redirect()->to('/ranking')->with('error', 'Tidak ada data untuk diekspor.');
        }

        $ranking = $this->rankingModel->getRankingByHistory($lastHistory['id']);
        $tanggal = date('d M Y', strtotime($lastHistory['tanggal_hitung']));

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Ranking WP');

        // Row 1: Judul Aplikasi
        $sheet->setCellValue('A1', 'LAPORAN REKOMENDASI FASILITAS KESEHATAN');
        $sheet->mergeCells('A1:E1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Row 2: Info Metode & Tanggal
        $sheet->setCellValue('A2', 'Metode: Weighted Product (WP) | Tanggal Perhitungan: ' . $tanggal);
        $sheet->mergeCells('A2:E2');
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Row 4: Header Tabel
        $headers = ['A4' => 'Ranking', 'B4' => 'Kode', 'C4' => 'Nama Fasilitas', 'D4' => 'Status Layanan', 'E4' => 'Nilai Preferensi (V)'];
        foreach ($headers as $cell => $val) {
            $sheet->setCellValue($cell, $val);
        }

        // Styling Header Tabel (Bg Indigo, Teks Putih, Bold)
        $headerStyle = [
            'font' => ['bold' => true, 'color' => ['argb' => Color::COLOR_WHITE]],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF4F46E5']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]
        ];
        $sheet->getStyle('A4:E4')->applyFromArray($headerStyle);

        // Isi Data Ranking
        $row = 5;
        foreach ($ranking as $r) {
            $statusBpjs = isset($r['status_bpjs']) ? $r['status_bpjs'] : 'Sesuai Master';
            
            $sheet->setCellValue('A' . $row, $r['ranking']);
            $sheet->setCellValue('B' . $row, $r['kode_faskes']);
            $sheet->setCellValue('C' . $row, $r['nama_faskes']);
            $sheet->setCellValue('D' . $row, $statusBpjs);
            $sheet->setCellValue('E' . $row, number_format($r['nilai_preferensi'], 6));
            
            // Align center untuk beberapa kolom
            $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("B{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("D{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("E{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            
            $row++;
        }

        // Border untuk seluruh tabel data
        $dataStyle = ['borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]];
        $sheet->getStyle('A5:E' . ($row - 1))->applyFromArray($dataStyle);

        // Auto-size kolom
        foreach (range('A', 'E') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Freeze baris header
        $sheet->freezePane('A5');

        // Output ke Browser
        $filename = "Ranking_WP_" . date('Ymd') . ".xlsx";
        
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }
}