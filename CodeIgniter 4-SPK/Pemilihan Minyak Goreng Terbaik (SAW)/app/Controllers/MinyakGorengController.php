<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\MinyakGorengModel;
use App\Models\KriteriaModel;
use App\Models\PenilaianModel;
use App\Models\KonversiKriteriaModel;

class MinyakGorengController extends BaseController
{
    protected $minyakModel;
    protected $kriteriaModel;
    protected $penilaianModel;
    protected $konversiModel;

    public function __construct()
    {
        $this->minyakModel    = new MinyakGorengModel();
        $this->kriteriaModel  = new KriteriaModel();
        $this->penilaianModel = new PenilaianModel();
        $this->konversiModel  = new KonversiKriteriaModel();
    }

    public function index()
    {
        $keyword = $this->request->getGet('q');
        $totalKriteria = $this->kriteriaModel->countAllResults();

        // Menggunakan subquery untuk menghitung jumlah_terisi agar pagination CI4 tidak error akibat GROUP BY
        $this->minyakModel->select('minyak_goreng.*, (SELECT COUNT(id) FROM penilaian WHERE penilaian.minyak_goreng_id = minyak_goreng.id) as jumlah_terisi');

        if (!empty($keyword)) {
            $this->minyakModel->groupStart()
                              ->like('nama_minyak', $keyword)
                              ->orLike('kode_minyak', $keyword)
                              ->groupEnd();
        }

        $data = [
            'title'         => 'Manajemen Minyak Goreng',
            'minyak_goreng' => $this->minyakModel->paginate(10, 'default'),
            'pager'         => $this->minyakModel->pager,
            'totalKriteria' => $totalKriteria,
            'keyword'       => $keyword,
            'totalCount'    => $this->minyakModel->countAllResults(false) // false agar query sebelumnya tidak di-reset
        ];

        return view('minyak_goreng/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Minyak Goreng'
        ];

        return view('minyak_goreng/create', $data);
    }

    public function store()
    {
        $rules = [
            'nama_minyak' => 'required|min_length[3]|max_length[100]',
            'gambar'      => 'max_size[gambar,2048]|is_image[gambar]|mime_in[gambar,image/jpg,image/jpeg,image/png,image/gif,image/webp]',
            'deskripsi'   => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Handle File Upload
        $fileGambar = $this->request->getFile('gambar');
        $namaGambar = null;

        if ($fileGambar && $fileGambar->isValid() && !$fileGambar->hasMoved()) {
            $namaGambar = time() . '_' . $fileGambar->getName();
            $fileGambar->move(FCPATH . 'uploads/alternatif', $namaGambar);
        }

        // Generate kode_minyak otomatis (Contoh: M001, M002)
        $lastData = $this->minyakModel->orderBy('id', 'DESC')->first();
        $lastNumber = $lastData ? (int) substr($lastData['kode_minyak'], 1) : 0;
        $newCode = 'M' . str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);

        $this->minyakModel->insert([
            'kode_minyak' => $newCode,
            'nama_minyak' => $this->request->getPost('nama_minyak'),
            'gambar'      => $namaGambar,
            'deskripsi'   => $this->request->getPost('deskripsi')
        ]);

        return redirect()->to('/minyak-goreng')->with('success', 'Data minyak goreng berhasil ditambahkan.');
    }

    public function show($id)
    {
        $minyak = $this->minyakModel->find($id);

        if (!$minyak) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title'     => 'Detail Minyak Goreng',
            'minyak'    => $minyak,
            'penilaian' => $this->minyakModel->getMinyakGorengWithPenilaian($id),
            'kriteria'  => $this->kriteriaModel->getKriteriaWithKonversi()
        ];

