<?php

namespace App\Services;

use App\Models\KriteriaModel;
use App\Models\MinyakGorengModel;
use App\Models\PenilaianModel;
use App\Models\HistoryPerhitunganModel;
use App\Models\HasilRankingModel;
use CodeIgniter\I18n\Time;

class SawService
{
    /**
     * Method utama yang menjalankan seluruh alur perhitungan SPK metode SAW
     * * @return array|null Mengembalikan data komprehensif dari seluruh proses perhitungan
     */
    public function hitungSaw()
    {
        $kriteriaModel = new KriteriaModel();
        $minyakModel   = new MinyakGorengModel();

        $kriteria     = $kriteriaModel->findAll();
        $minyakGoreng = $minyakModel->findAll();

        if (empty($kriteria) || empty($minyakGoreng)) {
            return null; // Membatalkan proses jika data master kosong
        }

        // Langkah 1: Membentuk Matriks Keputusan Awal
        $matriksAwal = $this->buildMatriks();

        // Langkah 2: Melakukan Normalisasi Matriks berdasarkan Benefit / Cost
        $normalisasiData = $this->normalisasiMatriks($matriksAwal, $kriteria);
        $matriksNormal   = $normalisasiData['matriks_normalisasi'];

        // Langkah 3: Menghitung Nilai Preferensi (V_i) untuk masing-masing alternatif
        $preferensi = $this->hitungPreferensi($matriksNormal, $kriteria);

        // Langkah 4: Melakukan Perankingan dari nilai tertinggi ke terendah
        $ranking = $this->rankingAlternatif($preferensi);

        // Menyatukan seluruh data intermediate untuk di-return
        $hasil = [
            'matriks_awal'        => $matriksAwal,
            'matriks_normalisasi' => $matriksNormal,
            'max_per_kriteria'    => $normalisasiData['max_per_kriteria'],
            'min_per_kriteria'    => $normalisasiData['min_per_kriteria'],
            'nilai_preferensi'    => $preferensi,
            'ranking'             => $ranking,
            'kriteria'            => $kriteria,
            'minyak_goreng'       => $minyakGoreng
        ];

        // Langkah 5: Menyimpan ke Database dan menyematkan history_id ke dalam response
        $historyId           = $this->simpanHasil($hasil);
        $hasil['history_id'] = $historyId;

        return $hasil;
    }

    /**
     * Mengambil nilai konversi dari tabel penilaian untuk membentuk Matriks Keputusan X
     */
    private function buildMatriks()
    {
        $penilaianModel = new PenilaianModel();
        // Mengembalikan format [minyak_goreng_id][kriteria_id] = nilai_konversi
        return $penilaianModel->getMatriksKeputusan();
    }

    /**
     * Menghitung nilai MAX dan MIN tiap kriteria, lalu menormalisasikan matriks
     */
    private function normalisasiMatriks($matriks, $kriteria)
    {
        $matriksNormal  = [];
        $maxPerKriteria = [];
        $minPerKriteria = [];

        // Tahap A: Cari nilai Maximum dan Minimum untuk setiap kolom kriteria j
        foreach ($kriteria as $k) {
            $kId = $k['id'];
            $nilaiKriteria = [];

            foreach ($matriks as $idMinyak => $penilaian) {
                if (isset($penilaian[$kId])) {
                    $nilaiKriteria[] = (float) $penilaian[$kId];
                }
            }

            if (!empty($nilaiKriteria)) {
                $maxPerKriteria[$kId] = (float) max($nilaiKriteria);
                $minPerKriteria[$kId] = (float) min($nilaiKriteria);
            } else {
                $maxPerKriteria[$kId] = 0.0;
                $minPerKriteria[$kId] = 0.0;
            }
        }

        // Tahap B: Eksekusi perhitungan normalisasi (r_ij)
        foreach ($matriks as $idMinyak => $penilaian) {
            foreach ($kriteria as $k) {
                $kId       = $k['id'];
                $jenis     = strtolower($k['jenis']);
                $nilaiAsli = isset($penilaian[$kId]) ? (float) $penilaian[$kId] : 0.0;
                $r_ij      = 0.0;

                if ($jenis === 'benefit') {
                    // Benefit: r_ij = x_ij / MAX(kolom j)
                    $max = $maxPerKriteria[$kId];
                    if ($max > 0) {
                        $r_ij = $nilaiAsli / $max;
                    }
                } else {
                    // Cost: r_ij = MIN(kolom j) / x_ij
                    $min = $minPerKriteria[$kId];
                    if ($nilaiAsli > 0) {
                        $r_ij = $min / $nilaiAsli;
                    }
                }

                $matriksNormal[$idMinyak][$kId] = (float) $r_ij;
            }
        }

        return [
            'matriks_normalisasi' => $matriksNormal,
            'max_per_kriteria'    => $maxPerKriteria,
            'min_per_kriteria'    => $minPerKriteria
        ];
    }

