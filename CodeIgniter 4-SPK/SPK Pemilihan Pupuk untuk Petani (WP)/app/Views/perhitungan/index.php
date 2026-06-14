<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        
        <div class="alert alert-indigo border-0 shadow-sm mb-4" style="border-radius: 12px;">
            <h5 class="font-weight-bold mb-2"><i class="fa fa-info-circle mr-2"></i>Metode Weighted Product (WP)</h5>
            <p class="mb-0 small">Metode WP menggunakan perkalian untuk menghubungkan rating atribut, dimana setiap rating atribut harus dipangkatkan terlebih dahulu dengan bobot atribut yang bersangkutan. Metode ini sangat cocok untuk menyeleksi alternatif pupuk terbaik secara akurat berdasarkan kriteria <em>Benefit</em> dan <em>Cost</em>.</p>
        </div>

        <div class="card border-0 shadow-sm" style="border-radius: 12px;">
            <div class="card-header bg-white border-0 pt-4 text-center">
                <h5 class="text-indigo font-weight-bold mb-0">Status Kesiapan Data</h5>
                <p class="text-muted small mt-1 mb-0">Sistem memverifikasi kelengkapan data sebelum perhitungan dieksekusi.</p>
            </div>
            <div class="card-body p-4">
                
                <ul class="list-group list-group-flush mb-4">
                    <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 mb-2">
                        <div class="d-flex align-items-center">
                            <?php if ($total_pupuk > 0): ?>
                                <i class="fa fa-check-circle text-success fa-2x mr-3"></i>
                            <?php else: ?>
                                <i class="fa fa-times-circle text-danger fa-2x mr-3"></i>
                            <?php endif; ?>
                            <div>
                                <h6 class="font-weight-bold mb-0 text-dark">Data Alternatif (Pupuk)</h6>
                                <small class="text-muted">Minimal 1 data alternatif tersedia di sistem.</small>
                            </div>
                        </div>
                        <span class="badge badge-light p-2 font-weight-bold" style="font-size: 1rem;"><?= $total_pupuk ?> Entitas</span>
                    </li>

                    <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 mb-2">
                        <div class="d-flex align-items-center">
                            <?php if ($is_bobot_valid): ?>
                                <i class="fa fa-check-circle text-success fa-2x mr-3"></i>
                            <?php else: ?>
                                <i class="fa fa-times-circle text-danger fa-2x mr-3"></i>
                            <?php endif; ?>
                            <div>
                                <h6 class="font-weight-bold mb-0 text-dark">Total Bobot Kriteria</h6>
                                <small class="text-muted">Total bobot harus tervalidasi persis 1.0000.</small>
                            </div>
                        </div>
                        <span class="badge <?= $is_bobot_valid ? 'badge-success' : 'badge-danger' ?> p-2 font-weight-bold" style="font-size: 1rem;"><?= number_format($total_bobot, 4) ?></span>
                    </li>

                    <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 mb-2">
                        <div class="d-flex align-items-center">
                            <?php if ($is_penilaian_lengkap && $total_pupuk > 0): ?>
                                <i class="fa fa-check-circle text-success fa-2x mr-3"></i>
                            <?php else: ?>
                                <i class="fa fa-times-circle text-warning fa-2x mr-3"></i>
                            <?php endif; ?>
                            <div>
                                <h6 class="font-weight-bold mb-0 text-dark">Kelengkapan Penilaian</h6>
                                <small class="text-muted">Setiap entitas pupuk harus dinilai pada <?= $total_kriteria ?> kriteria.</small>
                            </div>
                        </div>
                        <span class="badge <?= ($is_penilaian_lengkap && $total_pupuk > 0) ? 'badge-success' : 'badge-warning' ?> p-2 font-weight-bold" style="font-size: 1rem;"><?= $jumlah_siap ?> / <?= $total_pupuk ?> Lengkap</span>
                    </li>
                </ul>

                <hr>

                <div class="text-center mt-4">
                    <?php if ($is_ready): ?>
                        <form action="<?= base_url('perhitungan/hitung') ?>" method="post">
                            <button type="submit" class="btn btn-indigo btn-lg font-weight-bold shadow-sm px-5" style="border-radius: 12px; font-size: 1.1rem;">
                                🚀 Jalankan Perhitungan WP
                            </button>
                        </form>
                    <?php else: ?>
                        <button class="btn btn-secondary btn-lg font-weight-bold shadow-sm px-5" style="border-radius: 12px; font-size: 1.1rem; cursor: not-allowed;" disabled>
                            ⚠️ Lengkapi Data Terlebih Dahulu
                        </button>
                        <small class="d-block text-danger mt-2 font-weight-bold">Periksa kembali indikator silang merah atau kuning di atas.</small>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>