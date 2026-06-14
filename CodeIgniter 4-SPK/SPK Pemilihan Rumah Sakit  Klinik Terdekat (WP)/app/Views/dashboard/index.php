<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid px-0">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Dashboard Utama</h1>
    </div>

    <!-- Alert Bobot -->
    <?php if(!$isBobotValid): ?>
    <div class="alert alert-warning border-left-warning shadow-sm">
        <i class="fas fa-exclamation-triangle mr-2"></i> <strong>Perhatian:</strong> Total bobot kriteria saat ini adalah <strong><?= $totalBobot ?></strong>. Pastikan total bobot sama dengan 1.0 agar perhitungan valid!
    </div>
    <?php endif; ?>

    <div class="row">
        <!-- Card Faskes -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100 py-2" style="border-left: 4px solid #0ba360 !important;">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Fasilitas Kesehatan</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jumlahFaskes ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-hospital fa-2x text-gray-300" style="color: #cbd5e1;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card Kriteria -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100 py-2" style="border-left: 4px solid #f6c23e !important;">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Total Kriteria</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jumlahKriteria ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-list-check fa-2x text-gray-300" style="color: #cbd5e1;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card Faskes Terbaik -->
        <div class="col-xl-4 col-md-12 mb-4">
            <div class="card border-0 shadow-sm h-100 py-2" style="background: linear-gradient(135deg, #0ba360 0%, #09874f 100%); color: white;">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1 text-light">Rekomendasi Terbaik</div>
                            <div class="h5 mb-0 font-weight-bold text-white"><?= esc($faskesTerbaik) ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-trophy fa-2x text-white" style="opacity: 0.5;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-2">
        <!-- Pie Chart -->
        <div class="col-lg-5 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header py-3 bg-white border-bottom-0">
                    <h6 class="m-0 font-weight-bold" style="color: #0ba360;"><i class="fas fa-chart-pie mr-1"></i> Distribusi BPJS</h6>
                </div>
                <div class="card-body">
                    <canvas id="bpjsChart" height="250"></canvas>
                </div>
            </div>
        </div>

        <!-- Bar Chart -->
        <div class="col-lg-7 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header py-3 bg-white border-bottom-0">
                    <h6 class="m-0 font-weight-bold" style="color: #0ba360;"><i class="fas fa-chart-bar mr-1"></i> Top 5 Faskes Terakhir</h6>
                </div>
                <div class="card-body">
                    <?php if($isRankingEmpty): ?>
                        <div class="text-center text-muted mt-5">
                            <i class="fas fa-chart-bar fa-3x mb-3" style="opacity: 0.2;"></i>
                            <p>Belum ada riwayat kalkulasi.</p>
                            <a href="<?= base_url('perhitungan') ?>" class="btn btn-sm btn-primer"><i class="fas fa-calculator mr-1"></i> Jalankan Perhitungan</a>
                        </div>
                    <?php else: ?>
                        <canvas id="rankingChart" height="250"></canvas>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Pie Chart
    var ctxBpjs = document.getElementById('bpjsChart');
    if (ctxBpjs) {
        new Chart(ctxBpjs, {
            type: 'doughnut',
            data: {
                labels: <?= $kategoriLabels ?>,
                datasets: [{
                    data: <?= $kategoriValues ?>,
                    backgroundColor: ['#0ba360', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b'],
                    hoverBackgroundColor: ['#09874f', '#17a673', '#2c9faf', '#dda20a', '#be2617'],
                    hoverBorderColor: "rgba(234, 236, 244, 1)",
                }],
            },
            options: {
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: { position: 'bottom' }
                }
            },
        });
    }

    // Bar Chart
    <?php if(!$isRankingEmpty): ?>
    var ctxRank = document.getElementById('rankingChart');
    if (ctxRank) {
        new Chart(ctxRank, {
            type: 'bar',
            data: {
                labels: <?= $rankAllLabels ?>,
                datasets: [{
                    label: 'Nilai Preferensi (V)',
                    backgroundColor: '#0ba360',
                    hoverBackgroundColor: '#09874f',
                    borderColor: '#0ba360',
                    data: <?= $rankAllValues ?>,
                }],
            },
            options: {
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    }
    <?php endif; ?>
});
</script>
<?= $this->endSection() ?>