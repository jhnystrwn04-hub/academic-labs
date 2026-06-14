<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BerasModel;
use App\Models\KriteriaModel;
use App\Models\PenilaianModel;
use App\Models\KonversiKriteriaModel;

class BerasController extends BaseController
{
    protected $berasModel;
    protected $kriteriaModel;
    protected $penilaianModel;
    protected $konversiModel;

    public function __construct()
    {
        $this->berasModel     = new BerasModel();
        $this->kriteriaModel  = new KriteriaModel();
        $this->penilaianModel = new PenilaianModel();
        $this->konversiModel  = new KonversiKriteriaModel();
    }

    /**
     * Menampilkan daftar entitas beras dengan fitur pencarian dan paginasi
     */
    public function index()
    {
        $keyword = $this->request->getGet('q');
        $totalKriteria = $this->kriteriaModel->countAllResults();

        if (!empty($keyword)) {
            $this->berasModel->searchBeras($keyword);
        }

        // Paginasi 10 data per halaman
        $berasList = $this->berasModel->orderBy('id', 'DESC')->paginate(10, 'beras');
        $pager     = $this->berasModel->pager;
        // Dapatkan total count tanpa mengganggu instance paginasi (clone query builder jika perlu, atau gunakan metode bawaan)
        $totalCount = $pager->getTotal('beras');

        // Hitung jumlah penilaian yang sudah terisi untuk progres bar
        foreach ($berasList as &$beras) {
            $beras['jumlah_terisi'] = $this->penilaianModel->getJumlahPenilaian($beras['id']);
        }

        $data = [
            'title'          => 'Manajemen Data Beras',
            'beras'          => $berasList,
            'pager'          => $pager,
            'total_count'    => $totalCount,
            'keyword'        => $keyword,
            'total_kriteria' => $totalKriteria
        ];

        return view('beras/index', $data);
    }

    /**
     * Menampilkan form tambah data
     */
    public function create()
    {
        $data = [
            'title' => 'Tambah Data Beras'
        ];

        return view('beras/create', $data);
    }

