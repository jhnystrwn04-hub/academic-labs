<?php

namespace App\Services;

use App\Models\FaskesModel;
use App\Models\KriteriaModel;
use App\Models\PenilaianModel;
use App\Models\HistoryPerhitunganModel;
use App\Models\HasilRankingModel;
use CodeIgniter\I18n\Time;

class WpService
{
    /**
     * 1. Method Utama (hitungWP)
     * Mengorkestrasi seluruh langkah perhitungan Weighted Product
     */
    public function hitungWP()
    {
        // Inisiasi Model
        $kriteriaModel = new KriteriaModel();
        $faskesModel = new FaskesModel();

        // Ambil Data
        $kriteria = $kriteriaModel->orderBy('id', 'ASC')->findAll();
        $dataFaskes = $faskesModel->findAll();
        
        $faskesMap = [];
        foreach ($dataFaskes as $f) {
            $faskesMap[$f['id']] = $f;
        }

        if (empty($kriteria) || empty($dataFaskes)) {
            return false; // Validasi data kosong
        }

        // Langkah 1: Ambil matriks keputusan (X)
        $matriksAwal = $this->buildMatriks();

        // Langkah 2: Normalisasi Bobot (W)
        $bobotNormal = $this->normalisasiBobot($kriteria);

        // Langkah 3: Hitung Vektor S (Preferensi Relatif)
        $vektorS = $this->hitungVektorS($matriksAwal, $bobotNormal, $kriteria);

        // Langkah 4: Hitung Vektor V (Nilai Akhir)
        $vektorV = $this->hitungVektorV($vektorS);

        // Langkah 5: Perangkingan
        $ranking = $this->rankingAlternatif($vektorV);

        // Siapkan array hasil untuk disimpan dan ditampilkan
        $hasil = [
            'kriteria'        => $kriteria,
            'faskes'          => $faskesMap,
            'matriks_awal'    => $matriksAwal,
            'bobot_normal'    => $bobotNormal,
            'vektor_s'        => $vektorS,
            'vektor_v'        => $vektorV,
            'ranking'         => $ranking,
        ];

        // Langkah 6: Simpan ke Database
        $historyId = $this->simpanHasil($hasil);
        $hasil['history_id'] = $historyId;

        return $hasil;
    }

    /**
     * 2. buildMatriks()
     * Mengambil nilai konversi dari tabel penilaian
     * Return: array [faskes_id][kriteria_id] = nilai_konversi
     */
    private function buildMatriks()
    {
        $penilaianModel = new PenilaianModel();
        return $penilaianModel->getMatriksKeputusan();
    }

    /**
     * Langkah Tambahan Metode WP: normalisasiBobot()
     * Rumus: Wj = W_awal / Sum(W_awal)
     * Memastikan total seluruh bobot = 1
     */
    private function normalisasiBobot($kriteria)
    {
        $bobotNormal = [];
        $totalBobot = 0.0;

        foreach ($kriteria as $k) {
            $totalBobot += (float) $k['bobot'];
        }

        // Hindari division by zero
        if ($totalBobot == 0) {
            $totalBobot = 1.0; 
        }

        foreach ($kriteria as $k) {
            $bobotNormal[$k['id']] = (float) $k['bobot'] / $totalBobot;
        }

        return $bobotNormal;
    }

