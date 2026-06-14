<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<script id="MathJax-script" async src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>

<div class="container-fluid py-4">
    <div class="card shadow-sm border-0" style="border-radius: 12px;">
        <div class="card-header bg-white border-bottom-0 pt-4 pb-2">
            <h4 class="font-weight-bold text-dark mb-0"><i class="fas fa-info-circle text-primer mr-2"></i> Tentang Metode Weighted Product (WP)</h4>
        </div>
        <div class="card-body">
            <p>Metode <strong>Weighted Product (WP)</strong> adalah salah satu metode penyelesaian masalah dalam Sistem Pendukung Keputusan (SPK). Metode ini mengevaluasi beberapa alternatif berdasarkan sekumpulan kriteria dengan cara mengalikan nilai atribut setiap alternatif yang dipangkatkan dengan bobot kriteria yang bersangkutan.</p>

            <h5 class="font-weight-bold text-dark mt-4">Langkah-Langkah Perhitungan</h5>
            <ol>
                <li>
                    <strong>Menentukan Kriteria dan Bobot</strong><br>
                    Tentukan bobot awal setiap kriteria (\(w_j\)). Kemudian lakukan normalisasi bobot sehingga total bobot sama dengan 1:
                    \[
                    w_j = \frac{W_j}{\sum W_j}
                    \]
                </li>
                <li class="mt-3">
                    <strong>Pangkatkan Berdasarkan Jenis Kriteria</strong><br>
                    Untuk kriteria keuntungan (<em>benefit</em>), pangkat bobot bernilai positif (\(w_j\)). Untuk kriteria biaya (<em>cost</em>), pangkat bobot bernilai negatif (\(-w_j\)).
                </li>
                <li class="mt-3">
                    <strong>Menghitung Vektor S</strong><br>
                    Kalikan seluruh atribut bagi setiap alternatif. Rumusnya:
                    \[
                    S_i = \prod_{j=1}^{n} x_{ij}^{w_j}
                    \]
                    Di mana:<br>
                    \(S_i\) = Nilai preferensi alternatif ke-i<br>
                    \(x_{ij}\) = Nilai kriteria ke-j pada alternatif ke-i<br>
                    \(w_j\) = Bobot kriteria ke-j (positif untuk benefit, negatif untuk cost)
                </li>
                <li class="mt-3">
                    <strong>Menghitung Vektor V (Nilai Akhir)</strong><br>
                    Nilai akhir (\(V_i\)) yang digunakan untuk perankingan diperoleh dengan membagi nilai \(S_i\) dengan total dari seluruh \(S\):
                    \[
                    V_i = \frac{S_i}{\sum_{i=1}^{m} S_i}
                    \]
                    Alternatif dengan nilai \(V_i\) tertinggi merupakan alternatif terbaik.
                </li>
            </ol>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
