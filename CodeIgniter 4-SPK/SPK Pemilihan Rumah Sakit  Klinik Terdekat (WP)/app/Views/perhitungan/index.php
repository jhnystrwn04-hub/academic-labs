<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<style>
    .btn-primer { background-color: #0ba360; color: white; border: none; }
    .btn-primer:hover { background-color: #09874f; color: white; }
    .btn-primer:disabled { background-color: #9ca3af; cursor: not-allowed; }
</style>

<div class="container py-4">
    <h3 class="font-weight-bold text-dark mb-4">Persiapan Perhitungan SPK</h3>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger shadow-sm border-0" style="border-radius: 8px;">
            <i class="fas fa-exclamation-triangle mr-2"></i> <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-8 mb-4">
            <div class="card shadow-sm border-0 h-100" style="border-radius: 12px;">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-2">
                    <h5 class="font-weight-bold mb-0"><i class="fas fa-clipboard-list text-primer mr-2"></i> Status Kesiapan Data</h5>
                </div>
                <div class="card-body pt-2">
                    <ul class="list-group list-group-flush">
                        
                        <li class="list-group-item d-flex justify-content-between align-items-center bg-transparent px-0 py-3 border-bottom">
                            <div>
                                <?php if($isFaskesTersedia): ?>
                                    <span class="text-success"><i class="fas fa-check-circle fa-lg mr-2"></i></span>
                                <?php else: ?>
                                    <span class="text-danger"><i class="fas fa-times-circle fa-lg mr-2"></i></span>
                                <?php endif; ?>
                                <span class="font-weight-bold" style="font-size: 16px;">Data Alternatif (Faskes)</span>
                                <div class="text-muted ml-4 pl-1 mt-1"><small>Minimal harus ada 1 data fasilitas kesehatan.</small></div>
                            </div>
                            <span class="badge <?= $isFaskesTersedia ? 'badge-success' : 'badge-danger' ?> px-3 py-2" style="border-radius: 6px;">
                                <?= $totalFaskes ?> Entitas Tersedia
                            </span>
                        </li>

                        <li class="list-group-item d-flex justify-content-between align-items-center bg-transparent px-0 py-3 border-bottom">
                            <div>
                                <?php if($isPenilaianLengkap): ?>
                                    <span class="text-success"><i class="fas fa-check-circle fa-lg mr-2"></i></span>
                                <?php else: ?>
                                    <span class="text-warning"><i class="fas fa-exclamation-triangle fa-lg mr-2"></i></span>
                                <?php endif; ?>
                                <span class="font-weight-bold" style="font-size: 16px;">Status Pengisian Penilaian</span>
                                <div class="text-muted ml-4 pl-1 mt-1"><small>Semua matriks kriteria untuk tiap faskes harus terisi.</small></div>
                            </div>
                            <span class="badge <?= $isPenilaianLengkap ? 'badge-success' : 'badge-warning' ?> px-3 py-2" style="border-radius: 6px;">
                                <?= $jumlahFaskesLengkap ?> / <?= $totalFaskes ?> Terisi Lengkap
                            </span>
                        </li>

                        <li class="list-group-item d-flex justify-content-between align-items-center bg-transparent px-0 py-3 border-0">
                            <div>
                                <?php if($isBobotValid): ?>
                                    <span class="text-success"><i class="fas fa-check-circle fa-lg mr-2"></i></span>
                                <?php else: ?>
                                    <span class="text-danger"><i class="fas fa-times-circle fa-lg mr-2"></i></span>
                                <?php endif; ?>
                                <span class="font-weight-bold" style="font-size: 16px;">Total Bobot Kriteria</span>
                                <div class="text-muted ml-4 pl-1 mt-1"><small>Jumlah bobot seluruh kriteria harus tepat 1.0000.</small></div>
                            </div>
                            <span class="badge <?= $isBobotValid ? 'badge-success' : 'badge-danger' ?> px-3 py-2" style="border-radius: 6px;">
                                Total: <?= number_format($totalBobot, 4) ?>
                            </span>
                        </li>
                    </ul>

                    <div class="mt-5 border-top pt-4 text-center">
                        <?php if ($isSiapHitung): ?>
                            <form action="<?= base_url('perhitungan/hitung') ?>" method="POST">
                                <button type="submit" class="btn btn-primer btn-lg shadow-sm w-100 font-weight-bold" style="border-radius: 12px; padding: 15px;">
                                    <i class="fas fa-rocket mr-2"></i> Jalankan Perhitungan Weighted Product
                                </button>
                            </form>
                        <?php else: ?>
                            <div class="alert alert-warning text-left shadow-sm border-0" style="border-radius: 8px;">
                                <strong><i class="fas fa-exclamation-circle mr-1"></i> Data Belum Lengkap!</strong><br>
                                <small>Harap perbaiki item yang memiliki tanda silang merah atau tanda seru kuning di atas sebelum menjalankan algoritma.</small>
                            </div>
                            <button class="btn btn-primer btn-lg w-100 font-weight-bold" style="border-radius: 12px; padding: 15px;" disabled>
                                <i class="fas fa-rocket mr-2"></i> Jalankan Perhitungan Weighted Product
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 h-100" style="border-radius: 12px; background: linear-gradient(135deg, #0ba360 0%, #312e81 100%); color: white;">
                <div class="card-body p-4">
                    <h5 class="font-weight-bold mb-3"><i class="fas fa-book-open mr-2"></i> Metode Weighted Product (WP)</h5>
                    <p style="font-size: 14px; line-height: 1.8; opacity: 0.9;">
                        Metode Weighted Product (WP) menggunakan perkalian untuk menghubungkan rating atribut (kriteria), di mana rating setiap atribut harus dipangkatkan terlebih dahulu dengan bobot atribut yang bersangkutan.
                    </p>
                    <p style="font-size: 14px; line-height: 1.8; opacity: 0.9;">
                        Proses ini dinamakan normalisasi (Vektor S). Pangkat bernilai positif untuk kriteria benefit, dan bernilai negatif untuk kriteria cost. Vektor V didapat dengan membagi Vektor S dengan total seluruh S.
                    </p>
                    
                    <div class="mt-4 pt-3 border-top border-light">
                        <small class="font-weight-bold text-uppercase" style="letter-spacing: 1px; opacity: 0.8;">Langkah Sistem:</small>
                        <ol class="mt-2 pl-3 mb-0" style="font-size: 13px; opacity: 0.9;">
                            <li class="mb-1">Normalisasi Bobot</li>
                            <li class="mb-1">Menghitung Vektor S</li>
                            <li class="mb-1">Menghitung Vektor V</li>
                            <li>Perangkingan</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>