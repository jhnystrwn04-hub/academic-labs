<?php

namespace App\Services;

use App\Models\EcommerceModel;
use App\Models\KriteriaModel;
use App\Models\PenilaianModel;
use App\Models\HistoryPerhitunganModel;
use App\Models\HasilRankingModel;
use CodeIgniter\I18n\Time;

class WeightedProductService
{
    protected $ecommerceModel;
    protected $kriteriaModel;
    protected $penilaianModel;
    protected $historyModel;
    protected $hasilRankingModel;

    public function __construct()
    {
        // Inisialisasi semua model yang dibutuhkan
        $this->ecommerceModel    = new EcommerceModel();
        $this->kriteriaModel     = new KriteriaModel();
        $this->penilaianModel    = new PenilaianModel();
        $this->historyModel      = new HistoryPerhitunganModel();
        $this->hasilRankingModel = new HasilRankingModel();
    }

    /**
     * 1. Method Utama yang menjalankan semua siklus perhitungan Weighted Product (WP)
     */
    public function hitungWP()
    {
        // a. Ambil data kriteria dan entitas alternatif (e-commerce)
        $kriteriaList  = $this->kriteriaModel->orderBy('urutan', 'ASC')->findAll();
        $ecommerceList = $this->ecommerceModel->findAll();

        if (empty($kriteriaList) || empty($ecommerceList)) {
            return ['error' => 'Data kriteria atau alternatif belum lengkap untuk dihitung.'];
        }

        // b. Susun Matriks Keputusan (X) dari tabel penilaian
        $matriksAwal = $this->buildMatriks();

        // c. Langkah 1 (WP): Perbaikan Bobot Preferensi (Wj)
        $bobotDiperbaiki = $this->perbaikanBobot($kriteriaList);

        // d. Langkah 2 (WP): Menghitung Nilai Vektor S (Si)
        $vektorS = $this->hitungVektorS($matriksAwal, $kriteriaList, $bobotDiperbaiki);

        // e. Langkah 3 (WP): Menghitung Nilai Vektor V / Preferensi Relatif (Vi)
        $vektorV = $this->hitungVektorV($vektorS);

        // f. Langkah 4 (WP): Pemberian Ranking
        $ranking = $this->rankingAlternatif($vektorV);

        // Menyusun array variabel intermediate untuk laporan/logika detail
        $hasil = [
            'matriks_awal'     => $matriksAwal,
            'bobot_diperbaiki' => $bobotDiperbaiki,
            'vektor_s'         => $vektorS,
            'nilai_preferensi' => $vektorV,
            'ranking'          => $ranking,
            'kriteria'         => $kriteriaList,
            'ecommerce'        => $ecommerceList,
            'jumlah_alternatif'=> count($ecommerceList),
            'jumlah_kriteria'  => count($kriteriaList)
        ];

        // g. Simpan hasil perhitungan ke database
        $history_id = $this->simpanHasil($hasil);
        $hasil['history_id'] = $history_id;

        return $hasil;
    }

    /**
     * 2. Build Matriks Keputusan
     * Mengambil matriks: [ecommerce_id][kriteria_id] = nilai_konversi
     */
    private function buildMatriks()
    {
        return $this->penilaianModel->getMatriksKeputusan();
    }

    /**
     * 3. Langkah WP: Perbaikan Bobot (Wj)
     * Rumus: Wj = wj / Σwj
     * Membagi setiap bobot atribut dengan jumlah seluruh bobot
     */
    private function perbaikanBobot($kriteriaList)
    {
        $bobotDiperbaiki = [];
        $totalBobot = 0.0;

        // Hitung total bobot (Σwj)
        foreach ($kriteriaList as $k) {
            $totalBobot += (float) $k['bobot'];
        }

        // Pencegahan division by zero
        if ($totalBobot == 0) {
            $totalBobot = 1.0; 
        }

        // Hitung perbaikan bobot (Wj)
        foreach ($kriteriaList as $k) {
            $bobotDiperbaiki[$k['id']] = (float) $k['bobot'] / $totalBobot;
        }

        return $bobotDiperbaiki;
    }

