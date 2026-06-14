<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<style>
    .card-custom { border-radius: 12px; border: 0; }
    .math-container { overflow-x: auto; padding: 15px 0; }
</style>

<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card card-custom shadow-sm mb-4">
                <div class="card-header bg-white py-3 border-0">
                    <h4 class="m-0 font-weight-bold text-dark"><i class="fas fa-info-circle text-indigo mr-2"></i>Tentang Metode SAW (Simple Additive Weighting)</h4>
                </div>
                <div class="card-body">
                    <h5 class="font-weight-bold text-dark border-bottom pb-2">Pendahuluan</h5>
                    <p class="text-justify text-muted" style="line-height: 1.6;">
                        Metode Simple Additive Weighting (SAW) atau yang sering dikenal dengan istilah metode penjumlahan terbobot merupakan salah satu algoritma yang banyak digunakan dalam Sistem Pendukung Keputusan (SPK). Konsep dasar metode SAW adalah mencari penjumlahan terbobot dari rating kinerja pada setiap alternatif di semua atribut/kriteria.
                    </p>
                    <p class="text-justify text-muted" style="line-height: 1.6;">
                        Metode ini membutuhkan proses normalisasi matriks keputusan \((X)\) ke suatu skala yang dapat dibandingkan dengan semua rating alternatif yang ada. Langkah ini penting agar nilai kriteria yang memiliki rentang dan satuan berbeda dapat diseragamkan sehingga perhitungan akhir dapat menghasilkan nilai preferensi yang akurat dan objektif.
                    </p>

                    <h5 class="font-weight-bold text-dark border-bottom pb-2 mt-4">Rumus dan Tahapan</h5>
                    <ol class="text-muted" style="line-height: 1.8;">
                        <li>
                            <strong>Normalisasi Matriks:</strong>
                            <div class="math-container">
                                $$ r_{ij} = \begin{cases} 
                                \frac{X_{ij}}{\max_i (X_{ij})} & \text{jika } j \text{ adalah atribut keuntungan (benefit)} \\
                                \frac{\min_i (X_{ij})}{X_{ij}} & \text{jika } j \text{ adalah atribut biaya (cost)}
                                \end{cases} $$
                            </div>
                            Keterangan:<br>
                            \( r_{ij} \) = nilai rating kinerja ternormalisasi<br>
                            \( X_{ij} \) = nilai atribut yang dimiliki dari setiap kriteria<br>
                            \( \max_i (X_{ij}) \) = nilai terbesar dari setiap kriteria<br>
                            \( \min_i (X_{ij}) \) = nilai terkecil dari setiap kriteria
                        </li>
                        <li class="mt-3">
                            <strong>Perhitungan Nilai Preferensi (V):</strong>
                            <div class="math-container">
                                $$ V_i = \sum_{j=1}^{n} w_j r_{ij} $$
                            </div>
                            Keterangan:<br>
                            \( V_i \) = ranking untuk setiap alternatif<br>
                            \( w_j \) = nilai bobot dari setiap kriteria<br>
                            \( r_{ij} \) = nilai rating kinerja ternormalisasi
                        </li>
                    </ol>

                    <h5 class="font-weight-bold text-dark border-bottom pb-2 mt-4">Kriteria yang Digunakan</h5>
                    <div class="table-responsive mt-3">
                        <table class="table table-bordered table-striped">
                            <thead class="bg-light">
                                <tr>
                                    <th width="80">Kode</th>
                                    <th>Nama Kriteria</th>
                                    <th>Sifat / Jenis</th>
                                    <th>Bobot</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($kriteria)) : ?>
                                    <?php foreach ($kriteria as $k) : ?>
                                        <tr>
                                            <td class="font-weight-bold text-indigo text-center"><?= esc($k['kode_kriteria']) ?></td>
                                            <td><?= esc($k['nama_kriteria']) ?></td>
                                            <td class="text-capitalize text-center">
                                                <span class="badge badge-<?= $k['jenis'] == 'benefit' ? 'success' : 'warning' ?> px-2 py-1"><?= esc($k['jenis']) ?></span>
                                            </td>
                                            <td class="text-center font-weight-bold"><?= number_format($k['bobot'], 4) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">Data kriteria belum tersedia.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <h5 class="font-weight-bold text-dark border-bottom pb-2 mt-4">Sitasi & Referensi</h5>
                    <blockquote class="blockquote small bg-light p-3 border-left-indigo" style="border-left: 4px solid #4f46e5;">
                        <p class="mb-0 text-muted font-italic">
                            Fishburn, P. C. (1967). Additive Utilities with Incomplete Product Sets: Applications to Priorities and Assignments. Operations Research, 15(3), 537-542.<br>
                            MacCrimmon, K. R. (1968). Decisionmaking among multiple-attribute alternatives: a survey and consolidated approach. RAND Corp.
                        </p>
                    </blockquote>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<!-- MathJax 3 -->
<script src="https://polyfill.io/v3/polyfill.min.js?features=es6"></script>
<script id="MathJax-script" async src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>
<?= $this->endSection() ?>
