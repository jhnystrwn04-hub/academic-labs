<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<script id="MathJax-script" async src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>

<div class="card border-0 shadow-sm rounded-12 p-4 mb-4">
    <h3 class="text-indigo font-weight-bold border-bottom pb-2">Tentang Metode SAW</h3>
    
    <div class="mt-3">
        <p>Metode <strong>Simple Additive Weighting (SAW)</strong> sering juga dikenal istilah metode penjumlahan terbobot. Konsep dasar metode SAW adalah mencari penjumlahan terbobot dari rating kinerja pada setiap alternatif pada semua atribut.</p>
        <p>Metode SAW membutuhkan proses normalisasi matriks keputusan \((X)\) ke suatu skala yang dapat diperbandingkan dengan semua rating alternatif yang ada. Rumus untuk normalisasi adalah:</p>
        
        <div class="p-3 bg-light rounded text-center my-3" style="font-size: 1.2rem;">
            $$ r_{ij} = \begin{cases} 
            \frac{x_{ij}}{\max_i x_{ij}} & \text{Jika } j \text{ adalah atribut benefit} \\
            \frac{\min_i x_{ij}}{x_{ij}} & \text{Jika } j \text{ adalah atribut cost} 
            \end{cases} $$
        </div>
        
        <p>Nilai preferensi untuk setiap alternatif \((V_i)\) diberikan sebagai:</p>
        <div class="p-3 bg-light rounded text-center my-3" style="font-size: 1.2rem;">
            $$ V_i = \sum_{j=1}^{n} w_j r_{ij} $$
        </div>
        <p>Nilai \(V_i\) yang lebih besar mengindikasikan bahwa alternatif \(A_i\) lebih terpilih.</p>

        <h5 class="mt-4 font-weight-bold text-indigo">Kriteria yang Digunakan</h5>
        <div class="table-responsive mt-2">
            <table class="table table-bordered table-striped">
                <thead class="bg-indigo text-white">
                    <tr><th>Kode</th><th>Nama Kriteria</th><th>Jenis</th><th>Bobot</th></tr>
                </thead>
                <tbody>
                    <?php foreach($kriteria as $k): ?>
                    <tr>
                        <td><?= $k['kode_kriteria'] ?></td>
                        <td><?= $k['nama_kriteria'] ?></td>
                        <td><?= ucfirst($k['jenis']) ?></td>
                        <td><?= $k['bobot'] ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-4 alert alert-info border-0 shadow-sm">
            <strong>Referensi:</strong><br>
            Fishburn, P. C. (1967). Additive Utilities with Incomplete Product Sets: Applications to Priorities and Assignments. Operations Research Society of America (ORSA), Baltimore, MD, U.S.A.
        </div>
    </div>
</div>
<?= $this->endSection() ?>
