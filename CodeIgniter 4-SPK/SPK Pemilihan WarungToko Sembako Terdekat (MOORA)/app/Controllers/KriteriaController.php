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

    public function index()
    {
        $kriteria = $this->kriteriaModel->getKriteriaWithKonversi();
        $totalBobot = $this->kriteriaModel->getTotalBobot();
        $jumlahKriteria = count($kriteria);

        $data = [
            'kriteria'       => $kriteria,
            'totalBobot'     => $totalBobot,
            'jumlahKriteria' => $jumlahKriteria
        ];

        return view('kriteria/index', $data);
    }

    public function create()
    {
        $data = [
            'totalBobot' => $this->kriteriaModel->getTotalBobot()
        ];
        return view('kriteria/create', $data);
    }

    public function store()
    {
        $rules = [
            'kode_kriteria' => 'required|is_unique[kriteria.kode_kriteria]',
            'nama_kriteria' => 'required|min_length[3]',
            'bobot'         => 'required|decimal',
            'jenis'         => 'required|in_list[benefit,cost]',
            'urutan'        => 'permit_empty|integer'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->kriteriaModel->insert([
            'kode_kriteria' => $this->request->getPost('kode_kriteria'),
            'nama_kriteria' => $this->request->getPost('nama_kriteria'),
            'bobot'         => $this->request->getPost('bobot'),
            'jenis'         => $this->request->getPost('jenis'),
            'satuan'        => $this->request->getPost('satuan'),
            'keterangan'    => $this->request->getPost('keterangan'),
            'urutan'        => $this->request->getPost('urutan') ?? 0
        ]);

        return redirect()->to('/kriteria')->with('success', 'Data kriteria berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $kriteria = $this->kriteriaModel->find($id);
        
        if (!$kriteria) {
            return redirect()->to('/kriteria')->with('error', 'Kriteria tidak ditemukan.');
        }

        $data = [
            'kriteria'   => $kriteria,
            'totalBobot' => $this->kriteriaModel->getTotalBobot()
        ];

        return view('kriteria/edit', $data);
    }

    public function update($id)
    {
        $rules = [
            'kode_kriteria' => "required|is_unique[kriteria.kode_kriteria,id,{$id}]",
            'nama_kriteria' => 'required|min_length[3]',
            'bobot'         => 'required|decimal',
            'jenis'         => 'required|in_list[benefit,cost]',
            'urutan'        => 'permit_empty|integer'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->kriteriaModel->update($id, [
            'kode_kriteria' => $this->request->getPost('kode_kriteria'),
            'nama_kriteria' => $this->request->getPost('nama_kriteria'),
            'bobot'         => $this->request->getPost('bobot'),
            'jenis'         => $this->request->getPost('jenis'),
            'satuan'        => $this->request->getPost('satuan'),
            'keterangan'    => $this->request->getPost('keterangan'),
            'urutan'        => $this->request->getPost('urutan') ?? 0
        ]);

        return redirect()->to('/kriteria')->with('success', 'Data kriteria berhasil diperbarui.');
    }

    public function delete($id)
    {
        $kriteria = $this->kriteriaModel->find($id);
        
        if (!$kriteria) {
            return redirect()->to('/kriteria')->with('error', 'Kriteria tidak ditemukan.');
        }

        // Konversi akan terhapus secara otomatis oleh CASCADE di database
        $this->kriteriaModel->delete($id);

        return redirect()->to('/kriteria')->with('success', 'Data kriteria berhasil dihapus.');
    }

    public function updateBobotBatch()
    {
        $bobotArray = $this->request->getPost('bobot');
        
        if (!$bobotArray || !is_array($bobotArray)) {
            return redirect()->to('/kriteria')->with('error', 'Data bobot tidak valid.');
        }

        $totalBobot = 0.0;
        foreach ($bobotArray as $b) {
            $totalBobot += (float) $b;
        }

        // Cek toleransi selisih 0.0001
        if (abs($totalBobot - 1.0) > 0.0001) {
            return redirect()->to('/kriteria')->with('error', 'Gagal menyimpan. Total distribusi bobot harus persis 1.0000. Total Anda: ' . number_format($totalBobot, 4));
        }

        // Lakukan update per kriteria
        foreach ($bobotArray as $kriteriaId => $bobotBaru) {
            $this->kriteriaModel->update($kriteriaId, [
                'bobot' => (float) $bobotBaru
            ]);
        }

        return redirect()->to('/kriteria')->with('success', 'Distribusi bobot kriteria berhasil diperbarui secara massal.');
    }

    public function konversi($id)
    {
        $kriteria = $this->kriteriaModel->find($id);

        if (!$kriteria) {
            return redirect()->to('/kriteria')->with('error', 'Kriteria tidak ditemukan.');
        }

        $konversiList = $this->konversiModel->getByKriteriaId($id);

        $data = [
            'kriteria' => $kriteria,
            'konversi' => $konversiList
        ];

        return view('kriteria/konversi', $data);
    }

    public function storeKonversi($id)
    {
        $rules = [
            'label'          => 'required',
            'nilai_min'      => 'permit_empty|decimal',
            'nilai_max'      => 'permit_empty|decimal',
            'nilai_konversi' => 'required|decimal'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Data tidak valid. Cek kembali form konversi.');
        }

        $this->konversiModel->insert([
            'kriteria_id'    => $id,
            'label'          => $this->request->getPost('label'),
            'nilai_min'      => $this->request->getPost('nilai_min') !== '' ? $this->request->getPost('nilai_min') : null,
            'nilai_max'      => $this->request->getPost('nilai_max') !== '' ? $this->request->getPost('nilai_max') : null,
            'nilai_konversi' => $this->request->getPost('nilai_konversi'),
            'keterangan'     => $this->request->getPost('keterangan')
        ]);

        return redirect()->to('/kriteria/konversi/' . $id)->with('success', 'Baris konversi berhasil ditambahkan.');
    }

    public function deleteKonversi($konversi_id)
    {
        $konversi = $this->konversiModel->find($konversi_id);

        if (!$konversi) {
            return redirect()->back()->with('error', 'Data konversi tidak ditemukan.');
        }

        $kriteria_id = $konversi['kriteria_id'];
        $this->konversiModel->delete($konversi_id);

        return redirect()->to('/kriteria/konversi/' . $kriteria_id)->with('success', 'Baris konversi berhasil dihapus.');
    }
}
