<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\TokoSembakoModel;
use App\Models\KriteriaModel;
use App\Models\PenilaianModel;
use App\Models\KonversiKriteriaModel;

class TokoSembakoController extends BaseController
{
    protected $tokoModel;
    protected $kriteriaModel;
    protected $penilaianModel;
    protected $konversiModel;

    public function __construct()
    {
        $this->tokoModel      = new TokoSembakoModel();
        $this->kriteriaModel  = new KriteriaModel();
        $this->penilaianModel = new PenilaianModel();
        $this->konversiModel  = new KonversiKriteriaModel();
    }

    public function index()
    {
        $keyword = $this->request->getGet('q');
        $totalKriteria = $this->kriteriaModel->countAllResults();

        // Menyusun query builder untuk join dan perhitungan jumlah terisi
        $this->tokoModel->select('toko_sembako.*, COUNT(penilaian.id) as jumlah_terisi')
                        ->join('penilaian', 'penilaian.toko_id = toko_sembako.id', 'left')
                        ->groupBy('toko_sembako.id');

        if (!empty($keyword)) {
            $this->tokoModel->groupStart()
                            ->like('toko_sembako.nama_toko', $keyword)
                            ->orLike('toko_sembako.kode_toko', $keyword)
                            ->orLike('toko_sembako.alamat', $keyword)
                            ->groupEnd();
        }

        $data = [
            'toko_sembako'  => $this->tokoModel->paginate(10),
            'pager'         => $this->tokoModel->pager,
            'total_count'   => $this->tokoModel->countAllResults(false), // Menghitung tanpa reset query
            'keyword'       => $keyword,
            'totalKriteria' => $totalKriteria
        ];

        return view('toko_sembako/index', $data);
    }

    public function create()
    {
        return view('toko_sembako/create');
    }

    public function store()
    {
        $rules = [
            'nama_toko'       => 'required|min_length[3]|max_length[100]',
            'alamat'          => 'required',
            'kontak'          => 'permit_empty|max_length[20]',
            'jam_operasional' => 'permit_empty|max_length[50]',
            'foto'            => 'permit_empty|max_size[foto,2048]|is_image[foto]|mime_in[foto,image/jpg,image/jpeg,image/png,image/gif,image/webp]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Generate kode otomatis (contoh: TS001, TS002)
        $lastToko = $this->tokoModel->orderBy('id', 'DESC')->first();
        $lastNumber = 0;
        if ($lastToko && preg_match('/TS(\d+)/', $lastToko['kode_toko'], $matches)) {
            $lastNumber = (int) $matches[1];
        }
        $newCode = 'TS' . str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);

        // Handle upload foto
        $namaFoto = null;
        $fileFoto = $this->request->getFile('foto');
        if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            $namaFoto = time() . '_' . $fileFoto->getName();
            $fileFoto->move(FCPATH . 'uploads/toko_sembako/', $namaFoto);
        }

        $dataInsert = [
            'kode_toko'       => $newCode,
            'nama_toko'       => $this->request->getPost('nama_toko'),
            'alamat'          => $this->request->getPost('alamat'),
            'kontak'          => $this->request->getPost('kontak'),
            'jam_operasional' => $this->request->getPost('jam_operasional'),
            'deskripsi'       => $this->request->getPost('deskripsi'),
            'foto'            => $namaFoto,
        ];

        $this->tokoModel->insert($dataInsert);

