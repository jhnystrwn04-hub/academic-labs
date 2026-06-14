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
            'title'          => 'Manajemen Kriteria',
            'kriteria'       => $kriteria,
            'totalBobot'     => $totalBobot,
            'jumlahKriteria' => $jumlahKriteria
        ];

        return view('kriteria/index', $data);
    }

    public function create()
    {
        $data = [
            'title'      => 'Tambah Kriteria',
            'totalBobot' => $this->kriteriaModel->getTotalBobot()
        ];
        return view('kriteria/create', $data);
    }

    public function store()
    {
        $rules = [
            'kode_kriteria' => 'required|is_unique[kriteria.kode_kriteria]',
            'nama_kriteria' => 'required',
            'bobot'         => 'required|decimal',
            'jenis'         => 'required|in_list[benefit,cost]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->kriteriaModel->save([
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

    public function edit($id)
    {
        $kriteria = $this->kriteriaModel->find($id);
        if (!$kriteria) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title'      => 'Edit Kriteria',
            'kriteria'   => $kriteria,
            'totalBobot' => $this->kriteriaModel->getTotalBobot()
        ];
        return view('kriteria/edit', $data);
    }

    public function update($id)
    {
        $kriteria = $this->kriteriaModel->find($id);
        
        $rules = [
            'kode_kriteria' => "required|is_unique[kriteria.kode_kriteria,id,{$id}]",
            'nama_kriteria' => 'required',
            'bobot'         => 'required|decimal',
            'jenis'         => 'required|in_list[benefit,cost]'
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
            'urutan'        => $this->request->getPost('urutan') ?: 0
        ]);

        return redirect()->to('/kriteria')->with('success', 'Kriteria berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->kriteriaModel->delete($id);
        return redirect()->to('/kriteria')->with('success', 'Kriteria beserta aturan konversinya berhasil dihapus.');
    }

    public function updateBobotBatch()
    {
        $bobotArray = $this->request->getPost('bobot');
        
        if (!is_array($bobotArray)) {
            return redirect()->back()->with('error', 'Data bobot tidak valid.');
        }

        $totalBobot = 0.0;
        foreach ($bobotArray as $id => $bobot) {
            $totalBobot += (float) $bobot;
        }

        // Toleransi error desimal pada PHP (mengecek apakah total persis 1.0000)
        if (abs($totalBobot - 1.0) > 0.0001) {
            return redirect()->back()->with('error', 'Total bobot harus persis 1.0000. Saat ini: ' . number_format($totalBobot, 4));
        }

        foreach ($bobotArray as $id => $bobot) {
            $this->kriteriaModel->update($id, ['bobot' => (float) $bobot]);
        }

        return redirect()->to('/kriteria')->with('success', 'Distribusi bobot kriteria berhasil diperbarui.');
    }

    public function konversi($id)
    {
        $kriteria = $this->kriteriaModel->find($id);
        if (!$kriteria) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title'    => 'Konversi Kriteria: ' . $kriteria['nama_kriteria'],
            'kriteria' => $kriteria,
            'konversi' => $this->konversiModel->getByKriteriaId($id)
        ];

        return view('kriteria/konversi', $data);
    }

    public function storeKonversi($id)
    {
        $rules = [
            'label'          => 'required',
            'nilai_min'      => 'permit_empty|numeric',
            'nilai_max'      => 'permit_empty|numeric',
            'nilai_konversi' => 'required|numeric'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->konversiModel->insert([
            'kriteria_id'    => $id,
            'label'          => $this->request->getPost('label'),
            'nilai_min'      => $this->request->getPost('nilai_min') !== '' ? $this->request->getPost('nilai_min') : null,
            'nilai_max'      => $this->request->getPost('nilai_max') !== '' ? $this->request->getPost('nilai_max') : null,
            'nilai_konversi' => $this->request->getPost('nilai_konversi')
        ]);

        return redirect()->back()->with('success', 'Aturan konversi berhasil ditambahkan.');
    }

    public function deleteKonversi($konversi_id)
    {
        $this->konversiModel->delete($konversi_id);
        return redirect()->back()->with('success', 'Aturan konversi berhasil dihapus.');
    }
}