    /**
     * Menghitung nilai Preferensi Akhir (V_i) dengan mengalikan matriks normal dengan bobot kriteria
     */
    private function hitungPreferensi($matriksNormal, $kriteria)
    {
        $preferensi = [];
        
        // Membentuk array dictionary bobot untuk mempermudah akses
        $bobotKriteria = [];
        foreach ($kriteria as $k) {
            $bobotKriteria[$k['id']] = (float) $k['bobot'];
        }

        // V_i = Σ (w_j * r_ij)
        foreach ($matriksNormal as $idMinyak => $nilaiKriteria) {
            $v_i = 0.0;
            
            foreach ($nilaiKriteria as $kId => $r_ij) {
                $w_j  = isset($bobotKriteria[$kId]) ? $bobotKriteria[$kId] : 0.0;
                $v_i += ($w_j * (float) $r_ij);
            }
            
            $preferensi[$idMinyak] = (float) $v_i;
        }

        return $preferensi;
    }

    /**
     * Mengurutkan nilai preferensi dari yang terbesar (rank 1) ke terkecil
     */
    private function rankingAlternatif($preferensi)
    {
        // arsort mempertahankan key (id_minyak) dan mengurutkan value (V_i) secara descending
        arsort($preferensi);

        $rankingData = [];
        $rank        = 1;

        foreach ($preferensi as $idMinyak => $nilai) {
            $rankingData[] = [
                'minyak_goreng_id' => $idMinyak,
                'nilai_preferensi' => (float) $nilai,
                'ranking'          => $rank
            ];
            $rank++;
        }

        return $rankingData;
    }

    /**
     * Menyimpan hasil kalkulasi ke history dan detail ranking di database
     */
    private function simpanHasil($hasil)
    {
        $historyModel = new HistoryPerhitunganModel();
        $rankingModel = new HasilRankingModel();

        // 1. Insert ke tabel history_perhitungan
        $dataHistory = [
            'tanggal_hitung'    => Time::now()->toDateTimeString(),
            'jumlah_alternatif' => count($hasil['minyak_goreng']),
            'jumlah_kriteria'   => count($hasil['kriteria']),
            'keterangan'        => 'Perhitungan SPK SAW Pemilihan Minyak Goreng Terbaik'
        ];

        $historyModel->insert($dataHistory);
        $historyId = $historyModel->getInsertID();

        // 2. Prepare dan Insert Batch ke tabel hasil_ranking
        $dataRanking = [];
        foreach ($hasil['ranking'] as $row) {
            $dataRanking[] = [
                'history_id'       => $historyId,
                'minyak_goreng_id' => $row['minyak_goreng_id'],
                'nilai_preferensi' => $row['nilai_preferensi'],
                'ranking'          => $row['ranking'],
                'created_at'       => Time::now()->toDateTimeString()
            ];
        }

        if (!empty($dataRanking)) {
            $rankingModel->insertBatch($dataRanking);
        }

        return $historyId;
    }

    /**
     * Mengambil detail log perhitungan berdasarkan ID history
     */
    public function getDetailPerhitungan($history_id)
    {
        $historyModel = new HistoryPerhitunganModel();
        $rankingModel = new HasilRankingModel();

        $history = $historyModel->find($history_id);

        if (!$history) {
            return null;
        }

        // Method getRankingByHistory sudah terdefinisi di HasilRankingModel 
        // yang melakukan join dengan tabel minyak_goreng
        $ranking = $rankingModel->getRankingByHistory($history_id);

        return [
            'history' => $history,
            'ranking' => $ranking
        ];
    }
}