    /**
     * 4. Langkah WP: Perhitungan Nilai Vektor S (Si)
     * Rumus: Si = Π (Xij ^ wj)
     * Mengalikan seluruh kriteria setiap alternatif dipangkatkan dengan bobot.
     * Pangkat (+) untuk Benefit, Pangkat (-) untuk Cost.
     */
    private function hitungVektorS($matriks, $kriteriaList, $bobotDiperbaiki)
    {
        $vektorS = [];

        foreach ($matriks as $ecommerceId => $nilaiKriteria) {
            $s_i = 1.0; // Dimulai dari 1 karena operasi perkalian

            foreach ($kriteriaList as $k) {
                $kriteriaId = $k['id'];
                
                // Jika data kosong, fallback ke 1 untuk menghindari perkalian 0 (meski seharusnya data tervalidasi)
                $x_ij = isset($nilaiKriteria[$kriteriaId]) ? (float) $nilaiKriteria[$kriteriaId] : 1.0;
                $w_j  = (float) $bobotDiperbaiki[$kriteriaId];

                // Cegah kalkulasi X = 0 karena 0^w bisa bermasalah
                if ($x_ij <= 0) {
                    $x_ij = 0.0001;
                }

                if (strtolower($k['jenis']) === 'benefit') {
                    // Benefit: bobot pangkat positif
                    $s_i *= pow($x_ij, $w_j);
                } else {
                    // Cost: bobot pangkat negatif
                    $s_i *= pow($x_ij, -$w_j);
                }
            }
            
            $vektorS[$ecommerceId] = $s_i;
        }

        return $vektorS;
    }

    /**
     * 5. Langkah WP: Perhitungan Nilai Vektor V (Vi) / Preferensi
     * Rumus: Vi = Si / Π Si
     * Membagi Vektor S alternatif dengan total seluruh nilai Vektor S
     */
    private function hitungVektorV($vektorS)
    {
        $vektorV = [];
        $totalS = 0.0;

        // Hitung total Vektor S
        foreach ($vektorS as $s_i) {
            $totalS += (float) $s_i;
        }

        // Pencegahan division by zero
        if ($totalS == 0) {
            $totalS = 1.0;
        }

        // Hitung Vektor V
        foreach ($vektorS as $ecommerceId => $s_i) {
            $vektorV[$ecommerceId] = (float) $s_i / $totalS;
        }

        return $vektorV;
    }

    /**
     * 6. Pemberian Ranking Alternatif
     * Mengurutkan preferensi dari nilai tertinggi ke terendah
     */
    private function rankingAlternatif($vektorV)
    {
        // Sortir descending sambil menjaga key (ecommerce_id)
        arsort($vektorV);

        $ranking = [];
        $rankLevel = 1;

        foreach ($vektorV as $ecommerceId => $nilaiPreferensi) {
            $ranking[] = [
                'ecommerce_id'     => $ecommerceId,
                'nilai_preferensi' => (float) $nilaiPreferensi,
                'ranking'          => $rankLevel
            ];
            $rankLevel++;
        }

        return $ranking;
    }

    /**
     * 7. Menyimpan Hasil ke Database
     */
    private function simpanHasil($hasil)
    {
        // Insert ke tabel history_perhitungan
        $historyData = [
            'tanggal_hitung'    => Time::now('Asia/Jakarta', 'en_US')->format('Y-m-d H:i:s'),
            'jumlah_alternatif' => (int) $hasil['jumlah_alternatif'],
            'jumlah_kriteria'   => (int) $hasil['jumlah_kriteria'],
            'keterangan'        => 'Perhitungan SPK Menggunakan Weighted Product (WP)'
        ];

        $this->historyModel->insert($historyData);
        $historyId = $this->historyModel->getInsertID();

        // Insert batch ke tabel hasil_ranking
        $rankingData = [];
        foreach ($hasil['ranking'] as $rank) {
            $rankingData[] = [
                'history_id'       => $historyId,
                'ecommerce_id'     => $rank['ecommerce_id'],
                'nilai_preferensi' => $rank['nilai_preferensi'],
                'ranking'          => $rank['ranking']
            ];
        }

        if (!empty($rankingData)) {
            $this->hasilRankingModel->insertBatch($rankingData);
        }

        return $historyId;
    }

    /**
     * 8. Ambil Detail Perhitungan (untuk controller laporan)
     */
    public function getDetailPerhitungan($history_id)
    {
        $history = $this->historyModel->find($history_id);
        
        if (!$history) {
            return null;
        }

        $ranking = $this->hasilRankingModel->getRankingByHistory($history_id);

        return [
            'history' => $history,
            'ranking' => $ranking
        ];
    }
}