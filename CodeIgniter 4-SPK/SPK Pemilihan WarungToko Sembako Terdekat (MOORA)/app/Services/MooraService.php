<?php

namespace App\Services;

use App\Models\KriteriaModel;
use App\Models\TokoSembakoModel;
use App\Models\PenilaianModel;
use App\Models\HistoryPerhitunganModel;
use App\Models\HasilRankingModel;

class MooraService
{
    /**
     * Langkah 1: Method utama yang mengatur eksekusi seluruh langkah MOORA
     */
    public function hitungMoora()
    {
        $kriteriaModel = new KriteriaModel();
        $tokoModel = new TokoSembakoModel();

        // Ambil data dasar
        $kriteria = $kriteriaModel->orderBy('urutan', 'ASC')->findAll();
        $tokoSembako = $tokoModel->findAll();

        // 1. Build matriks keputusan awal
        $matriksAwal = $this->buildMatriks();

        // 2. Normalisasi matriks
        $matriksNormalisasi = $this->normalisasiMatriks($matriksAwal, $kriteria);

        // 3. Menghitung Nilai Optimasi (Yi) berdasarkan bobot dan jenis kriteria
        $yi = $this->hitungYi($matriksNormalisasi, $kriteria);

        // 4. Menghitung preferensi (mengurutkan nilai)
        $preferensi = $this->hitungPreferensi($yi);

        // 5. Membuat array hasil perankingan
        $ranking = $this->rankingAlternatif($preferensi);

        // 6. Menyusun sekumpulan data hasil untuk disimpan
        $hasil = [
            'matriks_awal'        => $matriksAwal,
            'matriks_normalisasi' => $matriksNormalisasi,
            'yi'                  => $yi,
            'nilai_preferensi'    => $preferensi,
            'ranking'             => $ranking,
            'kriteria'            => $kriteria,
            'toko_sembako'        => $tokoSembako,
        ];

        // 7. Simpan ke database (history dan hasil ranking)
        $historyId = $this->simpanHasil($hasil);
        $hasil['history_id'] = $historyId;

        return $hasil;
    }

    /**
     * Langkah 2: Membangun matriks keputusan X
     * Mengambil nilai konversi dari tabel penilaian
     */
    private function buildMatriks()
    {
        $penilaianModel = new PenilaianModel();
        return $penilaianModel->getMatriksKeputusan();
    }

    /**
     * Langkah 3: Normalisasi Matriks MOORA
     * Rumus: X*_ij = X_ij / √(Σ X²_ij)
     */
    private function normalisasiMatriks($matriks, $kriteria)
    {
        $matriksNormal = [];
        $sumKuadrat = [];

        // Hitung penyebut: akar dari jumlah kuadrat tiap kriteria (kolom)
        foreach ($kriteria as $k) {
            $kriteriaId = $k['id'];
            $totalKuadrat = 0.0;

            foreach ($matriks as $tokoId => $nilaiKriteria) {
                // Pastikan nilai di-casting ke float
                $nilai = isset($nilaiKriteria[$kriteriaId]) ? (float) $nilaiKriteria[$kriteriaId] : 0.0;
                $totalKuadrat += ($nilai * $nilai);
            }

            $sumKuadrat[$kriteriaId] = sqrt($totalKuadrat);
        }

        // Lakukan pembagian X_ij dengan penyebut
        foreach ($matriks as $tokoId => $nilaiKriteria) {
            foreach ($kriteria as $k) {
                $kriteriaId = $k['id'];
                $nilai = isset($nilaiKriteria[$kriteriaId]) ? (float) $nilaiKriteria[$kriteriaId] : 0.0;
                $pembagi = (float) $sumKuadrat[$kriteriaId];

                // Hindari division by zero
                if ($pembagi > 0) {
                    $matriksNormal[$tokoId][$kriteriaId] = (float) ($nilai / $pembagi);
                } else {
                    $matriksNormal[$tokoId][$kriteriaId] = 0.0;
                }
            }
        }

        return $matriksNormal;
    }

