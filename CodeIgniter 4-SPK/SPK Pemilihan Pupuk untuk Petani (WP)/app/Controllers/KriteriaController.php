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
            'title'          => 'Manajemen Kriteria & Bobot',
            'kriteria'       => $kriteria,
            'total_bobot'    => $totalBobot,
            'jumlah_kriteria'=> $jumlahKriteria
        ];

        return view('kriteria/index', $data);
    }

    public function create()
    {
        $data = [
            'title'       => 'Tambah Kriteria Baru',
            'total_bobot' => $this->kriteriaModel->getTotalBobot()
        ];
        return view('kriteria/create', $data);
    }

    public function store()
    {
        $rules = [
            'kode_kriteria' => 'required|is_unique[kriteria.kode_kriteria]',
            'nama_kriteria' => 'required|min_length[3]|max_length[100]',
            'bobot'         => 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[1]',
            'jenis'         => 'required|in_list[benefit,cost]',
            'satuan'        => 'permit_empty|max_length[50]',
            'urutan'        => 'permit_empty|integer'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $insertData = [
            'kode_kriteria' => $this->request->getPost('kode_kriteria'),
            'nama_kriteria' => $this->request->getPost('nama_kriteria'),
            'bobot'         => $this->request->getPost('bobot'),
            'jenis'         => $this->request->getPost('jenis'),
            'satuan'        => $this->request->getPost('satuan'),
            'keterangan'    => $this->request->getPost('keterangan'),
            'urutan'        => $this->request->getPost('urutan') ?? 0
        ];

        $this->kriteriaModel->insert($insertData);
        return redirect()->to('/kriteria')->with('success', 'Data kriteria berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $kriteriaDetail = $this->kriteriaModel->find($id);
        if (!$kriteriaDetail) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Kriteria tidak ditemukan');
        }

        $data = [
            'title'       => 'Edit Kriteria',
            'kriteria'    => $kriteriaDetail,
            'total_bobot' => $this->kriteriaModel->getTotalBobot()
        ];
        return view('kriteria/edit', $data);
    }

    public function update($id)
    {
        $kriteriaExist = $this->kriteriaModel->find($id);
        $isUniqueKode = ($this->request->getPost('kode_kriteria') !== $kriteriaExist['kode_kriteria']) 
                        ? '|is_unique[kriteria.kode_kriteria]' 
                        : '';

        $rules = [
            'kode_kriteria' => 'required' . $isUniqueKode,
            'nama_kriteria' => 'required|min_length[3]|max_length[100]',
            'bobot'         => 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[1]',
            'jenis'         => 'required|in_list[benefit,cost]',
            'satuan'        => 'permit_empty|max_length[50]',
            'urutan'        => 'permit_empty|integer'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $updateData = [
            'kode_kriteria' => $this->request->getPost('kode_kriteria'),
            'nama_kriteria' => $this->request->getPost('nama_kriteria'),
            'bobot'         => $this->request->getPost('bobot'),
            'jenis'         => $this->request->getPost('jenis'),
            'satuan'        => $this->request->getPost('satuan'),
            'keterangan'    => $this->request->getPost('keterangan'),
            'urutan'        => $this->request->getPost('urutan') ?? 0
        ];

        $this->kriteriaModel->update($id, $updateData);
        return redirect()->to('/kriteria')->with('success', 'Data kriteria berhasil diperbarui.');
    }

    public function delete($id)
    {
        // Pengecekan ada di cascade database
        $this->kriteriaModel->delete($id);
        return redirect()->to('/kriteria')->with('success', 'Kriteria beserta tabel konversinya berhasil dihapus.');
    }

    public function updateBobotBatch()
    {
        $bobotInput = $this->request->getPost('bobot');
        if (!$bobotInput || !is_array($bobotInput)) {
            return redirect()->to('/kriteria')->with('error', 'Data input bobot tidak valid.');
        }

        $totalBobot = 0.0;
        foreach ($bobotInput as $b) {
            $totalBobot += (float) $b;
        }

        // Toleransi precision float
        if (abs($totalBobot - 1.0) >= 0.00005) {
            return redirect()->back()->with('error', 'Update dibatalkan! Total bobot harus bernilai 1.0000. Total Anda: ' . number_format($totalBobot, 4));
        }

        // Update ke database
        foreach ($bobotInput as $id => $valBobot) {
            $this->kriteriaModel->update($id, ['bobot' => $valBobot]);
        }

        return redirect()->to('/kriteria')->with('success', 'Bobot distribusi kriteria berhasil diperbarui dan kini bernilai 1.0000.');
    }

    public function konversi($id)
    {
        $kriteriaDetail = $this->kriteriaModel->find($id);
        if (!$kriteriaDetail) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Kriteria tidak ditemukan');
        }

        $data = [
            'title'    => 'Konversi Kriteria: ' . $kriteriaDetail['kode_kriteria'],
            'kriteria' => $kriteriaDetail,
            'konversi' => $this->konversiModel->getByKriteriaId($id)
        ];

        return view('kriteria/konversi', $data);
    }

    public function storeKonversi($id)
    {
        $rules = [
            'label'          => 'required|max_length[100]',
            'nilai_min'      => 'permit_empty|numeric',
            'nilai_max'      => 'permit_empty|numeric',
            'nilai_konversi' => 'required|numeric'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $insertData = [
            'kriteria_id'    => $id,
            'label'          => $this->request->getPost('label'),
            'nilai_min'      => $this->request->getPost('nilai_min') !== '' ? $this->request->getPost('nilai_min') : null,
            'nilai_max'      => $this->request->getPost('nilai_max') !== '' ? $this->request->getPost('nilai_max') : null,
            'nilai_konversi' => $this->request->getPost('nilai_konversi')
        ];

        $this->konversiModel->insert($insertData);
        return redirect()->back()->with('success', 'Aturan konversi baru berhasil ditambahkan.');
    }

    public function deleteKonversi($id)
    {
        $this->konversiModel->delete($id);
        return redirect()->back()->with('success', 'Aturan konversi berhasil dihapus.');
    }
}