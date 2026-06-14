<?php

namespace App\Services;

use App\Models\PupukModel;
use App\Models\KriteriaModel;
use App\Models\PenilaianModel;
use App\Models\HistoryPerhitunganModel;
use App\Models\HasilRankingModel;
use CodeIgniter\I18n\Time;

class WpService
{
    protected $pupukModel;
    protected $kriteriaModel;
    protected $penilaianModel;
    protected $historyModel;
    protected $hasilRankingModel;

    public function __construct()
    {
        $this->pupukModel        = new PupukModel();
        $this->kriteriaModel     = new KriteriaModel();
        $this->penilaianModel    = new PenilaianModel();
        $this->historyModel      = new HistoryPerhitunganModel();
        $this->hasilRankingModel = new HasilRankingModel();
    }

    /**
     * METHOD UTAMA: Menjalankan seluruh alur algoritma Weighted Product (WP)
     * * @return array $hasil Semua data intermediate dan hasil akhir
     */
    public function hitungWp()
    {
        // 1. Ambil data master
        $semuaKriteria = $this->kriteriaModel->orderBy('id', 'ASC')->findAll();
        $semuaPupuk = $this->pupukModel->findAll();
        
        // 2. Build Matriks Keputusan (X)
        $matriksAwal = $this->buildMatriks();

        // 3. Normalisasi Bobot Kriteria (W)
        $kriteriaNormalisasi = $this->normalisasiBobot($semuaKriteria);

        // 4. Hitung Vektor S (S_i)
        $vektorS = $this->hitungVektorS($matriksAwal, $kriteriaNormalisasi);

        // 5. Hitung Vektor V / Nilai Preferensi (V_i)
        $vektorV = $this->hitungPreferensi($vektorS);

        // 6. Lakukan Perankingan
        $ranking = $this->rankingAlternatif($vektorV);

        // 7. Simpan Hasil ke Database
        $historyId = $this->simpanHasil([
            'jumlah_alternatif' => count($semuaPupuk),
            'jumlah_kriteria'   => count($semuaKriteria),
            'ranking'           => $ranking
        ]);

        // Kembalikan semua data untuk ditampilkan ke View
        return [
            'kriteria'             => $semuaKriteria,
            'pupuk'                => $semuaPupuk,
            'matriks_awal'         => $matriksAwal,
            'kriteria_normalisasi' => $kriteriaNormalisasi,
            'vektor_s'             => $vektorS,
            'vektor_v'             => $vektorV,
            'ranking'              => $ranking,
            'history_id'           => $historyId
        ];
    }

    /**
     * LANGKAH 1: Membangun Matriks Keputusan (X)
     * Mengambil nilai konversi dari tabel penilaian.
     * * @return array [pupuk_id][kriteria_id] = nilai_konversi
     */
    private function buildMatriks()
    {
        return $this->penilaianModel->getMatriksKeputusan();
    }

    /**
     * LANGKAH 2: Normalisasi Bobot Kriteria (W)
     * W_j = bobot / total_bobot
     * Jika kriteria = benefit, pangkat positif. Jika cost, pangkat negatif.
     * * @return array [kriteria_id => bobot_ternormalisasi]
     */
    private function normalisasiBobot($kriteria)
    {
        $kriteriaNormal = [];
        $totalBobot = 0;

        // Hitung total bobot terlebih dahulu
        foreach ($kriteria as $k) {
            $totalBobot += (float) $k['bobot'];
        }

        // Hindari division by zero
        if ($totalBobot == 0) {
            $totalBobot = 1;
        }

        // Tentukan nilai pangkat W_j
        foreach ($kriteria as $k) {
            $bobotNormal = ((float) $k['bobot']) / $totalBobot;
            
            // Jika Cost, bobot menjadi negatif (karena S_i = X_ij ^ -W_j)
            if (strtolower($k['jenis']) === 'cost') {
                $bobotNormal = $bobotNormal * -1;
            }

            $kriteriaNormal[$k['id']] = $bobotNormal;
        }

        return $kriteriaNormal;
    }