    /**
     * Langkah 4: Menghitung Nilai Optimasi (Yi)
     * Rumus: Y_i = Σ(W_j × X*_ij | benefit) - Σ(W_j × X*_ij | cost)
     */
    private function hitungYi($matriksNormal, $kriteria)
    {
        $yi = [];

        foreach ($matriksNormal as $tokoId => $nilaiKriteria) {
            $totalBenefit = 0.0;
            $totalCost = 0.0;

            foreach ($kriteria as $k) {
                $kriteriaId = $k['id'];
                $bobot = (float) $k['bobot'];
                $jenis = strtolower($k['jenis']); // 'benefit' atau 'cost'
                
                $nilaiNormal = isset($nilaiKriteria[$kriteriaId]) ? (float) $nilaiKriteria[$kriteriaId] : 0.0;
                
                // Kalikan nilai normalisasi dengan bobot kriteria
                $nilaiTerbobot = (float) ($nilaiNormal * $bobot);

                if ($jenis === 'benefit') {
                    $totalBenefit += $nilaiTerbobot;
                } elseif ($jenis === 'cost') {
                    $totalCost += $nilaiTerbobot;
                }
            }

            // Hitung nilai akhir optimasi untuk alternatif i
            $yi[$tokoId] = (float) ($totalBenefit - $totalCost);
        }

        return $yi;
    }

    /**
     * Langkah 5: Menghitung preferensi
     * Metode MOORA menentukan preferensi dengan mengurutkan nilai Yi dari yang terbesar.
     */
    private function hitungPreferensi($yi)
    {
        // Copy array agar tidak merubah data referensi asli
        $preferensi = $yi;
        
        // arsort() mempertahankan key (toko_id) sambil mengurutkan value descending
        arsort($preferensi);
        
        return $preferensi;
    }

    /**
     * Langkah Tambahan: Format ulang array preferensi ke bentuk matrix ranking
     */
    private function rankingAlternatif($preferensi)
    {
        $hasilRanking = [];
        $rankingIterasi = 1;

        foreach ($preferensi as $tokoId => $nilaiPreferensi) {
            $hasilRanking[] = [
                'toko_id'          => $tokoId,
                'nilai_preferensi' => $nilaiPreferensi,
                'ranking'          => $rankingIterasi
            ];
            $rankingIterasi++;
        }

        return $hasilRanking;
    }

    /**
     * Langkah Tambahan: Menyimpan hasil eksekusi ke tabel History dan Ranking
     */
    private function simpanHasil($hasil)
    {
        $historyModel = new HistoryPerhitunganModel();
        $rankingModel = new HasilRankingModel();

        // 1. Simpan Header History
        $historyData = [
            'tanggal_hitung'    => date('Y-m-d H:i:s'),
            'jumlah_alternatif' => count($hasil['toko_sembako']),
            'jumlah_kriteria'   => count($hasil['kriteria']),
            'keterangan'        => 'Perhitungan SPK menggunakan metode MOORA'
        ];

        $historyModel->insert($historyData);
        $historyId = $historyModel->getInsertID();

        // 2. Persiapkan dan Simpan Batch Hasil Ranking
        $batchRanking = [];
        foreach ($hasil['ranking'] as $rankData) {
            $batchRanking[] = [
                'history_id'       => $historyId,
                'toko_id'          => $rankData['toko_id'],
                'nilai_preferensi' => $rankData['nilai_preferensi'],
                'ranking'          => $rankData['ranking']
            ];
        }

        if (!empty($batchRanking)) {
            $rankingModel->insertBatch($batchRanking);
        }

        return $historyId;
    }

    /**
     * Method Utility: Mengambil kembali detail perhitungan dari DB untuk ditampilkan di View
     */
    public function getDetailPerhitungan($history_id)
    {
        $historyModel = new HistoryPerhitunganModel();
        $rankingModel = new HasilRankingModel();

        $history = $historyModel->find($history_id);
        
        if (!$history) {
            return null;
        }

        $ranking = $rankingModel->getRankingByHistory($history_id);

        return [
            'history' => $history,
            'ranking' => $ranking
        ];
    }
}
