<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <a href="<?= base_url('pupuk') ?>" class="text-decoration-none">
            <div class="card border-0 shadow-sm h-100 py-2 bg-info text-white" style="border-radius: 12px; transition: transform 0.2s;">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1" style="letter-spacing: 1px;">Total Alternatif</div>
                            <div class="h3 mb-0 font-weight-bold counter-anim"><?= $jumlah_pupuk ?> <span style="font-size: 1rem; font-weight: normal;">Pupuk</span></div>
                        </div>
                        <div class="col-auto">
                            <i class="fa fa-seedling fa-3x text-white-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <a href="<?= base_url('kriteria') ?>" class="text-decoration-none">
            <div class="card border-0 shadow-sm h-100 py-2 bg-success text-white" style="border-radius: 12px; transition: transform 0.2s;">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1" style="letter-spacing: 1px;">Kriteria SPK</div>
                            <div class="h3 mb-0 font-weight-bold counter-anim"><?= $jumlah_kriteria ?> <span style="font-size: 1rem; font-weight: normal;">Item</span></div>
                        </div>
                        <div class="col-auto">
                            <i class="fa fa-list-ol fa-3x text-white-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <a href="<?= base_url('ranking') ?>" class="text-decoration-none">
            <div class="card border-0 shadow-sm h-100 py-2 bg-warning text-dark" style="border-radius: 12px; transition: transform 0.2s;">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1" style="letter-spacing: 1px;">Pupuk Terbaik (Rank 1)</div>
                            <div class="h5 mb-0 font-weight-bold text-truncate" style="max-width: 150px;" title="<?= esc($pupuk_terbaik) ?>">
                                <?= esc($pupuk_terbaik) ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fa fa-crown fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <a href="<?= base_url('kriteria') ?>" class="text-decoration-none">
            <?php 
                $bgClass = $is_bobot_valid ? 'bg-indigo' : 'bg-danger'; 
                $inlineStyle = $is_bobot_valid ? 'background-color: #4f46e5;' : '';
            ?>
            <div class="card border-0 shadow-sm h-100 py-2 <?= $bgClass ?> text-white" style="border-radius: 12px; transition: transform 0.2s; <?= $inlineStyle ?>">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1" style="letter-spacing: 1px;">Validitas Bobot</div>
                            <div class="h4 mb-0 font-weight-bold"><?= number_format($total_bobot, 4) ?></div>
                            <small class="text-white-50"><?= $is_bobot_valid ? '✅ Valid (1.0000)' : '❌ Tidak Valid' ?></small>
                        </div>
                        <div class="col-auto">
                            <i class="fa fa-balance-scale fa-3x text-white-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>
</div>

<?php if ($is_ranking_empty): ?>
    <div class="alert alert-info border-0 shadow-sm d-flex align-items-center justify-content-between p-4" style="border-radius: 12px;">
        <div>
            <h5 class="font-weight-bold mb-1"><i class="fa fa-info-circle mr-2"></i>Belum Ada Data Perhitungan</h5>
            <p class="mb-0">Sistem belum menemukan riwayat perhitungan WP. Silakan jalankan perhitungan untuk melihat grafik ranking.</p>
        </div>
        <a href="<?= base_url('perhitungan') ?>" class="btn btn-indigo text-white font-weight-bold shadow-sm px-4 py-2" style="border-radius: 8px;">
            <i class="fa fa-calculator mr-2"></i> Hitung WP Sekarang
        </a>
    </div>
<?php else: ?>

