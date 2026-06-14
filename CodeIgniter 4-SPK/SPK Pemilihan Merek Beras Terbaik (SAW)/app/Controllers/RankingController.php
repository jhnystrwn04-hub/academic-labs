<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\HistoryPerhitunganModel;
use App\Models\HasilRankingModel;
use App\Models\BerasModel;
use Dompdf\Dompdf;
use Dompdf\Options;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class RankingController extends BaseController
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
     * Menampilkan halaman ranking utama dengan filter dan pencarian
     */
    public function index()
    {
        $latestHistory = $this->historyModel->orderBy('id', 'DESC')->first();
        
        $dataRanking = [];
        $badgeValueId = null;
        $badgeHargaId = null;
        
        // Data master untuk opsi filter
        $listJenisBeras = [];
        
        if ($latestHistory) {
            $rawRanking = $this->hasilModel->getRankingByHistory($latestHistory['id']);
            
            // 1. Ambil data entitas penuh dan hitung Badge Otomatis SEBELUM filter
            $bestValueScore = -1;
            $cheapestPrice  = PHP_INT_MAX;

            foreach ($rawRanking as $row) {
                $beras = $this->berasModel->find($row['beras_id']);
                if ($beras) {
                    $item = array_merge($beras, $row); // Gabungkan data beras & data ranking
                    $dataRanking[] = $item;

                    // Kumpulkan unik jenis beras untuk filter select
                    if (!in_array($beras['jenis_beras'], $listJenisBeras)) {
                        $listJenisBeras[] = $beras['jenis_beras'];
                    }

                    // Logika Badge: Value Terbaik (Skor per Harga)
                    // Menghindari division by zero
                    $harga = (float) $beras['harga_per_kg'];
                    if ($harga > 0) {
                        $valueScore = ((float) $row['nilai_preferensi']) / $harga;
                        if ($valueScore > $bestValueScore) {
                            $bestValueScore = $valueScore;
                            $badgeValueId = $row['beras_id'];
                        }
                    }

                    // Logika Badge: Termurah
                    if ($harga > 0 && $harga < $cheapestPrice) {
                        $cheapestPrice = $harga;
                        $badgeHargaId = $row['beras_id'];
                    }
                }
            }

            // 2. Terapkan Filter dari GET Parameter
            $filterJenis   = $this->request->getGet('jenis') ?? []; // Array checkbox
            $filterMaxHarga= $this->request->getGet('max_harga');
            $sortBy        = $this->request->getGet('sort_by') ?? 'ranking';

            // Proses Filter
            $filteredData = [];
            foreach ($dataRanking as $item) {
                $passJenis = empty($filterJenis) || in_array($item['jenis_beras'], $filterJenis);
                $passHarga = empty($filterMaxHarga) || $item['harga_per_kg'] <= $filterMaxHarga;

                if ($passJenis && $passHarga) {
                    $filteredData[] = $item;
                }
            }

            // Proses Sorting
            usort($filteredData, function($a, $b) use ($sortBy) {
                if ($sortBy == 'harga_asc') return $a['harga_per_kg'] <=> $b['harga_per_kg'];
                if ($sortBy == 'harga_desc') return $b['harga_per_kg'] <=> $a['harga_per_kg'];
                if ($sortBy == 'nama_asc') return strcmp($a['nama_beras'], $b['nama_beras']);
                // Default: ranking asc (nilai_preferensi desc)
                return $a['ranking'] <=> $b['ranking'];
            });

            $dataRanking = $filteredData;
        }

        $data = [
            'title'          => '🏆 Peringkat Beras Terbaik',
            'history'        => $latestHistory,
            'ranking'        => $dataRanking,
            'badgeValueId'   => $badgeValueId,
            'badgeHargaId'   => $badgeHargaId,
            'listJenisBeras' => $listJenisBeras,
            // Kembalikan filter ke view agar form tetap terisi
            'filterJenis'    => $this->request->getGet('jenis') ?? [],
            'filterMaxHarga' => $this->request->getGet('max_harga'),
            'sortBy'         => $this->request->getGet('sort_by') ?? 'ranking'
        ];

        return view('ranking/index', $data);
    }

    /**
     * Redirect melihat detail beras dari halaman ranking
     */
    public function detail($id)
    {
        return redirect()->to('/beras/detail/' . $id);
    }

    /**
     * Export PDF (Bisa menggunakan DOMPDF nantinya)
     */
    public function exportPdf()
    {
        $latestHistory = $this->historyModel->orderBy('id', 'DESC')->first();
        
        if (!$latestHistory) {
            return redirect()->back()->with('error', 'Belum ada data riwayat perhitungan untuk diekspor.');
        }

        $ranking = $this->hasilModel->getRankingByHistory($latestHistory['id']);

        // Persiapan Template HTML untuk PDF
        $html = '
        <!DOCTYPE html>
        <html lang="id">
        <head>
            <meta charset="UTF-8">
            <title>Laporan Ranking SPK</title>
            <style>
                body { font-family: sans-serif; font-size: 12px; color: #333; }
                .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #4f46e5; padding-bottom: 10px; }
                .header h2 { margin: 0; color: #4f46e5; font-size: 20px; text-transform: uppercase; }
                .header p { margin: 5px 0 0; color: #666; }
                table { width: 100%; border-collapse: collapse; margin-top: 15px; }
                th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
                th { background-color: #4f46e5; color: #ffffff; font-weight: bold; }
                .text-left { text-align: left; }
                .rank-1 { background-color: #fef3c7; font-weight: bold; }
                .footer { margin-top: 30px; font-size: 10px; text-align: right; color: #777; }
            </style>
        </head>
        <body>
            <div class="header">
                <h2>Laporan Hasil Perangkingan SPK</h2>
                <p>Metode: Simple Additive Weighting (SAW) | Tanggal Cetak: ' . date('d M Y') . '</p>
                <p>Total Alternatif: ' . $latestHistory['jumlah_alternatif'] . ' | Total Kriteria: ' . $latestHistory['jumlah_kriteria'] . '</p>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th width="10%">Ranking</th>
                        <th width="15%">Kode</th>
                        <th width="35%" class="text-left">Nama Merek Beras</th>
                        <th width="20%">Harga per Kemasan</th>
                        <th width="20%">Nilai Preferensi</th>
                    </tr>
                </thead>
                <tbody>';

        foreach ($ranking as $rank) {
            $beras = $this->berasModel->find($rank['beras_id']);
            $namaBeras = $beras ? $beras['nama_beras'] : $rank['nama_beras'];
            $harga = $beras ? 'Rp ' . number_format($beras['harga_per_kg'], 0, ',', '.') : '-';
            
            $bgClass = ($rank['ranking'] == 1) ? 'class="rank-1"' : '';
            
            $html .= '<tr ' . $bgClass . '>
                        <td>' . $rank['ranking'] . '</td>
                        <td>' . esc($rank['kode_beras']) . '</td>
                        <td class="text-left">' . esc($namaBeras) . '</td>
                        <td>' . $harga . '</td>
                        <td>' . number_format($rank['nilai_preferensi'], 4) . '</td>
                      </tr>';
        }

        $html .= '
                </tbody>
            </table>
            
            <div class="footer">
                Dicetak oleh Sistem Pendukung Keputusan pada ' . date('Y-m-d H:i:s') . '
            </div>
        </body>
        </html>';

        // Inisialisasi Dompdf
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $filename = 'Ranking_SAW_' . date('Ymd') . '.pdf';
        
        // Output PDF ke browser
        $dompdf->stream($filename, ["Attachment" => true]);
        exit;
    }

    /**
     * Export Ranking ke format Excel (XLSX)
     */
    public function exportExcel()
    {
        $latestHistory = $this->historyModel->orderBy('id', 'DESC')->first();
        
        if (!$latestHistory) {
            return redirect()->back()->with('error', 'Belum ada data riwayat perhitungan untuk diekspor.');
        }

        $ranking = $this->hasilModel->getRankingByHistory($latestHistory['id']);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Ranking SAW');

        // Row 1: Judul Aplikasi
        $sheet->mergeCells('A1:F1');
        $sheet->setCellValue('A1', 'LAPORAN HASIL PERANGKINGAN SPK');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Row 2: Informasi Metode & Tanggal
        $sheet->mergeCells('A2:F2');
        $sheet->setCellValue('A2', 'Metode: Simple Additive Weighting (SAW) | Tanggal Cetak: ' . date('d-m-Y H:i:s'));
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Row 4: Header Tabel
        $sheet->setCellValue('A4', 'Ranking');
        $sheet->setCellValue('B4', 'Kode Beras');
        $sheet->setCellValue('C4', 'Nama Merek Beras');
        $sheet->setCellValue('D4', 'Jenis Beras');
        $sheet->setCellValue('E4', 'Harga per Kemasan');
        $sheet->setCellValue('F4', 'Nilai Preferensi (V)');

        // Styling Header (Bg Indigo, Text White, Bold, Center)
        $headerStyle = [
            'font' => [
                'bold' => true,
                'color' => ['argb' => 'FFFFFFFF'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FF4F46E5'], // Indigo color
            ],
        ];
        $sheet->getStyle('A4:F4')->applyFromArray($headerStyle);

        // Freeze Row 4
        $sheet->freezePane('A5');

        // Row 5+: Data Ranking
        $row = 5;
        foreach ($ranking as $rank) {
            $beras = $this->berasModel->find($rank['beras_id']);
            
            $sheet->setCellValue('A' . $row, $rank['ranking']);
            $sheet->setCellValue('B' . $row, $rank['kode_beras']);
            $sheet->setCellValue('C' . $row, $beras ? $beras['nama_beras'] : $rank['nama_beras']);
            $sheet->setCellValue('D' . $row, $beras ? $beras['jenis_beras'] : '-');
            $sheet->setCellValue('E' . $row, $beras ? $beras['harga_per_kg'] : 0);
            $sheet->setCellValue('F' . $row, number_format($rank['nilai_preferensi'], 4));

            // Format Harga jadi Accounting / Rupiah
            $sheet->getStyle('E' . $row)->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('F' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            $row++;
        }

        // Auto-size kolom
        foreach (range('A', 'F') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Setup output XLSX
        $filename = 'Ranking_SAW_' . date('Ymd') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

}