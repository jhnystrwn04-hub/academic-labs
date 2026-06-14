<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\FaskesModel;
use App\Models\KriteriaModel;
use App\Models\PenilaianModel;
use App\Models\KonversiKriteriaModel;

class FaskesController extends BaseController
{
    protected $faskesModel;
    protected $kriteriaModel;
    protected $penilaianModel;
    protected $konversiModel;

    public function __construct()
    {
        $this->faskesModel = new FaskesModel();
        $this->kriteriaModel = new KriteriaModel();
        $this->penilaianModel = new PenilaianModel();
        $this->konversiModel = new KonversiKriteriaModel();
    }

    /**
     * Menampilkan daftar fasilitas kesehatan beserta progress penilaiannya
     */
    public function index()
    {
        $keyword = $this->request->getGet('q');
        $totalKriteria = $this->kriteriaModel->countAllResults();

        if ($keyword) {
            $this->faskesModel->groupStart()
                ->like('nama_faskes', $keyword)
                ->orLike('kode_faskes', $keyword)
                ->orLike('alamat', $keyword)
                ->groupEnd();
        }

        // Subquery untuk menghitung jumlah penilaian yang sudah diisi
        $this->faskesModel->select('faskes.*, (SELECT COUNT(id) FROM penilaian WHERE penilaian.faskes_id = faskes.id) as jumlah_terisi');
        
        $data = [
            'title'         => 'Manajemen Data Fasilitas Kesehatan',
            'faskes'        => $this->faskesModel->paginate(10, 'faskes'),
            'pager'         => $this->faskesModel->pager,
            'keyword'       => $keyword,
            'totalKriteria' => $totalKriteria
        ];

        return view('faskes/index', $data);
    }

    /**
     * Menampilkan form tambah data
     */
    public function create()
    {
        $data = [
            'title' => 'Tambah Data Fasilitas Kesehatan'
        ];

        return view('faskes/create', $data);
    }

