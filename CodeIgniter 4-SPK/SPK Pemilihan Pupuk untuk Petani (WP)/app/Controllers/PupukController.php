<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PupukModel;
use App\Models\KriteriaModel;
use App\Models\PenilaianModel;
use App\Models\KonversiKriteriaModel;

class PupukController extends BaseController
{
    protected $pupukModel;
    protected $kriteriaModel;
    protected $penilaianModel;
    protected $konversiModel;

    public function __construct()
    {
        $this->pupukModel     = new PupukModel();
        $this->kriteriaModel  = new KriteriaModel();
        $this->penilaianModel = new PenilaianModel();
        $this->konversiModel  = new KonversiKriteriaModel();
    }

    public function index()
    {
        $keyword = $this->request->getGet('q');
        
        // Setup pencarian dan pagination
        if ($keyword) {
            $this->pupukModel->groupStart()
                             ->like('nama_pupuk', $keyword)
                             ->orLike('kode_pupuk', $keyword)
                             ->orLike('jenis_pupuk', $keyword)
                             ->groupEnd();
        }
        
        $pupukList = $this->pupukModel->paginate(10, 'pupuk');
        $pager = $this->pupukModel->pager;
        $totalCount = $this->pupukModel->countAllResults(false);
        $totalKriteria = $this->kriteriaModel->countAllResults();

        // Hitung jumlah penilaian terisi untuk progress bar
        foreach ($pupukList as &$p) {
            $p['jumlah_terisi'] = $this->penilaianModel->where('pupuk_id', $p['id'])->countAllResults();
        }

        $data = [
            'title'         => 'Manajemen Data Pupuk',
            'pupuk'         => $pupukList,
            'pager'         => $pager,
            'total_count'   => $totalCount,
            'keyword'       => $keyword,
            'total_kriteria'=> $totalKriteria
        ];

        return view('pupuk/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Data Pupuk'
        ];
        return view('pupuk/create', $data);
    }

    public function store()
    {
        $rules = [
            'nama_pupuk'  => 'required|min_length[3]|max_length[100]',
            'jenis_pupuk' => 'required|max_length[50]',
            'deskripsi'   => 'permit_empty',
            'gambar'      => 'max_size[gambar,2048]|is_image[gambar]|mime_in[gambar,image/jpg,image/jpeg,image/png,image/gif,image/webp]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Generate kode_pupuk otomatis (Format: A001, A002, dst)
        $lastPupuk = $this->pupukModel->orderBy('id', 'DESC')->first();
        $lastNumber = 0;
        if ($lastPupuk && preg_match('/^A(\d+)$/', $lastPupuk['kode_pupuk'], $matches)) {
            $lastNumber = (int) $matches[1];
        }
        $newKode = 'A' . str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);

        $fileGambar = $this->request->getFile('gambar');
        $namaGambar = null;

        if ($fileGambar && $fileGambar->isValid() && !$fileGambar->hasMoved()) {
            $namaGambar = time() . '_' . $fileGambar->getName();
            $fileGambar->move(FCPATH . 'uploads/pupuk', $namaGambar);
        }

        $insertData = [
            'kode_pupuk'  => $newKode,
            'nama_pupuk'  => $this->request->getPost('nama_pupuk'),
            'jenis_pupuk' => $this->request->getPost('jenis_pupuk'),
            'deskripsi'   => $this->request->getPost('deskripsi'),
            'gambar'      => $namaGambar
        ];

        $this->pupukModel->insert($insertData);

        return redirect()->to('/pupuk')->with('success', 'Data pupuk berhasil ditambahkan dengan kode ' . $newKode);
    }

    public function show($id)
    {
        $pupuk = $this->pupukModel->getPupukWithPenilaian($id);
        
        if (!$pupuk) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Data pupuk tidak ditemukan');
        }

        // Ambil referensi konversi untuk ditampilkan di view detail jika diperlukan
        $kriteria = $this->kriteriaModel->getKriteriaWithKonversi();

        $data = [
            'title'    => 'Detail Pupuk: ' . $pupuk['nama_pupuk'],
            'pupuk'    => $pupuk,
            'kriteria' => $kriteria
        ];

