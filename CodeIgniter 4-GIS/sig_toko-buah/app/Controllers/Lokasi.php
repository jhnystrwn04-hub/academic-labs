<?php

namespace App\Controllers;

use App\Models\ModelLokasi;
use Dompdf\Dompdf;
use Dompdf\Options;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Lokasi extends BaseController
{
    protected $model;

    public function __construct()
    {
        helper('form');
        $this->model = new ModelLokasi();
    }

    public function index()
    {
        $search = $this->request->getGet('search') ?? '';
        $lokasi = $this->model->searchData($search, 10);

        $data = [
            'judul'  => 'Data Lokasi Toko Buah',
            'page'   => 'lokasi/v_data_lokasi',
            'lokasi' => $lokasi,
            'pager'  => $this->model->pager,
            'search' => $search
        ];
        return view('v_template', $data);
    }

    public function pemetaan()
    {
        $data = [
            'judul'  => 'Peta Sebaran Toko Buah',
            'page'   => 'lokasi/v_pemetaan',
            'lokasi' => $this->model->getAllData()
        ];
        return view('v_template', $data);
    }

    public function detail($id)
    {
        $data = $this->model->getDataById($id);

        if (!$data) {
            session()->setFlashdata('error', 'Data toko buah tidak ditemukan!');
            return redirect()->to(base_url('Lokasi'));
        }

        // Cari ID Next dan Prev dari semua data yang diurutkan DESC
        $allData = $this->model->getAllData();
        $prevId = null;
        $nextId = null;
        
        for ($i = 0; $i < count($allData); $i++) {
            if ($allData[$i]['id_lokasi'] == $id) {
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
            'judul'  => 'Detail Toko Buah',
            'lokasi' => $data,
            'prevId' => $prevId,
            'nextId' => $nextId,
            'page'   => 'lokasi/v_detail_lokasi',
        ]);
    }

    public function inputLokasi()
    {
        $data = [
            'judul' => 'Input Lokasi Baru',
            'page'  => 'lokasi/v_input_lokasi'
        ];
        return view('v_template', $data);
    }

    public function insertData()
    {
        $validasi = $this->validate([
            'nama_lokasi'   => 'required',
            'alamat_lokasi' => 'required',
            'latitude'      => 'required',
            'longitude'     => 'required',
            'jam_buka'      => 'required',
            'no_telepon'    => 'required',
            'foto_lokasi'   => 'uploaded[foto_lokasi]|max_size[foto_lokasi,2048]|mime_in[foto_lokasi,image/jpg,image/jpeg,image/png]'
        ]);

        if (!$validasi) {
            session()->setFlashdata('errors', $this->validator->getErrors());
            return redirect()->to(base_url('Lokasi/input'))->withInput();
        }

        $foto = $this->request->getFile('foto_lokasi');
        $namaFoto = $foto->getRandomName();
        $foto->move('foto', $namaFoto);

        $data = [
            'nama_lokasi'   => $this->request->getPost('nama_lokasi'),
            'alamat_lokasi' => $this->request->getPost('alamat_lokasi'),
            'latitude'      => $this->request->getPost('latitude'),
            'longitude'     => $this->request->getPost('longitude'),
            'jam_buka'      => $this->request->getPost('jam_buka'),
            'no_telepon'    => $this->request->getPost('no_telepon'),
            'foto_lokasi'   => $namaFoto,
        ];

        $this->model->insert($data);
        session()->setFlashdata('pesan', 'Data Lokasi Berhasil Ditambahkan');
        return redirect()->to(base_url('Lokasi'));
    }

    public function editLokasi($id)
    {
        $data = [
            'judul'  => 'Edit Data Lokasi',
            'page'   => 'lokasi/v_edit_lokasi',
            'lokasi' => $this->model->getDataById($id)
        ];
        return view('v_template', $data);
    }

    public function updateData($id)
    {
        $validasi = $this->validate([
            'nama_lokasi'   => 'required',
            'alamat_lokasi' => 'required',
            'latitude'      => 'required',
            'longitude'     => 'required',
            'jam_buka'      => 'required',
            'no_telepon'    => 'required',
            'foto_lokasi'   => 'max_size[foto_lokasi,2048]|mime_in[foto_lokasi,image/jpg,image/jpeg,image/png]'
        ]);

        if (!$validasi) {
            session()->setFlashdata('errors', $this->validator->getErrors());
            return redirect()->to(base_url('Lokasi/edit/' . $id))->withInput();
        }

        $foto = $this->request->getFile('foto_lokasi');
        $lokasiLama = $this->model->getDataById($id);

        if ($foto->getError() == 4) {
            $namaFoto = $lokasiLama['foto_lokasi'];
        } else {
            $namaFoto = $foto->getRandomName();
            $foto->move('foto', $namaFoto);
            if ($lokasiLama['foto_lokasi'] != 'default.jpg' && file_exists('foto/' . $lokasiLama['foto_lokasi'])) {
                unlink('foto/' . $lokasiLama['foto_lokasi']);
            }
        }

        $data = [
            'nama_lokasi'   => $this->request->getPost('nama_lokasi'),
            'alamat_lokasi' => $this->request->getPost('alamat_lokasi'),
            'latitude'      => $this->request->getPost('latitude'),
            'longitude'     => $this->request->getPost('longitude'),
            'jam_buka'      => $this->request->getPost('jam_buka'),
            'no_telepon'    => $this->request->getPost('no_telepon'),
            'foto_lokasi'   => $namaFoto,
        ];

        $this->model->update($id, $data);
        session()->setFlashdata('pesan', 'Data Lokasi Berhasil Diupdate');
        return redirect()->to(base_url('Lokasi'));
    }

    public function deleteLokasi($id)
    {
        $lokasiLama = $this->model->getDataById($id);
        if ($lokasiLama['foto_lokasi'] != 'default.jpg' && file_exists('foto/' . $lokasiLama['foto_lokasi'])) {
            unlink('foto/' . $lokasiLama['foto_lokasi']);
        }

        $this->model->delete($id);
        session()->setFlashdata('pesan', 'Data Lokasi Berhasil Dihapus');
        return redirect()->to(base_url('Lokasi'));
    }

    public function laporan()
    {
        $data = [
            'judul'  => 'Laporan Data Toko Buah',
            'page'   => 'lokasi/v_laporan',
            'lokasi' => $this->model->getAllData()
        ];
        return view('v_template', $data);
    }

    public function exportPDF()
    {
        $data = [
            'lokasi' => $this->model->getAllData(),
            'judul'  => 'Laporan Data Toko Buah'
        ];
        
        $html = view('lokasi/v_laporan_pdf', $data); // Buat view v_laporan_pdf nanti untuk tabel khusus PDF
        
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        $dompdf->stream('laporan_Toko_Buah_' . date('Y-m-d') . '.pdf', ["Attachment" => true]);
    }

    public function exportExcel()
    {
        $lokasi = $this->model->getAllData();
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Judul Laporan
        $sheet->setCellValue('A1', 'LAPORAN DATA TOKO BUAH WILAYAH KISARAN & TANJUNGBALAI');
        $sheet->mergeCells('A1:G1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        // Header Tabel
        $sheet->setCellValue('A3', 'No');
        $sheet->setCellValue('B3', 'Nama Toko');
        $sheet->setCellValue('C3', 'Alamat');
        $sheet->setCellValue('D3', 'Jam Buka');
        $sheet->setCellValue('E3', 'No Telepon');
        $sheet->setCellValue('F3', 'Latitude');
        $sheet->setCellValue('G3', 'Longitude');

        // Styling Header Tabel
        $headerStyle = [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => '4B49AC']],
            'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]]
        ];
        $sheet->getStyle('A3:G3')->applyFromArray($headerStyle);

        $row = 4;
        $no = 1;
        foreach ($lokasi as $l) {
            $sheet->setCellValue('A' . $row, $no++);
            $sheet->setCellValue('B' . $row, $l['nama_lokasi']);
            $sheet->setCellValue('C' . $row, $l['alamat_lokasi']);
            $sheet->setCellValue('D' . $row, $l['jam_buka']);
            $sheet->setCellValue('E' . $row, $l['no_telepon']);
            $sheet->setCellValue('F' . $row, $l['latitude']);
            $sheet->setCellValue('G' . $row, $l['longitude']);
            
            // Border untuk setiap baris data
            $sheet->getStyle('A' . $row . ':G' . $row)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            $row++;
        }

        // Auto-size kolom
        foreach(range('A','G') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'laporan_Toko_Buah_' . date('Y-m-d') . '.xlsx';
        
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        
        $writer->save('php://output');
        exit();
    }

    /**
     * API untuk AJAX Live Search
     */
    public function searchApi()
    {
        $keyword = $this->request->getGet('q');
        if (empty($keyword)) {
            return $this->response->setJSON([]);
        }

        $builder = $this->model->builder();
        $builder->like('nama_lokasi', $keyword);
        $builder->orLike('alamat_lokasi', $keyword);
        $builder->limit(10);
        $query = $builder->get();
        $result = $query->getResultArray();

        return $this->response->setJSON($result);
    }
}