        return view('minyak_goreng/show', $data);
    }

    public function edit($id)
    {
        $minyak = $this->minyakModel->find($id);

        if (!$minyak) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title'  => 'Edit Minyak Goreng',
            'minyak' => $minyak
        ];

        return view('minyak_goreng/edit', $data);
    }

    public function update($id)
    {
        $rules = [
            'nama_minyak' => 'required|min_length[3]|max_length[100]',
            'gambar'      => 'max_size[gambar,2048]|is_image[gambar]|mime_in[gambar,image/jpg,image/jpeg,image/png,image/gif,image/webp]',
            'deskripsi'   => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $minyakLama = $this->minyakModel->find($id);
        $namaGambar = $minyakLama['gambar'];
        $fileGambar = $this->request->getFile('gambar');

        if ($fileGambar && $fileGambar->isValid() && !$fileGambar->hasMoved()) {
            // Hapus gambar lama jika ada
            if ($namaGambar && file_exists(FCPATH . 'uploads/alternatif/' . $namaGambar)) {
                unlink(FCPATH . 'uploads/alternatif/' . $namaGambar);
            }
            $namaGambar = time() . '_' . $fileGambar->getName();
            $fileGambar->move(FCPATH . 'uploads/alternatif', $namaGambar);
        }

        $this->minyakModel->update($id, [
            'nama_minyak' => $this->request->getPost('nama_minyak'),
            'gambar'      => $namaGambar,
            'deskripsi'   => $this->request->getPost('deskripsi')
        ]);

        return redirect()->to('/minyak-goreng')->with('success', 'Data minyak goreng berhasil diperbarui.');
    }

    public function delete($id)
    {
        $minyak = $this->minyakModel->find($id);
        
        // Pengecekan data penilaian terkait
        $jumlahPenilaian = $this->penilaianModel->where('minyak_goreng_id', $id)->countAllResults();
        
        if ($jumlahPenilaian > 0) {
            // Cascade on delete di database akan menghapus child rows, 
            // namun memberi flashdata sebagai log aktivitas untuk user
            session()->setFlashdata('warning', "Data dihapus beserta {$jumlahPenilaian} riwayat penilaian terkait.");
        } else {
            session()->setFlashdata('success', 'Data minyak goreng berhasil dihapus.');
        }

        // Hapus file gambar jika ada
        if ($minyak && $minyak['gambar'] && file_exists(FCPATH . 'uploads/alternatif/' . $minyak['gambar'])) {
            unlink(FCPATH . 'uploads/alternatif/' . $minyak['gambar']);
        }

        $this->minyakModel->delete($id);

        return redirect()->to('/minyak-goreng');
    }

    public function resetNilai($id)
    {
        $this->penilaianModel->where('minyak_goreng_id', $id)->delete();

        return redirect()->to('/minyak-goreng')->with('success', 'Semua nilai penilaian berhasil direset.');
    }

    public function penilaian($id)
    {
        $minyak = $this->minyakModel->find($id);

        if (!$minyak) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Mapping existing penilaian agar mudah dicek di view
        $rawPenilaian = $this->penilaianModel->getPenilaianByMinyakGoreng($id);
        $existingPenilaian = [];
        foreach ($rawPenilaian as $row) {
            $existingPenilaian[$row['kriteria_id']] = $row;
        }

        $data = [
            'title'              => 'Form Penilaian Kriteria',
            'minyak'             => $minyak,
            'kriteria'           => $this->kriteriaModel->getKriteriaWithKonversi(),
            'existing_penilaian' => $existingPenilaian
        ];

        return view('minyak_goreng/penilaian', $data);
    }

    public function savePenilaian($id)
    {
        $nilaiAsli = $this->request->getPost('nilai_asli'); // Format array: name="nilai_asli[kriteria_id]"

        if (empty($nilaiAsli) || !is_array($nilaiAsli)) {
            return redirect()->back()->with('error', 'Tidak ada data nilai yang dikirim.');
        }

        foreach ($nilaiAsli as $kriteriaId => $asli) {
            if ($asli === '' || $asli === null) {
                continue; // Lewati jika form input kosong
            }

            // Dapatkan nilai konversi sesuai master rules
            $konversi = $this->konversiModel->getNilaiKonversi($kriteriaId, $asli);

            $existing = $this->penilaianModel->where([
                'minyak_goreng_id' => $id,
                'kriteria_id'      => $kriteriaId
            ])->first();

            if ($existing) {
                // Update jika data sudah ada
                $this->penilaianModel->update($existing['id'], [
                    'nilai_asli'     => $asli,
                    'nilai_konversi' => $konversi
                ]);
            } else {
                // Insert jika data belum ada
                $this->penilaianModel->insert([
                    'minyak_goreng_id' => $id,
                    'kriteria_id'      => $kriteriaId,
                    'nilai_asli'       => $asli,
                    'nilai_konversi'   => $konversi
                ]);
            }
        }

        return redirect()->to('/minyak-goreng')->with('success', 'Data penilaian kriteria berhasil disimpan.');
    }
}