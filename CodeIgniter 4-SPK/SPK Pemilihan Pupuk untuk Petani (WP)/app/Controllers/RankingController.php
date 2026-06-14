<?php

namespace App\Controllers;

use App\Models\HistoryPerhitunganModel;
use App\Models\HasilRankingModel;
use App\Models\PupukModel;
use App\Models\PenilaianModel;
use Dompdf\Dompdf;
use Dompdf\Options;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

class RankingController extends BaseController
{
    protected $historyModel;
    protected $hasilRankingModel;
    protected $pupukModel;
    protected $penilaianModel;

    public function __construct()
    {
        $this->historyModel      = new HistoryPerhitunganModel();
        $this->hasilRankingModel = new HasilRankingModel();
        $this->pupukModel        = new PupukModel();
        $this->penilaianModel    = new PenilaianModel();
    }

    public function index()
    {
        // 1. Ambil History Terakhir
        $latestHistory = $this->historyModel->orderBy('id', 'DESC')->first();
        
        $rankingData = [];
        $badges = [
            'value_id'    => null,
            'produksi_id' => null,
            'panen_id'    => null,
        ];
        $totalData = 0;

        // Ambil list unik jenis pupuk untuk filter dropdown
        $listJenis = $this->pupukModel->select('jenis_pupuk')->distinct()->findAll();

        if ($latestHistory) {
            // Ambil data ranking gabung dengan entitas
            $rawRanking = $this->hasilRankingModel->select('hasil_ranking.*, pupuk.nama_pupuk, pupuk.kode_pupuk, pupuk.jenis_pupuk, pupuk.deskripsi, pupuk.gambar')
                                                  ->join('pupuk', 'pupuk.id = hasil_ranking.pupuk_id')
                                                  ->where('history_id', $latestHistory['id'])
                                                  ->orderBy('ranking', 'ASC')
                                                  ->findAll();

            if (!empty($rawRanking)) {
                // --- PENGHITUNGAN BADGE OTOMATIS SEBELUM FILTER ---
                // a. Badge Value (Asumsi: Nilai preferensi terbaik di luar rank 1, atau sekadar rank 1)
                $badges['value_id'] = $rawRanking[0]['pupuk_id']; // Rank 1 otomatis best value

                // b. Badge Produksi Tertinggi (Kriteria C5 - id: 5)
                // c. Badge Masa Panen Tercepat (Kriteria C1 - id: 1)
                $penilaian = $this->penilaianModel->findAll();
                $maxProduksi = -1;
                $maxPanen = -1;

                foreach ($penilaian as $p) {
                    if ($p['kriteria_id'] == 5 && $p['nilai_konversi'] > $maxProduksi) {
                        $maxProduksi = $p['nilai_konversi'];
                        $badges['produksi_id'] = $p['pupuk_id'];
                    }
                    if ($p['kriteria_id'] == 1 && $p['nilai_konversi'] > $maxPanen) {
                        $maxPanen = $p['nilai_konversi'];
                        $badges['panen_id'] = $p['pupuk_id'];
                    }
                }

                // --- FILTERING GET PARAMETER ---
                $filterJenis = $this->request->getGet('jenis') ?? [];
                $sortBy      = $this->request->getGet('sort_by') ?? 'ranking';

                foreach ($rawRanking as $row) {
                    $passFilter = true;

                    // Filter Jenis Kategori
                    if (!empty($filterJenis) && !in_array($row['jenis_pupuk'], $filterJenis)) {
                        $passFilter = false;
                    }

                    if ($passFilter) {
                        $rankingData[] = $row;
                    }
                }

                // --- SORTING (Jika user memilih selain default ranking) ---
                if ($sortBy === 'nama_asc') {
                    usort($rankingData, function($a, $b) {
                        return strcmp($a['nama_pupuk'], $b['nama_pupuk']);
                    });
                } elseif ($sortBy === 'nilai_terendah') {
                    usort($rankingData, function($a, $b) {
                        return $a['nilai_preferensi'] <=> $b['nilai_preferensi'];
                    });
                }
                
                $totalData = count($rankingData);
            }
        }

        $data = [
            'title'        => 'Hasil Akhir Keputusan WP',
            'history'      => $latestHistory,
            'ranking'      => $rankingData,
            'badges'       => $badges,
            'list_jenis'   => $listJenis,
            'filter_jenis' => $this->request->getGet('jenis') ?? [],
            'sort_by'      => $this->request->getGet('sort_by') ?? 'ranking',
            'total_data'   => $totalData
        ];

        return view('ranking/index', $data);
    }

    public function detail($id)
    {
        return redirect()->to('/pupuk/detail/' . $id);
    }

