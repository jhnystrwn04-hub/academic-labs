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
        
        $data = [
            'title'          => 'Manajemen Kriteria SPK',
            'kriteria'       => $kriteria,
            'totalBobot'     => $totalBobot,
            'jumlahKriteria' => count($kriteria)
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
            'jenis'         => 'required|in_list[benefit,cost]'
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
            'urutan'        => (int) $this->request->getPost('urutan')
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
            'urutan'        => (int) $this->request->getPost('urutan')
        ]);

        return redirect()->to('/kriteria')->with('success', 'Data kriteria berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->kriteriaModel->delete($id); // Konversi terhapus otomatis via Cascade FK
        return redirect()->to('/kriteria')->with('success', 'Data kriteria berhasil dihapus.');
    }

    public function updateBobotBatch()
    {
        $bobotArray = $this->request->getPost('bobot');
        if (empty($bobotArray) || !is_array($bobotArray)) {
            return redirect()->back()->with('error', 'Data bobot tidak valid.');
        }

        $totalBobot = 0.0;
        foreach ($bobotArray as $bobot) {
            $totalBobot += (float) $bobot;
        }

        // Toleransi perbedaan presisi *floating point*
        if (abs($totalBobot - 1.0) > 0.0001) {
            return redirect()->back()->with('error', 'Total bobot tidak valid. Total harus persis 1.0000.');
        }

        foreach ($bobotArray as $id => $bobot) {
            $this->kriteriaModel->update($id, ['bobot' => $bobot]);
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
            'title'    => 'Aturan Konversi Kriteria',
            'kriteria' => $kriteria,
            'konversi' => $this->konversiModel->getByKriteriaId($id)
        ];
        return view('kriteria/konversi', $data);
    }

    public function storeKonversi($id)
    {
        $rules = [
            'label'          => 'required',
            'nilai_konversi' => 'required|decimal'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', 'Pastikan field Label dan Nilai Konversi terisi dengan benar.');
        }

        $nilai_min = $this->request->getPost('nilai_min');
        $nilai_max = $this->request->getPost('nilai_max');

        $this->konversiModel->insert([
            'kriteria_id'    => $id,
            'label'          => $this->request->getPost('label'),
            'nilai_min'      => ($nilai_min !== '') ? $nilai_min : null,
            'nilai_max'      => ($nilai_max !== '') ? $nilai_max : null,
            'nilai_konversi' => $this->request->getPost('nilai_konversi'),
            'keterangan'     => $this->request->getPost('keterangan')
        ]);

        return redirect()->to("/kriteria/konversi/{$id}")->with('success', 'Baris aturan konversi berhasil ditambahkan.');
    }

    public function deleteKonversi($konversi_id)
    {
        $konversi = $this->konversiModel->find($konversi_id);
        if ($konversi) {
            $kriteria_id = $konversi['kriteria_id'];
            $this->konversiModel->delete($konversi_id);
            return redirect()->to("/kriteria/konversi/{$kriteria_id}")->with('success', 'Baris aturan konversi dihapus.');
        }
        return redirect()->back()->with('error', 'Data tidak ditemukan.');
    }
}