        return view('pupuk/show', $data);
    }

    public function edit($id)
    {
        $pupuk = $this->pupukModel->find($id);
        
        if (!$pupuk) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Data pupuk tidak ditemukan');
        }

        $data = [
            'title' => 'Edit Data Pupuk',
            'pupuk' => $pupuk
        ];

        return view('pupuk/edit', $data);
    }

    public function update($id)
    {
        $rules = [
            'nama_pupuk'  => 'required|min_length[3]|max_length[100]',
            'jenis_pupuk' => 'required|max_length[50]',
            'deskripsi'   => 'permit_empty',
            'gambar'      => 'max_size[gambar,2048]|is_image[gambar]|mime_in[gambar,image/jpg,image/jpeg,image/png,image/gif,image/webp]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $pupuk = $this->pupukModel->find($id);
        $fileGambar = $this->request->getFile('gambar');
        $namaGambar = $pupuk['gambar'];

        if ($fileGambar && $fileGambar->isValid() && !$fileGambar->hasMoved()) {
            $namaGambar = time() . '_' . $fileGambar->getName();
            $fileGambar->move(FCPATH . 'uploads/pupuk', $namaGambar);
            
            // Hapus gambar lama jika ada
            if (!empty($pupuk['gambar']) && file_exists(FCPATH . 'uploads/pupuk/' . $pupuk['gambar'])) {
                unlink(FCPATH . 'uploads/pupuk/' . $pupuk['gambar']);
            }
        }

        $updateData = [
            'nama_pupuk'  => $this->request->getPost('nama_pupuk'),
            'jenis_pupuk' => $this->request->getPost('jenis_pupuk'),
            'deskripsi'   => $this->request->getPost('deskripsi'),
            'gambar'      => $namaGambar
        ];

        $this->pupukModel->update($id, $updateData);

        return redirect()->to('/pupuk')->with('success', 'Data pupuk berhasil diperbarui.');
    }

    public function delete($id)
    {
        $pupuk = $this->pupukModel->find($id);
        
        if (!$pupuk) {
            return redirect()->to('/pupuk')->with('error', 'Data pupuk tidak ditemukan.');
        }

        // Hapus gambar jika ada
        if (!empty($pupuk['gambar']) && file_exists(FCPATH . 'uploads/pupuk/' . $pupuk['gambar'])) {
            unlink(FCPATH . 'uploads/pupuk/' . $pupuk['gambar']);
        }

        // Pengecekan relasi dilakukan oleh cascade database, tapi kita bisa hapus secara eksplisit
        $this->pupukModel->delete($id);

        return redirect()->to('/pupuk')->with('success', 'Data pupuk beserta seluruh riwayat penilaiannya berhasil dihapus.');
    }

    public function resetNilai($id)
    {
        // Hapus semua baris di tabel penilaian untuk pupuk ini
        $this->penilaianModel->where('pupuk_id', $id)->delete();

        return redirect()->to('/pupuk')->with('success', 'Semua nilai penilaian berhasil direset.');
    }

    public function penilaian($id)
    {
        $pupuk = $this->pupukModel->find($id);
        
        if (!$pupuk) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Data pupuk tidak ditemukan');
        }

        $kriteria = $this->kriteriaModel->getKriteriaWithKonversi();
        $penilaianExisting = $this->penilaianModel->getPenilaianByPupuk($id);
        
        // Mapping array agar mudah diakses di view: $existing[kriteria_id] = row
        $existing = [];
        foreach ($penilaianExisting as $row) {
            $existing[$row['kriteria_id']] = $row;
        }

        $data = [
            'title'              => 'Input Penilaian SPK: ' . $pupuk['nama_pupuk'],
            'pupuk'              => $pupuk,
            'kriteria'           => $kriteria,
            'existing_penilaian' => $existing
        ];

        return view('pupuk/penilaian', $data);
    }

    public function savePenilaian($id)
    {
        $postData = $this->request->getPost('nilai'); // Asumsi name pada form input adalah nilai[kriteria_id]
        
        if (!$postData || !is_array($postData)) {
            return redirect()->back()->with('error', 'Tidak ada data penilaian yang dikirim.');
        }

        $kriteriaList = $this->kriteriaModel->findAll();

        foreach ($kriteriaList as $kriteria) {
            $kriteriaId = $kriteria['id'];
            
            if (isset($postData[$kriteriaId])) {
                $nilaiAsli = $postData[$kriteriaId];
                
                // Jika input kosong, lewati
                if ($nilaiAsli === '') {
                    continue;
                }

                // Dapatkan nilai konversi sesuai rule
                $nilaiKonversi = $this->konversiModel->getNilaiKonversi($kriteriaId, $nilaiAsli);

                // Cek apakah sudah ada di database
                $existing = $this->penilaianModel->where('pupuk_id', $id)
                                                 ->where('kriteria_id', $kriteriaId)
                                                 ->first();

                $upsertData = [
                    'pupuk_id'       => $id,
                    'kriteria_id'    => $kriteriaId,
                    'nilai_asli'     => $nilaiAsli,
                    'nilai_konversi' => $nilaiKonversi
                ];

                if ($existing) {
                    $this->penilaianModel->update($existing['id'], $upsertData);
                } else {
                    $this->penilaianModel->insert($upsertData);
                }
            }
        }

        return redirect()->to('/pupuk')->with('success', 'Data penilaian kriteria berhasil disimpan.');
    }
}