    /**
     * Menyimpan data faskes baru
     */
    public function store()
    {
        $rules = [
            'nama_faskes' => 'required|min_length[3]|max_length[100]',
            'alamat'      => 'required',
            'latitude'    => 'permit_empty|numeric',
            'longitude'   => 'permit_empty|numeric',
            'telepon'     => 'permit_empty|max_length[20]',
            'status_bpjs' => 'permit_empty|max_length[50]',
            'gambar'      => 'max_size[gambar,2048]|is_image[gambar]|mime_in[gambar,image/jpg,image/jpeg,image/png,image/gif,image/webp]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Generate kode_faskes otomatis (contoh: F001, F002)
        $lastFaskes = $this->faskesModel->orderBy('id', 'DESC')->first();
        $urut = $lastFaskes ? (int) substr($lastFaskes['kode_faskes'], 1) + 1 : 1;
        $kodeBaru = 'F' . str_pad($urut, 3, '0', STR_PAD_LEFT);

        $fileGambar = $this->request->getFile('gambar');
        $namaGambar = null;
        if ($fileGambar && $fileGambar->isValid() && !$fileGambar->hasMoved()) {
            $namaGambar = time() . '_' . $fileGambar->getName();
            $fileGambar->move('uploads/faskes', $namaGambar);
        }

        $this->faskesModel->save([
            'kode_faskes' => $kodeBaru,
            'nama_faskes' => $this->request->getPost('nama_faskes'),
            'alamat'      => $this->request->getPost('alamat'),
            'latitude'    => $this->request->getPost('latitude'),
            'longitude'   => $this->request->getPost('longitude'),
            'telepon'     => $this->request->getPost('telepon'),
            'status_bpjs' => $this->request->getPost('status_bpjs'),
            'gambar'      => $namaGambar,
        ]);

        return redirect()->to('/faskes')->with('success', 'Data fasilitas kesehatan berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail entitas dan nilai kriteria
     */
    public function show($id)
    {
        $faskes = $this->faskesModel->find($id);
        if (!$faskes) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title'                => 'Detail Fasilitas Kesehatan',
            'faskes'               => $faskes,
            'penilaian_lengkap'    => $this->faskesModel->getFaskesWithPenilaian($id),
            'kriteria_konversi'    => $this->kriteriaModel->getKriteriaWithKonversi()
        ];

        return view('faskes/show', $data);
    }

    /**
     * Menampilkan form edit data
     */
    public function edit($id)
    {
        $faskes = $this->faskesModel->find($id);
        if (!$faskes) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title'  => 'Edit Data Fasilitas Kesehatan',
            'faskes' => $faskes
        ];

        return view('faskes/edit', $data);
    }

    /**
     * Memperbarui data faskes
     */
    public function update($id)
    {
        $faskes = $this->faskesModel->find($id);
        if (!$faskes) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $rules = [
            'nama_faskes' => 'required|min_length[3]|max_length[100]',
            'alamat'      => 'required',
            'latitude'    => 'permit_empty|numeric',
            'longitude'   => 'permit_empty|numeric',
            'telepon'     => 'permit_empty|max_length[20]',
            'status_bpjs' => 'permit_empty|max_length[50]',
            'gambar'      => 'max_size[gambar,2048]|is_image[gambar]|mime_in[gambar,image/jpg,image/jpeg,image/png,image/gif,image/webp]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $fileGambar = $this->request->getFile('gambar');
        $namaGambar = $faskes['gambar'];
        
        if ($fileGambar && $fileGambar->isValid() && !$fileGambar->hasMoved()) {
            $namaGambar = time() . '_' . $fileGambar->getName();
            $fileGambar->move('uploads/faskes', $namaGambar);
            
            // Hapus gambar lama
            if ($faskes['gambar'] && file_exists('uploads/faskes/' . $faskes['gambar'])) {
                unlink('uploads/faskes/' . $faskes['gambar']);
            }
        }

        $this->faskesModel->update($id, [
            'nama_faskes' => $this->request->getPost('nama_faskes'),
            'alamat'      => $this->request->getPost('alamat'),
            'latitude'    => $this->request->getPost('latitude'),
            'longitude'   => $this->request->getPost('longitude'),
            'telepon'     => $this->request->getPost('telepon'),
            'status_bpjs' => $this->request->getPost('status_bpjs'),
            'gambar'      => $namaGambar,
        ]);

        return redirect()->to('/faskes')->with('success', 'Data fasilitas kesehatan berhasil diperbarui.');
    }

    /**
     * Menghapus data faskes beserta penilaian terkait (cascade)
     */
    public function delete($id)
    {
        $jumlahPenilaian = $this->penilaianModel->getJumlahPenilaian($id);
        
        // Catatan: Karena DB diatur dengan CASCADE pada FK, delete faskes otomatis menghapus penilaian.
        // Warning ini bisa digunakan di layer View sebelum konfirmasi delete.
        if ($jumlahPenilaian > 0) {
            session()->setFlashdata('warning', "Fasilitas memiliki $jumlahPenilaian data penilaian yang ikut terhapus.");
        }

        $faskes = $this->faskesModel->find($id);
        if ($faskes && $faskes['gambar'] && file_exists('uploads/faskes/' . $faskes['gambar'])) {
            unlink('uploads/faskes/' . $faskes['gambar']);
        }

        $this->faskesModel->delete($id);

        return redirect()->to('/faskes')->with('success', 'Data fasilitas kesehatan beserta penilaian terkait berhasil dihapus.');
    }

    /**
     * Menghapus seluruh baris penilaian untuk entitas spesifik
     */
    public function resetNilai($id)
    {
        $this->penilaianModel->where('faskes_id', $id)->delete();
        return redirect()->to('/faskes')->with('success', 'Semua nilai penilaian fasilitas kesehatan ini berhasil direset.');
    }

    /**
     * Menampilkan form input nilai kriteria
     */
    public function penilaian($id)
    {
        $entitas = $this->faskesModel->find($id);
        if (!$entitas) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $kriteria = $this->kriteriaModel->getKriteriaWithKonversi();
        $penilaianExisting = $this->penilaianModel->getPenilaianByFaskes($id);
        
        $mappedPenilaian = [];
        foreach ($penilaianExisting as $p) {
            $mappedPenilaian[$p['kriteria_id']] = $p;
        }

        $data = [
            'title'              => 'Input Nilai Kriteria',
            'entitas'            => $entitas,
            'kriteria'           => $kriteria,
            'existing_penilaian' => $mappedPenilaian
        ];

        return view('faskes/penilaian', $data);
    }

    /**
     * Menyimpan atau mengupdate input penilaian kriteria
     */
    public function savePenilaian($id)
    {
        $kriteriaList = $this->kriteriaModel->findAll();

        foreach ($kriteriaList as $k) {
            $kriteriaId = $k['id'];
            $nilaiAsli = $this->request->getPost("kriteria_{$kriteriaId}");

            if ($nilaiAsli !== null && $nilaiAsli !== '') {
                // Konversi otomatis berdasarkan rules di tabel konversi_kriteria
                $nilaiKonversi = $this->konversiModel->getNilaiKonversi($kriteriaId, $nilaiAsli);

                $existing = $this->penilaianModel->where('faskes_id', $id)
                                                 ->where('kriteria_id', $kriteriaId)
                                                 ->first();

                if ($existing) {
                    // Update jika sudah ada
                    $this->penilaianModel->update($existing['id'], [
                        'nilai_asli'     => (float) $nilaiAsli,
                        'nilai_konversi' => $nilaiKonversi
                    ]);
                } else {
                    // Insert jika baru
                    $this->penilaianModel->insert([
                        'faskes_id'      => $id,
                        'kriteria_id'    => $kriteriaId,
                        'nilai_asli'     => (float) $nilaiAsli,
                        'nilai_konversi' => $nilaiKonversi
                    ]);
                }
            }
        }

        return redirect()->to('/faskes')->with('success', 'Nilai penilaian kriteria berhasil disimpan.');
    }
}