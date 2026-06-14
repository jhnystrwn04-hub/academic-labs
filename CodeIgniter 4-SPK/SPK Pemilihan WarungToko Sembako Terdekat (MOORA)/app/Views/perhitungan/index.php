<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<style>
    .card { border-radius: 12px; border: none; }
    .text-indigo { color: #4f46e5 !important; }
    .bg-indigo { background-color: #4f46e5 !important; color: #fff; }
    .btn-indigo { background-color: #4f46e5; color: #fff; border: none; border-radius: 8px; }
    .btn-indigo:hover { background-color: #4338ca; color: #fff; }
    .btn:disabled { opacity: 0.6; cursor: not-allowed; }
    .checklist-icon { width: 30px; text-align: center; font-size: 1.2rem; }
</style>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="m-0 font-weight-bold text-dark">Kalkulasi SPK (Metode MOORA)</h4>
            <p class="text-muted mb-0">Halaman persiapan dan eksekusi perhitungan algoritma.</p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white py-3 border-bottom-0">
                    <h5 class="m-0 font-weight-bold text-indigo"><i class="fas fa-clipboard-check"></i> Status Kesiapan Data</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex align-items-center px-0 bg-transparent">
                            <div class="checklist-icon mr-3">
                                <?= ($jumlahToko > 0) ? '<i class="fas fa-check-circle text-success"></i>' : '<i class="fas fa-times-circle text-danger"></i>' ?>
                            </div>
                            <div>
                                <h6 class="mb-0 font-weight-bold">Data Toko Sembako</h6>
                                <small class="text-muted"><?= $jumlahToko ?> alternatif entitas tersedia di database.</small>
                            </div>
                        </li>
                        <li class="list-group-item d-flex align-items-center px-0 bg-transparent">
                            <div class="checklist-icon mr-3">
                                <?= $isBobotValid ? '<i class="fas fa-check-circle text-success"></i>' : '<i class="fas fa-times-circle text-danger"></i>' ?>
                            </div>
                            <div>
                                <h6 class="mb-0 font-weight-bold">Total Bobot Kriteria</h6>
                                <small class="text-muted">Total bobot saat ini: <strong><?= number_format($totalBobot, 4) ?></strong> <?= $isBobotValid ? '(Valid)' : '(Tidak Valid - Harus 1.0000)' ?></small>
                            </div>
                        </li>
                        <li class="list-group-item d-flex align-items-center px-0 bg-transparent">
                            <div class="checklist-icon mr-3">
                                <?= $isPenilaianLengkap ? '<i class="fas fa-check-circle text-success"></i>' : '<i class="fas fa-times-circle text-warning"></i>' ?>
                            </div>
                            <div>
                                <h6 class="mb-0 font-weight-bold">Status Penilaian Entitas</h6>
                                <small class="text-muted"><?= $tokoDinilaiLengkap ?> dari <?= $jumlahToko ?> toko sudah dinilai lengkap di seluruh kriteria.</small>
                            </div>
                        </li>
                    </ul>

                    <div class="mt-5">
                        <?php if ($isSiap): ?>
                            <form action="<?= base_url('perhitungan/hitung') ?>" method="POST">
                                <button type="submit" class="btn btn-indigo btn-block btn-lg shadow-sm font-weight-bold pb-2 pt-2" style="font-size: 1.2rem;">
                                    🚀 Jalankan Perhitungan MOORA
                                </button>
                            </form>
                        <?php else: ?>
                            <div class="alert alert-warning border-0 shadow-sm rounded">
                                <i class="fas fa-exclamation-triangle"></i> <strong>Data belum siap!</strong> Lengkapi parameter yang masih silang/merah di atas sebelum menjalankan algoritma.
                            </div>
                            <button class="btn btn-secondary btn-block btn-lg shadow-sm font-weight-bold" disabled>
                                🚀 Jalankan Perhitungan MOORA
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card shadow-sm h-100 bg-indigo text-white border-0" style="background: linear-gradient(135deg, #4f46e5 0%, #312e81 100%);">
                <div class="card-body p-4">
                    <h5 class="font-weight-bold text-white border-bottom border-light pb-3 mb-4"><i class="fas fa-brain"></i> Algoritma MOORA</h5>
                    <p style="font-size: 1.1rem; line-height: 1.6; opacity: 0.9;">
                        Metode <strong>Multi-Objective Optimization on the basis of Ratio Analysis (MOORA)</strong> adalah pendekatan pengambilan keputusan multikriteria yang memiliki keunggulan dalam fleksibilitas dan optimasi matematika yang kuat.
                    </p>
                    <p style="font-size: 1.1rem; line-height: 1.6; opacity: 0.9;">
                        Metode ini mengoperasikan data yang sistematis, dimulai dari normalisasi pembagian akar sum kuadrat matriks hingga optimasi nilai (Yi). Nilai setiap alternatif dihitung dengan mengurangkan total kriteria tipe <em>cost</em> dari total kriteria tipe <em>benefit</em> yang telah dikalikan bobot.
                    </p>
                    <div class="mt-4 pt-3 border-top border-light" style="opacity: 0.8;">
                        <small>Referensi Jurnal: Penentuan Supplier Terbaik Menggunakan Metode MOORA dan TOPSIS Dengan Pembobotan Entropy (Kurniawan & Cholil, 2025).</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
