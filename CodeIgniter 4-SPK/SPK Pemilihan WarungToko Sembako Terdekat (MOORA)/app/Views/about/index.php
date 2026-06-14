<div class="container-fluid py-4">
    <!-- Header -->
    <div class="d-flex align-items-center mb-4">
        <div>
            <h2 class="mb-1 fw-bold">Tentang Metode MOORA</h2>
            <p class="text-muted mb-0">Sistem Pendukung Keputusan Pemilihan Toko Sembako Terdekat</p>
        </div>
    </div>

    <!-- Deskripsi Metode -->
    <div class="row mb-4">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white border-0 pt-4 pb-2">
                    <h5 class="fw-bold text-primary"><i class="fa-solid fa-book-open me-2"></i> Pengertian Metode MOORA (Multi-Objective Optimization on the basis of Ratio Analysis)</h5>
                </div>
                <div class="card-body">
                    <p class="mb-3">
                        <strong>Metode MOORA</strong> adalah sistem objektif yang secara bersamaan mengoptimalkan dua atau lebih kriteria yang saling bertentangan pada suatu set alternatif. Metode ini dikembangkan oleh Brauers dan Zavadskas (2006) dan sangat efektif untuk menyelesaikan masalah dengan perhitungan matematis yang kompleks.
                    </p>
                    <p class="text-muted" style="line-height: 1.7;">
                        Keunggulan metode MOORA terletak pada tingkat fleksibilitas dan kemudahan dalam memisahkan bagian kriteria yang bernilai menguntungkan (benefit) dengan kriteria yang bernilai merugikan (cost).
                    </p>
                    <p class="text-muted mb-0" style="line-height: 1.7;">
                        Dalam sistem ini, metode MOORA diterapkan untuk membantu pengambil keputusan dalam menentukan <strong>Toko Sembako Terdekat dan Terbaik</strong> berdasarkan kriteria-kriteria seperti jarak, kelengkapan produk, harga, pelayanan, dan jam operasional. Output dari metode MOORA berupa nilai optimasi (Yi) yang kemudian diurutkan dari yang terbesar sebagai dasar perankingan.
                    </p>
                </div>
            </div>

            <!-- Rumus MathJax -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white border-0 pt-4 pb-2">
                    <h5 class="fw-bold text-primary"><i class="fa-solid fa-calculator me-2"></i> Rumus Matematis</h5>
                </div>
                <div class="card-body">
                    <h6 class="fw-semibold mb-2">1. Perbaikan Bobot (Normalisasi Bobot)</h6>
                    <p>Bobot harus dinormalisasi sehingga jumlah seluruh bobot = 1:</p>
                    <div class="text-center my-3 p-3 bg-light rounded">
                        \[ W_j = \frac{W_j}{\sum_{j=1}^{n} W_j} \]
                    </div>

                    <h6 class="fw-semibold mb-2 mt-4">2. Menghitung Vektor S (Nilai Preferensi per Alternatif)</h6>
                    <p>Setiap alternatif dihitung nilai S-nya dengan mengalikan seluruh nilai kriteria yang sudah dipangkatkan bobotnya:</p>
                    <div class="text-center my-3 p-3 bg-light rounded">
                        \[ S_i = \prod_{j=1}^{n} x_{ij}^{w_j} \]
                    </div>
                    <p class="text-muted small">Keterangan: \(x_{ij}\) = nilai alternatif ke-i pada kriteria ke-j; \(w_j\) = bobot kriteria ke-j (bernilai positif untuk benefit, negatif untuk cost).</p>

                    <h6 class="fw-semibold mb-2 mt-4">3. Menghitung Vektor V (Nilai Preferensi Relatif)</h6>
                    <p>Nilai preferensi relatif diperoleh dengan membagi nilai S setiap alternatif dengan total seluruh nilai S:</p>
                    <div class="text-center my-3 p-3 bg-light rounded">
                        \[ V_i = \frac{S_i}{\sum_{k=1}^{m} S_k} = \frac{\prod_{j=1}^{n} x_{ij}^{w_j}}{\prod_{j=1}^{n} (x_{kj}^{w_j})} \]
                    </div>
                    <p class="text-muted small">Alternatif dengan nilai V tertinggi adalah alternatif terbaik (ranking 1).</p>
                </div>
            </div>

            <!-- Sitasi -->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-0 pt-4 pb-2">
                    <h5 class="fw-bold text-primary"><i class="fa-solid fa-quote-right me-2"></i> Referensi & Sitasi</h5>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fa-solid fa-file-alt text-primary me-2"></i>
                            Yoon, K. (1980). <em>Systems Selection by Multiple Attribute Decision Making</em>. Kansas State University.
                        </li>
                        <li class="mb-2"><i class="fa-solid fa-file-alt text-primary me-2"></i>
                            Kusumadewi, S., et al. (2006). <em>Fuzzy Multi-Attribute Decision Making (FUZZY MADM)</em>. Graha Ilmu, Yogyakarta.
                        </li>
                        <li class="mb-2"><i class="fa-solid fa-file-alt text-primary me-2"></i>
                            Nofriansyah, D. (2014). <em>Konsep Data Mining vs Sistem Pendukung Keputusan</em>. Deepublish, Yogyakarta.
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Sidebar: Tabel Kriteria + Info -->
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white border-0 pt-4 pb-2">
                    <h5 class="fw-bold text-primary"><i class="fa-solid fa-list-check me-2"></i> Kriteria yang Digunakan</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-borderless align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Kode</th>
                                    <th>Nama Kriteria</th>
                                    <th class="text-center">Bobot</th>
                                    <th class="text-center pe-3">Jenis</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($kriteria)): ?>
                                    <?php foreach ($kriteria as $k): ?>
                                    <tr>
                                        <td class="ps-4 fw-bold text-primary"><?= esc($k['kode_kriteria']) ?></td>
                                        <td><?= esc($k['nama_kriteria']) ?></td>
                                        <td class="text-center"><?= number_format($k['bobot'], 4) ?></td>
                                        <td class="text-center pe-3">
                                            <span class="badge <?= $k['jenis'] === 'benefit' ? 'bg-success' : 'bg-warning text-dark' ?> rounded-pill">
                                                <?= ucfirst(esc($k['jenis'])) ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">
                                            <i class="fa-solid fa-inbox fa-2x d-block mb-2"></i> Belum ada kriteria
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Info Card -->
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);">
                <div class="card-body text-white p-4">
                    <h6 class="fw-bold mb-3"><i class="fa-solid fa-info-circle me-2"></i> Alur Penggunaan Sistem</h6>
                    <ol class="small mb-0 ps-3">
                        <li class="mb-1">Tambahkan <strong>Kriteria</strong> beserta bobot dan konversinya</li>
                        <li class="mb-1">Input data <strong>Toko Sembako</strong></li>
                        <li class="mb-1">Isi <strong>Penilaian</strong> setiap toko per kriteria</li>
                        <li class="mb-1">Jalankan <strong>Perhitungan MOORA</strong></li>
                        <li class="mb-1">Lihat <strong>Hasil Ranking</strong> dan export laporan</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MathJax 3 -->
<script>
MathJax = {
    tex: { inlineMath: [['\\(', '\\)'], ['$', '$']], displayMath: [['\\[', '\\]'], ['$$', '$$']] },
    options: { skipHtmlTags: ['script', 'noscript', 'style', 'textarea', 'pre'] }
};
</script>
<script src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>
