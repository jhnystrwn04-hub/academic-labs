<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\HistoryPerhitunganModel;
use App\Models\HasilRankingModel;
use App\Models\EcommerceModel;

use Dompdf\Dompdf;
use Dompdf\Options;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class RankingController extends BaseController
{
    protected $historyModel;
    protected $hasilRankingModel;
    protected $ecommerceModel;

    public function __construct()
    {
        $this->historyModel      = new HistoryPerhitunganModel();
        $this->hasilRankingModel = new HasilRankingModel();
        $this->ecommerceModel    = new EcommerceModel();
    }

    public function index()
    {
        // 1. Ambil history terakhir
        $lastHistory = $this->historyModel->orderBy('id', 'DESC')->first();
        
        $data = [
            'title'       => 'Hasil Akhir Ranking Dompet Digital (WP)',
            'lastHistory' => $lastHistory,
            'rankingData' => [],
            'totalData'   => 0
        ];

        if ($lastHistory) {
            // 2. Ambil ranking dari history tersebut
            $rawRanking = $this->hasilRankingModel->getRankingByHistory($lastHistory['id']);
            
            // 3. Mapping data Dompet Digital untuk mengambil detail spesifik
            $ecommerceList = $this->ecommerceModel->findAll();
            $ecommerceMap = [];
            foreach ($ecommerceList as $ec) {
                $ecommerceMap[$ec['id']] = $ec;
            }

            // 4. Kalkulasi Badge Otomatis SEBELUM Filter
            $badgeValueId = null;
            $badgeKolom1Id = null; // Contoh: Nama Dompet Digital Terpanjang (karena tidak ada kolom angka murni)
            $badgeKolom2Id = null; // Contoh: Deskripsi Terpanjang
            
            $maxValue = -1;
            $maxNameLen = -1;
            $maxDescLen = -1;

            $rankingFull = [];
            foreach ($rawRanking as $r) {
                $ec = $ecommerceMap[$r['ecommerce_id']] ?? null;
                if ($ec) {
                    $r['detail'] = $ec;
                    $rankingFull[] = $r;

                    // Logika Badge Value (Skor Tertinggi)
                    if ($r['nilai_preferensi'] > $maxValue) {
                        $maxValue = $r['nilai_preferensi'];
                        $badgeValueId = $r['ecommerce_id'];
                    }
                    // Logika Badge Kolom 1
                    if (strlen($ec['nama_ecommerce']) > $maxNameLen) {
                        $maxNameLen = strlen($ec['nama_ecommerce']);
                        $badgeKolom1Id = $r['ecommerce_id'];
                    }
                    // Logika Badge Kolom 2
                    if (strlen($ec['deskripsi']) > $maxDescLen) {
                        $maxDescLen = strlen($ec['deskripsi']);
                        $badgeKolom2Id = $r['ecommerce_id'];
                    }
                }
            }

            $data['badgeValueId']  = $badgeValueId;
            $data['badgeKolom1Id'] = $badgeKolom1Id;
            $data['badgeKolom2Id'] = $badgeKolom2Id;

            // 5. Menerapkan Filter dari GET Parameter
            $keyword = $this->request->getGet('q');
            $sortBy  = $this->request->getGet('sort_by') ?? 'ranking';

            // Filter Keyword
            if (!empty($keyword)) {
                $rankingFull = array_filter($rankingFull, function($item) use ($keyword) {
                    return stripos($item['detail']['nama_ecommerce'], $keyword) !== false || 
                           stripos($item['detail']['kode_ecommerce'], $keyword) !== false;
                });
            }

            // Sorting
            if ($sortBy === 'nama_asc') {
                usort($rankingFull, function($a, $b) {
                    return strcmp($a['detail']['nama_ecommerce'], $b['detail']['nama_ecommerce']);
                });
            } elseif ($sortBy === 'nama_desc') {
                usort($rankingFull, function($a, $b) {
                    return strcmp($b['detail']['nama_ecommerce'], $a['detail']['nama_ecommerce']);
                });
            } elseif ($sortBy === 'skor_asc') {
                usort($rankingFull, function($a, $b) {
                    return $a['nilai_preferensi'] <=> $b['nilai_preferensi'];
                });
            } else {
                // Default: ranking ASC (Terbaik di atas)
                usort($rankingFull, function($a, $b) {
                    return $a['ranking'] <=> $b['ranking'];
                });
            }

            $data['rankingData'] = $rankingFull;
            $data['totalData']   = count($rankingFull);
        }

        return view('ranking/index', $data);
    }

    public function detail($id)
    {
        return redirect()->to('/ecommerce/detail/' . $id);
    }

    public function exportPdf()
    {
        $lastHistory = $this->historyModel->orderBy('id', 'DESC')->first();
        if (!$lastHistory) {
            return redirect()->to('/ranking')->with('error', 'Belum ada data ranking untuk diexport.');
        }

        $ranking = $this->hasilRankingModel->getRankingByHistory($lastHistory['id']);

        // Konfigurasi Dompdf
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $dompdf = new Dompdf($options);

        // Render HTML
        $html = '
        <!DOCTYPE html>
        <html lang="id">
        <head>
            <meta charset="UTF-8">
            <title>Laporan Ranking SPK</title>
            <style>
                body { font-family: "Helvetica Neue", Helvetica, Arial, sans-serif; font-size: 12px; color: #333; }
                .header-title { text-align: center; font-size: 18px; font-weight: bold; color: #4f46e5; margin-bottom: 5px; text-transform: uppercase; }
                .header-subtitle { text-align: center; font-size: 12px; color: #666; margin-bottom: 20px; border-bottom: 2px solid #4f46e5; padding-bottom: 10px; }
                table { width: 100%; border-collapse: collapse; margin-top: 10px; }
                th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                th { background-color: #4f46e5; color: #ffffff; text-align: center; font-weight: bold; }
                .text-center { text-align: center; }
                .text-bold { font-weight: bold; }
                .footer { margin-top: 30px; font-size: 10px; color: #999; text-align: right; font-style: italic; }
            </style>
        </head>
        <body>
            <div class="header-title">Hasil Akhir Perangkingan Dompet Digital</div>
            <div class="header-subtitle">
                Metode: Weighted Product (WP) | Tanggal Perhitungan: ' . date('d F Y H:i', strtotime($lastHistory['tanggal_hitung'])) . '<br>
                Dicetak pada: ' . date('d F Y H:i') . '
            </div>

            <table>
                <thead>
                    <tr>
                        <th width="8%">No</th>
                        <th width="15%">Kode</th>
                        <th width="35%">Nama Dompet Digital</th>
                        <th width="27%">Website</th>
                        <th width="15%">Nilai (V)</th>
                    </tr>
                </thead>
                <tbody>';

        foreach ($ranking as $r) {
            $html .= '
                    <tr>
                        <td class="text-center text-bold">' . $r['ranking'] . '</td>
                        <td class="text-center">' . $r['kode_ecommerce'] . '</td>
                        <td>' . $r['nama_ecommerce'] . '</td>
                        <td>' . ($r['url_website'] ?: '-') . '</td>
                        <td class="text-center text-bold">' . number_format($r['nilai_preferensi'], 4) . '</td>
                    </tr>';
        }

        $html .= '
                </tbody>
            </table>
            <div class="footer">Dicetak otomatis oleh Sistem Pendukung Keputusan WP.</div>
        </body>
        </html>';

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $filename = 'ranking_WP_' . date('Ymd') . '.pdf';
        $dompdf->stream($filename, ["Attachment" => true]);
    }

    public function exportExcel()
    {
        $lastHistory = $this->historyModel->orderBy('id', 'DESC')->first();
        if (!$lastHistory) {
            return redirect()->to('/ranking')->with('error', 'Belum ada data ranking untuk diexport.');
        }

        $ranking = $this->hasilRankingModel->getRankingByHistory($lastHistory['id']);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Ranking WP');

        // Row 1: Judul Aplikasi
        $sheet->setCellValue('A1', 'HASIL AKHIR PERANGKINGAN DOMPET DIGITAL');
        $sheet->mergeCells('A1:E1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Row 2: Info Metode & Tanggal
        $sheet->setCellValue('A2', 'Metode: Weighted Product (WP) | Tanggal Perhitungan: ' . date('d/m/Y H:i', strtotime($lastHistory['tanggal_hitung'])));
        $sheet->mergeCells('A2:E2');
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Row 3: Kosong sebagai separator

        // Row 4: Header Tabel
        $headers = ['Ranking', 'Kode Dompet Digital', 'Nama Dompet Digital', 'Website', 'Nilai Preferensi'];
        $columnIndex = 1;
        foreach ($headers as $header) {
            $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($columnIndex);
            $sheet->setCellValue($columnLetter . '4', $header);
            $columnIndex++;
        }

        // Style Header Tabel (Bg Indigo, Teks Putih)
        $headerStyle = [
            'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['argb' => 'FF4F46E5']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
        ];
        $sheet->getStyle('A4:E4')->applyFromArray($headerStyle);

        // Freeze Row 4
        $sheet->freezePane('A5');

        // Row 5+: Data Ranking
        $row = 5;
        foreach ($ranking as $r) {
            $sheet->setCellValue('A' . $row, $r['ranking']);
            $sheet->setCellValue('B' . $row, $r['kode_ecommerce']);
            $sheet->setCellValue('C' . $row, $r['nama_ecommerce']);
            $sheet->setCellValue('D' . $row, $r['url_website']);
            $sheet->setCellValue('E' . $row, number_format($r['nilai_preferensi'], 4));

            // Style border untuk data
            $sheet->getStyle('A' . $row . ':E' . $row)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
            
            // Alignment center untuk kolom spesifik
            $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('B' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('E' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            $row++;
        }

        // Auto-size kolom
        foreach (range('A', 'E') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Output ke Browser
        $writer = new Xlsx($spreadsheet);
        $filename = 'ranking_WP_' . date('Ymd') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        
        $writer->save('php://output');
        exit();
    }
}
