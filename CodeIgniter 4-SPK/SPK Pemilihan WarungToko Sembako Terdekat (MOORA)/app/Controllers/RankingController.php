<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\HistoryPerhitunganModel;
use App\Models\HasilRankingModel;
use App\Models\TokoSembakoModel;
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
    protected $rankingModel;
    protected $tokoModel;

    public function __construct()
    {
        $this->historyModel = new HistoryPerhitunganModel();
        $this->rankingModel = new HasilRankingModel();
        $this->tokoModel    = new TokoSembakoModel();
    }

    public function index()
    {
        // 1. Ambil history terakhir
        $historyTerakhir = $this->historyModel->orderBy('id', 'DESC')->first();

        $rankingData = [];
        $tokoData = [];
        
        $badgeValueId = null;
        $badgePilihanId = null;
        $badgeAlternatifId = null;

        if ($historyTerakhir) {
            $historyId = $historyTerakhir['id'];
            
            // 2. Ambil data ranking dari database
            $rawRanking = $this->rankingModel->getRankingByHistory($historyId);
            
            // 3. Ambil data full toko untuk di-map
            $allToko = $this->tokoModel->findAll();
            $tokoMap = [];
            foreach ($allToko as $toko) {
                $tokoMap[$toko['id']] = $toko;
            }

            // Gabungkan data ranking dengan data entitas
            foreach ($rawRanking as $r) {
                $tokoId = $r['toko_id'];
                if (isset($tokoMap[$tokoId])) {
                    $item = array_merge($r, $tokoMap[$tokoId]);
                    $rankingData[] = $item;
                }
            }

            // 4. PENENTUAN BADGE OTOMATIS SEBELUM FILTER
            if (count($rankingData) > 0) {
                // badgeValueId: Peringkat 1 (Yi Tertinggi)
                $badgeValueId = $rankingData[0]['toko_id'];
                
                // Mockup badge tambahan sesuai entitas (Toko Sembako)
                if (count($rankingData) > 1) {
                    $badgePilihanId = $rankingData[1]['toko_id']; // Peringkat 2
                }
                if (count($rankingData) > 2) {
                    $badgeAlternatifId = $rankingData[2]['toko_id']; // Peringkat 3
                }
            }
        }

        // 5. PENERAPAN FILTER DAN SORTING
        $q = $this->request->getGet('q');
        $sortBy = $this->request->getGet('sort_by') ?? 'ranking';

        if (!empty($q)) {
            $qLower = strtolower($q);
            $rankingData = array_filter($rankingData, function($item) use ($qLower) {
                return (strpos(strtolower($item['nama_toko']), $qLower) !== false) || 
                       (strpos(strtolower($item['alamat']), $qLower) !== false);
            });
        }

        // Sorting
        if ($sortBy === 'nama_asc') {
            usort($rankingData, function($a, $b) { return strcmp($a['nama_toko'], $b['nama_toko']); });
        } elseif ($sortBy === 'nama_desc') {
            usort($rankingData, function($a, $b) { return strcmp($b['nama_toko'], $a['nama_toko']); });
        } elseif ($sortBy === 'skor_terendah') {
            usort($rankingData, function($a, $b) { return $a['nilai_preferensi'] <=> $b['nilai_preferensi']; });
        } else {
            // Default sort by ranking (sudah urut dari query awal, tapi kita pastikan lagi)
            usort($rankingData, function($a, $b) { return $a['ranking'] <=> $b['ranking']; });
        }

        $data = [
            'history'           => $historyTerakhir,
            'rankingData'       => $rankingData,
            'totalData'         => count($rankingData),
            'badgeValueId'      => $badgeValueId,
            'badgePilihanId'    => $badgePilihanId,
            'badgeAlternatifId' => $badgeAlternatifId,
            'q'                 => $q,
            'sortBy'            => $sortBy
        ];

        return view('ranking/index', $data);
    }

    public function detail($id)
    {
        return redirect()->to('/toko_sembako/detail/' . $id);
    }

    public function exportPdf()
    {
        // 1. Ambil ranking terbaru
        $historyTerakhir = $this->historyModel->orderBy('id', 'DESC')->first();

        if (!$historyTerakhir) {
            return redirect()->to('/ranking')->with('error', 'Belum ada data perhitungan untuk diekspor.');
        }

        $rankingData = $this->rankingModel->getRankingByHistory($historyTerakhir['id']);
        $tanggalCetak = date('d F Y, H:i');
        $tanggalHitung = date('d F Y, H:i:s', strtotime($historyTerakhir['tanggal_hitung']));

        // 2. Bangun HTML template untuk PDF
        $html = '
        <!DOCTYPE html>
        <html lang="id">
        <head>
            <meta charset="UTF-8">
            <title>Laporan Ranking MOORA</title>
            <style>
                body { font-family: Helvetica, Arial, sans-serif; font-size: 12px; color: #222; margin: 20px; }
                .header { text-align: center; margin-bottom: 24px; border-bottom: 2px solid #4f46e5; padding-bottom: 12px; }
                .header h2 { margin: 0 0 4px 0; color: #4f46e5; font-size: 15px; text-transform: uppercase; letter-spacing: 1px; }
                .header p { margin: 3px 0; color: #555; font-size: 11px; }
                .meta-box { margin-bottom: 18px; background: #f8f9fa; border: 1px solid #ddd; padding: 10px 14px; border-radius: 4px; }
                .meta-box p { margin: 3px 0; font-size: 11px; }
                .meta-box strong { color: #4f46e5; }
                table { width: 100%; border-collapse: collapse; margin-top: 6px; }
                th { background-color: #4f46e5; color: #fff; padding: 8px; text-align: center; font-size: 11px; border: 1px solid #3730a3; }
                td { padding: 7px 8px; font-size: 11px; border: 1px solid #bbb; }
                tr:nth-child(even) { background-color: #f3f4f6; }
                .rank-1 { background-color: #fef3c7 !important; font-weight: bold; }
                .rank-2 { background-color: #e0e7ff !important; }
                .rank-3 { background-color: #ffedd5 !important; }
                .text-center { text-align: center; }
                .text-right { text-align: right; }
                .footer { position: fixed; bottom: -10px; left: 0; right: 0; text-align: center; font-size: 10px; color: #888; border-top: 1px solid #ccc; padding-top: 5px; }
            </style>
        </head>
        <body>
            <div class="header">
                <h2>Laporan Hasil Ranking — Metode MOORA</h2>
                <p>Sistem Pendukung Keputusan Pemilihan Toko Sembako Terdekat</p>
            </div>
            <div class="meta-box">
                <p><strong>Tanggal Perhitungan :</strong> ' . $tanggalHitung . ' WIB</p>
                <p><strong>Tanggal Dicetak &nbsp;&nbsp;&nbsp;:</strong> ' . $tanggalCetak . ' WIB</p>
                <p><strong>ID Riwayat &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:</strong> #HST-' . str_pad($historyTerakhir['id'], 5, '0', STR_PAD_LEFT) . '</p>
                <p><strong>Jumlah Alternatif &nbsp;:</strong> ' . $historyTerakhir['jumlah_alternatif'] . ' Toko Sembako</p>
                <p><strong>Jumlah Kriteria &nbsp;&nbsp;:</strong> ' . $historyTerakhir['jumlah_kriteria'] . ' Kriteria</p>
            </div>

            <h4 style="margin-bottom: 8px; color: #333; font-size: 13px;">Tabel Perangkingan Akhir Metode MOORA</h4>
            <table>
                <thead>
                    <tr>
                        <th width="6%">No</th>
                        <th width="12%">Kode</th>
                        <th width="42%">Nama Toko Sembako</th>
                        <th width="20%">Nilai Preferensi (V)</th>
                        <th width="10%">Ranking</th>
                    </tr>
                </thead>
                <tbody>';

        foreach ($rankingData as $i => $r) {
            $rowClass = '';
            if ($r['ranking'] == 1) $rowClass = 'rank-1';
            elseif ($r['ranking'] == 2) $rowClass = 'rank-2';
            elseif ($r['ranking'] == 3) $rowClass = 'rank-3';

            $html .= '
                    <tr class="' . $rowClass . '">
                        <td class="text-center">' . ($i + 1) . '</td>
                        <td class="text-center">' . htmlspecialchars($r['kode_toko']) . '</td>
                        <td>' . htmlspecialchars($r['nama_toko']) . '</td>
                        <td class="text-center">' . number_format((float)$r['nilai_preferensi'], 6) . '</td>
                        <td class="text-center"><strong>' . $r['ranking'] . '</strong></td>
                    </tr>';
        }

        $html .= '
                </tbody>
            </table>
            <div class="footer">
                Dicetak pada: ' . $tanggalCetak . ' WIB &nbsp;|&nbsp; Dokumen dihasilkan secara otomatis oleh Sistem SPK Toko Sembako
            </div>
        </body>
        </html>';

        // 3. Render PDF dengan Dompdf
        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'Helvetica');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $filename = 'ranking_MOORA_' . date('Ymd') . '.pdf';
        $dompdf->stream($filename, ['Attachment' => true]);
        exit;
    }

    public function exportExcel()
    {
        // 1. Ambil ranking terbaru
        $historyTerakhir = $this->historyModel->orderBy('id', 'DESC')->first();

        if (!$historyTerakhir) {
            return redirect()->to('/ranking')->with('error', 'Belum ada data perhitungan untuk diekspor.');
        }

        $rankingData = $this->rankingModel->getRankingByHistory($historyTerakhir['id']);
        $tanggalHitung = date('d/m/Y H:i', strtotime($historyTerakhir['tanggal_hitung']));
        $tanggalCetak  = date('d/m/Y H:i');

        // 2. Buat Spreadsheet
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Ranking MOORA');

        // --- ROW 1: Judul (Merged, Bold, Ukuran 14) ---
        $sheet->mergeCells('A1:E1');
        $sheet->setCellValue('A1', 'SPK Pemilihan Toko Sembako Terdekat — Metode MOORA');
        $sheet->getStyle('A1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 14, 'color' => ['argb' => 'FF4F46E5']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(28);

        // --- ROW 2: Sub-info Metode + Tanggal ---
        $sheet->mergeCells('A2:E2');
        $sheet->setCellValue('A2', 'Metode: MOORA | Tgl Hitung: ' . $tanggalHitung . ' | Dicetak: ' . $tanggalCetak);
        $sheet->getStyle('A2')->applyFromArray([
            'font' => ['italic' => true, 'size' => 10, 'color' => ['argb' => 'FF555555']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);
        $sheet->getRowDimension(2)->setRowHeight(18);

        // --- ROW 3: Kosong ---
        $sheet->getRowDimension(3)->setRowHeight(8);

        // --- ROW 4: Header Tabel (Bold, Background Indigo, Teks Putih) ---
        $headers = ['No', 'Kode Toko', 'Nama Toko Sembako', 'Nilai Preferensi (V)', 'Ranking'];
        $cols    = ['A', 'B', 'C', 'D', 'E'];
        foreach ($headers as $i => $h) {
            $sheet->setCellValue($cols[$i] . '4', $h);
        }
        $sheet->getStyle('A4:E4')->applyFromArray([
            'font'      => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF'], 'size' => 11],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF4F46E5']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FF3730A3']]],
        ]);
        $sheet->getRowDimension(4)->setRowHeight(20);

        // --- ROW 5+: Data Ranking ---
        foreach ($rankingData as $i => $r) {
            $row = $i + 5;
            $sheet->setCellValue('A' . $row, $i + 1);
            $sheet->setCellValue('B' . $row, $r['kode_toko']);
            $sheet->setCellValue('C' . $row, $r['nama_toko']);
            $sheet->setCellValue('D' . $row, (float) $r['nilai_preferensi']);
            $sheet->setCellValue('E' . $row, (int) $r['ranking']);

            // Warna baris khusus rank 1, 2, 3
            $bgColor = 'FFFFFFFF';
            if ($r['ranking'] == 1) $bgColor = 'FFFEF3C7'; // emas
            elseif ($r['ranking'] == 2) $bgColor = 'FFE0E7FF'; // biru muda
            elseif ($r['ranking'] == 3) $bgColor = 'FFFFEDD5'; // oranye muda

            $sheet->getStyle('A' . $row . ':E' . $row)->applyFromArray([
                'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => $bgColor]],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FFCCCCCC']]],
            ]);

            // Kolom Nama (C) rata kiri
            $sheet->getStyle('C' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);

            // Format desimal 6 angka untuk Nilai Preferensi
            $sheet->getStyle('D' . $row)->getNumberFormat()->setFormatCode('0.000000');
            $sheet->getRowDimension($row)->setRowHeight(16);
        }

        // --- Auto-size kolom ---
        foreach ($cols as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        // Kolom C minimal lebih lebar untuk nama panjang
        $sheet->getColumnDimension('C')->setWidth(40);

        // --- Freeze row 4 (header) ---
        $sheet->freezePane('A5');

        // --- Output ke browser ---
        $filename = 'ranking_MOORA_' . date('Ymd') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }
}
