<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<style>
    .text-indigo { color: #4f46e5 !important; }
    .bg-indigo { background-color: #4f46e5 !important; color: white; }
    .card-custom { border-radius: 12px; border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
</style>

<div class="container-fluid">
    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger" style="border-radius: 8px;"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card card-custom mb-4">
                <div class="card-header bg-white py-3 text-center border-bottom-0 pt-4">
                    <h4 class="m-0 font-weight-bold text-indigo">Sistem Pendukung Keputusan</h4>
                    <p class="text-muted mb-0">Metode Weighted Product (WP)</p>
                </div>
                <div class="card-body">
                    
                    <div class="alert alert-light border mb-4" style="border-radius: 8px; background-color: #f8fafc;">
                        <h6 class="font-weight-bold text-dark"><i class="fas fa-book-open text-indigo"></i> Tentang Metode WP</h6>
                        <p class="small text-muted mb-0">
                            Metode Weighted Product (WP) merupakan metode pengambilan keputusan dengan cara perkalian untuk menghubungkan rating atribut, dimana rating setiap atribut dipangkatkan terlebih dahulu dengan bobot atribut yang bersangkutan (positif untuk atribut keuntungan/benefit, dan negatif untuk atribut biaya/cost).
                        </p>
                    </div>

                    <h6 class="font-weight-bold mb-3">Status Kesiapan Data:</h6>
                    <ul class="list-group mb-4" style="border-radius: 8px;">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span><i class="<?= $totalEcommerce > 0 ? 'fas fa-check-circle text-success' : 'fas fa-times-circle text-danger' ?> mr-2"></i> Data Alternatif Dompet Digital</span>
                            <span class="badge badge-light border badge-pill px-3 py-2"><?= $totalEcommerce ?> Entitas Tersedia</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span><i class="<?= ($jumlahLengkap === $totalEcommerce && $totalEcommerce > 0) ? 'fas fa-check-circle text-success' : 'fas fa-exclamation-triangle text-warning' ?> mr-2"></i> Status Kelengkapan Penilaian</span>
                            <span class="badge badge-light border badge-pill px-3 py-2"><?= $jumlahLengkap ?> dari <?= $totalEcommerce ?> Dinilai Lengkap</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span><i class="<?= $isBobotValid ? 'fas fa-check-circle text-success' : 'fas fa-times-circle text-danger' ?> mr-2"></i> Validasi Total Bobot Kriteria</span>
                            <span class="badge <?= $isBobotValid ? 'badge-success' : 'badge-danger' ?> badge-pill px-3 py-2"><?= number_format($totalBobot, 4) ?></span>
                        </li>
                    </ul>

                    <form action="<?= base_url('perhitungan/hitung') ?>" method="post" class="text-center">
                        <?php if($isReady): ?>
                            <button type="submit" class="btn btn-indigo btn-lg font-weight-bold w-100 py-3" style="border-radius: 12px; font-size: 1.2rem;">
                                🚀 Jalankan Perhitungan WP
                            </button>
                        <?php else: ?>
                            <button type="button" class="btn btn-secondary btn-lg font-weight-bold w-100 py-3" style="border-radius: 12px; opacity: 0.6; cursor: not-allowed;">
                                🔒 Data Belum Siap Dihitung
                            </button>
                            <small class="text-danger d-block mt-2 font-weight-bold">Harap lengkapi semua persyaratan (centang hijau) pada daftar di atas terlebih dahulu.</small>
                        <?php endif; ?>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

