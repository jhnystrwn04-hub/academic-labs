<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
    <div class="card-header bg-indigo text-white border-0 pt-4 pb-3">
        <h4 class="font-weight-bold mb-0 text-center"><i class="fas fa-info-circle mr-2"></i>Tentang Metode Weighted Product (WP)</h4>
    </div>
    <div class="card-body px-4 py-4">
        
        <div class="alert alert-light border shadow-sm mb-4">
            <h5 class="text-indigo font-weight-bold mb-3"><i class="fas fa-book-open mr-2"></i> Deskripsi Metode</h5>
            <p class="mb-3" style="font-size: 1.05rem; line-height: 1.6;">
                Metode <strong>Weighted Product (WP)</strong> adalah salah satu metode penyelesaian masalah <em>Multi-Attribute Decision Making</em> (MADM). Metode ini menggunakan teknik perkalian untuk menghubungkan rating atribut, di mana rating setiap atribut harus dipangkatkan dulu dengan bobot atribut yang bersangkutan.
            </p>
            <p class="mb-0" style="font-size: 1.05rem; line-height: 1.6;">
                Proses ini sering disebut sebagai proses normalisasi. Metode WP lebih efisien dan membutuhkan waktu perhitungan yang lebih singkat dibandingkan dengan beberapa metode MADM lainnya. Metode ini sangat cocok untuk kasus penentuan peringkat alternatif pupuk berdasarkan multikriteria.
            </p>
        </div>

        <div class="row mt-5">
            <div class="col-md-6 mb-4">
                <h5 class="font-weight-bold text-dark mb-3 border-bottom pb-2">Langkah 1: Normalisasi Bobot Kriteria ($W_j$)</h5>
                <p>Bobot awal ($w_j$) setiap kriteria harus diperbaiki/dinormalisasi sehingga jumlah total bobot ($\sum w_j$) sama dengan 1.</p>
                <div class="text-center bg-light p-3 rounded my-3 border">
                    <span style="font-size: 1.2rem;">
                        $$ W_j = \frac{w_j}{\sum_{j=1}^{n} w_j} $$
                    </span>
                </div>
                <p class="small text-muted">Keterangan:<br> $W_j$: Bobot Kriteria Ternormalisasi<br> $w_j$: Bobot Awal Kriteria<br> $n$: Jumlah Kriteria</p>
            </div>
            
            <div class="col-md-6 mb-4">
                <h5 class="font-weight-bold text-dark mb-3 border-bottom pb-2">Langkah 2: Menentukan Vektor $S$</h5>
                <p>Setiap alternatif pada semua kriteria dipangkatkan dengan bobot kriteria. Pangkat bernilai <strong>positif</strong> untuk kriteria <em>Benefit</em> dan <strong>negatif</strong> untuk kriteria <em>Cost</em>.</p>
                <div class="text-center bg-light p-3 rounded my-3 border">
                    <span style="font-size: 1.2rem;">
                        $$ S_i = \prod_{j=1}^{n} X_{ij}^{W_j} $$
                    </span>
                </div>
                <p class="small text-muted">Keterangan:<br> $S_i$: Nilai preferensi alternatif ke-i<br> $X_{ij}$: Nilai alternatif ke-i pada kriteria ke-j<br> $W_j$: Bobot Kriteria ke-j</p>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12 mb-4">
                <h5 class="font-weight-bold text-dark mb-3 border-bottom pb-2">Langkah 3: Menentukan Vektor $V$ (Hasil Akhir)</h5>
                <p>Nilai preferensi relatif ($V_i$) dari setiap alternatif dihitung dengan membagi nilai Vektor $S$ masing-masing alternatif dengan jumlah total seluruh Vektor $S$.</p>
                <div class="text-center bg-light p-3 rounded my-3 border">
                    <span style="font-size: 1.2rem;">
                        $$ V_i = \frac{S_i}{\sum_{i=1}^{n} S_i} $$
                    </span>
                </div>
                <p class="small text-muted mb-0">Alternatif dengan nilai $V_i$ terbesar adalah alternatif terbaik yang dipilih.</p>
            </div>
        </div>

        <hr class="my-4">

        <h5 class="font-weight-bold text-dark mb-3">Tabel Kriteria Penilaian</h5>
        <div class="table-responsive mb-4">
            <table class="table table-bordered table-striped text-center">
                <thead class="bg-indigo text-white">
                    <tr>
                        <th>Kode</th>
                        <th>Nama Kriteria</th>
                        <th>Jenis Atribut</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>C1</td><td class="text-left">Harga Pupuk per Kg</td><td>Cost</td></tr>
                    <tr><td>C2</td><td class="text-left">Kandungan Nitrogen (N)</td><td>Benefit</td></tr>
                    <tr><td>C3</td><td class="text-left">Kandungan Fosfor (P)</td><td>Benefit</td></tr>
                    <tr><td>C4</td><td class="text-left">Kandungan Kalium (K)</td><td>Benefit</td></tr>
                    <tr><td>C5</td><td class="text-left">Estimasi Hasil Panen</td><td>Benefit</td></tr>
                </tbody>
            </table>
        </div>

        <div class="alert alert-secondary border-0 mt-4">
            <i class="fas fa-quote-left mr-2 text-muted"></i>
            <strong>Sitasi Referensi:</strong><br>
            Fishburn, P. C. (1967). <em>Additive Utilities with Incomplete Product Sets: Application to Priorities and Assignments</em>. Operations Research, 15(3), 537-542.
        </div>

    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    MathJax = {
        tex: {
            inlineMath: [['$', '$'], ['\\(', '\\)']]
        }
    };
</script>
<script src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>
<?= $this->endSection() ?>
