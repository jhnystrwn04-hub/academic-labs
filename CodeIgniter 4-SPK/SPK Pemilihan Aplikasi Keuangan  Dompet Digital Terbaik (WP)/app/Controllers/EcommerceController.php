<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\EcommerceModel;
use App\Models\PenilaianModel;
use App\Models\KriteriaModel;
use App\Models\KonversiKriteriaModel;

class EcommerceController extends BaseController
{
    protected $ecommerceModel;
    protected $penilaianModel;
    protected $kriteriaModel;
    protected $konversiModel;

    public function __construct()
    {
        $this->ecommerceModel = new EcommerceModel();
        $this->penilaianModel = new PenilaianModel();
        $this->kriteriaModel  = new KriteriaModel();
        $this->konversiModel  = new KonversiKriteriaModel();
    }

    public function index()
    {
        $keyword = $this->request->getGet('q');
        
        $builder = $this->ecommerceModel->builder();
        if ($keyword) {
            $builder->like('nama_ecommerce', $keyword)
                    ->orLike('kode_ecommerce', $keyword)
                    ->orLike('url_website', $keyword);
        }

        // Ambil data Dompet Digital dengan Pagination
        $ecommerceList = $this->ecommerceModel->paginate(10, 'ecommerce');
        
        // Ambil total kriteria untuk perhitungan progress bar
        $totalKriteria = $this->kriteriaModel->countAllResults();

        // Hitung jumlah penilaian yang sudah terisi per ecommerce
        foreach ($ecommerceList as $key => $row) {
            $jumlah_terisi = $this->penilaianModel->where('ecommerce_id', $row['id'])->countAllResults();
            $ecommerceList[$key]['jumlah_terisi'] = $jumlah_terisi;
        }

        $data = [
            'title'         => 'Manajemen Data Dompet Digital',
            'ecommerceList' => $ecommerceList,
            'pager'         => $this->ecommerceModel->pager,
            'keyword'       => $keyword,
            'totalKriteria' => $totalKriteria,
            'totalData'     => $this->ecommerceModel->countAllResults()
        ];

        return view('ecommerce/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Dompet Digital Baru'
        ];
        return view('ecommerce/create', $data);
    }

    public function store()
    {
        $rules = [
            'nama_ecommerce' => 'required|min_length[3]|max_length[100]',
            'url_website'    => 'permit_empty|valid_url|max_length[255]',
            'deskripsi'      => 'permit_empty|max_length[500]',
            'gambar'         => 'permit_empty|uploaded[gambar]|max_size[gambar,2048]|is_image[gambar]|mime_in[gambar,image/jpg,image/jpeg,image/png,image/gif,image/webp]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Auto-generate kode_ecommerce (Contoh: E001)
        $lastData = $this->ecommerceModel->orderBy('id', 'DESC')->first();
        $lastNumber = $lastData ? (int) substr($lastData['kode_ecommerce'], 1) : 0;
        $newCode = sprintf("E%03d", $lastNumber + 1);

        // Handle Upload Gambar
        $namaGambar = null;
        $file = $this->request->getFile('gambar');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $namaGambar = time() . '_' . $file->getName();
            $file->move(FCPATH . 'uploads/ecommerce/', $namaGambar);
        }

        $this->ecommerceModel->insert([
            'kode_ecommerce' => $newCode,
            'nama_ecommerce' => $this->request->getPost('nama_ecommerce'),
            'url_website'    => $this->request->getPost('url_website'),
            'gambar'         => $namaGambar,
            'deskripsi'      => $this->request->getPost('deskripsi')
        ]);

        return redirect()->to('/ecommerce')->with('success', 'Data Dompet Digital berhasil ditambahkan.');
    }

    public function show($id)
    {
        $entitas = $this->ecommerceModel->find($id);
        if (!$entitas) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

        $penilaian = $this->ecommerceModel->getEcommerceWithPenilaian($id);

        $data = [
            'title'     => 'Detail Dompet Digital',
            'entitas'   => $entitas,
            'penilaian' => $penilaian
        ];

        return view('ecommerce/show', $data);
    }

    public function edit($id)
    {
        $entitas = $this->ecommerceModel->find($id);
        if (!$entitas) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

        $data = [
            'title'   => 'Edit Dompet Digital',
            'entitas' => $entitas
        ];

        return view('ecommerce/edit', $data);
    }

