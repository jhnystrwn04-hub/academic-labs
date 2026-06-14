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
            'title'      => 'Tambah Kriteria Baru',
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
            'jenis'         => 'required|in_list[benefit,cost]',
            'satuan'        => 'permit_empty',
            'urutan'        => 'required|integer'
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
            'urutan'        => $this->request->getPost('urutan')
        ]);

        return redirect()->to('/kriteria')->with('success', 'Data kriteria berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $kriteria = $this->kriteriaModel->find($id);
        if (!$kriteria) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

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
            'kode_kriteria' => 'required|is_unique[kriteria.kode_kriteria,id,'.$id.']',
            'nama_kriteria' => 'required',
            'bobot'         => 'required|decimal',
            'jenis'         => 'required|in_list[benefit,cost]',
            'urutan'        => 'required|integer'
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
            'urutan'        => $this->request->getPost('urutan')
        ]);

        return redirect()->to('/kriteria')->with('success', 'Data kriteria berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->kriteriaModel->delete($id);
        return redirect()->to('/kriteria')->with('success', 'Data kriteria beserta aturan konversinya berhasil dihapus.');
    }

    public function updateBobotBatch()
    {
        $bobotArray = $this->request->getPost('bobot');
        
        if (empty($bobotArray)) {
            return redirect()->back()->with('error', 'Data bobot tidak valid.');
        }

        $totalBobot = 0.0;
        foreach ($bobotArray as $bobot) {
            $totalBobot += (float) $bobot;
        }

        // Toleransi error float
        if (abs($totalBobot - 1.0) > 0.0001) {
            return redirect()->back()->with('error', 'Gagal: Total bobot saat ini adalah ' . number_format($totalBobot, 4) . '. Total bobot harus tepat 1.0000!');
        }

        foreach ($bobotArray as $kriteria_id => $nilai_bobot) {
            $this->kriteriaModel->update($kriteria_id, ['bobot' => $nilai_bobot]);
        }

        return redirect()->to('/kriteria')->with('success', 'Bobot kriteria berhasil diperbarui dan divalidasi.');
    }

    public function konversi($id)
    {
        $kriteria = $this->kriteriaModel->find($id);
        if (!$kriteria) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

        $konversi = $this->konversiModel->getByKriteriaId($id);

        $data = [
            'title'    => 'Aturan Konversi: ' . $kriteria['nama_kriteria'],
            'kriteria' => $kriteria,
            'konversi' => $konversi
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
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->konversiModel->insert([
            'kriteria_id'    => $id,
            'label'          => $this->request->getPost('label'),
            'nilai_min'      => $this->request->getPost('nilai_min') !== '' ? $this->request->getPost('nilai_min') : null,
            'nilai_max'      => $this->request->getPost('nilai_max') !== '' ? $this->request->getPost('nilai_max') : null,
            'nilai_konversi' => $this->request->getPost('nilai_konversi'),
        ]);

        return redirect()->to('/kriteria/konversi/'.$id)->with('success', 'Aturan konversi baru berhasil ditambahkan.');
    }

    public function deleteKonversi($id)
    {
        $konversi = $this->konversiModel->find($id);
        if ($konversi) {
            $this->konversiModel->delete($id);
            return redirect()->to('/kriteria/konversi/'.$konversi['kriteria_id'])->with('success', 'Aturan konversi dihapus.');
        }
        return redirect()->back()->with('error', 'Data tidak ditemukan.');
    }
}