    /**
     * 3. Hitung Vektor S
     * Rumus: Si = Π (X_ij ^ W_j)
     * Pangkat W_j positif untuk Benefit, negatif untuk Cost
     */
    private function hitungVektorS($matriksAwal, $bobotNormal, $kriteria)
    {
        $vektorS = [];
        
        // Mapping jenis kriteria agar pencarian lebih cepat
        $jenisKriteria = [];
        foreach ($kriteria as $k) {
            $jenisKriteria[$k['id']] = $k['jenis'];
        }

        foreach ($matriksAwal as $faskesId => $nilaiKriteria) {
            $s_i = 1.0; // Inisialisasi awal nilai perkalian

            foreach ($nilaiKriteria as $kriteriaId => $nilai) {
                $bobot = isset($bobotNormal[$kriteriaId]) ? $bobotNormal[$kriteriaId] : 0.0;
                $jenis = isset($jenisKriteria[$kriteriaId]) ? $jenisKriteria[$kriteriaId] : 'benefit';

                // Guardrail: Mencegah nilai 0 dipangkatkan minus (menghasilkan infinity/error)
                $safeNilai = (float) max(0.0001, $nilai);

                if ($jenis === 'benefit') {
                    $s_i *= pow($safeNilai, $bobot);
                } else { // Cost
                    $s_i *= pow($safeNilai, -$bobot);
                }
            }
            $vektorS[$faskesId] = (float) $s_i;
        }

        return $vektorS;
    }

    /**
     * 4. Hitung Vektor V (Preferensi Akhir)
     * Rumus: Vi = Si / Σ S
     */
    private function hitungVektorV($vektorS)
    {
        $vektorV = [];
        $totalS = array_sum($vektorS);

        // Hindari division by zero
        if ($totalS == 0) {
            $totalS = 1.0;
        }

        foreach ($vektorS as $faskesId => $s_i) {
            $vektorV[$faskesId] = (float) ($s_i / $totalS);
        }

        return $vektorV;
    }

    /**
     * 5. rankingAlternatif()
     * Mengurutkan nilai preferensi (Vektor V) dari terbesar ke terkecil
     */
    private function rankingAlternatif($vektorV)
    {
        // arsort() mengurutkan array value descending tapi mempertahankan key-nya
        arsort($vektorV);

        $rankingList = [];
        $rank = 1;

        foreach ($vektorV as $faskesId => $nilaiV) {
            $rankingList[] = [
                'faskes_id'        => $faskesId,
                'nilai_preferensi' => $nilaiV,
                'ranking'          => $rank
            ];
            $rank++;
        }

        return $rankingList;
    }

    /**
     * 6. simpanHasil()
     * Menyimpan history dan batch array ranking ke database
     */
    private function simpanHasil($hasil)
    {
        $historyModel = new HistoryPerhitunganModel();
        $rankingModel = new HasilRankingModel();

        // 1. Insert ke tabel history_perhitungan
        $historyData = [
            'tanggal_hitung'    => Time::now()->toDateTimeString(),
            'jumlah_alternatif' => count($hasil['faskes']),
            'jumlah_kriteria'   => count($hasil['kriteria']),
            'keterangan'        => 'Perhitungan Weighted Product Selesai',
        ];
        
        $historyId = $historyModel->insert($historyData);

        // 2. Prepare & Insert Batch ke tabel hasil_ranking
        $batchData = [];
        foreach ($hasil['ranking'] as $rankItem) {
            $batchData[] = [
                'history_id'       => $historyId,
                'faskes_id'        => $rankItem['faskes_id'],
                'nilai_preferensi' => $rankItem['nilai_preferensi'],
                'ranking'          => $rankItem['ranking'],
            ];
        }

        if (!empty($batchData)) {
            $rankingModel->insertBatch($batchData);
        }

        return $historyId;
    }

    /**
     * 7. getDetailPerhitungan()
     * Mengambil log detail history dan hasil akhir berdasarkan ID History
     */
    public function getDetailPerhitungan($history_id)
    {
        $historyModel = new HistoryPerhitunganModel();
        $rankingModel = new HasilRankingModel();

        $history = $historyModel->find($history_id);
        
        if (!$history) {
            return null;
        }

        // getRankingByHistory sudah di-set untuk mem-fetch nama faskes via join di Model
        $ranking = $rankingModel->getRankingByHistory($history_id);

        return [
            'history' => $history,
            'ranking' => $ranking,
        ];
    }
}