    public function update($id)
    {
        $rules = [
            'nama_ecommerce' => 'required|min_length[3]|max_length[100]',
            'url_website'    => 'permit_empty|valid_url|max_length[255]',
            'deskripsi'      => 'permit_empty|max_length[500]',
            'gambar'         => 'permit_empty|uploaded[gambar]|max_size[gambar,2048]|is_image[gambar]|mime_in[gambar,image/jpg,image/jpeg,image/png,image/gif,image/webp]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $entitas = $this->ecommerceModel->find($id);
        $updateData = [
            'nama_ecommerce' => $this->request->getPost('nama_ecommerce'),
            'url_website'    => $this->request->getPost('url_website'),
            'deskripsi'      => $this->request->getPost('deskripsi')
        ];

        // Handle Upload Gambar Baru
        $file = $this->request->getFile('gambar');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            // Hapus gambar lama jika ada
            if (!empty($entitas['gambar'])) {
                $oldPath = FCPATH . 'uploads/ecommerce/' . $entitas['gambar'];
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }
            $namaGambar = time() . '_' . $file->getName();
            $file->move(FCPATH . 'uploads/ecommerce/', $namaGambar);
            $updateData['gambar'] = $namaGambar;
        }

        $this->ecommerceModel->update($id, $updateData);

        return redirect()->to('/ecommerce')->with('success', 'Data Dompet Digital berhasil diupdate.');
    }

    public function delete($id)
    {
        // Cek apakah ada penilaian terkait (Soft-check informasi)
        $hasPenilaian = $this->penilaianModel->where('ecommerce_id', $id)->countAllResults() > 0;
        
        $this->ecommerceModel->delete($id);

        $msg = 'Data Dompet Digital berhasil dihapus.';
        if ($hasPenilaian) {
            $msg .= ' Data penilaian terkait juga telah dihapus oleh sistem.';
        }

        return redirect()->to('/ecommerce')->with('success', $msg);
    }

    public function resetNilai($id)
    {
        $entitas = $this->ecommerceModel->find($id);
        if (!$entitas) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

        $this->penilaianModel->where('ecommerce_id', $id)->delete();
        
        return redirect()->to('/ecommerce')->with('success', 'Semua nilai penilaian untuk ' . esc($entitas['nama_ecommerce']) . ' berhasil direset.');
    }

    public function penilaian($id)
    {
        $entitas = $this->ecommerceModel->find($id);
        if (!$entitas) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

        // Kriteria + Array Aturan Konversi
        $kriteria = $this->kriteriaModel->getKriteriaWithKonversi();
        
        // Data Penilaian Existing (Jadikan format array [kriteria_id => row])
        $rawPenilaian = $this->penilaianModel->getPenilaianByEcommerce($id);
        $existing_penilaian = [];
        foreach ($rawPenilaian as $row) {
            $existing_penilaian[$row['kriteria_id']] = $row;
        }

        $data = [
            'title'              => 'Input Nilai Kriteria',
            'entitas'            => $entitas,
            'kriteria'           => $kriteria,
            'existing_penilaian' => $existing_penilaian
        ];

        return view('ecommerce/penilaian', $data);
    }

    public function savePenilaian($id)
    {
        $postData = $this->request->getPost('nilai');
        
        if (empty($postData)) {
            return redirect()->back()->with('error', 'Tidak ada data nilai yang dikirim.');
        }

        foreach ($postData as $kriteria_id => $nilai_asli) {
            if ($nilai_asli === '' || $nilai_asli === null) continue;

            // Dapatkan nilai konversi otomatis
            $nilai_konversi = $this->konversiModel->getNilaiKonversi($kriteria_id, $nilai_asli);

            // Cek apakah sudah ada di database (Upsert Logic)
            $existing = $this->penilaianModel->where(['ecommerce_id' => $id, 'kriteria_id' => $kriteria_id])->first();

            if ($existing) {
                // Update
                $this->penilaianModel->update($existing['id'], [
                    'nilai_asli'     => $nilai_asli,
                    'nilai_konversi' => $nilai_konversi
                ]);
            } else {
                // Insert
                $this->penilaianModel->insert([
                    'ecommerce_id'   => $id,
                    'kriteria_id'    => $kriteria_id,
                    'nilai_asli'     => $nilai_asli,
                    'nilai_konversi' => $nilai_konversi
                ]);
            }
        }

        return redirect()->to('/ecommerce')->with('success', 'Data penilaian kriteria berhasil disimpan.');
    }
}
