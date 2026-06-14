<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<style>
    .btn-indigo { background-color: #4f46e5; color: white; border-radius: 8px; border: none; }
    .btn-indigo:hover { background-color: #4338ca; color: white; }
    .btn-indigo:disabled { background-color: #a5b4fc; cursor: not-allowed; }
    .card-custom { border-radius: 12px; border: 0; }
    .icon-status { font-size: 1.5rem; width: 30px; text-align: center; }
</style>

<div class="container py-4">
    
    <?php if (session()->getFlashdata('error')) : ?>
        <div class="alert alert-danger shadow-sm mb-4" style="border-radius: 8px; border: 0;">
            <i class="fas fa-exclamation-circle mr-2"></i><?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card card-custom shadow-sm mb-4 bg-light">
                <div class="card-body">
                    <h5 class="font-weight-bold text-dark mb-2"><i class="fas fa-book-open text-indigo mr-2"></i>Metode Simple Additive Weighting (SAW)</h5>
                    <p class="text-muted m-0 small" style="line-height: 1.6;">
                        Metode SAW sering juga dikenal sebagai istilah metode penjumlahan terbobot. Konsep dasar metode ini adalah mencari penjumlahan terbobot dari rating kinerja pada setiap alternatif di semua atribut. Metode ini membutuhkan proses normalisasi matriks keputusan ke suatu skala yang dapat diperbandingkan dengan semua rating alternatif yang ada.
                    </p>
                </div>
            </div>

            <div class="card card-custom shadow-sm mb-4">
                <div class="card-header bg-white py-3 border-bottom-0">
                    <h5 class="m-0 font-weight-bold text-dark"><i class="fas fa-clipboard-check text-success mr-2"></i>Status Kesiapan Data Sistem</h5>
                </div>
                <div class="card-body pt-0">
                    <ul class="list-group list-group-flush">
                        
                        <li class="list-group-item d-flex align-items-center px-0 py-3 border-bottom">
                            <div class="icon-status mr-3">
                                <?= $isMinyakAda ? '<i class="fas fa-check-circle text-success"></i>' : '<i class="fas fa-times-circle text-danger"></i>' ?>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="m-0 font-weight-bold text-dark">Data Alternatif (Minyak Goreng)</h6>
                                <small class="text-muted">Terdapat <strong><?= $totalMinyak ?></strong> alternatif terdaftar di sistem.</small>
                            </div>
                        </li>

                        <li class="list-group-item d-flex align-items-center px-0 py-3 border-bottom">
                            <div class="icon-status mr-3">
                                <?= $isDinilaiFull ? '<i class="fas fa-check-circle text-success"></i>' : '<i class="fas fa-times-circle text-danger"></i>' ?>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="m-0 font-weight-bold text-dark">Status Penilaian Kriteria</h6>
                                <small class="text-muted"><strong><?= $jumlahLengkap ?> dari <?= $totalMinyak ?></strong> alternatif telah dinilai secara lengkap.</small>
                            </div>
                            <?php if (!$isDinilaiFull) : ?>
                                <a href="<?= base_url('minyak-goreng') ?>" class="btn btn-outline-warning btn-sm font-weight-bold" style="border-radius: 6px;">Lengkapi</a>
                            <?php endif; ?>
                        </li>

                        <li class="list-group-item d-flex align-items-center px-0 py-3">
                            <div class="icon-status mr-3">
                                <?= $isBobotValid ? '<i class="fas fa-check-circle text-success"></i>' : '<i class="fas fa-times-circle text-danger"></i>' ?>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="m-0 font-weight-bold text-dark">Total Bobot Kriteria</h6>
                                <small class="text-muted">Alokasi bobot saat ini: <strong><?= number_format($totalBobot, 4) ?></strong> (Harus bernilai 1.0000).</small>
                            </div>
                            <?php if (!$isBobotValid) : ?>
                                <a href="<?= base_url('kriteria') ?>" class="btn btn-outline-danger btn-sm font-weight-bold" style="border-radius: 6px;">Perbaiki</a>
                            <?php endif; ?>
                        </li>
                    </ul>
                </div>
            </div>

            <form action="<?= base_url('perhitungan/hitung') ?>" method="post">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-indigo btn-lg w-100 font-weight-bold shadow pb-3 pt-3" <?= $isReady ? '' : 'disabled' ?>>
                    🚀 Jalankan Perhitungan SAW
                </button>
            </form>

            <?php if (!$isReady) : ?>
                <div class="text-center mt-3">
                    <small class="text-danger font-weight-bold"><i class="fas fa-info-circle mr-1"></i> Terdapat data yang belum lengkap. Tombol perhitungan dinonaktifkan.</small>
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>
<?= $this->endSection() ?>