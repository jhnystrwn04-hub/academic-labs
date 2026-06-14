<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\HistoryPerhitunganModel;
use App\Models\HasilRankingModel;
use App\Models\MinyakGorengModel;
use App\Models\PenilaianModel;
// Import Library PDF dan Excel
use Dompdf\Dompdf;
use Dompdf\Options;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class RankingController extends BaseController
{
    protected $historyModel;
    protected $rankingModel;
    protected $minyakModel;
    protected $penilaianModel;

    public function __construct()
    {
        $this->historyModel   = new HistoryPerhitunganModel();
        $this->rankingModel   = new HasilRankingModel();
        $this->minyakModel    = new MinyakGorengModel();
        $this->penilaianModel = new PenilaianModel();
    }

    public function index()
    {
        $lastHistory = $this->historyModel->orderBy('id', 'DESC')->first();
        $req = $this->request->getGet();
        
        $ranking = [];
        $totalData = 0;
        $badgeValueId = null;
        $badgeKolesterolId = null;

        if ($lastHistory) {
            $rawRanking = $this->rankingModel->getRankingByHistory($lastHistory['id']);
            
            // Enrich rawRanking dengan detail minyak goreng dan spesifikasi (penilaian)
            foreach ($rawRanking as &$r) {
                $r['detail'] = $this->minyakModel->find($r['minyak_goreng_id']);
                
                $penilaian = $this->penilaianModel->where('minyak_goreng_id', $r['minyak_goreng_id'])->findAll();
                $specs = [];
                foreach ($penilaian as $p) {
                    $specs[$p['kriteria_id']] = $p['nilai_asli'];
                }
                $r['specs'] = $specs;
            }
            unset($r);

            // Lakukan Filter (q, harga_max)
            $q = strtolower($req['q'] ?? '');
            $harga_max = $req['harga_max'] ?? '';
            
            foreach ($rawRanking as $r) {
                $nama = strtolower($r['detail']['nama_minyak'] ?? '');
                $kode = strtolower($r['detail']['kode_minyak'] ?? '');
                $harga = isset($r['specs'][1]) ? (float)$r['specs'][1] : 0; // Asumsi kriteria 1 = Harga
                
                $matchQ = empty($q) || strpos($nama, $q) !== false || strpos($kode, $q) !== false;
                $matchHarga = empty($harga_max) || $harga <= (float)$harga_max;
                
                if ($matchQ && $matchHarga) {
                    $ranking[] = $r;
                }
            }
            
            // Pengurutan
            $sortBy = $req['sort_by'] ?? 'ranking';
            usort($ranking, function($a, $b) use ($sortBy) {
                if ($sortBy == 'skor_terendah') return $a['nilai_preferensi'] <=> $b['nilai_preferensi'];
                if ($sortBy == 'nama_asc') return strcmp($a['detail']['nama_minyak'], $b['detail']['nama_minyak']);
                if ($sortBy == 'nama_desc') return strcmp($b['detail']['nama_minyak'], $a['detail']['nama_minyak']);
                // default 'ranking'
                return $b['nilai_preferensi'] <=> $a['nilai_preferensi'];
            });
            
            $totalData = count($ranking);
            
            // Badges
            // 1. Value Terbaik (Nilai tertinggi / Harga) - asumsikan spec[1] adalah harga
            $bestValueScore = -1;
            $bestKolesterol = PHP_INT_MAX;
            
            foreach ($rawRanking as $r) {
                $harga = isset($r['specs'][1]) && $r['specs'][1] > 0 ? $r['specs'][1] : 1;
                $valScore = $r['nilai_preferensi'] / $harga;
                if ($valScore > $bestValueScore) {
                    $bestValueScore = $valScore;
                    $badgeValueId = $r['minyak_goreng_id'];
                }
                
                // 2. Kolesterol Terendah - asumsikan spec[3] adalah Kolesterol
                if (isset($r['specs'][3])) {
                    $kol = (float)$r['specs'][3];
                    if ($kol < $bestKolesterol) {
                        $bestKolesterol = $kol;
                        $badgeKolesterolId = $r['minyak_goreng_id'];
                    }
                }
            }
        }

        $data = [
            'title'             => 'Hasil Ranking SPK',
            'history'           => $lastHistory,
            'ranking'           => $ranking,
            'totalData'         => $totalData,
            'req'               => $req,
            'badgeValueId'      => $badgeValueId,
            'badgeKolesterolId' => $badgeKolesterolId
        ];
        
        return view('ranking/index', $data);
    }

    public function detail($minyak_id)
    {
        $minyak = $this->minyakModel->find($minyak_id);
        if (!$minyak) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        
        $penilaian = $this->penilaianModel->getPenilaianLengkap($minyak_id);
        
        $data = [
            'title'     => 'Detail Minyak Goreng: ' . $minyak['nama_minyak'],
            'minyak'    => $minyak,
            'penilaian' => $penilaian
        ];
        
        return view('minyak_goreng/show', $data);
    }

    public function exportPdf()
    {
        $lastHistory = $this->historyModel->orderBy('id', 'DESC')->first();

        if (!$lastHistory) {
            return redirect()->back()->with('error', 'Belum ada data riwayat perhitungan untuk diekspor.');
        }

        $rawRanking = $this->rankingModel->getRankingByHistory($lastHistory['id']);
        
        $data = [
            'ranking' => $rawRanking,
            'history' => $lastHistory,
            'metode'  => 'SAW (Simple Additive Weighting)'
        ];

        // Load HTML template
        $html = view('ranking/pdf', $data);

        // Konfigurasi Dompdf
        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'Helvetica');
        
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $filename = "ranking_SAW_" . date('Ymd_His') . ".pdf";

        // Output ke browser (Attachment false = tampilkan di browser, true = langsung download)
        $dompdf->stream($filename, ["Attachment" => true]);
        exit();
    }

    public function exportExcel()
    {
        $lastHistory = $this->historyModel->orderBy('id', 'DESC')->first();

        if (!$lastHistory) {
            return redirect()->back()->with('error', 'Belum ada data riwayat perhitungan untuk diekspor.');
        }

        $rawRanking = $this->rankingModel->getRankingByHistory($lastHistory['id']);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Ranking SAW');

        // Row 1: Judul Aplikasi
        $sheet->mergeCells('A1:E1');
        $sheet->setCellValue('A1', 'LAPORAN HASIL PERANGKINGAN SPK');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Row 2: Info Metode & Tanggal
        $sheet->mergeCells('A2:E2');
        $sheet->setCellValue('A2', 'Metode: SAW (Simple Additive Weighting) | Tanggal Perhitungan: ' . date('d/m/Y H:i', strtotime($lastHistory['tanggal_hitung'])));
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(11);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Row 4: Header Tabel
        $sheet->setCellValue('A4', 'Peringkat');
        $sheet->setCellValue('B4', 'Kode Merek');
        $sheet->setCellValue('C4', 'Nama Minyak Goreng');
        $sheet->setCellValue('D4', 'Nilai Preferensi (V)');
        $sheet->setCellValue('E4', 'Kategori');

        // Styling Header (Indigo Background, White Text)
        $headerStyle = [
            'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['argb' => 'FF4F46E5']],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER
            ]
        ];
        $sheet->getStyle('A4:E4')->applyFromArray($headerStyle);
        $sheet->getRowDimension(4)->setRowHeight(25);

        // Freeze baris header
        $sheet->freezePane('A5');

        // Row 5+: Populate Data
        $row = 5;
        foreach ($rawRanking as $r) {
            $kategori = 'Tidak Layak';
            if ($r['nilai_preferensi'] >= 0.8) $kategori = 'Sangat Layak';
            elseif ($r['nilai_preferensi'] >= 0.6) $kategori = 'Layak';
            elseif ($r['nilai_preferensi'] >= 0.4) $kategori = 'Dipertimbangkan';

            $sheet->setCellValue('A' . $row, $r['ranking']);
            $sheet->setCellValue('B' . $row, $r['kode_minyak']);
            $sheet->setCellValue('C' . $row, $r['nama_minyak']);
            $sheet->setCellValue('D' . $row, number_format($r['nilai_preferensi'], 4));
            $sheet->setCellValue('E' . $row, $kategori);

            // Alignment data kolom
            $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('B' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('D' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('E' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            $row++;
        }

        // Auto-size kolom
        foreach (range('A', 'E') as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }

        // Output file
        $filename = "ranking_SAW_" . date('Ymd_His') . ".xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit();
    }
}