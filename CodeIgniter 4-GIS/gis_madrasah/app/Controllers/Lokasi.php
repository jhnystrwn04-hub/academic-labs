<?php

namespace App\Controllers;

use App\Models\ModelLokasi;
use Dompdf\Dompdf;
use Dompdf\Options;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Lokasi extends BaseController
{
    protected $ModelLokasi;

    public function __construct()
    {
        // Menginisialisasi model
        $this->ModelLokasi = new ModelLokasi();
        helper('form');
    }

    /**
     * Halaman Data Lokasi (CRUD)
     */
    public function index()
    {
        // Mengambil keyword pencarian dari request GET
        $search = $this->request->getGet('search') ?? '';

        // Mengambil data dengan pencarian dan pagination (10 data per halaman)
        $lokasi = $this->ModelLokasi->searchData($search, 10);
        $pager  = $this->ModelLokasi->getPager();

        $data = [
            'judul'  => 'Data Lokasi',
            'page'   => 'lokasi/v_data_lokasi', // Pastikan file ini dibuat nanti
            'lokasi' => $lokasi,
            'pager'  => $pager,
            'search' => $search
        ];
        return view('v_template', $data);
    }

    /**
     * Halaman Pemetaan (Peta dari Database)
     */
    public function pemetaan()
    {
        $wilayah = $this->request->getGet('wilayah');
        
        $builder = $this->ModelLokasi->builder();

        if ($wilayah === 'kisaran') {
            $builder->where('latitude >=', 2.97)
                    ->where('latitude <=', 2.99)
                    ->where('longitude >=', 99.60)
                    ->where('longitude <=', 99.65);
        } elseif ($wilayah === 'tanjungbalai') {
            $builder->where('latitude >=', 2.95)
                    ->where('latitude <=', 2.97)
                    ->where('longitude >=', 99.78)
                    ->where('longitude <=', 99.83);
        }
        
        $builder->orderBy('id_lokasi', 'DESC');
        $lokasi = $builder->get()->getResultArray();

        $data = [
            'judul'   => 'Pemetaan Sekolah MIS/madrasah',
            'page'    => 'lokasi/v_pemetaan',
            'lokasi'  => $lokasi,
            'wilayah' => $wilayah
        ];
        return view('v_template', $data);
    }

    /**
     * Halaman Form Input Data Lokasi
     */
    public function inputLokasi()
    {
        $data = [
            'judul' => 'Input Lokasi',
            'page'  => 'lokasi/v_input_lokasi',
        ];
        return view('v_template', $data);
    }

    /**
     * Proses Menyimpan Data Lokasi Baru
     */
    public function insertData()
    {
        // 1. Validasi Input Lengkap
        if (!$this->validate([
            'nama_lokasi' => [
                'label'  => 'Nama Lokasi',
                'rules'  => 'required',
                'errors' => ['required' => '{field} Tidak Boleh Kosong!']
            ],
            'alamat_lokasi' => [
                'label'  => 'Alamat Lokasi',
                'rules'  => 'required',
                'errors' => ['required' => '{field} Tidak Boleh Kosong!']
            ],
            'latitude' => [
                'label'  => 'Latitude',
                'rules'  => 'required',
                'errors' => ['required' => '{field} Tidak Boleh Kosong!']
            ],
            'longitude' => [
                'label'  => 'Longitude',
                'rules'  => 'required',
                'errors' => ['required' => '{field} Tidak Boleh Kosong!']
            ],
            'foto_lokasi' => [
                'label'  => 'Foto Lokasi',
                'rules'  => 'uploaded[foto_lokasi]|max_size[foto_lokasi,2048]|mime_in[foto_lokasi,image/jpg,image/jpeg,image/png]',
                'errors' => [
                    'uploaded' => '{field} Tidak Boleh Kosong!',
                    'max_size' => 'Ukuran {field} Maksimal 2048 Kb!',
                    'mime_in'  => 'Format {field} Harus Berupa JPG/JPEG/PNG!',
                ]
            ]
        ])) {
            // Jika tidak lolos validasi, kembalikan ke form input beserta input lama & pesan error
            return redirect()->to('/Lokasi/input')->withInput()->with('errors', $this->validator->getErrors());
        }

        // 2. Upload File Foto
        $foto_lokasi = $this->request->getFile('foto_lokasi');
        $nama_file_foto = $foto_lokasi->getRandomName(); // Generate nama file unik

        // 3. Menyiapkan array data untuk disimpan
        $data = [
            'nama_lokasi'   => $this->request->getPost('nama_lokasi'),
            'alamat_lokasi' => $this->request->getPost('alamat_lokasi'),
            'latitude'      => $this->request->getPost('latitude'),
            'longitude'     => $this->request->getPost('longitude'),
            'foto_lokasi'   => $nama_file_foto,
        ];

        // Pindahkan file ke folder public/foto/
        $foto_lokasi->move('foto', $nama_file_foto);

        // Eksekusi insert model
        $this->ModelLokasi->insertData($data);

        session()->setFlashdata('success', 'Data Berhasil Di Simpan!');
        return redirect()->to('/Lokasi/input');
    }

    /**
     * Halaman Edit Data Lokasi
     */
    public function editLokasi($id_lokasi = null)
    {
        if ($id_lokasi === null) {
            return redirect()->to('/Lokasi');
        }

        $lokasi = $this->ModelLokasi->getDataById($id_lokasi);

        // Jika data tidak ditemukan
        if (empty($lokasi)) {
            session()->setFlashdata('error', 'Data tidak ditemukan.');
            return redirect()->to('/Lokasi');
        }

        $data = [
            'judul'  => 'Edit Lokasi',
            'page'   => 'lokasi/v_edit_lokasi',
            'lokasi' => $lokasi,
        ];
        return view('v_template', $data);
    }

    /**
     * Proses Pembaruan Data Lokasi
     */
    public function updateData($id_lokasi = null)
    {
        if ($id_lokasi === null) {
            return redirect()->to('/Lokasi');
        }

        // 1. Validasi Input (Foto opsional pada saat update)
        if (!$this->validate([
            'nama_lokasi' => [
                'label'  => 'Nama Lokasi',
                'rules'  => 'required',
                'errors' => ['required' => '{field} Tidak Boleh Kosong!']
            ],
            'alamat_lokasi' => [
                'label'  => 'Alamat Lokasi',
                'rules'  => 'required',
                'errors' => ['required' => '{field} Tidak Boleh Kosong!']
            ],
            'latitude' => [
                'label'  => 'Latitude',
                'rules'  => 'required',
                'errors' => ['required' => '{field} Tidak Boleh Kosong!']
            ],
            'longitude' => [
                'label'  => 'Longitude',
                'rules'  => 'required',
                'errors' => ['required' => '{field} Tidak Boleh Kosong!']
            ],
            'foto_lokasi' => [
                'label'  => 'Foto Lokasi',
                'rules'  => 'max_size[foto_lokasi,2048]|mime_in[foto_lokasi,image/jpg,image/jpeg,image/png]',
                'errors' => [
                    'max_size' => 'Ukuran {field} Maksimal 2048 Kb!',
                    'mime_in'  => 'Format {field} Harus Berupa JPG/JPEG/PNG!',
                ]
            ]
        ])) {
            return redirect()->to('/Lokasi/edit/' . $id_lokasi)->withInput()->with('errors', $this->validator->getErrors());
        }

        $foto_lokasi = $this->request->getFile('foto_lokasi');
        $lokasiLama  = $this->ModelLokasi->getDataById($id_lokasi);

        // 2. Cek apakah pengguna mengunggah foto baru
        if ($foto_lokasi->getError() == 4) {
            // Error 4 artinya tidak ada file yang diupload, gunakan foto lama
            $nama_file_foto = $lokasiLama['foto_lokasi'];
        } else {
            // Jika ada file baru, generate nama dan pindahkan
            $nama_file_foto = $foto_lokasi->getRandomName();
            $foto_lokasi->move('foto', $nama_file_foto);
            
            // Opsional: Hapus file foto lama di server jika ada
            if ($lokasiLama['foto_lokasi'] != 'default.jpg' && file_exists('foto/' . $lokasiLama['foto_lokasi'])) {
                unlink('foto/' . $lokasiLama['foto_lokasi']);
            }
        }

        // 3. Menyiapkan array data update
        $data = [
            'id_lokasi'     => $id_lokasi,
            'nama_lokasi'   => $this->request->getPost('nama_lokasi'),
            'alamat_lokasi' => $this->request->getPost('alamat_lokasi'),
            'latitude'      => $this->request->getPost('latitude'),
            'longitude'     => $this->request->getPost('longitude'),
            'foto_lokasi'   => $nama_file_foto,
        ];

        // Eksekusi update
        $this->ModelLokasi->updateData($data);

        session()->setFlashdata('success', 'Data Berhasil Di Ubah!');
        return redirect()->to('/Lokasi');
    }

    /**
     * Proses Hapus Data Lokasi
     */
    public function deleteLokasi($id_lokasi = null)
    {
        if ($id_lokasi === null) {
            return redirect()->to('/Lokasi');
        }

        // Ambil data untuk menghapus file fisik foto (jika diperlukan)
        $lokasi = $this->ModelLokasi->getDataById($id_lokasi);
        if ($lokasi && $lokasi['foto_lokasi'] != 'default.jpg' && file_exists('foto/' . $lokasi['foto_lokasi'])) {
            unlink('foto/' . $lokasi['foto_lokasi']);
        }

        // Eksekusi delete model (membutuhkan ID saja sesuai metode di Prompt 3)
        $this->ModelLokasi->deleteData($id_lokasi);

        session()->setFlashdata('success', 'Data Berhasil Di Hapus!');
        return redirect()->to('/Lokasi');
    }

    /**
     * Halaman Tampilan Laporan
     */
    public function laporan()
    {
        $data = [
            'judul'  => 'Laporan Data Lokasi',
            'page'   => 'lokasi/v_laporan',
            'lokasi' => $this->ModelLokasi->getAllData(),
        ];
        return view('v_template', $data);
    }

    /**
     * Halaman Cetak Laporan (Window Print)
     */
    public function cetakLaporan()
    {
        $data = [
            'judul'  => 'Cetak Data Lokasi',
            'lokasi' => $this->ModelLokasi->getAllData(),
        ];
        // Menggunakan view terpisah tanpa template (hanya HTML basic untuk diprint)
        return view('lokasi/v_cetak_laporan', $data);
    }

    /**
     * Export Data Laporan ke PDF menggunakan dompdf
     */
    public function exportPDF()
    {
        $data = [
            'lokasi' => $this->ModelLokasi->getAllData()
        ];
        
        // Memuat HTML dari view v_cetak_pdf
        $html = view('lokasi/v_cetak_pdf', $data);

        // Konfigurasi dompdf
        $options = new Options();
        $options->set('isRemoteEnabled', true); // Diperlukan agar dompdf bisa membaca gambar/foto dari server (jika ada)
        
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        
        // Atur ukuran kertas dan orientasi
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        
        // Stream / Download file PDF ke browser
        $dompdf->stream("Laporan_Lokasi_MIS.pdf", ["Attachment" => true]);
    }

    /**
     * Export Data Laporan ke Excel menggunakan PhpSpreadsheet
     */
    public function exportExcel()
    {
        $lokasi = $this->ModelLokasi->getAllData();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        // Menulis Header
        $sheet->setCellValue('A1', 'NO');
        $sheet->setCellValue('B1', 'NAMA LOKASI');
        $sheet->setCellValue('C1', 'ALAMAT LOKASI');
        $sheet->setCellValue('D1', 'LATITUDE');
        $sheet->setCellValue('E1', 'LONGITUDE');

        // Style untuk Header agar tebal (Bold)
        $sheet->getStyle('A1:E1')->getFont()->setBold(true);

        // Menulis Data Baris per Baris
        $row = 2; // Mulai dari baris ke-2
        $no = 1;
        foreach ($lokasi as $l) {
            $sheet->setCellValue('A' . $row, $no);
            $sheet->setCellValue('B' . $row, $l['nama_lokasi']);
            $sheet->setCellValue('C' . $row, $l['alamat_lokasi']);
            $sheet->setCellValue('D' . $row, $l['latitude']);
            $sheet->setCellValue('E' . $row, $l['longitude']);
            $row++;
            $no++;
        }

        // Atur lebar kolom secara otomatis (Auto Size)
        foreach (range('A', 'E') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Proses Stream / Download File
        $writer = new Xlsx($spreadsheet);
        $filename = 'Laporan_Data_Lokasi_MIS.xlsx';

        // Set Headers agar browser membaca file sebagai Excel
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        
        // Output file ke browser
        $writer->save('php://output');
        exit;
    }
}