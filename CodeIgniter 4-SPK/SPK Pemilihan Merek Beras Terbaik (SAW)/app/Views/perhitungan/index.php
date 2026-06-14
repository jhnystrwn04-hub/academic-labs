<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<style>
    .bg-indigo { background-color: #d97706 !important; color: white; }
    .text-indigo { color: #d97706 !important; }
    .btn-indigo { background-color: #d97706; color: white; border-radius: 8px; font-weight: 600; padding: 12px 24px; transition: all 0.3s; }
    .btn-indigo:hover { background-color: #b45309; color: white; transform: translateY(-2px); box-shadow: 0 4px 6px rgba(217, 119, 6, 0.3); }
    .btn-indigo:disabled { background-color: #9ca3af; transform: none; box-shadow: none; cursor: not-allowed; }
    .card-custom { border-radius: 12px; border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
    .status-icon { width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center; border-radius: 50%; font-size: 14px; }
</style>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0 font-weight-bold text-dark">Sistem Pendukung Keputusan</h4>
        <span class="badge" style="background-color: #fef3c7; color: #b45309; font-size: 1rem; padding: 8px 12px; border-radius: 8px;">Metode: Simple Additive Weighting (SAW)</span>
    </div>

    <div class="row">
        <div class="col-md-7 mb-4">
            <div class="card card-custom h-100">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-2">
                    <h5 class="mb-0 font-weight-bold"><i class="fas fa-clipboard-check text-indigo mr-2"></i> Status Kesiapan Data</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush border-0">
                        
                        <li class="list-group-item px-0 py-3 border-light d-flex align-items-center">
                            <div class="status-icon mr-3 <?= $isDataEntitasSiap ? 'bg-success text-white' : 'bg-danger text-white' ?>">
                                <i class="fas <?= $isDataEntitasSiap ? 'fa-check' : 'fa-times' ?>"></i>
                            </div>
                            <div>
                                <h6 class="mb-1 font-weight-bold text-dark">Data Alternatif (Beras)</h6>
                                <p class="mb-0 small text-muted">
                                    Terdapat <strong><?= $totalBeras ?></strong> data beras di dalam sistem.
                                </p>
                            </div>
                        </li>

                        <li class="list-group-item px-0 py-3 border-light d-flex align-items-center">
                            <div class="status-icon mr-3 <?= $isPenilaianSiap ? 'bg-success text-white' : 'bg-warning text-dark' ?>">
                                <i class="fas <?= $isPenilaianSiap ? 'fa-check' : 'fa-exclamation' ?>"></i>
                            </div>
                            <div>
                                <h6 class="mb-1 font-weight-bold text-dark">Kelengkapan Nilai Matriks</h6>
                                <p class="mb-0 small text-muted">
                                    <strong><?= $jumlahDinilaiLengkap ?></strong> dari <strong><?= $totalBeras ?></strong> alternatif telah dinilai lengkap (<?= $totalKriteria ?> kriteria terisi).
                                </p>
                            </div>
                        </li>

                        <li class="list-group-item px-0 py-3 border-0 d-flex align-items-center">
                            <div class="status-icon mr-3 <?= $isBobotValid ? 'bg-success text-white' : 'bg-danger text-white' ?>">
                                <i class="fas <?= $isBobotValid ? 'fa-check' : 'fa-times' ?>"></i>
                            </div>
                            <div>
                                <h6 class="mb-1 font-weight-bold text-dark">Validitas Total Bobot Kriteria</h6>
                                <p class="mb-0 small text-muted">
                                    Total bobot kriteria saat ini: <strong class="<?= $isBobotValid ? 'text-success' : 'text-danger' ?>"><?= number_format($totalBobot, 4) ?></strong> 
                                    <?= $isBobotValid ? '(Valid)' : '(Tidak Valid - Harus tepat 1.0000)' ?>
                                </p>
                            </div>
                        </li>
                    </ul>

                    <div class="mt-4 pt-3 border-top text-center">
                        <form action="<?= base_url('perhitungan/hitung') ?>" method="POST">
                            <?= csrf_field() ?>
                            <?php if ($isSemuaSiap): ?>
                                <button type="submit" class="btn btn-indigo btn-lg w-100 shadow-sm">
                                    <i class="fas fa-rocket mr-2"></i> Jalankan Perhitungan SAW
                                </button>
                                <small class="d-block mt-2 text-success font-weight-bold"><i class="fas fa-check-circle mr-1"></i> Semua data siap. Sistem siap melakukan kalkulasi.</small>
                            <?php else: ?>
                                <button type="button" class="btn btn-indigo btn-lg w-100 opacity-50" disabled>
                                    <i class="fas fa-rocket mr-2"></i> Jalankan Perhitungan SAW
                                </button>
                                <div class="mt-3 p-3 bg-light rounded text-left border-left" style="border-left-width: 4px !important; border-color: #ef4444 !important;">
                                    <small class="d-block text-danger font-weight-bold mb-1"><i class="fas fa-exclamation-triangle mr-1"></i> Data Belum Lengkap!</small>
                                    <ul class="mb-0 pl-3 small text-muted">
                                        <?php if (!$isDataEntitasSiap): ?><li>Harap tambahkan minimal 1 data beras.</li><?php endif; ?>
                                        <?php if (!$isPenilaianSiap): ?><li>Pastikan semua data beras sudah diberikan nilai kriteria (matriks penilaian).</li><?php endif; ?>
                                        <?php if (!$isBobotValid): ?><li>Atur ulang distribusi bobot kriteria agar totalnya persis bernilai 1.0000.</li><?php endif; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-5 mb-4">
            <div class="card card-custom h-100 bg-indigo text-white" style="background: linear-gradient(135deg, #d97706 0%, #3730a3 100%);">
                <div class="card-body p-4">
                    <div class="text-center mb-4 opacity-75">
                        <i class="fas fa-calculator fa-4x mb-3"></i>
                        <h5 class="font-weight-bold text-uppercase" style="letter-spacing: 1px;">Simple Additive Weighting</h5>
                    </div>
                    <hr class="border-light opacity-25">
                    <p class="text-justify font-weight-light" style="font-size: 0.95rem; line-height: 1.6;">
                        Metode <strong>Simple Additive Weighting (SAW)</strong> sering juga dikenal sebagai istilah metode penjumlahan terbobot. Konsep dasar metode ini adalah mencari penjumlahan terbobot dari rating kinerja pada setiap alternatif di semua atribut (kriteria).
                    </p>
                    <p class="text-justify font-weight-light" style="font-size: 0.95rem; line-height: 1.6;">
                        Metode SAW membutuhkan proses normalisasi matriks keputusan (X) ke suatu skala yang dapat dibandingkan secara proporsional. Dengan memanfaatkan nilai dan bobot yang ditentukan, metode ini menghasilkan keputusan yang tepat dan akurat.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>