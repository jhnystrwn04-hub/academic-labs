<?php

namespace App\Services;

use App\Models\BerasModel;
use App\Models\KriteriaModel;
use App\Models\PenilaianModel;
use App\Models\HistoryPerhitunganModel;
use App\Models\HasilRankingModel;

class SawService
{
    /**
     * 1. hitungSAW()
     * Method utama yang mengatur orkestrasi seluruh langkah perhitungan SAW.
     * Mengembalikan array berisi seluruh data intermediate dan hasil akhir.
     */
    public function hitungSAW()
    {
        $kriteriaModel = new KriteriaModel();
        $berasModel = new BerasModel();

        // Ambil data dasar
        $kriteria = $kriteriaModel->orderBy('id', 'ASC')->findAll();
        $beras = $berasModel->findAll();

        // Langkah 2: Bangun Matriks Keputusan Awal (X)
        $matriksAwal = $this->buildMatriks();

        if (empty($matriksAwal)) {
            return false; // Tidak ada data penilaian untuk dihitung
        }

        // Langkah 3: Normalisasi Matriks Keputusan (R)
        $normalisasiData = $this->normalisasiMatriks($matriksAwal, $kriteria);
        $matriksNormal = $normalisasiData['matriks_normalisasi'];

        // Langkah 4: Hitung Nilai Preferensi (V)
        $preferensi = $this->hitungPreferensi($matriksNormal, $kriteria);

        // Langkah 5: Perangkingan Alternatif
        $ranking = $this->rankingAlternatif($preferensi);

        // Kumpulkan semua data intermediate untuk keperluan view/report
        $hasil = [
            'matriks_awal'        => $matriksAwal,
            'matriks_normalisasi' => $matriksNormal,
            'max_per_kriteria'    => $normalisasiData['max_per_kriteria'],
            'min_per_kriteria'    => $normalisasiData['min_per_kriteria'],
            'nilai_preferensi'    => $preferensi,
            'ranking'             => $ranking,
            'kriteria'            => $kriteria,
            'beras'               => $beras,
        ];

        // Langkah 6: Simpan ke Database
        $historyId = $this->simpanHasil($hasil);
        $hasil['history_id'] = $historyId;

        return $hasil;
    }

    /**
     * 2. buildMatriks()
     * Mengambil matriks keputusan (X) dari database.
     * Format array: [beras_id][kriteria_id] = nilai_konversi
     */
    private function buildMatriks()
    {
        $penilaianModel = new PenilaianModel();
        return $penilaianModel->getMatriksKeputusan();
    }

    /**
     * 3. normalisasiMatriks($matriks, $kriteria)
     * Melakukan normalisasi matriks (R) berdasarkan jenis kriteria (Benefit / Cost).
     * Benefit: r_ij = x_ij / MAX(kolom j)
     * Cost: r_ij = MIN(kolom j) / x_ij
     */
    private function normalisasiMatriks($matriks, $kriteria)
    {
        $maxPerKriteria = [];
        $minPerKriteria = [];

        // Tahap 3.a: Cari nilai MAX dan MIN untuk setiap kriteria di seluruh alternatif
        foreach ($kriteria as $k) {
            $kriteriaId = $k['id'];
            $kolomNilai = [];
            
            foreach ($matriks as $berasId => $penilaian) {
                if (isset($penilaian[$kriteriaId])) {
                    $kolomNilai[] = (float) $penilaian[$kriteriaId];
                }
            }
            
            if (!empty($kolomNilai)) {
                $maxPerKriteria[$kriteriaId] = max($kolomNilai);
                $minPerKriteria[$kriteriaId] = min($kolomNilai);
            } else {
                $maxPerKriteria[$kriteriaId] = 0.0;
                $minPerKriteria[$kriteriaId] = 0.0;
            }
        }

        $matriksNormalisasi = [];

        // Tahap 3.b: Hitung nilai normalisasi (r_ij) dengan perlindungan Division by Zero
        foreach ($matriks as $berasId => $penilaian) {
            foreach ($kriteria as $k) {
                $kriteriaId = $k['id'];
                $jenis = $k['jenis'];
                
                $nilaiAsli = isset($penilaian[$kriteriaId]) ? (float) $penilaian[$kriteriaId] : 0.0;
                
                if ($jenis === 'benefit') {
                    // Rumus Benefit: r_ij = nilai / MAX(kolom j)
                    $max = (float) ($maxPerKriteria[$kriteriaId] ?? 0.0);
                    $matriksNormalisasi[$berasId][$kriteriaId] = ($max !== 0.0) ? ($nilaiAsli / $max) : 0.0;
                } else {
                    // Rumus Cost: r_ij = MIN(kolom j) / nilai
                    $min = (float) ($minPerKriteria[$kriteriaId] ?? 0.0);
                    $matriksNormalisasi[$berasId][$kriteriaId] = ($nilaiAsli !== 0.0) ? ($min / $nilaiAsli) : 0.0;
                }
            }
        }

        return [
            'matriks_normalisasi' => $matriksNormalisasi,
            'max_per_kriteria'    => $maxPerKriteria,
            'min_per_kriteria'    => $minPerKriteria
        ];
    }