    public function exportPdf()
    {
        $latestHistory = $this->historyModel->orderBy('id', 'DESC')->first();
        if (!$latestHistory) {
            return redirect()->back()->with('error', 'Tidak ada data untuk diexport.');
        }

        $ranking = $this->hasilRankingModel->select('hasil_ranking.*, pupuk.nama_pupuk, pupuk.kode_pupuk, pupuk.jenis_pupuk')
                                           ->join('pupuk', 'pupuk.id = hasil_ranking.pupuk_id')
                                           ->where('history_id', $latestHistory['id'])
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
                .subtitle { margin-top: 0; color: #666; margin-bottom: 20px; }
                table { width: 100%; border-collapse: collapse; margin-top: 15px; }
                th, td { border: 1px solid #ddd; padding: 8px; text-align: center; }
                th { background-color: #16a34a; color: #ffffff; }
                .text-left { text-align: left; }
                .rank-1 { background-color: #dcfce7; font-weight: bold; }
                .rank-2 { background-color: #f8fafc; font-weight: bold; }
                .rank-3 { background-color: #ffedd5; font-weight: bold; }
            </style>
        </head>
        <body>
            <div class="text-center">
                <h2 class="title">SISTEM PENDUKUNG KEPUTUSAN PEMILIHAN PUPUK</h2>
                <p class="subtitle">Metode: Weighted Product (WP) | Tanggal Cetak: ' . date('d M Y') . '</p>
            </div>
            <table>
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="15%">Kode Pupuk</th>
                        <th width="35%" class="text-left">Nama Pupuk</th>
                        <th width="15%">Jenis</th>
                        <th width="18%">Nilai Preferensi</th>
                        <th width="12%">Ranking</th>
                    </tr>
                </thead>
                <tbody>';
        
        $no = 1;
        foreach ($ranking as $r) {
            $class = '';
            if ($r['ranking'] == 1) $class = 'rank-1';
            if ($r['ranking'] == 2) $class = 'rank-2';
            if ($r['ranking'] == 3) $class = 'rank-3';
            
            $html .= '<tr class="'.$class.'">
                <td>'.$no++.'</td>
                <td>'.$r['kode_pupuk'].'</td>
                <td class="text-left">'.$r['nama_pupuk'].'</td>
                <td>'.$r['jenis_pupuk'].'</td>
                <td>'.number_format($r['nilai_preferensi'], 6).'</td>
                <td><strong>'.$r['ranking'].'</strong></td>
            </tr>';
        }

        $html .= '</tbody></table>
            <div style="margin-top: 40px; text-align: right;">
                <p>Mengetahui,</p><br><br><br>
                <p><strong>Administrator</strong></p>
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

        $filename = 'Ranking_WP_' . date('Ymd') . '.pdf';
        $dompdf->stream($filename, ["Attachment" => true]);
    }

    public function exportExcel()
    {
        $latestHistory = $this->historyModel->orderBy('id', 'DESC')->first();
        if (!$latestHistory) {
            return redirect()->back()->with('error', 'Tidak ada data untuk diexport.');
        }

        $ranking = $this->hasilRankingModel->select('hasil_ranking.*, pupuk.nama_pupuk, pupuk.kode_pupuk, pupuk.jenis_pupuk')
                                           ->join('pupuk', 'pupuk.id = hasil_ranking.pupuk_id')
                                           ->where('history_id', $latestHistory['id'])
                                           ->orderBy('ranking', 'ASC')
                                           ->findAll();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Ranking WP');

        // Row 1: Judul Aplikasi (Merged, Bold, Ukuran 14)
        $sheet->mergeCells('A1:F1');
        $sheet->setCellValue('A1', 'SISTEM PENDUKUNG KEPUTUSAN PEMILIHAN PUPUK');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Row 2: Metode & Tanggal
        $sheet->mergeCells('A2:F2');
        $sheet->setCellValue('A2', 'Metode: Weighted Product (WP) | Tanggal: ' . date('d-m-Y H:i'));
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Row 4: Header Tabel
        $headers = ['No', 'Ranking', 'Kode Pupuk', 'Nama Pupuk', 'Jenis Pupuk', 'Nilai Preferensi (V)'];
        $column = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($column . '4', $header);
            $column++;
        }

        // Style Header Tabel (Background Indigo, Teks Putih)
        $headerStyle = [
            'font' => [
                'bold' => true,
                'color' => ['argb' => 'FFFFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FF4F46E5'], // Indigo HEX
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                ],
            ],
        ];
        $sheet->getStyle('A4:F4')->applyFromArray($headerStyle);

        // Row 5+: Insert Data Ranking
        $row = 5;
        $no = 1;
        foreach ($ranking as $r) {
            $sheet->setCellValue('A' . $row, $no++);
            $sheet->setCellValue('B' . $row, $r['ranking']);
            $sheet->setCellValue('C' . $row, $r['kode_pupuk']);
            $sheet->setCellValue('D' . $row, $r['nama_pupuk']);
            $sheet->setCellValue('E' . $row, $r['jenis_pupuk']);
            $sheet->setCellValue('F' . $row, (float) $r['nilai_preferensi']);
            
            // Alignment tengah untuk kolom tertentu
            $sheet->getStyle('A'.$row.':C'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('E'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            
            $row++;
        }

        // Border untuk seluruh data
        $dataStyle = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                ],
            ],
        ];
        $sheet->getStyle('A5:F' . ($row - 1))->applyFromArray($dataStyle);

        // Auto-size kolom dan Freeze row 4
        foreach (range('A', 'F') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        $sheet->freezePane('A5');

        // Output ke Browser sebagai File Excel
        $writer = new Xlsx($spreadsheet);
        $filename = 'Ranking_WP_' . date('Ymd') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }
}