    /**
     * LANGKAH 3: Menghitung Nilai Vektor S (S_i)
     * S_i = Produk(X_ij ^ W_j) untuk setiap kriteria j pada alternatif i
     * * @return array [pupuk_id => nilai_S]
     */
    private function hitungVektorS($matriks, $kriteriaNormal)
    {
        $vektorS = [];

        foreach ($matriks as $pupukId => $kriteriaPenilaian) {
            $nilaiS = 1.0; // Inisialisasi awal perkalian adalah 1

            foreach ($kriteriaPenilaian as $kriteriaId => $nilaiX) {
                // Pastikan kriteria tersebut ada di array normalisasi bobot
                if (isset($kriteriaNormal[$kriteriaId])) {
                    $bobotW = $kriteriaNormal[$kriteriaId];
                    // X_ij ^ W_j
                    $nilaiS *= pow((float) $nilaiX, $bobotW);
                }
            }

            $vektorS[$pupukId] = $nilaiS;
        }

        return $vektorS;
    }

    /**
     * LANGKAH 4: Menghitung Nilai Preferensi V (V_i)
     * V_i = S_i / Total(S)
     * * @return array [pupuk_id => nilai_V]
     */
    private function hitungPreferensi($vektorS)
    {
        $vektorV = [];
        $totalS = 0;

        // Hitung sigma (jumlah) keseluruhan Vektor S
        foreach ($vektorS as $nilaiS) {
            $totalS += $nilaiS;
        }

        // Hitung V_i untuk masing-masing alternatif
        foreach ($vektorS as $pupukId => $nilaiS) {
            // Hindari division by zero
            if ($totalS == 0) {
                $vektorV[$pupukId] = 0;
            } else {
                $vektorV[$pupukId] = $nilaiS / $totalS;
            }
        }

        return $vektorV;
    }

    /**
     * LANGKAH 5: Perankingan Alternatif
     * Mengurutkan nilai preferensi V dari terbesar ke terkecil
     * * @return array [{pupuk_id, nilai_preferensi, ranking}]
     */
    private function rankingAlternatif($vektorV)
    {
        // Sort array berdasarkan value dari terbesar ke terkecil (Descending)
        // Fungsi arsort mempertahankan index key (pupuk_id)
        arsort($vektorV);

        $rankingArray = [];
        $rank = 1;

        foreach ($vektorV as $pupukId => $nilaiPreferensi) {
            $rankingArray[] = [
                'pupuk_id'         => $pupukId,
                'nilai_preferensi' => $nilaiPreferensi,
                'ranking'          => $rank
            ];
            $rank++;
        }

        return $rankingArray;
    }

    /**
     * LANGKAH 6: Simpan Riwayat dan Hasil Kalkulasi ke Database
     * * @return int ID History yang baru diinsert
     */
    private function simpanHasil($data)
    {
        $now = Time::now('Asia/Jakarta', 'id_ID');

        // 1. Simpan ke history_perhitungan
        $historyData = [
            'tanggal_hitung'    => $now->format('Y-m-d H:i:s'),
            'jumlah_alternatif' => $data['jumlah_alternatif'],
            'jumlah_kriteria'   => $data['jumlah_kriteria'],
            'keterangan'        => 'Perhitungan Metode WP'
        ];

        $this->historyModel->insert($historyData);
        $historyId = $this->historyModel->getInsertID();

        // 2. Siapkan batch data untuk hasil_ranking
        $batchRanking = [];
        foreach ($data['ranking'] as $rankData) {
            $batchRanking[] = [
                'history_id'       => $historyId,
                'pupuk_id'         => $rankData['pupuk_id'],
                'nilai_preferensi' => $rankData['nilai_preferensi'],
                'ranking'          => $rankData['ranking'],
                'created_at'       => $now->format('Y-m-d H:i:s')
            ];
        }

        // Insert batch ke tabel hasil_ranking
        if (!empty($batchRanking)) {
            $this->hasilRankingModel->insertBatch($batchRanking);
        }

        return $historyId;
    }

    /**
     * Mengambil detail perhitungan lama berdasarkan history_id
     * * @param int $historyId
     * @return array|null [history, ranking]
     */
    public function getDetailPerhitungan($historyId)
    {
        $history = $this->historyModel->find($historyId);
        
        if (!$history) {
            return null;
        }

        $ranking = $this->hasilRankingModel->getRankingByHistory($historyId);

        return [
            'history' => $history,
            'ranking' => $ranking
        ];
    }
}