    /**
     * Menyimpan data entitas baru ke database
     */
    public function store()
    {
        // Validasi input
        if (!$this->validate([
            'nama_beras'   => 'required|min_length[3]',
            'harga_per_kg' => 'required|numeric',
            'jenis_beras'  => 'required',
            'kemasan'      => 'required'
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Generate kode_beras otomatis (Contoh: B001, B002)
        $lastData = $this->berasModel->orderBy('id', 'DESC')->first();
        if ($lastData && preg_match('/^B(\d{3})$/', $lastData['kode_beras'], $matches)) {
            $nextNumber = intval($matches[1]) + 1;
        } else {
            $nextNumber = 1;
        }
        $kodeBeras = 'B' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        $file = $this->request->getFile('gambar');
        $namaGambar = null;

        if ($file && $file->isValid() && !$file->hasMoved()) {
            if (!$this->validate([
                'gambar' => 'max_size[gambar,2048]|is_image[gambar]|mime_in[gambar,image/jpg,image/jpeg,image/png,image/gif,image/webp]'
            ])) {
                return redirect()->back()->withInput()->with('error', $this->validator->getError('gambar'));
            }
            $namaGambar = time() . '_' . $file->getName();
            $file->move(FCPATH . 'uploads/beras', $namaGambar);
        }

        $insertData = [
            'kode_beras'   => $kodeBeras,
            'nama_beras'   => $this->request->getPost('nama_beras'),
            'jenis_beras'  => $this->request->getPost('jenis_beras'),
            'produsen'     => $this->request->getPost('produsen'),
            'kemasan'      => $this->request->getPost('kemasan'),
            'harga_per_kg' => $this->request->getPost('harga_per_kg'),
            'deskripsi'    => $this->request->getPost('deskripsi'),
            'gambar'       => $namaGambar,
        ];

        $this->berasModel->insert($insertData);

        return redirect()->to('/beras')->with('success', 'Data beras berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail data beserta penilaiannya
     */
    public function show($id)
    {
        $beras = $this->berasModel->find($id);
        
        if (!$beras) {
            return redirect()->to('/beras')->with('error', 'Data tidak ditemukan.');
        }

        $penilaian = $this->berasModel->getBerasWithPenilaian($id);
        $kriteria  = $this->kriteriaModel->getKriteriaWithKonversi();

        $data = [
            'title'     => 'Detail Beras: ' . $beras['nama_beras'],
            'beras'     => $beras,
            'penilaian' => $penilaian,
            'kriteria'  => $kriteria
        ];

        return view('beras/show', $data);
    }

    /**
     * Menampilkan form edit data
     */
    public function edit($id)
    {
        $beras = $this->berasModel->find($id);
        
        if (!$beras) {
            return redirect()->to('/beras')->with('error', 'Data tidak ditemukan.');
        }

        $data = [
            'title' => 'Edit Data Beras',
            'beras' => $beras
        ];

        return view('beras/edit', $data);
    }

    /**
     * Memperbarui data entitas di database
     */
    public function update($id)
    {
        if (!$this->validate([
            'nama_beras'   => 'required|min_length[3]',
            'harga_per_kg' => 'required|numeric',
            'jenis_beras'  => 'required',
            'kemasan'      => 'required'
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $beras = $this->berasModel->find($id);
        if (!$beras) {
            return redirect()->to('/beras')->with('error', 'Data tidak ditemukan.');
        }

        $file = $this->request->getFile('gambar');
        $namaGambar = $beras['gambar'];

        if ($file && $file->isValid() && !$file->hasMoved()) {
            if (!$this->validate([
                'gambar' => 'max_size[gambar,2048]|is_image[gambar]|mime_in[gambar,image/jpg,image/jpeg,image/png,image/gif,image/webp]'
            ])) {
                return redirect()->back()->withInput()->with('error', $this->validator->getError('gambar'));
            }
            
            // Hapus gambar lama jika ada
            if ($beras['gambar'] && file_exists(FCPATH . 'uploads/beras/' . $beras['gambar'])) {
                unlink(FCPATH . 'uploads/beras/' . $beras['gambar']);
            }

            $namaGambar = time() . '_' . $file->getName();
            $file->move(FCPATH . 'uploads/beras', $namaGambar);
        }

        $updateData = [
            'nama_beras'   => $this->request->getPost('nama_beras'),
            'jenis_beras'  => $this->request->getPost('jenis_beras'),
            'produsen'     => $this->request->getPost('produsen'),
            'kemasan'      => $this->request->getPost('kemasan'),
            'harga_per_kg' => $this->request->getPost('harga_per_kg'),
            'deskripsi'    => $this->request->getPost('deskripsi'),
            'gambar'       => $namaGambar,
        ];

        $this->berasModel->update($id, $updateData);

        return redirect()->to('/beras')->with('success', 'Data beras berhasil diperbarui.');
    }

    /**
     * Menghapus data entitas (Cascade delete diatur di level database)
     */
    public function delete($id)
    {
        $beras = $this->berasModel->find($id);
        
        if (!$beras) {
            return redirect()->to('/beras')->with('error', 'Data tidak ditemukan.');
        }

        // Peringatan jika ada penilaian terkait (opsional jika cascade aktif, namun baik untuk safety)
        $jumlahPenilaian = $this->penilaianModel->getJumlahPenilaian($id);
        if ($jumlahPenilaian > 0) {
            // Karena kita menggunakan CASCADE ON DELETE di tabel migration, data penilaian akan otomatis terhapus.
            // Namun flash message bisa memberi tahu user.
            $this->berasModel->delete($id);
            return redirect()->to('/beras')->with('success', 'Data beras beserta ' . $jumlahPenilaian . ' data penilaian terkait berhasil dihapus.');
        }

        $this->berasModel->delete($id);
        return redirect()->to('/beras')->with('success', 'Data beras berhasil dihapus.');
    }

    /**
     * Mengosongkan seluruh baris penilaian untuk entitas spesifik
     */
    public function resetNilai($id)
    {
        $this->penilaianModel->where('beras_id', $id)->delete();
        return redirect()->to('/beras')->with('success', 'Semua nilai penilaian berhasil direset.');
    }

    /**
     * Menampilkan form input nilai kriteria untuk entitas terkait
     */
    public function penilaian($id)
    {
        $entitas = $this->berasModel->find($id);
        
        if (!$entitas) {
            return redirect()->to('/beras')->with('error', 'Data tidak ditemukan.');
        }

        $kriteria = $this->kriteriaModel->getKriteriaWithKonversi();
        $penilaianRaw = $this->penilaianModel->getPenilaianByBeras($id);
        
        // Format array agar mudah dipetakan ke form: [kriteria_id => row_penilaian]
        $existing_penilaian = [];
        foreach ($penilaianRaw as $row) {
            $existing_penilaian[$row['kriteria_id']] = $row;
        }

        $data = [
            'title'              => 'Input Penilaian: ' . $entitas['nama_beras'],
            'entitas'            => $entitas,
            'kriteria'           => $kriteria,
            'existing_penilaian' => $existing_penilaian
        ];

        return view('beras/penilaian', $data);
    }

    /**
     * Memproses (Upsert) nilai matriks dari form penilaian
     */
    public function savePenilaian($id)
    {
        $kriteriaList = $this->kriteriaModel->findAll();

        $this->penilaianModel->db->transStart();

        foreach ($kriteriaList as $k) {
            $kriteriaId = $k['id'];
            $inputName = 'kriteria_' . $kriteriaId;
            $nilaiAsli = $this->request->getPost($inputName);

            if ($nilaiAsli !== null && $nilaiAsli !== '') {
                // Konversi nilai mentah menjadi desimal SPK (0.4, 0.6, 1.0, dll)
                $nilaiKonversi = $this->konversiModel->getNilaiKonversi($kriteriaId, $nilaiAsli);

                $existing = $this->penilaianModel->where([
                    'beras_id'    => $id,
                    'kriteria_id' => $kriteriaId
                ])->first();

                if ($existing) {
                    // Update jika sudah ada
                    $this->penilaianModel->update($existing['id'], [
                        'nilai_asli'     => $nilaiAsli,
                        'nilai_konversi' => $nilaiKonversi
                    ]);
                } else {
                    // Insert jika belum ada
                    $this->penilaianModel->insert([
                        'beras_id'       => $id,
                        'kriteria_id'    => $kriteriaId,
                        'nilai_asli'     => $nilaiAsli,
                        'nilai_konversi' => $nilaiKonversi
                    ]);
                }
            }
        }

        $this->penilaianModel->db->transComplete();

        if ($this->penilaianModel->db->transStatus() === false) {
            return redirect()->back()->with('error', 'Gagal menyimpan penilaian. Terjadi kesalahan pada database.');
        }

        return redirect()->to('/beras')->with('success', 'Penilaian kriteria berhasil disimpan.');
    }
}