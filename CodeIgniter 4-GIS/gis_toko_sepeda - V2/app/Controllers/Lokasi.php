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
        $this->model = new ModelLokasi();
    }

    public function index()
    {
        $data = [
            'judul'  => 'Data Toko Sepeda',
            'page'   => 'lokasi/v_data_lokasi',
            'lokasi' => $this->model->getAllData()
        ];
        
        return view('v_template', $data);
    }

    public function pemetaan()
    {
        $data = [
            'judul'  => 'Pemetaan Toko Sepeda',
            'page'   => 'lokasi/v_pemetaan',
            'lokasi' => $this->model->getAllData()
        ];
        
        return view('v_template', $data);
    }

    public function detail($id)
    {
        $lokasi = $this->model->getDataById($id);

        if (!$lokasi) {
            session()->setFlashdata('error', 'Data toko sepeda tidak ditemukan!');
            return redirect()->to(base_url('Lokasi'));
        }

        // Cari ID Next dan Prev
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

        $data = [
            'judul'  => 'Detail Toko Sepeda',
            'page'   => 'lokasi/v_detail_lokasi',
            'lokasi' => $lokasi,
            'prevId' => $prevId,
            'nextId' => $nextId,
        ];
        
        return view('v_template', $data);
    }

    public function inputLokasi()
    {
        $data = [
            'judul' => 'Input Lokasi Toko',
            'page'  => 'lokasi/v_input_lokasi'
        ];
        
        return view('v_template', $data);
    }

    public function editLokasi($id)
    {
        $lokasi = $this->model->getDataById($id);
        
        if (!$lokasi) {
            return redirect()->to(base_url('Lokasi'));
        }

        $data = [
            'judul'  => 'Edit Lokasi Toko',
            'page'   => 'lokasi/v_edit_lokasi',
            'lokasi' => $lokasi
        ];
        
        return view('v_template', $data);
    }

    public function laporan()
    {
        $data = [
            'judul'  => 'Laporan Data Toko',
            'page'   => 'lokasi/v_laporan',
            'lokasi' => $this->model->getAllData()
        ];
        
        return view('v_template', $data);
    }

    public function insertData()
    {
        $rules = [
            'nama_lokasi'   => 'required',
            'alamat_lokasi' => 'required',
            'latitude'      => 'required|numeric',
            'longitude'     => 'required|numeric',
            'deskripsi'     => 'required',
            'foto_lokasi'   => 'uploaded[foto_lokasi]|max_size[foto_lokasi,2048]|mime_in[foto_lokasi,image/jpg,image/jpeg,image/png]'
        ];

        if (!$this->validate($rules)) {
            session()->setFlashdata('errors', $this->validator->getErrors());
            return redirect()->back()->withInput();
        }

        $foto = $this->request->getFile('foto_lokasi');
        $namaFoto = $foto->getRandomName();
        $foto->move(FCPATH . 'foto', $namaFoto);

        $data = [
            'nama_lokasi'   => $this->request->getPost('nama_lokasi'),
            'alamat_lokasi' => $this->request->getPost('alamat_lokasi'),
            'latitude'      => $this->request->getPost('latitude'),
            'longitude'     => $this->request->getPost('longitude'),
            'deskripsi'     => $this->request->getPost('deskripsi'),
            'foto_lokasi'   => $namaFoto,
        ];

        $this->model->insert($data);
        session()->setFlashdata('pesan', 'Data berhasil ditambahkan!');
        
        return redirect()->to(base_url('Lokasi/inputLokasi'));
    }

    public function updateData($id)
    {
        $rules = [
            'nama_lokasi'   => 'required',
            'alamat_lokasi' => 'required',
            'latitude'      => 'required|numeric',
            'longitude'     => 'required|numeric',
            'deskripsi'     => 'required',
            'foto_lokasi'   => 'max_size[foto_lokasi,2048]|mime_in[foto_lokasi,image/jpg,image/jpeg,image/png]'
        ];

        if (!$this->validate($rules)) {
            session()->setFlashdata('errors', $this->validator->getErrors());
            return redirect()->back()->withInput();
        }

        $foto = $this->request->getFile('foto_lokasi');
        
        // Cek jika tidak ada gambar baru yang diunggah
        if ($foto->getError() == 4) {
            $lokasiLama = $this->model->getDataById($id);
            $namaFoto = $lokasiLama['foto_lokasi'];
        } else {
            $namaFoto = $foto->getRandomName();
            $foto->move(FCPATH . 'foto', $namaFoto);
        }

        $data = [
            'nama_lokasi'   => $this->request->getPost('nama_lokasi'),
            'alamat_lokasi' => $this->request->getPost('alamat_lokasi'),
            'latitude'      => $this->request->getPost('latitude'),
            'longitude'     => $this->request->getPost('longitude'),
            'deskripsi'     => $this->request->getPost('deskripsi'),
            'foto_lokasi'   => $namaFoto,
        ];

        $this->model->update($id, $data);
        session()->setFlashdata('pesan', 'Data berhasil diubah!');
        
        return redirect()->to(base_url('Lokasi'));
    }

    public function deleteLokasi($id)
    {
        $this->model->delete($id);
        session()->setFlashdata('pesan', 'Data berhasil dihapus!');
        
        return redirect()->to(base_url('Lokasi'));
    }

    public function exportPDF()
    {
        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $options->set('isHtml5ParserEnabled', true);
        
        $dompdf = new Dompdf($options);
        
        // Render dari file view v_cetak_pdf
        $html = view('lokasi/v_cetak_pdf', [
            'lokasi' => $this->model->getAllData(),
            'is_print' => true // Penanda jika view butuh mendeteksi mode cetak tanpa template
        ]);
        
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        
        $tanggal = date('Y-m-d');
        // Attachment => false untuk menampilkan di browser, ubah ke true untuk langsung download
        $dompdf->stream("laporan_Toko_$tanggal.pdf", ["Attachment" => false]);
    }

    public function exportExcel()
    {
        $lokasi = $this->model->getAllData();
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // 1. Judul Laporan Besar di Atas
        $sheet->setCellValue('A1', 'LAPORAN DATA TOKO SEPEDA');
        $sheet->mergeCells('A1:F1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        $sheet->setCellValue('A2', 'Wilayah: Kisaran & Tanjungbalai, Sumatera Utara');
        $sheet->mergeCells('A2:F2');
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        // 2. Header Kolom
        $sheet->setCellValue('A4', 'No');
        $sheet->setCellValue('B4', 'Nama Toko Sepeda');
        $sheet->setCellValue('C4', 'Alamat');
        $sheet->setCellValue('D4', 'Deskripsi');
        $sheet->setCellValue('E4', 'Latitude');
        $sheet->setCellValue('F4', 'Longitude');

        // Styling untuk Header Kolom
        $headerStyle = [
            'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FF343A40'] // Warna abu-abu gelap ala Bootstrap table-dark
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]
            ]
        ];
        $sheet->getStyle('A4:F4')->applyFromArray($headerStyle);

        // 3. Mengisi Data ke dalam Baris
        $column = 5; // Mulai isi data dari baris ke-5
        $no = 1;
        foreach ($lokasi as $row) {
            $sheet->setCellValue('A' . $column, $no++);
            $sheet->setCellValue('B' . $column, $row['nama_lokasi']);
            $sheet->setCellValue('C' . $column, $row['alamat_lokasi']);
            $sheet->setCellValue('D' . $column, $row['deskripsi']);
            $sheet->setCellValue('E' . $column, $row['latitude']);
            $sheet->setCellValue('F' . $column, $row['longitude']);
            
            // Bungkus teks (Wrap Text) khusus untuk alamat dan deskripsi yang panjang
            $sheet->getStyle('C' . $column)->getAlignment()->setWrapText(true);
            $sheet->getStyle('D' . $column)->getAlignment()->setWrapText(true);
            
            // Rata tengah untuk sel-sel yang pendek (No, Lat, Lng)
            $sheet->getStyle('A' . $column)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('E' . $column)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('F' . $column)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

            $column++;
        }

        // Terapkan Border dan Align Top untuk seluruh isi data tabel
        $lastRow = $column - 1;
        if ($lastRow >= 5) {
            $dataStyle = [
                'borders' => [
                    'allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]
                ],
                'alignment' => [
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_TOP
                ]
            ];
            $sheet->getStyle('A5:F' . $lastRow)->applyFromArray($dataStyle);
        }

        // 4. Atur Lebar Kolom secara Otomatis / Manual agar rapi
        $sheet->getColumnDimension('A')->setWidth(5);
        $sheet->getColumnDimension('B')->setAutoSize(true);
        $sheet->getColumnDimension('C')->setWidth(35); // Dibatasi lebarnya agar bisa multi-baris
        $sheet->getColumnDimension('D')->setWidth(40); // Dibatasi lebarnya agar bisa multi-baris
        $sheet->getColumnDimension('E')->setAutoSize(true);
        $sheet->getColumnDimension('F')->setAutoSize(true);

        // Eksekusi Download Excel
        $writer = new Xlsx($spreadsheet);
        $tanggal = date('Y-m-d');
        $filename = "laporan_Toko_$tanggal.xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }
}