        return redirect()->to('/toko_sembako')->with('success', 'Data toko sembako berhasil ditambahkan.');
    }

    public function show($id)
    {
        $toko = $this->tokoModel->getTokoSembakoWithPenilaian($id);

        if (empty($toko)) {
            // Fallback jika belum ada penilaian
            $tokoBase = $this->tokoModel->find($id);
            if (!$tokoBase) {
                return redirect()->to('/toko_sembako')->with('error', 'Data tidak ditemukan.');
            }
            $toko = [$tokoBase];
        }

        // Ambil konversi untuk ditampilkan sebagai referensi
        $kriteria = $this->kriteriaModel->getKriteriaWithKonversi();

        $data = [
            'toko'     => $toko,
            'kriteria' => $kriteria
        ];

        return view('toko_sembako/detail', $data);
    }

    public function edit($id)
    {
        $toko = $this->tokoModel->find($id);

        if (!$toko) {
            return redirect()->to('/toko_sembako')->with('error', 'Data tidak ditemukan.');
        }

        $data = [
            'toko' => $toko
        ];

        return view('toko_sembako/edit', $data);
    }

    public function update($id)
    {
        $rules = [
            'nama_toko'       => 'required|min_length[3]|max_length[100]',
            'alamat'          => 'required',
            'kontak'          => 'permit_empty|max_length[20]',
            'jam_operasional' => 'permit_empty|max_length[50]',
            'foto'            => 'permit_empty|max_size[foto,2048]|is_image[foto]|mime_in[foto,image/jpg,image/jpeg,image/png,image/gif,image/webp]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $tokoLama = $this->tokoModel->find($id);

        // Handle upload foto baru
        $fileFoto = $this->request->getFile('foto');
        $namaFoto = $tokoLama['foto'] ?? null; // Pertahankan foto lama
        if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            // Hapus foto lama jika ada
            if (!empty($tokoLama['foto'])) {
                $oldPath = FCPATH . 'uploads/toko_sembako/' . $tokoLama['foto'];
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }
            $namaFoto = time() . '_' . $fileFoto->getName();
            $fileFoto->move(FCPATH . 'uploads/toko_sembako/', $namaFoto);
        }

        $dataUpdate = [
            'nama_toko'       => $this->request->getPost('nama_toko'),
            'alamat'          => $this->request->getPost('alamat'),
            'kontak'          => $this->request->getPost('kontak'),
            'jam_operasional' => $this->request->getPost('jam_operasional'),
            'deskripsi'       => $this->request->getPost('deskripsi'),
            'foto'            => $namaFoto,
        ];

        $this->tokoModel->update($id, $dataUpdate);

        return redirect()->to('/toko_sembako')->with('success', 'Data toko sembako berhasil diperbarui.');
    }

    public function delete($id)
    {
        $toko = $this->tokoModel->find($id);

        if (!$toko) {
            return redirect()->to('/toko_sembako')->with('error', 'Data tidak ditemukan.');
        }

        $jumlahPenilaian = $this->penilaianModel->getJumlahPenilaian($id);

        // Hapus entitas (database FK cascade akan menghapus penilaian secara otomatis)
        $this->tokoModel->delete($id);

        $message = 'Data berhasil dihapus.';
        if ($jumlahPenilaian > 0) {
            $message = 'Data beserta ' . $jumlahPenilaian . ' baris penilaian terkait berhasil dihapus.';
        }

        return redirect()->to('/toko_sembako')->with('success', $message);
    }

    public function resetNilai($id)
    {
        // Menghapus semua penilaian berdasarkan ID entitas
        $this->penilaianModel->where('toko_id', $id)->delete();

        return redirect()->to('/toko_sembako')->with('success', 'Semua nilai penilaian berhasil direset.');
    }

    public function penilaian($id)
    {
        $entitas = $this->tokoModel->find($id);

        if (!$entitas) {
            return redirect()->to('/toko_sembako')->with('error', 'Data tidak ditemukan.');
        }

        $kriteria = $this->kriteriaModel->getKriteriaWithKonversi();
        $penilaianDB = $this->penilaianModel->getPenilaianByTokoSembako($id);

        // Format array existing penilaian agar mudah diakses di view
        $existing_penilaian = [];
        foreach ($penilaianDB as $row) {
            $existing_penilaian[$row['kriteria_id']] = $row;
        }

        $data = [
            'entitas'            => $entitas,
            'kriteria'           => $kriteria,
            'existing_penilaian' => $existing_penilaian
        ];

        return view('toko_sembako/penilaian', $data);
    }

    public function savePenilaian($id)
    {
        $kriteriaList = $this->kriteriaModel->findAll();

        foreach ($kriteriaList as $k) {
            $kriteriaId = $k['id'];
            $nilaiAsli = $this->request->getPost('kriteria_' . $kriteriaId);

            if ($nilaiAsli !== null && $nilaiAsli !== '') {
                // Mendapatkan nilai konversi menggunakan model
                $nilaiKonversi = $this->konversiModel->getNilaiKonversi($kriteriaId, $nilaiAsli);

                // Pengecekan data existing (UPSERT logic)
                $existing = $this->penilaianModel->where(['toko_id' => $id, 'kriteria_id' => $kriteriaId])->first();

                if ($existing) {
                    $this->penilaianModel->update($existing['id'], [
                        'nilai_asli'     => $nilaiAsli,
                        'nilai_konversi' => $nilaiKonversi
                    ]);
                } else {
                    $this->penilaianModel->insert([
                        'toko_id'        => $id,
                        'kriteria_id'    => $kriteriaId,
                        'nilai_asli'     => $nilaiAsli,
                        'nilai_konversi' => $nilaiKonversi
                    ]);
                }
            }
        }

        return redirect()->to('/toko_sembako')->with('success', 'Nilai penilaian berhasil disimpan.');
    }
}
