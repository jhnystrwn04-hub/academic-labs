<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<script>
MathJax = {
    tex: {
        inlineMath: [['\\(', '\\)'], ['$', '$']],
        displayMath: [['\\[', '\\]'], ['$$', '$$']]
    },
    options: { skipHtmlTags: ['script', 'noscript', 'style', 'textarea', 'pre'] }
};
</script>
<script async src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>

<style>
    .text-indigo { color: #4f46e5 !important; }
    .bg-indigo { background-color: #4f46e5 !important; color: white; }
    .card-custom { border-radius: 12px; border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.06); }
    .step-badge { width: 40px; height: 40px; background: #4f46e5; color: white; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-weight: 700; font-size: 1.1rem; flex-shrink: 0; }
    .formula-box { background: #f8f9ff; border-left: 4px solid #4f46e5; border-radius: 0 8px 8px 0; padding: 16px 20px; font-size: 1.1rem; }
    .ref-card { background: linear-gradient(135deg, #e0e7ff 0%, #f0f4ff 100%); border-radius: 10px; border: 1px solid #c7d2fe; padding: 20px; }
</style>

<div class="container-fluid pb-5">

    <!-- HEADER HERO -->
    <div class="card card-custom mb-4 bg-indigo overflow-hidden" style="position: relative;">
        <div class="card-body py-5 text-center" style="position: relative; z-index: 1;">
            <div style="font-size: 3rem; margin-bottom: 12px;">âš–ï¸</div>
            <h1 class="font-weight-bold text-white mb-2" style="font-size: 2rem;">Tentang Metode Weighted Product (WP)</h1>
            <p class="text-white mb-0" style="opacity: 0.85; max-width: 600px; margin: 0 auto;">
                Sebuah pendekatan matematis berbasis perkalian terbobot untuk pengambilan keputusan multikriteria (MCDM)
            </p>
        </div>
        <div style="position: absolute; top: -40px; right: -40px; width: 200px; height: 200px; background: rgba(255,255,255,0.05); border-radius: 50%;"></div>
        <div style="position: absolute; bottom: -60px; left: -30px; width: 250px; height: 250px; background: rgba(255,255,255,0.04); border-radius: 50%;"></div>
    </div>

    <div class="row">
        <!-- KOLOM KIRI: Penjelasan Metode -->
        <div class="col-lg-8 mb-4">

            <div class="card card-custom mb-4">
                <div class="card-body p-4">
                    <h5 class="font-weight-bold text-indigo mb-3"><i class="fas fa-book-open mr-2"></i>Pengertian Metode Weighted Product</h5>

                    <p class="text-dark" style="line-height: 1.8;">
                        <strong>Metode Weighted Product (WP)</strong> adalah salah satu metode Sistem Pendukung Keputusan (SPK) berbasis perkalian untuk menghubungkan <em>rating</em> atribut alternatif. Rating setiap atribut dipangkatkan terlebih dahulu dengan bobot atribut yang bersangkutan sebelum dikalikan. Metode ini pertama kali diperkenalkan oleh <strong>Yoon (1987)</strong> dan kemudian dikembangkan oleh <strong>Hwang dan Yoon (1995)</strong>.
                    </p>
                    <p class="text-dark" style="line-height: 1.8;">
                        Proses perhitungan dalam WP melibatkan normalisasi bobot, perhitungan <em>vektor S</em> yang merepresentasikan kinerja relatif setiap alternatif, dan <em>vektor V</em> yang merupakan preferensi relatif—sehingga menghasilkan perangkingan dari yang terbaik hingga yang terendah. Keunggulan utama metode ini adalah kemampuannya mempertahankan informasi dari setiap kriteria melalui operasi perkalian, bukan penjumlahan, sehingga satu nilai yang sangat buruk pada satu kriteria akan sangat mempengaruhi total skor.
                    </p>
                    <p class="text-dark" style="line-height: 1.8;">
                        Dalam penelitian ini, metode WP diaplikasikan untuk menentukan <strong>dompet digital terbaik</strong> di Indonesia berdasarkan persepsi pengguna yang meliputi kriteria kualitas produk, kemudahan aplikasi, promosi, tampilan antarmuka, dan kepercayaan pelanggan. Data penilaian menggunakan <strong>Skala Likert (1–5)</strong> yang berasal dari kuesioner, kemudian diproses secara otomatis melalui sistem ini.
                    </p>
                </div>
            </div>

            <!-- LANGKAH PERHITUNGAN -->
            <div class="card card-custom mb-4">
                <div class="card-header bg-white py-3 border-bottom-0">
                    <h5 class="font-weight-bold text-dark m-0"><i class="fas fa-list-ol mr-2 text-indigo"></i>Tahapan Perhitungan WP</h5>
                </div>
                <div class="card-body">

                    <div class="d-flex align-items-start mb-4">
                        <div class="step-badge mr-3">1</div>
                        <div class="w-100">
                            <h6 class="font-weight-bold text-dark mb-1">Perbaikan Bobot (Normalisasi)</h6>
                            <p class="text-muted small mb-2">Setiap bobot kriteria \( w_j \) dibagi dengan total jumlah seluruh bobot agar memenuhi syarat \( \sum W_j = 1 \).</p>
                            <div class="formula-box">
                                \[ W_j = \frac{w_j}{\sum_{j=1}^{n} w_j} \]
                            </div>
                        </div>
                    </div>

                    <div class="d-flex align-items-start mb-4">
                        <div class="step-badge mr-3">2</div>
                        <div class="w-100">
                            <h6 class="font-weight-bold text-dark mb-1">Menghitung Nilai Vektor S (Si)</h6>
                            <p class="text-muted small mb-2">Nilai vektor S diperoleh dari perkalian seluruh atribut kriteria yang dipangkatkan dengan bobot yang sudah dinormalisasi. Pangkat bersifat <span class="text-success font-weight-bold">positif (+) untuk kriteria Benefit</span> dan <span class="text-danger font-weight-bold">negatif (-) untuk kriteria Cost</span>.</p>
                            <div class="formula-box">
                                \[ S_i = \prod_{j=1}^{n} X_{ij}^{W_j}, \quad \text{dengan } W_j > 0 \text{ (Benefit), } W_j < 0 \text{ (Cost)} \]
                            </div>
                        </div>
                    </div>

                    <div class="d-flex align-items-start mb-4">
                        <div class="step-badge mr-3">3</div>
                        <div class="w-100">
                            <h6 class="font-weight-bold text-dark mb-1">Menghitung Nilai Vektor V (Vi) — Preferensi Relatif</h6>
                            <p class="text-muted small mb-2">Nilai preferensi relatif dihitung dengan membagi setiap nilai Vektor S alternatif dengan total seluruh nilai Vektor S.</p>
                            <div class="formula-box">
                                \[ V_i = \frac{S_i}{\sum_{i=1}^{m} S_i} \]
                            </div>
                        </div>
                    </div>

                    <div class="d-flex align-items-start">
                        <div class="step-badge mr-3">4</div>
                        <div class="w-100">
                            <h6 class="font-weight-bold text-dark mb-1">Perangkingan Akhir</h6>
                            <p class="text-muted small mb-2">Alternatif diurutkan berdasarkan nilai \( V_i \) dari yang terbesar hingga terkecil. Nilai \( V_i \) terbesar menunjukkan alternatif terbaik.</p>
                            <div class="formula-box text-center">
                                \( V_i \) terbesar â†’ Alternatif <strong>Terbaik (Ranking #1)</strong>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- SITASI -->
            <div class="card card-custom">
                <div class="card-body p-4">
                    <h5 class="font-weight-bold text-dark mb-3"><i class="fas fa-quote-right mr-2 text-indigo"></i>Referensi & Sitasi</h5>
                    <div class="ref-card">
                        <p class="text-dark font-weight-bold mb-1" style="font-size: 0.9rem;">[1] Jurnal Utama:</p>
                        <p class="text-muted small mb-3" style="line-height: 1.7;">
                            Amrin, T., & Sitorus, S. A. (2020). <em>Sistem Pendukung Keputusan Pemilihan Dompet Digital Terbaik menggunakan Metode Weighted Product (WP) berdasarkan Persepsi Pengguna.</em> Jurnal Teknologi Informasi dan Ilmu Komputer (JTIIK), 7(2), 401–408.
                        </p>
                        <p class="text-dark font-weight-bold mb-1" style="font-size: 0.9rem;">[2] Referensi Metode:</p>
                        <p class="text-muted small mb-0" style="line-height: 1.7;">
                            Yoon, K. P., & Hwang, C. L. (1995). <em>Multiple Attribute Decision Making: An Introduction.</em> Sage Publications. &nbsp;|&nbsp;
                            Kusumadewi, S., et al. (2006). <em>Fuzzy Multi-Attribute Decision Making (Fuzzy MADM).</em> Graha Ilmu, Yogyakarta.
                        </p>
                    </div>
                </div>
            </div>

        </div>

        <!-- KOLOM KANAN: Sidebar Info -->
        <div class="col-lg-4 mb-4">

            <!-- Spesifikasi -->
            <div class="card card-custom mb-4">
                <div class="card-header bg-white py-3 border-bottom-0">
                    <h6 class="font-weight-bold text-dark m-0"><i class="fas fa-info-circle text-indigo mr-1"></i> Spesifikasi Metode</h6>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between py-3">
                            <span class="text-muted small">Nama Metode</span>
                            <span class="font-weight-bold small text-dark">Weighted Product (WP)</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between py-3">
                            <span class="text-muted small">Jenis</span>
                            <span class="font-weight-bold small text-dark">MCDM (Multi-Criteria)</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between py-3">
                            <span class="text-muted small">Operator Utama</span>
                            <span class="font-weight-bold small text-indigo">Perkalian (Ã—)</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between py-3">
                            <span class="text-muted small">Diperkenalkan oleh</span>
                            <span class="font-weight-bold small text-dark">Yoon (1987)</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between py-3">
                            <span class="text-muted small">Jenis Kriteria</span>
                            <span>
                                <span class="badge badge-success mr-1">Benefit</span>
                                <span class="badge badge-warning">Cost</span>
                            </span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Kriteria yang Digunakan -->
            <div class="card card-custom mb-4">
                <div class="card-header bg-white py-3 border-bottom-0">
                    <h6 class="font-weight-bold text-dark m-0"><i class="fas fa-table text-indigo mr-1"></i> Kriteria yang Digunakan</h6>
                </div>
                <div class="card-body p-0">
                    <?php if(empty($kriteria)): ?>
                        <div class="p-3 text-center text-muted small">Data kriteria belum tersedia.</div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-sm table-hover m-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="small text-muted border-0">Kode</th>
                                        <th class="small text-muted border-0">Kriteria</th>
                                        <th class="text-center small text-muted border-0">Bobot</th>
                                        <th class="text-center small text-muted border-0">Jenis</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($kriteria as $k): ?>
                                    <tr>
                                        <td class="small"><span class="badge badge-light border"><?= esc($k['kode_kriteria']) ?></span></td>
                                        <td class="small font-weight-bold"><?= esc($k['nama_kriteria']) ?></td>
                                        <td class="text-center small text-indigo font-weight-bold"><?= number_format($k['bobot'], 4) ?></td>
                                        <td class="text-center">
                                            <span class="badge <?= strtolower($k['jenis']) == 'benefit' ? 'badge-success' : 'badge-warning' ?>" style="font-size: 0.65rem;">
                                                <?= ucfirst($k['jenis']) ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot class="bg-light">
                                    <tr>
                                        <td colspan="2" class="small font-weight-bold text-right text-muted">Total Bobot:</td>
                                        <td class="text-center small font-weight-bold text-indigo">
                                            <?= number_format(array_sum(array_column($kriteria, 'bobot')), 4) ?>
                                        </td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="card card-custom">
                <div class="card-body p-4">
                    <h6 class="font-weight-bold text-dark mb-3"><i class="fas fa-rocket text-indigo mr-1"></i> Mulai Gunakan Sistem</h6>
                    <a href="<?= base_url('perhitungan') ?>" class="btn w-100 mb-2 font-weight-bold text-white" style="background-color: #4f46e5; border-radius: 8px;">
                        <i class="fas fa-calculator mr-1"></i> Jalankan Perhitungan WP
                    </a>
                    <a href="<?= base_url('ranking') ?>" class="btn btn-outline-secondary w-100 mb-2" style="border-radius: 8px;">
                        <i class="fas fa-trophy mr-1"></i> Lihat Hasil Ranking
                    </a>
                    <a href="<?= base_url('ecommerce') ?>" class="btn btn-outline-secondary w-100" style="border-radius: 8px;">
                        <i class="fas fa-store mr-1"></i> Kelola Data Dompet Digital
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>
<?= $this->endSection() ?>


