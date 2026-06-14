<?php

namespace App\Controllers;

use App\Models\ModelLokasi;
use Dompdf\Dompdf;
use Dompdf\Options;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;

class Lokasi extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new ModelLokasi();
    }

    // ----------------------------------------------------------------
    // index() — Daftar lokasi dengan search & paginasi
    // ----------------------------------------------------------------
    public function index()
    {
        $search = $this->request->getGet('search') ?? '';
        $lokasi = $this->model->searchData($search, 10);

        return view('v_template', [
            'judul'  => 'Data Toko Kelontong',
            'lokasi' => $lokasi,
            'pager'  => $this->model->pager,
            'search' => $search,
            'page'   => 'lokasi/v_data_lokasi',
        ]);
    }

    // ----------------------------------------------------------------
    // pemetaan() — Tampilkan semua lokasi di peta
    // ----------------------------------------------------------------
    public function pemetaan()
    {
        $lokasi = $this->model->getAllData();

        return view('v_template', [
            'judul'  => 'Pemetaan Toko Kelontong',
            'lokasi' => $lokasi,
            'page'   => 'lokasi/v_pemetaan',
        ]);
    }

    // ----------------------------------------------------------------
    // detail() — Tampilkan detail satu toko dengan navigasi Next/Prev
    // ----------------------------------------------------------------
    public function detail($id)
    {
        $data = $this->model->getDataById($id);

        if (!$data) {
            session()->setFlashdata('error', 'Data toko tidak ditemukan!');
            return redirect()->to(base_url('Lokasi'));
        }

        // Cari ID Next dan Prev dari semua data yang diurutkan DESC
        $allData = $this->model->getAllData();
        $prevId = null;
        $nextId = null;
        
        for ($i = 0; $i < count($allData); $i++) {
            if ($allData[$i]['id_lokasi'] == $id) {
                // Karena DESC, elemen ke i-1 adalah next_id (id lebih besar), elemen ke i+1 adalah prev_id (id lebih kecil)
                if (isset($allData[$i - 1])) {
                    $nextId = $allData[$i - 1]['id_lokasi'];
                }
                if (isset($allData[$i + 1])) {
                    $prevId = $allData[$i + 1]['id_lokasi'];
                }
                break;
            }
        }

        return view('v_template', [
            'judul'  => 'Detail Toko Kelontong',
            'lokasi' => $data,
            'prevId' => $prevId,
            'nextId' => $nextId,
            'page'   => 'lokasi/v_detail_lokasi',
        ]);
    }

    // ----------------------------------------------------------------
    // inputLokasi() — Tampilkan form tambah data
    // ----------------------------------------------------------------
    public function inputLokasi()
    {
        return view('v_template', [
            'judul'      => 'Tambah Toko Kelontong',
            'validation' => \Config\Services::validation(),
            'page'       => 'lokasi/v_input_lokasi',
        ]);
    }

    // ----------------------------------------------------------------
    // insertData() — Proses simpan data baru
    // ----------------------------------------------------------------
    public function insertData()
    {
        $rules = [
            'nama_lokasi'   => 'required',
            'alamat_lokasi' => 'required',
            'latitude'      => 'required',
            'longitude'     => 'required',
            'jam_buka'      => 'required',
            'no_telepon'    => 'required',
            'foto_lokasi'   => 'uploaded[foto_lokasi]'
                             . '|max_size[foto_lokasi,2048]'
                             . '|mime_in[foto_lokasi,image/jpg,image/jpeg,image/png]',
        ];

        if (!$this->validate($rules)) {
            return view('v_template', [
                'judul'      => 'Tambah Toko Kelontong',
                'validation' => $this->validator,
                'page'       => 'lokasi/v_input_lokasi',
            ]);
        }

        // Upload foto
        $foto    = $this->request->getFile('foto_lokasi');
        $namaFoto = $foto->getRandomName();
        $foto->move(FCPATH . 'foto', $namaFoto);

        $this->model->insert([
            'nama_lokasi'   => $this->request->getPost('nama_lokasi'),
            'alamat_lokasi' => $this->request->getPost('alamat_lokasi'),
            'latitude'      => $this->request->getPost('latitude'),
            'longitude'     => $this->request->getPost('longitude'),
            'jam_buka'      => $this->request->getPost('jam_buka'),
            'no_telepon'    => $this->request->getPost('no_telepon'),
            'foto_lokasi'   => $namaFoto,
        ]);

        session()->setFlashdata('success', 'Data berhasil ditambahkan!');
        return redirect()->to(base_url('Lokasi'));
    }

    // ----------------------------------------------------------------
    // editLokasi($id) — Tampilkan form edit data
    // ----------------------------------------------------------------
    public function editLokasi($id)
    {
        $data = $this->model->getDataById($id);

        if (!$data) {
            session()->setFlashdata('error', 'Data tidak ditemukan!');
            return redirect()->to(base_url('Lokasi'));
        }

        return view('v_template', [
            'judul'      => 'Edit Toko Kelontong',
            'lokasi'     => $data,
            'validation' => \Config\Services::validation(),
            'page'       => 'lokasi/v_edit_lokasi',
        ]);
    }

    // ----------------------------------------------------------------
    // updateData($id) — Proses update data
    // ----------------------------------------------------------------
    public function updateData($id)
    {
        $dataLama = $this->model->getDataById($id);

        if (!$dataLama) {
            session()->setFlashdata('error', 'Data tidak ditemukan!');
            return redirect()->to(base_url('Lokasi'));
        }

        // Validasi — foto tidak wajib saat update
        $rules = [
            'nama_lokasi'   => 'required',
            'alamat_lokasi' => 'required',
            'latitude'      => 'required',
            'longitude'     => 'required',
            'jam_buka'      => 'required',
            'no_telepon'    => 'required',
        ];

        $foto = $this->request->getFile('foto_lokasi');
        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            $rules['foto_lokasi'] = 'max_size[foto_lokasi,2048]'
                                  . '|mime_in[foto_lokasi,image/jpg,image/jpeg,image/png]';
        }

        if (!$this->validate($rules)) {
            return view('v_template', [
                'judul'      => 'Edit Toko Kelontong',
                'lokasi'     => $dataLama,
                'validation' => $this->validator,
                'page'       => 'lokasi/v_edit_lokasi',
            ]);
        }

        // Tentukan nama foto yang akan disimpan
        $namaFoto = $dataLama['foto_lokasi'];
        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            // Hapus foto lama jika bukan default
            if ($namaFoto !== 'default.jpg' && file_exists(FCPATH . 'foto/' . $namaFoto)) {
                unlink(FCPATH . 'foto/' . $namaFoto);
            }
            $namaFoto = $foto->getRandomName();
            $foto->move(FCPATH . 'foto', $namaFoto);
        }

        $this->model->update($id, [
            'nama_lokasi'   => $this->request->getPost('nama_lokasi'),
            'alamat_lokasi' => $this->request->getPost('alamat_lokasi'),
            'latitude'      => $this->request->getPost('latitude'),
            'longitude'     => $this->request->getPost('longitude'),
            'jam_buka'      => $this->request->getPost('jam_buka'),
            'no_telepon'    => $this->request->getPost('no_telepon'),
            'foto_lokasi'   => $namaFoto,
        ]);

        session()->setFlashdata('success', 'Data berhasil diperbarui!');
        return redirect()->to(base_url('Lokasi'));
    }

    // ----------------------------------------------------------------
    // deleteLokasi($id) — Hapus data
    // ----------------------------------------------------------------
    public function deleteLokasi($id)
    {
        $data = $this->model->getDataById($id);

        if ($data) {
            // Hapus foto jika bukan default
            if (isset($data['foto_lokasi'])
                && $data['foto_lokasi'] !== 'default.jpg'
                && file_exists(FCPATH . 'foto/' . $data['foto_lokasi'])
            ) {
                unlink(FCPATH . 'foto/' . $data['foto_lokasi']);
            }
            $this->model->delete($id);
            session()->setFlashdata('success', 'Data berhasil dihapus!');
        } else {
            session()->setFlashdata('error', 'Data tidak ditemukan!');
        }

        return redirect()->to(base_url('Lokasi'));
    }

    // ----------------------------------------------------------------
    // laporan() — Tampilkan halaman laporan
    // ----------------------------------------------------------------
    public function laporan()
    {
        $lokasi = $this->model->getAllData();

        return view('v_template', [
            'judul'  => 'Laporan Toko Kelontong',
            'lokasi' => $lokasi,
            'page'   => 'lokasi/v_laporan',
        ]);
    }

    // ----------------------------------------------------------------
    // exportPDF() — Export laporan ke PDF via Dompdf
    // ----------------------------------------------------------------
    public function exportPDF()
    {
        $lokasi = $this->model->getAllData();

        // Render view ke string HTML
        $html = view('lokasi/v_cetak_pdf', [
            'judul'  => 'Laporan Toko Kelontong',
            'lokasi' => $lokasi,
            'isPdf'  => true,
        ]);

        $options = new Options();
        $options->set('defaultFont', 'DejaVu Sans');
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        $namaFile = 'laporan_kelontong_' . date('Ymd') . '.pdf';
        $dompdf->stream($namaFile, ['Attachment' => true]);
    }

    // ----------------------------------------------------------------
    // searchAjax() — Live search, return JSON
    // ----------------------------------------------------------------
    public function searchAjax()
    {
        $q = trim($this->request->getGet('q') ?? '');
        if (strlen($q) < 2) {
            return $this->response->setJSON([]);
        }
        $results = $this->model->searchData($q, 6);
        // Return only needed fields
        $out = [];
        foreach ($results as $r) {
            $out[] = [
                'id_lokasi'    => $r['id_lokasi'],
                'nama_lokasi'  => $r['nama_lokasi'],
                'alamat_lokasi'=> $r['alamat_lokasi'],
                'jam_buka'     => $r['jam_buka'],
                'no_telepon'   => $r['no_telepon'],
                'latitude'     => $r['latitude'],
                'longitude'    => $r['longitude'],
            ];
        }
        return $this->response->setJSON($out);
    }

    // ----------------------------------------------------------------
    // exportExcel() — Export laporan ke Excel via PhpSpreadsheet (styled)
    // ----------------------------------------------------------------
    public function exportExcel()
    {
        $lokasi = $this->model->getAllData();

        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Kelontong');

        // ---- ROW 1: Title ----
        $sheet->mergeCells('A1:H1');
        $sheet->setCellValue('A1', 'LAPORAN DATA TOKO KELONTONG');
        $sheet->getStyle('A1')->applyFromArray([
            'font'      => ['bold' => true, 'size' => 14, 'color' => ['rgb' => 'FFFFFF']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1A9E5C']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(32);

        // ---- ROW 2: Subtitle ----
        $sheet->mergeCells('A2:H2');
        $sheet->setCellValue('A2', 'Wilayah Kisaran dan Tanjungbalai, Sumatera Utara — Dicetak: ' . date('d F Y, H:i') . ' WIB');
        $sheet->getStyle('A2')->applyFromArray([
            'font'      => ['italic' => true, 'size' => 10, 'color' => ['rgb' => 'FFFFFF']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '0D9488']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);
        $sheet->getRowDimension(2)->setRowHeight(20);

        // ---- ROW 3: Empty spacer ----
        $sheet->mergeCells('A3:H3');
        $sheet->getRowDimension(3)->setRowHeight(6);

        // ---- ROW 4: Column headers ----
        $headers = ['No', 'Nama Toko Kelontong', 'Alamat', 'Jam Buka', 'No. Telepon', 'Latitude', 'Longitude', 'Wilayah'];
        $colLetters = ['A','B','C','D','E','F','G','H'];
        foreach ($headers as $i => $hdr) {
            $sheet->setCellValue($colLetters[$i] . '4', $hdr);
        }
        $sheet->getStyle('A4:H4')->applyFromArray([
            'font'      => ['bold' => true, 'size' => 11, 'color' => ['rgb' => 'FFFFFF']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '147A46']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'FFFFFF']]],
        ]);
        $sheet->getRowDimension(4)->setRowHeight(22);

        // Freeze pane below headers
        $sheet->freezePane('A5');

        // ---- DATA ROWS ----
        $no  = 1;
        $row = 5;
        foreach ($lokasi as $item) {
            $wilayah = ($item['latitude'] > 2.97) ? 'Kisaran' : 'Tanjungbalai';
            $isEven  = ($no % 2 === 0);
            $bgColor = $isEven ? 'F0FDF4' : 'FFFFFF';

            $sheet->setCellValue('A' . $row, $no++);
            $sheet->setCellValue('B' . $row, $item['nama_lokasi']);
            $sheet->setCellValue('C' . $row, $item['alamat_lokasi']);
            $sheet->setCellValue('D' . $row, $item['jam_buka']);
            $sheet->setCellValue('E' . $row, $item['no_telepon']);
            $sheet->setCellValue('F' . $row, $item['latitude']);
            $sheet->setCellValue('G' . $row, $item['longitude']);
            $sheet->setCellValue('H' . $row, $wilayah);

            $sheet->getStyle('A' . $row . ':H' . $row)->applyFromArray([
                'fill'    => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $bgColor]],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'D1FAE5']]],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ]);

            $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('H' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getRowDimension($row)->setRowHeight(18);
            $row++;
        }

        // ---- FOOTER ROW ----
        $sheet->mergeCells('A' . $row . ':H' . $row);
        $sheet->setCellValue('A' . $row, 'Total: ' . count($lokasi) . ' toko kelontong');
        $sheet->getStyle('A' . $row . ':H' . $row)->applyFromArray([
            'font'      => ['bold' => true, 'color' => ['rgb' => '1A9E5C']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'D1FAE5']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);
        $sheet->getRowDimension($row)->setRowHeight(20);

        // ---- AUTO SIZE ----
        foreach ($colLetters as $c) {
            $sheet->getColumnDimension($c)->setAutoSize(true);
        }
        $sheet->getColumnDimension('A')->setWidth(6);

        // ---- STREAM ----
        $namaFile = 'laporan_kelontong_' . date('Ymd') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $namaFile . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }
}
