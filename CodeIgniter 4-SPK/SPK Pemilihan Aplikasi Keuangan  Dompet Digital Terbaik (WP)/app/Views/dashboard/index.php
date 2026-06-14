<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    .card-custom { border-radius: 12px; border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
    .stat-card { transition: transform 0.2s; }
    .stat-card:hover { transform: translateY(-5px); }
    
    .bg-indigo { background-color: #4f46e5 !important; color: white; }
    .text-indigo { color: #4f46e5 !important; }
    .btn-indigo { background-color: #4f46e5; color: white; border: none; }
    .btn-indigo:hover { background-color: #4338ca; color: white; }
    
    .icon-circle {
        width: 60px; height: 60px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.5rem; background-color: rgba(255,255,255,0.2);
    }
    
    .table-mini th, .table-mini td { padding: 0.75rem 0.5rem; vertical-align: middle; border-top: 1px solid #f1f5f9; }
</style>

<div class="container-fluid pb-5">
    
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold text-indigo">Dashboard Analytics</h1>
        <a href="<?= base_url('perhitungan') ?>" class="d-none d-sm-inline-block btn btn-sm btn-indigo shadow-sm px-3 py-2" style="border-radius: 8px;">
            <i class="fas fa-calculator fa-sm text-white-50 mr-1"></i> Hitung WP Sekarang
        </a>
    </div>

    <div class="row">
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card bg-info text-white shadow stat-card" style="border-radius: 12px; border: none;">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1" style="letter-spacing: 0.05em; opacity: 0.9;">Total Dompet Digital</div>
                            <div class="h2 mb-0 font-weight-bold counter"><?= $jumlahEcommerce ?></div>
                            <a href="<?= base_url('ecommerce') ?>" class="text-white small mt-2 d-inline-block" style="text-decoration: none; opacity: 0.8;">Lihat Detail <i class="fas fa-arrow-right ml-1"></i></a>
                        </div>
                        <div class="col-auto">
                            <div class="icon-circle"><i class="fas fa-shopping-cart"></i></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card bg-success text-white shadow stat-card" style="border-radius: 12px; border: none;">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1" style="letter-spacing: 0.05em; opacity: 0.9;">Kriteria Penilaian</div>
                            <div class="h2 mb-0 font-weight-bold counter"><?= $jumlahKriteria ?></div>
                            <a href="<?= base_url('kriteria') ?>" class="text-white small mt-2 d-inline-block" style="text-decoration: none; opacity: 0.8;">Kelola Kriteria <i class="fas fa-arrow-right ml-1"></i></a>
                        </div>
                        <div class="col-auto">
                            <div class="icon-circle"><i class="fas fa-list-ul"></i></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card bg-warning text-dark shadow stat-card" style="border-radius: 12px; border: none;">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1" style="letter-spacing: 0.05em; opacity: 0.8;">Dompet Digital Terbaik</div>
                            <div class="h4 mb-0 font-weight-bold text-truncate" style="max-width: 150px;" title="<?= esc($ecommerceTerbaik) ?>"><?= esc($ecommerceTerbaik) ?></div>
                            <a href="<?= base_url('ranking') ?>" class="text-dark small mt-2 d-inline-block" style="text-decoration: none; opacity: 0.7;">Lihat Peringkat <i class="fas fa-arrow-right ml-1"></i></a>
                        </div>
                        <div class="col-auto">
                            <div class="icon-circle" style="background-color: rgba(0,0,0,0.1);"><i class="fas fa-trophy"></i></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card <?= $isBobotValid ? 'bg-indigo' : 'bg-danger' ?> text-white shadow stat-card" style="border-radius: 12px; border: none;">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1" style="letter-spacing: 0.05em; opacity: 0.9;">Total Bobot Kriteria</div>
                            <div class="h3 mb-0 font-weight-bold"><?= number_format($totalBobot, 4) ?></div>
                            <div class="small mt-2" style="opacity: 0.9;">
                                <?php if($isBobotValid): ?>
                                    <i class="fas fa-check-circle"></i> Status: Valid (1.0000)
                                <?php else: ?>
                                    <i class="fas fa-exclamation-triangle"></i> Tidak Valid
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <div class="icon-circle"><i class="fas fa-balance-scale"></i></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <?php if($isRankingEmpty): ?>
        <div class="alert alert-info border-0 shadow-sm d-flex align-items-center justify-content-between p-4" style="border-radius: 12px; background-color: #e0e7ff; color: #3730a3;">
            <div>
                <h5 class="font-weight-bold mb-1"><i class="fas fa-info-circle mr-2"></i> Belum Ada Data Perhitungan</h5>
                <p class="mb-0">Anda belum pernah menjalankan algoritma perhitungan Weighted Product. Silakan lengkapi data dan jalankan perhitungan untuk melihat statistik grafik.</p>
            </div>
            <a href="<?= base_url('perhitungan') ?>" class="btn btn-indigo px-4 py-2 shadow-sm font-weight-bold" style="border-radius: 8px; white-space: nowrap;">Hitung WP Sekarang</a>
        </div>
    <?php else: ?>

        <div class="row mb-4">
            <div class="col-12">
                <div class="card card-custom">
                    <div class="card-header bg-white py-3 border-bottom-0">
                        <h6 class="m-0 font-weight-bold text-dark">Perbandingan Nilai Preferensi Weighted Product (Semua Alternatif)</h6>
                    </div>
                    <div class="card-body pt-0">
                        <div style="height: 350px; width: 100%;">
                            <canvas id="barChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-4">
            
            <div class="col-md-8 mb-4 mb-md-0">
                <div class="card card-custom h-100">
                    <div class="card-header bg-white py-3 border-bottom-0">
                        <h6 class="m-0 font-weight-bold text-dark">Distribusi Proporsi Nilai Preferensi (Top 5 vs Lainnya)</h6>
                    </div>
                    <div class="card-body d-flex justify-content-center align-items-center">
                        <div style="height: 300px; width: 100%; max-width: 500px;">
                            <canvas id="donutChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card card-custom h-100">
                    <div class="card-header bg-white py-3 border-bottom-0">
                        <h6 class="m-0 font-weight-bold text-dark">🏆 Top 5 Dompet Digital Terbaik</h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-mini mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th width="15%" class="text-center border-0 text-muted small">Rank</th>
                                        <th width="60%" class="border-0 text-muted small">Nama Entitas</th>
                                        <th width="25%" class="text-center border-0 text-muted small">Skor</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($rankingTerakhir as $rt): ?>
                                    <tr>
                                        <td class="text-center">
                                            <?php if($rt['ranking'] == 1): ?>
                                                <span style="font-size: 1.2rem;">🥇</span>
                                            <?php elseif($rt['ranking'] == 2): ?>
                                                <span style="font-size: 1.2rem;">🥈</span>
                                            <?php elseif($rt['ranking'] == 3): ?>
                                                <span style="font-size: 1.2rem;">🥉</span>
                                            <?php else: ?>
                                                <span class="badge badge-secondary badge-pill"><?= $rt['ranking'] ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="font-weight-bold text-dark"><?= esc($rt['nama_ecommerce']) ?></td>
                                        <td class="text-center text-indigo font-weight-bold">
                                            <?= number_format($rt['nilai_preferensi'], 4) ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer bg-white text-center py-3 border-top-0">
                        <a href="<?= base_url('ranking') ?>" class="btn btn-light btn-sm w-100 font-weight-bold text-indigo" style="border-radius: 8px;">Lihat Selengkapnya</a>
                    </div>
                </div>
            </div>

        </div>

    <?php endif; ?>
</div>

<?php if(!$isRankingEmpty): ?>
<script>
document.addEventListener("DOMContentLoaded", function() {
    
    // Data Parse dari PHP
    const barLabels = JSON.parse('<?= $rankAllLabels ?>');
    const barValues = JSON.parse('<?= $rankAllValues ?>');
    
    const donutLabels = JSON.parse('<?= $brandLabels ?>');
    const donutValues = JSON.parse('<?= $brandValues ?>');

    // === HORIZONTAL BAR CHART ===
    const ctxBar = document.getElementById('barChart').getContext('2d');
    new Chart(ctxBar, {
        type: 'bar',
        data: {
            labels: barLabels,
            datasets: [{
                label: 'Nilai Preferensi (V)',
                data: barValues,
                backgroundColor: 'rgba(79, 70, 229, 0.8)', // Indigo dengan opacity
                borderColor: 'rgba(79, 70, 229, 1)',
                borderWidth: 1,
                borderRadius: 4,
                barPercentage: 0.6
            }]
        },
        options: {
            indexAxis: 'y', // Mengubah menjadi horizontal bar
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return ' Skor: ' + context.parsed.x.toFixed(4);
                        }
                    }
                }
            },
            scales: {
                x: {
                    beginAtZero: true,
                    grid: { color: '#f1f5f9' }
                },
                y: {
                    grid: { display: false },
                    ticks: { font: { weight: 'bold' }, color: '#334155' }
                }
            }
        }
    });

    // === DONUT CHART ===
    const ctxDonut = document.getElementById('donutChart').getContext('2d');
    new Chart(ctxDonut, {
        type: 'doughnut',
        data: {
            labels: donutLabels,
            datasets: [{
                data: donutValues,
                backgroundColor: [
                    '#4f46e5', // Indigo
                    '#10b981', // Emerald
                    '#f59e0b', // Amber
                    '#e11d48', // Rose
                    '#06b6d4', // Cyan
                    '#94a3b8'  // Slate (Untuk "Lainnya")
                ],
                borderWidth: 2,
                borderColor: '#ffffff',
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '65%',
            plugins: {
                legend: {
                    position: 'right',
                    labels: {
                        usePointStyle: true,
                        padding: 20,
                        font: { family: 'sans-serif', size: 12 }
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let total = context.dataset.data.reduce((a, b) => a + b, 0);
                            let value = context.parsed;
                            let percentage = ((value / total) * 100).toFixed(1) + '%';
                            return ' ' + context.label + ': ' + percentage;
                        }
                    }
                }
            }
        }
    });

});
</script>
<?php endif; ?>
<?= $this->endSection() ?>