    /**
     * 4. hitungPreferensi($matriksNormal, $kriteria)
     * Menghitung nilai preferensi (V_i) untuk setiap alternatif.
     * Rumus: V_i = Σ (w_j × r_ij)
     */
    private function hitungPreferensi($matriksNormal, $kriteria)
    {
        $preferensi = [];

        foreach ($matriksNormal as $berasId => $penilaian) {
            $totalV = 0.0;
            
            foreach ($kriteria as $k) {
                $kriteriaId = $k['id'];
                $bobot = (float) $k['bobot'];
                $nilaiNormal = (float) ($penilaian[$kriteriaId] ?? 0.0);
                
                // Kalkulasi penjumlahan terbobot
                $totalV += ($bobot * $nilaiNormal);
            }
            
            $preferensi[$berasId] = (float) $totalV;
        }

        return $preferensi;
    }

    /**
     * 5. rankingAlternatif($preferensi)
     * Mengurutkan alternatif dari nilai preferensi terbesar ke terkecil.
     */
    private function rankingAlternatif($preferensi)
    {
        // arsort mempertahankan key (beras_id) sambil mengurutkan value secara descending
        arsort($preferensi);

        $hasilRanking = [];
        $rank = 1;
        
        foreach ($preferensi as $berasId => $nilaiPreferensi) {
            $hasilRanking[] = [
                'beras_id'         => $berasId,
                'nilai_preferensi' => (float) $nilaiPreferensi,
                'ranking'          => $rank
            ];
            $rank++;
        }

        return $hasilRanking;
    }

    /**
     * 6. simpanHasil($hasil)
     * Menyimpan log riwayat dan hasil akhir perankingan ke dalam database.
     */
    private function simpanHasil($hasil)
    {
        $historyModel = new HistoryPerhitunganModel();
        $hasilRankingModel = new HasilRankingModel();

        // 6.a: Insert histori eksekusi
        $dataHistory = [
            'tanggal_hitung'    => date('Y-m-d H:i:s'),
            'jumlah_alternatif' => count($hasil['beras']),
            'jumlah_kriteria'   => count($hasil['kriteria']),
            'keterangan'        => 'Perhitungan SPK SAW Pemilihan Merek Beras Terbaik'
        ];

        $historyModel->insert($dataHistory);
        $historyId = $historyModel->getInsertID();

        // 6.b: Siapkan batch insert untuk tabel hasil_ranking
        $dataRankingBatch = [];
        foreach ($hasil['ranking'] as $rankData) {
            $dataRankingBatch[] = [
                'history_id'       => $historyId,
                'beras_id'         => $rankData['beras_id'],
                'nilai_preferensi' => $rankData['nilai_preferensi'],
                'ranking'          => $rankData['ranking']
            ];
        }

        // Eksekusi insert massal untuk efisiensi query
        if (!empty($dataRankingBatch)) {
            $hasilRankingModel->insertBatch($dataRankingBatch);
        }

        return $historyId;
    }

    /**
     * 7. getDetailPerhitungan($history_id)
     * Mengambil rekap hasil perhitungan untuk ditampilkan di interface aplikasi.
     */
    public function getDetailPerhitungan($history_id)
    {
        $historyModel = new HistoryPerhitunganModel();
        $hasilRankingModel = new HasilRankingModel();

        $history = $historyModel->find($history_id);
        
        if (!$history) {
            return null;
        }

        $ranking = $hasilRankingModel->getRankingByHistory($history_id);

        return [
            'history' => $history,
            'ranking' => $ranking
        ];
    }
}