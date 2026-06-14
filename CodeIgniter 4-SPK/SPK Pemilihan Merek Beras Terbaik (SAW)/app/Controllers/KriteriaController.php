<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\KriteriaModel;
use App\Models\KonversiKriteriaModel;

class KriteriaController extends BaseController
{
    protected $kriteriaModel;
    protected $konversiModel;

    public function __construct()
    {
        $this->kriteriaModel = new KriteriaModel();
        $this->konversiModel = new KonversiKriteriaModel();
    }

    /**
     * Menampilkan daftar kriteria beserta bobot dan konversinya
     */
    public function index()
    {
        $kriteria     = $this->kriteriaModel->getKriteriaWithKonversi();
        $totalBobot   = $this->kriteriaModel->getTotalBobot();
        $jumlahKriteria = count($kriteria);

        $data = [
            'title'          => 'Manajemen Data Kriteria',
            'kriteria'       => $kriteria,
            'totalBobot'     => $totalBobot,
            'jumlahKriteria' => $jumlahKriteria
        ];

        return view('kriteria/index', $data);
    }

    /**
     * Form tambah kriteria baru
     */
    public function create()
    {
        $data = [
            'title'      => 'Tambah Kriteria Baru',
            'totalBobot' => $this->kriteriaModel->getTotalBobot()
        ];

        return view('kriteria/create', $data);
    }

    /**
     * Menyimpan kriteria baru
     */
    public function store()
    {
        if (!$this->validate([
            'kode_kriteria' => 'required|is_unique[kriteria.kode_kriteria]',
            'nama_kriteria' => 'required',
            'bobot'         => 'required|numeric',
            'jenis'         => 'required|in_list[benefit,cost]'
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->kriteriaModel->insert([
            'kode_kriteria' => $this->request->getPost('kode_kriteria'),
            'nama_kriteria' => $this->request->getPost('nama_kriteria'),
            'bobot'         => $this->request->getPost('bobot'),
            'jenis'         => $this->request->getPost('jenis'),
            'satuan'        => $this->request->getPost('satuan'),
            'keterangan'    => $this->request->getPost('keterangan'),
            'urutan'        => $this->request->getPost('urutan') ?: 0
        ]);

        return redirect()->to('/kriteria')->with('success', 'Kriteria berhasil ditambahkan.');
    }

    /**
     * Form edit kriteria
     */
    public function edit($id)
    {
        $kriteria = $this->kriteriaModel->find($id);
        if (!$kriteria) {
            return redirect()->to('/kriteria')->with('error', 'Kriteria tidak ditemukan.');
        }

        // Hitung bobot lain (total bobot dikurangi bobot kriteria ini)
        $totalBobotLain = $this->kriteriaModel->getTotalBobot() - $kriteria['bobot'];

        $data = [
            'title'          => 'Edit Kriteria',
            'kriteria'       => $kriteria,
            'totalBobotLain' => $totalBobotLain
        ];

        return view('kriteria/edit', $data);
    }

    /**
     * Memperbarui kriteria
     */
    public function update($id)
    {
        if (!$this->validate([
            'nama_kriteria' => 'required',
            'bobot'         => 'required|numeric',
            'jenis'         => 'required|in_list[benefit,cost]'
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->kriteriaModel->update($id, [
            'nama_kriteria' => $this->request->getPost('nama_kriteria'),
            'bobot'         => $this->request->getPost('bobot'),
            'jenis'         => $this->request->getPost('jenis'),
            'satuan'        => $this->request->getPost('satuan'),
            'keterangan'    => $this->request->getPost('keterangan'),
            'urutan'        => $this->request->getPost('urutan') ?: 0
        ]);

        return redirect()->to('/kriteria')->with('success', 'Kriteria berhasil diperbarui.');
    }

    /**
     * Menghapus kriteria (beserta konversinya via Cascade)
     */
    public function delete($id)
    {
        $this->kriteriaModel->delete($id);
        return redirect()->to('/kriteria')->with('success', 'Kriteria berhasil dihapus.');
    }

    /**
     * Memperbarui bobot secara massal melalui Modal Atur Bobot
     */
    public function updateBobotBatch()
    {
        $bobotArray = $this->request->getPost('bobot');
        
        if (empty($bobotArray)) {
            return redirect()->back()->with('error', 'Data bobot tidak ditemukan.');
        }

        $totalKalkulasi = 0.0;
        foreach ($bobotArray as $kriteriaId => $nilaiBobot) {
            $totalKalkulasi += (float) $nilaiBobot;
        }

        // Toleransi floating point untuk 1.0000
        if (abs($totalKalkulasi - 1.0) > 0.0001) {
            return redirect()->back()->with('error', 'Total bobot harus persis 1.0000. Total Anda: ' . number_format($totalKalkulasi, 4));
        }

        $this->kriteriaModel->db->transStart();
        foreach ($bobotArray as $kriteriaId => $nilaiBobot) {
            $this->kriteriaModel->update($kriteriaId, ['bobot' => (float) $nilaiBobot]);
        }
        $this->kriteriaModel->db->transComplete();

        if ($this->kriteriaModel->db->transStatus() === false) {
            return redirect()->back()->with('error', 'Terjadi kesalahan sistem saat menyimpan bobot.');
        }

        return redirect()->to('/kriteria')->with('success', 'Bobot kriteria berhasil diperbarui.');
    }

    /**
     * Menampilkan daftar konversi untuk 1 kriteria
     */
    public function konversi($id)
    {
        $kriteria = $this->kriteriaModel->find($id);
        if (!$kriteria) {
            return redirect()->to('/kriteria')->with('error', 'Kriteria tidak ditemukan.');
        }

        $konversiList = $this->konversiModel->getByKriteriaId($id);

        $data = [
            'title'    => 'Konversi: ' . $kriteria['nama_kriteria'],
            'kriteria' => $kriteria,
            'konversi' => $konversiList
        ];

        return view('kriteria/konversi', $data);
    }

    /**
     * Menyimpan baris konversi kriteria baru
     */
    public function storeKonversi($kriteriaId)
    {
        if (!$this->validate([
            'label'          => 'required',
            'nilai_konversi' => 'required|numeric'
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Konversi nilai empty string ke null agar masuk database dengan benar
        $nilai_min = $this->request->getPost('nilai_min');
        $nilai_max = $this->request->getPost('nilai_max');

        $this->konversiModel->insert([
            'kriteria_id'    => $kriteriaId,
            'label'          => $this->request->getPost('label'),
            'nilai_min'      => ($nilai_min !== '') ? $nilai_min : null,
            'nilai_max'      => ($nilai_max !== '') ? $nilai_max : null,
            'nilai_konversi' => $this->request->getPost('nilai_konversi')
        ]);

        return redirect()->back()->with('success', 'Baris konversi berhasil ditambahkan.');
    }

    /**
     * Menghapus baris konversi
     */
    public function deleteKonversi($konversiId)
    {
        $this->konversiModel->delete($konversiId);
        return redirect()->back()->with('success', 'Baris konversi berhasil dihapus.');
    }
}