<div class="row">
    <div class="col-12 mb-4">
        <div class="card border-0 shadow-sm" style="border-radius: 12px;">
            <div class="card-header bg-white border-0 pt-4 pb-2">
                <h6 class="font-weight-bold text-indigo mb-0"><i class="fa fa-chart-bar mr-2"></i>Perbandingan Nilai Preferensi WP (Semua Alternatif)</h6>
            </div>
            <div class="card-body">
                <div style="height: 350px; width: 100%;">
                    <canvas id="barChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8 mb-4">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
            <div class="card-header bg-white border-0 pt-4 pb-2">
                <h6 class="font-weight-bold text-indigo mb-0"><i class="fa fa-chart-pie mr-2"></i>Distribusi Kategori Pupuk</h6>
            </div>
            <div class="card-body d-flex justify-content-center align-items-center">
                <div style="height: 280px; width: 100%;">
                    <canvas id="donutChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
            <div class="card-header bg-white border-0 pt-4 pb-2 d-flex justify-content-between align-items-center">
                <h6 class="font-weight-bold text-indigo mb-0"><i class="fa fa-medal mr-2"></i>Top 5 Ranking Terakhir</h6>
                <a href="<?= base_url('ranking') ?>" class="small text-decoration-none">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    <?php foreach ($ranking_terakhir as $idx => $rt): 
                        $rankNum = $idx + 1;
                        if ($rankNum == 1) {
                            $badge = '<span class="badge badge-warning text-dark px-2 py-1 shadow-sm" style="border-radius:50%;">1</span>';
                        } elseif ($rankNum == 2) {
                            $badge = '<span class="badge badge-secondary px-2 py-1 shadow-sm" style="border-radius:50%;">2</span>';
                        } elseif ($rankNum == 3) {
                            $badge = '<span class="badge text-white px-2 py-1 shadow-sm" style="background-color: #b45309; border-radius:50%;">3</span>';
                        } else {
                            $badge = '<span class="badge badge-light border px-2 py-1" style="border-radius:50%;">'.$rankNum.'</span>';
                        }
                    ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center border-bottom pb-3 pt-3">
                        <div class="d-flex align-items-center">
                            <div class="mr-3 text-center" style="width: 30px;">
                                <?= $badge ?>
                            </div>
                            <div>
                                <h6 class="mb-0 font-weight-bold text-dark text-truncate" style="max-width: 150px;"><?= esc($rt['nama_pupuk']) ?></h6>
                                <small class="text-muted"><?= esc($rt['kode_pupuk']) ?></small>
                            </div>
                        </div>
                        <div class="font-weight-bold text-indigo" style="font-size: 1.1rem;">
                            <?= number_format($rt['nilai_preferensi'], 4) ?>
                        </div>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php endif; ?>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<?php if (!$is_ranking_empty): ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // 1. Data untuk Horizontal Bar Chart (Ranking)
    const rankLabels = JSON.parse('<?= $rank_all_labels ?>');
    const rankValues = JSON.parse('<?= $rank_all_values ?>');
    
    // Setup Bar Chart
    const ctxBar = document.getElementById('barChart').getContext('2d');
    new Chart(ctxBar, {
        type: 'bar', // Gunakan indexAxis: 'y' untuk Horizontal
        data: {
            labels: rankLabels,
            datasets: [{
                label: 'Nilai Preferensi (V)',
                data: rankValues,
                backgroundColor: 'rgba(79, 70, 229, 0.8)', // Indigo dengan opacity
                borderColor: 'rgba(79, 70, 229, 1)',
                borderWidth: 1,
                borderRadius: 4
            }]
        },
        options: {
            indexAxis: 'y', // Mengubah menjadi horizontal bar chart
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
                    grid: { borderDash: [2, 4], color: '#e2e8f0' }
                },
                y: {
                    grid: { display: false }
                }
            }
        }
    });

    // 2. Data untuk Donut Chart (Distribusi Kategori/Jenis)
    const brandLabels = JSON.parse('<?= $brand_labels ?>');
    const brandValues = JSON.parse('<?= $brand_values ?>');
    
    // Setup Donut Chart
    const ctxDonut = document.getElementById('donutChart').getContext('2d');
    new Chart(ctxDonut, {
        type: 'doughnut',
        data: {
            labels: brandLabels,
            datasets: [{
                data: brandValues,
                backgroundColor: [
                    '#4f46e5', // Indigo
                    '#10b981', // Emerald
                    '#f59e0b', // Amber
                    '#f43f5e', // Rose
                    '#06b6d4', // Cyan
                    '#8b5cf6', // Violet
                    '#64748b'  // Slate
                ],
                borderWidth: 0,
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
                    labels: { usePointStyle: true, boxWidth: 8 }
                }
            }
        }
    });
});
</script>
<?php endif; ?>
<?= $this->endSection() ?>