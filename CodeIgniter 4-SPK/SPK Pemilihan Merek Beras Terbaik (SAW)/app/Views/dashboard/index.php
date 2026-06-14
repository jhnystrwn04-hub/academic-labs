<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
<style>
    .bg-indigo { background-color: #d97706 !important; color: white; }
    .text-indigo { color: #d97706 !important; }
    .btn-indigo { background-color: #d97706; color: white; border-radius: 8px; font-weight: 600;}
    .btn-indigo:hover { background-color: #b45309; color: white; }
    .card-custom { border-radius: 12px; border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.05); overflow: hidden; }
    .stat-card { transition: transform 0.2s ease-in-out; }
    .stat-card:hover { transform: translateY(-3px); box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); }
    .text-ellipsis { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; display: block; }
    
    /* Rank Medals Mini */
    .medal-1 { color: #f59e0b; text-shadow: 0 1px 2px rgba(0,0,0,0.1); }
    .medal-2 { color: #94a3b8; text-shadow: 0 1px 2px rgba(0,0,0,0.1); }
    .medal-3 { color: #b45309; text-shadow: 0 1px 2px rgba(0,0,0,0.1); }
</style>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid py-4">

    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4 mb-xl-0">
            <a href="<?= base_url('beras') ?>" class="text-decoration-none">
                <div class="card card-custom stat-card bg-info text-white h-100">
                    <div class="card-body p-4 d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-uppercase small font-weight-bold opacity-75">Total Alternatif (Beras)</span>
                            <h2 class="mb-0 font-weight-bold" style="font-size: 2.5rem;"><?= $jumlahBeras ?></h2>
                        </div>
                        <i class="fas fa-boxes fa-3x opacity-50"></i>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-xl-3 col-md-6 mb-4 mb-xl-0">
            <a href="<?= base_url('kriteria') ?>" class="text-decoration-none">
                <div class="card card-custom stat-card bg-success text-white h-100">
                    <div class="card-body p-4 d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-uppercase small font-weight-bold opacity-75">Kriteria Penilaian</span>
                            <h2 class="mb-0 font-weight-bold" style="font-size: 2.5rem;"><?= $jumlahKriteria ?></h2>
                        </div>
                        <i class="fas fa-list-check fa-3x opacity-50"></i>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-xl-3 col-md-6 mb-4 mb-xl-0">
            <div class="card card-custom stat-card bg-warning text-dark h-100">
                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                    <div style="max-width: 70%;">
                        <span class="text-uppercase small font-weight-bold opacity-75">Rekomendasi Terbaik</span>
                        <h4 class="mb-0 font-weight-bold text-ellipsis" title="<?= esc($berasTerbaik) ?>">
                            <?= esc($berasTerbaik) ?>
                        </h4>
                    </div>
                    <i class="fas fa-crown fa-3x opacity-50"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <?php 
                $bobotBgClass = $isBobotValid ? 'bg-indigo' : 'bg-danger'; 
                $bobotIcon = $isBobotValid ? 'fa-balance-scale' : 'fa-exclamation-triangle';
            ?>
            <a href="<?= base_url('kriteria') ?>" class="text-decoration-none">
                <div class="card card-custom stat-card <?= $bobotBgClass ?> text-white h-100">
                    <div class="card-body p-4 d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-uppercase small font-weight-bold opacity-75">Total Bobot (W)</span>
                            <h3 class="mb-0 font-weight-bold"><?= number_format($totalBobot, 4) ?></h3>
                            <small class="font-weight-bold"><?= $isBobotValid ? 'Valid (1.0000)' : 'Perlu Perbaikan' ?></small>
                        </div>
                        <i class="fas <?= $bobotIcon ?> fa-3x opacity-50"></i>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <?php if($isRankingEmpty): ?>
        <div class="card card-custom bg-white border-0 shadow-sm mb-4">
            <div class="card-body p-5 text-center">
                <i class="fas fa-chart-line fa-4x text-muted mb-3 opacity-25"></i>
                <h4 class="font-weight-bold text-dark">Data Analitik Belum Tersedia</h4>
                <p class="text-muted mb-4">Anda belum pernah menjalankan proses perhitungan SAW atau histori perhitungan masih kosong. Jalankan perhitungan untuk melihat grafik visualisasi.</p>
                <a href="<?= base_url('perhitungan') ?>" class="btn btn-indigo btn-lg shadow-sm px-5">
                    <i class="fas fa-rocket mr-2"></i> Hitung Metode SAW Sekarang
                </a>
            </div>
        </div>
    <?php else: ?>

        <div class="row mb-4">
            <div class="col-12">
                <div class="card card-custom border-0 shadow-sm h-100">
                    <div class="card-header bg-white border-bottom-0 pt-4 pb-2">
                        <h5 class="font-weight-bold text-dark mb-0"><i class="fas fa-chart-bar text-indigo mr-2"></i> Perbandingan Nilai Preferensi SAW</h5>
                        <small class="text-muted">Distribusi skor akhir untuk seluruh alternatif beras.</small>
                    </div>
                    <div class="card-body p-4">
                        <div style="position: relative; height: 350px; width: 100%;">
                            <canvas id="barChartPreferensi"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8 mb-4">
                <div class="card card-custom border-0 shadow-sm h-100">
                    <div class="card-header bg-white border-bottom-0 pt-4 pb-2">
                        <h5 class="font-weight-bold text-dark mb-0"><i class="fas fa-chart-pie text-success mr-2"></i> Distribusi Kategori Beras</h5>
                    </div>
                    <div class="card-body p-4 d-flex justify-content-center align-items-center">
                        <div style="position: relative; height: 300px; width: 100%;">
                            <canvas id="donutChartKategori"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card card-custom border-0 shadow-sm h-100">
                    <div class="card-header bg-white border-bottom-0 pt-4 pb-2 d-flex justify-content-between align-items-center">
                        <h5 class="font-weight-bold text-dark mb-0"><i class="fas fa-medal text-warning mr-2"></i> Top 5 Ranking</h5>
                        <a href="<?= base_url('ranking') ?>" class="btn btn-sm btn-light font-weight-bold">Lihat Semua</a>
                    </div>
                    <div class="card-body p-0">
                        <ul class="list-group list-group-flush mt-2">
                            <?php foreach($rankingTerakhir as $rank): ?>
                                <?php 
                                    $r = $rank['ranking'];
                                    $medalIcon = '';
                                    if ($r == 1) $medalIcon = '<i class="fas fa-medal fa-lg medal-1 mr-2"></i>';
                                    elseif ($r == 2) $medalIcon = '<i class="fas fa-medal fa-lg medal-2 mr-2"></i>';
                                    elseif ($r == 3) $medalIcon = '<i class="fas fa-medal fa-lg medal-3 mr-2"></i>';
                                    else $medalIcon = '<span class="badge badge-light border text-muted mr-3 px-2 py-1">'.$r.'</span>';
                                ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center px-4 py-3 border-light hover-bg-light">
                                    <div class="d-flex align-items-center">
                                        <?= $medalIcon ?>
                                        <div>
                                            <h6 class="mb-0 font-weight-bold text-dark"><?= esc($rank['nama_beras']) ?></h6>
                                            <small class="text-muted"><?= esc($rank['kode_beras']) ?></small>
                                        </div>
                                    </div>
                                    <span class="badge badge-indigo" style="font-size: 0.9rem; padding: 6px 10px;">
                                        <?= number_format($rank['nilai_preferensi'], 4) ?>
                                    </span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

</div>

<?= $this->section('scripts') ?>
<?php if(!$isRankingEmpty): ?>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        
        // 1. Data untuk Bar Chart Horizontal
        const rankLabels = JSON.parse('<?= $rankAllLabels ?>');
        const rankValues = JSON.parse('<?= $rankAllValues ?>');
        
        const ctxBar = document.getElementById('barChartPreferensi').getContext('2d');
        new Chart(ctxBar, {
            type: 'bar',
            data: {
                labels: rankLabels,
                datasets: [{
                    label: 'Skor Preferensi (V)',
                    data: rankValues,
                    backgroundColor: 'rgba(217, 119, 6, 0.8)', // Indigo
                    borderColor: 'rgba(217, 119, 6, 1)',
                    borderWidth: 1,
                    borderRadius: 4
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
                                return 'Skor: ' + context.parsed.x.toFixed(4);
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        max: 1.0, // Skor SAW maksimal adalah 1
                        grid: { color: '#f1f5f9' }
                    },
                    y: {
                        grid: { display: false },
                        ticks: { font: { weight: 'bold' } }
                    }
                }
            }
        });

        // 2. Data untuk Donut Chart Kategori Beras
        const brandLabels = JSON.parse('<?= $brandLabels ?>');
        const brandValues = JSON.parse('<?= $brandValues ?>');
        
        // Palet warna yang variatif
        const donutColors = [
            '#d97706', // indigo
            '#10b981', // emerald
            '#f59e0b', // amber
            '#e11d48', // rose
            '#06b6d4', // cyan
            '#8b5cf6', // violet
            '#14b8a6'  // teal
        ];

        const ctxDonut = document.getElementById('donutChartKategori').getContext('2d');
        new Chart(ctxDonut, {
            type: 'doughnut',
            data: {
                labels: brandLabels,
                datasets: [{
                    data: brandValues,
                    backgroundColor: donutColors,
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '65%', // Ketebalan donut
                plugins: {
                    legend: {
                        position: 'right',
                        labels: {
                            usePointStyle: true,
                            padding: 20,
                            font: { family: "'Helvetica Neue', 'Helvetica', 'Arial', sans-serif" }
                        }
                    }
                }
            }
        });

    });
</script>
<?php endif; ?>
<?= $this->endSection() ?>

<?= $this->endSection() ?>